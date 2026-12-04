#!/usr/bin/php
<?php
	require_once(dirname(__FILE__) . '/../common/common.php');
	$map = getInputSparseMap();

	function countSquares($map, $aligned = true) {
		$count = 0;

		foreach ($map as $y1 => $row1) {
			foreach ($row1 as $x1 => $_) {
				foreach ($map as $y2 => $row2) {
					foreach ($row2 as $x2 => $__) {

						if ($x2 == $x1 && $y2 == $y1) { continue; } // Ignore us
						if ($x2 <= $x1 || $y2 < $y1) { continue; } // Ignore anything before us or aligned below us
						if ($aligned && $y1 != $y2) { continue; } // If we want aligned, only care about the same row
						if (!$aligned && $y1 == $y2) { continue; } // Otherwise, care about anything else.

						$dX = $x2 - $x1;
						$dY = $y2 - $y1;

						$x3 = $x2 - $dY;
						$y3 = $y2 + $dX;

						$x4 = $x3 - $dX;
						$y4 = $y3 - $dY;

						if (isset($map[$y3][$x3]) && isset($map[$y4][$x4])) {
							$count++;

							if (isDebug()) {
								$title = "{$dx} wide square at [{$x}, {$y}]";
								$copyMap = $map;

								$copyMap[$y1][$x1] = "\033[0;32m" . '1' . "\033[0m";
								$copyMap[$y2][$x2] = "\033[0;32m" . '2' . "\033[0m";
								$copyMap[$y3][$x3] = "\033[0;32m" . '3' . "\033[0m";
								$copyMap[$y4][$x4] = "\033[0;32m" . '4' . "\033[0m";

								drawSparseMap($copyMap, ' ', true, $title, true);
							}
						}
					}
				}
			}
		}

		return $count;
	}

	$part1 = countSquares($map);
	echo 'Part 1: ', $part1, "\n";

	$part2 = $part1 + countSquares($map, false);
	echo 'Part 2: ', $part2, "\n";
