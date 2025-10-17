<?
ob_start();
require_once("../shared/shared_files.php");
$login_id=$_SESSION['login_id'];
date_default_timezone_set('Asia/Kolkata');
$TimeStamp=date('d-m-Y h:i:s A');
extract($_POST);

if ($sel_workflow_type=='2' and PARAM_CONFIG_MODE=='KKSU') 
{
	include("BulkAdmFormKksu.php");
}
elseif ($sel_workflow_type=='2' and PARAM_CONFIG_MODE=='YCMOU') 
{
	include("BulkAdmFormKksu.php");
}
elseif ($sel_workflow_type=='2' and PARAM_CONFIG_MODE=='MUHS') 
{
    include("BulkAdmFormKksu.php");
}
elseif ($sel_workflow_type=='2' and PARAM_CONFIG_MODE=='SUK') 
{
	include("BulkAdmFormKksu.php");
}
elseif($sel_workflow_type=='2' ) 
{
	include("BulkAdmFormKksu.php");
}
elseif($sel_workflow_type=='3' and PARAM_CONFIG_MODE=='KKSU')
{
    include("BulkExmFormKksu.php");
}
elseif($sel_workflow_type=='3' and PARAM_CONFIG_MODE=='YCMOU')
{
    include("BulkExmFormKksu.php");
}
elseif($sel_workflow_type=='3' and PARAM_CONFIG_MODE=='SUK')
{
    include("BulkExmFormKksu.php");
}
elseif($sel_workflow_type=='3' and PARAM_CONFIG_MODE=='SRTMU')
{
    include("BulkExmFormKksu.php");
}
elseif($sel_workflow_type=='3' and PARAM_CONFIG_MODE=='HBSU')
{
    include("BulkExmFormHbsu.php");
}
elseif($sel_workflow_type=='3' and PARAM_CONFIG_MODE=='MU')
{
    include("BulkExmFormMu.php");
}
elseif($sel_workflow_type=='3' and PARAM_CONFIG_MODE=='MUHS')
{
    include("BulkExmFormKksu.php");
}
elseif($sel_workflow_type=='3')
{
    include("BulkExmFormKksu.php");
}
elseif($sel_workflow_type=='5' and PARAM_CONFIG_MODE=='MUHS')
{
    //include("BulkHalTktKksu.php");
    include("BulkHalTkt.php");
}
elseif($sel_workflow_type=='5' and PARAM_CONFIG_MODE!='MUHS')
{
    // include("BulkHalTktHbsu.php");
    include("BulkHalTkt.php"); 
}

elseif(PARAM_CONFIG_MODE=='KKSU')
{
	include("StudWrkFlwListPdf.php");
}
?>