<?php

declare(strict_types=1);

namespace HiroTeam\HiroCore\libs\fakeinventories;


use HiroTeam\HiroCore\HiroCoreMain;
use HiroTeam\HiroCore\libs\fakeinventories\inventories\FakeInventoryManager;
use HiroTeam\HiroCore\libs\fakeinventories\listeners\inventory\InventoryTransactionListener;
use HiroTeam\HiroCore\libs\fakeinventories\listeners\packet\DataPacketReceiveListener;
use pocketmine\Server;

class FakeInventoryMain
{
    private static self $instance;
    private FakeInventoryManager $fakeInventoryManager;

    public function __construct()
    {
        $this->onEnable();
    }

    public function onEnable(): void
    {
        self::$instance = $this;
        $this->fakeInventoryManager = new FakeInventoryManager();
        $this->initListeners();
    }

    private function initListeners(): void
    {
        $listeners = [
            new InventoryTransactionListener(),
            new DataPacketReceiveListener()
        ];
        foreach ($listeners as $listener) {
            $this->getServer()->getPluginManager()->registerEvents($listener, HiroCoreMain::getInstance());
        }
    }

    public function getServer(): Server
    {
        return Server::getInstance();
    }

    public static function getInstance(): self
    {
        return self::$instance;
    }

    public function getFakeInventoryManager(): FakeInventoryManager
    {
        return $this->fakeInventoryManager;
    }
}