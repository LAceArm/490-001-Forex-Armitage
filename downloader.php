#!/usr/bin/php
<?php 
/* laa55 11/30/2025 
 * 	This file will call one of two functions to retrieve the relevant version. User input will determine the System Name and whether the version is the update or the previous one.
 * */
	require_once __DIR__."/change_version.php";
	
	$exchange=readline("Update or Revert?: ");
	echo PHP_EOL;
	if($exchange === "Update"){ 
		echo "Which System is this?".PHP_EOL;
		echo "Enter 1 for FrontEnd QA, 2 for FrontEnd Production,3 for Backend QA, 
			4 for Back End Production, 5 for DMZ QA, and 6 for DMZ Produciton\n";
		$sys=(int)readline("Enter the number: ");
		echo PHP_EOL;
		switch ($sys){ 
			case 1:
				$filepath=request_update("FrontEndQualityAssurance");
				break;
			case 2:
				$filepath=request_update("FrontEndProduction");
				break;
			case 3:
				$filepath=request_update("BackEndQualityAssurance");
				break;
			case 4:
				$filepath=request_update("BackEndProduction");
				break;
			case 5:
				$filepath=request_update("DMZQualityAssurance");
				break;
			case 6:	
				$filepath=request_update("DMZProduction");
				break;
			default:
				echo "Invalid operation\n";
				exit;	
		}
		$todo="scp laa55-scp-server@deploy:$filepath";
		exec($todo,$output,$canary);
		if($canary !==0){ 
			echo "Something went wrong: ".$output.PHP_EOL;
			exit;
		}
		echo "New tar ball has been successfully copied. Name should be $filepath. Please deball and link now.".PHP_EOL;
		exit;	
	}
	else if ($exchange==="Revert") { 

		echo "Which System is this?".PHP_EOL;
		echo "Enter 1 for FrontEnd QA, 2 for FrontEnd Production,3 for Backend QA, 
			4 for Back End Production, 5 for DMZ QA, and 6 for DMZ Produciton\n";
		$sys=(int)readline("Enter the number: ");
		echo PHP_EOL;
		switch ($sys){ 
			case 1:
				$filepath=revert_previous("FrontEndQualityAssurance");
				break;
			case 2:
				$filepath=revert_previous("FrontEndProduction");
				break;
			case 3:
				$filepath=revert_previous("BackEndQualityAssurance");
				break;
			case 4:
				$filepath=revert_previous("BackEndProduction");
				break;
			case 5:
				$filepath=revert_previous("DMZQualityAssurance");
				break;
			case 6:	
				$filepath=revert_previous("DMZProduction");
				break;
			default:
				echo "Invalid operation\n";
				exit;	
		}
		$todo="scp laa55-scp-server@deploy:$filepath";
		exec($todo,$output,$canary);
		if($canary !==0){ 
			echo "Something went wrong: ".$output.PHP_EOL;
			exit;
		}
		echo "New tar ball has been successfully copied. Name should be $filepath. Please deball and link now.".PHP_EOL;
	}
	else{ 
		echo "Unknown operation".PHP_EOL;
		exit;
	}
?>

