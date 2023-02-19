<?php

namespace HiroTeam\HiroCore\entities\normal;

use pocketmine\block\utils\TreeType;
use pocketmine\entity\Attribute;
use pocketmine\entity\Entity;
use pocketmine\entity\EntitySizeInfo;
use pocketmine\event\entity\EntityDamageByEntityEvent;
use pocketmine\event\entity\EntityDamageEvent;
use pocketmine\event\entity\EntityRegainHealthEvent;
use pocketmine\math\Vector3;
use pocketmine\nbt\tag\CompoundTag;
use pocketmine\network\mcpe\protocol\ActorEventPacket;
use pocketmine\network\mcpe\protocol\AddActorPacket;
use pocketmine\network\mcpe\protocol\SetActorLinkPacket;
use pocketmine\network\mcpe\protocol\types\ActorEvent;
use pocketmine\network\mcpe\protocol\types\entity\Attribute as NetworkAttribute;
use pocketmine\network\mcpe\protocol\types\entity\EntityIds;
use pocketmine\network\mcpe\protocol\types\entity\EntityLink;
use pocketmine\network\mcpe\protocol\types\entity\EntityMetadataFlags;
use pocketmine\network\mcpe\protocol\types\entity\EntityMetadataProperties;
use pocketmine\network\mcpe\protocol\types\entity\IntMetadataProperty;
use pocketmine\player\Player;
use pocketmine\Server;
use HiroTeam\HiroCore\items\vanilla\Boat as BoatItem;

//TODO: Finish (https://github.com/presentkim-pm/Boat)
class Boat extends Entity {

	public const TAG_WOOD_ID = "WoodID";

	public const ACTION_ROW_RIGHT = 128;
	public const ACTION_ROW_LEFT = 129;

	protected $gravity = 0.0;

	protected $drag = 0.1;

	public ?Entity $rider = null;

	protected function getInitialSizeInfo(): EntitySizeInfo {
		return new EntitySizeInfo(0.445, 1.4);
	}

	public static function getNetworkTypeId(): string {
		return EntityIds::BOAT;
	}

	protected function initEntity(CompoundTag $nbt): void {
		parent::initEntity($nbt);
		$woodId = $nbt->getInt(self::TAG_WOOD_ID, TreeType::OAK()->id());
		if ($woodId > 5 || $woodId < 0) $woodId = TreeType::OAK()->id();
		$this->setWoodId($woodId);
		$this->setMaxHealth(4);
		$this->getNetworkProperties()->setGenericFlag(EntityMetadataFlags::STACKABLE, true);
	}

	public function saveNBT(): CompoundTag {
		$nbt = parent::saveNBT();
		$nbt->setInt(self::TAG_WOOD_ID, $this->getWoodId());
		return $nbt;
	}

	public function getWoodId(): int {
		/** @var IntMetadataProperty $tag */
		$tag = $this->getNetworkProperties()->getAll()[EntityMetadataProperties::VARIANT];
		return $tag->getValue();
	}

	public function setWoodId(int $woodId): void {
		$this->getNetworkProperties()->setInt(EntityMetadataProperties::VARIANT, $woodId);
	}

	public function attack(EntityDamageEvent $source): void {
		parent::attack($source);
		if ($source->isCancelled()) return;
		Server::getInstance()->broadcastPackets($this->getViewers(), [ActorEventPacket::create($this->id, ActorEvent::HURT_ANIMATION, 0)]);
	}

	protected function sendSpawnPacket(Player $player): void {
		$player->getNetworkSession()->sendDataPacket(AddActorPacket::create(
			$this->getId(), //TODO: actor unique ID
			$this->getId(),
			static::getNetworkTypeId(),
			$this->location->asVector3(),
			$this->getMotion(),
			$this->location->pitch,
			$this->location->yaw,
			$this->location->yaw, //TODO: head yaw
			array_map(function (Attribute $attr): NetworkAttribute {
				return new NetworkAttribute($attr->getId(), $attr->getMinValue(), $attr->getMaxValue(), $attr->getValue(), $attr->getDefaultValue());
			}, $this->attributeMap->getAll()),
			$this->getAllNetworkData(),
			$this->rider ? [new EntityLink($this->id, $this->rider->getId(), EntityLink::TYPE_RIDER, true, true)] : []
		));
	}

	public function kill(): void {
		parent::kill();
		if ($this->lastDamageCause instanceof EntityDamageByEntityEvent) {
			$damager = $this->lastDamageCause->getDamager();
			if ($damager instanceof Player and $damager->isCreative()) {
				return;
			}
		}
		foreach ($this->getDrops() as $item) {
			$this->getWorld()->dropItem($this->getPosition(), $item);
		}
	}

	public function onUpdate(int $currentTick): bool {
		if ($this->closed) return false;

		if ($this->getHealth() < $this->getMaxHealth() && $currentTick % 10 == 0) {
			$this->heal(new EntityRegainHealthEvent($this, 1, EntityRegainHealthEvent::CAUSE_REGEN));
		}

		return parent::onUpdate($currentTick);
	}

	public function getDrops(): array {
		return [
			new BoatItem($this->getWoodId(), TreeType::getAll()[$this->getWoodId()])
		];
	}

	public function canLink(Entity $rider): bool {
		return $this->rider === null;
	}

	public function link(Entity $rider): bool {
		if ($this->rider !== null) return false;
		$rider->getNetworkProperties()->setGenericFlag(EntityMetadataFlags::RIDING, true);
		$rider->getNetworkProperties()->setVector3(EntityMetadataProperties::RIDER_SEAT_POSITION, new Vector3(0, 1, 0));
		$rider->getNetworkProperties()->setByte(EntityMetadataProperties::RIDER_ROTATION_LOCKED, true);
		$rider->getNetworkProperties()->setFloat(EntityMetadataProperties::RIDER_MAX_ROTATION, 90);
		$rider->getNetworkProperties()->setFloat(EntityMetadataProperties::RIDER_MIN_ROTATION, -90);

		Server::getInstance()->broadcastPackets($this->getViewers(), [
			SetActorLinkPacket::create(new EntityLink($this->id, $rider->getId(), EntityLink::TYPE_RIDER, true, true))
		]);

		$this->rider = $rider;
		return true;
	}

	public function unlink(Entity $rider): bool {
		if ($this->rider !== $rider) return false;
		$rider->getNetworkProperties()->setGenericFlag(EntityMetadataFlags::RIDING, false);
		$rider->getNetworkProperties()->setVector3(EntityMetadataProperties::RIDER_SEAT_POSITION, new Vector3(0, 0, 0));
		$rider->getNetworkProperties()->setByte(EntityMetadataProperties::RIDER_ROTATION_LOCKED, false);

		Server::getInstance()->broadcastPackets($this->getViewers(), [
			SetActorLinkPacket::create(new EntityLink($this->id, $rider->getId(), EntityLink::TYPE_REMOVE, true, true))
		]);

		$this->rider = null;
		return true;
	}

	public function getRider(): ?Entity {
		return $this->rider;
	}

	public function isRider(Entity $rider): bool {
		return $this->rider === $rider;
	}
}