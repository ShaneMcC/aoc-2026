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

			if (isDebug()) { echo "instr: ", $instr, "\n"; }

			foreach ($instrMap as $regex => [$name, $type, $condition]) {
				if (preg_match($regex, $instr, $m)) {
					if (isDebug()) { echo "type: ", $name, "\n"; }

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
			if (isDebug()) { echo "new: ", json_encode($newRanges), "\n"; }
			for ($i = 0; $i < count($newRanges); $i++) {
				$r = $newRanges[$i];
				for ($j = $i + 1; $j < count($newRanges); $j++) {
					if ($newRanges[$j]['start'] <= $r['end'] + 1) {
						$r['end'] = max($r['end'], $newRanges[$j]['end']);
						$i++;
						continue;
					}
					break;
				}
				$ranges[] = $r;
			}

			if (isDebug()) { echo "merged: ", json_encode($ranges), "\n"; }
			if (isDebug()) { echo "---\n"; }
		}

		return $ranges;
	}

	$part1 = processAcc(2026, $input);
	echo 'Part 1: ', $part1, "\n";

	if (isDebug()) { echo "---\n"; }
	$ranges = getRanges(2026, $input);
	$part2 = 0;
	foreach ($ranges as $range) {
		$part2 += $range['end'] - $range['start'] + 1;
	}
	echo 'Part 2: ', $part2, "\n";
