<?
$ShowHeader='1';
$ShowFooter='1';
require_once("../shared/shared_files.php");
$CgId=$_SESSION['CgId'];
$CfFcId=$_SESSION['CfFcId'];
// echo '<pre>';
// print_r($_SESSION);
?>
<html>
<head>
<link rel="stylesheet" href="../css/styles.css">
<script src="../js/choosen.js"></script>
<script type="text/javascript">



$(document).ready(function (e) {
	$("#UploadStudentAttend").on('submit',(function(e){
		e.preventDefault();
		$.ajax({
        	url: "UploadStuAttendSave.php?spcl_value=BtnSave",
			type: "POST",
			data:  new FormData(this),
			beforeSend: function() {
				$('.body_overlay').show();
			},
			contentType: false,
    	    processData:false,
			success: function(response) {
				$('.body_overlay').hide();
				ajax_combo3('UploadStuAttendSave.php','#UploadStudentAttend','','#error','.body_overlay','BtnSave');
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
    .text-success, .text-warning, .text-danger, .text-info
    {
        font-weight: bolder !important;
    }
	.body_overlay {background-color: rgba(0, 0, 0, 0.6);z-index: 999;position: fixed;left: 0;top: 0;width: 100%;height: 100%;width: 100%;height: 100%;display: none;}
	.body_overlay div {position:absolute;left:50%;top:50%;margin-top:-32px;margin-left:-32px;}
</style>
</head>
<body>
<form method="post" name="UploadStudentAttend" id="UploadStudentAttend" autocomplete="off" class="form-group" enctype="multipart/form-data">
    <div class="body_overlay">
        <div>
            <img src="../images/loading11.gif" width="80px" height="80px"/>
        </div>
    </div>
    <div class="container-fluid">
        <div class="panel panel-default">
            <div class="panel-heading" 
            style="padding-top:3px;padding-bottom:3px;">
                <strong>Upload Student Attendance </strong>
          <!--       <font color='red'> ( **Note: Please Enter AB To Mark As Absent )</font> -->
            </div>
            <div class="panel-body " style="background-color:#eeeeee;">
                <div class="col-md-12">
                    <div class="form-group col-md-2">
                        <label>Upload File</label>
                        <input type="file" name="stud_attend_csv" id="stud_attend_csv" class="form-control input-sm">
	                </div>

				<div class="col-md-1" id="SaveBtn" style="margin-top:24px;">
                    <input class="btn btn-primary btn-sm" type="submit" name="btn_save" id="btn_save"  value="Upload" style="width:100%;" />
                </div>
					<div class="col-md-1" style="margin-top:24px;">
						<input type="button" name="btn_cancel" value="Back" onclick="window.location.assign('univ_home.php');" class="btn btn-danger btn-sm" style="width:100%;" />
					</div>
                </div>
            </div>
        </div>
		<div id="show1"></div>
		  <span id="error"></span>
            <div id="StudentList" class="table_responsive abc">
            </div>
        <div id="SaveMsg"></div>	 
    </div>
</form>
<script type="text/javascript">
    $(".chosen").chosen();
</script>


</body>
</html>