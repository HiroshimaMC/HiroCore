<?php

namespace HiroTeam\HiroCore\api;

use HiroTeam\HiroCore\player\HiPlayer;
use HiroTeam\HiroCore\tasks\async\mysql\FindOneMysql;
use HiroTeam\HiroCore\tasks\async\mysql\SubmitQueryMysql;
use HiroTeam\HiroCore\utils\Utils;

class PlayerAPI {

	/** @var int */
	public const DEFAULT_MONEY = 1000;

	/**
	 * @param HiPlayer $player
	 */
	public static function setDefaultData(HiPlayer $player): void {
		$player->setImmobile(true);

		new FindOneMysql("SELECT * FROM players WHERE xuid LIKE '" . $player->getXuid() . "';", function (?array $rows) use ($player) {
			if (is_null($rows)) {
				$rows = [
					"username" => $player->getName(),
					"xuid" => $player->getXuid(),
					"uuid" => $player->getUniqueId()->toString(),
					"ip" => $player->getNetworkSession()->getIp(),
					"money" => self::DEFAULT_MONEY,
					"lang" => TranslateAPI::exists($player->getLocale()) ? $player->getLocale() : TranslateAPI::DEFAULT_LANGUAGE,
					"kills" => 0,
					"deaths" => 0,
					"rank" => RankAPI::DEFAULT_RANK,
					"faction_name" => null,
					"faction_rank" => null,
					"inventory" => base64_encode(serialize(Utils::serializeInventoryContent($player->getInventory(), true))),
					"armorInventory" => base64_encode(serialize(Utils::serializeInventoryContent($player->getArmorInventory(), true))),
					"ecInventory" => base64_encode(serialize(Utils::serializeInventoryContent($player->getEnderInventory(), true))),
					"offHandInventory" => base64_encode(serialize(Utils::serializeInventoryContent($player->getOffHandInventory(), true))),
					"kitCooldown" => 0
				];

				new SubmitQueryMysql(
					"INSERT INTO players VALUES (
                            '" . $rows["xuid"] . "', 
                            '" . $rows["uuid"] . "', 
                            '" . $rows["username"] . "', 
                            '" . $rows["ip"] . "', 
                            '" . $rows["lang"] . "', 
                            '" . $rows["money"] . "', 
                            '" . $rows["kills"] . "', 
                            '" . $rows["deaths"] . "', 
                            '" . $rows["rank"] . "', 
                            '" . $rows["faction_name"] . "', 
                            '" . $rows["faction_rank"] . "', 
                            '" . $rows["inventory"] . "', 
                            '" . $rows["armorInventory"] . "', 
                            '" . $rows["ecInventory"] . "', 
                            '" . $rows["offHandInventory"] . "',
                            '" . $rows["kitCooldown"] . "',
                            '" . date("Y-m-d H:i:s") . "'
                            );");
			}

			/*foreach (AchievementsFactory::getAchievements() as $achievement) {
				new FindOneMysql("SELECT * FROM achievement_" . strtolower($achievement["name"]) . " WHERE xuid LIKE '" . $player->getXuid() . "';", function (?array $rows) use ($player, $achievement) {
					if (is_null($rows)) {
						$rows = [
							"xuid" => $player->getXuid(),
							"username" => $player->getName(),
							"objective" => $achievement["objective"],
							"advance" => 0,
							"completed" => 0,
							"extradata" => isset($achievement["extradata"]) ? json_encode($achievement["extradata"]) : null
						];

						new SubmitQueryMysql("INSERT INTO achievement_" . strtolower($achievement["name"]) . " VALUES (
								'" . $rows["xuid"] . "',
								'" . $rows["username"] . "',
								'" . $rows["objective"] . "',
								'" . $rows["advance"] . "', 
								'" . $rows["completed"] . "',
								'" . $rows["extradata"] . "'
								);");
					}

					$player->addAchievement(new Achievement($player, (int)$achievement["id"], $achievement["name"], (int)$rows["objective"], (int)$rows["advance"], (bool)$rows["completed"], $rows["extradata"]));
				});
			}*/

			$player->setMoney($rows["money"]);
			$player->setLang($rows["lang"]);
			$player->setKills($rows["kills"]);
			$player->setDeaths($rows["deaths"]);

			RankAPI::setPlayerRank($player, $rows["rank"]);

			FactionAPI::initPlayer($player, $rows["faction_name"], $rows["faction_rank"]);

			self::initPlayerInventory($player, $rows);

			$player->isInitialized = true;
			$player->setKitCooldown($rows["kitCooldown"], true);
			$player->setImmobile(false);

			$player->getNetworkSession()->syncAvailableCommands();
		});
	}

	/**
	 * @param HiPlayer $player
	 * @param array $row
	 */
	private static function initPlayerInventory(HiPlayer $player, array $row): void {
		$player->getInventory()?->clearAll();
		if ($row["inventory"]) $player->getInventory()->setContents(Utils::unserializeInventoryContent(unserialize(base64_decode($row["inventory"]))));


		$player->getArmorInventory()?->clearAll();
		if ($row["armorInventory"]) $player->getArmorInventory()->setContents(Utils::unserializeInventoryContent(unserialize(base64_decode($row["armorInventory"]))));


		$player->getEnderInventory()?->clearAll();
		if ($row["ecInventory"]) $player->getEnderInventory()->setContents(Utils::unserializeInventoryContent(unserialize(base64_decode($row["ecInventory"]))));


		$player->getOffHandInventory()?->clearAll();
		if ($row["offHandInventory"]) $player->getOffHandInventory()->setContents(Utils::unserializeInventoryContent(unserialize(base64_decode($row["offHandInventory"]))));
	}

	/**
	 * @param HiPlayer $player
	 */
	public static function updateMoney(HiPlayer $player): void {
		new SubmitQueryMysql("UPDATE players SET money='" . $player->getMoney() . "' WHERE xuid LIKE '" . $player->getXuid() . "';");
	}

	/**
	 * @param HiPlayer $player
	 */
	public static function saveOnePlayer(HiPlayer $player): void {
		$xuid = $player->getXuid();
		$lang = $player->getLang();
		$money = $player->getMoney();
		$deaths = $player->getDeaths();
		$kills = $player->getKills();

		$inventory = base64_encode(serialize(Utils::serializeInventoryContent($player->getInventory(), true)));
		$armorInventory = base64_encode(serialize(Utils::serializeInventoryContent($player->getArmorInventory(), true)));
		$ecInventory = base64_encode(serialize(Utils::serializeInventoryContent($player->getEnderInventory(), true)));
		$offHandInventory = base64_encode(serialize(Utils::serializeInventoryContent($player->getOffHandInventory(), true)));

		$factionName = $player->getFactionName();
		$factionRank = $player->getFactionRank();

		new SubmitQueryMysql("UPDATE players SET lang='$lang', money='$money', kills='$kills', deaths='$deaths', faction_name='$factionName', faction_rank='$factionRank', inventory='$inventory', armorInventory='$armorInventory', ecInventory='$ecInventory', offHandInventory='$offHandInventory' WHERE xuid LIKE '$xuid'");
	}


}