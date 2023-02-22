<?php
/*
 * exemple usage:
     list:
      -
        chance: 50
        item: '266:0:1'
        name: '> Golden iron{line}Chance: {chance}'
        showRewardSlotID: 21
      -
        chance: 10
        item: '41:0:1'
        name: '> Block of gold{line}Chance: {chance}'
        showRewardSlotID: 22

 */
namespace HiroTeam\HiroCore\utils;

class RandomByChance
{
    public static function getRandomByChance(array $list): array
    {
        $allChance = self::getAllChance($list);
        $randomNumber = mt_rand(0, $allChance);
        $start = 0;
        $index = 0;
        foreach ($list as $lineIndex => $line) {
            $start += $line["chance"];
            if ($start >= $randomNumber) {
                $index = $lineIndex;
                break;
            }
        }
        return $list[$index];
    }

    private static function getAllChance(array $list): int
    {
        return array_sum(array_map(function ($line) {
            return $line['chance'];
        }, $list));
    }
}