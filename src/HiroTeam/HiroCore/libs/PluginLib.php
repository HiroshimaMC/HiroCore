<?php

namespace HiroTeam\HiroCore\libs;

use HiroTeam\HiroCore\Loader;

abstract class PluginLib {

	public function onEnable(Loader $loader): void { }
}