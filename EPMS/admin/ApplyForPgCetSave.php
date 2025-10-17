<?
require_once("../shared/shared_files.php");
extract($_POST);
$StuUniqId=$_SESSION['uniq_id'];
$logId=$_SESSION['login_id'];
$del_id=$_REQUEST['del_id'];
$TimeStamp=date('Y-m-d h:i:sa');

$ZPGHV=explode('|',$ZPGHV);
$StuSnNo=$ZPGHV[1];
$StuId=$ZPGHV[2];
$StuPhyHand=$ZPGHV[3];
$StuConstiCate=$ZPGHV[4];

if($_REQUEST['spcl_value']=='ShowSeqForId')
{
    if(in_array($del_id,$Chk))
    {
        $SequenceNo=$Seq + 1;?> 
        <script> $('#AdmModeIdSeqWise<?echo $del_id; ?>').val(<?echo $SequenceNo; ?>);
            $('#Seq').val(<?echo $SequenceNo; ?>);
        </script><?
    }
    else 
    {?> 
        <script> $('#AdmModeIdSeqWise<?echo $del_id; ?>').val('');</script><?
    }
    if(!empty($Chk))
    {?>
        <script> 
            $("#btn_save").prop("disabled",false);
            $('#btn_save').attr('onclick','return ajax_combo3("ApplyForPgCetSave.php","#ApplyForPgCet","#ShowTbl","",".body_overlay","SavePgCet");');
        </script><?
    }
    else 
    {?>
        <script> 
            $("#btn_save").prop("disabled",true);
            $('#btn_save').attr('onclick','');
        </script><?
    }?> 
    <script>ajax_combo3("ApplyForPgCetSave.php","#ApplyForPgCet","#SaveMsg","",".body_overlay","FetchFees");</script><? 
}
elseif($_REQUEST['spcl_value']=='FetchFees')
{
    asort($AdmModeIdSeqWise);
    $FirstTymflag='true';
    if(!empty($HidChk))
    { 
        $FirstTymflag='false'; 
    }
    foreach($AdmModeIdSeqWise as $AdmId => $AdmSeq )
    {
        if(in_array($AdmId,$Chk))
        {
            $AdmFeesSet=$_REQUEST['AdmIdWiseFeesSet_'.$AdmId];
            $CategoryWiseFees=array_filter(explode('*',$AdmFeesSet));
            if(!empty($CategoryWiseFees) and !empty($AdmId))
            {
                $FeeAmountIs='';
                if($FirstTymflag!='true')
                {
                    $FeeAmountIs=$CategoryWiseFees[3];
                }
                elseif($FirstTymflag=='true')
                {
                    $FirstTymflag='false';
                    $FeeAmountIs=$CategoryWiseFees[2];
                }
                ?><script> 
                    $("#Fees_<?echo $AdmId; ?>").text('<?echo $FeeAmountIs; ?>');
                    $("#HidFees_<?echo $AdmId; ?>").val('<?echo $FeeAmountIs; ?>');
                </script><?
            }//if(!empty($CategoryWiseFees) and !empty($AdmId))
            else
            {
                ?><script> $('#Chk_<? echo $AdmId;?>').prop('checked',false);</script><?
                new_alert('fa fa-warning', 'WARNING', 'Session Date is Expired or Fee Is Not Defined For Applied Entrance Examination ...!', 'Red', 'close','','','','',$Element); exit();
            }
        }
        elseif(!in_array($AdmId,$HidChk))
        {
            ?><script>$("#Fees_<?echo $AdmId; ?>").text(''); $("#HidFees_<?echo $AdmId; ?>").val(''); </script><?
        }
    }
    ?><script>  ajax_combo3("ApplyForPgCetSave.php","#ApplyForPgCet","#SaveMsg","",".body_overlay","ShowTotalFee");</script><?
}
elseif($_REQUEST['spcl_value']=='ShowTotalFee')
{
    unset($SumOfFee); unset($SumPayFees);
    if(!empty($Chk) and empty($HidChk))
    {
        $MergeArr=$Chk;
    }
    elseif(!empty($HidChk) and  empty($Chk))
    {
        $MergeArr=$HidChk;
    }
    elseif(!empty($HidChk) and  !empty($Chk))
    {
        $MergeArr=array_merge($Chk,$HidChk);
    }
    
    foreach($MergeArr as $AdmModeId)
    {
        $Fees=$_REQUEST['HidFees_'.$AdmModeId];
        if(!in_array($AdmModeId,$HidChk))
        {
            $SumPayFees[]=$Fees;
        }
       
        $SumOfFee[]=$Fees;
    }
    if(empty($SumPayFees)){ $SumPayFees[]=0;}
    ?><script> 
        $("#TotFees").text('<?echo array_sum($SumOfFee); ?>');
        $("#TotPayFees").text('<?echo array_sum($SumPayFees); ?>');
        $('#Amount').val('<?echo array_sum($SumPayFees); ?>')
    </script><?
}
elseif($_REQUEST['spcl_value']=='ShowTbl')
{
    include 'ApplyForPgCetTbl.php';
     ?><script>  ajax_combo3("ApplyForPgCetSave.php","#ApplyForPgCet","#SaveMsg","",".body_overlay","ShowTotalFee");</script><?
}
elseif($_REQUEST['spcl_value']=='PayAppFees')
{
    $Module=get_val("SELECT CdCode From codes where CdType='ADM_TYPE' and CdId='3' limit 1","CdCode");
    
    $ChkPaid=get_val("select PaymentId from PaymentResponse where Module='$Module' and SnNo='$StuSnNo' and UniqId='$StuUniqId' and StuId='$StuId' and PaymentStat='1' and PaymentType='1' limit 1 ","PaymentId");
    if($ChkPaid!='' and $TotPayFees=='0')
    {
        ?><script> ajax_combo3("ApplyForPgCetSave.php","#ApplyForPgCet","#ShowTbl","",".body_overlay","ShowTbl");</script><?
        new_alert('fa fa-check', 'SUCCESS', 'Application Fees Already Paid...!', 'Green', 'close','','',''); exit();
    }
    else
    {
        foreach($Chk as $AdmModeId)
        {
            $IsApply=get_val("select StudReqStuId from PreAdmStudRequest where StudReqSnNo='$StuSnNo' and StudReqStuId='$StuId' and StudReqUniqId='$StuUniqId' and StudReqStat='1' and StudReqPayStat='0' and StudReqAdmModeId='$AdmModeId' and StudReqAdmMode='3' limit 1","StudReqStuId");
            if(empty($IsApply))
            {
                ?><script> ajax_combo3("ApplyForPgCetSave.php","#ApplyForPgCet","#ShowTbl","",".body_overlay","ShowTbl");</script><?
                new_alert('fa fa-warning', 'WARNING', 'Please Apply For Atleast One Apllication ...!', 'Red', 'close','','','','',$Element); exit();
            }
        }
        if(empty($Chk))
        {
            ?><script> ajax_combo3("ApplyForPgCetSave.php","#ApplyForPgCet","#ShowTbl","",".body_overlay","ShowTbl");</script><?
            new_alert('fa fa-warning', 'WARNING', 'Please Apply For Atleast One Apllication ...!', 'Red', 'close','','','','',$Element); exit();
        }
       
        $StuContactSql ="SELECT StuMobNo, StuEmailId from TabStuAddress where StuUniqId='$StuUniqId' and StuId='$StuId' and StuStat='1' limit 1";
        $ResStuContactSql = fexecute($StuContactSql);
        $GetStuContactSql = farray_fetch($ResStuContactSql);
        extract($GetStuContactSql);
        $AdmModeId="|".implode("|",$Chk)."|";
        
        $ArrPayInfoHeaders=["Module","PaymentAmnt","SnNo","UniqId","StuId","EsId","Email","Mobile","MasterId"];
        $ArrPayInfoValues=[$Module,$Amount,$StuSnNo,$StuUniqId,$StuId,$AdmModeId,$StuEmailId,$StuMobNo,$StuId];
    
        $StrPayInfoHeaders=implode("*", $ArrPayInfoHeaders);
        $StrPayInfoValues=implode("*", $ArrPayInfoValues);

        $ArrPayInfo=[$StrPayInfoHeaders, $StrPayInfoValues];
        $StrPayInfo=implode("^", $ArrPayInfo);
        
        $OnClick = "../MOPG/PayRequest.php?A=".base64_encode($StrPayInfo);?>
        <script> window.location.href='<? echo $OnClick;?>';</script><?
    }
}
elseif($_REQUEST['spcl_value']=='SavePgCet')
{
    if(empty($Chk) and $mode=='fresh')
    {
        ?><script> ajax_combo3("ApplyForPgCetSave.php","#ApplyForPgCet","#ShowTbl","",".body_overlay","ShowTbl");</script><?
        new_alert('fa fa-warning', 'WARNING', 'Please Apply For Atleast One Apllication ...!', 'Red', 'close','','','','',$Element); exit();
    }
    $WrkFlwPId=get_val("SELECT WrkFlwPId FROM `CtWrkFlwProcess` WHERE `WrkFlwId` ='3' and WrkFlwStatus='E' limit 1","WrkFlwPId");

    $UpdPreAdmStudRequest="update PreAdmStudRequest set StudReqStat='0' where StudReqSnNo='$StuSnNo' and StudReqStuId='$StuId' and StudReqUniqId='$StuUniqId' and StudReqStat='1' and StudReqPayStat='0' and StudReqAdmMode='3'";
    $ResUpdPreAdmStudRequest=fexecute($UpdPreAdmStudRequest);
    foreach($Chk as $AdmModeId)
    {
        $Fees=$_REQUEST['HidFees_'.$AdmModeId];
        $AdmMnode=$_REQUEST['AdmMnode'.$AdmModeId];
        $SqlPreAdmStudRequest="INSERT INTO `PreAdmStudRequest`(`StudReqSnNo`, `StudReqAdmModeId`, `StudReqStuId`, `StudReqUniqId`, `StudReqAmnt`, `StudReqRollNo`, `StudReqCent`, `StudReqPayStat`, `StudReqStat`, `EntryStat`, `EntryBy`, `EntryTime`,`StudReqAdmMode`,`StudReqSeq`) VALUES ('$StuSnNo','$AdmModeId','$StuId','$StuUniqId','$Fees','','','','1','$WrkFlwPId','$login_id','$TimeStamp','$AdmMnode','$AdmModeIdSeqWise[$AdmModeId]')";
        $ResSqlPreAdmStudRequest=fexecute($SqlPreAdmStudRequest);
        
    }
    ?><script>ajax_combo3("ApplyForPgCetSave.php","#ApplyForPgCet","#ShowTbl","",".body_overlay","ShowTbl");</script><?
    if($ResSqlPreAdmStudRequest and $UpdPreAdmStudRequest)
    {
        new_alert('fa fa-check', 'SUCCESS', 'Application Saved Successfully...!', 'Green', 'close','','',''); exit();
    }
    elseif(!$ResSqlPreAdmStudRequest and $UpdPreAdmStudRequest)
    {
        new_alert('fa fa-check', 'SUCCESS', 'Application Removed Successfully...!', 'Green', 'close','','',''); exit();
    }
    else
    {
        new_alert('fa fa-warning', 'WARNING', 'Something Went Wrong, Please Try Again...!', 'Red', 'close','','',''); exit();
    }
    
}
elseif($_REQUEST['spcl_value']=='ShowModalTblView')
{
    include 'ApplyForPgCetModalTbl.php';
}
elseif($_REQUEST['spcl_value']=='ShowModalView')
{
    $Arrdel_id=array_filter(explode('|',$del_id));
    $prefCounter=$Arrdel_id[0];
    $PaymentStat=$Arrdel_id[1];
    $StuId=$Arrdel_id[2];
    $AdmModeId=$Arrdel_id[3];
    $StuSnNo=$Arrdel_id[4];

    if($PaymentStat=='1')
    {
        include 'ApplyForPgCetModalTbl.php';
    }
    else 
    {?>
        <div class="form-group col-md-12" style="margin-bottom:15px;">
            <span style="color:red"> This Provision Will Open After Payment Only</span>
        </div> <?
    }
}
elseif($_REQUEST['spcl_value']=='RemoveCentFromAnotherpref')
{
    $ArrDelId=array_filter(explode('|',$del_id));
    $PrefId=$ArrDelId[0];
    $AdmModeId=$_REQUEST['AdmModeId_'.$ArrDelId[1]];
    $CurrentCenterId=$_REQUEST['ExmCentPref'.$AdmModeId.'_'.$PrefId];
    $HidCurrentCenterId=$_REQUEST['HidExmCentPref'.$AdmModeId.'_'.$PrefId];
    $prefCounter=$_REQUEST['prefCounter'.$AdmModeId];
    for($i=1;$i<=$prefCounter;$i++)
    {
        $CenterId=$_REQUEST['ExmCentPref'.$AdmModeId.'_'.$i];
        if($i!=$PrefId and !empty($CurrentCenterId))
        {?>
             <script>$("#ExmCentPref<? echo $AdmModeId.'_'.$i;?> option[value='<? echo $CurrentCenterId;?>']").hide();</script><?
        }
        if($i==$PrefId and !empty($CenterId))
        {
            ?> <script> $('#HidExmCentPref<? echo $AdmModeId.'_'.$i;?>').val('<? echo $CurrentCenterId?>');</script><?
        }
        if(empty($CurrentCenterId))
        {
            ?> <script> $("#ExmCentPref<? echo $AdmModeId.'_'.$i; ?> option[value='<? echo $HidCurrentCenterId;?>']").show();</script><?
        }
    }
}
elseif($_REQUEST['spcl_value']=='SaveExmCenter')
{
    unset($ArrExmCentPref);
    unset($JsonArrExmCentPref);
    
    $AdmModeId=$_REQUEST['AdmModeId_'.$del_id];
    $prefCounter=$_REQUEST['prefCounter'.$AdmModeId];
    $mode=$_REQUEST['mode'.$AdmModeId];
    for($i=1;$i<=$prefCounter;$i++)
    {
        $CenterId=$_REQUEST['ExmCentPref'.$AdmModeId.'_'.$i];
        $ArrExmCentPref=array_filter($ArrExmCentPref);
        if(in_array($CenterId,$ArrExmCentPref))
        {
            new_alert('fa fa-warning', 'WARNING', 'Please Select Unique Preferences...!', 'RED', 'close','','','','ExmCentPref'.$AdmModeId.'_'.$i);exit();
        }
        $JsonArrExmCentPrefWise=array($i=>$CenterId);
        $JsonArrExmCentPref[]=$JsonArrExmCentPrefWise;
        $ArrExmCentPref[]=$CenterId;
    }
    
    $ArrExmCentPref=array_filter($ArrExmCentPref);
    if(empty($ArrExmCentPref) and $mode!='edit')
    {
        new_alert('fa fa-warning', 'WARNING', 'Please Select Atleast One  Preferences...!', 'RED', 'close','','',''); exit();
    }
    if(!empty($ArrExmCentPref)){   $EncodeExmCentPref=json_encode($JsonArrExmCentPref); }else{ $EncodeExmCentPref=''; }
   
    $UpdQuery="update `PreAdmStudRequest` set StudReqExtra='$EncodeExmCentPref' where StudReqSnNo='$SnNo' and StudReqAdmMode='3' and StudReqAdmModeId='$AdmModeId' and StudReqStuId='$StuIdForCent' and StudReqPayStat='1' and StudReqStat='1'";
    $ResUpdQuery=fexecute($UpdQuery); 
    change_log($StuIdForCent,$EncodeExmCentPref,$AdmModeId,"ENT_EXMCENT");?>

    <script> ajax_combo3("ApplyForPgCetSave.php","#ApplyForPgCet","#ShowTblView<? echo $AdmModeId; ?>","",".body_overlay","ShowModalView","<? echo $prefCounter.'|1|'.$StuIdForCent.'|'.$AdmModeId.'|'.$SnNo; ?>");</script><?

    if($ResUpdQuery)
    {   
        new_alert('fa fa-check', 'SUCCESS', 'Exam Center Preferences Details Saved Successfully...!', 'Green', 'close','','',''); exit();
    }
    else
    {
        new_alert('fa fa-warning', 'WARNING', 'Something Went Wrong, Please Try Again...!', 'Red', 'close','','',''); exit();
    }
   
}
?>