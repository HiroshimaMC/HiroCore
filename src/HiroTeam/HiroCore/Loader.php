<?php

namespace HiroTeam\HiroCore;

use pocketmine\network\mcpe\convert\SkinAdapterSingleton;
use pocketmine\plugin\PluginBase;
use pocketmine\plugin\PluginDescription;
use pocketmine\plugin\PluginLoader;
use pocketmine\plugin\ResourceProvider;
use pocketmine\Server;
use HiroTeam\HiroCore\api\FactionAPI;
use HiroTeam\HiroCore\api\RankAPI;
use HiroTeam\HiroCore\api\TranslateAPI;
use HiroTeam\HiroCore\blocks\BlockManager;
use HiroTeam\HiroCore\commands\admin\ClearLag;
use HiroTeam\HiroCore\commands\admin\rank\RanksCommand;
use HiroTeam\HiroCore\commands\admin\rank\SetRankCommand;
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
use HiroTeam\HiroCore\commands\utils\CraftCommand;
use HiroTeam\HiroCore\commands\utils\KitCommand;
use HiroTeam\HiroCore\commands\utils\RandomTpCommand;
use HiroTeam\HiroCore\commands\utils\Test2Command;
use HiroTeam\HiroCore\commands\utils\TestCommand;
use HiroTeam\HiroCore\entities\EntityManager;
use HiroTeam\HiroCore\items\ItemManager;
use HiroTeam\HiroCore\libs\CortexPE\Commando\PacketHooker;
use HiroTeam\HiroCore\libs\muqsit\invmenu\InvMenuHandler;
use HiroTeam\HiroCore\libs\muqsit\simplepackethandler\SimplePacketHandler;
use HiroTeam\HiroCore\libs\PluginLib;
use HiroTeam\HiroCore\listeners\AlertListener;
use HiroTeam\HiroCore\listeners\PlayerListener;
use HiroTeam\HiroCore\listeners\ServerListener;
use HiroTeam\HiroCore\listeners\ShieldListener;
use HiroTeam\HiroCore\tasks\server\BroadcastAdsTask;
use HiroTeam\HiroCore\tasks\server\ClearLagTask;
use HiroTeam\HiroCore\tasks\server\FactionBorderTask;
use HiroTeam\HiroCore\tile\TileManager;
use HiroTeam\HiroCore\utils\LegacySkinAdapter;
use HiroTeam\HiroCore\utils\SQL;
use Webmozart\PathUtil\Path;

class Loader extends PluginBase
{
    private static Loader $instance;

    /** @var PluginLib[] */
    private array $libs = [];

    /**
     * @return Loader
     */
    public static function getInstance(): Loader
    {
        return self::$instance;
    }


    protected function onLoad(): void
    {
        self::$instance = $this;
        $this->registerLib(new PacketHooker());
        $this->registerLib(new SimplePacketHandler());
        $this->registerLib(new InvMenuHandler());

        @mkdir(PATH::join($this->getDataFolder(), 'databases'));
        $this->saveResource("ranks.yml", true);
        $this->saveResource("jobs.yml", true);
        $this->saveResource("endpoint.yml", true);
        $this->saveResource("box.yml", true);
        $this->saveResource("kit.yml", true);
        $this->saveResource("badwords.json", true);

        TileManager::init();
        SQL::init();
        TranslateAPI::init();
        RankAPI::init();
        FactionAPI::init();
    }

    protected function onEnable(): void
    {
        BlockManager::init();
        ItemManager::init();
        SkinAdapterSingleton::set(new LegacySkinAdapter());
        EntityManager::init();

        $this->loadLibs();
        $this->loadListeners();
        $this->unloadCommands();
        $this->loadCommands();
        $this->loadTasks();
    }

    protected function onDisable(): void
    {
    }

    /**
     * @param PluginLib $lib
     */
    private function registerLib(PluginLib $lib): void
    {
        $this->libs[] = $lib;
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
    }

    private function loadCommands(): void
    {
        $this->getServer()->getCommandMap()->registerAll('HiroCore', [
            new FactionCommand(),

            // ADMIN
            new RanksCommand(),
            new SetRankCommand(),
            new ClearLag(),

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
            new RandomTpCommand(),
            new KitCommand(),

            // DEFAULTS
            new ListCommand(),
            new GameModeCommand(),
            new GiveCommand(),
            new SayCommand(),

            // TEST
           // new TestCommand(),
           // new Test2Command()
        ]);
    }

    private function unloadCommands(): void
    {
        $commands = ["give", "list", "ban", "ban-ip", "banlist", "checkperm", "clear", "defaultgamemode", "difficulty", "dumpmemory", "effect", "extractplugin", "gamemode", "gc", "genplugin", "kick", "kill", "listperms", "makeplugin", "me", "pardon", "pardon-ip", "particle", "plugins", "save-all", "save-off", "save-on", "say", "seed", "spawnpoint", "tell", "timings", "version", "list", "title"];

        $map = Server::getInstance()->getCommandMap();

        foreach ($commands as $cmd) {
            $command = $map->getCommand($cmd);
            if ($command !== null) {
                $command->setLabel("old_" . $cmd);
                $map->unregister($command);
            }
        }
    }

    private function loadTasks(): void
    {
        new BroadcastAdsTask();
        new FactionBorderTask();
        new ClearLagTask();
    }
}