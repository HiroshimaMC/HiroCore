<?php

namespace HiroTeam\HiroCore\commands\faction\subcommands;

use pocketmine\command\CommandSender;
use HiroTeam\HiroCore\api\FactionAPI;
use HiroTeam\HiroCore\commands\faction\require\InFaction;
use HiroTeam\HiroCore\commands\IMustIG;
use HiroTeam\HiroCore\libs\CortexPE\Commando\args\RawStringArgument;
use HiroTeam\HiroCore\libs\CortexPE\Commando\BaseSubCommand;
use HiroTeam\HiroCore\player\HiPlayer;
use HiroTeam\HiroCore\utils\Format;

class FSetHomeCommand extends BaseSubCommand implements IMustIG, InFaction {

    private const ALLOWED_WORLDS = ['Faction'];

	public function __construct() {
		parent::__construct("sethome", "COMMAND_DESCRIPTION_F_SET_HOME");
	}

	public function onRun(CommandSender $sender, string $aliasUsed, array $args): void {
		/** @var HiPlayer $sender */
		if ($sender->getFactionRank() !== FactionAPI::RANK_LEADER) {
			$sender->sendTranslateMessage("FACTION_MUST_BE_LEADER");
			return;
		}
        if (!in_array($sender->getWorld()->getFolderName(), self::ALLOWED_WORLDS)){
            $sender->sendTranslateMessage('BASIC_EXCEPTION_WORLD_NOT_ALLOWED', ['worlds' => implode(', ', self::ALLOWED_WORLDS)]);
            return;
        }
		$home = FactionAPI::getHome($sender->getFactionName(), $args["home"]);
		if (!is_null($home)) {
			$sender->sendTranslateMessage("FACTION_HOME_ALREADY_EXIST", ["home" => $args["home"]]);
			return;
		}

		$homeName = Format::clean($args["home"]);
		if (strlen($homeName) === 0) {
			$this->sendUsage();
			return;
		}

		FactionAPI::getFaction($sender->getFactionName())->onCompletion(function (?array $faction) use ($sender, $homeName) {
			if (is_null($faction)) {
				$this->sendUsage();
				return;
			}

			$homeLimit = $faction["maxHomes"];
			if (count(FactionAPI::getHomes($sender->getFactionName())) >= $homeLimit) {
				$sender->sendTranslateMessage("FACTION_HOME_LIMIT_REACHED", ["limit" => $homeLimit]);
				return;
			}

			FactionAPI::setHome($sender->getFactionName(), $homeName, $sender->getPosition());
			$sender->sendTranslateMessage("FACTION_HOME_SET", ["home" => $homeName]);
		}, fn() => null);
	}

	protected function prepare(): void {
		$this->registerArgument(0, new RawStringArgument("home"));
	}
}