<?php


namespace Staff\commands;


use pocketmine\command\CommandSender;
use Staff\data\Rank;
use Staff\Main;
use Staff\Utils;

class AddRank extends BaseCommand {

	public function __construct(Main $plugin) {
		parent::__construct($plugin, "addrank", "Add a rank", '<rank> <color> <tier>');
	}

	public function execute(CommandSender $sender, string $commandLabel, array $args): void {
		if (!$this->checkPerms($sender)) return;
		if (!isset($args[2]) or isset($args[3])) {
			$this->sendUsage($sender, $commandLabel, true);
			return;
		}
		$rank = $args[0];
		$color = $args[1];
		if (str_contains($color, "§")) {
			$this->sendErrorMessage($sender, "Use & to represent color symbol.");
			return;
		}
		if (($tier = Utils::numValidate($args[2])) === null) {
			$this->sendErrorMessage($sender, "Tier specified is invalid.");
			return;
		}
		if ($this->pl->getApi()->isARank($rank) or Rank::isARank($rank) !== null) {
			$this->sendErrorMessage($sender, "Rank already exists!");
			return;
		}
		$data = ["rank" => $rank, "tier" => $tier, "color" => $color, "unicode" => null];
		Rank::add($data);
		$this->pl->getApi()->addStaffRank($data);
		$this->sendMessage($sender, "§eNew Staff Rank added - §f$rank => " . str_replace("&", "§", $color) . ". §aTier §f- $tier");
	}

}