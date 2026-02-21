<?php
$names = [" Alice ", "JessiCA", " charlie", "DAVID", "eVa", "AleXa", "Olivia", " Levi "];

// 1-3: trim, lowercase, capitalize first letter (multibyte-safe)
$cleaned = array_map(function($n) {
	$n = trim($n);
	$n = mb_strtolower($n, 'UTF-8');
	$n = mb_convert_case($n, MB_CASE_TITLE, 'UTF-8'); // capitalize first letter
	return $n;
}, $names);

// helper: multibyte-safe reverse
function mb_strrev($s) {
	$chars = preg_split('//u', $s, -1, PREG_SPLIT_NO_EMPTY);
	return implode('', array_reverse($chars));
}

// 4: lengths
$lengths = array_map(function($n) {
	return mb_strlen($n, 'UTF-8');
}, $cleaned);

// 5: reversed names
$reversed = array_map('mb_strrev', $cleaned);

// 6: names containing "vi" (case-insensitive)
$contains_vi = array_filter($cleaned, function($n) {
	return mb_stripos($n, 'vi', 0, 'UTF-8') !== false;
});

// 7: join into single string
$joined = implode(', ', $cleaned);

// Output (simple HTML-friendly text)
echo "<strong>Cleaned names:</strong><br>\n";
echo implode(', ', $cleaned) . "<br><br>\n";

echo "<strong>Lengths:</strong><br>\n";
foreach ($cleaned as $i => $n) {
	echo htmlspecialchars($n) . " => " . $lengths[$i] . "<br>\n";
}
echo "<br>\n";

echo "<strong>Reversed names:</strong><br>\n";
echo implode(', ', $reversed) . "<br><br>\n";

echo "<strong>Names containing 'vi' (case-insensitive):</strong><br>\n";
if (count($contains_vi) > 0) {
	echo implode(', ', $contains_vi) . "<br><br>\n";
} else {
	echo "None<br><br>\n";
}

echo "<strong>Joined string:</strong><br>\n";
echo htmlspecialchars($joined) . "<br>\n";