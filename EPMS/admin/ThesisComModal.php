<?php
$ShowHeader='1';
$ShowFooter='1';
require_once("../shared/config.php");
require_once("../shared/funclib/func_fetch.php");
require_once("../shared/ParamConfig.php");
require_once("../shared/funclib/func_alert.php");
require_once("../shared/funclib/func_combobox.php");
require_once("../shared/combo.php");
require_once("../shared/table_config.php");
require_once("../shared/CustomFunctions.php");
require_once("../shared/ResProFunctions.php");
require_once("../shared/BarcodeFunctions.php");
require_once("../shared/ApiFunctions.php");
require_once("../admin/form_post.php");
$ArrOfStuRgNo=$_SESSION['ArrOfStuRgNo'];
$sturoleid=$_SESSION['sturoleid'];

date_default_timezone_set('Asia/Kolkata');
$TimeStamp=date('Y-m-d');
extract($_POST);
?>
<table class="table table-bordered" style="font-size: 12px;">
		 	
			<?
			
			$tbl_name="".TABLE_THESIS_RESULTS.""; 
			//echo $docquery ="SELECT * FROM $tbl_name where RgNo IN ( '" . implode($ArrOfStuRgNo, "', '") . "' )  and Id='$Id' and WorkFlowId IN ('2','3','4','5') ";
			$docquery ="SELECT * FROM $tbl_name where  Id='$Id' and WorkFlowId IN ('2','3','4','5') ";
			$docresult = fexecute($docquery);
			$docdata=farray_fetch($docresult);
			extract($docdata);
			
			if($Role_Id=="R5" || $Role_Id=="TH2"){ $Com=$Stu_Comments;}
			if($sturoleid=="R25"){$Com=$Comments;}
			?>
			<div class="form-group col-md-10">
							<span style="color:black;font-size:18px;"><b>Remarks:</b><?echo  "  ".$Com;?></span>
			</div>
		
			</table>