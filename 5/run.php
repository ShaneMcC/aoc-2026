#!/usr/bin/php
<?php
	require_once(dirname(__FILE__) . '/../common/common.php');
	$input = getInputLine();

	preg_match_all('#\[(.*?)\]#i', $input, $m);
	$buttons = $m[1];

	var_dump($buttons);
	$screen = 0;
	function pushButton($button, $screen = 0) {

		if (preg_match('/^[0-9]$/', $button)) {
			$screen = ($screen == 0 ? '' : $screen) . $button;
		} else if (preg_match('/^\*([0-9])$/', $button, $m)) {
			$screen *= $m[1];
		} else if (preg_match('/^\/([0-9])$/', $button, $m)) {
			$screen /= $m[1];
		} else if (preg_match('/^([0-9])->([0-9])$/', $button, $m)) {
			$screen = (int)str_replace($m[1], $m[2], $screen);
		} else if ($button == 'oct') {
			$screen = base_convert($screen, 10, 8);
		} else if ($button == 'bksp') {
			$screen = substr($screen, 0, -1);
		}

		return (int)$screen;
	}

	$part1 = 0;

	$finalValues = [];
	foreach ($buttons as $b1) {
		foreach ($buttons as $b2) {
			foreach ($buttons as $b3) {
				$result = pushButton($b3, pushButton($b2, pushButton($b1)));
				$finalValues[$result] = true;
			}
		}
	}
	$part1 = array_sum(array_keys($finalValues));

	echo 'Part 1: ', $part1, "\n";

	// $part2 = 0;
	// echo 'Part 2: ', $part2, "\n";
