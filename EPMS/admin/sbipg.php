<?php
$ArrPayInfoHeaders=["Module","Amount","OtherDetails"];
$ArrPayInfoValues=["TestSbi","300","MyExtraData"];

$StrPayInfoHeaders=implode("*", $ArrPayInfoHeaders);
$StrPayInfoValues=implode("*", $ArrPayInfoValues);
$ArrPayInfo=[$StrPayInfoHeaders, $StrPayInfoValues];
$StrPayInfo=implode("^", $ArrPayInfo);

$OnClick = "../SBIEPAY/PayRequest.php?A=".base64_encode($StrPayInfo);
?>
<!DOCTYPE html>
<html>
<head>
	<meta charset="utf-8">
	<title>SBIEPAY</title>
	<style type="text/css">
		body{
			max-width: 800px;
		}
	</style>
</head>
<body>
	<form name="payment" id="payment" action="" method="POST"> 
		<h6>Pay Fees Rs. 300</h6>
		<input type="button" name="submit" id="submit" value="Pay Fees" onclick="MakePayment()">
	</form>

	<script type="text/javascript">
		function MakePayment()
		{
			window.location.href='<? echo $OnClick;?>';
		}
	</script>
</body>
</html>
<?php 

// phpinfo();

?>