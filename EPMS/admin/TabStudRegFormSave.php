<?
require_once("../shared/shared_files.php");
$login_id=$_SESSION['login_id'];
extract($_POST);

if($StuAdmMode=='7')
{
    $CetApplyStat=get_val("select StuCetId from CtCetStuRequest where StuUniqId='$StuUniqId' and StuStat='1' limit 1","StuCetId");
    if($CetApplyStat=='')
    {
        new_alert('fa fa-warning', 'Warning', "Apply For CET Examination Before Filling Up Personal Details...!", 'Red', 'close','stu_home.php','','','');
        exit();
    }
}

$SpclId=$_REQUEST['del_id'];
$SpclValue=$_REQUEST['spcl_value'];

if($SpclValue=='TabStudDocDetails')
{?>
    <script>ajax_combo3("TabStudDocDetailsSave.php","#FormTabMenu","#DivDocTbl","",".body_overlay",'ShowDocTbl');</script><?
}
elseif($SpclValue=='TabStudEduDetails')
{?>
    <script>
    ajax_combo3("TabStudEduDetailsSave.php","#FormTabMenu","#Colvl","",".body_overlay","QualLevel");
    ajax_combo3("TabStudEduDetailsSave.php","#FormTabMenu","#DivEduTbl","",".body_overlay","ShowQualTbl");
    </script><?
}
elseif($SpclValue=='TabStudPubDetails')
{?>
    <script> ajax_combo3("TabStudPubDetailsSave.php","#FormTabMenu","#DivPubTbl","",".body_overlay",'ShowPubList'); </script><?  
}
elseif($SpclValue=='TabStudExpDetails')
{?>
    <script> ajax_combo3("TabStudExpDetailsSave.php","#FormTabMenu","#DivExpTbl","",".body_overlay",'ShowExpList'); </script><?
}
elseif($SpclValue=='TabStudAcadDetails')
{?>
     <script> ajax_combo3("TabStudAcadDetailsSave.php","#FormTabMenu","#studymode","",".body_overlay","Studymode");</script><?
}
$Position=array_search($SpclValue,$ArrSpclVal);

$CurrActiveTabId=$ArrTabHtmlId[$Position];
$CurrActiveTabIdTd=$ArrTabTdId[$Position];
$CurrActivePanelId=$ArrTabPanelId[$Position];

//require($ArrPhpPages[$Position]);
?>

<!-- To Highlight Current Active Tab -->
<script>
<?
    foreach ($ArrTabHtmlId as $HtmlIdKey => $HtmlId)
    {
        $TabTdId=$ArrTabTdId[$HtmlIdKey];
        $TabPanelId=$ArrTabPanelId[$HtmlIdKey];
?>
        $("#<? echo $HtmlId; ?>").removeClass("active");
        $("#<? echo $TabTdId; ?>").removeClass("active");
        $("#<? echo $TabPanelId; ?>").hide();
<?
    }
?>
    $("#<? echo $CurrActiveTabId; ?>").addClass("active");
    $("#<? echo $CurrActiveTabIdTd; ?>").addClass("active");
    $("#<? echo $CurrActivePanelId; ?>").show();
</script>
