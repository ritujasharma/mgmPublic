<?php
require_once("../shared/shared_files.php");
extract($_POST);
$CgCode=$_SESSION['CgCode'];
$SpclValue=$_REQUEST['spcl_value'];
$login_id=$_SESSION['login_id'];
//$branch_name=get_val("select branch_name from ". TABLE_BRANCH ." where CfBrId='$sel_branch' and CfCoId='$m_sel_course' limit 1","branch_name");

foreach ($ArrFormNo as $key => $value) 
{
	if(in_array($value, $Paid))
	{
		$amount=get_val("select CfRegElgFee from icrregnforms where FormNo='$value' and BatchNo='$sel_session' and CfCoId='$sel_course'  and CgCode='$CgCode' and EmId='$EmId' limit 1","CfRegElgFee");
		
		$sqlinfo="select password,Mobile,EMail from icrregnforms where FormNo='$value' limit 1";
		$resinfo=fexecute($sqlinfo);
		$info=farray_fetch($resinfo);
		extract($info);

		$sql="INSERT INTO `payment_response`(`order_id`, `order_status`, `amount`, `merchant_param1`, `merchant_param2`, `merchant_param3`, `merchant_param4`, `merchant_param5`, `trans_date`) VALUES ('$value','sucess','$amount','$sel_session','AdmFees','','','$EmId','$CurrentTime')";
		$res=fexecute($sql);
		
		//$Message=rawurlencode("Dear ".$stu_fname." ".$stu_lname.", you have successfully registered. Your username is ". $EMail ." and password is: ". base64_decode($password) .". Keep this information for further reference or login. From: ". MSG_SENDER .".");
		$Message=rawurlencode("Dear user, your Username: " . $EMail ." and Password: ". base64_decode($password) ." From: MUHS.edu.in");
		//Function To Send Text Message...
		TEXT_MSG($Mobile, $Message);echo "<br>";
	}
	else{
		$sqldel="delete from payment_response where order_id='$value' and order_status='sucess' and merchant_param1='$sel_session' and merchant_param2='AdmFees' and merchant_param5='$EmId' ";
		$del=fexecute($sqldel);
	}

}
if($res or $del)
{
	alert_sucess('IcrPaidStudent.php','Payment Status Updated Successfully...!');
}
else
{
	alert_sucess('IcrPaidStudent.php','Something Went Wrong, Please Try Again...!');
	exit();
}
