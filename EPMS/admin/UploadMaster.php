<?
$ShowHeader='1';
$ShowFooter='1';
require_once("../shared/shared_files.php");
?>
<html>
<head>
<link rel="stylesheet" href="../css/styles.css">
<!-- 05/02/2020 included -->
<link rel="stylesheet" href="../jquery_confirm/dist/jquery-confirm.min.css">
<script src="../jquery_confirm/dist/jquery-confirm.min.js"></script>
<!-- 05/02/2020 included-->

<script src="../js/choosen.js"></script>
<script type="text/javascript">
    $(document).ready(function (e) {
        $("#UploadMaster").on('submit',(function(e){
            e.preventDefault();
            // alert("<? echo $PhpPage; ?>");
            $.ajax({
                url: "UploadMasterSave.php?spcl_value=BtnSave",
                type: "POST",
                data:  new FormData(this),
                beforeSend: function() {
                    $('.body_overlay').show();
                },
                contentType: false,
                processData:false,
                success: function(response) {
                    $('.body_overlay').hide();
                    $('#show1').html(response);
                }           
            });
        }));
    });
</script>
<style type="text/css">
    table thead tr {
        background-color:#d8d6d4;
    }
    table thead th {
        font-size:14px;
        padding:5px !important;
    }
    table tbody td {
        font-size:12px;
        padding:4px !important;
        padding-left:05px !important;
    }
	.body_overlay {background-color: rgba(0, 0, 0, 0.6);z-index: 999;position: fixed;left: 0;top: 0;width: 100%;height: 100%;width: 100%;height: 100%;display: none;}
	.body_overlay div {position:absolute;left:50%;top:50%;margin-top:-32px;margin-left:-32px;}
    .template{
        float: right;text-decoration: none;color: green;
    }
</style>
</head>
<body>
<form method="post" name="UploadMaster" id="UploadMaster" autocomplete="off" class="form-group" enctype="multipart/form-data">
    <div class="body_overlay">
        <div>
            <img src="../images/loading11.gif" width="80px" height="80px"/>
        </div>
    </div>
    <div class="container-fluid">
        <div class="panel panel-default">
            <div class="panel-heading" 
            style="padding-top:3px;padding-bottom:3px;">
                <strong>Upload Master Data</strong>
                <a href="#" class="template"><strong>Download Template</strong></a>
            </div>
            <div class="panel-body " style="background-color:#eeeeee;">
                <div class="col-md-12">
                	<div class="form-group col-md-2">
                        <label>Select Master</label>
                        <?php 
                        //echo COLLEGE_MASTER_MODE;
                            SelectCodes("","1","form-control input-sm","ImportMaster",'ajax_combo3("UploadMasterSave.php","#UploadMaster","#DivResponse","",".body_overlay","MasterUpload");',$compl,"","ImportData"); 
                         ?>
	                </div>
                    <div class="form-group col-md-2">
                        <label>Upload File</label>
                        <input type="file" name="MasterUpload" id="MasterUpload" class="form-control input-sm">
	                </div>

				<div class="col-md-1" id="SaveBtn" style="margin-top:24px;">
                    <input class="btn btn-primary btn-sm" type="submit" name="btn_save" id="btn_save" value="Upload" style="width:100%;" />
                </div>
					<div class="col-md-1" style="margin-top:24px;">
						<input type="button" name="btn_cancel" value="Back" onclick="window.location.assign('univ_home.php');" class="btn btn-danger btn-sm" style="width:100%;" />
					</div>
                </div>
            </div>
        </div>
		<div id="show1"></div>
		<div id="DivResponse"></div>
    </div>
</form>
</body>
</html>