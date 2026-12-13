#!/usr/bin/php
<?php
	require_once(dirname(__FILE__) . '/../common/common.php');
	$input = getInputLines();

	$forwardMap = [
		'add' => function($acc, $_, $val) {
			return ($acc + $val);
		},
		'add_if_less' => function($acc, $_, $val, $compare) {
			return ($acc < $compare) ? ($acc + $val) : $acc;
		},
		'add_if_more' => function($acc, $_, $val, $compare) {
			return ($acc > $compare) ? ($acc + $val) : $acc;
		},
		'sub' => function($acc, $_, $val){
			return ($val - $acc);
		},
		'sub_if_less' => function($acc, $_, $val, $compare){
			return ($acc < $compare) ? ($val - $acc) : $acc;
		},
		'sub_if_more' => function($acc, $_, $val, $compare){
			return ($acc > $compare) ? ($val - $acc) : $acc;
		},
	];

	$instrMap = [
		'/^acc = acc \+ ([-0-9]+)$/' => ['add', 'add', 'none'],
		'/^acc = acc \+ ([-0-9]+) if acc < ([-0-9]+)$/' => ['add_if_less', 'add', 'less'],
		'/^acc = acc \+ ([-0-9]+) if acc > ([-0-9]+)$/' => ['add_if_more', 'add', 'more'],
		'/^acc = ([-0-9]+) - acc$/' => ['sub', 'sub', 'none'],
		'/^acc = ([-0-9]+) - acc if acc < ([-0-9]+)$/' => ['sub_if_less', 'sub', 'less'],
		'/^acc = ([-0-9]+) - acc if acc > ([-0-9]+)$/' => ['sub_if_more', 'sub', 'more'],
	];


	function processAcc($acc, $instrs) {
		global $instrMap, $forwardMap;

		foreach ($instrs as $instr) {
			foreach ($instrMap as $regex => [$name]) {
				if (preg_match($regex, $instr, $m)) {
					$acc = $forwardMap[$name]($acc, ...$m);
					continue 2;
				}
			}
			die("Unhandled Instr: {$instr}");
		}

		return $acc;
	}

	function clipRange($range, $start, $end) {
		$newRange = $range;

		$newRange['start'] = max($newRange['start'], $start);
		$newRange['end'] = min($newRange['end'], $end);

		return $newRange['start'] <= $newRange['end'] ? $newRange : FALSE;
	}

	function getRanges($target, $instrs) {
		global $instrMap;

		$ranges = [['start' => $target, 'end' => $target]];

		foreach (array_reverse($instrs) as $instr) {
			$newRanges = [];

			debugOut("instr: ", $instr, "\n");

			foreach ($instrMap as $regex => [$name, $type, $condition]) {
				if (preg_match($regex, $instr, $m)) {
					debugOut("type: ", $name, "\n");

					foreach ($ranges as $r) {
						if ($condition == 'none') {
							[$_, $val] = $m;
							$compare = null;
						} else {
							[$_, $val, $compare] = $m;
						}

						if ($type == 'add') {
							$new = ['start' => $r['start'] - $val, 'end' => $r['end'] - $val];
						} else if ($type == 'sub') {
							$new = ['start' => $val - $r['end'], 'end' => $val - $r['start']];
						} else {
							die("Unknown Instr: {$instr}");
						}

						if ($condition == 'more') {
							$below = clipRange($new, $compare + 1, PHP_INT_MAX);
							$above = clipRange($r, PHP_INT_MIN, $compare);
							if ($below) { $newRanges[] = $below; }
							if ($above) { $newRanges[] = $above; }
						} else if ($condition == 'less') {
							$below = clipRange($new, PHP_INT_MIN, $compare - 1);
							$above = clipRange($r, $compare, PHP_INT_MAX);
							if ($below) { $newRanges[] = $below; }
							if ($above) { $newRanges[] = $above; }
						} else if ($condition == 'none') {
							$newRanges[] = $new;
						}

					}

				}
			}

			// Merge new ranges as needed.
			$ranges = [];
			sort($newRanges);
			$newRanges = array_values(array_unique($newRanges, SORT_REGULAR));

			debugOut("new: ", json_encode($newRanges), "\n");
			while (!empty($newRanges)) {
				$r = array_shift($newRanges);
				while (!empty($newRanges) && $newRanges[0]['start'] <= $r['end'] + 1) {
					$r2 = array_shift($newRanges);
					$r['end'] = max($r['end'], $r2['end']);
				}
				$ranges[] = $r;
			}

			debugOut("merged: ", json_encode($ranges), "\n");
			debugOut("---\n");
		}

		return $ranges;
	}

	$part1 = processAcc(2026, $input);
	echo 'Part 1: ', $part1, "\n";

	debugOut("---\n");
	$ranges = getRanges(2026, $input);
	$part2 = 0;
	foreach ($ranges as $range) {
		$part2 += $range['end'] - $range['start'] + 1;
	}
	echo 'Part 2: ', $part2, "\n";
