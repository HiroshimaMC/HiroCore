<?php

namespace HiroTeam\HiroCore\items;

use customiesdevs\customies\item\CustomiesItemFactory;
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
use HiroTeam\HiroCore\items\custom\CobbleCompressed;
use HiroTeam\HiroCore\items\custom\dynamite\Dynamite;
use HiroTeam\HiroCore\items\custom\dynamite\UraniumDynamite;
use HiroTeam\HiroCore\items\custom\HangGlider;
use HiroTeam\HiroCore\items\custom\isotope\IsotopeAxe;
use HiroTeam\HiroCore\items\custom\isotope\IsotopeBoots;
use HiroTeam\HiroCore\items\custom\isotope\IsotopeBrick;
use HiroTeam\HiroCore\items\custom\isotope\IsotopeChestplate;
use HiroTeam\HiroCore\items\custom\isotope\IsotopeCompressed;
use HiroTeam\HiroCore\items\custom\isotope\IsotopeFruit;
use HiroTeam\HiroCore\items\custom\isotope\IsotopeHammer;
use HiroTeam\HiroCore\items\custom\isotope\IsotopeHelmet;
use HiroTeam\HiroCore\items\custom\isotope\IsotopeHoe;
use HiroTeam\HiroCore\items\custom\isotope\IsotopeLeggings;
use HiroTeam\HiroCore\items\custom\isotope\IsotopePickaxe;
use HiroTeam\HiroCore\items\custom\isotope\IsotopeSeedPlanter;
use HiroTeam\HiroCore\items\custom\isotope\IsotopeShovel;
use HiroTeam\HiroCore\items\custom\isotope\IsotopeSword;
use HiroTeam\HiroCore\items\custom\isotope\IsotopeUnclaimFinder;
use HiroTeam\HiroCore\items\custom\LottoTicket;
use HiroTeam\HiroCore\items\custom\ObsidianBreaker;
use HiroTeam\HiroCore\items\custom\PackingTape;
use HiroTeam\HiroCore\items\custom\radium\RadiumAxe;
use HiroTeam\HiroCore\items\custom\radium\RadiumBoots;
use HiroTeam\HiroCore\items\custom\radium\RadiumChestplate;
use HiroTeam\HiroCore\items\custom\radium\RadiumHammer;
use HiroTeam\HiroCore\items\custom\radium\RadiumHelmet;
use HiroTeam\HiroCore\items\custom\radium\RadiumHoe;
use HiroTeam\HiroCore\items\custom\radium\RadiumIngot;
use HiroTeam\HiroCore\items\custom\radium\RadiumLeggings;
use HiroTeam\HiroCore\items\custom\radium\RadiumPickaxe;
use HiroTeam\HiroCore\items\custom\radium\RadiumSeedPlanter;
use HiroTeam\HiroCore\items\custom\radium\RadiumShovel;
use HiroTeam\HiroCore\items\custom\radium\RadiumSword;
use HiroTeam\HiroCore\items\custom\radium\RadiumUnclaimFinder;
use HiroTeam\HiroCore\items\custom\Shuriken;
use HiroTeam\HiroCore\items\custom\stick\HealStick;
use HiroTeam\HiroCore\items\custom\stick\JumpStick;
use HiroTeam\HiroCore\items\custom\stick\SpeedStick;
use HiroTeam\HiroCore\items\custom\thorium\ThoriumAxe;
use HiroTeam\HiroCore\items\custom\thorium\ThoriumBoots;
use HiroTeam\HiroCore\items\custom\thorium\ThoriumChestplate;
use HiroTeam\HiroCore\items\custom\thorium\ThoriumHammer;
use HiroTeam\HiroCore\items\custom\thorium\ThoriumHelmet;
use HiroTeam\HiroCore\items\custom\thorium\ThoriumHoe;
use HiroTeam\HiroCore\items\custom\thorium\ThoriumIngot;
use HiroTeam\HiroCore\items\custom\thorium\ThoriumLeggings;
use HiroTeam\HiroCore\items\custom\thorium\ThoriumPickaxe;
use HiroTeam\HiroCore\items\custom\thorium\ThoriumSeedPlanter;
use HiroTeam\HiroCore\items\custom\thorium\ThoriumShovel;
use HiroTeam\HiroCore\items\custom\thorium\ThoriumSword;
use HiroTeam\HiroCore\items\custom\thorium\ThoriumUnclaimFinder;
use HiroTeam\HiroCore\items\custom\uranium\UraniumAxe;
use HiroTeam\HiroCore\items\custom\uranium\UraniumBoots;
use HiroTeam\HiroCore\items\custom\uranium\UraniumChestplate;
use HiroTeam\HiroCore\items\custom\uranium\UraniumHammer;
use HiroTeam\HiroCore\items\custom\uranium\UraniumHelmet;
use HiroTeam\HiroCore\items\custom\uranium\UraniumHoe;
use HiroTeam\HiroCore\items\custom\uranium\UraniumIngot;
use HiroTeam\HiroCore\items\custom\uranium\UraniumLeggings;
use HiroTeam\HiroCore\items\custom\uranium\UraniumPickaxe;
use HiroTeam\HiroCore\items\custom\uranium\UraniumSeedPlanter;
use HiroTeam\HiroCore\items\custom\uranium\UraniumShovel;
use HiroTeam\HiroCore\items\custom\uranium\UraniumSword;
use HiroTeam\HiroCore\items\custom\uranium\UraniumUnclaimFinder;
use HiroTeam\HiroCore\items\vanilla\Boat;
use HiroTeam\HiroCore\items\vanilla\combat\Shield;
use HiroTeam\HiroCore\items\vanilla\FlintAndSteel;
use HiroTeam\HiroCore\Loader;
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
use pocketmine\utils\Config;
use pocketmine\world\World;
use const pocketmine\BEDROCK_DATA_PATH;

class ItemManager {

    private static ?Config $imageSizeConfig = null;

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

        self::initCustomItem();
	}

	private static function initializeCreativeItems(): void {
		$oldCreativeItems = CreativeInventory::getInstance()->getAll();
		CreativeInventory::getInstance()->clear();
		$creativeItems = json_decode(file_get_contents(BEDROCK_DATA_PATH . "creativeitems.json"), true);

		foreach ($creativeItems as $data) {

            if (!isset($data['id'])) {
                continue;
            }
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

    private static function initCustomItem(){
        self::registerImageSize();
        $items = [
            ['cobble_compressed', CobbleCompressed::class],
            ['dynamite', Dynamite::class],
            ['hang_glider', HangGlider::class],
            ['heal_stick', HealStick::class],
            ['isotope_axe', IsotopeAxe::class],
            ['isotope_boots', IsotopeBoots::class],
            ['isotope_brick', IsotopeBrick::class],
            ['isotope_chestplate', IsotopeChestplate::class],
            ['isotope_compressed', IsotopeCompressed::class],
            ['isotope_fruit', IsotopeFruit::class],
            ['isotope_hammer', IsotopeHammer::class],
            ['isotope_helmet', IsotopeHelmet::class],
            ['isotope_hoe',IsotopeHoe::class],
            ['isotope_leggings',IsotopeLeggings::class],
            ['isotope_pickaxe',IsotopePickaxe::class],
            ['isotope_seed_planter',IsotopeSeedPlanter::class],
            ['isotope_sword', IsotopeSword::class],
            ['isotope_unclaim_finder', IsotopeUnclaimFinder::class],
            ['jump_stick', JumpStick::class],
            ['lotto_ticket', LottoTicket::class],
            ['packing_tape',PackingTape::class],
            ['radium_axe', RadiumAxe::class],
            ['radium_boots', RadiumBoots::class],
            ['radium_chestplate', RadiumChestplate::class],
            ['radium_hammer', RadiumHammer::class],
            ['radium_helmet',RadiumHelmet::class],
            ['radium_hoe', RadiumHoe::class],
            ['radium_ingot', RadiumIngot::class],
            ['radium_leggings',RadiumLeggings::class],
            ['radium_pickaxe', RadiumPickaxe::class],
            ['radium_seed_planter',RadiumSeedPlanter::class],
            ['radium_sword', RadiumSword::class],
            ['radium_unclaim_finder', RadiumUnclaimFinder::class],
            ['shuriken', Shuriken::class],
            ['speed_stick', SpeedStick::class],
            ['thorium_axe',ThoriumAxe::class],
            ['thorium_boots',ThoriumBoots::class],
            ['thorium_chestplate',ThoriumChestplate::class],
            ['thorium_hammer', ThoriumHammer::class],
            ['thorium_helmet', ThoriumHelmet::class],
            ['thorium_hoe', ThoriumHoe::class],
            ['thorium_ingot', ThoriumIngot::class],
            ['thorium_leggings', ThoriumLeggings::class],
            ['thorium_pickaxe', ThoriumPickaxe::class],
            ['thorium_seed_planter', ThoriumSeedPlanter::class],
            ['thorium_sword',ThoriumSword::class],
            ['thorium_unclaim_finder', ThoriumUnclaimFinder::class],
            ['uranium_axe', UraniumAxe::class],
            ['uranium_boots', UraniumBoots::class],
            ['uranium_chestplate',UraniumChestplate::class],
            ['uranium_dynamite', UraniumDynamite::class],
            ['uranium_hammer',UraniumHammer::class],
            ['uranium_helmet',UraniumHelmet::class],
            ['uranium_hoe', UraniumHoe::class],
            ['uranium_ingot', UraniumIngot::class],
            ['uranium_leggings', UraniumLeggings::class],
            ['uranium_pickaxe', UraniumPickaxe::class],
            ['uranium_seed_planter', UraniumSeedPlanter::class],
            ['uranium_shovel',UraniumShovel::class],
            ['uranium_sword', UraniumSword::class],
            ['uranium_unclaim_finder', UraniumUnclaimFinder::class],
            ['thorium_shovel', ThoriumShovel::class],
            ['isotope_shovel', IsotopeShovel::class],
            ['radium_shovel', RadiumShovel::class],
            ['obsidian_breaker', ObsidianBreaker::class] //next item id 868
        ];
        foreach ($items as $customItem){
            $name = $customItem[0];
            $name = str_replace("_", " ", $name);
            $name = ucfirst($name);
            CustomiesItemFactory::getInstance()->registerItem($customItem[1], "hiroshima:" . $customItem[0], $name);
        }
        self::$imageSizeConfig = null;
    }

    private static function registerImageSize(){
        self::$imageSizeConfig = new Config(Loader::getInstance()->getDataFolder() . 'imageSize.yml', Config::YAML);
        //if (HiroCoreMain::DEV_MODE){
        //    $path = 'C:\Users\123\AppData\Local\Packages\Microsoft.MinecraftUWP_8wekyb3d8bbwe\LocalCache\minecraftpe\packcache\resource\83r7Y3xKAAA=\textures\items';
        //    foreach (scandir($path) as $file){
        //        if (in_array($file, ['.', '..', 'nether_wart.png'])) continue;
        //        $image = getimagesize($path . "/" . $file);
        //        $size = $image[0];
        //        $file = substr($file, 0, -4);
        //        self::$imageSizeConfig->set($file, $size);
        //    }
        //    self::$imageSizeConfig->save();
        //}
    }

    public static function getImageSizeConfig(): ?Config
    {

        return self::$imageSizeConfig ?? null;
    }

    private static function initTextureJson(){
        $config = new Config('C:\Users\123\AppData\Local\Packages\Microsoft.MinecraftUWP_8wekyb3d8bbwe\LocalCache\minecraftpe\packcache\resource\83r7Y3xKAAA=\textures\item_texture.json', Config::JSON);
        $path = 'C:\Users\123\AppData\Local\Packages\Microsoft.MinecraftUWP_8wekyb3d8bbwe\LocalCache\minecraftpe\packcache\resource\83r7Y3xKAAA=\textures\items';
        $all = [];
        foreach (scandir($path) as $file){
            if (in_array($file, ['.', '..', 'nether_wart.png'])) continue;
            $file = substr($file, 0, -4);
            $all[$file] = ['textures' => "textures/items/" . $file];
        }
        $config->set('texture_data', $all);
        $config->save();
    }
}

