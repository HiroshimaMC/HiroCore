<?php

namespace HiroTeam\HiroCore\utils;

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
}