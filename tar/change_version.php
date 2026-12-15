#!/usr/bin/php 
<?php
	require_once __DIR__."/../lib/rabbitMQLib.inc"; #Not a permanent solution
	function request_update($system){
		$requestor=new rabbitMQClient("SCPFoundation.ini","Foundation");
		
		$request=array("System Name"=>$system,"action" => "Get New Update");

		$response=$requestor->send_request($request);

		if(!$response["success"]){ 
			return false;
		}
		return $response["File Path"];
	}


	function revert_previous($system){ 
		$requestor=new rabbitMQClient("SCPFoundation.ini","Foundation");

		$request=array("System Name" => $system,"action"=>"Get Previous Version");

		$response=$requestor->send_request($request);

		if(!$response["success"]){ 
			return false;
		}
		return $response["File Path"];
	}
?>
