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
    $ValidArray=['MCaptSchmName','MCaptSchmDesc','MCaptSchmStat'];
    foreach($ValidArray as $HtmlEle)
    {
        if($$HtmlEle=='')
        {
            new_alert('fa fa-warning', 'WARNING', 'Please Select / Enter All Fields...!', 'Red', 'close','','','',$HtmlEle);
            exit();
        }
    } // Validation Ends...
    /*$chkDup=get_val("select MCaptSchmName from MarkCaptSchmMaster where MCaptSchmName='$MCaptSchmName' limit 1","MCaptSchmName");
    if($chkDup!='')
    {
        $ValidArray=['MCaptSchmName','MCaptSchmDesc','MCaptSchmStat'];
        foreach($ValidArray as $HtmlEle)
        {
            ?><script>$("#<? echo $HtmlEle;?>").val("");</script><?
        } 
        ?><script>
            ajax_combo3("DefMarksCapSchemaSave.php","#DefMarksCapSchema","#ShowSchemaList","",".body_overlay","ShowSchemaList");
        </script><?
        exit();
    }
    else
    {*/
        $InsMarkCaptSchmMaster="INSERT INTO `MarkCaptSchmMaster`(`MCaptSchmName`, `MCaptSchmDesc`, `MCaptSchmStat`, `EntryStat`, `EntryBy`, `EntryTime`) VALUES ('$MCaptSchmName', '$MCaptSchmDesc', '$MCaptSchmStat', 'E', '$login_id', '$CurrentTime')";
        $ResMarkCaptSchmMaster=fexecute($InsMarkCaptSchmMaster);

        if($ResMarkCaptSchmMaster)
        {
            $ArrBlank=['MCaptSchmName','MCaptSchmDesc','MCaptSchmStat'];
            foreach($ArrBlank as $Element)
            {
                ?><script>$("#<?echo $Element;?>").val("");</script><?
            }

            ?>
            <script>
                ajax_combo3("DefMarksCapSchemaSave.php","#DefMarksCapSchema","#ShowSchemaList","",".body_overlay","ShowSchemaList");
            </script>
            <?

            new_alert('fa fa-check', 'Success', 'Schema Defined Successfully...!', 'Green', 'close','','','','');
            exit();
        }
        else
        {
            new_alert('fa fa-warning', 'Warning', 'Unable To Define Schema...!', 'Red', 'close','','','','');
            exit();
        }
    //}
}
elseif($SpclValue=="EditSchema")
{
    $del_id=$_REQUEST['del_id'];
    $SqlEdit="select * from MarkCaptSchmMaster where MCaptSchmId='$del_id'";
    $ResEdit=fexecute($SqlEdit);
    $DataEdit=farray_fetch($ResEdit);
    extract($DataEdit);
    $ValidArray=['MCaptSchmName','MCaptSchmDesc','MCaptSchmStat'];
    foreach($ValidArray as $HtmlEle)
    {
        ?><script>$("#<? echo $HtmlEle;?>").val("<? echo $$HtmlEle; ?>");</script><?
    }
    ?><script>$("#BtnSchemaSave").val("Update");
    $('#BtnSchemaSave').attr('onclick','return ajax_combo3("DefMarksCapSchemaSave.php","#DefMarksCapSchema","#SaveMessage","",".body_overlay","UpdateSchm","<? echo $MCaptSchmId; ?>");');
    </script><?
    exit();
}
elseif($SpclValue=="UpdateSchm")
{
    $del_id=$_REQUEST['del_id'];
    $ValidArray=['MCaptSchmName','MCaptSchmDesc','MCaptSchmStat'];
    foreach($ValidArray as $HtmlEle)
    {
        if($$HtmlEle=='')
        {
            new_alert('fa fa-warning', 'WARNING', 'Please Select / Enter All Fields...!', 'Red', 'close','','','',$HtmlEle);
            exit();
        }
    }
    $chkDup=get_val("select MCaptSchmId from MarkCaptSchmMaster where MCaptSchmId!='$del_id' and MCaptSchmName='$MCaptSchmName' limit 1","MCaptSchmId");  
    if($chkDup and $MCaptSchmName!='')
    {
        $ValidArray=['MCaptSchmName'];
        foreach($ValidArray as $HtmlEle)
        {
            ?><script>$("#<? echo $HtmlEle;?>").val("");</script><?
            new_alert('fa fa-warning', 'WARNING', 'Schema Name Already In Use...!', 'Red', 'close','','','','');
            exit();
        }
    }
    else
    {
        $SqlUpdate="update MarkCaptSchmMaster  set MCaptSchmName='$MCaptSchmName',MCaptSchmDesc='$MCaptSchmDesc' ,MCaptSchmStat='$MCaptSchmStat', EntryStat='E', EntryBy='$login_id' ,EntryTime='$TimeStamp' where MCaptSchmId='$del_id' limit 1";
        $ResUpdate=fexecute($SqlUpdate);
        $ValidArray=['MCaptSchmName','MCaptSchmDesc','MCaptSchmStat'];
        foreach($ValidArray as $HtmlEle)
        {
            ?><script>$("#<? echo $HtmlEle;?>").val("");</script><?
        }
        ?><script>$("#BtnSchemaSave").val("Save");
        $('#BtnSchemaSave').attr('onclick','return ajax_combo3("DefMarksCapSchemaSave.php","#DefMarksCapSchema","#SaveMessage","",".body_overlay","SaveSchema");');
        </script><?
        if($ResUpdate)
        {
            new_alert('fa fa-success', 'Success', 'Schema Details Updated successfully...!', 'Green', 'close','','','','');
            ?><script>
            ajax_combo3("DefMarksCapSchemaSave.php","#DefMarksCapSchema","#ShowSchemaList","",".body_overlay","ShowSchemaList");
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
    require("DefMarksCapSchemaTbl.php");
}
?>