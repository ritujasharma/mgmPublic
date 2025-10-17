<?php
require_once("../shared/shared_files.php");

$NewColgSql = "SELECT * FROM `College_Final` where Upd_Stat=0 limit 30";
$NewColgRes = fexecute($NewColgSql);
$NoOfRow = mysqli_num_rows($NewColgRes);
$UpdCount=0;
$NotUpdCount=0;
/*while($NewColgRow = farray_fetch($NewColgRes))
{
	extract($NewColgRow);
	echo "<br>";
	echo $IUMS_course_code."  -  ".$our_col_code."  -  ".$Collage_Code;
	echo "<br>";
	echo $CgCodeExist = get_val("SELECT CgCode from Colleges where CgCode='$our_col_code' limit 1","CgCode");
	if($CgCodeExist!="")
	{
		$UpdColgSql = "UPDATE `Colleges` SET `CfCgOtherCode`= $Collage_Code WHERE `CgCode`=$our_col_code";
		$UpdColgRes = fexecute($UpdColgSql);
		if($UpdColgRes)
		{
			$UpdCount++;
			$UpdStatusSql = "UPDATE `College_Final` SET Upd_Stat='1' where our_col_code ='$our_col_code'";
			$UpdStatusRes = fexecute($UpdStatusSql);
		}
	}
	else
	{
		$NotUpdCount++;
	}
}*/
echo "Total Update Count : ".$UpdCount;
echo "<br>";
echo "Total Not Updated Count : ".$NotUpdCount;
?>