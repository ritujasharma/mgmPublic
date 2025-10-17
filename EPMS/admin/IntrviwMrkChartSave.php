<?
session_start();
$CgId=$_SESSION['CgId'];
$CfFcId=$_SESSION['CfFcId'];
date_default_timezone_set('Asia/Kolkata');
$ExmDefTime=date('Y-m-d h:i:sa');
require_once("../shared/shared_files.php");
extract($_POST);

if($_REQUEST['spcl_value']=='Session')
{
    $ArrayDisable=["DesigId","DeptLvlId","DeptId","EsId","IntrvDt"];
    foreach($ArrayDisable as $Element)
    {
        ?><script>$("#<?echo $Element;?>").val("");$("#<?echo $Element;?>").prop('disabled',false);</script><?
    }
    $condition=" and DesId In (select DesigId from CtRecruitMaster where SnNo='$sel_session' and CgId='$CgId')";
    select_designation($condition,"1","","","form-control input-sm",$disabled,"Designation","DesigId","DesigId",'ajax_combo3("IntrviwMrkChartSave.php","#MarkingChart","#td_deptlevel","",".body_overlay","Designation")');
    $condition="";
    exit();
}

if($_REQUEST['spcl_value']=='Designation')
{
    $ArrayDisable=["DeptLvlId","DeptId","EsId"];
    if($DesigId=="23")
    {
        foreach($ArrayDisable as $Element)
        {
            ?><script>$("#<?echo $Element;?>").val("");$("#<?echo $Element;?>").prop('disabled',true);
            </script><?
        }
        ?><script>ajax_combo3("IntrviwMrkChartSave.php","#MarkingChart","#td_date","",".body_overlay","Subject");</script><?
    }
    else
    {
        foreach($ArrayDisable as $Element)
        {
            ?><script>$("#<?echo $Element;?>").val("");$("#<?echo $Element;?>").prop('disabled',false);</script><?
        }
    }
    $condition=" where LevelId In (select DeptLvlId from CtRecruitMaster where SnNo='$sel_session' and CgId='$CgId' and  DesigId='$DesigId')";
    select_level($condition,"1","","","form-control input-sm",$disabled,"Department Level","DeptLvlId","DeptLvlId",'ajax_combo3("IntrviwMrkChartSave.php","#MarkingChart","#td_department","",".body_overlay","DeptLvl")'); 
    $condition="";
    exit();
}

if($_REQUEST['spcl_value']=='DeptLvl')
{
    $ArrayDisable=["EsId","IntrvDt"];
    foreach($ArrayDisable as $Element)
    {
        ?><script>$("#<?echo $Element;?>").val("");$("#<?echo $Element;?>").prop('disabled',false);</script><?
    }
    $condition=" where DeptFac='$CfFcId' and DeptUgPg='$DeptLvlId' and DeptId In (select DeptId from CtRecruitMaster where SnNo='$sel_session' and DesigId='$DesigId' and CgId='$CgId')";
    select_dept($condition,"1","","","form-control input-sm",$disabled,'ajax_combo3("IntrviwMrkChartSave.php","#MarkingChart","#td_subject","",".body_overlay","Department");',"DeptId","DeptId");
    $condition="";
    exit();
}

if($_REQUEST['spcl_value']=='Department')
{
    $ArrayDisable=["IntrvDt"];
    foreach($ArrayDisable as $Element)
    {
        ?><script>$("#<?echo $Element;?>").val("");$("#<?echo $Element;?>").prop('disabled',false);</script><?
    }
    $condition=" where CfFacId='$CfFcId' and DeptLvl='$DeptLvlId' and DeptId='$DeptId' and IsActive='1' and Id In (select EsId from CtRecruitMaster where SnNo='$sel_session' and DesigId='$DesigId'  and CgId='$CgId' and DeptId='$DeptId')";
    acad_sub("1","","","form-control input-sm",$disabled,$condition,'ajax_combo3("IntrviwMrkChartSave.php","#MarkingChart","#td_date","",".body_overlay","Subject")',"Subject","EsId","EsId");
    $condition="";
    exit();
}

if($_REQUEST['spcl_value']=='Subject')
{
    ?>
    <label>Interview Date</label>
    <?
    $sql="select DATE_FORMAT(IntrvDt, '%d-%m-%Y') as IntrvDts, IntrvDt from CtAdvtMaster where SnNo='$sel_session' and AprovStat!='N' and CgId='$CgId'";
    sel_property("IntrvDt",$sql,"IntrvDt","IntrvDts",$IntrvDt,'1',$required,$size,"form-control input-sm",$disabled,'ajax_combo3("IntrviwMrkChartSave.php","#MarkingChart","#CandList","",".body_overlay","Date")'); 
    exit();
}

if($_REQUEST['spcl_value']=='Date')
{
    require("IntrviwMrkChartTbl.php");
    exit();
}

if($_REQUEST['spcl_value']=='Calculate')
{
    $TotalMrks=0;
    $CandId=$_REQUEST['del_id'];
    foreach($ArrMarkId as $key => $MarkId)
    {
        $Param='M_'.$CandId.$MarkId;
        $Marks=$_REQUEST[$Param];
        if($Marks>$ArrSectionMarks[$key])
        {
            ?><script>$("#<?echo $Param;?>").val("");</script><?
            new_alert('fa fa-warning', 'WARNING', 'Marks Should Be Less Than Maximum Marks...!', 'Red', 'close','','','',$Param);
            exit();
            die();
        }
        if($Marks=="")
        {
            $Marks=0;
        }
        $TotalMrks=$TotalMrks+$Marks;
    }
?>
    <script>$("#T_<?echo $CandId;?>").val("<?echo $TotalMrks;?>");</script>    
<?
}

if($_REQUEST['spcl_value']=='SaveMarks')
{
    foreach($ArrCandidate as $CandId)
    {
        foreach($ArrMarkId as $key => $MarkId)
        {
            $Param='M_'.$CandId.$MarkId;
            $Marks=$_REQUEST[$Param];
            if($Marks=="")
            {
                new_alert('fa fa-warning', 'WARNING', 'Please Enter Marks...!', 'Red', 'close','','','',$Param);
                exit();
                die();
            }
        }
    }
    
    $TotalMarks=0;
    $DelCtIntrviwCandMark="delete from CtIntrviwCandMark where AdvtId='$AdvtId' and RecId='$RecId'";
    $ResDCtIntrviwCandMark=fexecute($DelCtIntrviwCandMark);
    
    foreach($ArrCandidate as $CandId)
    {
        foreach($ArrMarkId as $key => $MarkId)
        {
            $Param='M_'.$CandId.$MarkId;
            $Marks=$_REQUEST[$Param];

            $InsCtIntrviwCandMark="insert into CtIntrviwCandMark (`AdvtId`, `RecId`, `CandId`, `MarkId`, `MarkObt`) values ('$AdvtId','$RecId','$CandId','$MarkId','$Marks')";
            $ResCtIntrviwCandMark=fexecute($InsCtIntrviwCandMark);
            $TotalMarks=$TotalMarks+$Marks;
        }
        $UpdCtIntrviwCand="update CtIntrviwCand set TotalMarks='$TotalMarks' where CandId='$CandId' limit 1";
        $ResCtIntrviwCand=fexecute($UpdCtIntrviwCand);
    }

    if($InsCtIntrviwCandMark)
    {
        new_alert('fa fa-check', 'SUCCESS', 'Marks Saved Successfully...!', 'Green', 'close','','','','');
        exit();
        die();
    }
    else
    {
        new_alert('fa fa-warning', 'WARNING', 'Unable To Save Marks...!', 'Red', 'close','','','',$Param);
        exit();
        die();
    }
}
?>