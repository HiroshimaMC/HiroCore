<?php

namespace HiroTeam\HiroCore\commands\admin;

use HiroTeam\HiroCore\commands\IMustIG;
use HiroTeam\HiroCore\enchantment\CustomEnchantments;
use HiroTeam\HiroCore\libs\CortexPE\Commando\BaseCommand;
use HiroTeam\HiroCore\player\HiPlayer;
use pocketmine\command\CommandSender;
use pocketmine\item\enchantment\EnchantmentInstance;
use pocketmine\item\VanillaItems;

class AdminAxeCommand extends BaseCommand implements IMustIG
{
    public function __construct()
    {
        parent::__construct('adminaxe', 'COMMAND_DESCRIPTION_ADMIN_AXE');
        $this->setPermission('admin');
    }


    protected function prepare(): void
    {
        // TODO: Implement prepare() method.
    }

    public function onRun(CommandSender $sender, string $aliasUsed, array $args): void
    {
        $axe = VanillaItems::WOODEN_AXE();
        $axe->addEnchantment(new EnchantmentInstance(CustomEnchantments::ADMIN_AXE()));
        /** @var HiPlayer $sender */
        $sender->getInventory()->addItem($axe);
    }
}