<?php

namespace HiroTeam\HiroCore\items;

use pocketmine\data\bedrock\LegacyBlockIdToStringIdMap;
use pocketmine\data\bedrock\LegacyToStringBidirectionalIdMap;
use pocketmine\network\mcpe\convert\ItemTranslator;

use ReflectionClass;

use HiroTeam\HiroCore\blocks\VanillaBlockIds;

use const pocketmine\BEDROCK_DATA_PATH;
use const pocketmine\BEDROCK_ITEM_UPGRADE_SCHEMA_PATH;

class RuntimeIdsManager {

	const RUNTIME_IDS = [
		"minecraft:spyglass" => [VanillaItemsIds::SPYGLASS],
		"minecraft:copper_ore" => [VanillaItemsIds::COPPER_ORE, VanillaBlockIds::COPPER_ORE],
		"minecraft:copper_block" => [VanillaItemsIds::COPPER_BLOCK, VanillaBlockIds::COPPER_BLOCK],
		"minecraft:raw_copper_block" => [VanillaItemsIds::RAW_COPPER_BLOCK, VanillaBlockIds::RAW_COPPER_BLOCK],
		"minecraft:raw_iron_block" => [VanillaItemsIds::RAW_IRON_BLOCK, VanillaBlockIds::RAW_IRON_BLOCK],
		"minecraft:raw_gold_block" => [VanillaItemsIds::RAW_GOLD_BLOCK, VanillaBlockIds::RAW_GOLD_BLOCK],
		"minecraft:deepslate_copper_ore" => [VanillaItemsIds::DEEPSLATE_COPPER_ORE, VanillaBlockIds::DEEPSLATE_COPPER_ORE],
		"minecraft:infested_deepslate" => [VanillaItemsIds::INFESTED_DEEPSLATE, VanillaBlockIds::INFESTED_DEEPSLATE],
		"minecraft:cracked_deepslate_bricks" => [VanillaItemsIds::CRACKED_DEEPSLATE_BRICKS, VanillaBlockIds::CRACKED_DEEPSLATE_BRICKS],
		"minecraft:cracked_deepslate_tiles" => [VanillaItemsIds::CRACKED_DEEPSLATE_TILES, VanillaBlockIds::CRACKED_DEEPSLATE_TILES],
		"minecraft:deepslate_emerald_ore" => [VanillaItemsIds::DEEPSLATE_EMERALD_ORE, VanillaBlockIds::DEEPSLATE_EMERALD_ORE],
		"minecraft:deepslate_coal_ore" => [VanillaItemsIds::DEEPSLATE_COAL_ORE, VanillaBlockIds::DEEPSLATE_COAL_ORE],
		"minecraft:deepslate_diamond_ore" => [VanillaItemsIds::DEEPSLATE_DIAMOND_ORE, VanillaBlockIds::DEEPSLATE_DIAMOND_ORE],
		"minecraft:lit_deepslate_redstone_ore" => [VanillaItemsIds::LIT_DEEPSLATE_REDSTONE_ORE, VanillaBlockIds::LIT_DEEPSLATE_REDSTONE_ORE],
		"minecraft:deepslate_redstone_ore" => [VanillaItemsIds::DEEPSLATE_REDSTONE_ORE, VanillaBlockIds::DEEPSLATE_REDSTONE_ORE],
		"minecraft:deepslate_gold_ore" => [VanillaItemsIds::DEEPSLATE_GOLD_ORE, VanillaBlockIds::DEEPSLATE_GOLD_ORE],
		"minecraft:deepslate_iron_ore" => [VanillaItemsIds::DEEPSLATE_IRON_ORE, VanillaBlockIds::DEEPSLATE_IRON_ORE],
		"minecraft:deepslate_lapis_ore" => [VanillaItemsIds::DEEPSLATE_LAPIS_ORE, VanillaBlockIds::DEEPSLATE_LAPIS_ORE],
		"minecraft:deepslate_brick_double_slab" => [VanillaItemsIds::DEEPSLATE_BRICK_DOUBLE_SLAB, VanillaBlockIds::DEEPSLATE_BRICK_DOUBLE_SLAB],
		"minecraft:deepslate_tile_double_slab" => [VanillaItemsIds::DEEPSLATE_TILE_DOUBLE_SLAB, VanillaBlockIds::DEEPSLATE_TILE_DOUBLE_SLAB],
		"minecraft:polished_deepslate_double_slab" => [VanillaItemsIds::POLISHED_DEEPSLATE_DOUBLE_SLAB, VanillaBlockIds::POLISHED_DEEPSLATE_DOUBLE_SLAB],
		"minecraft:cobbled_deepslate_double_slab" => [VanillaItemsIds::COBBLED_DEEPSLATE_DOUBLE_SLAB, VanillaBlockIds::COBBLED_DEEPSLATE_DOUBLE_SLAB],
		"minecraft:chiseled_deepslate" => [VanillaItemsIds::CHISELED_DEEPSLATE, VanillaBlockIds::CHISELED_DEEPSLATE],
		"minecraft:deepslate_brick_wall" => [VanillaItemsIds::DEEPSLATE_BRICK_WALL, VanillaBlockIds::DEEPSLATE_BRICK_WALL],
		"minecraft:deepslate_brick_stairs" => [VanillaItemsIds::DEEPSLATE_BRICK_STAIRS, VanillaBlockIds::DEEPSLATE_BRICK_STAIRS],
		"minecraft:deepslate_brick_slab" => [VanillaItemsIds::DEEPSLATE_BRICK_SLAB, VanillaBlockIds::DEEPSLATE_BRICK_SLAB],
		"minecraft:deepslate_bricks" => [VanillaItemsIds::DEEPSLATE_BRICKS, VanillaBlockIds::DEEPSLATE_BRICKS],
		"minecraft:deepslate_tile_wall" => [VanillaItemsIds::DEEPSLATE_TILE_WALL, VanillaBlockIds::DEEPSLATE_TILE_WALL],
		"minecraft:deepslate_tile_stairs" => [VanillaItemsIds::DEEPSLATE_TILE_STAIRS, VanillaBlockIds::DEEPSLATE_TILE_STAIRS],
		"minecraft:deepslate_tile_slab" => [VanillaItemsIds::DEEPSLATE_TILE_SLAB, VanillaBlockIds::DEEPSLATE_TILE_SLAB],
		"minecraft:deepslate_tiles" => [VanillaItemsIds::DEEPSLATE_TILE, VanillaBlockIds::DEEPSLATE_TILE],
		"minecraft:polished_deepslate_wall" => [VanillaItemsIds::POLISHED_DEEPSLATE_WALL, VanillaBlockIds::POLISHED_DEEPSLATE_WALL],
		"minecraft:polished_deepslate_stairs" => [VanillaItemsIds::POLISHED_DEEPSLATE_STAIRS, VanillaBlockIds::POLISHED_DEEPSLATE_STAIRS],
		"minecraft:polished_deepslate_slab" => [VanillaItemsIds::POLISHED_DEEPSLATE_SLAB, VanillaBlockIds::POLISHED_DEEPSLATE_SLAB],
		"minecraft:polished_deepslate" => [VanillaItemsIds::POLISHED_DEEPSLATE, VanillaBlockIds::POLISHED_DEEPSLATE],
		"minecraft:cobbled_deepslate_wall" => [VanillaItemsIds::COBBLED_DEEPSLATE_WALL, VanillaBlockIds::COBBLED_DEEPSLATE_WALL],
		"minecraft:cobbled_deepslate_stairs" => [VanillaItemsIds::COBBLED_DEEPSLATE_STAIRS, VanillaBlockIds::COBBLED_DEEPSLATE_STAIRS],
		"minecraft:cobbled_deepslate_slab" => [VanillaItemsIds::COBBLED_DEEPSLATE_SLAB, VanillaBlockIds::COBBLED_DEEPSLATE_SLAB],
		"minecraft:cobbled_deepslate" => [VanillaItemsIds::COBBLED_DEEPSLATE, VanillaBlockIds::COBBLED_DEEPSLATE],
		"minecraft:deepslate" => [VanillaItemsIds::DEEPSLATE, VanillaBlockIds::DEEPSLATE],
		"minecraft:tinted_glass" => [VanillaItemsIds::TINTED_GLASS, VanillaBlockIds::TINTED_GLASS],
	];

	public static function registerAllItems() {
		$reflectionClass = new ReflectionClass(ItemTranslator::getInstance());
		$property = $reflectionClass->getProperty("simpleCoreToNetMapping");
		$property->setAccessible(true);
		$value = $property->getValue(ItemTranslator::getInstance());

		$property2 = $reflectionClass->getProperty("simpleNetToCoreMapping");
		$property2->setAccessible(true);
		$value2 = $property2->getValue(ItemTranslator::getInstance());

		$runtimeIds = json_decode(file_get_contents(BEDROCK_DATA_PATH . 'required_item_list.json'), true);
		$itemIds = json_decode(file_get_contents(BEDROCK_ITEM_UPGRADE_SCHEMA_PATH . 'item_legacy_id_map.json'), true);

		foreach (self::RUNTIME_IDS as $name => $id) {
			$itemIds[$name] = $id[0];
			$itemId = $itemIds[$name];
			$runtimeId = $runtimeIds[$name]["runtime_id"];
			$value[$itemId] = $runtimeId;
			$value2[$runtimeId] = $itemId;
			$property->setValue(ItemTranslator::getInstance(), $value);
			$property2->setValue(ItemTranslator::getInstance(), $value2);
		}

		$property->setValue(ItemTranslator::getInstance(), $value);
		$property2->setValue(ItemTranslator::getInstance(), $value2);
	}

	public static function registerAllBlocks() : void{
		$legacyBlockIdToStringIdMap = LegacyBlockIdToStringIdMap::getInstance();
		$stringToLegacy = new \ReflectionProperty(LegacyToStringBidirectionalIdMap::class, 'stringToLegacy');
		$stringToLegacy->setAccessible(true);
		$stringToLegacyArray = $legacyBlockIdToStringIdMap->getStringToLegacyMap();
		$legacyToString = new \ReflectionProperty(LegacyToStringBidirectionalIdMap::class, 'legacyToString');
		$legacyToString->setAccessible(true);
		$legacyToStringArray = $legacyBlockIdToStringIdMap->getLegacyToStringMap();

		foreach(self::RUNTIME_IDS as $stringId => $legacyBlockId){
			if(count($legacyBlockId) > 1){
				$stringToLegacyArray[$stringId] = $legacyBlockId[1];
				$stringToLegacy->setValue($legacyBlockIdToStringIdMap, $stringToLegacyArray);
				$legacyToStringArray[$legacyBlockId[1]] = $stringId;
				$legacyToString->setValue($legacyBlockIdToStringIdMap, $legacyToStringArray);
			}
		}
	}
}