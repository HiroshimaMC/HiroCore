<?php

namespace HiroTeam\HiroCore\commands\admin;

use HiroTeam\HiroCore\api\TranslateAPI;
use HiroTeam\HiroCore\commands\IMustIG;
use HiroTeam\HiroCore\entities\utility\FloatingTextEntity;
use HiroTeam\HiroCore\libs\CortexPE\Commando\args\TextArgument;
use HiroTeam\HiroCore\libs\CortexPE\Commando\BaseCommand;
use HiroTeam\HiroCore\player\HiPlayer;
use pocketmine\command\CommandSender;

class FloatingTextCommand extends BaseCommand implements IMustIG
{

    public function __construct()
    {
        parent::__construct('floatingtext', 'COMMAND_DESCRIPTION_FLOATING_TEXT', ['ft']);
        $this->setPermission('admin');
    }


    protected function prepare(): void
    {
        $this->registerArgument(0, new TextArgument('text'));
    }

    public function onRun(CommandSender $sender, string $aliasUsed, array $args): void
    {
        /** @var HiPlayer $sender */
        $entity = new FloatingTextEntity($sender->getLocation());
        $entity->setNameTag($args['text']);
        $entity->spawnToAll();
        $sender->sendTranslateMessage('SUCCESS_SPAWN_FLOATING_TEXT');
    }

    protected function sendUsage(): void {
        TranslateAPI::sendTranslatedMessage($this->currentSender, "COMMAND_USAGE_FLOATING_TEXT");
    }
}