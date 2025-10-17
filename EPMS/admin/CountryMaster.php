<?
$ShowHeader='1';
$ShowFooter='1';
require_once("../shared/shared_files.php");
$ArrTbl=array("TabStuAcademic","TabStuAddress","TabStuBank","TabStuDocument","TabStuExtraInfo","TabStuGuardInfo","TabStuPersonal","TabStuProfSign","TabStuQualification","TabStuReservation");
$SqlicrregnformsPRN="SELECT RgNo_oldPRN,StuId as oldStuId,FormNo as oldFormNo,RgNo as NewRgNo FROM `icrregnformsPRN` where StuId in (SELECT StuId FROM `icrregnforms` WHERE RgNo!='' and  `RgNo` LIKE '21%' )";//die();
$ResicrregnformsPRN=fexecute($SqlicrregnformsPRN);
while($GeticrregnformsPRN=farray_fetch($ResicrregnformsPRN))
{
	extract($GeticrregnformsPRN);
	
	$Sqlicrregnforms="SELECT StuId,FormNo,RgNo FROM `icrregnforms` where StuId='$oldStuId'";
	$ResSqlicrregnforms=fexecute($Sqlicrregnforms);
	while($Geticrregnforms=farray_fetch($ResSqlicrregnforms))
	{
		extract($Geticrregnforms);
		echo "icrregnformsPRN=".$RgNo_oldPRN."<br>";
		echo "icrregnforms=".$RgNo."<br>";
		if($RgNo_oldPRN==$RgNo and $oldStuId==$StuId and $oldFormNo==$FormNo)
		{
			echo $Update="update icrregnforms set RgNo='$NewRgNo' where StuId='$StuId' limit 1"; echo "<br>";
			$ResUpdate=fexecute($Update);
		
			$ArrLimit=array("1","1","1","0","1","0","1","1","0","1");
			foreach($ArrTbl as $Index =>  $Tbl)
			{
				$LimitCondi=" ";
				if( $ArrLimit[$Index]=='1'){ $LimitCondi=" Limit 1";}
				echo $sqlUpd="Update $Tbl set StuRgNo='$NewRgNo' where  StuId='$StuId' and StuStat='1' $LimitCondi";echo "<br>";//
				$RessqlUpd=fexecute($sqlUpd);
			}
		}
	}
}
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
<form method="post" name="CountryFrm" id="CountryFrm" autocomplete="off" class="form-group">
<input name="CountryId" type="hidden" value="<?php echo $CountryId;?>" />
<div class="body_overlay"><div><img src="../images/loading11.gif" width="80px" height="80px"/></div></div>
<div class="container-fluid">
	<div class="panel panel-default">
		<div class="panel-heading" style="padding-top:3px;padding-bottom:3px;"><strong>Country Master</strong></div>
		<div class="panel-body" style="background-color:#eeeeee;">
			<?php $width=100/7; $style="style='padding:0px 5px 0px 1px; border:0px;'" ?>
			<div class="table-responsive">

				<div class="form-group col-md-2">
					<label id="LangCode">Country Code<span style="color:red">*</span></label>
					<input type="text" name="CountryCode" id="CountryCode"  value="<?echo $CountryCode;?>" class="form-control input-sm" maxlength="20">
				</div>

				<div class="form-group col-md-2">
					<label id="LangCode">Country Name<span style="color:red">*</span></label>
					<input type="text" name="CountryName" id="CountryName" value="<?echo $CountryName;?>" class="form-control input-sm" maxlength="200">
				</div>
				
				<div class="form-group col-md-2">
					<? select_yesno("Home Country?","CountryHome",$CountryHome,$disabled,$onclick,"","","1"); ?>
				</div>
				<div class="form-group col-md-2">
					<? select_yesno("Is Active?","CountryStat",$CountryStat,$disabled,$onclick,"","","1"); ?>
				</div>
				 <div class="col-md-1">
					<input class="btn btn-primary btn-sm" type="button" name="btn_save" id="btn_save" value="Save" style="margin-top:22px; width:100%;" onclick='return ajax_combo3("CountryMasterSave.php","#CountryFrm","#Country_display","",".body_overlay","SaveCountry");'>
				 </div>
				 <div class="col-md-1">
					 <a href="univ_home.php"><input class="btn btn-danger btn-sm" type="button" name="btn_back" value="Back" style="margin-top:22px; width:100%;" /></a>
				</div>
			</div>
		</div>
	</div>
	<div id="Country_display">
			<?include("CountryMasterTbl.php");?>
	</div>
</div>
</form>
</body>
</html>