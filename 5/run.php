#!/usr/bin/php
<?php
	require_once(dirname(__FILE__) . '/../common/common.php');
	$input = getInputLine();

	preg_match_all('#\[(.*?)\]#i', $input, $m);
	$buttons = $m[1];

	$screen = 0;
	function pushButton($button, $screen = 0) {
		$oldScreen = $screen;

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

		if ($screen > 9999) {
			return $oldScreen;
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

	$seenStates = [0];
	$newTests = [0];
	while (!empty($newTests)) {
		$state = array_pop($newTests);
		foreach ($buttons as $b) {
			$newState = pushButton($b, $state);

			if (!isset($seenStates[$newState])) {
				$seenStates[$newState] = true;
				$newTests[] = $newState;
			}
		}
	}

	$part2 = array_sum(array_keys($seenStates));
	echo 'Part 2: ', $part2, "\n";
