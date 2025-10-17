<?php 
session_start();
$CfFcId=$_SESSION['CfFcId'];
$login_id=$_SESSION['login_id'];
require_once("../shared/shared_files.php");
date_default_timezone_set('Asia/Kolkata');
$TimeStamp=date('Y-m-d h:i:sa');
extract($_POST);
if($login_id=='')
{
    $login_id=$HidLoginId;
}

$ShowStudListFunc='ajax_combo3("ZoneConfigurationSave.php","#ZoneConfiguration","#TdCollege","",".body_overlay","Course1")';
if($_REQUEST['spcl_value']=='Session')
{
    ?><script>
        $(".abc").hide();
        $("#btn_save").prop("disabled",true);
        $("#btn_print").prop("disabled",true);
    </script><?php 
    $ArrBlank=["ExmId","sel_faculty"];
    foreach($ArrBlank as $Element)
    {
        ?><script>$("#<?php echo $Element;?>").val("");</script><?php 
    }
    select_exm_def("1",$required,$size,"form-control input-sm",$disabled,$condition,'ajax_combo3("ZoneConfigurationSave.php","#ZoneConfiguration","#TdFaculty","",".body_overlay","ExamName")','','1');
    exit();
}
elseif($_REQUEST['spcl_value']=='ExamName')
{
    ?><script>
        $(".abc").hide();
        $("#btn_save").prop("disabled",true);
        $("#btn_print").prop("disabled",true);
    </script><?php 
    $ArrBlank=["sel_faculty"];
    foreach($ArrBlank as $Element)
    {
        ?><script>$("#<?php echo $Element;?>").val("");</script><?php 
    }
    select_faculty("","1","","","form-control input-sm",$disabled,'ajax_combo3("ZoneConfigurationSave.php","#ZoneConfiguration","#TdCourse","",".body_overlay","Faculty")','','','','1');
}

elseif($_REQUEST['spcl_value']=='Faculty')
{
    ?><script>
        $(".abc").hide();
        $("#btn_save").prop("disabled",true);
        $("#btn_print").prop("disabled",true);
    </script><?php 
    $ArrBlank=["sel_course","sel_branch","EmId"];
    foreach($ArrBlank as $Element)
    {
        ?><script>$("#<?php echo $Element;?>").val("");</script><?php 
    }
    select_course($cond,"1","0","","form-control input-sm",$disabled,$ShowStudListFunc,'','','','1');
}

elseif($_REQUEST['spcl_value']=='Course2')
{
    ?><script>
        $(".abc").hide();
        $("#btn_save").prop("disabled",true);
        $("#btn_print").prop("disabled",true);
    </script><?php 
    $ArrBlank=["sel_branch","EmId"];
    foreach($ArrBlank as $Element)
    {
        ?><script>$("#<?php echo $Element;?>").val("");</script><?php 
    }
    select_branch("1","0","","form-control input-sm",$disabled,$CondCfBrId,'ajax_combo3("ZoneConfigurationSave.php","#ZoneConfiguration","#TdExam","",".body_overlay","Branch")','','1');
}

elseif($_REQUEST['spcl_value']=='Branch')
{
    ?><script>
        $(".abc").hide();
        $("#btn_save").prop("disabled",true);
        $("#btn_print").prop("disabled",true);
    </script><?php 
    $ArrBlank=["EmId"];
    foreach($ArrBlank as $Element)
    {
        ?><script>$("#<?php echo $Element;?>").val("");</script><?php 
    }
    select_exam("1","0","","form-control input-sm",$disabled,$CondEmId,'ajax_combo3("ZoneConfigurationSave.php","#ZoneConfiguration","#TdZone","",".body_overlay","ZoneMaster")','','','','1');
}

elseif($_REQUEST['spcl_value']=='ZoneMaster')
{
    ?><script>
        $(".abc").hide();
        $("#btn_save").prop("disabled",true);
        $("#btn_print").prop("disabled",true);
    </script><?php 
    select_college("1","","","form-control input-sm chosen",$disabled," where CgId IN (select college_id from code_college_sessions_relationship where sn_no='$sel_session' and code_id='3')","Zone",'ajax_combo3("ZoneConfigurationSave.php","#ZoneConfiguration","#TdCenter","",".body_overlay","CenterMaster")','1',$AllId,$AllLabel,$IncludeCgCode,'zone_id','2',$NonAff_CgId);
}

elseif($_REQUEST['spcl_value']=='CenterMaster')
{
    ?><script>
        $(".abc").hide();
        $("#btn_save").prop("disabled",true);
        $("#btn_print").prop("disabled",true);
    </script><?php 
    select_college("1","","","form-control input-sm chosen",$disabled,"  where CgId IN (select college_id from code_college_sessions_relationship where sn_no='$sel_session' and code_id='2')","Assign Center",'ajax_combo3("ZoneConfigurationSave.php","#ZoneConfiguration","#SaveMsg","",".body_overlay","ShowSubList")','1',$AllId,$AllLabel,$IncludeCgCode,'center_id','2',$NonAff_CgId);
}

elseif($_REQUEST['spcl_value']=='ShowSubList' and $center_id!='' and $zone_id!='')
{
    ?><script>
        $(".abc").show();
        $("#btn_save").prop("disabled",false);
        $("#btn_print").prop("disabled",false);
    </script><?php
    include("ZoneConfigurationTbl.php");
}

elseif($_REQUEST['spcl_value']=='SaveZoneConfig' and $center_id!='' and $zone_id!='')
{
    foreach($ArrOfZonConfig as $SingleZoneConfig)
    {
        $ArrOfEsIdEsMedium=explode("_",$SingleZoneConfig);
        if(!in_array($SingleZoneConfig,$ArrOfExistingData))
        {
            $SqlInsert="insert into  zone_center_subject_assign (`id`, `sn_no`, `exm_id`, `em_id`, `zone_id`, `center_id`, `es_id`, `es_medium_id`, `is_active`, `created_at`, `updated_at`, `user_id`) VALUES ('','$sel_session','$ExmId','$EmId','$zone_id','$center_id','$ArrOfEsIdEsMedium[0]','$ArrOfEsIdEsMedium[1]','1','$TimeStamp','','$login_id')";
            $ResInsert=fexecute($SqlInsert);
        }
        else
        {
            $NoChangeFound='True';
        }
    }

    foreach($ArrOfExistingData as $SingleExistingData)
    {
        $ArrOfExistEsIdEsMedium=explode("_",$SingleExistingData);
        if(!in_array($SingleExistingData,$ArrOfZonConfig))
        {
            $SqlVirtualDelete="update zone_center_subject_assign set is_active='0', updated_at='$TimeStamp' where exm_id='$ExmId' and em_id='$EmId' and zone_id='$zone_id' and center_id='$center_id' and is_active='1' and es_id='$ArrOfExistEsIdEsMedium[0]' and es_medium_id='$ArrOfExistEsIdEsMedium[1]' limit 1";
            $ResVirtualDelete=fexecute($SqlVirtualDelete);
        }
    }
    
    ?>
    <script>ajax_combo3("ZoneConfigurationSave.php","#ZoneConfiguration","#SaveMsg","",".body_overlay","ShowSubList");</script>
    <?
    if($ResInsert or $ResVirtualDelete)
    {
        new_alert('fa fa-check', 'SUCCESS', 'Zone Configuration Saved Successfully...!', 'Green', 'close');
		exit();
    }
    elseif($NoChangeFound=='True')
    {
        new_alert('fa fa-check', 'SUCCESS', 'No Change Found In Configuration...!', 'Green', 'close');
		exit();
    }
    else 
    {
        new_alert('fa fa-warning', 'WARNING', 'Failed To Save Candidate Exam Status...!', 'Red', 'close');
		exit();
    }
}
?>
