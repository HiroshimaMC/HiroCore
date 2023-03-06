<?php

namespace HiroTeam\HiroCore\entities\custom\dynamite;

class UraniumDynamiteEntity extends BaseDynamite
{

    protected float $explosionSize = 6;

    public static function getNetworkTypeId(): string
    {
        return "hiroshima:uranium_dynamite";
    }

    protected function getCustomDamage(): float
    {
        return mt_rand(18, 22);
    }
}