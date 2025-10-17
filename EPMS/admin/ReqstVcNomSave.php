<?
session_start();
$login_id=$_SESSION['login_id'];
$m_fac=$_SESSION['fac_id'];
$m_fac=explode(',',$m_fac);
require_once("../shared/shared_files.php");
extract($_POST);
date_default_timezone_set('Asia/Kolkata');
$DefTime=date('Y-m-d h:i:sa');

if($_GET['spcl_value']=='College')
{
    $condition=" where CgId IN (select CgId from CtAdvtMaster where SnNo='$sel_session') and CgId IN (select CgId from Colleges where CfFcId IN ( '" . implode($m_fac, "', '") . "' ))";
    select_college('1','0','','form-control input-sm',$disabled,$condition,$label,'ajax_combo3("ReqstVcNomSave.php","#ReqstVcNom","#AdvtTbl","",".body_overlay","AdvtTbl")');
}

if($_GET['spcl_value']=='AdvtTbl')
{
    require("ReqstVcNomTbl.php");
}