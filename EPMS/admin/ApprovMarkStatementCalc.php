<?php
	if($EmId == 882){ // 28-03-24 for issue 882
		$testSql = "select EsPassMarks  from ExamSub where EsType='E' and EsEmId='$EfEmId' and EntryStat=1 and EsName='External'";
		$ressql =  fexecute($testSql);
		while($DataResSql=farray_fetch($ressql))
		{
			$ArrEsPassMarks[]=$DataResSql['EsPassMarks'];
		}
	}
	unset($TotalNoOfPapers); unset($ArrSubjectMsHeadExtra); $PartLevelDistinctMarks=$ExcludedSubjectssFromGRandTotalMaster=array();
    $SqlExamSub="select EsName,EsCode,EsId,EsCredit,EsMaxMarks,EsPassMarks,EsOmrCode,EsDistMarks,CfDontCount from ExamSub where EsType='S' and EsEmId='$EfEmId' and EntryStat=1   order by EsPrint asc";
	$ResSqlExamSub=fexecute($SqlExamSub);$PaperEsName=array();
	while($DataResSqlExamSub=farray_fetch($ResSqlExamSub))
	{
		extract($DataResSqlExamSub);
		if ($CfDontCount == 'Y' and PARAM_CONFIG_MODE=='MGM' and $EmId!=782) {
			$ExcludedSubjectssFromGRandTotalMaster[$EsId]=array("ExcludedSubName"=>$EsName,"ExcludedSubMax"=>$EsMaxMarks,"ExcludedSubMin"=>$EsPassMarks);
			continue;
		  }
		$ArrExamSubEsCredit[]=$EsCredit;
		if($EsId != 882){$ArrEsPassMarks[]=$EsPassMarks;}
	
		$SqlPart="select EsDistMarks as PartDistinct,EsId from ExamSub where EspSubId='$EsId' and EsType='E' and EntryStat=1";
		$ResSqlPart=fexecute($SqlPart);
		while($DataResSqlPart=farray_fetch($ResSqlPart))
		{
			$PartChildEsId=GetChildEsId($DataResSqlPart['EsId']);
			$PartLevelDistinctMarks[$PartChildEsId]=$DataResSqlPart['PartDistinct'];
		}

		unset($ArrEsThPr);unset($ArrHeadLvlEsId);
		$SqlEsThPr="select EsThPr,EsId from ExamSub where EspSubId='$EsId' and EsType='H' and EntryStat=1";
		$ResSqlEsThPr=fexecute($SqlEsThPr);
		while($DataResSqlEsThPr=farray_fetch($ResSqlEsThPr))
		{
			$ArrEsThPr[]=$DataResSqlEsThPr['EsThPr'];
			$ArrHeadLvlEsId[]=$DataResSqlEsThPr['EsId'];
		}
		$ArrEsThPr=array_unique($ArrEsThPr);
		$GetEsThPr=implode('/',$ArrEsThPr);
		$ArrGetEsThPr[]=$GetEsThPr;
	
		unset($ArrForEsId); unset($ArrForChildEsId); unset($ArrForHeadLvlTotalChildEsId);unset($ArrVarForMinMax);
		unset($ArrForMsOrder);  unset($ArrForMsShowType); unset($ArrForMsSummation); unset($ArrOfGrpNameForMaster); unset($ArrofMsHeadExtraField);
		foreach($ArrMsHeadCode as $IndexMsHeadCode => $PipeMsHeadCode)
		{
			$ArrOfMsHeadCode=explode("|",$PipeMsHeadCode);
			
			$HeadCount=count($ArrOfMsHeadCode);unset($ArrForHeadLvlTotalChildEsId);
			foreach($ArrOfMsHeadCode as $IndexExplMsHeadCode =>$ExplodeMsHeadCode)
			{
				$ArrOfCombination=explode("-",$ExplodeMsHeadCode);
				$FirstEle=$ArrOfCombination[0];
				$SecondEle=$ArrOfCombination[1];
				$ThirdEle=$ArrOfCombination[2];
				
				if($FirstEle!='TOT' and $SecondEle!='TOT' and $ThirdEle=='' and $HeadCount=='1')
				{
					$GetFirstEsId=get_val("select EsId from ExamSub where EsPSubId='$EsId' and EsParent='$EsId' and EsThPr='$FirstEle' and EsType='E' and EntryStat='1' limit 1","EsId");   
					$GetSecondEsId=get_val("select EsId from ExamSub where EsPSubId='$EsId' and EsParent='$GetFirstEsId' and EsThPr='$SecondEle' and EsType='H' and EntryStat='1' limit 1","EsId");
					
					if($SecondEle=='')
					{
						$ChildEsId=GetChildEsId($GetFirstEsId);
						$SqlGetMinMax="select EsMaxMarks,EsPassMarks,EsCredit from ExamSub where EsId='$GetFirstEsId' and EsEmId='$EfEmId' limit 1";//
						$ResSqlGetMinMax=fexecute($SqlGetMinMax);
						$DataResSqlGetMinMax=farray_fetch($ResSqlGetMinMax);
						$VarForMinMax="|".$DataResSqlGetMinMax['EsMaxMarks']."|".$DataResSqlGetMinMax['EsPassMarks']."|";
					}
					elseif($SecondEle!='' and $ThirdEle=='')
					{
						$ChildEsId=GetChildEsId($GetSecondEsId);	
						$SqlGetMinMax="select EsMaxMarks,EsPassMarks,EsCredit from ExamSub where EsId='$GetSecondEsId' and EsEmId='$EfEmId' limit 1";//
						$ResSqlGetMinMax=fexecute($SqlGetMinMax);
						$DataResSqlGetMinMax=farray_fetch($ResSqlGetMinMax);
						$VarForMinMax="|".$DataResSqlGetMinMax['EsMaxMarks']."|".$DataResSqlGetMinMax['EsPassMarks']."|";
					}
					$ArrForEsId[]=$EsId;
					$ArrForChildEsId[]=$ChildEsId;
					$ArrForMsOrder[]=$ArrMsOrder[$IndexMsHeadCode];
					$ArrForMsShowType[]=$ArrMsShowType[$IndexMsHeadCode];
					$ArrForMsSummation[]=$ArrMsSummation[$IndexMsHeadCode];
					$ArrVarForMinMax[]=$VarForMinMax;
					$ArrofMsHeadExtraField[]=$ArrMsHeadExtra[$IndexMsHeadCode];
				}
				elseif($FirstEle!='TOT' and $SecondEle!='TOT' and $ThirdEle!='' and $HeadCount=='1')
				{
					$GetFirstEsId=get_val("select EsId from ExamSub where EsPSubId='$EsId' and EsParent='$EsId' and EsThPr='$FirstEle' and EsType='E' and EntryStat='1' limit 1","EsId");   
					$GetSecondEsId=get_val("select EsId from ExamSub where EsPSubId='$EsId' and EsParent='$GetFirstEsId' and EsThPr='$SecondEle' and EsType='H' and EntryStat='1' limit 1","EsId");
					
					unset($PaperChildEsId);
					$SqlThirdElem="select EsMaxMarks as PprEsMaxMarks,EsPassMarks as PprEsPassMarks,EsId as PprEsId,EsName as PprEsName from ExamSub where EsPSubId='$EsId' and EsParent='$GetSecondEsId' and EsType='P' and EntryStat='1'";//
					$ResSqlThirdElem=fexecute($SqlThirdElem);
					$NumRowsOfPper=mysqli_num_rows($ResSqlThirdElem);
					$PprInc=1;
					while($DataResSqlThirdElem=farray_fetch($ResSqlThirdElem))
					{
						extract($DataResSqlThirdElem);
						$PprChildId=GetChildEsId($PprEsId);
						$PaperEsName[$PipeMsHeadCode.'_'.$PprInc]=$PprEsName;
						
						$ArrForChildEsId[]=$PprChildId;
						$ArrForMsShowType[]=$ArrMsShowType[$IndexMsHeadCode];
						$ArrForMsSummation[]=$ArrMsSummation[$IndexMsHeadCode];
						$ArrForMsOrder[]=$ArrMsOrder[$IndexMsHeadCode];
						$ArrVarForMinMax[]="|".$PprEsMaxMarks."|".$PprEsPassMarks."|";
						$ArrOfGrpNameForMaster[]=$ArrMsGroupName[$IndexMsHeadCode];
						$ArrofMsHeadExtraField[]=$ArrMsHeadExtra[$IndexMsHeadCode];
						$PprInc++;
					}
					if($NumRowsOfPper=='0')
					{
						$PaperEsName[$PipeMsHeadCode.'_'.$PprInc]=$PprEsName;
						// $ArrForChildEsId[]='||';
						// $ArrForMsShowType[]=$ArrMsShowType[$IndexMsHeadCode];
						// $ArrForMsSummation[]=$ArrMsSummation[$IndexMsHeadCode];
						// $ArrForMsOrder[]=$ArrMsOrder[$IndexMsHeadCode];
						// $ArrVarForMinMax[]="|".$PprEsMaxMarks."|".$PprEsPassMarks."|";
						// $NumRowsOfPper=1;
						// $ArrofMsHeadExtraField[]=$ArrMsHeadExtra[$IndexMsHeadCode];
						foreach($PaperEsName as $PaperFakeEntry)
						{
							$ArrForChildEsId[]='||';
							$ArrForMsShowType[]=$ArrMsShowType[$IndexMsHeadCode];
							$ArrForMsSummation[]=$ArrMsSummation[$IndexMsHeadCode];
							$ArrForMsOrder[]=$ArrMsOrder[$IndexMsHeadCode];
							$ArrVarForMinMax[]="|".$PprEsMaxMarks."|".$PprEsPassMarks."|";
							$NumRowsOfPper=1;
							$ArrofMsHeadExtraField[]=$ArrMsHeadExtra[$IndexMsHeadCode];
						}
					}
					$ChildEsId='';
					if(array_key_exists($PipeMsHeadCode,$TotalNoOfPapers) and $TotalNoOfPapers[$PipeMsHeadCode]=='0')
					{
						$TotalNoOfPapers[$PipeMsHeadCode]=$NumRowsOfPper;
					}
					elseif(!array_key_exists($PipeMsHeadCode,$TotalNoOfPapers))
					{
						$TotalNoOfPapers[$PipeMsHeadCode]=$NumRowsOfPper;
					}
					$ArrForEsId[]=$EsId;
					//$PaperLevelDetails[$EsId]=array("PaperEsId"=>$PaperEsId,"PaperChildEsId"=>$PaperChildEsId);
				}
				elseif($FirstEle!='TOT' and $SecondEle!='TOT' and $HeadCount > '1')
				{
					
					$GetFirstEsId=get_val("select EsId from ExamSub where EsPSubId='$EsId' and EsParent='$EsId' and EsThPr='$FirstEle' and EsType='E' and EntryStat='1' limit 1","EsId");   
					$GetSecondEsId=get_val("select EsId from ExamSub where EsPSubId='$EsId' and EsParent='$GetFirstEsId' and EsThPr='$SecondEle' and EsType='H' and EntryStat='1' limit 1","EsId");
					
					if($SecondEle=='')
					{
						$ChildEsId=GetChildEsId($GetFirstEsId);
					}
					elseif($SecondEle!='')
					{
						$ChildEsId=GetChildEsId($GetSecondEsId);	
					}
					
					$ArrForHeadLvlTotalChildEsId[]=$ChildEsId;
					$ArrForHeadLvlTotalChildEsId=array_unique($ArrForHeadLvlTotalChildEsId);
					$CombineHeadLvlChildEsId=implode(',',$ArrForHeadLvlTotalChildEsId);

				}
				elseif(($FirstEle=='TOT' and $SecondEle=='TOT') or ($FirstEle=='NA' and $SecondEle=='NA'))
				{
					$ArrForChildEsId[]="|".$EsId."|";
					$ArrForEsId[]=$EsId;
					$ArrForMsOrder[]=$ArrMsOrder[$IndexMsHeadCode];
					$ArrForMsSummation[]=$ArrMsSummation[$IndexMsHeadCode];
					$ArrForMsShowType[]=$ArrMsShowType[$IndexMsHeadCode];
					$VarForMinMax="|".$EsMaxMarks."|".$EsPassMarks."|";
					$ArrVarForMinMax[]=$VarForMinMax;
					$ArrofMsHeadExtraField[]=$ArrMsHeadExtra[$IndexMsHeadCode];
				}
			}  
			if( $HeadCount > '1')
			{
				$ArrForEsId[]=$EsId;
				$ArrForChildEsId[]=$CombineHeadLvlChildEsId;
				$ArrForMsOrder[]=$ArrMsOrder[$IndexMsHeadCode];
				$ArrForMsSummation[]=$ArrMsSummation[$IndexMsHeadCode];
				$ArrForMsShowType[]=$ArrMsShowType[$IndexMsHeadCode];
				$ArrVarForMinMax[]='|NA|NA|';
				$ArrofMsHeadExtraField[]=$ArrMsHeadExtra[$IndexMsHeadCode];
			}
		
			if($ThirdEle=='')//for paperlevel 
			{
				$ArrOfGrpNameForMaster[]=$ArrMsGroupName[$IndexMsHeadCode];
			}
			;
		} 
	
		$ArrOfMEsName[]=$EsName;
		$ArrOfMEsCode[]=$EsCode;
		$ArrOfOMRCode[]=$EsOmrCode;
		$ArrOfMEsId[]=$EsId;
		$ArrOfEsDistMarks[$EsId]=$EsDistMarks;
		$ArrGetHeadLvlEsId[]=$ArrHeadLvlEsId;
		$ArrSubjeForEsIdValu[]=$ArrForEsId;
		$ArrSubjeForChildEsIdValu[]=$ArrForChildEsId;
		$ArrSubjeForMsOrder[]=$ArrForMsOrder;
		$ArrSubjeForMsSummation[]=$ArrForMsSummation;
		$ArrSubjeForMsShowType[]=$ArrForMsShowType;
		$ArrSubjeForMinMax[]=$ArrVarForMinMax;	
		$ArrSubjectGrpNameForMaster[]=$ArrOfGrpNameForMaster;
		$ArrSubjectMsHeadExtra[]=$ArrofMsHeadExtraField;
	}
	// marksheet issue for mbbs-part I for paper name  05-05-2023 YB
	if (PARAM_CONFIG_MODE=='MGM' and $EmId=='722') 
	{
		$getKey    	= array_keys($PaperEsName);
		$arrOfPaper = array("EX-TH-P_1" => "Paper - 1");
		if (in_array('EX-TH-P_1',$getKey)) 
		{
			array_shift($PaperEsName);
	        $PaperEsName = array_merge($arrOfPaper,$PaperEsName);
		}
	}
	//end