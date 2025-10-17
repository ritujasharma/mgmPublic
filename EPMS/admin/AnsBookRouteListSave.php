<?
session_start();
$login_id=$_SESSION['login_id'];
date_default_timezone_set('Asia/Kolkata');
$TimeStamp=date('Y-m-d h:i:sa');
require_once("../shared/shared_files.php");
extract($_POST);

$RecentSnNo=get_val("select max(SnNo) as MaxSnNo from CtAssign_student_th where EntryStat='1' and SnNo<='$sel_session' limit 1","MaxSnNo");
$RecentExmId=get_val("select max(ExmId) as MaxExmId from CtAssign_student_th where EntryStat='1' and SnNo<='$RecentSnNo' and ExmId<='$ExmId' limit 1","MaxExmId");


if($_SESSION['CgCode'])
{
    $CgCode=$_SESSION['CgCode'];
    $sel_college=$_SESSION['CgId'];
    $CenterCondi="select CgId from ". TABLE_ASSIGN_COLLEGE ." where ExmId='$RecentExmId' and EntryStat='1' and CgId='$sel_college' and Centre_type='TH' ";
}
else
{
    $CenterCondi="select CgId from ". TABLE_ASSIGN_COLLEGE ." where ExmId='$RecentExmId' and EntryStat='1' ";
}


if($_REQUEST['spcl_value']=='Session')
{
    ?><script>$(".abc").hide();</script><?
    $ArrBlank=["ExmId"];
    foreach($ArrBlank as $Element)
    {
        ?><script>$("#<?echo $Element;?>").val("");</script><?
    }unset($sel_exam_date);unset($sel_center);
    select_exm_def("1",$required,$size,"form-control input-sm",$disabled,$condition,'ajax_combo3("AnsBookRouteListSave.php","#AnsBookRoutelist","#tdExamDate","",".body_overlay","ExamDate")','','1');
    exit();
}


if($_REQUEST['spcl_value']=='ExamDate')
{
    ?><script>$(".abc").hide();</script><?
    unset($sel_exam_date);unset($sel_center);
    select_ExamDate("1",$required,$size,"multiselect-ui form-control input-sm",$disabled,"where SnNo='$sel_session' and ExmId='$ExmId'",$label,'ajax_combo3("AnsBookRouteListSave.php","#AnsBookRoutelist","#tdcenter","",".body_overlay","Center")','1','1');
    
}

if($_REQUEST['spcl_value']=='Center')
{
    unset($sel_center);
    select_center("1","1","","multiselect-ui  form-control input-sm",""," where CgId IN($CenterCondi )",'ajax_combo3("AnsBookRouteListSave.php","#AnsBookRoutelist","#ShowData","",".body_overlay","ShowData")',"1","1");
}

if($_REQUEST['spcl_value']=='ShowData')
{?>
    <script type="text/javascript">  $('#btn_print').attr('disabled',false);
    </script>
    <?
    include 'AnsBookRouteListTbl.php';
}

?>

<script type="text/javascript">
		$(function() {
    $('.multiselect-ui').multiselect({
        includeSelectAllOption: true
    });
});
</script>