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

	$newProgram = [];
	$available = array_count_values($program);

	foreach (['r', 'v', 'b', 'g', 'y', 'o'] as $o) {
		$newProgram = array_merge($newProgram, array_fill(0, $available[$o] ?? 0, $o));
	}

	$part2 = calculateDistance($newProgram);
	echo 'Part 2: ', $part2, "\n";
