<?
$ShowHeader='1';
$ShowFooter='1';
require_once("../shared/shared_files.php");
$CgId=$_SESSION['CgId'];
$CfFcId=$_SESSION['CfFcId'];
?>
<html>
<head>
<link rel="stylesheet" href="../css/styles.css">
<script src="../js/choosen.js"></script>
<script type="text/javascript">
$(document).ready(function (e) {
	$("#UploadTabStuData").on('submit',(function(e){
		e.preventDefault();
		$.ajax({
        	url: "UploadTabStuDataSave.php?spcl_value=BtnSave",
			type: "POST",
			data:  new FormData(this),
			beforeSend: function() {
				$('.body_overlay').show();
			},
			contentType: false,
    	    processData:false,
			success: function(response) {
				$('.body_overlay').hide();
                //$('#error').html(response);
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
        font-size:12px;
        padding:3px !important;
        padding-left:05px !important;
    }
    table tbody td {
        font-size:12px;
        padding:2px !important;
        padding-left:05px !important;
    }
	.body_overlay {background-color: rgba(0, 0, 0, 0.6);z-index: 999;position: fixed;left: 0;top: 0;width: 100%;height: 100%;width: 100%;height: 100%;display: none;}
	.body_overlay div {position:absolute;left:50%;top:50%;margin-top:-32px;margin-left:-32px;}
</style>
</head>
<body>
<form method="post" name="UploadTabStuData" id="UploadTabStuData" autocomplete="off" class="form-group" enctype="multipart/form-data">
    <div class="body_overlay"><div><img src="../images/loading11.gif" width="80px" height="80px"/></div></div>
    <div class="container-fluid">
        <div class="panel panel-default">
            <div class="panel-heading" style="padding-top:3px;padding-bottom:3px;">
                <strong>Upload Tab Based Student Data</strong>
                <a href="UploadTabStuDataTemplate.php" style="float: right;text-decoration: none;color: blue;">
                    <strong>Download Template</strong>
                </a>
                <a href="MastersTemplate.php" style="float: right;text-decoration: none;color: green;"><strong>Download Masters Template</strong> |&nbsp;
                </a>
            </div>
            <div class="panel-body" style="background-color:#eeeeee;">
                <div class="row">
                    <div class="form-group col-md-2">
                        <? select_session("0","1","","","form-control input-sm",$disabled,'return ajax_combo3("UploadTabStuDataSave.php","#UploadTabStuData","#TdFaculty","",".body_overlay","Session");'); ?>
                    </div>
                    <div class="form-group col-md-2">
                        <label>Upload File</label>
                        <input type="file" name="StudentData" id="StudentData" class="form-control input-sm">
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
        <br>
		<div id="show1"></div>
		<span id="error"></span>
        <div id="StudentList" class="table_responsive abc">
        </div>
        <div id="SaveMsg"></div>
        <input type="hidden" name="EndOfSeq" id="EndOfSeq" value="" /> 		 
    </div>
</form>
<script type="text/javascript">
    $(".chosen").chosen();
</script>
</body>
</html>