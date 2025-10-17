<?php
session_start();
$login_id=$_SESSION['login_id'];
date_default_timezone_set('Asia/Kolkata');
$TimeStamp=date('Y-m-d h:i:sa');
$ShowPagination=1;
require_once("../shared/shared_files.php");
extract($_POST);
$del_id=$_REQUEST['del_id'];
?>
<script>
    $(".abc").hide();
    $("#EntPdf").prop("disabled", true);
    $("#EntExcl").prop("disabled", true);
</script>
<?php
if($_GET['spcl_value']=='Session')
{
    $ArrBlank=["sel_college","AdmModeId","sel_course","sel_branch"];
    foreach($ArrBlank as $Element)
    {
        ?><script>$("#<?echo $Element;?>").val("");</script><?
    }
    if ($_SESSION['CgId']!="") 
    {
        $sel_college = $_SESSION['CgId'];
        $Condition=" where CgId ='$sel_college'";
        $Colgdisabled = "disabled";
    }
    
    select_college("1","","","form-control input-sm",$Colgdisabled,$Condition,"",'ajax_combo3("MeritAdmissionMISSave.php","#MeritAdmissionMIS","#TdAdmModeId","",".body_overlay","College")','1',$AllId,$AllLabel,$IncludeCgCode,"","");
    $Condition="";
    $Colgdisabled="";
}
elseif($_GET['spcl_value']=='College')
{
    $ArrBlank=["AdmModeId","sel_course","sel_branch"];
    foreach($ArrBlank as $Element)
    {
        ?><script>$("#<?echo $Element;?>").val("");</script><?
    }
    SelectAdmModeType(" and  AdmModeType='$AdmModeType' and AdmModeId in (SELECT CShAdmModeId FROM `CoSchedules` where CShSnNo='$sel_session' and CShStatus>='1') ",'1',"form-control input-sm",'AdmModeId','ajax_combo3("MeritAdmissionMISSave.php","#MeritAdmissionMIS","#TdCourse","",".body_overlay","AdmissionModeId")','1',"Available Courses ");  
}
elseif($_GET['spcl_value']=='AdmissionModeId')
{
    $ArrBlank=["sel_course","sel_branch"];
    foreach($ArrBlank as $Element)
    {
        ?><script>$("#<?echo $Element;?>").val("");</script><?
    }
    if($_SESSION['CgId']!='')
    {
        $sel_college=$_SESSION['CgId']; 
    }
    $condition=" and CfCoId in (select CfCoId from cocolleges where CfCgId='$sel_college') and CoAdmMode like '%|$AdmModeType|%'";
    select_course($condition,"1","0","","form-control input-sm",$disabled,'ajax_combo3("MeritAdmissionMISSave.php","#MeritAdmissionMIS","#ShowMeritAdmissionList","",".body_overlay","ShowMeritAdmissionList")',"","","","1"); 
    ?>
        <script>
            ajax_combo3("MeritAdmissionMISSave.php","#MeritAdmissionMIS","#ShowMeritAdmissionList","",".body_overlay","ShowMeritAdmissionList");
        </script>
    <?
}
/*elseif($_GET['spcl_value']=='Course')
{
	?>
        <script>
            ajax_combo3("MeritAdmissionMISSave.php","#MeritAdmissionMIS","#ShowMeritAdmissionList","",".body_overlay","ShowMeritAdmissionList");
        </script>
    <?
}*/
elseif($_GET['spcl_value']=='ShowMeritAdmissionList')
{   
    if ($AdmModeId!="") 
    {
        ?>
        <script>
            $(".abc").show();
            $("#EntPdf").prop("disabled", false);
            $("#EntExcl").prop("disabled", false);
        </script>
        <?php
    }
	require_once("MeritAdmissionMISTbl.php");
}