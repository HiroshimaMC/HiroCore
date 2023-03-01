<?php

namespace HiroTeam\HiroCore\commands\admin;

use HiroTeam\HiroCore\api\TranslateAPI;
use HiroTeam\HiroCore\commands\IMustIG;
use HiroTeam\HiroCore\libs\CortexPE\Commando\BaseCommand;
use HiroTeam\HiroCore\player\HiPlayer;
use pocketmine\command\CommandSender;

class DessousCommand extends BaseCommand implements IMustIG
{
    public function __construct()
    {
        parent::__construct('dessous', "COMMAND_DESCRIPTION_DESSOUS");
        $this->setDescription("Voir l'id et meta du bloc en dessous");
        $this->setPermission('admin');
    }

    protected function prepare(): void
    {
        // TODO: Implement prepare() method.
    }

    public function onRun(CommandSender $sender, string $aliasUsed, array $args): void
    {
        /** @var HiPlayer $sender */
        $location = $sender->getLocation();
        $x = $location->getFloorX();
        $y = $location->getFloorY();
        $z = $location->getFloorZ();
        $world = $sender->getWorld();
        $block = $world->getBlockAt($x, $y - 1, $z);
        $id = $block->getId();
        $meta = $block->getMeta();
        $sender->sendMessage(TranslateAPI::replace("{PREFIX} L'id meta du bloc en dessous: §e{$id}:{$meta}§f."));
    }
}