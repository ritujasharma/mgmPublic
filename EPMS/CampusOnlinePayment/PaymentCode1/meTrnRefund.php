<?
require_once ("../../shared/config.php");
require_once ("../../shared/funclib/func_fetch.php");
require_once ("../../shared/funclib/func_combobox.php");
require_once ("../../shared/funclib/func_alert.php");
require_once ("../../shared/combo.php");
require_once ("../../shared/ParamConfig.php");
require_once ("../../shared/CustomFunctions.php");
require_once ("../../shared/ApiFunctions.php");

extract($_POST);

$algo="SHA256";
$randnum = rand(111111111,999999999);
$msg=$amount.'T_00117'.$randnum.'REFUND'.'https://qa.phicommerce.com/pg/api/command';
$key="c84b2f015d854e7c9ad523986ef86c79";
$raw_opt="false";
$a= hash_hmac($algo,$msg,$key);//below all filleds are used to generate a hash///
?>
<html>
<head>
</head>
<body>
<div id="form" ><!--form url form post is coming from paramconfig $payUrl(PAYMENT_PAY_URL_1)-->
    <form id='myForm' name='myForm' action='https://qa.phicommerce.com/pg/api/command' method='post' enctype="application/x-www-form-urlencoded"> 
		<table width="40%" height="100" border='1' align="center"><caption><font size="4" color="blue"><b>Integration Kit</b></font></caption></table>
			<table width="40%" height="100" border='1' align="center">
				<tr>
					<td>Parameter Name:</td><td>Parameter Value:</td>
				</tr>
				<tr>
					<td colspan="2"> Compulsory information</td>
				</tr>
				<tr> 
					<td>Merchant Id	:</td><td><input type="hidden" name="merchantID" value="T_00117" /> </td>
				</tr>
				<tr>
					<td>Merchant TxnNo:</td><td><input type="text" name="merchantTxnNo" value="<? ECHO $randnum;?>" /> </td>
				</tr>
				<tr>
					<td>Orginal TxnNo:</td><td><input type="text" name="originalTxnNo" value="565639416" /> </td>
				</tr>
				<tr>
					<td>Amount	:</td><td><input type="text" name="amount" value="500" /> </td>
				</tr>
				<tr>
					<td>TransactionType:</td><td><input type="text" name="transactionType" value="REFUND" /> </td>
				</tr>
				<tr>
					<td>CustomerEmailId:</td><td><input type="text" name="customerEmailId" value="<? echo $email;?>" />  </td>
				</tr>
				<tr>
					<td>TransactionType:</td><td><input type="text" name="transactionType" value="SALE" />  </td>
				</tr>
				<tr>
					<td>Hash:</td><td><input type="hidden" name="secureHash" value="<? echo $a;?>" />  </td>
				</tr>
				<tr>
					<td>Redirect URL	:</td><td><input type="hidden" name="returnURL" value="http://campus-iums.com/EDPS/CampusOnlinePayment/PaymentCode/meTrnRefundSuccess.php" /> </td>
				</tr>
				<tr>
		        	<td></td><td><INPUT TYPE="submit" value="CheckOut"></td>
		        </tr>
	      	</table>
	</form>
</div>
</body>
<script>
	function getData()
	{
		var d = new Date();
		var n = d.getTime();
		var merchantTxnNo = n +  '' +randomFromTo(0,1000);
		
		document.getElementById("merchantTxnNo").value = merchantTxnNo;
		return true;
	}
	function randomFromTo(from, to){
		return Math.floor(Math.random() * (to - from + 1) + from);
	}
	setTimeout(function(){ document.myForm.submit(); }, 3000);	
</script>
</html>


