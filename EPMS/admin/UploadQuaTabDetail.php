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
	$("#UploadQualiData").on('submit',(function(e){
		e.preventDefault();
		$.ajax({
        	url: "UploadQuaTabDetailSave.php?spcl_value=BtnSave",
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
<form method="post" name="UploadQualiData" id="UploadQualiData" autocomplete="off" class="form-group" enctype="multipart/form-data">
    <div class="body_overlay"><div><img src="../images/loading11.gif" width="80px" height="80px"/></div></div>
    <div class="container-fluid">
        <div class="panel panel-default">
            <div class="panel-heading" style="padding-top:3px;padding-bottom:3px;">
            	<strong>Upload Qualification Detail</strong>
            </div>
            <div class="panel-body" style="background-color:#eeeeee;">
                <div class="row">
                    <div class="form-group col-md-2">
                        <? select_session("1","","","","form-control input-sm",$disabled,'return ajax_combo3("UploadQuaTabDetailSave.php","#UploadQualiData","#Res","",".body_overlay","Session");'); ?>
                    </div>
                    <div class="form-group col-md-2" id="TdFaculty">
                        <? select_faculty("","1","","","form-control input-sm",$disabled,'ajax_combo3("UploadQuaTabDetailSave.php","#UploadQualiData","#TdCourse","",".body_overlay","Faculty")'); ?>
                    </div>

                    <div class="form-group col-md-2" id="TdCourse">
                        <? select_course("","1","0","","form-control input-sm",$disabled,'ajax_combo3("UploadQuaTabDetailSave.php","#UploadQualiData","#TdBranch","",".body_overlay","Course")'); ?>
                    </div>
                    <div class="form-group col-md-2" id="TdBranch">
                        <? select_branch("1","0","","form-control input-sm",$disabled,'','ajax_combo3("UploadQuaTabDetailSave.php","#UploadQualiData","#DivExam","",".body_overlay","Branch")'); ?>
                    </div>
                    <div class="form-group col-md-2 col-sm-12">
                        <label style="padding-left:0;" class="control-label" for="textinput">Exam</label>
                        <div id="DivExam">
                            <? 
                                select_exam("1","","","form-control input-sm",$disabled," and EmId in (select EmId from Exams where CfCoId='$sel_course' and CfBrId='$sel_branch' and EntryStat='1')",'ajax_combo3("UploadQuaTabDetailSave.php","#UploadQualiData","#SaveMsg","",".body_overlay","Exam");',$label,"","1");
                            ?>
                        </div>
                    </div>
                    <div class="col-md-1" style="margin-top:24px;">

                        <a href="QualiConfigTemplate.php?data=$select_session"  id="TemplateBtn" class="btn btn-primary btn-sm" style="border-radius: 0;" disabled="disabled">Qualification Template</a>
                    </div>
                </div>
            </div>
            
        </div>
        <div class="panel panel-default">
            <div class="panel-body" style="background-color:#eeeeee;">
                <div class="row">
                    
                    <div class="form-group col-md-2">
                        <label>Upload File</label>
                        <input type="file" name="Qualification_csv" id="Qualification_csv" class="form-control input-sm">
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
        <br>
		<div id="show1"></div>
		<span id="error"></span>
        <div id="Res" class="table_responsive abc">
        </div>
        <div id="SaveMsg"></div>
    </div>
</form>
<script type="text/javascript">
    $(".chosen").chosen();
</script>
</body>
</html>