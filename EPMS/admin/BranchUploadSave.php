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
                    $ArrCompulsory = ['0','1','2','3'];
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
                        $ArrError[] = array($counter,"-","-",$Message);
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
                        }*/

                        // Course id
                        $CourseId = $column[0];
                        if (!in_array($CourseId, $ArrCourseId))
                        {
                            $ShowError = 1;
                            $Message = "Invalid Course, ";
                        }else{
                            $CourseCode = get_val("SELECT CoCode from ". TABLE_COURSES ." where CfCoId = '$CourseId' ","CoCode");
                        }

                        // Branch Code
                        $BranchCode = $column[1];

                        // Branch Name
                        $BranchName = $column[2];

                        // Dup check
                        $ChkBrCo=get_val("SELECT CfBrId from branch where branch_code LIKE '$BranchCode' and CfCoId='$CourseId' and EntryStat='1' ","CfBrId");
                        if ($ChkBrCo)
                        {
                            $ShowError = 1;
                            $Message .= "Duplicate Branch Code, ";
                        }


                        // Is Admission
                        $IsAdmission = $column[3];
                        if ($IsAdmission == 'Y' || $IsAdmission == 'y') {
                            $IsActive = '1';
                        }else {
                            $IsActive = '0';
                        }
                             
                        if($ShowError != '' && $TempDisable=='True')
                        {
                            // Array to export in excel
                            $ArrCourseId[] = $column[0]; // Course
                            $ArrBranchCode[] = $column[1]; // Branch code
                            $ArrBranchName[] = $column[2]; // Branch name
                            $ArrIsActiee[] = $column[3]; //Is Active
                        }

                        if($ShowError!='')
                        {
                            $DisplayMessage = 'True';  
                            $ArrError[] = array($counter,$BranchCode,$BranchName,$Message); 
                            $Message = '';
                            $ShowError = '';
                            ?><script type="text/javascript">
                                $('#MasterUpload').val('');
                                </script><?
                        }
                        else
                        {                              
                            $Branch = "INSERT into branch (`PBrId`,`pattern_code`,`pattern_name`,`branch_code`,`branch_name`,`course_code`,`CfCoId`,`IsActive`,`EntryBy`,`EntryStat`,`EntryTime`) VALUES ('0','NA','Not Applicable','$BranchCode','$BranchName','$CourseCode','$CourseId','$IsActive','$login_id','1','$TimeStamp')";
                                $Query = fexecute($Branch);
                                if ($Query)
                                {
                                    $Insert++;
                                    $Message = "<span style='color:green;'>Record Inserted Successfully</span>";
                                    $ArrError[] = array($counter,$BranchCode,$BranchName,$Message); 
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
                if($DisplayMessage == 'True' && $TempDisable=='True')
                {
                   echo '<h5 style="color:blue;margin-top:10px;">Please Correct the values in document and upload...!</h5>';?>

                    <script type="text/javascript">
                        $(document).ready(function(){
                            document.frm1.submit();
                        });
                    </script>
                    <form method="post" action="BranchUploadTemplate.php" name="frm1" 
                    id="frm1">
                        <input type="hidden" name="ErrorStatus" value="1">

                        <input type="hidden" name="ArrCourseId" 
                        value="<?php echo implode(',', $ArrCourseId); ?>">

                        <input type="hidden" name="ArrBranchCode" 
                        value="<?php echo implode(',', $ArrBranchCode); ?>">

                        <input type="hidden" name="ArrBranchName" 
                        value="<?php echo implode(',', $ArrBranchName); ?>">

                        <input type="hidden" name="ArrIsActiee" 
                        value="<?php echo implode(',', $ArrIsActiee); ?>">                       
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