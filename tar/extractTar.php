#!/usr/bin/php
<?php 

//deballing time
$tarName;
$endDir;

//get cli arguments and put them in variables to be used;
//tar file to extract

$tarName=readline("Enter an archive to extract from: ");

exec("tar -tf $tarName &> /dev/null",$output,$canary);

if(empty($output)){
	echo "Bad archive".PHP_EOL;
	exit;
}

$directory=readline("Enter the name of the directory where this will be deballed: ");

$doThis = "tar -xvf " . $tarName  . " -C $directory";

exec($doThis, $output, $result);
echo "\nAfter tar status $result\n";

?>
