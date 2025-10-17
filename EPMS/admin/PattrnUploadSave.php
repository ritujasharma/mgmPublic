<?php
session_start();
$upload = '1';
date_default_timezone_set('Asia/Kolkata');
$TimeStamp=date('Y-m-d h:i:s');
$login_id=$_SESSION['login_id'];
require_once("../shared/shared_files.php");
require_once("../shared/excel_common.php");
/* Using Spreadsheet Reader php*/

$Course = "SELECT CfCoId FROM " .TABLE_COURSES. " WHERE EntryStat='1'";
$CourseQry = fexecute($Course);
while($CourseData = farray_fetch($CourseQry)) 
{
    extract($CourseData);
    $ArrCourseId[] = $CfCoId;
}

$Branch = "SELECT CfBrId FROM branch WHERE EntryStat='1'";
$BranchQry = fexecute($Branch);
while($BranchData = farray_fetch($BranchQry)) 
{
    extract($BranchData);
    $ArrBranchId[] = $CfBrId;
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
            $Insert=0;
            $TempDisable = 'False';
            $Reader = new SpreadsheetReader($targetPath);
            $Reader->ChangeSheet(0);
            // to skip first 2 row
            $counter = 1; 
            foreach ($Reader as $column)
            {
                if($counter > 2)
                {
                    // all required fields array
                    $ArrCompulsory = ['0','1','2','3','4'];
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
                        $Message = "Please Enter Valid or Non Empty Data ";
                        $ArrError[] = array($counter,"-","-","-","-",$Message);
                        $DisplayMessage ='True';
                        $EmptyVal = '';
                        $Message = '';
                        $ShowError = '';
                        ?><script type="text/javascript">
                            $('#MasterUpload').val('');
                            </script><?
                    }
                    else
                    {
                        /*if(sizeof($column)!='21')
                        {
                            $ShowError = 1;
                            $Message .= "Invalid Column Count, ";
                        }
*/
                        // Course id
                        $CourseId = $column[0];
                        if (!in_array($CourseId, $ArrCourseId))
                        {
                            $ShowError = 1;
                            $Message = "Invalid Course, ";
                        }else{
                            $CourseCode = get_val("SELECT CoCode from ". TABLE_COURSES ." where CfCoId = '$CourseId' ","CoCode");
                        }

                        // Branch Id
                        $BranchId = $column[1];
                        if (!in_array($BranchId, $ArrBranchId))
                        {
                            $ShowError = 1;
                            $Message = "Invalid Branch, ";
                        }else{
                            $BranchCode = get_val("SELECT branch_code from branch where CfBrId = '$BranchId' ","branch_code");
                            $BranchName = get_val("SELECT branch_name from branch where CfBrId = '$BranchId' ","branch_name");
                        }

                        // Pattern Code
                        $PatternCode = $column[2];

                        // Pattern Name
                        $PatternName = $column[3];

                        // Dup check
                        $ChkBrCo=get_val("SELECT CfBrId from branch where PBrId='$BranchId' and CfCoId='$CourseId' and pattern_code='$PatternCode' and pattern_name='$PatternName' and EntryStat='1' limit 1 ","CfBrId");
                        if ($ChkBrCo)
                        {
                            $ShowError = 1;
                            $Message .= "Duplicate Pattern Code for same Branch ";
                        }


                        // Is Admission
                        $IsAdmission = $column[4];
                        if ($IsAdmission == 'Y' || $IsAdmission == 'y') {
                            $IsActive = '1';
                        }else {
                            $IsActive = '0';
                        }

                        // Dup check
                        $GetIsAdmission=get_val("SELECT IsActive from branch where CfBrId='$BranchId' and CfCoId='$CourseId' and EntryStat='1' limit 1","IsActive");
                        if ($GetIsAdmission)
                        {
                            $ShowError = 1;
                            $Message .= "Admission Is Open For Another Branch / Pattern ";
                        }

                        if($ShowError != '' && $TempDisable=='True')
                        {
                            // Array to export in excel
                            $ArrCourseId[] = $column[0]; // Course
                            $ArrBranchId[] = $column[1]; // Branch code
                            $ArrPatternCode[] = $column[2]; // Branch code
                            $ArrPatternName[] = $column[3]; // Branch name
                            $ArrIsActive[] = $column[4]; //Is Active
                        }

                        if($ShowError!='')
                        {
                            $DisplayMessage = 'True';  
                            $ArrError[] = array($counter,$BranchCode,$BranchName,$PatternCode,$PatternName,$Message);
                            $Message = '';
                            $ShowError = '';
                            ?><script type="text/javascript">
                                $('#MasterUpload').val('');
                                </script><?
                        }
                        else
                        {     
                            $Pattern = "INSERT into branch (`PBrId`,`pattern_code`,`pattern_name`,`branch_code`,`branch_name`,`course_code`,`CfCoId`,`IsActive`,`EntryBy`,`EntryStat`,`EntryTime`) VALUES ('$BranchId','$PatternCode','$PatternName','$BranchCode','$BranchName','$CourseCode','$CourseId','$IsActive','$login_id','1','$TimeStamp')";
                                $Query = fexecute($Pattern);
                                if ($Query)
                                {
                                    $Insert++;
                                    $Message = "<span style='color:green;'>Record Inserted Successfully</span>";
                                    $ArrError[] = array($counter,$BranchCode,$BranchName,$PatternCode,$PatternName,$Message); 
                                    $DisplayMessage = 'True';
                                    $Message = '';
                                    $ShowError = '';
                                    ?><script type="text/javascript">
                                        $('#MasterUpload').val('');
                                    </script><?
                                }
                        }

                    } 
                }
                $counter = $counter + 1; 
            }
                

            /***********Displaying Invalid values in table************/
            if (isset($DisplayMessage) && $DisplayMessage != '')
            {
                ?>
                <table class="table table-bordered" id="table">
                    <thead>
                    <tr>
                        <th style="text-align: center;">Record Id</th>
                        <th>Branch Code</th>
                        <th>Branch Name</th>
                        <th>Pattern Code</th>
                        <th>Pattern Name</th>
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
                                        if ($Newkey == 5) {$ChangeStyle = "style='color:red;'";}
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
                if($DisplayMessage == 'True' && $TempDisable=='True')
                {
                   echo '<h5 style="color:blue;margin-top:10px;">Please Correct the values in document and upload...!</h5>';?>

                    <script type="text/javascript">
                        $(document).ready(function(){
                            document.frm1.submit();
                        });
                    </script>
                    <form method="post" action="PatternUploadTemplate.php" name="frm1" 
                    id="frm1">
                        <input type="hidden" name="ErrorStatus" value="1">

                        <input type="hidden" name="ArrCourseId" 
                        value="<?php echo implode(',', $ArrCourseId); ?>">

                        <input type="hidden" name="ArrBranchId" 
                        value="<?php echo implode(',', $ArrBranchId); ?>">

                        <input type="hidden" name="ArrPatternCode" 
                        value="<?php echo implode(',', $ArrPatternCode); ?>">

                        <input type="hidden" name="ArrPatternName" 
                        value="<?php echo implode(',', $ArrPatternName); ?>">

                        <input type="hidden" name="ArrIsActive" 
                        value="<?php echo implode(',', $ArrIsActive); ?>">                       
                    </form>
                <?php }
            /* error msg excel download */
        }
        else
        { 
            $message = "Invalid File Type, Please Upload Excel File...!";
            new_alert('fa fa-warning', 'Warning', $message, 'Red', 'close','','','','');
            ?><script type="text/javascript">
                $('#MasterUpload').val('');
                // $('#CourseUpload').val('');
                </script><?
             exit();
        }
    }
    else{
        new_alert('fa fa-warning', 'Warning', "Please Select File to Upload...!", 'Red', 'close','','','','');
        ?><script type="text/javascript">
            $('#MasterUpload').val('');
            // $('#CourseUpload').val('');
            </script><?
        exit();
    }
}
?>