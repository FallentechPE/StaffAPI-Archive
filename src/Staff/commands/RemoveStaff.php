<?php


namespace Staff\commands;


use pocketmine\command\CommandSender;
use pocketmine\player\Player;
use Staff\data\Log;
use Staff\data\Staff;
use Staff\Main;

class RemoveStaff extends BaseCommand {

	public function __construct(Main $plugin) {
		parent::__construct($plugin, "removestaff", 'Remove a staff', '<player>', true, ['rmstaff']);
	}

	public function execute(CommandSender $sender, string $commandLabel, array $args): void {
		if (!$this->checkPerms($sender)) return;

		if (!isset($args[0]) or isset($args[1])) {
			$this->sendUsage($sender, $commandLabel, true);
			return;
		}

		$playerName = $args[0];
		if (!Player::isValidUserName($playerName)) {
			$this->sendErrorMessage($sender, "Invalid username specified!");
			return;
		}
		if (!$this->pl->getApi()->hasStaffRank($playerName) && !Staff::hasStaff($playerName)) {
			$this->sendErrorMessage($sender, "§a$playerName §cdoesn't have a Staff Rank");
			return;
		}

		$this->pl->getApi()->removeRank($playerName);
		Staff::remove($playerName);
		Log::record(Log::REMOVE, $playerName, "");

		$this->sendMessage($sender, "§a$playerName §6removed from staff successfully!");
	}

}