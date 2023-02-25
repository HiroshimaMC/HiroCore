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

class FDemoteCommand extends BaseSubCommand implements IMustIG, InFaction {

	public function __construct() {
		parent::__construct("demote", "COMMAND_DESCRIPTION_F_DEMOTE");
	}

	public function onRun(CommandSender $sender, string $aliasUsed, array $args): void {
		/** @var HiPlayer $sender */
		if ($sender->getFactionRank() !== FactionAPI::RANK_LEADER) {
			$sender->sendTranslateMessage("FACTION_MUST_BE_LEADER");
			return;
		}

		FactionAPI::getFaction($sender->getFactionName())->onCompletion(function (?array $faction) use ($sender, $args) {
			if (!$faction) {
				$sender->sendTranslateMessage("FACTION_MUST_BE_IN_FACTION");
				return;
			}

			$target = Server::getInstance()->getPlayerByPrefix($args["player"]);
			if (!$target instanceof HiPlayer) {
				$sender->sendTranslateMessage("BASIC_EXCEPTION_PLAYER_NOT_CONNECTED", ["player" => $args["player"]]);
				return;
			}

			if ($target->getName() === $sender->getName()) {
				$sender->sendTranslateMessage("FACTION_CANNOT_DEMOTE_YOURSELF");
				return;
			}


            $factionMembersPromise = FactionAPI::getFactionMembers($faction['name']);
            $factionMembersPromise->onCompletion(function (array $results) use ($sender, $target, $args){
                $members = array_map(function(array $member) {
                    return $member['username'];
                }, $results);
                if (!in_array($target->getName(), $members)) {
                    $sender->sendTranslateMessage("FACTION_PLAYER_NOT_IN_YOUR_FACTION", ["player" => $args["player"]]);
                    return;
                }

                if (!in_array($target->getName(), $members)) {
                    $sender->sendTranslateMessage("FACTION_PLAYER_NOT_IN_YOUR_FACTION", ["player" => $args["player"]]);
                    return;
                }

                FactionAPI::updatePlayerFaction($target, $target->getFactionName(), FactionAPI::RANK_MEMBER);

                $sender->sendTranslateMessage("FACTION_DEMOTE_SUCCESS", ["player" => $target->getName()]);
                $target->sendTranslateMessage("FACTION_HAVE_BEEN_DEMOTED");
            }, fn() => null);
		}, fn() => null);
	}

	protected function prepare(): void {
		$this->registerArgument(0, new TargetArgument("player"));
	}
}