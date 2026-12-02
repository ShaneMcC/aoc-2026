#!/usr/bin/php
<?php
	require_once(dirname(__FILE__) . '/../common/common.php');
	$input = getInputLine();

	$program = str_split($input);
	$order = ['r', 'o', 'y', 'g', 'b', 'v'];
	$pos = 'r';

	function getNextPos($wanted = '') {
		global $pos, $order;
		if ($wanted == '') { return 1; }

		$current = array_search($pos, $order);
		$want = array_search($wanted, $order);

		if ($want > $current) {
			return $want - $current;
		} else {
			return $want + (count($order) - $current);
		}
	}

	$part1 = 0;

	foreach ($program as $p) {
		$next = getNextPos($p);
		$part1 += $next;
		$pos = $p;
	}


	echo 'Part 1: ', $part1, "\n";

	// $part2 = 0;
	// echo 'Part 2: ', $part2, "\n";
