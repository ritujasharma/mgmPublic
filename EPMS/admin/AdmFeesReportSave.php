<?
session_start();
$login_id=$_SESSION['login_id'];
date_default_timezone_set('Asia/Kolkata');
$TimeStamp=date('Y-m-d h:i:sa');
require_once("../shared/shared_files.php");
extract($_POST);
if($_SESSION['CgId']!='')
{
    $sel_college=$_SESSION['CgId'];
}
if($_REQUEST['spcl_value']=='Session')
{
	?> <script type="text/javascript"> $('#excel').prop('disabled',true);$('#ShowData').hide(); </script> <?php
    $ArrBlank=["ExmId","sel_faculty","sel_course"];
    foreach($ArrBlank as $Element)
    {
        ?><script>$("#<?echo $Element;?>").val("");</script><?
    }
    select_exm_def("1",$required,$size,"form-control input-sm",$disabled,$condition,'ajax_combo3("AdmFeesReportSave.php","#AdmFeesRpt","#TdFaculty","",".body_overlay","Faculty")','','1');
    exit();
}
elseif($_REQUEST['spcl_value']=='Faculty')
{
	?> <script type="text/javascript"> $('#excel').prop('disabled',true);$('#ShowData').hide(); </script> <?php
    $ArrBlank=["sel_faculty","sel_course"];
    foreach($ArrBlank as $Element)
    {
        ?><script>$("#<?echo $Element;?>").val("");</script><?
    }
    select_faculty("","1","","","form-control input-sm",$disabled,'ajax_combo3("AdmFeesReportSave.php","#AdmFeesRpt","#TdCourse","",".body_overlay","Course")',"","","","1");
}
elseif($_REQUEST['spcl_value']=='Course')
{
	?> <script type="text/javascript"> $('#excel').prop('disabled',true);$('#ShowData').hide(); </script> <?php
    $ArrBlank=["sel_course"];
    foreach($ArrBlank as $Element)
    {
        ?><script>$("#<?echo $Element;?>").val("");</script><?
    }
    select_course("","1","0","","chosen form-control input-sm",$disabled,'ajax_combo3("AdmFeesReportSave.php","#AdmFeesRpt","#ShowData","",".body_overlay")','','','','1'); 
}
elseif($_REQUEST['spcl_value']=='ShowData')
{
    $ArrBlank=["sel_session","ExmId","sel_faculty","sel_course"];

    foreach($ArrBlank as $key => $Element)
    {
    	if ($$Element=='')
    	{
            ?> <script type="text/javascript"> $('#excel').prop('disabled',true);$('#ShowData').hide(); </script> <?php
    		new_alert('fa fa-warning', 'WARNING', 'Please Select All Fields..!', 'Red', 'close','','','',$Element);
        	exit();
    	}
    }
    ?> <script type="text/javascript"> $('#excel').prop('disabled',false);$('#ShowData').show(); </script> <?php
    include("AdmFeesReportTbl.php");
}
?>