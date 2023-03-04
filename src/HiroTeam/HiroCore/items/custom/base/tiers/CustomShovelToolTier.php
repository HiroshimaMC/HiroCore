<?php

namespace HiroTeam\HiroCore\items\custom\base\tiers;

use pocketmine\utils\EnumTrait;

/**
 * This doc-block is generated automatically, do not modify it manually.
 * This must be regenerated whenever registry members are added, removed or changed.
 * @see build/generate-registry-annotations.php
 * @generate-registry-docblock
 *
 * @method static CustomPickaxeToolTier URANIUM()
 * @method static CustomPickaxeToolTier RADIUM()
 * @method static CustomPickaxeToolTier THORIUM()
 * @method static CustomPickaxeToolTier ISOTOPE()
 */

class CustomShovelToolTier implements ICustomTier
{
    use EnumTrait {
        __construct as Enum___construct;
    }

    protected static function setup() : void{
        self::registerAll(
            new self("uranium", 7, 4000, 5, 4),
            new self("radium", 8, 6000, 5, 4),
            new self("thorium", 9, 9000, 6, 4),
            new self("isotope", 10, 10000, 6, 3),
        );
    }

    /** @var int */
    private $harvestLevel;
    /** @var int */
    private $maxDurability;
    /** @var int */
    private $baseAttackPoints;
    /** @var int */
    private $baseEfficiency;

    private function __construct(string $name, int $harvestLevel, int $maxDurability, int $baseAttackPoints, int $baseEfficiency){
        $this->Enum___construct($name);
        $this->harvestLevel = $harvestLevel;
        $this->maxDurability = $maxDurability;
        $this->baseAttackPoints = $baseAttackPoints;
        $this->baseEfficiency = $baseEfficiency;
    }

    public function getHarvestLevel() : int{
        return $this->harvestLevel;
    }

    public function getMaxDurability() : int{
        return $this->maxDurability;
    }

    public function getBaseAttackPoints() : int{
        return $this->baseAttackPoints;
    }

    public function getBaseEfficiency() : int{
        return $this->baseEfficiency;
    }

}