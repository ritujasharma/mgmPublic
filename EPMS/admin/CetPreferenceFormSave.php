<?
require_once("../shared/shared_files.php");
extract($_POST);
$StuUniqId=$_SESSION['uniq_id'];
$logId=$_SESSION['login_id'];
date_default_timezone_set('Asia/Kolkata');
$TimeStamp=date('Y-m-d h:i:sa');

if($_REQUEST['spcl_value']=='ShowCapCombo')
{
    $CapConfigPrefMode=get_val("SELECT CapConfigPrefMode FROM `PreAdmCapConfig` WHERE `CapConfigSnNo`='$StuSnNo' and `CapConfigAdmModeType`='3' and `CapConfigAdmModeId` like '%|$AdmModeId|%' and `CapConfigStat`='1' and `EntryStat`='E' limit 1","CapConfigPrefMode");
    if($CapConfigPrefMode=='2')
    {
        $SqlPreAdmCapConfig="SELECT `CapConfigRndSrNo`,`CapConfigRndName` FROM `PreAdmCapConfig` WHERE `CapConfigSnNo`='$StuSnNo' and `CapConfigAdmModeType`='3' and `CapConfigAdmModeId` like '%|$AdmModeId|%' and `CapConfigStat`='1' and `EntryStat`='E'";
        $DataPreAdmCapConfig=farray_fetch(fexecute($SqlPreAdmCapConfig));
        
        extract($DataPreAdmCapConfig);
        $ArrForCapConfigRndSrNo=array_filter(explode('|',$CapConfigRndSrNo));
        $ArrForCapConfigRndName=array_filter(explode('|',$CapConfigRndName));
        ?>
        <label>Round Name <span style="color:red;"> * </span></label>
        <select class="form-control input-sm" name="StudPrefCapId" id="StudPrefCapId" onchange='ajax_combo3("CetPreferenceFormSave.php","#CetPrefForm","#ShowPrefList","",".body_overlay","ShowPrefList")'>
            <option value=""> Select </option>
            <?
            foreach($ArrForCapConfigRndSrNo as $IndexCapRnd=>$CapRndSrNo)
            {
                ?><option value="<? echo $CapRndSrNo;?>"> <? echo $ArrForCapConfigRndName[$IndexCapRnd];?> </option><?
            }?>
        </select><?
    }
    else
    {
        ?><script>ajax_combo3("CetPreferenceFormSave.php","#CetPrefForm","#ShowPrefList","",".body_overlay","ShowPrefList");</script><?
    }
}

elseif($_REQUEST['spcl_value']=='ShowPrefList')
{
    include("CetPreferenceFormList.php");
}
elseif($_REQUEST['spcl_value']=='SavePreference')
{
    if($mode!='edit' and empty($SelectedPref) )
    {
        new_alert('fa fa-warning', 'WARNING', 'Please Select Atleast One Preference...!', 'Red', 'close','','',''); exit();
    }
    if(count(array_filter($EditPrefNo)) != count($SelectedPref))
    {
        new_alert('fa fa-warning', 'WARNING', 'Please Enter Preference Number...!', 'Red', 'close','','',''); exit();
    }
    if(count(array_unique($EditPrefNo)) != count($SelectedPref))
    {
        new_alert('fa fa-warning', 'WARNING', 'Please Remove  Duplicate Preference Number...!', 'Red', 'close','','',''); exit();
    }
    if($CapConfigPrefMode=='1'){ $StudPrefCapId='1';}

    if($HiddenCapConfigPrefMin[$StudPrefCapId] > count($SelectedPref))
    {
        new_alert('fa fa-warning', 'WARNING', 'Please Select Minimum '.$HiddenCapConfigPrefMin[$StudPrefCapId].' Preference...!', 'Red', 'close','','',''); exit();
    }
    if($HiddenCapConfigPrefMax[$StudPrefCapId] < count($SelectedPref))
    {
        new_alert('fa fa-warning', 'WARNING', 'Please Select only '.$HiddenCapConfigPrefMax[$StudPrefCapId].' Maximum Preference...!', 'Red', 'close','','',''); exit();
    }
    $MaxNo=count($SelectedPref);
    foreach($EditPrefNo as $VPrefNo)
    {
        if ($VPrefNo > $MaxNo)
        {
            new_alert('fa fa-warning', 'WARNING', 'Please Select Valid Preference Number...!', 'Red', 'close','','',''); exit();
        }
    }
  

    $WhereCondi=" StudPreStudId='$StuId' and StudPrefSnNo='$StuSnNo' and StudPrefAdmMode='3' and StudPrefAdmModeId='$AdmModeId' and StudPrefCapId='$StudPrefCapId'  and StudPrefStat='1' ";

    $UpdatePreAdmStudPref="update PreAdmStudPref set StudPrefStat='0' where $WhereCondi";
    $ResUpdatePreAdmStudPref=fexecute($UpdatePreAdmStudPref);
    
   foreach($SelectedPref as $IndexPref => $Pref)
   {
        $ArrMasterInfo=explode('|',$MasterInfo[$Pref]);

        $ChkDupliEntry=get_val("select StudPreStudId from PreAdmStudPref where $WhereCondi and StudPrefId='$Pref'  limit 1","StudPreStudId");
        if(empty($ChkDupliEntry))
        {
            $SqlPreAdmStudPref="INSERT INTO `PreAdmStudPref`( `StudPreStudId`, `StudPrefUniqId`, `StudPrefSnNo`, `StudPrefAdmMode`, `StudPrefAdmModeId`, `StudPrefCapId`, `StudPrefId`, `StudPrefCoId`, `StudPrefBrId`, `StudPrefCgId`, `StudPrefSeqNo`, `StudPrefStat`, `EntryBy`, `EntryStat`, `EntryTime`,`StudPrefRollNo`) VALUES ('$StuId','$StuUniqId','$StuSnNo','3','$AdmModeId','$StudPrefCapId','$Pref','$ArrMasterInfo[0]','$ArrMasterInfo[1]','$ArrMasterInfo[2]','$EditPrefNo[$IndexPref]','1','$logId','E','$TimeStamp','$ArrStudReqRollNo[$AdmModeId]')";
            $ResPreAdmStudPref=fexecute($SqlPreAdmStudPref);
        }
   }
   ?><script>ajax_combo3("CetPreferenceFormSave.php","#CetPrefForm","#ShowPrefList","",".body_overlay","ShowPrefList");</script><?
    if($ResPreAdmStudPref and $ResUpdatePreAdmStudPref)
    {
        new_alert('fa fa-check', 'SUCCESS', 'Preference Details Saved Successfully...!', 'Green', 'close','','',''); exit(); 
    }
    elseif($ResUpdatePreAdmStudPref and !$ResPreAdmStudPref)
    {
        new_alert('fa fa-check', 'Success', 'Preference Details Removed Successfully...!', 'Red', 'close','','','','',''); exit(); 
    }
    else {
        new_alert('fa fa-warning', 'WARNING', 'Failed To Save Preference Details...!', 'Red', 'close','','',''); exit(); 
    }
}





die();
$CapId='1';
if($_REQUEST['spcl_value']=='TdDistrict')
{
    $HtmlArray=['DistrictId','sel_college','CetPrefNo'];
    foreach($HtmlArray as $HtmlEle)
    {
        ?><script>$("#<? echo $HtmlEle;?>").val("");</script><?
    }
    ?>
    <label>District<font color='red'>*</font></label>
    <? select_district("1",$required,$size,"form-control input-sm chosen",$disabled,"1",'ajax_combo3("CetPreferenceFormSave.php","#CetPrefForm","#TdCollege","",".body_overlay","TdCollege");',"1","DistrictId","",'27',"0");
}
elseif($_REQUEST['spcl_value']=='TdCollege')
{
    $HtmlArray=['sel_college','CetPrefNo'];
    foreach($HtmlArray as $HtmlEle)
    {
        ?><script>$("#<? echo $HtmlEle;?>").val("");</script><?
    }
    
    select_college("0","","","form-control input-sm chosen",$disabled," where CfDsId='$DistrictId'","",''); 
}
elseif($_REQUEST['spcl_value']=='SavePreference')
{
    $HtmlArray=['ApplyCourse','DistrictId','sel_college','CetPrefNo'];
    foreach($HtmlArray as $HtmlEle)
    {
        if($$HtmlEle=='')
        {
            new_alert('fa fa-warning', 'WARNING', 'Please Select / Enter All Fields...!', 'Red', 'close','','','',$HtmlEle);
            exit();
        }
    }

    if($CetPrefNo<1)
    {
        $HtmlArray=['CetPrefNo'];
        foreach($HtmlArray as $HtmlEle)
        {
            ?><script>$("#<? echo $HtmlEle;?>").val("");</script><?
        }
        new_alert('fa fa-warning', 'WARNING', 'Preference No. Should Be Greater Than Zero...!', 'Red', 'close','','','');
        exit();
    }
    $ArrOfCoBrApplied=explode('-',$ApplyCourse);
    $AppliedCourse=$ArrOfCoBrApplied[0];
    $AppliedBranch=$ArrOfCoBrApplied[1];
    $AppliedEntExm=$ArrOfCoBrApplied[2];

    $ChekDuplicate1=get_val("select CetPrefId from CtCetPrefMaster where SnNo='$StuSnNo' and StuCetId='$StuCetId' and StuId='$StuId' and CfCoId='$AppliedCourse' and CfBrId='$AppliedBranch' and CgId='$sel_college' and PrefStat='1' limit 1","CetPrefId");
    $ChekDuplicate2=get_val("select CetPrefId from CtCetPrefMaster where SnNo='$StuSnNo' and StuCetId='$StuCetId' and StuId='$StuId' and PrefNo='$CetPrefNo' and PrefStat='1' limit 1","CetPrefId");

    if($ChekDuplicate1!='' or $ChekDuplicate2!='')
    {
        $HtmlArray=['ApplyCourse','DistrictId','sel_college','CetPrefNo'];
        foreach($HtmlArray as $HtmlEle)
        {
            ?><script>$("#<? echo $HtmlEle;?>").val("");</script><?
        }
        new_alert('fa fa-warning', 'WARNING', 'Duplicate Preference Found...!', 'Red', 'close','','','');
        exit();
    }
    $CgCoBrKey=$sel_college.$AppliedCourse.$AppliedBranch;

    $StuRollNo=get_val("select StuRollNo from CtCetStuRequest where SnNo='$StuSnNo' and StuId='$StuId' and StuUniqId='$StuUniqId' and EntId='$AppliedEntExm' and StuStat='1' and EntryStat='E' limit 1","StuRollNo");

    $StuGender=get_val("select StuGender from TabStuPersonal where StuUniqId='$StuUniqId' limit 1","StuGender");

    //HU, OHU, All India
    $SqlReservations="select StuConstiCate, StuPhyHand, StuOrphan, StuSocialRes, StuAdmQuota, StuMinority from TabStuReservation where StuUniqId='$StuUniqId' and StuStat='1' limit 1";
    $ResReservations=fexecute($SqlReservations);
    $GetReservations=farray_fetch($ResReservations);
    extract($GetReservations);

    $QuotaId=$StuAdmQuota;
    $QChildId=$StuConstiCate;
    $QSChildIdArr[]="SEX-".$StuGender;
    $QSChildIdArr[]="PH-".$StuPhyHand;
    $QSChildIdArr[]="ORPHAN-".$StuOrphan;
    $QSChildIdArr[]="MIN-".$StuMinority;
    
    $QSChildId=implode("|",$QSChildIdArr);
    $QSChildId="|".$QSChildId.$StuSocialRes;

    $SqlInsertCetPref="insert into `CtCetPrefMaster`(`CetPrefId`, `SnNo`, `StuCetId`, `StuId`, `StuUniqId`, `StuRollNo`, `EntId`, `CfCoId`, `CfBrId`, `CgId`, `PrefNo`, `PrefStat`, `EntryBy`, `EntryStat`, `EntryTime`, `CgCoBrKey`, `CapId`) values ('','$StuSnNo','$StuCetId','$StuId','$StuUniqId','$StuRollNo','$AppliedEntExm','$AppliedCourse','$AppliedBranch','$sel_college','$CetPrefNo','1','$logId','E','$CurrentTime','$CgCoBrKey','$CapId')";
    $ResInsertCetPref=fexecute($SqlInsertCetPref);

    $MeritNo=get_val("select MeritNo from CtCetStuMarksMaster where SnNo='$StuSnNo' and EntId='$AppliedEntExm' and StuId='$StuId' and StuUniqId='$StuUniqId' and EntryStat='1' order by MarksId desc limit 1","MeritNo");

    $SqlAllotMaster="INSERT INTO `CtCetAllotMaster`(`AllotId`, `StuId`, `StuRollNo`, `StuUniqId`, `EntId`, `QuotaId`, `QChildId`, `QSChildId`, `CgId`, `CfCoId`, `CfBrId`, `CgCoBrKey`, `PrefNo`, `MeritNo`, `AssignSeat`, `AllotQuotaId`, `AllotQChildId`, `AllotQSChildId`, `AllotStat`, `AllotPrefNo`, `JoinStat`, `Remark`, `StuConstiCate`, `CapId`) VALUES ('','$StuId','$StuRollNo','$StuUniqId','$AppliedEntExm','$QuotaId','$QChildId','$QSChildId','$sel_college','$AppliedCourse','$AppliedBranch','$CgCoBrKey','$CetPrefNo','$MeritNo','0','0','0','0','0','0','0','0','$StuConstiCate','$CapId')";
    $ResAllotMaster=fexecute($SqlAllotMaster);

    $HtmlArray=['ApplyCourse','DistrictId','sel_college','CetPrefNo'];
    foreach($HtmlArray as $HtmlEle)
    {
        ?><script>$("#<? echo $HtmlEle;?>").val("");</script><?
    }
    ?><script>ajax_combo3("CetPreferenceFormSave.php","#CetPrefForm","#ShowPrefList","",".body_overlay","ShowPrefList");</script><?
    if($ResInsertCetPref and $ResAllotMaster)
    {
        new_alert('fa fa-check', 'SUCCESS', 'Preference Details Saved Successfully...!', 'Green', 'close','','','');
        exit();
    }
    else
    {
        new_alert('fa fa-warning', 'WARNING', 'Failed To Save Preference Details...!', 'Red', 'close','','','');
        exit();
    }
}

elseif($_REQUEST['spcl_value']=='DeleteRecord')
{
    $HtmlArray=['ApplyCourse','DistrictId','sel_college','CetPrefNo'];
    foreach($HtmlArray as $HtmlEle)
    {
        ?><script>$("#<? echo $HtmlEle;?>").val("");</script><?
    }
    $PipeDelId=$_REQUEST['del_id'];
    $ArrOfDelId=explode("-",$PipeDelId);
    $DelId1=$ArrOfDelId[0];
    $DelId2=$ArrOfDelId[1];

    $SqlDelPref1="update CtCetPrefMaster set PrefStat='0' where CetPrefId='$DelId1' limit 1";
    $ResDelPref1=fexecute($SqlDelPref1);

    $SqlDelPref2="delete from CtCetAllotMaster where AllotId='$DelId2' limit 1";
    $ResDelPref2=fexecute($SqlDelPref2);
    
    ?><script>ajax_combo3("CetPreferenceFormSave.php","#CetPrefForm","#ShowPrefList","",".body_overlay","ShowPrefList");</script><?
    if($ResDelPref1 and $ResDelPref2)
    {
        new_alert('fa fa-check', 'SUCCESS', 'Preference Details Deleted Successfully...!', 'Green', 'close','','','');
        exit();
    }
    else
    {
        new_alert('fa fa-warning', 'WARNING', 'Failed To Delete Preference Details...!', 'Red', 'close','','','');
        exit();
    }
}
elseif($_REQUEST['spcl_value']=='EditPreference')
{
    if(sizeof($EditPrefNo)=='0')
    {
        new_alert('fa fa-warning', 'WARNING', 'No Preference Found...!', 'Red', 'close','','','');
        exit();
    }
    elseif(sizeof($EditPrefNo)!=sizeof(array_unique($EditPrefNo)))
    {
        new_alert('fa fa-warning', 'WARNING', 'Duplicate Preference No. Found...!', 'Red', 'close','','','');
        exit();
    }
    elseif(min($EditPrefNo)<1)
    {
        new_alert('fa fa-warning', 'WARNING', 'Preference No. Should Be Greater Than Zero...!', 'Red', 'close','','','');
        exit();
    }

    foreach($HidPrefAutoNo as $Index => $SinglePrefAutoId)
    {
        $ArrOfDelId=explode("-",$SinglePrefAutoId);
        $DelId1=$ArrOfDelId[0];
        $DelId2=$ArrOfDelId[1];
        $SingleEditedPref=$EditPrefNo[$Index];

        $SqlDelPref1="update CtCetPrefMaster set PrefNo='$SingleEditedPref' where CetPrefId='$DelId1' limit 1";
        $ResDelPref1=fexecute($SqlDelPref1);

        $SqlDelPref2="update CtCetAllotMaster set PrefNo='$SingleEditedPref' where AllotId='$DelId2' limit 1";
        $ResDelPref2=fexecute($SqlDelPref2);
    }

    ?><script>ajax_combo3("CetPreferenceFormSave.php","#CetPrefForm","#ShowPrefList","",".body_overlay","ShowPrefList");</script><?
    if($ResDelPref1 and $ResDelPref2)
    {
        new_alert('fa fa-check', 'SUCCESS', 'Preference Details Updated Successfully...!', 'Green', 'close','','','');
        exit();
    }
    else
    {
        new_alert('fa fa-warning', 'WARNING', 'Failed To Update Preference Details...!', 'Red', 'close','','','');
        exit();
    }
}
?>
<script type="text/javascript">
    $(".chosen").chosen();
</script>