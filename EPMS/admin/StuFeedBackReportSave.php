<?
session_start();
$login_id=$_SESSION['login_id'];
date_default_timezone_set('Asia/Kolkata');
$TimeStamp=date('Y-m-d h:i:sa');
require_once("../shared/shared_files.php");

extract($_POST);
$del_id=$_REQUEST['del_id'];

?><script>$(".abc").hide();</script><?

if($_GET['spcl_value']=='Session')
{
    ?><script>$(".abc").hide();</script><?
    $ArrBlank=["ExmId", "sel_center", "sel_faculty", "sel_course", "sel_branch", "EmId","Gri_HType","Gri_SHType"];
    foreach($ArrBlank as $Element)
    {
        ?><script>$("#<?echo $Element;?>").val("");</script><?
    }

    select_exm_def("1","1",$size,"form-control input-sm",$disabled,$condition,'ajax_combo3("StuFeedBackReportSave.php","#StuFeedBackRpt","#DivCenter","",".body_overlay","Examination")',"","1");
}
elseif($_GET['spcl_value']=='Examination')
{
    ?><script>$(".abc").hide();</script><?
    $ArrBlank=["sel_faculty", "sel_course", "sel_branch", "EmId","Gri_HType","Gri_SHType"];
    foreach($ArrBlank as $Element)
    {
        ?><script>$("#<?echo $Element;?>").val("");</script><?
    }

    select_faculty("","1","","","form-control input-sm",$disabled,'ajax_combo3("StuFeedBackReportSave.php","#StuFeedBackRpt","#DivCourse","",".body_overlay","Faculty")',"","","","1");
}
elseif($_GET['spcl_value']=='Faculty')
{
    ?><script>$(".abc").hide();</script><?
    $ArrBlank=["sel_course", "sel_branch", "EmId","Gri_HType","Gri_SHType"];
    foreach($ArrBlank as $Element)
    {
        ?><script>$("#<?echo $Element;?>").val("");</script><?
    }

    select_course("","1","0","","form-control input-sm",$disabled,'ajax_combo3("StuFeedBackReportSave.php","#StuFeedBackRpt","#DivBranch","",".body_overlay","Course")',"","","","1");
}
elseif($_GET['spcl_value']=='Course')
{
    ?><script>$(".abc").hide();</script><?
    $ArrBlank=["sel_branch", "EmId"];
    foreach($ArrBlank as $Element)
    {
        ?><script>$("#<?echo $Element;?>").val("");</script><?
    }

    select_branch("1","","0","form-control input-sm",$disabled,"",'ajax_combo3("StuFeedBackReportSave.php","#StuFeedBackRpt","#DivExam","",".body_overlay","Branch")',"","1");
}
elseif($_GET['spcl_value']=='Branch')
{
    ?><script>$(".abc").hide();</script><?
    $ArrBlank=["EmId","Gri_HType","Gri_SHType"];
    foreach($ArrBlank as $Element)
    {
        ?><script>$("#<?echo $Element;?>").val("");</script><?
    }

    select_exam("1","","","form-control input-sm","","",'ajax_combo3("StuFeedBackReportSave.php","#StuFeedBackRpt","#DivGriHType","",".body_overlay","Exam")',"","","","1");
}
elseif($_GET['spcl_value']=='Exam')
{
    ?><script>$(".abc").hide();</script><?
    $ArrBlank=["Gri_HType","Gri_SHType"];
    foreach($ArrBlank as $Element)
    {
        ?><script>$("#<?echo $Element;?>").val("");</script><?
    }
    SelectCodes($condition,"1","form-control input-sm","Gri_HType",'ajax_combo3("StuFeedBackReportSave.php","#StuFeedBackRpt","#DivGriSHType","",".body_overlay","GriHeadType")',"1","Head Type Of Feedback","GR_HTYPE","","");

}
elseif ($_REQUEST['spcl_value']=='GriHeadType') 
{
    $ArrBlank=["Gri_SHType"];
    foreach($ArrBlank as $Element)
    {
        ?><script>$("#<?echo $Element;?>").val("");</script><?
    }
	$CdSpFlag = get_val("select CdCode from codes where CdType='GR_HTYPE' and CdId='$Gri_HType' limit 1","CdCode");
	$condition = " and CdSpFlag='$CdSpFlag'";
	SelectCodes($condition,"1","form-control input-sm","Gri_SHType",'ajax_combo3("StuFeedBackReportSave.php","#StuFeedBackRpt","#ShowList","",".body_overlay","ShowGrivList")',"1","Sub Type Of Feedback","GR_SHTYPE","","");
	$condition= '';
}
elseif($_GET['spcl_value']=='ShowGrivList')
{ 
    ?>
        <script>$(".abc").show();</script>
        <script>$("#Entpdf").prop("disabled", false);</script>
    <?
    require_once("StuFeedBackReportTbl.php");
}
?>