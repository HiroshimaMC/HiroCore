<?php

namespace HiroTeam\HiroCore\commands\teleport;

use HiroTeam\HiroCore\api\TeleportAPI;
use HiroTeam\HiroCore\api\TranslateAPI;
use HiroTeam\HiroCore\commands\IMustIG;
use HiroTeam\HiroCore\libs\CortexPE\Commando\args\TargetArgument;
use HiroTeam\HiroCore\libs\CortexPE\Commando\BaseCommand;
use HiroTeam\HiroCore\player\BasePlayer;
use HiroTeam\HiroCore\player\HiPlayer;
use pocketmine\command\CommandSender;
use pocketmine\Server;

class TpaHereCommand extends BaseCommand implements IMustIG
{
    public function __construct() {
        parent::__construct("tpahere", "COMMAND_DESCRIPTION_TPAHERE");
    }

    public function onRun(CommandSender $sender, string $aliasUsed, array $args): void
    {
        /** @var HiPlayer $target */
        /** @var HiPlayer $sender */
        $target = Server::getInstance()->getPlayerByPrefix($args['player']);
        if (!$target instanceof BasePlayer) {
            $sender->sendTranslateMessage("BASIC_EXCEPTION_PLAYER_NOT_CONNECTED", ["player" => $args["player"]]);
            return;
        }
        if ($target === $sender){
            $this->sendUsage();
            return;
        }
        $this->sendTeleportationRequest($sender, $target);
    }

    protected function sendTeleportationRequest(HiPlayer $sender, HiPlayer $target){
        TeleportAPI::getInstance()->sendTeleportRequest($sender, $target, TeleportAPI::TPAHERE);
        $sender->sendTranslateMessage('SUCCESS_SEND_TPAHERE_REQUEST', ['player' => $target->getName()]);
        $target->sendTranslateMessage('RECEIVE_TPAHERE_REQUEST', ['player' => $sender->getName()]);
    }

    protected function prepare(): void
    {
        $this->registerArgument(0, new TargetArgument("player"));
    }

    protected function sendUsage(): void {
        TranslateAPI::sendTranslatedMessage($this->currentSender, "COMMAND_USAGE_TPAHERE");
    }
}