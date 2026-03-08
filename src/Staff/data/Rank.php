<?php


namespace Staff\data;


use mysqli;
use mysqli_result;

class Rank {

	public static function getAll(?mysqli $db = null): ?array {
		if ($db === null) {
			MySQL::ping();
			$db = MySQL::$db;
		}
		$sql = "SELECT * FROM staff_rank;";
		if (($query = $db->query($sql)) instanceof mysqli_result) {
			return $query->fetch_all(MYSQLI_ASSOC);
		}
		return null;
	}

	public static function isARank(string $rank): ?array {
		MySQL::ping();
		$stmt = MySQL::$db->prepare("SELECT * FROM staff_rank WHERE rank=?;");
		if ($stmt === false) {
			echo MySQL::$db->error;
			return null;
		}
		$stmt->bind_param("s", $rank);
		$stmt->execute();
		$res = $stmt->get_result();
		$stmt->close();
		if ($res === false || $res->num_rows === 0) {
			return null;
		}
		$result = $res->fetch_assoc();
		return $result !== false ? $result : null;
	}

	public static function update(array $data): void {
		MySQL::ping();
		$stmt = MySQL::$db->prepare("UPDATE staff_rank SET color = ? WHERE rank=?;");
		if ($stmt === false) {
			echo MySQL::$db->error;
			return;
		}
		$stmt->bind_param("ss", $data["color"], $data["rank"]);
		$stmt->execute();
		$stmt->close();
	}

	public static function delete(string $player): void {
		MySQL::ping();
		$stmt = MySQL::$db->prepare("DELETE FROM staff_rank WHERE rank=?");
		if ($stmt === false) {
			echo MySQL::$db->error;
			return;
		}
		$stmt->bind_param("s", $player);
		$stmt->execute();
		$stmt->close();
	}

	public static function add(array $data): void {
		MySQL::ping();
		$stamp = (string)time();
		$stmt = MySQL::$db->prepare("INSERT INTO staff_rank (rank, tier, color, unicode, stamp) VALUES (?, ?, ?, ?, ?)");
		if (!$stmt) {
			echo MySQL::$db->error;
			return;
		}
		$stmt->bind_param("sisss", $data["rank"], $data["tier"], $data["color"], $data["unicode"], $stamp);
		$stmt->execute();
		$stmt->close();
	}
}