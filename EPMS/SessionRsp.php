<?
function ResultProcessingTest($SnNo,$ExmId,$CourseId,$EmId,$CgId,$ArrRgNo,$WrkFlwId,$OrdinanceMaster,$ArrGradePointMaster,$CgpaGradePointMaster,$ArrGroupMasters,$ModeOfRsp,$ApplyThfId)
{
    
}

$ArrGroupMasters=GroupDetails($SnNo,$ExmId,$ExmSrNo,$EmId);
$ArrGradePointMaster=GradePointMaster($sel_faculty,$sel_course,$sel_branch,$EmId);
$CgpaGradePointMaster=CgpaGradePointMaster($sel_faculty,$sel_course,$sel_branch,$EmId);
$OrdinanceMaster=OrdinanceMaster($ExmId,$ExmSrNo,$sel_faculty,$sel_course,$sel_branch,$EmId);

if(!$ModeOfRsp){
    $ModeOfRsp=1;
}

ResultProcessingTest($sel_session,$ExmId,$sel_course,$EmId,$sel_college,$ArrRgNo,$WrkFlwId,$OrdinanceMaster,$ArrGradePointMaster,$CgpaGradePointMaster,$ArrGroupMasters,$ModeOfRsp,$ApplyThfId);