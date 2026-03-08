<?php


namespace Staff\commands;


use pocketmine\command\CommandSender;
use Staff\Main;

class StaffList extends BaseCommand {

	public function __construct(Main $plugin) {
		parent::__construct($plugin, 'staff', 'Staff List');
	}

	public function execute(CommandSender $sender, string $commandLabel, array $args): void {
		if (isset($args[0])) $this->sendUsage($sender, $commandLabel, true);
		else   $this->sendMessage($sender, "§bStaff List :" . PHP_EOL . $this->pl->getApi()->getStaffListString());
	}

}