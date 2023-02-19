<?php

namespace HiroTeam\HiroCore\tasks\async\sqlite;

use Closure;
use HiroTeam\HiroCore\Loader;
use HiroTeam\HiroCore\utils\SQL;
use pocketmine\scheduler\AsyncTask;
use pocketmine\Server;

class FindOneSqlite extends AsyncTask {

    /** @var string */
    private string $query;

    /** @var Closure */
    private Closure $callback;

    /** @var string */
    private string $path;

    /**
     * @param string $query
     * @param Closure $callback
     */
    public function __construct(string $query, Closure $callback) {
        $this->query = $query;
        $this->callback = $callback;
        $this->path = Loader::getInstance()->getDataFolder() . 'databases/database.db';
        Server::getInstance()->getAsyncPool()->submitTask($this);
    }

    public function onRun(): void {
        $db = SQL::getSQLite($this->path);
        $res = $db->query($this->query);
        $this->setResult(($resultArr = $res->fetchArray(SQLITE3_ASSOC)) ? $resultArr : null);
        $db->close();
    }

    public function onCompletion(): void {
        $cb = $this->callback;
        $cb($this->getResult());
    }
}