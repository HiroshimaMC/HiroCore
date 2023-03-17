<?php

namespace HiroTeam\HiroCore;

use HiroTeam\HiroCore\api\ChestRefillApi;
use HiroTeam\HiroCore\api\FactionAPI;
use HiroTeam\HiroCore\api\RankAPI;
use HiroTeam\HiroCore\api\TeleportAPI;
use HiroTeam\HiroCore\api\TemporaryBlockAPI;
use HiroTeam\HiroCore\api\TranslateAPI;
use HiroTeam\HiroCore\api\WarpAPI;
use HiroTeam\HiroCore\blocks\BlockManager;
use HiroTeam\HiroCore\commands\admin\AdminAxeCommand;
use HiroTeam\HiroCore\commands\admin\chestrefill\DelChestRefillCommand;
use HiroTeam\HiroCore\commands\admin\chestrefill\SetChestRefillCommand;
use HiroTeam\HiroCore\commands\admin\ClearCommand;
use HiroTeam\HiroCore\commands\admin\ClearLag;
use HiroTeam\HiroCore\commands\admin\DessousCommand;
use HiroTeam\HiroCore\commands\admin\EnchantCommand;
use HiroTeam\HiroCore\commands\admin\FloatingTextCommand;
use HiroTeam\HiroCore\commands\admin\rank\RanksCommand;
use HiroTeam\HiroCore\commands\admin\rank\SetRankCommand;
use HiroTeam\HiroCore\commands\admin\slapper\RcaCommand;
use HiroTeam\HiroCore\commands\admin\slapper\SlapperCommand;
use HiroTeam\HiroCore\commands\basic\BackCommand;
use HiroTeam\HiroCore\commands\basic\FeedCommand;
use HiroTeam\HiroCore\commands\basic\FlyCommand;
use HiroTeam\HiroCore\commands\basic\FurnaceAllCommand;
use HiroTeam\HiroCore\commands\basic\FurnaceCommand;
use HiroTeam\HiroCore\commands\basic\HealCommand;
use HiroTeam\HiroCore\commands\defaults\GameModeCommand;
use HiroTeam\HiroCore\commands\defaults\GiveCommand;
use HiroTeam\HiroCore\commands\defaults\ListCommand;
use HiroTeam\HiroCore\commands\defaults\SayCommand;
use HiroTeam\HiroCore\commands\faction\FactionCommand;
use HiroTeam\HiroCore\commands\home\DelHomeCommand;
use HiroTeam\HiroCore\commands\home\HomeCommand;
use HiroTeam\HiroCore\commands\home\SetHomeCommand;
use HiroTeam\HiroCore\commands\home\StaffHomeCommand;
use HiroTeam\HiroCore\commands\moderation\VanishCommand;
use HiroTeam\HiroCore\commands\money\GiveMoneyCommand;
use HiroTeam\HiroCore\commands\money\MoneyCommand;
use HiroTeam\HiroCore\commands\money\PayCommand;
use HiroTeam\HiroCore\commands\money\RemoveMoneyCommand;
use HiroTeam\HiroCore\commands\teleport\TpacceptCommand;
use HiroTeam\HiroCore\commands\teleport\TpaCommand;
use HiroTeam\HiroCore\commands\teleport\TpaHereCommand;
use HiroTeam\HiroCore\commands\teleport\TpBackCommand;
use HiroTeam\HiroCore\commands\trade\AcceptTradeCommand;
use HiroTeam\HiroCore\commands\trade\TradeCommand;
use HiroTeam\HiroCore\commands\utils\CraftCommand;
use HiroTeam\HiroCore\commands\utils\EcCommand;
use HiroTeam\HiroCore\commands\utils\KitCommand;
use HiroTeam\HiroCore\commands\utils\RandomTpCommand;
use HiroTeam\HiroCore\commands\utils\TestCommand;
use HiroTeam\HiroCore\commands\warp\DelWarpCommand;
use HiroTeam\HiroCore\commands\warp\SetWarpCommand;
use HiroTeam\HiroCore\commands\warp\WarpCommand;
use HiroTeam\HiroCore\crafting\CustomFurnaceType;
use HiroTeam\HiroCore\enchantment\CustomEnchantments;
use HiroTeam\HiroCore\entities\EntityManager;
use HiroTeam\HiroCore\items\ItemManager;
use HiroTeam\HiroCore\libs\apibossbar\API;
use HiroTeam\HiroCore\libs\AwaitStd\AwaitStd;
use HiroTeam\HiroCore\libs\CortexPE\Commando\PacketHooker;
use HiroTeam\HiroCore\libs\fakeinventories\FakeInventoryMain;
use HiroTeam\HiroCore\libs\libasynql\DataConnector;
use HiroTeam\HiroCore\libs\libasynql\libasynql;
use HiroTeam\HiroCore\libs\muqsit\invmenu\InvMenuHandler;
use HiroTeam\HiroCore\libs\muqsit\simplepackethandler\SimplePacketHandler;
use HiroTeam\HiroCore\libs\PluginLib;
use HiroTeam\HiroCore\listeners\AlertListener;
use HiroTeam\HiroCore\listeners\BlockListener;
use HiroTeam\HiroCore\listeners\items\CustomBlockListener;
use HiroTeam\HiroCore\listeners\items\CustomItemListener;
use HiroTeam\HiroCore\listeners\items\CustomToolsListener;
use HiroTeam\HiroCore\listeners\PlayerListener;
use HiroTeam\HiroCore\listeners\ServerListener;
use HiroTeam\HiroCore\listeners\ShieldListener;
use HiroTeam\HiroCore\player\HiPlayer;
use HiroTeam\HiroCore\tasks\server\BroadcastAdsTask;
use HiroTeam\HiroCore\tasks\server\ChestRefillTask;
use HiroTeam\HiroCore\tasks\server\ClearCacheTask;
use HiroTeam\HiroCore\tasks\server\ClearLagTask;
use HiroTeam\HiroCore\tasks\server\FactionBorderTask;
use HiroTeam\HiroCore\tasks\server\OnHourTask;
use HiroTeam\HiroCore\tasks\server\OnMinuteTask;
use HiroTeam\HiroCore\tile\TileManager;
use HiroTeam\HiroCore\utils\LegacySkinAdapter;
use pocketmine\command\Command;
use pocketmine\command\CommandSender;
use pocketmine\data\bedrock\EnchantmentIdMap;
use pocketmine\item\ItemFactory;
use pocketmine\network\mcpe\convert\SkinAdapterSingleton;
use pocketmine\plugin\PluginBase;
use pocketmine\Server;
use Webmozart\PathUtil\Path;

class Loader extends PluginBase
{
    const SERVER_NAME = 'Faction';
    private static Loader $instance;

    /** @var PluginLib[] */
    private array $libs = [];

    private DataConnector $db;

    /**
     * @throws \JsonException
     */
    public function onCommand(CommandSender $sender, Command $command, string $label, array $args): bool
    {
        /** @var HiPlayer $sender */
        $commandName = $command->getName();
        if ($commandName === 'test') {
            $item = ItemFactory::getInstance()->get($args[0]);
            $sender->giveItems([$item]);

        }
        return true;
    }

    public function getFile(): string
    {
        return parent::getFile(); // TODO: Change the autogenerated stub
    }

    /**
     * @return DataConnector
     */
    public function getMysql(): DataConnector
    {
        return $this->db;
    }

    protected function onLoad(): void
    {
        self::$instance = $this;

        $enchantmentIdMap = EnchantmentIdMap::getInstance();
        $enchantmentIdMap->register(100, CustomEnchantments::ISOTOPE_COMPRESSED());
        $enchantmentIdMap->register(101, CustomEnchantments::ADMIN_AXE());
        $enchantmentIdMap->register(102, CustomEnchantments::SHURIKEN_PERMUTATION());

        $this->registerLib(new PacketHooker());
        $this->registerLib(new SimplePacketHandler());
        $this->registerLib(new InvMenuHandler());
        $this->registerLib(new FakeInventoryMain());
        $this->registerLib(new API());
        AwaitStd::init($this);


        @mkdir(PATH::join($this->getDataFolder(), 'data'));
        $this->saveResource("ranks.yml", true);
        $this->saveResource("jobs.yml", true);
        $this->saveResource("box.yml", true);
        $this->saveResource("kit.yml", true);
        $this->saveResource("badwords.json", true);
        $this->saveResource("worldborder.yml", true);
        $this->saveResource("cobblebreaker.yml", true);
        $this->saveResource("chestRefill.yml", true);

        $this->saveResource("config.yml", true);
        $this->saveDefaultConfig();

        $this->db = libasynql::create($this, $this->getConfig()->get('database'), [
            "mysql" => "mysql.sql"
        ]);
        $this->db->executeGeneric("init.faction");
        $this->db->executeGeneric("init.faction.ally");
        $this->db->executeGeneric("init.faction.claim");
        $this->db->executeGeneric("init.faction.home");
        $this->db->executeGeneric("init.player");
        $this->db->executeGeneric("init.player.ip");
        $this->db->executeGeneric("init.player.home");
        $this->db->waitAll();
        TileManager::init();
        TranslateAPI::init();
        RankAPI::init();
        FactionAPI::init();
        new TeleportAPI();
        new WarpAPI();
        new ChestRefillApi();
        new TemporaryBlockAPI();
    }

    /**
     * @param PluginLib $lib
     */
    private function registerLib(PluginLib $lib): void
    {
        $this->libs[] = $lib;
    }

    protected function onEnable(): void
    {
        CustomFurnaceType::init();
        BlockManager::init();
        ItemManager::init();
        SkinAdapterSingleton::set(new LegacySkinAdapter());
        EntityManager::init();

        $this->loadLibs();
        $this->loadListeners();
        $this->unloadCommands();
        $this->loadCommands();
        $this->loadTasks();
        //$this->test();
    }

    private function loadLibs(): void
    {
        foreach ($this->libs as $lib) $lib->onEnable($this);
    }

    private function loadListeners(): void
    {
        new PlayerListener();
        new AlertListener();
        new ServerListener();
        new ShieldListener();
        new BlockListener();
        new CustomToolsListener();
        new CustomItemListener();
        new CustomBlockListener();
    }

    private function unloadCommands(): void
    {
        $commands = ["give", "list", "ban", "ban-ip", "banlist", "checkperm", "clear", "defaultgamemode", "difficulty", "dumpmemory", "extractplugin", "gamemode", "gc", "genplugin", "kick", "listperms", "makeplugin", "me", "pardon", "pardon-ip", "particle", "plugins", "save-all", "save-off", "save-on", "say", "seed", "spawnpoint", "tell", "timings", "version", "list", "title", 'enchant'];

        $map = Server::getInstance()->getCommandMap();

        foreach ($commands as $cmd) {
            $command = $map->getCommand($cmd);
            if ($command !== null) {
                $command->setLabel("old_" . $cmd);
                $map->unregister($command);
            }
        }
    }

    /**
     * @return Loader
     */
    public static function getInstance(): Loader
    {
        return self::$instance;
    }

    private function loadCommands(): void
    {
        $this->getServer()->getCommandMap()->registerAll('HiroCore', [
            new FactionCommand(),

            // ADMIN
            new RanksCommand(),
            new SetRankCommand(),
            new ClearLag(),
            new ClearCommand(),
            new DessousCommand(),

            // HOME
            new DelHomeCommand(),
            new HomeCommand(),
            new SetHomeCommand(),
            new StaffHomeCommand(),

            // MODERATION
            new VanishCommand(),

            // MONEY
            new GiveMoneyCommand(),
            new MoneyCommand(),
            new PayCommand(),
            new RemoveMoneyCommand(),

            // TPA

            // UTILS
            new CraftCommand(),
            new EcCommand(),
            new RandomTpCommand(),
            new KitCommand(),

            // DEFAULTS
            new ListCommand(),
            new GameModeCommand(),
            new GiveCommand(),
            new SayCommand(),

            //Tpa
            new TpaCommand(),
            new TpaHereCommand(),
            new TpacceptCommand(),
            new TpBackCommand(),

            //slapper
            new RcaCommand(),
            new SlapperCommand(),

            //basic
            new FeedCommand(),
            new FlyCommand(),
            new FurnaceCommand(),
            new FurnaceAllCommand(),
            new HealCommand(),
            new BackCommand(),
            //warp
            new SetWarpCommand(),
            new WarpCommand(),
            new DelWarpCommand(),
            //ChestRefill,
            new SetChestRefillCommand(),
            new DelChestRefillCommand(),

            new AdminAxeCommand(),
            new FloatingTextCommand(),
            new EnchantCommand(),
            new TradeCommand(),
            new AcceptTradeCommand(),

            // TEST
            new TestCommand(),
            //new Test2Command()
        ]);
    }

    private function loadTasks(): void
    {
        new BroadcastAdsTask();
        new FactionBorderTask();
        new ClearLagTask();
        new OnHourTask();
        new OnMinuteTask();
        new ChestRefillTask();
    }

    protected function onDisable(): void
    {
        TemporaryBlockAPI::getInstance()->save();
        foreach ($this->getServer()->getOnlinePlayers() as $player){
            $player->kick('Redémarrage');
        }
        $this->db->waitAll();
        $this->db->close();
    }

    private function test()
    {
        // CustomiesItemFactory::getInstance()->registerItem(ExempleItem::class, "customies:example_item", "Exemple Item");
    }


}