<?php 
require_once ("../shared/config.php");
require_once ("../shared/funclib/func_fetch.php");
require_once ("../shared/funclib/func_combobox.php");
require_once ("../shared/funclib/func_alert.php");
require_once ("../shared/combo.php");
require_once ("../shared/ParamConfig.php");
require_once ("../shared/CustomFunctions.php");
require_once ("../shared/ApiFunctions.php");
require_once("../shared/pagination.class.php");
$ArrUpdateValue = ['1'=>'Payment Gateway Response','2'=>'Status Api','3'=>'Excel Import Update','4'=>'Student login update'];
if(isset($_GET['page']) && $_GET['page'] != '')
{
	?><script>$("#AjaxResponse").empty();</script><?php
}
	// Pagination Code
	$perPage = new PerPage("100");
    $paginationlink = "PayResLogReportTbl.php?page=";
    $formid='#paymentlog';
    $responseid='#PaymentData';
    $loaderclass='.body_overlay';
    $page = 1;
    if(!empty($_REQUEST["page"]))
    {
        $page = $_REQUEST["page"];
    }
    $start = ($page-1)*$perPage->perpage;
    if($start < 0) { $start = 0; }

    $PagiCondi=" limit " . $start . "," . $perPage->perpage;
	// Pagination Code
?>
<table border="1" class="table table-hover">
	<caption class="text-left" style="font-weight: bold;">Payment Records: <span id="totalData"></span>
	</caption>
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
				<script>$("#Excel").prop('disabled', true);</script>
			<?php }
				// For Pagination
				$Result=fexecute($PendingRecordPagi);
                $rowcount=mysqli_num_rows($Result);
				$perpageresult = $perPage->getAllPageLinks($rowcount,$paginationlink,$formid,$responseid,$loaderclass); ?>
				<!-- Hidden Field On front Page -->
            	<script>   $("#rowcount").val('<? echo $rowcount; ?>');</script>
            	<!-- For Pagination-->
		</tbody>
	</table>
	<input type='hidden' name='page_href' id='page_href' value='<? echo $page; ?>'>
	<div id="pagination"><? echo $perpageresult; ?></div>
	<script type="text/javascript">
		$("#totalData").text("<?php echo $rowcount; ?>");
	</script>