<?php

namespace HiroTeam\HiroCore\tasks\server;

use pocketmine\color\Color;
use pocketmine\math\Vector3;
use pocketmine\Server;
use pocketmine\world\format\Chunk;
use pocketmine\world\particle\DustParticle;
use HiroTeam\HiroCore\api\FactionAPI;
use HiroTeam\HiroCore\player\HiPlayer;
use HiroTeam\HiroCore\tasks\BaseTask;

class FactionBorderTask extends BaseTask {

	public function onRun(): void {
		if (empty(FactionAPI::$border)) return;
		foreach (FactionAPI::$border as $name => $bool) {
			$player = Server::getInstance()->getPlayerExact($name);
			if (!$player instanceof HiPlayer) {
				unset(FactionAPI::$border[$name]);
				continue;
			}

			$chunkX = floor($player->getPosition()->getX() / 16);
			$chunkZ = floor($player->getPosition()->getZ() / 16);
			$chunk = $player->getWorld()->getChunk($chunkX, $chunkZ);
			if (!$chunk instanceof Chunk) continue;

			$minX = $chunkX * 16;
			$minZ = $chunkZ * 16;
			$maxX = $minX + 16;
			$maxZ = $minZ + 16;

			for ($x = $minX; $x <= $maxX; $x += 0.5) {
				for ($z = $minZ; $z <= $maxZ; $z += 0.5) {
					if ($x === $minX || $x === $maxX || $z === $minZ || $z === $maxZ) {
						$claim = FactionAPI::getClaim($player->getWorld()->getDisplayName(), $chunkX, $chunkZ);
						if ($claim) {
							if ($player->isInFaction()) {
								$color = self::getBorderColor(true, $claim["factionName"], $player->getFactionName());
							} else {
								$color = self::getBorderColor(true, $claim["factionName"]);
							}
						} else {
							$color = self::getBorderColor(false);
						}
						$player->getWorld()->addParticle(new Vector3($x, $player->getPosition()->getY() + 0.8, $z), new DustParticle(new Color($color[0], $color[1], $color[2])), [$player]);
					}
				}
			}
		}
	}

	public function getTick(): int {
		return 20;
	}

	/**
	 * @param bool $claim
	 * @param string $faction_1
	 * @param string $faction_2
	 * @return array
	 */
	private static function getBorderColor(bool $claim, string $faction_1 = "", string $faction_2 = ""): array {
		if ($claim) {
			if ($faction_1 === $faction_2) {
				return FactionAPI::$border_colors["Own-Faction"];
			} else {
				return FactionAPI::$border_colors["Enemies"];
			}
			// TODO: Add if are allies
		} else {
			return FactionAPI::$border_colors["Wilderness"];
		}
	}
}