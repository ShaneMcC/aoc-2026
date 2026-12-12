#!/usr/bin/php
<?php
	require_once(dirname(__FILE__) . '/../common/common.php');
	$input = getInputLineGroups();

	$areas = [];
	foreach ($input as $i) {
		$map = [];
		foreach ($i as $row) { $map[] = str_split($row); }
		$areas[] = $map;
	}

	function printableMap($map) {
		$printableMap = [];
		foreach (cells($map) as [$x, $y, $cell]) {
			if ($cell == '.') { $printableMap[$y][$x] = ' '; }
			else if ($cell == '#') { $printableMap[$y][$x] = '█'; }
			else { $printableMap[$y][$x] = $cell; }
		}
		return $printableMap;
	}

	$costs = [];

	foreach ($areas as $a => $map) {
		$costs[$a] = [];

		$allEnds = findCells($map, 'S');

		foreach ($allEnds as $end) {

			$locations = new SplPriorityQueue();
			$locations->setExtractFlags(SplPriorityQueue::EXTR_BOTH);
			$locations->insert($end, 0);
			while (!$locations->isEmpty()) {
				$test = $locations->extract();
				[$x, $y] = $test['data'];
				if (isset($costs[$a][$y][$x])) { continue; }

				$costs[$a][$y][$x] = abs($test['priority']);
				foreach (getAdjacentDirections() as [$dX, $dY, $name]) {
					$newX = $x + $dX;
					$newY = $y + $dY;
					$newCell = $map[$newY][$newX] ?? '#';
					if ($newCell != '#') {
						$locations->insert([$newX, $newY], 0 - ($costs[$a][$y][$x] + 1));
					}
				}
			}
		}
	}

	function getShortestPath($map, $robots, $costs) {
		$locations = new SplPriorityQueue();
		$locations->setExtractFlags(SplPriorityQueue::EXTR_DATA);

		$locations->insert(['pos' => $robots, 'visitKey' => '', 'path' => '', 'len' => 0], 0);

		$visited = [];
		while (!$locations->isEmpty()) {
			$test = $locations->extract();

			if (isset($visited[$test['visitKey']])) { continue; }
			$visited[$test['visitKey']] = true;

			$robotsAtEnd = 0;
			foreach ($test['pos'] as [$x, $y]) {
				if ($map[$y][$x] == 'S') {
					$robotsAtEnd++;
				}
			}
			if ($robotsAtEnd == count($robots)) { return $test; }

			foreach (getAdjacentDirections() as [$dX, $dY, $name]) {
				$canMove = false;

				$visitKey = '';
				$newPos = [];
				$maxCost = 0;
				foreach ($test['pos'] as $r => [$x, $y]) {
					$newX = $x + $dX;
					$newY = $y + $dY;
					$newCell = $map[$newY][$newX] ?? '#';
					if ($newCell != '#') {
						$canMove = true;
					} else {
						$newX = $x;
						$newY = $y;
					}

					$visitKey .= "|{$newX},{$newY}";
					$newPos[$r] = [$newX, $newY];
					$maxCost = max($maxCost, $costs[$newY][$newX]);
				}

				if ($canMove && !isset($visited[$visitKey])) {
					$next = $test;
					$next['pos'] = $newPos;
					$next['path'] .= $name[0];
					$next['visitKey'] = $visitKey;
					$next['len'] = strlen($next['path']);

					$priority = 0 - $next['len'] - $maxCost;

					$locations->insert($next, $priority);
				}
			}
		}

		return FALSE;
	}

	$part1 = 1;
	$part2 = 1;
	foreach ($areas as $a => $map) {
		if (isDebug()) { echo "Area {$a}:\n"; }

		$allRobots = findCells($map, '@');
		$result = getShortestPath($map, $allRobots, $costs[$a]);
		$part2 *= $result['len'];
		if (isDebug()) { echo "\tBroadcast: {$result['len']}\n"; }

		$areaCount = 0;
		foreach ($allRobots as $i => $robot) {
			[$rX, $rY] = $robot;
			$pathLen = $costs[$a][$rY][$rX];
			$areaCount += $pathLen;
			if (isDebug()) { echo "\tRobot {$i}: {$pathLen}\n"; }
		}
		$part1 *= $areaCount;
	}

	echo 'Part 1: ', $part1, "\n";
	echo 'Part 2: ', $part2, "\n";
