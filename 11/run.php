#!/usr/bin/php
<?php
	require_once(dirname(__FILE__) . '/../common/common.php');
	$input = getInputLines();

	function processAcc($acc, $instrs) {
		foreach ($instrs as $instr) {
			// echo sprintf('%-40s', $instr), ' => ';
			$bits = [];

			foreach (array_slice(explode(' ', $instr), 2) as $b) {
				if ($b == 'acc') { $b = $acc; };
				$bits[] = $b;
			}

			// echo sprintf('%-40s', implode(' ', $bits)), ' => ';

			if (count($bits) > 3) {
				if ($bits[5] == '>') {
					$valid = $bits[4] > $bits[6];
				} else {
					$valid = $bits[4] < $bits[6];
				}
				if (!$valid) {
					// echo "Skipped\n";
					continue;
				}
			}

			if ($bits[1] == '+') {
				$acc = $bits[0] + $bits[2];
			} else {
				$acc = $bits[0] - $bits[2];
			}

			// echo "${acc}\n";
		}

		return $acc;
	}

	$part1 = processAcc(2026, $input);
	echo 'Part 1: ', $part1, "\n";

	// $part2 = 0;
	// echo 'Part 2: ', $part2, "\n";
