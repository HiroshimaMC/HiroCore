<?php

namespace HiroTeam\HiroCore\commands\faction\subcommands;

use pocketmine\command\CommandSender;
use HiroTeam\HiroCore\api\FactionAPI;
use HiroTeam\HiroCore\commands\faction\require\InFaction;
use HiroTeam\HiroCore\commands\IMustIG;
use HiroTeam\HiroCore\libs\CortexPE\Commando\args\EnumArgument;
use HiroTeam\HiroCore\libs\CortexPE\Commando\BaseSubCommand;
use HiroTeam\HiroCore\player\HiPlayer;

class FChatCommand extends BaseSubCommand implements IMustIG, InFaction {

	/** @var string[] */
	private const VALUES = ["global", "faction", "allies"];

	public function __construct() {
		parent::__construct("chat", "COMMAND_DESCRIPTION_F_CHAT");
	}

	public function onRun(CommandSender $sender, string $aliasUsed, array $args): void {
		/** @var HiPlayer $sender */
		if (!in_array(strtolower($args["mode"]), self::VALUES)) {
			$sender->sendTranslateMessage("FACTION_CHAT_MODE_INVALID");
			return;
		}

		FactionAPI::updateChat($sender, $args["mode"]);
		$sender->sendTranslateMessage("FACTION_CHAT_MODE_CHANGED", ["mode" => ucfirst(strtolower($args["mode"]))]);
	}

	protected function prepare(): void {
		$this->registerArgument(0, new EnumArgument("mode", "Mode", self::VALUES));
	}
}