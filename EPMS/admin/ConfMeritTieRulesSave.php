<?
require_once("../shared/shared_files.php");
extract($_POST);
$login_id=$_SESSION['login_id'];
date_default_timezone_set('Asia/Kolkata');
$TimeStamp=date('Y-m-d h:i:sa');
$SpclId=$_REQUEST['del_id'];
$SpclValue=$_REQUEST['spcl_value'];
?><script>$("#Entpdf").prop("disabled", true);</script><?

if($SpclValue=="Schema")
{
    $ArrBlank=['QualUniType','QualId','TieType','TieRule','TieOn'];
    foreach($ArrBlank as $Element)
    {
        ?><script>$("#<?echo $Element;?>").val("");</script><?
    }
    SelectCodes(" and CdId in (select distinct(QualUniType) from MarkCaptQualMaster where MCaptSchmId='$MCaptSchmId')","1","form-control input-sm","QualUniType",'ajax_combo3("ConfMeritTieRulesSave.php","#ConfMeritTieRules","#DivQualification","",".body_overlay","University")',$compl,"","PRE_UNI");
}
elseif($SpclValue=="University")
{
    $ArrBlank=['QualId','TieType','TieRule','TieOn'];
    foreach($ArrBlank as $Element)
    {
        ?><script>$("#<?echo $Element;?>").val("");</script><?
    }
    SelectMarkCaptQualification(" and MCaptSchmId='$MCaptSchmId' and QualUniType='$QualUniType'","1","form-control input-sm","QualId",'ajax_combo3("ConfMeritTieRulesSave.php","#ConfMeritTieRules","#DivTieType","",".body_overlay","Qualification");');
}
elseif($SpclValue=="Qualification")
{
    $ArrBlank=['TieType','TieRule','TieOn'];
    foreach($ArrBlank as $Element)
    {
        ?><script>$("#<?echo $Element;?>").val("");</script><?
    }
    SelectCodes("","1","form-control input-sm","TieType",'ajax_combo3("ConfMeritTieRulesSave.php","#ConfMeritTieRules","#DivTieRule","",".body_overlay","TieType")',$compl,"","TieType");
}
elseif($SpclValue=="TieType")
{
    $ArrBlank=['TieRule','TieOn'];
    foreach($ArrBlank as $Element)
    {
        ?><script>$("#<?echo $Element;?>").val("");</script><?
    }
    SelectCodes("","1","form-control input-sm","TieRule",'ajax_combo3("ConfMeritTieRulesSave.php","#ConfMeritTieRules","#DivExam","",".body_overlay","TieRule")',$compl,"","TieRule");
    ?>
    <script>
        ajax_combo3("ConfMeritTieRulesSave.php","#ConfMeritTieRules","#ShowSchemaList","",".body_overlay","ShowSchemaList");
    </script>
    <?
}
elseif($SpclValue=="TieRule")
{
    $ArrBlank=['TieOn'];
    foreach($ArrBlank as $Element)
    {
        ?><script>$("#<?echo $Element;?>").val("");</script><?
    }
?>
    <select id="TieOn" name="TieOn[]" class="form-control input-sm" multiple style="height:70px;">
        <?
        $Sql="SELECT ExmId, ExmName FROM `MarkCaptExmMaster` where ExmStat='1' and EntryStat='E' and MCaptSchmId='$MCaptSchmId' and QualId='$QualId'";
        $Res=fexecute($Sql);
        while($Get=farray_fetch($Res))
        {
            extract($Get);
            ?><option value="<? echo $ExmId; ?>"><? echo $ExmName; ?></option><?
        }
        ?>
    </select>
<?
}
elseif($SpclValue=="SaveMeritTieRules")
{
    // Validation Starts...
    $ValidArray=["MCaptSchmId", "QualUniType", "QualId", "TieType", "TieRule", "TieOn", "TieWeight", "AdmMeritStat"];
    foreach($ValidArray as $HtmlEle)
    {
        if($$HtmlEle=='')
        {
            new_alert('fa fa-warning', 'WARNING', 'Please Select / Enter All Fields...!'.$HtmlEle, 'Red', 'close','','','',$HtmlEle);
            exit();
        }
    }
    // Validation Ends...

    $ChkAdmMeritId=get_val("select AdmMeritId from AdmMeritTieMaster where MCaptSchmId='$MCaptSchmId' and QualUniType='$QualUniType' and QualId='$QualId' and TieType='$TieType' and AdmMeritStat='1' and EntryStat='E' limit 1","AdmMeritId");
    $AdmMeritId='';
    if($ChkAdmMeritId=='')
    {
        echo $InsAdmMeritTieMaster="INSERT INTO `AdmMeritTieMaster`(`MCaptSchmId`, `QualUniType`, `QualId`, `TieType`, `AdmMeritStat`, `EntryStat`, `EntryBy`, `EntryTime`) VALUES ('$MCaptSchmId', '$QualUniType', '$QualId', '$TieType', '$AdmMeritStat', 'E', '$login_id', '$CurrentTime')";
        $ResAdmMeritTieMaster=fexecute($InsAdmMeritTieMaster);
        $AdmMeritId = $conn->insert_id;
    }
    else
    {
        $AdmMeritId=$ChkAdmMeritId;
    }

    $StrTieOn="|".implode("|",$TieOn)."|";
    $InsAdmMeritTieChild="INSERT INTO `AdmMeritTieChild`(`AdmMeritId`, `TieRule`, `TieOn`, `TieWeight`, `AdmMeritChildStat`, `EntryStat`, `EntryBy`, `EntryTime`) VALUES ('$AdmMeritId', '$TieRule', '$StrTieOn', '$TieWeight', '$AdmMeritStat', 'E', '$login_id', '$CurrentTime')";
    $ResAdmMeritTieChild=fexecute($InsAdmMeritTieChild);

    if($ResAdmMeritTieChild)
    {
        $ArrBlank=["TieRule", "TieOn", "TieWeight", "AdmMeritStat"];
        foreach($ArrBlank as $Element)
        {
            ?><script>$("#<?echo $Element;?>").val("");</script><?
        }

        ?>
        <script>
            ajax_combo3("ConfMeritTieRulesSave.php","#ConfMeritTieRules","#ShowSchemaList","",".body_overlay","ShowSchemaList");
        </script>
        <?

        new_alert('fa fa-check', 'Success', 'Merit Tie Rules Defined Successfully...!', 'Green', 'close','','','','');
        exit();
    }
    else
    {
        new_alert('fa fa-warning', 'Warning', 'Unable To Define Merit Tie Details...!', 'Red', 'close','','','','');
        exit();
    }
}
elseif($SpclValue=="ShowSchemaList")
{
    require("ConfMeritTieRulesTbl.php");
}
?>