<?php

namespace HiroTeam\HiroCore\utils;

use HiroTeam\HiroCore\Loader;
use pocketmine\world\Position;

class Format {

	/**
	 * @param string $text
	 * @return string
	 */
	public static function clean(string $text): string {
		$text = str_replace(' ', '-', $text);
		$text = preg_replace('/[^A-Za-z0-9\-]/', '', $text);

		return preg_replace('/-+/', '-', $text);
	}

	/**
	 * @param string $text
	 * @return bool
	 */
	public static function alphanum(string $text): bool {
		return ctype_alnum($text);
	}

    public static function formatPosition(Position $position, bool $round = true, bool $advanced = false): string{
        $x = $round ? $position->getFloorX() : $position->getX();
        $y = $round ? $position->getFloorY() : $position->getY();
        $z = $round ? $position->getFloorZ() : $position->getZ();
        $worldName = $position->getWorld()->getFolderName();
        $formatPosition = "$x:$y:$z:$worldName";
        if ($advanced)
            $formatPosition .= Loader::SERVER_NAME;
        return $formatPosition;
    }

    public static function itemNameToIdentifier(string $name){
        $name = strtolower($name);
        $name = str_replace(" ", "_", $name);
        return $name;
    }
}