<?php

namespace HiroTeam\HiroCore\commands\faction\subcommands;

use HiroTeam\HiroCore\api\FactionAPI;
use HiroTeam\HiroCore\commands\faction\require\InFaction;
use HiroTeam\HiroCore\commands\IMustIG;
use HiroTeam\HiroCore\libs\CortexPE\Commando\args\TextArgument;
use HiroTeam\HiroCore\libs\CortexPE\Commando\BaseSubCommand;
use HiroTeam\HiroCore\player\HiPlayer;
use pocketmine\command\CommandSender;

class FDescriptionCommand extends BaseSubCommand implements IMustIG, InFaction
{
    public function __construct()
    {
        parent::__construct('description', 'COMMAND_DESCRIPTION_F_DESCRIPTION');
    }

    public function onRun(CommandSender $sender, string $aliasUsed, array $args): void
    {
        /** @var HiPlayer $sender */
        if ($sender->getFactionRank() !== FactionAPI::RANK_LEADER) {
            $sender->sendTranslateMessage("FACTION_MUST_BE_LEADER");
            return;
        }
        FactionAPI::setDescription($sender->getFactionName(), $args['description']);
        $sender->sendTranslateMessage('FACTION_UPDATE_DESCRIPTION');
    }

    protected function prepare(): void
    {
        $this->registerArgument(0, new TextArgument('description'));
    }
}