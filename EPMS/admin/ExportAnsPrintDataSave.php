<?
session_start();
$login_id=$_SESSION['login_id'];
date_default_timezone_set('Asia/Kolkata');
$TimeStamp=date('Y-m-d h:i:sa');
require_once("../shared/shared_files.php");
extract($_POST);
?>
<script>
$("#BtnGenData").attr("disabled",true);
$("#ExportData").attr("disabled",true);
</script>
<?
if($_REQUEST['spcl_value']=='Session')
{
    $ArrBlank=["ExmId","sel_faculty"];
    foreach($ArrBlank as $Element)
    {
        ?><script>$("#<?echo $Element;?>").val("");</script><?
    }
    select_exm_def("1",$required,$size,"form-control input-sm",$disabled,$condition,'ajax_combo3("ExportAnsPrintDataSave.php","#ExportAnsPrintData","#TdFaculty","",".body_overlay","Faculty")','','1');
    exit();
}
elseif($_REQUEST['spcl_value']=='Faculty')
{
    $ArrBlank=["sel_faculty"];
    foreach($ArrBlank as $Element)
    {
        ?><script>$("#<?echo $Element;?>").val("");</script><?
    }
    select_faculty("","1","","","form-control input-sm",$disabled,'ajax_combo3("ExportAnsPrintDataSave.php","#ExportAnsPrintData","#ShowData","",".body_overlay","EnableButtons")',"","","","1");
}
elseif($_REQUEST['spcl_value']=='GenerateData')
{
    $ValidArray=['sel_session','ExmId','sel_faculty'];
    foreach($ValidArray as $Element)
    {
        if($$Element=='')
        {
            new_alert('fa fa-check', 'WARNING', 'Please Select / Enter All Fields...!', 'Red', 'close','','','',$Element);
		    exit();
        }
    }
    include("ExportAnsPrintDataTbl.php");
}
elseif($_REQUEST['spcl_value']=='EnableButtons' and $sel_faculty!='')
{
    ?>
    <script>
    $("#BtnGenData").attr("disabled",false);
    $("#ExportData").attr("disabled",false);
    </script>
    <?
}
?>