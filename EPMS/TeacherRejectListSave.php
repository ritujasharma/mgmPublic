<?
session_start();
$CgId=$_SESSION['CgId'];
$CfFcId=$_SESSION['CfFcId'];
$login_id=$_SESSION['login_id'];
require_once("../shared/shared_files.php");
extract($_POST);
if($_REQUEST['spcl_value']=='Faculty')
{
    ?><script>$(".abc").hide();$("#btn_print").prop("disabled",true);$("#btn_xl").prop("disabled",true);</script><?
    $ArrBlank=["sel_college"];
    foreach($ArrBlank as $Element)
    {
        ?><script>$("#<?echo $Element;?>").val("");</script><?
    }

    if(COLLEGE_MASTER_MODE=='HELATH_SCIENCE')
    {
        $condition=" where CfFcId='$sel_faculty'";
    }
    elseif(COLLEGE_MASTER_MODE=='TECHNICAL')
    {
        $condition=" where CfFcId like '%|$sel_faculty|%' ";
    }
    select_college("1",$required,$size,"form-control input-sm",$disabled,$condition,$label,'ajax_combo3("TeacherRejectListSave.php","#TeacherProfileReject","#ShowTeacherStat","",".body_overlay","ShowList")',$compl,$AllId,$AllLabel, $IncludeCgCode,$name,$IsLabel);
}elseif ($_REQUEST['spcl_value']=='ShowList') 
{
    ?><script>$(".abc").show();</script><?
    require_once("TeacherRejectListTbl.php");
}

die();
$ShowStudListFunc='ajax_combo3("BlockAttendanceEntrySave.php","#StudAttend","#TdCollege","",".body_overlay","Course1")';
if($_SESSION['CgId']!="")
{
    $ShowStudListFunc='ajax_combo3("BlockAttendanceEntrySave.php","#StudAttend","#TdBranch","",".body_overlay","Course2")';
}

if($_REQUEST['spcl_value']=='Session')
{
    ?><script>$(".abc").hide();$("#btn_print").prop("disabled",true);$("#btn_xl").prop("disabled",true);</script><?
    $ArrBlank=["ExmId","sel_faculty","sel_course","sel_branch","EmId","sel_subject"];
    foreach($ArrBlank as $Element)
    {
        ?><script>$("#<?echo $Element;?>").val("");</script><?
    }
    select_exm_def("1",$required,$size,"form-control input-sm",$disabled,$condition,'ajax_combo3("BlockAttendanceEntrySave.php","#StudAttend","#TdFaculty","",".body_overlay","ExamName")');
    exit();
}

if($_REQUEST['spcl_value']=='ExamName')
{
    ?><script>$(".abc").hide();$("#btn_print").prop("disabled",true);$("#btn_xl").prop("disabled",true);</script><?
    $ArrBlank=["sel_faculty","sel_course","sel_branch","EmId","sel_subject"];
    foreach($ArrBlank as $Element)
    {
        ?><script>$("#<?echo $Element;?>").val("");</script><?
    }
    select_faculty("","1","","","form-control input-sm",$disabled,'ajax_combo3("BlockAttendanceEntrySave.php","#StudAttend","#TdCourse","",".body_overlay","Faculty")');
}


if($_REQUEST['spcl_value']=='Faculty')
{
    ?><script>$(".abc").hide();$("#btn_print").prop("disabled",true);$("#btn_xl").prop("disabled",true);</script><?
    $ArrBlank=["sel_course","sel_branch","EmId","sel_subject"];
    foreach($ArrBlank as $Element)
    {
        ?><script>$("#<?echo $Element;?>").val("");</script><?
    }
    select_course("","1","0","","form-control input-sm",$disabled,$ShowStudListFunc);
}

if($_REQUEST['spcl_value']=='Course1')
{
    ?><script>$(".abc").hide();$("#btn_print").prop("disabled",true);$("#btn_xl").prop("disabled",true);</script><?
    $ArrBlank=["sel_center","sel_branch","EmId","sel_subject"];
    foreach($ArrBlank as $Element)
    {
        ?><script>$("#<?echo $Element;?>").val("");</script><?
    }
    select_center("1","0","","form-control input-sm","","  where CgId IN(SELECT CgId from ". TABLE_ASSIGN_COLLEGE ." where Centre_type='TH' )",'ajax_combo3("BlockAttendanceEntrySave.php","#StudAttend","#TdBranch","",".body_overlay","Course2")');
}


if($_REQUEST['spcl_value']=='Course2')
{
    ?><script>$(".abc").hide();$("#btn_print").prop("disabled",true);$("#btn_xl").prop("disabled",true);</script><?
    $ArrBlank=["sel_branch","EmId","sel_subject"];
    foreach($ArrBlank as $Element)
    {
        ?><script>$("#<?echo $Element;?>").val("");</script><?
    }
    select_branch("1","0","","form-control input-sm",$disabled,'','ajax_combo3("BlockAttendanceEntrySave.php","#StudAttend","#TdExam","",".body_overlay","Branch")');
}

if($_REQUEST['spcl_value']=='Branch')
{
    ?><script>$(".abc").hide();$("#btn_print").prop("disabled",true);$("#btn_xl").prop("disabled",true);</script><?
    $ArrBlank=["EmId","sel_subject"];
    foreach($ArrBlank as $Element)
    {
        ?><script>$("#<?echo $Element;?>").val("");</script><?
    }
    select_exam("1","0","","form-control input-sm",$disabled,'','ajax_combo3("BlockAttendanceEntrySave.php","#StudAttend","#TdSubject","",".body_overlay","Exam")');
}

if($_REQUEST['spcl_value']=='Exam')
{
    ?><script>$(".abc").hide();$("#btn_print").prop("disabled",true);$("#btn_xl").prop("disabled",true);</script><?
    $ArrBlank=["sel_subject"];
    foreach($ArrBlank as $Element)
    {
        ?><script>$("#<?echo $Element;?>").val("");</script><?
    }
    select_subject("1","","","form-control input-sm",$disabled,"",'ajax_combo3("BlockAttendanceEntrySave.php","#StudAttend","#StudentAttendList","",".body_overlay","ShowStudList")');
}

if($_REQUEST['spcl_value']=='Subject')
{
    ?><script>$(".abc").hide();$("#btn_print").prop("disabled",true);$("#btn_xl").prop("disabled",true);</script><?
    $ArrBlank=["sel_college"];
    foreach($ArrBlank as $Element)
    {
        ?><script>$("#<?echo $Element;?>").val("");</script><?
    }
    $SnSrNo=GetSnSrNo($sel_session);
    $GetRecentSnNo=get_val("select SnNo from ". TABLE_COCOLLEGES ." where CfCoId='$sel_course' and SnSrNo<='$SnSrNo' order by id desc limit 1","SnNo");
    $condition=" where CfFcId='$sel_faculty' and CgId In (select CfCgId from ". TABLE_COCOLLEGES ." where CfCoId='$sel_course' and SnNo='$GetRecentSnNo')";
    select_college("1","","","form-control input-sm chosen",$disabled," $condition ","",'ajax_combo3("BlockAttendanceEntrySave.php","#StudAttend","#StudentAttendList","",".body_overlay","ShowStudList")');
    ?>
        <script type="text/javascript">
            $(".chosen").chosen();
        </script>
    <?
}

if($_REQUEST['spcl_value']=='ShowStudList')
{
    ?><script>$(".abc").hide();$("#btn_print").prop("disabled",true);$("#btn_xl").prop("disabled",true);</script><?
    if($sel_subject!=""){
        ?><script>$(".abc").show();$("#btn_print").prop("disabled",false);$("#btn_xl").prop("disabled",false);</script><?
    }
    require("BlockAttendanceEntryTbl.php");
}

if($_REQUEST['spcl_value']=='SaveAttendance')
{
    $ValidArray=['sel_session','ExmId','sel_faculty','sel_course','sel_branch','EmId','sel_subject'];
    foreach($ValidArray as $Element)
    {
        if($$Element=='')
        {
            new_alert('fa fa-check', 'WARNING', 'Please Select / Enter All Fields...!', 'Red', 'close','','','',$Element);
            exit();
        }
    }
  

    $ArrRgNo=$_POST['ArrRgNo'];
    if(empty($ArrRgNo))
    {
        new_alert('fa fa-warning', 'WARNING', 'Failed To Save Attendance Details...!', 'Red', 'close');
        exit();
    }

    foreach($ArrRgNo as $key => $RgNo)
    {
        $AttendVal=$_REQUEST['Att_'.$RgNo];
        if($AttendVal=="")
        {
            new_alert('fa fa-warning', 'WARNING', 'Please Enter Attendance For All Students...!', 'Red', 'close');
            exit(); 
        }
    }

    foreach($ArrRgNo as $key => $RgNo)
    {
        $AttendVal=$_REQUEST['Att_'.$RgNo];
        $BlockId=$_REQUEST['Blk_'.$RgNo];
        $Remark=$_REQUEST['Rm_'.$RgNo];
        $AttendValOld=$ArrOldVal[$key];
        if($AttendVal!=$AttendValOld)
        {
            $SqlCtStuExamAttend="INSERT INTO `CtStuExamAttend`(`SnNo`, `ExmId`, `EmId`, `EsId`, `BlockId`, `CgId`, `RgNo`, `AtndFlag`, `EntryFlag`, `EntryUser`, `EntryTime`,`Remark`) VALUES ('$sel_session', '$ExmId', '$EmId', '$sel_subject', '$BlockId', '$sel_center', '$RgNo', '$AttendVal', 'E', '$login_id', '$CurrentTime','$Remark')";
            $ResCtStuExamAttend=fexecute($SqlCtStuExamAttend);
        }
    }

    ?><script>
        ajax_combo3("BlockAttendanceEntrySave.php","#StudAttend","#StudentAttendList","",".body_overlay","ShowStudList");
    </script><?

    new_alert('fa fa-check', 'SUCCESS', 'Attendance Details Saved Successfully...!', 'Green', 'close');
    exit();
}
?>