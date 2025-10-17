<?php
$ShowHeader='1';
$ShowFooter='1';
require_once("../shared/shared_files.php");
?>
<html>
<head>
<link rel="stylesheet" href="../css/styles.css">
<script src="../jquery_confirm/dist/jquery-confirm.min.js"></script>
<script src="../js/choosen.js"></script>
<style type="text/css">
    table{
        font-weight:bold;
    }
    table thead tr {
		/* background-color:#f2eab8; */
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
    table, td, th {
        border: 1px solid black;
    }
    table {
        width: 100%;
        border-collapse: collapse;
        background-color:#ebebeb;
    }
	.body_overlay {background-color: rgba(0, 0, 0, 0.6);z-index: 999;position: fixed;left: 0;top: 0;width: 100%;height: 100%;width: 100%;height: 100%;display: none;}
	.body_overlay div {position:absolute;left:50%;top:50%;margin-top:-32px;margin-left:-32px;}
</style>
</head>
<body>
<form method="post" name="TrackPrn" id="TrackPrn" autocomplete="off" class="form-group">
<div class="body_overlay"><div><img src="../images/loading11.gif" width="80px" height="80px"/></div></div>
<div class="container-fluid">
    <div class="panel panel-default">
        <div class="panel-heading" style="padding-top:3px;padding-bottom:3px;">
            <div class="row">
                <div class="form-group col-md-12" style="margin-bottom:0px;">
                    <strong>Track PRN</strong>
                </div>
            </div>
        </div>
        <div class="panel-body" style="background-color:#eeeeee;">
            <div class="row">
                <div class="form-group col-md-2">
                    <label>Enter PRN<font color='red'> *</font></label>
                    <input type="text" name="SearchPrn" id="SearchPrn" class="form-control input-sm">
                </div>
                <div class="col-md-1">
                    <a onclick='ajax_combo3("TrackPrnHistorySave.php","#TrackPrn","#response","",".body_overlay","SearchPrn")'><input class="btn btn-primary btn-sm" type="button" name="btn_back" value="View" style="margin-top:25px; width:100%;" /></a>
                </div>
                <div class="col-md-1">
                    <a href="univ_home.php"><input class="btn btn-danger btn-sm" type="button" name="btn_back" value="Back" style="margin-top:25px; width:100%;" /></a>
                </div>
            </div>
        </div>
    </div>
</div>
<div id="response">
</div>
<div id="Migrate">
</div>
<input type="hidden" name='Mode' id='Mode' value='<?php echo $_GET['Mode']; ?>'>
<?php
    if($_GET['DataInfo']!=''){
        $PrnToTrack=base64_decode($_GET['DataInfo']);
        ?>
        <script>
            setTimeout($("#SearchPrn").val("<?php echo $PrnToTrack; ?>"), 200);
            setTimeout(ajax_combo3("TrackPrnHistorySave.php","#TrackPrn","#response","",".body_overlay","SearchPrn"), 500);
        </script>
        <?php
    }
?>
</form>
</body>
</html>