<?php
session_start();
$login_id=$_SESSION['login_id'];

date_default_timezone_set('Asia/Kolkata');
$TimeStamp=date('Y-m-d h:i:sa');
require_once("../shared/shared_files.php");
extract($_POST);
$upload_date=$CurrentTime;
$ShowStudListFunc='ajax_combo3("UploadTeacherDataSave.php","#UploadTeacherData","#TdBranch","",".body_overlay","Course1")';

if($_REQUEST['spcl_value']=='BtnSave')
{
    $Error=0;
    $Insert=0;
    $Duplicate=0;
    
    $path="../"."DataUpload"."/".$upload_date;
    $name = $_FILES['TeacherData']['name'];
    $ext = strtolower(end(explode('.', $_FILES['TeacherData']['name'])));
    $type = $_FILES['TeacherData']['type'];
    $tmpName = $_FILES['TeacherData']['tmp_name'];
    if($ext==='csv')
    {
        $file_data = fopen($tmpName, 'r'); 
        if(PARAM_CONFIG_MODE=="MGM")
        {
            while($column = fgetcsv($file_data))  
            { 
               
                if($sel_tech==1)
                {
                    $CsvTeacherId=$column[0];
                    $CsvTeacherNo=$column[1];
                    $CsvOldCgCode=$column[2];
                    $CsvInitial=$column[3];
                    $CsvFullName=$column[4];
                    $CsvMiddleName=$column[5];
                    $CsvLastName=$column[6];
                    $CsvFullNameF=$column[7];
                    $CsvMiddleNameF=$column[8];
                    $CsvLastNameF=$column[9];
                    $CsvDob=$column[10];
                    $CsvMobile=$column[11];
                    $CsvEmailId=$column[12];
                    $CsvPhotoPath=$column[13];
                    $CsvCategory=$column[14];
                    $CsvGender=$column[15];
                    $CsvAddress=$column[16];
                    $CsvPincode=$column[17];
                    $CsvAadhaar=$column[18];
                    $CsvCfFacId=preg_replace('/\s/', '',$column[19]);
                    $CsvCgCode=$column[20];
                    $CsvCgId=$column[21];
                    $CsvLoginId=$column[22];
                    $CsvProfileStat=$column[23];
                    $CsvIsColgAppr=$column[24];
                    $CsvIsRelieved=$column[25];
                    $CsvLoginOtp=$column[26];
                    $CsvTeacherTyp=$column[27];
                    $CsvTInternal=$column[28];
                    $CsvTechType=$column[29];
                }  
                elseif($sel_tech==2)
                {
                    $CsvTeacherId=$column[0];
                    $CsvCgId=$column[1];
                    $CsvCfFacId=preg_replace('/\s/', '',$column[2]);
                    $CsvCfCoId=preg_replace('/\s/', '',$column[3]);
                    $CsvCfCoLvlId=$column[4];
                    $CsvCfDeptId=$column[5];
                    $CsvCfBrId=preg_replace('/\s/', '',$column[6]);
                    $CsvCfExamId=$column[7];
                    $CsvCfSubId=$column[8];
                    $CsvDtFrom=$column[9];
                    $CsvDtTo=$column[10];
                    $CsvIsActive=$column[11];
                    $CsvApproveStat=$column[12];
                    $CsvApprovedBy=$column[13];
                    $CsvApprovedOn=$column[14];
                    $CsvEntryBy=$column[15];
                }  
              
                $CfFacId=get_val("select CfFacId from  Faculty where FcCode='$CsvCfFacId' limit 1","CfFacId");
                $CfCoId=get_val("select CfCoId from Courses where CoCode='$CsvCfCoId' limit 1","CfCoId");
                $CfBrId=get_val("select CfBrId from branch where branch_code='$CsvCfBrId' and CfCoId='$CfCoId' limit 1","CfBrId");
                $SnNo=$sel_session;
                $SnSrNo=GetSnSrNo($SnNo);
                if($CfFacId!='' )
                {
                    if($sel_tech==1)
                    {
                        $ChkDup=get_val("select TeacherId from TeacherProfile where TeacherId='$CsvTeacherId' and Mobile='$CsvMobile' limit 1","TeacherId");
                        if($ChkDup=='')
                        {
                            $sqlInsert = "INSERT INTO `TeacherProfile`( `TeacherId`, `TeacherNo`, `OldCgCode`, `Initial`, `FullName`, `MiddleName`, `LastName`, `FullNameF`, `MiddleNameF`, `LastNameF`, `Dob`, `Mobile`, `EmailId`, `PhotoPath`, `Category`, `Gender`, `Address`, `Pincode`, `Aadhaar`, `CfFacId`, `CgCode`, `CgId`, `LoginId`, `ProfileStat`, `IsColgAppr`, `IsRelieved`, `LoginOtp`, `TeacherTyp`, `TInternal`, `TechType`) VALUES ('$CsvTeacherId','$CsvTeacherNo','$CsvOldCgCode','$CsvInitial','$CsvFullName','$CsvMiddleName','$CsvLastName','$CsvFullNameF','$CsvMiddleNameF','$CsvLastNameF','$CsvDob','$CsvMobile','$CsvEmailId','$CsvPhotoPath','$CsvCategory','$CsvGender','$CsvAddress','$CsvPincode','$CsvAadhaar','$CfFacId','$CsvCgCode','$CsvCgId','$CsvLoginId','$CsvProfileStat','$CsvIsColgAppr','$CsvIsRelieved','$CsvLoginOtp','$CsvTeacherTyp','$CsvTInternal','$CsvTechType')";
                            $result=fexecute($sqlInsert);
                            $Insert++;
                        }
                    }
                    elseif($sel_tech==2)
                    {
                        $TId=get_val("select TId from TeacherProfile where TeacherId='$CsvTeacherId' limit 1","TId");
                        $ChkDup=get_val("select TeacherId from TeacherTaughtSub where  TId='$TId' and TeacherId='$CsvTeacherId' limit 1","TeacherId");
                        $chktechdata=get_val("select count(*) as cnt from TeacherProfile where TeacherId='$CsvTeacherId'","cnt");
                        if($ChkDup=='')
                        {
                           if($chktechdata > 0)
                            {
                                $sqlInsert = "INSERT INTO `TeacherTaughtSub`(`TId`, `TeacherId`, `CgId`, `CfFacId`, `CfCoId`, `CfCoLvlId`, `CfDeptId`, `CfBrId`, `CfExamId`, `CfSubId`, `DtFrom`, `DtTo`, `IsActive`, `ApproveStat`, `ApprovedBy`, `ApprovedOn`, `EntryBy`) VALUES ('$TId','$CsvTeacherId','$CsvCgId','$CfFacId','$CfCoId','$CsvCfCoLvlId','$CsvCfDeptId','$CfBrId','$CsvCfExamId','$CsvCfSubId','$CsvDtFrom','$CsvDtTo','$CsvIsActive','$CsvApproveStat','$CsvApprovedBy','$CsvApprovedOn','$CsvEntryBy')";
                                $result=fexecute($sqlInsert);
                                $Insert++;
                            }
                        }
                    }
                }
                else
                {
                    $IncompleteData++;
                }
            }
        }
        fclose($file_data);
        $target_path1=$path."/".$_FILES['stud_data_csv']['name']; 
        if (!file_exists($path)){   mkdir($path, 0777, true);} 
        move_uploaded_file($_FILES['stud_data_csv']['tmp_name'],$target_path1);

        if($sel_tech==2 )
        {
            if($chktechdata < 1)
            {
            echo "<b><font color='red'> Please Upload The TeacherProfile Data First...!<br></font></b>";
            }
        }
        if($Error!='0' and $Insert=='0')
        {
            echo "<b><font color='red'>Invalid Exam Code ---> ".implode(", ",$a)." Found. </font><font color='red'>$Duplicate Duplicate Records Found...!<br></font></b>";
        }
        elseif($Insert!='0' and $Error=='0')
        {
            echo "<b><font color='green'> $Insert Records Inserted Successfully. $Duplicate Duplicate Records Found...!<br></font></b>";
        }
        else 
        {
            if($sel_tech=='1'){$txt="Please Check Faculty Code.";}elseif($sel_tech=='2'){$txt="Please Check Faculty Code,Course Code,Branch Code";}
            echo "<b><font color='green'>$Insert Records Inserted Successfully. </font><br><font color='red'> $Duplicate Duplicate Records Found. </font><br><font color='red'>$IncompleteData Incomplete Records Found $txt</font></b>";
        }
    }
}?>