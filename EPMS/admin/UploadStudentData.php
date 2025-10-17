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
	$("#UploadStudentData").on('submit',(function(e){
		e.preventDefault();
		$.ajax({
        	url: "UploadStudentDataSave.php?spcl_value=BtnSave",
			type: "POST",
			data:  new FormData(this),
			beforeSend: function() {
				$('.body_overlay').show();
			},
			contentType: false,
    	    processData:false,
			success: function(response) {
				$('.body_overlay').hide();
				ajax_combo3('UploadStudentData.php','#UploadStudentData','','#error','.body_overlay','BtnSave');

                //$('#error').html(response);
				$('#show1').html(response);
			}	        
	   	});
	}));
});
</script>
<style type="text/css">
    table thead tr 
    {
        background-color:#d8d6d4;
    }
    table thead th 
    {
        font-size:16px;
        padding:5px !important;
    }
    table tbody td 
    {
        font-size:13px;
        padding:5px !important;
        font-weight: bold;
    }
	.body_overlay {background-color: rgba(0, 0, 0, 0.6);z-index: 999;position: fixed;left: 0;top: 0;width: 100%;height: 100%;width: 100%;height: 100%;display: none;}
	.body_overlay div {position:absolute;left:50%;top:50%;margin-top:-32px;margin-left:-32px;}
    .text-danger
    {
        color: red !important;
    }
</style>
</head>
<body>
<form method="post" name="UploadStudentData" id="UploadStudentData" autocomplete="off" class="form-group" enctype="multipart/form-data">
    <div class="body_overlay"><div><img src="../images/loading11.gif" width="80px" height="80px"/></div></div>
    <div class="container-fluid">
        <div class="panel panel-default">
            <div class="panel-heading" style="padding-top:3px;padding-bottom:3px;"><strong>Upload Student Data</strong></div>
            <div class="panel-body" style="background-color:#eeeeee;">
                <div class="row">
                    <div class="form-group col-md-2">
                        <? select_session("0","","","","form-control input-sm",$disabled,'return ajax_combo3("UploadStudentDataSave.php","#UploadStudentData","#TdFaculty","",".body_overlay","Session");'); ?>
                    </div>
                    <div class="form-group col-md-2">
                        <label>Upload File</label>
                        <input type="file" name="stud_data_csv" id="stud_data_csv" class="form-control input-sm">
	                </div>
					<div class="col-md-1" id="SaveBtn" style="margin-top:24px;">
                        <input class="btn btn-primary btn-sm" type="submit" name="btn_save" id="btn_save" onclick="return BtnSave();"  value="Upload" style="width:100%;" />
                    </div>
					<div class="col-md-1" style="margin-top:24px;">
						<input type="button" name="btn_cancel" value="Back" onclick="window.location.assign('univ_home.php');" class="btn btn-danger btn-sm" style="width:100%;" />
					</div>
                </div>
            </div>
        </div>
        <div>
            <b>CSV File Format</b> <font color='red'><b>*</b></font> : FirstName | FatherName | MotherName | LastName | PRNo | Gender (M/F) | Date of Birth (DD-MM-YYYY) | CourseCode | BranchCode | ExamCode | AdmissionCate (R /  L/ P) | CollegeCode | Appearing Subject Code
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