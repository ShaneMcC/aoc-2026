#!/usr/bin/php
<?php
	require_once(dirname(__FILE__) . '/../common/common.php');
	$input = getInputLines();

	function processAcc($acc, $instrs) {
		foreach ($instrs as $instr) {
			if (preg_match('/^acc = acc \+ ([-0-9]+)$/', $instr, $m)) {
				[$_, $val] = $m;
				$acc = $acc + $val;
			} else if (preg_match('/^acc = acc \+ ([-0-9]+) if acc < ([-0-9]+)$/', $instr, $m)) {
				[$_, $val, $compare] = $m;
				if ($acc < $compare) { $acc = $acc + $val; }
			} else if (preg_match('/^acc = acc \+ ([-0-9]+) if acc > ([-0-9]+)$/', $instr, $m)) {
				[$_, $val, $compare] = $m;
				if ($acc > $compare) { $acc = $acc + $val; }
			} else if (preg_match('/^acc = ([-0-9]+) - acc$/', $instr, $m)) {
				[$_, $val] = $m;
				$acc = $val - $acc;
			} else if (preg_match('/^acc = ([-0-9]+) - acc if acc < ([-0-9]+)$/', $instr, $m)) {
				[$_, $val, $compare] = $m;
				if ($acc < $compare) { $acc = $val - $acc; }
			} else if (preg_match('/^acc = ([-0-9]+) - acc if acc > ([-0-9]+)$/', $instr, $m)) {
				[$_, $val, $compare] = $m;
				if ($acc > $compare) { $acc = $val - $acc; }
			} else {
				die("Unhandled Instruction: {$instr}\n");
			}
		}
		return $acc;
	}


	$part1 = processAcc(2026, $input);
	echo 'Part 1: ', $part1, "\n";

	// $part2 = 0;
	// echo 'Part 2: ', $part2, "\n";
