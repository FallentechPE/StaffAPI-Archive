<?php


namespace Staff\data;


use mysqli;
use mysqli_result;

class Staff {

	public static function getAll(?mysqli $db = null): ?array {
		if ($db === null) {
			MySQL::ping();
			$db = MySQL::$db;
		}
		$sql = "SELECT * FROM staff;";
		if (($query = $db->query($sql)) instanceof mysqli_result) {
			return $query->fetch_all(MYSQLI_ASSOC);
		}
		return null;
	}

	public static function add(array $data): void {
		MySQL::ping();
		$stmt = MySQL::$db->prepare("REPLACE INTO staff (player, rank) VALUES (?, ?)");
		if (!$stmt) {
			echo MySQL::$db->error;
			return;
		}
		$stmt->bind_param("ss", $data["player"], $data["rank"]);
		$stmt->execute();
		$stmt->close();
	}

	public static function hasStaff(string $player): bool {
		MySQL::ping();
		$stmt = MySQL::$db->prepare("SELECT * FROM staff WHERE player=?;");
		if ($stmt === false) {
			echo MySQL::$db->error;
			return false;
		}
		$stmt->bind_param("s", $player);
		$stmt->execute();
		$res = $stmt->get_result();
		$stmt->close();
		if ($res === false) {
			return false;
		}
		return $res->num_rows !== 0;
	}

	public static function hasStaffRank(string $player, string $rank): bool {
		MySQL::ping();
		$stmt = MySQL::$db->prepare("SELECT * FROM staff WHERE player=? AND rank=?;");
		if ($stmt === false) {
			echo MySQL::$db->error;
			return false;
		}
		$stmt->bind_param("ss", $player, $rank);
		$stmt->execute();
		$res = $stmt->get_result();
		$stmt->close();
		if ($res === false) {
			return false;
		}
		return $res->num_rows !== 0;
	}

	public static function remove(string $player): void {
		MySQL::ping();
		$stmt = MySQL::$db->prepare("DELETE FROM staff WHERE player=?");
		if ($stmt === false) {
			echo MySQL::$db->error;
			return;
		}
		$stmt->bind_param("s", $player);
		$stmt->execute();
		$stmt->close();
	}

}