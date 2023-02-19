<?php



namespace HiroTeam\HiroCore\libs\muqsit\invmenu\type\util;

use HiroTeam\HiroCore\libs\muqsit\invmenu\type\util\builder\BlockActorFixedInvMenuTypeBuilder;
use HiroTeam\HiroCore\libs\muqsit\invmenu\type\util\builder\BlockFixedInvMenuTypeBuilder;
use HiroTeam\HiroCore\libs\muqsit\invmenu\type\util\builder\DoublePairableBlockActorFixedInvMenuTypeBuilder;

final class InvMenuTypeBuilders {

	public static function BLOCK_ACTOR_FIXED(): BlockActorFixedInvMenuTypeBuilder {
		return new BlockActorFixedInvMenuTypeBuilder();
	}

	public static function BLOCK_FIXED(): BlockFixedInvMenuTypeBuilder {
		return new BlockFixedInvMenuTypeBuilder();
	}

	public static function DOUBLE_PAIRABLE_BLOCK_ACTOR_FIXED(): DoublePairableBlockActorFixedInvMenuTypeBuilder {
		return new DoublePairableBlockActorFixedInvMenuTypeBuilder();
	}
}