<?php 
session_start();
require_once("../shared/shared_files.php");
$FormNo=$_REQUEST['FormNo'];
$UniqId=$_REQUEST['UniqId'];
//FormNo=1541&UniqId=245c7a205721ede

if(PARAM_CONFIG_MODE=="MUHS")
{
	require ("stu_enrollement_pdf_muhs.php");
}
elseif(PARAM_CONFIG_MODE=="AHS")
{
	require("stu_enrollement_pdf_asam.php");
}
?>