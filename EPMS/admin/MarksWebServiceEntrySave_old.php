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
if ($_REQUEST['spcl_value'] == 'GenLog') {
    $IpsAddress = $_SESSION['IpsAddress'];
    $MacAddress = $_SESSION['MacAddress'];

    //Log Entry in ManualMarksEntryLog Table
    $logStatus = ($jsStatus == 'True') ? 'Pass' : 'Fail';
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