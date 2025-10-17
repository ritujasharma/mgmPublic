<?php
session_start();
$login_id=$_SESSION['login_id'];
date_default_timezone_set('Asia/Kolkata');
$TimeStamp=date('Y-m-d h:i:sa');
require_once("../shared/shared_files.php");
extract($_POST);
$SpecialValue = $_GET['spcl_value'];
if($SpecialValue == 'From')
{
    ?> <script type="text/javascript">$(".abc").hide(); </script> <?php
	$ValidArray=['ToDate'];
    foreach($ValidArray as $HtmlEle)
    {
        ?><script>$("#<? echo $HtmlEle;?>").val("");</script><?php
    }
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
elseif($SpecialValue == 'View')
{
    ?><script type="text/javascript">$(".abc").show(); </script> 
    <table class="table table-hover">
    	<thead>
    		<?php
			    $GetColName = "SHOW COLUMNS FROM PaymentResponse";
			    $ResColName = fexecute($GetColName);
				while ($GetColName = farray_fetch($ResColName))
				{
					extract($GetColName);
					$ArrCol[] = $GetColName['Field'];
					?><th><?php echo $GetColName['Field']; ?></th><?php
				}
				$TotalCol = count($ArrCol);
				// echo "<pre>";
				// print_r($ArrCol);
			?>
    	</thead>
    	<tbody>
		    <?php
				$SqlPayRes = "SELECT * FROM PaymentResponse WHERE PaymentStat='1' AND PaymentDate BETWEEN '$FromDate' AND '$ToDate'";
				$ResPayRes = fexecute($SqlPayRes);
				$i = fnum_rows($ResPayRes);
				while ($GetPayRes = farray_fetch($ResPayRes))
				{
					extract($GetPayRes);
					// echo "<pre>";
					// print_r($GetPayRes);
					?>
					<tr>
						<?php
							foreach ($ArrCol as $key => $value)
							{
								?>
								<td class="text-center" style="mso-number-format:'@';">
									<?php if($$value != '') { echo $$value; }else{ echo "-"; } ?>
								</td>
								<?php
							}
						?>
					</tr>
					<?php
				}
				if ($i==0)
				{
					?><script type="text/javascript">$("#excel").prop('disabled',true); </script><?php
				}
				else
				{
					?><script type="text/javascript">$("#excel").prop('disabled',false); </script><?php
				}
			?>
			</tr>
    	</tbody>
    </table>
<?php
}