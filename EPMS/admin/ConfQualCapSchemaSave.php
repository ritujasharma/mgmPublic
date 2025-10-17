<?
require_once("../shared/shared_files.php");
extract($_POST);
$login_id=$_SESSION['login_id'];
$SpclId=$_REQUEST['del_id'];
$SpclValue=$_REQUEST['spcl_value'];
?><script>$("#Entpdf").prop("disabled", true);</script><?

if($SpclValue=="MCaptSchmId")
{
    $ArrBlank=["QualUniType","QualName","QualPattern","QualDuration","QualTotal","QualDedLvl","QualDedPercent","QualEndTree","QualStat"];
    foreach($ArrBlank as $Element)
    {
        ?><script>$("#<?echo $Element;?>").val("");</script><?
    }
    ?>
    <script>
        ajax_combo3("ConfQualCapSchemaSave.php","#ConfQualCapSchema","#ShowSchemaList","",".body_overlay","ShowSchemaList");
        $("#QualId").val("");
        $("#BtnSave").val("Save");
        $("#BtnSave").attr("onclick",'ajax_combo3("ConfQualCapSchemaSave.php","#ConfQualCapSchema","#SaveMessage","",".body_overlay","SaveQualSchema")');
    </script>
    <?
}
elseif($SpclValue=="QualUniType")
{
    $ArrBlank=["QualName","QualPattern","QualDuration","QualTotal","QualDedLvl","QualDedPercent","QualEndTree","QualStat"];
    foreach($ArrBlank as $Element)
    {
        ?><script>$("#<?echo $Element;?>").val("");</script><?
    }
    ?>
    <script>
        ajax_combo3("ConfQualCapSchemaSave.php","#ConfQualCapSchema","#ShowSchemaList","",".body_overlay","ShowSchemaList");
        $("#QualId").val("");
        $("#BtnSave").val("Save");
        $("#BtnSave").attr("onclick",'ajax_combo3("ConfQualCapSchemaSave.php","#ConfQualCapSchema","#SaveMessage","",".body_overlay","SaveQualSchema")');
    </script>
    <?
}
elseif($SpclValue=="QualPattern")
{
    // $ArrBlank=["QualDuration","QualTotal","QualDedLvl","QualDedPercent","QualEndTree","QualStat"];
    // foreach($ArrBlank as $Element)
    // {
    //     ?><script>$("#<?echo $Element;?>").val("");</script><?
    // }
    ?>
    <script>
        // ajax_combo3("ConfQualCapSchemaSave.php","#ConfQualCapSchema","#ShowSchemaList","",".body_overlay","ShowSchemaList");
    </script>
    <?
}
elseif($SpclValue=="SaveQualSchema")
{
    // Validation Starts...
    $ValidArray=["MCaptSchmId", "QualUniType", "QualName", "QualPattern", "QualDuration", "QualTotal", "QualDedLvl", "QualDedPercent", "QualEndTree", "QualStat"];
    foreach($ValidArray as $HtmlEle)
    {
        if($$HtmlEle=='')
        {
            new_alert('fa fa-warning', 'WARNING', 'Please Select / Enter All Fields...!', 'Red', 'close','','','',$HtmlEle);
            exit();
        }
    }
    // Validation Ends...

    $InsMarkCaptQualMaster="INSERT INTO `MarkCaptQualMaster`(`MCaptSchmId`, `QualUniType`, `QualName`, `QualPattern`, `QualDuration`, `QualTotal`, `QualDedLvl`, `QualDedPercent`, `QualStat`, `EntryStat`, `QualEndTree`,  `EntryBy`, `EntryTime`) VALUES ('$MCaptSchmId', '$QualUniType', '$QualName', '$QualPattern', '$QualDuration', '$QualTotal', '$QualDedLvl', '$QualDedPercent', '$QualStat', 'E', '$QualEndTree', '$login_id', '$CurrentTime')";
    $ResMarkCaptQualMaster=fexecute($InsMarkCaptQualMaster);

    if($ResMarkCaptQualMaster)
    {
        $ArrBlank=["QualUniType", "QualName", "QualPattern", "QualDuration", "QualTotal", "QualDedLvl", "QualDedPercent", "QualEndTree", "QualStat"];
        foreach($ArrBlank as $Element)
        {
            ?><script>$("#<?echo $Element;?>").val("");</script><?
        }

        ?>
        <script>
            ajax_combo3("ConfQualCapSchemaSave.php","#ConfQualCapSchema","#ShowSchemaList","",".body_overlay","ShowSchemaList");
        </script>
        <?

        new_alert('fa fa-check', 'Success', 'Qualification Details Defined Successfully...!', 'Green', 'close','','','','');
        exit();
    }
    else
    {
        new_alert('fa fa-warning', 'Warning', 'Unable To Define Qualification Details...!', 'Red', 'close','','','','');
        exit();
    }
}
elseif($SpclValue=="ShowSchemaList")
{
    require("ConfQualCapSchemaTbl.php");
}
elseif($SpclValue=="EditSchema")
{
    $SqlMarkCaptQualMaster="select * from MarkCaptQualMaster where QualId='$SpclId' limit 1";
    $ResMarkCaptQualMaster=fexecute($SqlMarkCaptQualMaster);
    $RowMarkCaptQualMaster=farray_fetch($ResMarkCaptQualMaster);
    extract($RowMarkCaptQualMaster);
    $ValidArray=['MCaptSchmId', 'QualUniType', 'QualName', 'QualPattern', 'QualDuration', 'QualTotal', 'QualDedLvl', 'QualDedPercent', 'QualStat', 'QualEndTree'];
    foreach($ValidArray as $SingleField)
    {
        ?><script>$("#<? echo $SingleField; ?>").val("<? echo $$SingleField; ?>");</script><?
    }
    ?><script>
        $("#QualId").val("<? echo $QualId; ?>");
        $("#BtnSave").val("Update");
        $("#BtnSave").attr("onclick",'ajax_combo3("ConfQualCapSchemaSave.php","#ConfQualCapSchema","#SaveMessage","",".body_overlay","UpdateQualSchema")');
    </script><?
}
elseif($SpclValue=="UpdateQualSchema")
{
    // Validation Starts...
    $ValidArray=["MCaptSchmId", "QualUniType", "QualName", "QualPattern", "QualDuration", "QualTotal", "QualDedLvl", "QualDedPercent", "QualEndTree", "QualStat"];
    foreach($ValidArray as $HtmlEle)
    {
        if($$HtmlEle=='')
        {
            new_alert('fa fa-warning', 'WARNING', 'Please Select / Enter All Fields...!', 'Red', 'close','','','',$HtmlEle);
            exit();
        }
    }
    // Validation Ends...

    $UpdMarkCaptQualMaster="update MarkCaptQualMaster set QualName='$QualName', QualPattern='$QualPattern', QualDuration='$QualDuration', QualTotal='$QualTotal', QualDedLvl='$QualDedLvl', QualDedPercent='$QualDedPercent', QualEndTree='$QualEndTree', QualStat='$QualStat' where QualId='$QualId' limit 1";
    $ResMarkCaptQualMaster=fexecute($UpdMarkCaptQualMaster);

    if($ResMarkCaptQualMaster)
    {
        $ArrBlank=["QualUniType", "QualName", "QualPattern", "QualDuration", "QualTotal", "QualDedLvl", "QualDedPercent", "QualEndTree", "QualStat"];
        foreach($ArrBlank as $Element)
        {
            ?><script>$("#<?echo $Element;?>").val("");</script><?
        }

        ?>
        <script>
            ajax_combo3("ConfQualCapSchemaSave.php","#ConfQualCapSchema","#ShowSchemaList","",".body_overlay","ShowSchemaList");
            $("#QualId").val("");
            $("#BtnSave").val("Save");
            $("#BtnSave").attr("onclick",'ajax_combo3("ConfQualCapSchemaSave.php","#ConfQualCapSchema","#SaveMessage","",".body_overlay","SaveQualSchema")');
        </script>
        <?

        new_alert('fa fa-check', 'Success', 'Qualification Details Updated Successfully...!', 'Green', 'close','','','','');
        exit();
    }
    else
    {
        new_alert('fa fa-warning', 'Warning', 'Unable To Update Qualification Details...!', 'Red', 'close','','','','');
        exit();
    }
}
?>