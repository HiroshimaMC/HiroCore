<?php

namespace HiroTeam\HiroCore\commands\faction\subcommands;

use pocketmine\command\CommandSender;
use HiroTeam\HiroCore\api\FactionAPI;
use HiroTeam\HiroCore\api\TranslateAPI;
use HiroTeam\HiroCore\libs\CortexPE\Commando\args\IntegerArgument;
use HiroTeam\HiroCore\libs\CortexPE\Commando\BaseSubCommand;
use HiroTeam\HiroCore\player\HiPlayer;
use pocketmine\promise\PromiseResolver;

class FTopCommand extends BaseSubCommand {

	/** @var int */
	public const RECORD_PER_PAGE = 10;

	public function __construct() {
		parent::__construct("top", "COMMAND_DESCRIPTION_F_TOP");
	}

	public function onRun(CommandSender $sender, string $aliasUsed, array $args): void {
		FactionAPI::getNumberOfFactions()->onCompletion(function (int $count) use ($sender) {
			$maxPage = ceil($count / self::RECORD_PER_PAGE);
			$page = $args["page"] ?? 1;
			$page = $page > $maxPage || $page <= 0 ? 1 : $page;
			FactionAPI::getTopFactionPerPage($page)->onCompletion(function (?array $factions) use ($sender, $page, $maxPage) {
				$factions = $factions ?? [];
				/** @var HiPlayer $sender */
				TranslateAPI::sendTranslatedMessage($sender,"FACTION_TOP_TITLE", ["page" => $page, "max_page" => $maxPage] );
				foreach ($factions as $rank => $faction) {
                    TranslateAPI::sendTranslatedMessage($sender, "FACTION_TOP_LINE", ["rank" => $rank + 1, "faction" => $faction["name"], "members_count" => count(explode(', ', $faction['members'])), "power" => $faction["power"]]);
                }
			}, fn() => null);
		}, fn() => null);
	}

	protected function prepare(): void {
		$this->registerArgument(0, new IntegerArgument("page", true));
	}
}