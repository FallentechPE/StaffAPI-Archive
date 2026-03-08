<?php


namespace Staff\commands;


use pocketmine\command\CommandSender;
use Staff\data\Log;
use Staff\Main;
use Staff\Utils;

class RankLogs extends BaseCommand {

	public function __construct(Main $plugin) {
		parent::__construct($plugin, 'ranklogs', "Staff Rank logs");
	}

	public function execute(CommandSender $sender, string $commandLabel, array $args): void {
		if (!$this->checkPerms($sender)) return;

		$all = Log::getAll();

		if (empty($args)) {
			Log::sendPage($sender, $all, 1);
			return;
		}

		$filters = "§eFilters: §f-page, -player, -rank, -type, -order";
		$flag = false;

		$pagekey = array_search("-page", $args);
		$page = 1;
		if ($pagekey !== false) {
			$flag = true;
			if (!isset($args[(int)$pagekey + 1])) {
				$this->sendMessage($sender, "§6Usage: /$commandLabel -page <id>\n$filters");
				return;
			}
			if (($page = Utils::numValidate($args[(int)$pagekey + 1])) === null) {
				$this->sendErrorMessage($sender, "Page number specified is invalid.");
				return;
			}
		}

		$playerkey = array_search("-player", $args);
		if ($playerkey !== false) {
			$flag = true;
			if (!isset($args[(int)$playerkey + 1])) {
				$this->sendMessage($sender, "§6Usage: /$commandLabel -player <username>\n$filters");
				return;
			}
			$playername = $args[(int)$playerkey + 1];
			self::filter($all, "player", $playername);
		}

		$rankkey = array_search("-rank", $args);
		if ($rankkey !== false) {
			$flag = true;
			if (!isset($args[(int)$rankkey + 1])) {
				$this->sendMessage($sender, "§6Usage: /$commandLabel -rank <username>\n§aRanks: §f" . implode(", ", Log::getUniqueValues("rank")));
				return;
			}
			$rank = $args[(int)$rankkey + 1];
			self::filter($all, "rank", $rank);
		}

		$typekey = array_search("-type", $args);
		if ($typekey !== false) {
			$flag = true;
			if (!isset($args[(int)$typekey + 1])) {
				$this->sendMessage($sender, "§6Usage: /$commandLabel -type <username>\n§aTypes: §f" . implode(", ", Log::getUniqueValues("logtype")));
				return;
			}
			$typename = $args[(int)$typekey + 1];
			self::filter($all, "logtype", $typename);
		}

		$orderkey = array_search("-order", $args);
		if ($orderkey !== false) {
			$flag = true;
			if (!isset($args[(int)$orderkey + 1])) {
				$this->sendMessage($sender, "§6Usage: /$commandLabel -order <asc / desc>\n$filters");
				return;
			}
			$order = strtolower($args[(int)$orderkey + 1]);
			if ($order !== "asc" && $order !== "desc") {
				$this->sendMessage($sender, "§6Usage: /$commandLabel -order <asc / desc>\n$filters");
				return;
			}
			self::filter($all, "order", $order);
		}

		if (!$flag) {
			$this->sendMessage($sender, "§6Usage: /$commandLabel <filters>\n$filters");
			return;
		}

		Log::sendPage($sender, $all, $page);

	}

	public static function filter(array &$array, string $key, string $value): void {
		$value = strtolower($value);
		if ($key == "order") {
			if ($value == "asc") ksort($array);
			else krsort($array);
			return;
		}
		foreach ($array as $id => $data) {
			if (strtolower($data[$key]) !== $value) unset($array[$id]);
		}
	}

}