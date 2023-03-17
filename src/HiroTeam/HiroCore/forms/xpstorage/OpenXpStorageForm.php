<?php

namespace HiroTeam\HiroCore\forms\xpstorage;

use HiroTeam\HiroCore\blocks\custom\XpStorage;
use HiroTeam\HiroCore\libs\forms\base\BaseSimpleForm;
use HiroTeam\HiroCore\libs\forms\SimpleForm;
use HiroTeam\HiroCore\player\HiPlayer;
use HiroTeam\HiroCore\tile\custom\XpStorageTile;

class OpenXpStorageForm extends BaseSimpleForm
{
    private XpStorageTile $tile;

    public function __construct(HiPlayer $player, XpStorageTile $tile)
    {
        $this->tile = $tile;
        parent::__construct($player);
    }

    protected function makeUI(SimpleForm $form, HiPlayer $player): void
    {
        $this->setTitle($player->translate('XP_STORAGE_UI_TITLE'));
        $this->setContent($player->translate('XP_STORAGE_UI_TEXT', ['amount' => $this->tile->getXp(), 'max_amount' => XpStorage::MAX_XP]));
        $this->addButton($player->translate('OPEN_XP_STORAGE_UI_ADD_XP_BUTTON'));
        $this->addButton($player->translate('OPEN_XP_STORAGE_UI_RECOVER_XP_BUTTON'));
    }

    protected function handler(HiPlayer $player, $data): void
    {
        switch ($data){
            case 0:
                new AddXpForm($player, $this->tile);
                break;
            case 1:
                new RecoverXpForm($player, $this->tile);
                break;
        }
    }
}