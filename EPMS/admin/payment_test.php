<!-- Check Single Transaction -->
<!DOCTYPE html>
<html>
<head>
	<title>Payment Test</title>
</head>
<body>
<?php
// echo "<b>Pass one of this Value in Query String:</b> ?data=StatusApi, examformhbsu";
// echo "<br><br>";
$RunPatch = $_GET['data'];
require_once ("../shared/config.php");
require_once ("../shared/funclib/func_fetch.php");
require_once ("../shared/ParamConfig.php");
require_once ("../shared/CustomFunctions.php");
require_once ("../shared/ApiFunctions.php");
date_default_timezone_set('Asia/Kolkata');
$TimeStampCurrent=date('Y-m-d h:i:sa');

if ($RunPatch == 'StatusApi') 
{
	if (isset($_POST['submit'])) 
	{
		extract($_POST);
		//$ApiUrl = 'https://testpg.mahaonlinegov.in/PGWAY/TranPortalXmlRequest.aspx';
		$ApiUrl = 'https://molpg.mahaonline.gov.in/PGWAY/TranPortalXmlRequest.aspx';
		$GetData=curl_init();
		curl_setopt($GetData, CURLOPT_URL, $ApiUrl);
		curl_setopt($GetData, CURLOPT_POST, 1);
		$POST_DATA = 'SID='.$SID.'&ID='.$ID.'&Password='.$Password.'&AppTranID='.$AppTranID.'&Amt='.$Amt.'&TDate='.$TDate;
		// echo "<pre>"; print_r($POST_DATA);

		curl_setopt($GetData, CURLOPT_SSL_VERIFYPEER, false);
		curl_setopt($GetData, CURLOPT_RETURNTRANSFER, true);
		curl_setopt($GetData, CURLOPT_POSTFIELDS, $POST_DATA);
		$HttpCode=curl_getinfo($GetData, CURLINFO_HTTP_CODE);
		$CurlError=curl_error($GetData);
		$XmlDataString=curl_exec($GetData);

		// $ArrayData=json_decode($JsonDataString, true);

		// print_r($HttpCode);

		$xml=simplexml_load_string($XmlDataString);
		echo "<pre>";
		print_r($xml);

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
			curl_close($GetData);

		$msg = $Status.'|'.$AppTranID.'|'.$BankTransactionNo.'|'.$BankRefNo.'|'.$BankID.'|'.$Amount.'|'.$ud1.'|'.$ud2.'|'.$ud3.'|'.$ud4.'|'.$ud5.'|'.$TransactionID.'|'.$Name.'|'.$TotalAmount.'|'.$PortalFee.'|'.$TransErrorMsg.'|'.$TxnUniqueNo;

			/*if ($AppTranID != '')
			{
				$DonotRedirect = '1'; 
				include("../MOPG/PayResponse.php");
			}*/
	}
	?>
	<form method="POST" name="testForm" action="payment_test.php?data=StatusApi">
		<input type="text" name="SID" value="<?php echo PAYMENT_SERVICE_ID; ?>"><br>
		<input type="text" name="ID" value="IUMS@2006047302"><br>
		<input type="text" name="Password" value="sK3H2nqOzTdKtbx"><br>
		<input type="text" name="AppTranID" placeholder="Transaction No"><br>
		<input type="text" name="Amt" placeholder="1000.00"><br>
		<input type="text" name="TDate" placeholder="YYYY-MM-DD"><br><br>
		<!-- initial time column date from PaymentRes table -->
		<input type="submit" name="submit" value="submit">
	</form>
	<?php
} 
elseif ($RunPatch == 'loop') 
{
	if (isset($_POST['submit'])) 
	{
		$cnt = "0"; 
		extract($_POST);
		foreach ($ArrPaymentId as $PayIndex => $PaymentTempId) 
		{
			$AppTranID = $ArrPaymentTxnNo[$PayIndex];
			$Amt = $ArrPaymentAmnt[$PayIndex];
			$TDate = $ArrPaymentDate[$PayIndex];
			$TDate = date("Y-m-d", strtotime($TDate));

			///$ApiUrl = 'https://testpg.mahaonlinegov.in/PGWAY/TranPortalXmlRequest.aspx';
			$ApiUrl = 'https://molpg.mahaonline.gov.in/PGWAY/TranPortalXmlRequest.aspx';
			$GetData=curl_init();
			curl_setopt($GetData, CURLOPT_URL, $ApiUrl);
			curl_setopt($GetData, CURLOPT_POST, 1);
			$POST_DATA = 'SID='.$SID.'&ID='.$ID.'&Password='.$Password.'&AppTranID='.$AppTranID.'&Amt='.$Amt.'&TDate='.$TDate;
			// echo "<pre>"; print_r($POST_DATA);
			curl_setopt($GetData, CURLOPT_SSL_VERIFYPEER, false);
			curl_setopt($GetData, CURLOPT_RETURNTRANSFER, true);
			curl_setopt($GetData, CURLOPT_POSTFIELDS, $POST_DATA);
			$HttpCode=curl_getinfo($GetData, CURLINFO_HTTP_CODE);
			$CurlError=curl_error($GetData);
			$XmlDataString=curl_exec($GetData);
			// $ArrayData=json_decode($JsonDataString, true);
			// print_r($HttpCode);
			$xml=simplexml_load_string($XmlDataString);
			echo "<pre>";
			print_r($xml);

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
			
			curl_close($GetData);
			$msg = $Status.'|'.$AppTranID.'|'.$BankTransactionNo.'|'.$BankRefNo.'|'.$BankID.'|'.$Amount.'|'.$ud1.'|'.$ud2.'|'.$ud3.'|'.$ud4.'|'.$ud5.'|'.$TransactionID.'|'.$Name.'|'.$TotalAmount.'|'.$PortalFee.'|'.$TransErrorMsg.'|'.$TxnUniqueNo;

			if ($AppTranID != '')
			{
				// $DonotRedirect = '1'; 
				// include("../MOPG/PayResponse.php");
				// $cnt++;
				// echo '<br>'.$Updatem = "UPDATE TempPayRes34 SET status='1' WHERE id='$PaymentTempId'";
				// $ResUpdatem = fexecute($Updatem);
			}

		}
	}
	?>
	<form method="POST" name="testForm" action="payment_test.php">
		<input type="text" name="SID" value="3681"><br>
		<input type="text" name="ID" value="IUMS@2006047302"><br>
		<input type="text" name="Password" value="sK3H2nqOzTdKtbx"><br>

		<table border="1" class="table table-hover">
			<caption class="text-center" style="font-weight: bold;">Payment Records</caption>
				<thead>
					<th class="text-center">Sr. No.</th>
					<th class="text-center">Transaction No</th>
					<th class="text-center">Payment Amount</th>
					<th class="text-center">Payment Date</th>
				</thead>
				<tbody>
				<?php
					$PendingRecord ="SELECT * FROM `TempPayRes10`";
					$PendingRecordRes = fexecute($PendingRecord);
					if ($page==1) {$PayCnt = 1;}else{$PayCnt=$start+1;}
					while($PendingRecordRow = farray_fetch($PendingRecordRes))
					{
						extract($PendingRecordRow);
						?>
						<tr>
							<td class="text-center"><?php echo $PayCnt; ?></td>
							<td class="text-center"><?php echo $PaymentTxnNo; ?></td>
							<td class="text-center"><?php echo $PaymentAmnt; ?></td>
							<td class="text-center"><?php echo $TxnDate; ?></td>
							<input type="hidden" name="ArrPaymentId[]" value="<?php echo $id; ?>">
							<input type="hidden" name="ArrPaymentTxnNo[]" value="<?php echo $PaymentTxnNo; ?>">
							<input type="hidden" name="ArrPaymentAmnt[]" value="<?php echo $PaymentAmnt; ?>">
							<input type="hidden" name="ArrPaymentDate[]" value="<?php echo $TxnDate; ?>">
						</tr>
						<?php
						$PayCnt++;
					}
					?>
				</tbody>
			</table>	

				<input type="submit" name="submit" value="submit">
	</form>
	<?php 
} 
elseif ($RunPatch == 'examformstatupdate') 
{
	if (isset($_POST['updatedata'])) 
	{
		$cnt = "0"; 
		extract($_POST);
		foreach ($StuExamFormId as $EfIndex => $StuEfId) 
		{
			$Update = "UPDATE ExamForms SET EfPayStat = 'S' WHERE EfId='$StuEfId' AND EfPayStat = 'N' LIMIT 1";
			$ResUpdate = fexecute($Update);
			if ($ResUpdate) 
			{ 
				$cnt++;
				change_log("10","$Update","EfId=".$StuEfId,"EF_STAT_UTI");
				// EF_STAT_UTI = Exam form status update utility
			}
		}
		if ($cnt!=0) 
		{
			?><script>alert("Total <?php echo $cnt; ?> Records Updated...!");window.location.href = "payment_test.php?data=examformstatupdate";</script><?php
		}
	}
	// Payment Response Data
	$SqlUpdateExamForm = "SELECT Module,EfId,PaymentStat,StuId FROM PaymentResponse WHERE PaymentStat = 1 AND Module = 'EF'";
	$ResUpdateExamForm = fexecute($SqlUpdateExamForm);
	while ($RowResUpdateExamForm = farray_fetch_assoc($ResUpdateExamForm)) 
	{
		extract($RowResUpdateExamForm);
		$ArrStuExamFormId[] = $EfId;
	}

	// Exam Form Table
	$SqlExamForm = "SELECT EfId, EfRgId, EfPayStat FROM ExamForms WHERE EfId IN ( '". implode("', '", $ArrStuExamFormId) ."' ) AND EfPayStat = 'N'";
	$ResExamForm = fexecute($SqlExamForm);
	while ($RowExamForm = farray_fetch_assoc($ResExamForm)) 
	{
		extract($RowExamForm);
		$ArrRgNoEmForm[] = $EfRgId;
		$ArrEfIdEmForm[] = $EfId;
		$ArrData[] = array('RgId'=>$EfRgId,'ExamFormId'=> $EfId, 'PayStat'=>$EfPayStat);
	}

	// Uesrname of student
	$SqlUserName = "SELECT StuLoginId,StuRgNo,StuId FROM `TabStuPersonal` WHERE StuRgNo IN ( '". implode("', '", $ArrRgNoEmForm) ."' ) AND StuStat = 1";
	$ResUserName = fexecute($SqlUserName);
	while ($RowUserName = farray_fetch_assoc($ResUserName)) 
	{
		extract($RowUserName);
		$UserName = get_val("SELECT uname FROM `CtLogin` WHERE login_id = '$StuLoginId' LIMIT 1","uname");
		$ArrRgNoUserName[$StuRgNo] = $UserName;
	}
	?>
	<form method="POST" action="payment_test.php?data=examformstatupdate">
	<table border="1" width="50%" style="border-collapse: collapse;">
		<thead>
			<th>Sr. No.</th>
			<th>UserName</th>
			<th>RgNo</th>
			<th>Payment Stat</th>
		</thead>
		<tbody>
			<?php
			$i = 0;
			foreach ($ArrData as $key => $value) 
			{
				?>
				<tr>
					<td style="text-align: center;"><?php echo ++$i; ?></td>
					<td style="text-align: center;"><?php echo $ArrRgNoUserName[$value['RgId']]; ?></td>
					<td style="text-align: center;"><?php echo $value['RgId']; ?></td>
					<td style="text-align: center;"><?php echo $value['PayStat']; ?></td>
					<input type="hidden" name="StuExamFormId[]" value="<?php echo $value['ExamFormId']; ?>">
				</tr>
				<?php
				// if ($key == 2) { break; }
			}
			?>
		</tbody>
	</table><br>
	<input type="submit" name="updatedata" value="Update Payment Status">
	</form>
	<?php
}
elseif($RunPatch == 'icrUpdateBrIdToBrCode')
{
	exit;
	// One time activity for HBSU branch id issues in icr table
	$SqlUpdateIcrBrIdToCode = "select RgNo,FormNo,uniq_id,Branch from icrregnforms where BatchNo='1' and CfCoId='21' and CgId='1' and EmId='36'";
	$ResIcrBrIdToCode = fexecute($SqlUpdateIcrBrIdToCode);
	while ($RowIcrBrIdToCode = farray_fetch_assoc($ResIcrBrIdToCode)) 
	{
		extract($RowIcrBrIdToCode);
		$ArrIcrAutoId[] = $FormNo;
		$ArrIcrBranch[] = $Branch;
	}
	foreach ($ArrIcrAutoId as $IcrAutoIndex => $IcrId) 
	{
		$BranchId = $ArrIcrBranch[$IcrAutoIndex];
		$BrCode = get_val("SELECT branch_code FROM branch WHERE CfBrId = '$BranchId' LIMIT 1","branch_code");

		echo "<br>".$UpBrIdToCode = "UPDATE icrregnforms SET Branch = '$BrCode' WHERE FormNo='$IcrId' LIMIT 1";
		$ResBrIdToCode = fexecute($UpBrIdToCode);
		if ($ResBrIdToCode) 
		{ 
			change_log("1","$UpBrIdToCode","IcrAutoId=".$IcrId,"ICR_BrId_To_BrCode");
		}
	}
}
?>
<!-- AppTranID = PaymentTxnNo -->
</body>
</html>