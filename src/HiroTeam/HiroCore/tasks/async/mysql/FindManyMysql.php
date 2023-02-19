<?php

namespace HiroTeam\HiroCore\tasks\async\mysql;

use Closure;
use HiroTeam\HiroCore\utils\SQL;
use pocketmine\scheduler\AsyncTask;
use pocketmine\Server;

class FindManyMysql extends AsyncTask {

    /** @var string */
    private string $query;

    /** @var Closure */
    private Closure $callback;

    /**
     * @param string $query
     * @param Closure $callback
     */
    public function __construct(string $query, Closure $callback) {
        $this->query = $query;
        $this->callback = $callback;
        Server::getInstance()->getAsyncPool()->submitTask($this);
    }

    public function onRun(): void {
        $db = SQL::getMysqli();

        $res = $db->query($this->query);
        if ($res) {
            $rows = [];
            while ($resArr = $res->fetch_array()) {
                $rows[] = $resArr;
            }
            $this->setResult($rows);
        } else {
            $this->setResult(null);
        }

        $db->close();
    }

    public function onCompletion(): void {
        $cb = $this->callback;
        $cb($this->getResult());
    }
}