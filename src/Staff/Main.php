<?php

namespace Staff;

use pocketmine\command\CommandSender;
use pocketmine\plugin\PluginBase;
use pocketmine\utils\Config;
use pocketmine\utils\TextFormat;
use Staff\commands\CommandFactory;
use Staff\data\MySQL;

class Main extends PluginBase {

	private static Main $object;
	public Config $config;
	private StaffAPI $api;
	public bool $chatpack = false;

	public static function getInstance(): Main {
		return self::$object;
	}

	public function onLoad(): void {
		self::$object = $this;
		$this->loadConfig();
		$this->setDatabase();
		$this->setApi();
	}

	public function onEnable(): void {
		$this->registerCommands();
		$this->checkPacks();
		$this->getLogger()->info(TextFormat::AQUA . "Staff Ranks by Infernus101 has been Enabled!");
	}

	public function onDisable(): void {
		MySQL::close();
	}

	public function checkPacks(): void {
		foreach ($this->getServer()->getResourcePackManager()->getPackIdList() as $pack) {
			$resourcePack = $this->getServer()->getResourcePackManager()->getPackById($pack);
			if ($resourcePack !== null && $resourcePack->getPackName() === "ftui") {
				$this->chatpack = true;
				return;
			}
		}
	}

	public function setDatabase(): void {
		new MySQL($this);
	}

	public function loadConfig(): void {
		$files = ["config.yml"];
		foreach ($files as $file) {
			if (!file_exists($this->getDataFolder() . $file)) {
				@mkdir($this->getDataFolder());
				file_put_contents($this->getDataFolder() . $file, $this->getResource($file));
			}
		}
		$this->config = new Config($this->getDataFolder() . "config.yml", Config::YAML);
	}

	public function getApi(): StaffAPI {
		return $this->api;
	}

	public function setApi(): void {
		$this->api = new StaffAPI($this);
	}

	public function registerCommands(): void {
		$cf = new CommandFactory($this);
		$cf->init();
	}

	public function sendMessage(CommandSender $sender, string $message): void {
		$sender->sendMessage(TextFormat::GREEN . TextFormat::BOLD . "[" . TextFormat::AQUA . "FT" . TextFormat::GREEN . "]> " . TextFormat::RESET . TextFormat::GOLD . $message);
	}

}