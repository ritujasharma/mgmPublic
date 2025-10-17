<?
$ShowHeader='1';
$ShowFooter='1';
require_once("../shared/shared_files.php");
$CfFcId=$_SESSION['CfFcId'];

?>
<html>
<head>
<link rel="stylesheet" href="../css/styles.css">
<script src="../js/choosen.js"></script>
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
<script type="text/javascript">
$(document).ready(function (e) {
	$("#LateralBackDataUpload").on('submit',(function(e){
		e.preventDefault();
		$.ajax({
        	url: "LateralBackDataUploadSave.php?spcl_value=UploadBackData",
			type: "POST",
			data:  new FormData(this),
			beforeSend: function() {
				$('.body_overlay').show();
			},
			contentType: false,
    	    processData:false,
			success: function(response) {
				$('.body_overlay').hide();
				$('#ResponseDiv').html(response);
			}	        
	   	});
	}));
});
</script>
</head>
<body>
<form method="post" name="LateralBackDataUpload" id="LateralBackDataUpload" autocomplete="off" class="form-group">
    <div class="body_overlay"><div><img src="../images/loading11.gif" width="80px" height="80px"/></div></div>
    <div class="container-fluid">
        <div class="panel panel-default">
            <div class="panel-heading" style="padding-top:3px;padding-bottom:3px;">
                <div class="row">
                    <div class="form-group col-md-12" style="margin-bottom:0px;">
                        <strong>Lateral Student Back Data Upload</strong>
                        <font color='red' style='weight:bold;float:right;'><sup></sup>Important Note : Kindly upload only <b>PASSED</b> candidates.</font>
                    </div>
                </div>
            </div>
            <div class="panel-body" style="background-color:#eeeeee;">
                <div class="row">
                    <div class="form-group col-md-2" id="TdFaculty">
                        <? select_faculty("","1","","","form-control input-sm",$disabled,'ajax_combo3("LateralBackDataUploadSave.php","#LateralBackDataUpload","#TdCourse","",".body_overlay","Faculty")','','','','1'); ?>
                    </div>
                    <div class="form-group col-md-2" id="TdCourse">
                        <? select_course("","1","0","","form-control input-sm",$disabled,$ShowStudListFunc,'','','','1'); ?>
                    </div>
                    <div class="form-group col-md-2" id="TdBranch">
                        <? select_branch("1","0","","form-control input-sm",$disabled,'','ajax_combo3("LateralBackDataUploadSave.php","#LateralBackDataUpload","#TdExam","",".body_overlay","Branch")','','1'); ?>
                    </div>
                    <div class="form-group col-md-2" id="TdExam">
                        <? select_exam("0","0","","form-control input-sm",$disabled,'','ajax_combo3("ExmFormStatSave.php","#ExmFormStat","#TdWrkFlw","",".body_overlay","TdWrkFlw")','','','','1'); ?>
                    </div>
                    <div class="form-group col-md-2">
                        <label>Upload CSV File<font color='red'><sup>*</sup></font></label>
                        <input type="file" name="stud_data_csv" id="stud_data_csv" class="form-control input-sm">
	                </div>
                    <div class="col-md-1" id="SaveBtn" style="margin-top:24px;">
                        <input class="btn btn-primary btn-sm" type="submit" name="btn_save" id="btn_save" onclick="return BtnSave();"  value="Upload" style="width:100%;" />
                    </div>
                    <div class="col-md-1">
                     <a href="univ_home.php"><input class="btn btn-danger btn-sm" type="button" name="btn_back" value="Back" style="margin-top:22px; width:100%;" /></a>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <div class="container-fluid">
        <b>
        <font color='green'>CSV File Format : PR No.<font color='red'><sup>*</sup></font> | Roll No. | Obtained Marks | Total Marks | Percentage | Total Credits | EGP | SGPI<font color='red'><sup>*</sup></font> | Grade Point </font>
        <font color='red'>( * Indicates Compulsory )</font>
        </b>
    </div>
    <div class="container-fluid" id="ResponseDiv" style="margin-top:20px;"></div>
</form>
</body>
</html>