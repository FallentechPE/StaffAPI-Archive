<?php

namespace Staff\data;

use Exception;
use mysqli;
use mysqli_sql_exception;
use pocketmine\Server;
use Staff\Main;

class MySQL {

	public static mysqli $db;
	public static mixed $config;

	public function __construct(Main $plugin) {
		self::$config = $plugin->getConfig()->get("database");
		mysqli_report(MYSQLI_REPORT_ERROR | MYSQLI_REPORT_STRICT);
		self::initDb(true);
	}

	public static function error(): void {
		Server::getInstance()->getLogger()->error("§cDatabase Init Error!");
		Server::getInstance()->shutdown();
	}

	public static function initDb(bool $createTable = false): void {
		Server::getInstance()->getLogger()->info("Connecting to db...");
		self::$db = new mysqli(self::$config['host'], self::$config['user'], self::$config['pass']);
		if (self::$db->connect_errno) {
			self::error();
			return;
		}
		try {
			self::$db->select_db(self::$config['dbname']);
		} catch (mysqli_sql_exception) {
			if (self::$db->query("CREATE DATABASE " . self::$config['dbname']) === false) {
				self::error();
				return;
			}
			self::$db->select_db(self::$config['dbname']);
		}
		if ($createTable) self::init();
	}

	public static function ping(): void {
		if (self::$db instanceof mysqli) {
			try {
				if (self::$db->ping() === false) {
					self::initDb();
				}
			} catch (Exception) {
				self::initDb();
			}
		}
	}

	public static function close(): void {
		if (self::$db instanceof mysqli) self::$db->close();
	}

	public static function init(): void {
		$queries = [
			"CREATE TABLE IF NOT EXISTS staff(
                player VARCHAR(100) NOT NULL,
                rank VARCHAR(100) NOT NULL,
                PRIMARY KEY(player)
            );",
			"CREATE TABLE IF NOT EXISTS staff_rank(
                rank VARCHAR(100) NOT NULL,
                tier INT(11) UNSIGNED NOT NULL DEFAULT 0,
                color VARCHAR(150) NOT NULL,
                unicode VARCHAR(150) DEFAULT NULL,
                stamp VARCHAR(50) NOT NULL,
                PRIMARY KEY(rank)
            );",
			"CREATE TABLE IF NOT EXISTS logs(
                id INT(11) UNSIGNED NOT NULL AUTO_INCREMENT,
                player VARCHAR(100) NOT NULL,
                rank VARCHAR(100) NOT NULL,
                logtype VARCHAR(100) NOT NULL,
                stamp VARCHAR(50) NOT NULL,
                PRIMARY KEY(id)
            );",
		];
		foreach ($queries as $sql) self::tableQuery($sql);
	}

	public static function tableQuery(string $sql): void {
		if (self::$db->query($sql) === false) {
			Server::getInstance()->getLogger()->error("Error creating table: " . self::$db->error);
		}
	}

}