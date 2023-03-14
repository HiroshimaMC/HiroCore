<?php

namespace HiroTeam\HiroCore\player\instances\scoreboard;

use HiroTeam\HiroCore\Loader;
use HiroTeam\HiroCore\player\HiPlayer;
use HiroTeam\HiroCore\utils\Format;
use pocketmine\network\mcpe\protocol\RemoveObjectivePacket;
use pocketmine\network\mcpe\protocol\SetDisplayObjectivePacket;
use pocketmine\network\mcpe\protocol\SetScorePacket;
use pocketmine\network\mcpe\protocol\types\ScorePacketEntry;
use pocketmine\scheduler\ClosureTask;

class Scoreboard
{
    public const UNCLAIM_FINDER = 'unclaim_finder';
    public const MONEY = 'money';

    private HiPlayer $player;
    private bool $onSendToPlayer = false;

    /**
     * @var ScoreboardContent[]
     */
    private array $contents = [];

    public function __construct(HiPlayer $player)
    {
        $this->player = $player;
        $this->update();
    }

    private function setScoreBoardToPlayer(): void
    {
        $this->remove();
        $pk = new SetDisplayObjectivePacket();
        $pk->displaySlot = "sidebar";
        $pk->objectiveName = $this->player->getName();
        $pk->displayName = '';
        $pk->criteriaName = "dummy";
        $pk->sortOrder = 1;
        $this->player->getNetworkSession()->sendDataPacket($pk);
    }

    public function update(): void
    {
        $this->setContent(self::MONEY, new ScoreboardContent(0, 0, Format::formatMoney($this->player->getMoney()) . ''));
        $this->sendToPlayer();
    }

    public function setContent(string $type, ScoreboardContent $content): void
    {
        $this->contents[$type] = $content;
    }

    public function sendToPlayer(): void
    {
        if ($this->onSendToPlayer) return;
        $this->onSendToPlayer = true;
        Loader::getInstance()->getScheduler()->scheduleDelayedTask(new ClosureTask(function () {
            $contents = [];
            foreach ($this->contents as $content) {
                $noLineText = [];
                if (!isset($contents[$content->column])) {
                    $contents[$content->column] = [];
                }
                if ($content->line === -1) {
                    $noLineText[] = $content->text;
                } else {
                    $contents[$content->column][$content->line] = $content->text;
                }
                $contents[$content->column] = array_merge($contents[$content->column], $noLineText);
            }
            $textPerColumn = [];
            foreach ($contents as $column => $lines) {
                $columnText = '';
                $linesLength = count($lines);
                foreach ($lines as $line => $text) {
                    if ($linesLength - 1 > $line) {
                        $columnText .= $text . "\n";
                    } else {
                        $columnText .= $text;
                    }
                }
                $textPerColumn[$column] = $columnText;
            }
            $this->setScoreBoardToPlayer();
            foreach ($textPerColumn as $column => $text) {
                $this->setLine($column, Format::alignTextRight($text));
            }
            $this->onSendToPlayer = false;
        }), 20);
    }

    private function setLine(int $column, string $text): void
    {
        $objectiveName = $this->player->getName();
        $entry = new ScorePacketEntry();
        $entry->objectiveName = $objectiveName;
        $entry->type = $entry::TYPE_FAKE_PLAYER;
        $entry->customName = $text;
        $entry->score = $column;
        $entry->scoreboardId = $column;
        $pk = new SetScorePacket();
        $pk->type = $pk::TYPE_CHANGE;
        $pk->entries[] = $entry;
        $this->player->getNetworkSession()->sendDataPacket($pk);
    }

    public function removeContent(string $type): void
    {
        unset($this->contents[$type]);
    }

    private function remove(): void {

        $objectiveName = $this->player->getName();
        $pk = new RemoveObjectivePacket();
        $pk->objectiveName = $objectiveName;
        $this->player->getNetworkSession()->sendDataPacket($pk);
    }
}