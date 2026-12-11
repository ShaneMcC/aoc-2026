#!/usr/bin/php
<?php
	require_once(dirname(__FILE__) . '/../common/common.php');
	$board = getInputMap();

	$above = [0, -1, ['.', '|', 'F', '7']];
	$below = [0, 1, ['.', '|', 'L', 'J']];
	$left = [-1, 0, ['.', '-', 'L', 'F']];
	$right = [1, 0, ['.', '-', '7', 'J']];

	$possibleTiles = [
		'|' => [2, $above, $below], // Above, Below
		'-' => [3, $left, $right], // Left, Right
		'F' => [5, $below, $right], // Below, Right
		'7' => [7, $below, $left], // Below, Left
		'L' => [11, $above, $right], // Above, Right
		'J' => [13, $above, $left], // Above, Left
	];

	$joiners = [
		'Left'  => $left,
		'Right'  => $right,
		'Up'  => $above,
		'Down'  => $below,
	];

	function getKnownBoard($board) {
		global $possibleTiles, $joiners;

		if (isDebug()) {
			drawMap($board, true, 'Initial State');
		}

		do {
			$changes = 0;
			foreach (cells($board) as [$x, $y, $cell]) {
				if ($cell == '.') {
					// Get required adjacent tiles that this cell *must* connect to
					$requiredTiles = [];
					foreach (getAdjacentDirections(false, false) as [$dX, $dY, $dir]) {
						$aX = $x + $dX;
						$aY = $y + $dY;
						if (!isset($board[$aY][$aX]) || $board[$aY][$aX] == '#') { continue; }

						if ($board[$aY][$aX] != '.' && in_array($board[$aY][$aX], $joiners[$dir][2])) {
							$requiredTiles[] = [$aX, $aY];
						}
					}

					$validTiles = [];
					foreach ($possibleTiles as $tile => [$cost, [$dX1, $dY1, $valid1], [$dX2, $dY2, $valid2]]) {
						[$t1X, $t1Y] = [$x + $dX1, $y + $dY1];
						[$t2X, $t2Y] = [$x + $dX2, $y + $dY2];

						// each *required* tile MUST one of these 2 tiles.
						foreach ($requiredTiles as $rt) {
							if ($rt != [$t1X, $t1Y] && $rt != [$t2X, $t2Y]) {
								continue 2;
							}
						}

						// Otherwise, find a possibility for this cell.
						$tile1 = $board[$t1Y][$t1X] ?? '#';
						$tile2 = $board[$t2Y][$t2X] ?? '#';

						if (in_array($tile1, $valid1) && in_array($tile2, $valid2)) {
							$validTiles[] = $tile;
						}
					}

					// If there is exactly 1 possibility, then it must be right.
					if (count($validTiles) == 1) {
						$cell = $board[$y][$x] = $validTiles[0];
						$changes++;
					}
				}
			}

			if (isDebug()) {
				drawMap($board, true, "Made {$changes} changes.");
			}
		} while ($changes > 0);

		$cost = 0;
		foreach (cells($board) as [$x, $y, $cell]) {
			$cost += ($possibleTiles[$cell][0] ?? 0) * (1 + $y + (1000 * $x));
		}

		return [$cost, $board];
	}

	$part1 = getKnownBoard($board)[0];
	echo 'Part 1: ', $part1, "\n";

	// $part2 = 0;
	// echo 'Part 2: ', $part2, "\n";
