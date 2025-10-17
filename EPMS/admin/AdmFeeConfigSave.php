<?
require_once("../shared/shared_files.php");
extract($_POST);
$login_id=$_SESSION['login_id'];
date_default_timezone_set('Asia/Kolkata');
$TimeStamp=date('Y-m-d h:i:sa');
$SpclId=$_REQUEST['del_id'];
$SpclValue=$_REQUEST['spcl_value'];
?><script>$("#Entpdf").prop("disabled", true);</script><?

if($SpclValue=="SaveSchema")
{
    // Validation Starts...
    $ValidArray=['FeeSchmName', 'FeeSchmDesc', 'FeeSchmStat'];
    foreach($ValidArray as $HtmlEle)
    {
        if($$HtmlEle=='')
        {
            new_alert('fa fa-warning', 'WARNING', 'Please Select / Enter All Fields...!', 'Red', 'close','','','',$HtmlEle);
            $SaveDetails="False";
            exit();
        }
    }
    // Validation Ends...
    if($SaveDetails!="False")
    {
        $chkDup=get_val("select FeeSchmName from AdmFeeSchmMaster where FeeSchmName='$FeeSchmName' limit 1","FeeSchmName");
        if($chkDup!='')
        {
            $ArrBlank=['FeeSchmName'];
            foreach($ArrBlank as $Element)
            {
                ?><script>$("#<?echo $Element;?>").val("");</script><?
            }
            new_alert('fa fa-warning', 'WARNING', 'Schema Name Already In Use...!', 'Red', 'close','','','','');
            exit();
        }
        else
        {
            $InsAdmFeeSchmMaster="INSERT INTO `AdmFeeSchmMaster`(`FeeSchmName`, `FeeSchmDesc`, `FeeSchmStat`, `EntryStat`, `EntryBy`, `EntryTime`) VALUES ('$FeeSchmName', '$FeeSchmDesc', '$FeeSchmStat', 'E', '$login_id', '$TimeStamp')";
            $ResAdmFeeSchmMaster=fexecute($InsAdmFeeSchmMaster);
            $ValidArray=['FeeSchmName', 'FeeSchmDesc', 'FeeSchmStat'];
            foreach($ValidArray as $HtmlEle)
            {
                ?><script>$("#<? echo $HtmlEle;?>").val("");</script><?
            }
            ?><script>
                ajax_combo3("AdmFeeConfigSave.php","#AdmFeesConfig","#ShowSchemaList","",".body_overlay","ShowSchemaList");
               </script><?
            if($ResAdmFeeSchmMaster)
            {
                new_alert('fa fa-check', 'Success', 'Schema Defined Successfully...!', 'Green', 'close','','','','');
                exit();
            }
            else
            {
                new_alert('fa fa-warning', 'Warning', 'Unable To Define Schema...!', 'Red', 'close','','','','');
                exit();
            }
        }

    }
}
elseif($SpclValue=="EditSchema")
{
    $del_id=$_REQUEST['del_id'];
    $SqlEdit="select * from AdmFeeSchmMaster where FeeSchmId='$del_id'";
    $ResEdit=fexecute($SqlEdit);
    $DataEdit=farray_fetch($ResEdit);
    extract($DataEdit);
    $ValidArray=['FeeSchmName','FeeSchmDesc','FeeSchmStat'];
    foreach($ValidArray as $HtmlEle)
    {
        ?><script>$("#<? echo $HtmlEle;?>").val("<? echo $$HtmlEle; ?>");</script><?
    }

    ?><script>$("#BtnSchemaSave").val("Update");
    $('#BtnSchemaSave').attr('onclick','return ajax_combo3("AdmFeeConfigSave.php","#AdmFeesConfig","#SaveMessage","",".body_overlay","UpdateSchema","<? echo $FeeSchmId; ?>");');
    </script><?
    exit();
}
elseif($SpclValue=="UpdateSchema")
{
    $del_id=$_REQUEST['del_id'];
    $ValidArray=['FeeSchmName','FeeSchmDesc','FeeSchmStat'];
    foreach($ValidArray as $HtmlEle)
    {
        if($$HtmlEle=='')
        {
            new_alert('fa fa-warning', 'WARNING', 'Please Select / Enter All Fields...!', 'Red', 'close','','','',$HtmlEle);
            exit();
        }
    }  
    $chkDup=get_val("select FeeSchmId from AdmFeeSchmMaster where FeeSchmId!='$del_id' and FeeSchmName='$FeeSchmName' limit 1","FeeSchmId");
    if($chkDup and $FeeSchmName!='')
    {
        $ValidArray=['FeeSchmName'];
        foreach($ValidArray as $HtmlEle)
        {
            ?><script>$("#<? echo $HtmlEle;?>").val("");</script><?
            new_alert('fa fa-warning', 'WARNING', 'Schema Name Already In Use...!', 'Red', 'close','','','','');
            exit();
        }
    }
    else
    {
        $SqlUpdate="update AdmFeeSchmMaster  set FeeSchmName='$FeeSchmName',FeeSchmDesc='$FeeSchmDesc' ,FeeSchmStat='$FeeSchmStat', EntryStat='E', EntryBy='$login_id' ,EntryTime='$TimeStamp' where FeeSchmId='$del_id' limit 1";
        $ResUpdate=fexecute($SqlUpdate);
        $ValidArray=['FeeSchmName','FeeSchmDesc','FeeSchmStat'];
        foreach($ValidArray as $HtmlEle)
        {
            ?><script>$("#<? echo $HtmlEle;?>").val("");</script><?
        }
         ?><script>$("#BtnSchemaSave").val("Save");
        $('#BtnSchemaSave').attr('onclick','return ajax_combo3("AdmFeeConfigSave.php","#AdmFeesConfig","#SaveMessage","",".body_overlay","SaveSchema");');
        </script><?
        if($ResUpdate)
        {
            new_alert('fa fa-success', 'Success', 'Schema Details Updated successfully...!', 'Green', 'close','','','','');
            ?><script>
            ajax_combo3("AdmFeeConfigSave.php","#AdmFeesConfig","#ShowSchemaList","",".body_overlay","ShowSchemaList");
            </script><?
            exit();
        }
        else {
            new_alert('fa fa-warning', 'WARNING', 'Unable To Update Schema Details ...!', 'Red', 'close','','','','');
            exit();
        }
    }
}
elseif($SpclValue=="ShowSchemaList")
{
    require("AdmFeeConfigTbl.php");
}
?>