<?php

namespace HiroTeam\HiroCore\utils;

use HiroTeam\HiroCore\Loader;
use SQLite3;

class SQL {

    public static function init(): void {
        $sqlite = self::getSQLite();
        $sqlite->query("CREATE TABLE IF NOT EXISTS homes (id INTEGER PRIMARY KEY AUTOINCREMENT NOT NULL, xuid TEXT, username TEXT, name TEXT, x FLOAT, y FLOAT, z FLOAT, worldName TEXT);");
        $sqlite->query("CREATE TABLE IF NOT EXISTS factions_homes (id INTEGER PRIMARY KEY AUTOINCREMENT NOT NULL, faction TEXT, name TEXT, x INT, y INT, z INT, worldName TEXT);");
        $sqlite->query("CREATE TABLE IF NOT EXISTS factions_claims (id INTEGER PRIMARY KEY AUTOINCREMENT NOT NULL, faction TEXT, chunkX INT, chunkZ INT, world TEXT);");
        $sqlite->close();
    }

    public static function getSQLite(?string $path = null): SQLite3 {
        if (empty($path)){
            $path = Loader::getInstance()->getDataFolder() . 'databases/database.db';
        }
        return new SQLite3($path);
    }
}