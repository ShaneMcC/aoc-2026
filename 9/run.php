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

	function printableBoard($board) {
		$printableBoard = [];
		foreach (cells($board) as [$x, $y, $cell]) {
			if ($cell == '|') { $printableBoard[$y][$x] = '│'; }
			else if ($cell == '-') { $printableBoard[$y][$x] = '─'; }
			else if ($cell == 'F') { $printableBoard[$y][$x] = '┌'; }
			else if ($cell == '7') { $printableBoard[$y][$x] = '┐'; }
			else if ($cell == 'L') { $printableBoard[$y][$x] = '└'; }
			else if ($cell == 'J') { $printableBoard[$y][$x] = '┘'; }
			else { $printableBoard[$y][$x] = $cell; }
		}
		return $printableBoard;
	}

	function getRequiredTiles($board, $x, $y) {
		global $joiners;

		$requiredTiles = [];

		foreach (getAdjacentDirections(false, false) as [$dX, $dY, $dir]) {
			$aX = $x + $dX;
			$aY = $y + $dY;
			if (!isset($board[$aY][$aX]) || $board[$aY][$aX] == '#') { continue; }

			if ($board[$aY][$aX] != '.' && in_array($board[$aY][$aX], $joiners[$dir][2])) {
				$requiredTiles[] = [$aX, $aY];
			}
		}
		return $requiredTiles;
	}

	function getValidTiles($board, $x, $y, $requiredTiles = false) {
		global $possibleTiles;

		if ($requiredTiles === false) { $requiredTiles = getRequiredTiles($board, $x, $y); }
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

		return $validTiles;
	}

	function getKnownBoard($board) {
		global $possibleTiles;

		if (isDebug()) {
			drawMap(printableBoard($board), true, 'Initial State');
		}

		do {
			$cost = 0;
			$dots = 0;
			$changes = 0;
			foreach (cells($board) as [$x, $y, $cell]) {
				if ($cell == '.') {
					$validTiles = getValidTiles($board, $x, $y);

					// If there is exactly 1 possibility, then it must be right.
					if (count($validTiles) == 1) {
						$cell = $board[$y][$x] = $validTiles[0];
						$changes++;
					}
				}

				$cost += ($possibleTiles[$cell][0] ?? 0) * (1 + $y + (1000 * $x));
				if ($cell == '.') { $dots++; }
			}

			if (isDebug()) {
				drawMap(printableBoard($board), true, "Made {$changes} changes.");
			}
		} while ($changes > 0);

		return [$cost, $board, $dots];
	}

	function circuitHasLoop($board, $startX, $startY) {
		global $possibleTiles;

		// TODO: There is a better way to do this I'm sure...
		$tested = [];
		$hasLoop = true;
		$next = [[$startX, $startY]];
		while (!empty($next)) {
			[$x, $y] = array_pop($next);
			if (isset($tested["{$x},{$y}"])) { continue; }
			$tested["{$x},{$y}"] = true;

			$myCell = $board[$y][$x];
			$possible = $possibleTiles[$myCell] ?? [];
			array_shift($possible); // Remove the cost
			foreach ($possible as [$dX, $dY, $valid]) {
				[$pX, $pY] = [($x + $dX), ($y + $dY)];
				$pCell = $board[$pY][$pX] ?? '#';

				if ($pCell == '.' || !in_array($pCell, $valid)) {
					$hasLoop = false;
				} else {
					$next[] = [$pX, $pY];
				}
			}
		}

		return [$hasLoop, $tested];
	}

	[$part1, $starterBoard, $broken] = getKnownBoard($board);
	echo 'Part 1: ', $part1, "\n";

	$testBoards[] = $starterBoard;
	while (!empty($testBoards)) {
		[$cost, $finalBoard, $broken] = getKnownBoard(array_pop($testBoards));

		if ($broken == 0) {
			// Check for only a single loop.
			$count = 0;
			[$startX, $startY] = [0, 0];
			foreach (cells($finalBoard) as [$x, $y, $cell]) {
				if ($cell != '#') {
					$count++;
					[$startX, $startY] = [$x, $y];
				}
			}
			[$hasLoop, $tested] = circuitHasLoop($finalBoard, $startX, $startY);

			if (count($tested) == $count) {
				drawMap(printableBoard($finalBoard), true, "Final Board");
				echo 'Part 2: ', $cost, "\n";
				break;
			}
		} else {
			// Check if this is an invalid board (any looped-circuits.)
			$allTested = [];
			foreach (cells($finalBoard) as [$x, $y, $cell]) {
				if ($cell != '.' && $cell != '#' && !isset($allTested["{$x},{$y}"])) {
					[$hasLoop, $tested] = circuitHasLoop($finalBoard, $x, $y);
					if ($hasLoop) {
						continue 2;
					}
					$allTested = array_merge($allTested, $tested);
				}
			}

			// Find a cell that joins something else, and then try any of the possibilities for it.
			foreach (wantedCells($finalBoard, '.') as [$x, $y, $cell]) {
				$requiredTiles = getRequiredTiles($finalBoard, $x, $y);
				if (!empty($requiredTiles)) {
					$validTiles = getValidTiles($finalBoard, $x, $y, $requiredTiles);

					foreach ($validTiles as $vt) {
						$possibleBoard = $finalBoard;
						$possibleBoard[$y][$x] = $vt;
						$testBoards[] = $possibleBoard;
					}
				}
			}
		}
	}
