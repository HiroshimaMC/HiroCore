<?php

namespace HiroTeam\HiroCore\tasks\item;
use HiroTeam\HiroCore\items\custom\base\utility\BaseUnclaimFinder;
use HiroTeam\HiroCore\listeners\items\CustomItemListener;
use HiroTeam\HiroCore\player\HiPlayer;
use HiroTeam\HiroCore\player\instances\scoreboard\Scoreboard;
use HiroTeam\HiroCore\tasks\BaseDelayedTask;

class UnclaimFinderTask extends BaseDelayedTask
{
    private HiPlayer $player;

    public function __construct(HiPlayer $player)
    {
        parent::__construct();
        $this->player = $player;
    }

    public function getTick(): int
    {
        return 20 * 2;
    }

    public function onRun(): void
    {
        if (!$this->player->isOnline()){
            $this->cancel();
            return;
        }
        $playerInventory = $this->player->getInventory();
        $unclaim = $playerInventory->getItemInHand();
        if (!$unclaim instanceof BaseUnclaimFinder) {
            $this->cancel();
            return;
        }
        $unclaim->onUse($this->player);
    }

    protected function cancel(): void
    {
        parent::cancel();
        if ($this->player->isOnline()){
            $this->player->getScoreboard()->removeContent(Scoreboard::UNCLAIM_FINDER);
            $this->player->getScoreboard()->sendToPlayer();
        }
        unset(CustomItemListener::$onUnclaimFinderTask[$this->player->getName()]);
    }
}