<?php

namespace HiroTeam\HiroCore\tasks\server;

use HiroTeam\HiroCore\HiroCoreMain;
use HiroTeam\HiroCore\tasks\BaseTask;


class BroadcastAdsTask extends BaseTask {

	/** @var string[] */
	private array $messages = ["BROADCAST_DISCORD_LINK", "BROADCAST_RULES", "BROADCAST_SHOP", "BROADCAST_VOTE"];

	/** @var int */
	private int $i = 0;

	public function onRun(): void {
		HiroCoreMain::getInstance()->broadcastMessage($this->messages[$this->i++ % count($this->messages)]);
	}

	public function getTick(): int {
		return (20 * 60) * 7;
	}
}