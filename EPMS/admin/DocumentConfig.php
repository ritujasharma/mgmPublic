<?
$ShowHeader='1';
$ShowFooter='1';
require_once("../shared/shared_files.php");
extract($_POST);
$DocId=$_REQUEST['DocId'];
 $SqlDocConfigMasterr="select * from DocConfigMaster where DcmStat='1' and DcmId='$DocId' limit 1";
$ResDocConfigMasterr=fexecute($SqlDocConfigMasterr);
while($GetDocConfigMasterr=farray_fetch($ResDocConfigMasterr))
{
    extract($GetDocConfigMasterr);
}

?>
<html>
<head>
<link rel="stylesheet" href="../css/styles.css">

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
    .dropdown-menu
    {
        right:auto !important;
    }
    

</style>
<script>
function EnableAllCompOpt(ChkBoxId,Opt1,Opt2,Opt3)
{
    var checkBox = document.getElementById(ChkBoxId);
	if (checkBox.checked == true){
		$("#"+Opt1).prop("disabled",false);
	}else{
		$("#"+Opt1).val("");
		$("#"+Opt1).prop("disabled",true);
        $(Opt2).removeAttr('checked');
	}
}
</script>
</head>
<body>
<form method="post" name="DocConfig" id="DocConfig" autocomplete="off" class="form-group">

<div class="body_overlay"><div><img src="../images/loading11.gif" width="80px" height="80px"/></div></div>
    <div class="container-fluid">
        <div class="panel panel-default">
            <div class="panel-heading" style="padding-top:3px;padding-bottom:3px;">
                <div class="row">
                    <div class="form-group col-md-11" style="margin-bottom:0px;">
                        <strong>Document Configuration</strong>
                    </div>
                </div>
            </div>
            <div class="panel-body" style="background-color:#eeeeee;">
                <div class="row">
                    <div class="form-group col-md-4">
                        <label>Document Schema <font color='red'>*</font></label>
                        <input type="text" id="DcmSchName" name="DcmSchName" value="<? echo $DcmSchName;?>" class="form-control input-sm" maxlength="100">
                    </div>
                    <div class="form-group col-md-3">
                        <label>Documents Upload Type<font color='red'>*</font></label>
                        <select class="form-control input-sm" name="DcmSchUpd" id="DcmSchUpd">
                            <option value=''>Select</option>
                            <option value='1' <?if($DcmSchUpd=='1'){?> selected<?}?>>Allow For Document Upload</option>
                            <option value='2' <?if($DcmSchUpd=='2'){?> selected<?}?>>Allow To Check The Document</option>
                        </select>
                    </div>
                    <div class="form-group col-md-2">
                        <div style="margin-top:25px;">
                            <input type="button" style="width:100%;" class="btn btn-primary btn-sm" type="button" name="BtnSave" id="BtnSave" value="Define Document Schema" onclick='ajax_combo3("DocumentConfigSave.php","#DocConfig","#SaveMsg","",".body_overlay","DefineDocSchema")'>
                        </div>
					</div>
                    <div class="form-group col-md-1">
                        <div style="margin-top:25px;">
							<input type="Button" name="BtnCancel" class="btn btn-danger btn-sm" style="width:100%;" value="Cancel" onclick="window.location.href='DocumentConfigMaster.php'"> 
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="panel panel-default">
            <div class="panel-body" style="background-color:#eeeeee;">
                <div class="row">
				    <div class="row form-group">
                        <div class="form-group col-md-3">
                            <label>Document Type</label>
                            <select class="form-control input-sm" name="DocType" id="DocType" onchange='ajax_combo3("DocumentConfigSave.php","#DocConfig","#ViewHeads","",".body_overlay","ShowCondTbl");'>
                                <option value=''>Select</option>
                                <option value='CRD'>Caste Releated Documents</option>
                                <option value='SRRD'>Special Reservation Releated Documents</option>
                                <option value='QRD'>Quota Releated Documents</option>
                                <option value='PRD'>Personal Documents</option>
                                <option value='ARD'>Address Releated Documents</option>
                                <option value='ASRD'>Admission Scheme Releated Documents</option>
                                <option value='OTH'>Other Documents</option>
                            </select>
                        </div>
                        <div class="form-group col-md-2">
                            <div style="margin-top:25px;">
                                <input type="button" style="width:100%;" class="btn btn-primary btn-sm" type="button" name="BtnSaveHead" id="BtnSaveHead" value="Define Document Head" onclick='ajax_combo3("DocumentConfigSave.php","#DocConfig","#SaveMsg","",".body_overlay","DefineDocHead")' disabled>
                            </div>
                        </div>
				    </div>
                </div>
            </div>
        </div>
    <input type='hidden' name='DocId' id='DocId' value='<? echo $DocId; ?>'>
    <div id="SaveMsg"></div>
    <div id="ViewHeads"></div>
</form>
</body>
</html>

<?
if(!empty($DocId))
{?>
 <script>
	$("#BtnSave").val("Update Document Schema"); 
	$("#BtnSaveHead").prop("disabled",false);
    
	$('#BtnSave').attr('onclick','return ajax_combo3("DocumentConfigSave.php","#DocConfig","#SaveMsg","",".body_overlay","UpdateDocSchema");');
    
    </script>
<?
	
}

