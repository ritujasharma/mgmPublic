<?php
if($WrkFlwId==2)
{
    if($CurrentLatEntry=='Y' or $CurrentEmSrNo==1)
    {
        $CounterIcr=1;
        $SqlStudentData="select FormNo, RgNo, Cate, CgCode, CgId from icrregnforms where CfAdmForm!=1 and EmId=$EmId and RgNo!='' and CfApprovStat='H' and CfSnSrNo<=$SnSrNo and RgNo NOT IN ( '" . implode($ByPassRgNo, "', '") . "' ) and RgNo!='' $CondCgId $CondRgNo order by CgId";
        $ResStudentData=fexecute($SqlStudentData);
        while($GetStudentData=farray_fetch($ResStudentData))
        {
            extract($GetStudentData);
            if($CounterIcr==1)
            {
                $SqlInsert="INSERT IGNORE INTO `CtStuWrkFlwElgMaster`(`ElgId`, `WrkFlwId`, `SnNo`, `ExmId`, `EmId`, `CgId`, `AfId`, `EfId`, `RgNo`, `StudCate`, `ElgStat`, `Extra1`, `FormStat`) VALUES ('','$WrkFlwId','$SnNo','$ExmId','$EmId','$CgId','$AfId','$EfId','$RgNo','R','1','','0')";
            }
            elseif($CounterIcr>1)
            {
                $SqlInsert=$SqlInsert.", ('','$WrkFlwId','$SnNo','$ExmId','$EmId','$CgId','$AfId','$EfId','$RgNo','R','1','','0')";
            }
            $CounterIcr++;
        }

        $ResInsert=fexecute($SqlInsert);
    }

    //for ATKT students
    $CounterIcr1=1;
    $SqlAdmFormData="select FormNo, AfId, CgId, CfCoId, RgNo, AdmEsId, ExmEsId from CtAdmsnForm where ExmSrNo<='$ExmSrNo' and PassFailStat=0 and EmId='$EmId' and RgNo NOT IN ( '" . implode($ByPassRgNo, "', '") . "' ) $CondCgId $CondRgNo order by CgId";
    $ResAdmFormData=fexecute($SqlAdmFormData);
    while($GetAdmFormData=farray_fetch($ResAdmFormData))
    {
        extract($GetAdmFormData);
        if($CounterIcr1==1)
        {
            $SqlInsert1="INSERT IGNORE INTO `CtStuWrkFlwElgMaster`(`ElgId`, `WrkFlwId`, `SnNo`, `ExmId`, `EmId`, `CgId`, `AfId`, `EfId`, `RgNo`, `StudCate`, `ElgStat`, `Extra1`, `FormStat`) VALUES ('','$WrkFlwId','$SnNo','$ExmId','$EmId','$CgId','$AfId','$EfId','$RgNo','X','1','$ExmEsId','1')";
        }
        elseif($CounterIcr1>1)
        {
            $SqlInsert1=$SqlInsert1.", ('','$WrkFlwId','$SnNo','$ExmId','$EmId','$CgId','$AfId','$EfId','$RgNo','X','1','$ExmEsId','1')";
        }
        $CounterIcr1++;
    }
    $ResInsert1=fexecute($SqlInsert1);

    //for MGM students
    $CounterIcr2=1;
    $SqlFetch="select a.CgId, a.BatchNo, a.FormNo, a.RgNo, a.CfCoId, a.Branch, b.AdmCate, a.IcrEntryType, b.AdmEsId from icrregnforms as a inner join IcrAdmForms as b on a.RgNo=b.RgNo where a.CfApprovStat='H' and a.RgNo!='' and b.EmId='$EmId' and a.CfSnSrNo='$SnSrNo' and a.RgNo=b.RgNo and a.RgNo NOT IN ( '" . implode($ByPassRgNo, "', '") . "' ) $Condition $CondCgId";
    $ResFetch=fexecute($SqlFetch);
    while($DataFetch=farray_fetch($ResFetch))
    {
        extract($DataFetch);
        if($CounterIcr2==1)
        {
            $SqlInsert2="INSERT IGNORE INTO `CtStuWrkFlwElgMaster`(`ElgId`, `WrkFlwId`, `SnNo`, `ExmId`, `EmId`, `CgId`, `AfId`, `EfId`, `RgNo`, `StudCate`, `ElgStat`, `Extra1`, `FormStat`) VALUES ('','$WrkFlwId','$SnNo','$ExmId','$EmId','$CgId','$AfId','$EfId','$RgNo','R','1','','1')";
        }
        elseif($CounterIcr2>1)
        {
            $SqlInsert2=$SqlInsert2.", ('','$WrkFlwId','$SnNo','$ExmId','$EmId','$CgId','$AfId','$EfId','$RgNo','R','1','','1')";
        }
        $CounterIcr2++;
    }
    $ResInsert2=fexecute($SqlInsert2);
    
    if($CurrentEmSrNo>1)
    {
        if($GetDataCount==-11)
        {
            $GetDataCount=get_val("select count(AfId) as GetDataCount from CtAdmsnForm where ExmSrNo<'$ExmSrNo' and PassFailStat IN ('0','1') and ((EmId='$PrevEmId' and NewEmId='-11') or (EmId!='$PrevEmId' and NewEmId='$PrevEmId')) and NextAdmForm=0 $CondCgId $CondRgNo order by CgId","GetDataCount");
        }

        $SqlAdmFormData="select FormNo, AfId, CgId, CfCoId, RgNo, AdmEsId, ExmEsId from CtAdmsnForm where ExmSrNo<'$ExmSrNo' and PassFailStat IN ('0','1') and ((EmId='$PrevEmId' and NewEmId='-11') or (EmId!='$PrevEmId' and NewEmId='$PrevEmId'))  and NextAdmForm=0 and RgNo NOT IN ( '" . implode($ByPassRgNo, "', '") . "' ) $CondCgId $CondRgNo order by CgId $LimitCond";
        $ResAdmFormData=fexecute($SqlAdmFormData);
        while($GetAdmFormData=farray_fetch($ResAdmFormData))
        {
            extract($GetAdmFormData);
            $ArrOfStudentData[]=array ('PatchType'=>'All', 'SnNo'=>$SnNo, 'ExmId'=>$ExmId, 'SnSrNo'=>$SnSrNo, 'ExmSrNo'=>$ExmSrNo, 'PRNo'=>$RgNo, 'FormNo'=>$FormNo, 'AfId'=>$AfId,  'CollegeId'=>$CgId, 'AdmEsId'=>$AdmEsId, 'ExmEsId'=>$ExmEsId, 'FormStat'=>1);
            $ArrOfStudentRgNo[]=$RgNo;
        }
    }
}
elseif($WrkFlwId==3)
{
    $SqlStuWrkFlwElgMaster="select RgNo, Extra1 from CtStuWrkFlwElgMaster where ElgStat=1 and ExmId=$ExmId and EmId=$EmId and WrkFlwId=2 and FormStat=1 and RgNo NOT IN ( '" . implode($ByPassRgNo, "', '") . "' ) and ElgStat=1 $CondCgId order by CgId";
    $ResStuWrkFlwElgNaster=fexecute($SqlStuWrkFlwElgMaster);
    while($GetStuWrkFlwElgNaster=farray_fetch($ResStuWrkFlwElgNaster))
    {
        extract($GetStuWrkFlwElgNaster);
        $ArrOfExtra1[$RgNo]=$Extra1;
        $ArrOfIncludeRgNo[]=$RgNo;
    }

    if($GetDataCount==-11)
    {
        $GetDataCount=get_val("select count(AfId) as GetDataCount from CtAdmsnForm where ExmSrNo<='$ExmSrNo' and EmId='$EmId' and RgNo IN ( '" . implode($ArrOfIncludeRgNo, "', '") . "' ) $CondCgId $CondRgNo order by CgId","GetDataCount");
    }

    $SqlAdmFormData="select FormNo, AfId, CgId, CfCoId, RgNo, AdmEsId from CtAdmsnForm where ExmSrNo<='$ExmSrNo' and EmId='$EmId' and RgNo NOT IN ( '" . implode($ByPassRgNo, "', '") . "' ) and RgNo IN ( '" . implode($ArrOfIncludeRgNo, "', '") . "' ) $CondCgId $CondRgNo order by CgId $LimitCond";
    $ResAdmFormData=fexecute($SqlAdmFormData);
    while($GetAdmFormData=farray_fetch($ResAdmFormData))
    {
        extract($GetAdmFormData);
        $ExmEsId=$ArrOfExtra1[$RgNo];
        $ArrOfStudentData[]=array ('PatchType'=>'All', 'SnNo'=>$SnNo, 'ExmId'=>$ExmId, 'SnSrNo'=>$SnSrNo, 'ExmSrNo'=>$ExmSrNo, 'PRNo'=>$RgNo, 'FormNo'=>$FormNo, 'AfId'=>$AfId, 'CollegeId'=>$CgId, 'AdmEsId'=>$AdmEsId, 'ExmEsId'=>$ExmEsId);
        $ArrOfStudentRgNo[]=$RgNo;
    }
}
elseif($WrkFlwId==5)
{
    if($GetDataCount==-11)
    {
        $GetDataCount=get_val("select count(EfId) as GetDataCount from ExamForms where ExmSrNo<='$ExmSrNo' and EfRollNo!='' and EfEmId='$EmId' $CondCgId $CondRgNo order by EfCgId","GetDataCount");
    }

    $SqlExmFormData="select AfId, EfId, EfCgId, EfRgId, EfAprEsId, EfFormNo from ExamForms where ExmSrNo<='$ExmSrNo' and EfRollNo!='' and EfEmId='$EmId' and EfRgId NOT IN ( '" . implode($ByPassRgNo, "', '") . "' ) $CondCgId $CondRgNo order by EfCgId $LimitCond";
    $ResExmFormData=fexecute($SqlExmFormData);
    while($GetExmFormData=farray_fetch($ResExmFormData))
    {
        extract($GetExmFormData);
        $ArrOfStudentData[]=array ('PatchType'=>'All', 'SnNo'=>$SnNo, 'ExmId'=>$ExmId, 'SnSrNo'=>$SnSrNo, 'ExmSrNo'=>$ExmSrNo, 'PRNo'=>$EfRgId, 'FormNo'=>$EfFormNo, 'AfId'=>$AfId, 'EfId'=>$EfId, 'CollegeId'=>$EfCgId, 'ExmEsId'=>$EfAprEsId);
        $ArrOfStudentRgNo[]=$EfRgId;
    }
}
?>