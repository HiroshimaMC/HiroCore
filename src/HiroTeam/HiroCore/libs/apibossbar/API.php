<?php

namespace HiroTeam\HiroCore\libs\apibossbar;

use HiroTeam\HiroCore\libs\PluginLib;
use HiroTeam\HiroCore\Loader;

class API extends PluginLib
{
    public function onEnable(Loader $loader): void {
        PacketListener::register($loader);
    }

}