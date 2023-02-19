<?php



namespace HiroTeam\HiroCore\libs\muqsit\invmenu\type\util\builder;

use HiroTeam\HiroCore\libs\muqsit\invmenu\type\BlockFixedInvMenuType;
use HiroTeam\HiroCore\libs\muqsit\invmenu\type\graphic\network\BlockInvMenuGraphicNetworkTranslator;

final class BlockFixedInvMenuTypeBuilder implements InvMenuTypeBuilder {

	use BlockInvMenuTypeBuilderTrait;
	use FixedInvMenuTypeBuilderTrait;
	use GraphicNetworkTranslatableInvMenuTypeBuilderTrait;

	public function __construct() {
		$this->addGraphicNetworkTranslator(BlockInvMenuGraphicNetworkTranslator::instance());
	}

	public function build(): BlockFixedInvMenuType {
		return new BlockFixedInvMenuType($this->getBlock(), $this->getSize(), $this->getGraphicNetworkTranslator());
	}
}