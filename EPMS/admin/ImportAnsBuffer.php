<?
$ShowHeader='1';
$ShowFooter='1';
require_once("../shared/shared_files.php");
if($_SESSION['CgId']!='')
{
    echo "<center><h3><font color='red'>This Module Is For University Login Only...!</font></h3></center>";
    exit();
}
?>
<html>
<head>
<script type="text/javascript">
$(document).ready(function (e) {
	$("#ImportAnsBuffer").on('submit',(function(e){
		e.preventDefault();
		$.ajax({
        	url: "ImportAnsBufferSave.php?spcl_value=SaveCsvData",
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
<form method="post" name="ImportAnsBuffer" id="ImportAnsBuffer" autocomplete="off" class="form-group" enctype="multipart/form-data">
    <div class="body_overlay"><div><img src="../images/loading11.gif" width="80px" height="80px"/></div></div>
    <div class="container-fluid">
        <div class="panel panel-default">
            <div class="panel-heading" style="padding-top:3px;padding-bottom:3px;"><strong>Import Answersheet Buffer Data</strong>
            </div>
            <div class="panel-body" style="background-color:#eeeeee;">
                <div class="row">
                    <div class="form-group col-md-2">
                        <label>Upload CSV</label>
                        <input type="file" name='AnsCsv' id='AnsCsv' class="form-control input-sm">
                    </div>
                    <div class="form-group col-md-2">
                        <div style="margin-top:25px;">  
                            <input class="btn btn-primary btn-sm" type="submit" name="btn_Upload" id="btn_Upload" value="Import Answersheet Data" onclick='' />
                        </div>
                    </div>
                    <div class="col-md-1">
                        <a href="univ_home.php"><input class="btn btn-danger btn-sm" type="button" name="btn_back" value="Back" style="margin-top:25px; width:100%;" /></a>
                    </div class="col-md-4" style="margin-top:25px;width:100%;">
						<font color='green'>CSV Format : Answersheet Serial No, Answersheet BNo, Examiner Barcode, Unique Barcode</font>
					<div>
					</div>
                </div>
            </div>
        </div>
        <div id="SaveMsg"></div>
    </div>
</form>
</body>
</html>