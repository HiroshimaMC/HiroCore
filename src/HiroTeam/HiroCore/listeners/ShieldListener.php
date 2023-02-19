<?php

namespace HiroTeam\HiroCore\listeners;

use pocketmine\entity\Entity;
use pocketmine\entity\Living;
use pocketmine\event\entity\EntityDamageByChildEntityEvent;
use pocketmine\event\entity\EntityDamageByEntityEvent;
use pocketmine\event\entity\EntityDamageEvent;
use pocketmine\event\player\PlayerToggleSneakEvent;
use pocketmine\network\mcpe\protocol\types\entity\EntityMetadataFlags;
use pocketmine\world\sound\ItemBreakSound;
use HiroTeam\HiroCore\items\vanilla\combat\Shield;
use HiroTeam\HiroCore\player\HiPlayer;
use HiroTeam\HiroCore\sound\ShieldBlockSound;

class ShieldListener extends PluginListener {

	private array $cooldown;

	/**
	 * @priority MONITOR
	 */
	public function onInteract(PlayerToggleSneakEvent $event): void {
		$event->getPlayer()->getNetworkProperties()->setGenericFlag(EntityMetadataFlags::BLOCKING, $event->isSneaking());
	}

	/**
	 * @priority HIGHEST
	 */
	public function onEntityDamageByEntity(EntityDamageByEntityEvent $event): void {
		$damager = $event->getDamager();
		$entity = $event->getEntity();
		if (!$entity instanceof HiPlayer) return;

		$inventory = $entity->getInventory();
		$offhandInventory = $entity->getOffHandInventory();

		if (!$damager instanceof Entity) return;

		if ($event->canBeReducedByArmor()
			and !isset($this->cooldowns[$entity->getName()])
			and $entity->isSneaking()
			and ($inventory->getItemInHand() instanceof Shield or $offhandInventory->getItem(0) instanceof Shield)
			and $entity->canInteract(($event instanceof EntityDamageByChildEntityEvent ? $event->getChild() : $damager)->getPosition(), 8, 0)
		) {
			$entity->broadcastSound(new ShieldBlockSound);

			$modifiers = [
				$event->getModifier(EntityDamageEvent::MODIFIER_STRENGTH),
				$event->getModifier(EntityDamageEvent::MODIFIER_WEAKNESS),
				$event->getModifier(EntityDamageEvent::MODIFIER_CRITICAL),
				$event->getModifier(EntityDamageEvent::MODIFIER_WEAPON_ENCHANTMENTS)
			];

			$damage = (int)(2 * ($event->getBaseDamage() + array_sum($modifiers)));

			$shield = $offhandInventory->getItem(0);
			if ($shield instanceof Shield) {
				$shield->applyDamage($damage);
				$offhandInventory->setItem(0, $shield);
			} else {
				$shield = $inventory->getItemInHand();
				if ($shield instanceof Shield) {
					$shield->applyDamage($damage);
					$inventory->setItemInHand($shield);
				}
			}

			if ($shield instanceof Shield and $shield->isBroken()) {
				$entity->broadcastSound(new ItemBreakSound);
			}

			if (!$event instanceof EntityDamageByChildEntityEvent and $damager instanceof Living) {
				$damagerPos = $damager->getPosition();
				$entityPos = $entity->getPosition();
				$deltaX = $damagerPos->x - $entityPos->x;
				$deltaZ = $damagerPos->z - $entityPos->z;
				$damager->knockBack($deltaX, $deltaZ, 0.8);
			}

			$event->cancel();
		}
	}
}