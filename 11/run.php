#!/usr/bin/php
<?php
	require_once(dirname(__FILE__) . '/../common/common.php');
	$input = getInputLines();

	$forwardMap = [
		'add_if_none' => function($acc, $val, $compare) {
			return ($acc + $val);
		},
		'add_if_less' => function($acc, $val, $compare) {
			return ($acc < $compare) ? ($acc + $val) : $acc;
		},
		'add_if_more' => function($acc, $val, $compare) {
			return ($acc > $compare) ? ($acc + $val) : $acc;
		},
		'sub_if_none' => function($acc, $val, $compare) {
			return ($val - $acc);
		},
		'sub_if_less' => function($acc, $val, $compare) {
			return ($acc < $compare) ? ($val - $acc) : $acc;
		},
		'sub_if_more' => function($acc, $val, $compare) {
			return ($acc > $compare) ? ($val - $acc) : $acc;
		},
	];

	$instrs = [];
	foreach ($input as $line) {
		preg_match('/^acc = (?:acc \+ ([-0-9]+)|([-0-9]+) - acc)(?: if acc ([<>]) ([-0-9]+))?$/S', $line, $m);
		$instr = [
			'',
			!empty($m[1]) ? 'add' : 'sub',
			!empty($m[1]) ? (int)$m[1] : (int)$m[2],
			isset($m[3]) ? ($m[3] == '<' ? 'less' : 'more') : 'none',
			isset($m[4]) ? (int)$m[4] : 0,
		];
		$instr[0] = "{$instr[1]}_if_{$instr[3]}";

		$instrs[] = $instr;
	}

	function clipRange($range, $start, $end) {
		$newRange = $range;

		$newRange['start'] = max($newRange['start'], $start);
		$newRange['end'] = min($newRange['end'], $end);

		return $newRange['start'] <= $newRange['end'] ? $newRange : FALSE;
	}

	function getRanges($target) {
		global $instrs;

		$ranges = [['start' => $target, 'end' => $target]];

		foreach (array_reverse($instrs) as $instr) {
			[$_, $type, $val, $condition, $compare] = $instr;
			$ran = [];
			$skipped = [];

			if (isDebug()) { echo "instr: ", json_encode($instr), "\n"; }

			foreach ($ranges as $r) {
				if ($type == 'add') {
					$new = ['start' => $r['start'] - $val, 'end' => $r['end'] - $val];
				} else if ($type == 'sub') {
					$new = ['start' => $val - $r['end'], 'end' => $val - $r['start']];
				} else {
					die("Unknown Instr: {$instr}");
				}

				if ($condition == 'more') {
					$below = clipRange($r, PHP_INT_MIN, $compare);
					$above = clipRange($new, $compare + 1, PHP_INT_MAX);
					if ($below) { $skipped[] = $below; }
					if ($above) { $ran[] = $above; }
				} else if ($condition == 'less') {
					$below = clipRange($new, PHP_INT_MIN, $compare - 1);
					$above = clipRange($r, $compare, PHP_INT_MAX);
					if ($below) { $ran[] = $below; }
					if ($above) { $skipped[] = $above; }
				} else if ($condition == 'none') {
					$ran[] = $new;
				}
			}
			// Merge new ranges as needed.
			$ranges = [];
			if ($type == 'sub') { $ran = array_reverse($ran); }
			$newRanges = ($condition == 'more') ? array_merge($skipped, $ran) : array_merge($ran, $skipped);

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

	$part1 = 2026;
	foreach ($instrs as [$name, $_, $val, $_, $cmp]) {
		$part1 = $forwardMap[$name]($part1, $val, $cmp);
	}
	echo 'Part 1: ', $part1, "\n";

	if (isDebug()) { echo "---\n"; }
	$ranges = getRanges(2026);
	$part2 = 0;
	foreach ($ranges as $range) {
		$part2 += $range['end'] - $range['start'] + 1;
	}
	echo 'Part 2: ', $part2, "\n";
