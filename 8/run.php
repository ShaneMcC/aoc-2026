#!/usr/bin/php
<?php
	require_once(dirname(__FILE__) . '/../common/common.php');
	$input = getInputLines();

	$entries = [];
	foreach ($input as $line) {
		preg_match('#(.*): (.*)#ADi', $line, $m);
		[$all, $key, $value] = $m;
		$entries[$key] = $value;
	}

	// https://oeis.org/A000217
	function getTriangleNumber($n) {
		return $n * ($n + 1)/2;
	}

	function getSmallestT($seedLen, $minLen) {
		for ($i = 0; true; $i++) {
			$t = getTriangleNumber($i);
			if (($t + $seedLen) >= $minLen) {
				return $i;
			}
		}
	}

	// https://www.reddit.com/r/adventofcode/s/z6N7ZUyVRw
	function getCharacterAtIndex($seed, $i) {
		while ($i > strlen($seed)) {
			// echo "====", "\n";
			// echo "i: ", $i, "\n";
			$t = getSmallestT(strlen($seed), $i);
			// echo "t: ", $t, "\n";
			$i = $t + (getTriangleNumber($t) + strlen($seed) - $i);
			// echo "====", "\n";
		}

		return $seed[$i - 1];
	}

	function getPassword($seed, $start, $length) {
		$password = '';
		for ($i = 0; $i < $length; $i++) {
			$password .= getCharacterAtIndex($seed,$start + $i);
		}

		return $password;
	}

	$part1 = getPassword($entries['Seed'], $entries['Password start'], $entries['Password length']);
	echo 'Part 1: ', $part1, "\n";

	$part2 = getPassword($entries['Seed'], $entries['Password start'] + 100000000000000, $entries['Password length']);
	echo 'Part 2: ', $part2, "\n";
