<?
require_once("../shared/shared_files.php");
extract($_POST);
$Id=$_REQUEST['Id'];
$role_id=$_SESSION['UsrRoleId'];
$TId= $_SESSION['TeacherId'];
if(isset($_SESSION['CgId'])){ $CgId=$_SESSION['CgId']; }
if(isset($_SESSION['CfFcId'])){ $CfFcId=$_SESSION['CfFcId']; }
if(isset($_SESSION['login_id'])){ $login_id=$_SESSION['login_id']; }


if($_REQUEST['spcl_value']=='ShowTbl')
{
    ?><script>$(".abc").show();</script><?
    include("THChangeEvalTbl.php");
}

?>