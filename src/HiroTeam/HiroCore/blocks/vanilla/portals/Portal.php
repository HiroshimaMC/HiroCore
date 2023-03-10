<?php

namespace HiroTeam\HiroCore\blocks\vanilla\portals;

use pocketmine\block\BlockBreakInfo as BreakInfo;
use pocketmine\block\BlockIdentifier as BID;
use pocketmine\block\BlockLegacyIds as Ids;
use pocketmine\block\NetherPortal;

class Portal extends NetherPortal
{
    public function __construct()
    {
        parent::__construct(new BID(Ids::PORTAL, 0), "Nether Portal", BreakInfo::indestructible(0.0));
    }
}