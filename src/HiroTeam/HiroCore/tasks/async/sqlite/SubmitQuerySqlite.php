<?php

namespace HiroTeam\HiroCore\tasks\async\sqlite;

use HiroTeam\HiroCore\Loader;
use HiroTeam\HiroCore\utils\SQL;
use pocketmine\scheduler\AsyncTask;
use pocketmine\Server;

class SubmitQuerySqlite extends AsyncTask {

	/** @var string */
	private string $query;
    private string $path;

    /**
	 * @param string $query
	 */
	public function __construct(string $query) {
		$this->query = $query;
            $this->path = Loader::getInstance()->getDataFolder() . 'databases/database.db';
		Server::getInstance()->getAsyncPool()->submitTask($this);
	}

	public function onRun(): void {
		$db = SQL::getSQLite($this->path);
		$db->query($this->query);
		$db->close();
	}
}