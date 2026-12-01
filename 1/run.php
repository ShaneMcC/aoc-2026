#!/usr/bin/php
<?php
	require_once(dirname(__FILE__) . '/../common/common.php');
	$input = getInputLines();

	$entries = [];
	foreach ($input as $line) {
		$entries[$line] = ($entries[$line] ?? 0) + 1;
	}

	arsort($entries);
	$keys = array_keys($entries);
	$part1 = array_product(array_slice($keys, 0, 3));

	echo 'Part 1: ', $part1, "\n";

	$part2 = $part1 = array_product(array_slice($keys, count($keys) - 3));
	echo 'Part 2: ', $part2, "\n";
