<?php

namespace HiroTeam\HiroCore\commands\basic;

use HiroTeam\HiroCore\commands\IMustIG;
use HiroTeam\HiroCore\libs\CortexPE\Commando\BaseCommand;
use HiroTeam\HiroCore\player\HiPlayer;
use pocketmine\command\CommandSender;

class FeedCommand extends BaseCommand implements IMustIG
{
    public function __construct()
    {
        parent::__construct('feed', 'COMMAND_DESCRIPTION_FEED');
        $this->setPermission('feed.use');
    }

    protected function prepare(): void
    {
        // TODO: Implement prepare() method.
    }

    public function onRun(CommandSender $sender, string $aliasUsed, array $args): void
    {
        /** @var HiPlayer $sender */
        $sender->getHungerManager()->setFood(20);
        $sender->getHungerManager()->setExhaustion(20);
        $sender->sendTranslateMessage('SUCCESS_FEED');
    }
}