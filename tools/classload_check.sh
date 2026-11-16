#!/bin/sh
# Driver for classload_check.php (run inside the PHP container). Restarts after fatal errors.
# usage: sh classload_check.sh <docroot> <outdir>
ROOT="$1"; OUT="$2"; T="$(dirname "$0")"
mkdir -p "$OUT"
php "$T/classload_check.php" list "$ROOT/webEdition" | sort -t '	' -k1,1 -u > "$OUT/classes.txt"
cp "$OUT/classes.txt" "$OUT/todo.txt"
: > "$OUT/result.txt"; : > "$OUT/fatals.txt"
while [ -s "$OUT/todo.txt" ]; do
	php -d memory_limit=1G "$T/classload_check.php" check "$ROOT" < "$OUT/todo.txt" > "$OUT/run.out" 2> "$OUT/run.err"
	cat "$OUT/run.out" >> "$OUT/result.txt"
	grep -q "^BOOTED" "$OUT/run.out" || { echo "bootstrap failed:"; cat "$OUT/run.err" "$OUT/run.out" | head -20; exit 1; }
	last=$(grep "^TRY" "$OUT/run.out" | tail -1 | cut -f2)
	if grep -q "^LOADED	$last\$" "$OUT/run.out"; then break; fi
	# fatal while loading $last
	printf '%s\t%s\n' "$last" "$(grep '^FATAL' "$OUT/run.out" | tail -1 | cut -f2-)" >> "$OUT/fatals.txt"
	n=$(grep -n -F "$last	" "$OUT/todo.txt" | head -1 | cut -d: -f1)
	[ -n "$n" ] || { echo "cannot find $last in todo"; exit 1; }
	tail -n +"$((n + 1))" "$OUT/todo.txt" > "$OUT/todo2.txt" && mv "$OUT/todo2.txt" "$OUT/todo.txt"
done
echo "classes: $(wc -l < "$OUT/classes.txt")  fatals: $(wc -l < "$OUT/fatals.txt")  diags: $(grep -c '^DIAG' "$OUT/result.txt")  throws: $(grep -c '^THROW' "$OUT/result.txt")"
