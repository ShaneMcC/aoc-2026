#!/usr/bin/php
<?php
	require_once(dirname(__FILE__) . '/../common/common.php');
	$map = getInputSparseMap();

	drawSparseMap($map, ' ', true, 'test');

	function countSquares($map) {
		$count = 0;
		[$minX, $minY, $maxX, $maxY] = getBoundingBox($map);

		foreach (cells($map) as [$x, $y, $cell]) {
			$maxDX = $maxX - $x;
			$maxDY = $maxY - $y;
			$maxD = min($maxDX, $maxDY);

			for ($i = 1; $i <= $maxD; $i++) {
				if (($map[$y][$x] ?? '.') == '#'
					&& ($map[$y + $i][$x] ?? '.') == '#'
				    && ($map[$y][$x + $i] ?? '.') == '#'
					&& ($map[$y + $i][$x + $i] ?? '.') == '#') {
						$count++;

						if (isDebug()) {
							$title = "${i} wide square at [${x}, ${y}]";
							$copyMap = $map;

							$copyMap[$y][$x] = "\033[0;32m" . '#' . "\033[0m";
							$copyMap[$y + $i][$x] = "\033[0;32m" . '#' . "\033[0m";
							$copyMap[$y][$x + $i] = "\033[0;32m" . '#' . "\033[0m";
							$copyMap[$y + $i][$x + $i] = "\033[0;32m" . '#' . "\033[0m";

							drawSparseMap($copyMap, ' ', true, $title, true);
						}
				}
			}
		}

		return $count;
	}

	$part1 = countSquares($map);
	echo 'Part 1: ', $part1, "\n";

	// $part2 = 0;
	// echo 'Part 2: ', $part2, "\n";
