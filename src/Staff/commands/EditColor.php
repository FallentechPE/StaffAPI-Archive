<?php


namespace Staff\commands;


use pocketmine\command\CommandSender;
use Staff\data\Rank;
use Staff\Main;

class EditColor extends BaseCommand {

	public function __construct(Main $plugin) {
		parent::__construct($plugin, "editcolor", "Edit Staff Color", '<rank> <color>');
	}

	public function execute(CommandSender $sender, string $commandLabel, array $args): void {
		if (!$this->checkPerms($sender)) return;
		if (!isset($args[1]) or isset($args[2])) {
			$this->sendUsage($sender, $commandLabel, true);
			return;
		}
		$rank = $args[0];
		$color = $args[1];
		if (($data = Rank::isARank($rank)) === null) {
			$this->sendErrorMessage($sender, "Rank doesnt exist!");
			return;
		}
		if (str_contains($color, "§")) {
			$this->sendErrorMessage($sender, "Use & to represent color symbol.");
			return;
		}
		$data["color"] = $color;
		Rank::update($data);
		$this->pl->getApi()->editStaffRankColor($rank, $color);
		$this->sendMessage($sender, "§eEdited Staff Rank color - §f$rank => " . str_replace("&", "§", $color));
	}

}