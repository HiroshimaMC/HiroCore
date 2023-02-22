<?php

namespace HiroTeam\HiroCore\listeners\items;

use HiroTeam\HiroCore\libs\apibossbar\PacketListener;
use HiroTeam\HiroCore\listeners\PluginListener;
use HiroTeam\HiroCore\utils\Time;
use pocketmine\entity\effect\EffectInstance;
use pocketmine\entity\effect\VanillaEffects;
use pocketmine\event\player\PlayerInteractEvent;
use pocketmine\event\server\DataPacketReceiveEvent;
use pocketmine\event\server\DataPacketSendEvent;
use pocketmine\item\VanillaItems;
use pocketmine\network\mcpe\protocol\PlayerActionPacket;
use pocketmine\network\mcpe\protocol\PlayerAuthInputPacket;
use pocketmine\network\mcpe\protocol\ProtocolInfo;
use pocketmine\network\mcpe\protocol\types\PlayerAction;

class CustomToolsListener extends PluginListener
{
    private const HAMMERS = [
        285 => [ #Radium
            'radius' => 3,
            'extension' => 1,
            'speed' => 4
        ]
    ],
        DUAL_PICKAXES = [
        286 => 0.2,#radium
        294 => 0.2,#isotope
    ];

    private array $break = [];


    public function onPack(DataPacketSendEvent $event)
    {

    }

    /*public function onPacketReceive(PlayerInteractEvent $event): void
    {


        if ($pk === ProtocolInfo::PLAYER_ACTION_PACKET) {
            var_dump('pass LOL');
            $player = $event->getOrigin()->getPlayer();
            $itemHand = $player->getInventory()->getItemInHand();
            $itemId = $itemHand->getId();
            if (!key_exists($itemId, self::HAMMERS)) return;
            $playerName = $player->getName();
            $action = $pk->action;
            switch ($action) {
                case PlayerAction::START_BREAK:
                    $mining = new EffectInstance(VanillaEffects::MINING_FATIGUE(), 999999, 1, false);
                    $player->getEffects()->add($mining);
                    $this->break[$playerName] = Time::getMicroTime();
                    break;
                case PlayerAction::ABORT_BREAK:
                    $player->getEffects()->remove(VanillaEffects::MINING_FATIGUE());
                    break;
                case PlayerAction::STOP_BREAK:
                    unset($this->break[$playerName]);
                    break;
                case PlayerAction::CONTINUE_DESTROY_BLOCK:
                    if (!isset($this->break[$playerName])) return;
                    if (Time::getMicroTime() - $this->break[$playerName] < self::HAMMERS[$itemId]['speed']) return;
                    $blockPosition = $pk->blockPosition;
                    $extension = self::HAMMERS[$itemId]['extension'];
                    $centerX = $blockPosition->getX();
                    $centerY = $blockPosition->getY();
                    $centerZ = $blockPosition->getZ();
                    $diamondPickaxe = VanillaItems::DIAMOND_PICKAXE();
                    for ($x = $centerX - $extension; $x > $centerX + $extension; $x++) {
                        for ($y = $centerY - $extension; $y > $centerY + $extension; $y++) {
                            for ($z = $centerZ - $extension; $z > $centerZ + $extension; $z++) {
                                $player->getWorld()->useBreakOn($blockPosition, $diamondPickaxe, $player, true);
                            }
                        }
                    }
                    break;
            }
        }
    }*/
}