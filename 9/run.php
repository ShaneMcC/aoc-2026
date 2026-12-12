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

	function getKnownBoard($board, $changed = []) {
		if (isDebug()) {
			drawMap(printableBoard($board), true, 'Initial State');
		}

		$needsCheck = [];
		if (empty($changed)) {
			foreach (cells($board) as [$x, $y, $cell]) {
				if ($cell == '.') {
					$needsCheck[] = [$x, $y];
				}
			}
		} else {
			foreach ($changed as [$cX, $cY]) {
				foreach (getAdjacentCells($board, $cX, $cY) as [$aX, $aY]) {
					if ($board[$aY][$aX] == '.') {
						$needsCheck[] = [$aX, $aY];
					}
				}
			}
		}

		do {
			$changes = 0;
			while (!empty($needsCheck)) {
				[$x, $y] = array_pop($needsCheck);
				$cell = $board[$y][$x];

				if ($cell == '.') {
					$validTiles = getValidTiles($board, $x, $y);

					// If there is exactly 1 possibility, then it must be right.
					if (count($validTiles) == 1) {
						$cell = $board[$y][$x] = $validTiles[0];
						$changes++;
						$changed[] = [$x, $y];

						foreach (getAdjacentCells($board, $x, $y) as [$aX, $aY]) {
							if ($board[$aY][$aX] == '.') {
								$needsCheck[] = [$aX, $aY];
							}
						}
					}
				}
			}

			if (isDebug()) {
				drawMap(printableBoard($board), true, "Made {$changes} changes.");
			}
		} while ($changes > 0);

		return [$board, $changed];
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

	function isBroken($board) {
		foreach (cells($board) as [$x, $y, $cell]) {
			if ($cell == '.') {
				return true;
			}
		}
		return false;
	}

	function getCost($board) {
		global $possibleTiles;

		$cost = 0;
		$dots = 0;
		foreach (cells($board) as [$x, $y, $cell]) {
			$cost += ($possibleTiles[$cell][0] ?? 0) * (1 + $y + (1000 * $x));
			if ($cell == '.') { $dots++; }
		}
		return $cost;
	}

	[$starterBoard, $changed] = getKnownBoard($board);
	$part1 = getCost($starterBoard);
	echo 'Part 1: ', $part1, "\n";

	$testBoards[] = [false, $starterBoard];
	while (!empty($testBoards)) {
		[$changed, $starterTestBoard] = array_pop($testBoards);
		[$finalBoard, $changedCells] = getKnownBoard($starterTestBoard, ($changed !== FALSE ? [$changed] : []));

		if (!isBroken($finalBoard)) {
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
				// drawMap(printableBoard($finalBoard), true, "Final Board");
				$part2 = getCost($finalBoard);
				echo 'Part 2: ', $part2, "\n";
				break;
			}
		} else {
			// Check if this is an invalid board (did we cause a loop)
			if (!empty($changedCells)) {
				$allTested = [];
				foreach ($changedCells as $change) {
					[$cX, $cY] = $change;
					if (isset($allTested["{$cX},{$cY}"])) { continue; }
					[$hasLoop, $tested] = circuitHasLoop($finalBoard, $cX, $cY);
					if ($hasLoop) {
						continue 2;
					}
					$allTested += $tested;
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
						$testBoards[] = [[$x, $y], $possibleBoard];
					}
					break;
				}
			}
		}
	}
