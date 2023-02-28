<?php

namespace HiroTeam\HiroCore;

use pocketmine\entity\Human;
use pocketmine\entity\object\ExperienceOrb;
use pocketmine\entity\projectile\Projectile;
use pocketmine\player\Player;
use pocketmine\Server;
use pocketmine\utils\SingletonTrait;
use pocketmine\world\Position;
use pocketmine\world\sound\Sound;
use pocketmine\world\World;
use HiroTeam\HiroCore\api\TranslateAPI;
use HiroTeam\HiroCore\player\HiPlayer;

class HiroCoreMain {

    use SingletonTrait;

    public const DEV_MODE = true;

    private static array $teleporting = [];

    private string $type;

    /**
     * @return World[]
     */
    public function getWorlds(): array {
        return Loader::getInstance()->getServer()->getWorldManager()->getWorlds();
    }

    public function getType(): string {
        return $this->type;
    }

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
        foreach ($this->getWorlds() as $world) {
            if (!$world->isLoaded()) continue;
            foreach ($world->getEntities() as $entity) {
                if ($entity instanceof Human || $entity instanceof ExperienceOrb || $entity instanceof Projectile) continue;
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