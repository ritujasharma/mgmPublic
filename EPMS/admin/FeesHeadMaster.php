<?
$ShowHeader='1';
$ShowFooter='1';
require_once("../shared/shared_files.php");
?>
<!DOCTYPE html>
<html>
<head>
	<style type="text/css">
	.body_overlay {background-color: rgba(0, 0, 0, 0.6);z-index: 999;position: fixed;left: 0;top: 0;width: 100%;height: 100%;width: 100%;height: 100%;display: none;}
	.body_overlay div {position:absolute;left:50%;top:50%;margin-top:-32px;margin-left:-32px;}
</style>
</head>
<body>
<form method="post" name="FeeHeadFrm" id="FeeHeadFrm" autocomplete="off" class="form-group">
	<div class="body_overlay"><div><img src="../images/loading11.gif" width="80px" height="80px"/></div></div>
	<div class="container-fluid">
		<div class="panel panel-default">
			<div class="panel-heading" style="padding-top:3px;padding-bottom:3px;"><strong>Fees Head Master</strong></div>
			<div class="panel-body" style="background-color:#eeeeee;">
				<?php $width=100/7; $style="style='padding:0px 5px 0px 1px; border:0px;'" ?>
				<div class="table-responsive">
					<div class="form-group col-md-2">
						<label>Head Name<span style="color:red">*</span></label>
						<input type="text" name="HeadName" id="HeadName" value="<?echo $HeadName;?>" class="form-control input-sm" maxlength="200">
					</div>
					<div class="form-group col-md-2">
						<label>Head Code</label>
						<input type="text" name="HeadCode" id="HeadCode"  value="<?echo $HeadCode;?>" class="form-control input-sm" maxlength="20">
					</div>
					<div class="form-group col-md-2" id="DivHeadType">
						<?$SqlHeadTyp="select CdId,CdDesc from codes where CdType='HeadType'";?>
						<label>Head Type</label>
						<select name="HeadType[]" id="HeadType" class="form-control input-sm" multiple="multiple" required="">
							<?
							$ResHeadTyp=fexecute($SqlHeadTyp);
							while($GetHeadTyp=farray_fetch($ResHeadTyp))
							{
								//extract($GetHeadTyp);
								$aa1 = $GetHeadTyp['CdId'];
								$aa2 = $GetHeadTyp['CdDesc'];
								?><option <? if(in_array($aa1,$CdId)){?> selected <?}?> value="<?=$aa1;?>"><?=$aa2;?></option><?
							}
							?>
						</select>
					</div>
					<div class="form-group col-md-2" id="HeadFor">
						<?$SqlHeadFor="select CdId,CdDesc from codes where CdType='FormType'";?>
						<label>Head For</label>
						<select name="HeadFormType[]" id="HeadFormType" class="form-control input-sm" multiple="multiple" required="">
							<?
							$ResHeadFor=fexecute($SqlHeadFor);
							while($GetHeadFor=farray_fetch($ResHeadFor))
							{
								$a1 = $GetHeadFor['CdId'];
								$a2 = $GetHeadFor['CdDesc'];
								?><option <? if(in_array($a1,$CdId)){?> selected <?}?> value="<?=$a1;?>"><?=$a2;?></option><?
							}
							?>
						</select>
					</div>
					<div class="form-group col-md-2">
						<label>Sequence</label>
						<input type="number" name="HeadOrder" id="HeadOrder"  value="<?echo $HeadOrder;?>" class="form-control input-sm">
					</div>
					<div class="form-group col-md-2">
						<? select_yesno("Is Active?","HeadStat",$HeadStat,$disabled,$onclick,"","","1"); ?>
					</div>
				</div>
				<div class="table-responsive">
					<div class="col-md-1">
					 	<input class="btn btn-primary btn-sm" type="button" name="btn_save" id="btn_save" value="Save" style="margin-top:22px; width:100%;" onclick='return ajax_combo3("FeeHeadMasterSave.php","#FeeHeadFrm","#FeeHead_display","",".body_overlay","SaveFees");'>
					 </div>
					 <div class="col-md-1">
						 <a href="univ_home.php"><input class="btn btn-danger btn-sm" type="button" name="btn_back" value="Back" style="margin-top:22px; width:100%;" /></a>
					</div>
				</div>
			</div>
		</div>
		<div id="FeeHead_display">
			<? include("FeeHeadMasterTbl.php");?>
		</div>
	</div>
</form>
</body>
</html>