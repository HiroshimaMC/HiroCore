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

namespace HiroTeam\HiroCore\utils;

use pocketmine\item\Item;
use pocketmine\item\ItemFactory;
use pocketmine\item\VanillaItems;
use pocketmine\nbt\tag\StringTag;
use pocketmine\utils\CloningRegistryTrait;

/**
 * This doc-block is generated automatically, do not modify it manually.
 * This must be regenerated whenever registry members are added, removed or changed.
 * @see build/generate-registry-annotations.php
 * @generate-registry-docblock
 *
 * @method static Item DENY()
 * @method static Item ACCEPT()
 * @method static Item BLOCK_SLOT()
 */
final class CustomInventoryItem
{
    use CloningRegistryTrait;

    private function __construct()
    {
        //NOOP
    }

    /**
     * @return Item[]
     * @phpstan-return array<string, Item>
     */
    public static function getAll(): array
    {
        //phpstan doesn't support generic traits yet :(
        /** @var Item[] $result */
        $result = self::_registryGetAll();
        return $result;
    }

    public static function getSelectedTag(Item $item): ?string
    {
        $tag = $item->getNamedTag();
        if (!$tag->getTag('selected') instanceof StringTag) return null;
        return $tag->getString('selected');
    }

    protected static function setup(): void
    {
        $factory = ItemFactory::getInstance();

        $items = [
            ['deny', $factory->get(-161)],
            ['accept', VanillaItems::ARROW()],
            ['block_slot', $factory->get(160, 15)],

        ];
        /**
         * @var  string $name
         * @var Item $item
         */
        foreach ($items as [$name, $item]) {
            $tag = $item->getNamedTag();
            $tag->setString('selected', $name);
            $item->setNamedTag($tag);
            $item->setCustomName(' ');
            self::register($name, $item);
        }
    }

    protected static function register(string $name, Item $item): void
    {
        self::_registryRegister($name, $item);
    }
}
