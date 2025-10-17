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
        	url: "UploadCetMarksDataSave.php?spcl_value=BtnSave",
			type: "POST",
			data:  new FormData(this),
			beforeSend: function() {
				$('.body_overlay').show();
			},
			contentType: false,
    	    processData:false,
			success: function(response) {
				$('.body_overlay').hide();
				ajax_combo3('UploadCetMarksData.php','#UploadStudentData','','#error','.body_overlay','BtnSave');
				$('#show1').html(response);
			}	        
	   	});
	}));
});

function ToExcl()
{
    document.getElementById("UploadStudentData").target = "_blank";
    document.UploadStudentData.action = "UploadStudentDataXsl.php";
    document.UploadStudentData.submit();
}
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
<form method="post" name="UploadStudentData" id="UploadStudentData" autocomplete="off" class="form-group" enctype="multipart/form-data">
    <div class="body_overlay"><div><img src="../images/loading11.gif" width="80px" height="80px"/></div></div>
    <div class="container-fluid">
        <div class="panel panel-default">
            <div class="panel-heading" style="padding-top:3px;padding-bottom:3px;"><strong>Upload CET Marks Data</strong>
                <!--  <button name="Entexcl" id="Entexcl" title="Excel" onclick='ToExcl();' style="float: right;background-color: #ececec; border: #ededed;"><i class="fa fa-file-excel-o" aria-hidden="true" style="color:green; height: 15px; font-size: 18px; float: right;"></i></button> -->
            </div>
            <div class="panel-body " style="background-color:#eeeeee;">
                <div class="col-md-12">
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
                    <!-- <div class="col-md-6" style="margin-top:24px; float: right;">
                        <label>Click here to Download Sample Marks Upload File Template</label>
                        <button name="Entexcl" id="Entexcl" title="Excel" onclick='ToExcl();' style="background-color: #fff; border: #ededed;"><i class="fa fa-file-excel-o" aria-hidden="true" style="color:green; height: 15px; font-size: 18px; float: right;"></i></button>
                    </div> -->
                </div>
                <div class="col-md-12">
                   <div style="margin-top:-40px; float: right;">
                        <label>Click here to Download Sample Marks Upload File Template</label>
                        <button name="Entexcl" id="Entexcl" title="Excel" onclick='ToExcl();' style="background-color: #fff; border: #ededed;"><i class="fa fa-file-excel-o" aria-hidden="true" style="color:green; height: 15px; font-size: 18px; float: right;"></i></button>
                    </div>
                </div>
            </div>
        </div>
        <div>
            <b>CSV File Format</b> <font color='red'><b>*</b></font> : Student Roll No. | Marks Obtained
        </div>
        <br>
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