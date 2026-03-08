<?php


namespace Staff;

use ReflectionException;
use Staff\task\ReloadTask;

class StaffAPI {
	private Main $pl;
	private array $staff = [];
	public int $time = 0;
	public bool $reloading = false;
	public const TRAINEE = 2, HELPER = 4, MOD = 6, ADMIN = 10, REFRESH_TIME = 45;

	public function __construct(Main $plugin) {
		$this->pl = $plugin;
		$this->reload(true);
	}

	public function updateTime(): void {
		$this->time = time() + self::REFRESH_TIME;
	}

	public function checkUpdate(): void {
		if ($this->time <= time()) {
			$this->updateTime();
			$this->reload();
		}
	}

	public function getStaff(): array {
		return $this->staff;
	}

	public function setStaff(array $staff, array $players): void {
		$this->updateTime();
		$this->staff = [];
		foreach ($staff as $data) {
			$this->staff[$data['rank']] = ["unicode" => $data["unicode"] ?? "\u{E0A8}", 'color' => str_replace("&", "§", $data['color']), 'tier' => $data['tier'], 'players' => $this->filterPlayers($players, $data['rank'])];
		}
	}

	public function filterPlayers(array $players, string $rank): array {
		$filter = [];
		foreach ($players as $data) {
			if ($data['rank'] == $rank) $filter[] = strtolower($data['player']);
		}
		return $filter;
	}

	public function isARank(string $rank): bool {
		$this->checkUpdate();
		return isset($this->staff[$rank]);
	}

	public function getRankStaffCount(string $rank): int {
		return count($this->staff[$rank]["players"]);
	}

	public function getStaffListString(): string {
		$str = "";
		$staff = $this->staff;
		$tiers = array_column($staff, 'tier');
		array_multisort($tiers, SORT_DESC, $staff);
		foreach ($staff as $data) {
			if ($data['tier'] > 0)
				$str .= $data["color"] . " §f- §6" . implode(", ", $data["players"]) . "\n";
		}
		return $str;
	}

	public function getRankStaff(string $rank): string {
		return implode(", ", $this->staff[$rank]["players"]);
	}

	public function addStaffRank(array $data): void {
		$this->staff[$data["rank"]] = ["unicode" => $data["unicode"], "color" => $data["color"], "tier" => $data["tier"], "players" => []];
	}

	public function getSetRankColor(string $player): string {
		if (($rank = $this->getStaffRank($player)) == "") return "";
		if ($this->pl->chatpack) {
			return match (strtolower($rank)) {
				"owner", "coowner" => "§7[\u{E0A2}§r§7]",
				"manager" => "§7[\u{E0A3}§r§7]",
				"headadmin" => "§7[\u{E0A4}\u{E0A6}§r§7]",
				"senioradmin" => "§7[\u{E0A5}\u{E0A6}§r§7]",
				"admin" => "§7[\u{E0A6}§r§7]",
				"mod" => "§7[\u{E0A7}§r§7]",
				"helper" => "§7[\u{E0A9}§r§7]",
				"trainee" => "§7[\u{E0A8}§r§7]",
				"builder" => "§7[\u{E0B6}§r§7]",
				"head-builder" => "§7[\u{E0B7}\u{E0B8}§r§7]",
				"partner" => "§7[§l§k§b::\u{E0B9}::§r§7]",
				"youtuber" => "§7[\u{E0BA}§r§7]",
				default => '',
			};
		}
		if (($rank = $this->getStaffRank($player)) != "") return "§7[" . $this->staff[$rank]['color'] . "§r§7]";
		else return "";
	}

	public function getRankTier(string $rank): int {
		return (int)$this->staff[$rank]['tier'];
	}

	public function isPartner(string $player): bool {
		$rank = $this->getStaffRank($player);
		return $rank === "Youtuber" or $rank === "Partner";
	}

	public function isBuilder(string $player): bool {
		$rank = $this->getStaffRank($player);
		return $rank === "Builder" or $rank === "Head-Builder";
	}

	public function isSoftStaff(string $player): bool {
		return $this->isStaffTier($player, self::TRAINEE);
	}

	public function isStaff(string $player): bool {
		return $this->isStaffTier($player, self::HELPER);
	}

	public function isHardStaff(string $player): bool {
		return $this->isStaffTier($player, self::MOD);
	}

	public function isHarderStaff(string $player): bool {
		return $this->isStaffTier($player, self::ADMIN);
	}

	public function isStaffTier(string $player, int $tier): bool {
		$player = strtolower($player);
		if ($player == "console" or $player == "rcon" or $player == "tebex") return true;
		if (($rank = $this->getStaffRank($player)) != "") return $this->getRankTier($rank) >= $tier;
		return false;
	}

	public function editStaffRankColor(string $rank, string $color): void {
		$this->staff[$rank]['color'] = $color;
	}

	public function deleteStaffRank(string $rank): void {
		unset($this->staff[$rank]);
	}

	public function getRankString(): string {
		return implode(", ", array_keys($this->staff));
	}

	public function hasStaffRank(string $player): bool {
		$this->checkUpdate();
		$player = strtolower($player);
		foreach ($this->staff as $data) {
			if (in_array($player, $data['players'])) return true;
		}
		return false;
	}

	public function hasRank(string $player, string $rank): bool {
		$this->checkUpdate();
		$player = strtolower($player);
		foreach ($this->staff as $r => $data) {
			if (in_array($player, $data)) {
				if ($r == $rank) return true;
				else return false;
			}
		}
		return false;
	}

	public function getStaffRank(string $player): string {
		$this->checkUpdate();
		$player = strtolower($player);
		foreach ($this->staff as $rank => $data) {
			if (in_array($player, $data['players'])) return $rank;
		}
		return '';
	}

	public function removeRank(string $player): void {
		$player = strtolower($player);
		foreach ($this->staff as $rank => $data) {
			if (($key = array_search($player, $data['players'])) !== false) {
				array_splice($this->staff[$rank]['players'], $key, 1);
				return;
			}
		}
	}

	public function reload(bool $wait = false): void {
		$this->reloading = true;
		$closure = function(array $result): void {
			if (!isset($result["error"])) {
				if (isset($result["success"]) && is_array($result['success'])) {
					list($rdata, $sdata) = $result['success'];
					if ($rdata !== null && $sdata !== null) {
						$this->setStaff($rdata, $sdata);
						$this->updateTime();
					}
				}
			} else {
				$this->pl->getLogger()->error("Data loading issue. Error - " . $result["error"]);
			}
			$this->reloading = false;
		};
//        TODO fix thread safe issue!
		$this->pl->getServer()->getAsyncPool()->submitTask(new ReloadTask($closure));
		if ($wait) {
//            while ($this->reloading) {
			try {
				$this->pl->getServer()->getAsyncPool()->collectTasks();
			} catch (ReflectionException) {
			}
			usleep(1000);
//            }
		}
	}

	public function addRank(array $data): void {
		$this->removeRank($data['player']);
		$this->staff[$data['rank']]['players'][] = $data['player'];
	}

}