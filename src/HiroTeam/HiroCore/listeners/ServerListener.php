<?php

namespace HiroTeam\HiroCore\listeners;

use HiroTeam\HiroCore\HiroCoreMain;
use pocketmine\event\player\PlayerPreLoginEvent;
use pocketmine\event\server\CommandEvent;
use pocketmine\event\server\DataPacketReceiveEvent;
use pocketmine\network\mcpe\protocol\LoginPacket;
use pocketmine\player\PlayerInfo;
use pocketmine\Server;
use pocketmine\utils\TextFormat;
use HiroTeam\HiroCore\api\TranslateAPI;

class ServerListener extends PluginListener {

	/**
	 * @param PlayerPreLoginEvent $event
	 * @handleCancelled
	 */
	public function onPlayerPreLogin(PlayerPreLoginEvent $event): void {
		if (!Server::getInstance()->isWhitelisted($event->getPlayerInfo()->getUsername())) {
			$event->setKickReason(PlayerPreLoginEvent::KICK_REASON_PLUGIN, TranslateAPI::getTranslation(TranslateAPI::DEFAULT_LANGUAGE, "UTILS_WHITELIST_MESSAGE"));
		}
	}

	public function onCommand(CommandEvent $event): void {
		$explode = explode(" ", $event->getCommand());
		$commands = Server::getInstance()->getCommandMap()->getCommands();
		if (isset($commands[$explode[0]])) return;

		foreach ($commands as $key => $value) {
			if (strcasecmp($explode[0], $key) === 0) {
				$explode[0] = $key;
				break;
			}
		}

		$event->setCommand(implode(" ", $explode));
	}

	/**
	 * @param DataPacketReceiveEvent $event
	 * @private LOWEST
	 * @handleCancelled
	 */
	//public function onDataPacketReceive(DataPacketReceiveEvent $event): void {
	//	$packet = $event->getPacket();
	//	if (!$packet instanceof LoginPacket) return;
	//	if (HiroCoreMain::DEV_MODE) return;
	//	$event->getOrigin()->setHandler(new WDPELoginPacketHandler(Server::getInstance(), $event->getOrigin(),
	//		function (PlayerInfo $info) use ($event): void {
	//			(function () use ($info): void {
	//				/** @noinspection PhpUndefinedFieldInspection */
	//				$this->info = $info;
	//				/** @noinspection PhpUndefinedMethodInspection */
	//				$this->getLogger()->info("Player: " . TextFormat::AQUA . $info->getUsername() . TextFormat::RESET);
	//				/** @noinspection PhpUndefinedMethodInspection */
	//				$this->getLogger()->setPrefix($this->getLogPrefix());
	//			})->call($event->getOrigin());
	//		}, function (bool $isAuthenticated, bool $authRequired, ?string $error, ?string $clientPubKey) use ($event): void {
	//			(function () use ($isAuthenticated, $authRequired, $error, $clientPubKey): void {
	//				/** @noinspection PhpUndefinedMethodInspection */
	//				$this->setAuthenticationStatus($isAuthenticated, $authRequired, $error, $clientPubKey);
	//			})->call($event->getOrigin());
	//		}));
	//}
}