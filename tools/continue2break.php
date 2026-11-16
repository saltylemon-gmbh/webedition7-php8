<?php
/** Reads php -l output (stdin) and replaces "continue" targeting a switch by the equivalent "break" on the reported lines. */
$todo = [];
while (($l = fgets(STDIN)) !== false) {
	if (preg_match('/"continue" targeting switch is equivalent to "(break(?: \d+)?)".* in (\S+) on line (\d+)/', $l, $m)) {
		$todo[$m[2]][(int)$m[3]] = $m[1];
	}
}
foreach ($todo as $file => $lines) {
	$toks = token_get_all(file_get_contents($file));
	$out = '';
	$done = 0;
	foreach ($toks as $i => $t) {
		if (is_array($t) && $t[0] === T_CONTINUE && isset($lines[$t[2]])) {
			// "continue N" -> drop the original level, use the level PHP told us
			$out .= 'break';
			$done++;
			if ($lines[$t[2]] !== 'break') { // "break N"
				$out .= substr($lines[$t[2]], 5);
				// skip original numeric argument
				$j = $i + 1;
				while (isset($toks[$j]) && is_array($toks[$j]) && $toks[$j][0] === T_WHITESPACE) { $j++; }
				if (isset($toks[$j]) && is_array($toks[$j]) && $toks[$j][0] === T_LNUMBER) { $GLOBALS['skip'][$j] = true; }
			}
			continue;
		}
		if (isset($GLOBALS['skip'][$i])) { continue; }
		$out .= is_array($t) ? $t[1] : $t;
	}
	$GLOBALS['skip'] = [];
	file_put_contents($file, $out);
	echo "$file: $done\n";
}
