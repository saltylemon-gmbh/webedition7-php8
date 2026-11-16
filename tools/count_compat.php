<?php
/**
 * Replaces calls of count()/sizeof() by we_compat_count() (PHP 7 semantics, see we/include/fixOldPhp.inc.php).
 * PHP 8 throws a TypeError for count(null) / count('string'), PHP 7 returned 0 / 1 with a warning.
 * Method calls (->count(), ::count()) and declarations are not touched.
 * Usage: php count_compat.php [--dry-run] <dir-or-file>...
 */
$dry = false;
$paths = array();
foreach(array_slice($argv, 1) as $a){
	if($a === '--dry-run'){
		$dry = true;
	} else {
		$paths[] = $a;
	}
}
$total = 0;
foreach($paths as $p){
	$files = is_dir($p) ? new RecursiveIteratorIterator(new RecursiveDirectoryIterator($p, FilesystemIterator::SKIP_DOTS)) : array(new SplFileInfo($p));
	foreach($files as $f){
		if(substr($f, -4) !== '.php' || basename($f) === 'fixOldPhp.inc.php'){
			continue;
		}
		$toks = token_get_all(file_get_contents($f));
		$n = 0;
		foreach($toks as $i => $t){
			if(!is_array($t) || $t[0] !== T_STRING || !in_array(strtolower($t[1]), array('count', 'sizeof'), true)){
				continue;
			}
			$prev = prevNonWs($toks, $i);
			if($prev >= 0 && is_array($toks[$prev]) && in_array($toks[$prev][0], array(T_OBJECT_OPERATOR, T_NULLSAFE_OBJECT_OPERATOR, T_DOUBLE_COLON, T_FUNCTION, T_NEW, T_CONST), true)){
				continue;
			}
			$next = nextNonWs($toks, $i);
			if($next < 0 || $toks[$next] !== '('){
				continue;
			}
			$toks[$i] = array(T_STRING, 'we_compat_count', $t[2]);
			$n++;
		}
		if($n){
			$total += $n;
			echo $f, ": $n\n";
			if(!$dry){
				$out = '';
				foreach($toks as $t){
					$out .= is_array($t) ? $t[1] : $t;
				}
				file_put_contents($f, $out);
			}
		}
	}
}
echo "TOTAL: $total\n";

function nextNonWs(array $toks, $i){
	for($j = $i + 1, $n = count($toks); $j < $n; $j++){
		if(!(is_array($toks[$j]) && in_array($toks[$j][0], array(T_WHITESPACE, T_COMMENT, T_DOC_COMMENT), true))){
			return $j;
		}
	}
	return -1;
}

function prevNonWs(array $toks, $i){
	for($j = $i - 1; $j >= 0; $j--){
		if(!(is_array($toks[$j]) && in_array($toks[$j][0], array(T_WHITESPACE, T_COMMENT, T_DOC_COMMENT), true))){
			return $j;
		}
	}
	return -1;
}
