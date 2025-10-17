<?php
session_start();
$ShowHeader='1';
$ShowFooter='1';
require_once("../shared/shared_files.php");
extract($_POST);	
print_r($_POST);
echo "<br>";
if ($_POST['seconds'] != '')
{
	$_SESSION['RefreshRate'] = $seconds; // Time Interval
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

if ($IteratedCount > 4) 
{
	echo "Auto Refreshed ".$IteratedCount." Times at inerval of ".$_SESSION['RefreshRate']." Seconds";
	
	$ArrUnsetSession = ['RefreshRate','iterateCounterFor'.$ActivityName,'ActivityFor'];
	foreach ($ArrUnsetSession as $UnsetIndex => $UnsetVal) 
	{
		$_SESSION[$UnsetVal] = '';
	}
}

// Run Selected Activity
if ($ActivityName != '' AND $ActivityName == '') {
	# code...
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