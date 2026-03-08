<?php


namespace Staff;


class Utils {

	public static function numValidate(mixed $number): ?int {
		if (!is_numeric($number) or $number < 0) {
			return null;
		} else {
			return (int)$number;
		}
	}

	public static function getSplicedArray(array $all, int $page, int $max): ?array {
		$total = count($all);
		$pages = ceil($total / $max);
		if ($pages < $page) {
			return null;
		}
		$offset = ($page - 1) * $max;
		return [$pages, array_splice($all, $offset, $max)];
	}

}