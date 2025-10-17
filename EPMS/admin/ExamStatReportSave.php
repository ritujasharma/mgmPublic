<?
require_once("../shared/shared_files.php");
extract($_POST);
$login_id=$_SESSION['login_id'];
$SpclValue=$_REQUEST['spcl_value'];
if($_SESSION['CgId']!='')
{
    $sel_college=$_SESSION['CgId']; // For College Login...
}

?><script>$("#Entpdf").hide(); $(".Print").hide();</script><?
if($sel_session!=''){ ?><script>$("#Entpdf").show(); $(".Print").show();</script><? }

if($SpclValue=="Session")
{	
    $ArrBlank=["FacId", "sel_level", "sel_course", "sel_branch", "EmId"];
    if($_SESSION['CgId']=='')
    {
        array_push($ArrBlank,"sel_college");
    }
    foreach($ArrBlank as $Element)
    {
        ?><script>$("#<?echo $Element;?>").val("");</script><?
    }
    select_exm_def("1",$required,$size,"form-control input-sm",$disabled,$condition,'ajax_combo3("ExamStatReportSave.php","#ExamStatReport","#DivFaculty","",".body_overlay","ExamName")');
}
elseif($SpclValue=='ExamName')
{
    $ArrBlank=["sel_level", "sel_course", "sel_branch", "EmId"];
    if($_SESSION['CgId']=='')
    {
        array_push($ArrBlank,"sel_college");
    }
    foreach($ArrBlank as $Element)
    {
        ?><script>$("#<?echo $Element;?>").val("");</script><?
    }
	select_faculty("","1","","","form-control input-sm",$disabled,'ajax_combo3("ExamStatReportSave.php","#ExamStatReport","#DivCourse","",".body_overlay","Faculty")',"","FacId","FacId","1");
}
elseif($SpclValue=="Faculty")
{
    $ArrBlank=["sel_level", "sel_course", "sel_branch", "EmId"];
    if($_SESSION['CgId']=='')
    {
        array_push($ArrBlank,"sel_college");
    }
    foreach($ArrBlank as $Element)
    {
        ?><script>$("#<?echo $Element;?>").val("");</script><?
    }
	
	$condition="where CfFcId='$FacId'";
	if($_SESSION['CgId']!='')
	{
		$condition=$condition." and CfCoId in (select CfCoId from cocolleges where SnNo='$sel_session' and CfIntkLvl='2' and CfCgId='$sel_college')";
	}
	select_course($condition,"1","","","form-control input-sm",$disabled,'ajax_combo3("ExamStatReportSave.php","#ExamStatReport","#DivBranch","",".body_overlay","Course");',"","","",$compl,$IsAcad,$IsExam,$IsBoth,"1",$AllId,$AllLabel,"1","1",$selectAllActive);
	$condition="";
}
elseif($SpclValue=="Course")
{
    $ArrBlank=["sel_branch", "EmId"];
    if($_SESSION['CgId']=='')
    {
        array_push($ArrBlank,"sel_college");
    }
    foreach($ArrBlank as $Element)
    {
        ?><script>$("#<?echo $Element;?>").val("");</script><?
    }
    select_branch("1","","","form-control input-sm",$disabled,"",'ajax_combo3("ExamStatReportSave.php","#ExamStatReport","#DivExam","",".body_overlay","Branch");',"",$compl,"1","");
}
elseif($SpclValue=="Branch")
{
    $ArrBlank=["EmId"];
    if($_SESSION['CgId']=='')
    {
        array_push($ArrBlank,"sel_college");
    }
    foreach($ArrBlank as $Element)
    {
        ?><script>$("#<?echo $Element;?>").val("");</script><?
    }
    select_exam("1","","","form-control input-sm",$disabled," and EmId in (select EmId from Exams where CfCoId='$sel_course' and CfBrId='$sel_branch' and EntryStat='1')",'ajax_combo3("ExamStatReportSave.php","#ExamStatReport","#DivCollege","",".body_overlay","Exam");',$label,"","1");
}
elseif($SpclValue=="Exam")
{
    if($_SESSION['CgId']=='')
    {
        ?><script>ajax_combo3("ExamStatReportSave.php","#ExamStatReport","#DivCollege","",".body_overlay","ShowCollege");</script><?
    }
    elseif($_SESSION['CgId']!='')
    {
        ?><script>ajax_combo3("ExamStatReportSave.php","#ExamStatReport","#ShowStudList","",".body_overlay","ShowStudList");</script><?
    }
}
elseif($SpclValue=="ShowCollege")
{
    $ArrBlank=["sel_college"];
    foreach($ArrBlank as $Element)
    {
        ?><script>$("#<?echo $Element;?>").val("");</script><?
    }

    $SnSrNo=GetSnSrNo($sel_session);
	$GetRecentSnNo=get_val("select SnNo from ". TABLE_COCOLLEGES ." where CfCoId='$sel_course' and SnSrNo<='$SnSrNo' order by id desc limit 1","SnNo");
    if(COLLEGE_MASTER_MODE=='HELATH_SCIENCE')
    {
        $Condition=" where CfFcId='$FacId' and CgId In (select CfCgId from ". TABLE_COCOLLEGES ." where CfCoId='$sel_course' and SnNo='$GetRecentSnNo')";
    }
    elseif(COLLEGE_MASTER_MODE=='TECHNICAL')
    {
        $Condition=" where CfFcId like '%|$FacId|%' and CgId in (select CfCgId from cocolleges where SnNo='$GetRecentSnNo' and CfIntkLvl='2' and CfCoId='$sel_course' and CfBrId='$sel_branch')";
    }
    select_college("1","","","form-control input-sm","",$Condition,"",'ajax_combo3("ExamStatReportSave.php","#ExamStatReport","#ShowStudList","",".body_overlay","ShowStudList");',$compl,"1",$AllLabel,$IncludeCgCode,"","1");
    $Condition="";
	
}
elseif($SpclValue=="ShowStudList")
{
	?><script>$(".abc").show();</script><?
    include("ExamStatReportTbl.php");
}

?>