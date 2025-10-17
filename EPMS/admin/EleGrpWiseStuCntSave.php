<!-- EleGrpWiseStuCntSave.php -->
<?
session_start();
date_default_timezone_set('Asia/Kolkata');
$TimeStamp=date('Y-m-d h:i:sa');
require_once("../shared/shared_files.php");
extract($_POST);
if($_SESSION['CgId']!='')
{ 
    $sel_college=$_SESSION['CgId']; // For College Login...
}

if($_GET['spcl_value']=='Session')
{
	?><script>$(".abc").hide();$("#btn_print").prop("disabled",true);</script><?
    $ArrBlank=["ExmId", "sel_faculty", "sel_course", "sel_branch", "EmId","sel_subject"];
    if($_SESSION['CgId']=='') { array_push($ArrBlank,"sel_college"); }
    foreach($ArrBlank as $Element)
    {
        ?><script>$("#<?echo $Element;?>").val("");</script><?
    }
    select_exm_def("1","1",$size,"form-control input-sm",$disabled,$condition,'ajax_combo3("EleGrpWiseStuCntSave.php","#EleGrpWiseStuCnt","#DivFaculty","",".body_overlay","Examination")',"","1");
}
elseif($_GET['spcl_value']=='Examination')
{
	?><script>$(".abc").hide();$("#btn_print").prop("disabled",true);</script><?
    $ArrBlank=["sel_faculty", "sel_course", "sel_branch", "EmId","sel_subject"];
    if($_SESSION['CgId']=='') { array_push($ArrBlank,"sel_college"); }
    foreach($ArrBlank as $Element)
    {
        ?><script>$("#<?echo $Element;?>").val("");</script><?
    }
    select_faculty("","1","","","form-control input-sm",$disabled,'ajax_combo3("EleGrpWiseStuCntSave.php","#EleGrpWiseStuCnt","#DivCourse","",".body_overlay","Faculty")',"","","","1");
}
elseif($_GET['spcl_value']=='Faculty')
{
	?><script>$(".abc").hide();$("#btn_print").prop("disabled",true);</script><?
    $ArrBlank=["sel_course", "sel_branch", "EmId","sel_subject"];
    if($_SESSION['CgId']=='') { array_push($ArrBlank,"sel_college"); }
    foreach($ArrBlank as $Element)
    {
        ?><script>$("#<?echo $Element;?>").val("");</script><?
    }
    if($_SESSION['CgId']=='') 
    { 
    	select_course("","1","0","","form-control input-sm",$disabled,'ajax_combo3("EleGrpWiseStuCntSave.php","#EleGrpWiseStuCnt","#DivCollege","",".body_overlay","Course")',"","","","1");
	}
	else
	{
		select_course("","1","0","","form-control input-sm",$disabled,'ajax_combo3("EleGrpWiseStuCntSave.php","#EleGrpWiseStuCnt","#DivBranch","",".body_overlay","College")',"","","","1");
	}
}
elseif($_GET['spcl_value']=='Course')
{
	?><script>$(".abc").hide();$("#btn_print").prop("disabled",true);</script><?
    $ArrBlank=["sel_branch", "EmId","sel_subject"];
    if($_SESSION['CgId']=='') { array_push($ArrBlank,"sel_college"); }
    foreach($ArrBlank as $Element)
    {
        ?><script>$("#<?echo $Element;?>").val("");</script><?
    }
    $condition=" where CfFcId like '%|$sel_faculty|%' and CgId In (select CfCgId from ". TABLE_COCOLLEGES ." where CfCoId='$sel_course')";

    select_college("1","","","form-control input-sm chosen",$disabled,$condition,"",'ajax_combo3("EleGrpWiseStuCntSave.php","#EleGrpWiseStuCnt","#DivBranch","",".body_overlay","College")');
    ?>
    <!-- If faculty login then after course selection show that course branch only -->
    <script type="text/javascript">ajax_combo3("EleGrpWiseStuCntSave.php","#EleGrpWiseStuCnt","#DivBranch","",".body_overlay","College")</script>
    <?
}
elseif($_GET['spcl_value']=='College')	
{
    ?><script>$(".abc").hide();$("#btn_print").prop("disabled",true);</script><?
    $ArrBlank=["sel_branch", "EmId","sel_subject"];
    foreach($ArrBlank as $Element)
    {
        ?><script>$("#<?echo $Element;?>").val("");</script><?
    }
    select_branch("1","","0","form-control input-sm",$disabled,"",'ajax_combo3("EleGrpWiseStuCntSave.php","#EleGrpWiseStuCnt","#DivExam","",".body_overlay","Branch")',"","");
}
elseif($_GET['spcl_value']=='Branch')
{
	?><script>$(".abc").hide();$("#btn_print").prop("disabled",true);</script><?
    $ArrBlank=["EmId","sel_subject"];
    foreach($ArrBlank as $Element)
    {
        ?><script>$("#<?echo $Element;?>").val("");</script><?
    }

    select_exam("1","","","form-control input-sm","","",'ajax_combo3("EleGrpWiseStuCntSave.php","#EleGrpWiseStuCnt","#TdSubject","",".body_overlay","Exam")',"","","","");
}
elseif($_GET['spcl_value']=='Exam')
{
    $ArrBlank=["sel_subject"];
    foreach($ArrBlank as $Element)
    {
        ?><script>$("#<?echo $Element;?>").val("");</script><?
    }
    select_op_code("","1",$required,$size,"form-control input-sm",$disabled,'ajax_combo3("EleGrpWiseStuCntSave.php","#EleGrpWiseStuCnt","#StudentList","",".body_overlay","StudentList")',"1");
	?>
    <script>$(".abc").hide();$("#btn_print").prop("disabled",true);</script>
    <?php
}
elseif($_GET['spcl_value']=='ShowStuList')
{
    $ArrBlank=["sel_session","ExmId","sel_faculty"];
    foreach($ArrBlank as $Element)
    {
        if ($$Element == '') 
        {
            new_alert('fa fa-warning', 'WARNING', 'Please Select Academic Year/Examination/Faculty/Course...!', 'Red', 'close','','','',"");
            exit();
        }
    }
   ?><script>$(".abc").show();$("#btn_print").prop("disabled",false);</script><?
	require_once("EleGrpWiseStuCntTbl.php");
}
?>
<script type="text/javascript">
    $(".chosen").chosen();
</script>