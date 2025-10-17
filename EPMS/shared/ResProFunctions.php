<?php
//function to bring provisionally eligible students for admission, only for first exam for that student or lateral student
function ProEligibleStud($WrkFlwId,$CondId,$SnNo, $ExmId, $sel_course, $sel_branch, $EmId, $CondEmId, $CgId, $ByPassRgNo)
{
	$CondCgId="";
	if($CgId!='')
	{
		$CondCgId=" and a.CgId='$CgId'";
	}
    $SnSrNo=GetSnSrNo($SnNo);
    $ExmSrNo=GetExmSrNo($ExmId);
    $CondEmSrNo=GetEmSrNo($CondEmId);

    $SqlExamSub="select EsId, EsCode from ExamSub where EsEmId='$EmId' and EsType='S'";
    $ResExamSub=fexecute($SqlExamSub);
    while($GetExamSub=farray_fetch($ResExamSub))
    {
        extract($GetExamSub);
        $MasterEsId[]=$EsId;
        $MasterEsCode[]=$EsCode;
    }

    $CondId='1';
    $ElgId=GetInsStudCndElgParent($WrkFlwId, $SnNo, $ExmId, $EmId, '0');

    $SqlFetch="select a.CgId, a.BatchNo, a.FormNo, a.RgNo, a.CfCoId, a.Branch, b.AdmCate, a.IcrEntryType, b.AdmEsId from icrregnforms as a inner join IcrAdmForms as b on a.RgNo=b.RgNo where a.CfApprovStat='H' and a.RgNo!='' and b.EmId='$EmId' and a.CfSnSrNo<='$SnSrNo' and a.RgNo=b.RgNo and a.RgNo NOT IN ( '" . implode($ByPassRgNo, "', '") . "' ) $Condition $CondCgId";
    $ResFetch=fexecute($SqlFetch);
    while($DataFetch=farray_fetch($ResFetch))
    {
        extract($DataFetch);
        $GetExtra1Col="";
        unset($ArrayOfEsId);
        $ElgStat='1';
        $AdmEsId='';
        $AdmEsId=get_val("select AdmEsId from IcrAdmForms where RgNo='$RgNo' and EmId='$EmId' order by IcrAdmId desc limit 1","AdmEsId");

        if($IcrEntryType=='1' and $AdmEsId!='')
        {
            $IcrSubCodeArr=array_filter(explode("|",$AdmEsId));

            foreach($IcrSubCodeArr as $Index => $SingleSubCode)
            {
                if(in_array($SingleSubCode,$MasterEsCode))
                {
                    $Position=array_search($SingleSubCode,$MasterEsCode);
                    $ArrayOfEsId[]=$MasterEsId[$Position];
                }
            }
            $GetExtra1Col="|".implode("|",$ArrayOfEsId)."|";
        }

        if($WrkFlwId=='2')
        {
            $SqlChkEntry=get_val("select ElgId from CtStuWrkFlwElgMaster where WrkFlwId='$WrkFlwId' and EmId='$EmId' and CgId='$CgId' and RgNo='$RgNo' order by ElgId desc limit 1","ElgId");
            // echo "from one ";
            // echo "select ElgId from CtStuWrkFlwElgMaster where WrkFlwId='$WrkFlwId' and EmId='$EmId' and CgId='$CgId' and RgNo='$RgNo' order by ElgId desc limit 1";
        }
        else
        {
            $SqlChkEntry=get_val("select ElgId from CtStuWrkFlwElgMaster where WrkFlwId='$WrkFlwId' and SnNo='$SnNo' and ExmId='$ExmId' and EmId='$EmId' and CgId='$CgId' and RgNo='$RgNo' order by ElgId desc limit 1","ElgId");
            // echo "from two ";

            // echo "select ElgId from CtStuWrkFlwElgMaster where WrkFlwId='$WrkFlwId' and SnNo='$SnNo' and ExmId='$ExmId' and EmId='$EmId' and CgId='$CgId' and RgNo='$RgNo' order by ElgId desc limit 1";
        }
        if(($SqlChkEntry=='' and $AdmCate='R') or ($SqlChkEntry=='' and $AdmCate='P'))
        {
            date_default_timezone_set('Asia/Kolkata');
            $EntryTime=date('Y-m-d h:i:s');

            $SqlDelElgRecord="delete from CtStuWrkFlwElgMaster where WrkFlwId='$WrkFlwId' and SnNo='$SnNo' and ExmId='$ExmId' and EmId='$EmId' and CgId='$CgId' and RgNo='$RgNo' and FormStat=0 order by ElgId desc limit 1";
            $ResDelElgRecord=fexecute($SqlDelElgRecord);

            echo $SqlStuWrkFlwElg="insert into `CtStuWrkFlwElgMaster` (`WrkFlwId`, `SnNo`, `ExmId`, `EmId`, `CgId`, `AfId`, `EfId`, `RgNo`, `ElgStat`, `Extra1`, `EntryTime`) VALUES ('$WrkFlwId', '$SnNo', '$ExmId', '$EmId', '$CgId', '$AfId', '$EfId', '$RgNo', '1', '$GetExtra1Col', '$EntryTime')"; echo "from one";
            $ResStuWrkFlwElg=fexecute($SqlStuWrkFlwElg);
        }
    }

   $SqlFetch="select a.CgId, a.BatchNo, a.FormNo, a.RgNo, a.CfCoId, a.Branch, a.Cate, a.IcrEntryType from icrregnforms as a where a.CfApprovStat='H' and a.EmId='$EmId' and a.CfAdmForm='0'  and a.RgNo!='' and  a.CfSnSrNo<='$SnSrNo' and a.RgNo NOT IN ( '" . implode($ByPassRgNo, "', '") . "' ) $Condition $CondCgId";
    $ResFetch=fexecute($SqlFetch);
    while($DataFetch=farray_fetch($ResFetch))
    {
        extract($DataFetch);
        $GetExtra1Col="";
        unset($ArrayOfEsId);
        $ElgStat='1';

        if($IcrEntryType!='1' and $AdmEsId!='')
        {
            $IcrSubCodeArr=array_filter(explode("|",$AdmEsId));

            foreach($IcrSubCodeArr as $Index => $SingleSubCode)
            {
                if(in_array($SingleSubCode,$MasterEsCode))
                {
                    $Position=array_search($SingleSubCode,$MasterEsCode);
                    $ArrayOfEsId[]=$MasterEsId[$Position];
                }
            }
            $GetExtra1Col="|".implode("|",$ArrayOfEsId)."|";
        }

        if($WrkFlwId=='2')
        {
            $SqlChkEntry=get_val("select ElgId from CtStuWrkFlwElgMaster where WrkFlwId='$WrkFlwId' and EmId='$EmId' and ElgStat=1 and CgId='$CgId' and RgNo='$RgNo' order by ElgId desc limit 1","ElgId");
            echo "select ElgId from CtStuWrkFlwElgMaster where WrkFlwId='$WrkFlwId' and EmId='$EmId' and ElgStat=1 and CgId='$CgId' and RgNo='$RgNo' order by ElgId desc limit 1";
            echo "from one 111111111";

        }
        else
        {
            $SqlChkEntry=get_val("select ElgId from CtStuWrkFlwElgMaster where WrkFlwId='$WrkFlwId' and SnNo='$SnNo' and ExmId='$ExmId' and EmId='$EmId' and ElgStat=1 and CgId='$CgId' and RgNo='$RgNo' order by ElgId desc limit 1","ElgId");
            echo "from one 3333333333";

        }
        if($SqlChkEntry=='')
        {
            $SqlDelWrkFlwElg="delete from `CtStuWrkFlwElgMaster` where WrkFlwId='$WrkFlwId' and SnNo='$SnNo' and ExmId='$ExmId' and EmId='$EmId' and CgId='$CgId' and AfId='$AfId' and RgNo='$RgNo' order by ElgId desc limit 1";
            $ResDelRecord=fexecute($SqlDelWrkFlwElg);

            date_default_timezone_set('Asia/Kolkata');
            $EntryTime=date('Y-m-d h:i:s');

            echo $SqlStuWrkFlwElg="insert into `CtStuWrkFlwElgMaster` (`WrkFlwId`, `SnNo`, `ExmId`, `EmId`, `CgId`, `AfId`, `EfId`, `RgNo`, `ElgStat`, `Extra1`, `EntryTime`) VALUES ('$WrkFlwId', '$SnNo', '$ExmId', '$EmId', '$CgId', '$AfId', '$EfId', '$RgNo', '1', '$GetExtra1Col', '$EntryTime')";
            echo "from twoooo";
            $ResStuWrkFlwElg=fexecute($SqlStuWrkFlwElg);
        }
    }

    //for MUHS only, students who have blank subjects in IcrAdmForms table, they are eligible to take admission in the next semester or year
    if($WrkFlwId=='2' and PARAM_CONFIG_MODE=='MUHS')
    {
        $PrevEmSrNo=get_val("select EmSrNo from Exams where EmId='$EmId' limit 1","EmSrNo");
        if($PrevEmSrNo!='1')
        {
            $PrevEmSrNo=$PrevEmSrNo-1;
            $PrevEmId=get_val("select EmId from Exams where EmSrNo='$PrevEmSrNo' and CfBrId='$sel_branch' limit 1","EmId");
            $SqlFetch="select a.CgId, a.BatchNo, a.FormNo, a.RgNo, a.CfCoId, a.Branch, b.AdmCate, a.IcrEntryType, b.AdmEsId from icrregnforms as a inner join IcrAdmForms as b on a.RgNo=b.RgNo where a.CfApprovStat='H' and b.EmId='$PrevEmId' and a.CfSnSrNo<='$SnSrNo' and a.RgNo=b.RgNo and b.AdmEsId='' and a.RgNo NOT IN ( '" . implode($ByPassRgNo, "', '") . "' ) $Condition $CondCgId";
            $ResFetch=fexecute($SqlFetch);
            while($DataFetch=farray_fetch($ResFetch))
            {
                extract($DataFetch);
                $GetExtra1Col="";
                unset($ArrayOfEsId);
                $ElgStat='1';

                if($IcrEntryType=='1' and $AdmEsId!='')
                {
                    $IcrSubCodeArr=array_filter(explode("|",$AdmEsId));

                    foreach($IcrSubCodeArr as $Index => $SingleSubCode)
                    {
                        if(in_array($SingleSubCode,$MasterEsCode))
                        {
                            $Position=array_search($SingleSubCode,$MasterEsCode);
                            $ArrayOfEsId[]=$MasterEsId[$Position];
                        }
                    }
                    $GetExtra1Col="|".implode("|",$ArrayOfEsId)."|";
                }

                if($WrkFlwId=='2')
                {
                    $SqlChkEntry=get_val("select ElgId from CtStuWrkFlwElgMaster where WrkFlwId='$WrkFlwId' and EmId='$EmId' and ElgStat=1 and CgId='$CgId' and RgNo='$RgNo' order by ElgId desc limit 1","ElgId");
                }

                if($SqlChkEntry=='' and $AdmEsId!='')
                {
                    date_default_timezone_set('Asia/Kolkata');
                    $EntryTime=date('Y-m-d h:i:s');

                    $SqlDelElgRecord="delete from CtStuWrkFlwElgMaster where WrkFlwId='$WrkFlwId' and SnNo='$SnNo' and ExmId='$ExmId' and EmId='$EmId' and CgId='$CgId' and RgNo='$RgNo' and FormStat=0 order by ElgId desc limit 1";
                    $ResDelElgRecord=fexecute($SqlDelElgRecord);

                    $SqlStuWrkFlwElg="insert into `CtStuWrkFlwElgMaster` (`WrkFlwId`, `SnNo`, `ExmId`, `EmId`, `CgId`, `AfId`, `EfId`, `RgNo`, `ElgStat`, `Extra1`, `EntryTime`) VALUES ('$WrkFlwId', '$SnNo', '$ExmId', '$EmId', '$CgId', '$AfId', '$EfId', '$RgNo', '1', '$GetExtra1Col', '$EntryTime')";
            echo "from three";


                    $ResStuWrkFlwElg=fexecute($SqlStuWrkFlwElg);
                }
            }
        }
    }
}

//function to get students for workflow id 2
function StudForAdmsn($SnNo,$ExmId,$ExmSrNo,$CondEmId,$CgId,$ByPassRgNo,$EmId)
{
    unset($WorkFlwTwo);
	$CondCgId="";
	if($CgId!='')
	{
		$CondCgId=" and ( CgId='$CgId' OR NewCgId = '$CgId')";
    }

    $EmSrNo=GetEmSrNo($EmId);
    if($EmSrNo!=1)
    {
        $PrevEmSrNo=$EmSrNo-1;
        $PrevEmId=get_val("select EmId from Exams where EmSrNo=$PrevEmSrNo and EntryStat=1 and CfCoId=(select CfCoId from Exams where EmId=$EmId) and CfBrId=(select CfBrId from Exams where EmId=$EmId) limit 1","EmId");
    }

   $SqlPassedStud="select CgId, RgNo, CfCoId, CfBrId, EmId, FormNo, ExmEsId, AdmEsId, NewCfBrId, NewEmId, NewCgId from CtAdmsnForm where ExmSrNo<$ExmSrNo  and ((EmId=$PrevEmId and NewCfBrId=-11 and NewEmId=-11) or (NewEmId=$PrevEmId)) $CondCgId and NextAdmForm=0 and RgNo NOT IN ( '" . implode($ByPassRgNo, "', '") . "' )";
    $ResPassedStud  = fexecute($SqlPassedStud);
    $rowcount=mysqli_num_rows($ResPassedStud);
    while($GetPassedStud=farray_fetch($ResPassedStud))
    {
        extract($GetPassedStud);
        $IsBranchChange='N';
        if($NewCfBrId!='-11' and $NewEmId!='-11')
        {
            $IsBranchChange='Y';
        }

        if ($NewCgId != '-11') 
        {
            $CgId = $NewCgId;
        }
        
        $WorkFlwTwo[]=array("CgId"=>$CgId, "FormNo"=>$FormNo, "RgNo"=>$RgNo, "AfId"=>$AfId, "AdmEsId"=>$AdmEsId, "AtndEsId"=>NULL, "ExmEsId"=>$ExmEsId, "IsBranchChange"=>$IsBranchChange, "Count"=>$rowcount);
    }
    return $WorkFlwTwo;
}

//combined ATKT condition
function MultiExmAtktElgStud($WrkFlwId, $CondId, $SnNo, $ExmId, $ExmSrNo, $EmId, $PipeCondEmId, $CondCriteria, $CondValue, $Data, $PipeCondEmSrNo)
{
    $ArrOfCondEmId=array_filter(array_unique(explode("|",$PipeCondEmId)));
    $ArrOfCondEmSrNo=array_filter(array_unique(explode("|",$PipeCondEmSrNo)));
    $AtKtOperator=get_val("select CdSpFlag from codes where CdId='$CondCriteria' and CdType='OPRTR' limit 1","CdSpFlag");
    $ElgId=GetInsStudCndElgParent($WrkFlwId, $SnNo, $ExmId, $EmId, '0');

    foreach($Data as $index => $value)
    {
        $ArrOfRgNo[]=$value['RgNo'];
    }

    $SqlExamForms="select EfId, AfId, EfFailEsCount, EfEmSrNo, EfRgId, EfEmId from ExamForms where ExmSrNo<'$ExmSrNo' and EfRgId IN ( '" . implode($ArrOfRgNo, "', '") . "' ) and EfEmSrNo IN ( '" . implode($ArrOfCondEmSrNo, "', '") . "' ) and EfResult IN ('P','F') order by EfId desc";
    $ResExamForms=fexecute($SqlExamForms);
    while($GetExamForms=farray_fetch($ResExamForms))
    {
        extract($GetExamForms);
        if(!in_array($EfEmSrNo."-".$EfRgId,$ArrOfEfComb))
        {
            $ArrOfEfRgId[]=$EfRgId;
            $ArrOfEfEmId[]=$EfEmId;
            $ArrOfEfComb[]=$EfEmSrNo."-".$EfRgId;
            $ArrOfEfFailEsCount[]=$EfFailEsCount;
        }
    }

    foreach($Data as $index => $value)
    {
        $RgNo=$value['RgNo'];
        if($RgNo!='0' and $RgNo!='')
        {
            $CgId=$value['CgId'];
            $FormNo=$value['FormNo'];
            $AfId=$value['AfId'];
            $EfId=$value['EfId'];
            unset($ArrPassFailStat);
            unset($ArrFailedSubjectCount);
            $TotalFailedEsCount=0;

            foreach($ArrOfCondEmSrNo as $SingleCondEmSrNo)
            {
                $CheckFor=$SingleCondEmSrNo."-".$RgNo;
                if(in_array($CheckFor,$ArrOfEfComb))
                {
                    $IndexOfCheckValue=array_search($CheckFor,$ArrOfEfComb);
                    $ArrFailedSubjectCount[]=$ArrOfEfFailEsCount[$IndexOfCheckValue];

                }
                else
                {
                    $ArrPassFailStat[]='True';
                }
            }

            $TotalFailedEsCount=array_sum($ArrFailedSubjectCount);
            $ConditionResult=eval('return ' . $TotalFailedEsCount . $AtKtOperator . $CondValue . ';');
            if($ConditionResult==1)
            {
                $ArrPassFailStat[]='False';
            }
            elseif($ConditionResult!=1)
            {
                $ArrPassFailStat[]='True';
            }

            if(in_array('True',$ArrPassFailStat))
            {
                $ElgStat='0';
            }
            elseif(!in_array('True',$ArrPassFailStat))
            {
                $ElgStat='1';
            }
            InsStudCndElgChild($ElgId, $CondId, $PipeCondEmId, $CgId, $AfId, $EfId, $RgNo, $ElgStat, $SaveSub);
        }
    }
}
// Combined Credit Criteria
function CombinedCreditCriteria($WrkFlwId, $CondId, $SnNo, $ExmId, $ExmSrNo, $EmId, $PipeCondEmId, $CondCriteria, $CondValue, $Data, $PipeCondEmSrNo)
{
    $ArrOfCondEmId=array_filter(array_unique(explode("|",$PipeCondEmId)));
    $ArrOfCondEmSrNo=array_filter(array_unique(explode("|",$PipeCondEmSrNo)));
    $CombineCreditOperator=get_val("select CdSpFlag from codes where CdId='$CondCriteria' and CdType='OPRTR' limit 1","CdSpFlag");
    // from table -> CtStuCondElgMaster
    $ElgId=GetInsStudCndElgParent($WrkFlwId, $SnNo, $ExmId, $EmId, '0');

    foreach($Data as $index => $value)
    {
        $ArrOfRgNo[]=$value['RgNo'];
    }

    $SqlExamForms="select EfId, AfId, EfObtCredits, EfEmSrNo, EfRgId, EfEmId from ExamForms where ExmSrNo<'$ExmSrNo' and EfRgId IN ( '" . implode($ArrOfRgNo, "', '") . "' ) and EfEmSrNo IN ( '" . implode($ArrOfCondEmSrNo, "', '") . "' ) and EfResult IN ('P','F') order by EfId desc";
    $ResExamForms=fexecute($SqlExamForms);
    while($GetExamForms=farray_fetch($ResExamForms))
    {
        extract($GetExamForms);
        if(!in_array($EfEmSrNo."-".$EfRgId,$ArrOfEfEmSrRgNoComb))
        {
            $ArrOfEfRgId[]=$EfRgId;
            $ArrOfEfEmId[]=$EfEmId;
            $ArrOfEfEmSrRgNoComb[]=$EfEmSrNo."-".$EfRgId;
            $ArrOfEfObtCreditCount[]=$EfObtCredits;
        }
    }

    foreach($Data as $index => $value)
    {
        $RgNo=$value['RgNo'];
        if($RgNo!='0' and $RgNo!='')
        {
            $CgId=$value['CgId'];
            $FormNo=$value['FormNo'];
            $AfId=$value['AfId'];
            $EfId=$value['EfId'];
            unset($ArrPassFailStat);
            unset($ArrOfObtCreditCount);
            $TotalCreditCount=0;

            foreach($ArrOfCondEmSrNo as $SingleCondEmSrNo)
            {
                $CheckFor=$SingleCondEmSrNo."-".$RgNo;
                if(in_array($CheckFor,$ArrOfEfEmSrRgNoComb))
                {
                    $IndexOfCheckValue=array_search($CheckFor,$ArrOfEfEmSrRgNoComb);
                    $ArrOfObtCreditCount[]=$ArrOfEfObtCreditCount[$IndexOfCheckValue];
                }
                else
                {
                    $ArrPassFailStat[]='True';
                }
            }

            $TotalCreditCount=array_sum($ArrOfObtCreditCount);
            if (empty($TotalCreditCount)) { $TotalCreditCount = 0; }
            // echo "<br>".$TotalCreditCount . $CombineCreditOperator . $CondValue;
            $ConditionResult=eval('return ' . $TotalCreditCount . $CombineCreditOperator . $CondValue . ';');
            if($ConditionResult==1)
            {
                $ArrPassFailStat[]='False';
            }
            elseif($ConditionResult!=1)
            {
                $ArrPassFailStat[]='True';
            }

            if(in_array('True',$ArrPassFailStat))
            {
                $ElgStat='0';
            }
            elseif(!in_array('True',$ArrPassFailStat))
            {
                $ElgStat='1';
            }
            InsStudCndElgChild($ElgId, $CondId, $PipeCondEmId, $CgId, $AfId, $EfId, $RgNo, $ElgStat, $SaveSub);
        }
    }
}

//function to check head level ATKT criteria
function HeadLvlAtktElgStud($WrkFlwId, $CondId, $SnNo, $ExmId, $ExmSrNo, $EmId, $PipeCondEmId, $CondCriteria, $CondValue, $Data, $PipeCondEmSrNo)
{
    $ArrOfCondCodeValDesc=explode('*',$CondValue);
    $ArrOfCondCode=array_filter(explode("|",$ArrOfCondCodeValDesc[0]));
    $ArrOfCondVal=array_filter(explode("|",$ArrOfCondCodeValDesc[1]));
    $ArrOfCondDesc=array_filter(explode("|",$ArrOfCondCodeValDesc[2]));
    $ArrOfCondEmId=array_filter(array_unique(explode("|",$PipeCondEmId)));
    $ArrOfCondEmSrNo=array_filter(array_unique(explode("|",$PipeCondEmSrNo)));

    $SqlExamSub="select EsId as SubEsId from ExamSub where EsType='S' and EsEmId IN ( '" . implode($ArrOfCondEmId, "', '") . "' ) and EntryStat='1'";
    $ResExamSub=fexecute($SqlExamSub);
    while($GetExamSub=farray_fetch($ResExamSub))
    {
        extract($GetExamSub);
        $SqlExamSubPart="select EsId as PartEsId, EsThPr as PartEsThPr from ExamSub where EsParent='$SubEsId' and EsType='E' and EntryStat='1'";
        $ResExamSubPart=fexecute($SqlExamSubPart);
        while($GetExamSubPart=farray_fetch($ResExamSubPart))
        {
            extract($GetExamSubPart);
            $SqlExamSubHead="select EsId as HeadEsId, EsThPr as HeadEsThPr from ExamSub where EsParent='$PartEsId' and EsType='H' and EntryStat='1'";
            $ResExamSubHead=fexecute($SqlExamSubHead);
            while($GetExamSubHead=farray_fetch($ResExamSubHead))
            {
                extract($GetExamSubHead);
                $CheckFor=$PartEsThPr."-".$HeadEsThPr;
                if(in_array($CheckFor,$ArrOfCondCode))
                {
                    $ArrOfPartHeadComb[]=$PartEsThPr."-".$HeadEsThPr;
                    $ArrOfSubEsId[]=$SubEsId;
                    $ArrOfPartEsId[]=$PartEsId;
                    $ArrOfHeadEsId[]=$HeadEsId;
                    $ArrOfPartEsThPr[]=$PartEsThPr;
                    $ArrOfHeadEsThPr[]=$HeadEsThPr;
                    $ArrOfChildEsId[]=GetChildEsId($HeadEsId);
                }
            }
        }
    }

    $AtKtOperator=get_val("select CdSpFlag from codes where CdId='$CondCriteria' and CdType='OPRTR' limit 1","CdSpFlag");
    $ElgId=GetInsStudCndElgParent($WrkFlwId, $SnNo, $ExmId, $EmId, '0');

    foreach($Data as $Index => $value)
    {
        $ArrOfRgNo[]=$value['RgNo'];
    }

    //students who cleared complete examinations which are added in conditional examinations, are directly made eligible to reduce the load of marks fetching
    $SqlExamForms1="select EfRgId, EfEmId from ExamForms where ExmSrNo<'$ExmSrNo' and EfRgId IN ( '" . implode($ArrOfRgNo, "', '") . "' ) and EfEmId IN ( '" . implode($ArrOfCondEmId, "', '") . "' ) and EfResult='P' order by EfId desc";
    $ResExamForms1=fexecute($SqlExamForms1);
    while($GetExamForms1=farray_fetch($ResExamForms1))
    {
        extract($GetExamForms1);
        $CheckFor1=$EfRgId."-".$EfEmId;
        if(!in_array($CheckFor1,$ArrOfRgIdEmIdComb))
        {
            $ArrOfEfRgIdPassed[]=$EfRgId;
            $ArrOfEfRgIdEfEmId[]=$EfEmId;
            $ArrOfRgIdEmIdComb[]=$EfRgId."-".$EfEmId;
        }
    }

    $RgNoCount = array_count_values($ArrOfEfRgIdPassed); //checking the count of passed EmId by student
    $ArrOfEfRgIdPassedUnique=array_unique($ArrOfEfRgIdPassed);
    foreach($ArrOfEfRgIdPassedUnique as $Index2 => $SingleEfRgIdPassed)
    {
        if(sizeof($ArrOfCondEmId)==$RgNoCount[$SingleEfRgIdPassed])
        {
            $ArrOfEfRgIdEligible[]=$SingleEfRgIdPassed; //array of completely passed students
        }
    }

    $SqlMarksObt="select ChildEsId, PassFailStat, RgNo from CtStuMarksMaster where ExmSrNo<'$ExmSrNo' and RgNo IN ( '" . implode($ArrOfRgNo, "', '") . "' ) and RgNo Not IN ( '" . implode($ArrOfEfRgIdEligible, "', '") . "' ) and EmId IN ( '" . implode($ArrOfCondEmId, "', '") . "' ) and ChildEsId IN ( '" . implode($ArrOfChildEsId, "', '") . "' ) and EntryFlag='E' order by MarksId desc";
    $ResMarksObt=fexecute($SqlMarksObt);
    while($GetMarksObt=farray_fetch($ResMarksObt))
    {
        extract($GetMarksObt);
        $CheckFor=$RgNo."-".$ChildEsId;
        if(!in_array($CheckFor,$ArrOfMarksRgNoChildEsIdComb))
        {
            $ArrOfMarksRgNoChildEsIdComb[]=$RgNo."-".$ChildEsId;
            $ArrOfMarksRgNo[]=$RgNo;
            $ArrOfMarksChildEsId[]=$ChildEsId;
            $ArrOfMarksPassFailStat[]=$PassFailStat;
            $ArrOfMarksPartHeadComb[]=$ArrOfPartHeadComb[array_search($ChildEsId,$ArrOfChildEsId)];
            $ArrOfMarksPassFailChek[]=$RgNo.'-'.$ArrOfPartHeadComb[array_search($ChildEsId,$ArrOfChildEsId)].'-'.$PassFailStat;
        }
    }

    $MarksPassFailChekCount = array_count_values($ArrOfMarksPassFailChek);

    $ArrCheckThisRgNo=array_filter(array_unique($ArrOfMarksRgNo));

    foreach($ArrCheckThisRgNo as $SingleCheckThisRgNo)
    {
        if($SingleCheckThisRgNo!='' and $SingleCheckThisRgNo!='0')
        {
            unset($ArrPassFailStat);
            foreach($ArrOfCondCode as $Index1=> $SingleCondCode)
            {
                $HeadLevelAtKtAllowd=$ArrOfCondVal[$Index1];
                if($HeadLevelAtKtAllowd==''){ $HeadLevelAtKtAllowd=0; }

                $WeHaveToFindCountOf=$SingleCheckThisRgNo."-".$SingleCondCode."-0";
                $HeadAtKtCountOfRgNo=$MarksPassFailChekCount[$WeHaveToFindCountOf];
                if($HeadAtKtCountOfRgNo==''){ $HeadAtKtCountOfRgNo=0; }

                $ConditionResult=eval('return ' . $HeadAtKtCountOfRgNo . $AtKtOperator . $HeadLevelAtKtAllowd . ';');
                if($ConditionResult==1)
                {
                    $ArrPassFailStat[]='False';
                }
                else
                {
                    $ArrPassFailStat[]='True';
                }
            }

            if(!in_array('True',$ArrPassFailStat))
            {
                $ArrOfEfRgIdEligible[]=$SingleCheckThisRgNo;
            }
        }
    }

    foreach($Data as $index => $value)
    {
        $CgId=$value['CgId'];
        $FormNo=$value['FormNo'];
        $RgNo=$value['RgNo'];
        $AfId=$value['AfId'];
        $EfId=$value['EfId'];

        if(in_array($RgNo,$ArrOfEfRgIdEligible))
        {
            $ElgStat='1';
        }
        else {
            $ElgStat='0';
        }
        InsStudCndElgChild($ElgId, $CondId, $PipeCondEmId, $CgId, $AfId, $EfId, $RgNo, $ElgStat, $SaveSub);
    }
}

//function to check ATKT Condition
function AtktElgStud($WrkFlwId,$CondId,$SnNo, $ExmId, $sel_course, $sel_branch, $EmId, $CondEmId, $CondCriteria, $CondValue, $Data, $CondEmSrNo)
{
    $AtKtCondValue=$CondValue;
    $ExmSrNo=GetExmSrNo($ExmId);
    $AtKtOperator=get_val("select CdSpFlag from codes where CdId='$CondCriteria' and CdType='OPRTR' limit 1","CdSpFlag");
    $ElgId=GetInsStudCndElgParent($WrkFlwId, $SnNo, $ExmId, $EmId, '0');

    foreach($Data as $index => $value)
    {
        $FailSubCount='';
        $ArrCgId[]=$value['CgId'];
        $ArrFormNo[]=$value['FormNo'];
        $ArrRgNo[]=$value['RgNo'];
        $ArrAfId[]=$value['AfId'];
        $ArrAdmEsId[]=$value['AdmEsId'];
    }

    $SqlExamFormsPassFail="select EfCgId, EfId, AfId, EfRgId, EfEmSrNo, EfFailEsCount from ExamForms where ExmSrNo <= $ExmSrNo and EfRgId IN ( '" . implode($ArrRgNo, "', '") . "' )  and EfEmSrNo='$CondEmSrNo' order by EfId desc";
    $ResExamFormsPassFail=fexecute($SqlExamFormsPassFail);
    while($GetExamFormsPassFail=farray_fetch($ResExamFormsPassFail))
    {
        extract($GetExamFormsPassFail);
        if(!in_array($EfRgId,$ArrOfAlreadyProcessed))
        {
            $ArrOfAlreadyProcessed[]=$EfRgId;
            $ConditionResult=eval('return ' . $EfFailEsCount . $AtKtOperator . $CondValue . ';');
            if($ConditionResult==1)
            {
                $ElgStat='1';
            }
            elseif($ConditionResult!=1)
            {
                $ElgStat='0';
            }

            InsStudCndElgChild($ElgId, $CondId, $CondEmId, $EfCgId, $AfId, $EfId, $EfRgId, $ElgStat, $SaveSub);
        }
    }
}

//function to generate exam seat numbers
function ExmFormFilledStud($SnNo,$ExmId,$sel_course,$EmId)
{
    if(PARAM_CONFIG_MODE=="MGM")
    {
        $SnSrNo=GetSnSrNo($SnNo);
        $GetRecentSession=get_val("select SnNo from cocolleges where SnSrNo<='$SnSrNo' and CfCoId='$sel_course' order by id desc limit 1","SnNo");
        $SqlClgId="select CfCgId, CCgCode from cocolleges where SnNo='$GetRecentSession' and CfCoId='$sel_course'";
        $ResClgId=fexecute($SqlClgId);
        while($GetClgId=farray_fetch($ResClgId))
        {
            extract($GetClgId);
            $ClgIdArray[]=$CfCgId;
            $CgCodeArray[]=$CCgCode;
        }
        $GetCfLevelId=get_val("select CfLevelId from Courses where CfCoId='$sel_course' limit 1","CfLevelId");
        $GetLevelSeatCode=get_val("select LevelSeatCode from CtCourseLevel where LevelId='$GetCfLevelId' limit 1","LevelSeatCode");
        $GetYear=get_val("select SUBSTRING(SnYear,'3','2') as Year from Sessions where SnNo='$SnNo' limit 1","Year");
        $k=5;

        foreach($ClgIdArray as $SingleClgId)
        {
            for($i=0;$i<$k;$i++)
            {
                $SqlRollCount="select Counter, CId, CounterLock from counter where CounterFor='EXAM' and CSnNo='$SnNo' and ExmId='$ExmId' and CounterLock='0' and CgId='-11'  and EmId='-11' limit 1";
                $ResRollCount=fexecute($SqlRollCount);
                $DataRollCount=farray_fetch($ResRollCount);
                extract($DataRollCount);
                if($CounterLock=='1')
                {
                    $k=$k+1;
                }
                else
                {
                    $k=0;
                }
            }

            if($CounterLock=='0')
            {
                $UpdCounter="update counter set CounterLock='1' where CSnNo='$SnNo' and ExmId='$ExmId' and CounterFor='EXAM' and CounterLock='0' and CgId='-11'  and EmId='-11' limit 1";
                $ResCounter=fexecute($UpdCounter);

               /* $SqlExmForm="select EfId,EfStrId,EfEmSrNo from ExamForms where SnNo='$SnNo' and ExmId='$ExmId' and EfCgId='$SingleClgId' and EfRollNo='' and EfEmId='$EmId' and EfStatus='E' and EntryFlag='E' order by EfId asc ";  */
				$SqlExmForm="select e.EfId,e.EfStrId,e.EfEmSrNo from ExamForms as e inner join icrregnforms as i on i.RgNo=e.EfRgId where e.SnNo='$SnNo' and e.ExmId='$ExmId' and e.EfCgId='$SingleClgId' and e.EfRollNo='' and e.EfEmId='$EmId' and e.EfStatus='E' and e.EntryFlag='E' 
               order by mid(i.Mobile,4,6) asc,i.password";
			   
                $ResExmForm=fexecute($SqlExmForm);
                while($DataExmForm=farray_fetch($ResExmForm))
                {
                    $Counter++;
                    extract($DataExmForm);
                    $RedayRollCode='';
                    $RedayRollCode = sprintf("%05d", $Counter);
                    $EfStrIdCode = sprintf("%03d", $EfStrId);
                    $SingleClgIdCode = sprintf("%02d", $SingleClgId);

                    $SeatNoFormat=$GetLevelSeatCode.$GetYear.$SingleClgIdCode.$EfStrIdCode.$EfEmSrNo.$RedayRollCode;
                    $UpdExmFormRoll="update ExamForms set EfRollNo='$SeatNoFormat' where EfId='$EfId' limit 1";
                    $ResExmFormRoll=fexecute($UpdExmFormRoll);
                }
            }

            $UpdCounter="update counter set Counter='$Counter', CounterLock='0' where CSnNo='$SnNo' and ExmId='$ExmId' and CounterFor='EXAM' and CounterLock='1' and CgId='-11'  and EmId='-11' limit 1";
            $ResCounter=fexecute($UpdCounter);
        }
    }
    elseif(PARAM_CONFIG_MODE=="KKSU")
    {
        $k=5;
        $Lock=rand();
        for($i=0;$i<$k;$i++)
        {
            $SqlLockCounter="update counter set CounterLock='$Lock' where ExmId='$ExmId' and CounterFor='Exam' and CounterLock='0' and EmId='$EmId'";
            $ResLockCounter=fexecute($SqlLockCounter);

            $GetLockStat=get_val("select CounterLock from counter where ExmId='$ExmId' and CounterFor='Exam' and CounterLock!='0' and EmId='$EmId' limit 1","CounterLock");
            if($GetLockStat!=$Lock)
            {
                $k=$k+1;
            }
            elseif($GetLockStat==$Lock)
            {
                $k=0;
                //$RollCounter=get_val("select Counter from counter where ExmId='$ExmId' and CounterFor='Exam' and CounterLock!='0' and EmId='$EmId' limit 1","Counter");
            }
        }
        $SqlGetAllFaculty="select CfFacId from Faculty where EntryStat='1'";
        $ResGetAllFaculty=fexecute($SqlGetAllFaculty);
        while($GetAllFaculty=farray_fetch($ResGetAllFaculty))
        {
            extract($GetAllFaculty);
            $SqlCourse="select CfCoId ,CoCode from Courses where CfFcId='$CfFacId' and EntryStat='1'";
            $ResCourse=fexecute($SqlCourse);
            while($GetCourse=farray_fetch($ResCourse))
            {
                extract($GetCourse);
                $SqlBranch="select CfBrId from branch where CfCoId='$CfCoId' and EntryStat='1'";
                $ResBranch=fexecute($SqlBranch);
                while($GetBranch=farray_fetch($ResBranch))
                {
                    extract($GetBranch);
                    $SqlExams="select EmId from Exams where CfBrId='$CfBrId' and EmId='$EmId' and EntryStat='1'";
                    $ResExams=fexecute($SqlExams);
                    while($GetExmas=farray_fetch($ResExams))
                    {
                        extract($GetExmas);
                        $Sqlcounter="SELECT CId,CgId,CgBufSize,CgSeqNo FROM `counter` WHERE CounterFor='EXAM' and ExmId='$ExmId' and CfCoId='$CfCoId' and  EmId='$EmId' order by CgSeqNo asc";
                        $Rescounter=fexecute($Sqlcounter);
                        while($Getcounter=farray_fetch($Rescounter))
                        {
                            extract($Getcounter);
                            $RollCounter=get_val("select Counter from counter where CId='$CId' limit 1","Counter");
                            $SqlStudents="select a.EfId, a.EfCgId, b.Name from ExamForms as a inner join icrregnforms as b on a.EfRgId=b.RgNo where a.ExmId='$ExmId' and a.EfEmId='$EmId' and a.EfRollNo='' and a.EfCgId='$CgId' order by a.EfCent, a.EfCgId, b.Name"; //and EfPayStat='E'
                            // echo "<br>";
                            $ResStudents=fexecute($SqlStudents);
                            $NumRows=mysqli_num_rows($ResStudents);
                            while($GetStudents=farray_fetch($ResStudents))
                            {
                                extract($GetStudents);
                                ++$RollCounter;
                                $RollCounter = sprintf("%04d", $RollCounter);
                                $NewRollCounter = $CoCode.$RollCounter; //echo '<br>';
                                //$NewRollCounter=$RollCounter;
                                $SqlUpdateRollNo="update ExamForms set EfRollNo='$NewRollCounter' where EfId='$EfId' limit 1";
                                $ResUpdateRollNo=fexecute($SqlUpdateRollNo);
                            }
                            if($NumRows > '0')
                            {
                                $RollCounterWithBuffer=$CgBufSize+$RollCounter;
                                $NextCgSeq=get_val("select CgSeqNo from counter where ExmId='$ExmId' and CounterFor='Exam' and CounterLock!='0' and EmId='$EmId' and CgSeqNo >$CgSeqNo order by CgSeqNo asc limit 1","CgSeqNo");

                                $SqlLockCounter="update counter set Counter='$RollCounter' where ExmId='$ExmId' and CounterFor='Exam' and CounterLock!='0' and EmId='$EmId' and CgSeqNo =$CgSeqNo";//echo "<br>";
                                $ResLockCounter=fexecute($SqlLockCounter);

                                $SqlLockCounter="update counter set Counter='$RollCounterWithBuffer' where ExmId='$ExmId' and CounterFor='Exam' and CounterLock!='0' and EmId='$EmId' and CgSeqNo =$NextCgSeq and Counter='0' limit 1";//echo "<br>";
                                $ResLockCounter=fexecute($SqlLockCounter);
                            }
                        }

                    }
                }
            }
        }
        //$SqlLockCounter="update counter set CounterLock='0', Counter='$RollCounter' where ExmId='$ExmId' and CounterFor='Exam' and CounterLock!='0' and EmId='$EmId' ";
        $SqlLockCounter="update counter set CounterLock='0' where ExmId='$ExmId' and CounterFor='Exam' and CounterLock!='0' and EmId='$EmId' ";
    	$ResLockCounter=fexecute($SqlLockCounter);
        //die();
    }
    elseif(PARAM_CONFIG_MODE=="HBSU")
    {
        $QueryExamForms="SELECT EfRollNo,EfId FROM `ExamForms` where EfRollNo!='' and ExmId='$ExmId'";
        $ResQueryExamForms=fexecute($QueryExamForms);
        $ArrForEfRollNo=array();
        while($EfRollNoData=farray_fetch($ResQueryExamForms))
        {
            extract($EfRollNoData);
            $ArrForEfRollNo[$EfId]=$EfRollNo;
        }
        $k=5;
        $Lock=rand();

        for($i=0;$i<$k;$i++)
        {
            $SqlLockCounter="update counter set CounterLock='$Lock' where ExmId='$ExmId' and CounterFor='Exam' and CounterLock='0' and EmId='-11' limit 1";
            $ResLockCounter=fexecute($SqlLockCounter);

            $GetLockStat=get_val("select CounterLock from counter where ExmId='$ExmId' and CounterFor='Exam' and CounterLock!='0' and EmId='-11' limit 1","CounterLock");
            if($GetLockStat!=$Lock)
            {
                $k=$k+1;
            }
            elseif($GetLockStat==$Lock)
            {
                $k=0;
                $RollCounter=get_val("select Counter from counter where ExmId='$ExmId' and CounterFor='Exam' and CounterLock!='0' and EmId='-11' limit 1","Counter");
            }
        }

        $SqlGetAllFaculty="select CfFacId from Faculty where EntryStat='1'";
        $ResGetAllFaculty=fexecute($SqlGetAllFaculty);
        while($GetAllFaculty=farray_fetch($ResGetAllFaculty))
        {
            extract($GetAllFaculty);
            $SqlCourse="select CfCoId , CoCode,CoSeatNo from Courses where CfFcId='$CfFacId' and EntryStat='1' ";
            $ResCourse=fexecute($SqlCourse);
            while($GetCourse=farray_fetch($ResCourse))
            {
                extract($GetCourse);
                $SqlBranch="select CfBrId from branch where CfCoId='$CfCoId' and EntryStat='1'";
                $ResBranch=fexecute($SqlBranch);
                while($GetBranch=farray_fetch($ResBranch))
                {
                    extract($GetBranch);
                    $SqlExams="select EmId from Exams where CfBrId='$CfBrId' and EmId='$EmId' and EntryStat='1'";

                    $ResExams=fexecute($SqlExams);
                    while($GetExmas=farray_fetch($ResExams))
                    {
                        extract($GetExmas);
                        $SqlStudents="select a.EfId, a.EfCgId, b.Name ,a.EfEmSrNo,a.EfRgId from ExamForms as a inner join icrregnforms as b on a.EfRgId=b.RgNo where a.ExmId='$ExmId' and a.EfEmId='$EmId' and a.EfRollNo='' and (EfPayStat='S' or EfPayStat='E') order by a.EfCent, a.EfCgId, b.Name"; //and EfPayStat='E'  and EfId='10489'

                        $ResStudents=fexecute($SqlStudents);
                        while($GetStudents=farray_fetch($ResStudents))
                        {
                            extract($GetStudents);
                            if($CoSeatNo=='1')//Carry Forward
                            {
                                $ChkForEfRollNo =get_val("select EfRollNo from ExamForms where EfRgId='$EfRgId' and EfRollNo!='' and EntryFlag='E' limit 1","EfRollNo");
                                if(!empty($ChkForEfRollNo))
                                {
                                    $NewRollCounter = $ChkForEfRollNo;
                                }
                                else
                                {
                                    if(in_array($RollCounter,$ArrForEfRollNo))
                                    {
                                        $TrackString=array("Table"=>"ExamForms","EfId"=>$EfId,"OLDCounter"=>$RollCounter,"EfRgId"=>$EfRgId,"CoSeatNo"=>$CoSeatNo,"EfCgId"=>$EfCgId);
                                        CreateErrorLog("SeatNoGenration.txt","SEATNO_DUPLICATE",$TrackString);
                                        ++$RollCounter;
                                    }
                                    $NewRollCounter = $RollCounter;
                                    ++$RollCounter;
                                }
                            }
                            elseif($CoSeatNo=='2' )//Do Not Carry Forward
                            {
                                if(in_array($RollCounter,$ArrForEfRollNo))
                                {
                                    $TrackString=array("Table"=>"ExamForms","EfId"=>$EfId,"OLDCounter"=>$RollCounter,"EfRgId"=>$EfRgId,"CoSeatNo"=>$CoSeatNo,"EfCgId"=>$EfCgId);
                                    CreateErrorLog("SeatNoGenration.txt","SEATNO_GENRATION",$TrackString);
                                    ++$RollCounter;
                                }
                                $NewRollCounter = $RollCounter;
                                ++$RollCounter;
                            }

                            $SqlUpdateRollNo="update ExamForms set EfRollNo='$NewRollCounter' where EfId='$EfId' limit 1";
                            $ResUpdateRollNo=fexecute($SqlUpdateRollNo);
                            $TrackString=array("Table"=>"ExamForms","EfId"=>$EfId,"EfRollNo"=>$NewRollCounter,"EfRgId"=>$EfRgId,"CoSeatNo"=>$CoSeatNo,"EfCgId"=>$EfCgId);
                            CreateErrorLog("SeatNoGenration.txt","SEATNO_GENRATION",$TrackString);
                        }
                    }
                }
            }
        }
        $SqlLockCounter="update counter set CounterLock='0', Counter='$RollCounter' where ExmId='$ExmId' and CounterFor='Exam' and CounterLock!='0' and EmId='-11' limit 1";
    	$ResLockCounter=fexecute($SqlLockCounter);
    }
    elseif(PARAM_CONFIG_MODE=="MUHS")
    {
        $k=5;
        $Lock=rand();

        for($i=0;$i<$k;$i++)
        {
            $SqlLockCounter="update counter set CounterLock='$Lock' where ExmId='$ExmId' and CounterFor='Exam' and CounterLock='0' and EmId='-11' limit 1";
            $ResLockCounter=fexecute($SqlLockCounter);

            $GetLockStat=get_val("select CounterLock from counter where ExmId='$ExmId' and CounterFor='Exam' and CounterLock!='0' and EmId='-11' limit 1","CounterLock");
            if($GetLockStat!=$Lock)
            {
                $k=$k+1;
            }
            elseif($GetLockStat==$Lock)
            {
                $k=0;
                $RollCounter=get_val("select Counter from counter where ExmId='$ExmId' and CounterFor='Exam' and CounterLock!='0' and EmId='-11' limit 1","Counter");
            }
        }

        $SqlSuperFac="SELECT SFacId,SFacCode FROM `CtSuperFaculty` where EntryStat='1'";
        $ResSuperFac=fexecute($SqlSuperFac);
        while($GetAllSuperFaculty=farray_fetch($ResSuperFac))
        {
            extract($GetAllSuperFaculty);
            $SqlGetAllFaculty="select CfFacId from Faculty where EntryStat='1' and SFacId='$SFacId'";
            $ResGetAllFaculty=fexecute($SqlGetAllFaculty);
            while($GetAllFaculty=farray_fetch($ResGetAllFaculty))
            {
                extract($GetAllFaculty);
                $SqlCourseLvl="SELECT LevelId FROM `CtCourseLevel` where EntryStat='E'";
                $ResCourseLvl=fexecute($SqlCourseLvl);
                while($GetCourseLvl=farray_fetch($ResCourseLvl))
                {
                    extract($GetCourseLvl);
                    $SqlCourse="select CfCoId , CoCode,CoSeatNo from Courses where CfFcId='$CfFacId' and EntryStat='1' and CfLevelId='$LevelId' ";
                    $ResCourse=fexecute($SqlCourse);
                    while($GetCourse=farray_fetch($ResCourse))
                    {
                        extract($GetCourse);
                        $SqlBranch="select CfBrId from branch where CfCoId='$CfCoId' and EntryStat='1'";
                        $ResBranch=fexecute($SqlBranch);
                        while($GetBranch=farray_fetch($ResBranch))
                        {
                            extract($GetBranch);
                            $SqlExams="select EmId from Exams where CfBrId='$CfBrId' and EmId='$EmId' and EntryStat='1'";
                            $ResExams=fexecute($SqlExams);
                            while($GetExmas=farray_fetch($ResExams))
                            {
                                extract($GetExmas);
                                $SqlCenter="SELECT distinct `EfCent` FROM `ExamForms` WHERE SnNo='$SnNo' and ExmId='$ExmId' and EfStrId='$CfBrId' and EfEmId='$EmId' and EfRollNo='' and EfCent not in ('','0')  order by EfCent asc ";
                                $ResSqlCenter=fexecute($SqlCenter);
                                while($GetCenter=farray_fetch($ResSqlCenter))
                                {
                                    extract($GetCenter);
                                    $SqlClg="SELECT distinct `EfCgId` FROM `ExamForms` WHERE SnNo='$SnNo' and ExmId='$ExmId' and EfStrId='$CfBrId' and EfEmId='$EmId' and EfRollNo='' and EfCent='$EfCent' order by EfCgId asc ";
                                    $ResSqlClg=fexecute($SqlClg);
                                    while($GetClg=farray_fetch($ResSqlClg))
                                    {
                                        extract($GetClg);
                                        $SqlStudents="select a.EfId, a.EfCgId, b.Name ,a.EfEmSrNo,a.EfRgId from ExamForms as a inner join icrregnforms as b on a.EfRgId=b.RgNo where a.ExmId='$ExmId' and a.EfEmId='$EmId' and a.EfRollNo='' and a.EfCgId='$EfCgId' and a.EfCent='$EfCent' order by b.Name asc "; //and EfPayStat='E'
                                        $ResStudents=fexecute($SqlStudents);
                                        while($GetStudents=farray_fetch($ResStudents))
                                        {
                                            extract($GetStudents);
                                            $RollCounter = sprintf("%05d", $RollCounter);
                                            if($CoSeatNo=='1')//Carry Forward
                                            {
                                                $ChkForEfRollNo =get_val("select EfRollNo from ExamForms where EfRgId='$EfRgId' and EfRollNo!='' and EntryFlag='E' limit 1","EfRollNo");
                                                if(!empty($ChkForEfRollNo))
                                                {
                                                    $NewRollCounter = $ChkForEfRollNo;
                                                }
                                                else
                                                {
                                                    $NewRollCounter = $SFacId.$RollCounter;
                                                    ++$RollCounter;
                                                }
                                            }
                                            elseif($CoSeatNo=='2' )//Do Not Carry Forward
                                            {
                                                $NewRollCounter = $SFacId.$RollCounter;
                                                ++$RollCounter;
                                            }

                                            $SqlUpdateRollNo="update ExamForms set EfRollNo='$NewRollCounter' where EfId='$EfId' limit 1";
                                            $ResUpdateRollNo=fexecute($SqlUpdateRollNo);

                                        }//end students

                                    }//end college

                                }//end center

                            }//end exams
                        }//end branch
                    }//end course
                }//end course level
            }//end faculty

        }//end super faculty

        $SqlLockCounter="update counter set CounterLock='0', Counter='$RollCounter' where ExmId='$ExmId' and CounterFor='Exam' and CounterLock!='0' and EmId='-11' limit 1";
    	$ResLockCounter=fexecute($SqlLockCounter);
    }
    elseif(PARAM_CONFIG_MODE=="MU")
    {
        $k=5;
        $Lock=rand();

        for($i=0;$i<$k;$i++)
        {
            $SqlLockCounter="update counter set CounterLock='$Lock' where ExmId='$ExmId' and CounterFor='Exam' and CounterLock='0' and EmId='-11' limit 1";
            $ResLockCounter=fexecute($SqlLockCounter);

            $GetLockStat=get_val("select CounterLock from counter where ExmId='$ExmId' and CounterFor='Exam' and CounterLock!='0' and EmId='-11' limit 1","CounterLock");
            if($GetLockStat!=$Lock)
            {
                $k=$k+1;
            }
            elseif($GetLockStat==$Lock)
            {
                $k=0;
                $RollCounter=get_val("select Counter from counter where ExmId='$ExmId' and CounterFor='Exam' and CounterLock!='0' and EmId='-11' limit 1","Counter");
            }
        }
        $CoCode=get_val("select EmCoCode from Exams where EmId='$EmId' limit 1","EmCoCode");
        $SqlExamForms="select a.EfId from ExamForms as a inner join icrregnforms as b where a.ExmId='$ExmId' and a.EfEmId='$EmId' and a.EfRgId!='' and a.EfPayStat='E' and a.EfRollNo='' and a.EfCent Not IN ('','0') and a.EfCgId!='0' and a.EfRgId=b.RgNo and a.EfFormNo=b.FormNo order by a.EfCent, a.EfAprEsId, b.Name";
        $ResExamForms=fexecute($SqlExamForms);
        while($GetExamForms=farray_fetch($ResExamForms))
        {
            extract($GetExamForms);
            $RollCounter = sprintf("%05d", $RollCounter);
            $NewGenRollNo=$CoCode.$RollCounter;
            $SqlUpdExmForms="update ExamForms set EfRollNo='$NewGenRollNo' where EfId='$EfId' limit 1";
            $ResUpdExmForms=fexecute($SqlUpdExmForms);
            $RollCounter++;
        }

        $SqlLockCounter="update counter set CounterLock='0', Counter='$RollCounter' where ExmId='$ExmId' and CounterFor='Exam' and CounterLock!='0' and EmId='-11' limit 1";
        $ResLockCounter=fexecute($SqlLockCounter);
    }
    elseif(PARAM_CONFIG_MODE=="SUK")
    {
        $k=5;
        $RecentSnNo=get_val("select max(SnNo) as MaxSnNo from CtAssign_student_th where EntryStat='1' and SnNo<='$SnNo' limit 1","MaxSnNo");
        $RecentExmId=get_val("select max(ExmId) as MaxExmId from CtAssign_student_th where EntryStat='1' and SnNo<='$RecentSnNo' and ExmId<='$ExmId' limit 1","MaxExmId");
        //Query to get all the assigned centers for that session
        $SqlCenters="select distinct(CgId) from CtAssiColgThEx where ExmId='$RecentExmId' and EntryStat='1'";
        $ResCenters=fexecute($SqlCenters);
        while($GetCenters=farray_fetch($ResCenters))
        {
            extract($GetCenters);
            $ArrayOfCenters[]=$CgId;
        }

        $Lock=rand();

        for($i=0;$i<$k;$i++)
        {
            $SqlLockCounter="update counter set CounterLock='$Lock' where ExmId='$ExmId' and CounterFor='Exam' and CounterLock='0' and EmId='-11' limit 1";
            $ResLockCounter=fexecute($SqlLockCounter);

            $GetLockStat=get_val("select CounterLock from counter where ExmId='$ExmId' and CounterFor='Exam' and CounterLock!='0' and EmId='-11' limit 1","CounterLock");
            if($GetLockStat!=$Lock)
            {
                $k=$k+1;
            }
            elseif($GetLockStat==$Lock)
            {
                $k=0;
                $RollCounter=get_val("select Counter from counter where ExmId='$ExmId' and CounterFor='Exam' and CounterLock!='0' and EmId='-11' limit 1","Counter");
            }
        }

        $SqlGetAllFaculty="select CfFacId from Faculty where EntryStat='1'";
        $ResGetAllFaculty=fexecute($SqlGetAllFaculty);
        while($GetAllFaculty=farray_fetch($ResGetAllFaculty))
        {
            extract($GetAllFaculty);
            $SqlCourse="select CfCoId , CoCode from Courses where CfFcId='$CfFacId' and EntryStat='1'";
            $ResCourse=fexecute($SqlCourse);
            while($GetCourse=farray_fetch($ResCourse))
            {
                extract($GetCourse);
                $SqlBranch="select CfBrId from branch where CfCoId='$CfCoId' and EntryStat='1'";
                $ResBranch=fexecute($SqlBranch);
                while($GetBranch=farray_fetch($ResBranch))
                {
                    extract($GetBranch);
                    $SqlExams="select EmId from Exams where CfBrId='$CfBrId' and EmId='$EmId' and EntryStat='1'";

                    $ResExams=fexecute($SqlExams);
                    while($GetExmas=farray_fetch($ResExams))
                    {
                        extract($GetExmas);
                        $SqlStudents="select a.EfId, a.EfCgId, b.Name from ExamForms as a inner join icrregnforms as b on a.EfRgId=b.RgNo where a.ExmId='$ExmId' and a.EfEmId='$EmId' and a.EfRollNo='' order by a.EfCent, a.EfCgId, b.Name"; //and EfPayStat='E'
                        $ResStudents=fexecute($SqlStudents);
                        while($GetStudents=farray_fetch($ResStudents))
                        {
                            extract($GetStudents);
                            ++$RollCounter;

                            //$NewRollCounter = $CoCode.$RollCounter;
                            $NewRollCounter = $RollCounter;

                            $SqlUpdateRollNo="update ExamForms set EfRollNo='$NewRollCounter' where EfId='$EfId' limit 1";
                            $ResUpdateRollNo=fexecute($SqlUpdateRollNo);
                        }
                    }
                }
            }
        }
        $SqlLockCounter="update counter set CounterLock='0', Counter='$RollCounter' where ExmId='$ExmId' and CounterFor='Exam' and CounterLock!='0' and EmId='-11' limit 1";
    	$ResLockCounter=fexecute($SqlLockCounter);
    }
    elseif(PARAM_CONFIG_MODE!="MGM")
    {
        $k=5;
         $RecentSnNo=get_val("select max(SnNo) as MaxSnNo from CtAssign_student_th where EntryStat='1' and SnNo<='$SnNo' limit 1","MaxSnNo");
        $RecentExmId=get_val("select max(ExmId) as MaxExmId from CtAssign_student_th where EntryStat='1' and SnNo<='$RecentSnNo' and ExmId<='$ExmId' limit 1","MaxExmId");
        //Query to get all the assigned centers for that session
        $SqlCenters="select distinct(CgId) from CtAssiColgThEx where ExmId='$RecentExmId' and EntryStat='1'";
        $ResCenters=fexecute($SqlCenters);
        while($GetCenters=farray_fetch($ResCenters))
        {
            extract($GetCenters);
            $ArrayOfCenters[]=$CgId;
        }

        $Lock=rand();

        for($i=0;$i<$k;$i++)
        {
            $SqlLockCounter="update counter set CounterLock='$Lock' where ExmId='$ExmId' and CounterFor='Exam' and CounterLock='0' and EmId='-11' limit 1";
            $ResLockCounter=fexecute($SqlLockCounter);

            $GetLockStat=get_val("select CounterLock from counter where ExmId='$ExmId' and CounterFor='Exam' and CounterLock!='0' and EmId='-11' limit 1","CounterLock");
            if($GetLockStat!=$Lock)
            {
                $k=$k+1;
            }
            elseif($GetLockStat==$Lock)
            {
                $k=0;
                $RollCounter=get_val("select Counter from counter where ExmId='$ExmId' and CounterFor='Exam' and CounterLock!='0' and EmId='-11' limit 1","Counter");
            }
        }

        $SqlGetAllFaculty="select CfFacId from Faculty where EntryStat='1'";
        $ResGetAllFaculty=fexecute($SqlGetAllFaculty);
        while($GetAllFaculty=farray_fetch($ResGetAllFaculty))
        {
            extract($GetAllFaculty);
            $SqlCourse="select CfCoId , CoCode from Courses where CfFcId='$CfFacId' and EntryStat='1'";
            $ResCourse=fexecute($SqlCourse);
            while($GetCourse=farray_fetch($ResCourse))
            {
                extract($GetCourse);
                $SqlBranch="select CfBrId from branch where CfCoId='$CfCoId' and EntryStat='1'";
                $ResBranch=fexecute($SqlBranch);
                while($GetBranch=farray_fetch($ResBranch))
                {
                    extract($GetBranch);
                    $SqlExams="select EmId from Exams where CfBrId='$CfBrId' and EmId='$EmId' and EntryStat='1'";

                    $ResExams=fexecute($SqlExams);
                    while($GetExmas=farray_fetch($ResExams))
                    {
                        extract($GetExmas);
                        $SqlStudents="select a.EfId, a.EfCgId, b.Name from ExamForms as a inner join icrregnforms as b on a.EfRgId=b.RgNo where a.ExmId='$ExmId' and a.EfEmId='$EmId' and a.EfRollNo='' order by a.EfCent, a.EfCgId, b.Name"; //and EfPayStat='E'
                        $ResStudents=fexecute($SqlStudents);
                        while($GetStudents=farray_fetch($ResStudents))
                        {
                            extract($GetStudents);
                            ++$RollCounter;

                            //$NewRollCounter = $CoCode.$RollCounter;
                            $NewRollCounter = $RollCounter;

                            $SqlUpdateRollNo="update ExamForms set EfRollNo='$NewRollCounter' where EfId='$EfId' limit 1";
                            $ResUpdateRollNo=fexecute($SqlUpdateRollNo);
                        }
                    }
                }
            }
        }
        $SqlLockCounter="update counter set CounterLock='0', Counter='$RollCounter' where ExmId='$ExmId' and CounterFor='Exam' and CounterLock!='0' and EmId='-11' limit 1";
    	$ResLockCounter=fexecute($SqlLockCounter);
    }
}

//to get the eligibility on the basis of passing exam value of previous examination
function PassExmDuration($WrkFlwId,$CondId,$SnNo, $ExmId, $sel_course, $sel_branch, $EmId, $CondEmId, $CondCriteria, $CondValue, $Data)
{
    $SnYear=get_val("select SnYear from Sessions where SnNo='$SnNo' limit 1","SnYear");
    $ArrSnYear=explode("-",$SnYear);
    $ChkSumWinStat=get_val("select ExmSeason from CtDefExam where ExmId='$ExmId' limit 1","ExmSeason");
    if($ChkSumWinStat=='1'){ $ExamValue=$ArrSnYear[1].$ChkSumWinStat; $ExamYr=$ArrSnYear[1]; }
    if($ChkSumWinStat=='2'){ $ExamValue=$ArrSnYear[0].$ChkSumWinStat; $ExamYr=$ArrSnYear[0]; }

    $ExmSrNo=GetExmSrNo($ExmId);

    if($CondValue==floor($CondValue))
    {
        $CondExamYr=$ExamYr-$CondValue;
        $CondSumWinStat=$ChkSumWinStat;
    }
    elseif($CondValue-floor($CondValue)==0.5)
    {
        $MinusVal=1+floor($CondValue);
        $CondExamYr=$ExamYr-$MinusVal;
        if($ChkSumWinStat=='1'){ $CondSumWinStat=2; }
        if($ChkSumWinStat=='2'){ $CondSumWinStat=1; }
    }

    if($ChkSumWinStat=='1'){ $CondExamValue=$CondExamYr.$CondSumWinStat; }
    if($ChkSumWinStat=='2'){ $CondExamValue=$CondExamYr.$CondSumWinStat; }

    $GetRecentExmSrNo=get_val("select ExmSrNo from CtExmElgMaster where ExmSrNo<='$ExmSrNo' and EmId='$EmId' and WrkFlwId='$WrkFlwId' order by Id desc limit 1","ExmSrNo");
    $SqlElgCond="select CondId, EmId, EmSrNo, CondEmId, CondEmSrNo, CondCriteria, CondValue from CtExmElgMaster where ExmSrNo='$GetRecentExmSrNo' and EmId='$EmId' and WrkFlwId='$WrkFlwId' and EntryStat='1' and CondId='3' order by CondId limit 1";
    $ResElgCond=fexecute($SqlElgCond);
    while($DataElgCond=farray_fetch($ResElgCond))
    {
        //extract($DataElgCond);
        $AtKtCondValue=$DataElgCond['CondValue'];
        $AtKtCondCrite=$DataElgCond['CondCriteria'];
    }

    $AtKtOperator=get_val("select CdSpFlag from codes where CdId='$AtKtCondCrite' and CdType='OPRTR' limit 1","CdSpFlag");
    $ExmValOperator=get_val("select CdSpFlag from codes where CdId='$CondCriteria' and CdType='OPRTR' limit 1","CdSpFlag");
    $ExmValOperator="<=";

    $ElgId=GetInsStudCndElgParent($WrkFlwId, $SnNo, $ExmId, $EmId, '0');
    foreach($Data as $index => $value)
    {
        $FailSubCount='';
        $CgId=$value['CgId'];
        $FormNo=$value['FormNo'];
        $RgNo=$value['RgNo'];
        $AfId=$value['AfId'];
        $AdmEsId=$value['AdmEsId'];
        //$AdmEsIdArray=array_filter(explode("|",$AdmEsId));

        if($FailSubCount=='')
        {
            $FailSubCount=get_val("select IcrAdmId from IcrAdmForms where RgNo='$RgNo' and EmId='$CondEmId' and ExamValue $ExmValOperator '$CondExamValue' and FailSubCount $AtKtOperator '$AtKtCondValue' order by IcrAdmId desc limit 1","IcrAdmId");
        }
        if($FailSubCount=='')
        {
            $FailSubCount=get_val("select IcrAdmId from IcrAdmForms where RgNo='$RgNo' and EmId='$EmId' and FailSubCount!='0' order by IcrAdmId desc limit 1","IcrAdmId");
        }
        if($FailSubCount=='')
        {
            $FailSubCount=get_val("select EfId from ExamForms where ExmSrNo <= $ExmSrNo and EfRgId='$RgNo' and EfEmId='$CondEmId' and ExmValue $ExmValOperator '$CondExamValue' and EfFailEsCount $AtKtOperator '$AtKtCondValue' order by EfId desc limit 1","EfId");
        }

        if($FailSubCount!='')
        {
            $ElgStat='1';
            //echo "<br>".$RgNo."----->".$ConditionResult."-->". $OperandOne . $Operator . $OperandTwo ."----> ElgStat----->". $ElgStat;
            InsStudCndElgChild($ElgId, $CondId, $CondEmId, $CgId, $AfId, $EfId, $RgNo, $ElgStat,$SaveSub);
        }
    }
}

//function to get the students from ICrRegnForms Table
function GetIcrRegnForms($SnNo,$EmId,$FormStat,$CgId,$ByPassRgNo)
{
    unset($AdmsnElgStud);
	$CondCgId="";
	if($CgId!='')
	{
		$CondCgId=" and CgId='$CgId'";
	}
    $SnSrNo=GetSnSrNo($SnNo);
    $SqlIcrRegnForms="select CgId, BatchNo, FormNo, RgNo, CfCoId, Branch, EmId, Cate from " . TABLE_ICRREGN . " where CfApprovStat='H' and EmId='$EmId' and CfAdmForm='$FormStat' and RgNo NOT IN ( '" . implode($ByPassRgNo, "', '") . "' ) and CfSnSrNo<='$SnSrNo' $CondCgId";
    $ResIcrRegnForms=fexecute($SqlIcrRegnForms);
    while($DataIcrRegnForms=farray_fetch($ResIcrRegnForms))
    {
        extract($DataIcrRegnForms);
        $SetOfData=array("CgId"=>$CgId, "BatchNo"=>$BatchNo,"FormNo"=>$FormNo, "RgNo"=>$RgNo, "CfCoId"=>$CfCoId, "Cate"=>$Cate);
        $AdmsnElgStud[]=$SetOfData;
    }
    return $AdmsnElgStud;
}

//function to get the students who are eligible for admission form
function AdmsnElgStud($SnNo,$EmId,$PassFailStat,$ExmId,$CgId,$WrkFlwId,$ByPassRgNo)
{
    $GetWrkFlwStatus=CheckWrkFlwStat($ExmId,$EmId,$WrkFlwId); // To Check Whether Workflow Is Executed Atleast Once...
    $ApperaAllIfFail=get_val("select EmSpFlag from Exams where EmId='$EmId' and EntryStat='1' limit 1","EmSpFlag");
    unset($AdmsnElgStud);
    $ExmSrNo=GetExmSrNo($ExmId);
	$CondCgId="";
	if($CgId!='')
	{
		$CondCgId=" and CgId='$CgId'";
    }

    if($PassFailStat==''){ $PassFailStat=1; }

    $SqlAdmElgStud="select CgId, FormNo, AfId, RgNo, AdmEsId, AtndEsId, ExmEsId from ". TABLE_ADMFORMS ." where EmId='$EmId' and PassFailStat!='$PassFailStat' and ExmSrNo<='$ExmSrNo' $CondCgId $CondOfRgNo";

    $Result  = fexecute($SqlAdmElgStud);
    $rowcount=mysqli_num_rows($Result);

    $SqlAdmElgStud=$SqlAdmElgStud." and RgNo NOT IN ( '" . implode($ByPassRgNo, "', '") . "' ) limit ".ELG_LIMIT_VALUE;
    $ResAdmElgStud=fexecute($SqlAdmElgStud);
    while($DataAdmElgStud=farray_fetch($ResAdmElgStud))
    {
        extract($DataAdmElgStud);
        if($ApperaAllIfFail=='Y')
        {
            $AtndEsId=$AdmEsId;
            $ExmEsId=$AdmEsId;
        }

        $GetAdmCate=get_val("select Cate from IcrRegnForm " . TABLE_ICRREGN . " where FormNo='$FormNo' limit 1","Cate");
        $AdmsnElgStud[]=array("CgId"=>$CgId, "FormNo"=>$FormNo, "RgNo"=>$RgNo, "AfId"=>$AfId, "AdmEsId"=>$AdmEsId, "AtndEsId"=>$AtndEsId, "ExmEsId"=>$ExmEsId, "Cate"=>$GetAdmCate, "Count"=>$rowcount);
    }
    $AdmsnElgStud[]=array("Count"=>$rowcount);
    return $AdmsnElgStud;
}

//to get the students who filled exam form
function ExmFormElgStud($SnNo,$ExmId,$EmId,$CgId,$ByPassRgNo)
{
    unset($ExmFormElgStud);
	$CondCgId="";
	if($CgId!='')
	{
		$CondCgId=" and EfCgId='$CgId'";
	}
    $GetShId=GetShId($SnNo,$ExmId,$EmId);
    $SqlExmFormElgStud="select EfCgId, EfFormNo, EfRgId, AfId, EfAprEsId, EfCate from ExamForms where EfShId='$GetShId' and EfRollNo!='' and EfRgId NOT IN ( '" . implode($ByPassRgNo, "', '") . "' ) $CondCgId";
    $ResExmFormElgStud=fexecute($SqlExmFormElgStud);
    while($DataExmFormElgStud=farray_fetch($ResExmFormElgStud))
    {
        extract($DataExmFormElgStud);
        $GetAdmCate=get_val("select Cate from IcrRegnForm " . TABLE_ICRREGN . " where FormNo='$FormNo' limit 1","Cate");
        $SetOfData=array("CgId"=>$EfCgId, "FormNo"=>$EfFormNo, "RgNo"=>$EfRgId, "AfId"=>$AfId, "AdmEsId"=>NULL, "AtndEsId"=>NULL, "ExmEsId"=>$EfAprEsId, "Cate"=>$GetAdmCate, "EfCate"=>$EfCate);
        $ExmFormElgStud[]=$SetOfData;
    }
    return $ExmFormElgStud;
}

//function to Check Tution Fees Approval
function TutionFeesApproval($SnNo,$EmId,$AdmsnElgStud,$WrkFlwId,$ExmId,$CondEmId)
{
    $CondId='8';
    $ElgId=GetInsStudCndElgParent($WrkFlwId, $SnNo, $ExmId, $EmId, '0');
    foreach($AdmsnElgStud as $index => $value)
    {
        $CgId=$value['CgId'];
        $FormNo=$value['FormNo'];
        $RgNo=$value['RgNo'];
        $AfId=$value['AfId'];
        $CheckTutionFeeApprov=get_val("select ExmEsId from CtAdmsnForm where RgNo='$RgNo' and EmId='$CondEmId' and TutionFees='1' limit 1","ExmEsId");
        if($CheckTutionFeeApprov!='')
        {
            $SaveSub=$CheckTutionFeeApprov;
            $ElgStat=1;
        }
        else
        {
            $SaveSub='';
            $ElgStat=0;
        }
        InsStudCndElgChild($ElgId, $CondId, $CondEmId, $CgId, $AfId, $EfId, $RgNo, $ElgStat, $SaveSub);
    }
}

//function to Check Thesis Approval
function ThesisApproval($SnNo,$EmId,$AdmsnElgStud,$WrkFlwId,$ExmId,$CondEmId)
{
    $CondId='9';
    $ElgId=GetInsStudCndElgParent($WrkFlwId, $SnNo, $ExmId, $EmId, '0');
    foreach($AdmsnElgStud as $index => $value)
    {
        $CgId=$value['CgId'];
        $FormNo=$value['FormNo'];
        $RgNo=$value['RgNo'];
        $AfId=$value['AfId'];
        $CheckThesisApprov=get_val("select ExmEsId from CtAdmsnForm where RgNo='$RgNo' and EmId='$CondEmId' and ThesisStat='1' limit 1","ExmEsId");
        if($CheckThesisApprov!='')
        {
            $SaveSub=$CheckThesisApprov;
            $ElgStat=1;
        }
        else
        {
            $SaveSub='';
            $ElgStat=0;
        }
        InsStudCndElgChild($ElgId, $CondId, $CondEmId, $CgId, $AfId, $EfId, $RgNo, $ElgStat,$SaveSub);
    }
}

//function to Check Post Graduate Approval
function PostGradApproval($SnNo,$EmId,$AdmsnElgStud,$WrkFlwId,$ExmId,$CondEmId)
{
    $CondId='15';
    $ElgId=GetInsStudCndElgParent($WrkFlwId, $SnNo, $ExmId, $EmId, '0');
    foreach($AdmsnElgStud as $index => $value)
    {
        $CgId=$value['CgId']; 
        $FormNo=$value['FormNo'];
        $RgNo=$value['RgNo'];
        $AfId=$value['AfId'];
        $CheckPostGradApprov = get_val("SELECT ExmEsId FROM CtAdmsnForm WHERE RgNo = '$RgNo' AND EmId = '$CondEmId' AND PstGrdtStat LIKE '%\"Presentation\":1,\"ResearchCourse\":1%' LIMIT 1", 'ExmEsId'); 
        if($CheckPostGradApprov!='')
        {
            $SaveSub=$CheckPostGradApprov;
            $ElgStat=1;
        }
        else
        {
            $SaveSub='';
            $ElgStat=0;
        }
        InsStudCndElgChild($ElgId, $CondId, $CondEmId, $CgId, $AfId, $EfId, $RgNo, $ElgStat,$SaveSub);
    }
}

//function to Check exam form approval
function PreExamFormApproval($SnNo,$EmId,$AdmsnElgStud,$WrkFlwId,$ExmId,$CondEmId)
{
    $SqlExmForm="select RgNo from CtStuWrkFlwElgMaster where ExmId='$ExmId' and EmId='$EmId' and WrkFlwId='3' and ElgStat=1";
    $ResExmForm=fexecute($SqlExmForm);
    while($GetExmForm=farray_fetch($ResExmForm))
    {
        extract($GetExmForm);
        $ArrOfEfRgId[]=$RgNo;
    }

    $CondId='12';
    $ElgId=GetInsStudCndElgParent($WrkFlwId, $SnNo, $ExmId, $EmId, '0');
    $CheckFor="|".$ExmId."=>1|";
    foreach($AdmsnElgStud as $index => $value)
    {
        $CgId=$value['CgId'];
        $FormNo=$value['FormNo'];
        $RgNo=$value['RgNo'];
        $AfId=$value['AfId'];
        if(!in_array($RgNo,$ArrOfEfRgId))
        {
            $CheckThesisApprov=get_val("select ExmEsId from CtAdmsnForm where RgNo='$RgNo' and EmId='$CondEmId' and EfApprovStat like '%$CheckFor%' limit 1","ExmEsId");
            if($CheckThesisApprov!='')
            {
                $SaveSub=$CheckThesisApprov;
                $ElgStat=1;
            }
            else
            {
                $SaveSub='';
                $ElgStat=0;
            }
            InsStudCndElgChild($ElgId, $CondId, $CondEmId, $CgId, $AfId, $EfId, $RgNo, $ElgStat,$SaveSub);
        }
    }
}

function AllowForHalTktElg($SnNo,$EmId,$AdmsnElgStud,$WrkFlwId,$ExmId,$CondEmId)
{
    $ElgId=GetInsStudCndElgParent($WrkFlwId, $SnNo, $ExmId, $EmId, '0');
    $CondId='7';

    foreach($AdmsnElgStud as $SingleAdmsnRecord)
    {
        $CgId=$SingleAdmsnRecord['CgId'];
        $FormNo=$SingleAdmsnRecord['FormNo'];
        $RgNo=$SingleAdmsnRecord['RgNo'];
        $AfId=$SingleAdmsnRecord['AfId'];
        $AdmEsId=$SingleAdmsnRecord['AdmEsId'];
        $AtndEsId=$SingleAdmsnRecord['AtndEsId'];
        $ExmEsId=$SingleAdmsnRecord['ExmEsId'];

        $GetHallTktStat=0;
        $EfPayStat=N;
        $SqlHallTkt="select EfHallTkt, EfAprEsId, EfPayStat from ExamForms where EfRgId='$RgNo' and ExmId='$ExmId' and SnNo='$SnNo' and EfEmId='$CondEmId' and EfRollNo!='' limit 1";
        $ResHallTkt=fexecute($SqlHallTkt);
        while($GetHallTkt=farray_fetch($ResHallTkt))
        {
            $GetHallTktStat=$GetHallTkt['EfHallTkt'];
            $PipeHallTktSub=$GetHallTkt['EfAprEsId'];
            $EfPayStat=$GetHallTkt['EfPayStat'];
        }

        $ElgStat='0';
        if($GetHallTktStat=='1' and $EfPayStat=='E')
        {
            $ElgStat='1';
        }
        InsStudCndElgChild($ElgId, $CondId, $CondEmId, $CgId, $AfId, $EfId, $RgNo, $ElgStat, $PipeHallTktSub);
    }
}

//function to check Attendance criteria of the student (New optimized)
function AttendElgbleStud($sel_session,$EmId,$AdmsnElgStud,$WrkFlwId,$ExmId,$CondEmId,$EmSrNo,$CondEmSrNo)
{
    $CondId='2';
    $ElgId=GetInsStudCndElgParent($WrkFlwId, $sel_session, $ExmId, $EmId, '0');
    $ExmSrNo=GetExmSrNo($ExmId);
    $AllEsId=GetEsId($CondEmId,"");

    unset($HeadsType);
    unset($HeadEsIds);
    unset($HeadAssesVal);
    unset($AttendCritComb);

    $RecentExmId=get_val("select ExmId from CtAttendMaster where EmId='$CondEmId' and ExmSrNo<='$ExmSrNo' order by AtndId desc limit 1","ExmId");

    //bringing attendnace criteria
    $SqlAttendHead="select AssesCrit, AssesVal, EsId from CtAttendMaster where ExmId='$RecentExmId' and EmId='$CondEmId' and EsId IN ( '" . implode($AllEsId, "', '") . "') and AssesCrit Not IN ('IA','IA-TH','IA-PR')";
    $ResAttendHead=fexecute($SqlAttendHead);
    while($DataAttendHead=farray_fetch($ResAttendHead))
    {
        extract($DataAttendHead);
        $HeadsType[]=$AssesCrit;
        $HeadEsIds[]=$EsId;
        $HeadAssesVal[]=$AssesVal;
        $AttendCritComb[]=$EsId.'_'.$AssesCrit;
    }

    foreach($AdmsnElgStud as $index => $value)
    {
        $CgId=$value['CgId'];
        $FormNo=$value['FormNo'];
        $RgNo=$value['RgNo'];
        $AfId=$value['AfId'];
        unset($EsIdArray);

        //if conditional exam and appearing exam is not same
        if($EmSrNo>$CondEmSrNo)
        {
            $AtndEsId=get_val("select AdmEsId from CtAdmsnForm where RgNo='$RgNo' and EmId='$CondEmId' limit 1","AdmEsId");
        }
        else
        {
            $AtndEsId=get_val("select ExmEsId from CtAdmsnForm where RgNo='$RgNo' and EmId='$CondEmId' limit 1","ExmEsId");
        }

        if($AtndEsId=='')
        {
            $AtndEsId=get_val("select AdmEsId from CtAdmsnForm where RgNo='$RgNo' and EmId='$CondEmId' limit 1","AdmEsId");
        }

        $EsIdArray=array_filter(explode("|",$AtndEsId));
        unset($DistEsIds);
        unset($AtndId);
        unset($EsIds);
        unset($AllSubArray);
        unset($AlreadyChecked);

        unset($NotElgSub);
        unset($ElgSub);
        array_unshift($AllSubArray,"ABC");
        $NotElgSub[]="ABC";
        $ElgSub[]="ABC";
        $DontAllowForExmForm="0";

        $SqlAtnd="select AtndId, AtndPrcnt, AtndFlag, EsId, EsThPr from CtStuAtendMaster where ExmSrNo<='$ExmSrNo' and EmId='$CondEmId' and EsId IN ( '" . implode($EsIdArray, "', '") . "') and EsThPr IN ( '" . implode($HeadsType, "', '") . "') and RgNo='$RgNo' and EntryFlag='E' order by AtndId desc";
        $ResAtnd=fexecute($SqlAtnd);
        while($DataAtnd=farray_fetch($ResAtnd))
        {
            extract($DataAtnd);
            if(in_array($EsId.'_'.$EsThPr,$AttendCritComb) and !in_array($EsId.'_'.$EsThPr,$AlreadyChecked) and $AtndId!='')
            {
                $AllSubArray[]=$EsId;
                $SearchPos=array_search($EsId.'_'.$EsThPr,$AttendCritComb);
                $HeadsTypeSingle=$HeadsType[$SearchPos];
                $HeadsAssesVal=$HeadAssesVal[$SearchPos];
                $AlreadyChecked[]=$EsId.'_'.$EsThPr;

                if($HeadsAssesVal>$AtndPrcnt and $AtndId!='')
                {
                    $NotElgSub[]=$EsId;
                }

                if($AtndFlag=='' and $AtndId=='' and $HeadsAssesVal > 0)
                {
                    $DontAllowForExmForm="1";
                    $NotAllowedRgNo[]=$RgNo;
                }
            }
        }

        if(in_array('0',$HeadAssesVal))
        {
            foreach($HeadAssesVal as $ZeroIndex => $SingleAssesValueZero)
            {
                if(in_array($HeadEsIds[$ZeroIndex],$EsIdArray) and $SingleAssesValueZero=='0')
                {
                    $AllSubArray[]=$HeadEsIds[$ZeroIndex];
                }
            }
        }

        if(sizeof(array_filter(array_unique($AllSubArray)))!=sizeof(array_filter(array_unique($EsIdArray))))
        {
            $DontAllowForExmForm="1";
            $NotAllowedRgNo[]=$RgNo;
        }

        unset($result);
        unset($SaveSub);
        $AllSubArray=array_unique($AllSubArray);
        $NotElgSub=array_unique($NotElgSub);
        $result=array_diff($AllSubArray,$NotElgSub);
        if(empty($result))
        {
            $result=0;
            $ElgStat=0;
        }
        else
        {
            $SaveSub="|".implode("|",$result)."|";
            $ElgStat='1';
        }

        if($DontAllowForExmForm!='1' and $RgNo!='')
        {
            //echo "<br>".$RgNo."--->".$AfId."--->".$SaveSub;
            InsStudCndElgChild($ElgId, $CondId, $CondEmId, $CgId, $AfId, $EfId, $RgNo, $ElgStat, $SaveSub);
        }
    }
    return $NotAllowedRgNo;
}

//function to insert into final eligibility table
function FinalElgStud($WrkFlwId, $SnNo, $ExmId, $EmId, $AdmsnRes, $ArrIgnoreRgNo)
{
    //to bring all the subjects belonging to that exam
    $AllSubjectsArr=GetEsId($EmId,$Format);

    //to get the eligibiltiy conditions details assigned to that workflow
    $ElgCondArray=GetElgCondList($ExmId,$EmId,$WrkFlwId);
    $NoOfConditions=sizeof($ElgCondArray);
    $ElgId=GetInsStudCndElgParent($WrkFlwId, $SnNo, $ExmId, $EmId, $WrkFlwId);

    if($WrkFlwId!='2')
    {
        $SqlMustPass="select EsId, EsMustPassEsId from ExamSub where EsEmId='$EmId' and EsType='S' and EntryStat='1' and EsMustPassEsId!=''";
        $ResMustPass=fexecute($SqlMustPass);
        while($GetMustPass=farray_fetch($ResMustPass))
        {
            extract($GetMustPass);
            $ArrOfMustPassId[$EsId]=$EsMustPassEsId;
        }
    }
    //if no condtions are assigned
    if(sizeof($ElgCondArray)==0 and $WrkFlwId!='2')
    {
        foreach($AdmsnRes as $index => $value)
        {
            $CgId=$value['CgId'];
            $FormNo=$value['FormNo'];
            $RgNo=$value['RgNo'];
            $AfId=$value['AfId'];
            $EfId=$value['EfId'];
            $GetExtra1Col=$EfAprEsId=$value['ExmEsId'];
            $StudFail="False";

            $ChkDupAdmsn='';
            if($WrkFlwId=='2')
            {
                $ChkDupAdmsn=get_val("select PassFailStat from CtAdmsnForm where RgNo='$RgNo' and EmId='$EmId' limit 1","PassFailStat");
            }

            $SqlChkEntry=get_val("select ElgId from CtStuWrkFlwElgMaster where WrkFlwId='$WrkFlwId' and SnNo='$SnNo' and ExmId='$ExmId'  and StudCate='R' and EmId='$EmId' and CgId='$CgId' and AfId='$AfId' and RgNo='$RgNo'  and Extra1='$GetExtra1Col' order by ElgId desc limit 1","ElgId");
            $FormStat=get_val("select FormStat from CtStuWrkFlwElgMaster where WrkFlwId='$WrkFlwId' and SnNo='$SnNo' and ExmId='$ExmId'  and StudCate='R' and EmId='$EmId' and CgId='$CgId' and RgNo='$RgNo' order by ElgId desc limit 1","FormStat");

            if($FormStat==0 and $WrkFlwId==2){
                $SqlDelElgRecord="delete from CtStuWrkFlwElgMaster where WrkFlwId='$WrkFlwId' and SnNo='$SnNo' and ExmId='$ExmId' and EmId='$EmId' and CgId='$CgId' and RgNo='$RgNo' and FormStat=0 order by ElgId desc limit 1";
                $ResDelElgRecord=fexecute($SqlDelElgRecord);
            }

            if($FormStat!='1' and $ChkDupAdmsn=='')
            {
                if($StudFail!="True" and $SqlChkEntry=='')
                {
                    date_default_timezone_set('Asia/Kolkata');
                    $EntryTime=date('Y-m-d h:i:s');

                    echo $SqlStuWrkFlwElg="insert into `CtStuWrkFlwElgMaster` (`WrkFlwId`, `SnNo`, `ExmId`, `EmId`, `CgId`, `AfId`, `EfId`, `RgNo`, `ElgStat`, `Extra1`, `EntryTime`) VALUES ('$WrkFlwId', '$SnNo', '$ExmId', '$EmId', '$CgId', '$AfId', '$EfId', '$RgNo', '1', '$GetExtra1Col', '$EntryTime')";

            echo "from four";

                    $ResStuWrkFlwElg=fexecute($SqlStuWrkFlwElg);
                }
            }
            elseif($FormStat!='1' and $ChkDupAdmsn=='' and $WrkFlwId==2)
            {
                if($StudFail=="True" and $SqlChkEntry=='')
                {
                    date_default_timezone_set('Asia/Kolkata');
                    $EntryTime=date('Y-m-d h:i:s');

                    echo $SqlStuWrkFlwElg="insert into `CtStuWrkFlwElgMaster` (`WrkFlwId`, `SnNo`, `ExmId`, `EmId`, `CgId`, `AfId`, `EfId`, `RgNo`, `ElgStat`, `Extra1`, `EntryTime`) VALUES ('$WrkFlwId', '$SnNo', '$ExmId', '$EmId', '$CgId', '$AfId', '$EfId', '$RgNo', '0', '$GetExtra1Col', '$EntryTime')";
            echo "from five";

                    $ResStuWrkFlwElg=fexecute($SqlStuWrkFlwElg);
                }
            }
        }
    }
    elseif(sizeof($ElgCondArray)>0)
    {
        //student multidimensional array
        foreach($AdmsnRes as $index => $value)
        {
            if(!in_array($value['RgNo'],$ArrIgnoreRgNo))
            {
                $CgId=$value['CgId'];
                $FormNo=$value['FormNo'];
                $RgNo=$value['RgNo'];
                $AfId=$value['AfId'];
                $EfId=$value['EfId'];
                unset($StudFail);

                unset($AllElgSubArray);
                unset($AllElgSubArray1);

                //eligibility conditions multidimensional array
                foreach($ElgCondArray as $SinlgeValues)
                {
                    $SingleElgCond=$SinlgeValues['CondId'];
                    $EmId=$SinlgeValues['EmId'];
                    $EmSrNo=$SinlgeValues['EmSrNo'];
                    $CondEmId=$SinlgeValues['CondEmId'];
                    $CondEmSrNo=$SinlgeValues['CondEmSrNo'];

                    $ElgCondArrayPro[]=$CondId;
                    $GetCondStat='0';
                    $SqlElgStud="select ElgStat as GetCondStat, Extra1 as GetExtra12 from CtStuCondElgEntry where ElgId='$ElgId' and CondId='$SingleElgCond' and CondEmId='$CondEmId' and RgNo='$RgNo' order by Id desc limit 1";
                    $ResElgStud=fexecute($SqlElgStud);
                    $GetElgStud=farray_fetch($ResElgStud);
                    extract($GetElgStud);
                    //check the subjects condition is exam and conditional exam is same
                    if($EmSrNo==$CondEmSrNo)
                    {
                        if($GetCondStat!='1')
                        {
                            $StudFail="True";
                        }
                        else
                        {
                            $GetExtra1=$GetExtra12;
                        }
                    }
                    //if conditional exam is previous exam then bring the subjects from current data
                    else
                    {
                        if($GetCondStat!='1')
                        {
                            $StudFail="True";
                        }
                        else
                        {
                            $GetExtra1=$value['ExmEsId'];
                        }
                    }

                    $AllElgSubArray1=explode("|",$GetExtra1);

                    foreach( $AllElgSubArray1 as $SingleKey)
                    {
                        $AllElgSubArray[]=$SingleKey;
                    }
                }

                $AllElgSubArray=array_filter($AllElgSubArray);
                $ElgSubCount = array_count_values($AllElgSubArray);

                unset($GetExtra1ColArr);
                foreach($AllSubjectsArr as $AllSubjectsSingle)
                {
                    //to check that subject occured same times as the number of conditions
                    if($NoOfConditions==$ElgSubCount[$AllSubjectsSingle])
                    {
                        $GetExtra1ColArr[]=$AllSubjectsSingle;
                    }
                }

                if(sizeof($ArrOfMustPassId)>0)
                {
                    foreach($ArrOfMustPassId as $MainEsId => $MustPassEsId)
                    {
                        $RemoveThisSubject="False";
                        if(in_array($MainEsId,$GetExtra1ColArr))
                        {
                            $ArrOfCheckSubjects=array_filter(explode("|",$MustPassEsId));
                            foreach($ArrOfCheckSubjects as $SingleMustPass)
                            {
                                if(!in_array($SingleMustPass,$GetExtra1ColArr) and $RemoveThisSubject=='False')
                                {
                                    $RemoveThisSubject="True";
                                    $key = array_search($MainEsId, $GetExtra1ColArr);
                                    if ($key !== false)
                                    {
                                        unset($GetExtra1ColArr[$key]);
                                    }
                                }
                            }
                        }
                    }
                }

                $GetExtra1Col="|".implode('|',$GetExtra1ColArr)."|";

                if($GetExtra1Col=='||'){$GetExtra1Col='';}

                $ChkDupAdmsn='';
                if($WrkFlwId=='2')
                {
                    $ChkDupAdmsn=get_val("select PassFailStat from CtAdmsnForm where RgNo='$RgNo' and EmId='$EmId' limit 1","PassFailStat");
                }

                $SqlChkEntry=get_val("select ElgId from CtStuWrkFlwElgMaster where WrkFlwId='$WrkFlwId' and SnNo='$SnNo' and ExmId='$ExmId' and EmId='$EmId' and CgId='$CgId' and RgNo='$RgNo' and ElgStat=1 order by ElgId desc limit 1","ElgId");

                if($WrkFlwId==2){
                    $SqlDelElgRecord="delete from CtStuWrkFlwElgMaster where WrkFlwId='$WrkFlwId' and SnNo='$SnNo' and ExmId='$ExmId' and EmId='$EmId' and CgId='$CgId' and RgNo='$RgNo' order by ElgId desc limit 1";
                    $ResDelElgRecord=fexecute($SqlDelElgRecord);
                }

                if($SqlChkEntry=='' and $RgNo!='' and $StudFail!='True')
                {
                    date_default_timezone_set('Asia/Kolkata');
                    $EntryTime=date('Y-m-d h:i:s');

                    echo $SqlStuWrkFlwElg="insert into `CtStuWrkFlwElgMaster` (`WrkFlwId`, `SnNo`, `ExmId`, `EmId`, `CgId`, `AfId`, `EfId`, `RgNo`, `ElgStat`, `Extra1`, `EntryTime`) VALUES ('$WrkFlwId', '$SnNo', '$ExmId', '$EmId', '$CgId', '$AfId', '$EfId', '$RgNo', '1', '$GetExtra1Col', '$EntryTime')";
            echo "from six";

                    $ResStuWrkFlwElg=fexecute($SqlStuWrkFlwElg);
                }elseif($WrkFlwId==2){
                    date_default_timezone_set('Asia/Kolkata');
                    $EntryTime=date('Y-m-d h:i:s');

                    echo $SqlStuWrkFlwElg="insert into `CtStuWrkFlwElgMaster` (`WrkFlwId`, `SnNo`, `ExmId`, `EmId`, `CgId`, `AfId`, `EfId`, `RgNo`, `ElgStat`, `Extra1`, `EntryTime`) VALUES ('$WrkFlwId', '$SnNo', '$ExmId', '$EmId', '$CgId', '$AfId', '$EfId', '$RgNo', '0', '$GetExtra1Col', '$EntryTime')";
            echo "from seven";

                    $ResStuWrkFlwElg=fexecute($SqlStuWrkFlwElg);
                }
            }
        }
    }

    $GetWrkFlwStatus=CheckWrkFlwStat($ExmId,$EmId,$WrkFlwId); // To Check Whether Workflow Is Executed Atleast Once...
    if(OPT_WORKFLOW_PROCESS==1 and  $GetWrkFlwStatus!='')
    {
        foreach($AdmsnRes as $index => $value)
        {
            $RgNo=$value['RgNo'];
            $UpdateChngMarkTrack="update CtChngMarkTrack set ResProStat='1', ResProCnt=ResProCnt+1 where WrkFlwId='$WrkFlwId' and ExmId='$ExmId' and EmId='$EmId' and RgNo='$RgNo' limit 1";
            $ResultChngMarkTrack=fexecute($UpdateChngMarkTrack);
        }
    }
}

//Function To Fetch Single Row Data From CtStuWrkFlwElgMaster...
function GetWrkFlwElgStud($ElgId, $Limit)
{
    unset($WrkFlwElgStud);
    if($Limit=="1")
    {
        $Condition=" where ElgId='$ElgId' limit 1";
    }
    $SqlCtStuWrkFlwElgMaster="select  * from ". TABLE_STUWRKFLWELGMASTER ." $Condition";
    $ResCtStuWrkFlwElgMaster=fexecute($SqlCtStuWrkFlwElgMaster);
    while($DataCtStuWrkFlwElgMaster=farray_fetch($ResCtStuWrkFlwElgMaster))
    {
        extract($DataCtStuWrkFlwElgMaster);
        $SetOfData=array("SnNo"=>$SnNo, "ExmId"=>$ExmId, "EmId"=>$EmId, "CgId"=>$CgId, "AfId"=>$AfId, "RgNo"=>$RgNo, "Extra1"=>$Extra1);
        $WrkFlwElgStud[]=$SetOfData;
    }
    return $WrkFlwElgStud;
}

//function to generate mark sheet sr no.
function MarkSheetSrNo($SnNo,$ExmId,$sel_course,$EmId,$RgNo)
{
    //if(PARAM_CONFIG_MODE=="KKSU")
    {
        $k=5;
        $Lock=rand();

        $SnYear=get_val("select SnYear from Sessions where SnNo='$SnNo' limit 1","SnYear");
        $AcadYear=substr($SnYear,0,-5);

        for($i=0;$i<$k;$i++)
        {
            $SqlLockCounter="update counter set CounterLock='$Lock' where CSnNo='$SnNo' and CounterFor='MarkSrNo' and CounterLock='0' and EmId='-11' limit 1";
            $ResLockCounter=fexecute($SqlLockCounter);

            $GetLockStat=get_val("select CounterLock from counter where CSnNo='$SnNo' and CounterFor='MarkSrNo' and CounterLock!='0' and EmId='-11' limit 1","CounterLock");
            if($GetLockStat!=$Lock)
            {
                $k=$k+1;
            }
            elseif($GetLockStat==$Lock)
            {
                $k=0;
                $MarkSheetCounter=get_val("select Counter from counter where CSnNo='$SnNo' and CounterFor='MarkSrNo' and CounterLock!='0' and EmId='-11' limit 1","Counter");
            }
        }

        $SqlExams="select EmId from Exams where EmId='$EmId' and EntryStat='1'";
        $ResExams=fexecute($SqlExams);
        while($GetExmas=farray_fetch($ResExams))
        {
            extract($GetExmas);
            if($RgNo=='')
            {
                $SqlStudents="select EfId, EfCgCode from ExamForms where ExmId='$ExmId' and EfEmId='$EmId' and EfRollNo!='' and (EfStateNo='' or EfStateNo='0') order by EfId";
            }
            elseif($RgNo!='')
            {
                $SqlStudents="select EfId, EfCgCode, EfStateNo from ExamForms where ExmId='$ExmId' and EfEmId='$EmId' and EfRgId='$RgNo' and EfStateNoStatus='1' order by EfId";
            }
            $ResStudents=fexecute($SqlStudents);
            while($GetStudents=farray_fetch($ResStudents))
            {
                extract($GetStudents);
                if(PARAM_CONFIG_MODE=="KKSU")
                {
                    $paddedNum = sprintf("%05d", $MarkSheetCounter);
                    $EfStateNoNew = $paddedNum;
                }
                else
                {
                    $paddedNum = sprintf("%05d", $MarkSheetCounter);
                    $EfStateNoNew = $EfCgCode.$AcadYear.$paddedNum;
                }

                if($RgNo=='')
                {
                    $EfStateNoNew="|".$EfStateNoNew."|";
                }
                elseif($RgNo!='')
                {
                    $EfStateNoNew=$EfStateNo.$EfStateNoNew."|";
                    $UpdCond=", EfStateNoStatus='0'";
                }

                $SqlUpdateRollNo="update ExamForms set EfStateNo='$EfStateNoNew' $UpdCond where EfId='$EfId' limit 1";
                $ResUpdateRollNo=fexecute($SqlUpdateRollNo);
                ++$MarkSheetCounter;
            }
        }

        $SqlLockCounter="update counter set CounterLock='0', Counter='$MarkSheetCounter' where CSnNo='$SnNo' and CounterFor='MarkSrNo' and CounterLock!='0' and EmId='-11' limit 1";
    	$ResLockCounter=fexecute($SqlLockCounter);
    }
}

//function to fetch the grade point master
function GradePointMaster($CfFcId,$CfCoId,$CfBrId,$EmId)
{
    $GradeType='1';
    unset($ArrGradePointMaster);
    //To Fetch Grade Point Rules From GradePointMaster...
    $SqlCodes="select CdId from codes where CdType='LvlMaster' order by CdSeq";
    $ResCodes=fexecute($SqlCodes);
    while($DataCodes=farray_fetch($ResCodes))
    {
        $ArrLevelMaster[]=$DataCodes['CdId'];
    }

    foreach($ArrLevelMaster as $LevelMaster)
    {
        if($LevelMaster=='1')
        {
            $Condition=" and FcId='$CfFcId'";
            $ArrExmSrNo[]=get_val("select ExmSrNo from GradePointMaster where LevelMaster='$LevelMaster' and EntryStat='1' $Condition and GradeType='$GradeType' order by GradeId desc limit 1","ExmSrNo");
            //echo "<br>select ExmSrNo from GradePointMaster where LevelMaster='$LevelMaster' and EntryStat='1' $Condition order by GradeId desc limit 1";
        }
        elseif($LevelMaster=='2')
        {
            $Condition=" and FcId='$CfFcId' and CrId='$CfCoId'";
            $ArrExmSrNo[]=get_val("select ExmSrNo from GradePointMaster where LevelMaster='$LevelMaster' and EntryStat='1' $Condition and GradeType='$GradeType' order by GradeId desc limit 1","ExmSrNo");
            //echo "<br>select ExmSrNo from GradePointMaster where LevelMaster='$LevelMaster' and EntryStat='1' $Condition order by GradeId desc limit 1";
        }
        elseif($LevelMaster=='3')
        {
            $Condition=" and FcId='$CfFcId' and CrId='$CfCoId' and BrId='$CfBrId'";
            $ArrExmSrNo[]=get_val("select ExmSrNo from GradePointMaster where LevelMaster='$LevelMaster' and EntryStat='1' $Condition and GradeType='$GradeType' order by GradeId desc limit 1","ExmSrNo");
            //echo "<br>select ExmSrNo from GradePointMaster where LevelMaster='$LevelMaster' and EntryStat='1' $Condition order by GradeId desc limit 1";
        }
        elseif($LevelMaster=='4')
        {
            $Condition=" and FcId='$CfFcId' and CrId='$CfCoId' and BrId='$CfBrId' and EmId='$EmId'";
            $ArrExmSrNo[]=get_val("select ExmSrNo from GradePointMaster where LevelMaster='$LevelMaster' and EntryStat='1' $Condition and GradeType='$GradeType' order by GradeId desc limit 1","ExmSrNo");
            //echo "<br>select ExmSrNo from GradePointMaster where LevelMaster='$LevelMaster' and EntryStat='1' $Condition order by GradeId desc limit 1";
        }
    }
    $Condition="";

    //if(PARAM_CONFIG_MODE=='KKSU' or PARAM_CONFIG_MODE=='HBSU' or PARAM_CONFIG_MODE=='MUHS' or PARAM_CONFIG_MODE=='MU')
    {
        unset($ArrExmSrNo);
        $Condition=" and FcId='$CfFcId' and CrId='$CfCoId'";
        $FLevelMaster='2';
        $FExmSrNo=get_val("select ExmSrNo from GradePointMaster where LevelMaster='2' and EntryStat='1' $Condition and GradeType='$GradeType' order by GradeId desc limit 1","ExmSrNo");
    }
    // else
    // {
    //     $ArrMaxValIndex = array_keys($ArrExmSrNo, max($ArrExmSrNo));
    //     $MaxValIndex=$ArrMaxValIndex[0];

    //     $FLevelMaster=$ArrLevelMaster[$MaxValIndex];
    //     $FExmSrNo=$ArrExmSrNo[$MaxValIndex];
    // }


    unset($ArrGradePointMaster);
    $SqlGradePointMaster="select SnNo, ExmId, GradeId, LevelMaster, MarksFrom, MarksTo, GradePoints, GradeName, GradeDesc from GradePointMaster where LevelMaster='$FLevelMaster' and ExmSrNo='$FExmSrNo' $Condition and GradeType='$GradeType'  and EntryStat='1' order by GradePoints desc";
    $ResGradePointMaster=fexecute($SqlGradePointMaster);
    while($DataGradePointMaster=farray_fetch($ResGradePointMaster))
    {
        extract($DataGradePointMaster);
        $ArrGradePointMaster[]=array("GradeId"=>$GradeId, "LevelMaster"=>$LevelMaster, "MarksFrom"=>$MarksFrom, "MarksTo"=>$MarksTo, "GradePoints"=>$GradePoints, "GradeName"=>$GradeName, "GradeDesc"=>$GradeDesc, "ExmId"=>$ExmId, "SnNo"=>$SnNo);
    }
    return $ArrGradePointMaster;
}


//function to fetch the grade point master
function CgpaGradePointMaster($CfFcId,$CfCoId,$CfBrId,$EmId)
{
    $GradeType='2';
    unset($ArrGradePointMaster);
    //To Fetch Grade Point Rules From GradePointMaster...
    $SqlCodes="select CdId from codes where CdType='LvlMaster' order by CdSeq";
    $ResCodes=fexecute($SqlCodes);
    while($DataCodes=farray_fetch($ResCodes))
    {
        $ArrLevelMaster[]=$DataCodes['CdId'];
    }

    foreach($ArrLevelMaster as $LevelMaster)
    {
        if($LevelMaster=='1')
        {
            $Condition=" and FcId='$CfFcId'";
            $ArrExmSrNo[]=get_val("select ExmSrNo from GradePointMaster where LevelMaster='$LevelMaster' and EntryStat='1' $Condition and GradeType='$GradeType' order by GradeId desc limit 1","ExmSrNo");
            //echo "<br>select ExmSrNo from GradePointMaster where LevelMaster='$LevelMaster' and EntryStat='1' $Condition order by GradeId desc limit 1";
        }
        elseif($LevelMaster=='2')
        {
            $Condition=" and FcId='$CfFcId' and CrId='$CfCoId'";
            $ArrExmSrNo[]=get_val("select ExmSrNo from GradePointMaster where LevelMaster='$LevelMaster' and EntryStat='1' $Condition and GradeType='$GradeType' order by GradeId desc limit 1","ExmSrNo");
            //echo "<br>select ExmSrNo from GradePointMaster where LevelMaster='$LevelMaster' and EntryStat='1' $Condition order by GradeId desc limit 1";
        }
        elseif($LevelMaster=='3')
        {
            $Condition=" and FcId='$CfFcId' and CrId='$CfCoId' and BrId='$CfBrId'";
            $ArrExmSrNo[]=get_val("select ExmSrNo from GradePointMaster where LevelMaster='$LevelMaster' and EntryStat='1' $Condition and GradeType='$GradeType' order by GradeId desc limit 1","ExmSrNo");
            //echo "<br>select ExmSrNo from GradePointMaster where LevelMaster='$LevelMaster' and EntryStat='1' $Condition order by GradeId desc limit 1";
        }
        elseif($LevelMaster=='4')
        {
            $Condition=" and FcId='$CfFcId' and CrId='$CfCoId' and BrId='$CfBrId' and EmId='$EmId'";
            $ArrExmSrNo[]=get_val("select ExmSrNo from GradePointMaster where LevelMaster='$LevelMaster' and EntryStat='1' $Condition and GradeType='$GradeType' order by GradeId desc limit 1","ExmSrNo");
            //echo "<br>select ExmSrNo from GradePointMaster where LevelMaster='$LevelMaster' and EntryStat='1' $Condition order by GradeId desc limit 1";
        }
    }
    $Condition="";
    if(1==1)
    {
        unset($ArrExmSrNo);
        $Condition=" and FcId='$CfFcId' and CrId='$CfCoId'";
        $FLevelMaster='2';
        $FExmSrNo=get_val("select ExmSrNo from GradePointMaster where LevelMaster='2' and EntryStat='1' $Condition and GradeType='$GradeType' order by GradeId desc limit 1","ExmSrNo");
    }
    else
    {
        $ArrMaxValIndex = array_keys($ArrExmSrNo, max($ArrExmSrNo));
        $MaxValIndex=$ArrMaxValIndex[0];
        $FLevelMaster=$ArrLevelMaster[$MaxValIndex];
        $FExmSrNo=$ArrExmSrNo[$MaxValIndex];
    }


    unset($ArrGradePointMaster);
    $SqlGradePointMaster="select GradeId, LevelMaster, MarksFrom, MarksTo, GradePoints, GradeName, GradeDesc from GradePointMaster where LevelMaster='$FLevelMaster' and ExmSrNo='$FExmSrNo' $Condition and GradeType='$GradeType'  and EntryStat='1'  order by MarksTo desc";
    $ResGradePointMaster=fexecute($SqlGradePointMaster);
    while($DataGradePointMaster=farray_fetch($ResGradePointMaster))
    {
        extract($DataGradePointMaster);
        $ArrGradePointMaster[]=array("GradeId"=>$GradeId, "LevelMaster"=>$LevelMaster, "MarksFrom"=>$MarksFrom, "MarksTo"=>$MarksTo, "GradePoints"=>$GradePoints, "GradeName"=>$GradeName, "GradeDesc"=>$GradeDesc);
    }
    return $ArrGradePointMaster;
}



//function to check Internal assessment of the student
function IAElgStud($SnNo,$EmId,$AdmsnElgStud,$WrkFlwId,$ExmId,$CondEmId,$EmSrNo,$CondEmSrNo)
{
    $ElgId=GetInsStudCndElgParent($WrkFlwId, $SnNo, $ExmId, $EmId, '0');
    $CondId='4';
    $SnSrNo=GetSnSrNo($SnNo);
    $EsIdForIA=GetEsId($CondEmId,$Format);
    $ExmSrNo=GetExmSrNo($ExmId);
    $RecentExmId=get_val("select ExmId from CtAttendMaster where EmId='$CondEmId' and ExmSrNo<='$ExmSrNo' order by AtndId desc limit 1","ExmId");

    //bringing heads for which attendance is entered
    $SqlAttendHead="select EsId, AssesCrit, AssesVal from CtAttendMaster where ExmId='$RecentExmId' and EmId='$CondEmId' and EsId IN ( '" . implode($EsIdForIA, "', '") . "') and AssesCrit IN ('IA','IA-TH','IA-PR')";
    $ResAttendHead=fexecute($SqlAttendHead);
    while($DataAttendHead=farray_fetch($ResAttendHead))
    {
        extract($DataAttendHead);
        $ArrOfEsId[]=$EsId;
        if($AssesCrit=='IA-TH')
        {
            $IntEsId=get_val("select EsId from ExamSub where EsParent='$EsId' and EsType='E' and EsThPr='IN' and EntryStat='1' limit 1","EsId");
            $IntEsIdTh=get_val("select EsId from ExamSub where EsParent='$IntEsId' and EsType='H' and EsThPr='TH' and EntryStat='1' limit 1","EsId");
            $IAEsId[]=$IntEsIdTh;
            $ChildEsIdArr[]=GetChildEsId($IntEsIdTh,"|");
            $HeadsType[]=$AssesCrit;
            $HeadAssesVal[]=$AssesVal;
        }
        elseif($AssesCrit=='IA-PR')
        {
            $IntEsId=get_val("select EsId from ExamSub where EsParent='$EsId' and EsType='E' and EsThPr='IN' and EntryStat='1' limit 1","EsId");
            $IntEsIdPr=get_val("select EsId from ExamSub where EsParent='$IntEsId' and EsType='H' and EsThPr='PR' and EntryStat='1' limit 1","EsId");
            $IAEsId[]=$IntEsIdPr;
            $ChildEsIdArr[]=GetChildEsId($IntEsIdPr,"|");
            $HeadsType[]=$AssesCrit;
            $HeadAssesVal[]=$AssesVal;
        }
        elseif($AssesCrit=='IA')
        {
            $IntEsId=get_val("select EsId from ExamSub where EsParent='$EsId' and EsType='E' and EsThPr='IN' and EntryStat='1' limit 1","EsId");
            $IAEsId[]=$IntEsId;
            $ChildEsIdArr[]=GetChildEsId($IntEsId,"|");
            $HeadsType[]=$AssesCrit;
            $HeadAssesVal[]=$AssesVal;
        }
    }

    foreach($AdmsnElgStud as $SingleAdmsnRecord)
    {
        $CgId=$SingleAdmsnRecord['CgId'];
        $FormNo=$SingleAdmsnRecord['FormNo'];
        $RgNo=$SingleAdmsnRecord['RgNo'];
        $AfId=$SingleAdmsnRecord['AfId'];
        unset($ArryOfHallTktSub);
        unset($ArrOfNotEligibleSubjects);
        unset($AlreadyCheckedChildEsId);
        unset($ArrLookUpEsId);

        if($EmSrNo>$CondEmSrNo)
        {
            $AtndEsId=get_val("select AdmEsId from CtAdmsnForm where RgNo='$RgNo' and EmId='$CondEmId' limit 1","AdmEsId");
        }
        else
        {
            $AtndEsId=get_val("select ExmEsId from CtAdmsnForm where RgNo='$RgNo' and EmId='$CondEmId' limit 1","ExmEsId");
        }

        //if he is passsed in all the attendance subjects then go for examination subjects
        if($AtndEsId=='')
        {
            $AtndEsId=get_val("select ExmEsId from CtAdmsnForm where RgNo='$RgNo' and EmId='$CondEmId' limit 1","ExmEsId");
        }

        //if he is passed in all examination subjects then go for admission subjects
        if($AtndEsId=='')
        {
            $AtndEsId=get_val("select AdmEsId from CtAdmsnForm where RgNo='$RgNo' and EmId='$CondEmId' limit 1","AdmEsId");
        }

        //echo "<br>".$CondId."--->".$RgNo."--->".$AtndEsId;
        $ExmEsIdArray=array_filter(explode('|',$AtndEsId));
        $DontAllowForExmForm="0";
        $SqlGetDetails="select MarksId, EsId, ChildEsId, PassFailStat, ObtMarks, Grace, MaxMarks from CtStuMarksMaster where SnSrNo<='$SnSrNo' and ExmSrNo<='$ExmSrNo' and EmId='$CondEmId' and EsId IN ( '" . implode($ExmEsIdArray, "', '") . "') and ChildEsId IN ( '" . implode($ChildEsIdArr, "', '") . "') and EntryFlag='E' and RgNo='$RgNo' and ObtMarks!='-12' order by MarksId desc";
        $ResGetDetails=fexecute($SqlGetDetails);
        while($FetchDetails=farray_fetch($ResGetDetails))
        {

            $MarksId=$FetchDetails['MarksId'];
            $PassFailStat=$FetchDetails['PassFailStat'];
            $ObtMarks=$FetchDetails['ObtMarks'];
            $Grace=$FetchDetails['Grace'];
            $MaxMarks=$FetchDetails['MaxMarks'];
            $CheckForEachSubject=$FetchDetails['EsId'];
            $ChildEsId=$FetchDetails['ChildEsId'];
            $ArrLookUpEsId[]=$CheckForEachSubject;
            if(in_array($ChildEsId,$ChildEsIdArr) and !in_array($ChildEsId,$AlreadyCheckedChildEsId))
            {
                $Index=array_search($ChildEsId,$ChildEsIdArr);
                $AutoEsIds=$IAEsId[$Index];
                $AutoHeadType=$HeadsType[$Index];
                $ThresholdValue=$AutoAssesVal=$HeadAssesVal[$Index];

                $AlreadyCheckedChildEsId[]=$ChildEsId;
                if($ThresholdValue!="" and $AutoEsIds!="" and $MarksId!='')
                {
                    $MarksThreshold=($MaxMarks*$ThresholdValue)/100;
                    $FinMarks=$ObtMarks;
                    if($FinMarks>=$MarksThreshold and $ObtMarks!='')
                    {
                        $ArryOfHallTktSub[]=$CheckForEachSubject;
                    }
                    else
                    {
                        $ArrOfNotEligibleSubjects[]=$CheckForEachSubject;
                    }
                }
                elseif($ThresholdValue=="" or $AutoEsIds=="")
                {
                    $ArryOfHallTktSub[]=$CheckForEachSubject;
                }
                elseif($MarksId=='' and $ThresholdValue!="")
                {
                    $DontAllowForExmForm="1";
                    $NotAllowedRgNo[]=$RgNo;
                }
            }
        }

        if(in_array('0',$HeadAssesVal))
        {
            foreach($HeadAssesVal as $ZeroIndex => $SingleAssesValueZero)
            {
                if(in_array($ArrOfEsId[$ZeroIndex],$ExmEsIdArray) and $SingleAssesValueZero=='0')
                {
                    $ArryOfHallTktSub[]=$ArrOfEsId[$ZeroIndex];
                    $ArrLookUpEsId[]=$ArrOfEsId[$ZeroIndex];
                }
            }
        }

        unset($ArrOfEligibleSubjects);
        foreach($ExmEsIdArray as $SingleExmEsId)
        {
            if(!in_array($SingleExmEsId,$ArrOfNotEligibleSubjects) and !in_array($SingleExmEsId,$ArrOfEligibleSubjects))
            {
                $ArrOfEligibleSubjects[]=$SingleExmEsId;
            }
        }

        if(sizeof(array_filter(array_unique($ArrLookUpEsId)))!=sizeof(array_filter(array_unique($ExmEsIdArray))))
        {
            $DontAllowForExmForm="1";
            $NotAllowedRgNo[]=$RgNo;
        }

        unset($PipeHallTktSub);
        $ElgStat='0';
        $ArrOfEligibleSubjects=array_filter(array_unique($ArrOfEligibleSubjects));
        if(sizeof($ArrOfEligibleSubjects)!==0)
        {
            $PipeHallTktSub="|".implode("|",$ArrOfEligibleSubjects)."|";
            $ElgStat='1';
        }

        if($DontAllowForExmForm!="1" and $RgNo!='')
        {
            //echo "<br>".$CondId."--->".$RgNo."--->".$PipeHallTktSub;
            InsStudCndElgChild($ElgId, $CondId, $CondEmId, $CgId, $AfId, $EfId, $RgNo, $ElgStat, $PipeHallTktSub);
        }
    }
    return $NotAllowedRgNo;
}

//function to club the head of marks
function MarksCalculationNew($SnNo,$SnSrNo,$ExmId,$ExmSrNo,$EmId,$EsId,$EndOfSeq,$ChildEsId,$RgNo,$AfId,$EfId,$CgId,$CurrentTime,$EntryUser,$GroupMasters,$Mode,$ArrayOfSubIntExtId)
{
    if($EntryUser=="")
    {
        $EntryUser="-3";
    }

    $ArrOfChildEsId=array_filter(explode("|",$ChildEsId));
    $SizeOfChildEsIdArray=sizeof($ArrOfChildEsId);
    $EsParent=$ArrOfChildEsId[$SizeOfChildEsIdArray-1];

    //creation of sessional array to reduce the fetching of ChildEsId for each time
    $ArrOfReuseChildEsId=$_SESSION['ArrOfReuseChildEsId'];
    if($ArrOfReuseChildEsId[$EsParent]=='')
    {
        $InsertMarksFor=GetChildEsId($EsParent);
        $ArrOfReuseChildEsId[$EsParent]=$InsertMarksFor;
        $_SESSION['ArrOfReuseChildEsId']=$ArrOfReuseChildEsId;
    }
    else{
        $InsertMarksFor=$ArrOfReuseChildEsId[$EsParent];
    }

    //fetching id of subject EsType=S
    $MainEsId=$ArrOfChildEsId[1];

    //reusing passing criteria stored in session variables
    $ArrOfParentData=$_SESSION['ArrOfParentData'];
    if($ArrOfParentData[$EsParent]=='')
    {
        //fetching pass marks, max marks of parent
        $SqlPassFailEsId="select EsType, EsPassMarks, EsMaxMarks from ExamSub where EsId='$EsParent' and EsEmId='$EmId'  and EntryStat='1' limit 1";
        $ResPassFailEsId=fexecute($SqlPassFailEsId);
        $GetPassFailEsId=farray_fetch($ResPassFailEsId);
        extract($GetPassFailEsId);

        $ArrOfParentData[$EsParent]=array("EsType"=>$EsType,"EsPassMarks"=>$EsPassMarks,"EsMaxMarks"=>$EsMaxMarks);
        $_SESSION['ArrOfParentData']=$ArrOfParentData;
    }
    else{
        $FinalArrayOfParentData=$ArrOfParentData[$EsParent];
        $EsType=$FinalArrayOfParentData['EsType'];
        $EsPassMarks=$FinalArrayOfParentData['EsPassMarks'];
        $EsMaxMarks=$FinalArrayOfParentData['EsMaxMarks'];
    }

    if($SizeOfChildEsIdArray!=1)
    {
        //fetching all the parallel childs of respective parent, to
        $SqlAllChilds="select EsId as ChildEsId, EsMaxMarks as ChildEsMaxMarks, EsPassMarks as ChildEsPassMarks from ExamSub where EsEmId=$EmId and EsPSubId=$MainEsId and EsParent=$EsParent and EntryStat=1";
        $ResAllChilds=fexecute($SqlAllChilds);
        while($GetAllChilds=farray_fetch($ResAllChilds))
        {
            extract($GetAllChilds);
            $ArrOfChildAutoId[]=$ChildEsId;

            //creation of sessional array to reduce the fetching of ChildEsId for each time
            $ArrOfReuseChildEsId=$_SESSION['ArrOfReuseChildEsId'];
            if($ArrOfReuseChildEsId[$ChildEsId]=='')
            {
                $ArrOfReuseChildEsId[$ChildEsId]=GetChildEsId($ChildEsId);
                $_SESSION['ArrOfReuseChildEsId']=$ArrOfReuseChildEsId;
                $ArrOfChildChildEsId[]=$ArrOfReuseChildEsId[$ChildEsId];
            }
            else{
                $ArrOfChildChildEsId[]=$ArrOfReuseChildEsId[$ChildEsId];
            }


            $ArrOfChildEsMaxMarks[]=$ChildEsMaxMarks;
            $ArrOfChildEsPassMarks[]=$ChildEsPassMarks;
        }

        if(MARKS_FAIL_LEVEL=='HEAD')
        {
            $SubCond="SnSrNo<='$SnSrNo' and ExmSrNo<='$ExmSrNo' and";
        }
        elseif(MARKS_FAIL_LEVEL=='SUBJECT')
        {
            $SubCond="SnSrNo='$SnSrNo' and ExmSrNo='$ExmSrNo' and";
        }

        $SqlGetDetails="select ObtMarks, PassFailStat, TObtMarks, Grace, TGrace, ThfMarks, TPassFailStat, SGrace, ExmSrNo as MarksExmSrNo, ChildEsId from CtStuMarksMaster where $SubCond EmId=$EmId and EsId=$MainEsId and ChildEsId IN ( '" . implode($ArrOfChildChildEsId, "', '") . "' ) and EntryFlag='E' and RgNo='$RgNo' order by MarksId desc";
        $ResGetDetails=fexecute($SqlGetDetails);
        while($FetchDetails=farray_fetch($ResGetDetails))
        {
            $MarksChildEsId=$FetchDetails['ChildEsId'];
            if(!in_array($MarksChildEsId,$ArrOfMarksChildEsId))
            {
                $MarksExmSrNo=$FetchDetails['MarksExmSrNo'];
                if($Mode!='U')
                {
                    $PassFailStat=$FetchDetails['PassFailStat'];
                }
                elseif($Mode=='U')
                {
                    $PassFailStat=$FetchDetails['TPassFailStat'];
                }

                if(($MarksExmSrNo<$ExmSrNo and $PassFailStat=='1' and MARKS_FAIL_LEVEL=='HEAD') or $MarksExmSrNo==$ExmSrNo)
                {
                    $ArrOfMarksChildEsId[]=$MarksChildEsId;
                    if($Mode!='U')
                    {
                        $GetMarks[]=$FetchDetails['ObtMarks'];
                        $GetGrace[]=$FetchDetails['Grace'];
                        $GetPassFailStat[]=$PassFailStat;
                        $GetThfMarks[]=$FetchDetails['ThfMarks'];
                        $GetSGrace[]=$FetchDetails['SGrace'];
                    }
                    elseif($Mode=='U')
                    {
                        $GetMarks[]=$FetchDetails['TObtMarks'];
                        $GetGrace[]=$FetchDetails['TGrace'];
                        $GetPassFailStat[]=$PassFailStat;
                        $GetThfMarks[]=$FetchDetails['ThfMarks'];
                        $GetSGrace[]=$FetchDetails['SGrace'];
                    }
                }
            }
        }
        $GetMarks=array_filter($GetMarks,'strlen');
        $GetPassFailStat=array_filter($GetPassFailStat,'strlen');

        if(sizeof($GetMarks)==sizeof($ArrOfChildChildEsId))
        {
            //if student is absent in child then he must be shown as absent in parent also...
            $SizeOfAbsentHeads=sizeof(array_unique($GetMarks));
            if(min($GetMarks)>=0)
            {
                $TotMarks=array_sum($GetMarks)+array_sum($GetGrace)+array_sum($GetThfMarks);
            }
            elseif($SizeOfAbsentHeads=='1' and min($GetMarks)<0)
            {
                $TotMarks=min($GetMarks);
            }
            elseif(min($GetMarks)<0 and CLUB_MARKS_IF_ABSENT=='False')
            {
                $TotMarks=min($GetMarks);
            }
            elseif(min($GetMarks)<0 and CLUB_MARKS_IF_ABSENT=='True')
            {
                foreach($GetMarks as $MarksIndex => $SingleGetMarks)
                {
                    if($SingleGetMarks>=0)
                    {
                        $TotMarks=$TotMarks+$SingleGetMarks+$GetGrace[$MarksIndex]+$GetThfMarks[$MarksIndex];
                    }
                }
            }

            $PassFailStat=1;
            if($EsPassMarks>0 and $TotMarks>0)
            {
                $TotMarks=round($TotMarks);
            }

            if($TotMarks<$EsPassMarks)
            {
                $PassFailStat=0;
            }
            elseif(in_array('0',$GetPassFailStat))
            {
                $PassFailStat=0;
            }

            if($Mode!='U'){ $Mode='I'; }
            if($Mode=='I')
            {
                //Function To Insert Student Marks...
                $ResInsCtStuMarkEntry=InsertMarks($SnNo, $SnSrNo, $ExmId, $ExmSrNo, $EmId, $EsId, $InsertMarksFor, $ChildSeq, $CgId, $RgNo, $AfId, $EfId, $TotMarks, $EsPassMarks, $EsMaxMarks, $TotGrace, $PassFailStat, $EntryUser, $CurrentTime);
            }

            if($EsType=='E')
            {
                $ArrGrpTPassFailStat=MultiGrpCalculation($Mode,$SnNo,$SnSrNo,$ExmId,$ExmSrNo,$EmId,$EsId,$RgNo,$AfId,$CgId,$CurrentTime,$GroupMasters,$ArrayOfSubIntExtId);
            }

            //If mode is update then subject level marks is updated if the grace is applicable to group. Hence to update it after the group calculation it is written below
            if($Mode=='U')
            {
                //Function To Update Student Marks...
                $UpdateCtStuMarkEntry=UpdateMarks($ExmId, $ExmSrNo, $EmId, $EsId, $InsertMarksFor, $ChildSeq, $RgNo, $AfId, $EfId, $TotMarks, '', $PassFailStat);
            }

            //recursive function call
            //this function is for insert and update the marks, mode is set in the last parameter of function I = Insert / U = Update
            if($EsType!='S')
            {
                MarksCalculation($SnNo,$SnSrNo,$ExmId,$ExmSrNo,$EmId,$EsId,$EsParent,$InsertMarksFor,$RgNo,$AfId,$EfId,$CgId,$CurrentTime,$EntryUser,$GroupMasters,$Mode,$ArrayOfSubIntExtId);
            }
        }
    }
    else
    {
        if(in_array('0',$ArrGrpTPassFailStat))
        {
            $SqlCtStuMarksMaster1="update CtStuMarksMaster set PassFailStat='0', TPassFailStat='0', PPassFailStat='0' where ExmId='$ExmId' and EmId='$EmId' and EsId='$EsId' and ChildEsId='|$EsId|' and RgNo='$RgNo' limit 1";
            $ResCtStuMarksMaster1=fexecute($SqlCtStuMarksMaster1);
        }
    }
}

//function to club the head of marks
function MarksCalculation($SnNo,$SnSrNo,$ExmId,$ExmSrNo,$EmId,$EsId,$EndOfSeq,$ChildEsId,$RgNo,$AfId,$EfId,$CgId,$CurrentTime,$EntryUser,$GroupMasters,$Mode,$ArrayOfSubIntExtId)
{
    if($EntryUser=="")
    {
        $EntryUser="-3";
    }
    //query to get parent id, so we can find out all the parallel childs
    $SqlChildDetails="select EsParent, EsType, EsThPr from ExamSub where EsId='$EndOfSeq' and EsEmId='$EmId' and EsPSubId='$EsId' and EntryStat='1' limit 1";
    $ResChildDetails=fexecute($SqlChildDetails);
    $DataChildDetails=farray_fetch($ResChildDetails);
    extract($DataChildDetails);

    if($EsType!='S')
    {
        //query to find out count of parallel id, so that we can check for may many heads marks should be entered
        $GetParallelId=get_val("select count(EsId) as ParallelChilds from ExamSub where EsParent='$EsParent' and EsEmId='$EmId' and EsPSubId='$EsId' and EntryStat='1' limit 1","ParallelChilds");

        //qyery to get the ids of all the parallel childs, to fetch the marks and calculate the total
        $InsertMarksFor=GetChildEsId($EsParent);
        $SqlAllParallel="select EsId from ExamSub where EsEmId='$EmId' and EsPSubId='$EsId' and EsParent='$EsParent' and EntryStat='1'";
        $ResAllParallel=fexecute($SqlAllParallel);
        unset($GetPassFailStat);
        unset($GetMarks);
        while($GetAllParallel=farray_fetch($ResAllParallel))
        {
            $ParaEsId=$GetAllParallel['EsId'];
            $ParChildEsId=GetChildEsId($ParaEsId);

            if(MARKS_FAIL_LEVEL=='HEAD')
            {
                $SubCond="SnSrNo<='$SnSrNo' and ExmSrNo<='$ExmSrNo' and";
            }
            elseif(MARKS_FAIL_LEVEL=='SUBJECT')
            {
                $SubCond="SnSrNo='$SnSrNo' and ExmSrNo='$ExmSrNo' and";
            }

            $SqlGetDetails="select ObtMarks, PassFailStat, TObtMarks, Grace, TGrace, ThfMarks, TPassFailStat, SGrace, ExmSrNo as MarksExmSrNo from CtStuMarksMaster where $SubCond EmId='$EmId' and EsId='$EsId' and ChildEsId='$ParChildEsId' and EntryFlag='E' and RgNo='$RgNo' order by MarksId desc limit 1";
            $ResGetDetails=fexecute($SqlGetDetails);
            $FetchDetails=farray_fetch($ResGetDetails);
            $MarksExmSrNo=$FetchDetails['MarksExmSrNo'];
            if($Mode!='U')
            {
                $PassFailStat=$FetchDetails['PassFailStat'];
            }
            elseif($Mode=='U')
            {
                $PassFailStat=$FetchDetails['TPassFailStat'];
            }

            if(($MarksExmSrNo<$ExmSrNo and $PassFailStat=='1' and MARKS_FAIL_LEVEL=='HEAD') or $MarksExmSrNo==$ExmSrNo)
            {
                //if mode is insert then marks fetched from permanent columns else in case of result processing they are fetched from temporary columns
                if($Mode!='U')
                {
                    $GetMarks[]=$FetchDetails['ObtMarks'];
                    $GetGrace[]=$FetchDetails['Grace'];
                    $GetPassFailStat[]=$PassFailStat;
                    $GetThfMarks[]=0;
                    $GetSGrace[]=$FetchDetails['SGrace'];
                }
                elseif($Mode=='U')
                {
                    $GetMarks[]=$FetchDetails['TObtMarks'];
                    $GetGrace[]=$FetchDetails['TGrace'];
                    $GetPassFailStat[]=$PassFailStat;
                    $GetThfMarks[]=0;
                    $GetSGrace[]=$FetchDetails['SGrace'];
                }
                $GetMarks=array_filter($GetMarks,'strlen');
                $GetPassFailStat=array_filter($GetPassFailStat,'strlen');
            }
        }

        //condtiotion to check whether marks entry is done for all or not, so that we can calculate the total and save it for the parent id
        if(sizeof($GetMarks)==$GetParallelId)
        {
            //if student is absent in child then he must be shown as absent in parent also...
            $SizeOfAbsentHeads=sizeof(array_unique($GetMarks));
            if(min($GetMarks)>=0)
            {
                $TotMarks=array_sum($GetMarks)+array_sum($GetGrace)+array_sum($GetThfMarks);
            }
            elseif($SizeOfAbsentHeads=='1' and min($GetMarks)<0)
            {
                $TotMarks=min($GetMarks);
            }
            elseif(min($GetMarks)<0 and CLUB_MARKS_IF_ABSENT=='False')
            {
                $TotMarks=min($GetMarks);
            }
            elseif(min($GetMarks)<0 and CLUB_MARKS_IF_ABSENT=='True')
            {
                foreach($GetMarks as $MarksIndex => $SingleGetMarks)
                {
                    if($SingleGetMarks>=0)
                    {
                        $TotMarks=$TotMarks+$SingleGetMarks+$GetGrace[$MarksIndex]+$GetThfMarks[$MarksIndex];
                    }
                }
            }

            $SqlPassFailEsId="select EsPassMarks, EsMaxMarks from ExamSub where EsId='$EsParent' and EsEmId='$EmId'  and EntryStat='1' limit 1";
            $ResPassFailEsId=fexecute($SqlPassFailEsId);
            $GetPassFailEsId=farray_fetch($ResPassFailEsId);
            extract($GetPassFailEsId);

            $PassFailStat=1;
            if($EsPassMarks>0 and $TotMarks>0)
            {
                $TotMarks=round($TotMarks);
            }

            if($TotMarks<$EsPassMarks)
            {
                $PassFailStat=0;
            }
            elseif(in_array('0',$GetPassFailStat))
            {
                $PassFailStat=0;
            }

            // I = Insert / U = Update
            if($Mode!='U'){ $Mode='I'; }
            //if($Mode=='U'){ $PassFailStat='1'; }
            if($EsType=='E')
            {
                //GrpTotCalculation($SnNo,$ExmId,$ExmSrNo,$EmId,$EsId,$RgNo,$AfId,$CgId,$CurrentTime);
                $ArrGrpTPassFailStat=MultiGrpCalculation($Mode,$SnNo,$SnSrNo,$ExmId,$ExmSrNo,$EmId,$EsId,$RgNo,$AfId,$CgId,$CurrentTime,$GroupMasters,$ArrayOfSubIntExtId);
            }

            if($Mode=='I')
            {
                //Function To Insert Student Marks...
                $ResInsCtStuMarkEntry=InsertMarks($SnNo, $SnSrNo, $ExmId, $ExmSrNo, $EmId, $EsId, $InsertMarksFor, $ChildSeq, $CgId, $RgNo, $AfId, $EfId, $TotMarks, $EsPassMarks, $EsMaxMarks, $TotGrace, $PassFailStat, $EntryUser, $CurrentTime);
            }

            //If mode is update then subject level marks is updated if the grace is applicable to group. Hence to update it after the group calculation it is written below
            if($Mode=='U')
            {
                //Function To Update Student Marks...
                $UpdateCtStuMarkEntry=UpdateMarks($ExmId, $ExmSrNo, $EmId, $EsId, $InsertMarksFor, $ChildSeq, $RgNo, $AfId, $EfId, $TotMarks, '', $PassFailStat);
            }

            //recursive function call
            //this function is for insert and update the marks, mode is set in the last parameter of function I = Insert / U = Update
            if($EsType!='E' and $EsType!='S')
            {
                MarksCalculation($SnNo,$SnSrNo,$ExmId,$ExmSrNo,$EmId,$EsId,$EsParent,$InsertMarksFor,$RgNo,$AfId,$EfId,$CgId,$CurrentTime,$EntryUser,$GroupMasters,$Mode,$ArrayOfSubIntExtId);
            }
        }
    }

    if($EsType=='E')
    {
        if(in_array('0',$ArrGrpTPassFailStat))
        {
            $SqlCtStuMarksMaster1="update CtStuMarksMaster set PassFailStat='0', TPassFailStat='0', PPassFailStat='0' where ExmId='$ExmId' and EmId='$EmId' and EsId='$EsId' and ChildEsId='|$EsId|' and RgNo='$RgNo' limit 1";
            $ResCtStuMarksMaster1=fexecute($SqlCtStuMarksMaster1);
        }
    }
     //code to update Nursing Marks (new scenario 28-10-24)
     if($sel_faculty == 11){
        $testingQuery = "SELECT Id FROM `CtGroupMaster` WHERE `EmId` = '$EmId' AND EsId='$EsId'";
        $ResTesting=fexecute($testingQuery);
        while($Datatesting=farray_fetch($ResTesting))
        {
            $testing[] = $Datatesting['Id'];
        }
        if(!empty($testing)){
            $CustomSubjectTotal = "SELECT ObtMarks FROM `CtStuMarksMaster` WHERE  ChildEsId='G' AND ChildSeq IN  ( '" . implode($testing, "', '") . "' ) AND `RgNo`=$RgNo";
            $ResSubjectTotal = fexecute($CustomSubjectTotal);
            unset($getgroupedArray);
            while($marksArray=farray_fetch($ResSubjectTotal))
            {
                $getgroupedArray[] = $marksArray['ObtMarks'];
            }
            $customTotMark = (array_sum($getgroupedArray));
            // $SqlUpdateMarks="update CtStuMarksMaster set ObtMarks='$customTotMark' where ChildEsId='|$EsId|' and RgNo='$RgNo' limit 1";
            $SqlUpdateMarks="update CtStuMarksMaster set ObtMarks='$customTotMark', PObtMarks='$customTotMark'  where ChildEsId='|$sel_subject|' and RgNo='$RgNo' limit 1";
            $ResUpdtTotlMarks=fexecute($SqlUpdateMarks);
        }
    }
}

function UpdateSubjectStatus($SnNo,$SnSrNo,$ExmId,$ExmSrNo,$EmId,$EsId,$RgNo,$AfId,$EfId,$GroupMaster)
{
    if($GroupMaster!='NA')
    {
        //group various parameters separated by usign #GroupMaster# separator
        $ImplodedArray=explode('#GroupMaster#',$GroupMaster);

        //single group separated by using #G# separator
        $ArrayOfGrpId=explode("#G#",$ImplodedArray[0]);
        $ArrayOfSubEsId=explode("#G#",$ImplodedArray[5]);
    }

    //group marks calculation loop
    unset($ArrGrpTGrace);
    unset($ArrGrpTPassFailStat);
    foreach($ArrayOfGrpId as $GroupIndex => $GroupId)
    {
        $MatchingArray=explode("*",$ArrayOfSubEsId[$GroupIndex]);
        if(in_array($EsId,$MatchingArray)) //$GroupId
        {
            $GetGrpDetails="select TGrace, TPassFailStat from CtStuMarksMaster where ExmId='$ExmId' and EmId='$EmId' and EsId='-11' and ChildEsId='G' and ChildSeq='$GroupId' and RgNo='$RgNo' and AfId='$AfId' order by MarksId desc limit 1";
            $ResGrpDetails=fexecute($GetGrpDetails);
            $DataGrpDetails=farray_fetch($ResGrpDetails);
            $ArrGrpTGrace[]=$DataGrpDetails['TGrace'];
            $ArrGrpTPassFailStat[]=$DataGrpDetails['TPassFailStat'];
        }
    }

    if(!in_array("0",$ArrGrpTPassFailStat))
    {
        $TotObtMarks=get_val("select TObtMarks from CtStuMarksMaster where ExmId='$ExmId' and EmId='$EmId' and EsId='$EsId' and ChildEsId='|$EsId|' and RgNo='$RgNo' and AfId='$AfId' order by MarksId desc limit 1 ","TObtMarks");
        $TotalGroupGrace=array_sum($ArrGrpTGrace);
        $TotObtMarks=$TotObtMarks+$TotalGroupGrace;

        //$TotObtMarks=round($TotObtMarks);
        //If Candidate Is Failed In Subject Level Group Then To Update His Pass Fail Status At Subject Total In CtStuMarksMaster
        $UpdFinalPassFail="update CtStuMarksMaster set TObtMarks='$TotObtMarks', TPassFailStat='1' where ExmId='$ExmId' and EmId='$EmId' and EsId='$EsId' and ChildEsId='|$EsId|' and RgNo='$RgNo' and AfId='$AfId' order by MarksId desc limit 1";
        $ResFinalPassFail=fexecute($UpdFinalPassFail);
    }
}

//function to get the group master related to that ExmId & EmId
function GroupDetails($SnNo,$ExmId,$ExmSrNo,$EmId)
{
    unset($ImplodedGroupMaster);
    $SnSrNo=GetSnSrNo($SnNo);
    $ExmSrNo=GetExmSrNo($ExmId);
    //query to fetch all the groups and details related to that exam
    $GetRecentExmId=get_val("select ExmId from CtGroupMaster where ExmSrNo<='$ExmSrNo' and EmId='$EmId' and EntryStat='1' order by Id desc limit 1","ExmId");

    //query to fetch all the groups (Single Subject Level / Multiple Subject Level) related to that exam
    $SqlGetGroups="select Id, EsMinMarks, EsMaxMarks from CtGroupMaster where EmId='$EmId' and ExmId='$GetRecentExmId'  and EntryStat='1'"; // and EsId='$EsId'
    $ResGetGroups=fexecute($SqlGetGroups);
    while($DataGetGroups=farray_fetch($ResGetGroups))
    {
        $Count++;
        extract($DataGetGroups);
        $ArrayOfGrpId[]=$Id;
        $ArrayOfEsMinMarks[]=$EsMinMarks;
        $ArrayOfEsMaxMarks[]=$EsMaxMarks;

        unset($MultipleHeadId);
        unset($MultipleChildEsId);
        unset($MultipleSubEsId);

        //query to get the marks entry head details related to that group
        $SqlGroupHeads="select HeadId from CtGroupDetails where GroupId='$Id' and EntryStat='1'";
        $ResGroupHeads=fexecute($SqlGroupHeads);
        while($GetGroupHeads=farray_fetch($ResGroupHeads))
        {
            unset($ArrSubEsId);
            extract($GetGroupHeads);
            $MultipleHeadId[]=$HeadId;
            $MultipleChildEsId[]=$ChildEsId=GetChildEsId($HeadId);
            $ArrSubEsId=array_filter(explode('|',$ChildEsId));
            $MultipleSubEsId[]=$ArrSubEsId[1];
        }
        //*--->Single group heads separated by * separator
        $ArrayOfHeadId[]=implode("*",$MultipleHeadId);
        $ArrayOfChildEsId[]=implode("*",$MultipleChildEsId);
        $ArrayOfSubEsId[]=implode("*",$MultipleSubEsId);
    }

    //#G#--->Single group details separated by this separator
    $ImplodedArray[]=implode("#G#",$ArrayOfGrpId);
    $ImplodedArray[]=implode("#G#",$ArrayOfEsMinMarks);
    $ImplodedArray[]=implode("#G#",$ArrayOfEsMaxMarks);
    $ImplodedArray[]=implode("#G#",$ArrayOfHeadId);
    $ImplodedArray[]=implode("#G#",$ArrayOfChildEsId);
    $ImplodedArray[]=implode("#G#",$ArrayOfSubEsId);

    if($Count!=0)
    {
        //#GroupMaster#--->All groups deifferent paramenters separated by this separator
        $ImplodedGroupMaster=implode('#GroupMaster#',$ImplodedArray);
    }
    else {
        $ImplodedGroupMaster="NA";
    }
    return $ImplodedGroupMaster;
}

//totaling of multiple subject groupings
function MultiGrpCalculation($Mode,$SnNo,$SnSrNo,$ExmId,$ExmSrNo,$EmId,$EsId,$RgNo,$AfId,$CgId,$CurrentTime,$GroupMaster,$ArrayOfSubIntExtId)
{
    if($GroupMaster!='NA')
    {
        //group various parameters separated by usign #GroupMaster# separator
        $ImplodedArray=explode('#GroupMaster#',$GroupMaster);

        //single group separated by using #G# separator
        $ArrayOfGrpId=explode("#G#",$ImplodedArray[0]);
        $ArrayOfEsMinMarks=explode("#G#",$ImplodedArray[1]);
        $ArrayOfEsMaxMarks=explode("#G#",$ImplodedArray[2]);
        $ArrayOfHeadId=explode("#G#",$ImplodedArray[3]);
        $ArrayOfChildEsId=explode("#G#",$ImplodedArray[4]);
        $ArrayOfSubEsId=explode("#G#",$ImplodedArray[5]);
    }

    //group marks calculation loop
    unset($ArrGrpTPassFailStat);
    foreach($ArrayOfGrpId as $GroupIndex => $GroupId)
    {
        $MatchingArray=explode("*",$ArrayOfSubEsId[$GroupIndex]);
        if(in_array($EsId,$MatchingArray)) //$GroupId
        {
            $GroupPassMarks=$ArrayOfEsMinMarks[$GroupIndex];
            $GroupTotlMarks=$ArrayOfEsMaxMarks[$GroupIndex];
            $GroupHeadIds=$ArrayOfHeadId[$GroupIndex];
            $GroupChildEsIds=$ArrayOfChildEsId[$GroupIndex];
            $GroupSubEsIds=$ArrayOfSubEsId[$GroupIndex];

            unset($ArrayOfHeadIds);
            unset($ArrayOfChildEsIds);
            unset($ArrayOfSubEsIds);
            unset($InsertMarksArray);
            unset($UpdateMarksArray);
            unset($TGraceMarksArray);
            $FinalMarks=0;
            $ExecuteQuery='True'; // If Marks Entry Is Not Done For Any Head Under The Group, Then Do Not Insert / Update Group Marks...
            $ArrayOfHeadIds=explode("*",$GroupHeadIds);
            $ArrayOfChildEsIds=explode("*",$GroupChildEsIds);
            $ArrayOfSubEsIds=array_unique(explode("*",$GroupSubEsIds));

            foreach($ArrayOfHeadIds as $GroupHeadIndex => $GroupHeadId)
            {
                $MarksId='';
                $ObtMarks='';
                $Grace='';
                $TObtMarks='';
                $TGrace='';
                $GroupChildEsId=$ArrayOfChildEsIds[$GroupHeadIndex];

                $SqlGetHeadDetails="select MarksId, ObtMarks, Grace, TObtMarks, SGrace, ThfMarks, TGrace from CtStuMarksMaster where ExmSrNo='$ExmSrNo' and EmId='$EmId' and RgNo='$RgNo' and ChildEsId='$GroupChildEsId' and EntryFlag='E' order by MarksId desc limit 1";
                $ResGetHeadDetails=fexecute($SqlGetHeadDetails);
                $DataGetHeadDetails=farray_fetch($ResGetHeadDetails);
                extract($DataGetHeadDetails);

                if($MarksId!='' and $ObtMarks>=0)
                {
                    // echo "<br>".$GroupId." --> 1";
                    $ThfMarks=0;
                    $InsertMarksArray[]=$ObtMarks+$Grace+$ThfMarks;
                    $UpdateMarksArray[]=$TObtMarks+$TGrace+$ThfMarks;
                    $TGraceMarksArray[]=$TGrace;
                }
                elseif($ObtMarks=='-11.11' or $ObtMarks=='-11')
                {
                    // echo "<br>".$GroupId." --> 2";
                    $InsertMarksArray[]='-11.11';
                    $UpdateMarksArray[]='-11.11';
                }
                elseif($ObtMarks=='-12')
                {
                    // echo "<br>".$GroupId." --> 2";
                    $InsertMarksArray[]='-12';
                    $UpdateMarksArray[]='-12';
                }
                elseif($MarksId=='' and $ExecuteQuery=='True')
                {
                    // echo "<br>".$GroupId." --> 3";
                    $ExecuteQuery='False';
                }
            }

            //if student is absent in any head, then total should be absent
            $SizeOfAbsentHeads=sizeof(array_unique($InsertMarksArray));
            if(min($InsertMarksArray)<0 and CLUB_MARKS_IF_ABSENT=='False')
            {
                $FinalMarks=-11.11;
            }
            elseif(min($InsertMarksArray)<0 and $SizeOfAbsentHeads=='1')
            {
                $TotMarks=-11.11;
            }
            elseif(min($InsertMarksArray)<0 and CLUB_MARKS_IF_ABSENT=='True')
            {
                if($Mode=='I')
                {
                    foreach($InsertMarksArray as $SingleGrpHeadMarks)
                    {
                        if($SingleGrpHeadMarks>=0)
                        {
                            $FinalMarks=$FinalMarks+$SingleGrpHeadMarks;
                        }
                    }
                }
                elseif($Mode=='U')
                {
                    foreach($UpdateMarksArray as $SingleGrpHeadMarks)
                    {
                        if($SingleGrpHeadMarks>=0)
                        {
                            $FinalMarks=$FinalMarks+$SingleGrpHeadMarks;
                        }
                    }
                }
                $FinalMarks=round($FinalMarks);
            }
            else
            {
                if($Mode=='I')
                {
                    $FinalMarks=array_sum($InsertMarksArray);
                }
                elseif($Mode=='U')
                {
                    $FinalMarks=array_sum($UpdateMarksArray);
                }
                $FinalMarks=round($FinalMarks);
            }


            //To Check Whether Passed Or Failed In Group...
            if($FinalMarks<$GroupPassMarks)
            {
                $GrpPassFailStat=0;
                $ArrGrpTPassFailStat[]=0;
            }
            else
            {
                $GrpPassFailStat=1;
                $ArrGrpTPassFailStat[]=1;
            }
            //echo "<br>".$GroupId."-->".$FinalMarks;
            if($ExecuteQuery=='True')
            {
                //echo "<br>".$GroupId." --> ".$GrpPassFailStat."<br>";
                // While Performing Marks Entry $Mode='I' i.e., Insert Query | While Result Processing If Grace Is Applied To The Heads Of Group Then To Update Group Heads $Mode='U' i.e., Update Query...
                if($Mode=='I')
                {
                    InsertMarks($SnNo, $SnSrNo, $ExmId, $ExmSrNo, $EmId, '-11', 'G', $GroupId, $CgId, $RgNo, $AfId, $EfId, $FinalMarks, $GroupPassMarks, $GroupTotlMarks, $Grace, $GrpPassFailStat, '-3', $CurrentTime);
                }
                elseif($Mode=='U')
                {
                    UpdateMarks($ExmId, $ExmSrNo, $EmId, '-11', 'G', $GroupId, $RgNo, $AfId, $EfId, $FinalMarks, '', $GrpPassFailStat);
                }
            }
        }
        $ArrGrpTPassFailStat;
    }

    //Passed / Failed In Group And Subject Pass / Fail Status Is Dependent On Group...
    if(GRPPASSFAILDEPENDENCY=='True')
    {
        $ConditionPassStat='';
        $ConditionFailStat='';
        if($Mode=='I')
        {
            $ConditionPassStat=', PPassFailStat=1';
            $ConditionFailStat=', PPassFailStat=0';
        }

        foreach($ArrayOfSubEsIds as $SubEsId)
        {
            if(!in_array('0',$ArrGrpTPassFailStat))
            {
                foreach($ArrayOfSubIntExtId as $SingleSubIntExtId)
                {
                    $IntExtId=$SingleSubIntExtId['EsId'];
                    if($SubEsId==$IntExtId)
                    {
                        $ArrayOfAllChildEsId=$SingleSubIntExtId;
                    }
                }

                // $Key=array_search($SubEsId, array_column($ArrayOfSubIntExtId, 'EsId'));
                // $ArrayOfAllChildEsId=$ArrayOfSubIntExtId[$Key];
                $StrSepChildEsId=$ArrayOfAllChildEsId['ChildEsId'];
                $ArrChildEsId=array_filter(explode('*',$StrSepChildEsId));

                // To Check If All The Head Of Marks Are Passed Or Not Before Updating Subject PassFail Status on the basis of Group Calculation...
                $CheckFailure=get_val("select MarksId from CtStuMarksMaster where ExmId='$ExmId' and EmId='$EmId' and EsId='$SubEsId' and ChildEsId in ( '" . implode($ArrChildEsId, "', '") . "' ) and RgNo='$RgNo' and AfId='$AfId' and PassFailStat='0' order by MarksId desc limit 1","MarksId");

                if($CheckFailure=='')
                {
                    // To Update Subject Pass Fail Status If Passed In Group...
                    $UpdPassFail="update CtStuMarksMaster set PassFailStat='1', TPassFailStat='1' $ConditionPassStat where ExmId='$ExmId' and EmId='$EmId' and EsId='$SubEsId' and ChildEsId='|$SubEsId|' and RgNo='$RgNo' and AfId='$AfId' and ObtMarks>=PassMarks and Grace=0 order by MarksId desc limit 1";
                    $ResUpdPassFail=fexecute($UpdPassFail);
                }
            }
            elseif(in_array('0',$ArrGrpTPassFailStat))
            {
                // To Update Subject Pass Fail Status If Failed In Group...
                $UpdPassFail="update CtStuMarksMaster set PassFailStat='0', TPassFailStat='0' $ConditionFailStat where ExmId='$ExmId' and EmId='$EmId' and EsId='$SubEsId' and ChildEsId='|$SubEsId|' and RgNo='$RgNo' and AfId='$AfId' order by MarksId desc limit 1 ";
                $ResUpdPassFail=fexecute($UpdPassFail);
            }
        }
    }
    return $ArrGrpTPassFailStat;
}

//function to get KT students at the time of admission to eligibility
function GetKtStud($SnNo, $ExmId, $EmId, $WrkFlwId, $CgId, $ByPassRgNo)
{
    $ApperaAllIfFail=get_val("select EmSpFlag from Exams where EmId='$EmId' and EntryStat='1' limit 1","EmSpFlag");
	$CondCgId="";
	if($CgId!='')
	{
		$CondCgId=" and CgId='$CgId'";
	}
    $ExmSrNo=GetExmSrNo($ExmId);
    $SqlGetKtStud="select AdmEsId, ExmEsId, AfId, RgNo, CgId from CtAdmsnForm where PassFailStat='0' and EmId='$EmId' and ExmSrNo < '$ExmSrNo' and RgNo NOT IN ( '" . implode($ByPassRgNo, "', '") . "' ) $CondCgId";
    $ResGetKtStud=fexecute($SqlGetKtStud);
    while($DataGetKtStud=farray_fetch($ResGetKtStud))
    {
        extract($DataGetKtStud);

        if($ApperaAllIfFail=='Y')
        {
            $ExmEsId=$AdmEsId;
        }
        $SqlChkEntry=get_val("select ElgId from CtStuWrkFlwElgMaster where WrkFlwId='$WrkFlwId' and SnNo='$SnNo' and ExmId='$ExmId' and EmId='$EmId' and CgId='$CgId' and AfId='$AfId' and RgNo='$RgNo' and Extra1='$ExmEsId' and ElgStat=1 and StudCate='X' order by ElgId desc limit 1","ElgId");

        if($SqlChkEntry=='')
        {
            $SqlDelWrkFlwElg="delete from `CtStuWrkFlwElgMaster` where WrkFlwId='$WrkFlwId' and SnNo='$SnNo' and ExmId='$ExmId' and EmId='$EmId' and CgId='$CgId' and AfId='$AfId' and RgNo='$RgNo' and StudCate='X' order by ElgId desc limit 1";
            $ResDelRecord=fexecute($SqlDelWrkFlwElg);

            date_default_timezone_set('Asia/Kolkata');
            $EntryTime=date('Y-m-d h:i:s');

           echo $SqlStuWrkFlwElg="insert into `CtStuWrkFlwElgMaster` (`WrkFlwId`, `SnNo`, `ExmId`, `EmId`, `CgId`, `AfId`, `EfId`, `RgNo`, `ElgStat`, `Extra1`, `StudCate`, `FormStat`, `EntryTime`) VALUES ('$WrkFlwId', '$SnNo', '$ExmId', '$EmId', '$CgId', '$AfId', '$EfId', '$RgNo', '1', '$ExmEsId', 'X', '1', '$EntryTime')";
            echo "from eight";

            $ResStuWrkFlwElg=fexecute($SqlStuWrkFlwElg);
        }
    }

    $SqlGetKtStud1="select ExmEsId, AfId, RgNo, CgId from CtAdmsnForm where PassFailStat='1' and EmId='$EmId' and ExmSrNo < '$ExmSrNo' and RgNo NOT IN ( '" . implode($ByPassRgNo, "', '") . "' ) $CondCgId";
    $ResGetKtStud1=fexecute($SqlGetKtStud1);
    while($DataGetKtStud1=farray_fetch($ResGetKtStud1))
    {
        extract($DataGetKtStud1);
        $SqlDelWrkFlwElg="delete from `CtStuWrkFlwElgMaster` where WrkFlwId='$WrkFlwId' and SnNo='$SnNo' and ExmId='$ExmId' and EmId='$EmId' and CgId='$CgId' and AfId='$AfId' and RgNo='$RgNo' and StudCate='X' order by ElgId desc limit 1";
        $ResDelRecord=fexecute($SqlDelWrkFlwElg);
    }
}

//function to get students for remedial examination
function GetRemedialCandidate($SnNo, $ExmId, $EmId, $WrkFlwId, $CgId, $ByPassRgNo)
{
	$CondCgId="";
	if($CgId!='')
	{
		$CondCgId=" and EfCgId='$CgId'";
	}
    $ExmSrNo=GetExmSrNo($ExmId);
    $SqlRecentExmId="select ShExmId, ExmSrNo from Schedules where ShEmId=$EmId and ExmSrNo<$ExmSrNo limit 1";
    $ResRecentExmId=fexecute($SqlRecentExmId);
    $GetRecentExmId=farray_fetch($ResRecentExmId);
    extract($GetRecentExmId);

    $SqlExamSub="select EsId, EsParent from ExamSub where EsEmId=$EmId and EsConfig like '%\"RemedialExam\":1%' and EntryStat=1";
    $ResExamSub=fexecute($SqlExamSub);
    while($GetExamSub=farray_fetch($ResExamSub)){
        extract($GetExamSub);
        $ArrOfChildEsId[]=$ChildEsId=GetChildEsId($EsId);
        $ExplodedChildEsId=array_unique(array_filter(explode("|",$ChildEsId)));
        
        foreach($ExplodedChildEsId as $AutoEsId){
            if($AutoEsId!=$EsId){
                $ArrOfChildEsId[]=GetChildEsId($AutoEsId);
            }
        }
    }

    $SubCondition="";
    $FormStat=1;
    if($WrkFlwId==3){
        $SubCondition=" and EfRgId IN (select RgNo from CtStuWrkFlwElgMaster where EmId=$EmId and ExmId=$ExmId and WrkFlwId=2 and ElgStat=1 and FormStat=1)";
        $FormStat=0;
    }
    elseif($WrkFlwId==5){
        $SubCondition=" and EfRgId IN (select RgNo from CtStuWrkFlwElgMaster where EmId=$EmId and ExmId=$ExmId and WrkFlwId=3 and ElgStat=1 and FormStat=1) and EfRgId IN (select EfRgId from ExamForms where ExmId=$ExmId and AfId!=0 and EfEmId=$EmId and EfPayStat='E' and EfRollNo!='')";
        $FormStat=0;
    }

    $SqlExamForms="select EfId, EfRgId, AfId, EfAprEsId, EfPasEsId, EfCgId from ExamForms where ExmId=$ShExmId and AfId!=0 and EfEmId=$EmId and EfResult!='P' $SubCondition $CondCgId";
    $ResExamForms=fexecute($SqlExamForms);
    while($GetExamForms=farray_fetch($ResExamForms)){
        extract($GetExamForms);

        unset($ArrOfSubjectsToApper);
        unset($ArrOfSubjectsToNotApper);
        unset($ExmEsId);
        $SqlMarksMaster="select EsId, RgNo, ObtMarks from CtStuMarksMaster where ExmId=$ShExmId and RgNo='$EfRgId' and ChildEsId IN ( '" . implode($ArrOfChildEsId, "', '") . "' ) and PassFailStat=0";
        $ResMarksMaster=fexecute($SqlMarksMaster);
        while($GetMarksMaster=farray_fetch($ResMarksMaster)){
            extract($GetMarksMaster);
            if($ObtMarks>=0){
                $ArrOfSubjectsToApper[$EsId]=$EsId;
            }elseif($ObtMarks<0){
                $ArrOfSubjectsToNotApper[$EsId]=$EsId;
            }

            if(sizeof($ArrOfSubjectsToNotApper)>0){
                foreach($ArrOfSubjectsToNotApper as $SingleNotToAppearEsId){
                    unset($ArrOfSubjectsToApper[$SingleNotToAppearEsId]);
                }
            }

            if(sizeof($ArrOfSubjectsToApper)>0){
                $ExmEsId="|".implode("|",$ArrOfSubjectsToApper)."|";
            }
        }

        date_default_timezone_set('Asia/Kolkata');
        $EntryTime=date('Y-m-d h:i:s');
        if(sizeof($ArrOfSubjectsToApper)>0){
            echo $SqlStuWrkFlwElg="insert into `CtStuWrkFlwElgMaster` (`WrkFlwId`, `SnNo`, `ExmId`, `EmId`, `CgId`, `AfId`, `EfId`, `RgNo`, `ElgStat`, `Extra1`, `StudCate`, `FormStat`, `EntryTime`) VALUES ('$WrkFlwId', '$SnNo', '$ExmId', '$EmId', '$EfCgId', '$AfId', '$EfId', '$RgNo', '1', '$ExmEsId', 'X', '$FormStat', '$EntryTime')";
            echo "from nine";

            $ResStuWrkFlwElg=fexecute($SqlStuWrkFlwElg);
        }
    }
}

//this function is used to get the EsId to reset or change the marks of subject head in result processing after grace processing
//to swap the temporary columns data of CtStuMarksMaster table to original columns and vice versa
function SwapResetEsId($ExmId,$ExmSrNo,$EmId,$ArrEsId)
{
    unset($ArrayOfFinalSwapEsId);
    $GetRecentExmId=get_val("select ExmId from CtGroupMaster where ExmSrNo<='$ExmSrNo' and EmId='$EmId' order by Id desc limit 1","ExmId");
    foreach($ArrEsId as $Index => $SingleEsId)
    {
        unset($ArrayOfEsChildId);
        unset($ArrayOfEsChildType);
        unset($ArrayTempHeadId);
        unset($ArrayOfChildEsId);

        //query to fetch dependent childs of that subject
        $SqlEsChildId="select EsId from ExamSub where EsEmId='$EmId' and (EsId='$SingleEsId' or EsPSubId='$SingleEsId')";
        $ResEsChildId=fexecute($SqlEsChildId);
        while($GetEsChildId=farray_fetch($ResEsChildId))
        {
            extract($GetEsChildId);
            $ArrayOfEsChildId[]=$ArrayTempHeadId[]=$EsId;
            $ArrayOfEsChildType[]="M";
            $ArrayOfChildEsId[]=GetChildEsId($EsId,"*");
        }

        //query to fetch dependent group of that subject
        $SqlSingleSubGrp="select Id from CtGroupMaster where ExmId='$GetRecentExmId' and EmId='$EmId' and EsId='$SingleEsId' and GrpLvl='S'";
        $ResSingleSubGrp=fexecute($SqlSingleSubGrp);
        while($GetSingleSubGrp=farray_fetch($ResSingleSubGrp))
        {
            extract($GetSingleSubGrp);
            $ArrayOfEsChildId[]=$Id;
            $ArrayOfEsChildType[]="G";
            $ArrayOfChildEsId[]="G";
        }

        //query to fetch dependent multi subject group of that subject
        $SqlSingleSubGrp="select distinct(Id) from CtGroupMaster where ExmId='$GetRecentExmId' and EmId='$EmId' and GrpLvl='M' and Id IN (select GroupId from CtGroupDetails where HeadId IN ( '" . implode($ArrayTempHeadId, "', '") . "' ))";
        $ResSingleSubGrp=fexecute($SqlSingleSubGrp);
        while($GetSingleSubGrp=farray_fetch($ResSingleSubGrp))
        {
            extract($GetSingleSubGrp);
            $ArrayOfEsChildId[]=$Id;
            $ArrayOfEsChildType[]="MSG";
            $ArrayOfChildEsId[]="G";
        }

        $FinalChildEsId="|".implode("|",$ArrayOfEsChildId)."|";
        $PipeChildEsType="|".implode("|",$ArrayOfEsChildType)."|";
        $PipeChildEsId="|".implode("|",$ArrayOfChildEsId)."|";
        //echo "<br><br>".$SingleEsId."----->".$PipeChildEsId."----->".$PipeChildEsType;

        $ArrayOfFinalSwapEsId[]=array("EsId"=>$SingleEsId, "SwapEsId"=>$FinalChildEsId, "SwapEsType"=>$PipeChildEsType, "ChildEsId"=>$PipeChildEsId);
    }
    return $ArrayOfFinalSwapEsId;
}

//function to fetch the grace master
function GraceMaster($ExmSrNo,$EmId)
{
    unset($ArrGraceMaster);
    // To Get Recent Defined Grace Rule Id For Regular Students...
    $RecentGrIdR=get_val("select GrId from CtGraceMaster where ExmSrNo<=$ExmSrNo and EmId='$EmId' and StudType like '%|1|%' order by GrId desc limit 1","GrId");
    // To Get Recent Defined Grace Rule Id For Repeater Students...
    $RecentGrIdX=get_val("select GrId from CtGraceMaster where ExmSrNo<=$ExmSrNo and EmId='$EmId' and StudType like '%|2|%' order by GrId desc limit 1","GrId");

    //To Fetch Grace Rules From CtGraceMaster...
    unset($ArrayOfStudentTypes);
    unset($ArrayOfStudentTypId);
    $ArrayOfStudentTypes[]=$RecentGrIdR;
    $ArrayOfStudentTypes[]=$RecentGrIdX;
    $ArrayOfStudentTypId[]='|1|';
    $ArrayOfStudentTypId[]='|2|';
    foreach($ArrayOfStudentTypes as $GraceIndex => $VarGrId)
    {
        $SqlCtGraceMaster="select GrEsId, GrEsType, GrHeadType, GrSubCnt, GrLimit, StudType from CtGraceMaster where GrId='$VarGrId' limit 1";
        $ResCtGraceMaster=fexecute($SqlCtGraceMaster);
        while($DataCtGraceMaster=farray_fetch($ResCtGraceMaster))
        {
            unset($ArrGrSubEsId);
            unset($ArrGrChldEsId);
            extract($DataCtGraceMaster);
            $StudTypeArray=array_filter(explode('|',$ArrayOfStudentTypId[$GraceIndex]));
            // If Both Regular and Repeater Grace Rules Are Defined Together, Then To Split Them As Different Entries...
            foreach($StudTypeArray as $SValue)
            {
                $GGraceArrStudType[]='|'.$SValue.'|';
                $GGraceArrGrEsId[]=$GrEsId;
                $GGraceArrGrEsType[]=$GrEsType;
                $GGraceArrGrHeadType[]=$GrHeadType;
                $GGraceArrGrSubCnt[]=$GrSubCnt;
                $GGraceArrGrLimit[]=$GrLimit;

                unset($ArrGrSubEsId);
                $TempArrGrEsId=array_filter(explode('|',$GrEsId));
                $TempArrGrHeadType=array_filter(explode('|',$GrHeadType));
                foreach($TempArrGrEsId as $KTEsId => $VTEsId)
                {
                    $VTHeadType=$TempArrGrHeadType[$KTEsId]; // Marks Head Type i.e., GrHeadType From CtGraceMaster...
                    if($VTHeadType=='M')
                    {
                        $ArrGrSubEsId[]=get_val("select EsPSubId from ExamSub where EsId='$VTEsId' limit 1","EsPSubId");
                        $ArrGrChldEsId[]=GetChildEsId($VTEsId,'*');
                    }
                    elseif($VTHeadType=='G')
                    {
                        $ArrGrSubEsId[]=get_val("select EsId from CtGroupMaster where Id='$VTEsId' limit 1","EsId");
                        $ArrGrChldEsId[]='G';
                    }
                    elseif($VTHeadType=='MSG')
                    {
                        unset($TempArrGrSubEsId);
                        $SqlCtGroupDetails="select HeadId from CtGroupDetails where GroupId='$VTEsId'";
                        $ResCtGroupDetails=fexecute($SqlCtGroupDetails);
                        while($DataCtGroupDetails=farray_fetch($ResCtGroupDetails))
                        {
                            extract($DataCtGroupDetails);
                            $TempArrGrSubEsId[]=get_val("select EsPSubId from ExamSub where EsId='$HeadId' limit 1","EsPSubId");
                        }
                        $ArrGrSubEsId[]='*'.implode('*',$TempArrGrSubEsId).'*';
                        $ArrGrChldEsId[]='G';
                    }
                }

                $GGraceArrGrSubEsId[]='|'.implode('|',$ArrGrSubEsId).'|';
                $DistArrGrSubEsId=array_unique($ArrGrSubEsId);
                $GGraceDistArrGrSubEsId[]='|'.implode('|',$DistArrGrSubEsId).'|';
                $GGraceArrGrChldEsId[]='|'.implode('|',$ArrGrChldEsId).'|';
            }
        }
    }

    $ArrGraceMaster[]=$GGraceArrStudType; // Array Of Student Type (1 : Regular | 2 : Repeater)...
    $ArrGraceMaster[]=$GGraceArrGrEsId; // Array Of Grace Applicable Marks Entry Heads (EsId -> ExamSub and Group Id -> CtGroupMaster)...
    $ArrGraceMaster[]=$GGraceArrGrEsType; // Array Of Grace Applicable Marks Entry Head Type (Section | Paper | Head or Group)...
    $ArrGraceMaster[]=$GGraceArrGrHeadType; // Array Of Grace Head Type (M : Subject Level Marks | G : Single Subject Group Marks | MSG : Multiple Subject Group Marks)...
    $ArrGraceMaster[]=$GGraceArrGrSubCnt; // Array Of Subject Count Allowed For Grace...
    $ArrGraceMaster[]=$GGraceArrGrLimit; // Array Of Maximum Marks Allowed For Grace...
    $ArrGraceMaster[]=$GGraceArrGrSubEsId; // Array Of Subject Id...
    $ArrGraceMaster[]=$GGraceDistArrGrSubEsId; // Array Of Distinct Subject Id...
    $ArrGraceMaster[]=$GGraceArrGrChldEsId; // Array Of Child EsId...
    return $ArrGraceMaster;
}



//function to get the credit points for respective exam
function EsCreditPointMaster($SnNo, $SnSrNo, $ExmId, $ExmSrNo, $EmId)
{
    //query to fetch credits belonging to subject master
    $SqlSubject="select EsId, EsType, EsThPr, EsCredit, EsPassMarks, EsMaxMarks from ExamSub where EsEmId='$EmId' and EntryStat='1'";
    $ResSubject=fexecute($SqlSubject);
    while($GetSubject=farray_fetch($ResSubject))
    {
        extract($GetSubject);
        $ChildEsId=GetChildEsId($EsId);

        unset($ArrChildEsId);
        unset($ArrChildEsThPr);
        $ArrChildEsId=array_filter(array_unique(explode("|",$ChildEsId)));

        $ArrOfEsId[]=$EsId;
        $ArrOfEsThPr[]=$EsThPr;

        foreach($ArrChildEsId as $SinleChildEsId)
        {
            if(in_array($SinleChildEsId,$ArrOfEsId))
            {
                $IndexOfSingleChildEsId=array_search($SinleChildEsId,$ArrOfEsId);
                $ArrChildEsThPr[]=$ArrOfEsThPr[$IndexOfSingleChildEsId];
            }
        }
        $ChildEsThPr="|".implode("|",$ArrChildEsThPr)."|";
        //echo "<br>".$ArrChildEsId[1]."---->".$EsId."---->".$ChildEsId."---->".$EsType."---->".$EsThPr."---->".$EsCredit."---->".$EsPassMarks."----->".$EsMaxMarks."---->".$ChildEsThPr;
        $ArrEsCreditPointMaster[]=array("SubjectId"=>$ArrChildEsId[1], "EsId"=>$EsId, "EsType"=>$EsType, "EsThPr"=>$EsThPr, "EsCredit"=>$EsCredit, "EsMinMarks"=>$EsPassMarks, "EsMaxMarks"=>$EsMaxMarks, "ChildEsId"=>$ChildEsId, "ChildEsThPr"=>$ChildEsThPr);
    }

    //query to fetch credits belonging to groups
    $GetRecentExmId=get_val("select ExmId from CtGroupMaster where ExmSrNo<='$ExmSrNo' and EmId='$EmId' order by Id desc limit 1","ExmId");

    //query to fetch all the groups (Single Subject Level / Multiple Subject Level) related to that exam
    $SqlGroups="select Id, GrpLvl, EsCredit, EsMinMarks, EsMaxMarks from CtGroupMaster where EmId='$EmId' and ExmId='$GetRecentExmId' and EsCredit>0";
    $ResGroups=fexecute($SqlGroups);
    while($GetGroups=farray_fetch($ResGroups))
    {
        extract($GetGroups);
        $EsType='G';
        $ChildEsId='NA';
        //echo "<br>".$Id."---->".$EsType."---->".$GrpLvl."---->".$EsCredit."---->".$EsMinMarks."----->".$EsMaxMarks;
        $ArrEsCreditPointMaster[]=array("EsId"=>$Id, "EsType"=>$EsType, "EsThPr"=>$GrpLvl, "EsCredit"=>$EsCredit, "EsMinMarks"=>$EsMinMarks, "EsMaxMarks"=>$EsMaxMarks, "ChildEsId"=>$ChildEsId);
    }
    return $ArrEsCreditPointMaster;
}

// Function For Result Processing...
function ResultProcessing($SnNo,$SnSrNo,$ExmId,$ExmSrNo,$EmId,$ArrCgId,$ArrStudents,$ArrGraceMaster,$ArrayOfSubFamily,$ArrSwapResetEsId,$ArrGradePointMaster,$ArrGroupMasters,$ArrEsCreditPointMaster,$CurrentTime)
{
	//To Check Whether Result Has Been Processed Or Not...!
    $GetWrkFlwStatus=CheckWrkFlwStat($ExmId,$EmId,'7'); // WrkFlwId = 7 For Result Processing...
    $ExamValue=GetExamValue($ExmId);
    //To get the student for result processing after first result processing...
    //It returns only such students for which marks changed...
    if($GetWrkFlwStatus!='')
    {
        $MarksChngStud=MarksChngdStud($ExmId,$EmId);    // To Get Array Of Students For Which Marks Are Changed...
        foreach($MarksChngStud as $Index => $Value)
        {
            $ArrayOfRgNo[]=$Value['RgNo'];
            $ArrayOfAutoId[]=$Value['Id'];
        }

        // if(sizeof($ArrayOfRgNo)!=0)
        // {
        //     $Condition=" and EfRgId in ( '" . implode($ArrayOfRgNo, "', '") . "' )";
        // }
    }

    // Condition For College Wise Result Processing...
	$CondCgId="";
	if(!empty($ArrCgId))
	{
		$CondCgId=" and EfCgId in ( '" . implode($ArrCgId, "', '") . "' )";
    }

    // Condition For Student Wise Result Processing...
	$CondStudents="";
	if(!empty($ArrStudents))
	{
		$CondStudents=" and EfRgId in ( '" . implode($ArrStudents, "', '") . "' )";
    }

    //To Fetch Passing Criteria...
    $SqlExmDetl="select EmMaxTot, EmPassPC, EmMaxCr from Exams where EmId='$EmId' limit 1";
    $ResExmDetl=fexecute($SqlExmDetl);
    $GetExmDetl=farray_fetch($ResExmDetl);
    extract($GetExmDetl);
    $PassingThreshold=($EmMaxTot*$EmPassPC)/(100);
	$TotalCredits=$EmMaxCr;

    $TotExamForms=get_val("select count(EfId) as TotExamForms from ExamForms where SnNo='$SnNo' and ExmId='$ExmId' and EfEmId='$EmId'  $Condition $CondCgId $CondStudents","TotExamForms");
    $TotResultPro=get_val("select count(EfId) as TotExamForms from ExamForms where SnNo='$SnNo' and ExmId='$ExmId' and EfEmId='$EmId' and ResProStat='1' $Condition $CondCgId $CondStudents","TotExamForms");

    if($TotExamForms==$TotResultPro)
    {
        $UpdExamForms="update ExamForms set ResProStat='0' where SnNo='$SnNo' and ExmId='$ExmId' and EfEmId='$EmId'  $Condition $CondCgId $CondStudents";
		$ResUpdExamForms=fexecute($UpdExamForms);
    }
    //To fetch the students who filled the examform...
    $SqlExamForms="select EfId, AfId, EfCate, EfRgId, EfAprEsId from ExamForms where SnNo='$SnNo' and ExmId='$ExmId' and EfEmId='$EmId' and ResProStat='0'  $Condition $CondCgId $CondStudents order by EfRollNo limit 100";  // and EfRgId in ('11610100009')
    $ResExamForms=fexecute($SqlExamForms);
    while($GetExamForms=farray_fetch($ResExamForms))
    {

        unset($AllObtMarks); // Array Of Total Obtained Marks For Each EsId i.e., For Each Subject...
        unset($ArrayOfAdmEsId); // Array Of EsId For Which Students Have Taken Admission...
        unset($FailedSubEsIdArr); // Array Of EsId In Which Student Is Failed...
        $UsedBalance=0; // To Indicate How Much Marks Are Used To Pass Out Of Total Allowed Grace Marks...
		$ProcessGrace=0; // To Indicate Whether To Process The Grace Or Not...
        $IsGrace=0; //To Indicate That Grace Is Not Applied...
        $OvareallFail=0; // Count Of Failed Subjects...
        $IsAbsent=0; // To Skip Grace Processing If Student Is Absent In Any Subject Head...

        extract($GetExamForms);
        // Array Of Grace Master...
        $GGraceArrStudType=$ArrGraceMaster[0];   // Array Of Student Type (1 : Regular | 2 : Repeater)...
        $GGraceArrGrEsId=$ArrGraceMaster[1]; // Array Of Grace Applicable Marks Entry Heads (EsId -> ExamSub and Group Id -> CtGroupMaster)...
        $GGraceArrGrEsType=$ArrGraceMaster[2];   // Array Of Grace Applicable Marks Entry Head Type (Section | Paper | Head or Group)...
        $GGraceArrGrHeadType=$ArrGraceMaster[3]; // Array Of Grace Head Type (M : Subject Level Marks | G : Single Subject Group Marks | MSG : Multiple Subject Group Marks)...
        $GGraceArrGrSubCnt=$ArrGraceMaster[4]; // Array Of Subject Count Allowed For Grace...
        $GGraceArrGrLimit=$ArrGraceMaster[5]; // Array Of Maximum Marks Allowed For Grace...
        $GGraceArrGrSubEsId=$ArrGraceMaster[6]; // Array Of Subject Id...
        $GGraceDistArrGrSubEsId=$ArrGraceMaster[7]; // Array Of Distinct Subject Id...
        $GGraceArrGrChldEsId=$ArrGraceMaster[8]; // Array Of Child EsId...

        // To decide which Grace Rules to be applied on the basis of Student Category...
		if($EfCate=="R") { $Category='|1|'; }
        elseif($EfCate=="X") { $Category='|2|'; }
        //by searching the index, array selection is done for regular or repeater student
        $GracePosition=array_search($Category,$GGraceArrStudType);

        // To Update Result Processing Lock...
		if($GetWrkFlwStatus!='')
        {
            $key=array_search($EfRgId,$ArrayOfRgNo);
            $UpdateId=$ArrayOfAutoId[$key];
            $UpdateResProStat="update CtChngMarkTrack set ResProStat='1' where Id='$UpdateId' limit 1";
            $ResultResProStat=fexecute($UpdateResProStat);
        }

        // To reset result status, passfail status, obt marks from ExamForms & CtStuMarksMaster before every run of result processing...
		$UpdExamForms="update ExamForms set EfObtMarks='0', EfGraceMarks='0', EfPC='0', EfResult='' where EfId='$EfId' limit 1";
		$ResUpdExamForms=fexecute($UpdExamForms);
		$UpdStuMarks="Update CtStuMarksMaster set ObtMarks=PObtMarks, PassFailStat=PPassFailStat, TObtMarks=PObtMarks, TPassFailStat=PPassFailStat, TGrace=0, Grace=0 where RgNo='$EfRgId' and EmId='$EmId' and ExmId='$ExmId'";
        $ResUpdStuMarks=fexecute($UpdStuMarks);

        //pipe separated subjects fetched for respective student (for which he is taken admission)
        $AdmEsId=get_val("select AdmEsId from CtAdmsnForm where AfId='$AfId' and RgNo='$EfRgId' limit 1","AdmEsId");
        $ArrayOfAdmEsId=array_filter(explode("|",$AdmEsId));

        //this loop is written to find out that in how many subjects student is failed, so that he is eligible for the grace or not
        foreach($ArrayOfAdmEsId as $SingleEsId)
        {
            $ObtMarks=0; $PassFailStat=0; $Grace=0; // To Reset Obtained Marks, Pass Fail Status And Grace Marks...
            $SqlGetMarks="select ObtMarks, PassFailStat, Grace from CtStuMarksMaster where ExmSrNo<='$ExmSrNo' and EmId='$EmId' and EsId='$SingleEsId' and ChildEsId like '|$SingleEsId|' and AfId='$AfId' and RgNo='$EfRgId' and EntryFlag='E' order by MarksId desc limit 1";

            $ResGetMarks=fexecute($SqlGetMarks);
            $StuGetMarks=farray_fetch($ResGetMarks);
            extract($StuGetMarks);
			if($ObtMarks>=0) // -11.11 indicates absent...
			{
				$AllObtMarks[]=round($ObtMarks+$Grace);
            }
			else
			{
				$AllObtMarks[]=0;
            }
            // If Student Is Absent Then He/She Is Not Eligible For Grace...
			if($PassFailStat==0 and $ObtMarks>=0)
            {
                $OvareallFail++;
                $FailedSubEsIdArr[]=$SingleEsId;
            }
            elseif($PassFailStat==0 and $ObtMarks<0)
            {
                $IsAbsent=1;
            }
        } // End Of $ArrayOfAdmEsId i.e., Admission Subject Loop...

        // Start Of Grace Process...
        $GrSubCnt=$GGraceArrGrSubCnt[$GracePosition];
        if($OvareallFail<=$GrSubCnt and $OvareallFail!=0 and IsAbsent==0) // Comparing Failed Subject Count With Allowed Subject Count Defined In Grace Master...
		{
            $Balance=$GrLimit=$GGraceArrGrLimit[$GracePosition]; // Total Allowed Grace...
            $ProcessGrace=1;
			$SwapMarks=0;
			$ResetMarks=0;
            $SkipGrace=0;

            // Switching Of Arrays As Per Student Type (Regular | Repeater)...
            // $GracePosition variable contains index of repeater / regular student type
            $ArrGrEsId=$GGraceArrGrEsId[$GracePosition];
            $ArrGrEsId=array_filter(explode('|',$ArrGrEsId)); // Array Of EsId Where Grace Is Applicable...
            $GrEsType=$GGraceArrGrEsType[$GracePosition];
            $ArrGrEsType=array_filter(explode('|',$GrEsType)); // Array of Grace EsId Types i.e. Paper, Section, Head, Group
            $GrHeadType=$GGraceArrGrHeadType[$GracePosition];
            $ArrGrHeadType=array_filter(explode('|',$GrHeadType)); // arks, Group, Multi Subject Group
            $GrSubEsId=$GGraceArrGrSubEsId[$GracePosition];
            $ArrGrSubEsId=array_filter(explode('|',$GrSubEsId)); // Subject Id to which Grace EsId belongs to
            $DistGrSubEsId=$GGraceDistArrGrSubEsId[$GracePosition];
            $DistArrGrSubEsId=array_filter(explode('|',$DistGrSubEsId)); // Distinct Grace Subject EsId
            $GrChldEsId=$GGraceArrGrChldEsId[$GracePosition];
            $ArrGrChldEsId=array_filter(explode('|',$GrChldEsId)); // ChildEsId to fetch the marks from CtStuMarksMaster Table

            // To check whether all the failed subjects of that student belongs to the grace applicable subjects
            foreach($FailedSubEsIdArr as $KFailedSub => $VFailedSub)
			{
				if(!in_array($VFailedSub,$DistArrGrSubEsId))
				{
					$SkipGrace=1;
					$ProcessGrace=0;
					$UsedBalance=0;
				}
            }

            // If all the failed subjects belongs to grace eligible subject then only grace process is executed
            if($SkipGrace==0)
			{
                // echo '<br><br>'.$EfRgId.' --> ';
                foreach($ArrGrEsId as $KEsId => $VEsId)
                {
                    $VSubEsId=$ArrGrSubEsId[$KEsId];
                    if(in_array($VSubEsId,$ArrayOfAdmEsId)) // To Check If Grace Subject Is Available In Student's Admission Subject List...
                    {
                        $VEsType=$ArrGrEsType[$KEsId];
                        $VHeadType=$ArrGrHeadType[$KEsId];
                        $VChldEsId=$ArrGrChldEsId[$KEsId];
                        $VChldEsId=str_replace("*","|",$VChldEsId);
                        $MarksId="";
                        $TObtMarks="";
                        $PassMarks="";
                        if($ProcessGrace==1)
                        {
                            if($VHeadType=='M')
                            {
                                // To Fetch Subject Head Marks...
                                $SqlCtStuMarksMaster="select MarksId, TObtMarks, PassMarks from CtStuMarksMaster where ExmSrNo<='$ExmSrNo' and EmId='$EmId' and EsId='$VSubEsId' and ChildEsId='$VChldEsId' and AfId='$AfId' and RgNo='$EfRgId' and EntryFlag='E' order by MarksId desc limit 1";
                            }
                            elseif($VHeadType=='G' or $VHeadType=='MSG')
                            {
                                // To Fetch Subject Group Marks & Multi Subject Group Marks...
                                $SqlCtStuMarksMaster="select MarksId, TObtMarks, PassMarks from CtStuMarksMaster where ExmSrNo<='$ExmSrNo' and EmId='$EmId' and EsId='-11' and ChildEsId='G' and ChildSeq='$VEsId' and AfId='$AfId' and RgNo='$EfRgId' and EntryFlag='E' order by MarksId desc limit 1";
                            }

                            $ResCtStuMarksMaster=fexecute($SqlCtStuMarksMaster);
                            $DataCtStuMarksMaster=farray_fetch($ResCtStuMarksMaster);
                            extract($DataCtStuMarksMaster);

                            $RequiredGrace=$PassMarks-$TObtMarks;

                            if($MarksId=="")
                            {
                                $ProcessGrace=0; // Skip Grace Processing If Marks Entry Is Pending For Any Head...
                                $UsedBalance=0; // Reset Used Balance Before Exiting Incomplete Grace Process...
                            }
                            elseif($RequiredGrace<=$Balance and $RequiredGrace!="" and $RequiredGrace>0)
                            {
                                if($VHeadType=="M")
                                {
                                    //Function To Update Subject Head Marks...
                                    UpdateMarks($ExmId, $ExmSrNo, $EmId, $VSubEsId, $VChldEsId, $ChildSeq, $EfRgId, $AfId, $EfId, $TObtMarks, $RequiredGrace, "1");
                                    // If grace is applied to the marks child head then marks of its dependent parent heads also changed, hence to update and recalculate the marks agian below function is called
                                    if($VEsType!="S")
                                    {
                                        // Function To Recurrsively Update Marks & Grace...
                                        MarksCalculation($SnNo,$SnSrNo,$ExmId,$ExmSrNo,$EmId,$VSubEsId,$VEsId,$VChldEsId,$EfRgId,$AfId,$EfId,$CgId,$CurrentTime,$EntryUser,$ArrGroupMasters,'U');
                                    }
                                }
                                elseif($VHeadType=="G" or $VHeadType=='MSG')
                                {
                                    // Function To Update Subject Group Marks...
                                    UpdateMarks($ExmId, $ExmSrNo, $EmId, '-11', 'G', $VEsId, $EfRgId, $AfId, $EfId, $TObtMarks, $RequiredGrace, "1");
                                    // If the grace is applied to group then grace is added to toal subject marks, to do this below function is called
                                    if($VHeadType=="G")
                                    {
                                        // To Update Subject Total and PassFailStat...
                                        UpdateSubjectStatus($SnNo,$SnSrNo,$ExmId,$ExmSrNo,$EmId,$VSubEsId,$EfRgId,$AfId,$EfId,$ArrGroupMasters);
                                    }
                                }

                                // After applying the required grace, it is substracted from the total grace limit
                                $Balance=$Balance-$RequiredGrace;
                                $UsedBalance=$UsedBalance+$RequiredGrace;
                                $ProcessGrace=1;
                            } // End Of $RequiredGrace <= $Balance If Condition...

                            // If required grace is higher than grace limit, then grace process is terminated
                            elseif($RequiredGrace>$Balance and $RequiredGrace!="" and $RequiredGrace>0)
                            {
                                $ProcessGrace=0;
                                $UsedBalance=0;
                            }
                        } // End Of $ProcessGrace==1 If Condition...
                    }
                } // End Of Grace EsId For Each Loop...
            } // End Of Applying Grace i.e., $SkipGrace If Condition...

            // To check that grace is applied to all the failed heads or not? after successful execution of grace process
            if($ProcessGrace==1)
			{
                $IsGrace=1; //To Indicate That Grace Is Applied...
                $SwapMarks=1; // Swap Marks Of CtStuMarksMaster...

                foreach($ArrayOfSubFamily as $SingleArray)
                {
                    if($ResetMarks!=1)
                    {
                        $SubjectEsId=$SingleArray['EsId'];
                        if(in_array($SubjectEsId,$ArrayOfAdmEsId)) // To Check If Grace Subject Is Available In Student's Admission Subject List...
                        {
                            $ArrFamilyEsId=array_filter(explode("|",$SingleArray['FamilyEsId']));
                            $ArrFamilyEsType=array_filter(explode("|",$SingleArray['FamilyEsType']));
                            $ArrFamilyChildEsId=array_filter(explode("|",$SingleArray['FamilyChildEsId']));

                            foreach ($ArrFamilyEsId as $Key => $FamilyEsId)
                            {
                                if($ResetMarks!=1)
                                {
                                    $FamilyEsType=$ArrFamilyEsType[$Key];
                                    $FamilyChildEsId=str_replace("*","|",$ArrFamilyChildEsId[$Key]);
                                    if($FamilyEsType=='M')
                                    {
                                        // To Fetch Subject Head PassFailStat...
                                        $TPassFailStat=get_val("select TPassFailStat from CtStuMarksMaster where ExmSrNo<='$ExmSrNo' and EmId='$EmId' and EsId='$SubjectEsId' and ChildEsId='$FamilyChildEsId' and AfId='$AfId' and RgNo='$EfRgId' and EntryFlag='E' order by MarksId desc limit 1","TPassFailStat");
                                    }
                                    elseif($FamilyEsType=='G' or $FamilyEsType=='MSG')
                                    {
                                        // To Fetch Subject Group PassFailStat & Multi Subject Group PassFailStat...
                                        $TPassFailStat=get_val("select TPassFailStat from CtStuMarksMaster where ExmSrNo<='$ExmSrNo' and EmId='$EmId' and EsId='-11' and ChildEsId='G' and ChildSeq='$FamilyEsId' and AfId='$AfId' and RgNo='$EfRgId' and EntryFlag='E' order by MarksId desc limit 1","TPassFailStat");
                                    }

                                    if($TPassFailStat==0)
                                    {
                                        $ResetMarks=1; // Reset Marks Of CtStuMarksMaster...
                                        $IsGrace=0;
                                        $SwapMarks=0;
                                    }
                                }
                            }
                        }
                    }
                }
            } // End Of $ProcessGrace==1 If Condition...
            elseif($ProcessGrace==0)
			{
				$ResetMarks=1; // Reset Marks Of CtStuMarksMaster...
            }

            // Swap / Reset Process...
            if($SwapMarks==1 or $ResetMarks==1)
            {
                foreach($FailedSubEsIdArr as $KFailedSub => $VFailedSub)
                {
                    foreach($ArrSwapResetEsId as $SingleArrSwapResetEsId)
					{
						extract($SingleArrSwapResetEsId);
						if($EsId==$VFailedSub)
						{
							$ArrSwapReset=$SingleArrSwapResetEsId;
						}
					}

					//$Key=array_search($VFailedSub, array_column($ArrSwapResetEsId, 'EsId')); // Search In MultiDimensional Array...
                    //$ArrSwapReset=$ArrSwapResetEsId[$Key];
                    $ArrSwapResetSwapEsId=array_filter(explode('|',$ArrSwapReset['SwapEsId']));
                    $ArrSwapResetSwapEsType=array_filter(explode('|',$ArrSwapReset['SwapEsType']));
                    $ArrSwapResetChildEsId=array_filter(explode('|',$ArrSwapReset['ChildEsId']));

                    // Loop to swap or reset the marks
                    foreach($ArrSwapResetSwapEsId as $Index => $SwapEsId)
                    {
                        $SwapEsType=$ArrSwapResetSwapEsType[$Index];
                        $ChildEsId=str_replace('*','|',$ArrSwapResetChildEsId[$Index]);
                        if($SwapEsType=='M')
                        {
                            //To Swap / Reset Subject Head Marks Id...
                            if($SwapMarks==1)
                            {
                                $UpdateClause="ObtMarks=TObtMarks, Grace=TGrace, PassFailStat=TPassFailStat";
                            }
                            elseif($ResetMarks==1)
                            {
                                $UpdateClause="TObtMarks=ObtMarks, TGrace=Grace, TPassFailStat=PassFailStat";
                            }
                            $SqlSwapReset="update `CtStuMarksMaster` set $UpdateClause where ExmSrNo<='$ExmSrNo' and EmId='$EmId' and EsId='$VFailedSub' and ChildEsId='$ChildEsId' and AfId='$AfId' and RgNo='$EfRgId' and EntryFlag='E' order by MarksId desc limit 1";
                        }
                        elseif($SwapEsType=='G' or $SwapEsType=='MSG')
                        {
                            //To Swap / Reset Subject Group Marks Id...
                            if($SwapMarks==1)
                            {
                                $UpdateClause="ObtMarks=TObtMarks, Grace=TGrace, PassFailStat=TPassFailStat";
                                $SqlSwapReset="update `CtStuMarksMaster` set ObtMarks=TObtMarks, Grace=TGrace, PassFailStat=TPassFailStat where ExmSrNo<='$ExmSrNo' and EmId='$EmId' and EsId='-11' and ChildEsId='G' and ChildSeq='$SwapEsId' and AfId='$AfId' and RgNo='$EfRgId' and EntryFlag='E' order by MarksId desc limit 1";
                            }
                            elseif($ResetMarks==1)
                            {
                                $UpdateClause="TObtMarks=ObtMarks, TGrace=Grace, TPassFailStat=PassFailStat";
                            }
                            $SqlSwapReset="update `CtStuMarksMaster` set $UpdateClause where ExmSrNo<='$ExmSrNo' and EmId='$EmId' and EsId='-11' and ChildEsId='G' and ChildSeq='$SwapEsId' and AfId='$AfId' and RgNo='$EfRgId' and EntryFlag='E' order by MarksId desc limit 1";
                        }
                        $ResSwapReset=fexecute($SqlSwapReset);
                    } // End Of Swap / Reset EsId Array i.e., $ArrSwapResetSwapEsId...
                } // End Of Failed Subject Array i.e., $FailedSubEsIdArr...
            } // End Of Swap / Reset If Statement...
        } // End Of Grace Process...

        unset($AllObtMarks);
        unset($FailedSubEsIdArr);
        $FailedSubCountAfterRp=0;
        //Query To Calculate Grand Total If Grace Is Applied (Marks Obtained + Grace Marks)...
        foreach($ArrayOfAdmEsId as $SingleEsId)
        {
            $ObtMarks=0;
            $Grace=0;
            $SqlGetMarks="select MarksId, ObtMarks, Grace, PassFailStat, MaxMarks from CtStuMarksMaster where ExmSrNo<='$ExmSrNo' and EmId='$EmId' and EsId='$SingleEsId' and ChildEsId like '|$SingleEsId|' and AfId='$AfId' and RgNo='$EfRgId' and EntryFlag='E' order by MarksId desc limit 1";
            $ResGetMarks=fexecute($SqlGetMarks);
            $StuGetMarks=farray_fetch($ResGetMarks);
            extract($StuGetMarks);

            if($ObtMarks>=0)
            {
                $AllObtMarks[]=round($ObtMarks+$Grace);
            }
            else
            {
                $AllObtMarks[]=0;
            }

            if($PassFailStat=='0' or $ObtMarks=='0')
            {
                $FailedSubCountAfterRp++;
                $FailedSubEsIdArr[]=$SingleEsId;
            }
        }

        $EfObtMarks="";
        $Percent="";
        $EfPC="";
        $EfObtMarks=array_sum($AllObtMarks);

        $Percent=($EfObtMarks/$EmMaxTot) * 100;
        $EfPC=number_format($Percent, 2);
        $EfResult="";

        // In case of partical student, previously passed subjects are not taken into the consideration (Specially for MGM--->Cate=P)
        $CheckCate=get_val("select AdmCate from IcrAdmForms where RgNo='$EfRgId' and EmId='$EmId' limit 1","AdmCate");

		if($CheckCate=='')
		{
			$CheckCate=get_val("select Cate from icrregnforms where RgNo='$EfRgId' and EmId='$EmId' limit 1","Cate");
			//$CheckCate=get_val("select Cate from icrregnforms where RgNo='$EfRgId' limit 1","Cate");
		}

        if(($CheckCate=="P" or $CheckCate=="p") and $FailedSubCountAfterRp==0)
		{
			$EfResult='P'; $AfResult=1;
		}
        elseif($PassingThreshold>$EfObtMarks or $FailedSubCountAfterRp!=0)
        {
            $EfResult='F'; $AfResult=0;
        }
        elseif($PassingThreshold<=$EfObtMarks and $FailedSubCountAfterRp==0)
        {
            $EfResult='P'; $AfResult=1;
        }

        // If student is passed using grace then to store the total grace used in the student examform record
        $GraceCondition="";
        if($IsGrace=="1")
        {
            $GraceCondition=", EfGraceMarks='$UsedBalance'";
        }

        //Grade Point Calculation (CG / SGPA / CGPA)
        if(sizeof($ArrGradePointMaster)!=0)
        {
            $TotalObtCG=0;
            $GradeIndex=0;

            //Array of credit points --> Subject & Groups belonging to that exam EmId
            foreach($ArrEsCreditPointMaster as $Indexes => $SingleCreditMaster)
            {
                $AGradeEsId=$SingleCreditMaster['EsId'];
                $AGradeEsType=$SingleCreditMaster['EsType'];
                $AGradeEsThPr=$SingleCreditMaster['EsThPr'];
                $AGradeEsCredit=$SingleCreditMaster['EsCredit'];
                $AGradeEsMinMarks=$SingleCreditMaster['EsMinMarks'];
                $AGradeEsMaxMarks=$SingleCreditMaster['EsMaxMarks'];
                $AGradeChildEsId=$SingleCreditMaster['ChildEsId'];

                if($AGradeEsType!='G')
                {
                    $SqlStuMarksMaster="select MarksId, ObtMarks, PassFailStat, MaxMarks from CtStuMarksMaster where ExmSrNo<='$ExmSrNo' and EmId='$EmId' and ChildEsId='$AGradeChildEsId' and AfId='$AfId' and RgNo='$EfRgId' and EntryFlag='E' order by MarksId desc limit 1";
                }
                elseif($AGradeEsType=='G')
                {
                    $SqlStuMarksMaster="select MarksId, ObtMarks, PassFailStat, MaxMarks, Grace from CtStuMarksMaster where ExmSrNo<='$ExmSrNo' and EmId='$EmId' and EsId='-11' and ChildEsId='G' and ChildSeq='$AGradeEsId' and AfId='$AfId' and RgNo='$EfRgId' and EntryFlag='E' order by MarksId desc limit 1";
                }
                $ResStuMarksMaster=fexecute($SqlStuMarksMaster);
                $GetStuMarksMaster=farray_fetch($ResStuMarksMaster);
                $AMarksId=$GetStuMarksMaster['MarksId'];
                $AObtMarks=$GetStuMarksMaster['ObtMarks'];
                $APassFailStat=$GetStuMarksMaster['PassFailStat'];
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
                        $UpdCtStuMarksMaster="update CtStuMarksMaster set GradePoints='$GradePoints', GradeName='$GradeName', GradeDesc='$GradeDesc', ObtCG='$ObtCG' where MarksId='$AMarksId' limit 1";
                        $ResUpd=fexecute($UpdCtStuMarksMaster);
                    }
                }
            }
        }

        $EfSGPI=0;
        $EfSGPI=$TotalObtCG/$TotalCredits;

        // To Get Attendance Subject Id from CtStuCondElgEntry...
        $SqlCtStuCondElgMaster="select ElgId from CtStuCondElgMaster where SnNo='$SnNo' and ExmId='$ExmId' and EmId='$EmId'";
        $ResCtStuCondElgMaster=fexecute($SqlCtStuCondElgMaster);
        while($DataCtStuCondElgMaster=farray_fetch($ResCtStuCondElgMaster))
        {
            $ArrElgId[]=$DataCtStuCondElgMaster['ElgId'];
        }

        $AtndEsId=get_val("select Extra1 from CtStuCondElgEntry where ElgId in ( '" . implode($ArrElgId, "', '") . "' ) and  CondId='2' and AfId='$AfId' and RgNo='$EfRgId' and ElgStat='1' order by Id desc limit 1","Extra1");
        if($AtndEsId=="")
        {
            $AtndEsId=get_val("select AtndEsId from CtAdmsnForm where AfId='$AfId' and RgNo='$EfRgId' limit 1","AtndEsId");
        }
        else
        {
            // AtndEsId From CtAdmsnForm...
            $AdmAtndEsId=get_val("select AtndEsId from CtAdmsnForm where AfId='$AfId' and RgNo='$EfRgId' limit 1","AtndEsId");
            $ArrAdmAtndEsId=array_filter(explode("|",$AdmAtndEsId));
            $ArrAtndEsId=array_filter(explode("|",$AtndEsId));

            $FinalArrAtndEsId=array_diff($ArrAdmAtndEsId,$ArrAtndEsId);
            $AtndEsId="";
            if(!empty($FinalArrAtndEsId))
            {
                $AtndEsId="|".implode("|",$FinalArrAtndEsId)."|";
            }
        }

        // To Get Exam Subject Id...
        $ExmEsId="";
        $PassExmSrNo=$ExmSrNo;
        if(!empty($FailedSubEsIdArr))
        {
            $ExmEsId="|".implode("|",$FailedSubEsIdArr)."|";
            $PassExmSrNo=0;
        }

        // Update Attempt Count For This Exam...
		$UpdAtmptCnt="update CtAdmsnForm set AtmptCnt=AtmptCnt+1, AtmptExmSrNo='$ExmSrNo' where AfId='$AfId' and RgNo='$EfRgId' and AtmptExmSrNo<$ExmSrNo limit 1";
        $ResUpdAtmptCnt=fexecute($UpdAtmptCnt);

        // Update CtAdmsnForm Record Of Student (Attendance Subject Id, Exam Subject Id)
        $UpdCtAdmsnForm="update CtAdmsnForm set AtndEsId='$AtndEsId', ExmEsId='$ExmEsId', PassFailStat='$AfResult', PassExmSrNo='$PassExmSrNo' where AfId='$AfId' and RgNo='$EfRgId' limit 1";
        $ResUpdCtAdmsnForm=fexecute($UpdCtAdmsnForm);
        if(!empty($FailedSubEsIdArr))
		{
			$EfAprEsId=array_filter(explode("|",$EfAprEsId));
			$EfPasEsId=array_diff($EfAprEsId, $FailedSubEsIdArr);
			if(!empty($EfPasEsId))
			{
				$EfPasEsId="|".implode("|",$EfPasEsId)."|";
			}
			else
			{
				$EfPasEsId="";
			}
		}
		elseif(empty($FailedSubEsIdArr))
		{
			$EfPasEsId=$EfAprEsId;
		}

        // Update ExamForms Record Of Student (Obtained Marks, Status, Percentage, Grace if Applied)
        date_default_timezone_set('Asia/Kolkata');
        $ResProTime=date('Y-m-d h:i:sa');

        $UpdTotMarks="update ExamForms set ExamValue='$ExamValue', EfFailEsCount='$FailedSubCountAfterRp', EfObtMarks='$EfObtMarks', EfResult='$EfResult', EfPC='$EfPC', ResProTime='$ResProTime', ResProStat='1', EfPasEsId='$EfPasEsId', EfGP_CR='$TotalObtCG', EfCredits='$TotalCredits', EfSGPI='$EfSGPI', EfRuleRem='$EfRuleRem' $GraceCondition where EfId='$EfId' and AfId='$AfId' and EfRgId='$EfRgId' limit 1";
        $ResTotMarks=fexecute($UpdTotMarks);

        //to update result processing unlock
		if($GetWrkFlwStatus!='')
        {
            $key=array_search($EfRgId,$ArrayOfRgNo);
            $UpdateId=$ArrayOfAutoId[$key];
            $UpdateResProStat="update CtChngMarkTrack set ResProCnt=ResProCnt+1 where Id='$UpdateId' limit 1";
            $ResultResProStat=fexecute($UpdateResProStat);
        }
    } // End Of ExamForm While Loop...

    //$TotExamForms=get_val("select count(EfId) as TotExamForms from ExamForms where SnNo='$SnNo' and ExmId='$ExmId' and EfEmId='$EmId'  $Condition $CondCgId $CondStudents","TotExamForms");
    $TotResultPro1=get_val("select count(EfId) as TotExamForms from ExamForms where SnNo='$SnNo' and ExmId='$ExmId' and EfEmId='$EmId' and ResProStat='1' $Condition $CondCgId $CondStudents","TotExamForms");
    if($TotResultPro1!=$TotExamForms)
    {
        ?><script>
            ajax_combo3("ExaminationSessionSave.php","#ExamSession","#ShowList","",".body_overlay","ShowList");
            $(".body_overlay").show();
            setTimeout(function(){ $("#ChkEmId_<? echo $EmId; ?>").prop("checked", true); }, 2000);
            setTimeout(function(){ $("#BtnSave").trigger("click"); }, 2000);
        </script><?
        // new_alert('fa fa-check', 'success', 'Result of '.$TotResultPro1.' Students Processed Out Of '.$TotExamForms.' Students...!', 'Red', 'close','','','');
		exit();
    }
}

// End Of Function...
?>
