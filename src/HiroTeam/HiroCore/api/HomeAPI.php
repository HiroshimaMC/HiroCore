<?php

namespace HiroTeam\HiroCore\api;

use Closure;
use HiroTeam\HiroCore\Loader;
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
        $mysql = Loader::getInstance()->getMysql();
        $mysql->executeSelect('player.home.getAllByPlayer', ['playerName' => $player->getName()], function (array $results) use ($player){
            $homes = [];
            foreach ($results as $data) {
                if (!Server::getInstance()->getWorldManager()->loadWorld($data["worldName"])) {
                    //new SubmitQuerySqlite("DELETE FROM homes WHERE xuid LIKE '" . $player->getXuid() . "' AND name LIKE '" . $data["name"] . "';");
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
        $mysql = Loader::getInstance()->getMysql();
        $mysql->executeSelect('player.home.getAllByPlayer', ['playerName' => $username], function ($results) use ($closure, $username){
            if (empty($results)){
                $closure([]);
                return;
            }
            $homes = [];
            foreach ($results as $data) {
                if (!Server::getInstance()->getWorldManager()->loadWorld($data["worldName"])) {
                    //new SubmitQuerySqlite("DELETE FROM homes WHERE username LIKE '" . $username . "' AND name LIKE '" . $data["name"] . "';");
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
        $mysql = Loader::getInstance()->getMysql();
        $mysql->executeSelect('player.home.get', ['homeName' => $home, 'playerName' => $username],
            function (array $results) use ($closure, $username){
                if (empty($results)){
                    $closure(null);
                    return;
                }
                $row = $results[0];
                if (!Server::getInstance()->getWorldManager()->loadWorld($row["worldName"])) {
                   // new SubmitQuerySqlite("DELETE FROM homes WHERE username LIKE '" . $username . "' AND name LIKE '" . $row["name"] . "';");
                    $closure(null);
                    return;
                }
                $closure(new Home($row["name"], $row["x"], $row["y"], $row["z"], $row["worldName"]));
            }
        );
	}

	/**
	 * @param string $username
	 * @param string $home
	 */
	public static function deletePlayerHome(string $username, string $home): void {
        $mysql = Loader::getInstance()->getMysql();
        $mysql->executeGeneric('player.home.del', [
            'playerName' => $username,
            'homeName' => $home,
            'serverName' => Loader::SERVER_NAME
        ]);
	}
}