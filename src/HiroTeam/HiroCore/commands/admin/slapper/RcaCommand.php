<?php
/**
 * ██╗░░██╗██╗██████╗░░█████╗░████████╗███████╗░█████╗░███╗░░░███╗
 * ██║░░██║██║██╔══██╗██╔══██╗╚══██╔══╝██╔════╝██╔══██╗████╗░████║
 * ███████║██║██████╔╝██║░░██║░░░██║░░░█████╗░░███████║██╔████╔██║
 * ██╔══██║██║██╔══██╗██║░░██║░░░██║░░░██╔══╝░░██╔══██║██║╚██╔╝██║
 * ██║░░██║██║██║░░██║╚█████╔╝░░░██║░░░███████╗██║░░██║██║░╚═╝░██║
 * ╚═╝░░╚═╝╚═╝╚═╝░░╚═╝░╚════╝░░░░╚═╝░░░╚══════╝╚═╝░░╚═╝╚═╝░░░░░╚═╝
 * CommandExecutorGUI-HiroTeam By WillyDuGang
 *
 * GitHub: https://github.com/HiroshimaTeam
 */

namespace HiroTeam\HiroCore\commands\admin\slapper;


use HiroTeam\HiroCore\api\TranslateAPI;
use HiroTeam\HiroCore\libs\CortexPE\Commando\args\TargetArgument;
use HiroTeam\HiroCore\libs\CortexPE\Commando\args\TextArgument;
use HiroTeam\HiroCore\libs\CortexPE\Commando\BaseCommand;
use HiroTeam\HiroCore\player\BasePlayer;
use pocketmine\command\CommandSender;
use pocketmine\Server;

class RcaCommand extends BaseCommand
{
    public function __construct()
    {
        parent::__construct('rca', 'COMMAND_DESCRIPTION_RCA');
        $this->setPermission('admin');
    }

    protected function prepare(): void
    {
        $this->registerArgument(0, new TargetArgument("player"));
        $this->registerArgument(1, new TextArgument("command"));
    }

    public function onRun(CommandSender $sender, string $aliasUsed, array $args): void
    {
        $target = Server::getInstance()->getPlayerByPrefix($args['player']);
        if (!$target instanceof BasePlayer) {
            TranslateAPI::sendTranslatedMessage($sender, "BASIC_EXCEPTION_PLAYER_NOT_CONNECTED", ["player" => $args["player"]]);
            return;
        }
        $server = $target->getServer();
        $server->dispatchCommand($target, $args['command']);
    }

    protected function sendUsage(): void {
        TranslateAPI::sendTranslatedMessage($this->currentSender, "COMMAND_USAGE_RCA");
    }
}