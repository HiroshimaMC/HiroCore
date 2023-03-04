<?php

namespace HiroTeam\HiroCore\commands\basic;

use HiroTeam\HiroCore\commands\IMustIG;
use HiroTeam\HiroCore\libs\CortexPE\Commando\BaseCommand;
use HiroTeam\HiroCore\player\HiPlayer;
use pocketmine\command\CommandSender;

class BackCommand extends BaseCommand implements IMustIG
{

    private const MAX_BACK_PER_HOUR = 4;

    private array $successBack = [];

    public function __construct()
    {
        parent::__construct('back', 'COMMAND_DESCRIPTION_BACK');
    }

    public function onRun(CommandSender $sender, string $aliasUsed, array $args): void
    {
        /** @var HiPlayer$sender */
        $timeNow = time();
        if (isset($sender->lastDeathPosition) && $sender->lastDeathPosition['timeout'] > $timeNow){
            $playerName = $sender->getName();
            if (isset($this->successBack[$playerName]) && $this->successBack[$playerName]['timestamp'] > $timeNow){
                $successBack = $this->successBack[$playerName];
            } else {
                $successBack = [
                    'timestamp' => time() + 60*60,
                    'time' => 0
                ];
            }

            if ($successBack['time'] >= self::MAX_BACK_PER_HOUR){
                $sender->sendTranslateMessage('MAX_BACK_PER_HOUR', ['max_back_per_hour' => self::MAX_BACK_PER_HOUR]);
                return;
            }
            $sender->teleport($sender->lastDeathPosition['position']);
            unset($sender->lastDeathPosition);
            $sender->sendTranslateMessage('SUCCESS_BACK');
            $successBack['time']++;
            $this->successBack[$playerName] = $successBack;
        } else {
            $sender->sendTranslateMessage('FAILED_BACK');
        }
    }

    protected function prepare(): void
    {
    }
}