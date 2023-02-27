<?php

namespace HiroTeam\HiroCore\commands\faction\subcommands;

use HiroTeam\HiroCore\api\FactionAPI;
use HiroTeam\HiroCore\commands\faction\require\InFaction;
use HiroTeam\HiroCore\commands\IMustIG;
use HiroTeam\HiroCore\libs\CortexPE\Commando\args\RawStringArgument;
use HiroTeam\HiroCore\libs\CortexPE\Commando\BaseSubCommand;
use HiroTeam\HiroCore\player\HiPlayer;
use pocketmine\command\CommandSender;

class FAllyDelCommand extends BaseSubCommand implements IMustIG, InFaction
{
    public function __construct()
    {
        parent::__construct('allydel', 'COMMAND_DESCRIPTION_F_ALLY_DEL');
    }

    protected function prepare(): void
    {
        $this->registerArgument(0, new RawStringArgument('faction'));
    }

    public function onRun(CommandSender $sender, string $aliasUsed, array $args): void
    {
        /** @var HiPlayer $sender */
        if ($sender->getFactionRank() !== FactionAPI::RANK_LEADER) {
            $sender->sendTranslateMessage("FACTION_MUST_BE_LEADER");
            return;
        }

        if(!FactionAPI::removeAlly($sender, $args['faction'])){
            $sender->sendTranslateMessage('FACTION_IS_NOT_YOUR_ALLY', ['faction' => $args['faction']]);
        }
    }
}