<? 
require_once("../shared/shared_files.php");

$sql="SELECT * FROM `icrregnforms` WHERE `CfCoId` in (SELECT CfCoId FROM `cocolleges` WHERE `SnNo`=6 and `CfLevelId`=2) and BatchNo=6 and CfRegElgFee!=0 and CgId=45 ";
$result=fexecute($sql);
$cou=mysqli_num_rows($result);
$c=1;
while($row=farray_fetch($result))
{
	$sel_quota=$row['CfQuotaId'];
	$sel_stu_cate=$row['Caste'];
	$sel_admi_cat=$row['CfAdmiCate'];
	$sel_quota=$row['CfQuotaId'];
	$CoId=$row['CfCoId'];
	$FcId=$row['CfFcId'];
	$CfCgId=$row['CgId'];
	$FormNo=$row['FormNo'];
	$CfRegElgFee=$row['CfRegElgFee'];
	$GetCourseLevel=get_val_new("select CfLevelId from Courses where CfCoId='$CoId' limit 1","CfLevelId");

	if($sel_quota=='3' or $sel_quota=='4' or $sel_quota=='5' or $sel_quota=='6')
	{
		$sel_quota;	
	}
	//elseif($sel_stu_cate!="OPEN" AND $sel_admi_cat!="OPEN")
	elseif($sel_stu_cate!="2" AND $sel_admi_cat!="2")
	{
		$sel_quota='2';
	}
	//elseif($sel_stu_cate!="OPEN")
	elseif($sel_stu_cate!="2")
	{
		//if(($sel_stu_cate=='SC' or $sel_stu_cate=='ST') and $sel_caste_cert=='1' and $sel_caste_val=='1')
		if(($sel_stu_cate=='3' or $sel_stu_cate=='4') and $sel_caste_cert=='1' and $sel_caste_val=='1')
		{
			$sel_quota='2';
		}
		//elseif(($sel_stu_cate!='SC' AND $sel_stu_cate!='ST' AND $sel_stu_cate!='OPEN') and $sel_caste_cert=='1' and $sel_caste_val=='1' and $sel_creamy=='1')
		elseif(($sel_stu_cate!='3' AND $sel_stu_cate!='4' AND $sel_stu_cate!='2') and $sel_caste_cert=='1' and $sel_caste_val=='1' and $sel_creamy=='1')
		{
			$sel_quota='2';
		}
		else{
			$sel_quota='1';
		}
	}
	//elseif($sel_stu_cate=="OPEN")
	elseif($sel_stu_cate=="2")
	{
		$sel_quota='1';
	}
	$QueryColg="select CfCgType from " . TABLE_COLLEGE . " where CgId='$CfCgId'";
    $resultColg=fexecute($QueryColg);
    extract(farray_fetch($resultColg));
    echo $CfCgType=$CfCgType;

	$Elgfees=ElgFees($FcId,$GetCourseLevel,$sel_quota,$CfCgType,$CoId);
	$reg_fee=$Elgfees[0];
	$elg_fee=$Elgfees[1];
	echo "(".$sel_stu_cate."=".$sel_admi_cat.")".$CfRegElgFee."=".$reg_elg_fee=$reg_fee+$elg_fee;echo "<br>";
	if($CfRegElgFee!=$reg_elg_fee)
	{
			echo $upd="update icrregnforms set CfRegElgFee='$reg_elg_fee' where FormNo='$FormNo'";
			 $resupd=fexecute($upd);
	}

}
die();

$sql="SELECT *  FROM `Colleges` WHERE `CfFcId` = '1' and CfCgAffTo='1' order by  DsName asc ";
$result=fexecute($sql);
$cou=mysqli_num_rows($result);
$c=1;
while($row=farray_fetch($result))
{
	$CgCode=$row['CgCode']."E";
	$Code=$row['CgCode'];
	$CgId=$row['CgId'];
	$CgName=$row['CgName'];
	$encoPwd=base64_encode($CgCode);
	echo $c++; echo $CgName=$row['CgName']; echo "<br>";
	echo $sqlinsu="INSERT INTO `CtUserInfo`(`Id`, `Fname`, `Mname`, `Lname`, `Gender`, `MobNo`, `EmailId`, `UsrName`, `EncPass`, `FcId`, `LevelId`, `CgId`, `IsActive`, `UsrDeptId`, `UsrRole`, `CreatedBy`, `LoginOtp`) VALUES ('','$CgName','$CgCode','$CgCode','$CgCode','$CgCode','$CgCode','$CgCode','$encoPwd','1','2','$CgId','1','3','R1','','')";
	$result223424=fexecute($sqlinsu);
	//if($result)
	{
		echo $sqlog="INSERT INTO `CtLogin`(`login_id`, `uname`, `upass`, `last_modify`, `CgCode`, `role_id`, `CgRegStat`) VALUES ('','$CgCode','$encoPwd','','$Code','R1','N')";
	$result1=fexecute($sqlog);
	}
	
}


?>