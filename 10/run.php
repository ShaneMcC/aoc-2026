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

	function getModifier($map, $robots) {
		static $cache;

		$mod = 0;
		$mapHash = crc32(json_encode($map));

		foreach ($robots as $r) {
			$cacheKey = "$mapHash {$r[0]},{$r[1]}";
			if (!isset($cache[$cacheKey])) {
				$result = getShortestPath($map, [$r]);
				$cache[$cacheKey] = $result['len'];
			}

			$mod = max($cache[$cacheKey], $mod);
		}

		return $mod;
	}

	function getShortestPath($map, $robots) {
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
				}

				if ($canMove && !isset($visited[$visitKey])) {
					$next = $test;
					$next['pos'] = $newPos;
					$next['path'] .= $name[0];
					$next['visitKey'] = $visitKey;
					$next['len'] = strlen($next['path']);

					$priority = 0 - $next['len'];

					if (count($robots) > 1) {
						$priority -= getModifier($map, $next['pos']);
					}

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
		$areaCount = 0;
		$allRobots = [];
		foreach (findCells($map, '@') as $i => $robot) {
			$result = getShortestPath($map, [$robot]);
			$areaCount += $result['len'];

			$allRobots[] = $robot;
			if (isDebug()) { echo "\tRobot {$i}: {$result['path']} ({$result['len']})\n"; }
		}
		$part1 *= $areaCount;

		$result = getShortestPath($map, $allRobots);
		$part2 *= $result['len'];
		if (isDebug()) { echo "\tRobot {$i}: {$result['path']} ({$result['len']})\n"; }
	}

	echo 'Part 1: ', $part1, "\n";
	echo 'Part 2: ', $part2, "\n";
