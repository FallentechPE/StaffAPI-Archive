<?php

namespace Staff\commands;

use pocketmine\command\Command;
use pocketmine\command\CommandSender;
use pocketmine\lang\Translatable;
use pocketmine\permission\DefaultPermissions;
use pocketmine\permission\Permission;
use pocketmine\permission\PermissionManager;
use pocketmine\player\Player;
use pocketmine\plugin\Plugin;
use pocketmine\plugin\PluginOwned;
use pocketmine\utils\TextFormat;
use Staff\Main;

abstract class BaseCommand extends Command implements PluginOwned {

	public Main $plugin, $pl;
	public mixed $consoleUsageMessage;

	public function __construct(Main $plugin, string $name, string $description = "", string $usageMessage = "", bool $consoleUsageMessage = true, array $aliases = [], string $perms = "") {
		parent::__construct($name, $description, $usageMessage, $aliases);
		$this->pl = $plugin;
		$this->plugin = $plugin;
		if ($perms === "") $perms = "core.hide";
		if (PermissionManager::getInstance()->getPermission($perms) === null) PermissionManager::getInstance()->addPermission(new Permission($perms));
		$this->setPermission($perms);
		$this->consoleUsageMessage = $consoleUsageMessage;
	}

	public function getUsage(): string {
		$usage = parent::getUsage();
		return "/" . parent::getName() . " " . ($usage instanceof Translatable ? $usage->getText() : $usage);
	}

	public function getPlugin(): ?Plugin {
		return $this->pl->getServer()->getPluginManager()->getPlugin("APIStaff");
	}

	public function getOwningPlugin(): Plugin {
		return $this->plugin;
	}

	public function sendUsage(CommandSender $sender, string $alias, bool $isConsole = false): void {
		$message = TextFormat::GOLD . "Usage: " . TextFormat::GRAY . "/$alias ";
		$usage = parent::getUsage();
		if (!$sender instanceof Player) {
			if (!$isConsole) {
				$message = TextFormat::RED . "[Error] Please run this command in-game";
			} elseif (is_string($this->consoleUsageMessage)) {
				$message .= $this->consoleUsageMessage;
			} else {
				$message .= str_replace("[player]", "<player>", $usage instanceof Translatable ? $usage->getText() : $usage);
			}
		} else {
			$message .= $usage instanceof Translatable ? $usage->getText() : $usage;
		}
		$this->sendMessage($sender, $message);
	}

	public function sendMessage(CommandSender $sender, string $message): void {
		$sender->sendMessage(TextFormat::GREEN . TextFormat::BOLD . "[" . TextFormat::AQUA . "FT" . TextFormat::GREEN . "]> " . TextFormat::RESET . TextFormat::GOLD . $message);
	}

	public function checkPerms(CommandSender $sender): bool {
		if ($sender instanceof Player) {
			if (!in_array(strtolower($sender->getName()), ["infern101", "dr derpwhiskers", "joshy3282"], true)) {
				$this->sendNoPermsMessage($sender);
				return false;
			}
		}
		if (!$sender->hasPermission(DefaultPermissions::ROOT_OPERATOR)) {
			$this->sendNoPermsMessage($sender);
			return false;
		}
		return true;
	}

	public function sendNoPermsMessage(CommandSender $sender): void {
		$this->sendErrorMessage($sender, "No permission!");
	}

	public function sendErrorMessage(CommandSender $sender, string $msg): void {
		$this->sendMessage($sender, "§4[Error]§c " . $msg);
	}

	public function testPermission(CommandSender $target, ?string $permission = null): bool {
		return true;
	}

}