<?
require_once("../shared/shared_files.php");
extract($_POST);
$login_id=$_SESSION['login_id'];
$SpclId=$_REQUEST['del_id'];
$SpclValue=$_REQUEST['spcl_value'];
?><script>$("#Entpdf").prop("disabled", true);</script><?

if($SpclValue=="MCaptSchmId")
{
    $ArrBlank=["QualUniType","QualId","QualPattern","ExmId","SubName","SubTotal","SubMarkMode","SubChild","SubEndTree","SubStat"];
    foreach($ArrBlank as $Element)
    {
        ?><script>$("#<?echo $Element;?>").val("");</script><?
    }
    ?>
    <script>
        ajax_combo3("ConfSubCapSchemaSave.php","#ConfSubCapSchema","#ShowSchemaList","",".body_overlay","ShowSchemaList");
        $("#SubId").val("");
        $("#BtnSave").val("Save");
        $("#BtnSave").attr("onclick",'ajax_combo3("ConfSubCapSchemaSave.php","#ConfSubCapSchema","#SaveMessage","",".body_overlay","SaveSubSchema")');
    </script>
    <?
}
elseif($SpclValue=="QualUniType")
{
    $ArrBlank=["QualId","QualPattern","ExmId","SubName","SubTotal","SubMarkMode","SubChild","SubEndTree","SubStat"];
    foreach($ArrBlank as $Element)
    {
        ?><script>$("#<?echo $Element;?>").val("");</script><?
    }
    SelectMarkCaptQualification(" and MCaptSchmId='$MCaptSchmId' and QualUniType='$QualUniType'","1","form-control input-sm","QualId",'ajax_combo3("ConfSubCapSchemaSave.php","#ConfSubCapSchema","#DivQualPatrn","",".body_overlay","QualId");');
    ?>
    <script>
        ajax_combo3("ConfSubCapSchemaSave.php","#ConfSubCapSchema","#ShowSchemaList","",".body_overlay","ShowSchemaList");
        $("#SubId").val("");
        $("#BtnSave").val("Save");
        $("#BtnSave").attr("onclick",'ajax_combo3("ConfSubCapSchemaSave.php","#ConfSubCapSchema","#SaveMessage","",".body_overlay","SaveSubSchema")');
    </script>
    <?
}
elseif($SpclValue=="QualId")
{
    $ArrBlank=["QualPattern","ExmId","SubName","SubTotal","SubMarkMode","SubChild","SubEndTree","SubStat"];
    foreach($ArrBlank as $Element)
    {
        ?><script>$("#<?echo $Element;?>").val("");</script><?
    }

    $TQualPattern=get_val("select QualPattern from MarkCaptQualMaster where QualId='$QualId' limit 1","QualPattern");
    SelectCodes(" and CdId='$TQualPattern'","1","form-control input-sm","QualPattern",'ajax_combo3("ConfSubCapSchemaSave.php","#ConfSubCapSchema","#DivExam","",".body_overlay","QualPattern");',$compl,"","PAT");
    ?>
    <script>
        ajax_combo3("ConfSubCapSchemaSave.php","#ConfSubCapSchema","#ShowSchemaList","",".body_overlay","ShowSchemaList");
        $("#SubId").val("");
        $("#BtnSave").val("Save");
        $("#BtnSave").attr("onclick",'ajax_combo3("ConfSubCapSchemaSave.php","#ConfSubCapSchema","#SaveMessage","",".body_overlay","SaveSubSchema")');
    </script>
    <?
}
elseif($SpclValue=="QualPattern")
{
    $ArrBlank=["ExmId","SubName","SubTotal","SubMarkMode","SubChild","SubEndTree","SubStat"];
    foreach($ArrBlank as $Element)
    {
        ?><script>$("#<?echo $Element;?>").val("");</script><?
    }
    SelectMarkCaptExam(" and MCaptSchmId='$MCaptSchmId' and QualId='$QualId'","1","form-control input-sm","ExmId",'ajax_combo3("ConfSubCapSchemaSave.php","#ConfSubCapSchema","#SaveMessage","",".body_overlay","ExmId");');
    ?>
    <script>
        ajax_combo3("ConfSubCapSchemaSave.php","#ConfSubCapSchema","#ShowSchemaList","",".body_overlay","ShowSchemaList");
        $("#SubId").val("");
        $("#BtnSave").val("Save");
        $("#BtnSave").attr("onclick",'ajax_combo3("ConfSubCapSchemaSave.php","#ConfSubCapSchema","#SaveMessage","",".body_overlay","SaveSubSchema")');
    </script>
    <?
}
elseif($SpclValue=="ExmId")
{
    $ArrBlank=["SubName","SubTotal","SubMarkMode","SubChild","SubEndTree","SubStat"];
    foreach($ArrBlank as $Element)
    {
        ?><script>$("#<?echo $Element;?>").val("");</script><?
    }
    ?>
    <script>
        ajax_combo3("ConfSubCapSchemaSave.php","#ConfSubCapSchema","#ShowSchemaList","",".body_overlay","ShowSchemaList");
        $("#SubId").val("");
        $("#BtnSave").val("Save");
        $("#BtnSave").attr("onclick",'ajax_combo3("ConfSubCapSchemaSave.php","#ConfSubCapSchema","#SaveMessage","",".body_overlay","SaveSubSchema")');
    </script>
    <?
}
elseif($SpclValue=="MarkMode")
{
    ?>
        <select id="SubChild" name="SubChild[]" class="form-control input-sm" multiple style="height:60px;">
            <?
            $SqlCodes="select CdId, CdDesc from codes where CdType='MkModeVal' and CdSpFlag like '%|$SubMarkMode|%' order by CdSeq";
            $ResCodes=fexecute($SqlCodes);
            while($GetCodes=farray_fetch($ResCodes))
            {
                extract($GetCodes);
                ?><option value="<? echo $CdId; ?>"><? echo $CdDesc; ?></option><?
            }
            ?>
        </select>
    <?
}
elseif($SpclValue=="SaveSubSchema")
{
    // Validation Starts...
    $ValidArray=["SubName", "SubTotal", "SubMarkMode", "SubChild", "SubEndTree", "SubStat"];
    foreach($ValidArray as $HtmlEle)
    {
        if($$HtmlEle=='')
        {
            new_alert('fa fa-warning', 'WARNING', 'Please Select / Enter All Fields...!', 'Red', 'close','','','',$HtmlEle);
            exit();
        }
    }
    // Validation Ends...

    $SubChild="|".implode("|",$SubChild)."|";
    $InsMarkCaptSubMaster="INSERT INTO `MarkCaptSubMaster`(`MCaptSchmId`, `QualId`, `ExmId`, `SubName`, `SubTotal`, `SubMarkMode`, `SubChild`, `SubEndTree`, `SubStat`, `EntryStat`, `EntryBy`, `EntryTime`) VALUES ('$MCaptSchmId', '$QualId', '$ExmId', '$SubName', '$SubTotal', '$SubMarkMode', '$SubChild', '$SubEndTree', '$SubStat', 'E', '$login_id', '$CurrentTime')";
    $ResMarkCaptSubMaster=fexecute($InsMarkCaptSubMaster);

    if($ResMarkCaptSubMaster)
    {
        $ArrBlank=["SubName", "SubTotal", "SubMarkMode", "SubChild", "SubEndTree", "SubStat"];
        foreach($ArrBlank as $Element)
        {
            ?><script>$("#<?echo $Element;?>").val("");</script><?
        }

        ?>
        <script>
            ajax_combo3("ConfSubCapSchemaSave.php","#ConfSubCapSchema","#ShowSchemaList","",".body_overlay","ShowSchemaList");
        </script>
        <?

        new_alert('fa fa-check', 'Success', 'Subject Details Defined Successfully...!', 'Green', 'close','','','','');
        exit();
    }
    else
    {
        new_alert('fa fa-warning', 'Warning', 'Unable To Define Subject Details...!', 'Red', 'close','','','','');
        exit();
    }
}
elseif($SpclValue=="ShowSchemaList")
{
    require("ConfSubCapSchemaTbl.php");
}
elseif($SpclValue=="EditSchema")
{
    $SqlMarkCaptSubMaster="select * from MarkCaptSubMaster where SubId='$SpclId' limit 1";
    $ResMarkCaptSubMaster=fexecute($SqlMarkCaptSubMaster);
    $RowMarkCaptSubMaster=farray_fetch($ResMarkCaptSubMaster);
    extract($RowMarkCaptSubMaster);
    $SqlMarkCaptQualMaster="select QualUniType, QualPattern from MarkCaptQualMaster where QualId='$QualId' limit 1";
    $ResMarkCaptQualMaster=fexecute($SqlMarkCaptQualMaster);
    $RowMarkCaptQualMaster=farray_fetch($ResMarkCaptQualMaster);
    extract($RowMarkCaptQualMaster);
    $ValidArray=["MCaptSchmId","QualUniType","QualId","QualPattern","ExmId","SubName","SubTotal","SubMarkMode","SubEndTree","SubStat"];
    foreach($ValidArray as $SingleField)
    {
        ?><script>$("#<? echo $SingleField; ?>").val("<? echo $$SingleField; ?>");</script><?
    }

    $ArrSubChild='"'.implode('","',array_filter(explode("|",$SubChild))).'"';
    ?><script>
        ajax_combo3("ConfSubCapSchemaSave.php","#ConfSubCapSchema","#DivChild","",".body_overlay","MarkMode");
        setTimeout(function(){ $("#SubChild").val([<? echo $ArrSubChild; ?>]); }, 1000);
        $("#SubId").val("<? echo $SubId; ?>");
        $("#BtnSave").val("Update");
        $("#BtnSave").attr("onclick",'ajax_combo3("ConfSubCapSchemaSave.php","#ConfSubCapSchema","#SaveMessage","",".body_overlay","UpdateQualSchema")');
    </script><?
}
elseif($SpclValue=="UpdateQualSchema")
{
    // Validation Starts...
    $ValidArray=["MCaptSchmId","QualUniType","QualId","QualPattern","ExmId","SubName","SubTotal","SubMarkMode","SubChild","SubEndTree","SubStat"];
    foreach($ValidArray as $HtmlEle)
    {
        if($$HtmlEle=='')
        {
            new_alert('fa fa-warning', 'WARNING', 'Please Select / Enter All Fields...!', 'Red', 'close','','','',$HtmlEle);
            exit();
        }
    }
    // Validation Ends...

    $SubChild="|".implode("|",$SubChild)."|";
    $UpdMarkCaptSubMaster="update MarkCaptSubMaster set SubName='$SubName', SubTotal='$SubTotal', SubMarkMode='$SubMarkMode', SubChild='$SubChild', SubEndTree='$SubEndTree', SubStat='$SubStat' where SubId='$SubId' limit 1";
    $ResMarkCaptSubMaster=fexecute($UpdMarkCaptSubMaster);

    if($ResMarkCaptSubMaster)
    {
        $ArrBlank=["SubName","SubTotal","SubMarkMode","SubChild","SubEndTree","SubStat"];
        foreach($ArrBlank as $Element)
        {
            ?><script>$("#<?echo $Element;?>").val("");</script><?
        }

        ?>
        <script>
            ajax_combo3("ConfSubCapSchemaSave.php","#ConfSubCapSchema","#ShowSchemaList","",".body_overlay","ShowSchemaList");
            $("#SubId").val("");
            $("#BtnSave").val("Save");
            $("#BtnSave").attr("onclick",'ajax_combo3("ConfSubCapSchemaSave.php","#ConfSubCapSchema","#SaveMessage","",".body_overlay","SaveSubSchema")');
        </script>
        <?

        new_alert('fa fa-check', 'Success', 'Exam Details Updated Successfully...!', 'Green', 'close','','','','');
        exit();
    }
    else
    {
        new_alert('fa fa-warning', 'Warning', 'Unable To Update Exam Details...!', 'Red', 'close','','','','');
        exit();
    }
}
?>