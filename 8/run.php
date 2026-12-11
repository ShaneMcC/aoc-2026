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

	/**
	 * Get the Nth triangle number.
	 * https://oeis.org/A000217
	 *
	 * @param $n N.
	 * @return $T $n-th Triangle Number
	 */
	function getTriangleNumber($n) {
		return $n * ($n + 1)/2;
	}

	/**
	 * Get the smallest N for getTriangleNumber that produces a number >= $minNum
	 *
	 * @param $minNum Minimum number needed to be reached
	 * @return Int N
	 */
	function getSmallestN($minNum) {
		for ($n = (int)floor(sqrt(2 * $minNum)); true; $n++) {
			$t = getTriangleNumber($n);
			if ($t >= $minNum) {
				return $n;
			}
		}
	}

	/**
	 * Get the password character at the given index for the given seed.
	 * https://www.reddit.com/r/adventofcode/s/z6N7ZUyVRw
	 *
	 * @param $seed Seed
	 * @param $idx Index
	 * @return Character at $idx in the password created by $seed
	 */
	function getCharacterAtIndex($seed, $idx) {
		$seedLen = strlen($seed);
		while ($idx > $seedLen) {
			// echo "====", "\n";
			// echo "idx: ", $idx, "\n";
			$n = getSmallestN($idx - $seedLen);
			// echo "n: ", $n, "\n";
			$idx = $n + (getTriangleNumber($n) + $seedLen - $idx);
			// echo "====", "\n";
		}

		return $seed[$idx - 1];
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
