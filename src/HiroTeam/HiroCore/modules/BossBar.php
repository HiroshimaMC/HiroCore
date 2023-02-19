<?php

namespace HiroTeam\HiroCore\modules;

use GlobalLogger;
use InvalidArgumentException;
use pocketmine\entity\Attribute;
use pocketmine\entity\AttributeFactory;
use pocketmine\entity\AttributeMap;
use pocketmine\entity\Entity;
use pocketmine\network\mcpe\protocol\BossEventPacket;
use pocketmine\network\mcpe\protocol\RemoveActorPacket;
use pocketmine\network\mcpe\protocol\types\entity\EntityMetadataCollection;
use pocketmine\network\mcpe\protocol\types\entity\EntityMetadataFlags;
use pocketmine\network\mcpe\protocol\types\entity\EntityMetadataProperties;
use pocketmine\network\mcpe\protocol\UpdateAttributesPacket;
use pocketmine\player\Player;
use pocketmine\Server;
use HiroTeam\HiroCore\player\HiPlayer;

class BossBar {

	public const COLOR_PINK = 0;
	public const COLOR_BLUE = 1;
	public const COLOR_RED = 2;
	public const COLOR_GREEN = 3;
	public const COLOR_YELLOW = 4;
	public const COLOR_PURPLE = 5;
	public const COLOR_WHITE = 6;

	public const ALL_COLORS = [
		"§d" => self::COLOR_PINK,
		"§9" => self::COLOR_BLUE,
		"§c" => self::COLOR_RED,
		"§a" => self::COLOR_GREEN,
		"§e" => self::COLOR_YELLOW,
		"§5" => self::COLOR_PURPLE,
		"§f" => self::COLOR_WHITE
	];

	/** @var HiPlayer[] */
	private array $players = [];

	private array $title = ["key" => "", "params" => []];

	private string $subTitle = "";

	private int $color = self::COLOR_PINK;

	public ?int $actorId = null;

	private AttributeMap $attributeMap;

	protected EntityMetadataCollection $propertyManager;

	public function __construct() {
		$this->attributeMap = new AttributeMap();
		$this->getAttributeMap()->add(AttributeFactory::getInstance()->mustGet(Attribute::HEALTH)->setMaxValue(100.0)->setMinValue(0.0)->setDefaultValue(100.0));
		$this->propertyManager = new EntityMetadataCollection();
		$this->propertyManager->setLong(EntityMetadataProperties::FLAGS, 0
			^ 1 << EntityMetadataFlags::SILENT
			^ 1 << EntityMetadataFlags::INVISIBLE
			^ 1 << EntityMetadataFlags::NO_AI
			^ 1 << EntityMetadataFlags::FIRE_IMMUNE);
		$this->propertyManager->setShort(EntityMetadataProperties::MAX_AIR, 400);
		$this->propertyManager->setString(EntityMetadataProperties::NAMETAG, $this->getFullTitle());
		$this->propertyManager->setLong(EntityMetadataProperties::LEAD_HOLDER_EID, -1);
		$this->propertyManager->setFloat(EntityMetadataProperties::SCALE, 0);
		$this->propertyManager->setFloat(EntityMetadataProperties::BOUNDING_BOX_WIDTH, 0.0);
		$this->propertyManager->setFloat(EntityMetadataProperties::BOUNDING_BOX_HEIGHT, 0.0);
	}

	/**
	 * @return int
	 */
	public function getColor(): int {
		return $this->color;
	}

	/**
	 * @param int $color
	 */
	public function setColor(int $color): void {
		$this->color = $color;
	}

	/**
	 * @return HiPlayer[]
	 */
	public function getPlayers(): array {
		return $this->players;
	}

	/**
	 * @param Player[] $players
	 * @return BossBar
	 */
	public function addPlayers(array $players): BossBar {
		foreach ($players as $player) {
			if ($player instanceof HiPlayer) $this->addPlayer($player);
		}
		return $this;
	}

	/**
	 * @param HiPlayer $player
	 * @return BossBar
	 */
	public function addPlayer(HiPlayer $player): BossBar {
		if (isset($this->players[$player->getId()])) return $this;
		#if (!$this->getEntity() instanceof Player) $this->sendSpawnPacket([$player]);
		$this->sendBossPacket([$player]);
		$this->players[$player->getId()] = $player;
		return $this;
	}

	/**
	 * Removes a single player from this bar.
	 * Use @param HiPlayer $player
	 * @return BossBar
	 * @see BossBar::hideFrom() when just removing temporarily to save some performance / bandwidth
	 */
	public function removePlayer(HiPlayer $player): BossBar {
		if (!isset($this->players[$player->getId()])) {
			GlobalLogger::get()->debug("Removed player that was not added to the boss bar (" . $this . ")");
			return $this;
		}
		$this->sendRemoveBossPacket([$player]);
		unset($this->players[$player->getId()]);
		return $this;
	}

	/**
	 * @param HiPlayer[] $players
	 * @return BossBar
	 */
	public function removePlayers(array $players): BossBar {
		foreach ($players as $player) {
			$this->removePlayer($player);
		}
		return $this;
	}

	/**
	 * Removes all players from this bar
	 * @return BossBar
	 */
	public function removeAllPlayers(): BossBar {
		foreach ($this->getPlayers() as $player) $this->removePlayer($player);
		return $this;
	}

	/**
	 * @return array
	 */
	public function getTitle(): array {
		return $this->title;
	}

	/**
	 * @param string $key
	 * @param array $params
	 * @return $this
	 */
	public function setTitle(string $key, array $params = []): BossBar {
		$this->title = ["key" => $key, "params" => $params];
		$this->sendBossTextPacket($this->getPlayers());
		return $this;
	}

	public function getSubTitle(): string {
		return $this->subTitle;
	}

	/**
	 * Optional text below the bar. Can be empty
	 * @param string $subTitle
	 * @return BossBar
	 */
	public function setSubTitle(string $subTitle = ""): BossBar {
		$this->subTitle = $subTitle;
		#$this->sendEntityDataPacket($this->getPlayers());
		$this->sendBossTextPacket($this->getPlayers());
		return $this;
	}

	/**
	 * The full title as a combination of the title and its subtitle. Automatically fixes encoding issues caused by newline characters
	 * @return string
	 */
	public function getFullTitle(): string {
		return json_encode($this->title);
	}

	/**
	 * @param float $percentage 0-1
	 * @return BossBar
	 */
	public function setPercentage(float $percentage): BossBar {
		$percentage = (float)min(1.0, max(0.0, $percentage));
		$this->getAttributeMap()->get(Attribute::HEALTH)->setValue($percentage * $this->getAttributeMap()->get(Attribute::HEALTH)->getMaxValue(), true, true);
		#$this->sendAttributesPacket($this->getPlayers());
		$this->sendBossHealthPacket($this->getPlayers());

		return $this;
	}

	public function getPercentage(): float {
		return $this->getAttributeMap()->get(Attribute::HEALTH)->getValue() / 100;
	}

	/**
	 * TODO: Only registered players validation
	 * Hides the bar from the specified players without removing it.
	 * Useful when saving some bandwidth or when you'd like to keep the entity
	 * @param HiPlayer[] $players
	 */
	public function hideFrom(array $players): void {
		$pk = new BossEventPacket();
		$pk->eventType = BossEventPacket::TYPE_HIDE;
		foreach ($players as $player) {
			if (!$player->isConnected()) continue;
			$pk->bossActorUniqueId = $this->actorId ?? $player->getId();
			$player->getNetworkSession()->sendDataPacket($this->addDefaults($player, $pk));
		}
	}

	/**
	 * Hides the bar from all registered players
	 */
	public function hideFromAll(): void {
		$this->hideFrom($this->getPlayers());
	}

	/**
	 * TODO: Only registered players validation
	 * Displays the bar to the specified players
	 * @param HiPlayer[] $players
	 */
	public function showTo(array $players): void {
		$pk = new BossEventPacket();
		$pk->eventType = BossEventPacket::TYPE_SHOW;
		foreach ($players as $player) {
			if (!$player->isConnected()) continue;
			$pk->bossActorUniqueId = $this->actorId ?? $player->getId();
			$player->getNetworkSession()->sendDataPacket($this->addDefaults($player, $pk));
		}
	}

	/**
	 * Displays the bar to all registered players
	 */
	public function showToAll(): void {
		$this->showTo($this->getPlayers());
	}

	public function getEntity(): ?Entity {
		if ($this->actorId === null) return null;
		return Server::getInstance()->getWorldManager()->findEntity($this->actorId);
	}

	/**
	 * STILL TODO, SHOULD NOT BE USED YET
	 * @param null|Entity $entity
	 * @return BossBar
	 * TODO: use attributes and properties of the custom entity
	 */
	public function setEntity(?Entity $entity = null): BossBar {
		if ($entity instanceof Entity && ($entity->isClosed() || $entity->isFlaggedForDespawn())) throw new InvalidArgumentException("Entity $entity can not be used since its not valid anymore (closed or flagged for despawn)");
		if ($this->getEntity() instanceof Entity && !$entity instanceof HiPlayer) $this->getEntity()->flagForDespawn();
		else {
			$pk = new RemoveActorPacket();
			$pk->actorUniqueId = $this->actorId;
			Server::getInstance()->broadcastPackets($this->getPlayers(), [$pk]);
		}
		if ($entity instanceof Entity) {
			$this->actorId = $entity->getId();
			$this->attributeMap = $entity->getAttributeMap();//TODO try some kind of auto-updating reference
			$this->getAttributeMap()->add($entity->getAttributeMap()->get(Attribute::HEALTH));//TODO Auto-update bar for entity? Would be cool, so the api can be used for actual bosses
			$this->propertyManager = $entity->getNetworkProperties();
			if (!$entity instanceof HiPlayer) $entity->despawnFromAll();
		} else {
			$this->actorId = Entity::nextRuntimeId();
		}
		#if (!$entity instanceof Player) $this->sendSpawnPacket($this->getPlayers());
		$this->sendBossPacket($this->getPlayers());
		return $this;
	}

	/**
	 * @param bool $removeEntity Be careful with this. If set to true, the entity will be deleted.
	 * @return BossBar
	 */
	public function resetEntity(bool $removeEntity = false): BossBar {
		if ($removeEntity && $this->getEntity() instanceof Entity && !$this->getEntity() instanceof HiPlayer) $this->getEntity()->close();
		return $this->setEntity();
	}

	/**
	 * @param HiPlayer[] $players
	 */
	protected function sendBossPacket(array $players): void {
		$pk = new BossEventPacket();
		$pk->eventType = BossEventPacket::TYPE_SHOW;
		foreach ($players as $player) {
			if (!$player->isConnected()) continue;
			$pk->bossActorUniqueId = $this->actorId ?? $player->getId();
			$player->getNetworkSession()->sendDataPacket($this->addDefaults($player, $pk));
		}
	}

	/**
	 * @param HiPlayer[] $players
	 */
	protected function sendRemoveBossPacket(array $players): void {
		$pk = new BossEventPacket();
		$pk->eventType = BossEventPacket::TYPE_HIDE;
		foreach ($players as $player) {
			if (!$player->isConnected()) continue;
			$pk->bossActorUniqueId = $this->actorId ?? $player->getId();
			$player->getNetworkSession()->sendDataPacket($pk);
		}
	}

	/**
	 * @param HiPlayer[] $players
	 */
	protected function sendBossTextPacket(array $players): void {
		$pk = new BossEventPacket();
		$pk->eventType = BossEventPacket::TYPE_TITLE;
		foreach ($players as $player) {
			if (!$player->isConnected()) continue;
			$pk->title = $player->translate($this->title["key"], $this->title["params"]);
			$pk->bossActorUniqueId = $this->actorId ?? $player->getId();
			$player->getNetworkSession()->sendDataPacket($pk);
		}
	}

	/**
	 * @param HiPlayer[] $players
	 */
	protected function sendAttributesPacket(array $players): void {//TODO might not be needed anymore
		if ($this->actorId === null) return;
		$pk = new UpdateAttributesPacket();
		$pk->actorRuntimeId = $this->actorId;
		$pk->entries = $this->getAttributeMap()->needSend();
		Server::getInstance()->broadcastPackets($players, [$pk]);
	}

	/**
	 * @param HiPlayer[] $players
	 */
	protected function sendBossHealthPacket(array $players): void {
		$pk = new BossEventPacket();
		$pk->eventType = BossEventPacket::TYPE_HEALTH_PERCENT;
		$pk->healthPercent = $this->getPercentage();
		foreach ($players as $player) {
			if (!$player->isConnected()) continue;
			$pk->bossActorUniqueId = $this->actorId ?? $player->getId();
			$player->getNetworkSession()->sendDataPacket($pk);
		}
	}

	private function addDefaults(HiPlayer $player, BossEventPacket $pk): BossEventPacket {
		$pk->title = $player->translate($this->title["key"], $this->title["params"]);
		$pk->healthPercent = $this->getPercentage();
		$pk->unknownShort = 1;
		$pk->color = $this->color;
		$pk->overlay = 0; //Neither. Typical for Mojang: Copy-pasted from Java edition
		return $pk;
	}

	public function __toString(): string {
		return __CLASS__ . " ID: $this->actorId, Players: " . count($this->players) . ", Title: \"$this->title\", Subtitle: \"$this->subTitle\", Percentage: \"" . $this->getPercentage() . "\"";
	}

	/**
	 * @param HiPlayer|null $player Only used for DiverseBossBar
	 * @return AttributeMap
	 */
	public function getAttributeMap(HiPlayer $player = null): AttributeMap {
		return $this->attributeMap;
	}

	protected function getPropertyManager(): EntityMetadataCollection {
		return $this->propertyManager;
	}

	/**
	 * @param HiPlayer[] $players
	 * @param BossEventPacket $pk
	 * @throws InvalidArgumentException
	 */
	private function broadcastPacket(array $players, BossEventPacket $pk) {
		foreach ($players as $player) {
			if (!$player->isConnected()) continue;
			$pk->bossActorUniqueId = $player->getId();
			$player->getNetworkSession()->sendDataPacket($pk);
		}
	}
}