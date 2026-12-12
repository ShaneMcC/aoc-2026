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

	function getShortestPath($map, $robots) {
		$locations = new SplPriorityQueue();
		$locations->setExtractFlags(SplPriorityQueue::EXTR_DATA);

		$locations->insert(['pos' => $robots, 'visited' => [], 'path' => ''], 0);

		while (!$locations->isEmpty()) {
			$test = $locations->extract();

			$allAtEnd = true;
			foreach ($test['pos'] as [$x, $y]) {
				if ($map[$y][$x] != 'S') {
					$allAtEnd = false;
					break;
				}
			}
			if ($allAtEnd) { return $test; }

			foreach (getAdjacentDirections() as [$dX, $dY, $name]) {

				$canMove = false;

				$visitKey = '';
				$newPos = [];
				foreach ($test['pos'] as $r => [$x, $y]) {
					$newX = $x + $dX;
					$newY = $y + $dY;
					$newCell = isset($map[$newY][$newX]) ? $map[$newY][$newX] : '#';
					if ($newCell == '.' || $newCell == 'S') {
						$canMove = true;
					}
					$visitKey .= "|{$newX},{$newY}";
					$newPos[$r] = [$newX, $newY];
				}

				if ($canMove && !isset($test['visited']["$visitKey"])) {
					$next = $test;
					$next['visited'][$visitKey] = true;
					$next['pos'] = $newPos;
					$next['path'] .= $name[0];

					$locations->insert($next, strlen($next['path']));
				}
			}
		}

		return FALSE;
	}

	$part1 = 1;

	foreach ($areas as $a => $map) {
		$areaCount = 0;
		foreach (findCells($map, '@') as $i => $robot) {
			$result = getShortestPath($map, [$robot]);
			$areaCount += strlen($result['path']);
		}

		$part1 *= $areaCount;
	}

	echo 'Part 1: ', $part1, "\n";

	// $part2 = 0;
	// echo 'Part 2: ', $part2, "\n";
