<?
$ShowHeader='1';
$ShowFooter='1';
require_once("../shared/shared_files.php");
$CgId=$_SESSION['CgId'];
$CfFcId=$_SESSION['CfFcId'];
$sel_session=$_REQUEST['sel_session'];

$AdvtId=$_REQUEST['AdvtId'];
$RecId=$_REQUEST['RecId'];
$sql="select * from ". TABLE_RECRUIT ." where RecId='$RecId' limit 1";
$res=fexecute($sql);
$count=0;
while($data=farray_fetch($res))
{
    extract($data);
    $AcadYear=get_val("select concat(SnName,' - ',SnYear) as AcdSession from Sessions where SnNo='$SnNo' limit 1","AcdSession");
    $DesName=get_val("select DesName from CtDesigMaster where DesId='$DesigId' limit 1","DesName");
    $CasteName=get_val("select CdDesc from codes where CdType='CS' and CdId='$CastId' limit 1","CdDesc");
    if($CasteName==""){$CasteName="-";}
    $PostName=get_val("select AptName from CtAppointMaster where AptId='$PostId' limit 1","AptName");
    $DeptLevel=get_val("select LevelDesc from CtCourseLevel where LevelId='$DeptLvlId' limit 1","LevelDesc");
    if($DeptLevel==""){$DeptLevel="-";}
    $DeptName=get_val("select DeptName from CtDeptMaster where DeptId='$DeptId' limit 1","DeptName");
    if($DeptName==""){$DeptName="-";}
    $EsName=get_val("select EsName from CtAcadSub where Id='$EsId' limit 1","EsName");
    if($EsName==""){$EsName="-";}
}
?>
<html>
<head>
<style type="text/css">
    table thead tr {
        background-color:#d8d6d4;
    }
    table thead th {
        font-size:12px;
        padding:3px !important;
        padding-left:05px !important;
    }
    table tbody td {
        font-size:12px;
        padding:2px !important;
        padding-left:05px !important;
    }
	.body_overlay {background-color: rgba(0, 0, 0, 0.6);z-index: 999;position: fixed;left: 0;top: 0;width: 100%;height: 100%;width: 100%;height: 100%;display: none;}
	.body_overlay div {position:absolute;left:50%;top:50%;margin-top:-32px;margin-left:-0;}
</style>
</head>
<body>
<form method="post" name="MarkingChart" id="MarkingChart" autocomplete="off" target="_blnak" action="IntrviwMrkChartList.php">
<div class="body_overlay"><div><img src="../images/loading11.gif" width="80px" height="80px"/></div></div>
<div class="container-fluid">
  	<div class="panel panel-default">
		<div class="panel-heading" style="padding-top:3px;padding-bottom:3px;"><strong>Interviw Marking Chart</strong></div>
		<div class="panel-body" style="background-color:#eeeeee;">
            <div class="col-md-3">
                <label>Academic Year: </label><? echo "<font style='color:green;'> ".$AcadYear."</font>";?>
            </div>
            <div class="col-md-3">
                <label>Designation: </label><? echo "<font style='color:green;'> ".$DesName."</font>";?>
            </div>
            <div class="col-md-3">
                <label>Category: </label><? echo "<font style='color:green;'> ".$CasteName."</font>";?>
            </div>
            <div class="col-md-3">
                <label>Type of Post: </label><? echo "<font style='color:green;'> ".$PostName."</font>";?>
            </div>
            <div class="col-md-3">
                <label>Department Level: </label><? echo "<font style='color:green;'> ".$DeptLevel."</font>";?>
            </div>
            <div class="col-md-3">
                <label>Department: </label><? echo "<font style='color:green;'> ".$DeptName."</font>";?>
            </div>
            <div class="col-md-3">
                <label>Subject: </label><? echo "<font style='color:green;'> ".$EsName."</font>";?>
            </div>
            <div class="col-md-3">
                <label>Interview Date: </label><? echo "<font style='color:green;'> ".date('d-m-Y', strtotime($IntrvDt))."</font>";?>
            </div>
            <!-- <div class="col-md-2">
                <? // select_session("1","","","","form-control input-sm",$disabled,'return ajax_combo3("IntrviwMrkChartSave.php","#MarkingChart","#td_designation","",".body_overlay","Session");'); ?>
            </div>
            <div class="col-md-2" id="td_designation">
                <?
                    // $condition=" and DesId In (select DesigId from CtRecruitMaster where SnNo='$sel_session')";
                    // select_designation($condition,"1","","","form-control input-sm",$disabled,"Designation","DesigId","DesigId",'ajax_combo3("IntrviwMrkChartSave.php","#MarkingChart","#td_deptlevel","",".body_overlay","Designation")');
                    // $condition="";
                ?>
            </div>
            <div class="col-md-2" id="td_deptlevel">
                <? 
                    // select_level("","1","","","form-control input-sm",$disabled,"Department Level","DeptLvlId","DeptLvlId",'ajax_combo3("IntrviwMrkChartSave.php","#MarkingChart","#td_department","",".body_overlay","DeptLvl")'); 
                ?>
            </div>
            <div class="col-md-2" id="td_department">
                <?
                    // $condition=" where DeptFac='$CfFcId' and DeptUgPg='$DeptLvlId'";
                    // select_dept($condition,"1","","","form-control input-sm",$disabled,'ajax_combo3("IntrviwMrkChartSave.php","#MarkingChart","#td_subject","",".body_overlay","Department");',"DeptId","DeptId");
                    // $condition="";
                ?>
            </div>
            <div class="col-md-2" id="td_subject">
                <?
                    // $condition=" where CfFacId='$CfFcId' and DeptLvl='$DeptLvlId' and DeptId='$DeptId' and IsActive='1'";
                    // acad_sub("1","","","form-control input-sm",$disabled,$condition,'ajax_combo3("IntrviwMrkChartSave.php","#MarkingChart","#td_date","",".body_overlay","Subject")',"Subject","EsId","EsId");
                    // $condition="";
                ?>
            </div>
            <div class="col-md-2" id="td_date">
                <label>Interview Date</label>
                <?
                    // $sql="select DATE_FORMAT(IntrvDt, '%d-%m-%Y') as IntrvDts, IntrvDt from CtAdvtMaster where SnNo='$sel_session' and AprovStat!='N' and CgId='$CgId'";
                    // sel_property("IntrvDt",$sql,"IntrvDt","IntrvDts",$IntrvDt,'1',$required,$size,"form-control input-sm",$disabled,'ajax_combo3("IntrviwMrkChartSave.php","#MarkingChart","#CandList","",".body_overlay","Date")'); 
                ?>
            </div> -->
		</div>
	</div>
	<div id="CandList" class="table_responsive" style="padding-bottom:40px;">
        <? require("IntrviwMrkChartTbl.php"); ?>
	</div>
    <div id="TotalMarks"></div>
</div>
<input type="hidden" name="AdvtId" id="AdvtId" value="<?echo $AdvtId;?>" />
<input type="hidden" name="RecId" id="RecId" value="<?echo $RecId;?>" />
</form>
</body>
</html>