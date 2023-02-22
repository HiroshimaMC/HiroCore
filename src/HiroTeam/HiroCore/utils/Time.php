<?php

namespace HiroTeam\HiroCore\utils;

class Time {

	public static function getTimeBefore($hoursOfTask): array {
		$hourMinute = explode(":", date('H:i', time()));
		$hour = intval($hourMinute[0]);
		$minute = intval($hourMinute[1]);
		if ($hoursOfTask > $hour) {
			$hourMinute[0] = ($hoursOfTask - $hour) - 1;
			$hourMinute[1] = 60 - $minute;
		} elseif ($hoursOfTask === $hour) {
			$hourMinute[0] = 24 - ($hoursOfTask - $hour) - 1;
			$hourMinute[1] = 60 - $minute;
		} else {
			$hourMinute[0] = 24 - ($hour - $hoursOfTask) - 1;
			$hourMinute[1] = 60 - $minute;
		}
		return $hourMinute;
	}

	public static function timeToHourMinuteSecond(int $time): array {
		$hourMinuteSecond = explode(":", gmdate("H:i:s", $time));
		return [
			'hours' => $hourMinuteSecond[0],
			'minutes' => $hourMinuteSecond[1],
			'seconds' => $hourMinuteSecond[2]
		];
	}

	public static function getRemainTime(int $time): array {
		$seconds = $time - time();
		$minutes = $seconds / 60;
		$hours = $minutes / 60;
		$days = $hours / 24;

		return ["s" => floor($seconds % 60), "m" => floor($minutes % 60), "h" => floor($hours % 24), "d" => floor($days)];
	}

    public static function getMicroTime(): int
    {
        $mt = explode(' ', microtime());
        $mt = ((int)$mt[1]) * 1000 + ((int)round($mt[0] * 1000));
        return $mt;
    }
}