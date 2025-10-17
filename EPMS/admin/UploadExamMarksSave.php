<?
session_start();
$login_id = $_SESSION['login_id'];
date_default_timezone_set('Asia/Kolkata');
$TimeStamp = date('Y-m-d h:i:sa');
require_once("../shared/shared_files.php");
require_once("../shared/BarcodeFunctions.php");
extract($_POST);
if ($login_id == '') {
    $login_id = $HidLoginId;
}
$upload_date = $CurrentTime;

$ShowStudListFunc = 'ajax_combo3("UploadExamMarksSave.php","#UploadStudentData","#TdBranch","",".body_overlay","Course1")';

if ($_REQUEST['spcl_value'] == 'BtnSave') {
    $IpsAddress = $_SESSION['IpsAddress'];
    $MacAddress = $_SESSION['MacAddress'];
    $ExmSrNo = GetExmSrNo($ExmId);

    $Error = 0;
    $Insert = 0;
    $Duplicate = 0;
    $ArrAllowedFile = array("text/plain");

    $path = "../" . "DataUpload" . "/" . $upload_date;
    $name = $_FILES['stud_data_csv']['name'];
    $ext = strtolower(end(explode('.', $_FILES['stud_data_csv']['name'])));
    $type = $_FILES['stud_data_csv']['type'];
    $tmpName = $_FILES['stud_data_csv']['tmp_name'];
    $MimeTypeDoc = ChkFileExt($tmpName, $ArrAllowedFile);
    if ($MimeTypeDoc != '1') {
        new_alert('fa fa-warning', 'WARNING', 'Invalid File, Please Upload Only CSV File...!', 'Red', 'close', '', '', '', '');
?><script>
            $("#stud_data_csv").val("");
        </script><?php
                    exit();
                }
                if ($ext === 'csv') {
                    $row = 1;
                    $ProcessCounter = 0;
                    $file_data = fopen($tmpName, 'r');
                    while ($column = fgetcsv($file_data)) {
                        if ($row > 12 or PARAM_CONFIG_MODE == 'SSUHS') {
                            $RgNo = $column['2'];
                            $SeatNo = $column['3'];
                            $EndOfSeq = $column['4'];
                            $Barocde = $column['5'];

                            //if tilt is found then it should be removed for further processing
                            if (strpos($Barocde, '`') !== false) {
                                $Barocde = ltrim($Barocde, '`');
                            }

                            $Marks = $column['8'];
                            $InsideLoop = 'False';
                            if ($RgNo != '' and $SeatNo != '' and $Barocde != '' and $EndOfSeq != '' and $Marks != '') {
                                $ArrayOfStudInfo = decode($Barocde);
                                //function from BarcodeFunctions.php
                                $Lisence = $ArrayOfStudInfo[0];
                                //license key for CheckApp use only
                                $ExmInfo = $ArrayOfStudInfo[1];
                                //Examination Info Short Key from CtStuMarkMaster Table
                                $FormNo = $ArrayOfStudInfo[2];
                                //Student Form No from icrregnforms table
                                $PlTmplt = $ArrayOfStudInfo[3];
                                //PL Template Id for CheckApp use only

                                if ($ExmInfo != $OldExmInfo) {
                                    $OldExmInfo = $ExmInfo;
                                    $SqlCheckMarkMaster = "select SnNo, SnSrNo, ExmId, ExmSrNo, EmId, EsId, ChildEsId from CtStuMarkMaster where MarksId='$ExmInfo' limit 1";
                                    $ResCheckMarkMaster = fexecute($SqlCheckMarkMaster);
                                    $DataCheckMarkMaster = farray_fetch($ResCheckMarkMaster);
                                    extract($DataCheckMarkMaster);

                                    $GroupMasters = GroupDetails($SnNo, $ExmId, $ExmSrNo, $EmId);
                                    $ArrayOfSubIntExtId = SubjectIntExtId($EmId, 'E');
                                }


                                $ArrayChildEsId = array_filter(explode('|', $ChildEsId));
                                $Index = sizeof($ArrayChildEsId);
                                $EndOfSeq = $ArrayChildEsId[$Index];

                                $SqlStudDetails = "select EfCgId, AfId, EfId, EfRollNo, EfRgId from ExamForms where EfFormNo='$FormNo' and SnNo='$SnNo' and ExmId='$ExmId' and EfEmId='$EmId' limit 1";
                                $ResStudDetails = fexecute($SqlStudDetails);
                                $DataStudDetails = farray_fetch($ResStudDetails);
                                extract($DataStudDetails);

                                if ($EsPassMarks == '' and $EsMaxMarks == '' and $EndOfSeq != $OldEndOfSeq) {
                                    $OldEndOfSeq = $EndOfSeq;
                                    $SqlExamSub = "select EsPassMarks, EsMaxMarks, EsConfig from ExamSub where EsId='$EndOfSeq' limit 1";
                                    $ResExamSub = fexecute($SqlExamSub);
                                    $GetExamSub = farray_fetch($ResExamSub);
                                    extract($GetExamSub);
                                    $DecodedEsConfig = json_decode($EsConfig);
                                    $DontMarkFailIfAbsent = $DecodedEsConfig[0]->DontMarkFailIfAbsent;
                                }

                                if ($DontMarkFailIfAbsent == 1 and $Marks == 'AB') {
                                    $Marks = "0";
                                }
                                if ($Marks == 'AB') {
                                    $Marks = '-11.11';
                                    $InsideLoop = 'True';
                                } elseif ($Marks == 'NA') {
                                    $Marks = '-12';
                                    $InsideLoop = 'True';
                                } elseif ($Marks == 'UF') {
                                    $Marks = '-13';
                                    $InsideLoop = 'True';
                                }

                                // MAmta
                                // check session for marks entry
                                //if ($row == 13) 
                                {
                                    $CurrentDate = date('Y-m-d');
                                    // echo "<pre>"; print_r($ArrayChildEsId);
                                    $SubIdInOrEx = $ArrayChildEsId[2];
                                    $CheckPartType = $PEsThPr = get_val("select EsThPr from ExamSub where EsId='$SubIdInOrEx' limit 1", "EsThPr");
                                    if ($CheckPartType == 'IN') {

                                        if (SESSION_CALENDAR == "True") {
                                            DataEntryStat($ExmId, $EmId, "6", $CurrentDate, $ExtraParam, "0", "Internal Marks Entry Date Is Closed...!");
                                        }
                                    } elseif ($CheckPartType != 'IN' and $CheckPartType != "") {
                                        if (PARAM_CONFIG_MODE == "MGM") {
                                            if (SESSION_CALENDAR == "True" and $HEsThPr != "PR") {
                                                DataEntryStat($ExmId, $EmId, "7", $CurrentDate, $ExtraParam, "0", "External Marks Entry Date Is Closed...!");
                                            }
                                        } else {
                                            if (SESSION_CALENDAR == "True") {
                                                DataEntryStat($ExmId, $EmId, "7", $CurrentDate, $ExtraParam, "0", "External Marks Entry Date Is Closed...!");
                                            }
                                        }
                                    }
                                }

                                // MAmta
                                if ($EsMaxMarks < $Marks and $Marks >= 0) {
                                    echo "<br>Pr No : " . $EfRgId . "--->" . "Marks_Obtained_Should_Be_Less_Than_" . $EsMaxMarks;
                                } elseif ($Marks < 0 and $InsideLoop != 'True') {
                                    echo "<br>Pr No : " . $EfRgId . "--->" . "Marks_Obtained_Should_Be_Greater_Than_Zero";
                                } else {
                                    if ($EsPassMarks > $Marks) {
                                        $PassFailStat = '0';
                                    } else {
                                        $PassFailStat = '1';
                                    }

                                    date_default_timezone_set('Asia/Kolkata');
                                    $TimeStamp = date('Y-m-d h:i:sa');

                                    $FinalMarks = $Marks;
                                    if ($EsPassMarks > $FinalMarks) {
                                        $PassFailStat = '0';
                                    } else {
                                        $PassFailStat = '1';
                                    }
                                    
                                    //Function To Insert Student Marks...
                                    $ResInsCtStuMarkEntry = InsertMarks($SnNo, $SnSrNo, $ExmId, $ExmSrNo, $EmId, $EsId, $ChildEsId, $ChildSeq, $EfCgId, $EfRgId, $AfId, $EfId, $FinalMarks, $EsPassMarks, $EsMaxMarks, $Grace, $PassFailStat, '-1', $TimeStamp, '', '', 'Y', '', $IpsAddress, $MacAddress);
                                    MarksCalculation($SnNo, $SnSrNo, $ExmId, $ExmSrNo, $EmId, $EsId, $EndOfSeq, $ChildEsId, $EfRgId, $AfId, $EfId, $EfCgId, $CurrentTime, '-1', $GroupMasters, 'I', $ArrayOfSubIntExtId);

                                    //Additional Function To Insert CSV Student Marks to New Table CtStuBettermentMarksTable...
                                    $GetSqlCheckBarcodeDupl = get_val("select Barcode from CtStuBettermentMarksTable where Barcode='$Barocde' order by Id desc limit 1", "Barcode");
                                    if ($GetSqlCheckBarcodeDupl == '') {
                                        $InsCtStuBettermentMarksTable = "insert into `CtStuBettermentMarksTable`(`ExmId`, `EmId`, `Barcode`, `PrNo`, `SeatNo`, `UniqueKey1`, `UniqueKey2`, `PassingMarks`, `TotalMarks`, `ObtainedMarks`, `CollegeCode`, `E1Marks`, `EntryTime`, `EntryUser`, `IpAddress`,`MacAddress`) VALUES ('$ExmId', '$EmId','$Barocde', '$RgNo', '$SeatNo','$EndOfSeq','$Barocde','$EsPassMarks','$EsMaxMarks','$Marks','$EfCgId', '$Marks', '$TimeStamp', '$login_id', '$IpsAddress','$MacAddress')";
                                        $ResInsCtStuBettermentMarksTable = fexecute($InsCtStuBettermentMarksTable);
                                    } else {
                                        $UpdCtStuBettermentMarksTable = "update `CtStuBettermentMarksTable` set EmId='$EmId', ExmId='$ExmId', PrNo='$RgNo', SeatNo='$SeatNo', UniqueKey1='$EndOfSeq',UniqueKey2='$Barocde', PassingMarks='$EsPassMarks', TotalMarks='$EsMaxMarks', ObtainedMarks='$Marks', CollegeCode='$EfCgId', E1Marks='$Marks',  EntryUser='$login_id', EntryTime='$TimeStamp', IpAddress='$IpsAddress', MacAddress='$MacAddress' where Barcode='$GetSqlCheckBarcodeDupl' limit 1";
                                        $ResUpdCtStuBettermentMarksTable = fexecute($UpdCtStuBettermentMarksTable);
                                    }
                                    //End of Additional Function To Insert CSV Student Marks to New Table CtStuBettermentMarksTable...

                                    echo "<br>Pr No : " . $EfRgId . "--->" . "Marks_Uploaded_Successfully";
                                    $ProcessCounter++;

                                    $LogString = array("Table" => "CtStuMarksMaster", "Counter" => $ProcessCounter, "ExmId" => $ExmId, "EmId" => $EmId, "RgNo" => $RgNo, "EsId" => $EsId, "ChildEsId" => $ChildEsId, "ChildSeq" => $ChildSeq, "Marks" => $Marks, "TimeStamp" => $TimeStamp);
                                    $LogFileName = "MarksEntryLogs.txt";
                                    $Module = "MarksEntryCounter";
                                    CreateErrorLog($LogFileName, $Module, $LogString);
                                }
                            }
                        }
                        $row++;
                    }

                    fclose($file_data);
                    $target_path1 = $path . "/" . $_FILES['stud_data_csv']['name'];
                    if (!file_exists($path)) {
                        mkdir($path, 0777, true);
                    }
                    move_uploaded_file($_FILES['stud_data_csv']['tmp_name'], $target_path1);
                } elseif ($ext != 'csv') {
                    new_alert('fa fa-warning', 'Warning', "Please Upload CSV File Only...!", 'Red', 'close', '', '', '', '');
                    exit();
                }
            }
                    ?>