<?php

die();
require_once("../shared/config.php");
require_once("../shared/funclib/func_fetch.php");
$sql="select * from Courses where is_branch='n'";
$res=fexecute($sql);
$i=0;
while($data=farray_fetch($res))
{
	$i++;
	$CfCoId=$data['CfCoId'];
	$CoCode=$data['CoCode'];
	$CoName=$data['CoName'];
	
	$sql_update="Insert into branch values('','NA','NA','$CoCode','$CoName','$CfCoId','','x')";
	$res_update=fexecute($sql_update);
}

echo $i. " records updated successfully...!";
?>