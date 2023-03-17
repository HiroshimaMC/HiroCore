<?php

namespace HiroTeam\HiroCore\blocks;

use customiesdevs\customies\block\CustomiesBlockFactory;
use customiesdevs\customies\block\Material;
use customiesdevs\customies\block\Model;
use HiroTeam\HiroCore\blocks\custom\base\BaseDurabilityObsidian;
use HiroTeam\HiroCore\blocks\custom\drawer\DiamondDrawerBlock;
use HiroTeam\HiroCore\blocks\custom\drawer\DrawerBlock;
use HiroTeam\HiroCore\blocks\custom\drawer\DrawerPackedBlock;
use HiroTeam\HiroCore\blocks\custom\drawer\RadiumDrawerBlock;
use HiroTeam\HiroCore\blocks\custom\drawer\UraniumDrawerBlock;
use HiroTeam\HiroCore\blocks\custom\Jammer;
use HiroTeam\HiroCore\blocks\custom\obsidian\Obsidian;
use HiroTeam\HiroCore\blocks\custom\obsidian\RenforcedObsidian;
use HiroTeam\HiroCore\blocks\custom\RadiumFurnace;
use HiroTeam\HiroCore\blocks\custom\SlimePad;
use HiroTeam\HiroCore\blocks\custom\xpbush\XpBush0;
use HiroTeam\HiroCore\blocks\custom\xpbush\XpBush1;
use HiroTeam\HiroCore\blocks\custom\XpStorage;
use HiroTeam\HiroCore\blocks\luckyBlock\LuckyBlock;
use HiroTeam\HiroCore\blocks\vanilla\basalt\Basalt;
use HiroTeam\HiroCore\blocks\vanilla\basalt\PolishedBasalt;
use HiroTeam\HiroCore\blocks\vanilla\basalt\SmoothBasalt;
use HiroTeam\HiroCore\blocks\vanilla\blackstone\Blackstone;
use HiroTeam\HiroCore\blocks\vanilla\blackstone\ChiseledPolishedBlackstone;
use HiroTeam\HiroCore\blocks\vanilla\blackstone\GildedBlackstone;
use HiroTeam\HiroCore\blocks\vanilla\blackstone\PolishedBlackStone;
use HiroTeam\HiroCore\blocks\vanilla\buttons\PolishedBlackstoneButton;
use HiroTeam\HiroCore\blocks\vanilla\buttons\WoodenButton;
use HiroTeam\HiroCore\blocks\vanilla\campfire\Campfire;
use HiroTeam\HiroCore\blocks\vanilla\campfire\SoulCampfire;
use HiroTeam\HiroCore\blocks\vanilla\chain\Chain;
use HiroTeam\HiroCore\blocks\vanilla\farming\Composter;
use HiroTeam\HiroCore\blocks\vanilla\fire\Fire;
use HiroTeam\HiroCore\blocks\vanilla\fire\SoulFire;
use HiroTeam\HiroCore\blocks\vanilla\light\Shroomlight;
use HiroTeam\HiroCore\blocks\vanilla\light\SoulLantern;
use HiroTeam\HiroCore\blocks\vanilla\light\SoulTorch;
use HiroTeam\HiroCore\blocks\vanilla\misc\Conduit;
use HiroTeam\HiroCore\blocks\vanilla\netherrack\Nylium;
use HiroTeam\HiroCore\blocks\vanilla\netherrack\WarpedNylium;
use HiroTeam\HiroCore\blocks\vanilla\obsidian\CryingObsidian;
use HiroTeam\HiroCore\blocks\vanilla\ores\NetherGoldOre;
use HiroTeam\HiroCore\blocks\vanilla\portals\Portal;
use HiroTeam\HiroCore\blocks\vanilla\sign\FloorSign;
use HiroTeam\HiroCore\blocks\vanilla\sign\WallSign;
use HiroTeam\HiroCore\blocks\vanilla\slabs\Slab;
use HiroTeam\HiroCore\blocks\vanilla\vines\TwistingVines;
use HiroTeam\HiroCore\blocks\vanilla\vines\WeepingVines;
use HiroTeam\HiroCore\blocks\vanilla\wart\WarpedNetherWart;
use HiroTeam\HiroCore\blocks\vanilla\wood\Hyphae;
use HiroTeam\HiroCore\blocks\vanilla\wood\Log;
use HiroTeam\HiroCore\blocks\vanilla\wood\Planks;
use HiroTeam\HiroCore\items\custom\base\tiers\CustomPickaxeToolTier;
use HiroTeam\HiroCore\items\RuntimeIdsManager;
use HiroTeam\HiroCore\items\VanillaItemsIds;
use HiroTeam\HiroCore\Loader;
use HiroTeam\HiroCore\resources\Resources;
use HiroTeam\HiroCore\tile\custom\DrawerTile;
use HiroTeam\HiroCore\tile\custom\JammerTile;
use HiroTeam\HiroCore\tile\custom\RadiumFurnaceTile;
use HiroTeam\HiroCore\tile\custom\XpBushTile;
use HiroTeam\HiroCore\tile\custom\XpStorageTile;
use HiroTeam\HiroCore\tile\vanilla\Campfire as TileCampfire;
use HiroTeam\HiroCore\tile\vanilla\Conduit as TileConduit;
use pocketmine\block\Block;
use pocketmine\block\BlockBreakInfo as BBI;
use pocketmine\block\BlockFactory;
use pocketmine\block\BlockIdentifier;
use pocketmine\block\BlockIdentifierFlattened;
use pocketmine\block\BlockLegacyIds;
use pocketmine\block\BlockToolType;
use pocketmine\block\Door;
use pocketmine\block\Fence;
use pocketmine\block\FenceGate;
use pocketmine\block\Opaque;
use pocketmine\block\Stair;
use pocketmine\block\StonePressurePlate;
use pocketmine\block\tile\NormalFurnace as TileNormalFurnace;
use pocketmine\block\tile\Sign as TileSign;
use pocketmine\block\utils\SlabType;
use pocketmine\block\utils\TreeType;
use pocketmine\block\Wall;
use pocketmine\block\WoodenPressurePlate;
use pocketmine\block\WoodenTrapdoor;
use pocketmine\inventory\CreativeInventory;
use pocketmine\item\StringToItemParser;
use pocketmine\item\ToolTier;
use pocketmine\math\Vector3;
use pocketmine\network\mcpe\convert\RuntimeBlockMapping;
use pocketmine\scheduler\AsyncTask;
use pocketmine\Server;
use ReflectionMethod;

class BlockManager
{

    public static function init(): void
    {
        self::initializeRuntimeIds();
        self::initCustomBlock();
        RuntimeIdsManager::registerAllBlocks();

        /** @var BlockFactory $factory */
        $factory = BlockFactory::getInstance();
        $parser = StringToItemParser::getInstance();
        foreach ([new Fire(), new Obsidian(), new Portal()] as $block) {
            $factory->register($block, true);
            $parser->override($block->getName(), fn(string $input) => $block->asItem());
        }


        // NETHERRACK DIRT
        self::registerBlock(new Nylium(new BlockIdentifier(VanillaBlockIds::NYLIUM, 0, VanillaItemsIds::NYLIUM), "Crimson Nylium", new BBI(1, BlockToolType::PICKAXE)));
        self::registerBlock(new WarpedNylium(new BlockIdentifier(VanillaBlockIds::WARPED_NYLIUM, 0, VanillaItemsIds::WARPED_NYLIUM), "Warped Nylium", new BBI(1, BlockToolType::PICKAXE, ToolTier::WOOD()->getHarvestLevel())));

        // NETHERITE
        self::registerBlock(new Opaque(new BlockIdentifier(VanillaBlockIds::ANCIENT_DEBRIS, 0, VanillaItemsIds::ANCIENT_DEBRIS), "Ancient Debris", new BBI(30, BlockToolType::PICKAXE, ToolTier::DIAMOND()->getHarvestLevel(), 6000)));
        self::registerBlock(new Opaque(new BlockIdentifier(VanillaBlockIds::NETHERITE_BLOCK, 0, VanillaItemsIds::NETHERITE_BLOCK), "Netherite Block", new BBI(50, BlockToolType::PICKAXE, ToolTier::DIAMOND()->getHarvestLevel(), 6000)));

        self::registerBlock(new NetherGoldOre(new BlockIdentifier(VanillaBlockIds::NETHER_GOLD_ORE, 0, VanillaItemsIds::NETHER_GOLD_ORE), "Nether Gold Ore", new BBI(3, BlockToolType::PICKAXE, ToolTier::WOOD()->getHarvestLevel(), 3)));

        // BASALT
        self::registerBlock(new Basalt(new BlockIdentifier(VanillaBlockIds::BASALT, 0, VanillaItemsIds::BASALT), "Basalt", new BBI(1.25, BlockToolType::PICKAXE, ToolTier::WOOD()->getHarvestLevel(), 4.2)));
        self::registerBlock(new PolishedBasalt(new BlockIdentifier(VanillaBlockIds::POLISHED_BASALT, 0, VanillaItemsIds::POLISHED_BASALT), "Polished Basalt", new BBI(1.25, BlockToolType::PICKAXE, ToolTier::WOOD()->getHarvestLevel(), 4.2)));
        self::registerBlock(new SmoothBasalt(new BlockIdentifier(VanillaBlockIds::SMOOTH_BASALT, 0, VanillaItemsIds::SMOOTH_BASALT), "Smooth Basalt", new BBI(1.25, BlockToolType::PICKAXE, ToolTier::WOOD()->getHarvestLevel(), 4.2)));

        // BLACKSTONE
        $blackstoneBreakInfo = new BBI(1.5, BlockToolType::PICKAXE, ToolTier::WOOD()->getHarvestLevel(), 6);

        self::registerBlock(new Blackstone(new BlockIdentifier(VanillaBlockIds::BLACKSTONE, 0, VanillaItemsIds::BLACKSTONE), "Blackstone", $blackstoneBreakInfo));
        self::registerBlock(new PolishedBlackStone(new BlockIdentifier(VanillaBlockIds::POLISHED_BLACKSTONE, 0, VanillaItemsIds::POLISHED_BLACKSTONE), "Polished Blackstone", $blackstoneBreakInfo));
        self::registerBlock(new ChiseledPolishedBlackstone(new BlockIdentifier(VanillaBlockIds::CHISELED_POLISHED_BLACKSTONE, 0, VanillaItemsIds::CHISELED_POLISHED_BLACKSTONE), "Chiseled Polished Blackstone", $blackstoneBreakInfo));
        self::registerBlock(new GildedBlackstone(new BlockIdentifier(VanillaBlockIds::GILDED_BLACKSTONE, 0, VanillaItemsIds::GILDED_BLACKSTONE), "Gilded Blackstone", $blackstoneBreakInfo));

        self::registerBlock(new PolishedBlackstoneButton(new BlockIdentifier(VanillaBlockIds::POLISHED_BLACKSTONE_BUTTON, 0, VanillaItemsIds::POLISHED_BLACKSTONE_BUTTON), "Polished Blackstone Button", new BBI(0.5, BlockToolType::PICKAXE, ToolTier::WOOD()->getHarvestLevel())));

        self::registerBlock(new Stair(new BlockIdentifier(VanillaBlockIds::POLISHED_BLACKSTONE_BRICK_STAIRS, 0, VanillaItemsIds::POLISHED_BLACKSTONE_BRICK_STAIRS), "Polished Blackstone Brick Stairs", new BBI(3, BlockToolType::AXE, 0, 6)));
        self::registerBlock(new Stair(new BlockIdentifier(VanillaBlockIds::BLACKSTONE_STAIRS, 0, VanillaItemsIds::BLACKSTONE_STAIRS), "Blackstone Stairs", new BBI(3, BlockToolType::AXE, 0, 6)));
        self::registerBlock(new Stair(new BlockIdentifier(VanillaBlockIds::POLISHED_BLACKSTONE_STAIRS, 0, VanillaItemsIds::POLISHED_BLACKSTONE_STAIRS), "Polished Blackstone Stairs", new BBI(3, BlockToolType::AXE, 0, 6)));
        self::registerBlock(new Opaque(new BlockIdentifier(VanillaBlockIds::POLISHED_BLACKSTONE_BRICKS, 0, VanillaItemsIds::POLISHED_BLACKSTONE_BRICKS), "Polished Blackstone Bricks", $blackstoneBreakInfo));
        self::registerBlock(new Opaque(new BlockIdentifier(VanillaBlockIds::CRACKED_POLISHED_BLACKSTONE_BRICKS, 0, VanillaItemsIds::CRACKED_POLISHED_BLACKSTONE_BRICKS), "Cracked Polished Blackstone Bricks", $blackstoneBreakInfo));
        self::registerBlock(new StonePressurePlate(new BlockIdentifier(VanillaBlockIds::POLISHED_BLACKSTONE_PRESSURE_PLATE, 0, VanillaItemsIds::POLISHED_BLACKSTONE_PRESSURE_PLATE), "Polished Blackstone Pressure Plate", new BBI(0.5, BlockToolType::PICKAXE, ToolTier::WOOD()->getHarvestLevel())));

        $wallBreakInfo = new BBI(2.0, BlockToolType::PICKAXE, ToolTier::WOOD()->getHarvestLevel(), 30.0);
        self::registerBlock(new Wall(new BlockIdentifier(VanillaBlockIds::BLACKSTONE_WALL, 0, VanillaItemsIds::BLACKSTONE_WALL), "Blackstone Wall", $wallBreakInfo));
        self::registerBlock(new Wall(new BlockIdentifier(VanillaBlockIds::POLISHED_BLACKSTONE_WALL, 0, VanillaItemsIds::POLISHED_BLACKSTONE_WALL), "Polished Blackstone Wall", $wallBreakInfo));
        self::registerBlock(new Wall(new BlockIdentifier(VanillaBlockIds::POLISHED_BLACKSTONE_BRICK_WALL, 0, VanillaItemsIds::POLISHED_BLACKSTONE_BRICK_WALL), "Polished Blackstone Brick Wall", $wallBreakInfo));

        self::registerBlock(new TwistingVines(new BlockIdentifier(VanillaBlockIds::TWISTING_VINES, 0, VanillaItemsIds::TWISTING_VINES), "Twisting Vines", BBI::instant()));
        self::registerBlock(new WeepingVines(new BlockIdentifier(VanillaBlockIds::WEEPING_VINES, 0, VanillaItemsIds::WEEPING_VINES), "Weeping Vines", BBI::instant()));

        // CHAIN
        self::registerBlock(new Chain(new BlockIdentifier(VanillaBlockIds::CHAIN, 0, VanillaItemsIds::CHAIN_BLOCK), "Chain", new BBI(5, BlockToolType::PICKAXE, ToolTier::WOOD()->getHarvestLevel(), 6)), false, false);

        // WOOD
        $class = new \ReflectionClass(TreeType::class);
        $register = $class->getMethod('register');
        $register->setAccessible(true);
        $constructor = $class->getConstructor();
        $constructor->setAccessible(true);

        $instance = $class->newInstanceWithoutConstructor();
        $constructor->invoke($instance, 'crimson', 'Crimson', 6);
        $register->invoke(null, $instance);
        $instance = $class->newInstanceWithoutConstructor();
        $constructor->invoke($instance, 'warped', 'Warped', 7);
        $register->invoke(null, $instance);

        self::registerBlock(new Planks(new BlockIdentifier(VanillaBlockIds::CRIMSON_PLANKS, 0, VanillaItemsIds::CRIMSON_PLANKS), "Crimson Planks", new BBI(2, BlockToolType::AXE, 0, 3)));
        self::registerBlock(new Planks(new BlockIdentifier(VanillaBlockIds::WARPED_PLANKS, 0, VanillaItemsIds::WARPED_PLANKS), "Warped Planks", new BBI(2, BlockToolType::AXE, 0, 3)));

        self::registerBlock(new Log(new BlockIdentifier(VanillaBlockIds::CRIMSON_STEM, 0, VanillaItemsIds::CRIMSON_STEM), "Crimson Stem", new BBI(2, BlockToolType::AXE, 0, 10), TreeType::CRIMSON(), false));
        self::registerBlock(new Log(new BlockIdentifier(VanillaBlockIds::WARPED_STEM, 0, VanillaItemsIds::WARPED_STEM), "Warped Stem", new BBI(2, BlockToolType::AXE, 0, 10), TreeType::WARPED(), false));
        self::registerBlock(new Log(new BlockIdentifier(VanillaBlockIds::CRIMSON_STRIPPED_STEM, 0, VanillaItemsIds::CRIMSON_STRIPPED_STEM), "Crimson Stripped Stem", new BBI(2, BlockToolType::AXE, 0, 10), TreeType::CRIMSON(), true));
        self::registerBlock(new Log(new BlockIdentifier(VanillaBlockIds::WARPED_STRIPPED_STEM, 0, VanillaItemsIds::WARPED_STRIPPED_STEM), "Warped Stripped Stem", new BBI(2, BlockToolType::AXE, 0, 10), TreeType::WARPED(), true));

        self::registerBlock(new Hyphae(new BlockIdentifier(VanillaBlockIds::CRIMSON_HYPHAE, 0, VanillaItemsIds::CRIMSON_HYPHAE), "Crimson Hyphae", new BBI(2, BlockToolType::AXE, 0, 10), TreeType::CRIMSON(), false));
        self::registerBlock(new Hyphae(new BlockIdentifier(VanillaBlockIds::WARPED_HYPHAE, 0, VanillaItemsIds::WARPED_HYPHAE), "Warped Hyphae", new BBI(2, BlockToolType::AXE, 0, 10), TreeType::WARPED(), false));

        self::registerBlock(new Hyphae(new BlockIdentifier(VanillaBlockIds::CRIMSON_STRIPPED_HYPHAE, 0, VanillaItemsIds::CRIMSON_STRIPPED_HYPHAE), "Crimson Stripped Hyphae", new BBI(2, BlockToolType::AXE, 0, 10), TreeType::CRIMSON(), true));
        self::registerBlock(new Hyphae(new BlockIdentifier(VanillaBlockIds::WARPED_STRIPPED_HYPHAE, 0, VanillaItemsIds::WARPED_STRIPPED_HYPHAE), "Warped Stripped Hyphae", new BBI(2, BlockToolType::AXE, 0, 10), TreeType::WARPED(), true));

        self::registerBlock(new Door(new BlockIdentifier(VanillaBlockIds::CRIMSON_DOOR, 0, VanillaItemsIds::CRIMSON_DOOR), "Crimson Door", new BBI(3, BlockToolType::AXE)), false);
        self::registerBlock(new Door(new BlockIdentifier(VanillaBlockIds::WARPED_DOOR, 0, VanillaItemsIds::WARPED_DOOR), "Warped Door", new BBI(3, BlockToolType::AXE)), false);

        self::registerBlock(new Fence(new BlockIdentifier(VanillaBlockIds::CRIMSON_FENCE, 0, VanillaItemsIds::CRIMSON_FENCE), "Crimson Fence", new BBI(2, BlockToolType::AXE, 0, 3)));
        self::registerBlock(new Fence(new BlockIdentifier(VanillaBlockIds::WARPED_FENCE, 0, VanillaItemsIds::WARPED_FENCE), "Warped Fence", new BBI(2, BlockToolType::AXE, 0, 3)));

        self::registerBlock(new FenceGate(new BlockIdentifier(VanillaBlockIds::CRIMSON_FENCE_GATE, 0, VanillaItemsIds::CRIMSON_FENCE_GATE), "Crimson Fence Gate", new BBI(2, BlockToolType::AXE, 0, 3)));
        self::registerBlock(new FenceGate(new BlockIdentifier(VanillaBlockIds::WARPED_FENCE_GATE, 0, VanillaItemsIds::WARPED_FENCE_GATE), "Warped Fence Gate", new BBI(2, BlockToolType::AXE, 0, 3)));

        self::registerBlock(new WoodenTrapdoor(new BlockIdentifier(VanillaBlockIds::CRIMSON_TRAPDOOR, 0, VanillaItemsIds::CRIMSON_TRAPDOOR), "Crimson Trapdoor", new BBI(3, BlockToolType::AXE, 0, 15)));
        self::registerBlock(new WoodenTrapdoor(new BlockIdentifier(VanillaBlockIds::WARPED_TRAPDOOR, 0, VanillaItemsIds::WARPED_TRAPDOOR), "Warped Trapdoor", new BBI(3, BlockToolType::AXE, 0, 15)));

        self::registerBlock(new Stair(new BlockIdentifier(VanillaBlockIds::CRIMSON_STAIRS, 0, VanillaItemsIds::CRIMSON_STAIRS), "Crimson Stairs", new BBI(3, BlockToolType::AXE, 0, 6)));
        self::registerBlock(new Stair(new BlockIdentifier(VanillaBlockIds::WARPED_STAIRS, 0, VanillaItemsIds::WARPED_STAIRS), "Warped Stairs", new BBI(3, BlockToolType::AXE, 0, 6)));

        $woodenButtonBreakInfo = new BBI(0.5, BlockToolType::AXE);
        self::registerBlock(new WoodenButton(new BlockIdentifier(VanillaBlockIds::CRIMSON_BUTTON, 0, VanillaItemsIds::CRIMSON_BUTTON), "Crimson Button", $woodenButtonBreakInfo));
        self::registerBlock(new WoodenButton(new BlockIdentifier(VanillaBlockIds::WARPED_BUTTON, 0, VanillaItemsIds::WARPED_BUTTON), "Warped Button", $woodenButtonBreakInfo));

        // CAMPFIRE
        self::registerBlock(new Campfire(new BlockIdentifier(VanillaBlockIds::CAMPFIRE, 0, VanillaItemsIds::CAMPFIRE, TileCampfire::class), "Campfire", new BBI(2, BlockToolType::AXE, 0, 10)), false, false);
        self::registerBlock(new SoulCampfire(new BlockIdentifier(VanillaBlockIds::SOUL_CAMPFIRE, 0, VanillaItemsIds::SOUL_CAMPFIRE, TileCampfire::class), "Soul Campfire", new BBI(2, BlockToolType::AXE, 0, 10)), false, false);

        $signBreakInfo = new BBI(1.0, BlockToolType::AXE);
        self::registerBlock(new FloorSign(new BlockIdentifier(VanillaBlockIds::CRIMSON_FLOOR_SIGN, 0, VanillaItemsIds::CRIMSON_FLOOR_SIGN, TileSign::class), "Crimson Floor Sign", $signBreakInfo), true, false);
        self::registerBlock(new WallSign(new BlockIdentifier(VanillaBlockIds::CRIMSON_WALL_SIGN, 0, VanillaItemsIds::CRIMSON_WALL_SIGN, TileSign::class), "Crimson Wall Sign", $signBreakInfo), true, false);
        self::registerBlock(new FloorSign(new BlockIdentifier(VanillaBlockIds::WARPED_FLOOR_SIGN, 0, VanillaItemsIds::WARPED_FLOOR_SIGN, TileSign::class), "Warped Floor Sign", $signBreakInfo), true, false);
        self::registerBlock(new WallSign(new BlockIdentifier(VanillaBlockIds::WARPED_WALL_SIGN, 0, VanillaItemsIds::WARPED_WALL_SIGN, TileSign::class), "Warped Wall Sign", $signBreakInfo), true, false);

        $pressurePlateBreakInfo = new BBI(0.5, BlockToolType::AXE);
        self::registerBlock(new WoodenPressurePlate(new BlockIdentifier(VanillaBlockIds::CRIMSON_PRESSURE_PLATE, 0), "Crimson Pressure Plate", $pressurePlateBreakInfo));
        self::registerBlock(new WoodenPressurePlate(new BlockIdentifier(VanillaBlockIds::WARPED_PRESSURE_PLATE, 0), "Warped Pressure Plate", $pressurePlateBreakInfo));

        // LIGHTS
        self::registerBlock(new Shroomlight(new BlockIdentifier(VanillaBlockIds::SHROOMLIGHT, 0, VanillaItemsIds::SHROOMLIGHT), "Shroomlight", new BBI(1, BlockToolType::HOE)));
        self::registerBlock(new SoulTorch(new BlockIdentifier(VanillaBlockIds::SOUL_TORCH, 0, VanillaItemsIds::SOUL_TORCH), "Soul Torch", BBI::instant()));
        self::registerBlock(new SoulLantern(new BlockIdentifier(VanillaBlockIds::SOUL_LANTERN, 0, VanillaItemsIds::SOUL_LANTERN), "Soul Lantern", new BBI(3.5, BlockToolType::PICKAXE, ToolTier::WOOD()->getHarvestLevel(), 3.5)));
        self::registerBlock(new SoulFire(new BlockIdentifier(VanillaBlockIds::SOUL_FIRE, 0, VanillaItemsIds::SOUL_FIRE), "Soul Fire", BBI::instant()), true, false);
       // self::registerBlock(new Portal(new BlockIdentifier(VanillaBlockIds::PORTAL, 0, 90), "Nether portal", BBI::instant()), true, false);

        self::registerBlock(new WarpedNetherWart(new BlockIdentifier(VanillaBlockIds::WARPED_WART, 0, VanillaItemsIds::WARPED_WART), "Warped Wart Block", new BBI(1, BlockToolType::HOE, 0, 5)));

        // TINTED GLASS: Not work
        self::registerBlock(new Opaque(new BlockIdentifier(VanillaBlockIds::TINTED_GLASS, 0, VanillaItemsIds::TINTED_GLASS), "Tinted Glass", new BBI(0.3, BlockToolType::NONE, 0, 0.3)));

        // CRYING OBSIDIAN
        self::registerBlock(new CryingObsidian(new BlockIdentifier(VanillaBlockIds::CRYING_OBSIDIAN, 0, VanillaItemsIds::CRYING_OBSIDIAN), "Crying Obsidian", new BBI(50, BlockToolType::PICKAXE, ToolTier::DIAMOND()->getHarvestLevel(), 6000)));

        // COPPER
        self::registerBlock(new Opaque(new BlockIdentifier(VanillaBlockIds::COPPER_ORE, 0, VanillaItemsIds::COPPER_ORE), "Copper Ore", new BBI(3, BlockToolType::PICKAXE, ToolTier::STONE()->getHarvestLevel(), 3)));
        self::registerBlock(new Opaque(new BlockIdentifier(VanillaBlockIds::COPPER_BLOCK, 0, VanillaItemsIds::COPPER_BLOCK), "Block of Copper", new BBI(3, BlockToolType::PICKAXE, ToolTier::STONE()->getHarvestLevel(), 6)));

        // RAW BLOCKS
        self::registerBlock(new Opaque(new BlockIdentifier(VanillaBlockIds::RAW_COPPER_BLOCK, 0, VanillaItemsIds::RAW_COPPER_BLOCK), "Raw Copper Copper", new BBI(5, BlockToolType::PICKAXE, ToolTier::STONE()->getHarvestLevel(), 6)));
        self::registerBlock(new Opaque(new BlockIdentifier(VanillaBlockIds::RAW_IRON_BLOCK, 0, VanillaItemsIds::RAW_IRON_BLOCK), "Raw Iron Block", new BBI(5, BlockToolType::PICKAXE, ToolTier::STONE()->getHarvestLevel(), 6)));
        self::registerBlock(new Opaque(new BlockIdentifier(VanillaBlockIds::RAW_GOLD_BLOCK, 0, VanillaItemsIds::RAW_GOLD_BLOCK), "Raw Gold Block", new BBI(5, BlockToolType::PICKAXE, ToolTier::IRON()->getHarvestLevel(), 6)));

        // DEEPSLATE ORES
        self::registerBlock(new Opaque(new BlockIdentifier(VanillaBlockIds::DEEPSLATE_COPPER_ORE, 0, VanillaItemsIds::DEEPSLATE_COPPER_ORE), "Deepslate Copper Ore", new BBI(4.5, BlockToolType::PICKAXE, ToolTier::STONE()->getHarvestLevel(), 3)));
        self::registerBlock(new Opaque(new BlockIdentifier(VanillaBlockIds::DEEPSLATE_IRON_ORE, 0, VanillaItemsIds::DEEPSLATE_IRON_ORE), "Deepslate Iron Ore", new BBI(4.5, BlockToolType::PICKAXE, ToolTier::STONE()->getHarvestLevel(), 3)));
        self::registerBlock(new Opaque(new BlockIdentifier(VanillaBlockIds::DEEPSLATE_GOLD_ORE, 0, VanillaItemsIds::DEEPSLATE_GOLD_ORE), "Deepslate Gold Ore", new BBI(4.5, BlockToolType::PICKAXE, ToolTier::IRON()->getHarvestLevel(), 3)));
        self::registerBlock(new Opaque(new BlockIdentifier(VanillaBlockIds::DEEPSLATE_DIAMOND_ORE, 0, VanillaItemsIds::DEEPSLATE_DIAMOND_ORE), "Deepslate Diamond Ore", new BBI(4.5, BlockToolType::PICKAXE, ToolTier::IRON()->getHarvestLevel(), 3)));
        self::registerBlock(new Opaque(new BlockIdentifier(VanillaBlockIds::DEEPSLATE_LAPIS_ORE, 0, VanillaItemsIds::DEEPSLATE_LAPIS_ORE), "Deepslate Lapis Ore", new BBI(4.5, BlockToolType::PICKAXE, ToolTier::IRON()->getHarvestLevel(), 3)));
        self::registerBlock(new Opaque(new BlockIdentifier(VanillaBlockIds::DEEPSLATE_EMERALD_ORE, 0, VanillaItemsIds::DEEPSLATE_EMERALD_ORE), "Deepslate Emerald Ore", new BBI(4.5, BlockToolType::PICKAXE, ToolTier::IRON()->getHarvestLevel(), 3)));
        self::registerBlock(new Opaque(new BlockIdentifier(VanillaBlockIds::DEEPSLATE_COAL_ORE, 0, VanillaItemsIds::DEEPSLATE_COAL_ORE), "Deepslate Coal Ore", new BBI(4.5, BlockToolType::PICKAXE, ToolTier::STONE()->getHarvestLevel(), 3)));
        self::registerBlock(new Opaque(new BlockIdentifierFlattened(VanillaBlockIds::DEEPSLATE_REDSTONE_ORE, [VanillaBlockIds::LIT_DEEPSLATE_REDSTONE_ORE], 0), "Desplate Redstone Ore", new BBI(4.5, BlockToolType::PICKAXE, ToolTier::IRON()->getHarvestLevel())));

        // DEEPSLATE
        $deepslateBlockBreakInfo = new BBI(3, BlockToolType::PICKAXE, ToolTier::WOOD()->getHarvestLevel(), 6);
        $deepslateVariantBlockBreakInfo = new BBI(3.5, BlockToolType::PICKAXE, ToolTier::WOOD()->getHarvestLevel(), 6);

        self::registerBlock(new Opaque(new BlockIdentifier(VanillaBlockIds::DEEPSLATE, 0, VanillaItemsIds::DEEPSLATE), "Deepslate", $deepslateBlockBreakInfo));
        self::registerBlock(new Opaque(new BlockIdentifier(VanillaBlockIds::COBBLED_DEEPSLATE, 0, VanillaItemsIds::COBBLED_DEEPSLATE), "Cobbled Deepslate", $deepslateVariantBlockBreakInfo));
        self::registerSlab(new Slab(new BlockIdentifierFlattened(VanillaBlockIds::COBBLED_DEEPSLATE_SLAB, [VanillaBlockIds::COBBLED_DEEPSLATE_DOUBLE_SLAB], 0), "Cobbled Deepslate Slab", $deepslateVariantBlockBreakInfo));
        self::registerBlock(new Stair(new BlockIdentifier(VanillaBlockIds::COBBLED_DEEPSLATE_STAIRS, 0, VanillaItemsIds::COBBLED_DEEPSLATE_STAIRS), "Cobbled Deepslate Stairs", $deepslateVariantBlockBreakInfo));
        self::registerBlock(new Wall(new BlockIdentifier(VanillaBlockIds::COBBLED_DEEPSLATE_WALL, 0, VanillaItemsIds::COBBLED_DEEPSLATE_WALL), "Cobbled Deepslate Wall", $deepslateVariantBlockBreakInfo));

        self::registerBlock(new Opaque(new BlockIdentifier(VanillaBlockIds::POLISHED_DEEPSLATE, 0, VanillaItemsIds::POLISHED_DEEPSLATE), "Polished Deepslate", $deepslateVariantBlockBreakInfo));
        self::registerSlab(new Slab(new BlockIdentifierFlattened(VanillaBlockIds::POLISHED_DEEPSLATE_SLAB, [VanillaBlockIds::POLISHED_DEEPSLATE_DOUBLE_SLAB], 0), "Polished Deepslate Slab", $deepslateVariantBlockBreakInfo));
        self::registerBlock(new Stair(new BlockIdentifier(VanillaBlockIds::POLISHED_DEEPSLATE_STAIRS, 0, VanillaItemsIds::POLISHED_DEEPSLATE_STAIRS), "Polished Deepslate Stairs", $deepslateVariantBlockBreakInfo));
        self::registerBlock(new Wall(new BlockIdentifier(VanillaBlockIds::POLISHED_DEEPSLATE_WALL, 0, VanillaItemsIds::POLISHED_DEEPSLATE_WALL), "Polished Deepslate Wall", $deepslateVariantBlockBreakInfo));

        self::registerBlock(new Opaque(new BlockIdentifier(VanillaBlockIds::DEEPSLATE_TILE, 0, VanillaItemsIds::DEEPSLATE_TILE), "Deepslate Tiles", $deepslateVariantBlockBreakInfo));
        self::registerSlab(new Slab(new BlockIdentifierFlattened(VanillaBlockIds::DEEPSLATE_TILE_SLAB, [VanillaBlockIds::DEEPSLATE_TILE_DOUBLE_SLAB], 0), "Deepslate Tile Slab", $deepslateVariantBlockBreakInfo));
        self::registerBlock(new Stair(new BlockIdentifier(VanillaBlockIds::DEEPSLATE_TILE_STAIRS, 0, VanillaItemsIds::DEEPSLATE_TILE_STAIRS), "Deepslate Tile Stairs", $deepslateVariantBlockBreakInfo));
        self::registerBlock(new Wall(new BlockIdentifier(VanillaBlockIds::DEEPSLATE_TILE_WALL, 0, VanillaItemsIds::DEEPSLATE_TILE_WALL), "Deepslate Tile Wall", $deepslateVariantBlockBreakInfo));

        self::registerBlock(new Opaque(new BlockIdentifier(VanillaBlockIds::DEEPSLATE_BRICKS, 0, VanillaItemsIds::DEEPSLATE_BRICKS), "Deepslate Bricks", $deepslateVariantBlockBreakInfo));
        self::registerSlab(new Slab(new BlockIdentifierFlattened(VanillaBlockIds::DEEPSLATE_BRICK_SLAB, [VanillaBlockIds::DEEPSLATE_BRICK_DOUBLE_SLAB], 0), "Deepslate Bricks Slab", $deepslateVariantBlockBreakInfo));
        self::registerBlock(new Stair(new BlockIdentifier(VanillaBlockIds::DEEPSLATE_BRICK_STAIRS, 0, VanillaItemsIds::DEEPSLATE_BRICK_STAIRS), "Deepslate Bricks Stairs", $deepslateVariantBlockBreakInfo));
        self::registerBlock(new Wall(new BlockIdentifier(VanillaBlockIds::DEEPSLATE_BRICK_WALL, 0, VanillaItemsIds::DEEPSLATE_BRICK_WALL), "Deepslate Bricks Wall", $deepslateVariantBlockBreakInfo));

        self::registerBlock(new Opaque(new BlockIdentifier(VanillaBlockIds::CHISELED_DEEPSLATE, 0, VanillaItemsIds::CHISELED_DEEPSLATE), "Chiseled Deepslate", $deepslateVariantBlockBreakInfo));
        self::registerBlock(new Opaque(new BlockIdentifier(VanillaBlockIds::CRACKED_DEEPSLATE_TILES, 0, VanillaItemsIds::CRACKED_DEEPSLATE_TILES), "Cracked Deepslate Tile", $deepslateVariantBlockBreakInfo));
        self::registerBlock(new Opaque(new BlockIdentifier(VanillaBlockIds::CRACKED_DEEPSLATE_BRICKS, 0, VanillaItemsIds::CRACKED_DEEPSLATE_BRICKS), "Cracked Deepslate Brick", $deepslateVariantBlockBreakInfo));

        self::registerBlock(new Opaque(new BlockIdentifier(VanillaBlockIds::INFESTED_DEEPSLATE, 0, VanillaItemsIds::INFESTED_DEEPSLATE), "Infested Deepslate", new BBI(1.5, BlockToolType::PICKAXE, ToolTier::WOOD()->getHarvestLevel(), 0.75)));

        // SLABS
        $planksBreakInfo = new BBI(2.0, BlockToolType::AXE, 0, 15.0);
        self::registerSlab(new Slab(new BlockIdentifierFlattened(VanillaBlockIds::BLACKSTONE_SLAB, [VanillaBlockIds::BLACKSTONE_DOUBLE_SLAB], 0, VanillaItemsIds::BLACKSTONE_SLAB), "Blackstone Slab", $blackstoneBreakInfo));
        self::registerSlab(new Slab(new BlockIdentifierFlattened(VanillaBlockIds::POLISHED_BLACKSTONE_SLAB, [VanillaBlockIds::POLISHED_BLACKSTONE_DOUBLE_SLAB], 0, VanillaItemsIds::POLISHED_BLACKSTONE_SLAB), "Polished Blackstone Slab", $blackstoneBreakInfo));
        self::registerSlab(new Slab(new BlockIdentifierFlattened(VanillaBlockIds::POLISHED_BLACKSTONE_BRICK_SLAB, [VanillaBlockIds::POLISHED_BLACKSTONE_BRICK_DOUBLE_SLAB], 0, VanillaItemsIds::POLISHED_BLACKSTONE_BRICK_SLAB), "Polished Blackstone Brick Slab", $blackstoneBreakInfo));

        self::registerSlab(new Slab(new BlockIdentifierFlattened(VanillaBlockIds::CRIMSON_SLAB, [VanillaBlockIds::CRIMSON_DOUBLE_SLAB], 0, VanillaItemsIds::CRIMSON_SLAB), "Crimson Slab", $planksBreakInfo));
        self::registerSlab(new Slab(new BlockIdentifierFlattened(VanillaBlockIds::WARPED_SLAB, [VanillaBlockIds::WARPED_DOUBLE_SLAB], 0, VanillaItemsIds::WARPED_SLAB), "Warped Slab", $planksBreakInfo));

        // MISC
        self::registerBlock(new Conduit(new BlockIdentifier(VanillaBlockIds::CONDUIT, 0, VanillaItemsIds::CONDUIT, TileConduit::class), "Conduit", new BBI(3, BlockToolType::PICKAXE)));

        // FARMING
        self::registerBlock(new Composter(new BlockIdentifier(VanillaBlockIds::COMPOSTER, 0, VanillaItemsIds::COMPOSTER)));

        Server::getInstance()->getAsyncPool()->addWorkerStartHook(function (int $worker): void {
            Server::getInstance()->getAsyncPool()->submitTaskToWorker(new class() extends AsyncTask {

                public function onRun(): void
                {
                    BlockManager::initializeRuntimeIds();
                }
            }, $worker);
        });
    }

    public static function registerBlock(Block $block, bool $registerToParser = true, bool $addToCreative = true): void
    {
        BlockFactory::getInstance()->register($block, true);
        if ($addToCreative && !CreativeInventory::getInstance()->contains($block->asItem())) {
            CreativeInventory::getInstance()->add($block->asItem());
        }
        if ($registerToParser) {
            $name = strtolower($block->getName());
            $name = str_replace(" ", "_", $name);
            StringToItemParser::getInstance()->registerBlock($name, fn() => $block);
        }
    }

    public static function initializeRuntimeIds(): void
    {
        $instance = RuntimeBlockMapping::getInstance();
        $method = new ReflectionMethod(RuntimeBlockMapping::class, "registerMapping");
        $method->setAccessible(true);

        $blockIdMap = json_decode(file_get_contents(Resources::getResourcesPath() . 'map/block_id_map.json'), true);
        $metaMap = [];

        foreach ($instance->getBedrockKnownStates() as $runtimeId => $nbt) {
            $mcpeName = $nbt->getString("name");
            $meta = isset($metaMap[$mcpeName]) ? ($metaMap[$mcpeName] + 1) : 0;
            $id = $blockIdMap[$mcpeName] ?? BlockLegacyIds::AIR;
            if ($id !== BlockLegacyIds::AIR && $meta <= 15 && !BlockFactory::getInstance()->isRegistered($id, $meta)) {
                $metaMap[$mcpeName] = $meta;
                $method->invoke($instance, $runtimeId, $id, $meta);
            }
        }
    }

    private static function registerSlab(Slab $slab): void
    {
        BlockManager::registerBlock($slab);
        $identifierFlattened = $slab->getIdInfo();
        if ($identifierFlattened instanceof BlockIdentifierFlattened) {
            BlockFactory::getInstance()->remap($identifierFlattened->getSecondId(), $identifierFlattened->getVariant() | 0x1, $slab->setSlabType(SlabType::DOUBLE()));
        }
    }

    private static function initCustomBlock()
    {
        /** @var CustomBlock[] $customBlocks */
        $customBlocks = [
            new CustomBlock(
                'renforced_obsidian',
                fn() => new RenforcedObsidian(new BlockIdentifier(1000, 0), 'Renforced obsidian', new BBI(60, BlockToolType::PICKAXE, CustomPickaxeToolTier::URANIUM()->getHarvestLevel(), BaseDurabilityObsidian::DEFAULT_BLAST_RESISTANCE))
            ),
            new CustomBlock(
                'isotope_block',
                fn() => new Block(new BlockIdentifier(1001, 0), 'Isotope block', new BBI(5, BlockToolType::PICKAXE, ToolTier::DIAMOND()->getHarvestLevel(), 30))
            ),
            new CustomBlock(
                'radium_block',
                fn() => new Block(new BlockIdentifier(1002, 0), 'Radium block', new BBI(5, BlockToolType::PICKAXE, ToolTier::DIAMOND()->getHarvestLevel(), 30))
            ),
            new CustomBlock(
                'radium_ore',
                fn() => new Block(new BlockIdentifier(1003, 0), 'Radium ore', new BBI(3, BlockToolType::PICKAXE, ToolTier::DIAMOND()->getHarvestLevel()))
            ),
            new CustomBlock(
                'random_ore',
                fn() => new Block(new BlockIdentifier(1004, 0), 'Random ore', new BBI(3, BlockToolType::PICKAXE, ToolTier::IRON()->getHarvestLevel()))
            ),
            new CustomBlock(
                'thorium_block',
                fn() => new Block(new BlockIdentifier(1005, 0), 'Thorium block', new BBI(5, BlockToolType::PICKAXE, ToolTier::DIAMOND()->getHarvestLevel(), 30))
            ),
            new CustomBlock(
                'thorium_ore',
                fn() => new Block(new BlockIdentifier(1006, 0), 'Thorium ore', new BBI(3, BlockToolType::PICKAXE, ToolTier::DIAMOND()->getHarvestLevel()))
            ),
            new CustomBlock(
                'uranium_block',
                fn() => new Block(new BlockIdentifier(1007, 0), 'Uranium block', new BBI(5, BlockToolType::PICKAXE, ToolTier::DIAMOND()->getHarvestLevel(), 30))
            ),
            new CustomBlock(
                'uranium_ore',
                fn() => new Block(new BlockIdentifier(1008, 0), 'Uranium ore', new BBI(3, BlockToolType::PICKAXE, ToolTier::DIAMOND()->getHarvestLevel()))
            ),
            new CustomBlock(
                'drawer',
                fn() => new DrawerBlock(new BlockIdentifier(1009, 0, null, DrawerTile::class), 'Drawer', new BBI(3.5, BlockToolType::AXE, ToolTier::IRON()->getHarvestLevel())),
                [
                    new Material(Material::TARGET_UP, "drawer_side", Material::RENDER_METHOD_ALPHA_TEST),
                    new Material(Material::TARGET_DOWN, "drawer_side", Material::RENDER_METHOD_ALPHA_TEST),
                    new Material(Material::TARGET_NORTH, "drawer_side", Material::RENDER_METHOD_ALPHA_TEST),
                    new Material(Material::TARGET_EAST, "drawer_side", Material::RENDER_METHOD_ALPHA_TEST),
                    new Material(Material::TARGET_SOUTH, "drawer_front", Material::RENDER_METHOD_ALPHA_TEST),
                    new Material(Material::TARGET_WEST, "drawer_side", Material::RENDER_METHOD_ALPHA_TEST)
                ],
                'geometry.drawer'
            ),
            new CustomBlock(
                'drawer_packed',
                fn() => new DrawerPackedBlock(new BlockIdentifier(1010, 0), 'Drawer packed', new BBI(3.5)),
                [
                    new Material(Material::TARGET_UP, "drawer_side", Material::RENDER_METHOD_ALPHA_TEST),
                    new Material(Material::TARGET_DOWN, "drawer_side", Material::RENDER_METHOD_ALPHA_TEST),
                    new Material(Material::TARGET_NORTH, "drawer_side", Material::RENDER_METHOD_ALPHA_TEST),
                    new Material(Material::TARGET_EAST, "drawer_side", Material::RENDER_METHOD_ALPHA_TEST),
                    new Material(Material::TARGET_SOUTH, "drawer_front_packed", Material::RENDER_METHOD_ALPHA_TEST),
                    new Material(Material::TARGET_WEST, "drawer_side", Material::RENDER_METHOD_ALPHA_TEST)
                ],
                'geometry.drawer'
            ),

            new CustomBlock(
                'cave_block',
                fn() => new Block(new BlockIdentifier(1011, 0), 'Cave block', new BBI(2))
            ),

            new CustomBlock(
                'lucky_block',
                fn() => new LuckyBlock(new BlockIdentifier(1012, 0), 'Lucky block', new BBI(3, BlockToolType::PICKAXE, ToolTier::IRON()->getHarvestLevel()))
            ),

            new CustomBlock(
                'elevator',
                fn() => new Block(new BlockIdentifier(1013, 0), 'Elevator', new BBI(3, BlockToolType::PICKAXE, ToolTier::IRON()->getHarvestLevel()))
            ),

            new CustomBlock(
                'diamond_drawer',
                fn() => new DiamondDrawerBlock(new BlockIdentifier(1014, 0, null, DrawerTile::class), 'Diamond drawer', new BBI(3.5, BlockToolType::AXE, ToolTier::IRON()->getHarvestLevel())),
                [
                    new Material(Material::TARGET_UP, "diamond_drawer_side", Material::RENDER_METHOD_ALPHA_TEST),
                    new Material(Material::TARGET_DOWN, "diamond_drawer_side", Material::RENDER_METHOD_ALPHA_TEST),
                    new Material(Material::TARGET_NORTH, "diamond_drawer_side", Material::RENDER_METHOD_ALPHA_TEST),
                    new Material(Material::TARGET_EAST, "diamond_drawer_side", Material::RENDER_METHOD_ALPHA_TEST),
                    new Material(Material::TARGET_SOUTH, "diamond_drawer_front", Material::RENDER_METHOD_ALPHA_TEST),
                    new Material(Material::TARGET_WEST, "diamond_drawer_side", Material::RENDER_METHOD_ALPHA_TEST)
                ],
                'geometry.drawer'
            ),

            new CustomBlock(
                'diamond_drawer_packed',
                fn() => new DrawerPackedBlock(new BlockIdentifier(1015, 0), 'Diamond drawer packed', new BBI(3.5)),
                [
                    new Material(Material::TARGET_UP, "diamond_drawer_side", Material::RENDER_METHOD_ALPHA_TEST),
                    new Material(Material::TARGET_DOWN, "diamond_drawer_side", Material::RENDER_METHOD_ALPHA_TEST),
                    new Material(Material::TARGET_NORTH, "diamond_drawer_side", Material::RENDER_METHOD_ALPHA_TEST),
                    new Material(Material::TARGET_EAST, "diamond_drawer_side", Material::RENDER_METHOD_ALPHA_TEST),
                    new Material(Material::TARGET_SOUTH, "diamond_drawer_front_packed", Material::RENDER_METHOD_ALPHA_TEST),
                    new Material(Material::TARGET_WEST, "diamond_drawer_side", Material::RENDER_METHOD_ALPHA_TEST)
                ],
                'geometry.drawer'
            ),

            new CustomBlock(
                'uranium_drawer',
                fn() => new UraniumDrawerBlock(new BlockIdentifier(1016, 0, null, DrawerTile::class), 'Uranium drawer', new BBI(3.5, BlockToolType::AXE, ToolTier::IRON()->getHarvestLevel())),
                [
                    new Material(Material::TARGET_UP, "uranium_drawer_side", Material::RENDER_METHOD_ALPHA_TEST),
                    new Material(Material::TARGET_DOWN, "uranium_drawer_side", Material::RENDER_METHOD_ALPHA_TEST),
                    new Material(Material::TARGET_NORTH, "uranium_drawer_side", Material::RENDER_METHOD_ALPHA_TEST),
                    new Material(Material::TARGET_EAST, "uranium_drawer_side", Material::RENDER_METHOD_ALPHA_TEST),
                    new Material(Material::TARGET_SOUTH, "uranium_drawer_front", Material::RENDER_METHOD_ALPHA_TEST),
                    new Material(Material::TARGET_WEST, "uranium_drawer_side", Material::RENDER_METHOD_ALPHA_TEST)
                ],
                'geometry.drawer'
            ),

            new CustomBlock(
                'uranium_drawer_packed',
                fn() => new DrawerPackedBlock(new BlockIdentifier(1017, 0), 'Uranium drawer packed', new BBI(3.5)),
                [
                    new Material(Material::TARGET_UP, "uranium_drawer_side", Material::RENDER_METHOD_ALPHA_TEST),
                    new Material(Material::TARGET_DOWN, "uranium_drawer_side", Material::RENDER_METHOD_ALPHA_TEST),
                    new Material(Material::TARGET_NORTH, "uranium_drawer_side", Material::RENDER_METHOD_ALPHA_TEST),
                    new Material(Material::TARGET_EAST, "uranium_drawer_side", Material::RENDER_METHOD_ALPHA_TEST),
                    new Material(Material::TARGET_SOUTH, "uranium_drawer_front_packed", Material::RENDER_METHOD_ALPHA_TEST),
                    new Material(Material::TARGET_WEST, "uranium_drawer_side", Material::RENDER_METHOD_ALPHA_TEST)
                ],
                'geometry.drawer'
            ),

            new CustomBlock(
                'radium_drawer',
                fn() => new RadiumDrawerBlock(new BlockIdentifier(1018, 0, null, DrawerTile::class), 'Radium drawer', new BBI(3.5, BlockToolType::AXE, ToolTier::IRON()->getHarvestLevel())),
                [
                    new Material(Material::TARGET_UP, "radium_drawer_side", Material::RENDER_METHOD_ALPHA_TEST),
                    new Material(Material::TARGET_DOWN, "radium_drawer_side", Material::RENDER_METHOD_ALPHA_TEST),
                    new Material(Material::TARGET_NORTH, "radium_drawer_side", Material::RENDER_METHOD_ALPHA_TEST),
                    new Material(Material::TARGET_EAST, "radium_drawer_side", Material::RENDER_METHOD_ALPHA_TEST),
                    new Material(Material::TARGET_SOUTH, "radium_drawer_front", Material::RENDER_METHOD_ALPHA_TEST),
                    new Material(Material::TARGET_WEST, "radium_drawer_side", Material::RENDER_METHOD_ALPHA_TEST)
                ],
                'geometry.drawer'
            ),

            new CustomBlock(
                'radium_drawer_packed',
                fn() => new DrawerPackedBlock(new BlockIdentifier(1019, 0), 'Radium drawer packed', new BBI(3.5)),
                [
                    new Material(Material::TARGET_UP, "radium_drawer_side", Material::RENDER_METHOD_ALPHA_TEST),
                    new Material(Material::TARGET_DOWN, "radium_drawer_side", Material::RENDER_METHOD_ALPHA_TEST),
                    new Material(Material::TARGET_NORTH, "radium_drawer_side", Material::RENDER_METHOD_ALPHA_TEST),
                    new Material(Material::TARGET_EAST, "radium_drawer_side", Material::RENDER_METHOD_ALPHA_TEST),
                    new Material(Material::TARGET_SOUTH, "radium_drawer_front_packed", Material::RENDER_METHOD_ALPHA_TEST),
                    new Material(Material::TARGET_WEST, "radium_drawer_side", Material::RENDER_METHOD_ALPHA_TEST)
                ],
                'geometry.drawer'
            ),
            new CustomBlock(
                'radium_furnace',
                fn() => new RadiumFurnace(new BlockIdentifier(1020, 0, null, RadiumFurnaceTile::class), 'Radium furnace', new BBI(3.5, BlockToolType::PICKAXE, ToolTier::DIAMOND()->getHarvestLevel())),
                [
                    new Material(Material::TARGET_UP, "radium_furnace_top", Material::RENDER_METHOD_ALPHA_TEST),
                    new Material(Material::TARGET_DOWN, "radium_furnace_side", Material::RENDER_METHOD_ALPHA_TEST),
                    new Material(Material::TARGET_NORTH, "radium_furnace_side", Material::RENDER_METHOD_ALPHA_TEST),
                    new Material(Material::TARGET_EAST, "radium_furnace_side", Material::RENDER_METHOD_ALPHA_TEST),
                    new Material(Material::TARGET_SOUTH, "radium_furnace_front_off", Material::RENDER_METHOD_ALPHA_TEST),
                    new Material(Material::TARGET_WEST, "radium_furnace_side", Material::RENDER_METHOD_ALPHA_TEST)
                ],
                'geometry.drawer'
            ),
            new CustomBlock(
                'radium_furnace_on',
                fn() => new RadiumFurnace(new BlockIdentifier(1021, 0, null, RadiumFurnaceTile::class), 'Radium furnace', new BBI(3.5, BlockToolType::PICKAXE, ToolTier::DIAMOND()->getHarvestLevel())),
                [
                    new Material(Material::TARGET_UP, "radium_furnace_top", Material::RENDER_METHOD_ALPHA_TEST),
                    new Material(Material::TARGET_DOWN, "radium_furnace_side", Material::RENDER_METHOD_ALPHA_TEST),
                    new Material(Material::TARGET_NORTH, "radium_furnace_side", Material::RENDER_METHOD_ALPHA_TEST),
                    new Material(Material::TARGET_EAST, "radium_furnace_side", Material::RENDER_METHOD_ALPHA_TEST),
                    new Material(Material::TARGET_SOUTH, "radium_furnace_front_on", Material::RENDER_METHOD_ALPHA_TEST),
                    new Material(Material::TARGET_WEST, "radium_furnace_side", Material::RENDER_METHOD_ALPHA_TEST)
                ]
            ),
            new CustomBlock(
                'jammer',
                fn() => new Jammer(new BlockIdentifier(1022, 0, null, JammerTile::class), 'Jammer', new BBI(3, BlockToolType::PICKAXE)),
                [],
                'geometry.jammer'
            ),
            new CustomBlock(
                'cobblebreaker',
                fn() => new Block(new BlockIdentifier(1023, 0), 'Cobble breaker', new BBI(3, BlockToolType::PICKAXE)),
                [],
                'geometry.cobblebreaker'
            ),
            new CustomBlock(
                'xp_storage',
                fn() => new XpStorage(new BlockIdentifier(1024, 0, null, XpStorageTile::class), 'Xp storage', new BBI(3, BlockToolType::PICKAXE)),
                [],
                'geometry.xp_storage'
            ),
            new CustomBlock(
                'xp_bush_0',
                fn() => new XpBush0(new BlockIdentifier(1025, 0, null, XpBushTile::class), 'Xp bush', new BBI(1))
            ),
            new CustomBlock(
                'xp_bush_1',
                fn() => new XpBush1(new BlockIdentifier(1026, 0, null, XpBushTile::class), 'Xp bush', new BBI(1))
            ),
            new CustomBlock(
                'slime_pad',
                fn() => new SlimePad(new BlockIdentifier(1027, 0, null, XpBushTile::class), 'Xp bush', new BBI(1)),
                [],
                'geometry.slime_pad',
                [new Vector3(-5, 0, -5), new Vector3(10, 5, 10)],
                false
            ),
            new CustomBlock(
                'iron_spikes',
                fn() => new Block(new BlockIdentifier(1028, 0), 'Iron spikes', new BBI(3.5, BlockToolType::PICKAXE, ToolTier::IRON()->getHarvestLevel(), 30)),
                [],
                'geometry.spikes',
                [],
                false
            ),
            new CustomBlock(
                'diamond_spikes',
                fn() => new Block(new BlockIdentifier(1029, 0), 'Diamond spikes', new BBI(3.5, BlockToolType::PICKAXE, ToolTier::IRON()->getHarvestLevel(), 30)),
                [],
                'geometry.spikes',
                [],
                false
            ),
            new CustomBlock(
                'uranium_spikes',
                fn() => new Block(new BlockIdentifier(1030, 0), 'Uranium spikes', new BBI(3.5, BlockToolType::PICKAXE, ToolTier::DIAMOND()->getHarvestLevel(), 30)),
                [],
                'geometry.spikes',
                [],
                false
            ),
            new CustomBlock(
                'radium_spikes',
                fn() => new Block(new BlockIdentifier(1031, 0), 'Radium spikes', new BBI(3.5, BlockToolType::PICKAXE, ToolTier::DIAMOND()->getHarvestLevel(), 30)),
                [],
                'geometry.spikes',
                [],
                false
            ),
            new CustomBlock(
                'thorium_spikes',
                fn() => new Block(new BlockIdentifier(1032, 0), 'Thorium spikes', new BBI(3.5, BlockToolType::PICKAXE, CustomPickaxeToolTier::RADIUM()->getHarvestLevel(), 6000)),
                [],
                'geometry.spikes',
                [],
                false
            ),
        ];
        //$customBlocks[] = new CustomBlock(
        //    'test',
        //    fn() => new Block(new BlockIdentifier(1013, 1), 'Elevator', new BBI(3, BlockToolType::PICKAXE, ToolTier::IRON()->getHarvestLevel())),
        //    [new Material(Material::TARGET_ALL, "radium_drawer_side", Material::RENDER_METHOD_ALPHA_TEST),]
        //);
        //$id = 2000;
        //$ghostBlockMeta = 0;
        //$default = new Config(Loader::getInstance()->getFile() . 'src\HiroTeam\HiroCore\resources\map\default_terrain_texture.json', Config::JSON);
        //foreach ($default->get('texture_data') as  $identifier => $data){
        //    $textures = $data['textures'];
        //    if (is_array($textures)) continue;
        //    if ($ghostBlockMeta >= 64){
        //        $id++;
        //        $ghostBlockMeta = 0;
        //    }
        //    var_dump($id.':'.$ghostBlockMeta);
        //    $customBlock = new CustomBlock(
        //        'ghost_' .$identifier,
        //        fn() => new GhostBlock(new BlockIdentifier($id, $ghostBlockMeta), 'Ghost block', new BBI(3.5)),
        //        [new Material(Material::TARGET_ALL, $identifier, Material::RENDER_METHOD_ALPHA_TEST)],
        //        'geometry.block',
        //        [],
        //        false,
        //        null,
        //        true
        //    );
        //    $customBlocks[] = $customBlock;
        //    $ghostBlockMeta++;
        //}
       //$customBlocks[] = new CustomBlock(
       //    'elevator2',
       //    fn() => new Block(new BlockIdentifier(1020, 0), 'Elevator2', new BBI(3, BlockToolType::PICKAXE, ToolTier::IRON()->getHarvestLevel())),
       //    [
       //        new Material(Material::TARGET_ALL, "elevator2", Material::RENDER_METHOD_ALPHA_TEST),
//
       //    ]
       //);
       // $customBlocks[] = new CustomBlock(
       //     'elevator3',
       //     fn() => new Block(new BlockIdentifier(1020,1), 'Elevator3', new BBI(3, BlockToolType::PICKAXE, ToolTier::IRON()->getHarvestLevel())),
       //     [ new Material(Material::TARGET_ALL, "random_ore", Material::RENDER_METHOD_ALPHA_TEST)]
       // );

        foreach ($customBlocks as $customBlock) {
            $vectors = $customBlock->getModelVectors();
            $model = new Model($customBlock->getMaterials(), $customBlock->getGeometry(), $vectors[0], $vectors[1], $customBlock->isCollision());
            CustomiesBlockFactory::getInstance()->registerBlock($customBlock->getGetBlock(), $customBlock->getIdentifier(), $model, $customBlock->getCreativeInfo()); #1000:-745
            if ($customBlock->isLogRegister()) {
                $block = CustomiesBlockFactory::getInstance()->get($customBlock->getIdentifier());
                $item = $block->asItem();
                $blockId = $block->getId();
                $itemId = $item->getId();
                Loader::getInstance()->getLogger()->info("[" . $customBlock->getIdentifier() . "] Block id: $blockId:" . $block->getMeta() . " | Item id: $itemId");
            }
        }
    }


    private static function registerAllMeta(CustomBlock $defaultCustomBlock, CustomBlock ...$additionalCustomBlock): void
    {
        $getDefaultBlock = $defaultCustomBlock->getGetBlock();
        $default = $getDefaultBlock();
        $ids = [];
        //BlockFactory::getInstance()->register($default);
        $vectors = $defaultCustomBlock->getModelVectors();
        $model = new Model($defaultCustomBlock->getMaterials(), $defaultCustomBlock->getGeometry(), $vectors[0], $vectors[1], $defaultCustomBlock->isCollision());
        CustomiesBlockFactory::getInstance()->registerBlock($getDefaultBlock, $defaultCustomBlock->getIdentifier(), $model, $defaultCustomBlock->getCreativeInfo());
        foreach ($default->getIdInfo()->getAllBlockIds() as $id) {
            $ids[$id] = $id;
        }
        foreach ($additionalCustomBlock as $customBlock) {
            $getBlock = $customBlock->getGetBlock();
            $block = $getBlock();
            //BlockFactory::getInstance()->register($block);
            CustomiesBlockFactory::getInstance()->registerBlock($getBlock, $customBlock->getIdentifier(), $model, $customBlock->getCreativeInfo());
            foreach ($block->getIdInfo()->getAllBlockIds() as $id) {
                $ids[$id] = $id;
            }
        }

        foreach ($ids as $id) {
            for ($meta = 0; $meta < 1 << Block::INTERNAL_METADATA_BITS; ++$meta) {
                if (!BlockFactory::getInstance()->isRegistered($id, $meta)) {
                    BlockFactory::getInstance()->remap($id, $meta, $default);
                }
            }
        }
    }

    //if (HiroCoreMain::DEV_MODE){
    //    $path = 'C:\Users\123\AppData\Local\Packages\Microsoft.MinecraftUWP_8wekyb3d8bbwe\LocalCache\minecraftpe\packcache\resource\83r7Y3xKAAA=\models\blocks/';
    //    foreach ($blocksData as $blockData){
    //        $targetPath = $path .  $blockData[0] . '.geo.json';
    //        if (!is_file($targetPath)){
    //            copy($path . 'custom.geo.json', $targetPath);
    //        }
    //    }
    //}

}