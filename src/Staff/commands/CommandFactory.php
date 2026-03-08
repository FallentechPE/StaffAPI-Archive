<?php

namespace Staff\commands;

use Staff\Main;

final class CommandFactory {

	public const COMMAND_CLASSES = [
		AddStaff::class,
		RemoveStaff::class,
		StaffRanks::class,
		StaffList::class,
		AddRank::class,
		RemoveRank::class,
		EditColor::class,
		StaffRankSearch::class,
		RankLogs::class,
	];

	private Main $plugin;

	public function __construct(Main $plugin) {
		$this->plugin = $plugin;
	}

	public function init(): void {
		$commands = [];
		foreach (self::COMMAND_CLASSES as $commandClass) {
			$commands[] = new $commandClass($this->plugin);
		}
		$this->plugin->getServer()->getCommandMap()->registerAll('StaffRanks', $commands);
		$this->plugin->getServer()->getLogger()->info("§f=> §eRegistered §d" . count($commands) . " §ecommands! §f<=");
	}

}