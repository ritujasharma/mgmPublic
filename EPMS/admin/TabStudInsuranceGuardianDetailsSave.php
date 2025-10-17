<?
require_once("../shared/shared_files.php");
extract($_POST);
$login_id=$_SESSION['login_id'];
$SpclId=$_REQUEST['del_id'];
$SpclValue=$_REQUEST['spcl_value'];
$ArrForSInjection=[$StuNomineeName,$StuNomineeDOB,$StuNomineeRelation,$StuGuardName,$StuGuardOccupation,$StuGuardMob,$StuGuardRelation,$StuGuardId,$StuFatherName,$StuFatherAdhar,$StuFatherMobile,$StuFatherEmail,$StuFatherDesi,$StuFatherOrg,$StuFatherOffTel,$StuFatherAcad,$StuFatherIncome,$StuMotherName,$StuMotherAdhar,$StuMotherMobile,$StuMotherEmail,$StuMotherDesi,$StuMotherOrg,$StuMotherOffTel,$StuMotherAcad,$StuMotherIncome];

$ArrForSInjectionMsg=['Name Of Nominee','DOB Of Nominee','Relation  with applicant','Name Of Guardian','Occupation Of Guardian','Phone No. of Guardian','Relation  with applicant','Hidden Element','Father Name','Father Aadhaar Card Number','Father Mobile Number','Father E-mail ID','Father Designation','Father Name of Organization','Father Telephone Number (Office)','Father Academic Qualification','Father Annual Income (In Rupees)','Mother Name','Mother Aadhaar Card Number','Mother Mobile Number','Mother E-mail ID','Mother Designation','Mother Name of Organization','Mother Telephone Number (Office)','Mother Academic Qualification','Mother Annual Income (In Rupees)','','','','','','','','',];

SqlInjectionChk($ArrForSInjection,$ArrForSInjectionMsg);

if($SpclValue=='SaveInsuranceGaurdianDetails')
{
    $FamilyDetailJsonEnc = '';
    if(PARAM_CONFIG_MODE == 'RS') 
    {
        // Validation Starts...
        $ValidArray=['StuFatherMobile','StuFatherIncome','StuMotherMobile','StuMotherIncome'];
        $ValidArrayMsg=['Father Mobile','Father Income','Mother Mobile','Mother Income'];
        foreach($ValidArray as $key => $HtmlEle)
        {
            if(trim($$HtmlEle)=='')
            {	
                ?>
                <script>$("#<?php echo $HtmlEle; ?>").val("");</script>
                <?php
                new_alert('fa fa-warning', 'WARNING', 'Please Enter '.$ValidArrayMsg[$key].'...!', 'Red', 'close','','','',$HtmlEle); exit();
            }
        }

        $ArrTrimField = ['StuFatherName','StuFatherAdhar','StuFatherMobile','StuFatherEmail','StuFatherDesi','StuFatherOrg','StuFatherOffTel','StuFatherAcad','StuFatherIncome','StuMotherName','StuMotherAdhar','StuMotherMobile','StuMotherEmail','StuMotherDesi','StuMotherOrg','StuMotherOffTel','StuMotherAcad','StuMotherIncome'];

         // Remove Whitespace
        foreach($ArrTrimField AS $Key => $SingleField)
        { 
            $$SingleField = trim($$SingleField);
            if($SingleField == 'StuFatherMobile' OR $SingleField == 'StuMotherMobile')
            {
                $MobNoValid=mob_no_validation($$SingleField);
                if($MobNoValid=="False")
                {
                    new_alert('fa fa-warning', 'Warning', 'Please Enter Valid Mobile Number...!', 'Red', 'close','','','',$SingleField);
                    ?><script>$("#<?php echo $SingleField; ?>").val("");</script><?
                    exit();
                }
            }
        }
        $FamilyDetailJson = '';
        $FamilyDetailJson = array(
                                'FatherDetail'=> array('StuFatherName'=>$StuFatherName, 'StuFatherAdhar'=>$StuFatherAdhar, 'StuFatherMobile'=>$StuFatherMobile, 'StuFatherEmail'=>$StuFatherEmail, 'StuFatherDesi'=>$StuFatherDesi, 'StuFatherOrg'=>$StuFatherOrg, 'StuFatherOffTel'=>$StuFatherOffTel, 'StuFatherAcad'=>$StuFatherAcad, 'StuFatherIncome'=>$StuFatherIncome),

                                'MotherDetail'=> array('StuMotherName'=>$StuMotherName, 'StuMotherAdhar'=>$StuMotherAdhar, 'StuMotherMobile'=>$StuMotherMobile, 'StuMotherEmail'=>$StuMotherEmail, 'StuMotherDesi'=>$StuMotherDesi, 'StuMotherOrg'=>$StuMotherOrg, 'StuMotherOffTel'=>$StuMotherOffTel, 'StuMotherAcad'=>$StuMotherAcad, 'StuMotherIncome'=>$StuMotherIncome),
                            );
        $FamilyDetailJsonEnc = json_encode($FamilyDetailJson);
    }
    if($StuGuardId=='')
    {
        $SqlInsuranecDetails="INSERT INTO `TabStuGuardInfo`(`StuUniqId`, `StuRgNo`, `StuNomineeName`, `StuNomineeDOB`, `StuNomineeRelation`, `StuNomineeStat`,`StuGuardName`,`StuGuardOccupation`,`StuGuardMob`, `StuGuardRelation`, `StuGuardStat`, `EntryRemark`, `EntryStat`, `EntryBy`, `EntryTime`,`StuId`,`StuGuardEmail`,`StuFamilyJson`) VALUES ('$StuUniqId', '$StuRgNo', '$StuNomineeName', '$StuNomineeDOB', '$StuNomineeRelation', '1','$StuGuardName','$StuGuardOccupation','$StuGuardMob', '$StuGuardRelation', '1', '$EntryRemark', 'E', '$login_id', '$CurrentTime','$HidStuId','$StuGuardEmail','$FamilyDetailJsonEnc')";
        $ResInsuranecDetails=fexecute($SqlInsuranecDetails);
        $LastInsId=$conn->insert_id;
        ?><script>$("#StuGuardId").val("<? echo $LastInsId; ?>");</script><?
        $SuccessMessage="Insurance and Gaurdian Details Saved Successfully...!";
        $FailureMessage="Unable To Save Insurance and Gaurdian Details...!";
    }
    else
    {
        $SqlInsuranecDetails="UPDATE `TabStuGuardInfo` SET `StuNomineeName`='$StuNomineeName', `StuNomineeDOB`='$StuNomineeDOB', `StuNomineeRelation`='$StuNomineeRelation', `StuNomineeStat`='1', `StuGuardName`='$StuGuardName', `StuGuardOccupation`='$StuGuardOccupation', `StuGuardMob`='$StuGuardMob', `StuGuardRelation`='$StuGuardRelation', `StuGuardStat`='1', `EntryRemark`='$EntryRemark', `EntryStat`='E', `EntryBy`='$login_id', `EntryTime`='$CurrentTime', `StuGuardEmail` = '$StuGuardEmail', `StuFamilyJson` = '$FamilyDetailJsonEnc' WHERE `StuGuardId`='$StuGuardId' LIMIT 1";
        $ResInsuranecDetails=fexecute($SqlInsuranecDetails);
        $SuccessMessage="Insurance and Gaurdian Details Updated Successfully...!";
        $FailureMessage="Unable To Update Insurance and Gaurdian Details...!";
    }

    
    if($ResInsuranecDetails)
    {
        if($SpclId==1)
        {
            ?><script>
                ajax_combo3("TabStudRegFormSave.php","#FormTabMenu","#DivResponse","",".body_overlay",'<? echo $NextTabInsGuaDets; ?>');
            </script><?
        }
        new_alert('fa fa-check', 'Success', $SuccessMessage, 'Green', 'close','','','','');
        exit();
    }
    else
    {
        new_alert('fa fa-warning', 'Warning', $FailureMessage, 'Red', 'close','','','','');
        exit();
    }
}
?>