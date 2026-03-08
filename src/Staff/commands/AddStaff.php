<?php


namespace Staff\commands;


use pocketmine\command\CommandSender;
use pocketmine\player\Player;
use Staff\data\Log;
use Staff\data\Staff;
use Staff\Main;

class AddStaff extends BaseCommand {

	public function __construct(Main $plugin) {
		parent::__construct($plugin, 'addstaff', 'Add Staff', '<player> <rank>');
	}

	public function execute(CommandSender $sender, string $commandLabel, array $args): void {
		if (!$this->checkPerms($sender)) return;

		if (!isset($args[1]) or isset($args[2])) {
			$this->sendUsage($sender, $commandLabel, true);
			return;
		}

		$rank = $args[1];
		if (!$this->pl->getApi()->isARank($rank)) {
			$this->sendErrorMessage($sender, "Rank not found!\n§6Available Ranks (case-sensitive) : §f" . $this->pl->getApi()->getRankString());
			return;
		}
		$playerName = strtolower($args[0]);
		if (!Player::isValidUserName($playerName)) {
			$this->sendErrorMessage($sender, "Invalid username specified!");
			return;
		}
		if ($this->pl->getApi()->hasRank($playerName, $rank) or Staff::hasStaffRank($playerName, $rank)) {
			$this->sendErrorMessage($sender, "Player already has the $rank Rank!");
			return;
		}

		$data = ["player" => $playerName, "rank" => $rank];
		$this->pl->getApi()->addRank($data);
		Staff::add($data);
		Log::record(Log::ADD, $playerName, $rank);

		$this->sendMessage($sender, "§6Added §a$playerName §6to §b$rank §6rank successfully!");

	}

}