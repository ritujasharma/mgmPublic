<?
require_once("../shared/shared_files.php");
extract($_POST);
$login_id=$_SESSION['login_id'];
$SpclId=$_REQUEST['del_id'];
$SpclValue=$_REQUEST['spcl_value'];

$ArrForSInjection=[$StuVoteId,$StuAadhaarNo,$StuPanNo,$StuPassPort,$StuVisa,$StuDriLiceNo,$StuQualSeatNo,$StuFmlyInc,$StuExtraId];

$ArrForSInjectionMsg=['Voter Id','Aadhaar Number','PAN Number','Passport Number','Visa Number','Driving License Number','Seat Number','Family Income','Hidden Element'];

SqlInjectionChk($ArrForSInjection,$ArrForSInjectionMsg);
if($SpclValue=='SaveAdditionalDetails')
{
    if ($ReqStuId=='') {
        $GetNationality=get_val("select StuNationality from TabStuAddress where StuUniqId='$StuUniqId' and StuStat='1'","StuNationality");
    }else{
        $GetNationality=get_val("select StuNationality from TabStuAddress where StuUniqId='$StuUniqId' and StuStat='1' and StuId='$ReqStuId'","StuNationality");
    }

    $HomeCountry=get_val("SELECT CountryId FROM `CtCountryMaster` where CountryHome='1' and CountryStat='1' and EntryStat='E' order by CountryId desc limit 1","CountryId");

    if (IS_INTERNATIONAL_STUD == 'true')
    {
        // mamta
        if($GetNationality != $HomeCountry)
        {
            
            $ValidArray=['StuPassPort','StuFromDate','StuToDate','StuVisa','StuVisaFromDate','StuVisaToDate']; 
            // mamta  (,'PassIssueCountry')
            $ArrMsg = ['Passport Number','Passport Valid From','Passport Valid Till','Visa Number','VISA Valid From','VISA Valid Till'];
            
            foreach($ValidArray as $key => $HtmlEle)
            {
                if($$HtmlEle=='')
                {
                    new_alert('fa fa-warning', 'WARNING', 'Please Select / Enter '.$ArrMsg[$key].'...!', 'Red', 'close','','','',$HtmlEle);
                    exit();
                }
            }

            if (preg_match('/[\'^£$%&*()}{@#~?><>!,|=_+¬-]/', $StuVisa))
            {
                new_alert('fa fa-warning', 'WARNING', 'Please Enter Valid Visa Number...!', 'Red', 'close','','','','StuVisa');
                exit();
            }
            if ($StuVisaToDate <= $StuVisaFromDate) {
                new_alert('fa fa-warning', 'WARNING', 'Visa Till Date Should Be Greater Than Visa Valid From Date...!', 'Red', 'close','','','','StuVisaToDate');
                exit();
            }
        }
    }
    
    if ($StuPassPort != '')
    {
        if (preg_match('/[\'^£$%&*()}{@#~?><>!,|=_+¬-]/', $StuPassPort))
        {
            new_alert('fa fa-warning', 'WARNING', 'Please Enter Valid Passport Number...!', 'Red', 'close','','','','StuPassPort');
            exit();
        }
    }
   
    if ($StuToDate != '' || $StuFromDate != '')
    {
        if ($StuToDate <= $StuFromDate) {
            new_alert('fa fa-warning', 'WARNING', 'Passport Till Date Should Be Greater Than Passport Valid From Date...!', 'Red', 'close','','','','StuToDate');
            exit();
        }
    }
    

    if($StuAadhaarNo!='')
    {
        $AadhaarValid=aadhaar_validation($StuAadhaarNo);
        if(!$AadhaarValid)
        {
            new_alert('fa fa-warning', 'Warning', 'Please Enter Valid Aadhaar Number...!', 'Red', 'close','','','','StuAadhaarNo','StuAadhaarNo');
            exit();
        }
    }
    elseif($StuPanNo!='')
    {
        $PanNoValid=pan_card_validation($StuPanNo);
        if($PanNoValid=="False")
        {
            new_alert('fa fa-warning', 'Warning', 'Please Enter Valid PAN Number...!', 'Red', 'close','','','','StuPanNo','StuPanNo');
            exit();
        }
    }

    if (PARAM_CONFIG_MODE=='KKH'){
    if ($SLM == '') 
    {
        new_alert('fa fa-warning', 'Warning', 'Please Select Receive SLM from...!', 'Red', 'close','','','','SLM','SLM');
            exit();
    }
    }
    // Validation Ends...

    if($StuExtraId=='')
    {
        $SqlAdditionalDetails="INSERT INTO `TabStuExtraInfo`(`StuUniqId`, `StuRgNo`, `StuOrgDonate`, `StuVoteId`, `StuAadhaarNo`, `StuPanNo`,`StuPassPort`,`StuFromDate`,`StuToDate`, `StuHostelAccod`, `StuAvailScholarship`, `StuStat`, `EntryRemark`, `EntryStat`, `EntryBy`, `EntryTime`,`StuDriLiceNo`,`StuFmlyInc`,`StuId`,`StuVisa`,`StuVisaFromDate`,`StuVisaToDate`,`PassIssueCountry`, `SLM`) VALUES ('$StuUniqId', '$StuRgNo', '$StuOrgDonate', '$StuVoteId', '$StuAadhaarNo', '$StuPanNo','$StuPassPort','$StuFromDate','$StuToDate', '$StuHostelAccod', '$StuAvailScholarship', '1', '$EntryRemark', 'E', '$login_id', '$CurrentTime', '$StuDriLiceNo', '$StuFmlyInc','$HidStuId','$StuVisa','$StuVisaFromDate','$StuVisaToDate','$PassIssueCountry','$SLM')";
        $ResAdditionalDetails=fexecute($SqlAdditionalDetails);
        $LastInsId=$conn->insert_id;
        ?><script>$("#StuExtraId").val("<? echo $LastInsId; ?>"); $('.NextExtraTab').show();</script><?
        $SuccessMessage="Student Additional Details Saved Successfully...!";
        $FailureMessage="Unable To Save Student Additional Details...!";
    }
    else
    {
        $SqlAdditionalDetails="UPDATE `TabStuExtraInfo` SET `StuOrgDonate`='$StuOrgDonate', `StuVoteId`='$StuVoteId', `StuAadhaarNo`='$StuAadhaarNo', `StuPanNo`='$StuPanNo', `StuPassPort`='$StuPassPort', `StuFromDate`='$StuFromDate', `StuToDate`='$StuToDate', `StuHostelAccod`='$StuHostelAccod', `StuStat`='1', `EntryRemark`='$EntryRemark', `EntryStat`='E', `EntryBy`='$login_id', `EntryTime`='$CurrentTime', `StuDriLiceNo`='$StuDriLiceNo', `StuFmlyInc`='$StuFmlyInc' , `StuVisa`='$StuVisa', `StuVisaFromDate`='$StuVisaFromDate', `StuVisaToDate`='$StuVisaToDate', `PassIssueCountry`='$PassIssueCountry', `StuAvailScholarship`='$StuAvailScholarship', SLM='$SLM' WHERE `StuExtraId`='$StuExtraId' LIMIT 1";
        $ResAdditionalDetails=fexecute($SqlAdditionalDetails);
        $SuccessMessage="Student Additional Details Updated Successfully...!";
        $FailureMessage="Unable To Update Student Additional Details...!";
    }

    
    if($ResAdditionalDetails)
    {
        if($SpclId==1)
        {
            ?><script>
                ajax_combo3("TabStudRegFormSave.php","#FormTabMenu","#DivResponse","",".body_overlay",'<? echo $NextTabAddDets; ?>');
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