#!/usr/bin/php
<?php

$doThis;
$addDirs = "";
$verID;
$tarName;

$tarName=readline("What will the name of the tarball be?: ");
$tarName.=".tar.gz";

$folder=readline("Which directory will be compressed?: ");

//assign variable with universal cli command to
// -czf c creates new archive, f uses next provided string as archive file name, z compressses with GZip
$doThis = "tar -czf " . $tarName;

//lists all directories within current directory and adds name to an array
exec("ls $folder",$lsOutput, $result);

//laa55 12/4/26: During testing, the original, code, as written, developed unusable results. Essentially, when you fed an absolute path to a folder
//into the tar, the tar would compress *everything*, including the folders. This isn't what I want exactly. So I implemented a simple solution: 
//copy every file in the other folder into whatever directory this file is in, compress it, then remove the files from the working directory.
foreach ($lsOutput as $directory){
    $path=$folder."/".$directory;
    exec("cp $path ./",$out,$code);

    $doThis.=" ".$directory;
}


//executes the command made above, assigns the output of the command, and assigns the status/result
exec($doThis, $output, $result);

//Delete all temporarily copied files
foreach($lsOutput as $file){ 
	exec("rm $file",$output,$code);
}

echo "\nAfter tar status $result\n";
?>
