<?php

namespace HiroTeam\HiroCore;

use HiroTeam\HiroCore\api\TranslateAPI;
use HiroTeam\HiroCore\player\HiPlayer;
use pocketmine\entity\Human;
use pocketmine\entity\object\ExperienceOrb;
use pocketmine\entity\projectile\Arrow;
use pocketmine\Server;
use pocketmine\utils\SingletonTrait;
use pocketmine\world\sound\Sound;

class HiroCoreMain
{

    use SingletonTrait;

    public const DEV_MODE = true;


    /**
     * @param string $reference
     * @param array $vars
     */
    public function broadcastMessage(string $reference, array $vars = []): void {
        foreach (Server::getInstance()->getOnlinePlayers() as $player) {
            if (!$player instanceof HiPlayer) continue;
            $player->sendTranslateMessage($reference, $vars);
        }
        $this->sendConsoleMessage(TranslateAPI::getTranslation(TranslateAPI::DEFAULT_LANGUAGE, $reference, $vars));
    }

    /**
     * @param string $reference
     * @param array $vars
     */
    public function broadcastTip(string $reference, array $vars = []): void {
        foreach (Server::getInstance()->getOnlinePlayers() as $player) {
            if (!$player instanceof HiPlayer) continue;
            $player->sendTranslateTip($reference, $vars);
        }
    }

    /**
     * @param string $message
     */
    public function sendConsoleMessage(string $message): void {
        Loader::getInstance()->getLogger()->info("§9[§eHiroCore§9] §e" . $message);
    }

    public function clearLag(): void {
        $i = 0;
        foreach (Server::getInstance()->getWorldManager()->getWorlds() as $world) {
            if (!$world->isLoaded()) continue;
            foreach ($world->getEntities() as $entity) {
                if (
                    $entity instanceof Human ||
                    $entity instanceof ExperienceOrb
                ) continue;
                if ($entity instanceof Arrow) {
                    $motion = $entity->getMotion();
                    if ($motion->getX() !== 0 || $motion->getZ() !== 0 || $motion->getY() !== 0) {
                        continue;
                    }
                }
                $entity->flagForDespawn();
                $i++;
            }
        }

        $this->broadcastMessage("UTILS_CLEAR_LAG_FINISH", [
            "entities" => $i,
        ]);
    }

    public function broadcastSound(Sound $sound): void {
        foreach (Server::getInstance()->getOnlinePlayers() as $player) {
            /** @var HiPlayer $player */
            $player->sendSound($sound);
        }
    }


}