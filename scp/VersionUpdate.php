#!/usr/bin/php
<?php
	/*This file will update a file in the Deploys Database. Everytime a VM pushes a new version with some new feature, this 
	 * fille will update a json file to use the new version of the file (1.0, 2.0, 3.0, .etc) as well as the previous version.
	 * If there is a need to revert, the file will also update the current version to be the previous version. The previous version field 
	 * will then be updated manually. */
	require_once __DIR__."/../lib/rabbitMQLib.inc";

	$datestr=date("Y/m/d H:i:s").": ";

	/* Updates the update field in the Versions json file. Does NOT send new version
		* System needs to be one of the valid JSON names */
	function NewUpdate($versionName,$system){ 
		global $filedb;
		global $datestr;

		/*Change... does something idk*/
		$data=read();


		$data[$system]["Update Version File"]=$versionName;

		write($data);
	}
	
	//Updates the JSON file. Does NOT send an update file
	function UpdateCurrentVersion($system){ 
		$data=read();

		$current=$data[$system]["Current Version File"];
		$data[$system]["Current Version File"]=$data[$system]["Update Version File"];
		$data[$system]["Previous Version File"]=$current;
		
		write($data);
		return true;
	}

	function GetNewUpdate($system){ 
		global $datestr;
		$data=read();

		$update=$data[$system]["Update Version File"];


		$destination="/home/laa55-scp-server/Deploys/$system/$update";

		return array("success"=>true, "Message"=>"Database Updated","File Path"=> $destination);
	}

	/*Will overwrite previous version */
	function RevertPrevious($system){ 
		$data=read();

		$data[$system]["Current Version File"]=$data[$system]["Previous Version File"];

		write($data);
	}

	function GetPreviousVersion($system){ 
		global $filedb;
		global $datestr;
		global $filepath;
		$data=read();
		$prev=$data[$system]["Previous Version File"];
		$file="/home/laa55-scp-server/Deploys/$system/$prev";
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
		exec("rm /home/laa55-scp-server/Deploys/Versions.json",$output,$code);

		file_put_contents("/home/laa55-scp-server/Deploys/temp.json",$json);

		rename("/home/laa55-scp-server/Deploys/temp.json","/home/laa55-scp-server/Deploys/Versions.json");
	}

?>
