<?php
$ShowHeader='1';
$ShowFooter='1';
require_once("../shared/shared_files.php");
require_once("../shared/pagination.class.php");
		
?>
<!DOCTYPE html>
<html>
<head>
<link rel="stylesheet" href="../css/styles.css">
<script src="../js/choosen.js"></script>
<style>
.mytable>tbody>tr>td, .mytable>tbody>tr>th, .mytable>thead>tr>td, .mytable>thead>tr>th {
    padding: 2px;
	font-size:12px!important;
}
.wrap table {
	width: 840px;
}
table tr td {
    border: 1px solid #eee;
	font-size:12px!important;
}
table.head tr td {
    background: #eee;
}
.inner_table {
    height: 350px;
    overflow-y: auto;
}
.body_overlay {background-color: rgba(0, 0, 0, 0.6);z-index: 999;position: fixed;left: 0;top: 0;width: 100%;height: 100%;width: 100%;height: 100%;display: none;}
	.body_overlay div {position:absolute;left:50%;top:50%;margin-top:-32px;margin-left:-32px;}
	
/* label { font-size:12px; } */
</style>
<script type="text/javascript">

function getresult(Url,FormId,ResponseId,LoaderClass) {
        
        $.ajax({
            url: Url,
            type: "POST",
            data: $(FormId).serialize(),
            beforeSend: function(){$(LoaderClass).show();},
            success: function(data){
                $(ResponseId).html(data);
                $(LoaderClass).hide();
            },
            error: function() 
            {}          
        });
    }
function print()
{
	document.getElementById("assign_center").target = "_blank";
	document.assign_center.action="AssignCenterCExPdf.php";
	document.assign_center.submit();
}
</script>
</head>
<body>
<div class="body_overlay"><div><img src="../images/loading11.gif" width="80px" height="80px"/></div></div>
<form name="PrefList" id="PrefList" method="POST" autocomplete="off">
	
<div class="container-fluid">
	<div class="panel panel-default">
		<div class="panel-heading" style="padding-top:3px;padding-bottom:3px;"><strong>Pre Admission Preference List</strong></div>
		<div class="panel-body" style="background-color:#EEEEEE;">
			
			<div class="row">
				<div class="col-md-2 form-group">
					<? select_session("1","0","","form-control input-sm",$disabled,"",'ajax_combo3("PreAdmPrefListSave.php","#PrefList","#Res","",".body_overlay","Session")','1'); ?>
				</div>
				<div class="form-group col-md-2" id="TdAdmMode">
					<? SelectCodes("","1","form-control input-sm","AdmModeType",'return ajax_combo3("PreAdmPrefListSave.php","#PrefList","#Res","",".body_overlay","FlushTextBoxes1");',$compl,"Admission Mode<font color='red'>*</font>","ADM_TYPE"); ?>
				</div>
				<div class="col-md-2 form-group" id="TdAdmLevel">
					<? select_level("","1",$required,$size,"form-control input-sm",$disabled,'Admission Mode Level','AdmModeLevel',$AdmModeLevel,'ajax_combo3("PreAdmPrefListSave.php","#PrefList","#TdAdmModeType","",".body_overlay","ShowAdmModeTyp");','1',$AllId,$multicheckbox,$IsLabel,$IsEduDets,$AllLabel,$sql); ?>
				</div>
				<div class="col-md-4 form-group" id="TdAdmModeType">
					<? SelectAdmModeType($condition,$refresh,"form-control input-sm","AdmModeId",$onclick,'1',"Admission Mode Child") ?>
				</div>
				<div class="col-md-2 form-group" id="TdCapConfi">
					<?
					$CapCondi=" and `CapConfigSnNo`='$StuSnNo' and `CapConfigAdmModeType`='3' and `CapConfigAdmModeId` like '%|$AdmModeId|%' ";
					SelectPreAdmCapConfig($CapCondi,'1',"form-control input-sm","StudPrefCapId",'ajax_combo3("CetPreferenceFormSave.php","#CetPrefForm","#ShowPrefList","",".body_overlay","ShowPrefList")',"1","Round Name",$CdType,$disabled,$multicheckbox)?>
				</div>
                <div class="col-md-1">
					<a href="#"><input class="btn btn-primary btn-sm" type="button" name="print" id="print" value="View" style="margin-top:22px; width:100%;" onclick='ajax_combo3("PreAdmPrefListSave.php","#PrefList","#ShowList","",".body_overlay","ShowList","1")' /></a>
				
				</div>
				<div class="col-md-1">
					<a href="univ_home.php"><input class="btn btn-danger btn-sm" type="button" name="btn_back" value="Back" style="margin-top:22px; width:100%;"/></a>
				</div>
				
			</div>	
		</div>
	</div>
	<div id="ShowList" class="abc"></div>
	<div id="Res" ></div>
	<input type="hidden" name="rowcount" id="rowcount" />
</div>
</div><?
	$SqlCoursse="SELECT CfCoId,CoName,CfLevelId FROM `Courses` WHERE  CoStat='1' ";
	$ResCoursse=fexecute($SqlCoursse);
	$CourseMaster=array();
	while($GetCourse=farray_fetch($ResCoursse))
	{
		extract($GetCourse);
		?><input type="hidden" name="CourseMaster[<?echo $CfCoId;?>]" value="<?echo $CoName;?>"/><?
	}
	
	$SqlClg="select CgName,CgId from Colleges as c join cocolleges as co on c.CgId=co.CfCgId  where c.EntryStat='1' ";
	$ResClg=fexecute($SqlClg);
	$ClgMaster=array();
	while($GetClg=farray_fetch($ResClg))
	{
		extract($GetClg);
		?> <input type="hidden" name="ClgMaster[<?echo $CgId;?>]"  value="<?echo $CgName;?>"/> <?
	}

	$SqlBranch="select concat('Branch : ', branch_name,' - Pattern : ',pattern_name) as branch_name,CfBrId from branch where EntryStat='1' $MasterBrCondi ";
	$ResBranch=fexecute($SqlBranch);
	$BranchMaster=array();
	while($GetBranch=farray_fetch($ResBranch))
	{
		extract($GetBranch);
		?><input type="hidden" name="BranchMaster[<?echo $CfBrId;?>]" value="<?echo $branch_name;?>"/><?
	}?>
</form>
</body>
</html>
<script>
   $(document).on("click", ".PrefModalView", function () {
		var SpclPara = $(this).data('id');
		var DocumentName = '#'+$(this).data('prod-id');
		ajax_combo3("PreAdmPrefListSave.php","#PrefList",DocumentName,"",".body_overlay","ShowPreference",SpclPara);
    });
</script>