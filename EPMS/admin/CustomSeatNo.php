<?
$ShowHeader='1';
$ShowFooter='1';
require_once("../shared/shared_files.php");
$CfFcId=$_SESSION['CfFcId'];
?>
<html>
<head>
<script>
$(document).ready(function (e) {
	$("#CustomSeatNo").on('submit',(function(e){
		e.preventDefault();
		$.ajax({
        	url: "CustomSeatNoSave.php?spcl_value=SaveCustomSeat",
			type: "POST",
			data:  new FormData(this),
			beforeSend: function() {
				$('.body_overlay').show();
			},
			contentType: false,
    	    processData:false,
			success: function(response) {
				$('.body_overlay').hide();
				$('#SaveMsg').html(response);
			}	        
	   	});
	}));
});

function ToExcel()
{
    document.getElementById("CustomSeatNo").target = "_blank";
    document.CustomSeatNo.action = "CustomSeatNoExcel.php";
    document.CustomSeatNo.submit();
}
</script>
<style type="text/css">
table tr tr {
    background-color:#d8d6d4;
}
table thead tr th
{
    text-align: center;
}
table tr th {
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
<form method="post" name="CustomSeatNo" id="CustomSeatNo" autocomplete="off" class="form-group">
    <div class="body_overlay"><div><img src="../images/loading11.gif" width="80px" height="80px"/></div></div>
    <div class="container-fluid">
        <div class="panel panel-default">
            <div class="panel-heading" style="padding-top:3px;padding-bottom:3px;"><strong>Customized Seat No. Generation ( For KKSU )</strong>
            </div>
            <div class="panel-body" style="background-color:#eeeeee;">
                <div class="row">
                    <div class="form-group col-md-2">
                        <? select_session("1","","","","form-control input-sm",$disabled,'return ajax_combo3("CustomSeatNoSave.php","#CustomSeatNo","#TdExmName","",".body_overlay","Session");'); ?>
                    </div>

                    <div class="form-group col-md-2" id="TdExmName">
                        <? select_exm_def("1",$required,$size,"form-control input-sm",$disabled,$condition,'ajax_combo3("CustomSeatNoSave.php","#CustomSeatNo","#TdFaculty","",".body_overlay","ExamName")'); ?>
                    </div>

                    <div class="form-group col-md-2" id="TdFaculty">
                        <? select_faculty("","1","","","form-control input-sm",$disabled,'ajax_combo3("CustomSeatNoSave.php","#CustomSeatNo","#SaveMsg","",".body_overlay","Faculty")'); ?>
                    </div>

                    <div class="form-group col-md-2">
                        <div style="margin-top:25px;">  
                            <input class="btn btn-primary btn-sm" type="button" name="btn_Stud_file" id="btn_Stud_file" value="Download Student Data" onclick='ToExcel();' style="width:100%;display:none;"/>
                        </div>
                    </div>

                    <div class="form-group col-md-2">
                        <label>Upload CSV</label>
                        <input type="file" name='stud_data_csv' id='stud_data_csv' class="form-control input-sm">
                    </div>

                    <div class="form-group col-md-1">
                        <div style="margin-top:25px;">  
                            <input class="btn btn-primary btn-sm" type="submit" name="btn_Upload" id="btn_Upload" value="Upload File" onclick='' style="width:100%;"/>
                        </div>
                    </div>
                    <div class="col-md-1">
                        <a href="univ_home.php"><input class="btn btn-danger btn-sm" type="button" name="btn_back" value="Back" style="margin-top:25px; width:100%;" /></a>
                    </div>
                </div>
            </div>
        </div>
        <div id="SaveMsg"></div>
    </div>
</form>
</body>
</html>