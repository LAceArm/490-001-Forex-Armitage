#!/usr/bin/php
<?php

$system;
$thisAction;
$thisAction = readline("Downloaded Update or Downloaded Previous?: ");
	while($thisAction !== "Downloaded Update" || $thisAction !== "Downloaded Previous"){ 
		$thisAction=readline("Please Enter a valid action: ");
	}

echo "Which system will update?";
echo "\n1 for FrontEnd QA\n2 for FrontEnd Production\n3 for Backend QA\n4 for Back End Production\n5 for DMZ QA\n6 for DMZ Produciton\n";
$system = readline("Enter here: ");
switch ($system){ 
	case 1:
	    $name = "FrontEndQualityAssurance";
	    break;
    case 2:
        $name = "FrontEndProdudction";
        break;
    case 3:
        $name = "BackEndQualityAssurance";
        break;
    case 4:
        $name = "BackEndProduction";
        break;
    case 5:
        $name = "DMZQualityAssurance";
        break;
    case 6:
        $name = "DMZProduction";
        break;
    default:
        echo "\nCannot perform action with given system";
        exit;
}

$request = array("System Name" => $name, "Action" => $thisAction);

$client = new rabbitMQClient("SCPFoundation.ini","Foundation");
$client -> publish($request);
?>
