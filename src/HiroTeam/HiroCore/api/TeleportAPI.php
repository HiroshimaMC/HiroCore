<?php

namespace HiroTeam\HiroCore\api;

use HiroTeam\HiroCore\player\HiPlayer;
use HiroTeam\HiroCore\tasks\basics\DelayTeleportTask;
use HiroTeam\HiroCore\tasks\basics\InvincibleTask;
use pocketmine\world\Position;

class TeleportAPI
{
    public const TELEPORTATION_REQUEST_TIMEOUT = 30;
    public const
        TPA = 0,
        TPA_HERE = 1;
    private static TeleportAPI $instance;
    private array $teleportRequests = [];
    private array $lastPosition = [];


    public function __construct()
    {
        self::$instance = $this;
    }

    /**
     * @return TeleportAPI
     */
    public static function getInstance(): TeleportAPI
    {
        return self::$instance;
    }

    /**
     * @param HiPlayer $sender
     * @param HiPlayer $target
     * @param self::TPA|self::TPA_HERE $type
     * @return void
     */
    public function sendTeleportRequest(HiPlayer $sender, HiPlayer $target, int $type)
    {
        $targetPlayer = $target->getName();
        $this->teleportRequests[$targetPlayer] = [
            $sender,
            time() + self::TELEPORTATION_REQUEST_TIMEOUT,
            $type
        ];
    }

    public function denyRequest(HiPlayer $player){
        unset($this->teleportRequests[$player->getName()]);
    }

    public function acceptRequest(HiPlayer $player): bool{
        $playerName = $player->getName();

        if (!isset($this->teleportRequests[$playerName])) return false;
        /** @var HiPlayer $sender */
        [$sender, $timestamp, $type] = $this->teleportRequests[$playerName];
        if ($timestamp < time() or !$sender->isOnline()) return false;
        $callback = function (HiPlayer $player){
            new InvincibleTask($player);
            TeleportAPI::getInstance()->setLastPosition($player);
            $player->sendTranslateMessage('SET_INVINCIBLE_MESSAGE', ['second' => InvincibleTask::INVINCIBLE_TIME]);
        };
        switch ($type){
            case self::TPA:
                new DelayTeleportTask($sender, $player->getPosition(), $callback);
                break;
            case self::TPA_HERE:
                new DelayTeleportTask($player, $sender->getPosition(), $callback);
                break;
        }
        $this->denyRequest($player);
        return true;
    }

    public function setLastPosition(HiPlayer $player): void{
        $this->lastPosition[$player->getName()] = [
            clone $player->getPosition(),
            time() + self::TELEPORTATION_REQUEST_TIMEOUT
        ];
    }
    public function teleportToLastPosition(HiPlayer $player): bool{
        $position = $this->getLastPosition($player);
        if (!$position) return false;
        $playerName = $player->getName();
        $player->teleport($position);
        unset($this->lastPosition[$playerName]);
        return true;
    }

    private function getLastPosition(HiPlayer $player): ?Position{
        $playerName = $player->getName();
        if (isset($this->lastPosition[$playerName])){
            [$lastPosition, $timestamp] = $this->lastPosition[$playerName];
            if ($timestamp < time()) return null;
            return $lastPosition;
        }
        return null;
    }

    public function removeLastPosition(HiPlayer $player): void{
        unset($this->lastPosition[$player->getName()]);
    }



}