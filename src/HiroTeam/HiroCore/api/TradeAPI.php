<?php

namespace HiroTeam\HiroCore\api;

use HiroTeam\HiroCore\inventories\trade\TradeInventory;
use HiroTeam\HiroCore\player\HiPlayer;
use pocketmine\utils\SingletonTrait;
use HiroTeam\HiroCore\libs\fakeinventories\FakeInventoryMain;

class TradeAPI
{
    use SingletonTrait;

    public const TRADE_REQUEST_TIMEOUT = 30;
    private array $tradeRequests = [];

    public function sendTradeRequest(HiPlayer $sender, HiPlayer $target)
    {
        $targetPlayer = $target->getName();
        $this->tradeRequests[$targetPlayer] = [
            $sender,
            time() + self::TRADE_REQUEST_TIMEOUT,
        ];
    }

    public function acceptRequest(HiPlayer $player): bool
    {
        $playerName = $player->getName();

        if (!isset($this->tradeRequests[$playerName])) return false;
        /** @var HiPlayer $sender */
        [$sender, $timestamp] = $this->tradeRequests[$playerName];
        if ($timestamp < time() or !$sender->isOnline()) return false;
        $sender->sendTranslateMessage('SENDER_ACCEPT_TRADE', ['player' => $playerName]);
        $player->sendTranslateMessage('RECEIVER_ACCEPT_TRADE', ['player' => $sender->getName()]);

        FakeInventoryMain::getInstance()->getFakeInventoryManager()->createMultiInventory(
            [$sender, $player],
            function () use ($sender, $player){
                return new TradeInventory($sender, $player);
            }
        );


        $this->denyRequest($player);
        return true;
    }

    public function denyRequest(HiPlayer $player)
    {
        unset($this->tradeRequests[$player->getName()]);
    }
}