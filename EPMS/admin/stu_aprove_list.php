<?php
$ShowHeader='1';
$ShowFooter='1';
require_once("../shared/shared_files.php");

if(COLLEGE_MASTER_MODE=="TECHNICAL")
{
	include 'stu_aprove_list_tech.php';
}
if(COLLEGE_MASTER_MODE=="HELATH_SCIENCE")
{
	include 'stu_aprove_list_healthscience.php';
}