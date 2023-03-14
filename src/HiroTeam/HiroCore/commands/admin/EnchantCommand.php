<?php

namespace HiroTeam\HiroCore\commands\admin;

use HiroTeam\HiroCore\api\TranslateAPI;
use HiroTeam\HiroCore\commands\IMustIG;
use HiroTeam\HiroCore\enchantment\CustomEnchantments;
use HiroTeam\HiroCore\libs\CortexPE\Commando\args\IntegerArgument;
use HiroTeam\HiroCore\libs\CortexPE\Commando\args\RawStringArgument;
use HiroTeam\HiroCore\libs\CortexPE\Commando\args\TargetArgument;
use HiroTeam\HiroCore\libs\CortexPE\Commando\BaseCommand;
use HiroTeam\HiroCore\libs\CortexPE\Commando\exception\ArgumentOrderException;
use HiroTeam\HiroCore\player\HiPlayer;
use pocketmine\command\CommandSender;
use pocketmine\data\bedrock\EnchantmentIdMap;
use pocketmine\item\enchantment\EnchantmentInstance;
use pocketmine\item\enchantment\StringToEnchantmentParser;
use pocketmine\lang\KnownTranslationFactory;
use pocketmine\Server;

class EnchantCommand extends BaseCommand
{
    public function __construct()
    {
        parent::__construct('enchant', 'COMMAND_DESCRIPTION_ENCHANT');
        $this->setPermission('admin');
    }

    public function onRun(CommandSender $sender, string $aliasUsed, array $args): void
    {
        /** @var HiPlayer $sender */
        /** @var HiPlayer $player */
        $player = Server::getInstance()->getPlayerByPrefix($args['player']);
        if ($player === null) {
            $sender->sendTranslateMessage('BASIC_EXCEPTION_PLAYER_NOT_CONNECTED', ['player' => $args['player']]);
            return;
        }

        $item = $player->getInventory()->getItemInHand();

        if ($item->isNull()) {
            $sender->sendMessage(KnownTranslationFactory::commands_enchant_noItem());
            return;
        }

        $enchantment = StringToEnchantmentParser::getInstance()->parse($args['enchant']) ??  EnchantmentIdMap::getInstance()->fromId($args['enchant']);
        if ($enchantment === null){
            $sender->sendMessage(KnownTranslationFactory::commands_enchant_notFound($args['enchant']));
            return;
        }
        $isCustomEnchant = false;
        if (is_numeric($args['enchant']) && intval($args['enchant']) >= 100){
            $isCustomEnchant = true;
        }
        $level = $args['level'] ?? 1;
        if ($level <= 0){
            $level = 1;
        }
        if ($level > $enchantment->getMaxLevel()) {
            $this->sendUsage();
            return;
        }
        if ($isCustomEnchant){
            CustomEnchantments::addCustomEnchant($item, $enchantment, $level);
        } else {
            $item->addEnchantment(new EnchantmentInstance($enchantment, $level));
        }
        $player->getInventory()->setItemInHand($item);
        self::broadcastCommandMessage($sender, KnownTranslationFactory::commands_enchant_success($player->getName()));
    }

    protected function sendUsage(): void
    {
        TranslateAPI::sendTranslatedMessage($this->currentSender, "COMMAND_USAGE_ENCHANT");
    }

    /**
     * @throws ArgumentOrderException
     */
    protected function prepare(): void
    {
        $this->registerArgument(0, new TargetArgument('player'));
        $this->registerArgument(1, new RawStringArgument('enchant'));
        $this->registerArgument(2, new IntegerArgument('level', true));
    }
}