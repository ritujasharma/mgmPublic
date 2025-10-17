
    <div class="body_overlay"><div><img src="../images/loading11.gif" width="80px" height="80px"/></div></div><?
    $FormId="#ApplyForPgCet";
    $QueryPreAdmStudRequest="select StudReqExtra,EntryStat from  `PreAdmStudRequest`  where StudReqSnNo='$StuSnNo' and StudReqAdmMode='3' and StudReqAdmModeId='$AdmModeId' and StudReqStuId='$StuId' and StudReqPayStat='1' and StudReqStat='1'";
    $ResQueryPreAdmStudRequest=fexecute($QueryPreAdmStudRequest);
    $PreAdmStudRequestData=farray_fetch($ResQueryPreAdmStudRequest);
    extract($PreAdmStudRequestData);
    $mode='add';
    if(!empty(trim($StudReqExtra)))
    {
        $mode='edit';
    }
    $DecodeStudReqExtra=json_decode($StudReqExtra);
  
    $SqlCtCetCentMaster="SELECT CtCgId,CtTotalIntake FROM `CtCetCentMaster` where SnNo='$StuSnNo' and AdmModeId='$AdmModeId' and EntryStat='1'";
    $ResCtCetCentMaster=fexecute($SqlCtCetCentMaster);
    unset($ArrCtCgId); $ArrCenterIntake=array();
    while($CtCetCentMasterData=farray_fetch($ResCtCetCentMaster))
    {
        extract($CtCetCentMasterData);
        $ArrCenterIntake[$CtCgId]=$CtTotalIntake;
        $ArrCtCgId[]=$CtCgId; ?>
        <input type="hidden" name="ArrCenterIntake_<? echo $AdmModeId;?>[<? echo $CtCgId;?>]" id="ArrCenterIntake_<? echo $AdmModeId;?>" value="<? echo $CtTotalIntake;?>"><?
    }
    $implodeArrCtCgId="'".implode("','",$ArrCtCgId)."'";

    for($i=1;$i<=$prefCounter;$i++)
    {
        $PrefWiseExmCent='';
        foreach($DecodeStudReqExtra as $DecodeExtra)
        {
            if(empty($PrefWiseExmCent)){ $PrefWiseExmCent=$DecodeExtra->$i; }
        }?>

        <div class="form-group col-md-12" style="margin-bottom:15px;">
            <label class="control-label col-md-2"> Preference - <? echo $i;?></label>
            <div class="form-group col-md-10">
                <? 
                $SpclPara=$i.'|'.$AdmModeId;
                select_PreAdmCenters('1',$required,'350',"form-control input-sm",$disabled,"CgId in ($implodeArrCtCgId) and ",$label,'ajax_combo3("ApplyForPgCetSave.php","'.$FormId.'","#ShowMsg","",".body_overlay","RemoveCentFromAnotherpref","'.$SpclPara.'")',$compl,$AllId,$AllLabel,'ExmCentPref'.$AdmModeId.'_'.$i,'1');?>
                <input type="hidden" name="HidExmCentPref<? echo $AdmModeId.'_'.$i?>" id="HidExmCentPref<? echo $AdmModeId.'_'.$i?>" value="">
                
            </div>
        </div>
        <script>
            $('#ExmCentPref<? echo $AdmModeId.'_'.$i;?>').val('<? echo $PrefWiseExmCent; ?>');
            $('#HidExmCentPref<? echo $AdmModeId.'_'.$i;?>').val('<? echo $PrefWiseExmCent; ?>');
        </script>
        <?$del_id=$i;
        $CurrentCenterId=$PrefWiseExmCent;
        for($ik=1;$ik<=$prefCounter;$ik++)
        {
            if($ik!=$del_id and !empty($CurrentCenterId))
            {?>
                <script>$("#ExmCentPref<? echo $AdmModeId.'_'.$ik;?> option[value='<? echo $CurrentCenterId;?>']").hide();</script><?
            }
            if($i==$del_id and !empty($CenterId))
            {
                ?> <script> $('#HidExmCentPref<? echo $AdmModeId.'_'.$ik;?>').val('<? echo $CurrentCenterId?>');</script><?
            } 
        }
    }?>
          
    <div class="form-group col-md-12" style="margin-bottom:15px;">
        <div class="form-group col-md-5" id="ShowMsg"> </div>
        <div class="form-group col-md-2">
            <input class="btn btn-success btn-sm" type="button" name="btn_CentSave" id="btn_CentSave<? echo $AdmModeId;?>" value="Save Preferences" style="margin-top:22px;" onclick='ajax_combo3("ApplyForPgCetSave.php","<? echo $FormId;?>","#ShowMsg","",".body_overlay","SaveExmCenter","<? echo $AdmModeId;?>");' disabled/>
        </div>
        <div class="form-group col-md-2" >
            <input class="btn btn-danger btn-sm" type="button" name="btn_close" id="btn_close" value="Cancel" style="margin-top:22px;" data-dismiss="modal" aria-label="Close" />
        </div>
    </div>
    <span id="ShowErrorMsg<? echo $AdmModeId;?>" style="color:red;"> </span>
    <input type="hidden" name="StuIdForCent" id="StuIdForCent" value="<? echo $StuId;?>" >
    <input type="hidden" name="AdmModeId_<? echo $AdmModeId;?>" id="AdmModeId<? echo $AdmModeId;?>" value="<? echo $AdmModeId;?>" >
    <input type="hidden" name="prefCounter<? echo $AdmModeId;?>" id="prefCounter" value="<? echo $prefCounter;?>" >
    <input type="hidden" name="mode<? echo $AdmModeId;?>" id="mode" value="<? echo $mode;?>" >
    <input type="hidden" name="SnNo" id="SnNo" value="<? echo $StuSnNo;?>" >
    <?
    if($EntryStat=='A')
    {
        ?><script> 
            $("#btn_CentSave<? echo $AdmModeId;?>").prop("disabled",true);
	        $('#btn_CentSave<? echo $AdmModeId;?>').attr('onclick','');
	        $('#ShowErrorMsg<? echo $AdmModeId;?>').html('Entrance Exam Approved Successfully');
        </script><?
    }
    else 
    {
        ?><script> 
            $("#btn_CentSave<? echo $AdmModeId;?>").prop("disabled",false);
            $('#ShowErrorMsg<? echo $AdmModeId;?>').html('');
            $('#btn_CentSave<? echo $AdmModeId;?>').attr('onclick','ajax_combo3("ApplyForPgCetSave.php","<? echo $FormId;?>","#ShowMsg","",".body_overlay","SaveExmCenter","<? echo $AdmModeId;?>");');
        </script><?
    }
    ?>

