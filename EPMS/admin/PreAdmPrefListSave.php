<?
session_start();
$login_id=$_SESSION['login_id'];
date_default_timezone_set('Asia/Kolkata');
$TimeStamp=date('Y-m-d h:i:sa');
require_once("../shared/shared_files.php");
extract($_POST);
$del_id=$_REQUEST['del_id'];

if($_REQUEST['spcl_value']=='Session')
{
	?><script type="text/javascript">$(".abc").hide(); $("#print").attr("disabled",true); </script>  <?
    $ArrBlank=["AdmModeType","AdmModeLevel","AdmModeId","StudPrefCapId"];
    foreach($ArrBlank as $Element)
    {
        ?><script>$("#<?echo $Element;?>").val("");</script><?
    }
}
elseif($_REQUEST['spcl_value']=='FlushTextBoxes1')
{
	?><script type="text/javascript">$(".abc").hide(); $("#print").attr("disabled",true); </script>  <?
    $ArrBlank=["AdmModeLevel","AdmModeId","StudPrefCapId"];
    foreach($ArrBlank as $Element)
    {
        ?><script>$("#<?echo $Element;?>").val("");</script><?
    }
}
elseif($_REQUEST['spcl_value']=='ShowAdmModeTyp')
{
	?><script type="text/javascript">$(".abc").hide(); $("#print").attr("disabled",true); </script>  <?
    $ArrBlank=["AdmModeId","StudPrefCapId"];
    foreach($ArrBlank as $Element)
    {
        ?><script>$("#<?echo $Element;?>").val("");</script><?
    }
    SelectAdmModeType(" and AdmModeLevel='$AdmModeLevel' and AdmModeType='$AdmModeType' and AdmModeId in (SELECT CShAdmModeId FROM `CoSchedules` where CShSnNo='$sel_session' and CShStatus>='1') ",'1',"form-control input-sm",'AdmModeId','ajax_combo3("PreAdmPrefListSave.php","#PrefList","#TdCapConfi","",".body_overlay","ShowMeritOrCap")','1',"Admission Mode Child");
}
elseif($_REQUEST['spcl_value']=='ShowMeritOrCap')
{
	?><script>$("#StudPrefCapId").val("");  $(".abc").show(); $("#print").attr("disabled",false); ajax_combo3("PreAdmPrefListSave.php","#PrefList","#ShowList","",".body_overlay","ShowList"); </script><?
    $CapCondi=" and `CapConfigSnNo`='$sel_session' and `CapConfigAdmModeType`='$AdmModeType' and `CapConfigAdmModeId` like '%|$AdmModeId|%' ";
    SelectPreAdmCapConfig($CapCondi,'1',"form-control input-sm","StudPrefCapId",'ajax_combo3("PreAdmPrefListSave.php","#PrefList","#ShowList","",".body_overlay","ShowList")',"1","Round Name",$CdType,$disabled,$multicheckbox);
}
elseif($_REQUEST['spcl_value']=='ShowList')
{
    if($del_id=='1')
    {
        $ValidArr=array('sel_session','AdmModeType','AdmModeLevel','AdmModeId','StudPrefCapId');
        foreach($ValidArr as $Val)
        {
            if(empty($$Val))
            {
                new_alert('fa fa-warning', 'WARNING', 'Please Select All Field...!', 'Red', 'close','','',$Val); exit();
            }
        }
        include 'PreAdmPrefListTbl.php'; 
    }
}
elseif($_REQUEST['spcl_value']=='ShowPreference')
{
    $ArrCapConfigRndName=array_filter(explode('|',$CapConfigRndName));
    $ArrCapConfigRndSrNo=array_filter(explode('|',$CapConfigRndSrNo));
    $ArrCapName=array_combine($ArrCapConfigRndSrNo,$ArrCapConfigRndName);
    
    $SqlPreAdmStudPref="SELECT StudPrefCoId,StudPrefBrId,StudPrefCgId FROM `PreAdmStudPref` where StudPreStudId='$del_id' and StudPrefSnNo='$sel_session' and StudPrefAdmMode='$AdmModeType' and StudPrefAdmModeId='$AdmModeId' and StudPrefStat='1' and StudPrefCapId='$StudPrefCapId' order by StudPrefSeqNo asc  ";
    $ResSqlPreAdmStudPref = fexecute($SqlPreAdmStudPref);
    $NumRows = mysqli_num_rows($ResSqlPreAdmStudPref);
    if($NumRows > 0)
    {
        ?>
        <h5><? echo $ArrCapName[$StudPrefCapId];?> </h5>
        <table border="1" width="100%" class="table table-bordered" style="font-size:15px !important">
            <tr>
                <th> Sr.No</th>
                <th> <? echo $CourseCaption;?></th>
                <th> Branch</th>
                <th> <? echo $CollegeCaption;?></th>
            </tr>
            <?
            $I=1;
            while($PrefData=farray_fetch($ResSqlPreAdmStudPref) )
            {
                extract($PrefData);?>
                <tr>
                    <td align="center"><? echo $I++;?></td>
                    <td><? echo $CourseMaster[$StudPrefCoId];?></td>
                    <td><? echo $BranchMaster[$StudPrefBrId];?></td>
                    <td><? echo $ClgMaster[$StudPrefCgId];?></td>
                </tr><?
            } ?>
        </table><?
    }
}
?>
<script type="text/javascript">
    $(".chosen").chosen();
</script>