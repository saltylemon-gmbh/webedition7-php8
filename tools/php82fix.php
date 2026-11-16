<?php
/**
 * php82fix.php - second token based fixer pass (PHP 8.2 - 8.5 deprecations), behaviour preserving:
 *
 *  1. #[\AllowDynamicProperties] on every class whose parent is not declared in the code base
 *     (root classes and classes extending internal/external classes). The attribute is inherited,
 *     so the whole hierarchy keeps the PHP 7 behaviour (dynamic properties are deprecated since 8.2,
 *     an Error in PHP 9). On PHP < 8 the attribute is just a comment.
 *  2. Calls that are no-ops since PHP 8.0 and deprecated since 8.5, used as standalone statements:
 *     xml_parser_free(), curl_close(), imagedestroy(), finfo_close()
 *     -> if(PHP_VERSION_ID < 80000){ xml_parser_free(...); }
 *
 * Usage: php php82fix.php [--dry-run] <dir>
 */
$dry = in_array('--dry-run', $argv, true);
$dir = end($argv);
$noop = array('xml_parser_free', 'curl_close', 'imagedestroy', 'finfo_close');

$files = array();
foreach(new RecursiveIteratorIterator(new RecursiveDirectoryIterator($dir, FilesystemIterator::SKIP_DOTS)) as $f){
	if(substr($f, -4) === '.php'){
		$files[] = (string) $f;
	}
}

// pass 1: all declared class names (lower case, without namespace - good enough for this code base)
$declared = array();
foreach($files as $f){
	$toks = token_get_all(file_get_contents($f));
	foreach($toks as $i => $t){
		if(is_array($t) && in_array($t[0], array(T_CLASS, T_INTERFACE, T_TRAIT), true)){
			$n = nextNonWs($toks, $i);
			if($n > 0 && is_array($toks[$n]) && $toks[$n][0] === T_STRING){
				$declared[strtolower($toks[$n][1])] = true;
			}
		}
	}
}

$total = array('allow_dynamic' => 0, 'noop_call' => 0, 'noop_manual' => 0);
foreach($files as $f){
	$src = file_get_contents($f);
	$toks = token_get_all($src);
	$n = count($toks);
	$insertBefore = array(); // token index => text
	$replace = array(); // token index => text
	$stats = array();

	for($i = 0; $i < $n; $i++){
		$t = $toks[$i];
		if(!is_array($t)){
			continue;
		}
		// 1. classes
		if($t[0] === T_CLASS){
			$p = prevNonWs($toks, $i);
			if($p >= 0 && is_array($toks[$p]) && in_array($toks[$p][0], array(T_DOUBLE_COLON, T_NEW), true)){
				continue; // Foo::class / new class
			}
			// start of declaration (modifiers abstract/final)
			$start = $i;
			while(($p = prevNonWs($toks, $start)) >= 0 && is_array($toks[$p]) && in_array($toks[$p][0], array(T_ABSTRACT, T_FINAL), true)){
				$start = $p;
			}
			// already has an attribute?
			$p = prevNonWs($toks, $start);
			if($p >= 0 && $toks[$p] === ']'){
				continue;
			}
			// find extends
			$parent = null;
			for($j = $i + 1; $j < $n && $toks[$j] !== '{'; $j++){
				if(is_array($toks[$j]) && $toks[$j][0] === T_EXTENDS){
					$k = nextNonWs($toks, $j);
					$parent = strtolower(ltrim($toks[$k][1], '\\'));
					$parent = substr($parent, strrpos('\\' . $parent, '\\'));
					break;
				}
			}
			if($parent !== null && isset($declared[$parent])){
				continue; // inherits the attribute
			}
			// indentation of the declaration line
			$ind = '';
			$prev = $toks[$start - 1] ?? null;
			if(is_array($prev) && $prev[0] === T_WHITESPACE && preg_match('/\n([ \t]*)$/', $prev[1], $m)){
				$ind = $m[1];
			}
			$insertBefore[$start] = '#[\AllowDynamicProperties]' . "\n" . $ind;
			$stats['allow_dynamic'] = ($stats['allow_dynamic'] ?? 0) + 1;
		}
		// 2. no-op calls
		if($t[0] === T_STRING && in_array(strtolower($t[1]), $noop, true)){
			$p = prevNonWs($toks, $i);
			if($p >= 0 && is_array($toks[$p]) && in_array($toks[$p][0], array(T_FUNCTION, T_OBJECT_OPERATOR, T_DOUBLE_COLON, T_NEW), true)){
				continue;
			}
			$o = nextNonWs($toks, $i);
			if($o < 0 || $toks[$o] !== '('){
				continue;
			}
			// statement start? previous token must be ; { } or :  (also "@" directly before)
			$at = ($p >= 0 && $toks[$p] === '@') ? $p : -1;
			$pp = $at >= 0 ? prevNonWs($toks, $at) : $p;
			$isStmt = $pp >= 0 && (in_array($toks[$pp], array(';', '{', '}', ':'), true) || (is_array($toks[$pp]) && $toks[$pp][0] === T_OPEN_TAG));
			// find closing paren and the ";"
			$d = 0;
			for($j = $o; $j < $n; $j++){
				if($toks[$j] === '('){
					$d++;
				} elseif($toks[$j] === ')'){
					$d--;
					if($d === 0){
						break;
					}
				}
			}
			$semi = nextNonWs($toks, $j);
			if(!$isStmt || $semi < 0 || $toks[$semi] !== ';'){
				$stats['noop_manual'] = ($stats['noop_manual'] ?? 0) + 1;
				fwrite(STDERR, "MANUAL: $f:{$t[2]} {$t[1]}\n");
				continue;
			}
			$first = $at >= 0 ? $at : $i;
			$insertBefore[$first] = ($insertBefore[$first] ?? '') . 'if(PHP_VERSION_ID < 80000){ ';
			$replace[$semi] = '; }';
			$stats['noop_call'] = ($stats['noop_call'] ?? 0) + 1;
		}
	}
	if(!$stats || (count($stats) === 1 && isset($stats['noop_manual']))){
		continue;
	}
	$out = '';
	foreach($toks as $i => $t){
		$out .= ($insertBefore[$i] ?? '') . ($replace[$i] ?? (is_array($t) ? $t[1] : $t));
	}
	echo $f, ': ', json_encode($stats), "\n";
	foreach($stats as $k => $v){
		$total[$k] += $v;
	}
	if(!$dry){
		file_put_contents($f, $out);
	}
}
echo 'TOTAL: ', json_encode($total), "\n";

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
