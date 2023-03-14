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

namespace HiroTeam\HiroCore\crafting;

use pocketmine\crafting\FurnaceType;
use pocketmine\world\sound\BlastFurnaceSound;

final class CustomFurnaceType
{
    public static function init()
    {
        $class = new \ReflectionClass(FurnaceType::class);
        $register = $class->getMethod('register');
        $register->setAccessible(true);
        $constructor = $class->getConstructor();
        $constructor->setAccessible(true);
        $instance = $class->newInstanceWithoutConstructor();
        $constructor->invoke($instance, "radium_furnace", 50, new BlastFurnaceSound());
        $register->invoke(null, $instance);

        $ref = new \ReflectionClass(FurnaceType::RADIUM_FURNACE());
        $property = $ref->getProperty('runtimeId');
        $property->setAccessible(true);
        $property->setValue(FurnaceType::RADIUM_FURNACE(), FurnaceType::FURNACE()->id());
    }
}
