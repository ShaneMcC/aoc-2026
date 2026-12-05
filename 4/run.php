#!/usr/bin/php
<?php
	require_once(dirname(__FILE__) . '/../common/common.php');
	$input = getInputLines();
	$colours = ['r', 'o', 'y', 'g', 'b', 'v'];

	function getMatchingBarcode($barcode) {
		global $colours;

		// Split the barcode into increasing numbers of groups
		for ($i = 1; $i <= strlen($barcode); $i++) {
			$split = [];
			foreach (str_split($barcode, $i) as $s) { $split[] = str_split($s); };

			$validatedBarcode = '';
			// Now, look at every Xth entry in each group
			for ($j = 0; $j < $i; $j++) {
				$col = array_column($split, $j);

				// If this entire group is all a single matching character, then it's useful.
				$acv = array_count_values($col);
				unset($acv['?']);
				if (count($acv) <= 1) {
					$validatedBarcode .= (array_keys($acv)[0] ?? '?');
				}
			}

			if (strlen($validatedBarcode) == $i) {
				return $validatedBarcode;
			}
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

	$part2 = strlen(getMatchingBarcode(implode("", $input)));
	echo 'Part 2: ', $part2, "\n";
