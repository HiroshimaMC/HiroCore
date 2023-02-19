<?php

namespace HiroTeam\HiroCore\commands\admin\rank;

use HiroTeam\HiroCore\libs\CortexPE\Commando\exception\ArgumentOrderException;
use pocketmine\command\CommandSender;
use HiroTeam\HiroCore\api\RankAPI;
use HiroTeam\HiroCore\api\TranslateAPI;
use HiroTeam\HiroCore\libs\CortexPE\Commando\args\EnumArgument;
use HiroTeam\HiroCore\libs\CortexPE\Commando\args\TargetArgument;
use HiroTeam\HiroCore\libs\CortexPE\Commando\BaseCommand;
use HiroTeam\HiroCore\player\BasePlayer;

class SetRankCommand extends BaseCommand {


	public function __construct() {
		parent::__construct("setrank", "COMMAND_DESCRIPTION_SET_RANK");
		$this->setPermission("admin");
	}

	public function onRun(CommandSender $sender, string $aliasUsed, array $args): void {
        $target = $sender->getServer()->getPlayerByPrefix($args['player']);
        if (!($target instanceof BasePlayer)) {
            TranslateAPI::sendTranslatedMessage($sender, "BASIC_EXCEPTION_PLAYER_NOT_CONNECTED", ["player" => $args["player"]]);
            return;
        }

        if (!RankAPI::exist($args["rankName"])) {
            TranslateAPI::sendTranslatedMessage($sender, "RANKS_DOESNT_EXIST", ["rank" => $args["rankName"]]);
            return;
        }

        // TODO: change method updatePlayerRank() to be compatible with network socket
        RankAPI::updatePlayerRank($target, $args["rankName"]);
        $target->sendTranslateMessage("RANKS_SUCCESS_RECEIVE", ["rank" => $args["rankName"]]);
        TranslateAPI::sendTranslatedMessage($sender, "RANKS_SUCCESS_SEND", ["rank" => $args["rankName"], "player" => $target->getName()]);
	}

    /**
     * @throws ArgumentOrderException
     */
    protected function prepare(): void {
		$this->registerArgument(0, new TargetArgument("player"));
		$this->registerArgument(1, new EnumArgument("rankName", "Rank", array_map(function (string $name) {
			return strtolower($name);
		}, RankAPI::getRanksNames())));
	}
}