<?
session_start();
$CgId=$_SESSION['CgId'];
$CfFcId=$_SESSION['CfFcId'];
date_default_timezone_set('Asia/Kolkata');
$ExmDefTime=date('Y-m-d h:i:sa');
require_once("../shared/shared_files.php");
extract($_POST);

if($_REQUEST['spcl_value']=='designation')
{
    $ArrayDisable=["DesigId","DeptLvlId","DeptId","EsId","IntrvDt"];
    foreach($ArrayDisable as $Element)
    {
        ?><script>$("#<?echo $Element;?>").val("");$("#<?echo $Element;?>").prop('disabled',false);</script><?
    }
    $condition=" and DesId In (select DesigId from CtRecruitMaster where SnNo='$sel_session' and CgId='$CgId')";
    select_designation($condition,"1","","","form-control input-sm",$disabled,"Designation","DesigId","DesigId",'ajax_combo3("IntrviwAttendSave.php","#ApprovAdvt","#deptlevel","",".body_overlay","deptlevel")');
    $condition="";
    exit();
}

if($_REQUEST['spcl_value']=='deptlevel')
{ 
    $ArrayDisable=["DeptLvlId","DeptId","EsId","IntrvDt"];
    if($DesigId=="23")
    {
        foreach($ArrayDisable as $Element)
        {
            ?><script>$("#<?echo $Element;?>").val("");$("#<?echo $Element;?>").prop('disabled',true);
            </script><?
        }
        ?><script>ajax_combo3("IntrviwAttendSave.php","#ApprovAdvt","#date","",".body_overlay","date");</script><?
    }
    else
    {
        foreach($ArrayDisable as $Element)
        {
            ?><script>$("#<?echo $Element;?>").val("");$("#<?echo $Element;?>").prop('disabled',false);</script><?
        }
    }
    $condition=" where LevelId In (select DeptLvlId from CtRecruitMaster where SnNo='$sel_session' and CgId='$CgId' and  DesigId='$DesigId')";
    select_level($condition,"1","","","form-control input-sm",$disabled,"Department Level","DeptLvlId","DeptLvlId",'ajax_combo3("IntrviwAttendSave.php","#ApprovAdvt","#department","",".body_overlay","department")'); 
    $condition="";
    exit();
}

if($_REQUEST['spcl_value']=='department')
{
    $ArrayDisable=["EsId","IntrvDt"];
    foreach($ArrayDisable as $Element)
    {
        ?><script>$("#<?echo $Element;?>").val("");$("#<?echo $Element;?>").prop('disabled',false);</script><?
    }
    $condition=" where DeptFac='$CfFcId' and DeptUgPg='$DeptLvlId' and DeptId In (select DeptId from CtRecruitMaster where SnNo='$sel_session' and DesigId='$DesigId' and CgId='$CgId')";
    select_dept($condition,"1","","","form-control input-sm",$disabled,'ajax_combo3("IntrviwAttendSave.php","#ApprovAdvt","#subject","",".body_overlay","subject");',"DeptId","DeptId");
    $condition="";
    exit();
}

if($_REQUEST['spcl_value']=='subject')
{
    $ArrayDisable=["IntrvDt"];
    foreach($ArrayDisable as $Element)
    {
        ?><script>$("#<?echo $Element;?>").val("");$("#<?echo $Element;?>").prop('disabled',false);</script><?
    }
    $condition=" where CfFacId='$CfFcId' and DeptLvl='$DeptLvlId' and DeptId='$DeptId' and IsActive='1' and Id In (select EsId from CtRecruitMaster where SnNo='$sel_session' and DesigId='$DesigId'  and CgId='$CgId' and DeptId='$DeptId')";
    acad_sub("1","","","form-control input-sm",$disabled,$condition,'ajax_combo3("IntrviwAttendSave.php","#ApprovAdvt","#date","",".body_overlay","date")',"Subject","EsId","EsId");
    $condition="";
    exit();
}

if($_REQUEST['spcl_value']=='date')
{
    ?>
    <label>Interview Date</label>
    <?
    $sql="select DATE_FORMAT(IntrvDt, '%d-%m-%Y') as IntrvDts, IntrvDt from CtAdvtMaster where SnNo='$sel_session' and AprovStat!='N' and CgId='$CgId'";
    sel_property("IntrvDt",$sql,"IntrvDt","IntrvDts",$IntrvDt,'1',$required,$size,"form-control input-sm",$disabled,'ajax_combo3("IntrviwAttendSave.php","#ApprovAdvt","#ApprovAdvtDisplay","",".body_overlay","ApprovAdvt")'); 
    exit();
}

if($_REQUEST['spcl_value']=='ApprovAdvt')
{
    include("InterviwAttendTbl.php");
    exit();
}

if($_REQUEST['spcl_value']=='SaveAttend')
{
    foreach($AttendStat as $CandId)
    {
        $UpdateAttendStat="update CtIntrviwCand set AttendStat='Y' where CandId='$CandId' limit 1";
        $ResUp=fexecute($UpdateAttendStat);
    }

    foreach($AllCand as $AllCandId)
    {
        if(!in_array($AllCandId,$AttendStat))
        {
            $UpdateAttendStat="update CtIntrviwCand set AttendStat='N' where CandId='$AllCandId' limit 1";
            $ResUp=fexecute($UpdateAttendStat);
        }
    }

    if($ResUp)
	{
		new_alert('fa fa-success', 'Success', 'Attendance Details Saved Successfully...!', 'Green', 'close','','','','');
	}
	else {
		new_alert('fa fa-warning', 'WARNING', 'Unable To Save Attendance Details...!', 'Red', 'close','','','','');
	}
    include("InterviwAttendTbl.php");
    exit();
}
?>