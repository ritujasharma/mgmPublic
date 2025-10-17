<?php
ob_start();
require_once("../shared/shared_files.php");
require_once("numtoword.php");

$login_id=$_SESSION['login_id'];
$CgId=$_SESSION['CgId'];

date_default_timezone_set('Asia/Kolkata');
$TimeStamp=date('d-m-Y h:i:s A');
$curtdate=date('d/m/Y');

include('../MPDF/mpdf.php');
$mpdf=new mPDF('win-1252','A4','','',10,10,30,10,10,10);
$mpdf->SetDisplayMode('fullpage');
$mpdf->setFooter("||Print Date: $TimeStamp");

$MasterId=base64_decode($_REQUEST['A']);
$MasterChallanType=base64_decode($_REQUEST['B']);
$MasterModule=base64_decode($_REQUEST['C']);

if($MasterChallanType=='Mandate')
{
	$MandateSql ="SELECT * from AdmFeesMandate where AdmFeesMandatId='$MasterId' and AdmFeesMandateGenStat='1' and AdmFeesMandateStat='1' and EntryStat='E' limit 1";
	$MandateRes=fexecute($MandateSql);
	while($MandateRow=farray_fetch($MandateRes))
	{	
		$UnivFeesAmnt = $MandateRow['AdmFeesMandateAmnt'];
		$InvoiceMandateNo = $MandateRow['AdmFeesMandateNo'];
		$ChallanGenStat = $MandateRow['AdmFeesMandateChallanGenStat'];
		$PayStat = $MandateRow['AdmFeesMandatePayStat'];
	}
}
elseif($MasterChallanType=='Invoice')
{
	$InvoiceSql ="SELECT * from AdmFeesInvoiceMaster where AdmFeesInvMId='$MasterId'  and AdmFeesInvGenStat='1' and AdmFeesInvStat='1' and EntryStat='E' limit 1";
	$InvoiceRes=fexecute($InvoiceSql);
	while($InvoiceRow=farray_fetch($InvoiceRes))
	{	
		$UnivFeesAmnt = $InvoiceRow['AdmFeesInvAmnt'];
		$InvoiceMandateNo = $InvoiceRow['AdmFeesInvNo'];
		$ChallanGenStat = $InvoiceRow['AdmFeesInvChallanGenStat'];
		$PayStat = $InvoiceRow['AdmFeesInvPayStat'];
	}
}
elseif($MasterChallanType=='BankChallan')
{

	$FeeSql ="SELECT * from StuAdmFeesParent where StuAdmFeesId='$MasterId'  and AdmFeesInvGenStat='1' and StuAdmFeesStat='1' and EntryStat='E' limit 1";
	$FeeRes=fexecute($FeeSql);
	while($FeeRow=farray_fetch($FeeRes))
	{	
		$ExpodeTotFees = array_filter(explode('|', $StuAdmFeesTot));
		foreach ($ExpodeTotFees as $key => $Fees) 
		{
		    $TotFees+= $Fees;
		}
		$UnivFeesAmnt = $FeeRow['AdmFeesInvAmnt'];
		$InvoiceMandateNo = $FeeRow['StuAdmFeesBnkChlnNo'];
		$ChallanGenStat = $FeeRow['StuAdmFeesBnkChlnGenStat'];
	}
}

//REMITTER 
$RemitterQuery="SELECT * from BankAccountMaster where BankAccCgId='$CgId' and BankAccLevel='2' and BankAccStat='1'  and  EntryStat ='E'";
$RemitterResult=fexecute($RemitterQuery);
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
         
$header='
<table  border="1" width="100%" style="border-collapse: collapse;">
    <tbody>
        <tr>
            <td align="center"><img src="'.UNIVERSITY_LOGO.'" height="08%" width="08%" /></td>
            <td align="center" colspan="3">
                <h3>'.UNIVERSITY_NAME_HALLTICKET.'</h3>
            </td>
        </tr>
    </tbody>
</table>
';
$mpdf->SetHTMLHeader($header);

$footer='
<table width="100%" style="border:0px !important;">
    <tr>
        <td width="13.33%"  style="font-size:12px; border:0px !important; text-align:center;">&nbsp;&nbsp;Page {PAGENO} of {nb}</td>
    </tr>
</table>
';
$mpdf->setFooter("||Print Date: $TimeStamp");
?>
<html>
<head>
    <style type="text/css">
    table thead th {
        font-size:10px;
        padding:3px !important;
        padding-left:05px !important;
    }
    table tbody td {
        font-size:10px;
        padding:2px !important;
        padding-left:05px !important;
    }
    .header-table tr td{padding: 2px!important;border:0px!important;}
    .amnt-in-words{text-transform: capitalize;}
	p{
		font-size:10px;
	}
	span{
		font-size:10px;
	}
	td{
		font-size:10px;
		
	}
    </style>
</head>
<body>
    <table class="header-table" border="0" width="100%">
        <tbody>
        	<tr>
				<td align="center"><h4>NEFT/RTGS TRANSFER APPLICATION FORM</h4></td>
			</tr>
        </tbody>
    </table>
    <table border="0" width="100%" style="border-collapse: collapse;">
        <tbody>
        	<tr>
				<td>To,</td>
				<td align="right">Date :<?echo $curtdate;?></td>
			</tr>
			<tr>
				<td>Manager,</td>
			</tr>
			<tr>
				<td><?echo $BankAccName;?></td>
				<td align="right"><?php echo $MasterChallanType;?> No :<?echo $InvoiceMandateNo;?></td>
			</tr>
			<tr>
				<td><?echo $BankAccBranch;?></td>
			</tr>
        </tbody>
    </table>
    <br>
	<table border="1" width="100%" style="border-collapse: collapse;">
		<tbody>
	        <tr>
				<td colspan="4" align="left" style="padding-left:5px">Applicant (Remitter) Details:</td>
			</tr>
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
        </tbody>
   	</table>
   	<br>
   	<table border="1" width="100%" style="border-collapse: collapse;">
   		<tbody>
   			<tr>
				<td colspan="4" align="left" style="padding-left:5px">Beneficiary  Details:</td>
			</tr>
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
   		</tbody>
  	</table>
  	<br>
   	<table border="1" width="100%" style="border-collapse: collapse;">
   		<tbody>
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
					<span style="float:right;">(Total Amount to be entred by the bank officials,if applicable)</span>
				</td>
			</tr>
			<tr>
				<td>Toatl Amount</td>
				<td colspan="3"><b>Rs.<?echo $UnivFeesAmnt;?></b></td>
			</tr>
			<tr>
				<td>Narration</td>
				<td colspan="3"><b><?echo $InvoiceMandateNo;?></b></td>
			</tr>
   		</tbody>
   	</table>
	<br>
	<span><b>ENCL :  Cheque (If applicable)</b></span>
	<br>
	<p>
		Please remit the amount as per the aforesaid details,by debiting our account for the amount of remittance plus your charges.<br>We declare that we are authorized  to request <?echo strtoupper($BankAccName);?> for the NEFT/RTGS facility and all the persons who are authorized to operate above mentioned accounts are also authorized to present the NEFT/RTGS application to <?echo strtoupper($BankAccName);?>,as per the present mode of operation.<br>We undertake to keep <?echo strtoupper($BankAccName);?> informed about any changes in the mode of operation of any of the above accounts.
	</p><br>
	<span>Yours Sincerely,</span><br><br>
	<table   width="100%" style="border-collapse: collapse;">
		
			<tr>
				<td>Authorized Signatory(1)</td>
				<td colspan="3" >Authorized Signatory(2)</td>
			</tr>
			<tr>
				<td>Sign:</td>
				<td colspan="3" >Sign:</td>
			</tr>
			<tr>
				<td>Name:</td>
				<td colspan="3" >Name:</td>
			</tr>
			<tr>
				<td>Designation:</td>
				<td colspan="3" >Designation:</td>
			</tr>
		
	</table><br><br><br><br>
	<span>Seal of the College</span>
</body>
</html>
<?
$html=ob_get_contents();
ob_end_clean();
$mpdf->WriteHTML($html); 
$mpdf->Output();
///$mpdf->Output($GetInvoiceNo.'.pdf', 'D');
?>