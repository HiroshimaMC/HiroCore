<?php

namespace HiroTeam\HiroCore\entities\utility;

use HiroTeam\HiroCore\commands\admin\slapper\subcommands\SlapperAddCommandCommand;
use HiroTeam\HiroCore\commands\admin\slapper\subcommands\SlapperCommandListCommand;
use HiroTeam\HiroCore\commands\admin\slapper\subcommands\SlapperDelCommandCommand;
use HiroTeam\HiroCore\commands\admin\slapper\subcommands\SlapperDeleteCommand;
use HiroTeam\HiroCore\commands\admin\slapper\subcommands\SlapperIdCommandCommand;
use HiroTeam\HiroCore\commands\admin\slapper\subcommands\SlapperScaleCommand;
use HiroTeam\HiroCore\enchantment\CustomEnchantments;
use HiroTeam\HiroCore\player\HiPlayer;
use HiroTeam\HiroCore\utils\MessageReplacer;
use pocketmine\console\ConsoleCommandSender;
use pocketmine\entity\Human;
use pocketmine\entity\Location;
use pocketmine\entity\Skin;
use pocketmine\event\entity\EntityDamageByEntityEvent;
use pocketmine\event\entity\EntityDamageEvent;
use pocketmine\item\VanillaItems;
use pocketmine\nbt\tag\CompoundTag;
use pocketmine\nbt\tag\FloatTag;
use pocketmine\nbt\tag\StringTag;
use pocketmine\Server;

class Slapper extends Human
{
    /**
     * @var string[]
     */
    private array $commands = [];

    /**
     * @var string
     */
    private string $uniqId;

    public function __construct(Location $location, Skin $skin, ?CompoundTag $nbt = null)
    {
        parent::__construct($location, $skin, $nbt);

    }

    public function attack(EntityDamageEvent $source): void
    {
        $source->cancel();
        if (!($source instanceof EntityDamageByEntityEvent)) return;
        $damager = $source->getDamager();
        if (!($damager instanceof HiPlayer)) return;

        $handItem = $damager->getInventory()->getItemInHand();
        if ($handItem->getId() === VanillaItems::WOODEN_AXE()->getId() && $damager->hasPermission('admin') && $handItem->hasEnchantment(CustomEnchantments::ADMIN_AXE())){
            $this->flagForDespawn();
            $damager->sendTranslateMessage('SUCCESS_DEL_SLAPPER');
            return;
        }

        $playerName = $damager->getName();
        if (isset(SlapperScaleCommand::$setScale[$playerName])) {
            $this->setScale(SlapperScaleCommand::$setScale[$playerName]);
            unset(SlapperScaleCommand::$setScale[$playerName]);
            $damager->sendTranslateMessage('SUCCESS_SCALE_SLAPPER');
            return;
        }

        if (isset(SlapperDeleteCommand::$del[$playerName])) {
            unset(SlapperDeleteCommand::$del[$playerName]);
            $damager->sendTranslateMessage('SUCCESS_DEL_SLAPPER');
            $this->flagForDespawn();
            return;
        }
        if (isset(SlapperDelCommandCommand::$delCommand[$playerName])) {
            $index = SlapperDelCommandCommand::$delCommand[$playerName];
            unset($this->commands[$index]);
            unset(SlapperDelCommandCommand::$delCommand[$playerName]);
            $damager->sendTranslateMessage('SUCCESS_DEL_COMMAND_SLAPPER');
            return;
        }
        if (isset(SlapperCommandListCommand::$commandsList[$playerName])) {
            unset(SlapperCommandListCommand::$commandsList[$playerName]);
            $commandsList = "\n";
            foreach ($this->commands as $index => $command) {
                $commandsList .= $index . " | " . $command . "\n";
            }
            $damager->sendTranslateMessage('SUCCESS_SLAPPER_COMMAND_LIST', ['commands' => $commandsList]);
            return;
        }
        if (isset(SlapperAddCommandCommand::$addCommand[$playerName])) {
            $command = SlapperAddCommandCommand::$addCommand[$playerName];
            unset(SlapperAddCommandCommand::$addCommand[$playerName]);
            $this->commands[] = $command;
            $damager->sendTranslateMessage('SUCCESS_ADD_COMMMAND_SLAPPER');
            return;
        }

        if (isset(SlapperIdCommandCommand::$getId[$playerName])) {
            unset(SlapperIdCommandCommand::$getId[$playerName]);
            $damager->sendTranslateMessage('SUCCESS_SLAPPER_ID', ['id' => $this->getUniqId()]);
            return;
        }

        $replacer = new MessageReplacer();
        $server = Server::getInstance();
        $consoleSender = new ConsoleCommandSender($server, $server->getLanguage());
        foreach ($this->commands as $command) {
            $command = $replacer->replace($command, ['player' => $playerName]);
            Server::getInstance()->dispatchCommand($consoleSender, $command);
        }
    }

    public function saveNBT(): CompoundTag
    {
        $nbt = parent::saveNBT();
        $nbt->setString('commands', json_encode($this->commands));
        $nbt->setFloat('scale', $this->getScale());
        $nbt->setString('uniqId', $this->uniqId);
        return $nbt;
    }

    /**
     * @return string
     */
    public function getUniqId(): string
    {
        return $this->uniqId;
    }

    protected function initEntity(CompoundTag $nbt): void
    {
        parent::initEntity($nbt);
        if ($nbt->getTag('commands') instanceof StringTag) {
            $commands = $nbt->getString('commands');
            $this->commands = json_decode($commands);
        }
        if ($nbt->getTag('scale') instanceof FloatTag) {
            $scale = $nbt->getFloat('scale');
            $this->setScale($scale);
        }

        if ($nbt->getTag('uniqId') instanceof StringTag) {
            $uniqId = $nbt->getString('uniqId');
            $this->uniqId = $uniqId;
        } else {
            $this->uniqId = uniqid();
        }
    }
}