<?php

namespace HiroTeam\HiroCore\commands\defaults;

use pocketmine\command\Command;
use pocketmine\command\CommandSender;
use pocketmine\command\utils\InvalidCommandSyntaxException;
use pocketmine\item\LegacyStringToItemParser;
use pocketmine\item\LegacyStringToItemParserException;
use pocketmine\item\StringToItemParser;
use pocketmine\lang\KnownTranslationFactory;
use pocketmine\nbt\JsonNbtParser;
use pocketmine\nbt\NbtDataException;
use pocketmine\nbt\NbtException;
use pocketmine\permission\DefaultPermissionNames;
use pocketmine\utils\TextFormat;
use HiroTeam\HiroCore\libs\CortexPE\Commando\args\EnumArgument;
use HiroTeam\HiroCore\libs\CortexPE\Commando\args\IntegerArgument;
use HiroTeam\HiroCore\libs\CortexPE\Commando\args\JsonArgument;
use HiroTeam\HiroCore\libs\CortexPE\Commando\args\TargetArgument;
use HiroTeam\HiroCore\libs\CortexPE\Commando\BaseCommand;

// TODO: Implement network socket system
class GiveCommand extends BaseCommand {

	public function __construct() {
		parent::__construct("give", "COMMAND_DESCRIPTION_GIVE");
		$this->setPermission(DefaultPermissionNames::COMMAND_GIVE);
	}

	public function onRun(CommandSender $sender, string $aliasUsed, array $args): void {
		if(!$this->testPermission($sender)){
			return;
		}

		if(count($args) < 2){
			throw new InvalidCommandSyntaxException();
		}

		$player = $sender->getServer()->getPlayerByPrefix($args["player"]);
		if($player === null){
			$sender->sendMessage(KnownTranslationFactory::commands_generic_player_notFound()->prefix(TextFormat::RED));
			return;
		}

		try{
			$item = StringToItemParser::getInstance()->parse($args["itemName"]) ?? LegacyStringToItemParser::getInstance()->parse($args["itemName"]);
		}catch(LegacyStringToItemParserException $e){
			$sender->sendMessage(KnownTranslationFactory::commands_give_item_notFound($args["itemName"])->prefix(TextFormat::RED));
			return;
		}

		if(!isset($args[2])){
			$item->setCount($item->getMaxStackSize());
		}else{
			$item->setCount((int) $args[2]);
		}

		if(isset($args[3])){
			$data = implode(" ", array_slice($args, 3));
			try{
				$tags = JsonNbtParser::parseJson($data);
			}catch(NbtDataException $e){
				$sender->sendMessage(KnownTranslationFactory::commands_give_tagError($e->getMessage()));
				return;
			}

			try{
				$item->setNamedTag($tags);
			}catch(NbtException $e){
				$sender->sendMessage(KnownTranslationFactory::commands_give_tagError($e->getMessage()));
				return;
			}
		}

		//TODO: overflow
		$player->getInventory()->addItem($item);

		Command::broadcastCommandMessage($sender, KnownTranslationFactory::commands_give_success(
			$item->getName() . " (" . $item->getId() . ":" . $item->getMeta() . ")",
			(string) $item->getCount(),
			$player->getName()
		));
	}

	protected function prepare(): void {
		$this->registerArgument(0, new TargetArgument("player"));
		$this->registerArgument(1, new EnumArgument("itemName", "Item"));
		$this->registerArgument(2, new IntegerArgument("amount", true));
		$this->registerArgument(3, new JsonArgument("components", true));
	}
}