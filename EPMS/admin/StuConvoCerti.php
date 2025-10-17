<?php
$ShowHeader='1';
$ShowFooter='1';
require_once("../shared/shared_files.php");
// ini_set('display_errors', 1); ini_set('display_startup_errors', 1); error_reporting(E_ALL);
$StuType = 'standalone';
// $StuType = CONVO_CERTI;

$ArrOfStuFormNo = $_SESSION['ArrOfStuFormNo'];
$ArrOfStuUniqId = $_SESSION['ArrOfStuUniqId'];
$ArrOfStuRgNo = $_SESSION['ArrOfStuRgNo'];
$ArrOfStuAcadCgId = $_SESSION['ArrOfStuAcadCgId'];
$ArrOfStuAcadFacId = $_SESSION['ArrOfStuAcadFacId'];
$ArrOfStuAcadCoId = $_SESSION['ArrOfStuAcadCoId'];
$ArrOfStuAcadEmId = $_SESSION['ArrOfStuAcadEmId'];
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
    a { text-decoration: none !important; }

	.body_overlay {background-color: rgba(0, 0, 0, 0.6);z-index: 999;position: fixed;left: 0;top: 0;width: 100%;height: 100%;width: 100%;height: 100%;display: none;}
	.body_overlay div {position:absolute;left:50%;top:50%;margin-top:-32px;margin-left:-32px;}
</style>
</head>
<body>
<form method="post" name="ConvoApplication" id="ConvoApplication" autocomplete="off" class="form-group" enctype="multipart/form-data">
    <div class="body_overlay"><div><img src="../images/loading11.gif" width="80px" height="80px"/></div></div>
    <div class="container-fluid">
        <div class="panel panel-default">
            <div class="panel-heading" style="padding-top:3px;padding-bottom:3px;">
                <div class="row">
                    <div class="col-md-10">
                        <strong>Apply For Convocation Certificate</strong>
                    </div>
                </div>
            </div>
            
            <div class="panel-body" style="background-color:#eeeeee;">
				<div class="row" id="ShowTbl">
					<div class="col-md-12">
						<?php require_once("StuConvoCertiTbl.php"); ?>
					</div>
				</div>

                <div class="row">
		            <div class="form-group col-md-1">
		                <div style="margin-top:25px;">
		                    <button style="width:100%;" class="btn btn-danger btn-sm" type="button" name="BtnBack" onclick="window.location.assign('<?php echo 'stu_home.php';?>');">Back</button>
		                </div>
		            </div>
                </div>
            </div>
        </div>
        <div id="ajax_response"></div>
        <div id="PaymentMsg"></div>
    </div>
</form>
<script>
</script>
</body>
</html>