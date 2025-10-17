<?php
session_start();
$upload = '1';
date_default_timezone_set('Asia/Kolkata');
$TimeStamp=date('Y-m-d h:i:s');
$login_id=$_SESSION['login_id'];
require_once("../shared/shared_files.php");
require_once("../shared/excel_common.php");

$ArrYesNo = ['Y','y','N','n'];

$SqlCourse = "SELECT CfCoId FROM " .TABLE_COURSES. " WHERE EntryStat='1'";
$QryCourse = fexecute($SqlCourse);
while($CourseDataata = farray_fetch($QryCourse)) {
    extract($CourseDataata);
    $ArrCoId[] = $CfCoId;
}
$Faculty = "SELECT CfFacId FROM " .TABLE_FACULTY. " WHERE EntryStat='1'";
$FacultyQry = fexecute($Faculty);
while($FacultyData = farray_fetch($FacultyQry)) 
{
    extract($FacultyData);
    $ArrFaculty[] = $CfFacId;
}
$language = "SELECT LangId FROM LanguageMaster";
$LangQry = fexecute($language);
while($LangData = farray_fetch($LangQry)) 
{
    extract($LangData);
    $ArrLanguage[] = $LangId;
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
            
            $Reader = new SpreadsheetReader($targetPath);
            $Reader->ChangeSheet(0);
            // to skip first 2 row
            $counter = 1; 
            foreach ($Reader as $column)
            {
                if( $counter > 2 )
                {
                    $ArrCompulsory = ['0','1','2','3','4','5','6','7','10'];

                    foreach ($ArrCompulsory as $key => $value)
                    {
                        if ($column[$value] === '') { $EmptyVal = '1'; }
                    }
                    // all required fields array
                   
                    if ($EmptyVal == 1)
                    {
                        $ShowError = 1;
                        $Message = "Please Enter All Column Data";
                        $ArrError[] = array($counter,"-","-",$Message);
                        $DisplayMessage = 'True';
                        $EmptyVal = '';
                        $Message = '';
                        $ShowError= '';
                        ?><script type="text/javascript">$('#MasterUpload').val('');</script><?
                    }
                    else
                    {
                        if(sizeof($column)!='22')
                        {
                            $ShowError = 1;
                            $Message .= "Invalid Column Count, ";
                            $ArrError[] = array($counter,"-","-",$Message);
                            $DisplayMessage = 'True';
                            $Message = '';
                            $ShowError= '';
                            ?><script type="text/javascript">$('#MasterUpload').val('');</script><?
                        }
                        else
                        {
                            // Subject Code
                            // Parent Subject Code --> $EsPSubCode (Same value Of EsCode)
                            $EsCode = $column[4];
                            $ChkDupSubCode =get_val("SELECT EsId from " .TABLE_EXAMSUB. " where EsCode='$EsCode' and EntryStat='1' limit 1","EsId");
                            if($ChkDupSubCode!='')
                            {
                                $ShowError = 1;
                                $Message .= "Subject Code Should Be Unique, ";
                                $ArrError[] = array($counter,"-","-",$Message);
                                $DisplayMessage = 'True';
                                $Message = '';
                                $ShowError= '';
                                ?><script type="text/javascript">$('#MasterUpload').val('');</script><?
                            }
                            else
                            {
                                if (!in_array($column[0], $ArrFaculty))
                                {
                                    $ShowError = 1;
                                    $Message .= "Invalid Faculty, ";
                                }
                                else
                                {
                                    $Faculty = $column[0];
                                }

                                if (!in_array($column[1], $ArrCoId))
                                {
                                    $ShowError = 1;
                                    $Message .= "Invalid Course, ";
                                }
                                else
                                {
                                    $Course = $column[1];
                                }

                                if($Faculty !='' && $Course != '')
                                {
                                    //reusable array Branch
                                    $BranchId = $column[2];
                                    if (!in_array($BranchId, $ArrBranchId))
                                    {
                                        $GetBranchId=get_val("SELECT CfBrId from " .TABLE_BRANCH. " where CfCoId='$Course' AND CfBrId='$BranchId' AND IsActive='1' limit 1","CfBrId");
                                        if (empty($GetBranchId))
                                        {
                                            $ShowError = 1;
                                            $Message .= "Invalid Branch Id, ";
                                        }
                                        else
                                        {
                                            $ArrBranchId[]=$GetBranchId;
                                            $GetCoCode=get_val("SELECT course_code from " .TABLE_BRANCH. " where CfCoId='$Course' AND CfBrId='$GetBranchId' AND IsActive='1' limit 1","course_code");
                                        }
                                        
                                    }
                                    $IndexBranchId=array_search($BranchId,$ArrBranchId);
                                    $EsStrId=$ArrBranchId[$IndexBranchId];

                                    if ($EsStrId!='')
                                    {
                                        //reusable array Exam
                                        $ExamId = $column[3];
                                        if (!in_array($ExamId, $ArrExamId))
                                        {
                                            $GetExamId=get_val("SELECT EmId from " .TABLE_EXAMS. " where EmCoCode='$GetCoCode' AND CfBrId='$EsStrId' AND EmId='$ExamId' AND EntryStat='1' limit 1","EmId");
                                            if (empty($GetExamId))
                                            {
                                                $ShowError = 1;
                                                $Message .= "Invalid Exam Id, ";
                                            }
                                            else
                                            {
                                                $ArrExamId[]=$GetExamId;
                                            }
                                            
                                        }
                                        $IndexExamId=array_search($ExamId,$ArrExamId);
                                        $EsEmId=$ArrExamId[$IndexExamId];

                                        // Get Exam Serial
                                        $EmSrNo=get_val("SELECT EmSrNo from " .TABLE_EXAMS. " where EmId='$EsEmId' limit 1","EmSrNo");
                                    }
                                }
                                
                                // Subject Name
                                $EsName = $column[5];
                                // Passing Marks
                                $EsPassMarks = $column[6];
                                // Total Marks
                                $EsMaxMarks = $column[7];
                                // Distinction Marks
                                $EsDistMarks = $column[8];
                                // Credits
                                $EsCredit = $column[9];
                                // Print Sequence
                                $EsPrint = $column[10];
                                $ChkDupPrntSq=get_val("SELECT EsId from " .TABLE_EXAMSUB. " where EsPrint='$EsPrint' and EsEmId='$EsEmId' AND EntryStat='1' limit 1","EsId");
                                if($ChkDupPrntSq!='')
                                {
                                    $ShowError = 1;
                                    $Message .= "Print Sequence Should Be Unique,";
                                }

                                // language id
                                unset($EsMediums);
                                if (preg_match('/[\'^£$%&*()}{@#~?.><>|=_+¬-]/', $column[11]))
                                {
                                    $ShowError = 1;
                                    $Message .= "Only Comma is Allowed In Subject Medium, ";
                                }
                                else
                                {
                                    $ExpLanguage = explode(',', $column[11]);
                                    // To Remove Empty Ele In array
                                    $Mediums = array_filter($ExpLanguage);
                                    $result=array_diff($Mediums,$ArrLanguage);
                                    if(!empty($result))
                                    {
                                        $ShowError = 1;
                                        $Message .= "Invalid Subject Medium, ";
                                    }
                                    else
                                    {
                                        foreach ($Mediums as $key => $value)
                                        {   
                                            if (in_array($value, $ArrLanguage))
                                            {
                                                if ($key == 0)
                                                {
                                                    $EsMediums = '|'.$value.'|'; 
                                                }
                                                else
                                                {
                                                    $EsMediums .= $value.'|'; 
                                                }
                                            }
                                        }
                                    }
                                }

                                // Option Codes
                                $EsOpCode = $column[12];
                                // if(OP_SUB_CODE=="MULTI" and sizeof($EsOpCode)!=0)
                                // {
                                //     $EsOpCode="|".implode("|",array_filter($EsOpCode))."|";
                                //     if($EsOpCode=='||'){$EsOpCode='';}
                                // }

                                // College Level Subjec
                                $CfExmLvl = $column[13];
                                if (!empty($CfExmLvl))
                                {
                                    if (!in_array($CfExmLvl, $ArrYesNo))
                                    {
                                        $ShowError = 1;
                                        $Message .= "Invalid College Level Subject, ";
                                    }
                                    else
                                    {
                                        // $CfExmLvl = strtoupper($CfExmLvl);
                                        if ($CfExmLvl == 'Y' || $CfExmLvl == 'y')
                                        {
                                            $CfExmLvl = 'C';
                                        }
                                        else
                                        {
                                            $CfExmLvl = 'U';
                                        }
                                    }
                                }
                                else{
                                    $CfExmLvl = 'U';
                                }
                                
                                //  Not Count In Grand Total
                                $CfDontCount = $column[14];
                                if (!empty($CfDontCount))
                                {
                                    if (!in_array($CfDontCount, $ArrYesNo))
                                    {
                                        $ShowError = 1;
                                        $Message .= "Invalid Not Count In Grand Total, ";
                                    }
                                    else
                                    {
                                        $CfDontCount = strtoupper($CfDontCount);
                                    }
                                }
                                else{
                                    $CfDontCount = 'N';
                                }

                                // Non Core Subject
                                $CfCoreSub = $column[15];
                                if (!empty($CfCoreSub))
                                {
                                    if (!in_array($CfCoreSub, $ArrYesNo))
                                    {
                                        $ShowError = 1;
                                        $Message .= "Invalid Non Core Subject, ";
                                    }
                                    else
                                    {
                                        $CfCoreSub = strtoupper($CfCoreSub);
                                    }
                                }
                                else{
                                    $CfCoreSub = 'N';
                                }
                                //  Is LMS?
                                $CfIsLms = $column[16];
                                if (!empty($CfIsLms))
                                {
                                    if (!in_array($CfIsLms, $ArrYesNo))
                                    {
                                        $ShowError = 1;
                                        $Message .= "Invalid Is LMS?, ";
                                    }
                                    else
                                    {
                                        // $CfIsLms = strtoupper($CfIsLms);
                                         if ($CfIsLms == 'Y' || $CfIsLms == 'y')
                                        {
                                            $CfIsLms = 1;
                                        }
                                        else
                                        {
                                            $CfIsLms = 0;
                                        }
                                    }
                                }
                                else
                                {
                                    $CfIsLms = 0;
                                }
                                // Must Pass?
                                $EsMustPass = $column[17];
                                if (!empty($EsMustPass))
                                {
                                    if (!in_array($EsMustPass, $ArrYesNo))
                                    {
                                        $ShowError = 1;
                                        $Message .= "Invalid Must Pass?, ";
                                    }
                                    else
                                    {
                                        $EsMustPass = strtoupper($EsMustPass);
                                    }
                                }
                                // End Of Hierarchy
                                $CfEndOfSub = $column[18];
                                if (!empty($CfEndOfSub))
                                {
                                    if (!in_array($CfEndOfSub, $ArrYesNo))
                                    {
                                        $ShowError = 1;
                                        $Message .= "Invalid End Of Hierarchy, ";
                                    }
                                    else
                                    {
                                        $CfEndOfSub = strtoupper($CfEndOfSub);
                                    }
                                }
                                else{
                                    $CfEndOfSub = 'N';
                                }

                                // Is Exam?
                                $CfIsExam = $column[19];
                                if (!empty($CfIsExam))
                                {
                                    if (!in_array($CfIsExam, $ArrYesNo))
                                    {
                                        $ShowError = 1;
                                        $Message .= "Invalid Is Exam?, ";
                                    }
                                    else
                                    {
                                        // $CfIsExam = strtoupper($CfIsExam);
                                        if ($CfIsExam == 'Y' || $CfIsExam == 'y')
                                        {
                                            $CfIsExam = 1;
                                        }
                                        else
                                        {
                                            $CfIsExam = 0;
                                        }
                                    }
                                }
                                else{
                                    $CfIsExam = 0;
                                }
                                // Is Revaluation?
                                $CfIsReval = $column[20];
                                if (!empty($CfIsReval))
                                {
                                    if (!in_array($CfIsReval, $ArrYesNo))
                                    {
                                        $ShowError = 1;
                                        $Message .= "Invalid Is Revaluation?, ";
                                    }
                                    else
                                    {
                                        // $CfIsReval = strtoupper($CfIsReval);
                                        if ($CfIsReval == 'Y' || $CfIsReval == 'y')
                                        {
                                            $CfIsReval = 1;
                                        }
                                        else
                                        {
                                            $CfIsReval = 0;
                                        }
                                    }
                                }
                                else{
                                    $CfIsReval = 0;
                                }

                                // Is Answersheet?
                                $CfIsAns = $column[21];
                                if (!empty($CfIsAns))
                                {
                                    if (!in_array($CfIsAns, $ArrYesNo))
                                    {
                                        $ShowError = 1;
                                        $Message .= "Invalid Is Answersheet?, ";
                                    }
                                    else
                                    {
                                        // $CfIsAns = strtoupper($CfIsAns);
                                        if ($CfIsAns == 'Y' || $CfIsAns == 'y')
                                        {
                                            $CfIsAns = 1;
                                        }
                                        else
                                        {
                                            $CfIsAns = 0;
                                        }
                                    }
                                }
                                else{
                                    $CfIsReval = 0;
                                }

                                //  Fix Value
                                // Level First
                                $EsType='S'; $EsThPr='S';

                                // ********** INSERT *********
                                if($ShowError!='')
                                {
                                    $DisplayMessage = 'True';
                                    $ArrError[] = array($counter,$EsCode,$EsName,$Message);
                                    $Message = '';
                                    $ShowError = '';
                                    ?><script type="text/javascript">$('#MasterUpload').val('');</script><?                           
                                }
                                else
                                {                               
                                    $subject = "INSERT INTO `".TABLE_EXAMSUB."` (`EsId`, `EsEmId`, `EsStrId`, `EsType`, `EsCode`, `EsName`, `EsMediums`, `EsSeq`, `EsPSubCode`, `EsPSubId`, `EsMarkGrd`, `EsMaxMarks`, `EsPassMarks`, `EsThPr`, `EsSeSr`, `EsMustPass`, `CfExmLvl`, `CfDontCount`, `CfNoChld`, `CfEndOfSub`, `EsParent`, `CfCoreSub`, `EsOpCode`, `CfIsExam`, `EsCredit`, `CfIsReval`, `EsPrint`, `CfIsLms`,`EntryBy`,`EntryTime`,`EntryStat`,`CfIsAns`,`EsOmrCode`,`EsDistMarks`)VALUES('', '$EsEmId', '$EsStrId', '$EsType', '$EsCode', '$EsName', '$EsMediums','', '$EsCode', '$EsPSubId', 'M', '$EsMaxMarks', '$EsPassMarks', '$EsThPr', '$EmSrNo', '$EsMustPass', '$CfExmLvl', '$CfDontCount', '$CfNoChld', '$CfEndOfSub', '','$CfCoreSub', '$EsOpCode', '$CfIsExam', '$EsCredit', '$CfIsReval','$EsPrint','$CfIsLms','$login_id','$CurrentTime','1','$CfIsAns','$EsOmrCode','$EsDistMarks')"; 
                                    $Query = fexecute($subject);
                                    if ($Query)
                                    {
                                        $GetEsId=get_val("SELECT EsId from ".TABLE_EXAMSUB." where EsCode='$EsCode' and EsEmId='$EsEmId' and EsType='S' and EntryStat='1' limit 1","EsId");

                                        // EsPSubId Stores New Created Sub Auto Id
                                        $UpdateEsPSubId="UPDATE ".TABLE_EXAMSUB." set EsPSubId='$GetEsId' where EsId='$GetEsId' limit 1"; 
                                        $ResultEsPSubId=fexecute($UpdateEsPSubId);

                                        if ($ResultEsPSubId)
                                        {
                                            $Message = "<span style='color:green;'>Record Inserted Successfully</span>";
                                            $ArrError[] = array($counter,$EsCode,$EsName,$Message); 
                                            $DisplayMessage = 'True';
                                            $Message = '';
                                            $ShowError = '';
                                            ?><script type="text/javascript"> $('#MasterUpload').val('');</script><?
                                        }
                                    }
                                }
                                // ********** INSERT *********
                            } // If Sub Code is not Dup

                        } // If Column Count Not Match

                    } // If Require Fields Not Empty else
                
                }// counter condition end ( Row > 2)
                $counter = $counter + 1; 
            } //for each end
                

            /***********Displaying Invalid values in table************/
            if (isset($DisplayMessage) && $DisplayMessage != '')
            {?>
                <table class="table table-bordered" id="table">
                    <thead>
                    <tr>
                        <th style="text-align: center;">Record Id</th>
                        <th>Subject Code</th>
                        <th>Subject Name</th>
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
                    <?  }   ?>
                    
                </table>
                <script type="text/javascript">$('#DivResponse').val('');</script>
                <?
            }
            /***********Displaying Invalid values in table************/         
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