<?
$ShowHeader='1';
$ShowFooter='1';
require_once("../shared/shared_files.php");
if(PARAM_CONFIG_MODE!='MUHS')
{
	header('Location: ./univ_home.php');
	exit;
}
$SelCet=$_REQUEST['SelCet'];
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
	.body_overlay div {position:absolute;left:50%;top:50%;margin-top:-32px;margin-left:-32px;}
</style><script src="../js/choosen.js"></script><link rel="stylesheet" href="../css/styles.css">
<script> 
function del_sess(Id)
{
	$.confirm({
		icon: 'fa fa-trash',
		title: 'Delete',
		content: 'Are You Sure?',
		type: 'red',
		typeAnimated: true,
		buttons: {
			yes: function () {
				ajax_combo3("EntranceExmSave.php","#EntrExmMaster","#LisEntranceExm","",".body_overlay","DelExam",Id);
			},
			cancel: function () {
			}
		}
	});
} 
</script>
</head>
<body>
<form method="post" name="EntrExmMaster" id="EntrExmMaster" autocomplete="off">
<div class="body_overlay"><div><img src="../images/loading11.gif" width="80px" height="80px"/></div></div>
<div class="container-fluid">
<div class="panel panel-default">
<div class="panel-heading" style="padding-top:3px;padding-bottom:3px;"><strong>CET Exam Master</strong></div>
<div class="panel-body" style="background-color:#eeeeee;">
<div class="row">
	<div class="form-group col-md-2">
		<?	SelectCodes($condition,"1","form-control input-sm","EntLevel",'ajax_combo3("EntranceExmSave.php","#EntrExmMaster","#sessionDiv","",".body_overlay","EntLevel")',"1","Entrance Type",'QuotaTy'); ?>
	</div>
    <div class="col-md-2 form-group" id="sessionDiv">
        <? $onclick='ajax_combo3("EntranceExmSave.php","#EntrExmMaster","#DivFaculty","",".body_overlay","Faculty");';
        select_session('1','1',$size,'form-control input-sm','0','',$onclick,"1");?>
    </div>
    <div class="col-md-2 form-group" id="DivFaculty">
    	<?select_faculty($condition,"1","1",$size,'form-control input-sm','0','ajax_combo3("EntranceExmSave.php","#EntrExmMaster","#DivCourse","",".body_overlay","Courses");',"",$name,$value,'1');?>
    </div>
    <div class="col-md-2 form-group" id="DivCourse">
    	<? select_course(" and CoAdmMode='3'","1","1",$size,"form-control input-sm chosen",$disabled,'ajax_combo3("EntranceExmSave.php","#EntrExmMaster","#td_branch","",".body_overlay","ShowBranch");','','','','1');
    	?>
    </div>
	<div class="col-md-2 form-group" id="td_branch" style="margin-bottom: 0px;">
		<? select_branch("1","","","form-control input-sm","","",'ajax_combo3("EntranceExmSave.php","#EntrExmMaster","#cet","",".body_overlay","LisEntranceExm")',"","1"); ?>
	</div>
	<div class="col-md-2 form-group" id="cet" style="margin-bottom: 0px;">
	<?
	$ArrEntId=array('0');
	$ArrEntName=array('Add New CET');
	if ($EntLevel==1) 
	{
		$cond="and CfBrId='0'";
	}
	elseif($EntLevel==2)
	{
		$cond="and CfBrId='$sel_branch'";
	}

	$SqlEntExam="select EntName,EntId from CtEntranceExm where ParentEntId='0' order by EntId";
	$ResExam=fexecute($SqlEntExam);
	while($ExamData=farray_fetch($ResExam)) 
	{
		$ArrEntName[]=$ExamData['EntName'];
		$ArrEntId[]=$ExamData['EntId'];
	}
	?>
	<script type="text/javascript">
		function AddNewCet()
		{
			ajax_combo3("EntranceExmSave.php","#EntrExmMaster","","",".body_overlay","ShowAll");
		}
	</script>
	<label>Select CET <span style="color:red">*</span></label>
		<select name="SelCet" id="SelCet" class="form-control input-sm" onchange="return  AddNewCet()">
			<option value="">Select</option>
			<?
			foreach($ArrEntId as $index => $EntId)
			{
			?>
			<option value="<? echo $EntId;?>" <? if($SelCet==$EntId) {?> Selected <?}?> ><? echo $ArrEntName[$index];?></option>
			<?	
			}
			?>
		</select>
	</div>
</div>
<div class="row">
	<div class="col-md-2 form-group" style="margin-bottom: 0px;display: none;" id="DivEntrName">
		<label>Exam Name <span style="color:red">*</span></label>
		<input type="text" name="EntrName" id="EntrName" value="<? echo $EntrName;?>" class="form-control input-sm" >
	</div>
	<div class="col-md-2 form-group" style="margin-bottom: 0px;display: none;" id="DivEntrShName">
		<label>Exam Short Name<span style="color:red">*</span></label>
		<input type="text" name="EntrShName" id="EntrShName" value="<? echo $EntrShName;?>" class="form-control input-sm" >
	</div>
	<div class="col-md-2 form-group" style="margin-bottom: 0px;display: none;" id="DivEntTotMarks">
		<label>Total Marks <span style="color:red">*</span></label>
		<input type="text" name="EntTotMarks" id="EntTotMarks" value="<? echo $EntTotMarks;?>" class="form-control input-sm" >
	</div>
	<div class="form-group col-md-2">
		<label>No. Of CAP Rounds<font color="red">*</font></label>
		<input type="Number" name="CoCapRounds" id="CoCapRounds" value="<? echo $CoCapRounds;?>" class="form-control input-sm">
	</div>
	<div class="form-group col-md-2">
	<?
		SelectCodes($condition,"0","form-control input-sm","CoCapPref",$onclick,$compl,"Preferences<font color='red'>*</font>","CO_SEAT_TY"); 
	?></div>
	<div class="col-md-2 form-group" style="margin-bottom: 0px;display: none;" id="DivMinPref">
		<label>Minimum Preference<span style="color:red">*</span></label>
		<input type="text" name="MinPref" id="MinPref" value="<? echo $EntMinPref;?>" class="form-control input-sm"  onkeypress="return isNumber(event)">
	</div>
	<div class="col-md-2 form-group" style="margin-bottom: 0px;display: none;" id="DivMaxPref">
		<label>Maximum Preference<span style="color:red">*</span></label>
		<input type="text" name="MaxPref" id="MaxPref" value="<? echo $EntMaxPref;?>" class="form-control input-sm"  onkeypress="return isNumber(event)">
	</div>
	<div class="col-md-2 form-group" style="margin-bottom: 0px;display: none;" id="DivThresholdPref">
		<label>Threshold Preference<span style="color:red">*</span></label>
		<input type="text" name="ThresholdPref" id="ThresholdPref" value="<? echo $EntThresholdPref;?>" class="form-control input-sm"  onkeypress="return isNumber(event)">
	</div>
    <div class="col-md-1">
    	<input class="btn btn-primary btn-sm" type="button" name="AddExm" id="AddExm" value="Save" style="margin-top:22px; width:100%;" onclick='ajax_combo3("EntranceExmSave.php","#EntrExmMaster","#LisEntranceExm","",".body_overlay","AddEntranceExm");'>
    </div>
    <div class="col-md-1">
		 <a href="univ_home.php"><input class="btn btn-danger btn-sm" type="button" name="btn_back" value="Back" style="margin-top:22px; width:100%;" /></a>
	</div>
</div>
</div>
<script type="text/javascript">
    $(".chosen").chosen();
</script>
</div>
<div id="LisEntranceExm" class="table-responsive abc">
	
</div>
</div>
</form>
</body>
</html>