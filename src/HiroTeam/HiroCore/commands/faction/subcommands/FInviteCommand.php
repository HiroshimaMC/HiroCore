<?php

namespace HiroTeam\HiroCore\commands\faction\subcommands;

use pocketmine\command\CommandSender;
use HiroTeam\HiroCore\api\FactionAPI;
use HiroTeam\HiroCore\commands\faction\require\InFaction;
use HiroTeam\HiroCore\commands\IMustIG;
use HiroTeam\HiroCore\libs\CortexPE\Commando\args\TargetArgument;
use HiroTeam\HiroCore\libs\CortexPE\Commando\BaseSubCommand;
use HiroTeam\HiroCore\player\HiPlayer;

// TODO: Implement network socket system
class FInviteCommand extends BaseSubCommand implements IMustIG, InFaction {

	public function __construct() {
		parent::__construct("invite", "COMMAND_DESCRIPTION_F_INVITE");
	}

	public function onRun(CommandSender $sender, string $aliasUsed, array $args): void {
		/** @var HiPlayer $sender */
		if ($sender->getFactionRank() !== FactionAPI::RANK_LEADER && $sender->getFactionRank() !== FactionAPI::RANK_OFFICER) {
			$sender->sendTranslateMessage("FACTION_MUST_BE_LEADER_OR_OFFICER");
			return;
		}

		if ($sender->getName() === $args["player"]) {
			$sender->sendTranslateMessage("FACTION_CANNOT_INVITE_YOURSELF");
			return;
		}
        FactionAPI::getFaction($sender->getFactionName())->onCompletion(function (?array $faction) use ($sender, $args){
            $maxPlayer = $faction['maxPlayers'];
            FactionAPI::getFactionMembers($faction['name'])->onCompletion(function ($results) use ($maxPlayer, $sender, $args){
                $numberOfMembers = count($results);
                if ($numberOfMembers >= $maxPlayer) {
                    $sender->sendTranslateMessage("FACTION_MEMBER_LIMIT_REACHED", ["limit" => $maxPlayer]);
                    return;
                }
                FactionAPI::sendInvitation($sender, $args["player"]);
            }, fn() => null);
        }, fn() => null);
	}

	protected function prepare(): void {
		$this->registerArgument(0, new TargetArgument("player"));
	}
}