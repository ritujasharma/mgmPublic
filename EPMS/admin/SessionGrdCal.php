<?php
$SqlExams="select EmRejImpr, EmSrNo, EmConfig from Exams where EmId='$EmId' and EntryStat='1' limit 1";
$ResExams=fexecute($SqlExams);
while($GetExams=farray_fetch($ResExams))
{
    extract($GetExams);
    if($EmRejImpr!=3){
        new_alert('fa fa-warning', 'Warning', 'Selected Combination Is Not Eligible For Relative Grading...!', 'Red', 'close',$Location,'','','');
        ?><script>
            ajax_combo3("ExaminationSessionSave.php","#ExamSession","#ShowList","",".body_overlay","ShowList");
        </script><?php 
        exit();
    }

    $DecodeJsonEmConfig = json_decode($EmConfig);
	$CgpaCalcExamSrNo= $DecodeJsonEmConfig[0]->CgpaCalcExamSrNo;
}

// https://smbgroup.atlassian.net/browse/IUMSW-443
if($CgpaCalcExamSrNo!=0 and $CgpaCalcExamSrNo!=''){
    $ArrOfCgpaCalcExamSrNo=explode(',',$CgpaCalcExamSrNo);
    if(sizeof($ArrOfCgpaCalcExamSrNo)>0){
        $CgpaCustomCondition=" and EmSrNo IN ( '" . implode($ArrOfCgpaCalcExamSrNo, "', '") . "' )";
    }
}

$SqlExamsMaster="select EmId as CGPAEmId, EmSrNo as CGPAEmSrNo from Exams where CfCoId='$CourseId' and CfBrId IN (select CfBrId from Exams where EmId='$EmId') and EntryStat='1' $CgpaCustomCondition";
$ResExamsMaster=fexecute($SqlExamsMaster);
while($GetExamsMaster=farray_fetch($ResExamsMaster))
{
    extract($GetExamsMaster);
    $ArrOfCGPAEmId[]=$CGPAEmId;
    $ArrOfCGPAEmSrNo[]=$CGPAEmSrNo;
}

$SqlExamsMaster="select EmId as CGPAEmId, EmSrNo as CGPAEmSrNo from Exams where CfCoId='$sel_course' and EmSrNo<$EmSrNo and CfBrId IN (select CfBrId from Exams where EmId='$EmId') and EntryStat='1'";
$ResExamsMaster=fexecute($SqlExamsMaster);
while($GetExamsMaster=farray_fetch($ResExamsMaster))
{
    extract($GetExamsMaster);
    $ArrOfCGPAEmId[]=$CGPAEmId;
    $ArrOfCGPAEmSrNo[]=$CGPAEmSrNo;
}

//revaluation data
if($WrkFlwId=='12'){
    $SqlRevalReqRgNo="select RgNo from CtStuRevalRequest where ExmId='$ExmId' and EmId='$EmId' and EntryStat='1' and EntryFlag='E'";
    $ResRevalReqRgNo=fexecute($SqlRevalReqRgNo);
    while($GetRevalReqRgNo=farray_fetch($ResRevalReqRgNo))
    {
        extract($GetRevalReqRgNo);
        $ArrOfRevalRgNo[]=$RgNo;
    }
    $RevalResProCond=" and EfRgId IN ( '" . implode($ArrOfRevalRgNo, "', '") . "' )";
}

$ExmSrNo=GetExmSrNo($ExmId);
$CgpaGradePointMaster=CgpaGradePointMaster($sel_faculty,$sel_course,$sel_branch,$EmId);

//subject master credits
$SqlExamSub="select EsId, EsCredit from ExamSub where EsEmId=$EmId and EntryStat=1 and EsType='S'";
$ResExamSub=fexecute($SqlExamSub);
while($GetExamSub=farray_fetch($ResExamSub)){
    extract($GetExamSub);
    $ArrOfSubjectCredits[$EsId]=$EsCredit;
}

//recent exam id for grade point master selection
$SqlRecentExamSrNoForGrade="select ExmId as RegularExamIdForGrade from GradePointMaster where ExmSrNo<=$ExmSrNo order by ExmSrNo desc limit 1";
$ResRecentExamSrNoForGrade=fexecute($SqlRecentExamSrNoForGrade);
$GetRecentExamSrNoForGrade=farray_fetch($ResRecentExamSrNoForGrade);
extract($GetRecentExamSrNoForGrade);

//relative grade point master
$SqlGrdPoints="select EsId as GrdEsId, MarksFrom as GrdMarksFrom, MarksTo as GrdMarksTo, GradePoints, GradeName, GradeDesc from GradePointMaster where LevelMaster=5 and GradeType=3 and ExmId=$RegularExamIdForGrade and EmId=$EmId and EntryStat=1 order by EsId, GradeId";
$ResGrdPoints=fexecute($SqlGrdPoints);
while($GetGrdPoints=farray_fetch($ResGrdPoints)){
    extract($GetGrdPoints);
    $ArrOfGradePointMaster[]=$GetGrdPoints;
}

if(sizeof($ArrOfGradePointMaster)==0){
    new_alert('fa fa-warning', 'Warning', 'Relative Grade Poin Configuration Pending...!', 'Red', 'close',$Location,'','','');
    ?><script>
        ajax_combo3("ExaminationSessionSave.php","#ExamSession","#ShowList","",".body_overlay","ShowList");
    </script><?php 
    exit();
}

//all exam forms data
$SqlExamForms="select EfId, EfRgId, EfResult from ExamForms where ExmId=$ExmId and EfEmId=$EmId and ResProStat=1 and EfSGPI=0";
$ResExamForms=fexecute($SqlExamForms);
while($GetExamForms=farray_fetch($ResExamForms)){
    extract($GetExamForms);
    $ArrOfExamForms[$EfId]=$GetExamForms;
    $ArrOfRgNo[$EfId]=$EfRgId;
}

if(sizeof($ArrOfRgNo)==0){
    //all exam forms data
    $SqlExamForms="select EfId, EfRgId, EfResult from ExamForms where ExmId=$ExmId and EfEmId=$EmId and ResProStat=1 $RevalResProCond";
    $ResExamForms=fexecute($SqlExamForms);
    while($GetExamForms=farray_fetch($ResExamForms)){
        extract($GetExamForms);
        $ArrOfExamForms[$EfId]=$GetExamForms;
        $ArrOfRgNo[$EfId]=$EfRgId;
    }
}

//all admission forms data
$SqlAdmsnForms="select RgNo, AdmEsId from CtAdmsnForm where EmId=$EmId and RgNo IN ( '" . implode($ArrOfRgNo, "', '") . "' )";
$ResAdmsnForms=fexecute($SqlAdmsnForms);
while($GetAdmsnForms=farray_fetch($ResAdmsnForms)){
    extract($GetAdmsnForms);
    $ArrOfAdmsnForms[$RgNo]=$AdmEsId;
}

//all marks entry data
$SqlMarksMaster="select MarksId, EsId, ObtMarks, MaxMarks, Grace, ExmId as MarksExmId, ExmSrNo as MarksExmSrNo, RgNo, PassFailStat, EarnedCredit, GradePoints, GradeName, GradeDesc, ObtCG as MarksMasterObtCG from CtStuMarksMaster where ExmSrNo<=$ExmSrNo and EmId=$EmId and RgNo IN ( '" . implode($ArrOfRgNo, "', '") . "' ) and ChildEsId=concat('|',EsId,'|') order by MarksId desc";
$ResMarksMaster=fexecute($SqlMarksMaster);
while($GetMarksMaster=farray_fetch($ResMarksMaster)){
    extract($GetMarksMaster);
    if(!$ArrOfMarksEntry[$RgNo."_".$EsId]){
        $ArrOfMarksEntry[$RgNo."_".$EsId]=$GetMarksMaster;
    }
}

foreach($ArrOfExamForms as $ExamFormsEfId => $DataArray){

    unset($ArrOfObtCg);
    unset($ArrOfTotCg);
    unset($ArrObtEfCredits);
    unset($ArrOfPrevEfSGPI);

    //variable assignment
    foreach($DataArray as $DataIndex => $Data){
        $$DataIndex=$Data;
    }

    //admittes subject array
    $ArrOfAdmEsId=array_unique(array_filter(explode("|",$ArrOfAdmsnForms[$EfRgId])));

    //grade calculation for admission subject id. updation is done for only current marks entry
    foreach($ArrOfAdmEsId as $SingleAdmEsId){
        if($ArrOfMarksEntry[$EfRgId."_".$SingleAdmEsId]){
            $DataOfMarks=$ArrOfMarksEntry[$EfRgId."_".$SingleAdmEsId];

            //variable assignment
            foreach($DataOfMarks as $DataOfIndex => $MarksData){
                $$DataOfIndex=$MarksData;
            }

            //if marks entry is for current exam
            if($MarksExmSrNo==$ExmSrNo){
                foreach($ArrOfGradePointMaster as $GradePointDataCollection){
                    //variable assignment
                    foreach($GradePointDataCollection as $GradePointDataIndex => $GradePointData){
                        $$GradePointDataIndex=$GradePointData;
                    }

                    //grade subject and marks subject comparision
                    if($GrdEsId==$SingleAdmEsId){
                        //marks conversion to percentage
                        if($ObtMarks<0){
                            $ObtMarks=0;
                        }
                        $MarksPercent=round((100*($ObtMarks+$Grace))/$MaxMarks);
                        if($MarksPercent>=$GrdMarksFrom and $MarksPercent<=$GrdMarksTo and $GrdEsId==$SingleAdmEsId){
                            
                            //array of oibtained CG and subject credits for SGPI calculation
                            if($PassFailStat==1){
                                $ArrObtEfCredits[]=$ArrOfSubjectCredits[$SingleAdmEsId];
                            }
                            
                            $ArrOfObtCg[]=$ObtCG=$GradePoints*$ArrOfSubjectCredits[$SingleAdmEsId];
                            $ArrOfTotCg[]=$ArrOfSubjectCredits[$SingleAdmEsId];
                            
                            $UpdCtStuMarksMaster="update CtStuMarksMaster set GradePoints='$GradePoints', GradeName='$GradeName', GradeDesc='$GradeDesc', ObtCG='$ObtCG' where MarksId='$MarksId' limit 1";
                            $ResCtStuMarksMaster=fexecute($UpdCtStuMarksMaster);
                        }
                    }
                }
            }else{
                //array of obtained CG and subject credits for SGPI calculation, this are for the previous exam subjects
                $ArrOfObtCg[]=$MarksMasterObtCG;
                $ArrOfTotCg[]=$ArrOfSubjectCredits[$SingleAdmEsId];
                $ArrObtEfCredits[]=$ArrOfSubjectCredits[$SingleAdmEsId];
            }
        }
    }
    
    $EfObtCredits=array_sum($ArrObtEfCredits);
    $EfSGPI=number_format(array_sum($ArrOfObtCg)/array_sum($ArrOfTotCg),'2');
    $EfGP_CR=array_sum($ArrOfObtCg);
    $EfCredits=array_sum($ArrOfTotCg);
    foreach($CgpaGradePointMaster as $SingleElement)
    {
        if($SingleElement['MarksFrom']<=$EfSGPI and  $EfSGPI <=$SingleElement['MarksTo'])
        {
            $EfGrdPts=$SingleElement['GradeName'];
        }
    }

    //patch to calculate CGPA
    foreach($ArrOfCGPAEmId as $SingleIndex => $SingleCGPAEmId)
    {
        $SingleCGPAEmSrNo=$ArrOfCGPAEmSrNo[$SingleIndex];
        if($SingleCGPAEmSrNo<$EmSrNo)
        {
            $SqlPrevExamSGPA="select EfSGPI as PrevSGPI from ExamForms where EfEmId='$SingleCGPAEmId' and EfEmSrNo='$SingleCGPAEmSrNo' and EfRgId='$EfRgId' and ExmSrNo<='$ExmSrNo' order by EfId desc limit 1";
            $ResPrevExamSGPA=fexecute($SqlPrevExamSGPA);
            $GetPrevExamSGPA=farray_fetch($ResPrevExamSGPA);
            extract($GetPrevExamSGPA);
            $ArrOfPrevEfSGPI[]=$PrevSGPI;
        }
    }

    $ArrOfPrevEfSGPI[]=$EfSGPI;
    $EfCGPA=number_format(array_sum($ArrOfPrevEfSGPI)/sizeof($ArrOfPrevEfSGPI),'2');

    $UpdateExamForms="update ExamForms set EfCGPA='$EfCGPA',efsgpi='$EfSGPI', EfGrdPts='$EfGrdPts', EfGP_CR='$EfGP_CR', EfCredits='$EfCredits', EfObtCredits='$EfObtCredits' where EfId=$EfId limit 1";
    $ResultExamForms=fexecute($UpdateExamForms);
}
?>