<?php

namespace HiroTeam\HiroCore\utils;

use HiroTeam\HiroCore\player\HiPlayer;
use pocketmine\inventory\SimpleInventory;
use pocketmine\item\Item;
use pocketmine\item\ItemFactory;

class Utils {

	/**
	 * @param SimpleInventory $inventory
	 * @param false $includeEmpty
	 * @return array
	 */
	public static function serializeInventoryContent(SimpleInventory $inventory, bool $includeEmpty = false): array {
		$contents = [];

		foreach ($inventory->getContents() as $i => $slot) {
			if ($slot !== null) {
				$contents[$i] = $slot->jsonSerialize();
			} elseif ($includeEmpty) {
				$contents[$i] = ItemFactory::air()->jsonSerialize();
			}
		}

		return $contents;
	}

	/**
	 * @param array<int, Item> $items
	 * @param bool $includeEmpty
	 * @return array
	 */
	public static function serializeItems(array $items, bool $includeEmpty = false): array {
		$contents = [];

		foreach ($items as $i => $item) {
			if ($item !== null) {
				$contents[$i] = $item->jsonSerialize();
			} elseif ($includeEmpty) {
				$contents[$i] = ItemFactory::air()->jsonSerialize();
			}
		}

		return $contents;
	}

	/**
	 * @param array $items
	 * @return Item[]
	 */
	public static function unserializeInventoryContent(array $items): array {
		$contents = [];

		foreach ($items as $i => $item) {
			$contents[$i] = Item::jsonDeserialize($item);
		}

		return $contents;
	}

	/**
	 * @param array $items
	 * @return Item[]
	 */
	public static function unserializeItems(array $items): array {
		$contents = [];

		foreach ($items as $i => $item) {
			$contents[$i] = Item::jsonDeserialize($item);
		}

		return $contents;
	}

	/**
	 * @param HiPlayer $player
	 * @param int $id
	 * @param int $meta
	 * @return int
	 */
	public static function getItemsCount(HiPlayer $player, int $id, int $meta = 0): int {
		$count = 0;
		foreach ($player->getInventory()->getContents() as $item) {
			if ($item->getId() === $id && $item->getMeta() === $meta) $count += $item->getCount();
		}
		return $count;
	}

	/**
	 * @param int $current
	 * @param int $max
	 * @param int $bars
	 * @param string $completeColor
	 * @param string $nullColor
	 * @return string
	 */
	public static function getProgressBar(int $current, int $max, int $bars = 40, bool $int = false, string $completeColor = "§e", string $nullColor = "§7"): string {
		$percent = $current / $max;
		$progressBars = $bars * $percent;

		return $int ? $percent * 100 : str_repeat($completeColor . "|", $progressBars) . str_repeat($nullColor . "|", $bars - $progressBars);
	}
}