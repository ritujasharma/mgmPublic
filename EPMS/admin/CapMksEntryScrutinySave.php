<?php
require_once("../shared/shared_files.php");
extract($_POST);
$Id=$_GET['del_id'];
$login_id=$_SESSION['login_id'];
$TimeStamp=date('Y-m-d h:i:sa');
$SpclValue=$_REQUEST['spcl_value'];
$CgId=$sel_college=$_SESSION['CgId'];
$UniqBCode=trim(substr($TxtBatchOrBNo,1));

if($SpclValue=="ShowAnsDetails" or $SpclValue=="ShowAnsDetails1")
{
    if($TxtBatchOrBNo=='')
    {
        new_alert('fa fa-check', 'WARNING', 'Please Enter Answersheet Barcode OR BNo...!', 'Red', 'close','','','','TxtBatchOrBNo');
        exit();
    }
    include("CapMksEntryScrutinyTbl.php");
}
elseif($SpclValue=='VerifyMarks')
{
    if($TxtMks > $EsMaxMarks and $Remark=='')
    {
        new_alert('fa fa-close', 'WARNING', 'Entered Marks Should Not Be Greater Than '.$EsMaxMarks.'...!', 'Red', 'close','','','',"TxtMks","TxtMks");
        exit();
    }
    elseif(!is_numeric($TxtMks) and $Remark=='')
    {
        new_alert('fa fa-close', 'WARNING', 'Entered Marks Should Be Numeric...!', 'Red', 'close','','','',"TxtMks","TxtMks");
        exit();
    }
    else
    {
        if(PARAM_CONFIG_MODE=='MUHS' and $EsPassMarks>0)
        {
            //$TxtMks=round($TxtMks);
            $TxtMks=($TxtMks);
        }
        
        if($EsPassMarks>$TxtMks) 
        { 
            $PassFailStat='0'; 
        }
        else 
        { 
            $PassFailStat='1'; 
        }

        $ArrOfStatus=CapMarksEntry($MarksId,$CgId,$AfId,$EfId,$EfRgId,$TxtMks,$Grace,$PassFailStat,'','C',$login_id,$CurrentTime,$BarCode,$Remark,$AutoId);
        if($ArrOfStatus[0]=='1')
        {
            ?><script>$("#ConfirmMarks").prop('disabled',false);</script><?php
            new_alert($ArrOfStatus[4], $ArrOfStatus[2], $ArrOfStatus[1], $ArrOfStatus[3], 'close','','','','','');
            exit();
        }
        else
        {
            new_alert('fa fa-close', 'WARNING', 'Marks Verification Failed. Please Try Again...!', 'Red', 'close','','','',"TxtMks","TxtMks");
            exit();
        }
    }
}
elseif($SpclValue=='ConfirmMarks' or $SpclValue=='CorrectMarks')
{
    if($TxtMks > $EsMaxMarks)
    {
        new_alert('fa fa-close', 'WARNING', 'Entered Marks Should Not Be Greater Than '.$EsMaxMarks.'...!', 'Red', 'close','','','',"TxtMks","TxtMks");
        exit();
    }
    elseif(!is_numeric($TxtMks))
    {
        new_alert('fa fa-close', 'WARNING', 'Entered Marks Should Be Numeric...!', 'Red', 'close','','','',"TxtMks","TxtMks");
        exit();
    }
    else
    {
        if(PARAM_CONFIG_MODE=='MUHS' and $EsPassMarks>0)
        {
            //$TxtMks=round($TxtMks);
            $TxtMks=($TxtMks);
        }
        
        if($EsPassMarks>$TxtMks) 
        { 
            $PassFailStat='0'; 
        }
        else 
        { 
            $PassFailStat='1'; 
        }
        $IpsAddress=$_SESSION['IpsAddress'];
        $ArrOfStatus=CapMarksEntry($MarksId,$CgId,$AfId,$EfId,$EfRgId,$TxtMks,$Grace,$PassFailStat,'','E',$login_id,$CurrentTime,$BarCode,$Remark,$AutoId);
        $FinalMarks=RunEvaluationCriteria($EmVal,$EmValDev,$EsPassMarks,$EsMaxMarks,$MarksId,$AfId,$EfId);
        if($FinalMarks!='NAN')
        {
            if($EsPassMarks>$FinalMarks) 
            { 
                $PassFailStat='0'; 
            }
            else 
            { 
                $PassFailStat='1'; 
            }

            $GroupMasters=GroupDetails($SnNo,$ExmId,$ExmSrNo,$EmId);
            $ArrayOfSubIntExtId=SubjectIntExtId($EmId,'E');
            InsertMarks($sel_session, $SnSrNo, $ExmId, $ExmSrNo, $EmId, $EsId, $ChildEsId, $ChildSeq, $CgId, $EfRgId, $AfId, $EfId, $FinalMarks, $EsPassMarks, $EsMaxMarks, $Grace, $PassFailStat, $login_id, $CurrentTime, $ThfMarks, $IsReval, 'Y', 'N', $IpsAddress, $MacAddress);
            MarksCalculation($sel_session,$SnSrNo,$ExmId,$ExmSrNo,$EmId,$EsId,$EndOfSeq,$ChildEsId,$EfRgId,$AfId,$EfId,$CgId,$CurrentTime,'',$GroupMasters,'I',$ArrayOfSubIntExtId);
        }
        ?>
        <script>
            $("#TxtBatchOrBNo").val('');
            $("#Exminr").val('');
            $("#TxtMks").val('');
            $("#Remark").val('');
            $("#ShowAnsDetails").hide();
        </script>
        <?php
        if($ArrOfStatus[0]=='1')
        {
            new_alert($ArrOfStatus[4], $ArrOfStatus[2], $ArrOfStatus[1], $ArrOfStatus[3], 'close','','','','TxtBatchOrBNo','TxtBatchOrBNo');
            exit();
        }
        else
        {
            new_alert('fa fa-close', 'WARNING', 'Marks Confirmation Failed. Please Try Again...!', 'Red', 'close','','','',"TxtMks","TxtMks");
            exit();
        }
    }
}
?>