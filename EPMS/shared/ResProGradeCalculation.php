<?
//Grade Point Calculation (CG / SGPA / CGPA)
if(sizeof($ArrGradePointMaster)!=0)
{
    $TotalObtCG=0;
    $GradeIndex=0;
    unset($ArrTotalObtCG);
    unset($ArrCreditEarnMarksIds);
    unset($ArrCreditEarnObtMarks);
    unset($ArrCreditEarnPassFail);
    //Array of credit points --> Subject & Groups belonging to that exam EmId
    
    foreach($ArrEsCreditPointMaster as $Indexes => $SingleCreditMaster)
    {
        $AGradeEsId=$SingleCreditMaster['EsId'];
        $AGradeSubjectId=$SingleCreditMaster['SubjectId'];
        $AGradeEsType=$SingleCreditMaster['EsType'];
        $AGradeEsThPr=$SingleCreditMaster['EsThPr'];
        $AGradeEsCredit=$SingleCreditMaster['EsCredit'];
        $AGradeEsMinMarks=$SingleCreditMaster['EsMinMarks'];
        $AGradeEsMaxMarks=$SingleCreditMaster['EsMaxMarks'];
        $AGradeChildEsId=$SingleCreditMaster['ChildEsId'];
        $AGradeChildEsThPr=$SingleCreditMaster['ChildEsThPr'];

        if($AGradeEsType!='G' and in_array($AGradeSubjectId,$ArrayOfAdmEsId))
        {
            $SqlStuMarksMaster="select MarksId, ObtMarks, PassFailStat, MaxMarks from CtStuMarksMaster where ExmSrNo<='$ExmSrNo' and EmId='$EmId' and ChildEsId='$AGradeChildEsId' and AfId='$AfId' and RgNo='$EfRgId' and EntryFlag='E' order by MarksId desc limit 1";
        }
        elseif($AGradeEsType=='G')
        {
            $SqlStuMarksMaster="select MarksId, ObtMarks, PassFailStat, MaxMarks, Grace from CtStuMarksMaster where ExmSrNo<='$ExmSrNo' and EmId='$EmId' and EsId='-11' and ChildEsId='G' and ChildSeq='$AGradeEsId' and AfId='$AfId' and RgNo='$EfRgId' and EntryFlag='E' order by MarksId desc limit 1";
            $AGradeChildEsId=0;
        }
        $ResStuMarksMaster=fexecute($SqlStuMarksMaster);
        $GetStuMarksMaster=farray_fetch($ResStuMarksMaster);
        $ArrCreditEarnChldEsId[]=$AGradeChildEsId;
        $ArrCreditEarnMarksIds[]=$AMarksId=$GetStuMarksMaster['MarksId'];
        $ArrCreditEarnObtMarks[]=$AObtMarks=$GetStuMarksMaster['ObtMarks'];
        $ArrCreditEarnPassFail[]=$APassFailStat=$GetStuMarksMaster['PassFailStat'];
        $ArrCreditEarnChildEsCredit[]=$AGradeEsCredit;
        $ArrCreditEarnChildEsThPr[]=$AGradeChildEsThPr;
        $ArrCreditEarnSubjectId[]=$AGradeSubjectId;
        $ArrCreditEarnIdentifier[]=$AGradeSubjectId."_".$AGradeChildEsThPr;
        $AMaxMarks=$GetStuMarksMaster['MaxMarks'];
        $AGrace=$GetStuMarksMaster['Grace'];

        if($AObtMarks>=0) // -11.11 indicates absent...
        {
            $AObtMarks=round($AObtMarks+$AGrace);
            $AObtMarks=round(($AObtMarks/$AMaxMarks)*100);
        }
        else
        {
            $AMaxMarks=0;
        }

        //no need to update grade points if marks are not available or credits 
        if($AMarksId!='' and $AGradeEsCredit>0)
        {
            if($AGradeEsType=='S' and in_array($AGradeSubjectId,$ArrayOfAdmEsId))
            {
                if($APassFailStat=='0')
                {
                    $AObtMarks='0';
                }
                
                foreach($ArrGradePointMaster as $SingleElement)
                {
                    $MarksFrom=$SingleElement["MarksFrom"];
                    $MarksTo=$SingleElement["MarksTo"];
                    $ObtCG=0;
                    if($AObtMarks>=$MarksFrom and $AObtMarks<=$MarksTo)
                    {
                        $GradePoints=$SingleElement["GradePoints"];
                        $GradeName=$SingleElement["GradeName"];
                        $GradeDesc=$SingleElement["GradeDesc"];
                        $ObtCG=$AGradeEsCredit*$GradePoints;
                        $TotalObtCG=$TotalObtCG+$ObtCG;
                        $ArrTotalObtCG[]=$ObtCG;
                        
                        $UpdCtStuMarksMaster="update CtStuMarksMaster set GradePoints='$GradePoints', GradeName='$GradeName', GradeDesc='$GradeDesc', ObtCG='$ObtCG' where MarksId='$AMarksId' limit 1";
                        $ResUpd=fexecute($UpdCtStuMarksMaster);
                    }
                }  
            }
            elseif($AGradeEsType!='S' and $AGradeEsType!='G'  and in_array($AGradeSubjectId,$ArrayOfAdmEsId))
            {
                if($APassFailStat=='0')
                {
                    $AObtMarks='0';
                }
                
                foreach($ArrGradePointMaster as $SingleElement)
                {
                    $MarksFrom=$SingleElement["MarksFrom"];
                    $MarksTo=$SingleElement["MarksTo"];
                    $ObtCG=0;
                    if($AObtMarks>=$MarksFrom and $AObtMarks<=$MarksTo)
                    {
                        $GradePoints_Head=$SingleElement["GradePoints"];
                        $GradeName_Head=$SingleElement["GradeName"];
                        $GradeDesc_Head=$SingleElement["GradeDesc"];
                        $ObtCG_Head=$AGradeEsCredit*$GradePoints;
                        
                        $UpdCtStuMarksMaster="update CtStuMarksMaster set GradePoints='$GradePoints_Head', GradeName='$GradeName_Head', GradeDesc='$GradeDesc_Head', ObtCG='$ObtCG_Head' where MarksId='$AMarksId' limit 1";
                        $ResUpd=fexecute($UpdCtStuMarksMaster);
                    }
                }  
            }
            elseif($AGradeEsType=='G')
            {
                if($APassFailStat=='0')
                {
                    $AObtMarks='0';
                }
                
                foreach($ArrGradePointMaster as $SingleElement)
                {
                    $MarksFrom=$SingleElement["MarksFrom"];
                    $MarksTo=$SingleElement["MarksTo"];
                    $ObtCG=0;
                    if($AObtMarks>=$MarksFrom and $AObtMarks<=$MarksTo)
                    {
                        $GradePoints_Head=$SingleElement["GradePoints"];
                        $GradeName_Head=$SingleElement["GradeName"];
                        $GradeDesc_Head=$SingleElement["GradeDesc"];
                        $ObtCG_Head=$AGradeEsCredit*$GradePoints;
                        
                        $UpdCtStuMarksMaster="update CtStuMarksMaster set GradePoints='$GradePoints_Head', GradeName='$GradeName_Head', GradeDesc='$GradeDesc_Head', ObtCG='$ObtCG_Head' where MarksId='$AMarksId' limit 1";
                        $ResUpd=fexecute($UpdCtStuMarksMaster);
                    }
                }  
            }
        }
    }
}

$EfSGPI=0;$EfCGPA=0;
$EfSGPI=$TotalObtCG/$TotalCredits;
$EfCGPA=$TotalObtCG/$TotalCredits;

foreach($CgpaGradePointMaster as $SingleElement)
{
    if($SingleElement['MarksFrom']<=$EfCGPA and  $EfCGPA <=$SingleElement['MarksTo'])
    {
       $EfGrdPts=$SingleElement['GradeName'];
      //echo "$EfCGPA ".$EfCGPA."==> EfGrdPts : ".$EfGrdPts;
    }
}
?>