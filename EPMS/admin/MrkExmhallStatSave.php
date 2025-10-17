<?
$CgId=$_SESSION['CgId'];
$CfFcId=$_SESSION['CfFcId'];
$login_id=$_SESSION['login_id'];
date_default_timezone_set('Asia/Kolkata');
$TimeStamp=date('Y-m-d h:i:sa');
require_once("../shared/shared_files.php");
extract($_POST);
?><script>$(".abc").hide()</script><?

$ShowStudListFunc='ajax_combo3("MrkExmhallStatSave.php","#MyForm","#TdCollege","",".body_overlay","Course1")';
if($_SESSION['CgId']!="")
{
    $ShowStudListFunc='ajax_combo3("MrkExmhallStatSave.php","#MyForm","#TdBranch","",".body_overlay","Course2")';
}

if($_REQUEST['spcl_value']=='Session')
{
    $ArrBlank=["ExmId","sel_faculty","sel_course","sel_college","sel_branch","EmId","sel_subject","sel_workflow_type"];
    foreach($ArrBlank as $Element)
    {
        ?><script>$("#<?echo $Element;?>").val("");</script><?
    }
    select_exm_def("1",$required,$size,"form-control input-sm",$disabled,$condition,'ajax_combo3("MrkExmhallStatSave.php","#MyForm","#TdFaculty","",".body_overlay","ExamName")');
    exit();
}
elseif($_REQUEST['spcl_value']=='ExamName')
{
    $ArrBlank=["sel_faculty","sel_course","sel_branch","EmId","sel_subject","sel_workflow_type"];
    foreach($ArrBlank as $Element)
    {
        ?><script>$("#<?echo $Element;?>").val("");</script><?
    }
    select_faculty("","1","","","form-control input-sm",$disabled,'ajax_combo3("MrkExmhallStatSave.php","#MyForm","#TdCourse","",".body_overlay","Faculty")');
}
elseif($_REQUEST['spcl_value']=='Faculty')
{
    $ArrBlank=["sel_course","sel_branch","EmId","sel_subject","sel_workflow_type"];
    foreach($ArrBlank as $Element)
    {
        ?><script>$("#<?echo $Element;?>").val("");</script><?
    }
    select_course("","1","0","","form-control input-sm",$disabled,$ShowStudListFunc);
}
elseif($_REQUEST['spcl_value']=='Course1')
{
    $ArrBlank=["sel_college","sel_branch","EmId","sel_subject","sel_workflow_type"];
    foreach($ArrBlank as $Element)
    {
        ?><script>$("#<?echo $Element;?>").val("");</script><?
    }
    if(COLLEGE_MASTER_MODE=='HELATH_SCIENCE')
    {
        $condition=" where CfFcId='$sel_faculty' and CgId In (select CfCgId from ". TABLE_COCOLLEGES ." where CfCoId='$sel_course')";
    }
    elseif(COLLEGE_MASTER_MODE=='TECHNICAL')
    {
        $condition=" where CfFcId like '%|$sel_faculty|%' and CgId In (select CfCgId from ". TABLE_COCOLLEGES ." where CfCoId='$sel_course')";
    }
    select_college("1","","","form-control input-sm chosen",$disabled," $condition ","",'ajax_combo3("MrkExmhallStatSave.php","#MyForm","#TdBranch","",".body_overlay","Course2")');

    ?>
		<script type="text/javascript">
            $(".chosen").chosen();
		</script>
	<?
}
elseif($_REQUEST['spcl_value']=='Course2')
{
    $ArrBlank=["sel_branch","EmId","sel_subject","sel_workflow_type"];
    foreach($ArrBlank as $Element)
    {
        ?><script>$("#<?echo $Element;?>").val("");</script><?
    }
    select_branch("1","0","","form-control input-sm",$disabled,'','ajax_combo3("MrkExmhallStatSave.php","#MyForm","#TdExam","",".body_overlay","Branch")');
}
elseif($_REQUEST['spcl_value']=='Branch')
{
    $ArrBlank=["EmId","sel_workflow_type"];
    foreach($ArrBlank as $Element)
    {
        ?><script>$("#<?echo $Element;?>").val("");</script><?
    }
    select_exam("1","0","","form-control input-sm",$disabled,'','ajax_combo3("MrkExmhallStatSave.php","#MyForm","#TdWrkFlw","",".body_overlay","TdWrkFlw")');
}
elseif ($_REQUEST['spcl_value']=='TdWrkFlw')
{
    $ArrBlank=["sel_workflow_type"];
    foreach($ArrBlank as $Element)
    {
        ?><script>$("#<?echo $Element;?>").val("");</script><?
    }
    select_workflow_type("1","0","","form-control input-sm",$disabled," where CdType='EE'  order by CdSeq " ,'ajax_combo3("MrkExmhallStatSave.php","#MyForm","#ShowTbl","",".body_overlay","Exam")');
}
elseif($_REQUEST['spcl_value']=='Exam')
{	
    if ($sel_workflow_type!="") 
    {
        ?><script>$(".abc").show()</script><?
    }
    include("MrkExmhallStatTbl.php");
}
?>