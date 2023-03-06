<?php

namespace HiroTeam\HiroCore\entities\custom\dynamite;

class DynamiteEntity extends BaseDynamite
{
    public static function getNetworkTypeId(): string
    {
        return "hiroshima:dynamite";
    }

    protected function getCustomDamage(): float
    {
        return mt_rand(8, 10);
    }
}