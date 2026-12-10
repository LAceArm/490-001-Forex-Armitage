#!/usr/bin/php
<?php

/* laa55 12 7 2026: Adding code to copy directories recursively, which could enable the copying of subdirectories. */

$doThis;
$addDirs = "";
$verID;
$tarName;

$tarName=readline("What will the name of the tarball be?: ");
$tarName.=".tar.gz";

$folder=readline("Which directory will be compressed?: ");

$name=readline("What is the name of the directory: ");

//assign variable with universal cli command to
// -czf c creates new archive, f uses next provided string as archive file name, z compressses with GZip
$doThis = "tar -czf " . $tarName;

//laa55 12/4/26: During testing, the original, code, as written, developed unusable results. Essentially, when you fed an absolute path to a folder
//into the tar, the tar would compress *everything*, including the folders. This isn't what I want exactly. So I implemented a simple solution: 
//copy every file in the other folder into whatever directory this file is in, compress it, then remove the files from the working directory.


exec("cp -r $folder ./",$output,$code);

//executes the command made above, assigns the output of the command, and assigns the status/result

$doThis = "tar -czf $tarName $name"

//Delete all temporarily copied files

exec($doThis,$output,$code);

exec("rm -r $name",$output,$code);

echo "\nAfter tar status $result\n";
?>
