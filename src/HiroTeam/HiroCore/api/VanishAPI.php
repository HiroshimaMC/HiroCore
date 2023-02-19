<?php

namespace HiroTeam\HiroCore\api;

use pocketmine\entity\effect\EffectInstance;
use pocketmine\entity\effect\VanillaEffects;
use pocketmine\player\GameMode;
use pocketmine\Server;
use pocketmine\utils\TextFormat;
use HiroTeam\HiroCore\player\HiPlayer;

class VanishAPI {

	/** @var string[] */
	public static array $vanish = [];

	/**
	 * @param HiPlayer $player
	 * @param bool $new
	 */
	public static function vanishPlayer(HiPlayer $player, bool $new = true): void {
		if ($new) self::$vanish[] = $player->getName();

		if ($player->getGamemode() === GameMode::SURVIVAL()) {
			$player->setFlying(true);
			$player->setAllowFlight(true);
		}

		$player->getEffects()->add(new EffectInstance(VanillaEffects::NIGHT_VISION(), 2147483647, 0, false, true));

		$player->setNameTag(TextFormat::GOLD . "[Vanish] " . TextFormat::RESET . $player->getNameTag());

		foreach (Server::getInstance()->getOnlinePlayers() as $onlinePlayer) {
			if ($onlinePlayer instanceof HiPlayer && !$onlinePlayer->hasPermission("mod")) {
				$onlinePlayer->hidePlayer($player);
			}
		}
	}

	/**
	 * @param HiPlayer $player
	 */
	public static function unvanishPlayer(HiPlayer $player): void {
		unset(self::$vanish[array_search($player->getName(), self::$vanish)]);

		if ($player->getGamemode() === GameMode::SURVIVAL()) {
			$player->setFlying(false);
			$player->setAllowFlight(false);
		}

		$player->getEffects()->remove(VanillaEffects::NIGHT_VISION());

		$player->setNameTag(str_replace("[Vanish] ", "", $player->getNameTag()));

		foreach (Server::getInstance()->getOnlinePlayers() as $onlinePlayer) {
			$onlinePlayer->showPlayer($player);
		}
	}

	/**
	 * @param HiPlayer $player
	 * @return bool
	 */
	public static function exist(HiPlayer $player): bool {
		return array_search($player->getName(), self::$vanish);
	}

	/**
	 * @param HiPlayer $player
	 */
	public static function updateVanish(HiPlayer $player): void {
		foreach (self::$vanish as $playerName) {
			$vanishPlayer = Server::getInstance()->getPlayerByPrefix($playerName);
			if ($vanishPlayer instanceof HiPlayer) {
				if (!$player->hasPermission("mod")) {
					$player->hidePlayer($vanishPlayer);
				}
			}
		}
	}
}