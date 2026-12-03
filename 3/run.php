#!/usr/bin/php
<?php
	require_once(dirname(__FILE__) . '/../common/common.php');
	$map = getInputSparseMap();

	function getSquareCorners($x, $y, $dist, $requireAlignment = true) {
		yield [[$x, $y], [$x + $dist, $y], [$x, $y + $dist], [$x + $dist, $y + $dist]];

		if (!$requireAlignment) {

			for ($i = 1; $i < $dist; $i++) {
				$along = $dist-$i;
				$down = $i;

				[$x1, $y1] = [$x, $y];
				[$x2, $y2] = [$x1 + $along, $y1 + $down];
				[$x3, $y3] = [$x2 - $down, $y2 + $along];
				[$x4, $y4] = [$x3 - $along, $y3 - $down];

				yield [[$x1, $y1], [$x2, $y2], [$x3, $y3], [$x4, $y4]];
			}
		}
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

			for ($i = 1; $i <= $maxD; $i++) {
				foreach (getSquareCorners($x, $y, $i, $requireAlignment) as [[$x1, $y1], [$x2, $y2], [$x3, $y3], [$x4, $y4]]) {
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
				}
			}
		}

		return $count;
	}

	$part1 = countSquares($map);
	echo 'Part 1: ', $part1, "\n";

	$part2 = countSquares($map, false);
	echo 'Part 2: ', $part2, "\n";
