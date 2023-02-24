<?php

namespace HiroTeam\HiroCore\api;

use HiroTeam\HiroCore\libs\libasynql\SqlError;
use HiroTeam\HiroCore\Loader;
use HiroTeam\HiroCore\player\HiPlayer;
use HiroTeam\HiroCore\tasks\async\mysql\FindOneMysql;
use HiroTeam\HiroCore\tasks\async\mysql\SubmitQueryMysql;
use HiroTeam\HiroCore\utils\Utils;

class PlayerAPI
{

    /** @var int */
    public const DEFAULT_MONEY = 1000;

    /**
     * @param HiPlayer $player
     */
    public static function setDefaultData(HiPlayer $player): void
    {
        $player->setImmobile(true);
        $mysql = Loader::getInstance()->getMysql();
        var_dump('pass0');
        $mysql->executeSelect('player.getByXuid', [
            'xuid' => $player->getXuid()
        ], function (array $rows) use ($player, $mysql) {
            $userData = $rows[0] ?? [];

            if (empty($userData)) {
                $userData = [
                    "money" => self::DEFAULT_MONEY,
                    "lang" => TranslateAPI::exists($player->getLocale()) ? $player->getLocale() : TranslateAPI::DEFAULT_LANGUAGE,
                    "kills" => 0,
                    "deaths" => 0,
                    "rank" => RankAPI::DEFAULT_RANK,
                    "factionName" => null,
                    "factionRank" => null,
                    "kitCooldown" => 0
                ];
                $mysql->executeInsert('player.add', [
                    "username" => $player->getName(),
                    "xuid" => $player->getXuid(),
                    "uuid" => $player->getUniqueId()->toString(),
                    "lang" => TranslateAPI::exists($player->getLocale()) ? $player->getLocale() : TranslateAPI::DEFAULT_LANGUAGE,
                    "playerRank" => RankAPI::DEFAULT_RANK,
                ], function () use ($mysql, $player) {
                    $mysql->executeGeneric('player.addIp', ['xuid' => $player->getXuid(), 'ip' => $player->getNetworkSession()->getIp()]);

                });
                var_dump('pass1');
            } else {
                var_dump('pass2');
                self::initPlayerInventory($player, $userData);
                $mysql->executeGeneric('player.addIp', ['xuid' => $player->getXuid(), 'ip' => $player->getNetworkSession()->getIp()],
                    function(){},
                    function(){}
                );
            }
            $player->setMoney($userData["money"]);
            $player->setLang($userData["lang"]);
            $player->setKills($userData["kills"]);
            $player->setDeaths($userData["deaths"]);
            RankAPI::setPlayerRank($player, $userData["rank"]);
            FactionAPI::initPlayer($player, $userData["factionName"], $userData["factionRank"]);
            $player->isInitialized = true;
            $player->setKitCooldown($userData["kitCooldown"], true);
            $player->setImmobile(false);
            $player->getNetworkSession()->syncAvailableCommands();
        }, fn(SqlError $e) => Loader::getInstance()->getLogger()->warning($e->getErrorMessage()));
    }

    /**
     * @param HiPlayer $player
     * @param array $row
     */
    private static function initPlayerInventory(HiPlayer $player, array $row): void
    {
        $player->getInventory()?->clearAll();
        if ($row["inventory"]) $player->getInventory()->setContents(Utils::unserializeInventoryContent(unserialize(base64_decode($row["inventory"]))));


        $player->getArmorInventory()?->clearAll();
        if ($row["armorInventory"]) $player->getArmorInventory()->setContents(Utils::unserializeInventoryContent(unserialize(base64_decode($row["armorInventory"]))));


        $player->getEnderInventory()?->clearAll();
        if ($row["ecInventory"]) $player->getEnderInventory()->setContents(Utils::unserializeInventoryContent(unserialize(base64_decode($row["ecInventory"]))));


        $player->getOffHandInventory()?->clearAll();
        if ($row["offHandInventory"]) $player->getOffHandInventory()->setContents(Utils::unserializeInventoryContent(unserialize(base64_decode($row["offHandInventory"]))));
    }

    /**
     * @param HiPlayer $player
     */
    public static function updateMoney(HiPlayer $player): void
    {
        $mysql = Loader::getInstance()->getMysql();
        $mysql->executeGeneric('player.money.update', [
            'money' => $player->getMoney(),
            'xuid' => $player->getXuid()
        ]);
    }

    /**
     * @param HiPlayer $player
     */
    public static function saveOnePlayer(HiPlayer $player): void
    {
        $lang = $player->getLang();
        $money = $player->getMoney();
        $deaths = $player->getDeaths();
        $kills = $player->getKills();

        $inventory = base64_encode(serialize(Utils::serializeInventoryContent($player->getInventory(), true)));
        $armorInventory = base64_encode(serialize(Utils::serializeInventoryContent($player->getArmorInventory(), true)));
        $ecInventory = base64_encode(serialize(Utils::serializeInventoryContent($player->getEnderInventory(), true)));
        $offHandInventory = base64_encode(serialize(Utils::serializeInventoryContent($player->getOffHandInventory(), true)));

        $factionName = $player->getFactionName();
        $factionRank = $player->getFactionRank();

        $mysql = Loader::getInstance()->getMysql();
        $mysql->executeGeneric('player.save', [
            'xuid' => $player->getXuid(),
            'lang' => $lang,
            'money' => $money,
            'kills' => $kills,
            'deaths' => $deaths,
            'factionName' => $factionName,
            'factionRank' => $factionRank,
            'inventory' => $inventory,
            'armorInventory' => $armorInventory,
            'ecInventory' => $ecInventory,
            'offHandInventory' => $offHandInventory,
        ]);
    }


}