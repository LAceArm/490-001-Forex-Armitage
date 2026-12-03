#!/usr/bin/php
<?php 
/* laa55 12/3/26
 * After yesterday's testing, I came to the conclusion that 5 scripts that do the same thing is not optimal. This is probably obvious, but 
 * it wasn't to me when I started working on this. Instead of the Command Line arguments of previous send ball scripts, this one uses php readline. 
 * */
	require_once __DIR__."/db/lib/rabbitMQLib.inc";

	$filepath=readline("Enter the absolute directory to the tar ball:");

	$filename=readline("Enter the name of the tar ball: ");

	echo "What Machine is getting the Ball?: ".PHP_EOL;

	echo "Enter 1 for BackEnd QA" . PHP_EOL;
	echo "Enter 2 for BackEnd Production".PHP_EOL;
	echo "Enter 3 for FrontEnd QA".PHP_EOL;
	echo "Enter 4 for FrontEnd Production".PHP_EOL;
	echo "Enter 5 for DMZ QA".PHP_EOL;
	echo "Enter 6 for DMZ Production".PHP_EOL;

	$option=(int)readline();
	
	switch($option){
		case 1:
			$system="BackEndQualityAssurance";
			break;
		case 2:
			$system="BackEndProduction";
			break;
		case 3:
			$system="FrontEndQualityAssurance";
			break;
		case 4:
			$system="FrontEndProduction";
			break;
		case 5:
			$system="DMZQualityAssurance";
			break;
		case 6:
			$system="DMZProduction";
			break;
		default:
			echo "Invalid Operation".PHP_EOL;
			exit;	
	}

	exec("scp $filepath laa55-scp-server@deploy:/home/laa55-scp-server/Deploys/$system/",$output,$canary);
	if($canary !== 0){ 
		echo "Something went wrong:".PHP_EOL;
		var_dump($output);
		exit;
	}
	$client=new rabbitMQClient('SCPFoundation.ini','Foundation');
	$message=array("action"=>"New Update","System Name"=>$system,"Version Name"=>$filename);
	
	$client->publish($message);
?>
