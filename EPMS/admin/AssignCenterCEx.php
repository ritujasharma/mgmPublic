<?php
$ShowHeader='1';
$ShowFooter='1';
require_once("../shared/shared_files.php");
require_once("../shared/pagination.class.php");

?>
<!DOCTYPE html>
<html>
<head>
<link rel="stylesheet" href="../css/styles.css">
<script src="../js/choosen.js"></script>
<style>
.mytable>tbody>tr>td, .mytable>tbody>tr>th, .mytable>thead>tr>td, .mytable>thead>tr>th {
    padding: 2px;
	font-size:12px!important;
}
.wrap table {
	width: 840px;
}
table tr td {
    border: 1px solid #eee;
	font-size:12px!important;
}
table.head tr td {
    background: #eee;
}
.inner_table {
    height: 350px;
    overflow-y: auto;
}
.body_overlay {background-color: rgba(0, 0, 0, 0.6);z-index: 999;position: fixed;left: 0;top: 0;width: 100%;height: 100%;width: 100%;height: 100%;display: none;}
	.body_overlay div {position:absolute;left:50%;top:50%;margin-top:-32px;margin-left:-32px;}
	
/* label { font-size:12px; } */
</style>
<script type="text/javascript">
function AssignRightsDoThis()
{
    var checkboxes = document.getElementsByName('AssignCgId[]');
    var button = document.getElementById('toggle');

    if(button.value == 'Select All'){
        button.value = 'Deselect All';
        for (var i in checkboxes){
            checkboxes[i].checked = 'FALSE';
        }
    }
    else{
        button.value = 'Select All';
        for (var i in checkboxes){
            checkboxes[i].checked = '';
        }
    }
}
function checkthis(ChkBoxId,TextId1,TextId2,TextId3,TextId4)
{
	var checkBox = document.getElementById(ChkBoxId);
	if (checkBox.checked == true){
		$("#"+TextId1).prop("disabled",false);
		$("#"+TextId2).prop("disabled",false);
		$("#"+TextId4).prop("disabled",false);
		$("#"+TextId3).prop("disabled",false);
	}else{
		$("#"+TextId1).val("");
		$("#"+TextId2).val("");
		$("#"+TextId3).val("");
		$("#"+TextId4).val("");
		$("#"+TextId1).prop("disabled",true);
		$("#"+TextId2).prop("disabled",true);
		$("#"+TextId3).prop("disabled",true);
		$("#"+TextId4).prop("disabled",true);
	}
}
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
function print()
{
	document.getElementById("assign_center").target = "_blank";
	document.assign_center.action="AssignCenterCExPdf.php";
	document.assign_center.submit();
}
</script>
</head>
<body>
<div class="body_overlay"><div><img src="../images/loading11.gif" width="80px" height="80px"/></div></div>
<form name="assign_center" id="assign_center" method="POST" autocomplete="off">
	
<div class="container-fluid">
	<div class="panel panel-default">
		<div class="panel-heading" style="padding-top:3px;padding-bottom:3px;"><strong>Pre Admission Exam Center Management</strong></div>
		<div class="panel-body" style="background-color:#EEEEEE;">
			
			<div class="row">
				<div class="col-md-2 form-group">
					<? select_session("1","0","","form-control input-sm",$disabled,"",'ajax_combo3("AssignCenterCExSave.php","#assign_center","#Res","",".body_overlay","Session")','1'); ?>
				</div>
				<div class="form-group col-md-2" id="TdAdmMode">
					<? SelectCodes("","1","form-control input-sm","AdmModeType",'return ajax_combo3("AssignCenterCExSave.php","#assign_center","#Res","",".body_overlay","FlushTextBoxes1");',$compl,"Admission Mode<font color='red'>*</font>","ADM_TYPE"); ?>
				</div>
				<div class="col-md-2 form-group" id="TdAdmLevel">
					<? select_level("","1",$required,$size,"form-control input-sm",$disabled,'Admission Mode Level','AdmModeLevel',$AdmModeLevel,'ajax_combo3("AssignCenterCExSave.php","#assign_center","#TdAdmModeType","",".body_overlay","ShowAdmModeTyp");','1',$AllId,$multicheckbox,$IsLabel,$IsEduDets,$AllLabel,$sql); ?>
				</div>
				<div class="col-md-4 form-group" id="TdAdmModeType">
					<? SelectAdmModeType($condition,$refresh,"form-control input-sm","AdmModeId",$onclick,'1',"Admission Mode Child") ?>
				</div>
				<div class="col-md-2 form-group" id="state">
				<? select_state("1","1","","",$disabled,"",'ajax_combo3("AssignCenterCExSave.php","#assign_center","#Division","",".body_overlay","Division")',"","",'1'); ?>
				</div>
                <div class="col-md-2 form-group" id="Division">
                <? select_district("1","1","","form-control input-sm chosen",$disabled,"1",'ajax_combo3("AssignCenterCExSave.php","#assign_center","#ShowList","",".body_overlay","ShowList")',"1","","",$sel_state,"",'1'); ?>
                </div>
				<div class="col-md-1">
					<input class="btn btn-success btn-sm" type="button" name="btn_save" value="Save" style="margin-top:22px; width:100%;" onclick='return ajax_combo3("AssignCenterCExSave.php","#assign_center","#Res","",".body_overlay","Btn_save")'>
				</div>
				<div class="col-md-1">
					<a href="univ_home.php"><input class="btn btn-danger btn-sm" type="button" name="btn_back" value="Back" style="margin-top:22px; width:100%;"/></a>
				</div>
				<div class="col-md-1">
					<a href="#"><input class="btn btn-primary btn-sm" type="button" name="print" id="print" value="Print" style="margin-top:22px; width:100%;" onclick="return print()" /></a>
				
				</div>
			</div>	
		</div>
	</div>
	<div id="ShowList" class="abc"></div>
	<div id="Res" ></div>
	<input type="hidden" name="rowcount" id="rowcount" />
</div>


</div>
</form>

<script type="text/javascript">
	function isNumber(evt) {
        var iKeyCode = (evt.which) ? evt.which : evt.keyCode
        if (iKeyCode != 46 && iKeyCode > 31 && (iKeyCode < 48 || iKeyCode > 57) && iKeyCode != 9){
      alert("Please enter numbers only");
            return false;
      }

        return true;
    }

	$(".chosen").chosen();
</script>
</body>
</html>