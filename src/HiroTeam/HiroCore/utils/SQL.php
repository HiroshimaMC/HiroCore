<?php

namespace HiroTeam\HiroCore\utils;

use HiroTeam\HiroCore\Loader;
use mysqli;
use SQLite3;

class SQL {

	public static function init(): void {
		$mysqli = self::getMysqli();
		$mysqli->query("CREATE TABLE IF NOT EXISTS players (xuid VARCHAR(255) NOT NULL PRIMARY KEY, uuid VARCHAR(255), username VARCHAR(255), ip VARCHAR(255), lang VARCHAR(10), money BIGINT, kills INTEGER, deaths INTEGER, `rank` VARCHAR(255), faction_name VARCHAR(255) DEFAULT NULL, faction_rank VARCHAR(30) DEFAULT NULL, inventory TEXT, armorInventory TEXT, ecInventory TEXT, offHandInventory TEXT, kitCooldown INTEGER, createdAt DATETIME);");
		$mysqli->query("CREATE TABLE IF NOT EXISTS factions (name VARCHAR(255) PRIMARY KEY, members VARCHAR(255), description TEXT, power INTEGER, kills INTEGER, deaths INTEGER, allies VARCHAR(255) DEFAULT NULL, max_players INTEGER, max_homes INTEGER, max_claims INTEGER, createdAt DATETIME);");


		$mysqli->close();

		$sqlite = self::getSQLite();
		$sqlite->query("CREATE TABLE IF NOT EXISTS homes (id INTEGER PRIMARY KEY AUTOINCREMENT NOT NULL, xuid TEXT, username TEXT, name TEXT, x FLOAT, y FLOAT, z FLOAT, worldName TEXT);");
		$sqlite->query("CREATE TABLE IF NOT EXISTS factions_homes (id INTEGER PRIMARY KEY AUTOINCREMENT NOT NULL, faction TEXT, name TEXT, x INT, y INT, z INT, worldName TEXT);");
		$sqlite->query("CREATE TABLE IF NOT EXISTS factions_claims (id INTEGER PRIMARY KEY AUTOINCREMENT NOT NULL, faction TEXT, chunkX INT, chunkZ INT, world TEXT);");
		$sqlite->close();
	}

	public static function getMysqli(): mysqli {
		return new mysqli("mysql-willydugang.alwaysdata.net", "212848", "kbki2479", "willydugang_hiroshima", 3306);
	}

	public static function getSQLite(?string $path = null): SQLite3 {
        if (empty($path)){
            $path = Loader::getInstance()->getDataFolder() . 'databases/database.db';
        }
        return new SQLite3($path);
	}
}
