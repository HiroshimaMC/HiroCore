<?php

namespace HiroTeam\HiroCore\libs\forms\base;

use HiroTeam\HiroCore\libs\forms\SimpleForm;
use HiroTeam\HiroCore\player\HiPlayer;

abstract class BaseSimpleForm extends SimpleForm
{

    public function __construct(HiPlayer $player)
    {
        parent::__construct();
        $this->send($player);
    }

    private function send(HiPlayer $player)
    {
        $this->makeUI($this, $player);
        $this->setCallable($this->makeHandler());
        $this->sendToPlayer($player);
    }

    abstract protected function makeUI(SimpleForm $form, HiPlayer $player): void;

    private function makeHandler(): ?callable
    {
        return function (HiPlayer $player, $data = null): void {
            if ($data !== null) {
                $this->handler($player, $data);
            }
        };
    }

    abstract protected function handler(HiPlayer $player, $data): void;
}