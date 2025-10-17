<?php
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
        font-size:13px;
        padding:3px !important;
        padding-left:05px !important;
    }
    table tbody td {
        font-size:13px !important;
        padding:2px !important;
        padding-left:05px !important;
    }
	.body_overlay {background-color: rgba(0, 0, 0, 0.6);z-index: 999;position: fixed;left: 0;top: 0;width: 100%;height: 100%;width: 100%;height: 100%;display: none;}
	.body_overlay div {position:absolute;left:50%;top:50%;margin-top:-32px;margin-left:-32px;}
</style>
<script>
$(document).ready(function (e) {
	$("#CapMks").on('submit',(function(e){
		e.preventDefault();
		$.ajax({
        	url: "CapMksEntryScrutinySave.php?spcl_value=ShowAnsDetails",
			type: "POST",
			data:  new FormData(this),
			beforeSend: function() {
				$('.body_overlay').show();
			},
			contentType: false,
    	    processData:false,
			success: function(response) {
				$('.body_overlay').hide();
                $('#ShowAnsDetails').html(response);
			}	        
	   	});
	}));
});
</script>
</head>
<body>
<form method="post" name="CapMks" id="CapMks" autocomplete="off" class="form-group">
    <div class="body_overlay"><div><img src="../images/loading11.gif" width="80px" height="80px"/></div></div>
    <div class="container-fluid">
        <div class="panel panel-default">
            <div class="panel-heading" style="padding-top:3px;padding-bottom:3px;"><strong>CAP Marks Entry Verification</strong></div>
            <div class="panel-body" style="background-color:#eeeeee;">
                <div class="col-md-12 form-group">
                    <div class="col-md-3 form-group" id="SearchByText">
                    <label>Enter Barcode / BNo. ( Click on search )</label>
                        <input type="password" name="TxtBatchOrBNo" id="TxtBatchOrBNo" size="11" value="<? echo $TxtBatchNo; ?>" autofocus class="form-control input-sm" >
                    </div>
                    <div  class="col-md-2 form-group" id="BundleNo"> 
                        <? SelectCodes($condition,"1","form-control input-sm","Exminr",'ajax_combo3("CapMksEntryScrutinySave.php","#CapMks","#ShowAnsDetails","",".body_overlay","ShowAnsDetails1")',$compl,"Examiner","EXMNR",$disabled,$multicheckbox);?>
                    </div>
                    <div class="col-md-1 form-group" style="padding-top: 24px;">
                        <input type="button" value="Search" name="Search" id="Search" class="btn btn-primary btn-sm" onclick='ajax_combo3("CapMksEntryScrutinySave.php","#CapMks","#ShowAnsDetails","",".body_overlay","ShowAnsDetails")'>   
                    </div>
                    <div  class="col-md-2 form-group"> 
                        <label>Enter Marks</label>
                        <input type="text" name="TxtMks" id="TxtMks" value="" class="form-control input-sm" onkeypress="return isNumber(event)">
                    </div>
                    <div class="col-md-2 form-group">
                        <label>Enter Remark</label>
                        <?php SelectCodes(" and CdId='-13'","1","form-control input-sm","Remark",'DisableMarks()',$compl,"","Exm_Atnd"); ?>
                    </div>
                    <div class="col-md-1 form-group CapVeri" style="padding-top: 24px;">
                        <input type="button" value="Verify Marks" name="VerifyMarks" id="VerifyMarks" class="btn btn-primary btn-sm" onclick='ajax_combo3("CapMksEntryScrutinySave.php","#CapMks","#res","",".body_overlay","VerifyMarks")'>   
                    </div>
                    <div class="col-md-1 form-group CapVeri" style="padding-top: 24px;">
                        <input type="button" value="Confirm Marks" name="ConfirmMarks" id="ConfirmMarks" class="btn btn-primary btn-sm" onclick='ajax_combo3("CapMksEntryScrutinySave.php","#CapMks","#res","",".body_overlay","ConfirmMarks")'>   
                    </div>
                    <div class="col-md-1 form-group UnivLog" style="padding-top: 24px;">
                        <input type="button" value="Correct Marks" name="CorrectMarks" id="CorrectMarks" class="btn btn-primary btn-sm" onclick='ajax_combo3("CapMksEntryScrutinySave.php","#CapMks","#res","",".body_overlay","CorrectMarks")'>   
                    </div>
                </div>
            </div>
        </div>
    </div>
    <div id="ShowAnsDetails" class="col-md-12 form-group">
    </div>
    <div id='res'></div>
</form>
</body>
</html>
<?php
if(!$_SESSION['CgId'])
{
    ?>
    <script>
        $(".CapVeri").hide();
        $(".UnivLog").show();
    </script>
    <?php
}
elseif($_SESSION['CgId'])
{
    ?>
    <script>
        $(".CapVeri").show();
        $(".UnivLog").hide();
    </script>
    <?php
}
?>