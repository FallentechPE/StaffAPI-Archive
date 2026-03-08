<?php

namespace Staff\task;

use Closure;
use mysqli;
use pmmp\thread\ThreadSafeArray;
use pocketmine\scheduler\AsyncTask;
use Staff\data\MySQL;
use Staff\data\Rank;
use Staff\data\Staff;

class ReloadTask extends AsyncTask {

	private ThreadSafeArray $config;

	public function __construct(Closure $closure) {
		$this->config = ThreadSafeArray::fromArray(MySQL::$config);
		$this->storeLocal("1", $closure);
	}

	public function onRun(): void {
		$db = new mysqli($this->config['host'], $this->config['user'], $this->config['pass'], $this->config['dbname']);

		$rdata = Rank::getAll($db);
		$sdata = Staff::getAll($db);
		if ($db->errno !== 0) {
			$this->setResult(["error" => $db->error]);
		} else {
			$this->setResult(["success" => [$rdata, $sdata]]);
		}

		$db->close();
	}

	public function onCompletion(): void {
		if (($closure = $this->fetchLocal("1")) === null) return;
		$closure($this->getResult());
	}

}