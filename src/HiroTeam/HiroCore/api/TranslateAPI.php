<?php

namespace HiroTeam\HiroCore\api;

use HiroTeam\HiroCore\Loader;
use HiroTeam\HiroCore\player\HiPlayer;
use HiroTeam\HiroCore\resources\Resources;
use pocketmine\command\CommandSender;
use pocketmine\utils\Config;
use HiroTeam\HiroCore\player\BasePlayer;
use Webmozart\PathUtil\Path;

class TranslateAPI {

	/** @var string */
	public const DEFAULT_LANGUAGE = 'fr_FR';

	/** @var Config[] */
	private static array $languages = [];

	public static function init(): void
    {
        $dir = Resources::getResourcesPath() . "../langs/";
		foreach (scandir($dir) as $file) {
            if (in_array($file, ['.', '..'])) continue;
			if (str_ends_with($file, '.ini')){
                $key = substr($file, 0, -4);
                self::$languages[$key] = new Config($dir . $file, Config::CNF);
            }
		}
	}

	/**
	 * @param string $language
	 * @return bool
	 */
	public static function exists(string $language): bool {
		return isset(self::$languages[$language]);
	}

	/**
	 * @param string $language
	 * @return Config
	 */
	private static function getLang(string $language): Config {
		return self::$languages[$language] ?? self::$languages[self::DEFAULT_LANGUAGE];
	}

	/**
	 * @param string $language
	 * @param string $key
	 * @param array $vars
	 * @return string
	 */
	public static function getTranslation(string $language, string $key, array $vars = []): string {
		$sentence = self::getLang($language)->getNested($key) ?? '§cTranslation not found: ' . $key;
		return self::replace($sentence, $vars);
	}

	/**
	 * @param CommandSender $sender
	 * @param string $key
	 * @param array $vars
	 * @return string
	 */
	public static function translateSender(CommandSender $sender, string $key, array $vars = []): string {
		if($sender instanceof BasePlayer) {
			return self::getTranslation($sender->getLang(), $key, $vars);
		}
		return self::getTranslation(self::DEFAULT_LANGUAGE, $key, $vars);
	}

	/**
	 * @param string $message
	 * @param array $vars
	 * @return string
	 */
	private static function replace(string $message, array $vars = []): string {
		$defaults = [
			"line" => "\n",
			"PREFIX" => "§9[§eWapy§9] §e§l»§r§f",
			"FORM_PREFIX" => "§9§l»§r§f",
			"ALERT" => "§9[§e§l!!!§r§9] §e§l»§r§f",
			"INFO" => "§9[§e§l!§r§9] §e§l»§r§f"
		];
		$vars = array_merge($vars, $defaults);
		foreach ($vars as $key => $value) {
			$message = str_replace('{' . $key . '}', $value, $message);
		}
		return $message;
	}

	/**
	 * @param CommandSender $sender
	 * @param string $key
	 * @param array $vars
	 */
	public static function sendTranslatedMessage(CommandSender $sender, string $key, array $vars = []): void {
		$lang = $sender instanceof BasePlayer ? $sender->getLang() : self::DEFAULT_LANGUAGE;
		$sender->sendMessage(self::getTranslation($lang, $key, $vars));
	}

    /**
     * @param CommandSender $sender
     * @param string $key
     * @param array $vars
     */
    public static function sendTranslatedTip(CommandSender $sender, string $key, array $vars = []): void {
        if ($sender instanceof HiPlayer){
            $sender->sendTip(self::getTranslation($sender->getLang(), $key, $vars));
        }
    }
}