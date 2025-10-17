<?php
define(MODULE, "AF");
define(UPDATE_STAT, "0"); 
//0 : default update status 
//1 : Payment Updated Successfully 
//2 : Already Payment status is paid 
//3 : Txn No Not found

require_once("../shared/shared_files.php");

/*require_once ("../shared/config.php");
require_once ("../shared/funclib/func_fetch.php");
require_once ("../shared/funclib/func_security.php");
require_once ("../shared/funclib/func_combobox.php");
require_once ("../shared/funclib/func_alert.php");
require_once ("../shared/combo.php");
require_once ("../shared/ParamConfig.php");
require_once ("../shared/CustomFunctions.php");*/

$UpdateCount = "0";
$CurrentDate=date('d-m-Y');
$CurrentTime = date('Y-m-d H:i:s');

$GetTempNoOfRw = get_val("SELECT count(AppID) as cnt FROM `TempPayRes` where UpdateStat='".UPDATE_STAT."'","cnt");
echo "<p>Total No Of Records : </p>".$GetTempNoOfRw; 
echo "<br><br>"; 

$TempSql ="SELECT AppID,PGTxnID FROM `TempPayRes` where UpdateStat='".UPDATE_STAT."' limit 100";
/*$AppID = "'652319186";
echo $TempSql ='SELECT AppID,PGTxnID FROM `TempPayRes` where AppID="'.$AppID.'"';*/
$TempRes = fexecute($TempSql);

while($TempRow = farray_fetch($TempRes))
{
	extract($TempRow);
	
	$PGTxnNo = substr($AppID, 1);
	$PGTxnID = substr($PGTxnID, 1);

	//$GetStuId = get_val("SELECT StuId from PaymentResponse where PaymentTxnNo='$PGTxnNo' limit 1","StuId");
	$GetStuPayResDetSql = "SELECT PaymentId,Module,StuId,SnNo,CoId,CgId,EmId from PaymentResponse where PaymentTxnNo='$PGTxnNo' and Module='".MODULE."' limit 1";
	
	$GetStuPayResDetRes = fexecute($GetStuPayResDetSql);
	$GetStuPayResDetRow = farray_fetch($GetStuPayResDetRes);
	$GetStuPayNoOfRw = mysqli_num_rows($GetStuPayResDetRes);

	if($GetStuPayNoOfRw!="")
	{
		$PayAutoId = $GetStuPayResDetRow['PaymentId'];
		$PayModule = $GetStuPayResDetRow['Module'];
		$PayStuId = $GetStuPayResDetRow['StuId'];
		$PaySnNo = $GetStuPayResDetRow['SnNo'];
		$PayCoId = $GetStuPayResDetRow['CoId'];
		$PayCgId = $GetStuPayResDetRow['CgId'];
		$PayEmId = $GetStuPayResDetRow['EmId'];

		//First Check stuid success pay status
		$CheckPayStat = get_val("SELECT StuAdmPayId from StuAdmPaymentDetails where StuAdmPaySnNo='$PaySnNo' and StuAdmPayCoId='$PayCoId' and  StuAdmPayEmId='$PayEmId' and  StuAdmPayCgId='$PayCgId' and StuAdmPayStuId='$PayStuId' and StuAdmPayModule='".MODULE."' and StuAdmPayType='1' and StuAdmPaidStat='1' and StuAdmPayStat='1'","StuAdmPayId");

		if($CheckPayStat!="")
		{
			$UpdTempPaySql = 'UPDATE TempPayRes set UpdateStat="2" where AppID="'.$AppID.'" limit 1';
			$UpdTempPayRes = fexecute($UpdTempPaySql);
			if($UpdTempPayRes)
			{
				echo "Already Payment is paid";
			}
		}
		else
		{
			$PayResSql = "SELECT * from StuAdmPaymentDetails where StuAdmPaySnNo='$PaySnNo' and StuAdmPayCoId='$PayCoId' and  StuAdmPayEmId='$PayEmId' and  StuAdmPayCgId='$PayCgId' and StuAdmPayStuId='$PayStuId' and StuAdmPayModule='".MODULE."' and  StuAdmPayType='1' and StuAdmPaidStat='1' and StuAdmPayStat!='1' order by StuAdmPayId DESC limit 1";
			$PayResResult = fexecute($PayResSql);
			$PayResRow = farray_fetch($PayResResult);
			extract($PayResRow);

			//Update StuAdmPaymentDetails Tbl
			$UpdPayDetSql = "UPDATE StuAdmPaymentDetails set StuAdmPayMode='ONLINE' , StuAdmPayRefNo='$PGTxnNo' , StuAdmPayStat='1' , StuAdmPayResId='$PayAutoId' where StuAdmPayId='$StuAdmPayId' and StuAdmPayStuId='$PayStuId' and StuAdmPayModule='".MODULE."' limit 1";
			$UpdPayDetRes = fexecute($UpdPayDetSql);

			//Update StuAdmFeesParent Tbl
			if($UpdPayDetRes)
			{
				$GetDueAmnt = get_val("SELECT StuAdmFeesDue from StuAdmFeesParent where StuAdmFeesId ='$StuAdmFeesId' and StuAdmFeesSnNo='$PaySnNo' and StuAdmFeesCoId='$PayCoId' and StuAdmFeesEmId='$PayEmId' and StuAdmFeesCgId='$PayCgId' and StuAdmFeesStuId='$PayStuId' limit 1","StuAdmFeesDue");

				if($GetDueAmnt!="0")
				{
					$UpdFeeParentSql = "UPDATE StuAdmFeesParent set StuAdmFeesPaid='$GetDueAmnt' , StuAdmFeesDue='0' , StuAdmFeesStat='1' where StuAdmFeesId ='$StuAdmFeesId' limit 1";
					
					$UpdFeeParentRes = fexecute($UpdFeeParentSql);

					if($UpdFeeParentRes)
					{
						//Update StuAdmFeesChild Tbl
						$UpdFeeChildSql = "UPDATE StuAdmFeesChild set StuAdmFeesHeadStat='1' where StuAdmFeesId='$StuAdmFeesId' and StuAdmFeesChId='$StuAdmFeesChId' limit 1";
						$UpdFeeChildRes = fexecute($UpdFeeChildSql);

						if($UpdFeeChildRes)
						{
							//Update PaymentResponse Tbl
							$PaymentMsg = "PaymentStat Manually Updated With Data Recieved By MAHAIT On ".$CurrentDate;
							$UpdPaymntResSql = "UPDATE PaymentResponse set PaymentTxnId='$PGTxnID',PaymentStat='1',PaymentMsg = '$PaymentMsg' where Module='".MODULE."' and SnNo='$PaySnNo' and CoId='$PayCoId' and EmId='$PayEmId' and CgId='$PayCgId' and StuId='$PayStuId' and PaymentTxnNo='$PGTxnNo'";
							$UpdPaymntResResult = fexecute($UpdPaymntResSql);
							if($UpdPaymntResResult)
							{
								$UpdTempPaySql = 'UPDATE TempPayRes set UpdateStat="1" , EntryTime="'.$CurrentTime.'" where AppID="'.$AppID.'" limit 1';
								$UpdTempPayRes = fexecute($UpdTempPaySql);
								if($UpdTempPayRes)
								{
									$UpdateCount++;
									echo "<br><br>"."<b>".$PGTxnNo." - ".$PaymentMsg."</b>";
								}
							}
							else
							{
								echo "Unable to update PaymentResponse";
							}
						}
						else
						{
							echo "Unable to update StuAdmFeesChild";
						}
					}
					else
					{
						echo "Unable to update StuAdmFeesParent";
					}
				}
			}
			else
			{
				echo "Unable to update StuAdmPaymentDetails";
			}
		}	
	}
	else
	{
		$UpdTempPaySql = 'UPDATE TempPayRes set UpdateStat="3" where AppID="'.$AppID.'" limit 1';
		$UpdTempPayRes = fexecute($UpdTempPaySql);
		if($UpdTempPayRes)
		{
			echo "<b><p style='color:red'>".$PGTxnNo."- Transaction No Not Found..!</p></b>";
		}
	}
}
echo "<br><br><b><p style='color:green'>Payment Updated Count :".$UpdateCount."</p></b>";
?>