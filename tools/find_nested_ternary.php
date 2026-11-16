<?php
/**
 * Lists unparenthesized nested ternaries (a ? b : c ? d : e) - a fatal error since PHP 8.0.
 * Usage: php find_nested_ternary.php <dir>
 * Output: file:line per finding.
 */
$it = new RecursiveIteratorIterator(new RecursiveDirectoryIterator($argv[1], FilesystemIterator::SKIP_DOTS));
$stopIds = [T_AND_EQUAL, T_CONCAT_EQUAL, T_DIV_EQUAL, T_MINUS_EQUAL, T_MOD_EQUAL, T_MUL_EQUAL, T_OR_EQUAL, T_PLUS_EQUAL,
	T_SL_EQUAL, T_SR_EQUAL, T_XOR_EQUAL, T_POW_EQUAL, T_COALESCE_EQUAL, T_LOGICAL_AND, T_LOGICAL_OR, T_LOGICAL_XOR,
	T_DOUBLE_ARROW, T_RETURN, T_ECHO, T_PRINT, T_YIELD, T_CASE, T_OPEN_TAG, T_CLOSE_TAG, T_INLINE_HTML];
foreach ($it as $f) {
	if (substr($f, -4) !== '.php') {
		continue;
	}
	$toks = token_get_all(file_get_contents($f));
	$line = 1;
	$st = [0 => 0]; // per depth: 0 none, 1 after "?", 2 after ":" of a complete ternary
	$d = 0;
	$inSig = false;
	foreach ($toks as $i => $t) {
		$id = is_array($t) ? $t[0] : $t;
		if (is_array($t)) {
			$line = $t[2];
		}
		if ($id === T_FUNCTION || $id === T_FN) {
			$inSig = true;
		}
		if ($inSig) {
			if ($t === '{' || $t === ';' || $id === T_DOUBLE_ARROW) {
				$inSig = false;
			} else {
				continue;
			}
		}
		if ($t === '(' || $t === '[' || $t === '{' || $id === T_CURLY_OPEN || $id === T_DOLLAR_OPEN_CURLY_BRACES) {
			$d++;
			$st[$d] = 0;
			continue;
		}
		if ($t === ')' || $t === ']' || $t === '}') {
			unset($st[$d]);
			$d = max(0, $d - 1);
			continue;
		}
		if ($t === ';' || $t === ',' || $t === '=' || in_array($id, $stopIds, true)) {
			$st[$d] = 0;
			continue;
		}
		if ($t === '?') {
			if (($toks[$i + 1] ?? null) === ':') {
				continue; // short ternary ?: (chains of ?: are allowed)
			}
			if (($st[$d] ?? 0) === 2) {
				echo "$f:$line\n";
			}
			$st[$d] = 1;
			continue;
		}
		if ($t === ':' && ($st[$d] ?? 0) === 1) {
			$st[$d] = 2;
		}
	}
}
