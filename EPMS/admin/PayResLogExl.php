<?
$JqueryInclude='1'; 
require_once("../shared/shared_files.php");
date_default_timezone_set('Asia/Kolkata');
$TimeStamp=date('d-m-Y h:i:s A');
header("Content-type: application/octet-stream");  
header("Content-Disposition: attachment; filename=PaymentResponseLog.xls");  
header("Pragma: no-cache");  
header("Expires: 0");  
?>
<!DOCTYPE html>
<html>
<head>
	<style type="text/css">
		.text-center{ text-align: center; }
	</style>
</head>
<body>
<table border="1" style="border-collapse: collapse;">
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
			?>
			</tr>
    	</tbody>
</table>
</body>
</html>