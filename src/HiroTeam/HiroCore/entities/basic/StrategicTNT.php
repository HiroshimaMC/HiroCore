<?php

namespace HiroTeam\HiroCore\entities\basic;

use JetBrains\PhpStorm\Pure;
use JsonException;
use pocketmine\entity\EntitySizeInfo;
use pocketmine\entity\Human;
use pocketmine\entity\Location;
use pocketmine\entity\Skin;
use pocketmine\nbt\tag\CompoundTag;
use pocketmine\network\mcpe\protocol\AnimateEntityPacket;
use pocketmine\scheduler\ClosureTask;
use pocketmine\Server;
use pocketmine\world\Explosion;
use HiroTeam\HiroCore\Loader;
use HiroTeam\HiroCore\resources\Resources;

class StrategicTNT extends Human {

	protected $gravity = 0.010;

	protected $drag = 0.02;

	public $canCollide = false;

	/**
	 * @throws JsonException
	 */
	public function __construct(Location $location, ?CompoundTag $nbt = null) {
		$skin = new Skin("StrategicTNT", Resources::PNGtoBYTES("entities/strategic_tnt/strategic_tnt"), "", "geometry.strategic_tnt", file_get_contents(Resources::getResourcesPath() . "images/entities/strategic_tnt/geometry.strategic_tnt.json"));

		Loader::getInstance()->getScheduler()->scheduleDelayedTask(new ClosureTask(function () {
			Server::getInstance()->broadcastPackets(Server::getInstance()->getOnlinePlayers(), [
				AnimateEntityPacket::create("animation.strategic_tnt.air", "", "", 0, "", 4.0, [$this->getId()])
			]);
		}), 20);
		parent::__construct($location, $skin, $nbt);
	}

	public static function getNetworkTypeId(): string {
		return "HiroTeam\HiroCore:strategic_tnt";
	}

	#[Pure] protected function getInitialSizeInfo(): EntitySizeInfo {
		return new EntitySizeInfo(3, 1);
	}

	protected function onHitGround(): ?float {
		$explosion = new Explosion($this->getPosition(), 6);
		$explosion->explodeA();
		$explosion->explodeB();

		foreach ($this->getViewers() as $viewer) {
			$viewer->sendTip("§9Boom!");
		}

		$this->flagForDespawn();
		return parent::onHitGround();
	}

	protected function initEntity(CompoundTag $nbt): void {
		parent::initEntity($nbt);
		$this->setScale(2);
		$this->setMaxHealth(999);
		$this->setHealth(999);
	}
}