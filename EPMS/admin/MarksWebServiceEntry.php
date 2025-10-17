<?
//http://localhost:81/edpsnew/admin/MarksWebServiceEntry.php
$ShowHeader = '1';
$ShowFooter = '1';
require_once("../shared/shared_files.php");
$_SESSION['IpsAddress'] = getUserIP();
$_SESSION['MacAddress'] = GetMacAddress();
$UsrRoleId = $_SESSION['UsrRoleId'];
$login_id = $_SESSION['login_id'];
$uname = $_SESSION['uname'];

// only allow this much College user paramsc@123, capinchargesbs, bscbio@123, mscbio@123, Medicine, CAPNM, NMCAP
if (($uname != 'paramsc@123' && $uname != 'capinchargesbs' && $uname != 'bscbio@123' && $uname != 'mscbio@123' && $uname != 'Medicine' && $uname != 'CAPNM' && $uname != 'NMCAP') && $UsrRoleId != 'R2') {
    // Only available for Faculty user & College user with some limitation
    echo "<center style='color:red;'>Dear User, You Are Not Authorized To Access This Menu...!</center>";
    die();
}
if ($UsrRoleId != 'R2' && $UsrRoleId != 'R1') {
    // Only available for Faculty user & Faculty user with some limitation
    echo "<center style='color:red;'>You Are Not Authorized To Access This Menu...!</center>";
    die();
}
?>

<html>

<head>
    <link rel="stylesheet" href="../css/styles.css">
    <script src="../js/jquery.min.js"></script>
    <script src="../js/bootstrap.min.js"></script>

    <script type="text/javascript">
        $(document).ready(function(e) {
            $("#UploadWebServiceData").on('submit', (function(e) {
                e.preventDefault();
                $.ajax({
                    url: "MarksWebServiceEntrySave.php?spcl_value=BtnSave",
                    type: "POST",
                    data: new FormData(this),
                    beforeSend: function() {
                        $('.body_overlay').show();
                    },
                    contentType: false,
                    processData: false,
                    success: function(response) {
                        $('.body_overlay').hide();
                        $('#show1').html(response);
                    }
                });
            }));


        });

        function BtnUpload() {
            let evalType = $("#evalType").val();
            let upload_excel_data = $("#upload_excel_data")[0].files[0];

            // Create FormData object
            let formData = new FormData();
            formData.append('evalType', evalType);
            formData.append('upload_excel_data', upload_excel_data);

            $.ajax({
                url: "MarksWebServiceEntrySave.php?spcl_value=BtnUpload",
                type: "POST",
                data: formData,  
                processData: false,
                contentType: false,
                beforeSend: function() {
                    $('.body_overlay').show();
                },
                success: function(response) {
                    $('.body_overlay').hide();
                    $('#show1').html(response);
                }
            });
        };

        // function BtnOneTimeBestOfAll() {
        //     $.ajax({
        //         url: "MarksWebServiceEntrySave.php?spcl_value=BtnOneTimeBestOfAll",
        //         type: "POST",
        //         beforeSend: function() {
        //             $('.body_overlay').show();
        //         },
        //         contentType: false,
        //         processData: false,
        //         success: function(response) {
        //             $('.body_overlay').hide();
        //             $('#show1').html(response);
        //         }
        //     });
        // }
        function BtnGenBestOfAll() {
            $.ajax({
                url: "MarksWebServiceEntrySave.php?spcl_value=BtnGenBestOfAll",
                type: "POST",
                beforeSend: function() {
                    $('.body_overlay').show();
                },
                contentType: false,
                processData: false,
                success: function(response) {
                    $('.body_overlay').hide();
                    $('#show1').html(response);
                }
            });
        };

        function ToPdf() {
            document.getElementById("UploadWebServiceData").target = "_blank";
            document.UploadWebServiceData.action = "MarksWebServiceEntryPdf.php";
            document.UploadWebServiceData.submit();
        }
    </script>

    <style type="text/css">
        table thead tr {
            background-color: #d8d6d4;
        }

        table thead th {
            font-size: 12px;
            padding: 3px !important;
            padding-left: 05px !important;
        }

        table tbody td {
            font-size: 12px;
            padding: 2px !important;
            padding-left: 05px !important;
        }

        .body_overlay {
            background-color: rgba(0, 0, 0, 0.6);
            z-index: 999;
            position: fixed;
            left: 0;
            top: 0;
            width: 100%;
            height: 100%;
            width: 100%;
            height: 100%;
            display: none;
        }

        .body_overlay div {
            position: absolute;
            left: 50%;
            top: 50%;
            margin-top: -32px;
            margin-left: -32px;
        }
    </style>
</head>

<body>
    <form method="post" name="UploadWebServiceData" id="UploadWebServiceData" autocomplete="off" class="form-group" enctype="multipart/form-data">
        <div class="body_overlay">
            <div><img src="../images/loading11.gif" width="80px" height="80px" /></div>
        </div>
        <div class="container-fluid">
            <div class="panel panel-default">
                <div class="panel-heading" style="padding-top:3px;padding-bottom:3px;"><strong>Web Service Marks
                        Entry </strong>
                    <font color='red'> ( **Note: Please Enter 'AB' For Mark As Absent )</font>
                </div>
                <div class="panel-body " style="background-color:#eeeeee;">
                    <div class="col-md-12">
                        <div class="form-group col-md-2">
                            <label>Scanned Barcode <span style="color:red">*</span></label>
                            <input type="text" name="barCode" id="barCode" maxlength='12' class="form-control input-sm" placeholder="Enter Barcode (AlphaNumeric Only)" required>
                        </div>
                        <div class="form-group col-md-2">
                            <label>Enter Marks <span style="color:red">*</span></label>
                            <input type="text" name="enteredMarks" id="enteredMarks" maxlength='4' placeholder="Enter Marks (Number / AB Only)" class="form-control input-sm" required>
                        </div>
                        <div class="form-group col-md-2">
                            <label>Evaluator Type<span style="color:red">*</span></label>
                            <?
                            if ($UsrRoleId == 'R1') {
                                $condition = "and CdCode = '1E'";
                            } else {
                                $condition = "and CdCode != '4E'";
                            }
                            $sql_s = "select CdCode, CdDesc from " . TABLE_CODES . " where CdType = 'EVALCRIT' $condition order by CdSeq"; ?>
                            <select name="evalType" id="evalType" class="form-control input-sm" required="required">
                                <option value="">Select</option>
                                <?
                                global $conn;
                                $result1 = $conn->query($sql_s);
                                while ($orow1 = $result1->fetch_assoc()) {
                                    print_r($orow1);
                                    $a1 = $orow1['CdCode'];
                                    $a2 = $orow1['CdDesc'];
                                    $a2 = ($a2 == '1 Evaluation' ? 'CORRECTION' : ($a2 == '2 Evaluation' ? 'MODERATION' : ($a2 == '3 Evaluation' ? 'RE-EVALUATION' : null)));
                                ?>
                                    <option value="<?= $a1; ?>" <?
                                                                if ($selectedval == $a1) { ?> selected <? } ?>><?= $a2; ?></option>
                                <? } ?>
                            </select>
                        </div>
                        <input type="hidden" name="jsStatus" id="jsStatus" class="form-control input-sm" />
                        <input type="hidden" name="barCodeExcel" id="barCodeExcel" class="form-control input-sm" />
                        <input type="hidden" name="jsStatusExcel" id="jsStatusExcel" class="form-control input-sm" />
                        <input type="hidden" name="enteredMarksExcel" id="enteredMarksExcel" class="form-control input-sm" />
                        <div class="col-md-1" id="SaveBtn" style="margin-top:24px;">
                            <input class="btn btn-primary btn-sm" type="submit" name="btn_save" id="btn_save" onclick="return BtnSave();" value="Save" style="width:90%;" />
                        </div>
                        <div class="col-md-1" style="margin-top:24px;">
                            <input type="button" name="btn_cancel" value="Back" onclick="window.location.assign('univ_home.php');" class="btn btn-danger btn-sm" style="width:100%;" />
                        </div>
                        <div class="col-md-1" style="margin-top:-14px;">
                            <button name="ShowRpt" id="ShowRpt" onclick="ToPdf();" style="float: right;background-color: #ececec; border: #ededed;"><i class="fa fa-file-pdf-o" aria-hidden="true" title="Generate PDF" style="color:red; height: 15px; font-size: 20px; float: right;"></i></button>
                            <!-- </div> -->
                            <!-- Generate Best Marks Result and One Time Activity Button Code -->
                            <!-- <div class="col-md-1" style="margin-top:40px;" align="right">
                            <input class="btn btn-info btn-sm" type="button" name="btn_one_time_activity_all" id="btn_one_time_activity_all" onclick="return BtnOneTimeBestOfAll();" value="OneTime" style="width:90%;" />
                        </div> -->
                            <!-- <div class="col-md-1" style="margin-top:40px;" align="right"> -->
                            <br><br><br>
                            <input class="btn btn-success btn-sm" type="button" name="btn_gen_best_of_all" id="btn_gen_best_of_all" onclick="return BtnGenBestOfAll();" value="GenBest" style="width:100%;" />
                        </div>
                        <!-- End of Generate Best Marks Result and One Time Activity Button Code -->

                        <div class="col-md-2" style="margin-top:10px;" align="left">
                            <label>Upload File (<i>
                                    <font color='red'>Excel</font>
                                </i>)</label>
                            <input type="file" name="upload_excel_data" id="upload_excel_data" class="form-control input-sm">
                        </div>
                        <div class="col-md-1" id="SaveBtn" style="margin-top:34px;">
                            <input class="btn btn-primary btn-sm" type="button" name="btn_upload" id="btn_upload" onclick="return BtnUpload();" value="Upload" style="width:100%;" />
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div id="show1"></div>
        <span id="error"></span>
        <div id="MarksUploadedList" class="table_responsive abc">
            <h5><b>Barcode Processed:- </b></h5>
            <? $count = 0; ?>
            <table id="myTable" class="table table-hover">
                <thead>
                    <tr>
                        <th style="text-align:center;">Sr No.</th>
                        <th style="text-align:left;">Type</th>
                        <th style="text-align:left;">Barcode</th>
                        <th style="text-align:center;">Marks</th>
                        <th style="text-align:center;">EvalType</th>
                        <th style="text-align:center;">Entry Time</th>
                        <th style="text-align:center;">Status</th>
                    </tr>
                </thead>
                <tbody>
                    <?
                    $SqlGetEntry = "select log_type, barcode, marks, eval_type, entry_time, status from ManualMarksEntryLog order by id desc limit 2000";
                    $ResSqlGetEntry = fexecute($SqlGetEntry);
                    $Counter = 1;
                    while ($GetEntry = farray_fetch($ResSqlGetEntry)) {
                        extract($GetEntry);
                    ?>
                        <tr>
                            <td style="text-align:center;"><? echo ++$Counters; ?></td>
                            <td style="text-align:left;"><? echo $log_type; ?></td>
                            <td style="text-align:left;"><? echo $barcode; ?></td>
                            <td style="text-align:center;"><? echo $marks; ?></td>
                            <td style="text-align:center;"><? echo $eval_type; ?></td>
                            <td style="text-align:center;"><? echo $entry_time; ?></td>
                            <td style="text-align:center;"><? echo $status == 'Pass' ? 'Valid' : 'Invalid'; ?></td>
                        </tr>
                    <?
                        $count++;
                    }
                    if ($count == 0) {
                    ?>
                        <tr>
                            <td style="text-align:center;color:red" colspan="7">No Manual Entry Records Found...!</td>
                        </tr>
                    <?
                    }
                    ?>
                </tbody>
            </table>
        </div>
        </div>
    </form>
</body>

</html>