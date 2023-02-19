<?php

namespace HiroTeam\HiroCore\api;

use Closure;
use pocketmine\Server;
use HiroTeam\HiroCore\player\instances\home\Home;
use HiroTeam\HiroCore\player\HiPlayer;
use HiroTeam\HiroCore\tasks\async\sqlite\FindManySqlite;
use HiroTeam\HiroCore\tasks\async\sqlite\SubmitQuerySqlite;

class HomeAPI {

	/**
	 * @param HiPlayer $player
	 */
	public static function setDefaultData(HiPlayer $player): void {
		new FindManySqlite("SELECT * FROM homes WHERE xuid LIKE '" . $player->getXuid() . "';", function (?array $rows) use ($player) {
			if (is_null($rows)) return;

			$homes = [];
			foreach ($rows as $data) {
				if (!Server::getInstance()->getWorldManager()->loadWorld($data["worldName"])) {
					new SubmitQuerySqlite("DELETE FROM homes WHERE xuid LIKE '" . $player->getXuid() . "' AND name LIKE '" . $data["name"] . "';");
					continue;
				}

				$homes[] = new Home($data["name"], $data["x"], $data["y"], $data["z"], $data["worldName"]);
			}

			$player->setHomes($homes);
		});
	}

	/**
	 * @param string $username
	 * @param Closure $closure
	 */
	public static function getPlayerHomes(string $username, Closure $closure): void {
		new FindManySqlite("SELECT * FROM homes WHERE username LIKE '$username';", function (?array $rows) use ($closure, $username) {
			if (is_null($rows)) {
				$closure([]);
				return;
			}

			$homes = [];
			foreach ($rows as $data) {
				if (!Server::getInstance()->getWorldManager()->loadWorld($data["worldName"])) {
					new SubmitQuerySqlite("DELETE FROM homes WHERE username LIKE '" . $username . "' AND name LIKE '" . $data["name"] . "';");
					continue;
				}

				$homes[] = new Home($data["name"], $data["x"], $data["y"], $data["z"], $data["worldName"]);
			}

			$closure($homes);
		});
	}

	/**
	 * @param string $username
	 * @param string $home
	 * @param Closure $closure
	 */
	public static function getPlayerHome(string $username, string $home, Closure $closure): void {
		new FindManySqlite("SELECT * FROM homes WHERE username LIKE '$username' AND name LIKE '$home'", function (?array $rows) use ($closure, $username) {
			if (is_null($rows)) {
				$closure(null);
				return;
			}

			if (!Server::getInstance()->getWorldManager()->loadWorld($rows["worldName"])) {
				new SubmitQuerySqlite("DELETE FROM homes WHERE username LIKE '" . $username . "' AND name LIKE '" . $rows["name"] . "';");
				$closure(null);
				return;
			}

			$closure(new Home($rows["name"], $rows["x"], $rows["y"], $rows["z"], $rows["worldName"]));
		});
	}

	/**
	 * @param string $username
	 * @param string $home
	 */
	public static function deletePlayerHome(string $username, string $home): void {
		new SubmitQuerySqlite("DELETE FROM homes WHERE username LIKE '" . $username . "' AND name LIKE '" . $home . "';");
	}
}