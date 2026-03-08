<?php


namespace Staff\commands;


use pocketmine\command\CommandSender;
use Staff\Main;

class StaffRankSearch extends BaseCommand {

	public function __construct(Main $plugin) {
		parent::__construct($plugin, "staffranksearch", "Staff Rank Search", "<rank>", true, ['srs']);
	}

	public function execute(CommandSender $sender, string $commandLabel, array $args): void {
		if (!isset($args[0]) or isset($args[1])) {
			$this->sendUsage($sender, $commandLabel, true);
			return;
		}
		$rank = $args[0];
		if (!$this->pl->getApi()->isARank($rank)) {
			$this->sendErrorMessage($sender, "Rank doesn't exist! §6Available Ranks (case-sensitive) : §f" . $this->pl->getApi()->getRankString());
			return;
		}
		$this->sendMessage($sender, "§a$rank §eRank staff §7[§6" . $this->pl->getApi()->getRankStaffCount($rank) . "§7]§f:\n§f- " . $this->pl->getApi()->getRankStaff($rank));
	}

}