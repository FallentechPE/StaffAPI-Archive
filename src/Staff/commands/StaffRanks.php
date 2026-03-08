<?php


namespace Staff\commands;


use pocketmine\command\CommandSender;
use Staff\Main;

class StaffRanks extends BaseCommand {

	public function __construct(Main $plugin) {
		parent::__construct($plugin, 'staffranks', 'View all Staff Ranks', '', true, ['sr']);
	}

	public function execute(CommandSender $sender, string $commandLabel, array $args): void {
		if (isset($args[0])) $this->sendUsage($sender, $commandLabel, true);
		else $this->sendMessage($sender, "§6Staff Ranks : §f" . $this->pl->getApi()->getRankString());
	}

}