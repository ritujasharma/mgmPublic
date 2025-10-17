<?php
require_once("../shared/config.php");
require_once("../shared/funclib/func_chklogs.php");
require_once("../shared/funclib/func_fetch.php");
require_once("../shared/funclib/func_alert.php");
require_once("../shared/table_config.php");
require_once("../shared/CustomFunctions.php");
require_once("form_post.php");
		 
if($m_mode=='add')
{
	/* $chk_session=get_val("select count(*) as num from Sessions where SnStatus='O'","num"); 
	if($chk_session=='1')
	{
		alert_fail("list_session.php","Please Close Previously Opened Session");
		exit();
	} */
	$chk_dup=get_val("select count(*) as cnt from " . TABLE_SESSION . " where SnYear='$session' and SnName='$session_name' limit 1","cnt");
	if($chk_dup=='0')
	{
		$SnSrNo=GetSnSrNo($previous_session)+1;
		$sql_insert="INSERT INTO ". TABLE_SESSION."(SnYear, SnName, SnSrNo, SnDefault, SnStatus) VALUES ('$session','$session_name','$SnSrNo','','$status')";
		$res_insert=fexecute($sql_insert);
		if($res_insert)
		{
			$CrntSnNo=GetSnNo($SnSrNo);
			$SqlCoColleges="select * from cocolleges where SnNo='$previous_session'";
			$ResCoColleges=fexecute($SqlCoColleges);
			while($Data=farray_fetch($ResCoColleges))
			{
				extract($Data);
				$InsCoColleges="insert into cocolleges (`SnNo`, `CCgCode`, `CfCgId`, `CCoCode`, `CfCoId`, `Intake`) values ('$CrntSnNo','$CCgCode','$CfCgId','$CCoCode','$CfCoId','$Intake')";
				$ResIns=fexecute($InsCoColleges);
			}
			alert_sucess("list_session.php","Session Details Added Successfully...!");
		}
		else
		{
			alert_fail("session_form.php","Unable To Add Session Details. Try again...!");
		}
	}
	else
	{
		alert_fail("list_session.php","Duplicate Session Found...!");
		exit();
	}
}
elseif($m_mode=='edit')
{
	$sql_update="update ". TABLE_SESSION." set SnStatus='$status' where SnNo='$SnNo' "; //die();
	$res_update=fexecute($sql_update);
	if($res_update)
	{
		alert_sucess("list_session.php","Session Status Updated Successfully...!");
	}
	else
	{
		alert_fail("list_session.php","Unable To Update Session Details. Try again...!");
		exit;
	}
}
F_db_close($conn);
?>