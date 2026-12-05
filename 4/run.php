#!/usr/bin/php
<?php
	require_once(dirname(__FILE__) . '/../common/common.php');
	$input = getInputLines();
	$colours = ['r', 'o', 'y', 'g', 'b', 'v'];

	function getMatchingBarcode($barcode) {
		global $colours;

		// This is obviously inefficient... and I *know* it won't scale to part 2...
		$possibleStrs = [''];
		$barcodeLen = strlen($barcode);
		while (!empty($possibleStrs)) {
			$thisStr = array_shift($possibleStrs);
			$thisStrLen = strlen($thisStr);
			if ($thisStrLen >= $barcodeLen) { continue; }

			foreach ($colours as $c) {
				$testStr = $thisStr . $c;
				$testStrLen = strlen($testStr);

				// Only bother with ones that could even possibly be a match.
				if (!fnmatch(substr($barcode, 0, $testStrLen), $testStr)) {
					continue;
				}

				$testBarcode = substr(str_repeat($testStr, ceil($barcodeLen / $testStrLen)), 0, $barcodeLen);

				if (isDebug()) {
					echo 'Testing: ', $barcode, "\n";
					echo 'Against: ', $testBarcode, ' from ', $testStr, "\n";
				}

				if (fnmatch($barcode, $testBarcode)) {
					return $testStr;
				}

				$possibleStrs[] = $testStr;
				if (isDebug()) { echo "\n"; }
			}
			if (isDebug()) { echo '======',"\n"; }
		}

		return FALSE;
	}

	$part1 = 0;
	$i = 0;
	foreach ($input as $barcode) {
		$result = getMatchingBarcode($barcode);

		if (isDebug()) {
			echo $i++, '] ', $barcode, ' => ', $result, "\n";
		}
		$part1 += strlen($result);
	}

	echo 'Part 1: ', $part1, "\n";

	// $part2 = 0;
	// echo 'Part 2: ', $part2, "\n";
