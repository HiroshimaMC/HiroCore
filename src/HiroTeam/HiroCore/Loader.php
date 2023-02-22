<?php

namespace HiroTeam\HiroCore;

use customiesdevs\customies\item\CustomiesItemFactory;
use HiroTeam\HiroCore\api\FactionAPI;
use HiroTeam\HiroCore\api\RankAPI;
use HiroTeam\HiroCore\api\TeleportAPI;
use HiroTeam\HiroCore\api\TranslateAPI;
use HiroTeam\HiroCore\api\WarpAPI;
use HiroTeam\HiroCore\blocks\BlockManager;
use HiroTeam\HiroCore\commands\admin\ClearCommand;
use HiroTeam\HiroCore\commands\admin\ClearLag;
use HiroTeam\HiroCore\commands\admin\DessousCommand;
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
use HiroTeam\HiroCore\commands\utils\CraftCommand;
use HiroTeam\HiroCore\commands\utils\KitCommand;
use HiroTeam\HiroCore\commands\utils\RandomTpCommand;
use HiroTeam\HiroCore\commands\warp\DelWarpCommand;
use HiroTeam\HiroCore\commands\warp\SetWarpCommand;
use HiroTeam\HiroCore\commands\warp\WarpCommand;
use HiroTeam\HiroCore\entities\EntityManager;
use HiroTeam\HiroCore\items\ItemManager;
use HiroTeam\HiroCore\libs\apibossbar\API;
use HiroTeam\HiroCore\libs\CortexPE\Commando\PacketHooker;
use HiroTeam\HiroCore\libs\fakeinventories\FakeInventoryMain;
use HiroTeam\HiroCore\libs\muqsit\invmenu\InvMenuHandler;
use HiroTeam\HiroCore\libs\muqsit\simplepackethandler\SimplePacketHandler;
use HiroTeam\HiroCore\libs\PluginLib;
use HiroTeam\HiroCore\listeners\AlertListener;
use HiroTeam\HiroCore\listeners\BlockListener;
use HiroTeam\HiroCore\listeners\items\CustomItemListener;
use HiroTeam\HiroCore\listeners\items\CustomToolsListener;
use HiroTeam\HiroCore\listeners\PlayerListener;
use HiroTeam\HiroCore\listeners\ServerListener;
use HiroTeam\HiroCore\listeners\ShieldListener;
use HiroTeam\HiroCore\player\HiPlayer;
use HiroTeam\HiroCore\tasks\server\BroadcastAdsTask;
use HiroTeam\HiroCore\tasks\server\ClearLagTask;
use HiroTeam\HiroCore\tasks\server\FactionBorderTask;
use HiroTeam\HiroCore\tile\TileManager;
use HiroTeam\HiroCore\utils\LegacySkinAdapter;
use HiroTeam\HiroCore\utils\SQL;
use pocketmine\command\Command;
use pocketmine\command\CommandSender;
use pocketmine\event\server\DataPacketReceiveEvent;
use pocketmine\item\Item;
use pocketmine\network\mcpe\convert\SkinAdapterSingleton;
use pocketmine\network\mcpe\protocol\PlayerActionPacket;
use pocketmine\network\mcpe\protocol\ScriptMessagePacket;
use pocketmine\network\mcpe\protocol\SetTitlePacket;
use pocketmine\network\mcpe\protocol\ShowCreditsPacket;
use pocketmine\network\mcpe\protocol\TextPacket;
use pocketmine\plugin\PluginBase;
use pocketmine\Server;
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
        $this->registerLib(new FakeInventoryMain());
        $this->registerLib(new API());


        @mkdir(PATH::join($this->getDataFolder(), 'databases'));
        $this->saveResource("ranks.yml", true);
        $this->saveResource("jobs.yml", true);
        $this->saveResource("endpoint.yml", true);
        $this->saveResource("box.yml", true);
        $this->saveResource("kit.yml", true);
        $this->saveResource("badwords.json", true);
        $this->saveResource("worldborder.yml", true);
        $this->saveResource("cobblebreaker.yml", true);

        TileManager::init();
        SQL::init();
        TranslateAPI::init();
        RankAPI::init();
        FactionAPI::init();
        new TeleportAPI();
        new WarpAPI();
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
        //$this->test();
    }

    private function test(){
       // CustomiesItemFactory::getInstance()->registerItem(ExempleItem::class, "customies:example_item", "Exemple Item");
    }

    public function onCommand(CommandSender $sender, Command $command, string $label, array $args): bool
    {
        /** @var HiPlayer $sender */
        $commandName = $command->getName();
        if ($commandName==='test'){

           // $item = CustomiesItemFactory::getInstance()->get("customies:example_item");
           //
           // $sender->giveItems([$item]);
        }
        return true;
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
        new BlockListener();
        new CustomToolsListener();
        new CustomItemListener();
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
            new DelWarpCommand()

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

    public function getFile(): string
    {
        return parent::getFile(); // TODO: Change the autogenerated stub
    }


}