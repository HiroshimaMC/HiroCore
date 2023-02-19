<?php

namespace HiroTeam\HiroCore\commands\defaults;

use HiroTeam\HiroCore\libs\CortexPE\Commando\exception\ArgumentOrderException;
use pocketmine\command\Command;
use pocketmine\command\CommandSender;
use pocketmine\command\utils\InvalidCommandSyntaxException;
use pocketmine\lang\KnownTranslationFactory;
use pocketmine\permission\DefaultPermissionNames;
use pocketmine\player\GameMode;
use pocketmine\Server;
use pocketmine\utils\TextFormat;
use HiroTeam\HiroCore\commands\IMustIG;
use HiroTeam\HiroCore\libs\CortexPE\Commando\args\GameModeArgument;
use HiroTeam\HiroCore\libs\CortexPE\Commando\args\IntegerArgument;
use HiroTeam\HiroCore\libs\CortexPE\Commando\args\TargetArgument;
use HiroTeam\HiroCore\libs\CortexPE\Commando\BaseCommand;
use HiroTeam\HiroCore\player\BasePlayer;

class GameModeCommand extends BaseCommand implements IMustIG {

	public function __construct() {
		parent::__construct("gamemode", "COMMAND_DESCRIPTION_GAMEMODE", ["gm"]);
		$this->setPermission(DefaultPermissionNames::COMMAND_GAMEMODE);
	}

	public function onRun(CommandSender $sender, string $aliasUsed, array $args): void {
		if (!$this->testPermission($sender)) {
			return;
		}

		if (count($args) === 0) {
			throw new InvalidCommandSyntaxException();
		}

		if ($args["gameMode"] === "d" || $args["gameMode"] === "defaults") {
			$gameMode = GameMode::fromString(Server::getInstance()->getConfigGroup()->getConfigInt("gamemode"));
		} else {
			$gameMode = GameMode::fromString($args["gameMode"]);
		}

		if ($gameMode === null) {
			$sender->sendMessage("Unknown game mode");
			return;
		}

		if (isset($args["player"])) {
            $target = Server::getInstance()->getPlayerByPrefix($args['player']);
            if (!$target instanceof BasePlayer) {
                $sender->sendMessage(KnownTranslationFactory::commands_generic_player_notFound()->prefix(TextFormat::RED));
                return;
            }

            $this->setGameMode($sender, $target, $gameMode);
			return;
		} else if ($sender instanceof BasePlayer) {
			$target = $sender;
		} else {
			throw new InvalidCommandSyntaxException();
		}

		$this->setGameMode($sender, $target, $gameMode);
	}

    /**
     * @throws ArgumentOrderException
     */
    protected function prepare(): void {
		$this->registerArgument(0, new GameModeArgument("gameMode"));
		$this->registerArgument(0, new IntegerArgument("gameMode"));
		$this->registerArgument(1, new TargetArgument("player", true));
	}

	/**
	 * @param CommandSender $sender
	 * @param BasePlayer $target
	 * @param GameMode $gameMode
	 */
	private function setGameMode(CommandSender $sender, BasePlayer $target, GameMode $gameMode): void {
		$target->setGamemode($gameMode);
		if (!$gameMode->equals($target->getGamemode())) {
			$sender->sendMessage("Game mode change for " . $target->getName() . " failed!");
		} else {
			if ($target === $sender) {
				Command::broadcastCommandMessage($sender, KnownTranslationFactory::commands_gamemode_success_self($gameMode->getTranslatableName()));
			} else {
				$target->sendMessage(KnownTranslationFactory::gameMode_changed($gameMode->getTranslatableName()));
				Command::broadcastCommandMessage($sender, KnownTranslationFactory::commands_gamemode_success_other($gameMode->getTranslatableName(), $target->getName()));
			}
		}
	}
}