<?
$ShowHeader='1';
$ShowFooter='1';
require_once("../shared/shared_files.php");
?>
<html>
<head>
<style type="text/css">
	.body_overlay {background-color: rgba(0, 0, 0, 0.6);z-index: 999;position: fixed;left: 0;top: 0;width: 100%;height: 100%;width: 100%;height: 100%;display: none;}
	.body_overlay div {position:absolute;left:50%;top:50%;margin-top:-32px;margin-left:-32px;}
</style>
</head>
<body>
<form method="post" name="CapConfig" id="CapConfig" autocomplete="off" class="form-group">
<div class="body_overlay"><div><img src="../images/loading11.gif" width="80px" height="80px"/></div></div>
<div class="container-fluid">
  	<div class="panel panel-default">
		<div class="panel-heading" style="padding-top:3px;padding-bottom:3px;"><strong>Pre Admission CAP Configuration</strong></div>
		<div class="panel-body" style="background-color:#eeeeee;">
			<div class="table-responsive">
            <div class="row">
                <div class="form-group col-md-2" id="TdSession">
                    <? select_session("1","","","","form-control input-sm",$disabled,'return ajax_combo3("PreAdmCapConfigSave.php","#CapConfig","#DefExmDisplay","",".body_overlay","Session");',"1"); ?>
                    </div>
				<div class="form-group col-md-2">
				    <? SelectCodes("","1","form-control input-sm","CapConfigAdmModeType",'return ajax_combo3("PreAdmCapConfigSave.php","#CapConfig","#DefExmDisplay","",".body_overlay","FlushTextBoxes1");',$compl,"Admission Mode<font color='red'>*</font>","ADM_TYPE"); ?>
				</div>
                <div class="col-md-2 form-group" style="margin-bottom: 0px;" id="DivEntrName">
                    <? select_level("","1",$required,$size,"form-control input-sm",$disabled,'Admission Mode Level','CapConfigAdmModeLevel',$AdmModeLevel,'ajax_combo3("PreAdmCapConfigSave.php","#CapConfig","#DefExmDisplay","",".body_overlay","FlushTextBoxes2");','1',$AllId,$multicheckbox,$IsLabel,$IsEduDets,$AllLabel,$sql); ?>
                </div>
                <div class="form-group col-md-2">
                    <label id="LabelCode">CAP Code</label><font color='red'><b>*</b></font>
					<input type="text" name="CapConfigCode" id="CapConfigCode" value="<? echo $CapConfigCode;?>" class="form-control input-sm" maxlength='50'>
				</div>
                <div class="form-group col-md-4">
                    <label id="LabelName">CAP Name</label><font color='red'><b>*</b></font>
					<input type="text" name="CapConfigName" id="CapConfigName" value="<? echo $CapConfigName;?>" class="form-control input-sm" maxlength='500'>
				</div>
                <div class="form-group col-md-2" >
                    <label id="LabelCapRound">CAP Rounds</label><font color='red'><b>*</b></font>
					<input type="number" name="CapConfigRnd" id="CapConfigRnd" value="<? echo $CapConfigRnd;?>" class="form-control input-sm" onblur='return ajax_combo3("PreAdmCapConfigSave.php","#CapConfig","#CapConfigDiv","",".body_overlay","CapRoundConfig");'>
				</div>
                <div class="form-group col-md-2" >
                    <?  SelectCodes($condition,"0","form-control input-sm","CapConfigPrefMode",$onclick,$compl,"Preference Mode<font color='red'>*</font>","CO_SEAT_TY"); ?>
                </div>
				<div class="form-group col-md-6" id="CapConfigDiv">
                    
				</div>
				<div class="col-md-1">
					<input class="btn btn-primary btn-sm" type="button" name="btn_save" id="btn_save" value="Save" style="margin-top:22px; width:100%;" onclick='return ajax_combo3("PreAdmCapConfigSave.php","#CapConfig","#DefExmDisplay","",".body_overlay","SaveDefCap");'/>
				</div>
				<div class="col-md-1">
					 <a href="PreAdmCapListView.php"><input class="btn btn-danger btn-sm" type="button" name="btn_back" value="Back" style="margin-top:22px; width:100%;" /></a>
				</div>
			</div>
		</div>
	</div>
</div>
<div id="ExmListView">
</div>
<div id="DefExmDisplay">
</div>
<input type='hidden' id='CapConfigId' name='CapConfigId' value='<? echo $CapConfigId; ?>'>
</form>
</body>
</html>
<?
if($_GET['Mode']=='Edit')
{
	$CapConfigId=base64_decode($_GET['A']);
	$SqlCapConfig="select * from PreAdmCapConfig where CapConfigId='$CapConfigId' and CapConfigStat='1' and EntryStat='E' limit 1";
	$ResCapConfig=fexecute($SqlCapConfig);
	while($GetCapConfig=farray_fetch($ResCapConfig))
	{
		extract($GetCapConfig);
		$sel_session=$CapConfigSnNo;
		$ArrOfHtmlEle=['sel_session','CapConfigId','CapConfigCode','CapConfigName','CapConfigAdmModeType','CapConfigAdmModeLevel','CapConfigRnd','CapConfigPrefMode','CapConfigPrefMax','CapConfigPrefMin','CapConfigPrefThr'];
		foreach($ArrOfHtmlEle as $SingleEle)
		{
			?><script>$("#<? echo $SingleEle; ?>").val("<? echo $$SingleEle; ?>");</script><?
		}
	}
	?><script>ajax_combo3("PreAdmCapConfigSave.php","#CapConfig","#CapConfigDiv","",".body_overlay","CapRoundConfig");</script><?
	?><script>ajax_combo3("PreAdmCapConfigSave.php","#CapConfig","#ExmListView","",".body_overlay","ShowDefExam");</script><?
	

	$ArrOfCapConfigAdmModeId=array_filter(array_unique(explode("|",$CapConfigAdmModeId)));
	foreach($ArrOfCapConfigAdmModeId as $SingleCapConfigAdmModeId)
	{
		?><script>setTimeout(function(){ $("#AdmModeId_<? echo $SingleCapConfigAdmModeId; ?>").prop("checked", true); }, 2000);</script><?
	}

	$AreCapConfigRndSrNo=array_filter(explode("|",$CapConfigRndSrNo));
	$AreCapConfigRndName=array_filter(explode("|",$CapConfigRndName));
	$AreCapConfigPrefMin=array_filter(explode("|",$CapConfigPrefMin));
	$AreCapConfigPrefMax=array_filter(explode("|",$CapConfigPrefMax));
	$AreCapConfigPrefThr=array_filter(explode("|",$CapConfigPrefThr));
			
	foreach($AreCapConfigRndSrNo as $CapIndex => $CapCounter)
    {
		?>
		<script>
		setTimeout(function(){
			$("#CapName_<? echo $CapCounter; ?>").val("<? echo $AreCapConfigRndName[$CapIndex]; ?>");
			$("#MinPref_<? echo $CapCounter; ?>").val("<? echo $AreCapConfigPrefMin[$CapIndex]; ?>");
			$("#MaxPref_<? echo $CapCounter; ?>").val("<? echo $AreCapConfigPrefMax[$CapIndex]; ?>");
			$("#ThrPref_<? echo $CapCounter; ?>").val("<? echo $AreCapConfigPrefThr[$CapIndex]; ?>");
		}, 3000);
		</script>
		<?
    }
}
?>