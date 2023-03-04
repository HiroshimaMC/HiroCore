<?php

declare(strict_types=1);

namespace HiroTeam\HiroCore\libs\fakeinventories\inventories;

use HiroTeam\HiroCore\player\HiPlayer;

final class FakeInventoryManager
{

    /** @var FakeInventory[] */
    private array $playerInventories = [];
    private bool $sendPacket = true;

    /**
     * @var MultiInventory[]
     */
    private array $multiInventory = [];


    /**
     * @param HiPlayer[] $players
     * @param callable $getInventory
     * @return void
     */
    public function createMultiInventory(array $players, callable $getInventory){
        foreach ($players as $player){
            $inventory = $getInventory();
            $inventory->openFor([$player]);
            $this->multiInventory[$player->getName()] = $inventory;
        }
    }

    public function removePlayerMultiInventory(HiPlayer $player){
        unset($this->multiInventory[$player->getName()]);
    }

    /**
     * @param HiPlayer[] $players
     * @return MultiInventory[]
     */
    public function getMultiInventory(array $players): array{
        $inventories = [];
        foreach ($players as $player){
            $playerName = $player->getName();
            if (!$player->isOnline()) {
                $this->removePlayerMultiInventory($player);
                continue;
            }
            if (isset($this->multiInventory[$playerName])){
                $inventories[$playerName] = $this->multiInventory[$playerName];
            }
        }
        return $inventories;
    }

    public function getInventory(string $nick): ?FakeInventory
    {
        return $this->playerInventories[$nick] ?? null;
    }

    public function isOpening(string $nick): bool
    {
        return isset($this->playerInventories[$nick]);
    }

    public function setInventory(string $player, FakeInventory $inv): void
    {
        $this->playerInventories[$player] = $inv;
    }

    public function unsetInventory(string $nick): void
    {
        unset($this->playerInventories[$nick]);
    }

    public function getInventories(): array
    {
        return $this->playerInventories;
    }

    public function setSendPacket(bool $value): void
    {
        $this->sendPacket = $value;
    }

    public function hasSendPacket(): bool
    {
        return $this->sendPacket;
    }
}