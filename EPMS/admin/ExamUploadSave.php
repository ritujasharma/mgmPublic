<?
session_start();
$upload = '1';
date_default_timezone_set('Asia/Kolkata');
$TimeStamp=date('Y-m-d h:i:s');
$login_id=$_SESSION['login_id'];
require_once("../shared/shared_files.php");
require_once("../shared/excel_common.php");
/* Using Spreadsheet Reader php*/
$ArrYesNo = ['Y','y','N','n'];

$SqlCourse = "SELECT CfCoId FROM " .TABLE_COURSES. " WHERE EntryStat='1'";
$QryCourse = fexecute($SqlCourse);
while($CourseDataata = farray_fetch($QryCourse)) {
    extract($CourseDataata);
    $ArrCoId[] = $CfCoId;
}

$SqlEvalCrit = "SELECT EvalCritId FROM EvalCritMaster WHERE EvalCritStat='1'";
$EvalCritQry = fexecute($SqlEvalCrit);
while($EvalCritData = farray_fetch($EvalCritQry)) {
    extract($EvalCritData);
    $ArrEvalCrit[] = $EvalCritId;
}

// Class Improvement
$SqlClsImprov = "SELECT CdId from " .TABLE_CODES. " where CdType='CL_IMP'";
$QryClsImprov = fexecute($SqlClsImprov);
while($ClsImprovData = farray_fetch($QryClsImprov)) {
    extract($ClsImprovData);
    $ArrCfIsImprov[] = $CdId;
}
//Totalling Level
$SqlTotlevel = "SELECT CdId from " .TABLE_CODES. " where CdType='EmTotLvl'";
$QryTotlevel = fexecute($SqlTotlevel);
while($TotlevelData = farray_fetch($QryTotlevel)) {
    extract($TotlevelData);
    $ArrCfTotLvl[] = $CdId;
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
            $TempDisable = 'False';
            $Reader = new SpreadsheetReader($targetPath);
            $Reader->ChangeSheet(0);
            // to skip first 2 row
            $counter = 1; 
            foreach ($Reader as $column)
            {
                if( $counter > 2 )
                { 
                    $ArrCompulsory = ['0','1','2','3','4','5','6','7','10','11','12','14','17','18','19'];

                    foreach ($ArrCompulsory as $key => $value)
                    {
                        if ($column[$value] === '')
                        {
                            $EmptyVal = '1';
                        }
                    }

                    // all required fields array
                    if ($EmptyVal == 1)
                    {
                        $ShowError = 1;
                        $Message = "Please Enter All Column Data";
                        $ArrError[] = array($counter,"-","-",$Message);
                        $DisplayMessage ='True';
                        $EmptyVal = '';
                        $Message = '';
                        $ShowError= '';
                        ?><script type="text/javascript">$('#MasterUpload').val('');</script><?
                    }
                    else
                    {
                        if(sizeof($column)!='29')
                        {
                            $ShowError = 1;
                            $Message .= "Invalid Column Count, ";
                        }

                        $CourseId = $column[1];
                        if (!in_array($CourseId, $ArrCoId))
                        {
                            $ShowError = 1;
                            $Message .= "Invalid Course, ";
                        }
                        else
                        {
                            // Course Auto Id
                            $CfCoId = $CourseId;
                            // Get Faculty Auto Id
                            $GetFacId = get_val("SELECT CfFcId from Courses where CfCoId='$CfCoId' limit 1","CfFcId");

                            // If Entered Faculty Is equal to Get Fac
                            $Faculty = $column[0];
                            if ($GetFacId == $Faculty && $GetFacId != '')
                            {
                                $EmCoCode = get_val("SELECT CoCode from Courses where CfCoId='$CfCoId' limit 1","CoCode");
                            }
                            else
                            {
                                $ShowError = 1;
                                $Message .= "Invalid Faculty, ";
                            }

                            //reusable array Branch
                            $BranchId = $column[2];
                            if (!in_array($BranchId, $ArrBranchId))
                            {
                                $GetBranchId=get_val("SELECT CfBrId from " .TABLE_BRANCH. " where CfCoId='$CfCoId' AND CfBrId='$BranchId' AND IsActive='1' limit 1","CfBrId");
                                if (empty($GetBranchId))
                                {
                                    $ShowError = 1;
                                    $Message .= "Invalid Branch Id, ";
                                }
                                else
                                {
                                    $ArrBranchId[]=$GetBranchId;
                                }
                                
                            }
                            $IndexBranchId=array_search($BranchId,$ArrBranchId);
                            $CfBrId=$ArrBranchId[$IndexBranchId];
                        }

                        // examinination Sr.No
                        $EmSrNo = $column[3];
                        $ChkDupEmSrNo=get_val("SELECT EmId from  ".TABLE_EXAMS."  where EmSrNo='$EmSrNo' and CfCoId='$CfCoId' and CfBrId='$CfBrId' and EntryStat='1' limit 1","EmId");
                        if ($ChkDupEmSrNo != '')
                        {
                            $ShowError = 1;
                            $Message .= "Duplicate Exam Sr.No, ";
                        }

                        // Exam code
                        $EmCode = $column[4];   
                        $ChkDupEmCode=get_val("SELECT EmId from  ".TABLE_EXAMS."  where CfCoId='$CfCoId' and CfBrId='$CfBrId' and EmCode='$EmCode' and EntryStat='1' limit 1","EmId");
                        if ($ChkDupEmCode != '')
                        {
                            $ShowError = 1;
                            $Message .= "Duplicate Exam Code, ";
                        }
                            
                        // Exam name 
                        $EmName = $column[5]; 

                        // Exam subjects 
                        $EmTotSub = $column[6]; 

                        // exam total marks
                        $EmMaxTot = $column[7];

                        // minimum credits
                        $EmMinCr = $column[8];

                         // maximum credits
                        $EmMaxCr = $column[9];

                         // Passing percentage
                        $EmPassPC = $column[10];
                            
                        // Distinct/first/second/seconghight %
                        $EfClassVal = '|'.$column[11].'|'.$column[12].'|'.$column[13].'|'.$column[14].'|';
                        $EfClassVar="|DIST|FC|HSC|SC|";

                        // Evaluation Criteria
                        $EvaluationCriteria = $column[15];
                        if ($EvaluationCriteria != '')
                        {
                            if (!in_array($EvaluationCriteria, $ArrEvalCrit))
                            {
                                $ShowError = 1;
                                $Message .= "Invalid Evaluation Criteria, ";
                            }
                            else
                            {
                                $EmVal = $column[15];
                                if ($EmVal == 7)
                                {
                                    $EmValDev = $column[16];
                                }
                                else
                                {
                                    $EmValDev = 0;
                                }
                            }
                        }
                        
                        // College leval exam or not 
                        $CoLvlExm = $column[17];
                        if (!in_array($CoLvlExm, $ArrYesNo))
                        {
                            $ShowError = 1;
                            $Message .= "Invalid College Level Exam, ";
                        }
                        else
                        {
                            if ($CoLvlExm == 'Y' || $CoLvlExm == 'y')
                            {
                                $EmColg = 'Y';
                            }
                            else
                            {
                                $EmColg = 'N';
                            }
                        }
                            
                        // Lateral entry or not 
                        $LateEntry = $column[18];
                        if (!in_array($LateEntry, $ArrYesNo))
                        {
                            $ShowError = 1;
                            $Message .= "Invalid Allow Lateral Entry, ";
                        }
                        else
                        {
                            if ($LateEntry == 'Y' || $LateEntry == 'y')
                            {
                                $EmLatEntry = 'Y';
                            }
                            else
                            {
                                $EmLatEntry = 'N';
                            }
                        }

                        // internship or not 
                        $Internship = $column[19];
                        if (!in_array($Internship, $ArrYesNo))
                        {
                            $ShowError = 1;
                            $Message .= "Invalid Is Professional Internship, ";
                        }
                        else
                        {
                            if ($Internship == 'Y' || $Internship == 'y')
                            {
                                $CfIntrnShpExam = 'Y';
                            }
                            else
                            {
                                $CfIntrnShpExam = 'N';
                            }
                        }

                        // Revaluation or not 
                        $Revaluation = $column[20];
                        if ($Revaluation != '')
                        {
                            if (!in_array($column[20], $ArrYesNo))
                            {
                                $ShowError = 1;
                                $Message .= "Invalid Revaluation Available or Not, ";
                            }
                            else
                            {
                                if ($Revaluation == 'Y' || $Revaluation == 'y')
                                {
                                    $CfIsReval = '1';
                                }
                                else
                                {
                                    $CfIsReval = '0';
                                }
                            }
                        }

                        // ***** if reval available then this 2 values... *****
                            //Revaluation Subjects Count 
                            if ($CfIsReval == 1)
                            {
                                $RevalEsCount = $column[23];
                            }
                            else
                            {
                                $RevalEsCount = 0;
                            }
                            //Revaluation Threshold (%)
                            if ($CfIsReval == 1)
                            {
                                $RevalThreshold = $column[24];
                            }
                            else
                            {
                                $RevalThreshold = NULL;
                            }

                            if($RevalEsCount > $EmTotSub)
                            {
                                $ShowError = 1;
                                $Message .= "Revaluation Subjects Count Should Not Be Greater Than Total Subjects, ";
                            }
                        // ***** if reval available then this 2 values... *****
                            
                        // division for 1 st attempt or not 
                        $DivOrNot = $column[21];
                        if ($DivOrNot != '')
                        {
                            if (!in_array($DivOrNot, $ArrYesNo))
                            {
                                $ShowError = 1;
                                $Message .= "Invalid Division for 1st Attempt pass, ";
                            }
                            else
                            {
                                if ($DivOrNot == 'Y' || $DivOrNot == 'y')
                                {
                                    $EmDivFirstAtt = '1';
                                }
                                else
                                {
                                    $EmDivFirstAtt = '0';
                                }
                            }
                        }
                            
                        // division for 1 st attempt then marks enter otherwise not
                        if ($EmDivFirstAtt == 1)
                        {
                            $EmDivFirstMrk = $column[22];
                        }
                        else
                        {
                            $EmDivFirstMrk = '';
                        }

                        // class improvement
                        $ClassImprov = $column[25];
                        if ($ClassImprov != '')
                        {
                            if (!in_array($ClassImprov, $ArrCfIsImprov))
                            {
                                    $ShowError = 1;
                                    $Message .= "Invalid Class Improvement, ";
                            } 
                            else
                            {
                                $CfIsImprov = $ClassImprov;
                            }
                        }

                        // Totalling
                        $TotLvl = $column[26];
                        if ($TotLvl != '')
                        {
                            if (!in_array($TotLvl, $ArrCfTotLvl))
                            {
                                $ShowError = 1;
                                $Message .= "Invalid Totalling Level, ";
                            }
                            else
                            {
                                $CfTotLvl = $TotLvl;
                            }
                        }

                        // convocation or not 
                        $Convo = $column[27];
                        if ($Convo != '')
                        {
                            if (!in_array($Convo, $ArrYesNo))
                            {
                                $ShowError = 1;
                                $Message .= "Invalid convocation or not, ";
                            }
                            else
                            {
                                if ($Convo == 'Y' || $Convo == 'y')
                                {
                                    $EmConv = 'Y';
                                }
                                else
                                {
                                    $EmConv = 'N';
                                }
                            }
                        }
                        else
                        {
                            $EmConv = 'N';
                        }

                        // Appear All Subject If Failed 
                        $AppAllSub = $column[28];
                        if ($AppAllSub != '')
                        {
                            if (!in_array($AppAllSub, $ArrYesNo))
                            {
                                $ShowError = 1;
                                $Message .= "Invalid Appear All Subject If Failed, ";
                            }
                            else
                            {
                                if ($AppAllSub == 'Y' || $AppAllSub == 'y')
                                {
                                    $EmSpFlag = 'Y';
                                }
                                else
                                {
                                    $EmSpFlag = 'N';
                                }
                            }
                        }
                        else{
                            $EmSpFlag = 'N';
                        }

                        //download error excel
                        if ($ShowError != '' && $TempDisable=='True')
                        { 
                            $ArrFcCode[] = $column[0]; //faculty
                            $ArrEmCoCode[]=$column[1]; //course
                            $ArrCfBrId[]=$column[2]; //branch
                            $ArrEmSrNo[]=$column[3]; //emsrno
                            $ArrEmCode[]=$column[4]; //examcode
                            $ArrEmName[]=$column[5]; //examname
                            $ArrEmTotSub[]=$column[6]; //total sub
                            $ArrEmMaxTot[]=$column[7]; // marks total
                            $ArrEmMinCr[]=$column[8]; // credit min
                            $ArrEmMaxCr[]=$column[9]; // credit max
                            $ArrEmPassPC[]=$column[10]; // % passing
                            $ArrDisPer[] = $column[11];
                            $ArrFcPer[] = $column[12];
                            $ArrHScPer[] = $column[13];
                            $ArrScPer[] = $column[14];
                            $ArrEmVal[]=$column[15]; // evaluation criteria
                            $ArrEmValDev[]=$column[16]; // eval deviations
                            $ArrEmColg[]=$column[17]; // college level em
                            $ArrEmLatEntry[]=$column[18]; // late entry
                            $ArrCfIntrnShpExam[]=$column[19]; // internship
                            $ArrCfIsReval[]=$column[20]; // revaluation
                            $ArrEmDivFirstAtt[]=$column[21]; //div for 1st attemp
                            $ArrEmDivFirstMrk[]=$column[22];// div attemp mark
                            $ArrRevalEsCount[]=$column[23]; // reval count
                            $ArrRevalThreshold[]=$column[24]; // reval %
                            $ArrCfIsImprov[]=$column[25]; // class improve
                            $ArrCfTotLvl[]=$column[26]; // totalling level
                            $ArrEmConv[]=$column[27]; // convocation
                            $ArrEmSpFlag[]=$column[28]; // Apear All Subject If Failed
                        }

                        if($ShowError!='')
                        {
                            $DisplayMessage = 'True';
                            $ArrError[] = array($counter,$EmCode,$EmName,$Message); 
                            $Message = '';
                            $ShowError = '';
                            ?><script type="text/javascript">$('#MasterUpload').val('');</script><?                           
                        }
                        else
                        {
                            $exam = "INSERT INTO ".TABLE_EXAMS." (`EmId`, `EmCoCode`, `EmSrNo`, `EmCode`, `EmName`, `EmShName`, `EmStreams`, `CfBrId`, `EmClrSrNo`, `EmATKTSub`, `EmElgblCd`, `EmLedger`, `EmMarkList`, `EmLatEntry`, `EmRejImpr`, `EmEval`, `EmTotSub`, `EmMaxTot`, `EmPassPC`, `EmVal`, `EmValDev`, `EmDiv`, `EmConv`, `EmDivFirstAtt`, `EmDivFirstMrk`, `EmSpFlag`, `EmColg`, `EmGrps`, `EmSubTot`, `EmMinCr`, `EmMaxCr`, `CfCoId`, `CfOptGrpCnt`, `CfCmpGrpCnt`, `CfOptCompSub`, `CfOptMaxSub`, `CfIntrnShpExam`, `CfIsReval`, `RevalEsCount`, `RevalThreshold`, `CfIsImprov`, `CfTotLvl`, `EfClassVar`, `EfClassVal`, `EntryBy`, `EntryStat`, `EntryTime`) VALUES ('','$EmCoCode', '$EmSrNo', '$EmCode', '$EmName', '', '', '$CfBrId', '', '', '', '', '', '$EmLatEntry', '', '', '$EmTotSub', '$EmMaxTot', '$EmPassPC', '$EmVal', '$EmValDev', '', '$EmConv', '$EmDivFirstAtt', '$EmDivFirstMrk', '$EmSpFlag', '$EmColg', '', '', '$EmMinCr', '$EmMaxCr', '$CfCoId', '', '', '', '', '$CfIntrnShpExam', '$CfIsReval','$RevalEsCount', '$RevalThreshold', '$CfIsImprov', '$CfTotLvl', '$EfClassVar', '$EfClassVal', '$login_id', '1', '$TimeStamp')";
                            $Query = fexecute($exam); 
                            if ($Query)
                            {
                                $Message = "<span style='color:green;'>Record Inserted Successfully</span>";
                                $ArrError[] = array($counter,$EmCode,$EmName,$Message); 
                                $DisplayMessage = 'True';
                                $Message = '';
                                $ShowError = '';
                                ?><script type="text/javascript"> $('#MasterUpload').val('');</script><?
                            }
                        }
                    } // All require else
                }// counter condition end
                $counter = $counter + 1; 
            } //for each end

            // If wrong values in array 
            if (isset($DisplayMessage) && $DisplayMessage != '')
            {?>
                <table class="table table-bordered" id="table">
                    <thead>
                    <tr>
                        <th style="text-align: center;">Record Id</th>
                        <th>Exam Code</th>
                        <th>Exam Name</th>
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
            // If wrong values in array 
                           
            /* error msg excel download */
                if($DisplayMessage == 'True' && $TempDisable=='True')
                {
                   echo '<p style="color:blue;margin-top:10px;">Please Correct the values in document and upload...!</p>';?>

                    <script type="text/javascript">
                        $(document).ready(function(){
                            document.frm1.submit()
                        });
                    </script>
                    <form method="post" action="ExamUploadTemplate.php" name="frm1" id="frm1">
                        <input type="hidden" name="ErrorStatus" value="1">
                        <input type="hidden" name="ArrFcCode" value="<?php echo implode(',', $ArrFcCode); ?>">
                        <input type="hidden" name="ArrEmCoCode" value="<?php echo implode(',', $ArrEmCoCode); ?>">
                        <input type="hidden" name="ArrCfBrId" value="<?php echo implode(',', $ArrCfBrId); ?>">
                        <input type="hidden" name="ArrEmSrNo" value="<?php echo implode(',', $ArrEmSrNo); ?>">
                        <input type="hidden" name="ArrEmCode" value="<?php echo implode(',', $ArrEmCode); ?>">
                        <input type="hidden" name="ArrEmName" value="<?php echo implode(',', $ArrEmName); ?>">
                        <input type="hidden" name="ArrEmTotSub" 
                        value="<?php echo implode(',', $ArrEmTotSub); ?>">

                        <input type="hidden" name="ArrEmMaxTot" 
                        value="<?php echo implode(',', $ArrEmMaxTot); ?>">

                        <input type="hidden" name="ArrEmMinCr" 
                        value="<?php echo implode(',', $ArrEmMinCr); ?>">

                        <input type="hidden" name="ArrEmMaxCr" 
                        value="<?php echo implode(',', $ArrEmMaxCr); ?>">

                        <input type="hidden" name="ArrEmPassPC" 
                        value="<?php echo implode(',', $ArrEmPassPC); ?>">

                        <input type="hidden" name="ArrDisPer" 
                        value="<?php echo implode(',', $ArrDisPer); ?>"> 
                        <input type="hidden" name="ArrFcPer" 
                        value="<?php echo implode(',', $ArrFcPer); ?>"> 
                        <input type="hidden" name="ArrHScPer" 
                        value="<?php echo implode(',', $ArrHScPer); ?>"> 
                        <input type="hidden" name="ArrScPer" 
                        value="<?php echo implode(',', $ArrScPer); ?>">

                        <input type="hidden" name="ArrEmVal" 
                        value="<?php echo implode(',', $ArrEmVal); ?>">

                        <input type="hidden" name="ArrEmValDev" 
                        value="<?php echo implode(',', $ArrEmValDev); ?>">

                        <input type="hidden" name="ArrEmColg" 
                        value="<?php echo implode(',', $ArrEmColg); ?>">

                        <input type="hidden" name="ArrEmLatEntry" 
                        value="<?php echo implode(',', $ArrEmLatEntry); ?>">

                        <input type="hidden" name="ArrCfIntrnShpExam" 
                        value="<?php echo implode(',', $ArrCfIntrnShpExam); ?>">

                        <input type="hidden" name="ArrCfIsReval" 
                        value="<?php echo implode(',', $ArrCfIsReval); ?>">

                        <input type="hidden" name="ArrEmDivFirstAtt" 
                        value="<?php echo implode(',', $ArrEmDivFirstAtt); ?>">

                        <input type="hidden" name="ArrEmDivFirstMrk" 
                        value="<?php echo implode(',', $ArrEmDivFirstMrk); ?>">

                        <input type="hidden" name="ArrRevalEsCount" 
                        value="<?php echo implode(',', $ArrRevalEsCount); ?>">

                        <input type="hidden" name="ArrRevalThreshold" 
                        value="<?php echo implode(',', $ArrRevalThreshold); ?>">

                        <input type="hidden" name="ArrCfIsImprov" 
                        value="<?php echo implode(',', $ArrCfIsImprov); ?>">

                        <input type="hidden" name="ArrCfTotLvl" 
                        value="<?php echo implode(',', $ArrCfTotLvl); ?>">

                        <input type="hidden" name="ArrEmConv" 
                        value="<?php echo implode(',', $ArrEmConv); ?>">
                        
                        <input type="hidden" name="ArrEmSpFlag" 
                        value="<?php echo implode(',', $ArrEmSpFlag); ?>">
                    </form>
                <?php }
            /* error msg excel download */
        }
        else
        { 
            ?><script type="text/javascript">$('#MasterUpload').val('');</script><?
            $message = "Invalid File Type, Please Upload Excel File...!";
            new_alert('fa fa-warning', 'Warning', $message, 'Red', 'close','','','','');
            exit();
        }
    }
    else
    {
        ?><script type="text/javascript">$('#MasterUpload').val('');</script><?
        new_alert('fa fa-warning', 'Warning', "Please Select File to Upload...!", 'Red', 'close','','','','');
        exit();
    }
}

?>