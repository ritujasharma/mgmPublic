<?
require_once("../shared/shared_files.php");
$login_id=$_SESSION['login_id'];
date_default_timezone_set('Asia/Kolkata');
$TimeStamp=date('Y-m-d h:i:sa');
extract($_POST);
?><script>$("#Entpdf").prop("disabled", true);</script><?
if($_GET['spcl_value']=='Session')
{

    select_exm_def("1","1",$size,"form-control input-sm",$disabled,$condition,'ajax_combo3("StatReportSave.php","#StatRpt","#ShowList","",".body_overlay","Examination")',"","1");
}
elseif($_GET['spcl_value']=='Examination')
{
    /* ?><script>ajax_combo3("StatReportSave.php","#StatRpt","#ShowList","",".body_overlay","ShowList");</script><? */
    ?><script>$("#Entpdf").prop("disabled", false);</script><?
   
    if(PARAM_CONFIG_MODE=="MU")
    {
        require_once("StatReportTblMU.php");
    }
    else
    {
        require_once("StatReportTbl.php");
    }
}
/* elseif($_GET['spcl_value']=='ShowList')
{ 
    
} */
?>