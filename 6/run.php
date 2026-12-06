#!/usr/bin/php
<?php
	require_once(dirname(__FILE__) . '/../common/common.php');
	$input = getInputLines();

	$lights = [];
	foreach ($input as $line) {
		preg_match('#(.*)-(.*)#ADi', $line, $m);
		[$all, $light, $links] = $m;

		if (!isset($lights[$light])) { $lights[$light] = []; }

		foreach (explode(',', $links) as $link) {
			if (!isset($lights[$link])) { $lights[$link] = []; }

			$lights[$link][] = $light;
			$lights[$light][] = $link;
		}
	}

	$map = [];

	$corners = [];
	foreach ($lights as $light => $links) {
		if (count($links) == 2) {
			$corners[] = $light;
		}
	}

	// Build the grid
	$rows = sqrt(count($lights));
	$placed = [];

	debugOut('Building: ', $rows, ' square.', "\n");

	for ($y = 0; $y < $rows; $y++) {
		$previous = null;
		for ($x = 0; $x < $rows; $x++) {

			if ($x == 0 && $y == 0) {
				$previous = $corners[0];
				$map[$y][$x] = $previous;
				$placed[$previous] = true;

				debugOut("[{$x}, {$y}] is: {$previous}\n");
				continue;
			}

			// Find next light.
			if ($y == 0 || $x == 0) {
				// For the first row or first column, we just look for the first neighbour of the previous with less than 4 connections.
				// that we haven't already placed
				if ($x == 0) {
					// For the first column, count the light above us as our previous.
					$previous = $map[$y - 1][$x];
				}
				$next = NULL;

				foreach ($lights[$previous] as $possible) {
					if (!isset($placed[$possible]) && count($lights[$possible]) < 4) {
						$previous = $possible;
						break;
					}
				}
				if ($previous == null) { die('uh?'); }

				$map[$y][$x] = $previous;
				$placed[$previous] = true;
				debugOut("[{$x}, {$y}] is: {$previous}\n");
				continue;
			}

			// For everything else, there should only be 1 possible light to place.
			$above = $map[$y - 1][$x];

			debugOut("[{$x}, {$y}] connected to {$previous} and {$above}");
			$previous = array_values(array_diff(array_intersect($lights[$above], $lights[$previous]), array_keys($placed)))[0];
			debugOut(" is: {$previous}\n");

			$map[$y][$x] = $previous;
			$placed[$previous] = true;
		}
	}

	$mid = (int)($rows / 2);
	$part1 = $map[$mid][$mid];
	echo 'Part 1: ', $part1, "\n";

	// $part2 = 0;
	// echo 'Part 2: ', $part2, "\n";
