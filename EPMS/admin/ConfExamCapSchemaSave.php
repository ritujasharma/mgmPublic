<?
require_once("../shared/shared_files.php");
extract($_POST);
$login_id=$_SESSION['login_id'];
$SpclId=$_REQUEST['del_id'];
$SpclValue=$_REQUEST['spcl_value'];
?><script>$("#Entpdf").prop("disabled", true);</script><?

if($SpclValue=="MCaptSchmId")
{
    $ArrBlank=["QualUniType","QualId","QualPattern","ExmName","ExmSrNo","ExmSub","ExmTotal","ExmDedLvl","ExmDedPercent","ExmEndTree","ExmStat"];
    foreach($ArrBlank as $Element)
    {
        ?><script>$("#<?echo $Element;?>").val("");</script><?
    }
    ?>
    <script>
        ajax_combo3("ConfExamCapSchemaSave.php","#ConfExamCapSchema","#ShowSchemaList","",".body_overlay","ShowSchemaList");
        $("#ExmId").val("");
        $("#BtnSave").val("Save");
        $("#BtnSave").attr("onclick",'ajax_combo3("ConfExamCapSchemaSave.php","#ConfExamCapSchema","#SaveMessage","",".body_overlay","SaveExamSchema")');
    </script>
    <?
}
elseif($SpclValue=="QualUniType")
{
    $ArrBlank=["QualId","QualPattern","ExmName","ExmSrNo","ExmSub","ExmTotal","ExmDedLvl","ExmDedPercent","ExmEndTree","ExmStat"];
    foreach($ArrBlank as $Element)
    {
        ?><script>$("#<?echo $Element;?>").val("");</script><?
    }
    SelectMarkCaptQualification(" and MCaptSchmId='$MCaptSchmId' and QualUniType='$QualUniType'","1","form-control input-sm","QualId",'ajax_combo3("ConfExamCapSchemaSave.php","#ConfExamCapSchema","#DivQualPatrn","",".body_overlay","QualId");');
    ?>
    <script>
        ajax_combo3("ConfExamCapSchemaSave.php","#ConfExamCapSchema","#ShowSchemaList","",".body_overlay","ShowSchemaList");
        $("#ExmId").val("");
        $("#BtnSave").val("Save");
        $("#BtnSave").attr("onclick",'ajax_combo3("ConfExamCapSchemaSave.php","#ConfExamCapSchema","#SaveMessage","",".body_overlay","SaveExamSchema")');
    </script>
    <?
}
elseif($SpclValue=="QualId")
{
    $ArrBlank=["QualPattern","ExmName","ExmSrNo","ExmSub","ExmTotal","ExmDedLvl","ExmDedPercent","ExmEndTree","ExmStat"];
    foreach($ArrBlank as $Element)
    {
        ?><script>$("#<?echo $Element;?>").val("");</script><?
    }

    $TQualPattern=get_val("select QualPattern from MarkCaptQualMaster where QualId='$QualId' limit 1","QualPattern");
    SelectCodes(" and CdId='$TQualPattern'","1","form-control input-sm","QualPattern",'ajax_combo3("ConfExamCapSchemaSave.php","#ConfExamCapSchema","#SaveMessage","",".body_overlay","QualPattern");',$compl,"","PAT");
    ?>
    <script>
        ajax_combo3("ConfExamCapSchemaSave.php","#ConfExamCapSchema","#ShowSchemaList","",".body_overlay","ShowSchemaList");
        $("#ExmId").val("");
        $("#BtnSave").val("Save");
        $("#BtnSave").attr("onclick",'ajax_combo3("ConfExamCapSchemaSave.php","#ConfExamCapSchema","#SaveMessage","",".body_overlay","SaveExamSchema")');
    </script>
    <?
}
elseif($SpclValue=="QualPattern")
{
    $ArrBlank=["ExmName","ExmSrNo","ExmSub","ExmTotal","ExmDedLvl","ExmDedPercent","ExmEndTree","ExmStat"];
    foreach($ArrBlank as $Element)
    {
        ?><script>$("#<?echo $Element;?>").val("");</script><?
    }
    ?>
    <script>
        ajax_combo3("ConfExamCapSchemaSave.php","#ConfExamCapSchema","#ShowSchemaList","",".body_overlay","ShowSchemaList");
        $("#ExmId").val("");
        $("#BtnSave").val("Save");
        $("#BtnSave").attr("onclick",'ajax_combo3("ConfExamCapSchemaSave.php","#ConfExamCapSchema","#SaveMessage","",".body_overlay","SaveExamSchema")');
    </script>
    <?
}
elseif($SpclValue=="SaveExamSchema")
{
    // Validation Starts...
    $ValidArray=["ExmName", "ExmSrNo", "ExmSub", "ExmTotal", "ExmDedLvl", "ExmDedPercent", "ExmEndTree", "ExmStat"];
    foreach($ValidArray as $HtmlEle)
    {
        if($$HtmlEle=='')
        {
            new_alert('fa fa-warning', 'WARNING', 'Please Select / Enter All Fields...!', 'Red', 'close','','','',$HtmlEle);
            exit();
        }
    }
    // Validation Ends...

    $DupExmSrNo=get_val("select ExmId from MarkCaptExmMaster where MCaptSchmId='$MCaptSchmId' and QualId='$QualId' and ExmSrNo='$ExmSrNo' limit 1","ExmId");
    if($DupExmSrNo!='')
    {
        new_alert('fa fa-warning', 'WARNING', 'Exam Sr. No. Already In Use...!', 'Red', 'close','','','','ExmSrNo','ExmSrNo');
        exit();
    }

    $InsMarkCaptExmMaster="INSERT INTO `MarkCaptExmMaster`(`MCaptSchmId`, `QualId`, `ExmName`, `ExmSrNo`, `ExmSub`, `ExmTotal`, `ExmChildTotal`, `ExmDedLvl`, `ExmDedPercent`, `ExmEndTree`, `ExmStat`, `EntryStat`, `EntryBy`, `EntryTime`) VALUES ('$MCaptSchmId', '$QualId', '$ExmName', '$ExmSrNo', '$ExmSub', '$ExmTotal', '$ExmChildTotal', '$ExmDedLvl', '$ExmDedPercent', '$ExmEndTree', '$ExmStat', 'E', '$login_id', '$CurrentTime')";
    $ResMarkCaptExmMaster=fexecute($InsMarkCaptExmMaster);

    if($ResMarkCaptExmMaster)
    {
        $ArrBlank=["ExmName", "ExmSrNo", "ExmSub", "ExmTotal", "ExmDedLvl", "ExmDedPercent", "ExmEndTree", "ExmStat"];
        foreach($ArrBlank as $Element)
        {
            ?><script>$("#<?echo $Element;?>").val("");</script><?
        }

        ?>
        <script>
            ajax_combo3("ConfExamCapSchemaSave.php","#ConfExamCapSchema","#ShowSchemaList","",".body_overlay","ShowSchemaList");
        </script>
        <?

        new_alert('fa fa-check', 'Success', 'Exam Details Defined Successfully...!', 'Green', 'close','','','','');
        exit();
    }
    else
    {
        new_alert('fa fa-warning', 'Warning', 'Unable To Define Exam Details...!', 'Red', 'close','','','','');
        exit();
    }
}
elseif($SpclValue=="ShowSchemaList")
{
    require("ConfExamCapSchemaTbl.php");
}
elseif($SpclValue=="EditSchema")
{
    $SqlMarkCaptExmMaster="select * from MarkCaptExmMaster where ExmId='$SpclId' limit 1";
    $ResMarkCaptExmMaster=fexecute($SqlMarkCaptExmMaster);
    $RowMarkCaptExmMaster=farray_fetch($ResMarkCaptExmMaster);
    extract($RowMarkCaptExmMaster);
    $SqlMarkCaptQualMaster="select QualUniType, QualPattern from MarkCaptQualMaster where QualId='$QualId' limit 1";
    $ResMarkCaptQualMaster=fexecute($SqlMarkCaptQualMaster);
    $RowMarkCaptQualMaster=farray_fetch($ResMarkCaptQualMaster);
    extract($RowMarkCaptQualMaster);
    $ValidArray=["MCaptSchmId","QualUniType","QualId","QualPattern","ExmName","ExmSrNo","ExmSub","ExmTotal","ExmDedLvl","ExmDedPercent","ExmEndTree","ExmStat"];
    foreach($ValidArray as $SingleField)
    {
        ?><script>$("#<? echo $SingleField; ?>").val("<? echo $$SingleField; ?>");</script><?
    }
    ?><script>
        $("#ExmId").val("<? echo $ExmId; ?>");
        $("#BtnSave").val("Update");
        $("#BtnSave").attr("onclick",'ajax_combo3("ConfExamCapSchemaSave.php","#ConfExamCapSchema","#SaveMessage","",".body_overlay","UpdateQualSchema")');
    </script><?
}
elseif($SpclValue=="UpdateQualSchema")
{
    // Validation Starts...
    $ValidArray=["MCaptSchmId","QualUniType","QualId","QualPattern","ExmName","ExmSrNo","ExmSub","ExmTotal","ExmDedLvl","ExmDedPercent","ExmEndTree","ExmStat"];
    foreach($ValidArray as $HtmlEle)
    {
        if($$HtmlEle=='')
        {
            new_alert('fa fa-warning', 'WARNING', 'Please Select / Enter All Fields...!', 'Red', 'close','','','',$HtmlEle);
            exit();
        }
    }

    $DupExmSrNo=get_val("select ExmId from MarkCaptExmMaster where MCaptSchmId='$MCaptSchmId' and QualId='$QualId' and ExmSrNo='$ExmSrNo' and ExmId!='$ExmId' limit 1","ExmId");
    if($DupExmSrNo!='')
    {
        new_alert('fa fa-warning', 'WARNING', 'Exam Sr. No. Already In Use...!', 'Red', 'close','','','','ExmSrNo','ExmSrNo');
        exit();
    }
    // Validation Ends...

    $UpdMarkCaptExmMaster="update MarkCaptExmMaster set ExmName='$ExmName', ExmSrNo='$ExmSrNo', ExmSub='$ExmSub', ExmTotal='$ExmTotal', ExmChildTotal='$ExmChildTotal', ExmDedLvl='$ExmDedLvl', ExmDedPercent='$ExmDedPercent', ExmEndTree='$ExmEndTree', ExmStat='$ExmStat' where ExmId='$ExmId' limit 1";
    $ResMarkCaptExmMaster=fexecute($UpdMarkCaptExmMaster);

    if($ResMarkCaptExmMaster)
    {
        $ArrBlank=["ExmName","ExmSrNo","ExmSub","ExmTotal","ExmDedLvl","ExmDedPercent","ExmEndTree","ExmStat"];
        foreach($ArrBlank as $Element)
        {
            ?><script>$("#<?echo $Element;?>").val("");</script><?
        }

        ?>
        <script>
            ajax_combo3("ConfExamCapSchemaSave.php","#ConfExamCapSchema","#ShowSchemaList","",".body_overlay","ShowSchemaList");
            $("#ExmId").val("");
            $("#BtnSave").val("Save");
            $("#BtnSave").attr("onclick",'ajax_combo3("ConfExamCapSchemaSave.php","#ConfExamCapSchema","#SaveMessage","",".body_overlay","SaveExamSchema")');
        </script>
        <?

        new_alert('fa fa-check', 'Success', 'Subject Details Updated Successfully...!', 'Green', 'close','','','','');
        exit();
    }
    else
    {
        new_alert('fa fa-warning', 'Warning', 'Unable To Update Subject Details...!', 'Red', 'close','','','','');
        exit();
    }
}
?>