<?php
session_start();
$upload = '1';
date_default_timezone_set('Asia/Kolkata');
$TimeStamp=date('Y-m-d h:i:s');
$login_id=$_SESSION['login_id'];
require_once("../shared/shared_files.php");
require_once("../shared/excel_common.php");
/* Using Spreadsheet Reader php*/

$language = "SELECT LangId FROM LanguageMaster";
$LangQry = fexecute($language);
while($LangData = farray_fetch($LangQry)) 
{
    extract($LangData);
    $ArrLanguage[] = $LangId;
}
// Array Admission Mode
$AdmMode = "SELECT CdId from " .TABLE_CODES. " where CdType='ADM_TYPE' ORDER By CdId";
$AdmModeQry = fexecute($AdmMode);
while($AdmModeData = farray_fetch($AdmModeQry)) 
{
    extract($AdmModeData);
    $ArrAdmMode[] = $CdId;
}
$ArrPattern = ['Y','y','S','s','M','m'];
$ArrYesNo = ['Y','y','N','n'];

$CarryForward = get_val("SELECT CdId from " .TABLE_CODES. " where CdType='CO_SEAT_TY' AND CdCode='C_FWD' limit 1","CdId");
$DoNotCarryForward = $CoSeatNo = get_val("SELECT CdId from " .TABLE_CODES. " where CdType='CO_SEAT_TY' AND  CdCode='EXM_W' limit 1","CdId");

$Faculty = "SELECT CfFacId FROM " .TABLE_FACULTY. " WHERE EntryStat='1'";
$FacultyQry = fexecute($Faculty);
while($FacultyData = farray_fetch($FacultyQry)) 
{
    extract($FacultyData);
    $ArrFaculty[] = $CfFacId;
}
$courseLvl = "SELECT LevelId FROM " .TABLE_COURSE_LEVEL. " WHERE EntryStat='E'";
$CLQry = fexecute($courseLvl);
while($CoLdata = farray_fetch($CLQry)) 
{
    extract($CoLdata);
    $ArrLevelId[] = $LevelId;
}

$CoCategory = "SELECT CdId FROM " .TABLE_CODES. " where CdType='CO_CATE'";
$CoCatQry = fexecute($CoCategory);
while($CoCatdata = farray_fetch($CoCatQry))
{
    extract($CoCatdata);
    $ArrCoCate[] = $CdId;
}

if ($_REQUEST['spcl_value']=='BtnSave')
{
    $FileName = $_FILES['MasterUpload']['name'];
    $TempFileName = $_FILES['MasterUpload']['tmp_name'];
    $FileType = $_FILES["MasterUpload"]["type"];

    if ($FileName != '')
    {
        $allowedFileType = ['application/vnd.ms-excel','text/xls','text/xlsx','application/vnd.openxmlformats-officedocument.spreadsheetml.sheet'];
        if(in_array($FileType,$allowedFileType))
        {
            $path = '../MasterUploads';
            if (!file_exists($path)){ mkdir($path, 0777, true); } 
            $targetPath = $path.'/'.$FileName;
            move_uploaded_file($TempFileName, $targetPath);
            $TempDisable = 'True';
            $Reader = new SpreadsheetReader($targetPath);
            $Reader->ChangeSheet(0);
            // to skip first 2 row
            $counter = 1; 
            foreach ($Reader as $column)
            {
                if($counter > 2)
                {
                    // all required fields array
                    $ArrCompulsory = ['0','1','2','3','4','5','6','7','8','9','10','11','12','13','14','15'];
                    foreach($ArrCompulsory as $key => $value) 
                    {
                        if($column[$value] === '') 
                        {
                            $EmptyVal = 1;
                        }
                    }
                    
                    if ($EmptyVal == 1)
                    {
                        $ShowError = 1;
                        $Message = "Please Enter All Column Data";
                        $ArrError[] = array($counter,"-","-",$Message);
                        $DisplayMessage ='True';
                        $EmptyVal = '';
                        $Message = '';
                        $ShowError = '';
                        ?><script type="text/javascript">$('#MasterUpload').val('');</script><?
                    }
                    else
                    {
                        if(sizeof($column)!='21')
                        {
                            $ShowError = 1;
                            $Message .= "Invalid Column Count, ";
                        }

                        // Faculty id
                        $Faculty = $column[0];
                        if (!in_array($Faculty, $ArrFaculty))
                        {
                            $ShowError = 1;
                            $Message = "Invalid Faculty, ";
                        }
                        else
                        {
                            $CfFcId = $Faculty;
                            // Get Faculty Code
                            $CoFcCode=get_val("SELECT FcCode from Faculty where CfFacId='$CfFcId'","FcCode");
                        }

                        $CourseLevel = $column[1];
                        
                        if (!in_array($CourseLevel, $ArrLevelId))
                        {
                            $ShowError = 1;
                            $Message = "Invalid Course Level, ";
                        }
                        else
                        {
                            $CfLevelId = $CourseLevel;
                        }

                        // course code
                        $CoCode = $column[2];

                        // Dup check
                        $DupChkCoCode=get_val("SELECT CoCode from ". TABLE_COURSES ." where CoCode='$CoCode' and EntryStat='1' limit 1","CoCode");
                        if ($DupChkCoCode)
                        {
                            $ShowError = 1;
                            $Message .= "Duplicate Course Code, ";
                        }

                        // course name
                        $CoName = $column[3];

                        // Course short name
                        $CfCoShName = $column[4];

                        // pattern code
                        $CoursePattern = $column[5];
                        if (!in_array($CoursePattern, $ArrPattern))
                        {
                            $ShowError = 1;
                            $Message .= "Invalid Pattern Value, ";
                        }
                        else
                        {
                            if ($CoursePattern == 'Y' || $CoursePattern == 'y') {
                                $CoPattern = 'Y';
                            }elseif($CoursePattern == 'S' || $CoursePattern == 's'){
                                $CoPattern = 'S';
                            }elseif($CoursePattern == 'M' || $CoursePattern == 'm'){
                                $CoPattern = 'M';
                            }
                        }

                        // No. of Years
                        $CoYears = $column[6];
                        // Max Years
                        $CoMaxYr = $column[7];
                        // Max Sessions
                        $CoMaxSn = $column[8];


                        // carry forward marks
                        $CarryFwOrNot = $column[9];
                        if (!in_array($CarryFwOrNot, $ArrYesNo)) {
                            $ShowError = 1;
                            $Message .= "Invalid Carry Forward Marks, ";
                        }
                        else
                        {
                            if ($CarryFwOrNot == 'Y' || $CarryFwOrNot == 'y')
                            {
                                $CfCaryFrwrd = '1';
                            }
                            else
                            {
                                $CfCaryFrwrd = '0';
                            }
                        }
                        // course (Regular/distance)
                        $CoRegDist = $column[10];
                        if (!in_array($CoRegDist, $ArrCoType))
                        {
                            $GetCoRegDist = get_val("SELECT CdId from codes where CdType='CO_TYPE' AND CdDesc LIKE '$CoRegDist' limit 1","CdId");
                            if (empty($GetCoRegDist))
                            {
                                $ShowError = 1;
                                $Message .= "Invalid Course Type, ";
                            }
                            else
                            {
                                $ArrCoType[]=$GetCoRegDist;
                            }
                            
                        }
                        $IndexCoRegDist=array_search($CoRegDist,$ArrCoType);
                        $CoRegDist=$ArrCoType[$IndexCoRegDist];

                        // course category
                        $CourseCate = $column[11];
                        //reusable array 
                        if (!in_array($CourseCate, $ArrCoCate))
                        {
                            $ShowError = 1;
                            $Message .= "Invalid Course Category, ";
                        }
                        else
                        {
                            $CoCate = $CourseCate;
                        }

                        // seat no carry forward or not
                        $SeatNo = $column[12];
                        if (!in_array($SeatNo, $ArrYesNo))
                        {
                            $ShowError = 1;
                            $Message .= "Invalid Carry Forward Seat No, ";
                        }
                        else
                        {
                            if ($SeatNo == 'Y' || $SeatNo == 'y')
                            {
                                $CoSeatNo = $CarryForward;
                            }
                            else
                            {
                               $CoSeatNo = $DoNotCarryForward;
                            }
                        }


                        if ($column[13] != '')
                        {
                            $CoMarkList = $column[13];
                        }
                        else
                        {
                            $CoMarkList = 'NULL';
                        }

                        // getting admission mode
                        unset($CoAdmMode);
                        if (preg_match('/[\'^£$%&*()}{@#~?.><>|=_+¬-]/', $column[14]))
                        {
                            $ShowError = 1;
                            $Message .= "Only Comma is Allowed In Admission Mode Value, ";
                        }
                        else
                        {
                            $ExpAdmMode = explode(',', $column[14]);
                            // To Remove Empty Ele In array
                            $AdmissionMode = array_filter($ExpAdmMode);
                            $result=array_diff($AdmissionMode,$ArrAdmMode);
                            if(!empty($result))
                            {
                                $ShowError = 1;
                                $Message .= "Invalid Admission Mode, ";
                            }
                            else
                            {
                                foreach ($AdmissionMode as $key => $value)
                                {   
                                    if ($key == 0)
                                    {
                                        $CoAdmMode .= '|'.$value.'|'; 
                                    }
                                    else
                                    {
                                        $CoAdmMode .= $value.'|'; 
                                    }
                                }
                            }
                        }
                                              
                        // language id
                        unset($CoMediums);
                        if (preg_match('/[\'^£$%&*()}{@#~?.><>|=_+¬-]/', $column[15]))
                        {
                            $ShowError = 1;
                            $Message .= "Only Comma is Allowed In Course Medium Value, ";
                        }
                        else
                        {
                            $ExpLanguage = explode(',', $column[15]);
                            // To Remove Empty Ele In array
                            $Mediums = array_filter($ExpLanguage);
                            $result=array_diff($Mediums,$ArrLanguage);
                            if(!empty($result))
                            {
                                $ShowError = 1;
                                $Message .= "Invalid Course Medium, ";
                            }
                            else
                            {
                                foreach ($Mediums as $key => $value)
                                {   
                                    if (in_array($value, $ArrLanguage))
                                    {
                                        if ($key == 0)
                                        {
                                            $CoMediums .= '|'.$value.'|'; 
                                        }
                                        else
                                        {
                                            $CoMediums .= $value.'|'; 
                                        }
                                    }
                                }
                            }
                        }
                            
                        // getting exam dept ID
                        $exm_dept = $column[16];
                        if (!in_array($exm_dept, $ArrYesNo) && $exm_dept != '')
                        {
                            $ShowError = 1;
                            $Message .= "Invalid Exam Department, ";
                        }
                        else
                        {
                            if ($exm_dept == 'Y' || $exm_dept == 'y')
                            {
                                $IsExamDept = '1';
                            }
                            else
                            {
                                $IsExamDept = '0';
                            }
                        }
                        
                  
                         // getting Academic dept ID
                        $acad_dept = $column[17];
                        if (!in_array($acad_dept, $ArrYesNo) && $acad_dept != '')
                        {
                            $ShowError = 1;
                            $Message .= "Invalid Academic Department, ";
                        }
                        else
                        {
                            if ($acad_dept == 'Y' || $acad_dept == 'y')
                            {
                                $IsAcadDept = '1';
                            }
                            else
                            {
                                $IsAcadDept = '0';
                            }
                        }

                        // getting Eligibility dept ID
                        $eli_dept = $column[18];
                        if (!in_array($eli_dept, $ArrYesNo) && $eli_dept != '')
                        {
                            $ShowError = 1;
                            $Message .= "Invalid Eligibility Department, ";
                        }
                        else
                        {
                            if ($eli_dept == 'Y' || $eli_dept == 'y')
                            {
                                $IsElgDept = '1';
                            }
                            else
                            {
                                $IsElgDept = '0';
                            }
                        }

                        // Scale Down % If Applicable
                        $ScaleDown = $column[19];
                        if ($ScaleDown > 100) {
                            $ShowError = 1;
                            $Message .= "Invalid Scaling Down % -> Scaling Down % Should Be Less Than 100, ";
                        }
                        else
                        {
                            $IsScaleDown = $ScaleDown;
                        }

                        //Calculate EC
                        $CalEc = $column[20];
                        if (!in_array($CalEc, $ArrYesNo) && $CalEc != '')
                        {
                            $ShowError = 1;
                            $Message .= "Invalid Custom Earned Credit, ";
                        }
                        else
                        {
                            if ($CalEc == 'Y' || $CalEc == 'y')
                            {
                                $CoCalEC = '1';
                            }
                            else
                            {
                                $CoCalEC = '0';
                            }
                        }
                    
                        if($ShowError != '' && $TempDisable=='False')
                        {
                            // Array to export in excel
                            $ArrCfFcId[] = $column[0]; // Faculty
                            $ArrCfLevelId[] = $column[1]; // Level
                            $ArrCoCode[] = $CoCode; // Course code
                            $ArrCoName[] = $CoName; // Course name
                            $ArrCfCoShName[] = $CfCoShName; // Short Name
                            $ArrCoPattern[] = $column[5]; // Pattern
                            $ArrCoYears[] = $CoYears; // Course years
                            $ArrCoMaxYr [] = $CoMaxYr; // Max Years
                            $ArrCoMaxSn[] = $CoMaxSn; // Max session
                            $ArrCfCaryFrwrd[] = $column[9]; // Carry forward marks 
                            $ArrCoRegDist[] = $column[10]; // Course Regular/distance
                            $ArrCoCate[] = $column[11]; // Category
                            $ArrCoSeatNo[] = $column[12]; // seat no generation
                            $ArrCoMarkList[] = $column[13]; // Valaution by
                            $ArrCoAdmMode[] = $column[14]; // Admission mode
                            $ArrCoMediums[] = $column[15]; // mediums
                            $ArrIsExamDept[] = $column[16]; // Exam dept
                            $ArrIsAcadDept[] = $column[17]; // acad dept
                            $ArrIsElgDept[] = $column[18]; // eligibility dept
                            $ArrIsScaleDown[] = $IsScaleDown; // Exam dept
                            $ArrCoCalEC[] = $column[20];
                        }

                        if($ShowError!='')
                        {
                            $DisplayMessage = 'True';  
                            $ArrError[] = array($counter,$CoCode,$CoName,$Message); 
                            $Message = '';
                            $ShowError = '';
                            ?><script type="text/javascript">$('#MasterUpload').val('');</script><?
                        }
                        else
                        {                               
                            $Course = "INSERT into ". TABLE_COURSES ." (`CoFcCode`,`CfLevelId`,`CoCode`,`CoName`,`CfCoShName`,`CoPattern`,`CoYears`,`CoMaxYr`,`CoMaxSn`,`CfCaryFrwrd`,`CoRegDist`,`CoCate`,`CoSeatNo`,`CoMarkList`,`CoAdmMode`,`CoCapRounds`,`CoCapPref`,`CoMinPrefCnt`,`CoMaxPrefCnt`,`CoThPrefCnt`,`CoMediums`,`IsExamDept`,`IsAcadDept`,`IsElgDept`,`CoStat`,`CoRgPrfx`,`CoExams`,`CoSpSub`,`CoLedger`,`CoRule`,`CoPassPc`,`CoProgCGPA`,`CoCBCS`,`CoPassCr`,`is_branch`,`CfFcId`,`CfCoMarathi`,`EntryBy`,`EntryStat`,`EntryTime`,`IsScaleDown`,`CoCalEC`) VALUES ('$CoFcCode','$CfLevelId','$CoCode','$CoName','$CfCoShName','$CoPattern','$CoYears','$CoMaxYr','$CoMaxSn','$CfCaryFrwrd','$CoRegDist','$CoCate','$CoSeatNo',$CoMarkList,'$CoAdmMode','$CoCapRounds','$CoCapPref','$CoMinPrefCnt','$CoMaxPrefCnt','$CoThPrefCnt','$CoMediums','$IsExamDept','$IsAcadDept','$IsElgDept','1',NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,'Y','$CfFcId',NULL,'$login_id','1','$TimeStamp','$IsScaleDown','$CoCalEC')";
                                $Query = fexecute($Course);
                                if ($Query)
                                {
                                    $Message = "<span style='color:green;'>Record Inserted Successfully</span>";
                                    $ArrError[] = array($counter,$CoCode,$CoName,$Message); 
                                    $DisplayMessage = 'True';
                                    $Message = '';
                                    $ShowError = '';
                                    ?><script type="text/javascript">$('#MasterUpload').val('');</script><?
                                }
                        }

                    } // else
                }// counter condition end ( Row > 2)
                $counter = $counter + 1; 
            } //for each end
                

            /***********Displaying Invalid values in table************/
            if (isset($DisplayMessage) && $DisplayMessage != '')
            {
                ?>
                <table class="table table-bordered" id="table">
                    <thead>
                    <tr>
                        <th style="text-align: center;">Record Id</th>
                        <th>Course Code</th>
                        <th>Course Name</th>
                        <th>Record Status</th>
                    </tr>
                    </thead>
                    <?
                        foreach ($ArrError as $key => $value)
                        { ?>
                            <tr>
                                <?
                                foreach ($value as $Newkey => $Newvalue)
                                    {
                                        if ($Newkey == 3) {$ChangeStyle = "style='color:red;'";}
                                        elseif ($Newkey == 0) {$ChangeStyle = "style='text-align:center;'";}
                                        else{$ChangeStyle='';}

                                        ?><td <?=$ChangeStyle;?>><?echo $Newvalue;?></td><?
                                    } ?>
                            </tr>
                        <?  }  ?>
                </table>
                <script type="text/javascript">$('#DivResponse').val('');</script>
                <?
            }
            /***********Displaying Invalid values in table************/

            /* error msg excel download */
                if($DisplayMessage == 'False' && $TempDisable=='False')
                {
                   echo '<h5 style="color:blue;margin-top:10px;">Please Correct the values in document and upload...!</h5>';?>

                    <script type="text/javascript">
                        $(document).ready(function(){
                            document.frm1.submit();
                        });
                    </script>
                    <form method="post" action="CourseUploadTemplate.php" name="frm1" 
                    id="frm1">
                        <input type="hidden" name="ErrorStatus" value="1">
                        <input type="hidden" name="ArrCfFcId" value="<?php echo implode(',', $ArrCfFcId); ?>">

                        <input type="hidden" name="ArrCfLevelId" 
                        value="<?php echo implode(',', $ArrCfLevelId); ?>">

                        <input type="hidden" name="ArrCoCode" 
                        value="<?php echo implode(',', $ArrCoCode); ?>">

                        <input type="hidden" name="ArrCoName" 
                        value="<?php echo implode(',', $ArrCoName); ?>">

                        <input type="hidden" name="ArrCfCoShName" 
                        value="<?php echo implode(',', $ArrCfCoShName); ?>">

                        <input type="hidden" name="ArrCoPattern" 
                        value="<?php echo implode(',', $ArrCoPattern); ?>"> 
                        <input type="hidden" name="ArrCoYears" 
                        value="<?php echo implode(',', $ArrCoYears); ?>"> 
                        <input type="hidden" name="ArrCoMaxYr" 
                        value="<?php echo implode(',', $ArrCoMaxYr); ?>"> 
                        <input type="hidden" name="ArrCoMaxSn" 
                        value="<?php echo implode(',', $ArrCoMaxSn); ?>">

                        <input type="hidden" name="ArrCfCaryFrwrd" 
                        value="<?php echo implode(',', $ArrCfCaryFrwrd); ?>">

                        <input type="hidden" name="ArrCoRegDist" 
                        value="<?php echo implode(',', $ArrCoRegDist); ?>">

                        <input type="hidden" name="ArrCoCate" 
                        value="<?php echo implode(',', $ArrCoCate); ?>">

                        <input type="hidden" name="ArrCoSeatNo" 
                        value="<?php echo implode(',', $ArrCoSeatNo); ?>">

                        <input type="hidden" name="ArrCoMarkList" 
                        value="<?php echo implode(',', $ArrCoMarkList); ?>">

                        <?php 
                        $LastKey = key(array_slice($ArrCoAdmMode, -1, 1, true));
                        $Pipe = '|';

                        foreach ($ArrCoAdmMode as $key => $value)
                        {
                            if ($key == $LastKey) {
                                $ArrAdmissionMode .= $value;
                            }
                            else{
                                $ArrAdmissionMode .= $value.$Pipe;
                            }
                            
                        }
                         ?>
                        <input type="hidden" name="ArrCoAdmMode" 
                        value="<?php echo $ArrAdmissionMode; ?>">

                        <?php 
                        
                        $LastKey = key(array_slice($ArrCoMediums, -1, 1, true));
                        $Pipe = '|';

                        foreach ($ArrCoMediums as $key => $value)
                        {
                            if ($key == $LastKey) {
                                $ArrCourseMedium .= $value;
                            }
                            else{
                                $ArrCourseMedium .= $value.$Pipe;
                            }
                            
                        }
                        ?>
                        <input type="hidden" name="ArrCoMediums" 
                        value="<?php echo $ArrCourseMedium; ?>">


                        <input type="hidden" name="ArrIsExamDept" 
                        value="<?php echo implode(',', $ArrIsExamDept); ?>">
                        
                        <input type="hidden" name="ArrIsAcadDept" 
                        value="<?php echo implode(',', $ArrIsAcadDept); ?>">
                        <input type="hidden" name="ArrIsElgDept" 
                        value="<?php echo implode(',', $ArrIsElgDept); ?>">
                        <input type="hidden" name="ArrIsScaleDown" 
                        value="<?php echo implode(',', $ArrIsScaleDown); ?>">
                        <input type="hidden" name="ArrCoCalEC" 
                        value="<?php echo implode(',', $ArrCoCalEC); ?>">
                       
                    </form>
                <?php }
            /* error msg excel download */
        }
        else
        { 
            $message = "Invalid File Type, Please Upload Excel File...!";
            new_alert('fa fa-warning', 'Warning', $message, 'Red', 'close','','','','');
            ?><script type="text/javascript">$('#MasterUpload').val('');</script><?
             exit();
        }
    }
    else{
        new_alert('fa fa-warning', 'Warning', "Please Select File to Upload...!", 'Red', 'close','','','','');
        ?><script type="text/javascript">$('#MasterUpload').val('');</script><?
        exit();
    }
}
?>