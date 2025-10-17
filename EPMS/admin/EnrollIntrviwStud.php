<?
$ShowHeader='1';
$ShowFooter='1';
require_once("../shared/shared_files.php");
if(!$_SESSION['CgId'])
{
	header("Location: ../index.php");
	echo "<script type='text/javascript'>window.location.href = '../index.php';</script>";
	exit();
}
?>
<html>
<head>
<style type="text/css">
	.body_overlay {background-color: rgba(0, 0, 0, 0.6);z-index: 999;position: fixed;left: 0;top: 0;width: 100%;height: 100%;width: 100%;height: 100%;display: none;}
	.body_overlay div {position:absolute;left:50%;top:50%;margin-top:-32px;margin-left:-32px;}
</style>
</head>
<body>
<?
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
    $Status="Approved";
    $Action="EnrollIntrviwStud.php?id=$RecId";
    if($AprovStat!="Y"){$Status="Pending"; $Action="#";}
}
?>
<form method="post" name="ApprovAdvt" id="ApprovAdvt" autocomplete="off" class="form-group">
<div class="body_overlay"><div><img src="../images/loading11.gif" width="80px" height="80px"/></div></div>
<div class="container-fluid">
  	<div class="panel panel-default">
		<div class="panel-heading" style="padding-top:3px;padding-bottom:3px;"><strong>Enroll Candidates For Interview</strong></div>
		<div class="panel-body" style="background-color:#eeeeee;">
			<div class="table-responsive">
				<div class="form-group col-md-3">
                    <label>Academic Year: </label><? echo "<font style='color:green;'> ".$AcadYear."</font>";?>
				</div>
                <div class="form-group col-md-3">
                    <label>Designation: </label><? echo "<font style='color:green;'> ".$DesName."</font>";?>
				</div>
                <div class="form-group col-md-3">
                    <label>Category: </label><? echo "<font style='color:green;'> ".$CasteName."</font>";?>
				</div>
                <div class="form-group col-md-3">
                    <label>Type of Post: </label><? echo "<font style='color:green;'> ".$PostName."</font>";?>
				</div>
                <div class="form-group col-md-3">
                    <label>Department Level: </label><? echo "<font style='color:green;'> ".$DeptLevel."</font>";?>
				</div>
                <div class="form-group col-md-3">
                    <label>Department: </label><? echo "<font style='color:green;'> ".$DeptName."</font>";?>
				</div>
                <div class="form-group col-md-3">
                    <label>Subject: </label><? echo "<font style='color:green;'> ".$EsName."</font>";?>
				</div>
                <div class="form-group col-md-3">
                    <label>Interview Date: </label><? echo "<font style='color:green;'> ".date('d-m-Y', strtotime($IntrvDt))."</font>";?>
				</div>
                <div class="form-group col-md-12"></div> 
				<div class="form-group col-md-2">
                    <label>First Name </label>
                    <input type="text" name="FirstName" id="FirstName" value="<? echo $FirstName;?>" placeholder="Enter First Name" class="form-control input-sm">
				</div>
                <div class="form-group col-md-2">
                    <label>Middle Name</label>
                    <input type="text" name="MidName" id="MidName" value="<? echo $MidName;?>" placeholder="Enter Middle Name" class="form-control input-sm">
				</div>
                <div class="form-group col-md-2">
                    <label>Last Name</label>
                    <input type="text" name="LastName" id="LastName" value="<? echo $LastName;?>" placeholder="Enter Last Name" class="form-control input-sm">
				</div>
                <div class="form-group col-md-2">
                    <label>Mother Name</label>
                    <input type="text" name="MothName" id="MothName" value="<? echo $MothName;?>" placeholder="Enter Mother Name" class="form-control input-sm">
				</div>
                <div class="form-group col-md-2">
                    <? select_gender(); ?>
				</div>
                <div class="form-group col-md-2">
                    <label>Mobile No.</label>
                    <input type="Number" name="MobNo" id="MobNo" value="<? echo $MobNo;?>" placeholder="Enter Mobile No." class="form-control input-sm">
				</div>
                <div class="form-group col-md-4">
                    <label>Email Id</label>
                    <input type="text" name="EmailId" id="EmailId" value="<? echo $EmailId;?>" placeholder="Enter Email Id" class="form-control input-sm">
				</div>
                <div class="form-group col-md-2">
                    <label>Aadhaar No. </label>
                    <input type="Number" name="AdhaarNo" id="AdhaarNo" value="<? echo $AdhaarNo;?>" placeholder="Enter Aadhaar No." class="form-control input-sm">
				</div>
                <div class="form-group col-md-2">
                    <label>PAN No.</label>
                    <input type="text" name="PanNo" id="PanNo" value="<? echo $PanNo;?>" placeholder="Enter PAN No." class="form-control input-sm">
				</div>
                <div class="col-md-1">
                    <input class="btn btn-primary btn-sm" type="button" name="btn_save" id="btn_save" value="Save" style="margin-top:22px; width:100%;" onclick='return ajax_combo3("EnrollInrviwStudSave.php","#ApprovAdvt","#ShowCand","",".body_overlay","SaveCand");'/>
                </div>
                <div class="col-md-1">
                    <a href="ApprovAdvt.php?AdvtId=<?echo $AdvtId;?>"><input class="btn btn-danger btn-sm" type="button" name="btn_back" value="Back" style="margin-top:22px; width:100%;" /></a>
                </div>
			</div>
		</div>
	</div>
	<div id="ShowCand">
        <? include("EnrollInrviwStudTbl.php");?>
	</div>
</div>
<input type="hidden" name="RecId" id="RecId" value="<? echo $RecId;?>">
<input type="hidden" name="AdvtId" id="AdvtId" value="<? echo $AdvtId;?>">
</form>
</body>
</html>