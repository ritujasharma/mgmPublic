<?php
session_start();
$ShowHeader='1';
$ShowFooter='1';
require_once("../shared/shared_files.php");
extract($_POST);	
// print_r($_POST);
// echo "<br>";
if ($_POST['seconds'] != '')
{
	$_SESSION['RefreshRate'] = $seconds; // Time Interval
	$_SESSION['Iteration'] = $iteration; // Time Interval
	$_SESSION['iterateCounterFor'.$ActivityName] = 1; // Set Counter To stop at particular iterate
	$_SESSION['ActivityFor_'.$ActivityName] = $ActivityName; // Iteration For value
	$_SESSION['ActivityFor'] = $ActivityName; // To select select box value 
}
// set combo value 
$ActivityName = $_SESSION['ActivityFor'];
// check which activicity is currently iterating
$ActivityFor = $_SESSION['ActivityFor_'.$ActivityName];
$IteratedCount = $_SESSION['iterateCounterFor'.$ActivityFor];
if ($IteratedCount != '') 
{
	$IteratedCount++; 
	$_SESSION['iterateCounterFor'.$ActivityFor] = $IteratedCount; 
}

// echo "<pre>";
echo "Rate: ";print_r($_SESSION['RefreshRate']); echo "<br>";
echo "Counter : ";print_r($_SESSION['iterateCounterFor'.$ActivityFor]);
echo "<br> Counter For : ";print_r($_SESSION['ActivityFor_'.$ActivityName]);
echo "</pre>";
$RunCounter = $_SESSION['Iteration'];
if ($IteratedCount > $RunCounter) 
{
	echo "Auto Refreshed ".$IteratedCount." Times at inerval of ".$_SESSION['RefreshRate']." Seconds";
	
	$ArrUnsetSession = ['RefreshRate','iterateCounterFor'.$ActivityName,'ActivityFor'];

	foreach ($ArrUnsetSession as $UnsetIndex => $UnsetVal) 
	{
		$_SESSION[$UnsetVal] = '';
	}
}
else
{	
	$TodaysDate=date('Y-m-d');
	$TodaysDate='2021-01-20';
	if ($ActivityName != '' AND $ActivityName == 'payres') 
	{
		$ServiceID = PAYMENT_SERVICE_ID;
		$MerchantID = "IUMS@2006047302";
		$RequestUrlLive = "https://molpg.mahaonline.gov.in/PGWAY/";//LIVE KIT PG URL
		$RequestUrlTest = "http://testpg.mahaonlinegov.in/PGWAY/";//TEST KIT PG URL
		$PasswordTest = "d5HqSxp8eNeJw7P";//TEST KIT PASSWORD
		$PasswordLive = "sK3H2nqOzTdKtbx";//LIVE KIT PASSWORD
		?>
		<table border="1" class="table table-hover">
			<caption class="text-left" style="font-weight: bold;">Payment Records ( Response Pending ) : 
				<span id="totalData"></span>
			</caption>
			<thead>
				<th class="text-center">Sr. No.</th>
				<th class="text-center">Transaction No</th>
				<th class="text-center">Payment Amount</th>
				<th class="text-center">Transaction Date</th>
			</thead>
			<tbody>
			<?php
			$PendingRecord ="SELECT PaymentId,PaymentTxnNo,PaymentAmnt,InitiateTime from PaymentResponse where PaymentStat='0' AND (`Msg` IS NULL OR `Msg` LIKE '%Pending%') AND InitiateTime LIKE '%$TodaysDate%' LIMIT 2";
			//echo '<br>'.$PendingRecord ="SELECT PaymentId,PaymentTxnNo,PaymentAmnt,InitiateTime from PaymentResponse where PaymentStat='0' AND InitiateTime LIKE '%$TodaysDate%'";
			$ResPendingRecord = fexecute($PendingRecord);
			while ($RowPendingRecord = farray_fetch_assoc($ResPendingRecord)) 
			{
				extract($RowPendingRecord);
				?>
				<tr>
					<td class="text-center"><?php echo ++$PayCnt; ?></td>
					<td class="text-center"><?php echo $PaymentTxnNo; ?></td>
					<td class="text-center"><?php echo $PaymentAmnt; ?></td>
					<td class="text-center"><?php echo $InitiateTime; ?></td>
				</tr>
				<?php
				$PaymentDate = date("Y-m-d", strtotime($InitiateTime));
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
					$UpdApiPayTyp = 5; 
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
			}
			?>
			</tbody>
		</table>
		<?php
	}
}

?>
<!DOCTYPE html>
<html>
<body>
	<head>
		<meta http-equiv="refresh" content="<?php echo $_SESSION['RefreshRate'];?>">
		<style type="text/css">
			table thead tr {
				background-color:#d8d6d4;
			}
			table thead th {
				font-size:14px;
				padding:3px !important;
				padding-left:05px !important;
			}
			table tbody td {
				font-size:12px;
				padding:2px !important;
				padding-left:05px !important;
			}
			.astric { color: red; }
			.btn-sty { margin-top: 25px; width: 100%; }
			.text-center{text-align: center;}
			.text-left{ text-align: left; }
			.body_overlay {background-color: rgba(0, 0, 0, 0.6);z-index: 999;position: fixed;left: 0;top: 0;width: 100%;height: 100%;width: 100%;height: 100%;display: none;}
			.body_overlay div {position:absolute;left:50%;top:50%;margin-top:-32px;margin-left:-32px;}

		</style>
	</head>
	<form name="activity" id="activity" method="POST" class="form-group" enctype="multipart/form-data"> 
	<div class="body_overlay"><div><img src="../images/loading11.gif" width="80px" height="80px"/></div>
	</div>
	<div class="container-fluid">
		<!-- Panel Start -->
		<div class="panel panel-default">
			<div class="panel-heading" style="padding-top:3px;padding-bottom:3px;">
				<div class="row">
					<div class="col-md-6">
						<strong>Perform Activity</strong>
					</div>
				</div>
			</div>
			<div class="panel-body">
				<!-- Line One Start -->
				<div class="row">
					<div class="col-md-2">
						<label>Enter No. Of Seconds <span style="color: red;">*</span></label>
						<input type="number" name="seconds" id="seconds" placeholder="Enter No. of Seconds" class="form-control">
					</div>
					<div class="col-md-2">
						<label>Enter No. Of Iteration<span style="color: red;">*</span></label>
						<input type="number" name="iteration" id="iteration" placeholder="Enter No. of Iteration" class="form-control">
					</div>
					<div class="col-md-2">
						<?php 
						$ArrActivities = ['Update Payment Response'];
						$ArrActVal = ['payres'];
						?>
						<label>Activity for<span style="color: red;">*</span></label>
						<select name="ActivityName" id="ActivityName" class="form-control">
							<option value="">Select</option>
							<?php 
							foreach ($ArrActVal as $ActIndex => $ActVal)
							{
								?>
								<option value="<?php echo $ActVal; ?>" 
									<?php if ($ActivityName == $ActVal) { echo "selected"; } ?> >
									<?php echo $ArrActivities[$ActIndex]; ?>
								</option>
								<?php
							}
							?>
						</select>
					</div>
					<div class="col-md-2" style="margin-top: 25px;">
						<input type="button" name="setactivity" id="setactivity" value="Set Activity" class="btn btn-info">
					</div>
				</div>
			</div>
		</div>
	</div>
	</form>
<script>
	$(document).ready( function () {
		$("#setactivity").click(function(){
			var second = $("#seconds").val();
			var ActivityName = $("#ActivityName").val();
			if (second == '') { alert("Please Enter Seconds...!"); return false; }
			if (ActivityName == '') { alert("Please Select Activity For...!"); return false; }
			else{ $("#activity").submit(); }
		});
	});
</script>
</body>
</html>