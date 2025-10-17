<?
$ShowHeader='1';
$ShowFooter='1';
require_once("../shared/shared_files.php");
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
        padding:5px !important;
    }
	.body_overlay {background-color: rgba(0, 0, 0, 0.6);z-index: 999;position: fixed;left: 0;top: 0;width: 100%;height: 100%;width: 100%;height: 100%;display: none;}
	.body_overlay div {position:absolute;left:50%;top:50%;margin-top:-32px;margin-left:-32px;}
</style>
<script type="text/javascript">
$(document).ready(function (e) {
    $("#AnswersheetDetail").on('submit',(function(e){
        e.preventDefault();
        if (!$("input:radio[name='dataof']").is(":checked")) { alert('Please Select Search In...!'); return false; }
        $.ajax({
            url: "AnsSheetDetailSave.php?spcl_value=ViewBarcode",
            type: "POST",
            data:  new FormData(this),
            beforeSend: function() {
                $('.body_overlay').show();
            },
            contentType: false,
            processData:false,
            success: function(response) {
                $('.body_overlay').hide();
                $('#ShowData').html(response);
            }           
        });
    }));
});
</script>
</head>
<body>
<form method="post" name="AnswersheetDetail" id="AnswersheetDetail" autocomplete="off" class="form-group">
    <div class="body_overlay"><div><img src="../images/loading11.gif" width="80px" height="80px"/></div></div>
    <div class="container-fluid">
        <div class="panel panel-default">
            <div class="panel-heading" style="padding-top:3px;padding-bottom:3px;"><strong>View Answersheet Details</strong></div>
            <div class="panel-body" style="background-color:#eeeeee;">
                <div class="row">

                    <div class="form-group col-md-3" style="margin-top: 15px;width: 17%;">
                        <input type="radio" name="dataof" value="AnsData">&nbsp;Search In Answersheet Data <br>
                        <input type="radio" name="dataof" value="BufferData">&nbsp;Search In Buffer Data
                    </div>
                	<div class="form-group col-md-4">
                		<label>Enter Barcode/Top Barcode/Answersheet Sr.No./Batch No. <span style="color: red;">*</span></label>
                		<input class="form-control" type="password" name="Barcode" id="Barcode"/>
                	</div>
                    <div class="form-group col-md-1">
                        <input class="btn btn-primary btn-sm" type="button" name="ViewBarcodeDetail" id="ViewBarcodeDetail" value="View" style="margin-top:25px; width:100%;" onclick='return ajax_combo3("AnsSheetDetailSave.php","#AnswersheetDetail","#ShowData","",".body_overlay","ViewBarcode");'/>
                    </div>
                    <div class="form-group col-md-1" id="DivBackBtn">
                        <a href="univ_home.php"><input class="btn btn-danger btn-sm" type="button" name="btn_back" value="Back" style="margin-top:25px; width:100%;" /></a>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <div id="ShowData">
    </div>
</form>
</body>
</html>