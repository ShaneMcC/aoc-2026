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

	// Build the Map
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

	$wantedPos = [];
	$wantedLight = 2026;
	if (isTest()) {
		$wantedPos[1] = [11, 20];
		$wantedPos[2] = [10, 22];
		$wantedPos[3] = [12, 20];
		$wantedLight = 7;
	} else {
		$wantedPos[1] = [47, 30];
		$wantedPos[2] = [29, 59];
		$wantedPos[3] = [56, 35];
	}

	function shiftMap($map, $dX, $dY) {
		$newMap = [];

		foreach ($map as $y => $row) {
			foreach ($row as $x => $cell) {
				$newMap[$y + $dY][$x + $dX] = $cell;
			}
		}

		return $newMap;
	}

	function rotateMap($map, $times = 1) {
		for ($t = 0; $t < $times % 4; $t++) {
			$rotate = [];
			[$minX, $minY, $maxX, $maxY] = getBoundingBox($map);

			for ($y = $minY; $y <= $maxY; $y++) {
				for ($x = $minX; $x <= $maxX; $x++) {
					$y2 = $x;
					$x2 = $maxX - $y;

					$rotate[$y2][$x2] = $map[$y][$x];
				}
			}

			$map = $rotate;
		}

		return $map;
	}

	function flipMap($map) {
		$flip = [];

		[$minX, $minY, $maxX, $maxY] = getBoundingBox($map);
		for ($y = $minY; $y <= $maxY; $y++) {
			for ($x = $minX; $x <= $maxX; $x++) {
				$flip[$y][$x] = $map[$y][$minX + $maxX - $x];
			}
		}

		return $flip;
	}

	function getPossibleMaps($map) {
		for ($i = 0; $i < 4; $i++) {
			$r = (90 * $i);
			yield "{$r}r" => $map;
			yield "{$r}f" => flipMap($map);
			$map = rotateMap($map);
		}
	}

	function findMapLayout($map, $wantedPos) {
		// We shift the map for 1 of the lights, then check the others to
		// see if this orientation is correct, so learn the ID that we're shifting to.
		$light1ID = array_keys($wantedPos);
		$light1ID = array_shift($light1ID);

		foreach (getPossibleMaps($map) as $orientation => $newMap) {
			$actualPos = [];
			// Shift to light 1.
			$actualPos[$light1ID] = findCells($newMap, $light1ID)[0];
			$dX = ($wantedPos[$light1ID][0] - $actualPos[$light1ID][0]);
			$dY = ($wantedPos[$light1ID][1] - $actualPos[$light1ID][1]);
			$newMap = shiftMap($newMap, $dX, $dY);

			// Check the newly shifted positions
			foreach ($wantedPos as $p => $_) { $actualPos[$p] = findCells($newMap, $p)[0]; }
			if ($wantedPos == $actualPos) { return $newMap; }
		}

		die('Unable to find alignment' . "\n");
	}

 	$finalLayout = findMapLayout($map, $wantedPos);
	$part2 = implode(',', findCells($finalLayout, $wantedLight)[0]);
	echo 'Part 2: ', $part2, "\n";
