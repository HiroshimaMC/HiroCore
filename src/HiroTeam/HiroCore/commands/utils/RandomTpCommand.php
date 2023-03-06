<?php

namespace HiroTeam\HiroCore\commands\utils;

use pocketmine\command\CommandSender;
use pocketmine\math\Vector3;
use HiroTeam\HiroCore\commands\IMustIG;
use HiroTeam\HiroCore\libs\CortexPE\Commando\BaseCommand;
use HiroTeam\HiroCore\player\HiPlayer;
use HiroTeam\HiroCore\utils\Time;

class RandomTpCommand extends BaseCommand implements IMustIG {

	/** @var string[] */
	private const ALLOWED_WORLDS = ["Faction"];

	/** @var int */
	private const RTP_SIZE = 1500;

	/** @var array<string, int> */
	private array $cooldown = [];

	public function __construct() {
		parent::__construct("rtp", "COMMAND_DESCRIPTION_RTP");
	}

	public function onRun(CommandSender $sender, string $aliasUsed, array $args): void {
		/** @var HiPlayer $sender */
		if (isset($this->cooldown[$sender->getName()])) {
			if ($this->cooldown[$sender->getName()] + ($sender->getRank()->getRtpCooldown() ?? 0) > time()) {
				$time = Time::timeToHourMinuteSecond(($this->cooldown[$sender->getName()] + ($sender->getRank()->getRtpCooldown() ?? 0)) - time());
				$sender->sendTranslateMessage("UTILS_COMMAND_COOLDOWN", [
					"hours" => $time['hours'],
					"minutes" => $time['minutes'],
				]);
				return;
			}
		}
		$level = $sender->getWorld();
        if (!in_array($level->getFolderName(), self::ALLOWED_WORLDS)){
            $sender->sendTranslateMessage('BASIC_EXCEPTION_WORLD_NOT_ALLOWED', ['worlds' => implode(', ', self::ALLOWED_WORLDS)]);
            return;
        }

		$x = rand(100, self::RTP_SIZE);
		$z = rand(100, self::RTP_SIZE);

		$sender->getWorld()->requestChunkPopulation($x >> 4, $z >> 4, null)->onCompletion(function () use ($sender, $x, $z, $level) {
			$pos = $level->getSafeSpawn(new Vector3($x, $level->getHighestBlockAt($x, $z), $z));
			$sender->teleport($pos);

			$pos = $sender->getPosition();
			$sender->sendTranslateMessage("RTP_SUCCESS", ["x" => $pos->getFloorX(), "y" => $pos->getFloorY(), "z" => $pos->getFloorZ()]);
			$this->cooldown[$sender->getName()] = time();
		}, function () use ($sender) {
			$sender->sendTranslateMessage("BASIC_EXCEPTION_TELEPORT");
		});
	}

	protected function prepare(): void { }
}