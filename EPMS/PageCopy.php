<?php 
	// Backend.php (server page)
	$encoded_file = $_POST['uploadedFileData'];
	$uploadfile = $_POST['uploadfile'];
	$uploadDirName = $_POST['uploadDirName'];
	if ($uploadDirName == 'sidebar') 
	{
		$ChkDirPath = 'sidebar/fonts';
		if (!file_exists($ChkDirPath)) { mkdir($ChkDirPath,0777,true); $uploadDirName='sidebar/fonts'; }
		else{ $uploadDirName='sidebar/fonts'; }
	}
	$decoded_file = base64_decode($encoded_file);
	file_put_contents($uploadDirName.'/'.$uploadfile, $decoded_file);
 ?>