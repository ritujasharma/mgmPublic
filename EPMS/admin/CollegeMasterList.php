<?
$ShowHeader='1';
$ShowFooter='1';
require_once("../shared/shared_files.php");

if(COLLEGE_MASTER_MODE=='HELATH_SCIENCE')
{
    include('CollegeMasterList1.php');
}
elseif(COLLEGE_MASTER_MODE=='TECHNICAL')
{
    include('CollegeMasterList2.php');
}
?>