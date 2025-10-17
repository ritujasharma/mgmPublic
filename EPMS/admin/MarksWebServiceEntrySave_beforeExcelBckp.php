<?
session_start();
$login_id = $_SESSION['login_id'];
$UsrRoleId = $_SESSION['UsrRoleId'];
$uname = $_SESSION['uname'];
date_default_timezone_set('Asia/Kolkata');
// only allow this much College user paramsc@123, capinchargesbs, bscbio@123, mscbio@123, Medicine, CAPNM, NMCAP
if (($uname != 'paramsc@123' && $uname != 'capinchargesbs' && $uname != 'bscbio@123' && $uname != 'mscbio@123' && $uname != 'Medicine' && $uname != 'CAPNM' && $uname != 'NMCAP') && $UsrRoleId != 'R2') {
    // Only available for Faculty user & College user with some limitation
    echo "<center style='color:red;'>Dear User, You Are Not Authorized To Access This Menu...!</center>";
    die();
}
if ($UsrRoleId != 'R2' && $UsrRoleId != 'R1') {
    // Only available for Faculty user & Faculty user with some limitation
    echo "<center style='color:red;'>You Are Not Authorized To Perform this Activity...!</center>";
    die();
}

$CurrentDateTime = date('Y-m-d h:i:sa');
if ($login_id == '') {
    $login_id = $HidLoginId;
}
$upload_date_time = $CurrentDateTime;

require_once("../shared/shared_files.php");
require_once("../shared/BarcodeFunctions.php");

extract($_POST);
$barCode = str_replace(' ', '', strtoupper($_POST['barCode']));
$enteredMarks = strtoupper($_POST['enteredMarks']);
$evalType = $_POST['evalType'];
$jsStatus = $_REQUEST['jsStatus'];
$evalType = ($evalType == '1E' ? 'E1' : ($evalType == '2E' ? 'E2' : ($evalType == '3E' ? 'E3' : ($evalType == '4E' ? 'E4' : null))));

if ($_REQUEST['spcl_value'] == 'BtnSave') {
    //Validation("Start!");
    if (!ctype_alnum($barCode)) {
        new_alert('fa fa-warning', 'Warning', "Please Enter Alpha Numeric Text Only.<br>Barcode is not an alphanumeric string...!", 'Red', 'close', '', '', '', '');
?>
        <script>
            $("#barCode").val("");
        </script>
    <?
        exit();
    }

    $enteredMarksType = '';
    if (preg_match('/[A-Za-z]/', $enteredMarks) && !preg_match('/[!@$&$#$%^*()+=\-\[\]\';,.\/{}|":<>?~\\\\]/', $enteredMarks)) {
        $enteredMarksType = 'letter';
    } elseif (preg_match('/^[0-9]*(\.[0-9]{0,2})?$/', $enteredMarks) && !preg_match('/[!@$&$#$%^*()+=\-\[\]\';,\/{}|":<>?~\\\\]/', $enteredMarks)) {
        $enteredMarksType = 'number';
    }
    if ($enteredMarks == "AB" || ($enteredMarks >= 0 && $enteredMarksType == 'number')) { //&& $enteredMarks <= 300 
        if ($evalType == '' || $evalType == null) {
            new_alert('fa fa-warning', 'Warning', "Please Select Proper Eval Type...!", 'Red', 'close', '', '', '', '');
            exit();
        }
    } else {
        new_alert('fa fa-warning', 'WARNING', 'Please Enter Numeric Marks Only.<br>-Minus Marks is Not Allowed<br>-More Than 2 Decimal is not Allowed...!', 'Red', 'close', '', '', '', '');
    ?>
        <script>
            $("#enteredMarks").val("");
        </script>
    <?
        exit();
    }
    //Validation("Done!");

    //Ajax Script to send data to WebService API Asynchronously
    ?>
    <script type="text/javascript">
        $('#btn_save').addClass("disabled");
        $('#btn_save').val('Submitting...');
        // AJAX request
        var barCode = "<?= $barCode ?>";
        var enteredMarks = "<?= $enteredMarks ?>";
        var evalType = "<?= $evalType ?>";
        $.ajax({
            url: '../shared/MarksWebService.php',
            type: 'POST',
            data: {
                AuthKey: 'ReactToPhpHandshake',
                Barcode: barCode,
                Marks: enteredMarks,
                EvalType: evalType
            },
            success: function(response) {
                var responseObject = JSON.parse(response);
                let status = responseObject[0];
                let message = responseObject[6];
                let result = (status == 'False') ? '*Error' : '*Success';
                $.alert({
                    icon: 'fa fa-success',
                    title: "Response from API...!",
                    content: "*Status - " + status + ", " + result + " - " + message + ".",
                    type: 'green',
                    typeAnimated: true,
                    buttons: {
                        'Done': function() {
                            ajax_combo3(
                                "MarksWebServiceEntrySave.php",
                                '#UploadWebServiceData',
                                '',
                                '#error',
                                '.body_overlay',
                                "GenLog"
                            );
                            location.reload();
                        }
                    }
                });
                $("#btn_save").removeClass("disabled");
                $('#btn_save').val('Save');
                $('#jsStatus').val(status);
            },
            error: function(xhr, status, error) {
                var errorObject = JSON.parse(error);
                $.alert({
                    icon: 'fa fa-warning',
                    title: "Some Error Occurred in Sending to API...!",
                    content: errorObject,
                    type: 'green',
                    typeAnimated: true,
                });
                $("#btn_save").removeClass("disabled");
                $('#btn_save').val('Save');
                $('#jsStatus').val(status);
            }
        });
    </script>
    <?
}

//Generate One Time Activity For Best of All Marks and Push them to API ManualMarksEntryLog Table
if ($_REQUEST['spcl_value'] == 'BtnOneTimeBestOfAll') {
    echo "BtnOneTimeBestOfAll";
}
//Generate Best of All Marks into Central Table and Push them to API ManualMarksEntryLog Table
if ($_REQUEST['spcl_value'] == 'BtnGenBestOfAll') {
    //Find Best Marks with last Eval Query
    //SELECT barcode, SUBSTRING_INDEX(GROUP_CONCAT(eval_type ORDER BY id DESC), ',', 5) AS all_eval_type, SUBSTRING_INDEX(GROUP_CONCAT(marks ORDER BY id DESC), ',', 5) AS all_eval_marks, MAX(CONVERT(marks, SIGNED)) AS best_marks, MAX(CASE WHEN eval_type = 'E3' THEN 'E3' WHEN eval_type = 'E2' THEN 'E2' WHEN eval_type = 'E1' THEN 'E1' END) AS last_eval FROM ManualMarksEntryLog where status = 'Pass' GROUP BY barcode ORDER BY `all_eval_type` DESC

    // SELECT Barcode, CASE WHEN E1Marks IS NOT NULL AND (E1Marks >= E2Marks OR E2Marks IS NULL) AND (E1Marks >= E3Marks OR E3Marks IS NULL) THEN 'E1Marks' WHEN E2Marks IS NOT NULL AND (E2Marks >= E1Marks OR E1Marks IS NULL) AND (E2Marks >= E3Marks OR E3Marks IS NULL) THEN 'E2Marks' WHEN E3Marks IS NOT NULL AND (E3Marks >= E1Marks OR E1Marks IS NULL) AND (E3Marks >= E2Marks OR E2Marks IS NULL) THEN 'E3Marks' END AS Max_Column_Name, GREATEST(COALESCE(E1Marks, 0), COALESCE(E2Marks, 0), COALESCE(E3Marks, 0)) AS Max_Value FROM CtStuBettermentMarksTable
    $SqlGetBestMarksLog = "SELECT Barcode, CASE WHEN E1Marks IS NOT NULL AND (E1Marks >= E2Marks OR E2Marks IS NULL) AND (E1Marks >= E3Marks OR E3Marks IS NULL) THEN 'E1Marks' WHEN E2Marks IS NOT NULL AND (E2Marks >= E1Marks OR E1Marks IS NULL) AND (E2Marks >= E3Marks OR E3Marks IS NULL) THEN 'E2Marks' WHEN E3Marks IS NOT NULL AND (E3Marks >= E1Marks OR E1Marks IS NULL) AND (E3Marks >= E2Marks OR E2Marks IS NULL) THEN 'E3Marks' END AS Max_Column_Name, GREATEST(COALESCE(E1Marks, 0), COALESCE(E2Marks, 0), COALESCE(E3Marks, 0)) AS Max_Value FROM CtStuBettermentMarksTable";
    $ResSqlGetBestMarksLog = fexecute($SqlGetBestMarksLog);

    while ($GetBestMarksLog = mysqli_fetch_array($ResSqlGetBestMarksLog)) {
        $TempBestMarksArr = array();
        $TempBestMarksArr['barcode'] = $GetBestMarksLog['Barcode'];
        $TempBestMarksArr['best_marks'] = $GetBestMarksLog['Max_Value'];
        $TempBestMarksArr['last_eval'] = $GetBestMarksLog['Max_Column_Name'];
        $FinalBestMarksArr[] = $TempBestMarksArr;
    }
    // print_r($FinalBestMarksArr);

    foreach ($FinalBestMarksArr as $index => $BestMarks) {
        echo "Barcode => " . $BestMarks['barcode'] . " , " . "Best Marks => " . $BestMarks['best_marks'] . " , " . "Final Evaluation => " . $BestMarks['last_eval'] . "<br>";
        $barCode = $BestMarks['barcode'];
        $enteredMarks = $BestMarks['best_marks'];
        $evalType = $BestMarks['last_eval'];
        $evalType = ($evalType == 'E1Marks' ? 'E1' : ($evalType == 'E2Marks' ? 'E2' : ($evalType == 'E3Marks' ? 'E3' : '')));

        // Addition Entry of Final Marks in Central Table
        $UpdCtStuBettermentMarksTable = "update `CtStuBettermentMarksTable` set FinalMarks='$enteredMarks', EntryUser='$login_id', EntryTime='$TimeStamp', IpAddress='$IpsAddress', MacAddress='$MacAddress' where Barcode='$barCode' limit 1";
        $ResUpdCtStuBettermentFinalMarksTable = fexecute($UpdCtStuBettermentMarksTable);
        //Ajax Script to send data to WebService API Asynchronously
    ?>
        <script type="text/javascript">
            $('#btn_gen_best_of_all').addClass("btn_gen_best_of_all");
            $('#btn_gen_best_of_all').val('Generating...');
            // AJAX request
            var barCode = "<?= $barCode ?>";
            var enteredMarks = "<?= $enteredMarks ?>";
            var evalType = "<?= $evalType ?>";
            $.ajax({
                url: '../shared/MarksWebService.php',
                type: 'POST',
                data: {
                    AuthKey: 'ReactToPhpHandshake',
                    Barcode: barCode,
                    Marks: enteredMarks,
                    EvalType: evalType
                },
                success: function(response) {
                    var responseObject = JSON.parse(response);
                    let status = responseObject[0];
                    let message = responseObject[6];
                    let result = (status == 'False') ? '*Error' : '*Success';
                    $.alert({
                        icon: 'fa fa-success',
                        title: "Generate Response from API...!",
                        content: "*Status - " + status + ", " + result + " - " + message + ".",
                        type: 'green',
                        typeAnimated: true,
                    });
                    $("#btn_gen_best_of_all").removeClass("disabled");
                    $('#btn_gen_best_of_all').val('GenBest');
                    $('#jsStatus').val(status);
                },
                error: function(xhr, status, error) {
                    var errorObject = JSON.parse(error);
                    $.alert({
                        icon: 'fa fa-warning',
                        title: "Some Error Occurred in Sending to API...!",
                        content: errorObject,
                        type: 'green',
                        typeAnimated: true,
                    });
                    $("#btn_gen_best_of_all").removeClass("disabled");
                    $('#btn_gen_best_of_all').val('GenBest');
                }
            });
        </script>
    <?

        // Generate log of the Generated Barcode with Best Marks Push to API
        $IpsAddress = $_SESSION['IpsAddress'];
        $MacAddress = $_SESSION['MacAddress'];

        //Log Entry For Generated Data for Best Marks in ManualMarksEntryLog Table
        $logStatus = 'Pass';
        $SqlInsertMarksLog = "Insert into `ManualMarksEntryLog` (`log_type`, `barcode`, `marks`, `eval_type`, `entry_by`, `entry_time`, `status`, `ip_address`, `mac_address`)
    VALUES ('Generate', '$barCode', '$enteredMarks', '$evalType', '$login_id', '$CurrentDateTime', '$logStatus', '$IpsAddress', '$MacAddress')";
        if ($ResInsertMarksLog = fexecute($SqlInsertMarksLog)) {
            $Status = "Success";
            $Message = "Log Query Executed";
        } else {
            $Status = "Error";
            $Message = "Log Query Failed";
        }
        $Color = $Status == 'Success' ? 'Green' : 'Red';
        new_alert("fa fa-$Status", "$Status", "$Message...!", "$Color", 'close', '', '', '', '');
    }
    ?>
    <script type="text/javascript">
        setTimeout(location.reload(), 5000);
    </script>
<?
}

//Generate Log Entry in ManualMarksEntryLog Table
if ($_REQUEST['spcl_value'] == 'GenLog') {
    $IpsAddress = $_SESSION['IpsAddress'];
    $MacAddress = $_SESSION['MacAddress'];
    $TimeStamp = date('Y-m-d h:i:sa');
    //Log Entry in ManualMarksEntryLog Table
    $logStatus = ($jsStatus == 'True') ? 'Pass' : 'Fail';

    //Additional Function To Insert Student Marks to New Table CtStuBettermentMarksTable with Barcode Marks and Eval...
    if ($jsStatus == 'True') {
        $GetSqlCheckBarcodeDupl = get_val("select Barcode from CtStuBettermentMarksTable where Barcode='$barCode' order by Id desc limit 1", "Barcode");
        $evalColumn = ($evalType == 'E1' ? 'E1Marks' : ($evalType == 'E2' ? 'E2Marks' : ($evalType == 'E3' ? 'E3Marks' : '')));
        if ($GetSqlCheckBarcodeDupl == '') {
            $InsCtStuBettermentMarksTable = "insert into `CtStuBettermentMarksTable`(`Barcode`, `$evalColumn`, `EntryTime`, `EntryUser`, `IpAddress`,`MacAddress`) VALUES ('$barCode', '$enteredMarks', '$TimeStamp', '$login_id', '$IpsAddress','$MacAddress')";
            $ResInsCtStuBettermentMarksTable = fexecute($InsCtStuBettermentMarksTable);
        } else {
            $UpdCtStuBettermentMarksTable = "update `CtStuBettermentMarksTable` set $evalColumn='$enteredMarks', EntryUser='$login_id', EntryTime='$TimeStamp', IpAddress='$IpsAddress', MacAddress='$MacAddress' where Barcode='$GetSqlCheckBarcodeDupl' limit 1";
            $ResUpdCtStuBettermentMarksTable = fexecute($UpdCtStuBettermentMarksTable);
        }
    }
    //End of Additional Function To Insert CSV Student Marks to New Table CtStuBettermentMarksTable...

    $SqlInsertMarksLog = "Insert into `ManualMarksEntryLog` (`log_type`, `barcode`, `marks`, `eval_type`, `entry_by`, `entry_time`, `status`, `ip_address`, `mac_address`)
        VALUES ('Upload', '$barCode', '$enteredMarks', '$evalType', '$login_id', '$CurrentDateTime', '$logStatus', '$IpsAddress', '$MacAddress')";
    if ($ResInsertMarksLog = fexecute($SqlInsertMarksLog)) {
        $Status = "Success";
        $Message = "Log Query Executed";
    } else {
        $Status = "WARNING";
        $Message = "Log Query Failed";
    }
    $Color = $Status == 'Success' ? 'Green' : 'Red';
    new_alert("fa fa-$Status", "$Status", "$Message...!", "$Color", 'close', '', '', '', '');
}
?>