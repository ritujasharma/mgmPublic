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
	$ArrBlank=["AdmModeId","sel_faculty","sel_course","sel_branch","sel_college"];
    foreach($ArrBlank as $Element)
    {
        ?><script>$("#<?echo $Element;?>").val("");</script><?
    }
     SelectAdmModeType(" and  AdmModeType='$AdmModeType' and AdmModeId in (SELECT CShAdmModeId FROM `CoSchedules` where CShSnNo='$sel_session' and CShStatus>='1') ",'1',"form-control input-sm",'AdmModeId','ajax_combo3("MeritAllotmentMISSave.php","#MeritAllotmentMIS","#TdFaculty","",".body_overlay","AdmissionModeId")','1',"Available Courses ");  
}
elseif($_GET['spcl_value']=='AdmissionModeId')
{
	$ArrBlank=["sel_faculty","sel_course","sel_branch","sel_college"];
    foreach($ArrBlank as $Element)
    {
        ?><script>$("#<?echo $Element;?>").val("");</script><?
    }
    select_faculty("","1","","","form-control input-sm",$disabled,'ajax_combo3("MeritAllotmentMISSave.php","#MeritAllotmentMIS","#TdCourse","",".body_overlay","Faculty")',"","","","1");  
}
elseif($_GET['spcl_value']=='Faculty')
{
	$ArrBlank=["sel_course","sel_branch"];
    if($_SESSION['CgId']=='')
    {   
        array_push($ArrBlank,'sel_college'); 
    }
    else
    {
        $sel_college=$_SESSION['CgId'];
        $condition=" and CfCoId in (select CfCoId from cocolleges where SnNo='$sel_session' and CfCgId='$sel_college')";
    }
    foreach($ArrBlank as $Element)
    {
        ?><script>$("#<?echo $Element;?>").val("");</script><?
    }
    select_course(" and CoAdmMode like '%|$AdmModeType|%' and CfFcId='$sel_faculty' $condition","1","0","","form-control input-sm",$disabled,'ajax_combo3("MeritAllotmentMISSave.php","#MeritAllotmentMIS","#TdBranch","",".body_overlay","Course")',"","","","1");  
}
elseif($_GET['spcl_value']=='Course')
{
	$ArrBlank=["sel_branch"];
    if($_SESSION['CgId']=='')
    {
    	array_push($ArrBlank,'sel_college'); 
    }
    foreach($ArrBlank as $Element)
    {
        ?><script>$("#<?echo $Element;?>").val("");</script><?
    }
    select_branch("1","0","","form-control input-sm",$disabled,'','ajax_combo3("MeritAllotmentMISSave.php","#MeritAllotmentMIS","#TdCollege","",".body_overlay","Branch")',"","1");
}
elseif($_REQUEST['spcl_value']=='Branch')
{
    $ArrBlank=["sel_college"];
    foreach($ArrBlank as $Element)
    {
        ?><script>$("#<?echo $Element;?>").val("");</script><?
    }
    if($_SESSION['CgId']=='')
    {
        $sel_college;
        ?>
        <script>
            ajax_combo3("MeritAllotmentMISSave.php","#MeritAllotmentMIS","#TdCollege","",".body_overlay","ShowCollege");
        </script>
        <?
    }
    elseif($_SESSION['CgId']!='')
    {
        ?>
        <script>
            ajax_combo3("MeritAllotmentMISSave.php","#MeritAllotmentMIS","#MeritAllotmentMISList","",".body_overlay","MeritAllotmentMISList");
        </script>
        <?
    }
    
}
elseif($_REQUEST['spcl_value']=='ShowCollege')
{
	$ArrBlank=["MeritListNo"];
    foreach($ArrBlank as $Element)
    {
        ?><script>$("#<?echo $Element;?>").val("");</script><?
    }
    $Condition=" where CfFcId like '%|$sel_faculty|%' and CgId in (select CfCgId from cocolleges where SnNo='$sel_session' and CfCoId='$sel_course' and CfBrId='$sel_branch')";
    select_college("1","","","form-control input-sm",$disabled,$Condition,"",'ajax_combo3("MeritAllotmentMISSave.php","#MeritAllotmentMIS","#ShowMeritAllotmentList","",".body_overlay","ShowMeritAllotmentList")','1',$AllId,$AllLabel,$IncludeCgCode,"","");
    $Condition="";
  
}
elseif($_GET['spcl_value']=='ShowMeritAllotmentList')
{
	/*$ArrBlank=["MeritListNo"];
    foreach($ArrBlank as $Element)
    {
        ?><script>$("#<?echo $Element;?>").val("");</script><?
    }*/
    if ($MeritListNo) 
    {
        ?>
        <script>
            $(".abc").show();
            $("#EntPdf").prop("disabled", false);
            $("#EntExcl").prop("disabled", false);
        </script>
        <?
        require_once("MeritAllotmentMISTbl.php");
    }
}