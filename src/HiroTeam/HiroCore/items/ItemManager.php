<?php

namespace HiroTeam\HiroCore\items;

use pocketmine\block\BlockFactory;
use pocketmine\block\utils\TreeType;
use pocketmine\data\bedrock\EntityLegacyIds;
use pocketmine\entity\Entity;
use pocketmine\entity\Location;
use pocketmine\inventory\ArmorInventory;
use pocketmine\inventory\CreativeInventory;
use pocketmine\item\Armor;
use pocketmine\item\ArmorTypeInfo;
use pocketmine\item\Axe;
use pocketmine\item\Hoe;
use pocketmine\item\Item;
use pocketmine\item\ItemBlock;
use pocketmine\item\ItemBlockWallOrFloor;
use pocketmine\item\ItemFactory;
use pocketmine\item\ItemIdentifier;
use pocketmine\item\ItemIds;
use pocketmine\item\Pickaxe;
use pocketmine\item\Shovel;
use pocketmine\item\SpawnEgg;
use pocketmine\item\StringToItemParser;
use pocketmine\item\Sword;
use pocketmine\item\ToolTier;
use pocketmine\math\Vector3;
use pocketmine\world\World;
use HiroTeam\HiroCore\blocks\VanillaBlockIds;
use HiroTeam\HiroCore\entities\hostile\Blaze;
use HiroTeam\HiroCore\entities\hostile\CaveSpider;
use HiroTeam\HiroCore\entities\hostile\Creeper;
use HiroTeam\HiroCore\entities\hostile\Drowned;
use HiroTeam\HiroCore\entities\hostile\ElderGuardian;
use HiroTeam\HiroCore\entities\passive\Bat;
use HiroTeam\HiroCore\entities\passive\Bee;
use HiroTeam\HiroCore\entities\passive\Cat;
use HiroTeam\HiroCore\entities\passive\Chicken;
use HiroTeam\HiroCore\entities\passive\Cod;
use HiroTeam\HiroCore\entities\passive\Cow;
use HiroTeam\HiroCore\entities\passive\Dolphin;
use HiroTeam\HiroCore\entities\passive\Donkey;
use HiroTeam\HiroCore\items\vanilla\Boat;
use HiroTeam\HiroCore\items\vanilla\combat\Shield;
use HiroTeam\HiroCore\items\vanilla\FlintAndSteel;

use const pocketmine\BEDROCK_DATA_PATH;

class ItemManager {

	public static function init() {
		RuntimeIdsManager::registerAllItems();

		self::registerItem(new FlintAndSteel(new ItemIdentifier(ItemIds::FLINT_AND_STEEL, 0), "Flint and Steel"), false);

		self::registerItem(new ItemBlock(new ItemIdentifier(VanillaItemsIds::CAMPFIRE, 0), BlockFactory::getInstance()->get(VanillaBlockIds::CAMPFIRE, 0)));
		self::registerItem(new ItemBlock(new ItemIdentifier(VanillaItemsIds::SOUL_CAMPFIRE, 0), BlockFactory::getInstance()->get(VanillaBlockIds::SOUL_CAMPFIRE, 0)));

		self::registerItem(new ItemBlock(new ItemIdentifier(VanillaItemsIds::CRIMSON_DOOR, 0), BlockFactory::getInstance()->get(VanillaBlockIds::CRIMSON_DOOR, 0)));
		self::registerItem(new ItemBlock(new ItemIdentifier(VanillaItemsIds::WARPED_DOOR, 0), BlockFactory::getInstance()->get(VanillaBlockIds::WARPED_DOOR, 0)));

		self::registerItem(new ItemBlock(new ItemIdentifier(VanillaBlockIds::CHAIN_ITEM, 0), BlockFactory::getInstance()->get(VanillaBlockIds::CHAIN, 0)));

		self::registerItem(new ItemBlockWallOrFloor(new ItemIdentifier(VanillaItemsIds::CRIMSON_SIGN, 0), BlockFactory::getInstance()->get(VanillaBlockIds::CRIMSON_FLOOR_SIGN,0), BlockFactory::getInstance()->get(VanillaBlockIds::CRIMSON_WALL_SIGN,0)), false);
		self::registerItem(new ItemBlockWallOrFloor(new ItemIdentifier(VanillaItemsIds::WARPED_SIGN, 0), BlockFactory::getInstance()->get(VanillaBlockIds::WARPED_FLOOR_SIGN,0), BlockFactory::getInstance()->get(VanillaBlockIds::WARPED_WALL_SIGN,0)), false);
		StringToItemParser::getInstance()->register("crimson_sign", fn() => ItemFactory::getInstance()->get(VanillaItemsIds::CRIMSON_SIGN,0));
		StringToItemParser::getInstance()->register("warped_sign", fn() => ItemFactory::getInstance()->get(VanillaItemsIds::WARPED_SIGN,0));

		// NETHERITE
		$class = new \ReflectionClass(ToolTier::class);
		$register = $class->getMethod('register');
		$register->setAccessible(true);
		$constructor = $class->getConstructor();
		$constructor->setAccessible(true);
		$instance = $class->newInstanceWithoutConstructor();
		$constructor->invoke($instance, 'netherite', 6, 2031, 9, 10);
		$register->invoke(null, $instance);

		self::registerItem(new Item(new ItemIdentifier(VanillaItemsIds::NETHERITE_INGOT, 0), 'Netherite Ingot'));
		self::registerItem(new Item(new ItemIdentifier(VanillaItemsIds::NETHERITE_SCRAP, 0), 'Netherite Scrap'));
		self::registerItem(new Sword(new ItemIdentifier(VanillaItemsIds::NETHERITE_SWORD, 0), 'Netherite Sword', ToolTier::NETHERITE()));
		self::registerItem(new Shovel(new ItemIdentifier(VanillaItemsIds::NETHERITE_SHOVEL, 0), 'Netherite Shovel', ToolTier::NETHERITE()));
		self::registerItem(new Pickaxe(new ItemIdentifier(VanillaItemsIds::NETHERITE_PICKAXE, 0), 'Netherite Pickaxe', ToolTier::NETHERITE()));
		self::registerItem(new Axe(new ItemIdentifier(VanillaItemsIds::NETHERITE_AXE, 0), 'Netherite Axe', ToolTier::NETHERITE()));
		self::registerItem(new Hoe(new ItemIdentifier(VanillaItemsIds::NETHERITE_HOE, 0), 'Netherite Hoe', ToolTier::NETHERITE()));

		self::registerItem(new Armor(new ItemIdentifier(VanillaItemsIds::NETHERITE_HELMET, 0), 'Netherite Helmet', new ArmorTypeInfo(6, 407, ArmorInventory::SLOT_HEAD)));
		self::registerItem(new Armor(new ItemIdentifier(VanillaItemsIds::NETHERITE_CHESTPLATE, 0), 'Netherite Chestplate', new ArmorTypeInfo(3, 592, ArmorInventory::SLOT_CHEST)));
		self::registerItem(new Armor(new ItemIdentifier(VanillaItemsIds::NETHERITE_LEGGINGS, 0), 'Netherite Leggings', new ArmorTypeInfo(3, 481, ArmorInventory::SLOT_LEGS)));
		self::registerItem(new Armor(new ItemIdentifier(VanillaItemsIds::NETHERITE_BOOTS, 0), 'Netherite Boots', new ArmorTypeInfo(6, 555, ArmorInventory::SLOT_FEET)));

		// SHIELD (not ended)
		self::registerItem(new Shield(new ItemIdentifier(VanillaItemsIds::SHIELD,0),"Shield"));

        // SPYGLASS
        self::registerItem(new Item(new ItemIdentifier(VanillaItemsIds::SPYGLASS,0),"Spyglass"));

		// SPAWN EGGS
		self::registerItem(new class(new ItemIdentifier(ItemIds::SPAWN_EGG, EntityLegacyIds::BAT), "Bat Spawn Egg") extends SpawnEgg {
			protected function createEntity(World $world, Vector3 $pos, float $yaw, float $pitch): Entity {
				return new Bat(Location::fromObject($pos, $world, $yaw, $pitch));
			}
		});
		self::registerItem(new class(new ItemIdentifier(ItemIds::SPAWN_EGG, 122), "Bee Spawn Egg") extends SpawnEgg {
			protected function createEntity(World $world, Vector3 $pos, float $yaw, float $pitch): Entity {
				return new Bee(Location::fromObject($pos, $world, $yaw, $pitch));
			}
		});
		self::registerItem(new class(new ItemIdentifier(ItemIds::SPAWN_EGG, EntityLegacyIds::BLAZE), "Blaze Spawn Egg") extends SpawnEgg {
			protected function createEntity(World $world, Vector3 $pos, float $yaw, float $pitch): Entity {
				return new Blaze(Location::fromObject($pos, $world, $yaw, $pitch));
			}
		});
		self::registerItem(new class(new ItemIdentifier(ItemIds::SPAWN_EGG, EntityLegacyIds::CAT), "Cat Spawn Egg") extends SpawnEgg {
			protected function createEntity(World $world, Vector3 $pos, float $yaw, float $pitch): Entity {
				return new Cat(Location::fromObject($pos, $world, $yaw, $pitch));
			}
		});
		self::registerItem(new class(new ItemIdentifier(ItemIds::SPAWN_EGG, EntityLegacyIds::CAVE_SPIDER), "Cave Spider Spawn Egg") extends SpawnEgg {
			protected function createEntity(World $world, Vector3 $pos, float $yaw, float $pitch): Entity {
				return new CaveSpider(Location::fromObject($pos, $world, $yaw, $pitch));
			}
		});
		self::registerItem(new class(new ItemIdentifier(ItemIds::SPAWN_EGG, EntityLegacyIds::CHICKEN), "Chicken Spawn Egg") extends SpawnEgg {
			protected function createEntity(World $world, Vector3 $pos, float $yaw, float $pitch): Entity {
				return new Chicken(Location::fromObject($pos, $world, $yaw, $pitch));
			}
		});

		//TODO: Create bucket egg abstract class
		self::registerItem(new class(new ItemIdentifier(ItemIds::SPAWN_EGG, EntityLegacyIds::COD), "Cod Spawn Egg") extends SpawnEgg {
			protected function createEntity(World $world, Vector3 $pos, float $yaw, float $pitch): Entity {
				return new Cod(Location::fromObject($pos, $world, $yaw, $pitch));
			}
		});
		self::registerItem(new class(new ItemIdentifier(ItemIds::SPAWN_EGG, EntityLegacyIds::COW), "Cow Spawn Egg") extends SpawnEgg {
			protected function createEntity(World $world, Vector3 $pos, float $yaw, float $pitch): Entity {
				return new Cow(Location::fromObject($pos, $world, $yaw, $pitch));
			}
        });
		self::registerItem(new class(new ItemIdentifier(ItemIds::SPAWN_EGG, EntityLegacyIds::CREEPER), "Creeper Spawn Egg") extends SpawnEgg {
			protected function createEntity(World $world, Vector3 $pos, float $yaw, float $pitch): Entity {
				return new Creeper(Location::fromObject($pos, $world, $yaw, $pitch));
			}
		});
		self::registerItem(new class(new ItemIdentifier(ItemIds::SPAWN_EGG, EntityLegacyIds::DOLPHIN), "Dolphin Spawn Egg") extends SpawnEgg {
			protected function createEntity(World $world, Vector3 $pos, float $yaw, float $pitch): Entity {
				return new Dolphin(Location::fromObject($pos, $world, $yaw, $pitch));
			}
		});
		self::registerItem(new class(new ItemIdentifier(ItemIds::SPAWN_EGG, EntityLegacyIds::DONKEY), "Donkey Spawn Egg") extends SpawnEgg {
			protected function createEntity(World $world, Vector3 $pos, float $yaw, float $pitch): Entity {
				return new Donkey(Location::fromObject($pos, $world, $yaw, $pitch));
			}
		});
		self::registerItem(new class(new ItemIdentifier(ItemIds::SPAWN_EGG, EntityLegacyIds::DROWNED), "Drowned Spawn Egg") extends SpawnEgg {
			protected function createEntity(World $world, Vector3 $pos, float $yaw, float $pitch): Entity {
				return new Drowned(Location::fromObject($pos, $world, $yaw, $pitch));
			}
		});
		self::registerItem(new class(new ItemIdentifier(ItemIds::SPAWN_EGG, EntityLegacyIds::ELDER_GUARDIAN), "Elder Guardian Spawn Egg") extends SpawnEgg {
			protected function createEntity(World $world, Vector3 $pos, float $yaw, float $pitch): Entity {
				return new ElderGuardian(Location::fromObject($pos, $world, $yaw, $pitch));
			}
		});

		foreach (TreeType::getAll() as $treeType) {
			if ($treeType->getMagicNumber() > 5) continue;
			self::registerItem(new Boat($treeType));
		}


		self::initializeCreativeItems(); // This method must be called after all items are registered
	}

	private static function initializeCreativeItems(): void {
		$oldCreativeItems = CreativeInventory::getInstance()->getAll();
		CreativeInventory::getInstance()->clear();
		$creativeItems = json_decode(file_get_contents(BEDROCK_DATA_PATH . "creativeitems.json"), true);

		foreach ($creativeItems as $data) {
			$item = Item::jsonDeserialize($data);
			if ($item->getName() === "Unknown") {
				continue;
			}
			CreativeInventory::getInstance()->add($item);
		}
		foreach ($oldCreativeItems as $item) {
			if (!CreativeInventory::getInstance()->contains($item)) CreativeInventory::getInstance()->add($item);
		}
	}

	private static function registerItem(Item $item, bool $registerToParser = true): void {
		ItemFactory::getInstance()->register($item, true);
		if (!CreativeInventory::getInstance()->contains($item)) {
			CreativeInventory::getInstance()->add($item);
		}
		if ($registerToParser) {
			$name = strtolower($item->getName());
			$name = str_replace(" ", "_", $name);
			StringToItemParser::getInstance()->register($name, fn() => $item);
		}
	}
}