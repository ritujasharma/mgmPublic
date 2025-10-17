<?
$JqueryInclude='1'; 
require_once("../shared/shared_files.php");
$file_name= "PaymentLog"."_".date("d-m-Y");
header("Content-type: application/vnd.ms-excel; name='excel'");
header("Content-type: application/x-msdownload");
header("Content-Disposition: attachment; filename=$file_name.xls");
header("Pragma: no-cache");
header("Expires: 0");
$ArrUpdateValue = ['1'=>'Payment Gateway Response','2'=>'Status Api','3'=>'Excel Import Update','4'=>'Student login update'];
?>
<!DOCTYPE html>
<html>
<head>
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
	.text-center{text-align: center;}
	.text-left{ text-align: left; }
	.body_overlay {background-color: rgba(0, 0, 0, 0.6);z-index: 999;position: fixed;left: 0;top: 0;width: 100%;height: 100%;width: 100%;height: 100%;display: none;}
	.body_overlay div {position:absolute;left:50%;top:50%;margin-top:-32px;margin-left:-32px;}

</style>
</head>
<body>

<table border="1" class="table table-hover">
	<caption class="text-center" style="font-weight: bold;">Payment Records</caption>
		<thead>
			<th class="text-center">Sr. No.</th>
			<th class="text-left">Update Type</th>
			<th class="text-center">Transaction No</th>
			<th class="text-center">Payment Amount</th>
			<th class="text-center">Payment Date</th>
			<th class="text-center">Payment Status</th>
		</thead>
		<tbody>
		<?php
			if ($PayStat == 'All') { $condi = ""; }else{ $condi = "  AND user_id='$PayStat'"; }
			$PendingRecordPagi = "SELECT * FROM CtChangeLog WHERE activity_for='PayRes' AND activity LIKE '%$feeTyp%' $condi ORDER BY user_id";

			$PendingRecord=$PendingRecordPagi.$PagiCondi;
			$PendingRecordRes = fexecute($PendingRecord);
			if ($page==1) {$PayCnt = 1;}else{$PayCnt=$start+1;}

			$TotalData = fnum_rows($PendingRecordRes);
			while($PendingRecordRow = farray_fetch($PendingRecordRes))
			{
				extract($PendingRecordRow);
				$ExplodeMsg = explode("|", $activity);

					$Status = $ExplodeMsg[0];
					$AppTranID = $ExplodeMsg[1];
					$BnkTranID = $ExplodeMsg[2];
					$BnkTranRefNo = $ExplodeMsg[3];
					$BnkId = $ExplodeMsg[4];
					$Amt = $ExplodeMsg[5];
					$Udf1 = $ExplodeMsg[6];
					$Udf2 = $ExplodeMsg[7];
					$Udf3 = $ExplodeMsg[8];
					$Udf4 = $ExplodeMsg[9];
					$Udf5 = $ExplodeMsg[10];
					$TxnId = $ExplodeMsg[11];
					$PayeeName = $ExplodeMsg[12];
					$TotalAmt = $ExplodeMsg[13];
					$PortalFee = $ExplodeMsg[14];
					$TxnMsg = $ExplodeMsg[15];
					$TxnUniqueNo = $ExplodeMsg[16];

					if ($PayStat == 'All') { $index = $user_id; }
					else{ $index = $PayStat; }
				?>
				<tr>
					<td class="text-center"><?php echo $PayCnt; ?></td>
					<td><?php echo $ArrUpdateValue[$index] ; ?></td>
					<td class="text-center"><?php echo $AppTranID; ?></td>
					<td class="text-center"><?php echo $Amt; ?></td>
					<td class="text-center"><?php echo $activity_time; ?></td>
					<td class="text-center"><?php echo $Status; ?></td>
				</tr>
				<?php
				$PayCnt++;
			}
			if ($TotalData == 0) { ?>
				<tr><td class="astric" colspan="5" align="center">No Data Found...!</td></tr>
			<?php } ?>
	</table>

</body>
</html>