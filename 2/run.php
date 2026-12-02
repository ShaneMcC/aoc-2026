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

		if ($want == FALSE) { return FALSE; }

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
	$available = $program;

	$current = 'r';
	while (!empty($available)) {
		$worstIndex = -1;
		$worstDistance = 0;
		foreach ($order as $o) {
			$location = array_search($o, $available);
			if ($location === FALSE) { continue; }
			$distance = calculateDistance([$o], $current);
			if ($distance > $worstDistance) {
				$worstDistance = $distance;
				$worstIndex = $location;
			}
		}

		$newProgram[] = $available[$worstIndex];
		unset($available[$worstIndex]);
	}

	$part2 = calculateDistance($newProgram);
	echo 'Part 2: ', $part2, "\n";
