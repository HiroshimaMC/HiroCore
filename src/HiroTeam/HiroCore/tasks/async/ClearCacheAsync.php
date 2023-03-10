<?php

namespace HiroTeam\HiroCore\tasks\server\async;

use HiroTeam\HiroCore\blocks\custom\base\BaseDurabilityObsidian;
use pocketmine\scheduler\AsyncTask;

class ClearCacheAsync extends AsyncTask
{
    private array $dynamiteDurability;

    public function __construct()
    {
        $this->dynamiteDurability = BaseDurabilityObsidian::$blocksResistance;
    }

    public function onRun(): void
    {
        $time = time();
        $dynamiteDurabilityIndex = [];
        foreach ($this->dynamiteDurability as $index => [$resistance, $timestamp]){
            if ($time > $timestamp){
                $dynamiteDurabilityIndex[] = $index;
            }
        }
        $this->setResult([$dynamiteDurabilityIndex]);
    }

    public function onCompletion(): void
    {
        [
            $dynamiteDurabilityIndex
        ] = $this->getResult();

        foreach ($dynamiteDurabilityIndex as $index){
            unset(BaseDurabilityObsidian::$blocksResistance[$index]);
        }
    }
}