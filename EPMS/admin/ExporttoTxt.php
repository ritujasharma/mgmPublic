<?
set_time_limit(0);
$fp =fopen("LedgerFormatTxt.txt","w");

    $FcDesc=get_val("select FcDesc from Faculty where CfFacId='$sel_faculty'","FcDesc");
    $course_code=get_val("select CoCode from Courses where CfCoId='$sel_course'","CoCode");
    $BrName=get_val("select branch_name from branch where CfBrId='$sel_branch' limit 1","branch_name");

    fwrite($fp, UNIVERSITY_NAME_HALLTICKET."  ");
    fwrite($fp,"\r\n\n"); 
    fwrite($fp,"\r\n\n");
    fwrite($fp, "Result Ledger For");
    fwrite($fp,"\r\n\n"); 
    fwrite($fp,"\r\n\n");
    fwrite($fp, "Faculty                     : ".$FcDesc);                     
    fwrite($fp,"\r\n\n");
    fwrite($fp, "Course                      : ".$CoName);                     
    fwrite($fp,"\r\n\n");
    fwrite($fp, "Course Code                 : ".$course_code);                
    fwrite($fp,"\r\n\n");
    fwrite($fp, "Branch                      : ".$BrName);                             
    fwrite($fp,"\r\n\n");
    fwrite($fp, "Course Part                 : ".$EmName);                     
    fwrite($fp,"\r\n\n");
    fwrite($fp, "Event                       : ".$ExmName);                    
    fwrite($fp,"\r\n\n"); 
    fwrite($fp,"\r\n\n");

    fwrite($fp, "Paper Level Details:-");                                      
    fwrite($fp,"\r\n\n"); 
    fwrite($fp,"\r\n\n");

   if(count(array_unique($ArrMsGroupName))=='1' and in_array('NG',array_unique($ArrMsGroupName)))
   {
        foreach($CopyOfArrMsGroupName as $key => $CopyGrpName)
        {
            $CheckShoTYp=$ArrMsShowType[$key];
            $MsHeadCode=array_filter(explode('|',$ArrMsHeadCode[$key]));
            if(!in_array($CheckShoTYp,$ArrNonDisplayHead) and count($MsHeadCode)=='1')
			{
                $GrpName=$ArrMsGroupName[$key];
                $ArrMsShowType[$key];$max='';
                if($CheckShoTYp=='EC')
                {
                    $lengths = array_map('strlen', $ArrOfMEsCode);
                    $ArrOfMEsCodelen = array_map('strlen', $ArrOfMEsCode);
                    $max=max($lengths)+5; 
                }
                elseif($CheckShoTYp=='SN')
                {
                    $lengths = array_map('strlen', $ArrOfMEsName);
                    $ArrOfMEsNamelen = array_map('strlen', $ArrOfMEsName);
                    $max=max($lengths); 
                }
                elseif($CheckShoTYp=='SC')
                {
                    $lengths = array_map('strlen', $ArrExamSubEsCredit);
                    $ArrExamSubEsCreditlen = array_map('strlen', $ArrMsHeadName);
                    //$labelCount=count($ArrMsHeadName[$key]);
                   $max=max($lengths);
                }
                elseif($CheckShoTYp=='AM')
                {
                    $lengths = array_map('strlen', $ArrGetEsThPr);
                    $ArrGetEsThPrlen = array_map('strlen', $ArrGetEsThPr);
                    $max=max($lengths);
                    $Marks='';$Marks=$EsThPr;
                }
                else
                {
                    $max=11;
                }

                $ArrForordercols=array_filter(explode('|',$ArrMsOrder[$key]));
                if(in_array('Obt',$ArrForordercols) and $ArrMsShowType[$key]=='M')
                {
                    unset($ArrForordercols[array_search('Obt',$ArrForordercols)]);
                }
            
               $text="";
               $text = str_pad($ArrMsHeadName[$key], $max)."|"; 
               fwrite($fp, $text);
                //fwrite($fp, $ArrMsHeadName[$key]." |");              
            }
        }
        fwrite($fp,"\r\n\n");

       // echo max($ArrExamSubEsCreditlen); 
        
        $MaxLenth=max($ArrOfMEsCodelen)+max($ArrOfMEsNamelen)+max($ArrExamSubEsCreditlen)+max($ArrGetEsThPrlen)+7;  
        $textlen = str_pad(" ", $MaxLenth);
        fwrite($fp, $textlen);

        if(count(array_unique($ArrMsOrder))!='1')
        {
            foreach($CopyOfArrMsGroupName as $key => $GrpName1)
            {
                $CheckShoTYp=$ArrMsShowType[$key];
                $MsHeadCode=array_filter(explode('|',$ArrMsHeadCode[$key]));
                if(!in_array($CheckShoTYp,$ArrNonDisplayHead) and count($MsHeadCode)=='1')
                {
                    $GrpName=$ArrMsGroupName[$key];
                    $MsWidth='';
                    $MsAlign='';
                    $MsSubHeadArrays=array_filter(explode('|',$ArrMsOrder[$key]));
                    if(in_array('Obt',$MsSubHeadArrays))
                    {
                        unset($MsSubHeadArrays[array_search('Obt',$MsSubHeadArrays)]);
                    }
                    $CountArrMsOrder=count($MsSubHeadArrays);
                    $MsWidth=$ArrMsWidth[$key];
                    $MsHeight=$ArrMsHeight[$key];
                    $MsAlign=$ArrMsAlign[$key];
                    $max=5;
                    if($CountArrMsOrder!='1')
                    {
                        foreach($MsSubHeadArrays as $SingleSubHead)
                        {
                            //$text="";
                            //$text = "|".str_pad($SingleSubHead, $max)."|"; 
                            $text = str_pad($SingleSubHead, $max); 
                            fwrite($fp, "|".$text);
                            //fwrite($fp, " |".$SingleSubHead."");
                        } 
                    }
                }
            }
        } 
   }//if close else{}
   else
   {
        foreach($CopyOfArrMsGroupName as $key => $CopyGrpName)
        {
            $CheckShoTYp=$ArrMsShowType[$key];
            $MsHeadCode=array_filter(explode('|',$ArrMsHeadCode[$key]));
            
            if(!in_array($CheckShoTYp,$ArrNonDisplayHead) and count($MsHeadCode)=='1')
		    {
                $GrpName=$ArrMsGroupName[$key];
                if($GrpName=='NG')
				{
                    $ArrForordercols=array_filter(explode('|',$ArrMsOrder[$key]));
                    if(in_array('Obt',$ArrForordercols) and $ArrMsShowType[$key]=='M')
                    {
                        unset($ArrForordercols[array_search('Obt',$ArrForordercols)]);
                    }
                    fwrite($fp, "".$ArrMsHeadName[$key]); //echo $ArrMsHeadName[$key];  
                }
                else
                {
                    fwrite($fp, "".$GrpName);  //echo $GrpName;
                }
            }
        }
   }
    fwrite($fp,"\r\n\n");
    fwrite($fp, "---------------------------------------------------------------------------------------------------------------------------------------------");
    $SrNo=0;
   
       
    foreach ($ArrOfMEsId as $IndexOfEsId => $SingleSubjectEsId)
    {
        fwrite($fp,"\r\n\n");
        $SubjectWiseChildArr=$ArrSubjeForChildEsIdValu[$IndexOfEsId]; 
        $SubjectWiseMsOrder=$ArrSubjeForMsOrder[$IndexOfEsId];
        $SubjectWiseMinMax=$ArrSubjeForMinMax[$IndexOfEsId];
        $EsThPr=$ArrGetEsThPr[$IndexOfEsId];
        $EsName=$ArrOfMEsName[$IndexOfEsId];
        $EsCode=$ArrOfMEsCode[$IndexOfEsId];
 
        $EsCredit=$ArrExamSubEsCredit[$IndexOfEsId];
        foreach ($SubjectWiseChildArr as $keychildId => $ChildId)
        {
            $ChildWiseOrder=array_filter(explode('|',$SubjectWiseMsOrder[$keychildId]));
            $ChildWiseMinMax=array_filter(explode('|',$SubjectWiseMinMax[$keychildId]));
            $ShowType=$ArrMsShowType[$keychildId];

            if(!in_array($ShowType,$ArrNonDisplayHead))
            {    
                if(in_array('Obt',$ChildWiseOrder) and $ShowType=='M')
                {
                    unset($ChildWiseOrder[array_search('Obt',$ChildWiseOrder)]);
                }
                
                foreach($ChildWiseOrder as $kk => $Order)
                {
                    $Marks='';
                    $max='';
                    if($ShowType=='M')
                    {
                        $max=5;
                        if($Order=='Min')
                        {
                            $Marks=$ChildWiseMinMax[2];
                        }
                        elseif($Order=='Max'){
                            $Marks=$ChildWiseMinMax[1];
                        }
                    }
                    elseif($ShowType=='EC')
                    {
                        $lengths = array_map('strlen', $ArrOfMEsCode);
                        $max=max($lengths)+5;
                        $Marks='';  $Marks=$EsCode;
                    }
                    elseif($ShowType=='SN')
                    {
                        $lengths = array_map('strlen', $ArrOfMEsName);
                        $max=max($lengths);
                        $Marks='';$Marks=$EsName;
                     
                    }
                    elseif($ShowType=='SC')
                    {
                        $lengths = array_map('strlen', $ArrMsHeadName);
                        $max=max($lengths);
                        $Marks='';$Marks=$EsCredit;
                    }
                    elseif($ShowType=='AM')
                    {
                        $lengths = array_map('strlen', $ArrGetEsThPr);
                        $max=max($lengths)+3;
                        $Marks='';$Marks=$EsThPr;
                    }
                    elseif($ShowType=='NO')
                    {
                        $max=3;
                        $Marks='';$Marks=$SrNo;
                    }

                    $text="";
                    $text = str_pad($Marks, $max)."|"; 
                    fwrite($fp, $text);
                    /* print_r($ArrMsHeadName); 
                    print_r($ArrExamSubEsCredit); */
                    // fwrite($fp, "    ".$Marks."   |");
                }
            }
        }
    }

    fwrite($fp,"\r\n\n"); 
    fwrite($fp,"\r\n\n");
    fwrite($fp,"-------------------------------------------------------------------------------------------------------------------------------");
    fwrite($fp,"\r\n\n");
    
    include('GradeTemplate.php');

    if(in_array($RgNo,$ArrRevalRgNo))
    {
        fwrite($fp, "Revaluated");    
    }
    
    fwrite($fp,"\r\n\n");
    foreach($AllStudData as $Key => $EfId)
    {
        $SqlExmForm="select SnSrNo,EfRollNo, EfCgId, EfMaxMark, EfObtMarks, EfResult, AfId, EfGP_CR, EfSGPI, EfCate,EfRuleRem,EfRgId,EfCent,EfGraceMarks,EfGrdPts,EfStateNo,EfCredits,EfFailEsCount,EfRemark,EfCgCode from $ExamFormsTbl where EfId='$EfId'  order by EfRollNo asc ";
        $ResExmForm=fexecute($SqlExmForm);
        $GetExmForm=farray_fetch($ResExmForm);
        extract($GetExmForm);

        $ArrEfStateNo=array_filter(explode("|",$EfStateNo));
        $LastIdOfEfStateNo=count($ArrEfStateNo);
        $ArrOfOrdinance=array_filter(explode("|",$EfRuleRem));
        if(empty($_SESSION['RgNo']))
        {
            $RgNo=$EfRgId;
        }
        else{
            $RgNo=$RgNo;
        }
        $IsReval='';
        if(in_array($RgNo,$ArrRevalRgNo))
        {
            $IsReval=$RgNo;
        }

        
        $StudentEsId=get_val("select AdmEsId from CtAdmsnForm where EmId='$EfEmId' and RgNo='$RgNo' limit 1","AdmEsId");
        $ArrOfStudEsIds1=array_filter(explode("|",$StudentEsId));
        unset($ArrEsName);
        unset($ArrExamSubEsCode);
        unset($ArrOfStudEsId);
        unset($ArrOfStudEsIds);
        
        foreach($ArrOfMEsId as $MEsId)
        {
            if(in_array($MEsId,$ArrOfStudEsIds1))
            {
                $ArrOfStudEsIds[]=$MEsId;
            }
        }

        foreach($ArrOfStudEsIds as $SingleEsId)
        {
            if(in_array($SingleEsId,$ArrOfMEsId))
            {
                $ArrEsName[]=$ArrOfMEsName[array_search($SingleEsId,$ArrOfMEsId)];
                $ArrExamSubEsCode[]=$ArrOfMEsCode[array_search($SingleEsId,$ArrOfMEsId)];
                $ArrOfStudEsId[]=$SingleEsId;
            }
        }
        
        if(!in_array($EfCent,$ArrEfCent))
        {
            $SqlCenter="select CgName,TnName from Colleges where CgId='$EfCent' limit 1";
            $ResSqlCenter=fexecute($SqlCenter);
            $GetResSqlCenter=farray_fetch($ResSqlCenter);
            $CenterName=$GetResSqlCenter['CgName']; $ArrCentName[]=$CenterName;
            $CenterCity=$GetResSqlCenter['TnName'];$ArrCentCity[]=$CenterCity;
            $ArrEfCent[]=$EfCent;
        }
        else
        {
            $CenterName=$ArrCentName[array_search($EfCent,$ArrEfCent)];
            $CenterCity=$ArrCentCity[array_search($EfCent,$ArrEfCent)];
        }
        $CenterCode=get_val("select th_sr_no from CtAssiColgThEx where CgId='$EfCgId' and EntryStat='1' and Centre_type='TH' and ExmId='$ExmId' and SnNo='$sel_session' limit 1","th_sr_no"); 
         //////////

        $SqlIcr="select concat(Name,' ',Father,' ',CfLastName) as Namee, Sex, uniq_id, ProfImg, SignImg, Mother, Father from icrregnforms where RgNo='$RgNo' limit 1";
        $ResIcr=fexecute($SqlIcr);
        $DataIcr=farray_fetch($ResIcr);
        extract($DataIcr);
        $CandidateName=$Namee;

        fwrite($fp, "Seat No. : ". $EfRollNo. "        ");
        if($PrevExmEfFailEsCount!='0' and !empty($PrevExmEfFailEsCount))
        {
            
            fwrite($fp, "    PRN  : ". "*".$RgNo. "        ");// echo "*";
        }
        else
        {
            fwrite($fp, "    PRN  : ". $RgNo. "        ");
        }
       
        //
        fwrite($fp, "Sr.No  : ". $ArrEfStateNo[$LastIdOfEfStateNo]. "        ");
        fwrite($fp, "College Code : ". $EfCgCode. "        ");
        fwrite($fp,"\r\n\n");
        fwrite($fp, "Name of the Candidate : ". $CandidateName. "( M/N : ".$Mother .")        ");
        fwrite($fp,"\r\n\n");
        fwrite($fp, "--------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------");
        fwrite($fp,"\r\n\n"); fwrite($fp,"\r\n\n");

        ////////////////////////////////////////////////////
    //$QueryCtStuMarksMaster="select MarksId, ObtMarks, Grace,ChildEsId,ObtCG, GradePoints, GradeName, GradeDesc,EsId,EarnedCredit,PassFailStat  from $CtStuMarksMasterTbl where ExmSrNo<='$ExmSrNo' and EmId='$EfEmId' and RgNo='$RgNo' and EntryFlag='E' order by MarksId desc";  
    $QueryCtStuMarksMaster="select MarksId, ObtMarks, Grace,ChildEsId,ObtCG, GradePoints, GradeName, GradeDesc,EsId,EarnedCredit,PassFailStat  from $CtStuMarksMasterTbl where ExmSrNo<='$ExmSrNo' and EmId='$EfEmId' and RgNo='$RgNo' and EntryFlag='E' order by MarksId desc";
    unset($ArrStuMarksMarksId);unset($ArrStuMarksObtMarks);unset($ArrStuMarksGrace);unset($ArrStuMarksChildEsId);
	unset($ArrStuMarksPassFailStat);unset($ArrStuMarksObtCG);unset($ArrStuMarksGradePoints);unset($ArrStuMarksGradeName); unset($ArrStuMarksEarnedCredit);unset($ArrStuMarksGradeDesc); unset($ArrChildEsIdForGrace); unset($ArrEsIdForGrace); unset($ArrForGrace);
    $ResCtStuMarksMaster=fexecute($QueryCtStuMarksMaster);
    while($GetCtStuMarksMaster=farray_fetch($ResCtStuMarksMaster))
    { 
        extract($GetCtStuMarksMaster);
        $ArrStuMarksMarksId[]=$MarksId;
        $ArrStuMarksObtMarks[]=$ObtMarks;
		$ArrStuMarksGrace[]=$Grace;
		$SLvlEsId='|'.$EsId.'|';
		//if($Grace!='0.00' and $ChildEsId!=$SLvlEsId)26-02-2020
		if($Grace!='0.00' )
		{
			$ArrChildEsIdForGrace[]=$ChildEsId;
			$ArrForGrace[]=$Grace;
			$ArrEsIdForGrace[]=$EsId;
		}
		
		$ArrStuMarksChildEsId[]=$ChildEsId;
		if($ChildEsId!=$SLvlEsId)
		{
			$PassFailStat;
		}
		else{
			$PassFailStat='';
		}
        $ArrStuMarksPassFailStat[]=$PassFailStat;
        $ArrStuMarksObtCG[]=$ObtCG;
        $ArrStuMarksGradePoints[]=$GradePoints;
        $ArrStuMarksEarnedCredit[]=$EarnedCredit;
        $ArrStuMarksGradeName[]=$GradeName;
        $ArrStuMarksGradeDesc[]=$GradeDesc;
	} 
print_r($ArrStuMarksGradePoints);
    unset($FinalMarks);unset($FinalPassFail);unset($SubjectWiseChildArr);unset($Arr);unset($SubjectWiseHeadLvlEsId);
	$SrNo=0;
	foreach($ArrOfStudEsId as $SingleIndex1 => $SingleSubjectEsId)
	{
		$SrNo++;
		$IndexOfEsId=array_search($SingleSubjectEsId,$ArrOfMEsId);
		$SubjectWiseChildArr=$ArrSubjeForChildEsIdValu[$IndexOfEsId]; 
		$SubjectWiseHeadLvlEsId=$ArrGetHeadLvlEsId[$IndexOfEsId];
		$SubjectWiseMsOrder=$ArrSubjeForMsOrder[$IndexOfEsId];
		$SubjectWiseMsSummation=$ArrSubjeForMsSummation[$IndexOfEsId];
		$SubjectWiseMinMax=$ArrSubjeForMinMax[$IndexOfEsId];
		
		$EsName='';$EsCode='';
		$SubjectWiseMsShowType=$ArrSubjeForMsShowType[$IndexOfEsId];
		$EsThPr=$ArrGetEsThPr[$IndexOfEsId];
		$EsName=$ArrOfMEsName[$IndexOfEsId];
		$EsCode=$ArrOfMEsCode[$IndexOfEsId];
		$EsCredit=$ArrExamSubEsCredit[$IndexOfEsId];
		unset($ArrIsSummVal); unset($yy);
		
		foreach($SubjectWiseChildArr as $KeyForChildId => $ChildEsId)
		{
			unset($ArrChildEsIdForHeadLvlTot);
			unset($ArrForMsOrder); //unset($ArrForMsSummation); 
			$ArrForMsOrder=explode('|',$SubjectWiseMsOrder[$KeyForChildId]);
			
			$ArrForMsSummation=explode('|',$SubjectWiseMsSummation[$KeyForChildId]);
			$ArrForMsMinMax=explode('|',$SubjectWiseMinMax[$KeyForChildId]);
			$ArrChildEsIdForHeadLvlTot=explode(',',$ChildEsId);
			$MsShowType=$SubjectWiseMsShowType[$KeyForChildId];

			$IndexOfStuMarkReco='';
			$ObtMarks='';
			$Grace='';
			$MarksId=''; 
			$EarnedCredit='';
			$Grade='';$GradePoints='';
			$PassFailStat='';


			if($ChildEsId!="||" and count($ArrChildEsIdForHeadLvlTot)=='1')
			{ 
				$IndexOfStuMarkReco=array_search($ChildEsId, $ArrStuMarksChildEsId);
                $ObtMarks=$ArrStuMarksObtMarks[$IndexOfStuMarkReco];
                $Grade=$ArrStuMarksGradeName[$IndexOfStuMarkReco];
                $EarnedCredit=$ArrStuMarksEarnedCredit[$IndexOfStuMarkReco];
                $Grace=$ArrStuMarksGrace[$IndexOfStuMarkReco];
                $MarksId=$ArrStuMarksMarksId[$IndexOfStuMarkReco];
                $GradePoints=$ArrStuMarksGradePoints[$IndexOfStuMarkReco];
                $ObtCG=$ArrStuMarksObtCG[$IndexOfStuMarkReco];
                $PassFailStat=$ArrStuMarksPassFailStat[$IndexOfStuMarkReco];
			}
			elseif($ChildEsId!="||" and count($ArrChildEsIdForHeadLvlTot) > '1')
			{
				$HeadWiseObtMarks=''; unset($ArrTocheckAllAbStatus);
				$HeadWiseEarnedCredit='';$HeadWiseGradePoints=''; $HeadWiseObtCG='';
				
				foreach ($ArrChildEsIdForHeadLvlTot as $key => $ChildEsIdForHeadLvlTot) 
				{
					if($ChildEsIdForHeadLvlTot!="||")
					{ 
						$StuEarnedCredit='';
						$IndexOfStuMarkReco=array_search($ChildEsIdForHeadLvlTot, $ArrStuMarksChildEsId);
						$StuMarksObtMarks=$ArrStuMarksObtMarks[$IndexOfStuMarkReco];
						$StuEarnedCredit=$ArrStuMarksEarnedCredit[$IndexOfStuMarkReco];
						$StuGradePoints=$ArrStuMarksGradePoints[$IndexOfStuMarkReco];
						$StuObtCG=$ArrStuMarksObtCG[$IndexOfStuMarkReco];
						$ArrTocheckAllAbStatus[]=$StuMarksObtMarks;
						if($StuMarksObtMarks!='-11.11')//21022020
						{
							$HeadWiseObtMarks=$HeadWiseObtMarks+$StuMarksObtMarks; 
							$HeadWiseEarnedCredit=$HeadWiseEarnedCredit+$StuEarnedCredit;
							$HeadWiseGradePoints=$HeadWiseGradePoints+$StuGradePoints;
							$HeadWiseObtCG=$HeadWiseObtCG+$StuObtCG;
						}
						$MarksId=$ArrStuMarksMarksId[$IndexOfStuMarkReco];
					}
					
				}
				
				if(count(array_unique($ArrTocheckAllAbStatus))=='1' and in_array('-11.11',$ArrTocheckAllAbStatus))
				{ 
					$ObtMarks="-11.11";
					//$ObtMarks=$HeadWiseObtMarks;
					$EarnedCredit=$HeadWiseEarnedCredit;
				}
				else
				{
					$ObtMarks=$HeadWiseObtMarks;
					$EarnedCredit=$HeadWiseEarnedCredit;
					$GradePoints=$HeadWiseGradePoints;
					$ObtCG=$HeadWiseObtCG;
				}	
			}
			else
			{ 
				$ObtMarks='NA';
				$Grace='NA';
				$MarksId='NA';
				$Grade='NA';
				$EarnedCredit='NA';$GradePoints="NA";$ObtCG="NA";$PassFailStat='NA';
			}
			if(SHOW_MARKS_MODE=='INTEGER')
			{
				if(!empty($EsCredit)){$EsCredit=intval($EsCredit); } 
				if(!empty($EarnedCredit)){$EarnedCredit=intval($EarnedCredit); } 
				if(!empty($GradePoints)){$GradePoints=intval($GradePoints); } 
				if(!empty($ObtCG)){$ObtCG=intval($ObtCG); } 
				if(!empty($ObtMarks)){$ObtMarks=intval($ObtMarks); } 
				
			}
			$SumOfObt=$ObtMarks;
            $MarksFormat='';//dont change position
            $ordinanceSign='';
            $ordinanceSign1='';
            $SLvlGrace='';
            $SLvlGrace=$ArrStuMarksGrace[array_search($ChildEsId,$ArrStuMarksChildEsId)];
			if($MsShowType=='M')
			{
				if($ObtMarks!='NA')
				{
					//check grace is applied or not applied for current subject
					if(in_array($SingleSubjectEsId,$ArrEsIdForGrace))
					{  
						$GraceApplyEsIdIndex=array_search($SingleSubjectEsId,$ArrEsIdForGrace);
                        $GraceApplyChildId=explode('|',$ArrChildEsIdForGrace[$GraceApplyEsIdIndex]);
                        $ValOfApplyGrace=$ArrForGrace[$GraceApplyEsIdIndex];//grace value
                        if(SHOW_MARKS_MODE=='INTEGER'){$ValOfApplyGrace=intval($ValOfApplyGrace);}
                        $ApplyOrdinanceName='';
                        if(!in_array($ArrOfOrdinance[1],$ArrEfRuleRem))
                        {
                            $ApplyOrdinanceName='|'.$ArrOfOrdinance[1].'|';
                            if(!in_array($ApplyOrdinanceName,$ArrEfRuleRem))
                            {
                                $IndexOrdinance=array_search($ApplyOrdinanceName,$ArrOrdinanceCode);
                                $ordinanceSign1= $ArrOrdinanceSymbol[$IndexOrdinance];
                            }
                        }
						
						if(count($ArrChildEsIdForHeadLvlTot)=='1')
						{ 
							$ArrOfChildEsId=array_filter(explode('|',$ChildEsId));
                            $ArrOfChildEsIdCount=count($ArrOfChildEsId);
                            $EndOfChildEsId=$ArrOfChildEsId[$ArrOfChildEsIdCount];

                            if(!in_array($EndOfChildEsId,$GraceApplyChildId))
                            {
                                $ordinanceSign1='';
                            }
							
							if($ApplyOrdinanceName=='|OR4|' and $ArrChildEsIdForGrace[$GraceApplyEsIdIndex]!=$ChildEsId and in_array($EndOfChildEsId,$GraceApplyChildId))
                            {
                                if(PARAM_CONFIG_MODE=="MU")
                                { 
                                    $SumOfObt=$ObtMarks;
                                    $ordinanceSign1='';$ValOfApplyGrace='';
                                }
                                else
                                {
                                    $SumOfObt=$ObtMarks-$ValOfApplyGrace;
                                    $ValOfApplyGrace=''; 
                                }
                            }
							elseif($ApplyOrdinanceName!='|OR4|' and $ArrChildEsIdForGrace[$GraceApplyEsIdIndex]==$ChildEsId)
                            {
                                if(PARAM_CONFIG_MODE=="MU")
                                { 
                                    $SumOfObt=$ObtMarks; 
                                }
                                else
                                {
                                    $SumOfObt=$ObtMarks+$ValOfApplyGrace;
                                    $ValOfApplyGrace=''; 
                                }
                            }
                            else
                            {
                                if(PARAM_CONFIG_MODE=="MU")
                                { 
                                    $ValOfApplyGrace='';
                                }
                                else
                                {
                                    $ValOfApplyGrace='';
                                }
                            }
                            $MarksFormat=GetDisplayGraceWithMArks($SumOfObt,$ordinanceSign1,$ValOfApplyGrace);
							 
							/* $ValOfApplyGrace=''; 
							$MarksFormat=GetDisplayGraceWithMArks($SumOfObt,$ordinanceSign1,$ValOfApplyGrace); */
							
						}
						elseif(count($ArrChildEsIdForHeadLvlTot) >'1')
						{
							unset($IsGracApply);
							foreach($ArrChildEsIdForHeadLvlTot As $ChildEsIdForHeadLvlTot)
							{
								$ArrOfChildEsId=array_filter(explode('|',$ChildEsIdForHeadLvlTot));
								$ArrOfChildEsIdCount=count($ArrOfChildEsId);
								$EndOfChildEsId=$ArrOfChildEsId[$ArrOfChildEsIdCount];
								if(in_array($EndOfChildEsId,$GraceApplyChildId))
								{
									$IsGracApply[]='true';
								}
								else{
									$IsGracApply[]='false';
								}
							}
							if(!in_array('true',$IsGracApply))
							{
								$ordinanceSign1='';
							}
							if($ApplyOrdinanceName=='|OR4|' and $ArrChildEsIdForGrace[$GraceApplyEsIdIndex]!=$ChildEsId and !in_array('true',$IsGracApply))
							{
								$SumOfObt=$ObtMarks-$ValOfApplyGrace;
							}
							elseif($ApplyOrdinanceName!='|OR4|')//02-03-2020 TO SHOW GRACE MARKS IN TOTAL
							{
								$SumOfObt=$ObtMarks+$ValOfApplyGrace;
							}
							
							$ValOfApplyGrace=''; 
							$MarksFormat=GetDisplayGraceWithMArks($SumOfObt,$ordinanceSign1,$HeadWiseGrace);
						}
					}
					else///if(in_array($SingleSubjectEsId,$ArrEsIdForGrace)) not applied
					{ 
						$MarksFormat=$SumOfObt;
					}
				}//if($ObtMarks!='NA')
				else
				{
					$MarksFormat=$ObtMarks;
				}
				
			}
			elseif($MsShowType=='G')
            {
                $MarksFormat='';$MarksFormat=$Grade;
            }
            elseif($MsShowType=='C')
            {
                $MarksFormat='';$MarksFormat=$EarnedCredit;
            }
            elseif($MsShowType=='GP')
            {
                $MarksFormat='';$MarksFormat=$GradePoints;
            }
            elseif($MsShowType=='CG')
            {
                $MarksFormat='';$MarksFormat=$ObtCG;
            }
            elseif($MsShowType=='EC')
            {
                $MarksFormat='';  $MarksFormat=$EsCode;
            }
            elseif($MsShowType=='SN')
            {
                $MarksFormat='';$MarksFormat=$EsName;
            }
            elseif($MsShowType=='SC')
            {
                $MarksFormat='';$MarksFormat=$EsCredit;
            }
            elseif($MsShowType=='AM')
            {
                $MarksFormat='';$MarksFormat=$EsThPr;
            }
            elseif($MsShowType=='NO')
            {
                $MarksFormat='';$MarksFormat=$SrNo;
            }
            elseif($MsShowType=='CM')
            {
                $MarksFormat='';
                $EarnedCredit=$ObtCG / $GradePoints;
                if(empty($EarnedCredit)){  $EarnedCredit="0";}else{ $EarnedCredit=$EarnedCredit; }
                $MarksFormat=$EarnedCredit;
            }
            elseif($MsShowType=='EXM')
            {
                if(in_array($SingleSubjectEsId,$ArrEfPrevPasEsId))
                {
                    $MarksFormat=''; $MarksFormat='EX';
                }
            }
			if(empty($ArrForMsMinMax[2]))
			{  
				$Min='-';
			}
			else
			{ 
				if(SHOW_MARKS_MODE=='INTEGER')
                {
                    $Min=intval($ArrForMsMinMax[2]); 
                }
                else
                {
                    $Min=$ArrForMsMinMax[2]; 
                }
				
			}
			if(empty($ArrForMsMinMax[1]))
			{  
				$Max='-';
			}
			else
			{ 
				if(SHOW_MARKS_MODE=='INTEGER')
				{
					$Max=intval($ArrForMsMinMax[1]); 
				}
				else
				{
					$Max=$ArrForMsMinMax[1]; 
				}
			}
			$AssociativArrForMksOrderWise=array("Min"=>$Min, "Max"=>$Max, "Obt"=>$MarksFormat);
			$AssociativArrForFailStatOrderWise=array("Min"=>'', "Max"=>'', "Obt"=>$PassFailStat);
			foreach ($ArrForMsOrder as $keyMsOrder => $MsOrder) 
			{
				if(!empty($MsOrder))
				{
					$Arr[]=$AssociativArrForMksOrderWise[$MsOrder];
					$FinalPassFail[]=$AssociativArrForFailStatOrderWise[$MsOrder];
				}
			}
			
			$ApplyOrdinanceName='|'.$ArrOfOrdinance[1].'|';
			foreach($ArrForMsOrder as $KeyOrder => $ValMinMaxObtOrder)
			{  
				$IsSummation=$ArrForMsSummation[$KeyOrder];
				if(!empty($ValMinMaxObtOrder) )
				{
					if($IsSummation=='1')
					{
						$CommonSummation=array('EC','NO','SN','AM','C','G','GP');
						if(in_array($MsShowType,$CommonSummation))
						{ 
							$ArrIsSummVal[]='-';
						}
						elseif($MsShowType=='SC')
						{
							$ArrIsSummVal[]=$EfCredits;
						}
						elseif($MsShowType=='M')
						{
							if($ValMinMaxObtOrder=='Min'){ $ArrIsSummVal[]=array_sum($ArrEsPassMarks); }
							if($ValMinMaxObtOrder=='Max'){ $ArrIsSummVal[]=$EmMaxTot; }
							if($ValMinMaxObtOrder=='Obt')
							{ 
								if($ApplyOrdinanceName=='|OR4|')
								{
									$EfObtMarks1=$EfObtMarks-$EfGraceMarks;
								}
								else{
									$EfObtMarks1=$EfObtMarks;
								}
								$ArrIsSummVal[]=$EfObtMarks1; 
							}
						}
						elseif($MsShowType=='CM')
						{
							if($ValMinMaxObtOrder=='Obt'){ $ArrIsSummVal[]=$MarksFormat; }
						}
						elseif($MsShowType=='CG')
						{
							if($ValMinMaxObtOrder=='Obt'){ $ArrIsSummVal[]=$EfGP_CR; }
						}
					}
					else 
					{
						$ArrIsSummVal[]='-';
					}
				}
			}
		}//foreach($SubjectWiseChildArr as $KeyForChildId => $ChildEsId)
		
	}//end of $ArrOfStudEsId as $SingleIndex1 => $SingleSubjectEsId



        ///////////////////////////////////////////////////

    unset($TableHead);
    $TableHead=array($ArrMsHeadName);
    print_r($ArrMsHeadName);
    unset($CopyOfArrMsGroupName);
    foreach ($ArrMsGroupName as $key => $GpName) 
    {
        if($GpName=='NG')
        {
            $CopyOfArrMsGroupName[]=rand();
        }
        else 
        {
            $CopyOfArrMsGroupName[]=$GpName;
        }
    }
    $CopyOfArrMsGroupName=array_unique($CopyOfArrMsGroupName);
    if(count(array_unique($ArrMsGroupName))=='1' and in_array('NG',array_unique($ArrMsGroupName)))
   {
        foreach($CopyOfArrMsGroupName as $key => $CopyGrpName)
        { 
            $CheckShoTYp=$ArrMsShowType[$key];
            $MsHeadCode=array_filter(explode('|',$ArrMsHeadCode[$key]));
            /* if(!in_array($CheckShoTYp,$ArrNonDisplayHead) and count($MsHeadCode)=='1')
			{ */
               $GrpName=$ArrMsGroupName[$key];
               echo $ArrMsHeadName[$key];
                $ArrMsShowType[$key]; $max='';
                if($CheckShoTYp=='EC')
                {
                    $lengths = array_map('strlen', $ArrOfMEsCode);
                    $ArrOfMEsCodelen = array_map('strlen', $ArrOfMEsCode);
                    $max=max($lengths)+5;
                    
                }
                elseif($CheckShoTYp=='SN')
                {
                    $lengths = array_map('strlen', $ArrOfMEsName);
                    $ArrOfMEsNamelen = array_map('strlen', $ArrOfMEsName);
                    $max=max($lengths);
                   
                }
                elseif($ShowType=='SC')
                {
                    $lengths = array_map('strlen', $ArrMsHeadName);
                    $ArrExamSubEsCreditlen = array_map('strlen', $ArrMsHeadName);
                     $max=max($lengths);
                }
                elseif($ShowType=='AM')
                {
                    $lengths = array_map('strlen', $ArrGetEsThPr);
                    $ArrGetEsThPrlen = array_map('strlen', $ArrGetEsThPr);
                    $max=max($lengths);
                }
                else
                {
                    $max=20;
                }
                
               $text="";
               $text = str_pad($ArrMsHeadName[$key], $max)."|"; //subhead
               fwrite($fp, $text);                       
            //}
        }
        fwrite($fp,"\r\n\n");
    
        $MaxLenth=max($ArrOfMEsCodelen)+max($ArrOfMEsNamelen)+max($ArrExamSubEsCreditlen)+max($ArrGetEsThPrlen)+12;
        $textlen = str_pad("", $MaxLenth);
        fwrite($fp, $textlen);

      //  fwrite($fp,"");///
       
        if(count(array_unique($ArrMsOrder))!='1')
        {
            foreach($CopyOfArrMsGroupName as $key => $GrpName1)
            {
                $GrpName=$ArrMsGroupName[$key];
               
                $MsSubHeadArrays=array_filter(explode('|',$ArrMsOrder[$key]));
                $CountArrMsOrder=count(array_filter(explode('|',$ArrMsOrder[$key])));
                $max=6;
                if($CountArrMsOrder!='1')
                {
                    foreach($MsSubHeadArrays as $SingleSubHead)
                    {
                        $text = str_pad($SingleSubHead, $max); 
                        fwrite($fp, "|".$text);
                        //fwrite($fp, "|".$SingleSubHead."");  //min max
                        /* $text = str_pad($Grade['MarksFrom'], $max)."|"; 
                        fwrite($fp, $text); */
                    } 
                }
                
            }
        }
    }
    else
    {
        foreach($CopyOfArrMsGroupName as $key => $CopyGrpName)
        {
            $GrpName=$ArrMsGroupName[$key];
            if($GrpName=='NG')
            {
                $colspan=count(array_filter(explode('|',$ArrMsOrder[$key])));
                fwrite($fp, "|".$ArrMsHeadName[$key]."");
                 
            }
            else
            {
                $ArrCountOfValOccurence=array_count_values($ArrMsGroupName);
                $colspan= $ArrCountOfValOccurence[$GrpName]*count(array_filter(explode('|',$ArrMsOrder[$key])));
                fwrite($fp, "|".$GrpName."");
            }
        }
        fwrite($fp,"\r\n\n");
        foreach($ArrMsGroupName as $key => $GrpName)
        {
            if($GrpName!='NG')
            {
                fwrite($fp, " |".$ArrMsHeadName[$key].""); 
            }
        }
        fwrite($fp,"\r\n\n");
        if(count(array_unique($ArrMsOrder))!='1')
        {
            foreach($ArrMsGroupName as $key => $GrpName)
            {
                
                $MsSubHeadArrays=array_filter(explode('|',$ArrMsOrder[$key]));
                $CountArrMsOrder=count(array_filter(explode('|',$ArrMsOrder[$key])));
                $MsWidth=$ArrMsWidth[$key];
                $MsHeight=$ArrMsHeight[$key];
                $MsAlign=$ArrMsAlign[$key];
                if($CountArrMsOrder!='1')
                {
                    foreach($MsSubHeadArrays as $SingleSubHead)
                    {
                        fwrite($fp, " |".$SingleSubHead."");
                    } 
                }
            }
            fwrite($fp,"\r\n\n");
        }
    }
    fwrite($fp,"\r\n\n");

    unset($ArrObtCG);  
    $Counts=0;    
    foreach($ArrEsName  as $SingleIndex => $SingleEsName)
    {
        unset($MarksId);
        $EsId=$ArrOfStudEsId[$SingleIndex];
        if(in_array('|'.$EsId.'|',$ArrStuMarksChildEsId))
        {
            $IndexOfChild=array_search('|'.$EsId.'|',$ArrStuMarksChildEsId);
            $MarksId=$ArrStuMarksMarksId[$IndexOfChild];
            if($MarksId!='')
            {
                $ObtCG=$ArrStuMarksObtCG[$IndexOfChild];
                $ArrObtCG[]=$ObtCG;
            }
            elseif($MarksId=='')
            {
                $ObtCG='-';
            } 
        }
        $TableHeadValue=array($ArrMsHeadName);
        foreach($TableHeadValue as $Key=> $headvalue)
        {
            foreach($headvalue as $KeyArrMsHeadName1 => $SingleHeadName)
            {
                //fwrite($fp,"hi");
                $ShowType=$ArrMsShowType[$KeyArrMsHeadName1];
                $MsWidth=$ArrMsWidth[$KeyArrMsHeadName1];
                $MsHeight=$ArrMsHeight[$KeyArrMsHeadName1];
                $MsAlign=$ArrMsAlign[$KeyArrMsHeadName1];
                $MsSubHeadArrays=array_filter(explode('|',$ArrMsOrder[$KeyArrMsHeadName1]));
                foreach($MsSubHeadArrays as $SingleSubHead)
                {
                    //fwrite($fp,"hi");
                    $max='';
                    if($ShowType=='M')
                    {
                        $max=6;
                        if($Order=='Min')
                        {
                            $Marks=$ChildWiseMinMax[2];
                        }
                        elseif($Order=='Max'){
                            $Marks=$ChildWiseMinMax[1];
                        }
                    }
                    elseif($ShowType=='EC')
                    {
                        $lengths = array_map('strlen', $ArrOfMEsCode);
                        $max=max($lengths)+5;
                        $Marks='';  $Marks=$EsCode;
                    }
                    elseif($ShowType=='SN')
                    {
                        $lengths = array_map('strlen', $ArrOfMEsName);
                        $max=max($lengths);
                        $Marks='';$Marks=$EsName;
                    }
                    elseif($ShowType=='SC')
                    {
                        $lengths = array_map('strlen', $ArrMsHeadName);
                       $max=max($lengths)+5;
                      /*  $max=10; */
                        $Marks=''; $Marks=$EsCredit;
                    }
                    elseif($ShowType=='AM')
                    {
                        $lengths = array_map('strlen', $ArrGetEsThPr);
                        $max=max($lengths);
                        //$max=12;
                        $Marks='';$Marks=$EsThPr;
                    }
                    elseif($ShowType=='NO')
                    {
                        
                        $max=3;
                        $Marks='';$Marks=$SrNo;
                    }
                    elseif($MsShowType=='GP')
                    {
                        
                        $max=20;
                        $Marks='';$Marks=$GradePoints;
                        //$MarksFormat='';$MarksFormat=$GradePoints;
                    }
                    echo "-----". $GradePoints; 
                    $MarksPassFailStat='';
                    $MarksPassFailStat=$FinalPassFail[$Counts];
                    $Marks=$Arr[$Counts++]; 
                    if($Marks < 0 )
                    {
                        //echo "AB";
                        fwrite($fp, "AB |");
                    }
                    else
                    {
                        $FailIndicator=""; 
                        if($Marks=='NA')
                        { 
                            //echo "-";
                            fwrite($fp, "-     |");
                        } 
                        else
                        {  
                            //echo $Marks;
                            $text="";
                            $text = str_pad($Marks, $max)."|"; 
                            fwrite($fp, $text);
                           // fwrite($fp, " ".$Marks."|");
                            if(SHOW_F_FAIL_SUB_MARKS_DASH=='True' and  $ShowType=='M') 
                            { 
                                $FailIndicator="U"; 
                            }
                            if($MarksPassFailStat=='0'){ //echo $FailIndicator;
                                fwrite($fp, $FailIndicator);
                            }
                        }
                    }

                }
            }
        } die();
        fwrite($fp,"\r\n\n");

    }
    //fwrite($fp,"------------------------------------------------------------------------------------------------------------------");
    /* fwrite($fp,"\r\n\n");
    fwrite($fp,"\r\n\n"); */
    
    $Arr=array('SC','M','CG');
    $Val=array($EfCredits,$EfObtMarks,$EfGP_CR);

    unset($ArrIsSummation);
    $Csummation=0;$CsummationToStop=0;
    foreach($TableHeadValue as $Key=> $headvalue)
    {
        foreach($headvalue as $KeyArrMsHeadName1 => $SingleHeadName)
        {
            $ShowType=$ArrMsShowType[$KeyArrMsHeadName1];
            $MsSubHeadArrays=array_filter(explode('|',$ArrMsOrder[$KeyArrMsHeadName1]));
            foreach($MsSubHeadArrays as $SingleSubHead)
            {
                if(in_array($ShowType,$Arr))
                {
                    $CsummationToStop++;
                    $ArrIsSummation[]=$Val[array_search($ShowType,$Arr)];
                }
                else 
                {
                    if($CsummationToStop=='0'){ $Csummation++;}
                    $ArrIsSummation[]='-';
                }
            }
        }
    }
  
        /* fwrite($fp,"\r\n\n");
        $CounterForColspan=0;
        foreach ($ArrIsSummVal as $key => $SummVal) 
        {
            if($CounterForColspan==0){ $label="Total";} else{ $label=$SummVal;}
            fwrite($fp, "| ".$label);
            $CounterForColspan++;
        }  */

        fwrite($fp,"\r\n\n");
        fwrite($fp,"\r\n\n");
        fwrite($fp,"--------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------");
        $OrdinanceName='';
        $ordinanceSignForOR2='';
        $Ordinance="Not Applied";
        $SgpaString='';
        $StatusString='';

        if(count($ArrNoGrace)==count($ArrAllGraceMarks) and $EfRuleRem=='|OR2|')
        {
            $ordinanceSignForOR2= $ArrOrdinanceSymbol[$IndexOrdinance];
        }

        if($EfResult=='P')
        { 
            $EfResult='Successful';
            if(!in_array($ArrOfOrdinance[1],$ArrEfRuleRem))
            { 
                $ApplyOrdinanceName='|'.$ArrOfOrdinance[1].'|';
                if(SHOW_MARKS_MODE=='INTEGER')
                {
                    $EfGraceMarks=intval($EfGraceMarks);
                }
                $IndexOrdinance=array_search($ApplyOrdinanceName,$ArrOrdinanceCode);
                $ordinanceSignForOR2= $ArrOrdinanceSymbol[$IndexOrdinance];
                $OrdinanceName= $ArrOrdinanceName[$IndexOrdinance];
                $Ordinance=$ordinanceSignForOR2." ". $OrdinanceName. "(" .intval($EfGraceMarks)." mark/s)";
            }
            $SgpaString=$EfSGPI;
            $GrandTot="  ".$EfObtMarks." / ".$EfMaxMark . "<sup>".$ordinanceSignForOR2."</sup>";
            $GrandTotTxt=  ucwords(strtolower(numberToWords($EfObtMarks))) ;
            $Perc=round(($EfObtMarks*100) / $EfMaxMark,2)."%";
            $EGP=array_sum($ArrObtCG);
            $Result="".$EfResult." / ". $EfGrdPts ." Grade";
        } 
        elseif($EfResult=='F')
        {
            $EfResult='Unsuccessful';
            $EfResultMsg="Unsuccessful";		
            if($GetAtKtId!='' and $EfResult!='P')
            {
                $ConditionResult=eval('return ' . $EfFailEsCount . $ExmValOperator . $CondValue . ';');
                if($ConditionResult=='1')
                {
                    $EfResultMsg="Failed ATKT";
                }
            }
            if($EfRemark>0)
            {
                $EfResultMsg="Absent";
            }
            
            $GrandTot="--";$Perc='--';
            $SgpaString='-'; 
            $EGP='-';  $Result="".$EfResult;
        }

        if($CoMarkList=='2')
        {
            if($EfGraceMarks > 0)
            {  
                if($EfRuleRem=='|OR4|')
                {
                    $ObtWithGrace=($EfObtMarks-$EfGraceMarks); 
                    $ObtWithGracesum= ($EfObtMarks-$EfGraceMarks);
                }
                else
                {
                    $ObtWithGrace="( ".($EfObtMarks-$EfGraceMarks)."+".intval($EfGraceMarks)." )"; 
                    $ObtWithGracesum= ($EfObtMarks-$EfGraceMarks) + $EfGraceMarks;
                }
            }
            else
            {
                $ObtWithGrace=$EfObtMarks;
                $ObtWithGracesum=$EfObtMarks;
            } 
            $GrandTot="".$ObtWithGrace."/ ".$EfMaxMark ;

            fwrite($fp,"\r\n\n"); 
            fwrite($fp, $EmName . "       "); 
            fwrite($fp, "Total Credit :" . $EfCredits);
            fwrite($fp, "EGP :" . $EfGP_CR. "       ");
            if(in_array('SSGPA',$MarksheetWiseShowTyp))
            {
                fwrite($fp, "SGPA :" . $SgpaString. "       ");
            }
            fwrite($fp, "Status :" . $EfResultMsg. "       ");
            fwrite($fp,"\r\n\n"); 
            if(in_array('SGT',$MarksheetWiseShowTyp))
            {
                fwrite($fp, "Grand Total: :" . $GrandTot." (". $GrandTotTxt.")    ");
            }
            fwrite($fp, "Percentage :" . $Perc. "       ");
            if(in_array('SORD',$MarksheetWiseShowTyp))
            {
                fwrite($fp, "Ordinance :" . $Ordinance. "       ");
            }

            if(in_array('SRES',$MarksheetWiseShowTyp))
            {
                fwrite($fp, "Result :" . $Result. "       ");
            }
            fwrite($fp,"\r\n\n");
            fwrite($fp,"--------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------");
            fwrite($fp,"\r\n\n"); fwrite($fp,"\r\n\n"); fwrite($fp,"\r\n\n"); 
        }
        else
        {
            fwrite($fp,"\r\n\n"); 
            if(in_array('SGT',$MarksheetWiseShowTyp))
            {
                fwrite($fp, "Grand Total: :" . $GrandTot." (". $GrandTotTxt.")    ");
            }

            if(in_array('SORD',$MarksheetWiseShowTyp))
            {
                fwrite($fp, "Ordinance :" . $Ordinance. "       ");
            }

            if(in_array('SRES',$MarksheetWiseShowTyp))
            {
                fwrite($fp, "Result :" . $EfResult. "       ");     
            }

            if(in_array('SPERC',$MarksheetWiseShowTyp))
            {
                fwrite($fp, "Percentage :" . $Perc. "       ");     
            }
            fwrite($fp,"\r\n\n");
            if(!empty($MarkSheetAbbr))
            { 
                fwrite($fp,"\r\n\n");
                fwrite($fp, "Abbreviations :" . $MarkSheetAbbr. "       ");     
            }
            fwrite($fp,"\r\n\n");
            if(in_array('SSRN',$MarksheetWiseShowTyp))
            {
                fwrite($fp, "Statement.No :" . $ArrEfStateNo[$LastIdOfEfStateNo]. "       ");
            }
            
            if(in_array('SRDD',$MarksheetWiseShowTyp))
            {
                fwrite($fp,"\r\n\n"); //pending
                fwrite($fp, "Date :" );     
            }
            if(in_array('SPLACE',$MarksheetWiseShowTyp))
            {
                fwrite($fp,"\r\n\n");
                fwrite($fp, "Place :" . $PLACE_IN_MARKSHEET. "     ");     
            }
            
        }
        

    } //ends foreach

   
//////// start from hr
    
    fclose($fp); 

    header('Content-Type: application/octet-stream');
    header('Content-Disposition: attachment; filename='.basename('LedgerFormatTxt.txt'));
    header('Expires: 0');
    header('Cache-Control: must-revalidate');
    header('Pragma: public');
    header('Content-Length: ' . filesize('LedgerFormatTxt.txt'));
    ob_end_clean();
    readfile('LedgerFormatTxt.txt');
    exit;
?>