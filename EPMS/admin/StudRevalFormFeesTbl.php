<?
	//To Check Student Type From icrregnforms Table...
	//$Cate=get_val("select Cate from icrregnforms where RgNo='$RgNo' and EmId='$EmId' limit 1","Cate");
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
				echo "<br><br><font color='red'>Dear Candidate, Kindly Contact To College For Futher Information...!</font>";
			}
		}
		elseif($ExmFeeLvl=="3" and !empty($ArrEsId)) //If ExamFeeLvl=3 i.e., Subject Coount Level Then Fetch Fees From ExamFeesMasterL3 Table...
		{
			$SubCount=sizeof($ArrEsId);
			
			$Conditions='';
			if($StudType=='2'){ $Conditions=" and SubCount='$SubCount'";}
			$ExamFormFees=get_val("select sum(HeadFees) as TotFees from ExamFeesMasterL3 where FeesId='$FeesId' and FeesType='$FeesType' and StudType='$StudType' and CondOperator='5' and EntryStat='1' $Conditions","TotFees");
			if(($ExamFormFees=='' or $ExamFormFees=='0') and $StudType=='2')
			{
				$ExamFormFees=get_val("select sum(HeadFees) as TotFees from ExamFeesMasterL3 where FeesId='$FeesId' and FeesType='$FeesType' and StudType='$StudType' and CondOperator='4' and EntryStat='1' and SubCount='$SubCount'","TotFees");
			}
			if($ExamFormFees!='' and $ExamFormFees!='0.00')
			{
				?><br><legend>Form Fees : Rs <? echo $ExamFormFees; ?> /-</legend><?
			}
			else
			{
				echo "<br><br><font color='red'>Dear Candidate, Kindly Contact To College For Futher Information...!</font>";
			}
		}
		else
		{
			echo "<br><br><font color='red'>Dear Candidate, Kindly Contact To College For Futher Information...!</font>";
		}
	}
?>

<div class="table-responsive">
	
</div>