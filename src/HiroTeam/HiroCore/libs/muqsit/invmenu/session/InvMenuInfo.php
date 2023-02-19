<?php



namespace HiroTeam\HiroCore\libs\muqsit\invmenu\session;

use HiroTeam\HiroCore\libs\muqsit\invmenu\InvMenu;
use HiroTeam\HiroCore\libs\muqsit\invmenu\type\graphic\InvMenuGraphic;

final class InvMenuInfo {

	public InvMenu $menu;

	public InvMenuGraphic $graphic;

	public function __construct(InvMenu $menu, InvMenuGraphic $graphic) {
		$this->menu = $menu;
		$this->graphic = $graphic;
	}
}