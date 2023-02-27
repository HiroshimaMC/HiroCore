<?php

namespace HiroTeam\HiroCore\commands\faction;

use HiroTeam\HiroCore\commands\faction\subcommands\FAllyCommand;
use HiroTeam\HiroCore\commands\faction\subcommands\FAllyAcceptCommand;
use HiroTeam\HiroCore\commands\faction\subcommands\FAllyDelCommand;
use HiroTeam\HiroCore\commands\faction\subcommands\FDescriptionCommand;
use pocketmine\command\CommandSender;
use HiroTeam\HiroCore\api\TranslateAPI;
use HiroTeam\HiroCore\commands\faction\subcommands\FAcceptCommand;
use HiroTeam\HiroCore\commands\faction\subcommands\FBorderCommand;
use HiroTeam\HiroCore\commands\faction\subcommands\FChatCommand;
use HiroTeam\HiroCore\commands\faction\subcommands\FClaimCommand;
use HiroTeam\HiroCore\commands\faction\subcommands\FCreateCommand;
use HiroTeam\HiroCore\commands\faction\subcommands\FDelCommand;
use HiroTeam\HiroCore\commands\faction\subcommands\FDelHomeCommand;
use HiroTeam\HiroCore\commands\faction\subcommands\FDemoteCommand;
use HiroTeam\HiroCore\commands\faction\subcommands\FDenyCommand;
use HiroTeam\HiroCore\commands\faction\subcommands\FHelpCommand;
use HiroTeam\HiroCore\commands\faction\subcommands\FHomeCommand;
use HiroTeam\HiroCore\commands\faction\subcommands\FInfoCommand;
use HiroTeam\HiroCore\commands\faction\subcommands\FInviteCommand;
use HiroTeam\HiroCore\commands\faction\subcommands\FKickCommand;
use HiroTeam\HiroCore\commands\faction\subcommands\FLeaveCommand;
use HiroTeam\HiroCore\commands\faction\subcommands\FPromoteCommand;
use HiroTeam\HiroCore\commands\faction\subcommands\FSetHomeCommand;
use HiroTeam\HiroCore\commands\faction\subcommands\FTopCommand;
use HiroTeam\HiroCore\commands\faction\subcommands\FUnclaimCommand;
use HiroTeam\HiroCore\libs\CortexPE\Commando\BaseCommand;

class FactionCommand extends BaseCommand {

	public function __construct() {
		parent::__construct("f", "COMMAND_DESCRIPTION_FACTION");
	}

	public function onRun(CommandSender $sender, string $aliasUsed, array $args): void {
		$this->sendUsage();
	}

	protected function prepare(): void {
		$this->registerSubCommand(new FHelpCommand());
		$this->registerSubCommand(new FCreateCommand());
		$this->registerSubCommand(new FDelCommand());
		$this->registerSubCommand(new FInfoCommand());
		$this->registerSubCommand(new FInviteCommand());
		$this->registerSubCommand(new FAcceptCommand());
		$this->registerSubCommand(new FDenyCommand());
		$this->registerSubCommand(new FLeaveCommand());
		$this->registerSubCommand(new FTopCommand());
		$this->registerSubCommand(new FKickCommand());
		$this->registerSubCommand(new FSetHomeCommand());
		$this->registerSubCommand(new FDelHomeCommand());
		$this->registerSubCommand(new FHomeCommand());
		$this->registerSubCommand(new FClaimCommand());
		$this->registerSubCommand(new FUnclaimCommand());
		$this->registerSubCommand(new FPromoteCommand()); // <PLAYER>
		$this->registerSubCommand(new FDemoteCommand()); // <PLAYER>
		$this->registerSubCommand(new FChatCommand());
		$this->registerSubCommand(new FBorderCommand());
		$this->registerSubCommand(new FAllyCommand());
		$this->registerSubCommand(new FAllyAcceptCommand());
		$this->registerSubCommand(new FAllyDelCommand());
		$this->registerSubCommand(new FDescriptionCommand());
		// $this->registerSubCommand(new FAdminCommand()); // <SUBCOMMAND>
	}

	protected function sendUsage(): void {
		TranslateAPI::sendTranslatedMessage($this->currentSender, "COMMAND_USAGE_FACTION");
	}
}