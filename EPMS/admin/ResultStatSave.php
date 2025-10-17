<?
session_start();

if(isset($_SESSION['CgId']))
{ 
    $CgId=$_SESSION['CgId']; 
}
if(isset($_SESSION['CfFcId']))
{ 
    $CfFcId=$_SESSION['CfFcId'];
}
if(isset($_SESSION['login_id']))
{ 
    $login_id=$_SESSION['login_id']; 
}
/* $CgId=$_SESSION['CgId'];
$CfFcId=$_SESSION['CfFcId'];
$login_id=$_SESSION['login_id']; */
date_default_timezone_set('Asia/Kolkata');
$TimeStamp=date('Y-m-d h:i:sa');
require_once("../shared/shared_files.php");
extract($_POST);
$del_id=$_REQUEST['del_id'];
$ShowStudListFunc='ajax_combo3("ResultStatSave.php","#ResultStat","#TdCollege","",".body_overlay","Course1")';//admin
if($_SESSION['CgId']!="" or PARAM_CONFIG_MODE=='MUHS')//college
{
    $ShowStudListFunc='ajax_combo3("ResultStatSave.php","#ResultStat","#TdBranch","",".body_overlay","Course2")';
}
elseif($RepotType==2)
{
    $ShowStudListFunc='ajax_combo3("ResultStatSave.php","#ResultStat","#TdBranch","",".body_overlay","Course2")';
}

if($_REQUEST['spcl_value']=='RptDisplay')
{

    ?><script>$("#TdCollege").show();</script><?
    if($RepotType==2)
    {
        ?><script>$("#TdCollege").hide();</script><?
    }

    $ArrBlank=["sel_session","ExmId","sel_faculty","sel_course","sel_college","sel_branch","EmId","sel_subject"];
    foreach($ArrBlank as $Element)
    {
        ?><script>$("#<?echo $Element;?>").val(""); $("#sel_college").trigger("chosen:updated"); </script><?
    }

}

if($_REQUEST['spcl_value']=='Session')
{
    ?><script>$(".abc").hide();$("#btn_print").prop("disabled",true);</script><?
    $ArrBlank=["ExmId","sel_faculty","sel_course","sel_branch","EmId","sel_subject","sel_college"];
    foreach($ArrBlank as $Element)
    {
        ?><script>$("#<?echo $Element;?>").val("");
        $("#sel_college").trigger("chosen:updated"); </script><?
    }
    select_exm_def("1",$required,$size,"form-control input-sm",$disabled,$condition,'ajax_combo3("ResultStatSave.php","#ResultStat","#TdFaculty","",".body_overlay","ExamName")');
    exit();
}
elseif($_REQUEST['spcl_value']=='ExamName')
{
    ?><script>$(".abc").hide();$("#btn_print").prop("disabled",true);</script><?
    $ArrBlank=["sel_faculty","sel_course","sel_branch","EmId","sel_subject","sel_college"];
    foreach($ArrBlank as $Element)
    {
        ?><script>$("#<?echo $Element;?>").val(""); $("#sel_college").trigger("chosen:updated"); </script><?
    }
    select_faculty("","1","","","form-control input-sm",$disabled,'ajax_combo3("ResultStatSave.php","#ResultStat","#TdCourse","",".body_overlay","Faculty")');
}
elseif($_REQUEST['spcl_value']=='Faculty')
{
    ?><script>$(".abc").hide();$("#btn_print").prop("disabled",true);</script><?
    $ArrBlank=["sel_course","sel_branch","EmId","sel_subject","sel_college"];
    foreach($ArrBlank as $Element)
    {
        ?><script>$("#<?echo $Element;?>").val(""); $("#sel_college").trigger("chosen:updated"); </script><?
    }
    select_course("","1","0","","form-control input-sm",$disabled,$ShowStudListFunc);
}
elseif($_REQUEST['spcl_value']=='Course1')
{
    ?><script>$(".abc").hide();$("#btn_print").prop("disabled",false);</script><?
    $ArrBlank=["sel_college","sel_branch","EmId","sel_subject"];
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
  //  select_college("1","","","form-control input-sm chosen",$disabled," $condition ","",'ajax_combo3("ResultStatSave.php","#ResultStat","#TdBranch","",".body_overlay","Course2")');
    ?><label style="padding-left:0;" class="control-label" for="textinput">College</label><span style="color:red"> *</span><?
    select_college("1","","","form-control input-sm chosen","",$condition,"College",'ajax_combo3("ResultStatSave.php","#ResultStat","#TdBranch","",".body_overlay","Course2");',$compl,"1","",$IncludeCgCode,"","1");
    ?>
		<script type="text/javascript">
			$(".chosen").chosen();
		</script>
	<?
}
elseif($_REQUEST['spcl_value']=='Course2')
{
    ?><script>$(".abc").hide();$("#btn_print").prop("disabled",true);</script><?
    $ArrBlank=["sel_branch","EmId","sel_subject"];
    foreach($ArrBlank as $Element)
    {
        ?><script>$("#<?echo $Element;?>").val("");</script><?
    }
    select_branch("1","0","","form-control input-sm",$disabled,'','ajax_combo3("ResultStatSave.php","#ResultStat","#TdExam","",".body_overlay","Branch")');
}
elseif($_REQUEST['spcl_value']=='Branch')
{
    ?><script>$(".abc").hide();$("#btn_print").prop("disabled",true);</script><?
    $ArrBlank=["EmId","sel_subject"];
    foreach($ArrBlank as $Element)
    {
        ?><script>$("#<?echo $Element;?>").val("");</script><?
    }
    select_exam("1","0","","form-control input-sm",$disabled,'','ajax_combo3("ResultStatSave.php","#ResultStat","#StudentList","",".body_overlay","StuData")');
}
elseif($_REQUEST['spcl_value']=='StuData')
{
    ?><script>$(".abc").show();$("#btn_print").prop("disabled",false);</script><?
}


?>