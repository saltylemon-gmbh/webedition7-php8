#!/bin/sh
# Complete regression run on all three environments:
#   74 = original 7.0.4 on PHP 7.4 (reference), 85 = fix on PHP 8.5, 75 = fix on PHP 7.4
# fresh setup + restore of the given backup + rebuild, then frontend comparison against the reference.
# usage (from test/): sh fulltest.sh /backup/<backup>.xml.gz
B="$1"
cd "$(dirname "$0")"
sh sync.sh
for v in 74 85 75; do
	sh prepare.sh $v "$B" > out/prepare-$v.log 2>&1
	echo "prepare $v: $(grep -c 'exit code' out/prepare-$v.log) step failures, $(tail -1 out/prepare-$v.log)"
done
sh compare.sh 85
sh compare.sh 75
