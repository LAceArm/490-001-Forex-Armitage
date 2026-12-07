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

$endDir=readline("Enter where the archive will be extracted to: ");

$doThis = "tar -xvf " . $tarName  . " -C ".$endDir;

exec($doThis, $output, $result);
echo "\nAfter tar status $result\n";

?>
