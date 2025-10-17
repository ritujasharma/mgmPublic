<?php
$SnSrNo = GetSnSrNo($sel_session);
$BrChngReqId = get_val("SELECT CdId FROM `codes` WHERE `CdType`='CORR_REQ' and CdCode='CHBR' limit 1","CdId");
$StuCoId = get_val("SELECT EsCoId FROM `CorrectionRequest` where StuId='$StuId' and ReqType='$BrChngReqId' limit 1","EsCoId");
$StuFacId = get_val("select CfFcId from Courses where CfCoId='$StuCoId' and CoStat='1' and EntryStat='1'","CfFcId");
$StuBrId = $Branch;
$StuEmId = $Exam;
$StuCgId = $College;
$StuClgType = get_val("select CfCgType from Colleges where CgId='$StuCgId' limit 1","CfCgType");
$StuClgStat = get_val("select CfCgStat from Colleges where CgId='$StuCgId' limit 1","CfCgStat");
$ExpldClgStat = array_filter(explode("|", $StuClgStat));
$StudCollegeStatus = $ExpldClgStat[1];

$SqlStudDetails="select per.StuRgNo,per.StuId,per.StuUniqId,per.StuAppNo,per.StuGender, res.StuPhyHand,res.StuSocialRes,res.StuConstiCate,res.StuAdmScheme,res.StuNonCrmCert from  TabStuPersonal as per join TabStuReservation as  res ON per.StuId = res.StuId where  per.stuId='$StuId' and per.StuStat='1'";
$ResStudDetails=fexecute($SqlStudDetails);
$RowStudDetails=farray_fetch($ResStudDetails);

$StuUniqId = $RowStudDetails['StuUniqId'];
$Gender = $RowStudDetails['StuGender'];
$StudentCategory = $RowStudDetails['StuConstiCate'];
$SocialReservation = $RowStudDetails['StuSocialRes'];
$IsHandicap = $RowStudDetails['StuPhyHand'];
$StuAdmScheme = $RowStudDetails['StuAdmScheme'];
$StuNonCrmCert = $RowStudDetails['StuNonCrmCert'];
$StuAppNo = $RowStudDetails['StuAppNo'];

$StuAddDetailSql = "SELECT StuMobNo,StuEmailId,StuNationality from TabStuAddress where StuId='$StuId' and StuUniqId='$StuUniqId' and StuStat='1' limit 1";
$StuAddDetailRes=fexecute($StuAddDetailSql);
$StuAddDetailRow=farray_fetch($StuAddDetailRes);
$StuNationality = $StuAddDetailRow['StuNationality'];
$StuMobNo = $StuAddDetailRow['StuMobNo'];
$StuEmailId = $StuAddDetailRow['StuEmailId'];

$StuQualLvl = get_val("SELECT MAX(StuQualLvl) as StuQualLvl from TabStuQualification where StuId='$StuId' and StuUniqId='$StuUniqId' and StuStat='1' limit 1","StuQualLvl");

$StuQualUni = get_val("SELECT StuQualUni from TabStuQualification where StuId='$StuId' and StuUniqId='$StuUniqId' and StuQualLvl='$StuQualLvl' and StuStat='1' limit 1","StuQualUni");

if ($StuQualLvl=="" AND PARAM_CONFIG_MODE=="HBSU" AND $PrevStuSnNo=="1") 
{
    $StuQualUni = get_val("SELECT UnivBoardId FROM `UnivBoardMaster` WHERE `UnivBoardIsHome` = '1' AND `UnivBoardCurrent` = '1' AND `UnivBoardStat`= '1' and `EntryStat`='E' limit 1","UnivBoardId");
}

$UnivBoardSql = "SELECT UnivBoardIsHome,UnivBoardState,UnivBoardDist from UnivBoardMaster where UnivBoardId='$StuQualUni' and UnivBoardStat='1' and EntryStat='E' limit 1";
$ResUnivBoard = fexecute($UnivBoardSql);
$RowUnivBoard = farray_fetch($ResUnivBoard);
$IsHomeUniv = $RowUnivBoard['UnivBoardIsHome'];
$IsHomeState = $RowUnivBoard['UnivBoardState'];
$UnivDist = $RowUnivBoard['UnivBoardDist'];

$IsHomeDist=get_val("SELECT DsHome FROM `Districts` WHERE `CfDsId` = '$UnivDist' and DsStat='1' and EntryStat='E' limit 1","DsHome");
///echo "(".$SnSrNo.",".$StuFacId.",".$StuCoId.",".$StuBrId.",".$StuEmId.",".$Gender.",".$StudentCategory.",".$IsHandicap.",".$StuClgStat.",".$SocialReservation.",".$StuClgType.",".$StuAppNo.",".$StuNationality.",".$IsHomeUniv.",".$IsHomeState.",".$IsHomeDist.",".$StuAdmScheme.",".$StuNonCrmCert.")";
$ArrOfData = GetSchemeWiseFeeDetails($SnSrNo,$StuFacId,$StuCoId,$StuBrId,$StuEmId,$Gender,$StudentCategory,$IsHandicap,$StuClgStat,$SocialReservation,$StuClgType,$StuAppNo,$StuNationality,$IsHomeUniv,$IsHomeState,$IsHomeDist,$StuAdmScheme,$StuNonCrmCert);
///print_r($ArrOfData);
$FeeIdArray = $ArrOfData['ArrFeeId'];
$HeadIdArray = $ArrOfData['ArrFeeHeadId'];
$HeadTypeArray = $ArrOfData['ArrFeeHeadType'];
$HeadAmountArray = $ArrOfData['ArrFeeHeadAmount'];

$CombineHeadAmnt = $ArrOfData['ArrOfCombineHeadAmnt'];
$TotalAdmFees = $ArrOfData['TotalAdmFees'];
$MinInstAmount = $ArrOfData['MinInstAmount'];
$InitialPayAmnt = $TotalAdmFees;

foreach ($HeadIdArray as $key => $EachHeadIdArray) 
{
    foreach ($EachHeadIdArray as $key1 => $HeadId) 
    { 
        $All_HeadId[] = $HeadId;
    }
}

foreach ($HeadTypeArray as $key => $EachHeadTypeArray) 
{
    foreach ($EachHeadTypeArray as $key1 => $HeadType) 
    { 
    	$ExplodeHeadType = array_filter(explode("|", $HeadType));
        $All_HeadType[] = implode("*", $ExplodeHeadType);
    }
}

foreach ($HeadAmountArray as $key => $EachHeadAmountArray) 
{
    foreach ($EachHeadAmountArray as $key1 => $HeadAmount) 
    { 
    	$ExplodeHeadAmount = explode("|", $HeadAmount);
    	$ArrEachHeadAmnt[]=array_filter($ExplodeHeadAmount);
        $All_HeadAmount[] = implode("*", $ExplodeHeadAmount);
    }
}

$AllAdmFeesHeadId = "|".implode("|",$All_HeadId)."|";
$AllAdmFeesHeadType = "|".implode("|",$All_HeadType)."|"; //HeadTypes(Univ/Colg)
$AllAdmUnivClgHeadFee = "|".implode("|",$All_HeadAmount)."|";//HeadTypeWise fees

$SqlHeadTyp="select CdId,CdDesc from codes where CdType='HeadType'";
$ResHeadTyp=fexecute($SqlHeadTyp);
unset($ArrHeadId); unset($ArrCdDesc);
while($GetHeadTyp=farray_fetch($ResHeadTyp))
{
    extract($GetHeadTyp);
    $ArrHeadId[$CdId]=$CdId;
    $ArrCdDesc[]=$CdDesc;
}

foreach ($ArrHeadId as $Headkey => $HId) 
{
	$SubAmnt[] = array_sum(array_column($ArrEachHeadAmnt,$Headkey));
}

$StuAdmFeesTyp = "|".implode('|', $ArrHeadId)."|";//Getting Fees HeadTypes
$AllAdmFeesTot = "|".implode('|', $SubAmnt)."|";//HeadTypeWise total fees


$OpenCateId = get_val("SELECT CatId from CtCatMaster where CatCode='OPEN' limit 1","CatId"); // get_val ('OPEN',CateID)
$UnivDeptStatId = get_val("SELECT CdId FROM `codes` WHERE `CdType`='ClgStat' and CdCode='UD' limit 1","CdId");// get_val ('University Department',CollegeStatus)

$ArrOfAdmScheme = array('OTH','EWS'); //('Not Applicable','EWS')
$AdmSchemeNm = get_val("SELECT QuotaCode from CtQuotaType where QuotaId='$StuAdmScheme' limit 1","QuotaCode");

//Pay stat for new branch
$StudPayStatus = get_val("SELECT PaymentStat from PaymentResponse where Module='AF' and SnNo='$sel_session' and CgId='$StuCgId' and CoId='$StuCoId' and EmId='$StuEmId' and StuId='$StuId' and PaymentStat='1'","PaymentStat");

if($StudPayStatus!=1)
{
	if(in_array($AdmSchemeNm,$ArrOfAdmScheme) and $StudentCategory==$OpenCateId and $StudCollegeStatus==$UnivDeptStatId)
	{
		///if($StudentCategory==$OpenCateId and $StudCollegeStatus==$UnivDeptStatId)
		///{
			$ExmId = 0;$ExmSrNo = 0;$AdmCurId= 1;
			$AdmFeeParentId=get_val("select StuAdmFeesId from `StuAdmFeesParent` where StuAdmFeesSnNo='$sel_session' and StuAdmFeesSnSrNo='$SnSrNo' and StuAdmFeesExmId='$ExmId' and StuAdmFeesExmSrNo='$ExmSrNo' and StuAdmFeesCoId='$StuCoId' and StuAdmFeesEmId='$StuEmId' and StuAdmFeesStuId='$StuId' and StuAdmFeesAppNo='$StuAppNo' and StuAdmFeesCgId='$StuCgId' and StuAdmFeesTyp='$StuAdmFeesTyp' and StuAdmFeesStat='1' and StuAdmFeesRemark='BRCHPAY' and EntryStat='E' limit 1","StuAdmFeesId");

			if ($AdmFeeParentId=='')
		    {
		    	$StuAdmFeesDue = $TotalAdmFees-$InitialPayAmnt; 
		    	$StuAdmFeesPaid = $InitialPayAmnt;
				
				$ChkParentCount = get_val("select count(StuAdmFeesId) as cnt from `StuAdmFeesParent` where StuAdmFeesSnNo='$sel_session' and StuAdmFeesSnSrNo='$SnSrNo' and StuAdmFeesExmId='$ExmId' and StuAdmFeesExmSrNo='$ExmSrNo' and StuAdmFeesCoId='$StuCoId' and StuAdmFeesEmId='$StuEmId' and StuAdmFeesStuId='$StuId' and StuAdmFeesAppNo='$StuAppNo' and StuAdmFeesCgId='$StuCgId' and StuAdmFeesTyp='$StuAdmFeesTyp' and StuAdmFeesStat='1' and StuAdmFeesRemark='BRCHPAY' and EntryStat='E' limit 1","cnt");

				if($ChkParentCount==0)//check duplicate for parent id
        		{
        			$InsAdmFeeParent="INSERT INTO `StuAdmFeesParent`(`StuAdmFeesSnNo`, `StuAdmFeesSnSrNo`, `StuAdmFeesExmId`, `StuAdmFeesExmSrNo`,`StuAdmFeesCoId`, `StuAdmFeesEmId`, `StuAdmFeesStuId`,`StuAdmFeesAppNo`, `StuAdmFeesCgId`, `StuAdmFeesTyp`,`StuAdmFeesTot`,`StuAdmFeesPaid`,`StuAdmFeesDue`,`StuAdmFeesCurr` ,`StuAdmFeesStat`, `StuAdmFeesRemark`, `EntryStat`, `EntryBy`, `EntryTime`) VALUES ('$sel_session','$SnSrNo', '$ExmId', '$ExmSrNo','$StuCoId', '$StuEmId','$StuId', '$StuAppNo', '$StuCgId', '$StuAdmFeesTyp','$AllAdmFeesTot','$StuAdmFeesPaid','$StuAdmFeesDue','$AdmCurId','0','BRCHPAY', 'E', '$login_id', '$CurrentTime')";
			        $ResAdmFeeParent=fexecute($InsAdmFeeParent);
			        $AdmFeeParentId = $conn->insert_id;
        		}
		    }
			if ($AdmFeeParentId!='') 
		    {
				$PrevStuAdmFeesPaid = get_val("SELECT StuAdmFeesPaid from StuAdmFeesParent where StuAdmFeesSnNo='$sel_session' and StuAdmFeesSnSrNo='$SnSrNo' and StuAdmFeesExmId='0' and StuAdmFeesExmSrNo='0' and StuAdmFeesCoId='$StuCoId' and StuAdmFeesEmId='$StuEmId' and StuAdmFeesStuId='$StuId' and StuAdmFeesAppNo='$StuAppNo' and StuAdmFeesCgId='$StuCgId' and StuAdmFeesTyp='$StuAdmFeesTyp' and StuAdmFeesTot='$AllAdmFeesTot' and StuAdmFeesStat='1' and EntryStat='E' limit 1","StuAdmFeesPaid");

		    	$PrevStuAdmFeesDue = get_val("SELECT StuAdmFeesDue from StuAdmFeesParent where StuAdmFeesSnNo='$sel_session' and StuAdmFeesSnSrNo='$SnSrNo' and StuAdmFeesExmId='0' and StuAdmFeesExmSrNo='0' and StuAdmFeesCoId='$StuCoId' and StuAdmFeesEmId='$StuEmId' and StuAdmFeesStuId='$StuId' and StuAdmFeesAppNo='$StuAppNo' and StuAdmFeesCgId='$StuCgId' and StuAdmFeesTyp='$StuAdmFeesTyp' and StuAdmFeesTot='$AllAdmFeesTot' and StuAdmFeesStat='1' and EntryStat='E' limit 1","StuAdmFeesDue");

		    	if ($PrevStuAdmFeesPaid!="") 
		    	{
		    		$NxtStuAdmFeesDue = $PrevStuAdmFeesDue-$InitialPayAmnt;
		    		$NxtStuAdmFeesPaid = $PrevStuAdmFeesPaid + $InitialPayAmnt;

		    		$UpdAdmFeeParent = "UPDATE StuAdmFeesParent set StuAdmFeesPaid='$NxtStuAdmFeesPaid',StuAdmFeesDue='$NxtStuAdmFeesDue' where StuAdmFeesSnNo='$sel_session' and StuAdmFeesSnSrNo='$SnSrNo' and StuAdmFeesExmId='$ExmId' and StuAdmFeesExmSrNo='$ExmSrNo' and StuAdmFeesCoId='$StuCoId' and StuAdmFeesEmId='$StuEmId' and StuAdmFeesStuId='$StuId' and StuAdmFeesAppNo='$StuAppNo' and StuAdmFeesCgId='$StuCgId' and StuAdmFeesTyp='$StuAdmFeesTyp' and StuAdmFeesTot='$AllAdmFeesTot' and StuAdmFeesStat='1' and EntryStat='1'";
		    		$ResUpdAdmFeeParent = fexecute($UpdAdmFeeParent);

		    		$StuAdmFeesHeadPaid = $NxtStuAdmFeesPaid;
		    		$StuAdmFeesHeadUnPaid = $NxtStuAdmFeesDue;
		    	}
		    	else
		    	{
		    		$StuAdmFeesHeadPaid = $InitialPayAmnt;
		    		$StuAdmFeesHeadUnPaid = $TotalAdmFees - $StuAdmFeesHeadPaid;
		    	}


				$InsAdmFeeChild = "INSERT INTO `StuAdmFeesChild`(`StuAdmFeesId`, `StuAdmFeesHeadId`, `StuAdmFeesHeadType`, `StuAdmFeesHeadAmt`, `StuAdmFeesHeadPerc`, `StuAdmFeesHeadPaid`, `StuAdmFeesHeadUnPaid`,`StuAdmFeesHeadPayStat`, `StuAdmFeesHeadPayType`,`StuAdmFeesHeadStat`, `StuAdmFeesHeadRemark`, `EntryStat`, `EntryBy`, `EntryTime`) VALUES ('$AdmFeeParentId','$AllAdmFeesHeadId','$AllAdmFeesHeadType','$AllAdmUnivClgHeadFee','','$StuAdmFeesHeadPaid','$StuAdmFeesHeadUnPaid','1','1','0','', 'E', '$login_id', '$CurrentTime')"; 
				
				$ResAdmFeeChild=fexecute($InsAdmFeeChild);
				$AdmFeeChildId = $conn->insert_id;

				if($ResAdmFeeChild)
			    {
					$StuAdmFeesPaid = $InitialPayAmnt;
			    	if ($PrevStuAdmFeesPaid!="") 
		    		{
		    			$StuAdmFeesDue = $PrevStuAdmFeesDue-$StuAdmFeesPaid;
		    		}
		    		else
		    		{
						$StuAdmFeesDue = $TotalAdmFees - $StuAdmFeesPaid;
		    		}
			    	
			    	$PayCurncy = "1"; //1:INR

			    	$InsPayDetails = "INSERT INTO `StuAdmPaymentDetails`(`StuAdmPayModule`,`StuAdmFeesId`, `StuAdmFeesChId`,`StuAdmPaySnNo`, `StuAdmPaySnSrNo`, `StuAdmPayExmId`,  `StuAdmPayCoId`,`StuAdmPayEmId`, `StuAdmPayCgId`,`StuAdmPayStuId`, `StuAdmPayAppNo`, `StuAdmPayAmnt`,`StuAdmPayCurncy`, `StuAdmPayDate`, `StuAdmPayType`, `StuAdmPayMode`, `StuAdmPayRefNo`,`StuAdmPayReconcileStat`, `StuAdmPaidStat`,`StuAdmPayStat`, `EntryStat`, `Entryby`, `EntryTime`) values ('AF','$AdmFeeParentId','$AdmFeeChildId','$sel_session','$SnSrNo','$ExmId','$StuCoId','$StuEmId','$StuCgId','$StuId','$StuAppNo','$StuAdmFeesPaid','$PayCurncy',CURDATE(),'1','0','0','0','1','0','E','$login_id','$CurrentTime')";
		            $ResPayDetails =fexecute($InsPayDetails);

		            if($ResPayDetails)
		            {
		            	$Module ="AF";
				    	$Amount=$StuAdmFeesPaid;
				    	$DueAmount=$StuAdmFeesDue;

		            	/*$ArrPayInfoHeaders=["Module", "PaymentAmnt", "SnNo", "ExmId", "EmId", "UniqId" , "StuId","DueAmount","CoId","CgId","StuEmailId","StuMobNo"];
				        $ArrPayInfoValues=[$Module,$Amount,$sel_session,$ExmId,$StuEmId,$StuUniqId,$StuId,$DueAmount,$StuCoId,$StuCgId,$StuEmailId,$StuMobNo];

				        $StrPayInfoHeaders=implode("*", $ArrPayInfoHeaders);
				        $StrPayInfoValues=implode("*", $ArrPayInfoValues);

				        $ArrPayInfo=[$StrPayInfoHeaders, $StrPayInfoValues];
				        $StrPayInfo=implode("^", $ArrPayInfo);*/

		            	$TranID = mt_rand(111111111,999999999);  //rand(10,100)  mt_rand(10,100)
		            	$AppTranID = "R".$TranID;
						$ServiceName = PAYMENT_SERVICE_NAME;
						$ServiceID = PAYMENT_SERVICE_ID;
						$PaymentTxnNo=$AppTranID;
						$InitiateTime=$CurrentTime;
						$PaymentTime=$CurrentTime;
						$PaymentCrncy='INR';
						$PaymentType='1';
						$PaymentMode="ONLINE";
						$PaymentDate=date("Y-m-d");
						$PaymentBy=$login_id;
						$PaymentAmnt=$Amount;

						$SqlResult=PaymentResponse($StrPayInfo, $Module, $sel_session, $ExmId, $StuEmId, $ShId, $RgNo, $AfId, $EfId, $StuCate, $EsId, $PaymentOrdId, $PaymentAmnt, $PaymentCrncy, $PaymentRefId, $PaymentTxnId, $PaymentTxnNo, $PaymentResCode, $PaymentType, $PaymentMode, $PaymentStat, $PaymentMsg, $PaymentRcpt, $PaymentTime, $PaymentBy, $UniqId, $PaymentDate,$StuId,$PaymentReconcileStat,$PaymentReconcileBy,$PaymentReconcileTime,$PaymentBillNo,$ServiceID,$ServiceName,$StuCoId,$StuCgId,$MeritListNo,$InitiateTime);

						$PaymentId = $conn->insert_id;

						$InsActivityLog = "INSERT INTO `CtChangeLog`(`user_id`, `activity_time`, `activity`, `activity_id`, `activity_for`) VALUES ('0','$CurrentTime','$msg','$msg','PayRes')";
						$ResInsActivityLog=fexecute($InsActivityLog);
						$ActivityLogAutoId = $conn->insert_id;

						if (!$SqlResult) 
						{
							alert_fail($url,"Something went wrong...!!");
							exit();
						}
						else
						{
							$PaymentStat = 1;
							$PaymentMsg = "BRCH SUCCESS";
							$SqlUpdRes = "UPDATE PaymentResponse set PaymentStat='$PaymentStat',PaymentMsg='$PaymentMsg',PaymentTime='$PaymentTime',PaymentBy='$PaymentBy',PaymentDate='$PaymentDate' where PaymentTxnNo='$PaymentTxnNo' and PaymentId='$PaymentId'";

							$SqlUpdResResult =fexecute($SqlUpdRes);
							if($SqlUpdResResult)
							{
								$Usr_Id_Status = 3;//branch change payment
								$UpdActivityLog = "UPDATE CtChangeLog set user_id='$Usr_Id_Status' where id='$ActivityLogAutoId' limit 1";
								$ResUpdActivityLog=fexecute($UpdActivityLog);

								///Update Parent Table
								$PreviousPaidAmount = get_val("SELECT StuAdmFeesPaid FROM `StuAdmFeesParent` where  StuAdmFeesId='$AdmFeeParentId'  and StuAdmFeesStat='1' and EntryStat='E' limit 1","StuAdmFeesPaid");

								if($PreviousPaidAmount!="0")
								{
									$PaymentAmnt = $PreviousPaidAmount + $PaymentAmnt; 
								}

								$UpdAdmFeeParent = "UPDATE `StuAdmFeesParent` set StuAdmFeesStat='1',StuAdmFeesPaid='$PaymentAmnt' ,StuAdmFeesDue='$DueAmount' where StuAdmFeesId='$AdmFeeParentId' limit 1";
						    	$ResUpdAdmFeeParent=fexecute($UpdAdmFeeParent);

						    	///Update Child Table
						    	$UpdAdmFeeChild = "UPDATE `StuAdmFeesChild` set StuAdmFeesHeadStat='1' , EntryTime='$CurrentTime' where StuAdmFeesChId='$AdmFeeChildId' limit 1";
						    	$ResUpdAdmFeeChild=fexecute($UpdAdmFeeChild);

						    	///Update PaymentDetails Table
						    	$UpdAdmPayDetails = "UPDATE StuAdmPaymentDetails set StuAdmPayResId = '$PaymentId' ,StuAdmPayStat='1' , StuAdmPayMode='$PaymentMode', StuAdmPayRefNo='$PaymentTxnNo' ,StuAdmPayReconcileStat='$PaymentReconcileStat', EntryTime='$CurrentTime' where StuAdmFeesChId='$AdmFeeChildId' limit 1";
						    	$ResUpdAdmPayDetails=fexecute($UpdAdmPayDetails);
							}
						}
		            }
			    }
		    }
		///}
	}
}
?>