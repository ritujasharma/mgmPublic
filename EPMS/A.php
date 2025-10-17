<html>
<head>
	<!-- <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.5.1/jquery.min.js"></script> -->
	<link rel="stylesheet" href="../bootstrap/css/bootstrap.min.css">
	<script src="../bootstrap/js/bootstrap.min.js"></script>
	<script src="../js/jquery.min.js"></script>
	<style type="text/css">
		.body_overlay {background-color: rgba(0, 0, 0, 0.6);z-index: 999;position: fixed;left: 0;top: 0;width: 100%;height: 100%;width: 100%;height: 100%;display: none;}
    	.body_overlay div {position:absolute;left:50%;top:50%;margin-top:-32px;margin-left:-32px;}
	</style>
	
</head>
<body>
<?php
function error_log_r()
{
	date_default_timezone_set('Asia/Kolkata');
	$PG_Res_Time = date('Y-m-d H:i:s');
	echo $msg="\r\n"."aaaRRRRRRRRRR".$PG_Res_Time;
	$payres_log_file = "../admin/A.log";  

	error_log($msg,3,$payres_log_file);
	///return $msg;
}
///echo "<script>location='https://www.google.com/'</script>";

?>
<!-- <script type="text/javascript">
	/*function sam_click(clicked)
	{

		var x="<?php/// error_log_r(); ?>";
		alert(x);
		return false;
	}*/
	setTimeout(function(){ ///var x="<?php //error_log_r(); ?>";
	 alert();
	 }, 1000);
</script> -->
</body>
</html>