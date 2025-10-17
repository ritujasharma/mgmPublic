<?php
$SnNo=$sel_session;
$ElgId=GetInsStudCndElgParent($WrkFlwId, $SnNo, $ExmId, $EmId, "I");

$PrevEmSrNo=$CurrentEmSrNo-1;
if($PrevEmSrNo!=0)
{
    $SqlPrevExamMaster="select EmId as PrevEmId from Exams where CfCoId='$sel_course' and CfBrId='$sel_branch' and EmSrNo=$PrevEmSrNo and EntryStat='1' limit 1";
    $ResPrevExamMaster=fexecute($SqlPrevExamMaster);
    $GetPrevExamMaster=farray_fetch($ResPrevExamMaster);
    extract($GetPrevExamMaster);
}

//this code is written to bring all the EmId's which are belonging to particular course. This is required for hallticket approval condition. Beacuse CourseId is not saved in ExamForms table. As per new optimized code we are doing all the eligiblitiy on EmSrNo to absor the branch change candidates.
$SqlEmId="select EmId from Exams where CfCoId='$sel_course' and EmSrNo<=$CurrentEmSrNo and EntryStat='1'";
$ResEmId=fexecute($SqlEmId);
while($GetEmId=farray_fetch($ResEmId))
{
    extract($GetEmId);
    $ArrOfParallelEmId[]=$EmId;
}

//this code is written to fetch subject details required during eligibility process
$SqlSubjectMaster="select EsId, EsMustPassEsId from ExamSub where EsEmId=$EmId and EsType='S' and EsId=EsPSubId and EntryStat=1";
$ResSubjectMaster=fexecute($SqlSubjectMaster);
while($GetSubjectMaster=farray_fetch($ResSubjectMaster))
{
    extract($GetSubjectMaster);
    $ArrOfMustPassEsId[$EsId]=$EsMustPassEsId;
}

$EndLimit='500';
if($GetDataCount==-11)
{
    $ElgRoundId=0;
    $StartLimit=0;
    $ThisIsLastIteration='False';
    $ElgRoundId++;
}
else
{
    $StartLimit=$ElgRoundId*$EndLimit;
    $ThisIsLastIteration='False';
    $DataPending=$GetDataCount-$StartLimit;
    if($DataPending<$EndLimit)
    {
        $EndLimit=$DataPending;
        $ThisIsLastIteration='True';
    }
    $ElgRoundId++;
}

if($WrkFlwId==2)
{
    if($sel_college!=''){ $CondCgId=" and CgId=$sel_college"; }
    if($StudRgNo!=''){ $CondRgNo=" and RgNo='$StudRgNo'"; }
    $LimitCond=" limit $StartLimit, $EndLimit";
}
elseif($WrkFlwId==3)
{
    if($sel_college!=''){ $CondCgId=" and CgId=$sel_college"; }
    if($StudRgNo!=''){ $CondRgNo=" and RgNo='$StudRgNo'"; }
    $LimitCond=" limit $StartLimit, $EndLimit";
}
elseif($WrkFlwId==5)
{
    if($sel_college!=''){ $CondCgId=" and CgId=$sel_college"; }
    if($StudRgNo!=''){ $CondRgNo=" and EfRgId='$StudRgNo'"; }
    $LimitCond=" limit $StartLimit, $EndLimit";
}

if(COLLEGE_MASTER_MODE=='HELATH_SCIENCE')
{
    $ConditionFac=" and CfFcId=$sel_faculty";
}
elseif(COLLEGE_MASTER_MODE=='TECHNICAL')
{
    $ConditionFac=" and CfFcId like '%|$sel_faculty|%'";
}

if($sel_college!='')
{
    $ConditionClg=" and CgId=$sel_college";
}

$SqlCollegeMaster="select CgId from Colleges where EntryStat=1 $ConditionFac $ConditionClg order by CgId";
$ResCollegeMaster=fexecute($SqlCollegeMaster);
while($GetCollegeMaster=farray_fetch($ResCollegeMaster))
{
    extract($GetCollegeMaster);
    $ArrOfExmSessionClg[]=$CgId;
}

if($sel_college!='')
{
    $WrkFlwCondCgId=" and CgId=$sel_college";
}

// $SqlAlreadyElgRgNo="select distinct(RgNo) from CtStuWrkFlwElgMaster where WrkFlwId='$WrkFlwId' and ExmId='$ExmId' and EmId='$EmId' and ElgStat='1' $WrkFlwCondCgId";
// $ResAlreadyElgRgNo=fexecute($SqlAlreadyElgRgNo);
// while($GetAlreadyElgRgNo=farray_fetch($ResAlreadyElgRgNo))
// {
//     $ByPassRgNo[]=$GetAlreadyElgRgNo['RgNo'];
// }

//code to fetch student data for various workflow
require_once("RunEligibilityDataFetch.php");

$RecentExmId=get_val("select ExmId from CtExmElgMaster where ExmSrNo<=$ExmSrNo and WrkFlwId=$WrkFlwId and EmId=$EmId and EntryStat='1' order by Id desc limit 1","ExmId");

$SqlFetchElgCond="select CondEmId, CondEmSrNo, CondId, CondCriteria, CondValue from CtExmElgMaster where ExmId=$RecentExmId and WrkFlwId=$WrkFlwId and EmId=$EmId and EntryStat='1'";
$ResFetchElgCond=fexecute($SqlFetchElgCond);
while($GetFetchElgCond=farray_fetch($ResFetchElgCond))
{
    extract($GetFetchElgCond);
    $ArrOfElgCond[]=array('CondEmId'=>$CondEmId, 'CondEmSrNo'=>$CondEmSrNo, 'CondId'=>$CondId, 'CondCriteria'=>$CondCriteria, 'CondValue'=>$CondValue);
    $ArrOfCondIds[]=$CondId;
}

if(in_array('2',$ArrOfCondIds) or in_array('4',$ArrOfCondIds))
{
    $SqlIaAttendCritMaster="select EsId, CritLevel, AssesCrit, AssesVal from CtAttendMaster where ExmId='$ExmId' and EmId='$EmId'";
    $ResIaAttendCritMaster=fexecute($SqlIaAttendCritMaster);
    while($GetIaAttendCritMaster=farray_fetch($ResIaAttendCritMaster))
    {
        extract($GetIaAttendCritMaster);
        $ArrOfCriteria[]=array('EsId'=>$EsId,'CritLevel'=>$CritLevel,'AssesCrit'=>$AssesCrit,'AssesVal'=>$AssesVal);
        $ArrOfAttendnaceCrit=['SUB','TH','PR'];
        $ArrOfIACrit=['IA','IA-TH','IA-PR'];
        if(in_array($AssesCrit,$ArrOfAttendnaceCrit))
        {
            $ArrOfApplicableAttendnaceCritEsId[]=$EsId;
            $ArrOfApplicableAttendnaceCrit[]=$EsId."_".$AssesCrit;
            $ArrOfAttendCritCombination[$EsId."_".$AssesCrit]=$AssesVal;
        }
        elseif(in_array($AssesCrit,$ArrOfIACrit))
        {
            $ArrOfIACritCombination[$EsId."_".$AssesCrit]=$AssesVal;
            if($AssesVal>0)
            {
                $ArrOfApplicableIACritEsId[]=$EsId;
                $ArrOfApplicableIACrit[]=$EsId."_".$AssesCrit;
                if($AssesCrit=='IA')
                {
                    $ArrOfPartId=GetPartId($CondEmId,$EsId,'IN',$Format);
                    $IdOfInternal=$ArrOfPartId[0]['PartId'];
                    $ArrOfIACritChildEsId[$EsId."_".$AssesCrit]=GetChildEsId($IdOfInternal);
                }
                elseif($AssesCrit=='IA-TH')
                {
                    $ArrOfPartId=GetPartId($CondEmId,$EsId,'IN',$Format);
                    $IdOfInternal=$ArrOfPartId[0]['PartId'];
                    $IdIATH=get_val("select EsId from ExamSub where EsParent=$IdOfInternal and EsPSubId=$EsId and EsEmId=$CondEmId and EsThPr='TH' and EntryStat=1 limit 1","EsId");
                    $ArrOfIACritChildEsId[$EsId."_".$AssesCrit]=GetChildEsId($IdIATH);
                }
                elseif($AssesCrit=='IA-PR')
                {
                    $ArrOfPartId=GetPartId($CondEmId,$EsId,'IN',$Format);
                    $IdOfInternal=$ArrOfPartId[0]['PartId'];
                    $IdIAPR=get_val("select EsId from ExamSub where EsParent=$IdOfInternal and EsPSubId=$EsId and EsEmId=$CondEmId and EsThPr='PR' and EntryStat=1 limit 1","EsId");
                    $ArrOfIACritChildEsId[$EsId."_".$AssesCrit]=GetChildEsId($IdIAPR);
                }
            }
        }
    }
}

//executes eligibility when no conidtions assigned.
if(sizeof($ArrOfElgCond)==0)
{
    require_once("RunEligibilityForNoCondition.php");
}
elseif(sizeof($ArrOfElgCond)!=0)
{
    require_once("RunEligibilityConditions.php");
}

if($ThisIsLastIteration=='False')
{
    ?><script>
        ajax_combo3("ExaminationSessionSave.php","#ExamSession","#ShowList","",".body_overlay","ShowList");
        $(".body_overlay").show();
        setTimeout(function(){ $("#GetDataCount").val("<?php echo $GetDataCount; ?>"); }, 2000);
        setTimeout(function(){ $("#ElgRoundId").val("<?php echo $ElgRoundId; ?>"); }, 2000);
        setTimeout(function(){ $("#ChkEmId_<? echo $EmId; ?>").prop("checked", true); }, 2000);
        setTimeout(function(){ $("#BtnSave").trigger("click"); }, 3000);
    </script><?php
    exit();
}
?>