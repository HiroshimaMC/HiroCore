<?php



namespace HiroTeam\HiroCore\libs\muqsit\simplepackethandler;

use InvalidArgumentException;
use HiroTeam\HiroCore\libs\muqsit\simplepackethandler\interceptor\IPacketInterceptor;
use HiroTeam\HiroCore\libs\muqsit\simplepackethandler\interceptor\PacketInterceptor;
use HiroTeam\HiroCore\libs\muqsit\simplepackethandler\monitor\IPacketMonitor;
use HiroTeam\HiroCore\libs\muqsit\simplepackethandler\monitor\PacketMonitor;
use pocketmine\event\EventPriority;
use pocketmine\plugin\Plugin;
use HiroTeam\HiroCore\libs\PluginLib;

final class SimplePacketHandler extends PluginLib {

	public static function createInterceptor(Plugin $registerer, int $priority = EventPriority::NORMAL, bool $handleCancelled = false): IPacketInterceptor {
		if ($priority === EventPriority::MONITOR) {
			throw new InvalidArgumentException("Cannot intercept packets at MONITOR priority");
		}
		return new PacketInterceptor($registerer, $priority, $handleCancelled);
	}

	public static function createMonitor(Plugin $registerer, bool $handleCancelled = false): IPacketMonitor {
		return new PacketMonitor($registerer, $handleCancelled);
	}
}