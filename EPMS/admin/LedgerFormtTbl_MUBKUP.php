<?
    $LabelForCredit="Credit";
    unset($TableHead);
    $TableHead=array("Sr.No.","Paper Code","Paper Name","AM",$ArrMsHeadName);
    if($CoMarkList=='2') {  array_push($TableHead,$LabelForCredit,"Grade","Grade Points"); }
    if(SHOW_C_MULTIPLY_G=='1') {     $CGLabel="EGP";array_push($TableHead,$CGLabel);  } 

    $Abbrevation="Abbrevation: Gr: Grade, SGPA: Semester Grade Point Average, CGPA: Cumulative Grade Point Average, EGP: Earned Grade Points, E: Exempted, C: Current Appearance, X: Past Performance, N: Not Exempted, UM: Unfair Means, G: By Grace, C: Pass By Condonation, AB: Absent, CA: College Assessment, UA: University Assessment, AM: Assessment Method, Sts: Result Status, Rmk: Remark/s, P: Pass, F: Fail, RR: Result Reserved, X: Past Appearance, T/ATKT: Allowed To Keep Term, M: Performance Cancelled, D: Detained, PNO: Paper Not Opted, EHB: Explicity Hold Back, NP: No Punishment, £: Exemption Claimed and approved, SPH: Special Passing Head ". implode(',',$OrdinanceAbbre)."";
?>
<table border="1" width="100%" style="border-collapse: collapse;font-size:Arial;font-size:12px;">
    <thead>
        <tr>
            <? 
            foreach ($TableHead as $key => $value) 
            {   
                if(!empty($value))
                {
                    if(is_array($value))
                    {
                        foreach($value as $key => $Childvalue)
                        {?>
                            <th colspan='3' style="text-align:center;"><? echo $Childvalue; ?></th><?
                        }
                    }
                    else
                    { ?>
                        <th style="text-align:center;" rowspan="2"><? echo $value;?></th><?
                    }
                }
            }?>
        </tr>
        <tr> <?$c=0;
            foreach($ArrMsHeadName as $SingleHeadName)
            {
                foreach($SubHeadArrays as $SingleSubHead)
                { $c++?>
                    <th style="font-size:10px;text-align:center;" width="4%"><? echo $SingleSubHead; ?></th><?
                }
            }?>
        </tr>
    </thead>
    <tbody><?
     unset($ArrObtCG);  
     unset($ArrGradePoints);  
     unset($ArrCredEarned);  
    $Counts=0;  
    $Sr=0;  

    foreach($ArrEsName  as $SingleIndex => $SingleEsName)
    {
        unset($MarksId);
        $EsId=$ArrOfStudEsId[$SingleIndex];
        $SubCredit='';
        if(!empty($EsId))
        {
            $SubCredit=$ArrExamSubEsCredit[array_search($EsId,$ArrOfMEsId)];
           
        }
        
        $EsCode=$ArrSLvlSubjectsCodes[$SingleIndex];
        if(in_array('|'.$EsId.'|',$ArrStuMarksChildEsId))
        {
            $IndexOfChild=array_search('|'.$EsId.'|',$ArrStuMarksChildEsId);
            $MarksId=$ArrStuMarksMarksId[$IndexOfChild];
            if($MarksId!='')
            {
                $ObtCG=$ArrStuMarksObtCG[$IndexOfChild];
                $GradePoints=$ArrStuMarksGradePoints[$IndexOfChild];
                $GradeName=$ArrStuMarksGradeName[$IndexOfChild];
                $ArrCredEarned[]=$CredEarned=$ObtCG / $GradePoints;
                $ArrGradePoints[]=$GradePoints;
                $ArrObtCG[]=$ObtCG;
            }
            elseif($MarksId=='')
            { 
                $CredEarned='-';
                $GradeName='-';
                $GradePoints='-';
                $ObtCG='-';
            } 
        }
        unset($ArrEsThPr);
        $SqlEsThPr="select EsThPr from ExamSub where EspSubId='$EsId' and EsType='H' and EntryStat=1";
        $ResSqlEsThPr=fexecute($SqlEsThPr);
        while($DataResSqlEsThPr=farray_fetch($ResSqlEsThPr))
        {
            $ArrEsThPr[]=$DataResSqlEsThPr['EsThPr'];
        }
        $ArrEsThPr=array_unique($ArrEsThPr);
        if(SHOW_MARKS_MODE=='INTEGER')
        {
            if(!empty($SubCredit)){$SubCredit=intval($SubCredit); } 
            if(!empty($CredEarned)){$CredEarned=intval($CredEarned); } 
            if(!empty($GradePoints)){$GradePoints=intval($GradePoints); } 
            if(!empty($ObtCG)){$ObtCG=intval($ObtCG); } 
        }
        $GetEsThPr=implode('/',$ArrEsThPr);
        if(empty($SubCredit)){  $ValSubCredit="0";}else{ $ValSubCredit=$SubCredit; }
        if(empty($CredEarned)){  $ValCredEarned="0";}else{ $ValCredEarned=$CredEarned; } 
        if(empty($GradePoints)){  $valGradePoints="0";}else{   $valGradePoints=$GradePoints; }
        $Sr++;
        $TableHeadValue=array($Sr,$EsCode,$SingleEsName,$GetEsThPr,$ArrMsHeadName);
        if($CoMarkList=='2')
        { 
            array_push($TableHeadValue,$ValSubCredit,$GradeName,$valGradePoints);
        }
        if(SHOW_C_MULTIPLY_G=='1')
        {
            if(empty($ObtCG)){  $ValObtCG="0";}else{ $ValObtCG=$ObtCG; }
            array_push($TableHeadValue,$ValObtCG);
        }
        $TableHeadalign=array("center","center","left","center","center","center","center","center","center","center");
        $TableHeadWidth=array("5%","10%","","5%","","","","","","");
 ?>

         
        <tr><?
        foreach($TableHeadValue as $Key=> $headvalue)
        {
            if(is_array($headvalue))
            {
                foreach($ArrMsHeadCode as $SingleHeadCode)
                {
                    foreach($SubHeadArrays as $SingleSubHead)
                    { ?>
                        <td align="center"><? 
                            $MarksPassFailStat=$FinalPassFail[$Counts];
                            $Marks=$FinalMarks[$Counts++]; 

                            if($Marks < 0 )
                            {
                                echo "AB";
                            }
                            else
                            {
                                if($Marks=='NE'){ echo "-";} else{  echo $Marks;}
                                $FailIndicator=""; 
                                if(SHOW_F_FAIL_SUB_MARKS_DASH=='True')
                                { 
                                    $FailIndicator=" F"; 
                                }
                                if($MarksPassFailStat=='0'){ echo $FailIndicator;}
                            }?>
                        </td> <?
                    }
                }
            }
            else
            {?>
                <td style="text-align:<? echo $TableHeadalign[$Key]; ?>;" width="<? echo $TableHeadWidth[$Key]; ?>"><?  //changed
                if($headvalue=='')
                {
                    echo "-";
                }
                else 
                { 
                    echo $headvalue; 
                } ?>
                </td>
            <?
            }
        }?>
        </tr><?
    } 
    
    foreach ($ArrEfPrevPasEsId as $keyEfPrevPasEsId => $EfPrevPasEsId) 
    {
        $EsCode=$ArrSLvlSubjectsCodes[array_search($EfPrevPasEsId,$ArrSLvlSubjects)];
        $PrevPassSr++;
        $TableHeadValue=array($PrevPassSr,$EsCode,$SingleEsName,$GetEsThPr,$ArrMsHeadName);
        if($CoMarkList=='2')
        { 
            array_push($TableHeadValue,$ValSubCredit,$GradeName,$valGradePoints);
        }
        if(SHOW_C_MULTIPLY_G=='1')
        {
            if(empty($ObtCG)){  $ValObtCG="0";}else{ $ValObtCG=$ObtCG; }
            array_push($TableHeadValue,$ValObtCG);
        }
        $TableHeadalign=array("center","center","left","center","center","center","center","center","center","center");
        $TableHeadWidth=array("5%","10%","","5%","","","","","","");?>
        <tr><?
        foreach($TableHeadValue as $Key=> $headvalue)
        {?>
           
            <td style="text-align:<? echo $TableHeadalign[$Key]; ?>;" width="<? echo $TableHeadWidth[$Key]; ?>"><?  //changed
                if($headvalue=='')
                {
                    echo "-";
                }
                else 
                { 
                    echo $headvalue; 
                } ?>
                </td>
            <?
            }?>
      
        </tr>
    }
    ?>
</tbody>
</table><?
if($CoMarkList=='2')
{?>
    <table border="1" width="100%" style="border-collapse: collapse;font-size:10px;">
        <tr>
            <td><b><? echo $EmName;?></b></td>
            <td ><b>Total Credit: <? echo $EmMaxCr;?></b></td>
            <td><b>EGP: <? echo $EGP;?></b></td>
            <td ><b>SGPA: <? echo $SgpaString;?></b></td>
            <td><b>Result: <? echo $EfResult;?></b></td>
            <td><b>Ordinance: <? echo $Ordinance;?></b></td>
            <td><b>Grand Total: <? echo $GrandTot;?></b></td>
        </tr>
        <tr>
            <td colspan="7"><b>Grand Total In Text :</b> <?echo ucwords(strtolower(numberToWords($ObtWithGrace)));?></td>
        </tr>
        <tr>
            <td colspan="7"><span style="font-size:10px;"><? echo $Abbrevation;?></span></td>
        </tr>
    </table><?
}
else
{ ?>
    
    <table border="1"  class="table table-bordered" width="100%" style="border-collapse: collapse;font-size:10px;">
        <tr>
            <td> <b>Grand Total:</b> <? echo $GrandTot ." (" .$GrandTotTxt. ")"; ?> </td>
            <td  > <?echo "<b>Ordinance:</b> ".$Ordinance."";?></td>
            <td> <b>Result:</b> <? echo "  ".$EfResult; ?></td>
            <td> <b>Percentage:</b> <? echo $Perc;?></td>  
        </tr>  
        <tr>
            <td colspan="4"><span style="font-size:10px;">Abbreviations Used: <? echo  $Abbrevation;?></span></td>
        </tr>  
    </table>
    <?
}?>
<br><br><?
    $LabelForCredit="Credit";
    unset($TableHead);
    $TableHead=array("Sr.No.","Paper Code","Paper Name","AM",$ArrMsHeadName);
    if($CoMarkList=='2') {  array_push($TableHead,$LabelForCredit,"Grade","Grade Points"); }
    if(SHOW_C_MULTIPLY_G=='1') {     $CGLabel="EGP";array_push($TableHead,$CGLabel);  } 

    $Abbrevation="Abbrevation: Gr: Grade, SGPA: Semester Grade Point Average, CGPA: Cumulative Grade Point Average, EGP: Earned Grade Points, E: Exempted, C: Current Appearance, X: Past Performance, N: Not Exempted, UM: Unfair Means, G: By Grace, C: Pass By Condonation, AB: Absent, CA: College Assessment, UA: University Assessment, AM: Assessment Method, Sts: Result Status, Rmk: Remark/s, P: Pass, F: Fail, RR: Result Reserved, X: Past Appearance, T/ATKT: Allowed To Keep Term, M: Performance Cancelled, D: Detained, PNO: Paper Not Opted, EHB: Explicity Hold Back, NP: No Punishment, £: Exemption Claimed and approved, SPH: Special Passing Head ". implode(',',$OrdinanceAbbre)."";
?>
<table border="1" width="100%" style="border-collapse: collapse;font-size:Arial;font-size:12px;">
    <thead>
        <tr>
            <? 
            foreach ($TableHead as $key => $value) 
            {   
                if(!empty($value))
                {
                    if(is_array($value))
                    {
                        foreach($value as $key => $Childvalue)
                        {?>
                            <th colspan='3' style="text-align:center;"><? echo $Childvalue; ?></th><?
                        }
                    }
                    else
                    { ?>
                        <th style="text-align:center;" rowspan="2"><? echo $value;?></th><?
                    }
                }
            }?>
        </tr>
        <tr> <?$c=0;
            foreach($ArrMsHeadName as $SingleHeadName)
            {
                foreach($SubHeadArrays as $SingleSubHead)
                { $c++?>
                    <th style="font-size:10px;text-align:center;" width="4%"><? echo $SingleSubHead; ?></th><?
                }
            }?>
        </tr>
    </thead>
    <tbody><?
     unset($ArrObtCG);  
     unset($ArrGradePoints);  
     unset($ArrCredEarned);  
    $Counts=0;  
    $Sr=0;  

    foreach($ArrEsName  as $SingleIndex => $SingleEsName)
    {
        unset($MarksId);
        $EsId=$ArrOfStudEsId[$SingleIndex];
        $SubCredit='';
        if(!empty($EsId))
        {
            $SubCredit=$ArrExamSubEsCredit[array_search($EsId,$ArrOfMEsId)];
           
        }
        
        $EsCode=$ArrSLvlSubjectsCodes[$SingleIndex];
        if(in_array('|'.$EsId.'|',$ArrStuMarksChildEsId))
        {
            $IndexOfChild=array_search('|'.$EsId.'|',$ArrStuMarksChildEsId);
            $MarksId=$ArrStuMarksMarksId[$IndexOfChild];
            if($MarksId!='')
            {
                $ObtCG=$ArrStuMarksObtCG[$IndexOfChild];
                $GradePoints=$ArrStuMarksGradePoints[$IndexOfChild];
                $GradeName=$ArrStuMarksGradeName[$IndexOfChild];
                $ArrCredEarned[]=$CredEarned=$ObtCG / $GradePoints;
                $ArrGradePoints[]=$GradePoints;
                $ArrObtCG[]=$ObtCG;
            }
            elseif($MarksId=='')
            { 
                $CredEarned='-';
                $GradeName='-';
                $GradePoints='-';
                $ObtCG='-';
            } 
        }
        unset($ArrEsThPr);
        $SqlEsThPr="select EsThPr from ExamSub where EspSubId='$EsId' and EsType='H' and EntryStat=1";
        $ResSqlEsThPr=fexecute($SqlEsThPr);
        while($DataResSqlEsThPr=farray_fetch($ResSqlEsThPr))
        {
            $ArrEsThPr[]=$DataResSqlEsThPr['EsThPr'];
        }
        $ArrEsThPr=array_unique($ArrEsThPr);
        if(SHOW_MARKS_MODE=='INTEGER')
        {
            if(!empty($SubCredit)){$SubCredit=intval($SubCredit); } 
            if(!empty($CredEarned)){$CredEarned=intval($CredEarned); } 
            if(!empty($GradePoints)){$GradePoints=intval($GradePoints); } 
            if(!empty($ObtCG)){$ObtCG=intval($ObtCG); } 
        }
        $GetEsThPr=implode('/',$ArrEsThPr);
        if(empty($SubCredit)){  $ValSubCredit="0";}else{ $ValSubCredit=$SubCredit; }
        if(empty($CredEarned)){  $ValCredEarned="0";}else{ $ValCredEarned=$CredEarned; } 
        if(empty($GradePoints)){  $valGradePoints="0";}else{   $valGradePoints=$GradePoints; }
        $Sr++;
        $TableHeadValue=array($Sr,$EsCode,$SingleEsName,$GetEsThPr,$ArrMsHeadName);
        if($CoMarkList=='2')
        { 
            array_push($TableHeadValue,$ValSubCredit,$GradeName,$valGradePoints);
        }
        if(SHOW_C_MULTIPLY_G=='1')
        {
            if(empty($ObtCG)){  $ValObtCG="0";}else{ $ValObtCG=$ObtCG; }
            array_push($TableHeadValue,$ValObtCG);
        }
        $TableHeadalign=array("center","center","left","center","center","center","center","center","center","center");
        $TableHeadWidth=array("5%","10%","","5%","","","","","","");
 ?>

         
        <tr><?
        foreach($TableHeadValue as $Key=> $headvalue)
        {
            if(is_array($headvalue))
            {
                foreach($ArrMsHeadCode as $SingleHeadCode)
                {
                    foreach($SubHeadArrays as $SingleSubHead)
                    { ?>
                        <td align="center"><? 
                            $MarksPassFailStat=$FinalPassFail[$Counts];
                            $Marks=$FinalMarks[$Counts++]; 

                            if($Marks < 0 )
                            {
                                echo "AB";
                            }
                            else
                            {
                                if($Marks=='NE'){ echo "-";} else{  echo $Marks;}
                                $FailIndicator=""; 
                                if(SHOW_F_FAIL_SUB_MARKS_DASH=='True')
                                { 
                                    $FailIndicator=" F"; 
                                }
                                if($MarksPassFailStat=='0'){ echo $FailIndicator;}
                            }?>
                        </td> <?
                    }
                }
            }
            else
            {?>
                <td style="text-align:<? echo $TableHeadalign[$Key]; ?>;" width="<? echo $TableHeadWidth[$Key]; ?>"><?  //changed
                if($headvalue=='')
                {
                    echo "-";
                }
                else 
                { 
                    echo $headvalue; 
                } ?>
                </td>
            <?
            }
        }?>
        </tr><?
    } ?>
</tbody>
</table><?
if($CoMarkList=='2')
{?>
    <table border="1" width="100%" style="border-collapse: collapse;font-size:10px;">
        <tr>
            <td><b><? echo $EmName;?></b></td>
            <td ><b>Total Credit: <? echo $EmMaxCr;?></b></td>
            <td><b>EGP: <? echo $EGP;?></b></td>
            <td ><b>SGPA: <? echo $SgpaString;?></b></td>
            <td><b>Result: <? echo $EfResult;?></b></td>
            <td><b>Ordinance: <? echo $Ordinance;?></b></td>
            <td><b>Grand Total: <? echo $GrandTot;?></b></td>
        </tr>
        <tr>
            <td colspan="7"><b>Grand Total In Text :</b> <?echo ucwords(strtolower(numberToWords($ObtWithGrace)));?></td>
        </tr>
        <tr>
            <td colspan="7"><span style="font-size:10px;"><? echo $Abbrevation;?></span></td>
        </tr>
    </table><?
}
else
{ ?>
    
    <table border="1"  class="table table-bordered" width="100%" style="border-collapse: collapse;font-size:10px;">
        <tr>
            <td> <b>Grand Total:</b> <? echo $GrandTot ." (" .$GrandTotTxt. ")"; ?> </td>
            <td  > <?echo "<b>Ordinance:</b> ".$Ordinance."";?></td>
            <td> <b>Result:</b> <? echo "  ".$EfResult; ?></td>
            <td> <b>Percentage:</b> <? echo $Perc;?></td>  
        </tr>  
        <tr>
            <td colspan="4"><span style="font-size:10px;">Abbreviations Used: <? echo  $Abbrevation;?></span></td>
        </tr>  
    </table>
    <?
}?>
<br><br>