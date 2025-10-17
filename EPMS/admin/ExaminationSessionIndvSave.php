<?
require_once("../shared/shared_files.php");
extract($_POST);
session_start();
$login_id=$_SESSION['login_id'];
if($_GET['spcl_value']=='cts_session')
{
    $ValidArray=['ExmId','sel_faculty','sel_course','sel_branch','EmId','WrkFlwId'];
    foreach($ValidArray as $Element)
    {
        ?><script>$("#<?echo $Element;?>").val("");</script><?
    }
    ?><script>$("#abc").hide();</script><?
    select_exm_def("1",$required,$size,"form-control input-sm",$disabled,$condition,'ajax_combo3("ExaminationSessionIndvSave.php","#ExamSession","#td_faculty","",".body_overlay","cts_esession")');
}

if($_GET['spcl_value']=='cts_esession')
{
    $ValidArray=['sel_faculty','sel_course','sel_branch','EmId','WrkFlwId'];
    foreach($ValidArray as $Element)
    {
        ?><script>$("#<?echo $Element;?>").val("");</script><?
    }
    ?><script>ajax_combo3("ExaminationSessionIndvSave.php","#ExamSession","#ShowList","",".body_overlay","ShowList");</script><?
    select_faculty("","1","","","form-control input-sm",$disabled,'ajax_combo3("ExaminationSessionIndvSave.php","#ExamSession","#td_course","",".body_overlay","cts_faculty")');
}

if($_GET['spcl_value']=='cts_faculty')
{
    $ValidArray=['sel_course','sel_branch','EmId','WrkFlwId'];
    foreach($ValidArray as $Element)
    {
        ?><script>$("#<?echo $Element;?>").val(""); </script><?
    }
    
    select_course("","1","0","","form-control input-sm chosen",$disabled,'ajax_combo3("ExaminationSessionIndvSave.php","#ExamSession","#td_branch","",".body_overlay","cts_course")');
}

if($_GET['spcl_value']=='cts_course')
{
    $ValidArray=['sel_branch','EmId','WrkFlwId'];
    foreach($ValidArray as $Element)
    {
        ?><script>$("#<?echo $Element;?>").val("");</script><?
    }

    select_branch("1","0","","form-control input-sm",$disabled,'','ajax_combo3("ExaminationSessionIndvSave.php","#ExamSession","#td_exam","",".body_overlay","cts_branch")');
}

if($_GET['spcl_value']=='cts_branch')
{
    $ValidArray=['EmId','WrkFlwId'];
    foreach($ValidArray as $Element)
    {
        ?><script>$("#<?echo $Element;?>").val("");</script><?
    }
    
    select_exam("1","0","","form-control input-sm",$disabled,'','ajax_combo3("ExaminationSessionIndvSave.php","#ExamSession","#ShowList","",".body_overlay","ShowList")');
}

if($_GET['spcl_value']=='WrkFlwStage')
{
    select_wrkflw_stage('1',$required,$size,"form-control input-sm",$disabled,$condition,'ajax_combo3("ExaminationSessionIndvSave.php","#ExamSession","#TdCollege","",".body_overlay","TdCollege")');
}

if($_GET['spcl_value']=='TdCollege')
{
    $ValidArray=['sel_college','ExamType'];
    foreach($ValidArray as $Element)
    {
        ?><script>$("#<?echo $Element;?>").val("");</script><?
    }
    $condition=" where CfFcId='$sel_faculty' and CgId In (select CfCgId from ". TABLE_COCOLLEGES ." where CfCoId='$sel_course')";
    select_college("1","","","form-control input-sm chosen",$disabled,$condition,"",'ajax_combo3("ExaminationSessionIndvSave.php","#ExamSession","#ShowList","",".body_overlay","ShowList")');
}

if($_GET['spcl_value']=='RunWrkFlw')
{
    $ExmSrNo=GetExmSrNo($ExmId);
    $GetPhpFile=get_val("select WrkFlwPage from CtExmWrkFlwMaster where WrkFlwId='$WrkFlwId' limit 1","WrkFlwPage");
    $GetAlert=get_val("select WrkFlwAlert from CtExmWrkFlwMaster where WrkFlwId='$WrkFlwId' limit 1","WrkFlwAlert");
    $GetRecentExmSrNo=get_val("select ExmSrNo from CtExmElgMaster where ExmSrNo<='$ExmSrNo' and EmId='$EmId' and WrkFlwId='$WrkFlwId' order by Id desc limit 1","ExmSrNo");
    
    $SqlElgCond="select CondId, EmId, EmSrNo, CondEmId, CondEmSrNo, CondCriteria, CondValue from CtExmElgMaster where ExmSrNo='$GetRecentExmSrNo' and EmId='$EmId' and WrkFlwId='$WrkFlwId' and EntryStat='1' order by CondId";
    $ResElgCond=fexecute($SqlElgCond);
    while($DataElgCond=farray_fetch($ResElgCond))
    {
        extract($DataElgCond);
        $SetOfData=array("CondId"=>$CondId, "EmId"=>$EmId,"EmSrNo"=>$EmSrNo, "CondEmId"=>$CondEmId, "CondEmSrNo"=>$CondEmSrNo, "CondCriteria"=>$CondCriteria, "CondValue"=>$CondValue);
        $ElgCondArray[]=$SetOfData;
    }

	if($WrkFlwId=='1')
	{
		$ChkHighExmSession=get_val("select ShId from Schedules where ExmSrNo>'$ExmSrNo' and ShEmId='$EmId' order by ShId desc limit 1","ShId");
		if($ChkHighExmSession!='')
		{	
            new_alert('fa fa-warning', 'WARNING', 'Higher Examination Session Is Already Open For Same Exam...!', 'Red', 'close','','','');
            ?><script>ajax_combo3("ExaminationSessionIndvSave.php","#ExamSession","#ShowList","",".body_overlay","ShowList");</script><?
			exit();
		}
		
		$ChkLowExmSession=get_val("select ShId from Schedules where ExmSrNo<'$ExmSrNo' and ShEmId='$EmId' and ShStatus!='8' order by ShId desc limit 1","ShId");
		if($ChkLowExmSession!='')
		{	
            new_alert('fa fa-warning', 'WARNING', 'Please Close Previous Examination For Same Exam...!', 'Red', 'close','','','');
            ?><script>ajax_combo3("ExaminationSessionIndvSave.php","#ExamSession","#ShowList","",".body_overlay","ShowList");</script><?
			exit();
		}
    }
    elseif($WrkFlwId=='5')
    {
        $GetTimeTblStat=get_val("select ExmTimeId from CtExmTimeMaster where ExmId='$ExmId' and EmId='$EmId' limit 1","ExmTimeId");
        if($GetTimeTblStat=='')
		{	
            new_alert('fa fa-warning', 'WARNING', 'Please Define Examination Time Table To Generate Halltickets...!', 'Red', 'close','','','');
            ?><script>ajax_combo3("ExaminationSessionIndvSave.php","#ExamSession","#ShowList","",".body_overlay","ShowList");</script><?
			exit();
		}
    }
	
	$ArrStudents=$ChkRgNo; // For Student Wise Result Processing...
    include($GetPhpFile);
    $Result=ExamSession($sel_session,$ExmId,$EmId,$WrkFlwId,$ExmSrNo,$ExamType);
    $Result1=ExmWrkFlwTrack($ExmId, $EmId, $WrkFlwId, $login_id, $CurrentTime); 

    ?><script>ajax_combo3("ExaminationSessionIndvSave.php","#ExamSession","#ShowList","",".body_overlay","ShowList");</script><?
    if($Result=='1' and $Result1=='True')
    {
        new_alert('fa fa-check', 'SUCCESS', $GetAlert, 'Green', 'close','','','');
        exit();
    }
    else
    {
        new_alert('fa fa-warning', 'WARNING', 'Failed To Update Exam Session...!', 'Red', 'close','','','');
        exit();
    }
}

if($_GET['spcl_value']=='ShowList')
{
    include("ExaminationSessionIndvTbl.php");
}
?>
<script type="text/javascript">
    $(".chosen").chosen();
</script>