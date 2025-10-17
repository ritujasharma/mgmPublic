<?php
$ShowHeader='1';
$ShowFooter='1';
require_once("../shared/shared_files.php");
$fact_login=$_SESSION['froleid'];
$scrut_login=$_SESSION['scroleid'];
$hod_login=$_SESSION['hroleid'];
$disabled1="disabled";

if(PARAM_CONFIG_MODE=="MUHS")
{
	require("course_admission_reportHlthSci.php");
}
else
{
	require("course_admission_reportTech.php");
}