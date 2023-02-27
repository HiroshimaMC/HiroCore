<?php

namespace HiroTeam\HiroCore\commands\faction\subcommands;

use pocketmine\command\CommandSender;
use pocketmine\Server;
use HiroTeam\HiroCore\api\FactionAPI;
use HiroTeam\HiroCore\api\TranslateAPI;
use HiroTeam\HiroCore\libs\CortexPE\Commando\args\RawStringArgument;
use HiroTeam\HiroCore\libs\CortexPE\Commando\BaseSubCommand;
use HiroTeam\HiroCore\player\HiPlayer;

class FInfoCommand extends BaseSubCommand {

	public function __construct() {
		parent::__construct("info", "COMMAND_DESCRIPTION_F_INFO");
	}

	public function onRun(CommandSender $sender, string $aliasUsed, array $args): void {
		if (!isset($args["faction"])) {
			if (!$sender instanceof HiPlayer) {
				$sender->sendMessage("Please execute this command in game!");
				return;
			}

			if (!$sender->isInFaction()) {
				$sender->sendTranslateMessage("FACTION_MUST_BE_IN_FACTION");
				return;
			}

			$factionName = $sender->getFactionName();
		} else {
			$factionName = $args["faction"];
		}

		FactionAPI::getFaction($factionName)->onCompletion(function (?array $faction) use ($sender, $factionName) {
			if (!$faction) {
				TranslateAPI::sendTranslatedMessage($sender, "FACTION_NOT_FOUND", ["name" => $factionName]);
				return;
			}

			FactionAPI::getFactionMembers($factionName)->onCompletion(function (array $results) use ($sender, $faction, $factionName) {
				$members = array_map(function (array $result) {
					return [
						"stars" => FactionAPI::rankToStars($result["factionRank"]),
						"username" => $result["username"],
						"online" => (bool)Server::getInstance()->getPlayerExact($result["username"])
					];
				}, $results);

				$onlineMembers = array_map(function (array $member) {
					return $member["stars"] . $member["username"];
				}, array_filter($members, function (array $member) {
					return $member["online"];
				}));
				$onlineMembersCount = count($onlineMembers);
				$onlineMembers = $onlineMembersCount > 0 ? implode("§9, §f", $onlineMembers) : "-";

				$offlineMembers = array_map(function (array $member) {
					return $member["stars"] . $member["username"];
				}, array_filter($members, function (array $member) {
					return !$member["online"];
				}));

				$offlineMembersCount = count($offlineMembers);
				$offlineMembers = $offlineMembersCount > 0 ? implode("§9, §f", $offlineMembers) : "-";

				$description = is_null($faction["description"]) ? "-" : $faction["description"];

				TranslateAPI::sendTranslatedMessage($sender, "FACTION_INFO", [
					"name" => $faction["name"],
					"power" => $faction["power"],
					"members_count" => count($results),
					"online_count" => $onlineMembersCount,
					"online_members" => $onlineMembers,
					"offline_count" => $offlineMembersCount,
					"offline_members" => $offlineMembers,
					"description" => $description,
					"allies" => implode(', ',FactionAPI::getFactionAlly($factionName))
				]);
			}, fn() => null);
		}, fn() => null);
	}

	protected function prepare(): void {
		$this->registerArgument(0, new RawStringArgument("faction", true));
	}
}