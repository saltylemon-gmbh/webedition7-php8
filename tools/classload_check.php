<?php
/**
 * Loads every class/interface/trait of a webEdition installation through the autoloader to surface
 * errors that only appear when classes are linked (e.g. incompatible method signatures, which are
 * fatal since PHP 8.0, or tentative return type deprecations).
 *
 * Run inside the webEdition docroot (CLI):
 *   php classload_check.php list  <webEdition dir>          -> prints all declared class names (one per line)
 *   php classload_check.php check <docroot> < names.txt      -> loads them, prints "LOADED <name>" per class
 * Use tools/classload_check.sh as driver: it restarts after a fatal error with the remaining classes.
 */
if($argv[1] === 'list'){
	$it = new RecursiveIteratorIterator(new RecursiveDirectoryIterator($argv[2], FilesystemIterator::SKIP_DOTS));
	foreach($it as $f){
		if(substr($f, -4) !== '.php' || strpos($f, '/tinymce/') !== false || strpos($f, '/scssphp/oldsrc/') !== false){ // oldsrc: only loaded on PHP < 5.4
			continue;
		}
		$toks = token_get_all(file_get_contents($f));
		$ns = '';
		foreach($toks as $i => $t){
			if(!is_array($t)){
				continue;
			}
			if($t[0] === T_NAMESPACE){
				$ns = '';
				for($j = $i + 1; isset($toks[$j]) && $toks[$j] !== ';' && $toks[$j] !== '{'; $j++){
					if(is_array($toks[$j]) && in_array($toks[$j][0], [T_STRING, T_NAME_QUALIFIED, T_NS_SEPARATOR], true)){
						$ns .= $toks[$j][1];
					}
				}
				$ns = $ns ? $ns . '\\' : '';
			}
			if(in_array($t[0], [T_CLASS, T_INTERFACE, T_TRAIT], true)){
				$prev = $toks[$i - 1] ?? null;
				$pp = $toks[$i - 2] ?? null;
				if((is_array($pp) && $pp[0] === T_DOUBLE_COLON) || (is_array($prev) && $prev[0] === T_DOUBLE_COLON) || (is_array($pp) && $pp[0] === T_NEW)){
					continue; // Foo::class or new class
				}
				for($j = $i + 1; isset($toks[$j]); $j++){
					if(is_array($toks[$j]) && $toks[$j][0] === T_STRING){
						echo $ns . $toks[$j][1], "\t", $f, "\n";
						break;
					}
					if(!is_array($toks[$j]) || $toks[$j][0] !== T_WHITESPACE){
						break;
					}
				}
			}
		}
	}
	exit(0);
}

// check mode: bootstrap webEdition like the CLI scripts do
$_SERVER['DOCUMENT_ROOT'] = $argv[2];
$_SERVER['SERVER_NAME'] = 'localhost';
$_SERVER['SCRIPT_NAME'] = '/webEdition/cli/check.php';
error_reporting(E_ALL);
ini_set('display_errors', 'stderr');
require_once($_SERVER['DOCUMENT_ROOT'] . '/webEdition/we/include/we_error_handler.inc.php');
restore_error_handler();
set_error_handler(function($no, $str, $file, $line){
	fwrite(STDOUT, "DIAG\t" . $no . "\t" . $str . "\t" . $file . ':' . $line . "\n");
	return true;
});
$_SESSION['perms'] = array('ADMINISTRATOR' => true);
require_once($_SERVER['DOCUMENT_ROOT'] . '/webEdition/we/include/we.inc.php');
restore_exception_handler();
set_error_handler(function($no, $str, $file, $line){
	fwrite(STDOUT, "DIAG\t" . $no . "\t" . $str . "\t" . $file . ':' . $line . "\n");
	return true;
});
// Zend / PEAR classes use the include path
set_include_path(WE_LIB_PATH . PATH_SEPARATOR . WE_LIB_PATH . 'additional/pear/' . PATH_SEPARATOR . get_include_path());
spl_autoload_register(function($c){
	$f = str_replace(array('_', '\\'), '/', $c) . '.php';
	if(stream_resolve_include_path($f)){
		include_once $f;
	}
});

register_shutdown_function(function(){
	$e = error_get_last();
	if($e && in_array($e['type'], array(E_ERROR, E_PARSE, E_CORE_ERROR, E_COMPILE_ERROR), true)){
		echo "FATAL\t", $e['message'], "\t", $e['file'], ':', $e['line'], "\n";
	}
});
ini_set('memory_limit', '1G'); //webEdition lowers the limit during bootstrap
echo "BOOTED\n";
while(($line = fgets(STDIN)) !== false){
	list($name, $file) = explode("\t", trim($line)) + array(1 => '');
	echo "TRY\t", $name, "\n";
	try{
		if(!class_exists($name) && !interface_exists($name) && !trait_exists($name)){
			// not autoloadable: include the declaring file directly (class files only declare classes)
			if($file && is_file($file)){
				ob_start();
				include_once $file;
				ob_end_clean();
			}
		}
	} catch(\Throwable $e){
		echo "THROW\t", get_class($e), "\t", $e->getMessage(), "\t", $e->getFile(), ':', $e->getLine(), "\n";
	}
	echo "LOADED\t", $name, "\n";
}
