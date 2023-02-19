<?php



namespace HiroTeam\HiroCore\libs\muqsit\invmenu\type\graphic\network;

use HiroTeam\HiroCore\libs\muqsit\invmenu\session\InvMenuInfo;
use HiroTeam\HiroCore\libs\muqsit\invmenu\session\PlayerSession;
use pocketmine\network\mcpe\protocol\ContainerOpenPacket;

interface InvMenuGraphicNetworkTranslator {

	public function translate(PlayerSession $session, InvMenuInfo $current, ContainerOpenPacket $packet): void;
}