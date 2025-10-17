<?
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
<script type="text/javascript">
$(document).ready(function (e) {
	$("#AnsReg").on('submit',(function(e){
		e.preventDefault();
		$.ajax({
        	url: "AnsSheetRegistrationSave.php?spcl_value=ShowAnsDetails",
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
<form method="post" name="AnsReg" id="AnsReg" autocomplete="off" class="form-group">
    <div class="body_overlay"><div><img src="../images/loading11.gif" width="80px" height="80px"/></div></div>
    <div class="container-fluid">
        <div class="panel panel-default">
            <div class="panel-heading" style="padding-top:3px;padding-bottom:3px;"><strong>Answersheet Registration</strong></div>
            <div class="panel-body" style="background-color:#eeeeee;">
                <div class="col-md-12 form-group">
                   
                    <div class="col-md-3 form-group" id="SearchByText">
                    <label>Enter Barcode / BNo.</label>
                        <input type="password" name="TxtBatchOrBNo" id="TxtBatchOrBNo" size="11" value="<? echo $TxtBatchNo; ?>" autofocus class="form-control input-sm" >
                    </div>
                    <div class="col-md-1 form-group" style="padding-top: 24px;">
                        <input type="button" value="Search" name="Search" id="Search" class="btn btn-primary btn-sm" onclick='ajax_combo3("AnsSheetRegistrationSave.php","#AnsReg","#ShowAnsDetails","",".body_overlay","ShowAnsDetails")'>   
                    </div>
                    <div  class="col-md-2 form-group" id="BundleNo"> 
                        <? select_BundleNo($refresh,$required,$size,"form-control input-sm",$disabled," and SnNo='$sel_session' and ExmId='$ExmId' and EmId='$EmId' and EsId='$EsId' and ChildEsId='$ChildEsId' ",$label,$onclick,$compl,$multicheckbox); ?>
                    </div>
                    <div  class="col-md-2 form-group" id="EndBundle"> 
                        <input type="checkbox" id="EndOfBundle" name="EndOfBundle" style="margin-top:30px;" value="Yes"> End Of Bundle
                    </div>
                    <div class="col-md-1 form-group" style="padding-top: 24px;">
                        <input type="button" value="Register" name="UpdBundNo" id="UpdBundNo" class="btn btn-primary btn-sm" onclick='ajax_combo3("AnsSheetRegistrationSave.php","#AnsReg","#res","",".body_overlay","UpdateBundleNo")'>   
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
    <input type='hidden' name='HidBundleNo' id='HidBundleNo'>
</form>
</body>
</html>
<script>
$('#UpdBundNo').prop('disabled', true);
</script>