<?
require_once("../shared/shared_files.php");
$login_id=$_SESSION['login_id'];
date_default_timezone_set('Asia/Kolkata');
$TimeStamp=date('Y-m-d h:i:sa');
extract($_POST);

if($_GET['spcl_value']=='Session')
{
    //echo "hi";
    require_once("AdmsnExamntionRsltTbl.php");

}
?>