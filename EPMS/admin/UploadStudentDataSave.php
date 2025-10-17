<?
session_start();
$login_id=$_SESSION['login_id'];
date_default_timezone_set('Asia/Kolkata');
$TimeStamp=date('Y-m-d h:i:sa');
require_once("../shared/shared_files.php");
extract($_POST);
$upload_date=$CurrentTime;
unset($ArrClgMaster);
$CollegeMaster = "SELECT CgId, CgCode, CgName from Colleges where EntryStat = 1";
$ResCollegeMaster=fexecute($CollegeMaster);
while($DataCollegeMaster=farray_fetch($ResCollegeMaster))
{
    $ClgId = $DataCollegeMaster['CgId'];
    $ClgCode = $DataCollegeMaster['CgCode'];
    $ClgName = $DataCollegeMaster['CgName'];
    $ArrClgMaster[$ClgCode] = array('ClgId'=>$ClgId, 'ClgCode'=>$ClgCode, 'ClgName'=>$ClgName);
}

if($_REQUEST['spcl_value']=='BtnSave')
{
    $ValidArray=['sel_session'];
    $DisplayArray=['Select Academic Session'];
	foreach($ValidArray as $key => $HtmlEle)
	{
		if($$HtmlEle=='')
		{
			new_alert('fa fa-warning', 'WARNING', 'Please '.$DisplayArray[$key].'...!', 'Red', 'close','','','',$HtmlEle);
			exit();
		}
    }

    $path="../"."DataUpload"."/".$upload_date;
    $name = $_FILES['stud_data_csv']['name'];
    $ext = strtolower(end(explode('.', $_FILES['stud_data_csv']['name'])));
    $type = $_FILES['stud_data_csv']['type'];
    $tmpName = $_FILES['stud_data_csv']['tmp_name'];

    $GetTotalRow = file($tmpName); // echo count($GetTotalRow); exit;
    $check_csv = ChkFileExt($tmpName,$ArrAllowedFile=array('text/plain','text/x-c'));
    if($check_csv != '1')
    {
        new_alert('fa fa-warning', 'WARNING', 'Invalid File, Please Upload Only CSV File...!', 'Red', 'close','','','','');
        ?><script>$("#stud_data_csv").val("");</script><?php
        exit();
    }
    else
    {
        $file_data = fopen($tmpName, 'r');
        if(PARAM_CONFIG_MODE=="MUHS" OR PARAM_CONFIG_MODE=="MGM" OR PARAM_CONFIG_MODE=="DMIMS" OR PARAM_CONFIG_MODE=="DYPL")
        {
            $Error=0;
            $Insert=0;
            $Duplicate=0;
            while($column = fgetcsv($file_data))
            {
                $CsvFirstName=mysqli_real_escape_string($conn,$column[0]);
                $CsvMidlName=mysqli_real_escape_string($conn,$column[1]);
                $CsvMothName=mysqli_real_escape_string($conn,$column[2]);
                $CsvLastName=mysqli_real_escape_string($conn,$column[3]);
                $CsvPrnNo=$column[4];
                $CsvGender=$column[5];
                $CsvDob=$column[6];
                $CsvCoCode=preg_replace('/\s/', '',$column[7]);     
                $CsvBrCode=preg_replace('/\s/', '',$column[8]);
                $CsvExmCode=preg_replace('/\s/', '',$column[9]);
                $CsvAdmCate=$column[10];
                $CsvCgCode=$column[11];
                $CsvAprSubCode=preg_replace('/\s/', '',$column[12]);

                $ArrEmCode[$CsvExmCode] = $CsvExmCode;
                $ArrBranchCode[$CsvBrCode] = $CsvBrCode;

                if($CsvDob != '')
                { 
                    $CsvDob=str_replace("/","-",$CsvDob); 
                    $CsvDob= date("Y-m-d", strtotime($CsvDob)); 
                }
                if($CsvAprSubCode!=''){ $CsvAprSubCode="|".$CsvAprSubCode."|";}

                $ArrCsvData[$CsvPrnNo.'|'.$CsvCoCode.'|'.$CsvBrCode.'|'.$CsvExmCode] = array($CsvFirstName,$CsvMidlName,$CsvMothName,$CsvLastName,$CsvPrnNo,$CsvGender,$CsvDob,$CsvCoCode,$CsvBrCode,$CsvExmCode,$CsvAdmCate,$CsvCgCode,$CsvAprSubCode);

                if(PARAM_CONFIG_MODE=="DMIMS")
                {
                    $CsvEmailASUserName=mysqli_real_escape_string($conn,$column[13]);
                    $CsvPassword=mysqli_real_escape_string($conn,$column[14]);
                    $CsvEncodePass = base64_encode($CsvPassword);
                    array_push($ArrCsvData[$CsvPrnNo.'|'.$CsvCoCode.'|'.$CsvBrCode.'|'.$CsvExmCode],$CsvEmailASUserName,$CsvPassword,$CsvEncodePass);
                }
                // Check Duplicate PRN in CSV
                $ArrToChkDupPRN[$CsvPrnNo] = $CsvPrnNo;

            } // While end

            $TotalCSVRows = count($GetTotalRow); // Total CSV Data Rows
            $TotalUniqPRN = count($ArrToChkDupPRN); // Total Duplicate PRN in CSV file
            $DupPRNCnt = $TotalCSVRows - $TotalUniqPRN; // Display Dup Count
            if ($TotalCSVRows != $TotalUniqPRN) 
            {
                //echo "<b><font color='red'> $DupPRNCnt Duplicate PRN/RG. NO. Found...!<br></font></b>";
                //exit;
            }
            
            // ExamMaster
            $ExamMast = "SELECT EmId, EmCode, CfCoId from Exams where EmCode IN ( '" . implode($ArrEmCode, "', '") . "' )";
            $ResExamMast=fexecute($ExamMast);
            while($DataExamMast=farray_fetch($ResExamMast))
            {
                $ExamId = $DataExamMast['EmId'];
                $CourseId = $DataExamMast['CfCoId'];
                $ExamCode = $DataExamMast['EmCode'];
                $ArrExamMaster[$ExamCode] = array('ExamId'=>$ExamId, 'ExamCode'=>$ExamCode, 'CourseId'=>$CourseId);
            }
            // BranchMaster
            $BranchMast = "SELECT CfBrId, branch_code FROM branch WHERE branch_code IN ( '" . implode($ArrBranchCode, "', '") . "' )";
            $ResBranchMast=fexecute($ExamMast);
            while($DataBranchMast=farray_fetch($ResBranchMast))
            {
                $BranchId = $DataBranchMast['CfBrId'];
                $BranchCode = $DataBranchMast['branch_code'];
                $ArrBranchMaster[$BranchCode] = array('BranchId'=>$BranchId);
            }

            $RowCounter = 0;
            
            $SnNo=$sel_session;
            $SnSrNo=GetSnSrNo($sel_session);

            foreach ($ArrCsvData as $IndexCsv => $SingleRowData) 
            {
                $RowCounter++;
                $CsvFirstName=$SingleRowData[0];
                $CsvMidlName=$SingleRowData[1];
                $CsvMothName=$SingleRowData[2];
                $CsvLastName=$SingleRowData[3];
                $CsvPrnNo=$SingleRowData[4];
                $CsvGender=$SingleRowData[5];
                $CsvDob=$SingleRowData[6];
                $CsvCoCode=$SingleRowData[7];     
                $CsvBrCode=$SingleRowData[8];
                $CsvExmCode=$SingleRowData[9];
                $CsvAdmCate=$SingleRowData[10];
                $CsvCgCode=$SingleRowData[11];
                $CsvAprSubCode=$SingleRowData[12];

                $CgId=$ArrClgMaster[$CsvCgCode]['ClgId'];
                $ChkEmId=$ArrExamMaster[$CsvExmCode]['ExamId'];
                $CfCoId=$ArrExamMaster[$CsvExmCode]['CourseId'];
                $BranchId=$ArrBranchMaster[$CsvBrCode]['BranchId'];

                // To Display Success/Error
                $ShowData = "<p>Row ".$RowCounter.' : '.$CsvPrnNo.' - '.$CsvFirstName.' | '.$CsvMidlName.' '.$CsvMothName.' | '.$CsvCoCode.' | '.$CsvBrCode.' | '.$CsvExmCode.' | '.$CsvCgCode."</p>";

                if($CgId!='' and $ChkEmId!='' and $CsvDob!='' and $CsvPrnNo!='')
                {
                    $GetFormNo = $ChkDupIcrEntry = get_val("SELECT FormNo from icrregnforms where RgNo='$CsvPrnNo' AND CfCoId = '$CfCoId' AND Branch = '$CsvBrCode' AND EmId = '$ChkEmId' limit 1","FormNo");

                    if(PARAM_CONFIG_MODE=='MUHS'){
                        $FullName=$CsvFirstName;
                    }

                    if($ChkDupIcrEntry == '')
                    {
                        $sqlInsert = "INSERT into icrregnforms (`BatchNo`,`CfSnSrNo`,`Name`, `Father`, `Mother`, `RgNo`, `Sex`, `BirthDate`, `CfCoId`, `Branch`, `EmId`, `CgId`, `CoCode`, `Cate`, `CfApprovStat`, `CgCode`, `uniq_id`,`IcrEntryType`,`EMail`,`password`,`FullName`) values ('$SnNo', '$SnSrNo', '$CsvFirstName', '$CsvMidlName', '$CsvMothName', '$CsvPrnNo', '$CsvGender', '$CsvDob', '$CfCoId', '$CsvBrCode', '$ChkEmId', '$CgId', '$CsvCoCode', '$CsvAdmCate', 'H', '$CsvCgCode', '$CsvPrnNo', '1','$CsvEmailASUserName','$CsvEncodePass','$FullName')";
                        $result=fexecute($sqlInsert);
                        $Insert++;

                        $DisplayMessage['SuccessRow'][] = $Insert;
                        $DisplayMessage['SuccessRowMsg'] = "Records Inserted Successfully";
                        $DisplayMessage['DisplaySuccMsg'][] = $ShowData;
                    }
                    elseif($ChkDupIcrEntry!='') 
                    {
                        $SqlUpdate="UPDATE icrregnforms SET BirthDate='$CsvDob', Name='$CsvFirstName', Father='$CsvMidlName', Mother='$CsvMothName', FullName='$FullName' where RgNo='$CsvPrnNo' limit 1";
                        $ResUpdate=fexecute($SqlUpdate);
                        if($ResUpdate)
                        {
                            ++$UpdatedRecords;
                        }
                        $Duplicate++;
                        $DisplayMessage['DuplicateRow'][] = $Duplicate;
                        $DisplayMessage['DuplicateRowMsg'] = "Duplicate Records Found";
                        $DisplayMessage['DisplayDupMsg'][] = $ShowData;
                    }
                    
                    if (PARAM_CONFIG_MODE=="DMIMS") 
                    {
                        $ChkDupLogin=get_val("SELECT login_id from CtLogin where uname='$CsvEmailASUserName' limit 1","login_id");
                        if (empty($ChkDupLogin))
                        {
                            $LastModify = date('Y-m-d H:i:s');
                            $InsLogin = "INSERT INTO `CtLogin`(`uname`, `upass`, `last_modify`, `upass_d`, `role_id`) VALUES ('$CsvEmailASUserName','$CsvEncodePass','$LastModify','$CsvPassword','R25')";
                            $ResLogin=fexecute($InsLogin);
                        }
                    }
                    
                    $SqlInsertIcrChild="INSERT into IcrAdmForms (`FormNo`, `RgNo`, `EmId`, `AdmEsId`, `AdmCate`) VALUES ('$GetFormNo','$CsvPrnNo','$ChkEmId','$CsvAprSubCode','$CsvAdmCate')";
                    $ResInsertIcrChild=fexecute($SqlInsertIcrChild);
                }
                else
                {
                    $DisplayMessage['InvalidRow'][] = $RowCounter;
                    $DisplayMessage['InvalidRowMsg'] = "Incomplete Records Found.<br> Please Check College Code, Course Code, Exam Code, Date of Birth.";
                    $DisplayMessage['DisplayInvalidMsg'][] = $ShowData;
                }
            }
        }

        fclose($file_data);
        $target_path1=$path."/".$_FILES['stud_data_csv']['name']; 
        if (!file_exists($path)){ mkdir($path, 0777, true); } 
        move_uploaded_file($_FILES['stud_data_csv']['tmp_name'],$target_path1);
        ?>
        <table class="table table-hover">
            <thead>
                <tr>
                    <th class="text-center">Sr.No.</th>
                    <th>Description</th>
                    <th class="text-center">Data Success / Error</th>
                </tr>
            </thead>
            <tbody>
                <tr class="text-success">
                    <td class="text-center">1</td>
                    <td>
                        <?php
                        echo $SuccessRowMsg = $DisplayMessage['SuccessRowMsg'];
                        if (empty($SuccessRowMsg)) 
                        {
                            echo "Records Inserted Successfully";
                        }
                        ?>
                    </td>
                    <td class="text-center">
                        <?php echo $SuccessRow = count($DisplayMessage['SuccessRow']); ?>
                    </td>
                </tr>
                <tr class="text-success">
                    <td></td>
                    <td colspan="2">
                        <?php
                            $DisplaySuccMsg = $DisplayMessage['DisplaySuccMsg'];
                            foreach ($DisplaySuccMsg as $key => $value) 
                            {
                                echo $value;
                            }
                        ?>
                    </td> 
                </tr>

                <tr class="text-info">
                    <td class="text-center">2</td>
                    <td>
                        <?php
                        echo $DuplicateRowMsg = $DisplayMessage['DuplicateRowMsg'];
                        if (empty($DuplicateRowMsg))
                        {
                            echo "Duplicate Records Found";
                        }
                        ?>
                    </td>
                    <td class="text-center">
                        <?php echo $DuplicateRow = count($DisplayMessage['DuplicateRow']); ?>
                    </td>
                </tr>
                <tr class="text-info">
                    <td></td>
                    <td colspan="2">
                        <?php
                            $DisplayDupMsg = $DisplayMessage['DisplayDupMsg'];
                            foreach ($DisplayDupMsg as $key => $value) 
                            {
                                echo $value;
                            }
                        ?>
                    </td>
                </tr>
                <tr class="text-danger">
                    <td class="text-center">3</td>
                    <td>
                        <?php
                            echo $InvalidRowMsg = $DisplayMessage['InvalidRowMsg'];
                        ?>
                    </td>
                    <td class="text-center">
                        <?php echo $InValidRows = count($DisplayMessage['InvalidRow']); ?>
                    </td>
                </tr>
                <tr class="text-danger">
                    <td></td>
                    <td colspan="2">
                        <?php
                            $DisplayInvalidMsg = $DisplayMessage['DisplayInvalidMsg'];
                            foreach ($DisplayInvalidMsg as $key => $value) 
                            {
                                echo $value;
                            }
                        ?>
                    </td> 
                </tr>
            </tbody>
        </table>
        <?php
    }
}
?>