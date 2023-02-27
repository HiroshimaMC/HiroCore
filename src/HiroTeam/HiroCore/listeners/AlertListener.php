<?php

namespace HiroTeam\HiroCore\listeners;

use HiroTeam\HiroCore\HiroCoreMain;
use pocketmine\event\entity\EntityDamageByEntityEvent;
use pocketmine\event\entity\EntityDamageEvent;
use pocketmine\event\player\PlayerDeathEvent;
use pocketmine\event\player\PlayerJoinEvent;
use pocketmine\event\player\PlayerQuitEvent;
use pocketmine\event\server\DataPacketReceiveEvent;
use pocketmine\network\mcpe\protocol\LoginPacket;
use pocketmine\network\mcpe\protocol\ProtocolInfo;
use HiroTeam\HiroCore\api\TranslateAPI;
use HiroTeam\HiroCore\player\HiPlayer;
use pocketmine\Server;

class AlertListener extends PluginListener {

	/**
	 * @param DataPacketReceiveEvent $event
	 * @priority HIGHEST
	 */
	public function onDataPacketReceive(DataPacketReceiveEvent $event): void {
		$player = $event->getOrigin()->getPlayer();
		$packet = $event->getPacket();
		if ($packet instanceof LoginPacket && $player instanceof HiPlayer) {
			if ($packet->protocol < ProtocolInfo::CURRENT_PROTOCOL) {
				// OUTDATED CLIENT
				$player->kick("Outdated Client", TranslateAPI::getTranslation(TranslateAPI::DEFAULT_LANGUAGE, "ALERT_OUTDATED_CLIENT"));
				$event->cancel();
				return;
			} elseif ($packet->protocol > ProtocolInfo::CURRENT_PROTOCOL) {
				// OUTDATED SERVER
				$player->kick("Outdated Server", TranslateAPI::getTranslation(TranslateAPI::DEFAULT_LANGUAGE, "ALERT_OUTDATED_SERVER"));
				$event->cancel();
			}
		}
	}

	/**
	 * @param PlayerJoinEvent $event
	 * @priority HIGHEST
	 */
	public function onPlayerJoin(PlayerJoinEvent $event): void {
		$player = $event->getPlayer();
		$event->setJoinMessage("");
        Server::getInstance()->broadcastTip("§a+ " . $player->getName() . " +");
	}

	/**
	 * @param PlayerQuitEvent $event
	 * @priority HIGHEST
	 */
	public function onPlayerQuit(PlayerQuitEvent $event): void {
		$event->setQuitMessage("");
        Server::getInstance()->broadcastTip("§c- " . $event->getPlayer()->getName() . " -");
	}

	/**
	 * @param PlayerDeathEvent $event
	 * @priority HIGHEST
	 */
	public function onPlayerDeath(PlayerDeathEvent $event): void {
		$player = $event->getPlayer();
		if (!$player instanceof HiPlayer) return;

		$cause = $player->getLastDamageCause();

		$deathMessage = match ($cause->getCause()) {
			EntityDamageEvent::CAUSE_CONTACT => "DEATH_CAUSE_CONTACT",
			EntityDamageEvent::CAUSE_ENTITY_ATTACK => "DEATH_CAUSE_ENTITY_ATTACK",
			EntityDamageEvent::CAUSE_PROJECTILE => "DEATH_CAUSE_PROJECTILE",
			EntityDamageEvent::CAUSE_SUFFOCATION => "DEATH_CAUSE_SUFFOCATION",
			EntityDamageEvent::CAUSE_FALL => "DEATH_CAUSE_FALL",
			EntityDamageEvent::CAUSE_FIRE => "DEATH_CAUSE_FIRE",
			EntityDamageEvent::CAUSE_FIRE_TICK => "DEATH_CAUSE_FIRE_TICK",
			EntityDamageEvent::CAUSE_LAVA => "DEATH_CAUSE_LAVA",
			EntityDamageEvent::CAUSE_DROWNING => "DEATH_CAUSE_DROWNING",
			EntityDamageEvent::CAUSE_BLOCK_EXPLOSION, EntityDamageEvent::CAUSE_ENTITY_EXPLOSION => "DEATH_CAUSE_EXPLOSION",
			EntityDamageEvent::CAUSE_VOID => "DEATH_CAUSE_VOID",
			EntityDamageEvent::CAUSE_SUICIDE => "DEATH_CAUSE_SUICIDE",
			EntityDamageEvent::CAUSE_MAGIC => "DEATH_CAUSE_MAGIC",
			default => "DEATH_CAUSE_DEFAULT"
		};

		$targetName = $player->getName();
		$killerName = "Unknown";
		if ($cause instanceof EntityDamageByEntityEvent) {
			$killer = $cause->getDamager();
			if ($killer instanceof HiPlayer) {
				$killerName = $killer->getName();
			} else {
				$killerName = "Unknown";
			}
		}

		$event->setDeathMessage("");
		HiroCoreMain::getInstance()->broadcastMessage($deathMessage, ["target" => $targetName, "killer" => $killerName]);
	}
}