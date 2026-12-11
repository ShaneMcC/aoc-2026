#!/usr/bin/php
<?php
	require_once(dirname(__FILE__) . '/../common/common.php');
	$input = getInputLines();

	function getLocation($wantedItem) {
		global $input;
		static $cache;

		if (isset($cache[$wantedItem])) { return $cache[$wantedItem]; }
		$cache[$wantedItem] = [FALSE, FALSE];

		$items = [];
		$asserts = [];
		foreach ($input as $line) {
			if (preg_match('#(.*) is at (.*),(.*)#ADi', $line, $m)) {
				[$_, $item, $x, $y] = $m;

				$items[] = $item;
				$asserts[] = "(assert (= {$item}_x {$x}))";
				$asserts[] = "(assert (= {$item}_y {$y}))";
			} else if (preg_match('#(.*) is ([+-]?)(.*),([+-]?)(.*) from (.*)#ADi', $line, $m)) {
				[$_, $item, $sX, $dX, $sY, $dY, $otherItem] = $m;

				$sX ??= '+';
				$sY ??= '+';

				$items[] = $item;
				$items[] = $otherItem;
				$asserts[] = "(assert (= {$item}_x ({$sX} {$otherItem}_x {$dX})))";
				$asserts[] = "(assert (= {$item}_y ({$sY} {$otherItem}_y {$dY})))";

			} else if (preg_match('#(.*) is between (.*) and (.*)#ADi', $line, $m)) {
				[$_, $item, $otherItem1, $otherItem2] = $m;

				$items[] = $item;
				$items[] = $otherItem1;
				$items[] = $otherItem2;
				$asserts[] = "(assert (= {$item}_x (/ (+ {$otherItem1}_x {$otherItem2}_x) 2)))";
				$asserts[] = "(assert (= {$item}_y (/ (+ {$otherItem1}_y {$otherItem2}_y) 2)))";
			}
		}

		$itemsZ3 = [];
		foreach (array_unique($items) as $item) {
			$itemsZ3[] = "(declare-const {$item}_x Real)";
			$itemsZ3[] = "(declare-const {$item}_y Real)";
		}

		$ending = [];
		$ending[] = "(check-sat)";
		$ending[] = "(get-value ({$wantedItem}_x {$wantedItem}_y))";

		$z3 = implode("\n", $itemsZ3) . "\n" . implode("\n", $asserts) . "\n" . implode("\n", $ending);

		$proc = proc_open('z3 -in 2>&1', [0 => ['pipe', 'r'], 1 => ['pipe', 'w']], $pipes);
		fwrite($pipes[0], $z3);
		fclose($pipes[0]);
		$answer = stream_get_contents($pipes[1]);
		fclose($pipes[1]);
		proc_close($proc);
		preg_match("/{$wantedItem}_x ([0-9]+)/", $answer, $xM);
		preg_match("/{$wantedItem}_y ([0-9]+)/", $answer, $yM);

		$cache[$wantedItem] = [$xM[1], $yM[1]];
		return $cache[$wantedItem];
	}

	$part1 = implode(',', getLocation('SHOVEL'));
	echo 'Part 1: ', $part1, "\n";

	$part2 = implode(',', getLocation('X'));
	echo 'Part 2: ', $part2, "\n";
