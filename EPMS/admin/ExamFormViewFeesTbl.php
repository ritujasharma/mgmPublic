<?
$ErrorFlag='false';
	//To Check Student Type From icrregnforms Table...
	$Cate=get_val("select AdmCate from IcrAdmForms where RgNo='$RgNo' and EmId='$EmId' limit 1","AdmCate");
	if($Cate=="P")
	{
		$EfCate="X";
	}
	else
	{
		//To Check If Student Have Already Appeared For This Exam Or Not... (Check If Regular Or Repeater)
		$CEfCate=get_val("select EfCate from ExamForms where ExmId='$ExmId' and EfShId='$ShId' and EfEmId='$EmId' and EfRgId='$RgNo' limit 1","EfCate");
		if($CEfCate=='')
		{
			$EfCate="R";
			$ChkCate=get_val("select EfId from ExamForms where EfEmId='$EmId' and EfRgId='$RgNo' limit 1","EfId");
			if($ChkCate!="")
			{
				$EfCate="X";
			}
		}
		else
		{
			$EfCate=$CEfCate;
		}
	}

	$StudType=get_val("select CdId from codes where CdType='StudType' and CdCode='$EfCate' limit 1","CdId");
	
	//Get Exam Fees Level From ExamFeesMaster (Examination Level, Subject Level, Subject Count)...
	if(SESSION_CALENDAR=="True")
	{
		$ExamFeesMaster="select FeesId, ExmFeeLvl from ExamFeesMaster where ExmSrNo<='$ExmSrNo' and EmId='$EmId' and EntryStat='1' order by FeesId desc limit 1";
		$ResExamFeesMaster=fexecute($ExamFeesMaster);
		$DataExamFeesMaster=farray_fetch($ResExamFeesMaster);
		extract($DataExamFeesMaster);
		//print_r($DataExamFeesMaster);
		
		//Get FeesType On The Basis Of Current Date And Session Calendar Master 'CtSessionCalendar' Table...
		//(FeesType=1 | Regular Form Fee, FeesType=2 | Late Form Fee, FeesType=3 | Super Late Form Fee)...
		$FeesType=DataEntryStat($ExmId, $EmId, "2", $CurrentDate, $ExtraParam, "1");
		
		if($ExmFeeLvl=="1" and !empty($ArrEsId)) //If ExamFeeLvl=1 i.e., Examination Level Then Fetch Fees From ExamFeesMasterL1 Table...
		{
			$ExamFormFees=$FeesL1=get_val("select Fees from ExamFeesMasterL1 where FeesId='$FeesId' and StudType='$StudType' and FeesType='$FeesType' and EntryStat='1' limit 1","Fees");
			if($ExamFormFees!='' and $ExamFormFees!='0.00')
			{
				?><br><legend>Form Fees : Rs <? echo $ExamFormFees; ?> /-</legend><?
			}
			else
			{
				$ErrorFlag='true';
				echo "<br><br><font color='red'>Dear Candidate, Kindly Contact To College For Futher Information...!</font>";
			}
		}
		elseif($ExmFeeLvl=="2" and !empty($ArrEsId)) //If ExamFeeLvl=2 i.e., Subject Level Then Fetch Fees From ExamFeesMasterL2 Table...
		{
		
			$ExamFormFees=get_val("select sum(Fees) as TotFees from ExamFeesMasterL2 where FeesId='$FeesId' and FeesType='$FeesType' and StudType='$StudType' and EntryStat='1' and EsId in ( '" . implode($ArrEsId, "', '") . "' )","TotFees");
			if($ExamFormFees!='' and $ExamFormFees!='0.00')
			{
				?><br><legend>Form Fees : Rs <? echo $ExamFormFees; ?> /-</legend><?
			}
			else
			{
				$SqlExamFeesMasterL2="select CondOperator as CondOperatorL2  from ExamFeesMasterL2 where FeesId='$FeesId' and FeesType='$FeesType' and StudType='$StudType' and EntryStat='1' and EsId in ( '" . implode($ArrEsId, "', '") . "' )";
				$ResSqlExamFeesMasterL2=fexecute($SqlExamFeesMasterL2);
				unset($ArrForCondOperatorL2);
				while($DataResSqlExamFeesMasterL2=farray_fetch($ResSqlExamFeesMasterL2))
				{
					extract($DataResSqlExamFeesMasterL2);
					$ArrForCondOperatorL2[]=$CondOperatorL2;
				}
				$ArrForCondOperatorL2=array_unique($ArrForCondOperatorL2);
				
				if(in_array('7',$ArrForCondOperatorL2) and sizeof($ArrForCondOperatorL2)=='1')
				{
					$CondOperator='7';
					if(!empty($EfId))
					{
						$UpdExamForms="update `ExamForms` set EfPayStat='S' WHERE `EfId` = '$EfId' limit 1";
						$ResUpdExamForms = fexecute($UpdExamForms);
						$ChkDupli=get_val("SELECT PaymentId FROM `PaymentResponse` WHERE `Module`='EF' and PaymentStat='1' and PaymentType='3' and EfId='$EfId' and SnNo='$SnNo' and  RgNo='$RgNo' limit 1","PaymentId");
						$PaymentType=3;
						if(empty($ChkDupli))
						{
							$SqlInsert="INSERT INTO `PaymentResponse`(`Module`, `SnNo`, `ExmId`, `EmId`, `ShId`, `RgNo`, `AfId`, `EfId`, `StuCate`, `EsId`,`StuId`,`PaymentReconcileStat`,`PaymentReconcileBy`,`PaymentReconcileTime`, `PaymentOrdId`, `PaymentAmnt`, `PaymentCrncy`, `PaymentRefId`,`PaymentTxnId`, `PaymentTxnNo`, `PaymentResCode`, `PaymentType`, `PaymentMode`, `PaymentStat`, `PaymentMsg`, `PaymentRcpt`, `PaymentTime`, `PaymentBy`, `UniqId`, `PaymentDate`) VALUES ('EF', '$SnNo', '$ExmId', '$EmId', '$ShId', '$RgNo', '$AfId', '$EfId', '$EfCate', '$EfAprEsId', '$StuId','$PaymentReconcileStat','$PaymentReconcileBy','$PaymentReconcileTime','$PaymentOrdId', '0', '$PaymentCrncy', '$PaymentRefId','$PaymentTxnId', '$PaymentTxnNo', '$PaymentResCode', '3', '$PaymentMode', '1', '$PaymentMsg', '$PaymentRcpt', '$PaymentTime', '$PaymentBy', '$UniqId', '$PaymentDate')";
							$ResSqlInsert = fexecute($SqlInsert);
							$Mode=1;
							include 'ExamFormReceipt.php';
							//EMAIL_MSG($EMail,$EMail,$SenderName,'Exam Form Notification '.$RgNo,$html,$Path,$FileName);
							?> <script> window.location.href='<? echo $Href; ?>';</script><?
						}
					}
				}
				else
				{
					$ErrorFlag='true';
					echo "<br><br><font color='red'>Dear Candidate, Kindly Contact To College For Futher Information...!</font>";
				}
			}
		}
		elseif($ExmFeeLvl=="3" and !empty($ArrEsId)) //If ExamFeeLvl=3 i.e., Subject Coount Level Then Fetch Fees From ExamFeesMasterL3 Table...
		{
			// print_r($ArrEsId);
			if($EmId == 806){
				/*****skiping count 1 for esids [20421, 20429] **/
				$exclude 	= [20421, 20429, 20407, 20415];
				$SubCount	= sizeof($ArrEsId);
				$excludeCount = 0;
				foreach ($exclude as $value) {
					if (in_array($value, $ArrEsId)) {
						$excludeCount++;
					}
				}
				if($excludeCount != 0){
					$excludeCountnew = ($excludeCount)/2;
				}else{
					$excludeCountnew = 0;
				}
				$SubCount = $SubCount - $excludeCountnew;
			}else{
				$SubCount=sizeof($ArrEsId);

			}
			
			$Conditions='';
			if($StudType=='2'){ $Conditions=" and SubCount='$SubCount'";}
			$CondOperator='';
			$SqlExamFeesMasterL3="select sum(HeadFees) as ExamFormFees,CondOperator from ExamFeesMasterL3 where FeesId='$FeesId' and FeesType='$FeesType' and StudType='$StudType' and CondOperator='7' and EntryStat='1' $Conditions";
			$ResExamFeesMasterL3=fexecute($SqlExamFeesMasterL3);
			$DataSqlExamFeesMasterL3=farray_fetch($ResExamFeesMasterL3);
			extract($DataSqlExamFeesMasterL3);
			
			if(($ExamFormFees=='' or $ExamFormFees=='0'))
			{
				$ExamFormFees=get_val("select sum(HeadFees) as TotFees from ExamFeesMasterL3 where FeesId='$FeesId' and FeesType='$FeesType' and StudType='$StudType' and CondOperator='5' and EntryStat='1' $Conditions","TotFees");
				if(($ExamFormFees=='' or $ExamFormFees=='0') and $StudType=='2')
				{
					$ExamFormFees=get_val("select sum(HeadFees) as TotFees from ExamFeesMasterL3 where FeesId='$FeesId' and FeesType='$FeesType' and StudType='$StudType' and CondOperator='4' and EntryStat='1' and SubCount='$SubCount'","TotFees");
				}
			}
			
			if($ExamFormFees!='' and $ExamFormFees!='0.00' )
			{
				?><br><legend>Form Fees : Rs <? echo $ExamFormFees; ?> /-</legend><?
			}
			elseif($CondOperator!='7')
			{
				$ErrorFlag='true';
				echo "<br><br><font color='red'>Dear Candidate, Kindly Contact To College For Futher Information...!</font>";
			}
			elseif($CondOperator=='7')
			{
				$UpdExamForms="update `ExamForms` set EfPayStat='S' WHERE `EfId` = '$EfId' limit 1";
				$ResUpdExamForms = fexecute($UpdExamForms);
				$ChkDupli=get_val("SELECT PaymentId FROM `PaymentResponse` WHERE `Module`='EF' and PaymentStat='1' and PaymentType='3' and EfId='$EfId' and SnNo='$SnNo' and  RgNo='$RgNo' limit 1","PaymentId");
				$PaymentType=3;
				if(empty($ChkDupli))
				{
					$SqlInsert="INSERT INTO `PaymentResponse`(`Module`, `SnNo`, `ExmId`, `EmId`, `ShId`, `RgNo`, `AfId`, `EfId`, `StuCate`, `EsId`,`StuId`,`PaymentReconcileStat`,`PaymentReconcileBy`,`PaymentReconcileTime`, `PaymentOrdId`, `PaymentAmnt`, `PaymentCrncy`, `PaymentRefId`,`PaymentTxnId`, `PaymentTxnNo`, `PaymentResCode`, `PaymentType`, `PaymentMode`, `PaymentStat`, `PaymentMsg`, `PaymentRcpt`, `PaymentTime`, `PaymentBy`, `UniqId`, `PaymentDate`) VALUES ('EF', '$SnNo', '$ExmId', '$EmId', '$ShId', '$RgNo', '$AfId', '$EfId', '$EfCate', '$EfAprEsId', '$StuId','$PaymentReconcileStat','$PaymentReconcileBy','$PaymentReconcileTime','$PaymentOrdId', '0', '$PaymentCrncy', '$PaymentRefId','$PaymentTxnId', '$PaymentTxnNo', '$PaymentResCode', '3', '$PaymentMode', '1', '$PaymentMsg', '$PaymentRcpt', '$PaymentTime', '$PaymentBy', '$UniqId', '$PaymentDate')";
					$ResSqlInsert = fexecute($SqlInsert);
					$Mode=1;
					include 'ExamFormReceipt.php';
					EMAIL_MSG($EMail,$EMail,$SenderName,'Exam Form Notification '.$RgNo,$html,$Path,$FileName);
					?> <script> window.location.href='<? echo $Href; ?>';</script><?
				}
			}
		}
		else
		{
			//echo "<br><br><font color='red'>Dear Candidate, Kindly Contact To College For Futher Information...!</font>";
		}
	}
	
	if(($ExamFormFees=='0' or $ExamFormFees=='' or $ExamFormFees=='0.00') and $CondOperator!='7' ){ 
		$ErrorFlag='true';
		echo "<br><font color='red'>Fees Not Defined OR Form Filling Date Closed...!</font>"; die(); 
	}

?>

<div class="table-responsive">
	
</div>