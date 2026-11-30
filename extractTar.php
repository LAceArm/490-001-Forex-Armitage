#!usr/bin/env php
<?php 

require_once __DIR__."/change_version.php";

//deballing time
$tarName;
$endDir;

//get cli arguments and put them in variables to be used;
//tar file to extract
if ($argv[1]){
    echo "\nTrying to extract from " . $argv[1];
    $tarName = $argv[1];
} else {
    echo "\nMust specify where to extract from";
    exit;
}
//directory to extract to
if ($argv[2]){
    echo "\nExtracting to " . $argv[2];
    $endDir = " -C " . $argv[2];
}

if ($argv[3]){
    if ($argv[3] == "update"){
        echo "\nUpdating...";
    } else if ($argv[3] == "revert"){
        echo "\nReverting...";
    } else {
        echo "\nMust include valid method of change. update or revert";
        exit;
    }
} else {
    echo "\nMust include method of change. update or revert";
    exit;
}

$doThis = "tar -xvf " . $tarName;

if (isset($endDir)){
    $doThis .= $endDir;
}

exec($doThis, $output, $result);
echo "\nAfter tar status $result\n";

?>