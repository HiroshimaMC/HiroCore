<?php

namespace HiroTeam\HiroCore\api;

use pocketmine\permission\Permission;
use pocketmine\permission\PermissionManager;
use pocketmine\utils\Config;
use HiroTeam\HiroCore\Loader;
use HiroTeam\HiroCore\player\instances\rank\Rank;
use HiroTeam\HiroCore\player\HiPlayer;
use HiroTeam\HiroCore\tasks\async\mysql\SubmitQueryMysql;

class RankAPI {

	/** @var string */
	public const DEFAULT_RANK = "PLAYER";

	/** @var Config */
	private static Config $config;

	/** @var array */
	private static array $ranksData = [];

	public static function init(): void {
		self::$config = new Config(Loader::getInstance()->getDataFolder() . "ranks.yml", Config::YAML);

		foreach (self::$config->get("ranks") as $rankData) {
			foreach ($rankData["permissions"] as $permission) PermissionManager::getInstance()->addPermission(new Permission($permission));
			self::$ranksData[$rankData["name"]] = $rankData;
		}
	}

	/**
	 * @param HiPlayer $player
	 * @param string|null $rankName
	 */
	public static function setPlayerRank(HiPlayer $player, ?string $rankName = null): void {
		$rankData = self::$ranksData[strtoupper($rankName)] ?? self::$ranksData[self::DEFAULT_RANK];
		$rank = new Rank(
			$player,
			$rankData["name"],
			$rankData["nametag"],
			$rankData["chat"],
			$rankData["permissions"],
			$rankData["homes_limit"] ?? null,
			$rankData["rtp_cooldown"] ?? null
		);
		$player->setRank($rank);
		$player->setNameTag($rank->getNameFormat());
		foreach ($rank->getPermissions() as $permission) $player->setBasePermission($permission, true);
	}

	/**
	 * @param HiPlayer $player
	 * @param string|null $rankName
	 */
	public static function updatePlayerRank(HiPlayer $player, ?string $rankName = null): void {
		foreach ($player->getRank()->getPermissions() as $permission) $player->unsetBasePermission($permission);
		self::setPlayerRank($player, $rankName);
		$player->getNetworkSession()->syncAvailableCommands();
        $mysql = Loader::getInstance()->getMysql();
        $mysql->executeGeneric('player.rank.update', [
            'playerRank' => $player->getRank()->getName(),
            'xuid' => $player->getXuid()
        ]);
	}

	/**
	 * @param HiPlayer $player
	 */
	public static function updatePlayerNametag(HiPlayer $player): void {
		$player->setNameTag($player->getRank()->getNameFormat());
	}

	/**
	 * @return array
	 */
	public static function getRanksNames(): array {
		return array_keys(self::$ranksData);
	}

	/**
	 * @param string $name
	 * @return bool
	 */
	public static function exist(string $name): bool {
		return isset(self::$ranksData[strtoupper($name)]);
	}
}