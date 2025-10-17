<?
session_start();
$login_id=$_SESSION['login_id'];
$SpclId=$_REQUEST['del_id'];
date_default_timezone_set('Asia/Kolkata');
$TimeStamp=date('Y-m-d h:i:sa');
require_once("../shared/shared_files.php");

extract($_POST);
$SnSrNo=GetSnSrNo($sel_session);
$ExmSrNo=GetExmSrNo($ExmId); 

if($FeeFormType=="1" OR $FeeFormType=="4")
{
    ?><script>$("#ExmId").prop("disabled",true);</script><?
    $ExmId = "0";
}
else
{
    ?><script>$("#ExmId").prop("disabled",false);</script><?
}
if($_SESSION['CgId']!='')
{
    $sel_college=$_SESSION['CgId']; // For College Login...
}
?>
<script>
    $(".abc").hide();
    $("#EntPdf").prop("disabled", true);
    $("#EntExcl").prop("disabled", true);
</script>
<?
if($_GET['spcl_value']=='FeeFormType')
{
    $ArrBlank=["sel_session","ExmId","sel_college","FromDate","ToDate","MandateNumberSearch"];
    foreach($ArrBlank as $Element)
    {
        ?><script>$("#<?echo $Element;?>").val("");</script><?
    }
    select_session("1","","","","form-control input-sm",$disabled,'ajax_combo3("MandateRegisterSave.php","#MandateRegiForm","#DivExamination","",".body_overlay","Session")',"1");
}
elseif($_GET['spcl_value']=='Session')
{
    $ArrBlank=["ExmId","sel_college","FromDate","ToDate","MandateNumberSearch"];
    foreach($ArrBlank as $Element)
    {
        ?><script>$("#<?echo $Element;?>").val("");</script><?
    }
    select_exm_def("1","1",$size,"form-control input-sm",$disabled,$condition,'ajax_combo3("MandateRegisterSave.php","#MandateRegiForm","#ShowList","",".body_overlay","ShowList")',"","1");
}
elseif($_GET['spcl_value']=='Examination')
{
    $ArrBlank=["sel_college","FromDate","ToDate","MandateNumberSearch"];
    foreach($ArrBlank as $Element)
    {
        ?><script>$("#<?echo $Element;?>").val("");</script><?
    }
    if($sel_college=='')
    {
        $sel_college;
        ?>
        <script>
            ajax_combo3("MandateRegisterSave.php","#MandateRegiForm","#DivCollege","",".body_overlay","ShowCollege");
            ajax_combo3("MandateRegisterSave.php","#MandateRegiForm","#ShowList","",".body_overlay","ShowList");
        </script>
        <?
    }
}
elseif($_GET['spcl_value']=='ShowCollege')
{
    $ArrBlank=["FromDate","ToDate","MandateNumberSearch"];
    foreach($ArrBlank as $Element)
    {
        ?><script>$("#<?echo $Element;?>").val("");</script><?
    }
    $Condition=" where CfFcId like '%|$sel_faculty|%' and CgId in (select CfCgId from cocolleges where SnNo='$sel_session' and CfIntkLvl='2' and CfCoId='$sel_course' and CfBrId='$sel_branch' and CfLevelId='$sel_level')";
    select_college("1","","","form-control input-sm",$disabled,$condition,"",'ajax_combo3("MandateRegisterSave.php","#MandateRegiForm","#ShowList","",".body_overlay","ShowList");',$compl,$AllId,$AllLabel,$IncludeCgCode,"","1");
    $Condition="";
}
elseif($_GET['spcl_value']=='ShowList')
{
    ///$ArrBlank=["FromDate","ToDate","MandateNumberSearch"];
    $ArrBlank=["MandateNumberSearch"];
    foreach($ArrBlank as $Element)
    {
        ?><script>$("#<?echo $Element;?>").val("");</script><?
    }
    ?>
        <script>
            $(".abc").show();
            $("#EntPdf").prop("disabled", false);
            $("#EntExcl").prop("disabled", false);
        </script>
    <?
    require_once("MandateRegisterTbl.php");
}
elseif($_GET['spcl_value']=='BtnSearch')
{
    $ValidArray=["MandateNumberSearch"];
    foreach($ValidArray as $Element)
    {
        if($$Element=='')
        {
            new_alert('fa fa-warning', 'WARNING', 'Please Enter All Fields...!', 'Red', 'close','','','',$Element);
            exit();
        }
    }
    if ($MandateNumberSearch!="") 
    {
        ?>
            <script>
                ajax_combo3("MandateRegisterSave.php","#MandateRegiForm","#ShowList","",".body_overlay","ShowList");
            </script>
        <?
    }
}
elseif($_GET['spcl_value']=='BtnGo')
{
    
    $ValidArray=["FromDate","ToDate"];
    foreach($ValidArray as $Element)
    {
        if($$Element=='')
        {
            new_alert('fa fa-warning', 'WARNING', 'Please Enter All Fields...!', 'Red', 'close','','','',$Element);
            exit();
        }
    }
    if ($FromDate!="" and $ToDate!="") 
    {
        ?>
            <script>
                ajax_combo3("MandateRegisterSave.php","#MandateRegiForm","#ShowList","",".body_overlay","ShowList");
            </script>
        <?
    } 
}
?>