<?php
$SnSrNo=GetSnSrNo($SnNo);
$ExmSrNo=GetExmSrNo($ExmId);
$GroupMasters=$ArrGroupMasters;
$ArrayOfSubIntExtId=SubjectIntExtId($EmId,'E');

$SqlExams="select EfClassVar, EfClassVal, EmMinCr, EmSrNo, CfTotLvl, EmSpFlag, EmPassPC, EmRejImpr, EmConv, EmConfig from Exams where EmId='$EmId' and EntryStat='1' limit 1";
$ResExams=fexecute($SqlExams);
while($GetExams=farray_fetch($ResExams))
{
    extract($GetExams);
    $ArrOfEfClassVar=explode("|",$EfClassVar);
    $ArrOfEfClassVal=explode("|",$EfClassVal);
    $ArrOfCfTotLevel=explode(",",$CfTotLvl);
    $TotalCredits=$EmMinCr;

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
    //print_r($GetExamsMaster);
    $ArrOfCGPAEmId[]=$CGPAEmId;
    $ArrOfCGPAEmSrNo[]=$CGPAEmSrNo;
}

//To get course type ---> Credit Based or Mark Based
$SqlCourses="select CfCoId, CoMarkList, CoCalEC from Courses where CfCoId In (select CfCoId from Exams where EmId='$EmId') limit 1";
$ResCourses=fexecute($SqlCourses);
$GetCourses=farray_fetch($ResCourses);
$CoCalEC=$GetCourses['CoCalEC'];
$IsCreditBased=$GetCourses['CoMarkList'];
$CfCoId=$GetCourses['CfCoId'];

//code to get ATKT value for next exam serial no
$NextEmSrNo=$EmSrNo+1;
$SqlNextExam="select EmId as NextEmId from Exams where EmSrNo=$NextEmSrNo and CfCoId='$CfCoId' and EntryStat='1' limit 1";
$ResNextExam=fexecute($SqlNextExam);
$GetNextExam=farray_fetch($ResNextExam);
extract($GetNextExam);

$SqlCombinedAtkt="select CondEmId, CondEmSrNo, CondCriteria, CondValue from CtExmElgMaster where EmId='$NextEmId' and EmSrNo='$NextEmSrNo' and ExmSrNo<='$ExmSrNo' and WrkFlwId='2' and EntryStat='1' limit 1";
$ResCombinedAtkt=fexecute($SqlCombinedAtkt);
while($GetCombinedAtkt=farray_fetch($ResCombinedAtkt))
{
    extract($GetCombinedAtkt);
}

$ArrAtKtCondEmSrNo=array_filter(array_unique(explode("|",$CondEmSrNo)));
$ArrAtKtCondEmId=array_filter(array_unique(explode("|",$CondEmId)));
$AtKtOperator=get_val("select CdCode from codes where CdId='$CondCriteria' and CdType='OPRTR' limit 1","CdCode");
//End of ATKT code

//flag to set whether inter subject pass fail dependency is available in the exam or not
$SubjectDependentPassFail="NotApplicable";
$SqlExamSub="select EsId, EsMaxMarks, EsPassMarks, EsDistMarks, EsParent, EsPSubId, EsType, EsThPr, EsCredit, CfEndOfSub, EsMustPassEsId, EsExclTot, CfExmLvl, CfDontCount from ExamSub where EsEmId='$EmId' and EntryStat='1'";
$ResExamSub=fexecute($SqlExamSub);
while($GetExamSub=farray_fetch($ResExamSub))
{
    extract($GetExamSub);
    $ChildEsId=GetChildEsId($EsId);
    $ArrSubMaster[]="*".$EsType."*".$EsThPr."*".$EsId."*".$ChildEsId."*".$EsMaxMarks."*".$EsPassMarks."*".$EsDistMarks."*".$EsParent."*".$EsPSubId."*".$EsCredit;
    $ArrOfAutoEsId[]=$EsId;
    $ArrOfChildEsId[]=$ChildEsId;
    $ArrOfAutoEsIdChildEsId[$EsId]=$ChildEsId;
    $ArrOfChildEsType[]=$EsType;
    $ArrOfChildEsThPr[]=$EsThPr;
    $ArrOfDistMarks[]=$EsDistMarks;
    $ArrOfEsCredits[]=$EsCredit;
    $ArrOfEsPSubId[]=$EsPSubId;
    $ArrOfEsMustPassEsId[]=$EsMustPassEsId;
    $ArrOfEsEsExclTot[$ChildEsId]=$EsExclTot;
    $ArrOfAutoEsIdEsCredit[$EsId]=$EsCredit;
    if($EsType=='S'){
        $ArrOfAutoEsIdClgUniv[$EsId]=$CfExmLvl;
    }

    //flag is set applicable if inter subject dependency available for this exam --> ResProNewMustPassFail.php
    if($EsMustPassEsId!='' and $SubjectDependentPassFail=='NotApplicable')
    {
        $SubjectDependentPassFail='Applicable';
    }

    if($CfEndOfSub=='Y')
    {
        $ArrToChkAllMarksChildEsId[]=$ChildEsId;
        $ArrToChkAllMarksEsId[]=$EsPSubId;
    }

    if($CfDontCount=='Y'){
        $ArrOfSubDontCountInGrandTotal[]=$EsId;
    }
}

//thf patch
if($ApplyThfId!='' and THF_MODE=='True'){
    //code to check whether candidate is appeared subjects for which THF is given
    foreach($ArrOfThfStructure as $SingleRspThf){
        $ThfRspEsId=$SingleRspThf['EsId'];
        $ThfRspMark=$SingleRspThf['ThfMarks'];
        if(!in_array($ThfRspEsId,$ArrOfEfAprEsId) and $ThfRspMark>0){
            $CandidateNotElgForThf=true;
        }
    }
    //end code
    $ArrOfApplyThfStructure=json_decode($ApplyThfStructure);
    foreach($ArrOfApplyThfStructure as $SingleThfStructure){
        $ThfEsId=$SingleThfStructure->EsId;
        $ThfMarks=$SingleThfStructure->ThfMarks;
        if($ThfMarks>0){
            $ArrOfThfForRsp[$ThfEsId]=$ThfMarks;
            $ArrOfRspThfEsId[]=$ThfEsId;
        }
    }

    $SqlSubjectMaster="select EsId as SEsId from ExamSub where EsId IN ( '" . implode($ArrOfRspThfEsId, "', '") . "' ) and EntryStat=1 and EsType='S' and EsEmId=$EmId";
    $ResSubjectMaster=fexecute($SqlSubjectMaster);
    while($GetSubjectMaster=farray_fetch($ResSubjectMaster)){
        extract($GetSubjectMaster);

        $SqlPartMaster="select EsId as EEsId from ExamSub where EsParent=$SEsId and EntryStat=1 and EsType='E' and EsThPr='EX' limit 1";
        $ResPartMaster=fexecute($SqlPartMaster);
        while($GetPartMaster=farray_fetch($ResPartMaster)){
            extract($GetPartMaster);

            $SqlHeadMaster="select EsId as HEsId, EsPassMarks as HEsPassMarks, EsMaxMarks as HEsMaxMarks from ExamSub where EsParent=$EEsId and EntryStat=1 and EsType='H' and EsThPr='TH' limit 1";
            $ResHeadMaster=fexecute($SqlHeadMaster);
            while($GetHeadMaster=farray_fetch($ResHeadMaster)){
                extract($GetHeadMaster);
                $ChildEsId=GetChildEsId($HEsId);
                $HEsPassPercent=(100*$HEsPassMarks)/$HEsMaxMarks;
                $ArrOfRspThfData[]=array('MainEsId'=>$SEsId,'ApplyThfEsId'=>$HEsId,'EsPassMarks'=>$HEsPassMarks,'EsMaxMarks'=>$HEsMaxMarks,'EsPassPercent'=>$HEsPassPercent,'ChildEsId'=>$ChildEsId,'EsType'=>'H','EsThPr'=>'TH');

                $SqlPaperMaster="select EsId as PEsId, EsPassMarks as PEsPassMarks, EsMaxMarks as PEsMaxMarks, EsThPr as PEsThPr from ExamSub where EsParent=$HEsId and EntryStat=1 and EsType='P'";
                $ResPaperMaster=fexecute($SqlPaperMaster);
                while($GetPaperMaster=farray_fetch($ResPaperMaster)){
                    extract($GetPaperMaster);
                    $ChildEsId=GetChildEsId($PEsId);
                    $PEsPassPercent=(100*$PEsPassMarks)/$PEsMaxMarks;
                    $ArrOfRspThfData[]=array('MainEsId'=>$SEsId,'ApplyThfEsId'=>$PEsId,'EsPassMarks'=>$PEsPassMarks,'EsMaxMarks'=>$PEsMaxMarks,'EsPassPercent'=>$PEsPassPercent,'ChildEsId'=>$ChildEsId,'EsType'=>'P','EsThPr'=>$PEsThPr);
                }
            }
        }
    }
}

$GroupPresent="False";
$RecentExmId=get_val("select ExmId from CtGroupMaster where ExmSrNo<='$ExmSrNo' and EmId='$EmId' and EntryStat='1' order by Id desc limit 1","ExmId");
$SqlExamSubGrp="select Id as GrpId, GrpCode, EsId, EsMinMarks, EsMaxMarks, EsCredit, GrpLvl from CtGroupMaster where ExmId='$RecentExmId' and EmId='$EmId' and GrpLvl='S' and EntryStat='1'";
$ResExamSubGrp=fexecute($SqlExamSubGrp);
while($GetExamSubGrp=farray_fetch($ResExamSubGrp))
{
    $GroupPresent="True";
    extract($GetExamSubGrp);
    unset($ArrOfHeadChildEsId);
    $SqlHeadMaster="select HeadId from CtGroupDetails where GroupId='$GrpId' and EntryStat='1'";
    $ResHeadMaster=fexecute($SqlHeadMaster);
    while($GetHeadMaster=farray_fetch($ResHeadMaster))
    {
        extract($GetHeadMaster);
        $ArrOfHeadChildEsId[]=GetChildEsId($HeadId);
    }
    $GrpChildEsId=implode("&",$ArrOfHeadChildEsId);
    $ArrOfChildEsType[]="GRP-".$GrpLvl;
    $ArrOfAutoEsId[]="GRP-".$GrpId;
    $ArrOfChildEsId[]=$GrpChildEsId;
    $ArrOfEsCredits[]=$EsCredit;
    $ArrOfEsPSubId[]=$EsId;
    $ArrOfGrpIdToGetGroupMarks[]=$GrpId;
    $ArrSubMaster[]="*GRP-".$GrpLvl."*GRP-".$GrpId."*".$GrpId."*".$GrpChildEsId."*".$EsMaxMarks."*".$EsMinMarks."*EsDistMarks*EsParent*".$EsId."*".$EsCredit;
}
?>