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
    $ArrBlank=["sel_session","ExmId","sel_faculty","sel_course","sel_branch","EmId","sel_college","PayStatusType","FromDate","ToDate","TxtSearch"];
    foreach($ArrBlank as $Element)
    {
        ?><script>$("#<?echo $Element;?>").val("");</script><?
    }
    select_session("1","","","","form-control input-sm",$disabled,'ajax_combo3("InstallmentPaymentSave.php","#InstallmentPaymentForm","#DivExamination","",".body_overlay","Session")',"1");
    ?>
        <script>
            ajax_combo3("InstallmentPaymentSave.php","#InstallmentPaymentForm","#ShowList","",".body_overlay","ShowList");
        </script>
    <?
}
elseif($_GET['spcl_value']=='Session')
{
	$ArrBlank=["ExmId","sel_faculty","sel_course","sel_branch","EmId","sel_college","PayStatusType","FromDate","ToDate","TxtSearch"];
    foreach($ArrBlank as $Element)
    {
        ?><script>$("#<?echo $Element;?>").val("");</script><?
    }
    ///select_exm_def("1","1",$size,"form-control input-sm",$disabled,$condition,'ajax_combo3("InstallmentPaymentSave.php","#InstallmentPaymentForm","#ShowList","",".body_overlay","ShowList")',"","1");
    select_exm_def("1","1",$size,"form-control input-sm",$disabled,$condition,'ajax_combo3("InstallmentPaymentSave.php","#InstallmentPaymentForm","#DivFaculty","",".body_overlay","Examination")',"","1");
}
elseif($_GET['spcl_value']=='Examination')
{
    $ArrBlank=["sel_faculty", "sel_course", "sel_branch", "EmId","sel_college","PayStatusType","FromDate","ToDate","TxtSearch"];
    foreach($ArrBlank as $Element)
    {
        ?><script>$("#<?echo $Element;?>").val("");</script><?
    }

    select_faculty("","1","","","form-control input-sm",$disabled,'ajax_combo3("InstallmentPaymentSave.php","#InstallmentPaymentForm","#DivCourse","",".body_overlay","Faculty")',"","","","1");
}
elseif($_GET['spcl_value']=='Faculty')
{
    $ArrBlank=["sel_course", "sel_branch", "EmId","sel_college","PayStatusType","FromDate","ToDate","TxtSearch"];
    foreach($ArrBlank as $Element)
    {
        ?><script>$("#<?echo $Element;?>").val("");</script><?
    }

    select_course("","1","0","","form-control input-sm",$disabled,'ajax_combo3("InstallmentPaymentSave.php","#InstallmentPaymentForm","#DivBranch","",".body_overlay","Course")',"","","","1");
}
elseif($_GET['spcl_value']=='Course')
{
    $ArrBlank=["sel_branch", "EmId","sel_college","PayStatusType","FromDate","ToDate","TxtSearch"];
    foreach($ArrBlank as $Element)
    {
        ?><script>$("#<?echo $Element;?>").val("");</script><?
    }

    select_branch("1","","0","form-control input-sm",$disabled,"",'ajax_combo3("InstallmentPaymentSave.php","#InstallmentPaymentForm","#DivExam","",".body_overlay","Branch")',"","1");
}
elseif($_GET['spcl_value']=='Branch')
{
    $ArrBlank=["EmId","sel_college","PayStatusType","FromDate","ToDate","TxtSearch"];
    foreach($ArrBlank as $Element)
    {
        ?><script>$("#<?echo $Element;?>").val("");</script><?
    }
    select_exam("1","","","form-control input-sm","","",'ajax_combo3("InstallmentPaymentSave.php","#InstallmentPaymentForm","#SaveMessage","",".body_overlay","Exam")',"","","","1");
}
elseif($_GET['spcl_value']=='Exam')
{
    $ArrBlank=["PayStatusType","FromDate","ToDate","TxtSearch"];
    foreach($ArrBlank as $Element)
    {
        ?><script>$("#<?echo $Element;?>").val("");</script><?
    }
    if($_SESSION['CgId']=='')
    {
        $sel_college;
        ?>
        <script>
            ajax_combo3("InstallmentPaymentSave.php","#InstallmentPaymentForm","#DivCollege","",".body_overlay","ShowCollege");
        </script>
        <?
    }
    elseif($_SESSION['CgId']!='')
    {
        ?>
        <script>
            //ajax_combo3("InstallmentPaymentSave.php","#InstallmentPaymentForm","#ShowList","",".body_overlay","ShowList");
        </script>
        <?
    }
}
elseif($_GET['spcl_value']=='ShowCollege')
{
	$ArrBlank=["PayStatusType","FromDate","ToDate","TxtSearch"];
    foreach($ArrBlank as $Element)
    {
        ?><script>$("#<?echo $Element;?>").val("");</script><?
    }
    $Condition=" where CfFcId like '%|$sel_faculty|%' and CgId in (select CfCgId from cocolleges where SnNo='$sel_session' and CfIntkLvl='2' and CfCoId='$sel_course' and CfBrId='$sel_branch' and CfLevelId='$sel_level')";
    select_college("1","","","form-control input-sm",$ColgDisabled,$condition,"",'ajax_combo3("InstallmentPaymentSave.php","#InstallmentPaymentForm", "#ShowList", "", ".body_overlay", "ShowList")',$compl,$AllId,$AllLabel,$IncludeCgCode,"","1");
    $Condition="";
}
elseif($_GET['spcl_value']=='ShowList')
{
	$ArrBlank=["TxtSearch"];
    foreach($ArrBlank as $Element)
    {
        ?><script>$("#<?echo $Element;?>").val("");</script><?
    }
    ///if ($sel_college!="" and $PayStatusType!="") 
    ///if ($FeeFormType!="" and $PayStatusType!="") 
    if ($PayStatusType!="") 
    {
        ?>
        <script>
            $(".abc").show();
            $("#EntPdf").prop("disabled", false);
            $("#EntExcl").prop("disabled", false);
        </script>
        <?
        require_once("InstallmentPaymentTbl.php");
    }
}
elseif($_GET['spcl_value']=='BtnSearch')
{
    $ValidArray=["TxtSearch"];
    foreach($ValidArray as $Element)
    {
        if($$Element=='')
        {
            ///new_alert('fa fa-warning', 'WARNING', 'Please Enter Students First / Middle / Last Name...!', 'Red', 'close','','','',$Element); 
            new_alert('fa fa-warning', 'WARNING', 'Please Enter Students FirstName/FormNo/Mob/EmailId...!', 'Red', 'close','','','',$Element);
            exit();
        }
    }
    if ($TxtSearch!="") 
    {
        ?>
            <script>
                ajax_combo3("InstallmentPaymentSave.php","#InstallmentPaymentForm","#ShowList","",".body_overlay","ShowList");
            </script>
        <?
    }
}
elseif($_GET['spcl_value']=='BtnGo')
{
    
    //$ValidArray=["FromDate","ToDate"];
    $ValidArray=["sel_session","ExmId","sel_faculty","sel_course","sel_branch","EmId","sel_college","PayStatusType"];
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
                ajax_combo3("InstallmentPaymentSave.php","#InstallmentPaymentForm","#ShowList","",".body_overlay","ShowList");
            </script>
        <?
    } 
}

?>