<?php

declare(strict_types=1);

namespace HiroTeam\HiroCore\libs\fakeinventories\utils;

use Exception;
use HiroTeam\HiroCore\Loader;
use pocketmine\scheduler\ClosureTask;

final class TaskUtil
{

    public static function sendDelayedTask(callable $callback, int $delay = 0): void
    {
        Loader::getInstance()->getScheduler()->scheduleDelayedTask(new ClosureTask(function () use ($callback) : void {
            try {
                $callback();
            } catch (Exception $exception) {
                Loader::getInstance()->getLogger()->error("Task Error: " . $exception);
            }
        }), $delay);
    }

    public static function sendTask(callable $callback): void
    {
        Loader::getInstance()->getScheduler()->scheduleTask(new ClosureTask(function () use ($callback) : void {
            try {
                $callback();
            } catch (Exception $exception) {
                Loader::getInstance()->getLogger()->error("Task Error: " . $exception);
            }
        }));
    }
}