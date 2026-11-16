<?php
/**
 * php8fix.php - token based, behaviour preserving source fixer for legacy PHP 5/7 code.
 *
 * Fixes (all purely syntactic, no semantic change):
 *  1. curly brace string/array offsets      $s{0}            -> $s[0]          (removed in PHP 8.0, parse error)
 *  2. non-canonical casts                   (boolean)/(integer)/(double)/(real) -> (bool)/(int)/(float)   (deprecated 8.5)
 *  3. "${var}" interpolation in strings     "${var}"         -> "{$var}"       (deprecated 8.2)
 *  4. case/default terminated by semicolon  case 1;          -> case 1:        (deprecated 8.5)
 *  5. implicitly nullable parameters        Foo $x = null    -> ?Foo $x = null (deprecated 8.4)
 *
 * Usage: php php8fix.php [--dry-run] <dir-or-file> ...
 * Prints one line per changed file with the counts per fix.
 * Works with any PHP >= 7.4 (token_get_all only lexes, it does not parse).
 */
declare(strict_types=1);

$dry = false;
$paths = [];
foreach (array_slice($argv, 1) as $a) {
	if ($a === '--dry-run') {
		$dry = true;
	} else {
		$paths[] = $a;
	}
}
if (!$paths) {
	fwrite(STDERR, "usage: php php8fix.php [--dry-run] <dir-or-file> ...\n");
	exit(1);
}

$total = [];
foreach ($paths as $p) {
	$files = is_dir($p) ? new RecursiveIteratorIterator(new RecursiveDirectoryIterator($p, FilesystemIterator::SKIP_DOTS)) : [new SplFileInfo($p)];
	foreach ($files as $f) {
		if (!preg_match('/\.(php|inc)$/i', $f->getFilename())) {
			continue;
		}
		$src = file_get_contents($f->getPathname());
		$stats = [];
		$new = fixSource($src, $stats);
		if ($new !== $src) {
			echo $f->getPathname(), ': ', json_encode($stats), "\n";
			foreach ($stats as $k => $v) {
				$total[$k] = ($total[$k] ?? 0) + $v;
			}
			if (!$dry) {
				file_put_contents($f->getPathname(), $new);
			}
		}
	}
}
echo 'TOTAL: ', json_encode($total), "\n";

function tokText($t): string {
	return is_array($t) ? $t[1] : $t;
}

function tokId($t) {
	return is_array($t) ? $t[0] : $t;
}

function isWs($t): bool {
	return is_array($t) && in_array($t[0], [T_WHITESPACE, T_COMMENT, T_DOC_COMMENT], true);
}

/** index of next non-whitespace token */
function nextNonWs(array $toks, int $i): int {
	$n = count($toks);
	for ($j = $i + 1; $j < $n; $j++) {
		if (!isWs($toks[$j])) {
			return $j;
		}
	}
	return -1;
}

function prevNonWs(array $toks, int $i): int {
	for ($j = $i - 1; $j >= 0; $j--) {
		if (!isWs($toks[$j])) {
			return $j;
		}
	}
	return -1;
}

function fixSource(string $src, array &$stats): string {
	$toks = token_get_all($src);
	$n = count($toks);
	$inc = function (string $k) use (&$stats) {
		$stats[$k] = ($stats[$k] ?? 0) + 1;
	};

	// 1. curly offsets: <expr>{ ... }  where <expr> ends in T_VARIABLE, ']' , '}' of a previous offset, or ->prop
	$offsetClose = [];
	for ($i = 1; $i < $n; $i++) {
		if ($toks[$i] !== '{') {
			continue;
		}
		$p = $i - 1; // must be directly adjacent (this is how offsets are written in practice)
		$prev = $toks[$p];
		$isOffset = false;
		if (is_array($prev) && $prev[0] === T_VARIABLE) {
			$isOffset = true;
		} elseif ($prev === ']') {
			$isOffset = true;
		} elseif ($prev === '}' && isset($offsetClose[$p])) {
			$isOffset = true; // chained $s{0}{1}
		} elseif (is_array($prev) && $prev[0] === T_STRING) {
			$pp = prevNonWs($toks, $p);
			if ($pp >= 0 && is_array($toks[$pp]) && in_array($toks[$pp][0], [T_OBJECT_OPERATOR, T_DOUBLE_COLON], true)) {
				$isOffset = true;
			}
		}
		if (!$isOffset) {
			continue;
		}
		// find matching close
		$depth = 0;
		for ($j = $i; $j < $n; $j++) {
			$t = $toks[$j];
			if ($t === '{' || (is_array($t) && in_array($t[0], [T_CURLY_OPEN, T_DOLLAR_OPEN_CURLY_BRACES], true))) {
				$depth++;
			} elseif ($t === '}') {
				$depth--;
				if ($depth === 0) {
					break;
				}
			}
		}
		if ($j >= $n) {
			continue;
		}
		$toks[$i] = '[';
		$toks[$j] = ']';
		$offsetClose[$j] = true;
		$inc('curly_offset');
	}

	// 2. casts
	$castMap = [T_BOOL_CAST => 'bool', T_INT_CAST => 'int', T_DOUBLE_CAST => 'float'];
	for ($i = 0; $i < $n; $i++) {
		$t = $toks[$i];
		if (is_array($t) && isset($castMap[$t[0]])) {
			$newText = preg_replace('/^\(\s*\w+\s*\)$/', '(' . $castMap[$t[0]] . ')', $t[1]);
			if (strtolower(preg_replace('/\s/', '', $t[1])) !== '(' . $castMap[$t[0]] . ')') {
				$toks[$i] = [$t[0], $newText, $t[2]];
				$inc('cast');
			}
		}
	}

	// 3. "${var}" -> "{$var}"   (only the simple ${name} form)
	for ($i = 0; $i < $n; $i++) {
		$t = $toks[$i];
		if (is_array($t) && $t[0] === T_DOLLAR_OPEN_CURLY_BRACES) {
			if (isset($toks[$i + 1], $toks[$i + 2]) && is_array($toks[$i + 1]) && $toks[$i + 1][0] === T_STRING_VARNAME && $toks[$i + 2] === '}') {
				$toks[$i] = [T_CURLY_OPEN, '{$', $t[2]];
				$toks[$i + 1] = [T_STRING_VARNAME, $toks[$i + 1][1], $toks[$i + 1][2]];
				$inc('dollar_brace');
			} else {
				$stats['dollar_brace_MANUAL'] = ($stats['dollar_brace_MANUAL'] ?? 0) + 1;
			}
		}
	}

	// 4. case X; / default;
	for ($i = 0; $i < $n; $i++) {
		$t = $toks[$i];
		if (!is_array($t) || !in_array($t[0], [T_CASE, T_DEFAULT], true)) {
			continue;
		}
		$depth = 0;
		$tern = 0;
		for ($j = $i + 1; $j < $n; $j++) {
			$u = $toks[$j];
			if ($u === '(' || $u === '[' || $u === '{' || (is_array($u) && in_array($u[0], [T_CURLY_OPEN, T_DOLLAR_OPEN_CURLY_BRACES], true))) {
				$depth++;
			} elseif ($u === ')' || $u === ']' || $u === '}') {
				$depth--;
				if ($depth < 0) {
					break;
				}
			} elseif ($depth === 0 && $u === '?') {
				$tern++;
			} elseif ($depth === 0 && $u === ':') {
				if ($tern > 0) {
					$tern--;
					continue;
				}
				break; // fine already
			} elseif ($depth === 0 && $u === ';') {
				if ($t[0] === T_DEFAULT) {
					// "default;" only valid as switch label
					$pn = prevNonWs($toks, $j);
					if ($pn !== $i) {
						break;
					}
				}
				$toks[$j] = ':';
				$inc('case_semicolon');
				break;
			}
		}
	}

	// 5. implicitly nullable parameters
	for ($i = 0; $i < $n; $i++) {
		$t = $toks[$i];
		if (!is_array($t) || !in_array($t[0], [T_FUNCTION, T_FN], true)) {
			continue;
		}
		$o = $i;
		while ($o < $n && $toks[$o] !== '(') {
			$o++;
		}
		if ($o >= $n) {
			continue;
		}
		// collect params
		$depth = 0;
		$paramStart = $o + 1;
		$params = [];
		for ($j = $o; $j < $n; $j++) {
			$u = $toks[$j];
			if ($u === '(' || $u === '[' || $u === '{') {
				$depth++;
			} elseif ($u === ')' || $u === ']' || $u === '}') {
				$depth--;
				if ($depth === 0) {
					$params[] = [$paramStart, $j - 1];
					break;
				}
			} elseif ($u === ',' && $depth === 1) {
				$params[] = [$paramStart, $j - 1];
				$paramStart = $j + 1;
			}
		}
		foreach ($params as [$a, $b]) {
			// find variable and default
			$var = -1;
			for ($k = $a; $k <= $b; $k++) {
				if (is_array($toks[$k]) && $toks[$k][0] === T_VARIABLE) {
					$var = $k;
					break;
				}
			}
			if ($var < 0) {
				continue;
			}
			$eq = nextNonWs($toks, $var);
			if ($eq < 0 || $eq > $b || $toks[$eq] !== '=') {
				continue;
			}
			$def = nextNonWs($toks, $eq);
			if ($def < 0 || $def > $b || !is_array($toks[$def]) || strtolower($toks[$def][1]) !== 'null' || nextNonWs($toks, $def) <= $b && nextNonWs($toks, $def) !== -1 && nextNonWs($toks, $def) <= $b) {
				continue;
			}
			// type tokens = non-ws tokens between $a and $var, excluding & and ... and modifiers
			$typeStart = -1;
			$hasNullable = false;
			$typeText = '';
			for ($k = $a; $k < $var; $k++) {
				$u = $toks[$k];
				if (isWs($u)) {
					continue;
				}
				if ($u === '?') {
					$hasNullable = true;
					break;
				}
				if ($u === '&' || (is_array($u) && in_array(tokId($u), [T_ELLIPSIS, T_AMPERSAND_NOT_FOLLOWED_BY_VAR_OR_VARARG ?? -1, T_AMPERSAND_FOLLOWED_BY_VAR_OR_VARARG ?? -1, T_PUBLIC, T_PROTECTED, T_PRIVATE, T_READONLY ?? -1], true))) {
					continue;
				}
				if ($typeStart < 0) {
					$typeStart = $k;
				}
				$typeText .= tokText($u);
			}
			if ($hasNullable || $typeStart < 0) {
				continue;
			}
			$lt = strtolower($typeText);
			if ($lt === 'mixed' || $lt === 'null' || strpos($lt, '|') !== false) {
				continue;
			}
			$toks[$typeStart] = is_array($toks[$typeStart]) ? [$toks[$typeStart][0], '?' . $toks[$typeStart][1], $toks[$typeStart][2]] : '?' . $toks[$typeStart];
			$inc('nullable_param');
		}
	}

	$out = '';
	foreach ($toks as $t) {
		$out .= tokText($t);
	}
	return $out;
}
