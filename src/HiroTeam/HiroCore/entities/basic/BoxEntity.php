<?php

namespace HiroTeam\HiroCore\entities\basic;

use JetBrains\PhpStorm\Pure;
use JsonException;
use pocketmine\color\Color;
use pocketmine\data\bedrock\EnchantmentIdMap;
use pocketmine\entity\EntitySizeInfo;
use pocketmine\entity\Human;
use pocketmine\entity\Location;
use pocketmine\entity\projectile\Arrow;
use pocketmine\entity\projectile\Egg;
use pocketmine\entity\projectile\Snowball;
use pocketmine\entity\Skin;
use pocketmine\event\entity\EntityDamageByChildEntityEvent;
use pocketmine\event\entity\EntityDamageByEntityEvent;
use pocketmine\event\entity\EntityDamageEvent;
use pocketmine\item\enchantment\EnchantmentInstance;
use pocketmine\item\Item;
use pocketmine\item\ItemFactory;
use pocketmine\math\Vector3;
use pocketmine\nbt\NBT;
use pocketmine\nbt\tag\CompoundTag;
use pocketmine\nbt\tag\ListTag;
use pocketmine\network\mcpe\protocol\AnimateEntityPacket;
use pocketmine\network\mcpe\protocol\types\entity\EntityMetadataProperties;
use pocketmine\player\Player;
use pocketmine\scheduler\ClosureTask;
use pocketmine\Server;
use pocketmine\utils\Config;
use pocketmine\world\particle\DustParticle;
use pocketmine\world\particle\ExplodeParticle;
use pocketmine\world\particle\SmokeParticle;
use pocketmine\world\Position;
use pocketmine\world\sound\BarrelCloseSound;
use pocketmine\world\sound\BarrelOpenSound;
use pocketmine\world\sound\ExplodeSound;
use HiroTeam\HiroCore\api\TranslateAPI;
use HiroTeam\HiroCore\libs\muqsit\invmenu\InvMenu;
use HiroTeam\HiroCore\libs\muqsit\invmenu\type\InvMenuTypeIds;
use HiroTeam\HiroCore\Loader;
use HiroTeam\HiroCore\modules\BossBar;
use HiroTeam\HiroCore\player\HiPlayer;
use HiroTeam\HiroCore\resources\Resources;

class BoxEntity extends Human {

	protected $gravity = 0.005;

	protected $drag = 0.02;

	public $canCollide = false;

	private InvMenu $invMenu;

	private Config $config;

	private string $name;

	private Color $color;

	private int $particleUpdate = 0;

	private int $deleteTimer = 10;

	private ?ClosureTask $deleteTask = null;

	private bool $opened = false;

	private bool $inAnimation = false;

	private bool $hasBalloon = true;

	private BossBar $bossBar;

	private string $bossBarColor;

	/** @var array<string, int> */
	private array $touching = [];

	const DEFAULT_DAMAGE_BOW = 30;

	const ENCHANTMENTS_BOW = [
		"Damage" => [
			1 => 40,
			2 => 45,
			3 => 50,
			4 => 55,
			5 => 1000
		],
		"Fire" => [
			1 => 70
		]
	];

	const DEFAULT_DAMAGE_SNOWBALL = 6;
	const DEFAULT_DAMAGE_EGG = 3;

	/**
	 * @param Location $location
	 * @param CompoundTag|null $nbt
	 * @throws JsonException
	 */
	public function __construct(Location $location, ?CompoundTag $nbt = null) {
		$this->config = new Config(Loader::getInstance()->getDataFolder() . "box.yml");
		$skin = new Skin("HiroTeam\HiroCoreBox", Resources::PNGtoBYTES("entities/box/box"), "", "geometry.box", file_get_contents(Resources::getResourcesPath() . "images/entities/box/box.geometry.json"));
		parent::__construct($location, $skin, $nbt);
	}

	public static function getNetworkTypeId(): string {
		return "HiroTeam\HiroCore:box";
	}

	#[Pure] protected function getInitialSizeInfo(): EntitySizeInfo {
		return new EntitySizeInfo(20, 1);
	}

	public function flagForDespawn(): void {
		$this->deleteTask?->getHandler()?->cancel();
		$this->bossBar->removeAllPlayers();
		foreach ($this->invMenu->getInventory()->getViewers() as $viewer) $viewer->removeCurrentWindow();
		parent::flagForDespawn();
	}

	protected function entityBaseTick(int $tickDiff = 1): bool {
		if ($this->closed) return false;
		$this->getNetworkProperties()->setFloat(EntityMetadataProperties::BOUNDING_BOX_WIDTH, 1);
		$this->getNetworkProperties()->setFloat(EntityMetadataProperties::BOUNDING_BOX_HEIGHT, 1);
		// TODO: Basically when the balloon is on the ground, it must stop the animation of the balloon moving in relation to the wind

		$mt = explode(' ', microtime());
		$mt = (int)$mt[1] * 1000 + (int)round($mt[0] * 1000);

		if (!$this->onGround) {
			$pos = clone $this->getPosition();
			$pos->y = $this->getWorld()->getHighestBlockAt($pos->x, $pos->z) + 2;


			if ($mt >= $this->particleUpdate) {
				for ($yaw = 2, $y = $pos->y; $y < $pos->y + 2; $yaw += (M_PI * 2) / 20, $y += 1 / 20) {
					$x = -sin($yaw) + $pos->x;
					$z = cos($yaw) + $pos->z;
					$this->getWorld()->addParticle(new Position($x, $pos->y, $z, $this->getWorld()), new DustParticle($this->color));
				}
				$this->particleUpdate = $mt + 300;
			}
		}
		return parent::entityBaseTick($tickDiff);
	}

	/**
	 * @throws JsonException
	 */
	protected function initEntity(CompoundTag $nbt): void {
		parent::initEntity($nbt);
		$this->setScale(2);

		$inventoryTag = $nbt->getListTag("BoxInventory");
		if ($inventoryTag) {
			$items = [];
			/** @var CompoundTag $item */
			foreach ($inventoryTag as $item) {
				$slot = $item->getByte("Slot");
				if ($slot >= 100 and $slot < 104) {
					$items[$slot - 100] = Item::nbtDeserialize($item);
				} elseif ($slot >= 9 and $slot < $this->inventory->getSize() + 9) {
					$items[$slot - 9] = Item::nbtDeserialize($item);
				}
			}

			$this->inventory->setContents($items);
			$this->name = $nbt->getString("BoxName");
			$this->setMaxHealth($nbt->getInt("BoxMaxHealth"));
			$this->setHealth($nbt->getInt("BoxHealth"));
			$this->opened = (bool)$nbt->getByte("BoxOpened");
			$this->hasBalloon = (bool)$nbt->getByte("BoxBalloon");

			$color = explode(":", $nbt->getString("BoxColor"));
			$this->color = new Color($color[0], $color[1], $color[2]);
			$this->bossBarColor = $nbt->getString("BoxBossBarColor");

		} else $this->generateBox();

		if (!$this->opened) {
			if ($this->hasBalloon) {
				$this->updateSkin("HiroTeam\HiroCoreBox", "box", 2);
				Loader::getInstance()->getScheduler()->scheduleDelayedTask(new ClosureTask(function () {
					Server::getInstance()->broadcastPackets(Server::getInstance()->getOnlinePlayers(), [
						AnimateEntityPacket::create("animation.box.balloon", "", "", 0, "", 1.0, [$this->getId()])
					]);
				}), 20);
			} else {
				if ($this->getHealth() <= 900) $this->updateSkin("HiroTeam\HiroCoreBoxNoBalloon", "box_no_balloon", 1.9);
			}
		} else {
			$this->updateSkin("HiroTeam\HiroCoreBoxOpened", "box_opened", 1.9);
		}

		$this->bossBar = new BossBar();
		$this->bossBar->setTitle($this->name . " | x " . $this->getPosition()->getFloorX() . " y " . $this->getPosition()->getFloorY() . " z " . $this->getPosition()->getFloorZ());
		$this->bossBar->setTitle("BOX_INITIAL_TITLE", [
			"rarity" => TranslateAPI::getTranslation(TranslateAPI::DEFAULT_LANGUAGE, $this->name),
			"x" => $this->getPosition()->getFloorX(),
			"y" => $this->getPosition()->getFloorY(),
			"z" => $this->getPosition()->getFloorZ()
		]);
		$this->bossBar->setPercentage(1);
		$this->bossBar->setColor(BossBar::ALL_COLORS[$this->bossBarColor]);
		$this->bossBar->addPlayers(Server::getInstance()->getOnlinePlayers());

		$this->invMenu = InvMenu::create(InvMenuTypeIds::TYPE_CHEST, $this->inventory);
		$this->invMenu->setInventoryCloseListener(function (Player $player) {
			if ($player instanceof HiPlayer) $player->sendSound(new BarrelCloseSound());
		});
	}

	public function saveNBT(): CompoundTag {
		$nbt = parent::saveNBT();
		$inventoryTag = new ListTag([], NBT::TAG_Compound);
		$nbt->setTag("BoxInventory", $inventoryTag);
		if (!$this->invMenu->getInventory() !== null) {
			$slotCount = $this->inventory->getSize() + $this->inventory->getHotbarSize();
			for ($slot = $this->inventory->getHotbarSize(); $slot < $slotCount; ++$slot) {
				$item = $this->inventory->getItem($slot - 9);
				if (!$item->isNull()) {
					$inventoryTag->push($item->nbtSerialize($slot));
				}
			}
		}
		$nbt->setString("BoxName", $this->name);
		$nbt->setInt("BoxMaxHealth", $this->getMaxHealth());
		$nbt->setInt("BoxHealth", $this->getHealth());
		$nbt->setString("BoxColor", $this->color->getR() . ":" . $this->color->getG() . ":" . $this->color->getB());
		$nbt->setByte("BoxOpened", $this->opened);
		$nbt->setByte("BoxBalloon", $this->hasBalloon);
		$nbt->setString("BoxBossBarColor", $this->bossBarColor);
		return $nbt;
	}

	/**
	 * @throws JsonException
	 */
	public function attack(EntityDamageEvent $source): void {
		if ($source instanceof EntityDamageByEntityEvent) {
			$player = $source->getDamager();
			if ($player instanceof HiPlayer) {
				if ($source->getCause() === EntityDamageEvent::CAUSE_ENTITY_ATTACK) {
					$this->onOpenBox($player);
				}

				$item = $player->getInventory()->getItemInHand();
				$damage = 0;

				if (!$this->onGround && $source->getCause() == EntityDamageEvent::CAUSE_PROJECTILE and $source instanceof EntityDamageByChildEntityEvent) {
					$child = $source->getChild();
					if ($child instanceof Arrow) {
						$damage += self::DEFAULT_DAMAGE_BOW;
						foreach ($item->getEnchantments() as $enchantment) {
							$name = explode('enchantment.arrow', $enchantment->getType()->getName()->getText())[1];
							if (array_key_exists($name, self::ENCHANTMENTS_BOW)) $damage += self::ENCHANTMENTS_BOW[$name][$enchantment->getLevel()];
						}
					} else if ($child instanceof Snowball) {
						$damage = self::DEFAULT_DAMAGE_SNOWBALL;
					} else if ($child instanceof Egg) {
						$damage = self::DEFAULT_DAMAGE_EGG;
					}
				}

				/** Leave a minimum of 1 health points to prevent the entity from dying */
				$this->setHealth(max($this->getHealth() - $damage, 1));
				$this->bossBar->setPercentage(1 / $this->getMaxHealth() * $this->getHealth());
				if ($this->getHealth() <= 1 && $this->hasBalloon or $this->getHealth() <= 1 && $this->hasBalloon) {


					$this->updateSkin("HiroTeam\HiroCoreBoxNoBalloon", "box_no_balloon", 1.9);
					$this->getWorld()->addParticle($this->getPosition(), new ExplodeParticle());
					$this->getWorld()->addSound($this->getPosition(), new ExplodeSound());
					$this->gravity = 0.1;
					$this->hasBalloon = false;
				}

				if ($this->hasBalloon && !$this->onGround) {
					if (isset($this->touching[$player->getXuid()])) {
						$this->touching[$player->getXuid()] += 1;
					} else {
						$this->touching[$player->getXuid()] = 1;
					}
				}
			}
		}

		$source->cancel();
	}

	/**
	 * @throws JsonException
	 */
	public function onInteract(Player $player, Vector3 $clickPos): bool {
		if ($player instanceof HiPlayer) $this->onOpenBox($player);
		return parent::onInteract($player, $clickPos);
	}

	/**
	 * @throws JsonException
	 */
	protected function onHitGround(): ?float {
		if ($this->hasBalloon) {
			$this->updateSkin("HiroTeam\HiroCoreBox", "box", 2);
		} else {
			$this->updateSkin("HiroTeam\HiroCoreBoxNoBalloon", "box_no_balloon", 1.9);
		}
		return parent::onHitGround(); // TODO: Change the autogenerated stub
	}

	/**
	 * @throws JsonException
	 */
	private function onOpenBox(HiPlayer $player): void {
		if ($this->onGround) {
			if (!$this->opened) {
				if ($this->inAnimation) return;

				$this->inAnimation = true;
				$this->updateSkin("HiroTeam\HiroCoreBoxNoBalloon", "box_no_balloon", 1.9);

				$targets = [];
				foreach ($this->getWorld()->getNearbyEntities($this->getBoundingBox()->expandedCopy(50, 50, 50)) as $entity) {
					if ($entity instanceof HiPlayer) $targets[] = $entity;
				}

				Loader::getInstance()->getScheduler()->scheduleDelayedTask(new ClosureTask(function () use ($targets, $player) {
					Server::getInstance()->broadcastPackets($targets, [
						AnimateEntityPacket::create("animation.box.open", "", "", 0, "", 1.0, [$this->getId()])
					]);
					Loader::getInstance()->getScheduler()->scheduleDelayedTask(new ClosureTask(function () use ($targets, $player) {
						$this->updateSkin("HiroTeam\HiroCoreBoxOpened", "box_opened", 1.9);
						$this->invMenu->send($player, $player->translate("BOX_TITLE", ["RARITY" => $player->translate($this->name)]), function () use ($player) {
							$player->sendSound(new BarrelOpenSound());
							$this->opened = true;
							$this->inAnimation = false;

							$this->deleteTask = new ClosureTask(function () use ($player) {
								//TODO: Add translation
								$this->bossBar->setTitle("BOX_TIME_BEFORE_DELETE", ["time" => $this->deleteTimer]);
								if ($this->deleteTimer <= 0) $this->flagForDespawn();
								$this->deleteTimer -= 1;
							});
							Loader::getInstance()->getScheduler()->scheduleRepeatingTask($this->deleteTask, 20);
						});
					}), (20 * 2) + 15);
				}), 10);

				if ($this->hasBalloon) {
					$this->getWorld()->addParticle($this->getPosition(), new ExplodeParticle());
					$this->getWorld()->addSound($this->getPosition(), new ExplodeSound());
					$this->hasBalloon = false;
				}
			} else {
				$this->invMenu->send($player, $player->translate("BOX_TITLE", ["RARITY" => $player->translate($this->name)]), function () use ($player) {
					$player->sendSound(new BarrelOpenSound());
				});
			}
		}
	}

	private function generateBox(): void {
		$totalChance = array_sum(array_map(function (array $data): int {
			return $data["drop_chance"];
		}, $this->config->get("boxs")));
		$random = mt_rand(1, $totalChance);

		$start = 0;
		$before = $totalChance;
		foreach ($this->config->get("boxs") as $data) {
			$start += $data["drop_chance"];
			$after = $start - $random;

			if (abs($after) < $before) {
				$before = abs($after);
				$dropData = $data;
			}
		}

		$this->name = $dropData["name"];
		$this->setHealth($dropData["health"]);

		$loots = $dropData["loots"];
		shuffle($loots);
		$contents = [];
		$i = 0;
		foreach ($loots as $itemData) {
			if ($i >= $dropData["number_items"]) break;
			$itemData = explode(":", $itemData);
			$item = ItemFactory::getInstance()->get($itemData[0], $itemData[1])->setCount(mt_rand(1, (int)$itemData[2]));
			if (isset($itemData[3])) {
				$enchantmentInstance = new EnchantmentInstance(EnchantmentIdMap::getInstance()->fromId($itemData[3]), $itemData[4] ?? 1);
				$item->addEnchantment($enchantmentInstance);
			}
			$contents[] = $item;
			$i++;
		}

		$color = explode(":", $dropData["color"]);
		$this->color = new Color($color[0], $color[1], $color[2]);
		$this->setMaxHealth($dropData["health"]);
		$this->setHealth($dropData["health"]);
		$this->bossBarColor = $dropData["bossbar_color"];
		$this->inventory->setContents($contents);
	}

	public function setOnFire(int $seconds): void {
		parent::setOnFire(0);
	}

	public function setMotion(Vector3 $motion): bool {
		return true;
	}

	/**
	 * @param string $skinId
	 * @param string $name
	 * @param float|null $scale
	 * @throws JsonException
	 */
	private function updateSkin(string $skinId, string $name, ?float $scale = null): void {
		$this->setSkin(new Skin($skinId, Resources::PNGtoBYTES("entities/box/" . $name), "", "geometry." . $name, file_get_contents(Resources::getResourcesPath() . "images/entities/box/" . $name . ".geometry.json")));
		$this->sendSkin();
		$this->setScale($scale ?? $this->getScale());
	}
}