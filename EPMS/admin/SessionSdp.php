<?
function ApplyScaleDown($SnNo, $SnSrNo, $ExmId, $ExmSrNo, $EmId, $CgId, $RgNo, $ArrOfScaleDownProcess, $StandardDeviation)
{
    foreach($ArrOfScaleDownProcess as $SingleScaleDown)
    {
        $ArrOfSingleScaleDown=explode("*",$SingleScaleDown);
        $ArrOfSdpEsId[]=$ArrOfSingleScaleDown[0];
        $ArrOfSdpEndOfSeq[]=$ArrOfSingleScaleDown[1];
        $ArrOfSdpEsIdIn[]=$ArrOfSingleScaleDown[2];
        $ArrOfSdpEsIdExTh[]=$ArrOfSingleScaleDown[3];
    }

    if($CgId!='')
    {
        $QueryCond=" and CgId='$CgId'";
    }
    
    if($RgNo!='')
    {
        $QueryCond=$QueryCond." and EfRgId='$RgNo'";
    }

    $SqlExamForms="select EfId, AfId, EfRgId, EfAprEsId, EfCgId, EfSdpSub from ExamForms where ExmId='$ExmId' and EfEmId='$EmId' and EfRollNo!='' and EfSdpFlag='0' and ResProStat='0' $QueryCond limit 10"; // and ResProStat='0' and EfSdpFlag='0'
    $ResExamForms=fexecute($SqlExamForms);
    while($GetExamForms=farray_fetch($ResExamForms))
    {
        extract($GetExamForms);
        $ArrOfAprEsId=array_filter(array_unique(explode("|",$EfAprEsId)));
        unset($ArrOfScaleDownEsId);
        unset($PipeScaleDownEsId);
        $ArrOfScaleDownEsId=array_unique(array_filter(explode("|",$EfSdpSub)));
        foreach($ArrOfAprEsId as $SingleAprEsId)
        {
            if(in_array($SingleAprEsId,$ArrOfSdpEsId))
            {
                $IndexOfEsIdSdp=array_search($SingleAprEsId,$ArrOfSdpEsId);
                $ChildEsIdOfIn=$ArrOfSdpEsIdIn[$IndexOfEsIdSdp];
                $ChildEsIdOfExTh=$ArrOfSdpEsIdExTh[$IndexOfEsIdSdp];
                $ChildEndOfSeq=$ArrOfSdpEndOfSeq[$IndexOfEsIdSdp];

                //fetching of internal marks
                $SqlInMarks="select MarksId, ObtMarks, MaxMarks, PassMarks from CtStuMarksMaster where RgNo='$EfRgId' and ExmId='$ExmId' and EmId='$EmId' and EsId='$SingleAprEsId' and ChildEsId='$ChildEsIdOfIn' and EntryFlag='E' order by MarksId desc limit 1";
                $ResInMarks=fexecute($SqlInMarks);
                $GetInMarks=farray_fetch($ResInMarks);
                $InMarksId=$GetInMarks['MarksId'];
                $InObtMarks=$GetInMarks['ObtMarks'];
                $InTotMarks=$GetInMarks['MaxMarks'];
                $InPassMarks=$GetInMarks['PassMarks'];
                $PercentOfIn=(100*$InObtMarks)/$InTotMarks;

                //fetching of external theory marks
                $SqlExThMarks="select MarksId, ObtMarks, MaxMarks, PassMarks from CtStuMarksMaster where RgNo='$EfRgId' and ExmId='$ExmId' and EmId='$EmId' and EsId='$SingleAprEsId' and ChildEsId='$ChildEsIdOfExTh' and EntryFlag='E' order by MarksId desc limit 1";
                $ResExThMarks=fexecute($SqlExThMarks);
                $GetExThMarks=farray_fetch($ResExThMarks);
                $ExThMarksId=$GetExThMarks['MarksId'];
                $ExThObtMarks=$GetExThMarks['ObtMarks'];
                $ExThTotMarks=$GetExThMarks['MaxMarks'];
                $ExThPassMarks=$GetExThMarks['PassMarks'];
                $PercentOfExTh=(100*$ExThObtMarks)/$ExThTotMarks;

                $Deviation='0';
                if($InMarksId!='' and $ExThMarksId!='' and $InObtMarks>=0 and $ExThTotMarks>=0)
                {
                    $Deviation=$PercentOfIn-$PercentOfExTh;
                    if($Deviation>=$StandardDeviation)
                    {
                        //scale down the marks of internal
                        $ArrOfScaleDownEsId[]=$SingleAprEsId;
                        $PercentageOfInMarksAfterSdp=$PercentOfExTh+$StandardDeviation;
                        $MarksAfterSdp=round(($InTotMarks*$PercentageOfInMarksAfterSdp)/100);

                        $PassFailStat='0';
                        if($MarksAfterSdp>=$InPassMarks)
                        {
                            $PassFailStat='1';
                        }

                        $ResInsCtStuMarkEntry=InsertMarks($SnNo, $SnSrNo, $ExmId, $ExmSrNo, $EmId, $SingleAprEsId, $ChildEsIdOfIn, $ChildSeq, $EfCgId, $EfRgId, $AfId, $EfId, $MarksAfterSdp, $InPassMarks, $InTotMarks, $Grace, $PassFailStat, $login_id, $CurrentTime, $ThfMarks, $IsReval, 'Y', $InObtMarks);
                        $GroupMasters=GroupDetails($SnNo,$ExmId,$ExmSrNo,$EmId);
                        $ArrayOfSubIntExtId=SubjectIntExtId($EmId,'E');
                        MarksCalculation($SnNo,$SnSrNo,$ExmId,$ExmSrNo,$EmId,$SingleAprEsId,$ChildEndOfSeq,$MarksAfterSdp,$EfRgId,$AfId,$EfId,$EfCgId,$CurrentTime,'',$GroupMasters,'I',$ArrayOfSubIntExtId);
                    }
                }
            }
        }

        $ArrOfScaleDownEsId=array_filter(array_unique($ArrOfScaleDownEsId));
        if(sizeof($ArrOfScaleDownEsId)>0)
        {
            $PipeScaleDownEsId="|".implode("|",$ArrOfScaleDownEsId)."|";
        }

        //update status in exam forms table
        $SqlUpdExmForms="update ExamForms set EfSdpFlag='1', EfSdpSub='$PipeScaleDownEsId', ResProStat='0', EfResult='', EfObtMarks='', EfPC='', EfRuleRem='', EfSGPI='', EfCGPA='', EfGraceMarks='' where EfId='$EfId' limit 1";
        $ResUpdExmForms=fexecute($SqlUpdExmForms);
    }

    $TotExmForm=get_val("select count(EfId) as TotExamForms from ExamForms where SnNo='$SnNo' and ExmId='$ExmId' and EfEmId='$EmId' $Condition $CondCgId $CondStudents","TotExamForms");
    $TotSdpComp=get_val("select count(EfId) as TotExamForms from ExamForms where SnNo='$SnNo' and ExmId='$ExmId' and EfEmId='$EmId' and EfSdpFlag='1' $Condition $CondCgId $CondStudents","TotExamForms");
    if($TotExmForm!=$TotSdpComp)
    {
        ?><script>
            ajax_combo3("ExaminationSessionSave.php","#ExamSession","#ShowList","",".body_overlay","ShowList");
            $(".body_overlay").show();
            var DeclareDt='<? echo $DeclareDt;?>';
            setTimeout(function(){ $("#ChkEmId_<? echo $EmId; ?>").prop("checked", true); }, 2000);
            setTimeout(function(){ $("#BtnSave").trigger("click"); }, 2000);
        </script><?
		exit();
    }
}

$SqlExamSub="select EsId from ExamSub where EsEmId='$EmId' and EsType='S' and EntryStat='1'";
$ResExamSub=fexecute($SqlExamSub);
while($GetExamSub=farray_fetch($ResExamSub))
{
    extract($GetExamSub);

    //query to fetch internal assessment part id
    $GetInEsId=get_val("select EsId from ExamSub where EsParent='$EsId' and EsType='E' and EsThPr='IN' and EntryStat='1' limit 1","EsId");
    $ChildEsIdOfIn=GetChildEsId($GetInEsId);

    //query to fetch external theory head id
    $GetExEsId=get_val("select EsId from ExamSub where EsParent='$EsId' and EsType='E' and EsThPr='EX' and EntryStat='1' limit 1","EsId");
    $GetExThEsId=get_val("select EsId from ExamSub where EsParent='$GetExEsId' and EsType='H' and EsThPr='Th' and EntryStat='1' limit 1","EsId");
    $ChildEsIdOfExTh=GetChildEsId($GetExThEsId);
    $ArrOfScaleDownProcess[]=$SetOfSdpEsId=$EsId."*".$GetInEsId."*".$ChildEsIdOfIn."*".$ChildEsIdOfExTh;
}
$StandardDeviation=get_val("select IsScaleDown from Courses where CfCoId='$sel_course' limit 1","IsScaleDown");
$SnSrNo=GetSnSrNo($sel_session);
$ExmSrNo=GetExmSrNo($ExmId);
ApplyScaleDown($sel_session, $SnSrNo, $ExmId, $ExmSrNo, $EmId, $sel_college, $RgNo, $ArrOfScaleDownProcess, $StandardDeviation);

?>