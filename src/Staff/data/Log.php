<?php


namespace Staff\data;


use mysqli_result;
use pocketmine\command\CommandSender;
use pocketmine\utils\TextFormat;
use Staff\Utils;

class Log {

	public const ADD = "Add";
	public const REMOVE = "Remove";

	public static function record(string $type, string $player, string $rank): void {
		MySQL::ping();
		$stamp = (string)time();
		$stmt = MySQL::$db->prepare("INSERT INTO logs (player, rank, logtype, stamp) VALUES (?, ?, ?, ?)");
		if ($stmt === false) {
			echo MySQL::$db->error;
			return;
		}
		$stmt->bind_param("ssss", $player, $rank, $type, $stamp);
		$stmt->execute();
		$stmt->close();
	}

	public static function getAll(): array {
		MySQL::ping();
		$query = MySQL::$db->query("SELECT * FROM logs;");
		if ($query === false) {
			echo MySQL::$db->error;
			return [];
		}
		return $query instanceof mysqli_result ? $query->fetch_all(MYSQLI_ASSOC) : [];
	}

	public static function getUniqueValues(string $column): array {
		MySQL::ping();
		$query = MySQL::$db->query("SELECT DISTINCT $column FROM logs;");
		if ($query === false) {
			echo MySQL::$db->error;
			return [];
		}
		return $query instanceof mysqli_result ? array_map("current", $query->fetch_all(MYSQLI_ASSOC)) : [];
	}

	public static function sendPage(CommandSender $sender, array $all, int $page): void {
		if (($spliced = Utils::getSplicedArray($all, $page, 8)) === null) {
			$sender->sendMessage("§4[Error]§e That page cannot be found.");
			return;
		}
		list($pages, $array) = $spliced;
		$str = TextFormat::DARK_GREEN . "-----------" . TextFormat::BOLD . TextFormat::AQUA . " [" . TextFormat::YELLOW . "Staff Rank Logs §7$page/$pages" . TextFormat::AQUA . "] " . TextFormat::RESET . TextFormat::DARK_GREEN . "-----------\n";
		foreach ($array as $data) {
			$str .= "§fRL#{$data['id']} §a{$data['logtype']} §2Player: §7{$data['player']} §2Rank: §7{$data['rank']} §2Date: §7" . date(DATE_RFC822, $data['stamp']) . "\n";
		}
		$sender->sendMessage($str);
	}
}