<?php


namespace Staff\commands;


use pocketmine\command\CommandSender;
use Staff\data\Rank;
use Staff\Main;

class RemoveRank extends BaseCommand {

	public function __construct(Main $plugin) {
		parent::__construct($plugin, "removerank", "Remove a rank", "<rank>", true, ["rmrank"]);
	}

	public function execute(CommandSender $sender, string $commandLabel, array $args): void {
		if (!$this->checkPerms($sender)) return;
		if (!isset($args[0]) or isset($args[1])) {
			$this->sendUsage($sender, $commandLabel, true);
			return;
		}
		$rank = $args[0];
		if (!$this->pl->getApi()->isARank($rank) or Rank::isARank($rank) === null) {
			$this->sendErrorMessage($sender, "Rank not found!");
			return;
		}

		$this->pl->getApi()->deleteStaffRank($rank);
		Rank::delete($rank);
		$this->sendMessage($sender, "§eDeleted Staff Rank - §f$rank");

	}

}