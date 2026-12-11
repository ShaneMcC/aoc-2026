#!/usr/bin/php
<?php
	require_once(dirname(__FILE__) . '/../common/common.php');
	$input = getInputLines();

	$entries = [];
	foreach ($input as $line) {
		preg_match('#(.*): (.*)#ADi', $line, $m);
		[$all, $key, $value] = $m;
		$entries[$key] = $value;
	}

	$password = $entries['Seed'];
	$count = 1;
	while (strlen($password) < ($entries['Password start'] + $entries['Password length'])) {
		if (isDebug()) {
			echo "Step {$count}:\n";
			echo "\tStart: {$password}\n";
		}
		$password .= strrev(substr($password, $count-1, $count));
		if (isDebug()) {
			echo "\t  End: {$password}\n";
			echo "\n";
		}

		$count++;
	}

	$part1 = substr($password, $entries['Password start']-1, $entries['Password length']);
	echo 'Part 1: ', $part1, "\n";

	// $part2 = 0;
	// echo 'Part 2: ', $part2, "\n";
