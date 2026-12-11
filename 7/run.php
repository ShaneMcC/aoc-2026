#!/usr/bin/php
<?php
	require_once(dirname(__FILE__) . '/../common/common.php');
	$input = getInputLines();

	function getLocation($wantedItem) {
		global $input;
		static $cache;

		if (isset($cache[$wantedItem])) { return $cache[$wantedItem]; }

		$cache[$wantedItem] = FALSE;

		foreach ($input as $line) {
			if (preg_match('#^(.*) is .*#ADi', $line, $m)) {
				if ($m[1] != $wantedItem) { continue; }
			}

			if (preg_match('#(.*) is at (.*),(.*)#ADi', $line, $m)) {
				[$_, $item, $x, $y] = $m;

				$cache[$item] = [$x, $y];
			} else if (preg_match('#(.*) is (.*),(.*) from (.*)#ADi', $line, $m)) {
				[$_, $item, $dX, $dY, $otherItem] = $m;

				[$x, $y] = getLocation($otherItem);
				$x += $dX;
				$y += $dY;

				$cache[$item] = [$x, $y];
			} else if (preg_match('#(.*) is between (.*) and (.*)#ADi', $line, $m)) {
				[$_, $item, $otherItem1, $otherItem2] = $m;

				[$x1, $y1] = getLocation($otherItem1);
				[$x2, $y2] = getLocation($otherItem2);

				$x = ($x1 + $x2) / 2;
				$y = ($y1 + $y2) / 2;

				$cache[$item] = [$x, $y];
			}
		}

		return $cache[$wantedItem];
	}

	$part1 = implode(',', getLocation('SHOVEL'));
	echo 'Part 1: ', $part1, "\n";

	// $part2 = 0;
	// echo 'Part 2: ', $part2, "\n";
