<?php
$ShowHeader='1';
$ShowFooter='1';
require("../shared/shared_files.php");
$login_id=$_SESSION['login_id'];
$sturoleid=$_SESSION['sturoleid'];
$RgNo=$_SESSION['RgNo'];
$UniqId=$_SESSION['uniq_id'];
$getPRN = get_val("SELECT StuRgNo FROM TabStuPersonal WHERE StuUniqId='$UniqId' limit 1","StuRgNo");
$getPaymentStat = get_val("SELECT PaymentId FROM PaymentResponse WHERE UniqId='$UniqId' and PaymentStat='1' limit 1","PaymentId");
?>
<html>
<head>
    <style type="text/css">
        table thead tr {
            background-color:#d8d6d4;
        }
        table thead th {
            font-size:12px;
            padding:3px !important;
            padding-left:05px !important;
        }
        table tbody td {
            font-size:12px;
            padding:2px !important;
            padding-left:05px !important;
        }
        .text-red{ color: red; }
        .text-green{ color: green; }
        .body_overlay {background-color: rgba(0, 0, 0, 0.6);z-index: 999;position: fixed;left: 0;top: 0;width: 100%;height: 100%;width: 100%;height: 100%;display: none;}
        .body_overlay div {position:absolute;left:50%;top:50%;margin-top:-32px;margin-left:-32px;}
    </style>
</head>
<body>
    <?php if($getPaymentStat != ''){?>
        <form method="post" name="CorrForm" id="CorrForm" enctype="multipart/form-data" autocomplete="off">
            <div class="body_overlay"><div><img src="../images/loading11.gif" width="80px" height="80px"/></div></div>
            <div class="container-fluid">
                <div class="panel panel-default">
                    <div class="panel-heading" style="padding-top:3px;padding-bottom:3px;">
                        <div class="row">
                            <div class="form-group col-md-12" style="margin-bottom:0px;">
                                <strong>Apply For Profile Correction</strong>
                            </div>
                        </div>
                    </div>
                    <div class="panel-body" style="background-color:#eeeeee;">
                        <div class="row">
                            <?php  if ($_SESSION['uniq_id'] == '') { ?>
                                <div class="form-group col-md-2">
                                    <?php  select_session("1","","","","form-control input-sm",$disabled,'ajax_combo3("StuCorrReqSave.php","#CorrForm","#ShowList","",".body_overlay","Show");',"1"); ?>
                                </div>
                            <?php  } ?>
                            <div class="form-group col-md-2">
                                <?php  SelectCodes($condition,"1","form-control input-sm","CorrReqMode",'ajax_combo3("StuCorrReqSave.php","#CorrForm","#ShowList","",".body_overlay","Show");',"1","Request For ","CORR_REQ","");?>
                            </div>
                            <?php  if ($_SESSION['uniq_id'] == '') { ?>
                                <div class="form-group col-md-2">
                                    <label>PRNo. / EnrollNo</label>
                                    <input type="text" name="StuPRN" id="StuPRN" class="form-control input-sm">
                                </div>
                            <?php  } ?>
                            <div class="form-group col-md-1">
                                <input type="button" name="btnsave" id="btnsave" class="btn btn-primary" onclick='ajax_combo3("StuCorrReqSave.php","#CorrForm", "#ShowList", "", ".body_overlay", "ShowCoList")' style="margin-top: 20px;width:100%;" value="Search">
                            </div>
                            <div class="form-group col-md-1">
                                <?php  if ($_SESSION['uniq_id'] == '') { ?>
                                    <a href="univ_home.php" name="backbtn" id="backbtn" class="btn btn-danger" style="border-radius: 1px; margin-top: 20px;width:100%;">Back</a>
                                <?php  } else{?>
                                    <a href="stu_home.php" name="backbtn" id="backbtn" class="btn btn-danger" style="border-radius: 1px; margin-top: 20px;width:100%;">Back</a>
                                <?php } ?>
                            </div>
                        </div>
                    </div>
                </div>
                <div id="ShowList" class="abc"></div>
            </div>
        </form>
    <?php } else{?>
        <p style="text-align: center;">Only those student are allowed whose PRN is generated.</p>
    <?php } ?>
</body>
</html>