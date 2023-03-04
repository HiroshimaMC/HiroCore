<?php

/*
 *
 *  ____            _        _   __  __ _                  __  __ ____
 * |  _ \ ___   ___| | _____| |_|  \/  (_)_ __   ___      |  \/  |  _ \
 * | |_) / _ \ / __| |/ / _ \ __| |\/| | | '_ \ / _ \_____| |\/| | |_) |
 * |  __/ (_) | (__|   <  __/ |_| |  | | | | | |  __/_____| |  | |  __/
 * |_|   \___/ \___|_|\_\___|\__|_|  |_|_|_| |_|\___|     |_|  |_|_|
 *
 * This program is free software: you can redistribute it and/or modify
 * it under the terms of the GNU Lesser General Public License as published by
 * the Free Software Foundation, either version 3 of the License, or
 * (at your option) any later version.
 *
 * @author PocketMine Team
 * @link http://www.pocketmine.net/
 *
 *
 */

declare(strict_types=1);

namespace HiroTeam\HiroCore\enchantment;

use pocketmine\event\entity\EntityDamageEvent;
use pocketmine\item\enchantment\Enchantment;
use pocketmine\item\enchantment\EnchantmentInstance;
use pocketmine\item\enchantment\ItemFlags;
use pocketmine\item\enchantment\Rarity;
use pocketmine\item\enchantment\SharpnessEnchantment;
use pocketmine\item\Item;
use pocketmine\lang\KnownTranslationFactory;
use pocketmine\utils\RegistryTrait;

/**
 * This doc-block is generated automatically, do not modify it manually.
 * This must be regenerated whenever registry members are added, removed or changed.
 * @see build/generate-registry-annotations.php
 * @generate-registry-docblock
 *
 * @method static Enchantment ISOTOPE_COMPRESSED()
 * @method static Enchantment ADMIN_AXE()
 * @method static Enchantment SHURIKEN_PERMUTATION()
 */
final class CustomEnchantments{
    use RegistryTrait;

    private const ROMAIN_NUMERALS = [
        1 => 'I',
        2 => 'II',
        3 => 'III',
        4 => 'IV',
        5 => 'V',
        6 => 'VI',
        7 => 'VII',
        8 => 'VIII',
        9 => 'IX',
        10 => 'X',
    ];

    protected static function setup() : void{

        self::register("ISOTOPE_COMPRESSED", new Enchantment('', Rarity::MYTHIC, ItemFlags::NONE, ItemFlags::NONE, 1));
        self::register("ADMIN_AXE", new Enchantment('', Rarity::MYTHIC, ItemFlags::AXE, ItemFlags::NONE, 1));
        self::register("SHURIKEN_PERMUTATION", new Enchantment('Permutation', Rarity::MYTHIC, ItemFlags::NONE, ItemFlags::NONE, 1));
    }

    protected static function register(string $name, Enchantment $member) : void{
        self::_registryRegister($name, $member);
    }

    /**
     * @return Enchantment[]
     * @phpstan-return array<string, Enchantment>
     */
    public static function getAll() : array{
        /**
         * @var Enchantment[] $result
         * @phpstan-var array<string, Enchantment> $result
         */
        $result = self::_registryGetAll();
        return $result;
    }

    public static function addCustomEnchant(Item $item, Enchantment $enchantment, int $level = 1){
        $item->addEnchantment(new EnchantmentInstance($enchantment, $level));
        $enchantmentName = "\n§7" . $enchantment->getName() . " ";
        $enchantmentName .= array_key_exists($level, self::ROMAIN_NUMERALS) ? self::ROMAIN_NUMERALS[$level] : $level;
        $item->setCustomName($item->getName() . ' ' . $enchantmentName);
    }
}
