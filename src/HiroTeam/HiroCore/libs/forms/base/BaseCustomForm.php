<?php

namespace HiroTeam\HiroCore\libs\forms\base;


use HiroTeam\HiroCore\libs\forms\CustomForm;
use HiroTeam\HiroCore\player\HiPlayer;

abstract class BaseCustomForm extends CustomForm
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

    abstract protected function makeUI(CustomForm $form, HiPlayer $player): void;

    private function makeHandler(): ?callable
    {
        return function (HiPlayer $player, ?array $data = null): void {
            if (!empty($data)) {
                $this->handler($player, $data);
            }
        };
    }

    abstract protected function handler(HiPlayer $player, array $data): void;
}