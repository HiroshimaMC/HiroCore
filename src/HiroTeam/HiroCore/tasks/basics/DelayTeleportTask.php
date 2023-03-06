<?php

namespace HiroTeam\HiroCore\tasks\basics;

use HiroTeam\HiroCore\utils\SoundFactory;
use pocketmine\entity\effect\EffectInstance;
use pocketmine\entity\effect\VanillaEffects;
use pocketmine\scheduler\Task;
use pocketmine\Server;
use pocketmine\world\Position;
use pocketmine\world\sound\NoteInstrument;
use pocketmine\world\sound\NoteSound;
use HiroTeam\HiroCore\Loader;
use HiroTeam\HiroCore\player\HiPlayer;

class DelayTeleportTask extends Task {

	/** @var int */
	private int $time = 3;

	/** @var float */
	private float $px;

	/** @var float */
	private float $py;

	/** @var float */
	private float $pz;

	/**
	 * @param HiPlayer $player
	 * @param Position $position
	 */
	public function __construct(private HiPlayer $player, private Position $position, private $callback = null) {
		$this->px = round($player->getPosition()->x);
		$this->py = round($player->getPosition()->y);
		$this->pz = round($player->getPosition()->z);
        Loader::getInstance()->getScheduler()->scheduleRepeatingTask($this, 20);
	}



	public function onRun(): void {
		if (is_null(Server::getInstance()->getPlayerExact($this->player->getName()))) {
			$this->getHandler()->cancel();
			return;
		}

		$this->player->getEffects()->add(new EffectInstance(VanillaEffects::BLINDNESS(), 20 * 5));

		$px = round($this->player->getPosition()->x);
		$py = round($this->player->getPosition()->y);
		$pz = round($this->player->getPosition()->z);
		$x = $this->px;
		$y = $this->py;
		$z = $this->pz;

		if (($px != $x) or ($py != $y) or ($pz != $z) or $this->player->isInCombat()) {
            $this->cancel();
            return;
		}

		if ($this->time === 0) {
			$this->player->getEffects()->remove(VanillaEffects::BLINDNESS());
            $this->player->sendTranslateTip("UTILS_TELEPORT_SUCCESS");
            if ($this->callback){
                $callback = $this->callback;
                /** @var callable $callback */
                $callback($this->player);
            }
            $this->player->teleport($this->position);
            SoundFactory::playSoundTo($this->player, SoundFactory::NOTE_CHIME, 1, 1, 0.3);
            $this->cancel(false);
            return;
		}
		$this->player->sendSound(new NoteSound(NoteInstrument::PIANO(), 20));
		$this->player->sendTranslateTip("UTILS_TELEPORT_TIME", ["time" => $this->time]);
		$this->time--;
	}

    protected function cancel(bool $isFailed = true){
        if ($isFailed){
            $this->player->getEffects()->remove(VanillaEffects::BLINDNESS());
            $this->player->sendSound(new NoteSound(NoteInstrument::DOUBLE_BASS(), 10));
            $this->player->sendTranslateTip("UTILS_TELEPORT_FAIL");
        }
        $this->getHandler()->cancel();
    }
}