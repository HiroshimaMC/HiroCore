<?php



namespace HiroTeam\HiroCore\libs\muqsit\invmenu\session\network\handler;

use Closure;
use HiroTeam\HiroCore\libs\muqsit\invmenu\session\network\NetworkStackLatencyEntry;

interface PlayerNetworkHandler {

	public function createNetworkStackLatencyEntry(Closure $then): NetworkStackLatencyEntry;
}