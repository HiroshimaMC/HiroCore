<?php

namespace HiroTeam\HiroCore\tasks\async\mysql;

use HiroTeam\HiroCore\utils\SQL;
use pocketmine\scheduler\AsyncTask;
use pocketmine\Server;

class SubmitQueryMysql extends AsyncTask {

	/** @var string */
	private string $query;

	/**
	 * @param string $query
	 */
	public function __construct(string $query) {
		$this->query = $query;
		Server::getInstance()->getAsyncPool()->submitTask($this);
	}

	public function onRun(): void {
		$db = SQL::getMysqli();
		try {
			$db->query($this->query);
			$db->close();
		} catch (\PDOException $e) {
			throw new \PDOException($e->getMessage());
		}
	}
}