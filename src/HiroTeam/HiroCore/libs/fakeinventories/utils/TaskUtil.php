<?php

declare(strict_types=1);

namespace HiroTeam\HiroCore\libs\fakeinventories\utils;

use Exception;
use HiroTeam\HiroCore\HiroCoreMain;
use pocketmine\scheduler\ClosureTask;

final class TaskUtil
{

    public static function sendDelayedTask(callable $callback, int $delay = 0): void
    {
        HiroCoreMain::getInstance()->getScheduler()->scheduleDelayedTask(new ClosureTask(function () use ($callback) : void {
            try {
                $callback();
            } catch (Exception $exception) {
                HiroCoreMain::getInstance()->getLogger()->error("Task Error: " . $exception);
            }
        }), $delay);
    }

    public static function sendTask(callable $callback): void
    {
        HiroCoreMain::getInstance()->getScheduler()->scheduleTask(new ClosureTask(function () use ($callback) : void {
            try {
                $callback();
            } catch (Exception $exception) {
                HiroCoreMain::getInstance()->getLogger()->error("Task Error: " . $exception);
            }
        }));
    }
}