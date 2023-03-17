<?php

namespace HiroTeam\HiroCore\forms\xpstorage;

use HiroTeam\HiroCore\blocks\custom\XpStorage;
use HiroTeam\HiroCore\libs\forms\base\BaseCustomForm;
use HiroTeam\HiroCore\libs\forms\CustomForm;
use HiroTeam\HiroCore\player\HiPlayer;
use HiroTeam\HiroCore\tile\custom\XpStorageTile;

class AddXpForm extends BaseCustomForm
{

    private XpStorageTile $tile;

    public function __construct(HiPlayer $player, XpStorageTile $tile)
    {
        $this->tile = $tile;
        parent::__construct($player);
    }

    protected function makeUI(CustomForm $form, HiPlayer $player): void
    {
        $this->setTitle($player->translate('XP_STORAGE_UI_TITLE'));
        $this->addLabel($player->translate('XP_STORAGE_UI_TEXT', ['amount' => $this->tile->getXp(), 'max_amount' => XpStorage::MAX_XP]));
        $this->addLabel($player->translate('ADD_XP_STORAGE_UI_TEXT'));
        $this->addSlider($player->translate('XP_STORAGE_QUANTITY_SLIDER'), 0, min($player->getXpManager()->getCurrentTotalXp(), XpStorage::MAX_XP - $this->tile->getXp()));
    }

    protected function handler(HiPlayer $player, array $data): void
    {
        $result = $this->tile->addXp($data[2]);
        switch ($result) {
            case XpStorageTile::EXCEED_QUANTITY:
                $player->sendTranslateMessage('XP_STORAGE_EXCEED_XP');
                break;
            case XpStorageTile::XP_STORAGE_IS_DESTROY:
                $player->sendTranslateMessage('XP_STORAGE_IS_DESTROY');
                break;
            case XpStorageTile::SUCCESS:
                $player->sendTranslateMessage('XP_STORAGE_SUCCESS_ADD_XP', ['amount' => $data[2]]);
                $xpManager = $player->getXpManager();
                $xpManager->subtractXp($data[2]);
                break;
        }
    }
}