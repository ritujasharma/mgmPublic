<?$Counts=0; 

$SqlExamForms= "select EfRgId,EfObtMarks,EfMaxMark,EfResult,EfRollNo,EfCgId ,EfRuleRem,EfGraceMarks from ExamForms where ExmId='$ExmId' and EfEmId='$EmId' and EfCgId in (select CgId from Colleges where  CgId In (select CfCgId from cocolleges where CfCoId='$sel_course') and CfCgAffTo='1' ORDER BY CgName REGEXP '^[A-Za-z]+$' ,CAST(CgName as SIGNED INTEGER) ,CAST(REPLACE(CgName,'-','')AS SIGNED INTEGER) ,CgName) and EfStatus='E'  limit 1";
$ResExamForms=fexecute($SqlExamForms);
$count=0;
unset($ArrOfStudEsIds);
$ArrCgId=array();
$ArrCgName=array();
while($DataExamForms=farray_fetch($ResExamForms))
{
    $RgNo=$DataExamForms['EfRgId'];
    $EfGraceMarks=$DataExamForms['EfGraceMarks'];
    $EfObtMarks=$DataExamForms['EfObtMarks'];
    $EfResult=$DataExamForms['EfResult'];
    $EfCgId=$DataExamForms['EfCgId'];
    
    if(!in_array($EfCgId,$ArrCgId))
    {
        $CgName=get_val("select CgName from Colleges where CgId='$EfCgId' limit 1","CgName");
        $ArrCgId[]=$EfCgId;
        $ArrCgName[]=$CgName;
    }

    $EfRollNo=$DataExamForms['EfRollNo'];
    $EfMaxMark=$DataExamForms['EfMaxMark'];
    $EfRuleRem=$DataExamForms['EfRuleRem'];
    $SqlIcr="select concat(Name,' ',Father,' ',CfLastName) as Name, Sex, uniq_id, ProfImg, SignImg, Mother, Father from icrregnforms where RgNo='$RgNo' limit 1";
    $ResIcr=fexecute($SqlIcr);
    $DataIcr=farray_fetch($ResIcr);
    extract($DataIcr);
    $CandidateName=$Name;
    $StudentEsId=get_val("select AdmEsId from CtAdmsnForm where EmId='$EmId' and RgNo='$RgNo' limit 1","AdmEsId");
    $ArrOfStudEsIds=array_filter(explode("|",$StudentEsId));
    unset($ArrOfStudEsId);
    unset($ArrEsName);
    
    foreach($ArrOfStudEsIds as $SingleEsId)
    {
        //$ArrEsName[]=get_val("select EsName from ExamSub where EsId='$SingleEsId' and EsType='S' and EsEmId='$EmId' limit 1","EsName");
        $ArrEsName[]=$ArrSLvlSubjectsName[array_search($SingleEsId,$ArrSLvlSubjects)];
        $ArrOfStudEsId[]=$SingleEsId;
    }
    $EfEmId=$EmId;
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
                        
                       $SqlMarks="select MarksId, ObtMarks, PassMarks, MaxMarks, Grace from CtStuMarksMaster where ExmSrNo<='$ExmSrNo' and EmId='$EfEmId' and RgNo='$RgNo' and ChildEsId='$ChildEsId' and EntryFlag='E' order by MarksId desc limit 1";
                    }
                    elseif($FirstEle=='TOT' and $SecondEle=='TOT')
                    {
                        $SqlMarks="select MarksId, ObtMarks, PassMarks, MaxMarks, Grace from CtStuMarksMaster where ExmSrNo<='$ExmSrNo' and EmId='$EfEmId' and RgNo='$RgNo' and ChildEsId='|$SingleSubjectEsId|' and EntryFlag='E' order by MarksId desc limit 1";
                    }
                    $ResMarks=fexecute($SqlMarks);
                    $GetMarks=farray_fetch($ResMarks);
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
                    extract($GetMarks);
                    if($MarksId!='')
                    {
                        $ArrObtMarks[]=$ObtMarks;
                        $ArrPassMarks[]=$PassMarks;
                        $ArrMaxMarks[]=$MaxMarks;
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
                    //$ordinanceSign=get_val("SELECT OrdinanceSymbol FROM `OrdinanceMaster` where OrdinanceCode='$EfRuleRem' limit 1","OrdinanceSymbol");
                    if(!in_array($EfRuleRem,$ArrEfRuleRem))
                    {  
                        $ordinanceSign=$ArrOrdinanceSymbol[array_search($EfRuleRem,$ArrOrdinanceCode)];
                    }
                }
                $SumOfObt=array_sum($ArrObtMarks);
                $FinalMarks[]=array_sum($ArrMaxMarks);
                $FinalMarks[]=array_sum($ArrPassMarks);
                $MarksFormat=GetDisplayGraceWithMArks($SumOfObt,$ordinanceSign,$GrraceCondi);
                $FinalMarks[]=$MarksFormat; 
            }
            elseif(in_array('NA',$ArrObtMarks))
            {
                $FinalMarks[]='NE <sup>*</sup>';
                $FinalMarks[]='NE <sup>*</sup>';
                $FinalMarks[]='NE <sup>*</sup>';
            }
        } 
    }
    $SubHeadArrays=["Max","Min","Obtained"];?>
    <table width="100%" style="border-collapse: collapse;font-size:11px;" >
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
            <td><span> PRN: <? echo $RgNo;?> </span></td>
        </tr>
        <tr>
            <td><span> Statement No: <? ?> </span></td>
            <td><span> College Code: <? echo $CgName;?> </span></td>
        </tr>
        <tr>
            <td colspan="2"><span> Student Name: <? echo $Name;?> </span></td>
        </tr>
        <tr>
            <td colspan="2">---------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------</td>
        </tr>


    </table>
    <table border="1" width="100%" style="border-collapse: collapse;">
    <thead>
        <tr>
            <th style="text-align:center;" rowspan="2">Sr. No.</th>
            <th style="text-align:left;" rowspan="2">Subject Name</th> <?
            
            foreach($ArrMsHeadName as $SingleHeadName)
            { ?>
                <th colspan='3' style="text-align:center;"><? echo $SingleHeadName; ?></th> <?
            }?> 
            <th style="text-align:center;" rowspan="2">Credit(C)</th>
            <th style="text-align:center;" rowspan="2">Grade</th>
            <th style="text-align:center;" rowspan="2">Grade Points (G)</th>
        </tr>
        <tr> <?$c=0;
            foreach($ArrMsHeadName as $SingleHeadName)
            {
                foreach($SubHeadArrays as $SingleSubHead)
                { $c++?>
                    <th style="text-align:center;"><? echo $SingleSubHead; ?></th><?
                }
            }?>
        </tr>
    </thead>
    <tbody>
    <?$Counter=0;
    foreach($ArrEsName as $SingleIndex => $SingleEsName)
    {
        unset($MarksId);
        $EsId=$ArrOfStudEsId[$SingleIndex];
        $SqlMarks="select MarksId, ObtCG, GradePoints, GradeName, GradeDesc from CtStuMarksMaster where ExmSrNo<='$ExmSrNo' and EmId='$EfEmId' and RgNo='$RgNo' and ChildEsId='|$EsId|' and EntryFlag='E' order by MarksId desc limit 1";
        $ResMarks=fexecute($SqlMarks);
        $GetMarks=farray_fetch($ResMarks);
        extract($GetMarks);
        if($MarksId!='')
        {
            $ArrCredEarned[]=$CredEarned=$ObtCG / $GradePoints;
            $ArrGradePoints[]=$GradePoints;
            $ArrObtCG[]=$ObtCG;
        }
        elseif($MarksId=='')
        {
            $CredEarned='NE <sup>*</sup>';
            $GradeName='NE <sup>*</sup>';
            $GradePoints='NE <sup>*</sup>';
            $ObtCG='NE <sup>*</sup>';
        }?>
        <tr>
            <td style="text-align:center;"><? echo ++$Counter; ?></td>
            <td style="text-align:left;"><? echo $SingleEsName; ?></td><?
            
            foreach($ArrMsHeadCode as $SingleHeadCode)
            {
                foreach($SubHeadArrays as $SingleSubHead)
                { ?>
                    <td align="center"><?
                        $Marks=$FinalMarks[$Counts++]; 
                        if($Marks <'0' or $Marks=='')
                        {
                            echo "AB";
                        }
                        else{
                            echo $Marks;
                        }?>
                    </td> <?
                }
            }?>
            <td style="text-align:center;"><? echo $CredEarned; ?></td>
            <td style="text-align:center;"><? echo $GradeName; ?></td>
            <td style="text-align:center;"><? echo $GradePoints; ?></td>
        </tr><?
    }?>
    </tbody>
</table><br>
<? if($EfResult=='P'){ $EfResult='PASS'; } elseif($EfResult=='F'){ $EfResult='FAIL'; }

$ordinanceSignForOR2='--';
$Ordinance="--";

if(!in_array($EfRuleRem,$ArrEfRuleRem))
{  
    $ordinanceSignForOR2=$ArrOrdinanceSymbol[array_search($EfRuleRem,$ArrOrdinanceCode)];
    $OrdinanceName=$ArrOrdinanceName[array_search($EfRuleRem,$ArrOrdinanceCode)]; 
    $Ordinance=$ordinanceSignForOR2." ". $OrdinanceName. "(" .$EfGraceMarks." mark/s)";
} 
?>
<table border="1" width="100%" style="border-collapse: collapse;font-size:10px;">
    <tr>
        <td><b><? echo $EmName;?></b></td>
        <td width="15%"><b>Credit: <? echo array_sum($ArrCredEarned);?></b></td>
        <td width="15%"><b>EGP: <? echo array_sum($ArrObtCG);?></b></td>
        <td width="15%"><b>SGPA: <? echo $EfSGPI;?></b></td>
        <td width="15%"><b>Status: <? echo $EfResult;?></b></td>
        <td><b>Ordinance: <? echo $Ordinance;?></b></td>
    </tr>
    <tr>
        <td colspan="6"><span style="font-size:10px;">Abbreviations Used: CA:College Assessment,UA:University Assessment,D:Descriptive,DV:Dissertation and Viva,IS:Internal Assessment,Or:Oral,Pr:Practical,PS:Project,Seminar,Th:Theory,TW:Term Work,Vi:Viva,Cr:Credit,AM:Assessment Method</span></td>
    </tr>
</table>

<br><br>

<?

}





?>
