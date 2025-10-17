<?php
$ShowHeader='1';
$ShowFooter='1';
require_once("../shared/shared_files.php");
if(!$_SESSION['CgId'])
{
    echo "<center><h3><font color='red'>This Module Is For College Login Only...!</font></h3></center>";
    exit();
}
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
        font-size:15px !important;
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
        	url: "CapMksEntrySave.php?spcl_value=ShowAnsDetails",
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

// function DisableMarks()
// {
//     var MarkEntryStat = $("#Remark").val();
//     $("#TxtMks").val("");
//     if(MarkEntryStat<0)
//     {
//         $("#TxtMks").prop("disabled",true);
//     }
//     else
//     {
//         $("#TxtMks").prop("disabled",false);
//     }
// }
</script>
</head>
<body>
<form method="post" name="CapMks" id="CapMks" autocomplete="off" class="form-group">
    <div class="body_overlay"><div><img src="../images/loading11.gif" width="80px" height="80px"/></div></div>
    <div class="container-fluid">
        <div class="panel panel-default">
            <div class="panel-heading" style="padding-top:3px;padding-bottom:3px;"><strong>CAP Marks Entry</strong></div>
            <div class="panel-body" style="background-color:#eeeeee;">
                <div class="col-md-12 form-group">
                   
                    <div class="col-md-3 form-group" id="SearchByText">
                    <label>Enter Barcode / BNo. ( Click on search )</label>
                        <input type="password" name="TxtBatchOrBNo" id="TxtBatchOrBNo" size="11" value="<? echo $TxtBatchNo; ?>" autofocus class="form-control input-sm" >
                    </div>
                    <div class="col-md-1 form-group" style="padding-top: 24px;">
                        <input type="button" value="Search" name="Search" id="Search" class="btn btn-primary btn-sm" onclick='ajax_combo3("CapMksEntrySave.php","#CapMks","#ShowAnsDetails","",".body_overlay","ShowAnsDetails")'>   
                    </div>
                    <div  class="col-md-2 form-group" id="BundleNo"> 
                        <? SelectCodes($condition,"0","form-control input-sm","Exminr",$onclick,$compl,"Examiner","EXMNR",$disabled,$multicheckbox);?>
                    </div>
                    <div  class="col-md-2 form-group"> 
                        <label>Enter Marks</label>
                        <input type="text" name="TxtMks" id="TxtMks" value="" class="form-control input-sm" onkeypress="return isNumber(event)">
                    </div>
                    <div class="col-md-2 form-group">
                        <label>Enter Remark</label>
                        <?php SelectCodes(" and CdId='-13'","1","form-control input-sm","Remark",'DisableMarks()',$compl,"","Exm_Atnd"); ?>
                    </div>
                    <div class="col-md-1 form-group" style="padding-top: 24px;">
                        <input disabled type="button" value="Save Marks" name="SaveMks" id="SaveMks" class="btn btn-primary btn-sm" onclick='ajax_combo3("CapMksEntrySave.php","#CapMks","#res","",".body_overlay","SaveMarks")'>   
                    </div>
                    <div class="col-md-1 form-group" style="padding-top: 24px;">
                        <input type='button' name="BtnBck" value="Back" class="btn btn-danger btn-sm" onclick='window.location.href="univ_home.php"'>
                    </div>
                </div>
                <div id="ShowAnsDetails" class="col-md-12 form-group">
                </div>
                <div id='res'></div>
            </div>
        </div>
    </div>
    <input type="hidden" id="HidMarksChildEsId" name="HidMarksChildEsId">
    <input type="hidden" id="HidGetAutoMarksId" name="HidGetAutoMarksId">
    <input type="hidden" id="HidGetEmVal" name="HidGetEmVal">
    <input type="hidden" id="HidGetEsMaxMarks" name="HidGetEsMaxMarks">
    <input type="hidden" id="HidGetEsPassMarks" name="HidGetEsPassMarks">
    <input type="hidden" id="HidGetEmValDev" name="HidGetEmValDev">
</form>
</body>
</html>