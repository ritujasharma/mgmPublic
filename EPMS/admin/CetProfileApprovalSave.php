<?
require_once("../shared/shared_files.php");
extract($_POST);
$login_id=$_SESSION['login_id'];
$SpclId=$_REQUEST['del_id'];
$SpclValue=$_REQUEST['spcl_value'];
?>
<script>
$("#Entpdf").prop("disabled", true);
</script>
<?
if($SpclValue=="Session")
{
    ?><script>$(".abc").hide();</script><?
    $ArrBlank=["AdmMode","AdmModeId","ApproveStat"];
    foreach($ArrBlank as $Element)
    {
        ?><script>$("#<?echo $Element;?>").val("");</script><?
    }
}
elseif($SpclValue=="AdmMode")
{
    ?><script>$(".abc").hide();</script><?
    $ArrBlank=[ "AdmModeId", "ApproveStat"];
    foreach($ArrBlank as $Element)
    {
        ?><script>$("#<?echo $Element;?>").val("");</script><?
    }
    SelectAdmModeType(" and AdmModeType='$AdmMode' and AdmModeId in (SELECT CShAdmModeId FROM `CoSchedules` where CShSnNo='$sel_session' and CShStatus>='1') ",'1',"form-control input-sm",'AdmModeId','ajax_combo3("CetProfileApprovalSave.php","#CetProfileApproval","#SaveMsg","",".body_overlay","ShowAdmModeId")','1',"Admission Mode Child");
}
elseif($SpclValue=="ShowAdmModeId")
{
    ?><script>$(".abc").hide();</script><?
    $ArrBlank=["ApproveStat"];
    foreach($ArrBlank as $Element)
    {
        ?><script>$("#<?echo $Element;?>").val("");</script><?
    }
}
elseif($SpclValue=="ShowList")
{
    ?><script>$("#BtnApproveAll").prop("disabled", true);</script><?
    if($ApproveStat=='2')
    {   
        ?><script>
        $("#BtnApproveAll").prop("disabled", false);
        </script><?
    }
    
    if($AdmMode!='' and $sel_session!='' and $ApproveStat!='')
    {
        ?><script>$(".abc").show();$("#Entpdf").prop("disabled", false);</script><?
        require("CetProfileApprovalTbl.php");
    }
}
elseif($SpclValue=="ApproveAll" and $ApproveStat=='2')
{
    $UsrRoleId=$_SESSION['UsrRoleId'];
    $UsrRoleAutoId=get_val("select id from RoleMaster where role_id='$UsrRoleId' and role_type='LOGIN' limit 1","id");
    $CurrentWrkFlwStatus=get_val("select WrkFlwStatus from CtWrkFlwProcess where WrkFlwRole='$UsrRoleAutoId' and WrkFlwId='3' limit 1","WrkFlwStatus");
    if($CurrentWrkFlwStatus!='E')
    {
        $CurrentWrkFlwOrder=get_val("select WrkFlwOrder from CtWrkFlwProcess where WrkFlwRole='$UsrRoleAutoId' and WrkFlwStatus!='E' and WrkFlwId='3' limit 1","WrkFlwOrder");
        $MoveToWrkFlwOrder=$CurrentWrkFlwOrder+1;
        $NextWrkFlwPId=get_val("select WrkFlwPId from CtWrkFlwProcess where WrkFlwId='3' and WrkFlwOrder='$MoveToWrkFlwOrder' limit 1","WrkFlwPId");
    }
    else 
    {
        $NextWrkFlwPId="A";
    }

    foreach($StudentList as $SingleStudent)
    {
        $SingleStudent;
        $UpdPreAdmStudRequest="UPDATE `PreAdmStudRequest` SET `EntryStat` = '$NextWrkFlwPId',EntryRemark ='' WHERE StudReqStuId='$SingleStudent'  and `StudReqPayStat`='1' and `StudReqStat`='1' and `StudReqAdmModeId`='$AdmModeId' LIMIT 1";echo "<br><br>";
        $ResPreAdmStudRequest=fexecute($UpdPreAdmStudRequest); 
        
        $SqlUpdWrkFlwPId="update TabStuPersonal set EntryStat='$NextWrkFlwPId',EntryRemark='' where StuId='$SingleStudent' limit 1";
        $ResUpdWrkFlwPId=fexecute($SqlUpdWrkFlwPId);
    }

    ?>
    <script>
        ajax_combo3("CetProfileApprovalSave.php","#CetProfileApproval","#StudentList","",".body_overlay","ShowList");
    </script>
    <?

    if($ResUpdWrkFlwPId and sizeof($StudentList)!=0)
    {
        new_alert('fa fa-check', 'Success', 'Bulk Profile Approval Done Successfully...!', 'Green', 'close',$Location,'','','');
    }
    elseif(sizeof($StudentList)==0)
    {
        new_alert('fa fa-warning', 'Warning', 'Please Select Atleast One Profile To Approve...!', 'Red', 'close',$Location,'','','');
    }
}
?>
<script type="text/javascript">
    $(".chosen").chosen();
</script>