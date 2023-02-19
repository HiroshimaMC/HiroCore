<?php



namespace HiroTeam\HiroCore\libs\muqsit\invmenu;

use HiroTeam\HiroCore\libs\muqsit\invmenu\session\PlayerManager;
use HiroTeam\HiroCore\libs\muqsit\invmenu\type\InvMenuTypeRegistry;
use pocketmine\plugin\Plugin;
use pocketmine\Server;
use HiroTeam\HiroCore\libs\PluginLib;
use HiroTeam\HiroCore\Loader;

final class InvMenuHandler extends PluginLib {

	private static ?Plugin $registrant = null;

	private static InvMenuTypeRegistry $type_registry;

	private static PlayerManager $player_manager;

	public function onEnable(Loader $loader): void {
		self::$registrant = $loader;
		self::$type_registry = new InvMenuTypeRegistry();
		self::$player_manager = new PlayerManager(self::getRegistrant());
		Server::getInstance()->getPluginManager()->registerEvents(new InvMenuEventHandler(self::getPlayerManager()), $loader);
	}

	public static function getRegistrant(): Plugin {
		return self::$registrant;
	}

	public static function getTypeRegistry(): InvMenuTypeRegistry {
		return self::$type_registry;
	}

	public static function getPlayerManager(): PlayerManager {
		return self::$player_manager;
	}
}