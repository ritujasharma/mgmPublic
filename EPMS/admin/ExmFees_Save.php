<?
ini_set("display_errors","0");
include("../shared/config.php");
include("../shared/table_config.php");
require_once("../shared/funclib/func_chklogs.php");
$role=$_SESSION['user_role'];func_check_logged($role,'../index.php');
require_once('../shared/funclib/func_fetch.php');
require_once("../shared/funclib/func_alert.php"); 
date_default_timezone_set("Asia/Kolkata"); $date=date("Y-m-d h:i:s");
extract($_POST);

/*
$chk_fessmaster=get_val("select id from CtFeeMaster where CoCode='$courses' and EmId='$EmId' and StrId='$branch' and EsId='$sel_subject' ","id");
if($chk_fessmaster){alert_fail("list_fees_details_new.php","Duplicate Data Found...!");exit();}*/

if($fees_type=='SL')
{
	print_r($CtFeeHeads_id);
	foreach ($hid_EsId as $key => $EsId) 
	{
		//$query="select Id from CtFeeHeads where HeadType='$fees_type'";
		//$result =fexecute($query);
		//while ($data = farray_fetch($result))
		//{
			$Id=$CtFeeHeads_id[$key];
			$ind_fess="indfees_".$EsId."_".$Id;
			$for_fess="forfees_".$EsId."_".$Id;
			echo $india_fees=$_REQUEST[$ind_fess];
			echo $frgn_fees=$_REQUEST[$for_fess];
			/*echo $is_reg=$_REQUEST[$EsId."_".$Id."_R_fees"]; if($is_reg!="Y"){$is_reg="N";}
			echo $is_rep=$_REQUEST[$EsId."_".$Id."_X_fees"]; if($is_rep!="Y"){$is_rep="N";}*/
			$is_rep=$_REQUEST[$EsId."_".$Id."_s_type"];
			if($india_fees!='0' or $frgn_fees!='0')
			{
				$ins_CtFeeMaster="insert into CtFeeMaster (`CoCode`, `StrId`, `EmId`, `EsId`, `FeeLvl`) values ('$courses','$branch','$EmId','$EsId','$fees_type')";
				$res_CtFeeMaster=fexecute($ins_CtFeeMaster);

				$FeeMasterId=get_val("select Id from CtFeeMaster where CoCode='$courses' and StrId='$branch' and EmId='$EmId' and EsId='$EsId' and FeeLvl='$fees_type' limit 1","Id");
				$ins_CtFeeMasterChild="insert into CtFeeMasterChild (`FeeMasterId`, `FeeType`, `IndFee`, `FrgnFee`, `FeeLvl`,`StuType`) values ('$FeeMasterId','$Id','$india_fees','$frgn_fees','$fees_type','$is_rep')";
				$res_CtFeeMasterChild=fexecute($ins_CtFeeMasterChild);
			}
		//}
	}
	/*if($res_CtFeeMasterChild)
	{
		alert_sucess("list_fees_details_new.php","Fee Details Added Successfully...!"); 
	}*/

	
}
else
{
	$query="select Id,HeadType from CtFeeHeads where HeadType in ('$fees_type','LF')";
	$result =fexecute($query);
	while ($data = farray_fetch($result))
	{
		$Id=$data['Id'];
		$HeadType=$data['HeadType'];
		$india_fees=$_REQUEST[$Id."_I_fees"];
		//echo $fees_typ=$_REQUEST[$Id."_fees_typ"];
		$frgn_fees=$_REQUEST[$Id."_F_fees"];
		//$is_reg=$_REQUEST[$Id."_R_fees"]; if($is_reg!="Y"){$is_reg="N";}//$is_rep=$_REQUEST[$Id."_X_fees"]; if($is_rep!="Y"){$is_rep="N";}
		$is_rep=$_REQUEST[$EsId."_".$Id."_s_type"];
		if($india_fees!='0' or $frgn_fees!='0')
		{
			$ins_CtFeeMaster="insert into CtFeeMaster (`CoCode`, `StrId`, `EmId`, `EsId`, `FeeLvl`) values ('$courses','$branch','$EmId','$sel_subject','$HeadType')";
			$res_CtFeeMaster=fexecute($ins_CtFeeMaster);

			$FeeMasterId=get_val("select Id from CtFeeMaster where CoCOde='$courses' and StrId='$branch' and EmId='$EmId' and EsId='$sel_subject' and FeeLvl='$HeadType' limit 1","Id");

			$ins_CtFeeMasterChild="insert into CtFeeMasterChild (`FeeMasterId`, `FeeType`, `IndFee`, `FrgnFee`, `FeeLvl`,`StuType`) values ('$FeeMasterId','$Id','$india_fees','$frgn_fees','$HeadType','$is_rep')";
			$res_CtFeeMasterChild=fexecute($ins_CtFeeMasterChild);
		}
	}
	
}
if($res_CtFeeMasterChild)
{
	alert_sucess("fees_master.php?faculty=$faculty&courses=$courses&semester=$semester","Fee Details Added Successfully...!"); 
}
else
{
	alert_fail("list_fees_details_new.php","Something Went Wrong, Please Try Again...!");
}




?>
