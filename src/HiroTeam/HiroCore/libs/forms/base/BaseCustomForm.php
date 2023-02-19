<?php

namespace HiroTeam\HiroCore\libs\forms\base;


use HiroTeam\HiroCore\libs\forms\CustomForm;
use pocketmine\player\Player;

abstract class BaseCustomForm extends CustomForm
{
    public function __construct(Player $player)
    {
        parent::__construct();
        $this->send($player);
    }

    private function send(Player $player)
    {
        $this->setTitle('Replay');
        $this->makeUI($this, $player);
        $this->setCallable($this->makeHandler());
        $this->sendToPlayer($player);
    }

    abstract protected function makeUI(CustomForm $form, Player $player): void;

    private function makeHandler(): ?callable
    {
        return function (Player $player, ?array $data = null): void {
            if (!empty($data)) {
                $this->handler($player, $data);
            }
        };
    }

    abstract protected function handler(Player $player, array $data): void;
}