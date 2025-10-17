<?
session_start();
$login_id=$_SESSION['login_id'];
date_default_timezone_set('Asia/Kolkata');
$TimeStamp=date('Y-m-d h:i:sa');
$ShowPagination=1;
require_once("../shared/shared_files.php");
extract($_POST);
$del_id=$_REQUEST['del_id'];

?><script>$("#rowcount").val('');</script><?
if($_REQUEST['spcl_value']=='Session')
{
    $ArrBlank=["AdmModeId","sel_faculty","sel_course","sel_branch","InHouse","AdmModeStatus"];
    if($_SESSION['CgId']==''){   array_push($ArrBlank,'sel_college'); }
    foreach($ArrBlank as $Element)
    {
        ?><script>$("#<?echo $Element;?>").val("");</script><?
    }
    ?><script> ajax_combo3("MeritBasedStuListSave.php","#MeritStu","#ListView","",".body_overlay","ShowTbl"); </script><?
}
elseif($_REQUEST['spcl_value']=='AdmModeTyp')
{
    $ArrBlank=["sel_faculty","sel_course","sel_branch","InHouse","AdmModeStatus"];
    if($_SESSION['CgId']==''){   array_push($ArrBlank,'sel_college'); }
    foreach($ArrBlank as $Element)
    {
        ?><script>$("#<?echo $Element;?>").val("");</script><?
    }
    ?><script> ajax_combo3("MeritBasedStuListSave.php","#MeritStu","#ListView","",".body_overlay","ShowTbl"); </script><?
}
elseif($_REQUEST['spcl_value']=='Faculty')
{
    $ArrBlank=["sel_course","sel_branch","InHouse","AdmModeStatus"];
    if($_SESSION['CgId']=='')
    {   
        array_push($ArrBlank,'sel_college'); 
        
    }
    else{
        $sel_college=$_SESSION['CgId'];
          $condition=" and CfCoId in (select CfCoId from cocolleges where SnNo='$sel_session' and CfIntkLvl='2' and CfCgId='$sel_college')";
    }
    foreach($ArrBlank as $Element)
    {
        ?><script>$("#<?echo $Element;?>").val("");</script><?
    }
    select_course(" and CoAdmMode like '%|2|%' and CfFcId='$sel_faculty' $condition","1","0","","form-control input-sm",$disabled,'ajax_combo3("MeritBasedStuListSave.php","#MeritStu","#TdBranch","",".body_overlay","Course")',"","","","1");
    ?><script> ajax_combo3("MeritBasedStuListSave.php","#MeritStu","#ListView","",".body_overlay","ShowTbl"); </script><?
}
elseif($_REQUEST['spcl_value']=='Course')
{
    $ArrBlank=["sel_branch","InHouse","AdmModeStatus"];
    if($_SESSION['CgId']==''){   array_push($ArrBlank,'sel_college'); }
    foreach($ArrBlank as $Element)
    {
        ?><script>$("#<?echo $Element;?>").val("");</script><?
    }
    if($_SESSION['CgId']=='')
    {
        $onclick='ajax_combo3("MeritBasedStuListSave.php","#MeritStu","#DivCollege","",".body_overlay","college")';
    }
    else {
        $onclick='ajax_combo3("MeritBasedStuListSave.php","#MeritStu","#Res","",".body_overlay","Branch")';
    }
    select_branch("1","0","","form-control input-sm",$disabled,'',$onclick,"","1");
    $CoIdArr = ["4", "9", "7","6","2","3","5"];
    
    if(!in_array($sel_course,$CoIdArr))
    {
        ?><script>$("#InHouse option[value='1']").remove();  $('#InhouseDiv').html('In-House Students Are Not Available For Respective Combination ');</script><?
    }
    else{
        ?><script>$("#InHouse option[value='1']").remove(); $('#InHouse option:first').after($('<option />', { "value": '1', text: 'Part - A' }));
         $('#InhouseDiv').html('');</script><?
    }
    ?><script> 
    ajax_combo3("MeritBasedStuListSave.php","#MeritStu","#ListView","",".body_overlay","ShowTbl"); </script><?
}
elseif($_REQUEST['spcl_value']=='Branch')
{
    $ArrBlank=["InHouse","AdmModeStatus"];
    if($_SESSION['CgId']=='')
    {   
        array_push($ArrBlank,'sel_college'); 
    }
    foreach($ArrBlank as $Element)
    {
        ?><script>$("#<?echo $Element;?>").val("");</script><?
    }
    
    ?><script>ajax_combo3("MeritBasedStuListSave.php","#MeritStu","#ListView","",".body_overlay","ShowTbl"); </script><?
    
}
elseif($_REQUEST['spcl_value']=='college')
{
    $ArrBlank=["InHouse","AdmModeStatus"];
    if($_SESSION['CgId']=='')
    {   
        array_push($ArrBlank,'sel_college'); 
    }
    foreach($ArrBlank as $Element)
    {
        ?><script>$("#<?echo $Element;?>").val("");</script><?
    }
    $Condition=" where CfFcId like '%|$sel_faculty|%' and CgId in (select CfCgId from cocolleges where SnNo='$sel_session' and CfIntkLvl='2' and CfCoId='$sel_course' and CfBrId='$sel_branch' )";
    select_college("1","","","form-control input-sm",$disabled,$Condition,"",'ajax_combo3("MeritBasedStuListSave.php","#MeritStu","#Res","",".body_overlay","Inhouse")','1',$AllId,$AllLabel,$IncludeCgCode,"","");
    
    $Condition="";
    ?><script> ajax_combo3("MeritBasedStuListSave.php","#MeritStu","#ListView","",".body_overlay","ShowTbl"); </script><?
}
elseif($_REQUEST['spcl_value']=='Inhouse')
{
    $ArrBlank=["InHouse","AdmModeStatus"];
    foreach($ArrBlank as $Element)
    {
        ?><script>$("#<?echo $Element;?>").val("");</script><?
    }
    ?><script> ajax_combo3("MeritBasedStuListSave.php","#MeritStu","#ListView","",".body_overlay","ShowTbl"); </script><?
}
elseif($_REQUEST['spcl_value']=='ShowAdmStatus')
{
    $ArrBlank=["AdmModeStatus"];
    foreach($ArrBlank as $Element)
    {
        ?><script>$("#<?echo $Element;?>").val("");</script><?
    }
    ?><script> ajax_combo3("MeritBasedStuListSave.php","#MeritStu","#ListView","",".body_overlay","ShowTbl"); </script><?
}
elseif($_REQUEST['spcl_value']=='ShowMeritPart')
{
    $ArrBlank=["AdmModeStatus","InHouse"];
    foreach($ArrBlank as $Element)
    {
        ?><script>$("#<?echo $Element;?>").val("");</script><?
    }
    ?><script> ajax_combo3("MeritBasedStuListSave.php","#MeritStu","#ListView","",".body_overlay","ShowTbl"); </script><?
}
elseif($_REQUEST['spcl_value']=='ShowTbl')
{
   // if($InHouse==''){ ?><script> //$('#AdmModeStatus').val('');</script><?//}
    if($_SESSION['CgId']=='' and !empty($sel_college))
    {
        ?><script> $('#btn_save').prop('disabled',false);
        $('#btn_save').attr('onclick','return FuncSave();');</script><?
    }
    elseif($_SESSION['CgId']!='' and !empty($sel_branch))
    {
        ?><script> $('#btn_save').prop('disabled',false); $('#btn_save').attr('onclick','return FuncSave();');</script><?
    }
    else
    {
        ?><script> $('#btn_save').prop('disabled',true);$('#btn_save').attr('onclick','');</script><?
    }
    
    if($del_id=='1')
    {
        $CompArr=['sel_session','AdmModeId','sel_faculty','sel_branch','AdmModeStatus'];
        if($_SESSION['CgId']=='')
        {
            array_push($CompArr,'sel_college');
        }
        foreach($CompArr as $Chk)
        {
            if(empty($$Chk))
            {
                new_alert('fa fa-warning', 'WARNING', 'Please Select All Fields...!', 'Red', 'close','','','',$Chk); exit(); 
            }
        }

        include 'MeritBasedStuListTbl.php';
    }
   ?> <script>  ajax_combo3("MeritBasedStuListSave.php","#MeritStu","#ShowCount","",".body_overlay","ShowCount"); </script> <?
   
}
elseif($_REQUEST['spcl_value']=='ShowCount')
{
    ?>
    <div class="col-md-3 form-group "> <span style="color:green;font-weight:bold">Total Intake (A) : <? echo $PrefAdmIntake;?> </span></div>
    <div class="col-md-3 form-group" ><span style="color:green;font-weight:bold">Students Marked Eligible In Spot  : <? echo ($EligibletoAdmStuCount+$PreAdmCount+$RejectedCount)-$RejectedCount;?></span></div>
   
    <div class="col-md-3 form-group" ><span style="color:green;font-weight:bold">Admitted In Spot Adm  : <? echo $PreAdmCount;?></span></div>

    <div class="col-md-3 form-group" ><span style="color:green;font-weight:bold"> Rejected  : <? echo $RejectedCount;?></span></div>
    
    <div class="col-md-3 form-group" ><span style="color:green;font-weight:bold">OverAll Paid Students (B)  : <? echo $PaidStudents;
        if($PaidStudents > $PrefAdmIntake ){ echo "<label style='color:red;'> ** </label>";}?></span></div>
    <!-- <div class="col-md-3 form-group" ><span style="color:green;font-weight:bold">OverAll Students Marked Eligible  : <?// echo ($TotEligibleToAdmCount+$TotAdmit+$TotRejectedCount)-$TotRejectedCount;?></span></div> -->
    <div class="col-md-2 form-group" ><span style="color:green;font-weight:bold">OverAll Admitted : <? echo $TotAdmit;?></span></div>
    
    <div class="col-md-2 form-group" ><span style="color:green;font-weight:bold"> OverAll Rejected : <? echo $TotRejectedCount;?></span></div>
    <div class="col-md-3 form-group" ><span style="color:green;font-weight:bold"> OverAll Admission Cancelled (C) : <? echo $TotAdmCancelled;?></span></div>
    <div class="col-md-2 form-group" ><span style="color:green;font-weight:bold">Vacant Seats (A-B-C) : <? echo $PrefAdmIntake-($PaidStudents-$TotAdmCancelled);?></span></div>

   
    <?
}
elseif($_REQUEST['spcl_value']=='ShowView')
{
    ?><script> ajax_combo3("MeritBasedStuListSave.php","#MeritStu","#ListView","",".body_overlay","ShowTbl","1"); </script><?
   
}
elseif($_REQUEST['spcl_value']=='SaveAdmInfo')
{
    $CompArr=['sel_session','AdmModeId','sel_faculty','sel_course','sel_branch'];
    if($_SESSION['CgId']=='')
    {
        array_push($CompArr,'sel_college');
    }
    foreach($CompArr as $Chk)
    {
        if(empty($$Chk))
        {
            new_alert('fa fa-warning', 'WARNING', 'Please Select All Fields...!', 'Red', 'close','','','',$Chk); exit(); 
        }
    }
   
    if(empty(array_filter($AdmStatus)))
    {
        new_alert('fa fa-warning', 'WARNING', 'Please Select Atleast One Action...!', 'Red', 'close','','','','',''); exit(); 
    }
    $AdmittedCounter=0;
    $WrkFlwPId=get_val("SELECT WrkFlwPId FROM `CtWrkFlwProcess` WHERE `WrkFlwId` = 2 and WrkFlwOrder='2' limit 1","WrkFlwPId");
    $EmId=get_val("SELECT EmId FROM `Exams` where CfBrId='$sel_branch' and CfCoId='$sel_course' and EntryStat='1' and EmSrNo='1' limit 1","EmId");
    $CoName=$CourseMaster[$sel_course];
    $branch_name=$BranchMaster[$sel_branch];
    if($_SESSION['CgId']=='')
    {
        $CgName=$ClgMaster[$sel_college];
    }
    else
    {
        $CgName=$_SESSION['CgName'];
		$sel_college=$_SESSION['CgId'];
    }
    
   
    if($AdmModeStatus=='4')
    {
        foreach($AdmStatus as $StuId)
        {
            $Index=array_search($StuId,$ArrStudId);
            $PrefId=$ArrStudPrefAutoId[$Index];
            $Mobile=$ArrStuMobNo[$Index];
            $Email=$ArrStuEmailId[$Index];
            $UniqId=$ArrStudReqUniqId[$Index];
           
            // if(($PreAdmCount+$EligibletoAdmStuCount+$AdmittedCounter) >= $PrefAdmIntake )
            // {
            //     ?><script>
            //         var complex = <?php// echo ($page_href); ?>;
            //         getresult('MeritBasedStuListSave.php?spcl_value=ShowTbl&del_id=1&page='+complex,'#MeritStu','#ListView','.body_overlay');
            //     </script><?
            //     new_alert('fa fa-warning', 'WARNING', 'Pre Admission Intake Is Full...!', 'Red', 'close','','','','',''); exit(); 
            // }
            $ChkDupliForAcademic=get_val("select StuId from TabStuAcademicTemp where StuId='$StuId' and StuAdmType='1' and StuAcadEmId='$EmId' and StuAcadCgId='$sel_college' and StuStat='1' and StuUniqId='$UniqId' limit 1","StuId");
            if(empty($ChkDupliForAcademic))
            {    
                $InsertTempAcad="INSERT INTO `TabStuAcademicTemp`(`StuUniqId`, `StuId`,`StuAdmType`, `StuAcadFacId`, `StuAcadCoLvl`, `StuAcadCoId`, `StuAcadBrId`, `StuAcadEmId`, `StuAcadCgId`, `StuStat`, `EntryRemark`, `EntryStat`, `EntryBy`, `EntryTime`) VALUES ('$UniqId','$StuId','1','$sel_faculty','$ArrCfLevelId[$sel_course]','$sel_course','$sel_branch','$EmId','$sel_college','1','','E','$login_id','$TimeStamp')";
                $ResInsertTempAcad=fexecute($InsertTempAcad);
            }

            $AdmittedCounter++;
            
            $UpdPreAdmStudPref="update PreAdmStudPref set StuPrefAllotStat='4' where StudPrefStat='1' and StuPrefAllotStat='0' and StudPrefAutoId='$PrefId'";
            $ResUpdPreAdmStudPref=fexecute($UpdPreAdmStudPref);
            
           IF(INTIMATE_MERIT_BASED_ADM_STAT=='True')
           {
                $Message=
                "Dear Student,

                Greetings from ". UNIVERSITY_TITLE .".
                Your profile is eligible to admit in ".$CgName." For ".$CoName. ". Kindly pay your admission part fees before 31-10-2020 by 9:00 PM. Payment Link will be deactivated after due date

                From,
                Admission Section 
                ". EMAIL_SENDER .".";


                $MobileMessage="Dear Student,You are eligible for admission in " .$CgName." For ".$CoName." . Kindly pay your admission part fee before 31-10-2020 by 9:00 PM.";

                $Subject="Merit Based Admission Allotment";
                $encodedMessage=urlencode($MobileMessage);
                //TEXT_MSG('7219439733',$encodedMessage);
                TEXT_MSG($Mobile,$encodedMessage);
                EMAIL_MSG($Email,$SenderEmail,$SenderName,$Subject,$Message,$Path,$FileName);
               //EMAIL_MSG('anujabenkar1994@gmail.com',$SenderEmail,$SenderName,$Subject,$Message,$Path,$FileName);
           }
        }
        ?><script>
            var complex = <?php echo ($page_href); ?>;
            getresult('MeritBasedStuListSave.php?spcl_value=ShowTbl&del_id=1&page='+complex,'#MeritStu','#ListView','.body_overlay');
        </script><?
        if($ResUpdPreAdmStudPref or $ResUpdPreAdmStudRequest)
        {
            new_alert('fa fa-check', 'Success', 'Provisional Admission Status Updated Successfully...!', 'Green', 'close','','','','',''); exit(); 
        }
        else {
            new_alert('fa fa-warning', 'WARNING', 'Something Went Wrong Please Try Again...!', 'Red', 'close','','','','',''); exit(); 
        }
    }
    elseif($AdmModeStatus=='6')
    {
        $AdmCancelWrkFlwId=get_val("SELECT WrkFlwPId FROM `CtWrkFlwProcess` WHERE `WrkFlwId` = 3 and WrkFlwOrder='2' limit 1","WrkFlwPId");
        foreach($AdmStatus as $Index1 => $StuId)
        {
            $Index=array_search($StuId,$ArrStudId);
            $PrefId=$ArrStudPrefAutoId[$Index];
            $UniqId=$ArrStudReqUniqId[$Index];
            $Mobile=$ArrStuMobNo[$Index];
            $Email=$ArrStuEmailId[$Index];
            $RemoveEntryFromAcad="update TabStuAcademic set StuStat='0',EntryRemark='Adm_Cancel' where StuUniqId='$UniqId' and StuId='$StuId' and StuStat='1' "; echo "<br>";
            $ResRemoveEntryFromAcad=fexecute($RemoveEntryFromAcad);
            
            $UpdatePersonal="Update TabStuPersonal set StuWrkFlwMode='3',EntryStat='$AdmCancelWrkFlwId' where StuId='$StuId' and StuUniqId='$UniqId' and StuStat='1' limit 1";echo "<br>";
            $ResUpdatePersonal=fexecute($UpdatePersonal);
            
            $UpdPreAdmStudPref="update PreAdmStudPref set StuPrefAllotStat='$AdmModeStatus' where StudPrefStat='1' and StuPrefAllotStat='1' and StudPrefAutoId='$PrefId'";echo "<br>";
            $ResUpdPreAdmStudPref=fexecute($UpdPreAdmStudPref);
            
            $UpdPreAdmStudRequest="update `PreAdmStudRequest` set StudAllotedPref='0' where StudReqSnNo='$sel_session' and StudReqAdmMode='2' and StudReqAdmModeId='$AdmModeId' and StudReqStuId='$StuId' and StudReqPayStat='1' and StudReqStat='1' and StudAllotedPref!='0'";
            $ResUpdPreAdmStudRequest=fexecute($UpdPreAdmStudRequest);
            IF(INTIMATE_MERIT_BASED_ADM_STAT=='True')
            {
                 $Message=
                 "Dear student, your admission is cancelled by College. For details contact college admission cell.
 
                 From,
                 Admission Section 
                 ". EMAIL_SENDER .".";
 
 
                 $MobileMessage="Dear student, your admission is cancelled by College. For details contact college admission cell.";
 
                 $Subject="Merit Based Admission Cancelled";
                 $encodedMessage=urlencode($MobileMessage);
                 TEXT_MSG($Mobile,$encodedMessage);
                 EMAIL_MSG($Email,$SenderEmail,$SenderName,$Subject,$Message,$Path,$FileName);
            }
        }
        ?><script>
        var complex = <?php echo ($page_href); ?>;
        getresult('MeritBasedStuListSave.php?spcl_value=ShowTbl&del_id=1&page='+complex,'#MeritStu','#ListView','.body_overlay');
        </script><?
        if($ResUpdPreAdmStudPref or $ResUpdPreAdmStudRequest)
        {
            new_alert('fa fa-check', 'Success', 'Admission Cancelled Successfully...!', 'Green', 'close','','','','',''); exit(); 
        }
        else {
            new_alert('fa fa-warning', 'WARNING', 'Something Went Wrong Please Try Again...!', 'Red', 'close','','','','',''); exit(); 
        }
    }
    else
    {
        foreach($ArrStudId as $Index => $StuId)
        {
           
            $Status=$AdmStatus[$Index];
			$UniqId=$ArrStudReqUniqId[$Index];
            $PrefId=$ArrStudPrefAutoId[$Index];
            $Mobile=$ArrStuMobNo[$Index];
            $Email=$ArrStuEmailId[$Index];
            $CoName=$CourseMaster[$sel_course];
            $branch_name=$BranchMaster[$sel_branch];
            if($_SESSION['CgId']=='')
            {
                $CgName=$ClgMaster[$sel_college];
            }
            else
            {
                $sel_college=$_SESSION['CgId'];
                $CgName=$_SESSION['CgName'];
            }
     
            if(($TotAdmit+$AdmittedCounter) >= $PrefAdmIntake and $Status=='1')
            {
                ?><script>
                    var complex = <?php echo ($page_href); ?>;
                    getresult('MeritBasedStuListSave.php?spcl_value=ShowTbl&del_id=1&page='+complex,'#MeritStu','#ListView','.body_overlay');
                </script><?
                new_alert('fa fa-warning', 'WARNING', 'Pre Admission Intake Is Full...!', 'Red', 'close','','','','',''); exit(); 
            }
            if($Status!='')
            {
                if($Status=='1')
                {
                
                    $UpdPreAdmStudRequest="update `PreAdmStudRequest` set StudAllotedPref='$PrefId' where StudReqSnNo='$sel_session' and StudReqAdmMode='2' and StudReqAdmModeId='$AdmModeId' and StudReqStuId='$StuId' and StudReqPayStat='1' and StudReqStat='1' and StudAllotedPref='0'";
                    $ResUpdPreAdmStudRequest=fexecute($UpdPreAdmStudRequest);

                    $UpdatePersonal="Update TabStuPersonal set StuWrkFlwMode='2',EntryStat='$WrkFlwPId' where StuId='$StuId' and StuUniqId='$UniqId' and StuStat='1' limit 1";
                    $ResUpdatePersonal=fexecute($UpdatePersonal);

                    $ChkDupliForAcademic=get_val("select StuId from TabStuAcademic where StuId='$StuId' and StuAdmType='1' and StuAcadEmId='$EmId' and StuAcadCgId='$sel_college' and StuStat='1' and StuUniqId='$UniqId' limit 1","StuId");
                    if(empty($ChkDupliForAcademic))
                    {
                        $InsetAcad="INSERT INTO `TabStuAcademic`(`StuUniqId`, `StuId`,`StuAdmType`, `StuAcadFacId`, `StuAcadCoLvl`, `StuAcadCoId`, `StuAcadBrId`, `StuAcadEmId`, `StuAcadCgId`, `StuStat`, `EntryRemark`, `EntryStat`, `EntryBy`, `EntryTime`) VALUES ('$UniqId','$StuId','1','$sel_faculty','$ArrCfLevelId[$sel_course]','$sel_course','$sel_branch','$EmId','$sel_college','1','','E','$login_id','$TimeStamp')";
                        $ResInsetAcad=fexecute($InsetAcad);
                    }

                    $AdmittedCounter++;
                    $Message=
                        "Dear Student,

                        Greetings from ". UNIVERSITY_TITLE .".
                        We have received your payment, you are provisionally admitted in ".$CgName." For ".$CoName."

                        From,
                        Admission Section,
                        ". EMAIL_SENDER .".";
                    $MobileMessage=" We have received your payment, you are provisionally admitted in " .$CgName." For ".$CoName;
                }
                else
                {
                    $Message= "Dear Student, Greetings from ". UNIVERSITY_TITLE .".you are provisionally Rejected  in ".$CgName." For ".$CoName." From, Admission Section,". EMAIL_SENDER .".";

                    $MobileMessage=" you are Rejected  admitted in " .$CgName." For ".$CoName;
                }
                $UpdPreAdmStudPref="update PreAdmStudPref set StuPrefAllotStat='$Status' where StudPrefStat='1' and StuPrefAllotStat='4' and StudPrefAutoId='$PrefId'";
                $ResUpdPreAdmStudPref=fexecute($UpdPreAdmStudPref);
            
                IF(INTIMATE_MERIT_BASED_ADM_STAT=='True')
                {
                    $Subject="Merit Based Admission Allotment";
                    $encodedMessage=urlencode($MobileMessage);
                    TEXT_MSG($Mobile,$encodedMessage);
                    //TEXT_MSG('7219439733',$encodedMessage);
                    EMAIL_MSG($Email,$SenderEmail,$SenderName,$Subject,$Message,$Path,$FileName);
                }
            }
        }
        ?><script>
        var complex = <?php echo ($page_href); ?>;
        getresult('MeritBasedStuListSave.php?spcl_value=ShowTbl&del_id=1&page='+complex,'#MeritStu','#ListView','.body_overlay');
        </script><?
        if($ResUpdPreAdmStudPref or $ResUpdPreAdmStudRequest)
        {
            new_alert('fa fa-check', 'Success', 'Admission Status Updated Successfully...!', 'Green', 'close','','','','',''); exit(); 
        }
        else {
            new_alert('fa fa-warning', 'WARNING', 'Something Went Wrong Please Try Again...!', 'Red', 'close','','','','',''); exit(); 
        }
    }

  
    
}


?>
