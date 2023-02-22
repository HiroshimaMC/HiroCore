<?php

namespace HiroTeam\HiroCore\commands\admin;

use HiroTeam\HiroCore\commands\IMustIG;
use HiroTeam\HiroCore\libs\CortexPE\Commando\args\TargetArgument;
use HiroTeam\HiroCore\libs\CortexPE\Commando\BaseCommand;
use HiroTeam\HiroCore\player\BasePlayer;
use HiroTeam\HiroCore\player\HiPlayer;
use pocketmine\command\CommandSender;
use pocketmine\Server;

class ClearCommand extends BaseCommand implements IMustIG
{

    public function __construct()
    {
        parent::__construct('clear', 'COMMAND_DESCRIPTION_CLEAR');
        $this->setPermission('clear.use');
    }

    protected function prepare(): void
    {
        $this->registerArgument(0, new TargetArgument("player", true));
    }

    public function onRun(CommandSender $sender, string $aliasUsed, array $args): void
    {
        /** @var HiPlayer $sender */
        if (isset($args['player'])){
            $target = Server::getInstance()->getPlayerByPrefix($args['player']);
            if (!$target instanceof BasePlayer) {
                $sender->sendTranslateMessage("BASIC_EXCEPTION_PLAYER_NOT_CONNECTED", ["player" => $args["player"]]);
                return;
            }
            $target->getInventory()->clearAll();
            $sender->sendTranslateMessage('SUCCESS_CLEAR_PLAYER', ['player' => $target->getName()]);
            $target->sendTranslateMessage('SUCCESS_CLEAR_TARGET_PLAYER', ['player' => $sender->getName()]);
        } else {
            $sender->getInventory()->clearAll();
            $sender->sendTranslateMessage('SUCCESS_CLEAR_SELF');
        }
    }
}