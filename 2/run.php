#!/usr/bin/php
<?php
	require_once(dirname(__FILE__) . '/../common/common.php');
	$input = getInputLine();

	$program = str_split($input);
	$order = ['r', 'o', 'y', 'g', 'b', 'v'];
	$pos = 'r';

	function getNextPos($position, $wanted) {
		global $order;

		if ($position == $wanted) { return count($order); }

		$current = array_search($position, $order);
		$want = array_search($wanted, $order);

		if ($want === FALSE) { return FALSE; }

		if ($want > $current) {
			return $want - $current;
		} else {
			return $want + (count($order) - $current);
		}
	}

	function calculateDistance($program, $start = 'r') {
		$distance = 0;
		$position = $start;
		foreach ($program as $p) {
			$next = getNextPos($position, $p);
			$distance += $next;
			$position = $p;
		}
		return $distance;
	}

	$part1 = calculateDistance($program);
	echo 'Part 1: ', $part1, "\n";
	$part2 = 0;

	$available = array_count_values($program);

	$last = 'r';
	foreach (['r', 'v', 'b', 'g', 'y', 'o'] as $o) {
		if (($available[$o] ?? 0) > 0) {
			// Move to next letter
			$distance = calculateDistance([$o], $last);
			$part2 += $distance;

			// Move to same letter a few more times.
			$part2 += ($available[$o] - 1) * count($order);
			$last = $o;
		}
	}

	echo 'Part 2: ', $part2, "\n";
