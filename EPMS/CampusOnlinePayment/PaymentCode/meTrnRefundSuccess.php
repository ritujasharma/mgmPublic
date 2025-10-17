<?require_once ("../../shared/config.php");
require_once ("../../shared/funclib/func_fetch.php");
require_once ("../../shared/funclib/func_combobox.php");
require_once ("../../shared/funclib/func_alert.php");
require_once ("../../shared/combo.php");
require_once ("../../shared/ParamConfig.php");
require_once ("../../shared/CustomFunctions.php");
require_once ("../../shared/ApiFunctions.php");
extract($_POST);
print_r($_POST);die();
$sqlpayment="INSERT INTO `PaymentResponse`(`Module`, `SnNo`, `ExmId`, `EmId`, `ShId`, `RgNo`, `AfId`, `EfId`, `StuCate`, `EsId`, `PaymentOrdId`, `PaymentAmnt`, `PaymentCrncy`, `PaymentRefId`, `PaymentType`, `PaymentMode`, `PaymentStat`, `PaymentMsg`, `PaymentRcpt`, `PaymentTime`, `PaymentBy`) VALUES ('EF','1','1','34','3','MSC20190012','3','1','R','|192|193|194|','26942694684','500.00','INR','T001367066771','1','','1','Transaction successful','392540391','20190830152315','92')";
$result=fexecute($sqlpayment);

	if($result)
	{ 
		alert_sucess($url,"Transaction Success");
	}
	else
	{
		alert_fail($url,"Transaction Failed");
	}
	?>