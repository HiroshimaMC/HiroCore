<?php

namespace HiroTeam\HiroCore\items\custom\base\tools;

use HiroTeam\HiroCore\HiroWorld;
use HiroTeam\HiroCore\player\HiPlayer;
use HiroTeam\HiroCore\utils\MessageReplacer;
use pocketmine\block\Block;
use pocketmine\block\BlockFactory;
use pocketmine\item\Durable;
use pocketmine\item\ItemFactory;
use pocketmine\item\ItemUseResult;
use pocketmine\math\Vector3;
use pocketmine\player\Player;
use pocketmine\world\Position;

abstract class BaseSeedPlanter extends Durable
{
    protected const SEED_ID_ITEM_BLOCK = [295 => 59, 392 => 141, 391 => 142, 458 => 244, 372 => 115, 361 => 104, 362 => 105];

    protected $allowedSeed = [295, 392, 391, 458, 372, 361, 362];
    protected $cooldown = 5;
    protected $radius = 1;

    private static array $onCooldownPlayer = [];

    public function onInteractBlock(Player $player, Block $blockReplace, Block $blockClicked, int $face, Vector3 $clickVector): ItemUseResult
    {
        /** @var HiPlayer $player */
        if (!in_array($blockClicked->getId(), [60,80])) return ItemUseResult::FAIL();
        $playerName = $player->getName();
        if ($this->cooldown !== 0){
            if (!isset(self::$onCooldownPlayer[$playerName])) {
                self::$onCooldownPlayer[$playerName] = 0;
            }
            $time = time();
            if (self::$onCooldownPlayer[$playerName] > $time) {
                $player->sendTranslateTip('SEED_PLANTER_COOLDOWN_TIP', ['second' => self::$onCooldownPlayer[$playerName] - $time]);
                return ItemUseResult::FAIL();
            }
        }
        $position = $blockClicked->getPosition();
        $world = $position->getWorld();
        [$centerX, $centerY, $centerZ] = [$position->getFloorX(), $position->getFloorY(), $position->getFloorZ()];
        $startDamage = $this->getDamage();
        for ($x = ($centerX - $this->radius); $x <= ($centerX + $this->radius); $x++) {
            for ($z = ($centerZ - $this->radius); $z <= ($centerZ + $this->radius); $z++) {
                $targetBlock = $world->getBlockAt($x, $centerY, $z);
                $topBlock = $world->getBlockAt($x, $centerY + 1, $z);
                if ($topBlock->getId() !== 0) continue;
                $targetBlockId = $targetBlock->getId();
                if (!in_array($targetBlockId, [60, 88])) continue;
                $validSeed = $this->allowedSeed;
                if ($targetBlockId === 60) {
                    if (($key = array_search('372', $validSeed)) !== false) {
                        unset($validSeed[$key]);
                    }
                }
                if ($targetBlockId === 88) {
                    if (!in_array('372', $validSeed) === false) {
                        continue;
                    }
                    $validSeed = ['372'];
                }
                $targetPosition = new Position($x, $centerY + 1, $z, $world);

                if (!HiroWorld::getInstance()->canBreak($player, $targetPosition)) continue;

                $targetSeedId = $this->getSeedIdFromInventory($player, $validSeed);
                if (!$targetSeedId) continue;
                $seedBlockId = self::SEED_ID_ITEM_BLOCK[$targetSeedId] ?? null;
                if (!$seedBlockId) continue;
                $seedBlock = BlockFactory::getInstance()->get($seedBlockId, 0);
                $world->setBlock($targetPosition, $seedBlock);
                $this->applyDamage(1);
            }
        }
        if ($this->getDamage() === $startDamage) return ItemUseResult::FAIL();
        $player->getInventory()->setItemInHand($this);
        if ($this->cooldown !== 0){
            self::$onCooldownPlayer[$playerName] = $time + $this->cooldown;
        }
        return ItemUseResult::SUCCESS();
    }

    private function getSeedIdFromInventory(Player $player, array $seeds): ?int
    {
        $playerInventory = $player->getInventory();
        $targetSeed = null;
        foreach ($seeds as $seedId) {
            $seedItem = ItemFactory::getInstance()->get($seedId);
            if ($playerInventory->contains($seedItem)) {
                $targetSeed = $seedId;
                $playerInventory->removeItem($seedItem);
                break;
            }
        }
        return $targetSeed;
    }
}