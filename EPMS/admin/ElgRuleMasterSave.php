<?
require_once("../shared/shared_files.php");
extract($_POST);
session_start();
$login_id=$_SESSION['login_id'];

if($_GET['spcl_value']=='cts_session')
{
    ?><script>$("#abc").hide();</script><?
    $ValidArray=['ExmId','sel_faculty','sel_course','sel_branch','EmId','WrkFlwId','CondEmId','CondId','CondCriteria','CondValue'];
    foreach($ValidArray as $Element)
    {
        ?><script>$("#<?echo $Element;?>").val("");</script><?
    }
    select_exm_def("1",$required,$size,"form-control input-sm",$disabled,$condition,'ajax_combo3("ElgRuleMasterSave.php","#ElgRuleMaster","#td_faculty","",".body_overlay","cts_esession")');
}

if($_GET['spcl_value']=='cts_esession')
{
    ?><script>$("#abc").hide();</script><?
    $ValidArray=['sel_faculty','sel_course','sel_branch','EmId','WrkFlwId','CondEmId','CondId','CondCriteria','CondValue'];
    foreach($ValidArray as $Element)
    {
        ?><script>$("#<?echo $Element;?>").val("");</script><?
    }
    select_faculty("","1","","","form-control input-sm",$disabled,'ajax_combo3("ElgRuleMasterSave.php","#ElgRuleMaster","#td_course","",".body_overlay","cts_faculty")');
}

if($_GET['spcl_value']=='cts_faculty')
{
    ?><script>$("#abc").hide();</script><?
    $ValidArray=['sel_course','sel_branch','EmId','WrkFlwId','CondEmId','CondId','CondCriteria','CondValue'];
    foreach($ValidArray as $Element)
    {
        ?><script>$("#<?echo $Element;?>").val(""); </script><?
    }
    select_course("","1","0","","form-control input-sm",$disabled,'ajax_combo3("ElgRuleMasterSave.php","#ElgRuleMaster","#WrkFlwStage","",".body_overlay","WrkFlwStage")');
}

if($_GET['spcl_value']=='WrkFlwStage')
{
    ?><script>$("#abc").hide();</script><?
    $ValidArray=['WrkFlwId','CondEmId','CondId','CondCriteria','CondValue'];
    foreach($ValidArray as $Element)
    {
        ?><script> $("#<?echo $Element;?>").val("");</script><?
    }
    select_wrkflw_stage('1',$required,$size,"form-control input-sm",$disabled," and WrkFlwDefRule='1'",'ajax_combo3("ElgRuleMasterSave.php","#ElgRuleMaster","#ElgCondName","",".body_overlay","ElgCondName")','Eligibility For');
}

if($_GET['spcl_value']=='ElgCondName')
{
    ?><script>$("#abc").hide();</script><?
    select_elgcond('1',$required,$size,"form-control input-sm",$disabled,"",'ajax_combo3("ElgRuleMasterSave.php","#ElgRuleMaster","#ShowList","",".body_overlay","ShowTbl")','Eligibility Condition');
    ?><script>ajax_combo3("ElgRuleMasterSave.php","#ElgRuleMaster","#ShowList","",".body_overlay","ShowList");</script><?
}

if($_GET['spcl_value']=='ShowTbl' and $CondId!='')
{
    ?><script>$("#abc").show();</script><?
    include("ElgRuleMasterTbl.php");
}

if($_GET['spcl_value']=='ShowList')
{
    ?><script>$("#abc").show();</script><?
    include("ElgRuleMasterList.php");
}

if($_GET['spcl_value']=='DeleteRule')
{
    ?><script>$("#abc").hide();</script><?
    $DeleteId=$_GET['del_id'];
    $SqlDelete="update CtExmElgMaster set EntryStat='0' where Id='$DeleteId' and EntryStat='1' limit 1";
    $ResDelete=fexecute($SqlDelete);
    ?><script>$("#abc").show();</script><?
    ?><script>ajax_combo3("ElgRuleMasterSave.php","#ElgRuleMaster","#ShowList","",".body_overlay","ShowList");</script><?
    if($ResDelete)
    {
        new_alert('fa fa-check', 'SUCCESS', 'Workflow Criteria Details Deleted Successfully...!', 'Green', 'close','','','');
        exit();
    }
    else
    {
        new_alert('fa fa-warning', 'WARNING', 'Failed To Delete Workflow Criteria Details...!', 'Red', 'close','','','');
        exit();
    }
}

if($_GET['spcl_value']=='HeadLevelAtKt' and $CondId=='13')
{
    $DeleteId=$_GET['del_id'];
    $ArrOfEmIdCondEmId=explode("22.22",$DeleteId);
    $MyVar="CondEmId_".$ArrOfEmIdCondEmId[0];
    $SqlExamSub="select EsId, EsType, EsThPr, EsParent, EsName from ExamSub where EsType IN ('E','H') and EsEmId IN ( '" . implode($$MyVar, "', '") . "' ) and EntryStat='1' order by EsType, EsThPr";
    $ResExamSub=fexecute($SqlExamSub);
    while($GetExamSub=farray_fetch($ResExamSub))
    {
        extract($GetExamSub);
        
        if($EsType=='E')
        {
            $ArrOfPartEsId[]=$EsId;
            $ArrOfPartEsThPr[]=$EsThPr;
            $ArrOfPartEsParent[]=$EsParent;
            $ArrOfPartEsName[]=$EsName;
        }
        elseif($EsType=='H')
        {
            $ArrOfHeadEsType[]=$EsType;
            $ArrOfHeadEsThPr[]=$EsThPr;
            $ArrOfHeadEsParent[]=$EsParent;
            $ArrOfHeadEsName[]=$EsName;
        }
    }

    foreach($ArrOfHeadEsType as $Index1 => $SingleEsType)
    {
        $CheckForCode=$ArrOfPartEsThPr[array_search($ArrOfHeadEsParent[$Index1],$ArrOfPartEsId)]."-".$ArrOfHeadEsThPr[$Index1];
        $CheckForName=$ArrOfPartEsName[array_search($ArrOfHeadEsParent[$Index1],$ArrOfPartEsId)]."-".$ArrOfHeadEsName[$Index1];
        if(!in_array($CheckForCode,$ArrCheckForCode))
        {
            $ArrCheckForCode[]=$CheckForCode;
            $ArrCheckForName[]=$CheckForName;
        }
    }

    ?>
    <table>
    <?
    foreach($ArrCheckForCode as $Index2 => $SingleCheckForCode)
    {
        ?>
        <tr>
        <td width="60%"><? echo $ArrCheckForName[$Index2];?></td>
        <td width="40%"><input type="number" name="HeadAtKtVal_<? echo $ArrOfEmIdCondEmId[0]?>[]" id="HeadAtKtVal_<? echo $ArrOfEmIdCondEmId[0]?>[]"></td>
        <input type="hidden" name="HeadAtKtCode_<? echo $ArrOfEmIdCondEmId[0]?>[]" id="HeadAtKtCode_<? echo $ArrOfEmIdCondEmId[0]?>[]" value="<? echo $SingleCheckForCode; ?>">
        <input type="hidden" name="HeadAtKtDesc_<? echo $ArrOfEmIdCondEmId[0]?>[]" id="HeadAtKtDesc_<? echo $ArrOfEmIdCondEmId[0]?>[]" value="<? echo $ArrCheckForName[$Index2]; ?>">
        </tr>
        <?
    }
    ?>
    </table>
    <?
}

if($_GET['spcl_value']=='ElgRuleMaster' and $CondId!='11' and $CondId!='14' and $CondId!='13')
{
    ?><script>$("#abc").show();</script><?
    $SnSrNo=GetSnSrNo($sel_session);
    $ExmSrNo=GetExmSrNo($ExmId);

    foreach($HidArrayOfEmId as $HidIndex => $HidEmId)
    {
        $CondCriteria="CondCrit_".$HidEmId;
        $CondValue="CondVal_".$HidEmId;
        $CondEmId="CondEmId_".$HidEmId;

        $PostCondCriteria=$_POST[$CondCriteria];
        $PostCondValue=$_POST[$CondValue];
        $PostCondEmId=$_POST[$CondEmId];

        $EmSrNo=GetEmSrNo($HidEmId);
        $CondEmSrNo=GetEmSrNo($PostCondEmId);

        if($PostCondCriteria!='' and $PostCondValue!='' and $PostCondEmId!='')
        {
            $SqlInsert="insert into CtExmElgMaster (`SnNo`, `SnSrNo`, `ExmId`, `ExmSrNo`, `WrkFlwId`, `EmId`, `CondEmId`, `CondId`, `CondCriteria`, `CondValue`,`EmSrNo`,`CondEmSrNo`, `EntryStat`, `EntryTime`, `EntryBy`) 
            values ('$sel_session', '$SnSrNo', '$ExmId', '$ExmSrNo', '$WrkFlwId', '$HidEmId', '$PostCondEmId', '$CondId', '$PostCondCriteria', '$PostCondValue','$EmSrNo','$CondEmSrNo','1','$CurrentTime','$login_id')";
            $ResInsert=fexecute($SqlInsert);
        }
    }
    
    ?><script>ajax_combo3("ElgRuleMasterSave.php","#ElgRuleMaster","#ShowList","",".body_overlay","ShowTbl");</script><?
    if($ResInsert)
    {
        new_alert('fa fa-check', 'SUCCESS', 'Workflow Criteria Details Saved Successfully...!', 'Green', 'close','','','');
        exit();
    }
    else
    {
        new_alert('fa fa-warning', 'WARNING', 'Failed To Save Workflow Criteria Details...!', 'Red', 'close','','','');
        exit();
    }
}

if($_GET['spcl_value']=='ElgRuleMaster' and ($CondId=='11' OR $CondId=='14') )
{
    ?><script>$("#abc").show();</script><?
    $SnSrNo=GetSnSrNo($sel_session);
    $ExmSrNo=GetExmSrNo($ExmId);
    
    foreach($HidArrayOfEmId as $HidIndex => $HidEmId)
    {
        $CondCriteria="CondCrit_".$HidEmId;
        $CondValue="CondVal_".$HidEmId;
        $CondEmId="CondEmId_".$HidEmId;

        unset($ArrCondEmSrNo);
        unset($PostCondEmId);

        $PostCondCriteria=$_POST[$CondCriteria];
        $PostCondValue=$_POST[$CondValue];
        $PostCondEmId=$_POST[$CondEmId];
        
        foreach($PostCondEmId as $SingleCondEmId)
        {
            $ArrCondEmSrNo[]=GetEmSrNo($SingleCondEmId);
        }

        $PipeOfCondEmId='';
        $PipeOfCondEmSrNo='';
        if(sizeof($PostCondEmId>0))
        {
            $PipeOfCondEmId="|".implode("|",$PostCondEmId)."|";
            $PipeOfCondEmSrNo="|".implode("|",$ArrCondEmSrNo)."|";
        }
        

        $EmSrNo=GetEmSrNo($HidEmId);

        if($PostCondCriteria!='' and $PostCondValue!='' and $PipeOfCondEmId!='' and $PipeOfCondEmId!='||')
        {
            $SqlInsert="insert into CtExmElgMaster (`SnNo`, `SnSrNo`, `ExmId`, `ExmSrNo`, `WrkFlwId`, `EmId`, `CondEmId`, `CondId`, `CondCriteria`, `CondValue`,`EmSrNo`,`CondEmSrNo`, `EntryStat`, `EntryTime`, `EntryBy`) 
            values ('$sel_session', '$SnSrNo', '$ExmId', '$ExmSrNo', '$WrkFlwId', '$HidEmId', '$PipeOfCondEmId', '$CondId', '$PostCondCriteria', '$PostCondValue','$EmSrNo','$PipeOfCondEmSrNo','1','$CurrentTime','$login_id')";
            $ResInsert=fexecute($SqlInsert);
        }
    }
    
    ?><script>ajax_combo3("ElgRuleMasterSave.php","#ElgRuleMaster","#ShowList","",".body_overlay","ShowTbl");</script><?
    if($ResInsert)
    {
        new_alert('fa fa-check', 'SUCCESS', 'Workflow Criteria Details Saved Successfully...!', 'Green', 'close','','','');
        exit();
    }
    else
    {
        new_alert('fa fa-warning', 'WARNING', 'Failed To Save Workflow Criteria Details...!', 'Red', 'close','','','');
        exit();
    }
}

if($_GET['spcl_value']=='ElgRuleMaster' and $CondId=='13')
{
    ?><script>$("#abc").show();</script><?
    $SnSrNo=GetSnSrNo($sel_session);
    $ExmSrNo=GetExmSrNo($ExmId);
    
    foreach($HidArrayOfEmId as $HidIndex => $HidEmId)
    {
        $CondCriteria="CondCrit_".$HidEmId;
        $CondValue="HeadAtKtVal_".$HidEmId;
        $CondCode="HeadAtKtCode_".$HidEmId;
        $CondDesc="HeadAtKtDesc_".$HidEmId;
        $CondEmId="CondEmId_".$HidEmId;

        unset($ArrCondEmSrNo);
        unset($PostCondEmId);
        unset($PostCondValue);
        unset($PostCondCriteria);
        unset($PostCondCode);
        unset($PostCondDesc);
        unset($ArrFinalSingleCondValue);
        unset($ArrFinalSingleCondCode);
        unset($ArrFinalSingleCondDesc);

        $PostCondCriteria=$_POST[$CondCriteria];
        $PostCondValue=$_POST[$CondValue];
        $PostCondCode=$_POST[$CondCode];
        $PostCondDesc=$_POST[$CondDesc];
        $PostCondEmId=$_POST[$CondEmId];
        

        foreach($PostCondValue as $Index1 => $SingleCondValue1)
        {
            if($SingleCondValue1!='')
            {
                $ArrFinalSingleCondValue[]=$SingleCondValue1;
                $ArrFinalSingleCondCode[]=$PostCondCode[$Index1];
                $ArrFinalSingleCondDesc[]=$PostCondDesc[$Index1];
            }
        }

        if(sizeof($ArrFinalSingleCondValue)>0)
        {
            $PipeCondValue="|".implode("|",$ArrFinalSingleCondValue)."|";
            $PipeCondCode="|".implode("|",$ArrFinalSingleCondCode)."|";
            $PipeCondDesc="|".implode("|",$ArrFinalSingleCondDesc)."|";
            $PipePostCondValue=$PipeCondCode."*".$PipeCondValue."*".$PipeCondDesc;
        }

        foreach($PostCondEmId as $SingleCondEmId)
        {
            $ArrCondEmSrNo[]=GetEmSrNo($SingleCondEmId);
        }

        $PipeOfCondEmId='';
        $PipeOfCondEmSrNo='';
        if(sizeof($PostCondEmId>0))
        {
            $PipeOfCondEmId="|".implode("|",$PostCondEmId)."|";
            $PipeOfCondEmSrNo="|".implode("|",$ArrCondEmSrNo)."|";
        }
        

        $EmSrNo=GetEmSrNo($HidEmId);

        if($PostCondCriteria!='' and $PostCondValue!='' and $PipeOfCondEmId!='')
        {
            $SqlInsert="insert into CtExmElgMaster (`SnNo`, `SnSrNo`, `ExmId`, `ExmSrNo`, `WrkFlwId`, `EmId`, `CondEmId`, `CondId`, `CondCriteria`, `CondValue`,`EmSrNo`,`CondEmSrNo`, `EntryStat`, `EntryTime`, `EntryBy`) 
            values ('$sel_session', '$SnSrNo', '$ExmId', '$ExmSrNo', '$WrkFlwId', '$HidEmId', '$PipeOfCondEmId', '$CondId', '$PostCondCriteria', '$PipePostCondValue','$EmSrNo','$PipeOfCondEmSrNo','1','$CurrentTime','$login_id')";
            $ResInsert=fexecute($SqlInsert);
        }
    }
    
    ?><script>ajax_combo3("ElgRuleMasterSave.php","#ElgRuleMaster","#ShowList","",".body_overlay","ShowTbl");</script><?
    if($ResInsert)
    {
        new_alert('fa fa-check', 'SUCCESS', 'Workflow Criteria Details Saved Successfully...!', 'Green', 'close','','','');
        exit();
    }
    else
    {
        new_alert('fa fa-warning', 'WARNING', 'Failed To Save Workflow Criteria Details...!', 'Red', 'close','','','');
        exit();
    }
}
?>