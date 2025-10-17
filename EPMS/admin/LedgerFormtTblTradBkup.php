<?
$SqlExamForms= "select EfRgId,EfObtMarks,EfMaxMark,EfResult,EfRollNo,EfCgId ,EfRuleRem,EfGraceMarks,EfStateNo from ExamForms where ExmId='$ExmId' and EfEmId='$EmId' and EfCgId in (select CgId from Colleges where  CgId In (select CfCgId from cocolleges where CfCoId='$sel_course') and CfCgAffTo='1' ORDER BY CgName REGEXP '^[A-Za-z]+$' ,CAST(CgName as SIGNED INTEGER) ,CAST(REPLACE(CgName,'-','')AS SIGNED INTEGER) ,CgName) and EfStatus='E'";
$ResExamForms=fexecute($SqlExamForms);
$count=0;
unset($ArrOfStudEsIds);
$ArrCgId=array();
$ArrCgName=array();
while($DataExamForms=farray_fetch($ResExamForms))
{
    $RgNo=$DataExamForms['EfRgId'];
    $EfObtMarks=$DataExamForms['EfObtMarks'];
    $EfResult=$DataExamForms['EfResult'];
    $EfGraceMarks=$DataExamForms['EfGraceMarks'];
    $EfCgId=$DataExamForms['EfCgId'];
    $EfStateNo=$DataExamForms['EfStateNo'];
    $ArrEfStateNo=explode("|",$EfStateNo);
    if(!in_array($EfCgId,$ArrCgId))
    {
        $CgName=get_val("select CgName from Colleges where CgId='$EfCgId' limit 1","CgName");
        $ArrCgId[]=$EfCgId;
        $ArrCgName[]=$CgName;
    }
    $EfRollNo=$DataExamForms['EfRollNo'];
    $EfMaxMark=$DataExamForms['EfMaxMark'];
    $EfRuleRem=$DataExamForms['EfRuleRem'];
    $SqlIcr="select concat(Name,' ',Father,' ',CfLastName) as Name, Sex, uniq_id, ProfImg, SignImg, Mother, Father,CfIsProv from icrregnforms where RgNo='$RgNo' limit 1";
    $ResIcr=fexecute($SqlIcr);
    $DataIcr=farray_fetch($ResIcr);
    extract($DataIcr);
    $PROV_PRN_IDENTIFIER='';
				
    if(SHOW_PROV_PRN_IDENTIFIER=='True' and $CfIsProv=='Y')
    {
        $PROV_PRN_IDENTIFIER=PROV_PRN_IDENTIFIER;
    }
    $CandidateName=$Name;
    $StudentEsId=get_val("select AdmEsId from CtAdmsnForm where EmId='$EmId' and RgNo='$RgNo' limit 1","AdmEsId");
    $ArrOfStudEsIds=array_filter(explode("|",$StudentEsId));
    unset($ArrOfStudEsId);
    unset($ArrEsName);
    foreach($ArrOfStudEsIds as $SingleEsId)
    {
        $ArrEsName[]=$ArrSLvlSubjectsName[array_search($SingleEsId,$ArrSLvlSubjects)];
        $ArrOfStudEsId[]=$SingleEsId;
    }
    $EfEmId=$EmId;
    //21-01-2020
    $QueryCtStuMarksMaster="select MarksId, ObtMarks, PassMarks, MaxMarks, Grace,ChildEsId,ObtCG, GradePoints, GradeName, GradeDesc ,EsId from CtStuMarksMaster where ExmSrNo<='$ExmSrNo' and EmId='$EfEmId' and RgNo='$RgNo' and EntryFlag='E' order by MarksId desc";
    $ResCtStuMarksMaster=fexecute($QueryCtStuMarksMaster);
    unset($ArrStuMarksMarksId);
    unset($ArrStuMarksObtMarks);
    unset($ArrStuMarksPassMarks);
    unset($ArrStuMarksMaxMarks);
    unset($ArrStuMarksGrace);
    unset($ArrStuMarksChildEsId);
    unset($ArrStuMarksObtCG);
    unset($ArrStuMarksGradePoints);
    unset($ArrStuMarksGradeName);
    unset($ArrStuMarksGradeDesc); unset($ArrChildEsIdForGrace); unset($ArrForGrace); unset($ArrEsIdForGrace);
    while($GetCtStuMarksMaster=farray_fetch($ResCtStuMarksMaster))
    { 
        extract($GetCtStuMarksMaster);
        $ArrStuMarksMarksId[]=$MarksId;
        $ArrStuMarksObtMarks[]=$ObtMarks;
        $ArrStuMarksPassMarks[]=$PassMarks;
        $ArrStuMarksMaxMarks[]=$MaxMarks;
        $ArrStuMarksGrace[]=$Grace;

        $SLvlEsId='|'.$EsId.'|';
		if($Grace!='0.00' and $ChildEsId!=$SLvlEsId)
		{
			$ArrChildEsIdForGrace[]=$ChildEsId;
			$ArrForGrace[]=$Grace;
			$ArrEsIdForGrace[]=$EsId;
        }
        $ArrStuMarksChildEsId[]=$ChildEsId;
        $ArrStuMarksObtCG[]=$ObtCG;
        $ArrStuMarksGradePoints[]=$GradePoints;
        $ArrStuMarksGradeName[]=$GradeName;
        $ArrStuMarksGradeDesc[]=$GradeDesc;
    }

    foreach($ArrOfStudEsId as $SingleIndex1 => $SingleSubjectEsId)
    {
        foreach($ArrMsHeadCode as $SingleIndex2 => $PipeMsHeadCode)
        {
            unset($ArrOfCombination);
            unset($ArrObtMarks);
            unset($ArrPassMarks);
            unset($ArrMaxMarks);
            unset($ArrGraceMarks);
            unset($MarksId);
            $ArrOfMsHeadCode=explode("|",$PipeMsHeadCode);
            $IsGroup=$ArrMsHeadGroup[$SingleIndex2];
            if($IsGroup!='1')
            {
                foreach($ArrOfMsHeadCode as $SingleIndex3 =>$ExplodeMsHeadCode)
                {
                    $ArrOfCombination=explode("-",$ExplodeMsHeadCode);
                    $FirstEle=$ArrOfCombination[0];
                    $SecondEle=$ArrOfCombination[1];
                    
                    if($FirstEle!='TOT' and $SecondEle!='TOT')
                    {
                        $GetFirstEsId=get_val("select EsId from ExamSub where EsPSubId='$SingleSubjectEsId' and EsParent='$SingleSubjectEsId' and EsThPr='$FirstEle' and EsType='E' and EntryStat='1' limit 1","EsId");
                        $GetSecondEsId=get_val("select EsId from ExamSub where EsPSubId='$SingleSubjectEsId' and EsParent='$GetFirstEsId' and EsThPr='$SecondEle' and EsType='H' and EntryStat='1' limit 1","EsId");
                        if($SecondEle=='')
                        {
                            $ChildEsId=GetChildEsId($GetFirstEsId);
                        }
                        elseif($SecondEle!='')
                        {
                            $ChildEsId=GetChildEsId($GetSecondEsId);
                        }
                       $IndexOfStuMarkReco='';
                        $ObtMarks='';
                        $PassMarks='';
                        $MaxMarks='';
                        $Grace='';
                        $MarksId='';
                        if($ChildEsId!="||")
                        {
                           $IndexOfStuMarkReco=array_search($ChildEsId, $ArrStuMarksChildEsId);
                            $ObtMarks=$ArrStuMarksObtMarks[$IndexOfStuMarkReco];
                            $PassMarks=$ArrStuMarksPassMarks[$IndexOfStuMarkReco];
                            $MaxMarks=$ArrStuMarksMaxMarks[$IndexOfStuMarkReco];
                            $Grace=$ArrStuMarksGrace[$IndexOfStuMarkReco];
                            $MarksId=$ArrStuMarksMarksId[$IndexOfStuMarkReco];
                        }
                    }
                    elseif($FirstEle=='TOT' and $SecondEle=='TOT')
                    {

                       $IndexOfStuMarkReco='';
                        $ObtMarks='';
                        $PassMarks='';
                        $MaxMarks='';
                        $Grace='';
                        $MarksId='';
                        $SingleSubjectEsId;
                        $IndexOfStuMarkReco=array_search("|".$SingleSubjectEsId."|", $ArrStuMarksChildEsId);
                        $ObtMarks=$ArrStuMarksObtMarks[$IndexOfStuMarkReco];
                        $PassMarks=$ArrStuMarksPassMarks[$IndexOfStuMarkReco];
                        $MaxMarks=$ArrStuMarksMaxMarks[$IndexOfStuMarkReco];
                        $Grace=$ArrStuMarksGrace[$IndexOfStuMarkReco];
                        $MarksId=$ArrStuMarksMarksId[$IndexOfStuMarkReco];
                    }
                    unset($ArrObtMarks);
                    unset($ArrPassMarks);
                    unset($ArrMaxMarks);
                    unset($ArrGraceMarks);

                    if($MarksId!='')
                    {
                        $ArrObtMarks[]=$ObtMarks;
                        $ArrPassMarks[]=$PassMarks;
                        $ArrMaxMarks[]=$MaxMarks;
                        $ArrGraceMarks[]=$Grace;
                    }
                    else 
                    {
                        $ArrObtMarks[]='NA';
                        $ArrPassMarks[]='NA';
                        $ArrMaxMarks[]='NA';
                    }
                }
            }
            elseif($IsGroup=='1')
            {
                unset($GetSecondEsId);
                unset($ArrGetGrpId);
                foreach($ArrOfMsHeadCode as $SingleIndex3 =>$ExplodeMsHeadCode)
                {
                    $ArrOfCombination=explode("-",$ExplodeMsHeadCode);
                    $FirstEle=$ArrOfCombination[0];
                    $SecondEle=$ArrOfCombination[1];
                    $GetFirstEsId=get_val("select EsId from ExamSub where EsPSubId='$SingleSubjectEsId' and EsParent='$SingleSubjectEsId' and EsThPr='$FirstEle' and EsType='E' and EntryStat='1' limit 1","EsId");
                    $GetSecondEsId[]=get_val("select EsId from ExamSub where EsPSubId='$SingleSubjectEsId' and EsParent='$GetFirstEsId' and EsThPr='$SecondEle' and EsType='H' and EntryStat='1' limit 1","EsId");
                }

                foreach($GetSecondEsId as $GrpIndex => $SingleGrpHead)
                {
                    $ArrGetGrpId[]=get_val("select GroupId from CtGroupDetails where HeadId='$SingleGrpHead' limit 1","GroupId");
                }
                $ArrGetGrpId=array_unique($ArrGetGrpId);
                if(sizeof($ArrGetGrpId)=='1')
                {
                    $GroupId=$ArrGetGrpId[0];
                    $SqlMarks="select MarksId, ObtMarks, PassMarks, MaxMarks, Grace from CtStuMarksMaster where ExmSrNo<='$ExmSrNo' and EmId='$EfEmId' and RgNo='$RgNo' and ChildEsId='G' and ChildSeq='$GroupId' and EntryFlag='E' order by MarksId desc limit 1";
                    $ResMarks=fexecute($SqlMarks);
                    $GetMarks=farray_fetch($ResMarks);
                    unset($ArrObtMarks);
                    unset($ArrPassMarks);
                    unset($ArrMaxMarks);
                    unset($ArrGraceMarks);
                    extract($GetMarks);
                    if($MarksId!='')
                    {
                        $ArrObtMarks[]=$ObtMarks;
                        $ArrPassMarks[]=$PassMarks;
                        $ArrMaxMarks[]=$MaxMarks;
                        $ArrGraceMarks[]=$Grace;
                    }
                    else {
                        $ArrObtMarks[]='NA';
                        $ArrPassMarks[]='NA';
                        $ArrMaxMarks[]='NA';
                    }
                }
            }
        
            $ArrAllGraceMarks[]=$Grace;
            $ordinanceSign='';
            if(!in_array('NA',$ArrObtMarks))
            {
                if($Grace=='0.00')
                {
                    $GrraceCondi="";
                    $ArrNoGrace[]=$Grace;
                }
                elseif($Grace!='0.00')
                {
                    $GrraceCondi="".$Grace;
                    $ordinanceSign=get_val("SELECT OrdinanceSymbol FROM `OrdinanceMaster` where OrdinanceCode='$EfRuleRem' limit 1","OrdinanceSymbol");
                }
                $SumOfObt=array_sum($ArrObtMarks);

                $HeadWiseGrace='';
                $MarksFormat='';
				if(in_array($SingleSubjectEsId,$ArrEsIdForGrace) )
				{
					$ArrOfEsIdForGrace=$ArrChildEsIdForGrace[array_search($SingleSubjectEsId,$ArrEsIdForGrace)];
                    $HeadWiseGrace=$ArrForGrace[array_search($SingleSubjectEsId,$ArrEsIdForGrace)];
             
					if(SHOW_MARKS_MODE=='INTEGER')
					{
						$HeadWiseGrace=intval($HeadWiseGrace);
					}
					
					$ArrToCheckGraceChildEsId=explode('|',$ChildEsId);
					$ArrToCheckGraceEsId=explode('|',$ArrOfEsIdForGrace);
					$HeadofCheckGraceEsId=$ArrToCheckGraceEsId[2];
					
					if(in_array($HeadofCheckGraceEsId,$ArrToCheckGraceChildEsId) and $FirstEle!='TOT' and $SecondEle!='TOT')
					{ 
						if(!in_array($EfRuleRem,$ArrEfRuleRem))
						{
							$IndexOrdinance=array_search($EfRuleRem,$ArrOrdinanceCode);
							$ordinanceSign= $ArrOrdinanceSymbol[$IndexOrdinance];
						}
						 
                        if($EfRuleRem=='|OR4|' and !in_array($ChildEsId,$ArrChildEsIdForGrace))
                        { 
                            $SumOfObt=array_sum($ArrObtMarks)-$HeadWiseGrace;
                        }
                        $HeadWiseGrace='';
						$MarksFormat=GetDisplayGraceWithMArks($SumOfObt,$ordinanceSign,$HeadWiseGrace);
					}
					elseif($FirstEle=='TOT' and $SecondEle=='TOT')
					{ 
						if(!in_array($EfRuleRem,$ArrEfRuleRem))
						{
							$IndexOrdinance=array_search($EfRuleRem,$ArrOrdinanceCode);
							$ordinanceSign= $ArrOrdinanceSymbol[$IndexOrdinance];
						}
                        if($EfRuleRem=='|OR4|'){ $SumOfObt=array_sum($ArrObtMarks)-$HeadWiseGrace; }
                        $HeadWiseGrace='';
						$MarksFormat=GetDisplayGraceWithMArks($SumOfObt,$ordinanceSign,$HeadWiseGrace);
					}
					else
					{
						$MarksFormat=GetDisplayGraceWithMArks($SumOfObt,$ordinanceSign,$GrraceCondi);
					}
				}
				else
				{
					$MarksFormat=GetDisplayGraceWithMArks($SumOfObt,$ordinanceSign,$GrraceCondi);
				}
				
                $FinalMarks[]=array_sum($ArrMaxMarks);
                $FinalMarks[]=array_sum($ArrPassMarks);   
                //$MarksFormat=GetDisplayGraceWithMArks($SumOfObt,$ordinanceSign,$GrraceCondi);
                $FinalMarks[]=$MarksFormat;
            }
            elseif(in_array('NA',$ArrObtMarks))
            {
                $FinalMarks[]='NE';
                $FinalMarks[]='NE';
                $FinalMarks[]='NE';
            }
    } 
}   

$SubHeadArrays=["Max","Min","Obt"];

?>
<table width="100%" style="border-collapse: collapse;font-size:11px;">
        <tr>
            <td colspan="2">---------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------</td>
        </tr>
        <tr>
            <td>Course : <span> <? echo $CoName;?></span></td>
            <td> Pattern : <span> <? echo $SessionName;?></span> </td>
        </tr>
        <tr>
            <td> Event : <span> <? echo $ExmFullName;?></span> </td>
            <td> Course Part : <span> <? echo $EmName;?></span> </td>
        </tr>
        <tr>
            <td colspan="2"><? echo UNIVERSITY_NAME_HALLTICKET;?>  </td>
        </tr>
        <tr>
            <td><span> Seat No: <? echo $EfRollNo;?> </span></td>
            <td><span> PRN: <? echo $PROV_PRN_IDENTIFIER.$RgNo;?> </span></td>
        </tr>
        <tr>
            <td><span> Statement No: <? echo $ArrEfStateNo[1]; ?> </span></td>
            <td><span> College Code: <? echo $CgName;?> </span></td>
        </tr>
        <tr>
            <td colspan="2"><span> Student Name: <? echo $Name ."( ".$Mother." )";?> </span></td>
        </tr>
        <tr>
            <td colspan="2">---------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------</td>
        </tr>


    </table>
    <table border="1" width="100%" style="border-collapse: collapse;font-size:11px;">
    <thead>
        <tr>
            <th rowspan='2'>Heads of Passing</th> 
            <th rowspan='2' style="text-align:center;">AM</th> 
            <?
            foreach($ArrMsHeadName as $SingleHeadName)
            { ?>
                <th colspan='3' style="text-align:center;"><? echo $SingleHeadName; ?></th> <?
            } ?>
        </tr>
        <tr><?
            foreach($ArrMsHeadName as $SingleHeadName)
            {
                foreach($SubHeadArrays as $SingleSubHead)
                {?>
                    <th style="text-align:center;"><? echo $SingleSubHead; ?></th><?
                }
            }?>
        </tr>
    </thead>
    <tbody><?
        $Counts=0;
        foreach($ArrEsName as $SingleIndex => $SingleEsName)
        {
             $EsId=$ArrOfStudEsId[$SingleIndex];
            if(!empty($EsId))
            {
                $GetEsThPr=$ArrGetEsThPr[array_search($EsId,$ArrSLvlSubjects)];
            }?>
            <tr>
                <td style="text-align:left;"><? echo $SingleEsName; ?></td>
                <td style="text-align:center;"><? echo $GetEsThPr; ?></td>
                <?
                foreach($ArrMsHeadCode as $SingleHeadCode)
                {
                    foreach($SubHeadArrays as $SingleSubHead)
                    {?>
                        <td align="center"><? 
                            $Marks=$FinalMarks[$Counts++]; 
                            if($Marks <'0')
                            {
                                echo "AB";
                            }
                            else{
                                if($Marks=='NE'){ echo "-";} else{  echo $Marks;}
                                $FailIndicator=""; 
                                if(SHOW_F_FAIL_SUB_MARKS_DASH=='True')
                                { 
                                    $FailIndicator=" F"; 
                                }
                                if($MarksPassFailStat=='0'){ echo $FailIndicator;}
                            }?>
                        </td><?
                    }
                }?>
            </tr><?
        }?>
    </tbody>
    </table><?
    $ordinanceSignForOR2='';
    $OrdinanceName='';
if(count($ArrNoGrace)==count($ArrAllGraceMarks) and $EfRuleRem=='|OR2|')
{
    $ordinanceSignForOR2=$ArrOrdinanceSymbol[array_search($EfRuleRem,$ArrOrdinanceCode)];
}
 if($EfResult=='P')
 { 
    $EfResult='PASS'; 
    if(SHOW_MARKS_MODE=='INTEGER')
    {
        $EfGraceMarks=intval($EfGraceMarks);
    }
    if(!in_array($EfRuleRem,$ArrEfRuleRem))
    {  
        $OrdinanceName="(".$ArrOrdinanceName[array_search($EfRuleRem,$ArrOrdinanceCode)].")"; 
        $ordinanceSignForOR2=$ArrOrdinanceSymbol[array_search($EfRuleRem,$ArrOrdinanceCode)];
    }
    
    $GrandTotl="  ".$EfObtMarks-$EfGraceMarks." / ".$EfMaxMark . "".$ordinanceSignForOR2. $OrdinanceName;
    if(!empty($ordinanceSignForOR2)){  $GrandTotl= $GrandTotl. "(" .intval($EfGraceMarks)." mark/s)";}
     $Percentage=round(($EfObtMarks*100) / $EfMaxMark,2)."%";
} 
elseif($EfResult=='F')
{ 
    $EfResult='FAIL';
    $GrandTotl="--"; 
    $Percentage="--";
}
?>
<table border="1" width="100%" style="border-collapse: collapse;font-size:8px;">
    <tr>
        <td> <b>Grand Total:</b> <? echo $GrandTotl; ?>
        </td>
        <td align="center"> <b>Percentage:</b> <? echo $Percentage;?></td>
        <td> <b>Result:</b> <? echo "  ".$EfResult; ?></td>
    </tr> 
    <tr>
            <td colspan="3"><b>Grand Total In Text :</b> <?echo ucwords(strtolower(numberToWords($GrandTotl)));?></td>
    </tr>     
</table>
<?
unset($SubHeadArrays);
unset($ArrEsName);
unset($FinalMarks);
}

?>
