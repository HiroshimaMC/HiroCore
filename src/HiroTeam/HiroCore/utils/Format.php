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

    public static function formatMoney(int $amount): string {
        $suffixes = ['', 'k', 'm', 'b', 't', 'q', 'qi', 'sx', 'sp', 'o', 'n', 'd', 'ud', 'dd', 'td', 'qd'];
        $suffixIndex = 0;
        while($amount >= 1000 && $suffixIndex < count($suffixes) - 1) {
            $amount /= 1000;
            $suffixIndex++;
        }
        $formattedAmount = number_format($amount, 2);
        $suffix = $suffixes[$suffixIndex];
        return $formattedAmount . $suffix;
    }


    public static function alignTextRight(string $text): string {
        $lines = explode("\n", $text);
        $maxLineLength = max(array_map('strlen', $lines));
        foreach ($lines as &$line) {
            if (str_contains($line, '%%%%')){
                $strLength = strlen($line) - 3;
            } else {
                $strLength = strlen($line);
            }
            $line = str_repeat(' ', $maxLineLength - $strLength) . $line;
        }
        return implode("\n", $lines);
    }



}