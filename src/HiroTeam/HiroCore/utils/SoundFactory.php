<?php

namespace HiroTeam\HiroCore\utils;

use HiroTeam\HiroCore\Loader;
use HiroTeam\HiroCore\player\HiPlayer;
use pocketmine\network\mcpe\protocol\PlaySoundPacket;
use pocketmine\scheduler\ClosureTask;

class SoundFactory
{
    const
    NOTE_PLING = 'note.pling',
    NOTE_DIDGERIDOO = 'note.didgeridoo',
    NOTE_CHIME = 'note.chime',
    NOTE_HARP = 'note.harp',
    NOTE_BIT = 'note.bit'
    ;

    /**
     * @param HiPlayer $player
     * @param string $soundName
     * @param float $volume
     * @param float $pitch
     * @param float $delay
     * @return void
     */
    public static function playSoundTo(HiPlayer $player, string $soundName, float $volume = 1, float $pitch = 1, float $delay = 0): void{
        Loader::getInstance()->getScheduler()->scheduleDelayedTask(new ClosureTask(function() use ($player, $soundName, $volume, $pitch) {
            $position = $player->getPosition();
            $pk = PlaySoundPacket::create(
                $soundName,
                $position->getX(),
                $position->getY(),
                $position->getZ(),
                $volume,
                $pitch
            );
            $player->getNetworkSession()->sendDataPacket($pk);
        }), $delay * 20);
    }
}