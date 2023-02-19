<?php

namespace HiroTeam\HiroCore\commands\faction\subcommands;

use pocketmine\command\CommandSender;
use pocketmine\Server;
use HiroTeam\HiroCore\api\FactionAPI;
use HiroTeam\HiroCore\commands\faction\require\InFaction;
use HiroTeam\HiroCore\commands\IMustIG;
use HiroTeam\HiroCore\libs\CortexPE\Commando\args\TargetArgument;
use HiroTeam\HiroCore\libs\CortexPE\Commando\BaseSubCommand;
use HiroTeam\HiroCore\player\HiPlayer;

class FKickCommand extends BaseSubCommand implements IMustIG, InFaction {

	public function __construct() {
		parent::__construct("kick", "COMMAND_DESCRIPTION_F_KICK");
	}

	public function onRun(CommandSender $sender, string $aliasUsed, array $args): void {
		/** @var HiPlayer $sender */
		if ($sender->getFactionRank() !== FactionAPI::RANK_LEADER) {
			$sender->sendMessage("FACTION_MUST_BE_LEADER");
			return;
		}

		if ($sender->getName() === $args["player"]) {
			$sender->sendTranslateMessage("FACTION_CANNOT_KICK_YOURSELF");
			return;
		}

        $target = Server::getInstance()->getPlayerByPrefix($args["player"]);
        if (!$target instanceof HiPlayer) {
            FactionAPI::getFactionMembers($sender->getFactionName())->onCompletion(function (?array $players) use ($sender, $args) {
                $players = $players ?? [];
                $target = null;
                foreach ($players as $player) {
                    if ($player["username"] === $args["player"]) $target = $args;
                }

                if (!$target) {
                    $sender->sendTranslateMessage("FACTION_PLAYER_NOT_IN_YOUR_FACTION", ["player" => $args["player"]]);
                    return;
                }

                FactionAPI::updatePlayerFactionByXuid($args["xuid"], null, null);
                FactionAPI::removePlayerFromFaction($sender->getFactionName(), $target["username"]);
                $sender->sendTranslateMessage("FACTION_PLAYER_WAS_KICKED", ["player" => $target["username"]]);
            }, fn() => null);
            return;
        }

        if (!$target->isInFaction() || $target->getFactionName() !== $sender->getFactionName()) {
            $sender->sendTranslateMessage("FACTION_PLAYER_NOT_IN_YOUR_FACTION", ["player" => $target->getName()]);
            return;
        }

        FactionAPI::updatePlayerFaction($target, null, null);
        FactionAPI::removePlayerFromFaction($sender->getFactionName(), $target->getName());
        $target->sendTranslateMessage("FACTION_YOU_WAS_KICKED", ["faction" => $sender->getFactionName()]);
        $sender->sendTranslateMessage("FACTION_PLAYER_WAS_KICKED", ["player" => $target->getName()]);
	}

	protected function prepare(): void {
		$this->registerArgument(0, new TargetArgument("player"));
	}
}