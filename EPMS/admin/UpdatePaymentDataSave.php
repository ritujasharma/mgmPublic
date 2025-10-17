<?php
// require_once("../shared/shared_files.php");
require_once ("../shared/config.php");
require_once ("../shared/funclib/func_fetch.php");
require_once ("../shared/funclib/func_combobox.php");
require_once ("../shared/funclib/func_alert.php");
require_once ("../shared/combo.php");
require_once ("../shared/ParamConfig.php");
require_once ("../shared/CustomFunctions.php");
require_once ("../shared/ApiFunctions.php");
require_once("../shared/pagination.class.php");
?><script>$("#UpPayData").prop('disabled', true);</script><?php
$SpecialValue=$_REQUEST['spcl_value'];
if($SpecialValue == 'From')
{
    ?> <script type="text/javascript">$(".abc").hide(); </script> <?php
	$ValidArray=['ToDate'];
    foreach($ValidArray as $HtmlEle) { ?><script>$("#<? echo $HtmlEle;?>").val("");</script><?php }
}
elseif($SpecialValue == 'To')
{
    ?> <script type="text/javascript">$(".abc").hide(); </script> <?php
    if ($ToDate < $FromDate)
    {
    	new_alert('fa fa-warning', 'WARNING', 'To Date Must Be Greater Than From Date...!', 'Red', 'close','','','');
        exit();
    }
}
elseif($SpecialValue == 'StatusCombo')
{
	?>
	<label>Select Payment Status<span class="astric">*</span></label>
	<?php 
	$SqlStatus = "SELECT DISTINCT(PayStat) FROM TempPayResUpdate";
	$ResStatus = fexecute($SqlStatus);
	?>
	<select name="PayStat" id="PayStat" class="form-control">
		<option value="">Select</option>
		<option value="All">All</option>
	<?php
	while ($RowStatus = farray_fetch($ResStatus)) 
	{
		extract($RowStatus);
		?><option value="<?php echo $PayStat; ?>"><?php echo $PayStat; ?></option><?php
	}
	?>
	</select>
	<?php
}
elseif($SpecialValue == 'View')
{
	if ($paymentTable == 'PaymentResponse'){ $ValidArray=['feeTyp','paymentTable','FromDate','ToDate']; }
	elseif ($paymentTable == 'TempPayResUpdate')
	{ 
		$ValidArray=['feeTyp','paymentTable','viewUpload']; 
		if ($viewUpload == 'view') { array_push($ValidArray, 'PayStat'); }
	}
	foreach($ValidArray as $HtmlEle)
    {
        if($$HtmlEle=='')
        {
            new_alert('fa fa-warning', 'WARNING', 'Please Select / Enter All Fields...!', 'Red', 'close','','','',$HtmlEle);
            exit();
        }
    }
	?> <script type="text/javascript">$(".abc").show();$("#AjaxResponse").show(); </script> <?php
	require_once('UpdatePaymentDataTbl.php');
}
elseif($SpecialValue == 'CSVUpload')
{
	$ArrExt = ['CSV','csv'];
	$path = "../uploads/PaymentResponseUpdate";
	?><script>$("#PaymentData").hide();</script><?
	// echo "<pre>"; print_r($_FILES);
	$FileName = $_FILES['paymentCSV']['name'];
	$FileNameTmp = $_FILES['paymentCSV']['tmp_name'];
	$ext = pathinfo($FileName, PATHINFO_EXTENSION);
	if ($FileName == '') 
	{
		new_alert('fa fa-warning', 'WARNING', 'Please Upload CSV file...!', 'Red', 'close','','','','paymentCSV');
        exit();
	}
	if (!in_array($ext, $ArrExt))
	{
		new_alert('fa fa-warning', 'WARNING', 'Please Upload Only CSV file...!', 'Red', 'close','','','','paymentCSV');
		?><script>$("#paymentCSV").val("");</script><?php
        exit();
	}
	// Move file to server
	$FileTarget = $path."/".$FileName;
    if (!file_exists($path)){ mkdir($path, 0777, true);} 
    move_uploaded_file($FileNameTmp,$FileTarget);
	// Move file to server

	// Start getting data from uploaded file
	$ReadFile = $path."/".$FileName;
	$GetFileData = fopen($ReadFile, "r");
	$Row=1;$ArrDupEntry = array();
    while($CsvRow = fgetcsv($GetFileData))  
    { 
    	if($Row>1)
        {
        	// echo "<pre>";
        	// print_r($CsvRow);
        	$PaymentTxnNo = $CsvRow[0];
        	$PaymentAmnt = $CsvRow[1];
        	$PaymentDate = $CsvRow[2];
        	$Msg = $CsvRow[3];
        	$Status = $CsvRow[4];
        	$module = $CsvRow[5];
        	
        	// print_r($CsvRow);
        	$ChkDup = get_val("SELECT id FROM TempPayResUpdate WHERE PaymentTxnNo='$PaymentTxnNo' AND PaymentAmnt='$PaymentAmnt' AND PaymentDate='$PaymentDate' AND status = 0 LIMIT 1","id");
        	if ($ChkDup!='')
        	{
        		$ArrDupEntry[] = array('TranNo'=>$PaymentTxnNo, 'Amt'=>$PaymentAmnt, 'Date'=>$PaymentDate);
        	}
        	else
        	{
        		$SqlIns = "INSERT INTO `TempPayResUpdate` (`id`, `PaymentTxnNo`, `PaymentAmnt`, `PaymentDate`, `Msg`, `Paystat`, `status`, `module`) VALUES ('', '$PaymentTxnNo', '$PaymentAmnt', '$PaymentDate', '$Msg', '$Status', 0, '$module')";
        		$ResIns = fexecute($SqlIns);
        	}
        }
        $Row++;
    }
    if ($ResIns) 
    {
    	new_alert('fa fa-success', 'Success', 'Data Imported Successfullty...!', 'Green', 'close','','','','');
    	?><script>$("#paymentCSV").val("");</script><?php
        exit();
    }

    if (!empty($ArrDupEntry)) 
    {
    	$ArrDupEntry = array_filter($ArrDupEntry);
    	?>
    	<table class="table table-hover">
    		<caption>Duplicate Entry Found.</caption>
    		<thead>
    			<th class="text-center">Sr. No.</th>
    			<th class="text-center">Transaction No.</th>
    			<th class="text-center">Amount</th>
    			<th class="text-center">Date</th>
    		</thead>
    		<tbody>
	    	<?php
	    	$i = 0;
	    	foreach ($ArrDupEntry as $Index => $Error) 
	    	{
	    		?>
	    		<tr>
	    			<td class="text-center"><?php echo ++$i; ?></td>
	    			<td class="text-center"><?php echo $Error['TranNo']; ?></td>
	    			<td class="text-center"><?php echo $Error['Amt']; ?></td>
	    			<td class="text-center"><?php echo $Error['Date']; ?></td>
	    		</tr>
	    		<?php
	    	}
	    	?>
	    	</tbody>
    	</table>
    	<?php
    }
    fclose($GetFileData);
}
elseif ($SpecialValue == 'UpdatePayResTable') 
{
	?> <script type="text/javascript">$("#AjaxResponse").hide(); </script> <?php
	// $ServiceID = "3681";
	$ServiceID = PAYMENT_SERVICE_ID;
	$MerchantID = "IUMS@2006047302";
	$RequestUrlLive = "https://molpg.mahaonline.gov.in/PGWAY/";//LIVE KIT PG URL
	$RequestUrlTest = "http://testpg.mahaonlinegov.in/PGWAY/";//TEST KIT PG URL
	$PasswordTest = "d5HqSxp8eNeJw7P";//TEST KIT PASSWORD
	$PasswordLive = "sK3H2nqOzTdKtbx";//LIVE KIT PASSWORD
	
	$cnt = "0"; 
	$UpdateCount = "0";
	$PendingUpdateCount = "0";
	$CurrentDate=date('d-m-Y');
	// to track by which mathod payment response table is updated ( track in changelog ).
	/* 
		1 -- Normal Response from payment gateway / 
		2 -- Status updated through Status Api / 
		3 -- Excel Imported data and then  Status updated through Api / 
		4 -- Rupali's student home page
	*/
	if ($paymentTable == 'TempPayResUpdate') { $UpdApiPayTyp = 3; }
	elseif ($paymentTable == 'PaymentResponse') { $UpdApiPayTyp = 2; }

	$ApiSuccTran = "0"; $ApiFailTran = "0"; $TranNotFound="0";
	foreach ($ArrPaymentId as $PayIndex => $PayId) 
	{
		$PaymentTxnNo = $ArrPaymentTxnNo[$PayIndex];
		$PaymentAmnt = $ArrPaymentAmnt[$PayIndex];
		$PaymentDate = $ArrPaymentDate[$PayIndex];
		$PaymentDate = date("Y-m-d", strtotime($PaymentDate));
		// extract($TempRowm);

		//$ApiUrl = $RequestUrlTest.'TranPortalXmlRequest.aspx'; /// Test URL
		$ApiUrl = $RequestUrlLive.'TranPortalXmlRequest.aspx'; /// Live URL
		$GetData=curl_init();
		curl_setopt($GetData, CURLOPT_URL, $ApiUrl);
		curl_setopt($GetData, CURLOPT_POST, 1);
		$POST_DATA = 'SID='.$ServiceID.'&ID='.$MerchantID.'&Password='.$PasswordLive.'&AppTranID='.$PaymentTxnNo.'&Amt='.$PaymentAmnt.'&TDate='.$PaymentDate;
		// print_r($POST_DATA);
		curl_setopt($GetData, CURLOPT_SSL_VERIFYPEER, false);
		curl_setopt($GetData, CURLOPT_RETURNTRANSFER, true);
		curl_setopt($GetData, CURLOPT_POSTFIELDS, $POST_DATA);
		$HttpCode=curl_getinfo($GetData, CURLINFO_HTTP_CODE);
		$CurlError=curl_error($GetData);
		$XmlDataString=curl_exec($GetData);
		$xml=simplexml_load_string($XmlDataString);
		// echo "<pre>"; print_r($xml);
		curl_close($GetData);

		$AppTranID = $xml->Transaction->AppTranID;
		$Status = $xml->Transaction->Status;
		$TransactionID = $xml->Transaction->TransactionID;
		$BankTransactionNo = $xml->Transaction->BankTransactionNo;
		$BankRefNo = $xml->Transaction->BankRefNo;
		$BankID = $xml->Transaction->BankID;
		$TransactionDate = $xml->Transaction->TransactionDate;
		$Amount = $xml->Transaction->Amount;
		$PortalFee = $xml->Transaction->PortalFee;
		$TotalAmount = $xml->Transaction->TotalAmount;
		$Mobile = $xml->Transaction->Mobile;
		$Email = $xml->Transaction->Email;
		$Name = $xml->Transaction->Name;
		$ud1 = $xml->Transaction->ud1;
		$ud2 = $xml->Transaction->ud2;
		$ud3 = $xml->Transaction->ud3;
		$ud4 = $xml->Transaction->ud4;
		$ud5 = $xml->Transaction->ud5;
		$TransErrorMsg = $xml->Transaction->TransErrorMsg;
		$TxnUniqueNo='';
		// When transaction not found from api
		$ErrorMsgTranNotFound=$xml->Transaction->ErrorMsg;

		$msg = $Status.'|'.$AppTranID.'|'.$BankTransactionNo.'|'.$BankRefNo.'|'.$BankID.'|'.$Amount.'|'.$ud1.'|'.$ud2.'|'.$ud3.'|'.$ud4.'|'.$ud5.'|'.$TransactionID.'|'.$Name.'|'.$TotalAmount.'|'.$PortalFee.'|'.$TransErrorMsg.'|'.$TxnUniqueNo;

		if ($AppTranID != '')
		{
			$DonotRedirect = '1';
			include("../MOPG/PayResponse.php");
			$cnt++;
			if ($ResUpdActivityLog) 
			{ 
				$UpdateCount++;  
				if ($Status == 'Success') { $ApiSuccTran++; }
				else { $ApiFailTran++; }

				// Data is updating from tem table then after updating payment response update temp table status to 1 to indicate transaction is updated using API
				if ($paymentTable == 'TempPayResUpdate') 
				{
					$Updatem = "UPDATE ".$paymentTable." SET status='1' WHERE id='$PayId'";
					$ResUpdatem = fexecute($Updatem);
				}
				$ShowUpdatedRecord[] = array('tran_no'=>$AppTranID,'amount'=>$Amount,'pay_date'=>$PaymentDate,'status'=>$Status);
			}
		}
		else
		{
			$PendingUpdateCount++;
			$ArrFailId[] = $id;
			if ($ErrorMsgTranNotFound == '!Error!- Transaction data not found.' OR $ErrorMsgTranNotFound != '') 
			{
				$TranNotFound++;
				$ArrTranNotFound[] = $PaymentTxnNo;
			}
		}
	}
	?>
	<table class="table table-hover">
		<caption class="text-center" style="font-weight: bold;">Payment Record Status</caption>
		<thead>
			<th class="text-center">Records Updated</th>
			<th class="text-center">Records Pending/Not-Updated</th>
			<th class="text-center">Success Status From API</th>
			<th class="text-center">Failed Status From API</th>
			<?php if ($TranNotFound != "0") { ?><th>Transactions Not Found From API</th><? } ?>
		</thead>
		<tbody>
			<tr>
				<td class="text-center"><?php echo $UpdateCount; ?></td>
				<td class="text-center"><?php echo $PendingUpdateCount; ?></td>
				<td class="text-center"><?php echo $ApiSuccTran; ?></td>
				<td class="text-center"><?php echo $ApiFailTran; ?></td>
				<?php if ($TranNotFound != "0") { ?><td class="text-center"><?php echo $TranNotFound; ?></td><? } ?>
			</tr>
			<?php if ($TranNotFound != "0") { ?>
				<tr>
					<td><b>Transaction No. : </b></td>
				<td colspan="4">
					<?php echo $Exp = implode(', ', $ArrTranNotFound); ?>
				</td>
				</tr>
			<? } ?>
		</tbody>
	</table>
	<table class="table table-hover">
		<caption  class="text-center" style="font-weight: bold;">Updated Payment List:</caption>
		<thead>
			<th class="text-center">Sr. No.</th>
			<th class="text-center">Transaction No.</th>
			<th class="text-center">Amount</th>
			<th class="text-center">Date</th>
			<th class="text-center">Status</th>
		</thead>
		<tbody>
			<?php 
			$updatecount = 0;
			foreach ($ShowUpdatedRecord as $UpdatedKey => $UpdatedData) 
			{
				?>
				<tr>
					<td class="text-center"><?php echo ++$updatecount; ?></td>
					<td class="text-center"><?php echo $UpdatedData['tran_no']; ?></td>
					<td class="text-center"><?php echo $UpdatedData['amount']; ?></td>
					<td class="text-center"><?php echo $UpdatedData['pay_date']; ?></td>
					<td class="text-center"><?php echo $UpdatedData['status']; ?></td>
				</tr>
				<?php
			}
			?>
		</tbody>
	</table>
	<script type="text/javascript">
		ajax_combo3("UpdatePaymentDataSave.php","#updatePayment","#PaymentData","",".body_overlay","View");
	</script>
	<?
	// print_r($ArrFailId);
}