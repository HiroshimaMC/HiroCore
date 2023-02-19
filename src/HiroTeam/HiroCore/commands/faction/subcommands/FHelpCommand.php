<?php

namespace HiroTeam\HiroCore\commands\faction\subcommands;

use pocketmine\command\CommandSender;
use HiroTeam\HiroCore\api\TranslateAPI;
use HiroTeam\HiroCore\libs\CortexPE\Commando\args\IntegerArgument;
use HiroTeam\HiroCore\libs\CortexPE\Commando\BaseSubCommand;

class FHelpCommand extends BaseSubCommand {

	/** @var int */
	private const COMMANDS_PER_PAGE = 5;

	public function __construct() {
		parent::__construct("help", "COMMAND_DESCRIPTION_F_HELP");
	}

	public function onRun(CommandSender $sender, string $aliasUsed, array $args): void {
		$commands = $this->parent->getSubCommands();

		$maxPage = ceil(count($commands) / self::COMMANDS_PER_PAGE);
		$page = $args["page"] ?? 1;
		$page = $page > $maxPage || $page <= 0 ? 1 : $page;

		$selectedCommands = array_slice($commands, ($page - 1) * self::COMMANDS_PER_PAGE, self::COMMANDS_PER_PAGE);

		TranslateAPI::sendTranslatedMessage($sender, "FACTION_PAGE", ["page" => $page, "max_page" => $maxPage]);
		foreach ($selectedCommands as $command) {
			$arguments = array_map(function (array $argument) {
				$argument = $argument[0];
				return $argument->isOptional() ? "<" . $argument->getName() . ">" : "[" . $argument->getName() . "]";
			}, $command->getArgumentList());
			$arguments = count($arguments) === 0 ? "" : " " . implode(" ", $arguments);
			TranslateAPI::sendTranslatedMessage($sender, "FACTION_COMMAND_TEMPLATE", ["command" => $command->getName() . $arguments, "description" => TranslateAPI::translateSender($sender, $command->getDescription())]);
		}
	}

	protected function prepare(): void {
		$this->registerArgument(0, new IntegerArgument("page", true));
	}
}