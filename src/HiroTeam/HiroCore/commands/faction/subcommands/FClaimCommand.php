<?php

namespace HiroTeam\HiroCore\commands\faction\subcommands;

use pocketmine\command\CommandSender;
use pocketmine\world\format\Chunk;
use HiroTeam\HiroCore\api\FactionAPI;
use HiroTeam\HiroCore\commands\faction\require\InFaction;
use HiroTeam\HiroCore\commands\IMustIG;
use HiroTeam\HiroCore\libs\CortexPE\Commando\BaseSubCommand;
use HiroTeam\HiroCore\player\HiPlayer;

class FClaimCommand extends BaseSubCommand implements IMustIG, InFaction {

	public function __construct() {
		parent::__construct("claim", "COMMAND_DESCRIPTION_F_CLAIM");
	}

	public function onRun(CommandSender $sender, string $aliasUsed, array $args): void {
		/** @var HiPlayer $sender */
		if ($sender->getFactionRank() !== FactionAPI::RANK_LEADER) {
			$sender->sendTranslateMessage("FACTION_MUST_BE_LEADER");
			return;
		}

		FactionAPI::getFaction($sender->getFactionName())->onCompletion(function (?array $faction) use ($sender) {
			if (!$faction) {
				$sender->sendTranslateMessage("FACTION_MUST_BE_IN_FACTION");
				return;
			}

			$chunkX = floor($sender->getPosition()->getX() / 16);
			$chunkZ = floor($sender->getPosition()->getZ() / 16);
			$chunk = $sender->getWorld()->getChunk($chunkX, $chunkZ);
			if (!$chunk instanceof Chunk) return;

			$actualClaim = FactionAPI::getClaim($sender->getWorld()->getDisplayName(), $chunkX, $chunkZ);
			if ($actualClaim) {
				$sender->sendTranslateMessage("FACTION_CLAIM_ALREADY_CLAIMED", ["faction" => $actualClaim["factionName"]]);
				return;
			}


			$maxClaims = (int)$faction["max_claims"];
			$numberOfClaims = count(FactionAPI::getFactionClaims($sender->getFactionName()));
			if ($numberOfClaims >= $maxClaims) {
				$sender->sendTranslateMessage("FACTION_MAX_CLAIMS_REACH", ["count" => $maxClaims]);
				return;
			}

			FactionAPI::addClaim($sender, $chunkX, $chunkZ);
			$sender->sendTranslateMessage("FACTION_CLAIM_SUCCESS");
		}, fn() => null);
	}

	protected function prepare(): void { }
}