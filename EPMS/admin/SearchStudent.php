<?
$ShowHeader='1';
$ShowFooter='1';
require_once("../shared/shared_files.php");
?>
<html>
<head>
  <meta name="viewport" content="width=device-width, initial-scale=1.0">

<style type="text/css">
	.body_overlay {background-color: rgba(0, 0, 0, 0.6);z-index: 999;position: fixed;left: 0;top: 0;width: 100%;height: 100%;width: 100%;height: 100%;display: none;}
	.body_overlay div {position:absolute;left:50%;top:50%;margin-top:-32px;margin-left:-32px;}

	  
	.modal.in .custom-modal {
	    -webkit-transform: translate(-110%,-6%);
	    -ms-transform: translate(-110%,-6%);
	   transform: translate(-110%,-6%);
	}
	.custom-close{
		color: black !important;
	}
	.modal-image{
		height: 100%;
		width: 100%;
		
	}
    table thead tr {
		background-color:#d8d6d4;
	}
	table thead th {
		font-size:10px;
		padding:3px !important;
		padding-left:05px !important;
	}
	table tbody td {
		font-size:11px;
		padding:2px !important;
		padding-left:05px !important;
	}
 
</style>
<script>
function getresult(Url,FormId,ResponseId,LoaderClass) {
        
        $.ajax({
            url: Url,
            type: "POST",
            data: $(FormId).serialize(),
            beforeSend: function(){$(LoaderClass).show();},
            success: function(data){
                $(ResponseId).html(data);
                $(LoaderClass).hide();
            },
            error: function() 
            {}          
        });
    }
</script>
</head>
<body>
<form method="post" name="FormView" id="FormView" autocomplete="off" class="form-group">
<div class="body_overlay">
	<div>
		<img src="../images/loading11.gif" width="80px" height="80px"/></div>
	</div>
<div class="container-fluid">
	<div class="panel panel-default">
		<div class="panel-heading" style="padding-top:3px;padding-bottom:3px;">
			<strong>Search Student Form (HelpDesk)</strong>
		</div>
		<div class="panel-body" style="background-color:#eeeeee;">
			<?php $width=100/7; $style="style='padding:0px 5px 0px 1px; border:0px;'" ?>
			<div class="table-responsive">
				<div class="form-group col-md-4">
					<label>Enter Email Id, Mobile No., User Name<span style="color:red">*</span></label>
					<input type="text" name="StudentData" id="StudentData" class="form-control input-sm" required>
				</div>
				<div class="col-md-1">
					<input class="btn btn-primary btn-sm" type="button" name="view" id="view" value="Search" style="margin-top:22px; width:100%;" onclick='ajax_combo3("SearchStudentSave.php","#FormView","#display","",".body_overlay","viewForm")';>
				</div>
				
				<div class="col-md-1">
					 <a href="<?=$BackUrl;?>"><input class="btn btn-danger btn-sm" type="button" name="btn_back" value="Back" style="margin-top:22px; width:100%;" /></a>
				</div>
			</div>
		</div>
	</div>
	<!-- All Student List -->
	<div id="display"></div>
	<!-- Unlock Message -->
	<div id="DisMsg"></div>

	<!-- Pagination -->
	<input type="hidden" name="rowcount" id="rowcount" />
	<!-- Pagination -->

</div>
</form>

</body>
</html>