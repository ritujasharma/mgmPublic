<?
require_once("../shared/shared_files.php");
$login_id=$_SESSION['login_id'];
date_default_timezone_set('Asia/Kolkata');
$TimeStamp=date('Y-m-d h:i:sa');
extract($_POST);
?><script>$("#Entpdf").prop("disabled", true);</script><?
if($_GET['spcl_value']=='Session')
{

    select_exm_def("1","1",$size,"form-control input-sm",$disabled,$condition,'ajax_combo3("GradeStatReportSave.php","#GrdStatRpt","#Faculty","",".body_overlay","Examination")',"","1");
}
elseif($_GET['spcl_value']=='Examination')
{
    /* ?><script>ajax_combo3("GradeStatReportSave.php","#GrdStatRpt","#ShowList","",".body_overlay","ShowList");</script><? */
    select_faculty("","1","","","form-control input-sm",$disabled,'ajax_combo3("GradeStatReportSave.php","#GrdStatRpt","#College","",".body_overlay","Faculty")');
}
elseif($_GET['spcl_value']=='Faculty')
{
    select_college("1","","","form-control input-sm chosen",$disabled,"","",'ajax_combo3("GradeStatReportSave.php","#GrdStatRpt","#ShowList","",".body_overlay","ShowList")');
    /*  ?><script>ajax_combo3("GradeStatReportSave.php","#GrdStatRpt","#ShowList","",".body_overlay","ShowList");</script><? */ 
}
elseif($_GET['spcl_value']=='ShowList')
{ 
    echo "hi";
 /*    ?><script>$("#Entpdf").prop("disabled", false);</script><? */
    //require_once("GradeStatReportTbl.php");
}
?>