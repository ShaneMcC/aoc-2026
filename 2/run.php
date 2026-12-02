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
	$available = array_count_values($program);

	for ($i = 0; $i < count($program); $i++) {
		$current = $newProgram[count($newProgram) - 1] ?? 'r';
		$worstOption = '';
		$worstDistance = 0;
		foreach ($order as $o) {
			if (!isset($available[$o]) || $available[$o] <= 0) { continue; }

			$distance = calculateDistance([$o], $current);
			if ($distance > $worstDistance) {
				$worstDistance = $distance;
				$worstOption = $o;
			}
		}

		$newProgram[] = $worstOption;
		$available[$worstOption]--;
	}

	$part2 = calculateDistance($newProgram);
	echo 'Part 2: ', $part2, "\n";
