#!/usr/bin/php
<?php
	require_once(dirname(__FILE__) . '/../common/common.php');
	$input = getInputLineGroups();

	$rooms = [];

	function getPathCost($map, $starts, $ends, $layer, $all) {
		global $rooms;

		$opposites = ['Up' => 'Down', 'Down' => 'Up', 'Left' => 'Right', 'Right' => 'Left'];

		$locations = new SplPriorityQueue();
		$locations->setExtractFlags(SplPriorityQueue::EXTR_BOTH);
		foreach ($starts as $start) {
			$locations->insert($start, 0);
		}
		$costs = [];

		$exits = [];
    	foreach ($ends as [$x, $y, $dir]) { $exits["{$x},{$y}"] = $dir; }

		$foundExits = [];

		while (!$locations->isEmpty()) {
			$test = $locations->extract();
			[$x, $y, $dir] = $test['data'];
			if (isset($costs[$y][$x][$dir])) { continue; }
			$costs[$y][$x][$dir] = abs($test['priority']);

			if (isset($exits["{$x},{$y}"])) {
				if ($dir == 'exit') {
					$foundExits[$exits["{$x},{$y}"]] = $costs[$y][$x][$dir];

					if (!$all || count($foundExits) == count($exits)) { break; } else { continue; }
				}

				$cost = $costs[$y][$x][$dir];
				if ($layer > 0) {
					$myCell = $map[$y][$x] ?? '#';
					$endDir = $exits["{$x},{$y}"];
					$exitCost = $rooms[$myCell]['costs'][$layer - 1][$dir][$endDir];
					$cost = ($exitCost === FALSE) ? FALSE : $cost + $exitCost;
				}

				if ($cost != false) {
					$locations->insert([$x, $y, 'exit'], -($cost));
				}
			}

			foreach (getAdjacentDirections() as [$dX, $dY, $name]) {
				if ($name == $dir) { continue; }
				$newX = $x + $dX;
				$newY = $y + $dY;
				$newCell = $map[$newY][$newX] ?? '#';
				$myCell = $map[$y][$x] ?? '#';
				if ($newCell != '#') {
					if ($layer > 0) {
						$throughCost = $rooms[$myCell]['costs'][$layer - 1][$dir][$name];
						if ($throughCost === FALSE) { continue; }
					} else {
						$throughCost = 0;
					}
					$locations->insert([$newX, $newY, $opposites[$name]], 0 - ($costs[$y][$x][$dir] + $throughCost + 1));
				}
			}
		}

		return $foundExits;
	}

	$size = count($input[1]);
	$midPoint = (int)($size / 2);
	$positions = ['Up' => [$midPoint, 0, 'Up'],
					'Down' => [$midPoint, $size - 1, 'Down'],
					'Left' => [0, $midPoint, 'Left'],
					'Right' => [$size - 1, $midPoint, 'Right'],
					];

	for ($i = 0; $i < count($input); $i += 3) {
		preg_match('/^Room "(.*)":$/', $input[$i][0], $m);

		$roomName = $m[1];
		$recursive = [];
		foreach ($input[$i + 1] as $row) { $recursive[] = str_split($row); }
		$mundane = [];
		foreach ($input[$i + 2] as $row) { $mundane[] = str_split($row); }

		$rooms[$roomName] = ['recursive' => $recursive, 'mundane' => $mundane, 'costs' => []];
	}

	for ($layer = 0; $layer <= 8; $layer++) {
		foreach ($rooms as $roomName => $_) {
			$costMap = [];
			$map = $rooms[$roomName][$layer == 0 ? 'mundane' : 'recursive'];
			foreach ($positions as $sName => $s) {
				$possibleEnds = [];
				foreach ($positions as $eName => $e) {
					if ($sName != $eName) {
						$possibleEnds[] = $e;
					}
				}

				$results = getPathCost($map, [$s], $possibleEnds, $layer, true);
				foreach ($positions as $eName => $e) {
					$costMap[$sName][$eName] = $results[$eName] ?? FALSE;
				}
			}

			$rooms[$roomName]['costs'][$layer] = $costMap;
		}
	}

	for ($y = 0; $y < $size; $y++) {
		$starts[] = [0, $y, 'Left'];
		$ends[] = [$size - 1, $y, 'Right'];
	}

	$part1 = getPathCost($rooms['T']['recursive'], $starts, $ends, 9, false)['Right'];
	// Seems to work for me, but not technically right?
	// $part1 = getPathCost($rooms['T']['recursive'], [$positions['Left']], [$positions['Right']], 9);
	echo 'Part 1: ', $part1, "\n";
