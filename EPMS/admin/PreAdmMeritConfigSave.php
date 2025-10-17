<?php 
session_start();
$login_id=$_SESSION['login_id'];
require_once("../shared/shared_files.php");
extract($_POST);
$del_id=$_REQUEST['del_id'];

if($_REQUEST['spcl_value']=='Session')
{
    $ArrBlank=["sel_faculty","sel_course","sel_branch","MeritMasterAdmMode","MeritMasterEmSrNo","TieId","MarksPercent"];
    foreach($ArrBlank as $Element)
    {
        ?><script>$("#<?php echo $Element;?>").val("");</script><?php 
    }
}
elseif($_REQUEST['spcl_value']=='Faculty')
{
    $ArrBlank=["sel_course","sel_branch","MeritMasterAdmMode","AdmEmSrNo","TieId","MarksPercent"];
    foreach($ArrBlank as $Element)
    {
        ?><script>$("#<?php echo $Element;?>").val("");</script><?php 
    }
    select_course("","1","0","","form-control input-sm",$disabled,'ajax_combo3("PreAdmMeritConfigSave.php","#AdmElg","#TdBranch","",".body_overlay","Course")','','','','1');
}
elseif($_REQUEST['spcl_value']=='Course')
{
    $ArrBlank=["sel_branch","MeritMasterAdmMode","AdmEmSrNo"];
    foreach($ArrBlank as $Element)
    {
        ?><script>$("#<?php echo $Element;?>").val("");</script><?php 
    }
    select_branch("1","0","","form-control input-sm",$disabled,'','ajax_combo3("PreAdmMeritConfigSave.php","#AdmElg","#TdAdmMode","",".body_overlay","Branch")','','1');
}
elseif($_REQUEST['spcl_value']=='Branch')
{
    $ArrBlank=["MeritMasterAdmMode","AdmEmSrNo"];
    foreach($ArrBlank as $Element)
    {
        ?><script>$("#<?php echo $Element;?>").val("");</script><?php 
    }
    $CoAdmMode=get_val("SELECT CoAdmMode FROM `Courses` where CfCoId='$sel_course' limit 1","CoAdmMode");
    $ImplodeCoAdmMode="'".implode("','",explode('|',$CoAdmMode))."'";
    SelectCodes(" and CdId in ($ImplodeCoAdmMode) ",'1',"form-control input-sm multiselect ","MeritMasterAdmMode",'ajax_combo3("PreAdmMeritConfigSave.php","#AdmElg","#TdExam","",".body_overlay","AdmissionMode")','1','Admission Mode','ADM_TYPE',$disabled,'');
}
elseif($_REQUEST['spcl_value']=='AdmissionMode')
{
    $ArrBlank=["AdmEmSrNo"];
    foreach($ArrBlank as $Element)
    {
        ?><script>$("#<?php echo $Element;?>").val("");</script><?php 
    }
    select_exam('1','1',$size,'form-control input-sm',$disabled,"  and CfBrId='$sel_branch'",'ajax_combo3("PreAdmMeritConfigSave.php","#AdmElg","#DivGrp","",".body_overlay","CheckSrnNo")','Exam','AdmEmSrNo',$IsLabel,'1',$multicheckbox,'EmSrNo');
}
elseif($_REQUEST['spcl_value']=='CheckSrnNo')
{
    $MeritMasterEmSrNo=$AdmEmSrNo;
    $SqlFetchQaulConfig="select ElgCoGrpCode from CoursesElg where ElgCoSnNo='$sel_session' and AdmCoId='$sel_course' and AdmBrId='$sel_branch' and AdmEmSrNo='$MeritMasterEmSrNo' and ElgCoAdmMode like '%|$MeritMasterAdmMode|%' and ElgCoStat='1'";
    $ResFetchQualConfig=fexecute($SqlFetchQaulConfig);
    while($GetFetchQualConfig=farray_fetch($ResFetchQualConfig))
    {
        extract($GetFetchQualConfig);
        $ArrOfElgCoGrpCode[]=$ElgCoGrpCode;
    }

    $ImplodeElgCoGrpCode=implode("",$ArrOfElgCoGrpCode);
    $ArrOfDistinctGrpCode=array_filter(array_unique(explode("|",$ImplodeElgCoGrpCode)));

    ?>
    <label for="SelQual">Select Qualification Group</label>
    <select name="MeritMasterGrpCode" id="MeritMasterGrpCode" class="form-control input-sm" onchange='ajax_combo3("PreAdmMeritConfigSave.php","#AdmElg","#QualComboBox","",".body_overlay","ShowQualifications")'>
        <option value="">Select</option>
        <?php 
        foreach($ArrOfDistinctGrpCode as $SingleGrpCode)
        {
        ?>
        <option value="<?php  echo $SingleGrpCode; ?>"><?php  echo "Group - ".$SingleGrpCode; ?></option>
        <?php 
        }
        ?>
    </select>
    <script>
        ajax_combo3("PreAdmMeritConfigSave.php","#AdmElg","#Res","",".body_overlay","ShowMeritConfig");
    </script>
    <?php 
}
elseif($_REQUEST['spcl_value']=='ShowQualifications')
{
    //if admission mode is CET, then show CET Exam form Tie Selection
    $MeritMasterEmSrNo=$AdmEmSrNo;
    if($MeritMasterAdmMode=='3')
    {
        unset($ArrOfAdmModeId);
        unset($ArrOfAdmModeName);
        $SqlAdmMode="select AdmModeId, AdmModeName from AdmModeConfig where AdmModeId IN (select PrefAdmModeId from AdmModePref where PrefSnNo='$sel_session' and PrefAdmFacId='$sel_faculty' and PrefAdmCoId='$sel_course' and PrefAdmBrId='$sel_branch' and PrefAdmEmSrNo='$MeritMasterEmSrNo' and PrefAdmStat='1' and EntryStat='E')";
        $ResAdmMode=fexecute($SqlAdmMode);
        while($GetAdmMode=farray_fetch($ResAdmMode))
        {
            extract($GetAdmMode);
            $ArrOfAdmModeId[]=$AdmModeId;
            $ArrOfAdmModeName[]=$AdmModeName;
            $ArrOfElgCourses['AdmModeId-'.$AdmModeId]=$AdmModeName;
        }
    }

    $SqlFetchQaulConfig="select ElgCoPId, ElgCoName, ElgCoMustJson from CoursesElg where ElgCoSnNo='$sel_session' and AdmCoId='$sel_course' and AdmBrId='$sel_branch' and AdmEmSrNo='$MeritMasterEmSrNo' and ElgCoAdmMode like '%|$MeritMasterAdmMode|%' and ElgCoGrpCode like '%|$MeritMasterGrpCode|%' and ElgCoStat='1'";
    $ResFetchQualConfig=fexecute($SqlFetchQaulConfig);
    while($GetFetchQualConfig=farray_fetch($ResFetchQualConfig))
    {
        extract($GetFetchQualConfig);
        $ArrOfElgCoPId[]=$ElgCoPId;
        $ArrOfElgCoName[]=$ElgCoName;
        $ArrOfElgCourses[$ElgCoPId]=$ElgCoName;

        $JsonDecodedCoMust=json_decode($ElgCoMustJson);
        $ArrRowName=$JsonDecodedCoMust[1]->ArrRowName;
        $ArrColName=$JsonDecodedCoMust[1]->ArrColName;
        $ArrRowValRand=$JsonDecodedCoMust[2]->ArrRowValRand;
        $ArrColValRand=$JsonDecodedCoMust[2]->ArrColValRand;

        foreach($ArrRowName as $SingleRowIndex => $SingleRowName)
        {
            $SingleRowVal=$ArrRowValRand[$SingleRowIndex];
            foreach($ArrColName as $SingleColIndex => $SingleColName)
            {
                $SingleColVal=$ArrColValRand[$SingleColIndex];
                $ArrOfElgCourses[$ElgCoPId.'-'.$SingleRowVal.'-'.$SingleColVal]=$ElgCoName.' - '.$SingleRowName.' - '.$SingleColName;
            }
        }
    }
    ?>
    <label for="Qualifications">Select Qualification</label>
    <select name="Qualifications[]" id="QualificationsId" class="form-control input-sm" multiple>
        <?php 
        foreach($ArrOfElgCourses as $Index => $SingleElgCourses)
        {
            ?><option value="<?php  echo $Index; ?>"><?php  echo $SingleElgCourses; ?></option><?php 
        }
        ?>
    </select>
    <script>
        ajax_combo3("PreAdmMeritConfigSave.php","#AdmElg","#TieComboBox","",".body_overlay","ShowTieCombo");
        ajax_combo3("PreAdmMeritConfigSave.php","#AdmElg","#PercentsBox","",".body_overlay","ShowPercents");
    </script>
    <?php 
}
elseif($_REQUEST['spcl_value']=='ShowTieCombo')
{
    SelectCodes("",'',"form-control input-sm","TieId",'',$compl,'Select Tie','TieMast',$disabled,'');
}
elseif($_REQUEST['spcl_value']=='ShowPercents')
{
    ?>
    <label>Marks %</labeL>
    <input type="number" class="form-control input-sm" name="MarksPercent" id="MarksPercent">
    <?php 
}
elseif($_REQUEST['spcl_value']=='SaveMeritConfig' and $IndexId<'0')
{
    $MeritMasterEmSrNo=$AdmEmSrNo;
    $ArrayOfData=array(
        "SnNo"=>$sel_session,
        "FcId"=>$sel_faculty,
        "CoId"=>$sel_course,
        "BrId"=>$sel_branch,
        "AdmMode"=>$MeritMasterAdmMode,
        "EmSrNo"=>$MeritMasterEmSrNo,
        "GrpCode"=>$MeritMasterGrpCode,
        );
    $MeritMasterJson=json_encode($ArrayOfData);

    $ArrayOfTimeMaster=array();
    $ArrayOfTieData=array(
        "Qualifications"=>$Qualifications,
        "TieId"=>$TieId,
        "MarksPercent"=>$MarksPercent,
        "TieEntryBy"=>$login_id,
        "TieEntryTime"=>$CurrentTime,
        );

    $SqlAlreadyExist="select MeritMasterId, MeritMasterTieJson as ExistingMeritMasterTieJson from PreAdmMeritMaster where MeritMasterSnNo='$sel_session' and MeritMasterFcId='$sel_faculty' and MeritMasterCoId='$sel_course' and MeritMasterBrId='$sel_branch' and MeritMasterAdmMode='$MeritMasterAdmMode' and MeritMasterEmSrNo='$MeritMasterEmSrNo' and MeritMasterGrpCode='$MeritMasterGrpCode' and  MeritMasterEntryStat='1' limit 1";
    $ResAlreadyExist=fexecute($SqlAlreadyExist);
    $GetAlreadyExist=farray_fetch($ResAlreadyExist);
    extract($GetAlreadyExist);

    if($MeritMasterId=='')
    {
        array_push($ArrayOfTimeMaster,$ArrayOfTieData);
        $MeritMasterTieJson=json_encode($ArrayOfTimeMaster);

        $SqlInsert="INSERT INTO `PreAdmMeritMaster`(`MeritMasterId`, `MeritMasterSnNo`, `MeritMasterFcId`, `MeritMasterCoId`, `MeritMasterBrId`, `MeritMasterAdmMode`, `MeritMasterEmSrNo`, `MeritMasterGrpCode`, `MeritMasterJson`, `MeritMasterTieJson`, `MeritMasterEntryStat`) VALUES ('','$sel_session','$sel_faculty','$sel_course','$sel_branch','$MeritMasterAdmMode','$MeritMasterEmSrNo','$MeritMasterGrpCode','$MeritMasterJson','$MeritMasterTieJson', '1')";
        $ResInsert=fexecute($SqlInsert);
    }
    else
    {
        $ExistingMeritMasterTieJson=json_decode($ExistingMeritMasterTieJson,True);
        array_push($ExistingMeritMasterTieJson,$ArrayOfTieData);
        $MeritMasterTieJson=json_encode($ExistingMeritMasterTieJson);
    
        $SqlUpdate="UPDATE `PreAdmMeritMaster` set MeritMasterTieJson='$MeritMasterTieJson' where MeritMasterId=$MeritMasterId limit 1";
        $ResUpdate=fexecute($SqlUpdate);
    }
    ?>
    <script>
        $('#IndexId').val('-11');
        $('#AdmElg_btn_save').val('Save');
        $('#MarksPercent').val('');
        $('#TieId').val('');
        $('#MeritMasterGrpCode').val('');
        $("#QualificationsId").val('');
        ajax_combo3("PreAdmMeritConfigSave.php","#AdmElg","#Res","",".body_overlay","ShowMeritConfig");
    </script>
    <?php 
    if($ResInsert or $ResUpdate)
    {
        new_alert('fa fa-check', 'SUCCESS', 'Merit Configuration Done Successfully...!', 'Green', 'close','','','');
        exit();
    }
    else
    {
        new_alert('fa fa-check', 'WARNING', 'Merit Configuration Failed...!', 'Red', 'close','','','');
        exit();
    }
}
elseif($_REQUEST['spcl_value']=='DeleteMeritConfiguration')
{
    $MeritMasterEmSrNo=$AdmEmSrNo;
    $ArrEditFor=explode("|",$_REQUEST['del_id']);
    $UnsetId=$ArrEditFor[1];
    $SqlFetchData="select * from PreAdmMeritMaster where MeritMasterSnNo='$sel_session' and MeritMasterFcId='$sel_faculty' and MeritMasterCoId='$sel_course' and MeritMasterBrId='$sel_branch' and MeritMasterAdmMode='$MeritMasterAdmMode' and MeritMasterEmSrNo='$MeritMasterEmSrNo' and MeritMasterGrpCode='$ArrEditFor[0]' and  MeritMasterEntryStat='1' limit 1";
    $ResFetchData=fexecute($SqlFetchData);
    while($GetFetchData=farray_fetch($ResFetchData))
    {
        extract($GetFetchData);
        $ArrOfMeritMasterTieJson=json_decode($MeritMasterTieJson);
    }

    unset($ArrOfMeritMasterTieJson[$UnsetId]);
    $ArrOfMeritMasterTieJson = array_values($ArrOfMeritMasterTieJson);
    $MeritMasterTieJson=json_encode($ArrOfMeritMasterTieJson);

    $SqlUpdMeritConfig="update PreAdmMeritMaster set MeritMasterEntryStat='0' where MeritMasterId='$MeritMasterId' limit 1";
    $ResUpdMeritConfig=fexecute($SqlUpdMeritConfig);

    $SqlInsert="INSERT INTO `PreAdmMeritMaster`(`MeritMasterId`, `MeritMasterSnNo`, `MeritMasterFcId`, `MeritMasterCoId`, `MeritMasterBrId`, `MeritMasterAdmMode`, `MeritMasterEmSrNo`, `MeritMasterGrpCode`, `MeritMasterJson`, `MeritMasterTieJson`, `MeritMasterEntryStat`) VALUES ('','$sel_session','$sel_faculty','$sel_course','$sel_branch','$MeritMasterAdmMode','$MeritMasterEmSrNo','$MeritMasterGrpCode','$MeritMasterJson','$MeritMasterTieJson', '1')";
    $ResInsert=fexecute($SqlInsert);
    ?>
    <script>
        ajax_combo3("PreAdmMeritConfigSave.php","#AdmElg","#Res","",".body_overlay","ShowMeritConfig");
    </script>
    <?php 
    if($ResInsert)
    {
        new_alert('fa fa-check', 'SUCCESS', 'Merit Configuration Details Deleted Successfully...!', 'Green', 'close','','','');
        exit();
    }
    else
    {
        new_alert('fa fa-check', 'WARNING', 'Merit Configuration Deletion Failed...!', 'Red', 'close','','','');
        exit();
    }
}
elseif($_REQUEST['spcl_value']=='EditMeritConfiguration')
{
    $MeritMasterEmSrNo=$AdmEmSrNo;
    $ArrEditFor=explode("|",$_REQUEST['del_id']);
    $SqlFetchData="select * from PreAdmMeritMaster where MeritMasterSnNo='$sel_session' and MeritMasterFcId='$sel_faculty' and MeritMasterCoId='$sel_course' and MeritMasterBrId='$sel_branch' and MeritMasterAdmMode='$MeritMasterAdmMode' and MeritMasterEmSrNo='$MeritMasterEmSrNo' and MeritMasterGrpCode='$ArrEditFor[0]' and  MeritMasterEntryStat='1' limit 1";
    $ResFetchData=fexecute($SqlFetchData);
    while($GetFetchData=farray_fetch($ResFetchData))
    {
        extract($GetFetchData);
        $ArrOfMeritMasterTieJson=json_decode($MeritMasterTieJson);
        $IndexId=$ArrEditFor[1];
        $Qualifications=$ArrOfMeritMasterTieJson[$IndexId]->Qualifications;
        $Qualifications='"'.implode('","',array_filter($Qualifications)).'"';
        $TieId=$ArrOfMeritMasterTieJson[$IndexId]->TieId;
        $MarksPercent=$ArrOfMeritMasterTieJson[$IndexId]->MarksPercent;
        ?>
        <script>
            $('#IndexId').val('<?php  echo $IndexId; ?>');
            $('#AdmElg_btn_save').val('Update');
            $('#MarksPercent').val('');
            $('#TieId').val('');
            $('#MeritMasterGrpCode').val('<?php  echo $ArrEditFor[0]; ?>');
            ajax_combo3("PreAdmMeritConfigSave.php","#AdmElg","#QualComboBox","",".body_overlay","ShowQualifications");

            setTimeout(function(){
            $("#QualificationsId").val([<?php  echo $Qualifications; ?>]);
            $('#MarksPercent').val('<?php  echo $MarksPercent; ?>');
            $('#TieId').val('<?php  echo $TieId; ?>'); }, 1000);
        </script>
        <?php 
    }
}
elseif($_REQUEST['spcl_value']=='SaveMeritConfig' and $IndexId>='0')
{
    $MeritMasterEmSrNo=$AdmEmSrNo;
    $ArrayOfTieData=array(
        "Qualifications"=>$Qualifications,
        "TieId"=>$TieId,
        "MarksPercent"=>$MarksPercent,
        "TieEntryBy"=>$login_id,
        "TieEntryTime"=>$CurrentTime,
        );
    
    //TODO --> in case if two users are updating same record chances are he may ovewrite other users data...
    $SqlFetchData="select * from PreAdmMeritMaster where MeritMasterSnNo='$sel_session' and MeritMasterFcId='$sel_faculty' and MeritMasterCoId='$sel_course' and MeritMasterBrId='$sel_branch' and MeritMasterAdmMode='$MeritMasterAdmMode' and MeritMasterEmSrNo='$MeritMasterEmSrNo' and MeritMasterGrpCode='$MeritMasterGrpCode' and  MeritMasterEntryStat='1' limit 1";
    $ResFetchData=fexecute($SqlFetchData);
    while($GetFetchData=farray_fetch($ResFetchData))
    {
        extract($GetFetchData);
        $ArrOfMeritMasterTieJson=json_decode($MeritMasterTieJson);
    }
    $ArrOfMeritMasterTieJson[$IndexId] = $ArrayOfTieData;
    $MeritMasterTieJson=json_encode($ArrOfMeritMasterTieJson);
    
    $SqlUpdMeritConfig="update PreAdmMeritMaster set MeritMasterTieJson='$MeritMasterTieJson' where MeritMasterId='$MeritMasterId' limit 1";
    $ResUpdMeritConfig=fexecute($SqlUpdMeritConfig);

    ?>
    <script>
        $('#IndexId').val('-11');
        $('#AdmElg_btn_save').val('Save');
        $('#MarksPercent').val('');
        $('#TieId').val('');
        $('#MeritMasterGrpCode').val('');
        $("#QualificationsId").val('');
        ajax_combo3("PreAdmMeritConfigSave.php","#AdmElg","#Res","",".body_overlay","ShowMeritConfig");
    </script>
    <?php 
    if($ResUpdMeritConfig)
    {
        new_alert('fa fa-check', 'SUCCESS', 'Merit Configuration Details Updated Successfully...!', 'Green', 'close','','','');
        exit();
    }
    else
    {
        new_alert('fa fa-check', 'WARNING', 'Failed To Update Merit Configuration Details...!', 'Red', 'close','','','');
        exit();
    }
}
elseif($_REQUEST['spcl_value']=='ShowMeritConfig')
{
    require_once('PreAdmMeritConfigTbl.php');
}
?>
