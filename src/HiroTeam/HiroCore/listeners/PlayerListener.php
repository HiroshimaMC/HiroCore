<?php

namespace HiroTeam\HiroCore\listeners;

use HiroTeam\HiroCore\api\ChestRefillApi;
use HiroTeam\HiroCore\api\TeleportAPI;
use HiroTeam\HiroCore\api\TradeAPI;
use HiroTeam\HiroCore\api\TranslateAPI;
use HiroTeam\HiroCore\HiroCoreMain;
use HiroTeam\HiroCore\tasks\basics\DelayTeleportTask;
use pocketmine\block\BlockLegacyIds;
use pocketmine\block\Chest;
use pocketmine\block\inventory\DoubleChestInventory;
use pocketmine\block\tile\Chest as TileChest;
use pocketmine\entity\projectile\Arrow;
use pocketmine\event\block\BlockBreakEvent;
use pocketmine\event\entity\EntityCombustEvent;
use pocketmine\event\entity\EntityDamageByEntityEvent;
use pocketmine\event\entity\EntityDamageEvent;
use pocketmine\event\entity\EntityItemPickupEvent;
use pocketmine\event\entity\ProjectileHitEntityEvent;
use pocketmine\event\entity\ProjectileHitEvent;
use pocketmine\event\player\PlayerChatEvent;
use pocketmine\event\player\PlayerCreationEvent;
use pocketmine\event\player\PlayerDeathEvent;
use pocketmine\event\player\PlayerExhaustEvent;
use pocketmine\event\player\PlayerGameModeChangeEvent;
use pocketmine\event\player\PlayerInteractEvent;
use pocketmine\event\player\PlayerItemConsumeEvent;
use pocketmine\event\player\PlayerItemHeldEvent;
use pocketmine\event\player\PlayerJoinEvent;
use pocketmine\event\player\PlayerLoginEvent;
use pocketmine\event\player\PlayerMoveEvent;
use pocketmine\event\player\PlayerQuitEvent;
use pocketmine\event\server\CommandEvent;
use pocketmine\event\server\DataPacketReceiveEvent;
use pocketmine\item\ItemIds;
use pocketmine\network\mcpe\JwtUtils;
use pocketmine\network\mcpe\protocol\LoginPacket;
use pocketmine\network\mcpe\protocol\PlaySoundPacket;
use pocketmine\network\mcpe\protocol\SetDisplayObjectivePacket;
use pocketmine\network\mcpe\protocol\SetScorePacket;
use pocketmine\network\mcpe\protocol\types\ScorePacketEntry;
use pocketmine\player\GameMode;
use pocketmine\player\Player;
use pocketmine\utils\Config;
use pocketmine\world\biome\BiomeRegistry;
use pocketmine\world\format\Chunk;
use pocketmine\world\particle\HappyVillagerParticle;
use HiroTeam\HiroCore\api\FactionAPI;
use HiroTeam\HiroCore\api\VanishAPI;
use HiroTeam\HiroCore\libs\muqsit\invmenu\InvMenu;
use HiroTeam\HiroCore\libs\muqsit\invmenu\type\InvMenuTypeIds;
use HiroTeam\HiroCore\Loader;
use HiroTeam\HiroCore\player\HiPlayer;

class PlayerListener extends PluginListener
{
    /** @var array */
    private array $chatCooldown = [];

    private Config $badwords;
    private Config $worldBorderConfig;

    private array $deviceOs = [];

    public function __construct()
    {
        $this->worldBorderConfig = new Config(Loader::getInstance()->getDataFolder() . "worldborder.yml", Config::YAML);
        $this->badwords = new Config(Loader::getInstance()->getDataFolder() . "badwords.json", Config::JSON);
        parent::__construct();
    }

    /**
     * @param PlayerCreationEvent $event
     * @priority NORMAL
     */
    public function onPlayerCreation(PlayerCreationEvent $event): void
    {
        $event->setPlayerClass(HiPlayer::class);
    }

    /**
     * @param PlayerChatEvent $event
     * @priority NORMAL
     */
    public function onPlayerChat(PlayerChatEvent $event): void
    {
        /** @var HiPlayer $player */
        $player = $event->getPlayer();

        //////////////// ANTI SPAM ////////////////
        if (isset($this->chatCooldown[$player->getName()])) {
            $time = $this->chatCooldown[$player->getName()];
            if ($time <= time() || !$time) {
                $this->chatCooldown[$player->getName()] = time() + 2;
            } else {
                $event->cancel();
                return;
            }
        } else {
            $this->chatCooldown[$player->getName()] = time() + 2;
        }

        ///////////////// BAD WORDS FILTER //////////////////
        $message = $event->getMessage();
        foreach ($this->badwords->getAll() as $word) {
            $message = preg_replace_callback('/\b' . $word . '\b/i', function ($matches) {
                return str_repeat("*", strlen($matches[0]));
            }, $message);
        }

        //////////////// CHAT FORMAT ////////////////
        $event->setFormat($player->getRank()->getChatFormat($message));

        //////////////// FACTION CHAT ////////////////
        if (isset(FactionAPI::$chats[$player->getXuid()])) {
            $chatMode = FactionAPI::$chats[$player->getXuid()];
            if ($chatMode === "faction") FactionAPI::sendFactionMessage($player, $event->getFormat());
            if ($chatMode === "allies") FactionAPI::sendAlliesMessage($player, $event->getFormat());
            $event->cancel();
            return;
        }
    }

    /**
     * @param PlayerDeathEvent $event
     * @priority NORMAL
     */
    public function onDeath(PlayerDeathEvent $event): void
    {
        $deathPlayer = $event->getPlayer();
        if ($deathPlayer instanceof HiPlayer) {
            $deathPlayer->addDeaths();
            $deathPlayer->setInCombat(false);
            $cause = $deathPlayer->getLastDamageCause();
            if ($cause instanceof EntityDamageByEntityEvent) {
                $killer = $cause->getDamager();
                if ($killer instanceof HiPlayer) {
                    $killer->addKills();
                    $killer->setInCombat(false);
                }
            }
        }
        $deathPlayer->lastDeathPosition = [
            'timeout' => time() + HiPlayer::LAST_DEATH_POSITION_TIMEOUT,
            'position' => clone $deathPlayer->getPosition()
        ];
    }

    /**
     * @param PlayerJoinEvent $event
     * @priority NORMAL
     */
    public function onPlayerJoin(PlayerJoinEvent $event): void
    {
        $player = $event->getPlayer();
        if (!$player instanceof HiPlayer) return;
        $exist = VanishAPI::exist($player);
        if ($exist){
            $player->setVanished($exist, !$exist);
            VanishAPI::updateVanish($player);
        }

        $pk = new SetDisplayObjectivePacket();
        $pk->displaySlot = "sidebar";
        $pk->objectiveName = 'test1';
        $pk->displayName = 'test';
        $pk->criteriaName = "dummy";
        $pk->sortOrder = 0;
        $player->getNetworkSession()->sendDataPacket($pk);
        self::setLine($player, 0, "helloWorld \nhelloWorld \nhelloWorld \n");
        self::setLine($player, 1, 'helloCity');
        self::setLine($player, 2, 'helloBoss');
        self::setLine($player, 3, "helloJack\nhelloJack\nhelloJack\nhelloJack\nhelloJack\nhelloJack\n");

    }

    public static function setLine(Player $player, int $score, string $message): void
    {
        $objectiveName = 'test1';
        $entry = new ScorePacketEntry();
        $entry->objectiveName = $objectiveName;
        $entry->type = $entry::TYPE_FAKE_PLAYER;
        $entry->customName = $message;
        $entry->score = $score;
        $entry->scoreboardId = $score;
        $pk = new SetScorePacket();
        $pk->type = $pk::TYPE_CHANGE;
        $pk->entries[] = $entry;
        $player->getNetworkSession()->sendDataPacket($pk);
    }

    /**
     * @param ProjectileHitEvent $event
     * @priority NORMAL
     */
    public function onProjectileHit(ProjectileHitEvent $event): void
    {
        $projectile = $event->getEntity();
        $entity = $projectile->getOwningEntity();
        if ($entity instanceof HiPlayer && $event instanceof ProjectileHitEntityEvent) {
            $target = $event->getEntityHit();
            if ($target instanceof HiPlayer and $projectile instanceof Arrow) {
                if ($target->getGamemode() !== GameMode::SURVIVAL()) return;
                if ($target->isVanished()) return;
                $pk = new PlaySoundPacket();
                $pk->x = $entity->getPosition()->getX();
                $pk->y = $entity->getPosition()->getY();
                $pk->z = $entity->getPosition()->getZ();
                $pk->volume = 1;
                $pk->pitch = 1;
                $pk->soundName = "random.orb";
                $entity->getNetworkSession()->sendDataPacket($pk);
            }
        }
    }

    /**
     * @param EntityItemPickupEvent $event
     * @priority NORMAL
     */
    public function onItemPickup(EntityItemPickupEvent $event): void
    {
        $origin = $event->getEntity();
        if ($origin instanceof HiPlayer) {
            if ($origin->isVanished()) $event->cancel();
        }
    }

    /**
     * @param EntityDamageEvent $event
     * @priority NORMAL
     */
    public function onDamage(EntityDamageEvent $event): void
    {
        $player = $event->getEntity();
        if ($player instanceof HiPlayer) {
            if ($player->isVanished()) $event->cancel();
            if($event->getCause() === EntityDamageEvent::CAUSE_VOID){
                $player->teleport($player->getWorld()->getSpawnLocation());
                $event->cancel();
               $player->sendTranslateMessage('FALL_IN_VOID');
            }
        }
    }

    /**
     * @param EntityDamageByEntityEvent $event
     * @priority NORMAL
     */
    public function onEntityDamageByEntity(EntityDamageByEntityEvent $event): void
    {
        $damager = $event->getDamager();
        $victim = $event->getEntity();
        if ($damager instanceof HiPlayer && $victim instanceof HiPlayer) {
            if ($damager->getFactionName() !== null && $victim->getFactionName() !== null){
                if ($damager->getFactionName() === $victim->getFactionName()){
                    $event->cancel();
                    return;
                }
                if (FactionAPI::isAlly($damager->getFactionName(), $victim->getFactionName())){
                    $event->cancel();
                    return;
                }
            }
            $event->setKnockBack(0.42);
            $damager->setInCombat();
            $victim->setInCombat();
            $damager->sendTranslateTip('ON_COMBAT_TIP', [
                'second' => 10
            ]);
            $victim->sendTranslateTip('ON_COMBAT_TIP', [
                'second' => 10
            ]);

        }
    }

    public function onCommand(CommandEvent $event)
    {
        $player = $event->getSender();
        if (!($player instanceof HiPlayer)) return;
        if ($player->isInCombat()) {
            TranslateAPI::sendTranslatedMessage($player, "NOT_ALLOWED_COMMAND_ON_COMBAT_TIP", [
                'second' => $player->getInCombatCooldown() - time()
            ]);
            $event->cancel();
        }
    }

    /**
     * @param EntityCombustEvent $event
     * @priority NORMAL
     */
    public function onPlayerBurn(EntityCombustEvent $event): void
    {
        $player = $event->getEntity();
        if ($player instanceof HiPlayer) {
            if ($player->isVanished()) $event->cancel();
        }
    }

    /**
     * @param PlayerExhaustEvent $event
     * @priority NORMAL
     */
    public function onExhaust(PlayerExhaustEvent $event): void
    {
        $player = $event->getEntity();
        if ($player instanceof HiPlayer) {
            if ($player->isVanished()) $event->cancel();
        }
    }

    /**
     * @param PlayerGameModeChangeEvent $event
     * @priority NORMAL
     */
    public function onGamemodeChange(PlayerGameModeChangeEvent $event): void
    {
        $player = $event->getPlayer();
        if ($player instanceof HiPlayer) {
            if (!$player->isVanished()) return;
            $player->setFlying(true);
            $player->setAllowFlight(true);
        }
    }

    /**
     * @param BlockBreakEvent $event
     * @return void
     * @priority HIGHEST
     */
    public function onBreak(BlockBreakEvent $event){
        $player = $event->getPlayer();
        $inventory = $player->getInventory();
        $returnItem = $inventory->addItem(...$event->getDrops());
        $event->setDrops([]);
        foreach ($returnItem as $item){
            $player->getWorld()->dropItem($event->getBlock()->getPosition(), $item);
        }
    }

    /**
     * @param BlockBreakEvent $event
     * @return void
     * @priority LOWEST
     */
    public function onBreakLowest(BlockBreakEvent $event){
        /** @var HiPlayer $player */
        $player = $event->getPlayer();
        if ($player->hasPermission('admin')) return;
        $position = $event->getBlock()->getPosition();
        $chunkX = floor($position->getX() / 16);
        $chunkZ = floor($position->getZ() / 16);
        $targetClaim = FactionAPI::getClaim($position->getWorld()->getFolderName(), $chunkX, $chunkZ);
        if ($targetClaim && $targetClaim['factionName'] === $player->getFactionName()){
            $event->cancel();
        }
    }

    /**
     * @param PlayerInteractEvent $event
     * @priority NORMAL
     */
    public function onInteract(PlayerInteractEvent $event): void
    {
        $player = $event->getPlayer();
        $item = $event->getItem();
        $block = $event->getBlock();
        $chest = $event->getBlock();
        $tile = $chest->getPosition()->getWorld()->getTile($block->getPosition());
        $action = $event->getAction();
        if ($player instanceof HiPlayer) {
            if ($player->isVanished()) {
                if ($block instanceof Chest && $tile instanceof TileChest) {
                    if ($action === PlayerInteractEvent::RIGHT_CLICK_BLOCK) {
                        if (!$player->isSneaking()) {
                            $event->cancel();
                            $inv = $tile->getInventory();
                            $content = $inv->getContents();
                            if (!is_null($content)) {
                                if ($inv instanceof DoubleChestInventory) {
                                    $menu = InvMenu::create(InvMenuTypeIds::TYPE_DOUBLE_CHEST);
                                } else {
                                    $menu = InvMenu::create(InvMenuTypeIds::TYPE_CHEST);
                                }
                                $menu->getInventory()->setContents($content);
                                $menu->setListener(InvMenu::readonly());
                                $menu->setName($block->getName());
                                $menu->send($player);
                            } else {
                                $player->sendTranslateMessage("VANISH_EMPTY_CHEST");
                            }
                        }
                    } else {
                        $event->cancel();
                    }
                }
            }

            if ($action === PlayerInteractEvent::RIGHT_CLICK_BLOCK && $item->getId() === ItemIds::DYE && $item->getMeta() === 15) {
                if ($block->getId() === BlockLegacyIds::WHEAT_BLOCK ||
                    $block->getId() === BlockLegacyIds::CARROTS ||
                    $block->getId() === BlockLegacyIds::POTATOES ||
                    $block->getId() === BlockLegacyIds::BEETROOT_BLOCK ||
                    $block->getId() === BlockLegacyIds::PUMPKIN_STEM ||
                    $block->getId() === BlockLegacyIds::MELON_STEM) {

                    for ($i = 0; $i < 15; $i++) {
                        $pos = clone $block->getPosition()->add(0.5, 0, 0.5);
                        $pos = $pos->add(mt_rand(-4, 4) / 10, mt_rand(1, 8) / 10, mt_rand(-4, 4) / 10);
                        $particles = new HappyVillagerParticle();
                        $block->getPosition()->getWorld()->addParticle($pos, $particles);
                    }
                }
            }
        }
    }

    public function onHeldItem(PlayerItemHeldEvent $event)
    {
        $player = $event->getPlayer();
        if ($player->isCreative() and HiroCoreMain::DEV_MODE) {
            $player->sendTip("§l§9ID§r " . $event->getItem()->getId() . "§f:" . $event->getItem()->getMeta());
        }
    }

    public function onQuit(PlayerQuitEvent $event)
    {
        /** @var HiPlayer $player */
        $player = $event->getPlayer();
        if ($player->isInCombat()) {
            // TODO: Add a form (https://media.discordapp.net/attachments/739077279551848460/936346672114589746/unknown.png) when player reconnect
            foreach ($player->getInventory()->getContents() as $item) {
                $player->dropItem($item);
            }
            foreach ($player->getArmorInventory()->getContents() as $item) {
                $player->dropItem($item);
            }
            $player->getInventory()->setContents([]);
            $player->getArmorInventory()->setContents([]);
        }

        TeleportAPI::getInstance()->denyRequest($player);
        TradeAPI::getInstance()->denyRequest($player);
        TeleportAPI::getInstance()->removeLastPosition($player);
        FactionAPI::denyAllyRequest($player);
        ChestRefillApi::getInstance()->unsetPlayer($player);
    }

    public function onMove(PlayerMoveEvent $event)
    {
        if ($event->getTo()->distance($event->getFrom()) >= 0.1) {
            /** @var HiPlayer $player */
            $player = $event->getPlayer();
            $worldName = $player->getWorld()->getFolderName();
            $borderLimit = $this->worldBorderConfig->get($worldName);
            if (!$borderLimit){
                $borderLimit = $this->worldBorderConfig->get('default');
            }
            if (abs($event->getTo()->getX()) >= $borderLimit || abs($event->getTo()->getZ()) >= $borderLimit) {
                $event->cancel();
                $player->sendTranslateMessage('REACHED_WORLD_BORDER_LIMIT');
            }
        }
    }

    public function onDataPacketReceive(DataPacketReceiveEvent $event){
        $pk = $event->getPacket();
        if ($pk instanceof LoginPacket){
            $data = JwtUtils::parse($pk->clientDataJwt)[1]["ThirdPartyName"];
            $this->deviceOs[$data] = JwtUtils::parse($pk->clientDataJwt)[1]["DeviceOS"];
        }
    }

    public function onLogin(PlayerLoginEvent $event){
        $player = $event->getPlayer();
        $playerName = $player->getName();
        if (!isset($this->deviceOs[$playerName])) return;
        /** @var HiPlayer $player */
        if($player->isOnline()) {
            $deviceName = HiPlayer::DEVICE_ID_NAME[$this->deviceOs[$playerName]] ?? 'Unknown';
            $player->setDevice($deviceName);
        }
        unset($this->deviceOs[$playerName]);
    }

}