<?
require_once("../shared/shared_files.php");
extract($_POST);
$login_id=$_SESSION['login_id'];
$SpclId=$_REQUEST['del_id'];
$SpclValue=$_REQUEST['spcl_value'];

if($SpclValue=="HeadType")
{
    $ValidArray=['AdmFeeCurType','AdmClgFee','AdmUniFee','AdmStuType','AdmStuStat','AdmStuCate','AdmClgType','AdmSocRes','AdmStuSex','AdmFeePhStat','AdmStuQuota','AdmCoType','AdmFeeStat'];
    foreach($ValidArray as $HtmlEle)
    {
        ?><script>$("#<? echo $HtmlEle;?>").val("");</script><?
    } 

    ?>
    <script>
        $("#AdmClgFee").prop("disabled",true);
        $("#AdmUniFee").prop("disabled",true);
    </script>
    <?
    $GetFeeHeadType=get_val("select HeadType from ExamFeesHead where HeadId='$AdmFeeHead' limit 1","HeadType");
    $ArrOfHeadType=explode("|",$GetFeeHeadType);
    if($_SESSION['CgId']=='')
    {
        if(in_array('1',$ArrOfHeadType)){ ?> <script>$("#AdmUniFee").prop("disabled",false);</script> <? }
        if(in_array('2',$ArrOfHeadType)){ ?> <script>$("#AdmClgFee").prop("disabled",false);</script> <? }
    }
    elseif($_SESSION['CgId']!='')
    {
        if(in_array('2',$ArrOfHeadType)){ ?> <script>$("#AdmClgFee").prop("disabled",false);</script> <? }
        ?> <script>$("#AdmUniFee").prop("disabled",true);</script> <?
    }
    

}
elseif($SpclValue=="SaveSchema")
{
    $ValidArray=["AdmFeeHead","AdmFeeCurType","AdmFeePhStat","AdmStuType","AdmStuStat","AdmStuCate","AdmClgType","AdmStuSex","AdmStuQuota","AdmCoType","AdmFeeStat","StuAdmMode"];
    foreach($ValidArray as $Index => $HtmlEle)
    {
        if($$HtmlEle=='')
        {
            new_alert('fa fa-warning', 'WARNING', 'Please Select / Enter All Fields...!', 'Red', 'close','','','',$HtmlEle);
            exit();
        }
    }

    $PipeAdmStuType="|".implode("|",$AdmStuType)."|";
    $PipeAdmStuStat="|".implode("|",$AdmStuStat)."|";
    $PipeAdmStuCate="|".implode("|",$AdmStuCate)."|";
    $PipeAdmClgType="|".implode("|",$AdmClgType)."|";
    if(sizeof($AdmSocRes)>0){ $PipeAdmSocRes="|".implode("|",$AdmSocRes)."|"; }
    $PipeAdmStuSex="|".implode("|",$AdmStuSex)."|";
    $PipeAdmStuQuota="|".implode("|",$AdmStuQuota)."|";
    $PipeAdmCoType="|".implode("|",$AdmCoType)."|";
    $PipeAdmFeePhStat="|".implode("|",$AdmFeePhStat)."|";

    if($AdmClgFee==''){ $AdmClgFee='0'; }
    if($AdmUniFee==''){ $AdmUniFee='0'; }
    $AdmFeeAmount="|".$AdmUniFee."|".$AdmClgFee."|";
    $AdmFeeHeadType="|1|2|";
    $PipeStuAdmMode="|".implode("|",$StuAdmMode)."|";

    $SqlInsertFees="INSERT INTO `AdmFeeStructure`(`AdmFeeId`, `FeeSchmId`, `AdmFeeHead`, `AdmClgFee`, `AdmUniFee`, `AdmStuType`, `AdmStuStat`, `AdmStuCate`, `AdmClgType`, `AdmSocRes`, `AdmStuSex`, `AdmStuQuota`, `AdmCoType`, `AdmFeeStat`, `EntryStat`, `EntryBy`, `EntryTime`, `AdmFeeCurType`, `AdmFeePhStat`, `AdmFeeAmount`, `AdmFeeHeadType`,`StuAdmMode`) VALUES ('','$FeeSchmId','$AdmFeeHead','$AdmClgFee','$AdmUniFee','$PipeAdmStuType','$PipeAdmStuStat','$PipeAdmStuCate','$PipeAdmClgType','$PipeAdmSocRes','$PipeAdmStuSex','$PipeAdmStuQuota','$PipeAdmCoType','$AdmFeeStat','E','$login_id','$CurrentTime','$AdmFeeCurType','$PipeAdmFeePhStat','$AdmFeeAmount','$AdmFeeHeadType','$PipeStuAdmMode')";
    $ResInsertFees=fexecute($SqlInsertFees);

    $ValidArray=["AdmFeeHead", "AdmClgFee", "AdmUniFee","AdmStuType","AdmStuStat","AdmStuCate","AdmClgType","AdmSocRes","AdmStuSex","AdmStuQuota","AdmCoType","AdmFeePhStat","StuAdmMode"];
    foreach($ValidArray as $Index => $HtmlEle)
    {
        ?><script>$("#<? echo $HtmlEle;?>").val("");</script><?
    }

    if($ResInsertFees)
    {
        new_alert('fa fa-success', 'Success', 'Admission Fee Structure Details Saved Successfully...!', 'Green', 'close','','','','');
        ?><script>
        ajax_combo3("AdmFeeMasterSave.php","#AdmFeesMaster","#ShowSchemaList","",".body_overlay","ShowSchemaList");
        </script><?
        exit();
    }
    else {
        new_alert('fa fa-warning', 'WARNING', 'Unable To Save Fees Structure...!', 'Red', 'close','','','','');
        exit();
    }
}

elseif($SpclValue=="EditSchema")
{
    $del_id=$_REQUEST['del_id'];
    $SqlEdit="select * from AdmFeeStructure where AdmFeeId='$del_id'";
    $ResEdit=fexecute($SqlEdit);
    $DataEdit=farray_fetch($ResEdit);
    extract($DataEdit);
    $ArrAdmStuType='"'.implode('","',array_filter(explode("|",$AdmStuType))).'"';
    $ArrAdmStuStat='"'.implode('","',array_filter(explode("|",$AdmStuStat))).'"';
    $ArrAdmStuCate='"'.implode('","',array_filter(explode("|",$AdmStuCate))).'"';
    $ArrAdmClgType='"'.implode('","',array_filter(explode("|",$AdmClgType))).'"';
    $ArrAdmSocRes='"'.implode('","',array_filter(explode("|",$AdmSocRes))).'"';
    $ArrAdmStuSex='"'.implode('","',array_filter(explode("|",$AdmStuSex))).'"';
    $ArrAdmStuQuota='"'.implode('","',array_filter(explode("|",$AdmStuQuota))).'"';
    $ArrAdmCoType='"'.implode('","',array_filter(explode("|",$AdmCoType))).'"';
    $ArrAdmFeePhStat='"'.implode('","',array_filter(explode("|",$AdmFeePhStat))).'"';
    $ArrStuAdmMode='"'.implode('","',array_filter(explode("|",$StuAdmMode))).'"';

    $ArrAdmFeeAmount=array_filter(explode("|",$AdmFeeAmount));
    $AdmClgFee=$ArrAdmFeeAmount[2];
    $AdmUniFee=$ArrAdmFeeAmount[1];
    $ValidArray=['AdmFeeHead','AdmClgFee','AdmUniFee','AdmFeeStat','AdmFeeCurType'];
    foreach($ValidArray as $HtmlEle)
    {
        ?><script>$("#<? echo $HtmlEle;?>").val("<? echo $$HtmlEle; ?>");</script><?
    }

    $Array1=['AdmStuType','AdmStuStat','AdmStuCate','AdmClgType','AdmSocRes','AdmStuSex','AdmStuQuota','AdmCoType','AdmFeePhStat','StuAdmMode'];
    $Array2=[$ArrAdmStuType,$ArrAdmStuStat,$ArrAdmStuCate,$ArrAdmClgType,$ArrAdmSocRes,$ArrAdmStuSex,$ArrAdmStuQuota,$ArrAdmCoType,$ArrAdmFeePhStat,$ArrStuAdmMode];
    foreach ($Array1 as $Index => $value) 
    {
        $Element=$Array2[$Index];
        ?><script>$("#<?echo $value;?>").val([<? echo $Element; ?>]);</script><?
    }

    ?>
    <script>
        $("#AdmClgFee").prop("disabled",true);
        $("#AdmUniFee").prop("disabled",true);
    </script>
    <?
    $GetFeeHeadType=get_val("select HeadType from ExamFeesHead where HeadId='$AdmFeeHead' limit 1","HeadType");
    $ArrOfHeadType=explode("|",$GetFeeHeadType);
    if($_SESSION['CgId']=='')
    {
        if(in_array('1',$ArrOfHeadType)){ ?> <script>$("#AdmUniFee").prop("disabled",false);</script> <? }
        if(in_array('2',$ArrOfHeadType)){ ?> <script>$("#AdmClgFee").prop("disabled",false);</script> <? }
    }
    elseif($_SESSION['CgId']!='')
    {
        if(in_array('2',$ArrOfHeadType)){ ?> <script>$("#AdmClgFee").prop("disabled",false);</script> <? }
        ?> <script>$("#AdmUniFee").prop("disabled",true);</script> <?
    }
    
    ?><script>
       // $("#AdmStuType").val([<? echo $ArrAdmStuType; ?>]);
       $("#BtnSchemaSave").val("Update");
       $('#BtnSchemaSave').attr('onclick','return ajax_combo3("AdmFeeMasterSave.php","#AdmFeesMaster","#SaveMessage","",".body_overlay","update_Schema","<? echo $AdmFeeId; ?>");');
    </script><? 
   
}
elseif($SpclValue=="update_Schema")
{
    $ValidArray=["AdmFeeHead","AdmFeeCurType","AdmFeePhStat","AdmStuType","AdmStuStat","AdmStuCate","AdmClgType","AdmStuSex","AdmStuQuota","AdmCoType","AdmFeeStat"];
    foreach($ValidArray as $Index => $HtmlEle)
    {
        if($$HtmlEle=='')
        {
            new_alert('fa fa-warning', 'WARNING', 'Please Select / Enter All Fields...!', 'Red', 'close','','','',$HtmlEle);
            exit();
        }
    }
    $del_id=$_REQUEST['del_id'];
    $PipeAdmStuType="|".implode("|",$AdmStuType)."|";
    $PipeAdmStuStat="|".implode("|",$AdmStuStat)."|";
    $PipeAdmStuCate="|".implode("|",$AdmStuCate)."|";
    $PipeAdmClgType="|".implode("|",$AdmClgType)."|";
    if(sizeof($AdmSocRes)>0){ $PipeAdmSocRes="|".implode("|",$AdmSocRes)."|"; }
    $PipeAdmStuSex="|".implode("|",$AdmStuSex)."|";
    $PipeAdmStuQuota="|".implode("|",$AdmStuQuota)."|";
    $PipeAdmCoType="|".implode("|",$AdmCoType)."|";
    $PipeAdmFeePhStat="|".implode("|",$AdmFeePhStat)."|";

    if($AdmClgFee==''){ $AdmClgFee='0'; }
    if($AdmUniFee==''){ $AdmUniFee='0'; }
    $AdmFeeAmount="|".$AdmUniFee."|".$AdmClgFee."|";
    $AdmFeeHeadType="|1|2|";
    $PipeStuAdmMode="|".implode("|",$StuAdmMode)."|";

    $SqlUpdate="update AdmFeeStructure set AdmFeeHead='$AdmFeeHead', AdmClgFee='$AdmClgFee', AdmUniFee='$AdmUniFee', AdmStuType='$PipeAdmStuType', AdmStuStat='$PipeAdmStuStat', AdmStuCate='$PipeAdmStuCate', AdmClgType='$PipeAdmClgType', AdmSocRes='$PipeAdmSocRes' , AdmStuSex='$PipeAdmStuSex', AdmStuQuota='$PipeAdmStuQuota' ,AdmCoType='$PipeAdmCoType', AdmFeeStat='$AdmFeeStat' ,AdmFeeCurType='$AdmFeeCurType', AdmFeePhStat='$PipeAdmFeePhStat', AdmFeeAmount='$AdmFeeAmount', AdmFeeHeadType='$AdmFeeHeadType', StuAdmMode = '$PipeStuAdmMode' where AdmFeeId='$del_id'";
    $ResUpdate=fexecute($SqlUpdate);
    $ValidArray=["AdmFeeHead","AdmFeeCurType","AdmFeePhStat", "AdmClgFee", "AdmUniFee","AdmStuType","AdmStuStat","AdmStuCate","AdmClgType","AdmSocRes","AdmStuSex","AdmStuQuota","AdmCoType","AdmFeeStat","StuAdmMode"];
    foreach($ValidArray as $Index => $HtmlEle)
    {
        ?><script>$("#<? echo $HtmlEle;?>").val("");</script><?
    }
    ?><script>$("#BtnSchemaSave").val("Save");
    $('#BtnSchemaSave').attr('onclick','return ajax_combo3("AdmFeeMasterSave.php","#AdmFeesMaster","#SaveMessage","",".body_overlay","SaveSchema");');
    </script><? 
    if($ResUpdate)
    {
        new_alert('fa fa-success', 'Success', 'Admission Fee Structure Details Updated Successfully...!', 'Green', 'close','','','','');
        ?><script>
        ajax_combo3("AdmFeeMasterSave.php","#AdmFeesMaster","#ShowSchemaList","",".body_overlay","ShowSchemaList");
        </script><?
        exit();
    }
    else {
        new_alert('fa fa-warning', 'WARNING', 'Unable To Update Admission Fee Structure Details...!', 'Red', 'close','','','','');
        exit();
    }

}
elseif($SpclValue=="ShowSchemaList")
{
    require("AdmFeeMasterTbl.php");
}
?>