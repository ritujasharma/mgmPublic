<?
$ShowHeader='1';
$ShowFooter='1';
require_once("../shared/shared_files.php");
$ShowStuId = $_GET['ShowStuId'];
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
	/*.custom-content{
		height: 80vh !important;
	}*/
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
 	.text-center{ text-align: center; }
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
<?
if($_GET['DataInfo'] != '')
{	
	$event ="GETPRN()";
	$BackUrl = "univ_home.php";
}
?>
<body onload="<?=$event;?>">
<form method="post" name="FormView" id="FormView" autocomplete="off" class="form-group">
<div class="body_overlay">
	<div>
		<img src="../images/loading11.gif" width="80px" height="80px"/></div>
	</div>
<div class="container-fluid">
	<div class="panel panel-default">
		<div class="panel-heading" style="padding-top:3px;padding-bottom:3px;">
			<strong>Search Student Profile</strong>
		</div>
		<div class="panel-body" style="background-color:#eeeeee;">
			<?php $width=100/7; $style="style='padding:0px 5px 0px 1px; border:0px;'" ?>
			<div class="table-responsive">
			<?php	
			if ($_GET['DataInfo'] != '')
			{
				$SearchVal = base64_decode($_GET['DataInfo']);
				?>
				<script type="text/javascript">
					function GETPRN() 
					{
						$('#Student_PRN').val("<? echo $SearchVal;?>");
						$('#view').click();
						// $('#Student_PRN').prop("readonly", true);
					}
				</script>
				<?
			}
			?>
				<div class="form-group col-md-3">
					<label>Student PRN/Name/Application Form No./Email Id/Mobile No./User Name <span style="color:red">*</span></label>
					<input type="text" name="Student_PRN" id="Student_PRN" class="form-control input-sm" required>
				</div>
				<div class="col-md-1">
					<input class="btn btn-primary btn-sm" type="button" name="view" id="view" value="Search" style="margin-top:45px; width:100%;" onclick='ajax_combo3("RegFormByPRNSave.php","#FormView","#display","",".body_overlay","viewForm")';>
				</div>
			<!-- 	<div class="col-md-1">
					<input class="btn btn-primary btn-sm" type="button" name="view" id="view" value="Search" style="margin-top:22px; width:100%;" onclick='ajax_combo3("RegFormViewDual.php","#FormView","#display","",".body_overlay","viewForm")';>
				</div> -->
				<div class="col-md-1">

					 <a href="<?=$BackUrl;?>"><input class="btn btn-danger btn-sm" type="button" name="btn_back" value="Back" style="margin-top:45px; width:100%;" /></a>
				</div>
			</div>
		</div>
	</div>
	<div id="display"> </div>
	<input type="hidden" name="ShowStuId" id="ShowStuId" value="<?php echo $ShowStuId; ?>">
</div>
</form>
<script type="text/javascript">
$(document).ready(function (e) {
    $("#FormView").on('submit',(function(e){
        e.preventDefault();
        var data = $("input[name='Student_PRN']").val();
        if (data == '') { alert('Please Enter Student PRN/Name/Application Form No./Email Id/Mobile No./User Name *...!'); return false; }
        $.ajax({
            url: "RegFormByPRNSave.php?spcl_value=viewForm",
            type: "POST",
            data:  new FormData(this),
            beforeSend: function() {
                $('.body_overlay').show();
            },
            contentType: false,
            processData:false,
            success: function(response) {
                $('.body_overlay').hide();
                $('#display').html(response);
            }           
        });
    }));
});
</script>
</body>
</html>