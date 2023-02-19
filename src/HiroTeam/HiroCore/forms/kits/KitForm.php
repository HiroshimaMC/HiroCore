<?php

namespace HiroTeam\HiroCore\forms\kits;

use HiroTeam\HiroCore\libs\forms\base\BaseSimpleForm;
use HiroTeam\HiroCore\libs\forms\SimpleForm;
use HiroTeam\HiroCore\Loader;
use HiroTeam\HiroCore\player\HiPlayer;
use HiroTeam\HiroCore\utils\Time;
use pocketmine\data\bedrock\EffectIdMap;
use pocketmine\data\bedrock\EnchantmentIdMap;
use pocketmine\entity\effect\EffectInstance;
use pocketmine\item\enchantment\EnchantmentInstance;
use pocketmine\item\Item;
use pocketmine\item\ItemFactory;
use pocketmine\player\Player;
use pocketmine\utils\Config;

class KitForm extends BaseSimpleForm
{
    private Config $kits;

    public function __construct(HiPlayer $player)
    {
        $this->kits = new Config(Loader::getInstance()->getDataFolder() . "kit.yml", Config::YAML);
        parent::__construct($player);
    }

    protected function makeUI(SimpleForm $form, HiPlayer|Player $player): void
    {
        $this->setTitle($player->translate("FORM_KITS_TITLE"));
        $this->setContent($player->translate("FORM_KITS_CONTENT", ["COUNT" => count($this->getKits()->get("kits"))]));
        foreach ($this->getKits()->get('kits') as $kitData) {
            $image = explode(':', $kitData['image']);
            $this->addButton($player->translate($kitData['name']) . "\n" . self::kitHasAccess($kitData, $player)[1], $image[0], $image[1]);
        }
    }

    protected function handler(HiPlayer|Player $player, $data): void
    {
        if (time() < $player->getKitCooldown()) {
            $player->sendTranslateMessage("KIT_REMAIN_TIME", Time::getRemainTime($player->getKitCooldown()));
            return;
        }

        // ARMOR
        $types = [0 => $player->getArmorInventory()->getHelmet(), 1 => $player->getArmorInventory()->getChestplate(), 2 => $player->getArmorInventory()->getLeggings(), 3 => $player->getArmorInventory()->getBoots()];
        $content = $player->getArmorInventory()->getContents();

        $i = 0;
        foreach ($this->getKit($data)["armor"] as $item) {
            if ($types[$i] == ItemFactory::air()) {
                $content[$i] = $this->getItem(key($item), $item[key($item)]);
                $player->getArmorInventory()->setContents($content);
            } else {
                $this->giveItem($player, $this->getItem(key($item), $item[key($item)]));
            }
            if ($i == count($this->getKit($data)["armor"])) break;
            $i++;
        }

        // CONTENT
        $i = 0;
        foreach ($this->getKit($data)["content"] as $item) {
            $i++;
            if ($i == count($this->getKit($data)["content"])) break;
            $item = $this->getItem(key($item), $item[key($item)]);
            $this->giveItem($player, $item);
        }

        foreach ($this->getKit($data)["effects"] as $effect) {
            $effect = explode(':', $effect);
            $player->getEffects()->add(new EffectInstance(EffectIdMap::getInstance()->fromId($effect[0]), 20 * $effect[2], $effect[1]));
        }

        if ($this->getKit($data)["regenerate_healt"] == true) $player->setHealth($player->getMaxHealth());
        if ($this->getKit($data)["regenerate_food"] == true) $player->getHungerManager()->setFood($player->getHungerManager()->getMaxFood());

        $player->setKitCooldown(time() + 60 * 60 * 24);
    }


    public static function kitHasAccess(array $kitConfig, HiPlayer $player): array
    {
        if ($player->hasPermission($kitConfig["permission"])) return [true, $player->translate("FORM_KIT_ACCESS")];
        else return [false, $player->translate("FORM_KIT_NOT_ACCESS")];
    }

    public function getItem(string $item, array $enchants): Item
    {
        $itemArray = explode(':', $item);
        $item = ItemFactory::getInstance()->get($itemArray[0], $itemArray[1] ?? 0, $itemArray[2] ?? 1);

        foreach ($enchants as $enchant) {
            $enchant = explode(':', $enchant);
            $enchantmentInstance = new EnchantmentInstance(EnchantmentIdMap::getInstance()->fromId($enchant[0]), $enchant[1] ?? 1);
            $item->addEnchantment($enchantmentInstance);
        }
        return $item;
    }

    public function giveItem(HiPlayer $player, Item $item)
    {
        if ($player->getInventory()->canAddItem($item)) {
            $player->getInventory()->addItem($item);
            return;
        }
        $player->dropItem($item);
    }

    public function getKits(): Config
    {
        return $this->kits;
    }

    private function getKit(int $selected)
    {
        return $this->kits->get("kits")[$selected];
    }
}