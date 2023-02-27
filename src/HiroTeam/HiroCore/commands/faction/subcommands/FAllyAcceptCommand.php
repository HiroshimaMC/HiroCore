<?php

namespace HiroTeam\HiroCore\commands\faction\subcommands;

use HiroTeam\HiroCore\api\FactionAPI;
use HiroTeam\HiroCore\commands\faction\require\InFaction;
use HiroTeam\HiroCore\commands\IMustIG;
use HiroTeam\HiroCore\libs\CortexPE\Commando\BaseSubCommand;
use HiroTeam\HiroCore\player\HiPlayer;
use pocketmine\command\CommandSender;

class FAllyAcceptCommand extends BaseSubCommand implements IMustIG, InFaction
{
    public function __construct()
    {
        parent::__construct('allyaccept', 'COMMAND_DESCRIPTION_F_ALLY_ACCEPT');
    }

    public function onRun(CommandSender $sender, string $aliasUsed, array $args): void
    {
        /** @var HiPlayer $sender */
        if ($sender->getFactionRank() !== FactionAPI::RANK_LEADER) {
            $sender->sendTranslateMessage("FACTION_MUST_BE_LEADER");
            return;
        }

        if (!FactionAPI::acceptAllyRequest($sender))
            $sender->sendTranslateMessage('FACTION_ALLY_REQUEST_DOESNT_EXIST');
    }

    protected function prepare(): void
    {
    }
}