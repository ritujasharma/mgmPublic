<?
session_start();
$login_id=$_SESSION['login_id'];
$SpclId=$_REQUEST['del_id'];
date_default_timezone_set('Asia/Kolkata');
$TimeStamp=date('Y-m-d h:i:sa');
require_once("../shared/shared_files.php");

$SnSrNo=GetSnSrNo($sel_session);
$ExmSrNo=GetExmSrNo($ExmId);
extract($_POST);
?>
<script>
    $(".abc").hide();
    $("#Entpdf").prop("disabled", true);
</script>
<?
if($_SESSION['CgId']!='')
{
    $sel_college=$_SESSION['CgId']; // For College Login...
}

if($_GET['spcl_value']=='Session')
{
    $ArrBlank=["ExmId","sel_faculty", "sel_level"];
    foreach($ArrBlank as $Element)
    {
        ?><script>$("#<?echo $Element;?>").val("");</script><?
    }

    select_exm_def("1","1",$size,"form-control input-sm",$disabled,$condition,'ajax_combo3("SubjectWiseTotStudNPacketSave.php","#SubjWiseTotStudNPacketFrm","#DivFaculty","",".body_overlay","Examination")',"","1");
}
elseif($_GET['spcl_value']=='Examination')
{
    $ArrBlank=["sel_faculty", "sel_level"];
    foreach($ArrBlank as $Element)
    {
        ?><script>$("#<?echo $Element;?>").val("");</script><?
    }

    select_faculty("","1","","","form-control input-sm",$disabled,'ajax_combo3("SubjectWiseTotStudNPacketSave.php","#SubjWiseTotStudNPacketFrm","#DivCourseLvl","",".body_overlay","Faculty")',"","","","1");
}
elseif($_GET['spcl_value']=='Faculty')
{
    $ArrBlank=["sel_level"];
    foreach($ArrBlank as $Element)
    {
        ?><script>$("#<?echo $Element;?>").val("");</script><?
    }

    select_level($condition,"1","1",$size,'form-control input-sm','0',"Course Level",$name,$value,'ajax_combo3("SubjectWiseTotStudNPacketSave.php","#SubjWiseTotStudNPacketFrm","#ShowList","",".body_overlay","ShowList");',$compl);
}
elseif($_GET['spcl_value']=='ShowList')
{
    if ($sel_level!='') 
    {
        ?>
            <script>
                $(".abc").show();
                $("#Entpdf").prop("disabled", false);
            </script>
        <?
        require_once("SubjectWiseTotStudNPacketTbl.php"); 
    }  
}