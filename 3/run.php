#!/usr/bin/php
<?php
	require_once(dirname(__FILE__) . '/../common/common.php');
	$map = getInputSparseMap();

	function countSquares($map, $aligned = true) {
		$count = 0;
		[$minX, $minY, $maxX, $maxY] = getBoundingBox($map);

		foreach (cells($map) as [$x, $y, $cell]) {
			if ($aligned) {
				$maxDX = $maxX - $x;
				$maxDY = $maxY - $y;
				$maxD = min($maxDX, $maxDY);
				$start = 0;
			} else {
				$maxD = max($maxX, $maxY);
				$start = 1;
			}

			for ($dist = 1; $dist <= $maxD; $dist++) {
				$end = $aligned ? 1 : $dist;

				for ($i = $start; $i < $end; $i++) {
					$along = $dist-$i;
					$down = $i;

					if (($x + $along) > $maxX) { continue; }
					if (($x - $down) < $minY) { continue; }

					$x1 = $x;
					$y1 = $y;

					$x2 = $x1 + $along;
					$y2 = $y1 + $down;

					$x3 = $x2 - $down;
					$y3 = $y2 + $along;

					$x4 = $x3 - $along;
					$y4 = $y3 - $down;

					if (isset($map[$y1][$x1])
						&& isset($map[$y2][$x2])
						&& isset($map[$y3][$x3])
						&& isset($map[$y4][$x4])) {

						$count++;

						if (isDebug()) {
							$title = "{$dist} wide square at [{$x}, {$y}]";
							$copyMap = $map;

							$copyMap[$y1][$x1] = "\033[0;32m" . '#' . "\033[0m";
							$copyMap[$y2][$x2] = "\033[0;32m" . '#' . "\033[0m";
							$copyMap[$y3][$x3] = "\033[0;32m" . '#' . "\033[0m";
							$copyMap[$y4][$x4] = "\033[0;32m" . '#' . "\033[0m";

							drawSparseMap($copyMap, ' ', true, $title, true);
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
