<?php

namespace HiroTeam\HiroCore\player;

use HiroTeam\HiroCore\api\HomeAPI;
use HiroTeam\HiroCore\api\PlayerAPI;
use HiroTeam\HiroCore\api\TranslateAPI;
use HiroTeam\HiroCore\api\VanishAPI;
use HiroTeam\HiroCore\Loader;
use HiroTeam\HiroCore\player\instances\home\Home;
use HiroTeam\HiroCore\player\instances\rank\Rank;
use pocketmine\block\BlockLegacyIds;
use pocketmine\entity\ExperienceManager;
use pocketmine\entity\Human;
use pocketmine\entity\HungerManager;
use pocketmine\entity\Living;
use pocketmine\event\entity\EntityDamageEvent;
use pocketmine\inventory\CallbackInventoryListener;
use pocketmine\inventory\Inventory;
use pocketmine\inventory\PlayerEnderInventory;
use pocketmine\inventory\PlayerInventory;
use pocketmine\inventory\PlayerOffHandInventory;
use pocketmine\item\Item;
use pocketmine\lang\Translatable;
use pocketmine\math\Vector3;
use pocketmine\nbt\tag\CompoundTag;
use pocketmine\nbt\tag\IntTag;
use pocketmine\permission\Permission;
use pocketmine\player\Player;
use pocketmine\Server;
use pocketmine\utils\Limits;
use pocketmine\world\Position;
use pocketmine\world\sound\Sound;

class HiPlayer extends Player implements BasePlayer {

    /**
     * @var bool
     */
    public bool $isInitialized = false;

    /** @var string */
    private string $lang = TranslateAPI::DEFAULT_LANGUAGE;

    /** @var int */
    private int $money;

    /** @var Home[] */
    private array $homes = [];

    /** @var int */
    private int $kills;

    /** @var int */
    private int $deaths;

    /** @var Rank */
    private Rank $rank;

    /** @var string|null */
    private ?string $factionName = null;

    /** @var string|null */
    private ?string $factionRank = null;

    //private array $achievements = [];

    /** @var bool */
    private bool $vanished = false;

    private int $kitCooldown = 0;

    public int $inCombatCooldown;

    /** @var int */
    private int $breakTime;

    /**
     * @var bool
     */
    private bool $isInvincible = false;

    public Position $lastDeathPosition;


    public function getName(): string{
        $username = $this->username;

        if($this->hasSpaces($username)){
            $username = str_replace(" ", "_", $username);

            $this->username = $username;
            $this->displayName = $username;
            $this->iusername = strtolower($username);

            return $username;
        }

        return $username;
    }

    public function getDisplayName(): string{
        $displayName = $this->displayName;

        if($this->hasSpaces($displayName)){
            $displayName = str_replace(" ", "_", $displayName);

            $this->username = $displayName;
            $this->displayName = $displayName;
            $this->iusername = strtolower($displayName);

            return $displayName;
        }
        return $displayName;
    }

    private function hasSpaces(string $string): bool{
        return strpos($string, ' ') !== false;
    }

    /**
     * @param int $money
     * @param bool $update
     */
    public function setMoney(int $money, bool $update = false): void {
        $this->money = $money;
        if ($update) PlayerAPI::updateMoney($this);
    }

    /**
     * @param int $amount
     */
    public function addMoney(int $amount): void {
        $this->money += $amount;
        //$this->updateMoney();
        PlayerAPI::updateMoney($this);
    }

    /**
     * @param int $amount
     */
    public function reduceMoney(int $amount): void {
        if ($this->money < $amount) $amount = $this->money;
        $this->money -= $amount;
        //$this->updateMoney();
        PlayerAPI::updateMoney($this);
    }

    /*
	private function updateMoney(){
		$richI = $this->getAchievement(AchievementIds::RICH_I);
		$richII = $this->getAchievement(AchievementIds::RICH_II);
		$richIII = $this->getAchievement(AchievementIds::RICH_III);
		$richI->setAdvance($this->money);
		$richII->setAdvance($this->money);
		$richIII->setAdvance($this->money);
		if ($richI->isObjectiveCompleted() && !$richI->isCompleted()) $richI->complete();
		if ($richII->isObjectiveCompleted() && !$richII->isCompleted()) $richII->complete();
		if ($richIII->isObjectiveCompleted() && !$richIII->isCompleted()) $richIII->complete();
	}*/

    /**
     * @return int
     */
    public function getMoney(): int {
        return $this->money;
    }

    /**
     * @param Home[] $homes
     */
    public function setHomes(array $homes): void {
        $this->homes = $homes;
    }

    /**
     * @param string $homeName
     */
    public function addHome(string $homeName): void {

        $position = $this->getPosition();
        $home = new Home($homeName, $position->x, $position->y, $position->z, $position->getWorld()->getFolderName());
        $this->homes[] = $home;
        $mysql = Loader::getInstance()->getMysql();
        $mysql->executeGeneric('player.home.add', [
            'xuid' => $this->getXuid(),
            'homeName' => $home->getName(),
            'serverName' => Loader::SERVER_NAME,
            'worldName' => $home->getWorld()->getFolderName(),
            'x' => $home->getX(),
            'y' => $home->getY(),
            'z' => $home->getZ(),
        ]);
    }

    /**
     * @param string $homeName
     */
    public function delHome(string $homeName): void {
        $home = $this->getHome($homeName);
        if (is_null($home)) return;
        unset($this->homes[array_search($home, $this->homes, true)]);
        $mysql = Loader::getInstance()->getMysql();
        $mysql->executeGeneric('player.home.del', [
            'playerName' => $this->getName(),
            'homeName' => $home->getName(),
            'serverName' => Loader::SERVER_NAME
        ]);
    }

    /**
     * @return Home[]
     */
    public function getHomes(): array {
        return $this->homes;
    }

    /**
     * @param string $name
     * @return Home|null
     */
    public function getHome(string $name): ?Home {
        foreach ($this->homes as $home) {
            if (strtolower($home->getName()) === strtolower($name)) return $home;
        }
        return null;
    }

    /**
     * @return int
     */
    public function getKills(): int {
        return $this->kills;
    }

    /**
     * @param int $kills
     */
    public function setKills(int $kills): void {
        $this->kills = $kills;
    }

    /**
     * @param int $amount
     */
    public function addKills(int $amount = 1): void {
        $this->kills += $amount;
    }

    /**
     * @return int
     */
    public function getDeaths(): int {
        return $this->deaths;
    }

    /**
     * @param int $deaths
     */
    public function setDeaths(int $deaths): void {
        $this->deaths = $deaths;
    }

    /**
     * @param int $amount
     */
    public function addDeaths(int $amount = 1): void {
        $this->deaths += $amount;
    }

    /**
     * @return Rank
     */
    public function getRank(): Rank {
        return $this->rank;
    }

    /**
     * @param Rank $rank
     */
    public function setRank(Rank $rank): void {
        $this->rank = $rank;
    }

    /**
     * @return string|null
     */
    public function getFactionName(): ?string {
        return $this->factionName;
    }

    /**
     * @param string|null $factionName
     */
    public function setFactionName(?string $factionName): void {
        $this->factionName = $factionName;
    }

    /**
     * @return bool
     */
    public function isInFaction(): bool {
        return !is_null($this->factionName);
    }

    /**
     * @return string|null
     */
    public function getFactionRank(): ?string {
        return $this->factionRank;
    }

    /**
     * @param string|null $factionRank
     */
    public function setFactionRank(?string $factionRank): void {
        $this->factionRank = $factionRank;
    }

    /*
    public function getAchievements(): array {
        return $this->achievements;
    }


    public function getAchievement(int $id): ?Achievement {
        foreach ($this->achievements as $achievement) {
            if ($achievement->getId() === $id) return $achievement;
        }

        return null;
    }


    public function getAchievementsCompleted(): array {
        $achv = [];
        foreach ($this->achievements as $achievement) {
            if ($achievement->isCompleted()) $achv[] = $achievement;
        }

        return $achv;
    }

    public function addAchievement(Achievement $achievement): void {
        $this->achievements[] = $achievement;
    }

    public function checkAchievementValited(Achievement $achievement): bool {
        if ($achievement->getAdvance() >= $achievement->getObjective()) {
            $achievement->complete();
            return true;
        }
        return false;
    }*/

    /**
     * @return bool
     */
    public function isVanished(): bool {
        return $this->vanished;
    }

    /**
     * @param bool $vanished
     * @param bool $new
     */
    public function setVanished(bool $vanished, bool $new = false): void {
        $this->vanished = $vanished;
        if ($vanished) {
            VanishAPI::vanishPlayer($this, $new);
        } else {
            VanishAPI::unvanishPlayer($this);
        }
    }

    public function setKitCooldown(int $kitCooldown, bool $fromDb = false): void {
        $this->kitCooldown = $kitCooldown;
        if (!$fromDb){
            $mysql = Loader::getInstance()->getMysql();
            $mysql->executeGeneric('player.kit.cooldown.update', [
                'xuid' => $this->getXuid(),
                'cooldown' => $kitCooldown
            ]);
        }
    }

    public function getKitCooldown(): int {
        return $this->kitCooldown;
    }

    /**
     * @param string $lang
     */
    public function setLang(string $lang): void {
        $this->lang = $lang;
    }

    /**
     * @return string
     */
    public function getLang(): string {
        return $this->lang;
    }

    /**
     * @param Sound $sound
     */
    public function sendSound(Sound $sound): void {
        $this->broadcastSound($sound, [$this]);
    }

    /**
     * @param string $key
     * @param array $params
     */
    public function sendTranslateMessage(string $key, array $params = []): void {
        $this->sendMessage($this->translate($key, $params));
    }

    public function sendTranslateTitle(string $keyTitle, string $keySubTitle, array $params = [], int $fadeIn = -1, int $stay = -1, int $fadeOut = -1): void {
        $this->sendTitle($this->translate($keyTitle, $params), $this->translate($keySubTitle, $params), $fadeIn, $stay, $fadeOut);
    }

    /**
     * @param string $key
     * @param array $params
     */
    public function sendTranslateTip(string $key, array $params = []): void {
        $this->sendTip("§r§9» §f" . $this->translate($key, $params) . " §r§9«");
    }

    /**
     * @param string $key
     * @param array $params
     * @return string
     */
    public function translate(string $key, array $params = []): string {
        return TranslateAPI::getTranslation($this->lang, $key, $params);
    }

    /**
     * @return bool
     */
    public function isOp(): bool {
        return Server::getInstance()->isOp($this->username);
    }

    /**
     * @param Permission|string $name
     * @return bool
     */
    public function hasPermission($name): bool {
        if ($this->isOp()) return true;
        return parent::hasPermission($name);
    }


    public function getInCombatCooldown(): ?int{
        return $this->inCombatCooldown ?? 0;
    }

    public function isInCombat(): bool {
        if(isset($this->inCombatCooldown)){
            if (time() <= $this->inCombatCooldown){
                return true;
            }
            unset($this->inCombatCooldown);
        }
        return false;
    }

    public function setInCombat(bool $inCombat = true): void {
        if ($inCombat){
            $this->inCombatCooldown = time() + 10;
        } else {
            unset($this->isInCombat);
        }
    }

    /**
     * @param Vector3 $pos
     * @param float|null $yaw
     * @param float|null $pitch
     * @return bool
     */
    public function teleport(Vector3 $pos, ?float $yaw = null, ?float $pitch = null): bool {
        if ($this->getWorld()->isChunkLoaded($pos->x, $pos->z)) return parent::teleport($pos, $yaw, $pitch);

        $this->getWorld()->requestChunkPopulation($pos->getFloorX() >> 4, $pos->getFloorZ() >> 4, null)->onCompletion(function () use ($pos, $yaw, $pitch) {
            return parent::teleport($pos, $yaw, $pitch);
        }, fn() => $this->sendTranslateMessage("BASIC_EXCEPTION_TELEPORT"));
        return false;
    }

    /**
     * @param Vector3 $pos
     * @param int $face
     * @return bool
     */
    public function attackBlock(Vector3 $pos, int $face): bool {
        $this->breakTime = 0;
        return parent::attackBlock($pos, $face);
    }

    /**
     * @param Vector3 $pos
     */
    public function stopBreakBlock(Vector3 $pos): void {
        $this->breakTime = 0;
        parent::stopBreakBlock($pos);
    }

    /**
     * @param Vector3 $pos
     * @param int $face
     */
    public function continueBreakBlock(Vector3 $pos, int $face): void {
        $item = $this->getInventory()->getItemInHand();
        $block = $this->getWorld()->getBlock($pos);
        if ($block->getId() === BlockLegacyIds::BEDROCK) return;

        $this->breakTime++;
        $breakTime = $block->getBreakInfo()->getBreakTime($item) * 20;
        if ($this->breakTime >= $breakTime) {
            $this->breakBlock($pos);
            $this->breakTime = 0;
        }

        parent::continueBreakBlock($pos, $face);
    }

    public function save(): void
    {
        if (!$this->isInitialized) return;
        PlayerAPI::saveOnePlayer($this);
        parent::save();
    }


    /**
     * @param bool $isInvincible
     */
    public function setInvincible(bool $isInvincible): void
    {
        $this->isInvincible = $isInvincible;
    }

    /**
     * @return bool
     */
    public function isInvincible(): bool
    {
        return $this->isInvincible;
    }

    public function attack(EntityDamageEvent $source): void
    {
        if ($this->isInvincible()){
            $source->cancel();
        }
        parent::attack($source);
    }

    /**
     * @param Item[] $items
     * @param Position|null $position
     * @return void
     */
    public function giveItems(array $items, Position $position = null){
        $inv = $this->getInventory();
        $returnItems = $inv->addItem(...$items);
        if (!$position){
            $position = $this->getPosition();
        }
        foreach ($returnItems as $item){
            $this->getWorld()->dropItem($position, $item);
        }
    }

    public function sendMessage(Translatable|string $message): void
    {
        if ($this->isOnline()) {
            parent::sendMessage($message); // TODO: Change the autogenerated stub
        }
    }

    protected function initEntity(CompoundTag $nbt): void
    {
        Living::initEntity($nbt);

        $this->hungerManager = new HungerManager($this);
        $this->xpManager = new ExperienceManager($this);

        $this->inventory = new PlayerInventory($this);
        $syncHeldItem = function (): void {
            foreach ($this->getViewers() as $viewer) {
                $viewer->getNetworkSession()->onMobMainHandItemChange($this);
            }
        };
        $this->inventory->getListeners()->add(new CallbackInventoryListener(
            function (Inventory $unused, int $slot, Item $unused2) use ($syncHeldItem): void {
                if ($slot === $this->inventory->getHeldItemIndex()) {
                    $syncHeldItem();
                }
            },
            function (Inventory $unused, array $oldItems) use ($syncHeldItem): void {
                if (array_key_exists($this->inventory->getHeldItemIndex(), $oldItems)) {
                    $syncHeldItem();
                }
            }
        ));
        $this->offHandInventory = new PlayerOffHandInventory($this);
        $this->enderInventory = new PlayerEnderInventory($this);
        $this->initHumanData($nbt);

        $this->inventory->getHeldItemIndexChangeListeners()->add(function (int $oldIndex): void {
            foreach ($this->getViewers() as $viewer) {
                $viewer->getNetworkSession()->onMobMainHandItemChange($this);
            }
        });



        $this->hungerManager->setFood((float)$nbt->getInt("foodLevel", (int)$this->hungerManager->getFood()));
        $this->hungerManager->setExhaustion($nbt->getFloat("foodExhaustionLevel", $this->hungerManager->getExhaustion()));
        $this->hungerManager->setSaturation($nbt->getFloat("foodSaturationLevel", $this->hungerManager->getSaturation()));
        $this->hungerManager->setFoodTickTimer($nbt->getInt("foodTickTimer", $this->hungerManager->getFoodTickTimer()));

        $this->xpManager->setXpAndProgressNoEvent(
            $nbt->getInt("XpLevel", 0),
            $nbt->getFloat("XpP", 0.0));
        $this->xpManager->setLifetimeTotalXp($nbt->getInt("XpTotal", 0));

        if (($xpSeedTag = $nbt->getTag("XpSeed")) instanceof IntTag) {
            $this->xpSeed = $xpSeedTag->getValue();
        } else {
            $this->xpSeed = random_int(Limits::INT32_MIN, Limits::INT32_MAX);
        }
        Player::initEntity($nbt);
        $this->initDataFromAPI();
    }

    private function initDataFromAPI()
    {
        PlayerAPI::setDefaultData($this);
        HomeAPI::setDefaultData($this);
    }
}