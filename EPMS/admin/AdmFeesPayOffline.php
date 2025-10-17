<?
$ShowHeader='1';
$ShowFooter='1';
require_once("../shared/shared_files.php");
include("numtoword.php");
date_default_timezone_set('Asia/Kolkata');
$TimeStamp=date('d-m-Y h:i:s A');
$curtdate=date('d/m/Y');

$CgId=$_SESSION['CgId'];
$CfFcId=$_SESSION['CfFcId'];

$MasterId=base64_decode($_REQUEST['A']);
$MasterType=base64_decode($_REQUEST['B']);

if($MasterType=='Mandate')
{
	$MandateSql ="SELECT * from AdmFeesMandate where AdmFeesMandatId='$MasterId' and AdmFeesMandateGenStat='1' and AdmFeesMandateStat='1' and EntryStat='E' limit 1";
	$MandateRes=fexecute($MandateSql);
	while($MandateRow=farray_fetch($MandateRes))
	{	
		$StuSnNo = $MandateRow['AdmFeesMandateSnNo'];
		$ExmId = $MandateRow['AdmFeesMandateExmId'];

		$Module = $MandateRow['AdmFeesMandateModule'];
		$FeeFormType = get_val("SELECT CdId from codes where CdCode='$Module' and CdType='FormType' limit 1","CdId");

		$UnivFeesAmnt = $MandateRow['AdmFeesMandateAmnt'];
		$InvoiceMandateNo = $MandateRow['AdmFeesMandateNo'];
		$ChallanGenStat = $MandateRow['AdmFeesMandateChallanGenStat'];
		$PayStat = $MandateRow['AdmFeesMandatePayStat'];
	}

	$BackUrl ="AdmFeesMandateList.php?A=".base64_encode($FeeFormType)."&B=".base64_encode($StuSnNo)."&C=".base64_encode($ExmId);
}
elseif($MasterType=='Invoice')
{
	$InvoiceSql ="SELECT * from AdmFeesInvoiceMaster where AdmFeesInvMId='$MasterId'  and AdmFeesInvGenStat='1' and AdmFeesInvStat='1' and EntryStat='E' limit 1";
	$InvoiceRes=fexecute($InvoiceSql);
	while($InvoiceRow=farray_fetch($InvoiceRes))
	{	
		$StuSnNo = $InvoiceRow['AdmFeesInvSnNo'];
		$ExmId = $InvoiceRow['AdmFeesInvExmId'];
		$EmId = $InvoiceRow['AdmFeesInvEmId'];
		$StuCoId = get_val("SELECT CfCoId from Exams where EmId='$EmId' and EntryStat='1' limit 1","CfCoId");
		$StuBrId = get_val("SELECT CfBrId from Exams where EmId='$EmId' and EntryStat='1' limit 1","CfBrId");
    	$StuFacId = get_val("SELECT CfFcId from  Courses where CfCoId ='$StuCoId' and EntryStat='1' limit 1","CfFcId");

		$Module = $InvoiceRow['AdmFeesInvModule'];
		$FeeFormType = get_val("SELECT CdId from codes where CdCode='$Module' and CdType='FormType' limit 1","CdId");

		$UnivFeesAmnt = $InvoiceRow['AdmFeesInvAmnt'];
		$InvoiceMandateNo = $InvoiceRow['AdmFeesInvNo'];
		$ChallanGenStat = $InvoiceRow['AdmFeesInvChallanGenStat'];
		$PayStat = $InvoiceRow['AdmFeesInvPayStat'];
	}

	$BackUrl ="AdmFeesOnlineStudList.php?A=".base64_encode($FeeFormType)."&B=".base64_encode($StuSnNo)."&C=".base64_encode($ExmId)."&D=".base64_encode($StuFacId)."&E=".base64_encode($StuCoId)."&F=".base64_encode($StuBrId)."&G=".base64_encode($EmId);
}

//REMITTER 
$RemitterQuery="SELECT * from BankAccountMaster where BankAccCgId='$CgId' and BankAccLevel='2' and BankAccStat='1'  and  EntryStat ='E'";
$RemitterResult=fexecute($RemitterQuery);
$RemitterCount=mysqli_num_rows($RemitterResult);
while($RemitterRow=farray_fetch($RemitterResult))
{
	$BankAccType=$RemitterRow['BankAccType'];//saving/current
	if($BankAccType==1)
	{
		$BankAccTypename="Saving";
	}
	else
	{
		$BankAccTypename="Current";
	}
	$BankAccDbCrType=$RemitterRow['BankAccDbCrType'];//debit/credit
	$BankAccNo=$RemitterRow['BankAccNo'];
	$BankAccLevel=$RemitterRow['BankAccLevel'];//univ/college
	$BankAccTitle=$RemitterRow['BankAccTitle'];//banktitle
	$BankAccName=$RemitterRow['BankAccName'];
	$BankAccBranch=$RemitterRow['BankAccBranch'];
	$BankAccIfsc=$RemitterRow['BankAccIfsc'];
	$BankAccEmail=$RemitterRow['BankAccEmail'];
	$BankAccContactNo=$RemitterRow['BankAccContactNo'];
}

//beneficiary
$BeneficiaryQuery="SELECT * from BankAccountMaster where BankAccCgId='0' and BankAccLevel='1' and BankAccStat='1'  and  EntryStat ='E'";
$BeneficiaryResult=fexecute($BeneficiaryQuery);
$BeneficiaryCount=mysqli_num_rows($BeneficiaryResult);
while ( $BeneficiaryRow=farray_fetch($BeneficiaryResult))
{
	$BankAccNo1 = $BeneficiaryRow['BankAccNo'];
	$BankAccTitle1 = $BeneficiaryRow['BankAccTitle'];
	$BankAccName1 = $BeneficiaryRow['BankAccName'];
	$BankAccBranch1 = $BeneficiaryRow['BankAccBranch'];
	$BankAccIfsc1 = $BeneficiaryRow['BankAccIfsc'];
	$BankAccEmail1 = $BeneficiaryRow['BankAccEmail'];
	$BankAccContactNo1 = $BeneficiaryRow['BankAccContactNo'];
	$BankAccType1 = $BeneficiaryRow['BankAccType'];
	if($BankAccType1==1)
	{
		$BankAccType2="Saving";
	}
	else
	{
		$BankAccType2="Current";
	}
}
?>
<html>
	<head>
		<title>Pay Offline</title>
		<link rel="stylesheet" href="../css/styles.css">
		<script src="../js/choosen.js"></script>
		<style type="text/css">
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
		</style>
	</head>
	<form  method="post" name="AdmFeesPayOfflineForm" id="AdmFeesPayOfflineForm" autocomplete="off" class="form-group">
		<div class="body_overlay"><div><img src="../images/loading11.gif" width="80px" height="80px"/></div></div>
		<div class="container-fluid">
			<div class="row">
				<table width="100%">
					<tr>
						<td align="center">
							<h5>NEFT/RTGS TRANSFER APPLICATION FORM</h5>
						</td>
					</tr>
					<tr>
						<td align="right">
							<?if($ChallanGenStat==1){?>
								<b><a href="AdmFeesChallanPdf.php?A=<?echo base64_encode($MasterId);?>&B=<?echo base64_encode($MasterType);?>" target="_blank">
									<i class="fa fa-file-pdf-o" aria-hidden="true" style="color:red;font-size:15px;"></i>  Download <?echo $MasterType?> Challan
								</a></b>
							<?}?>
						</td>
					</tr>
				</table>
				
				<table width="100%">
					<tr>
						<td><b>To,</b></td>
						<td align="right">Date :<?echo $curtdate;?></td>
					</tr>
					<tr>
						<td>Manager,</td>
					</tr>
					<tr>
						<td><?echo $BankAccName;?></td>
						<td align="right"><?php echo $MasterType;?> No :<?echo $InvoiceMandateNo;?></td>
					</tr>
					<tr>
						<td><?echo $BankAccBranch;?></td>
					</tr>
				</table>
			</div>
			<br>
			<div class="panel panel-default">
				<div class="panel-heading" style="padding-top:3px;padding-bottom:3px;">
					<div class="row">
						<div class="form-group col-md-11" style="margin-bottom:0px;">
							<strong>Applicant (Remitter) Details:</strong>
						</div>
					</div>
				</div>
				<div class="panel-body" style="background-color:#eeeeee;">
					<div class="row">
						<table class="table table-bordered" >
							<tr>
								<td width="25%">Account Title</td>
								<td colspan="3" width="75%"><b><?echo $BankAccTitle;?></b></td>
							</tr>
							<tr>
								<td>Debit Account No</td>
								<td><b><?echo $BankAccNo;?></b></td>
								<td>IFSC Code</td>
								<td><b><?echo $BankAccIfsc;?></b></td>
							</tr>
							<tr>
								<td>Account Type</td>
								<td><b><?echo $BankAccTypename;?></b></td>
								<td>Contact No</td>
								<td><b><?echo $BankAccContactNo;?></b></td>
							</tr>
							<tr>
								<td>Branch</td>
								<td><b><?echo $BankAccBranch;?></b></td>
								<td>Email Id</td>
								<td><b><?echo $BankAccEmail;?></b></td>
							</tr>
						</table>
					</div>
				</div>
			</div>
			<div class="panel panel-default">
				<div class="panel-heading" style="padding-top:3px;padding-bottom:3px;">
					<div class="row">
						<div class="form-group col-md-11" style="margin-bottom:0px;">
							<strong>Beneficiary  Details:</strong>
						</div>
					</div>
				</div>
				<div class="panel-body" style="background-color:#eeeeee;">
					<div class="row">
						<table class="table table-bordered">
							<tr>
								<td width="25%">Beneficiary Name</td>
								<td colspan="3" width="75%"><b><?echo $BankAccTitle1;?></b></td>
							</tr>
							<tr>
								<td>Credit Account No</td>
								<td><b><?echo $BankAccNo1;?></b></td>
								<td>IFSC Code</td>
								<td><b><?echo $BankAccIfsc1;?></b></td>
							</tr>
							<tr>
								<td>Bank Name</td>
								<td><b><?echo $BankAccName1;?></b></td>
								<td>Account type</td>
								<td><b><?echo $BankAccType2;?></b></td>
							</tr>
							<tr>
								<td>Branch Name</td>
								<td><b><?echo $BankAccBranch1;?></b></td>
								<td>Email Id</td>
								<td><b><?echo $BankAccEmail1;?></b></td>
							</tr>
						</table>
					</div>
				</div>
			</div>
			<div class="panel panel-default">
				<div class="panel-heading" style="padding-top:3px;padding-bottom:3px;">
					<div class="row">
						<div class="form-group col-md-11" style="margin-bottom:0px;">
							<strong>Remittance  Details:</strong>
						</div>
					</div>
				</div>
				<div class="panel-body" style="background-color:#eeeeee;">
					<div class="row">
						<table class="table table-bordered">
							<tr>
								<td width="25%">Amount</td>
								<td colspan="3" width="75%"><b>Rs. <?echo $UnivFeesAmnt;?></b></td>
							</tr>
							<tr>
								<td>Amount (in Words)</td>
								<td colspan="3" style="text-transform: capitalize;"><b>Rupees <? echo numberToWords($UnivFeesAmnt);?> Only</b></td>
							</tr>
							<tr>
								<td>NEFT/RTGS Charges</td>
								<td colspan="3">
									<span style="float:right;">(Total Amount to be entred y the officials,if applicable)</span>
								</td>
							</tr>
							<tr>
								<td>Toatl Amount</td>
								<td><b>Rs.<?echo $UnivFeesAmnt;?></b></td>
							</tr>
							<tr>
								<td>Narration</td>
								<td><b><?echo $InvoiceMandateNo;?></b></td>
							</tr>
						</table>
					</div>
				</div>
			</div>
			<div class="row" align="center">
				<div class="col-md-12">
					<?
					if($RemitterCount!="0" AND $BeneficiaryCount!="0")
					{
				    	if($PayStat==0)
				    	{
					?>
					<div class="form-group col-md-2" style="margin-top: 25px;">
						<input class="btn btn-primary btn-sm" type="button" name="btn_generate_challan" id="btn_generate_challan" value="Generate <?php echo $MasterType;?> Challan" onclick='ajax_combo3("AdmFeesPayOfflineSave.php","#AdmFeesPayOfflineForm","#SaveMessage","",".body_overlay","GenerateChallan")' style="width:100%;"/>
					</div>
					<?  
					    }
					}
					?>
					<div class="form-group col-md-6">
						<div style="margin-top:25px;" align="left">
							<button  class="btn btn-danger btn-sm" width="50px" type="button" name="BtnBack" onclick="window.location.assign('<?php echo $BackUrl;?>');">Back</button>
						</div>
					</div>
				</div>
			</div>
    	</div>
    	<input type="hidden" name="HidMasterId" id="HidMasterId" value="<?php echo $MasterId;?>"/>
    	<input type="hidden" name="HidMasterType" id="HidMasterType" value="<?php echo $MasterType;?>"/>
    	<input type="hidden" name="HidUnivFeesAmnt" id="HidUnivFeesAmnt" value="<?php echo $UnivFeesAmnt;?>"/>
    	<div id="SaveMessage"></div>
	</form>
	<?
    	if($ChallanGenStat==1)
    	{
	?>
	        <script type="text/javascript">
	       		$("#btn_generate_challan").val("Update <?php echo $MasterType;?> Challan Details");
	       		$("#btn_generate_challan").attr("onclick", "window.location.assign('AdmFeesUpdateGenerateChallan.php?A=<?php echo base64_encode($MasterId);?>&B=<?php echo base64_encode($MasterType);?>')");
	        </script>
	<?  
	    }
	?>
	<?
    	if($ChallanGenStat==1 and $PayStat==1)
    	{
	?>
	        <script type="text/javascript">
	       		$("#btn_generate_challan").val("View <?php echo $MasterType;?> Challan Details");
	       		$("#btn_generate_challan").attr("onclick", "window.location.assign('AdmFeesUpdateGenerateChallan.php?A=<?php echo base64_encode($MasterId);?>&B=<?php echo base64_encode($MasterType);?>')");
	        </script>
	<?  
	    }
	?>
</html>