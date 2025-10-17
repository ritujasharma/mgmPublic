<?
session_start();
$login_id=$_SESSION['login_id'];
$SpclId=$_REQUEST['del_id'];
date_default_timezone_set('Asia/Kolkata');
$TimeStamp=date('Y-m-d h:i:sa');
require_once("../shared/shared_files.php");

$SnSrNo=GetSnSrNo($sel_session);
$ExmSrNo=GetExmSrNo($ExmId);
extract($_POST);
?>
<script>
    $(".abc").hide();
    $("#Entpdf").prop("disabled", true);
</script>
<?
if($_SESSION['CgId']!='')
{
    $sel_college=$_SESSION['CgId']; // For College Login...
}

if($_GET['spcl_value']=='PackType')
{
    $ArrBlank=["sel_session","ExmId","sel_faculty","sel_level","sel_course","sel_branch","EmId"];
    foreach($ArrBlank as $Element)
    {
        ?><script>$("#<?echo $Element;?>").val("");</script><?
    }

    select_session("1","","","","form-control input-sm",$disabled,'ajax_combo3("CourseWiseCenterWisePacketSummrySave.php","#CourseWiseCenterWisePacketSummryFrm","#DivExamination","",".body_overlay","Session")',"1");
}
elseif($_GET['spcl_value']=='Session')
{
    $ArrBlank=["ExmId","sel_faculty","sel_level","sel_course","sel_branch","EmId"];
    foreach($ArrBlank as $Element)
    {
        ?><script>$("#<?echo $Element;?>").val("");</script><?
    }

    select_exm_def("1","1",$size,"form-control input-sm",$disabled,$condition,'ajax_combo3("CourseWiseCenterWisePacketSummrySave.php","#CourseWiseCenterWisePacketSummryFrm","#DivFaculty","",".body_overlay","Examination")',"","1");
}
elseif($_GET['spcl_value']=='Examination')
{
    $ArrBlank=["sel_faculty","sel_level","sel_course","sel_branch","EmId"];
    foreach($ArrBlank as $Element)
    {
        ?><script>$("#<?echo $Element;?>").val("");</script><?
    }

    select_faculty("","1","","","form-control input-sm",$disabled,'ajax_combo3("CourseWiseCenterWisePacketSummrySave.php","#CourseWiseCenterWisePacketSummryFrm","#DivCourseLvl","",".body_overlay","Faculty")',"","","","1");
}
elseif($_GET['spcl_value']=='Faculty')
{
    $ArrBlank=["sel_level","sel_course","sel_branch","EmId"];
    foreach($ArrBlank as $Element)
    {
        ?><script>$("#<?echo $Element;?>").val("");</script><?
    }
    
    ///select_level($condition,"1","1",$size,'form-control input-sm','0',"Course Level",$name,$value,'ajax_combo3("CourseWiseCenterWisePacketSummrySave.php","#CourseWiseCenterWisePacketSummryFrm","#ShowList","",".body_overlay","ShowList");',$compl);

    select_level($condition,"1","1",$size,'form-control input-sm','0',"Course Level",$name,$value,'ajax_combo3("CourseWiseCenterWisePacketSummrySave.php","#CourseWiseCenterWisePacketSummryFrm","#DivCourse","",".body_overlay","CourseLvl");',$compl);
}
elseif($_GET['spcl_value']=='CourseLvl')
{
    $ArrBlank=["sel_course","sel_branch","EmId"];
    foreach($ArrBlank as $Element)
    {
        ?><script>$("#<?echo $Element;?>").val("");</script><?
    }
    //$condition="where CfLevelId='$sel_level' and CfFcId='$sel_faculty'";
    select_course($condition,"1","","","form-control input-sm",$disabled,'ajax_combo3("CourseWiseCenterWisePacketSummrySave.php","#CourseWiseCenterWisePacketSummryFrm","#DivBranch","",".body_overlay","Course")',"","","",$compl,$IsAcad,$IsExam,$IsBoth,"1",$AllId,$AllLabel,"1","1",$selectAllActive);
    $condition="";
}
elseif($_GET['spcl_value']=='Course')
{
    $ArrBlank=["sel_branch","EmId"];
    foreach($ArrBlank as $Element)
    {
        ?><script>$("#<?echo $Element;?>").val("");</script><?
    }

    select_branch("1","","0","form-control input-sm",$disabled,"",'ajax_combo3("CourseWiseCenterWisePacketSummrySave.php","#CourseWiseCenterWisePacketSummryFrm","#DivExam","",".body_overlay","Branch")',"","1");
    ?>
    <script type="text/javascript">
        ajax_combo3("CourseWiseCenterWisePacketSummrySave.php","#CourseWiseCenterWisePacketSummryFrm", "#ShowList", "", ".body_overlay", "ShowList");
    </script>
    <?php
}
elseif($_GET['spcl_value']=='Branch')
{
    
    $ArrBlank=["EmId"];
    foreach($ArrBlank as $Element)
    {
        ?><script>$("#<?echo $Element;?>").val("");</script><?
    }

    select_exam("1","","","form-control input-sm","","",'ajax_combo3("CourseWiseCenterWisePacketSummrySave.php","#CourseWiseCenterWisePacketSummryFrm","#SaveMsg","",".body_overlay","Exam")',"","","","1");
    ?>
    <script type="text/javascript">
        ajax_combo3("CourseWiseCenterWisePacketSummrySave.php","#CourseWiseCenterWisePacketSummryFrm", "#ShowList", "", ".body_overlay", "ShowList");
    </script>
    <?php
}
elseif($_GET['spcl_value']=='Exam')
{
    ?>
    <script type="text/javascript">
        ajax_combo3("CourseWiseCenterWisePacketSummrySave.php","#CourseWiseCenterWisePacketSummryFrm", "#ShowList", "", ".body_overlay", "ShowList");
    </script>
    <?php
}
elseif($_GET['spcl_value']=='ShowList')
{
    //if ($QpAnsMType!='' and $sel_course!='') 
    {
        ?>
            <script>
                $(".abc").show();
                $("#Entpdf").prop("disabled", false);
            </script>
        <?
        require_once("CourseWiseCenterWisePacketSummryTbl.php"); 
    }  
}