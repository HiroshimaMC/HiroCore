<?php

namespace HiroTeam\HiroCore\entities;

use customiesdevs\customies\entity\CustomiesEntityFactory;
use HiroTeam\HiroCore\entities\basic\BoxEntity;
use HiroTeam\HiroCore\entities\basic\StrategicTNT;
use HiroTeam\HiroCore\entities\custom\dynamite\DynamiteEntity;
use HiroTeam\HiroCore\entities\custom\dynamite\UraniumDynamiteEntity;
use HiroTeam\HiroCore\entities\custom\ShurikenEntity;
use HiroTeam\HiroCore\entities\hostile\Blaze;
use HiroTeam\HiroCore\entities\hostile\CaveSpider;
use HiroTeam\HiroCore\entities\hostile\Creeper;
use HiroTeam\HiroCore\entities\hostile\Drowned;
use HiroTeam\HiroCore\entities\hostile\ElderGuardian;
use HiroTeam\HiroCore\entities\normal\Boat;
use HiroTeam\HiroCore\entities\passive\Bat;
use HiroTeam\HiroCore\entities\passive\Bee;
use HiroTeam\HiroCore\entities\passive\Cat;
use HiroTeam\HiroCore\entities\passive\Chicken;
use HiroTeam\HiroCore\entities\passive\Cod;
use HiroTeam\HiroCore\entities\passive\Cow;
use HiroTeam\HiroCore\entities\passive\Dolphin;
use HiroTeam\HiroCore\entities\passive\Donkey;
use HiroTeam\HiroCore\entities\utility\FloatingTextEntity;
use HiroTeam\HiroCore\entities\utility\Slapper;
use pocketmine\data\bedrock\EntityLegacyIds;
use pocketmine\entity\EntityDataHelper;
use pocketmine\entity\EntityFactory;
use pocketmine\nbt\tag\CompoundTag;
use pocketmine\world\World;

class EntityManager
{

    public static function init(): void
    {
        $factory = EntityFactory::getInstance();

        $factory->register(Lightning::class, function (World $world, CompoundTag $nbt): Lightning {
            return new Lightning(EntityDataHelper::parseLocation($nbt, $world), $nbt);
        }, ["Lightning", "minecraft:lightning"]);
        $factory->register(BoxEntity::class, function (World $world, CompoundTag $nbt): BoxEntity {
            return new BoxEntity(EntityDataHelper::parseLocation($nbt, $world), $nbt);
        }, ["Box", "minecraft:box"]);
        $factory->register(StrategicTNT::class, function (World $world, CompoundTag $nbt): StrategicTNT {
            return new StrategicTNT(EntityDataHelper::parseLocation($nbt, $world), $nbt);
        }, ["StrategicTNT", "minecraft:strategic_tnt"]);
        $factory->register(Boat::class, function (World $world, CompoundTag $nbt): Boat {
            return new Boat(EntityDataHelper::parseLocation($nbt, $world), $nbt);
        }, ["Boat", "minecraft:boat"]);

        // PASSIVE
		$factory->register(Bat::class, function (World $world, CompoundTag $nbt): Bat {
			return new Bat(EntityDataHelper::parseLocation($nbt, $world), $nbt);
		}, ["Bat", "minecraft:bat"], EntityLegacyIds::BAT);
		$factory->register(Bee::class, function (World $world, CompoundTag $nbt): Bee {
			return new Bee(EntityDataHelper::parseLocation($nbt, $world), $nbt);
		}, ["Bee", "minecraft:bee"], 122);
		$factory->register(Cat::class, function (World $world, CompoundTag $nbt): Cat {
			return new Cat(EntityDataHelper::parseLocation($nbt, $world), $nbt);
		}, ["Cat", "minecraft:cat"], EntityLegacyIds::CAT);
		$factory->register(Chicken::class, function (World $world, CompoundTag $nbt): Chicken {
			return new Chicken(EntityDataHelper::parseLocation($nbt, $world), $nbt);
		}, ["Chicken", "minecraft:chicken"], EntityLegacyIds::CHICKEN);
		$factory->register(Cod::class, function (World $world, CompoundTag $nbt): Cod {
			return new Cod(EntityDataHelper::parseLocation($nbt, $world), $nbt);
		}, ["Cod", "minecraft:cod"], EntityLegacyIds::COD);
		$factory->register(Cow::class, function (World $world, CompoundTag $nbt): Cow {
			return new Cow(EntityDataHelper::parseLocation($nbt, $world), $nbt);
		}, ["Cow", "minecraft:cow"], EntityLegacyIds::COW);
		$factory->register(Dolphin::class, function (World $world, CompoundTag $nbt): Dolphin {
			return new Dolphin(EntityDataHelper::parseLocation($nbt, $world), $nbt);
		}, ["Dolphin", "minecraft:dolphin"], EntityLegacyIds::DOLPHIN);
		$factory->register(Donkey::class, function (World $world, CompoundTag $nbt): Donkey {
			return new Donkey(EntityDataHelper::parseLocation($nbt, $world), $nbt);
		}, ["Donkey", "minecraft:donkey"], EntityLegacyIds::DONKEY);

		// HOSTILE
		$factory->register(Blaze::class, function (World $world, CompoundTag $nbt): Blaze {
            return new Blaze(EntityDataHelper::parseLocation($nbt, $world), $nbt);
        }, ["Blaze", "minecraft:blaze"], EntityLegacyIds::BLAZE);
        $factory->register(CaveSpider::class, function (World $world, CompoundTag $nbt): CaveSpider {
            return new CaveSpider(EntityDataHelper::parseLocation($nbt, $world), $nbt);
        }, ["CaveSpider", "minecraft:cave_spider"], EntityLegacyIds::CAVE_SPIDER);
        $factory->register(Creeper::class, function (World $world, CompoundTag $nbt): Creeper {
            return new Creeper(EntityDataHelper::parseLocation($nbt, $world), $nbt);
        }, ["Creeper", "minecraft:creeper"], EntityLegacyIds::CREEPER);
        $factory->register(Drowned::class, function (World $world, CompoundTag $nbt): Drowned {
            return new Drowned(EntityDataHelper::parseLocation($nbt, $world), $nbt);
        }, ["Drowned", "minecraft:drowned"], EntityLegacyIds::DROWNED);
        $factory->register(ElderGuardian::class, function (World $world, CompoundTag $nbt): ElderGuardian {
            return new ElderGuardian(EntityDataHelper::parseLocation($nbt, $world), $nbt);
        }, ["ElderGuardian", "minecraft:elder_guardian"], EntityLegacyIds::ELDER_GUARDIAN);

        $factory->register(Slapper::class, function (World $world, CompoundTag $nbt): Slapper {
            return new Slapper(EntityDataHelper::parseLocation($nbt, $world), Slapper::parseSkinNBT($nbt), $nbt);
        }, ['Slapper']);

        $factory->register(FloatingTextEntity::class, function (World $world, CompoundTag $nbt): FloatingTextEntity {
            return new FloatingTextEntity(EntityDataHelper::parseLocation($nbt, $world), $nbt);
        }, ["FloatingText"], EntityLegacyIds::PIG);

        CustomiesEntityFactory::getInstance()->registerEntity(DynamiteEntity::class, "hiroshima:dynamite");
        CustomiesEntityFactory::getInstance()->registerEntity(UraniumDynamiteEntity::class, "hiroshima:uranium_dynamite");
        CustomiesEntityFactory::getInstance()->registerEntity(ShurikenEntity::class, "hiroshima:shuriken");

    }
}