#!/usr/bin/php
<?php
	/*This file will update a file in the Deploys Database. Everytime a VM pushes a new version with some new feature, this 
	 * fille will update a json file to use the new version of the file (1.0, 2.0, 3.0, .etc) as well as the previous version.
	 * If there is a need to revert, the file will also update the current version to be the previous version. The previous version field 
	 * will then be updated manually. */
	require_once __DIR__."/../lib/rabbitMQLib.inc";

	$filepath="/home/laa55-scp-server/Deploys/";
	$datestr=date("Y/m/d H:i:s").": ";

	/* Updates the update field in the Versions json file. Does NOT send new version
		* System needs to be one of the valid JSON names */
	function NewUpdate($versionName,$system){ 
		global $filedb;
		global $datestr;

		/*Change... does something idk*/
		$data=json_decode(file_get_contents("/home/laa55-scp-server/Deploys/Versions.json"),true);		

                //$data=json_decode($filedb,true);

		$data[$system]["Update Version File"]=$versionName;

		$new=json_encode($data);

		file_put_contents("/home/laa55-scp-server/Deploys/Versions.json",$new);
	}
	
	//Updates the JSON file. Does NOT send an update file
	function UpdateCurrentVersion($system){ 
		$data=json_decode(file_get_contents("/home/laa55-scp-server/Deploys/Versions.json"),true);

		$current=$data[$system]["Current Version File"];
		$data[$system]["Current Version File"]=$data[$system]["Update Version File"];
		$data[$system]["Previous Version File"]=$current;
		
		$new=json_encode($data);

		$flag=file_put_contents("/home/laa55-scp-server/Deploys/Versions.json",$new);
		
		if(!$flag){ 
			return $flag;
		}
		return true;
	}

	function GetNewUpdate($system){ 
		global $datestr;
		$data=json_decode(file_get_contents("/home/laa55-scp-server/Deploys/Versions.json"),true);

		$update=$data[$system]["Update Version File"];


		$destination="/home/laa55-scp-server/Deploys/$system/$update";

		return array("success"=>true, "Message"=>"Database Updated","File Path"=> $destination);
	}

	/*Will overwrite previous version */
	function RevertPrevious($system){ 
		$data=json_decode(file_get_contents("/home/laa55-scp-server/Deploys/Versions.json"),true);

		$data[$system]["Current Version File"]=$data[$system]["Previous Version File"];

		$new=json_encode($data);

		$flag=file_put_contents("/home/laa55-scp-server/Deploys/Versions.json",$new);
/*
		if(!$flag){ 
			return false;
		}
		return true;*/
	}

	function GetPreviousVersion($system){ 
		global $filedb;
		global $datestr;
		global $filepath;
		$data=json_decode(file_get_contents("/home/laa55-scp-server/Deploys/Versions.json"),true);

		$prev=$data[$system]["Previous Version File"];

		//exec("scp /home/laa55-scp-server/Deploys/$system/$previous $username@$ip:$directory",$output,$flag);

	//	$flag=RevertPrevious($system);

		$file="/home/laa55-scp-server/Deploys/$system/$prev";
/*
		if(!$flag){ 
			$msg=$datestr."COULD NOT UPDATE JSON";
			error_log($msg,3,"/home/laa55-scp-server/WebsiteLogs/SCP.log");
			return array("success"=>false,"Message"=>"Could Not update JSON File. Please update it manually");
		}*/
		return array("success"=>true,"Message"=>"Sucessfully reverted","File Path"=>$file);
	}

	function read(){
		/*laa55 12/7/2026: This function will read from the json file in the deploys directory, and then delete the file.
			* Hopefully, this fixes any issues with the file reads being incorrect. */
		$json=file_get_contents("/home/laa55-scp-server/Deploys/Versions.json");

		$jason=json_decode($json,true);

		return $jason;
	}

	function write($content){ 
		$json=json_encode($content);

		exec("touch /home/laa55-scp-server/Deploys/temp.json",$output,$code);

		file_put_contents("/home/laa55-scp-server/Deploys/temp.json",$json);

		rename("/home/laa55-scp-server/Deploys/temp.json","/home/laa55-scp-server/Deploys/Version.json");
	}

?>
