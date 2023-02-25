<?php

namespace HiroTeam\HiroCore\commands\faction\subcommands;

use HiroTeam\HiroCore\api\FactionAPI;
use HiroTeam\HiroCore\commands\faction\require\InFaction;
use HiroTeam\HiroCore\commands\IMustIG;
use HiroTeam\HiroCore\libs\CortexPE\Commando\args\TargetArgument;
use HiroTeam\HiroCore\libs\CortexPE\Commando\BaseSubCommand;
use HiroTeam\HiroCore\player\BasePlayer;
use HiroTeam\HiroCore\player\HiPlayer;
use pocketmine\command\CommandSender;
use pocketmine\Server;

class FAlly extends BaseSubCommand implements IMustIG, InFaction
{
    public function __construct()
    {
        parent::__construct('ally', 'COMMAND_DESCRIPTION_F_ALLY');
    }

    public function onRun(CommandSender $sender, string $aliasUsed, array $args): void
    {
        /** @var HiPlayer $sender */
        if ($sender->getFactionRank() !== FactionAPI::RANK_LEADER) {
            $sender->sendTranslateMessage("FACTION_MUST_BE_LEADER");
            return;
        }
        $target = Server::getInstance()->getPlayerByPrefix($args['player']);
        if (!$target instanceof HiPlayer) {
            $sender->sendTranslateMessage("BASIC_EXCEPTION_PLAYER_NOT_CONNECTED", ["player" => $args["player"]]);
            return;
        }
        if ($target === $sender){
            $this->sendUsage();
            return;
        }
        if (!$target->getFactionName()){
            $sender->sendTranslateMessage('FACTION_TARGET_MUST_BE_IN_FACTION', ['player' => $target->getName()]);
        }
        if ($target->getFactionRank() !== FactionAPI::RANK_LEADER){
            $sender->sendTranslateMessage('FACTION_TARGET_MUST_BE_LEADER', ['player' => $target->getName()]);
        }
        FactionAPI::sendAllyRequest($sender, $target);
        $sender->sendTranslateMessage('FACTION_SEND_ALLY_REQUEST', ['player' => $target->getName(), 'faction' => $target->getFactionName()]);
        $target->sendTranslateMessage('FACTION_RECEIVE_ALLY_REQUEST', ['player' => $sender->getName(), 'faction' => $sender->getFactionName()]);
    }

    protected function prepare(): void
    {
        $this->registerArgument(0, new TargetArgument("player"));
    }
}