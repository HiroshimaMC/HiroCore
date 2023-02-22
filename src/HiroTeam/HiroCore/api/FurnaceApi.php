<?php

namespace HiroTeam\HiroCore\api;

use pocketmine\crafting\FurnaceType;
use pocketmine\item\Item;
use pocketmine\Server;

class FurnaceApi{

    private const BANNED_FURNACE = [
        337,
        87,
        405
    ];

    public static function getFurnaceResult(Item $item): ?Item{
        $craftingManager = Server::getInstance()->getCraftingManager();
        $recipe = $craftingManager->getFurnaceRecipeManager(FurnaceType::FURNACE())->match($item);
        if ($recipe != null && !in_array($item->getId(), self::BANNED_FURNACE)) {
            return $recipe -> getResult() -> setCount($item -> getCount());
        }
        return null;
    }
}