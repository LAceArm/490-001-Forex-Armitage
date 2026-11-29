#!/usr/bin/php
<?php 
	/* laa55 11/29/26
	 * First bit of work I've done since Thanksgiving. This file is a linker. Essentially, to make the Versioning Deployment system work, we'll
	 * use symbolic links. Using Systemd means we have to define an Executable and a WorkingDirectory. Both of these will be defined, but the 
	 * trick is both will be symbolic links. Whenever there is a new version, the linker will be called. What it will do is it will get the 
	 * directory where the new version is stored and make symbolic links to the Working Directory*/

	if(!isset($argv[1])){ 
		echo "MISSING WORKING DIRECTORY".PHP_EOL;
		exit;
	}
	else{ 
		$workingdir=$argv[1]; //The file in Systemd
	}
	if(!isset($argv[2])){
		echo "MISSING LINKING DIRECTORY".PHP_EOL;
		exit;
	}
	else{
		$linkingdir=$argv[2]; //The file that has the new version
	} 

	$command="ls";
	$todo=$command." ".$linkingdir;

	exec($todo,$output,$canary);

	if($canary !==0){ 
		echo "SOMETHING WENT WRONG: ".$output;
		exit;
	}
	foreach($output as $file){
		$todo="ln -s -f ".$linkingdir."/".$file." ".$workingdir."/"$file;
		exec($todo,$output,$canary);
		if($canary !== 0){ 
			echo "SOMETHING WENT WRONG: ".$output;
			exit;
		}
		echo "Creating Link for $file".PHP_EOL;	
	}

	
?>
