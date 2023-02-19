<?php



namespace HiroTeam\HiroCore\libs\muqsit\invmenu\type\util\builder;

use HiroTeam\HiroCore\libs\muqsit\invmenu\type\InvMenuType;

interface InvMenuTypeBuilder {

	public function build(): InvMenuType;
}