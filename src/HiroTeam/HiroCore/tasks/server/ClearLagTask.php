<?php

namespace HiroTeam\HiroCore\tasks\server;

use HiroTeam\HiroCore\HiroCoreMain;
use pocketmine\world\sound\NoteInstrument;
use pocketmine\world\sound\NoteSound;
use HiroTeam\HiroCore\tasks\BaseTask;

class ClearLagTask extends BaseTask {

	private const CLEAR_LAG_TIME = 60 * 5;

	private int $timer = self::CLEAR_LAG_TIME;

	private array $times = [60, 30, 10, 5, 4, 3, 2, 1];

	public function onRun(): void {
		if ($this->timer === 0) {
			HiroCoreMain::getInstance()->clearLag();
			$this->timer = self::CLEAR_LAG_TIME;
		} else {
			if (in_array($this->timer, $this->times)) {
                HiroCoreMain::getInstance()->broadcastTip("UTILS_CLEAR_LAG_TIME", [
					"time" => $this->timer,
				]);

                HiroCoreMain::getInstance()->broadcastSound(new NoteSound(NoteInstrument::BASS_DRUM(), 10));
			}
		}

		$this->timer--;
	}

	public function getTick(): int {
		return 20;
	}
}