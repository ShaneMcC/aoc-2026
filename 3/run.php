#!/usr/bin/php
<?php
	require_once(dirname(__FILE__) . '/../common/common.php');
	$map = getInputSparseMap();

	function getSquareCorners($map, $x, $y, $dist, $requireAlignment = true) {

	}


	function countSquares($map, $requireAlignment = true) {
		$count = 0;
		[$minX, $minY, $maxX, $maxY] = getBoundingBox($map);

		foreach (cells($map) as [$x, $y, $cell]) {
			if ($requireAlignment) {
				$maxDX = $maxX - $x;
				$maxDY = $maxY - $y;
				$maxD = min($maxDX, $maxDY);
			} else {
				$maxD = max($maxX, $maxY);
			}

			for ($dist = 1; $dist <= $maxD; $dist++) {
				for ($i = 0; $i < $dist; $i++) {
					$along = $dist-$i;
					$down = $i;

					[$x1, $y1] = [$x, $y];
					[$x2, $y2] = [$x1 + $along, $y1 + $down];
					[$x3, $y3] = [$x2 - $down, $y2 + $along];
					[$x4, $y4] = [$x3 - $along, $y3 - $down];

					if (($map[$y1][$x1] ?? '.') == '#'
						&& ($map[$y2][$x2] ?? '.') == '#'
						&& ($map[$y3][$x3] ?? '.') == '#'
						&& ($map[$y4][$x4] ?? '.') == '#') {

						$count++;

						if (isDebug()) {
							$title = "${i} wide square at [${x}, ${y}]";
							$copyMap = $map;

							$copyMap[$y1][$x1] = "\033[0;32m" . '#' . "\033[0m";
							$copyMap[$y2][$x2] = "\033[0;32m" . '#' . "\033[0m";
							$copyMap[$y3][$x3] = "\033[0;32m" . '#' . "\033[0m";
							$copyMap[$y4][$x4] = "\033[0;32m" . '#' . "\033[0m";

							drawSparseMap($copyMap, ' ', true, $title, true);
						}
					}

					if ($requireAlignment) { break; }
				}
			}
		}

		return $count;
	}

	$part1 = countSquares($map);
	echo 'Part 1: ', $part1, "\n";

	$part2 = countSquares($map, false);
	echo 'Part 2: ', $part2, "\n";
