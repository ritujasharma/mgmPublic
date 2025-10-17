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

if(isset($_GET['page']) && $_GET['page'] != '')
{
	?><script>$("#AjaxResponse").empty();</script><?php
}
	// Pagination Code
	$perPage = new PerPage("100");
    $paginationlink = "UpdatePaymentDataTbl.php?page=";
    $formid='#updatePayment';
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
			if ($paymentTable == 'PaymentResponse') 
			{
				if ($FromDate == $ToDate) { $TimeCondi = " DATE(InitiateTime) = '$FromDate'"; }
				else{ $TimeCondi = " DATE(InitiateTime) BETWEEN '$FromDate' AND '$ToDate'"; }

				$MsgCondi = " ( `Msg` IS NULL OR `Msg` LIKE '%Pending%' )";

				if ($feeTyp == 'EF') 
				{ 
					$SuccRecordCondi = " AND EfId NOT IN (SELECT EfId FROM PaymentResponse WHERE PaymentStat='1' AND Module='$feeTyp' AND Msg LIKE '%Success%' AND $TimeCondi )"; 
				}

				$PendingRecordPagi ="SELECT StuId, PaymentId, PaymentTxnNo, PaymentAmnt, DATE_FORMAT(DATE(InitiateTime), '%Y-%m-%d') AS InitiateTimeS, Msg, PaymentStat from PaymentResponse where Module='$feeTyp' AND PaymentStat='0' AND ($TimeCondi) AND $MsgCondi $SuccRecordCondi ORDER BY StuId";
				$AutoId = 'PaymentId';
				$InitiateTime = 'InitiateTimeS';
			}
			else
			{
				if ($PayStat == 'All') { $condi = ""; }else{ $condi = "  AND Msg LIKE '%$PayStat%'"; }
				$PendingRecordPagi = "SELECT * from TempPayResUpdate where status='0' AND module='$feeTyp' $condi";
				$AutoId = 'id';
				$InitiateTime = 'PaymentDate';
			}

			$PendingRecord=$PendingRecordPagi.$PagiCondi;
			$PendingRecordRes = fexecute($PendingRecord);
			if ($page==1) {$PayCnt = 1;}else{$PayCnt=$start+1;}

			$TotalData = fnum_rows($PendingRecordRes);
			while($PendingRecordRow = farray_fetch($PendingRecordRes))
			{
				extract($PendingRecordRow);
				?>
				<tr>
					<td class="text-center"><?php echo $PayCnt; ?></td>
					<td class="text-center">
						<?php
						if ($stuIdShow == '1') { echo "<span class='ShowStu'> ( ".$StuId." ) </span>"; }
						echo $PaymentTxnNo; 
						?>
					</td>
					<td class="text-center"><?php echo $PaymentAmnt; ?></td>
					<td class="text-center"><?php echo $$InitiateTime; ?></td>
					<input type="hidden" name="ArrPaymentId[]" value="<?php echo $$AutoId; ?>">
					<input type="hidden" name="ArrPaymentTxnNo[]" value="<?php echo $PaymentTxnNo; ?>">
					<input type="hidden" name="ArrPaymentAmnt[]" value="<?php echo $PaymentAmnt; ?>">
					<input type="hidden" name="ArrPaymentDate[]" value="<?php echo $$InitiateTime; ?>">
				</tr>
				<?php
				$PayCnt++;
			}
			if ($TotalData == 0) { ?>
				<tr><td class="astric" colspan="4" align="center">No Data Found...!</td></tr>
			<?php }
			if ($PayCnt > 0){ ?><script>$("#UpPayData").prop('disabled', false);</script><?php }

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
