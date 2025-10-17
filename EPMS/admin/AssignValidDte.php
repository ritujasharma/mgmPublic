<?php
ini_set("display_errors","0");
$ShowHeader='1';
$ShowFooter='1';
require_once("../shared/shared_files.php");
$hod_login=$_SESSION['hroleid'];
$disabledP="";
if($sel_faculty=="")
{
	$disabledP="disabled";
}
?>
<html>
<head>
<link rel="stylesheet" href="../css/styles.css">
<script src="../js/choosen.js"></script>
<style>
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
	.body_overlay {background-color: rgba(0, 0, 0, 0.6);z-index: 999;position: absolute;left: 0;top: 0;width: 100%;height: 100%;display: none;}
	.body_overlay div {position:absolute;left:50%;top:50%;margin-top:-32px;margin-left:-32px;}
	.table-hover > tbody > tr:hover {
		background: #b9b0b0;
	}
</style>
								
<script>
$(function()
	{
		$('#td_course').hide();

		$('.multiselect-ui').multiselect({
        includeSelectAllOption: true
    	});

		$("#sel_faculty").change(function()
		{
	       $("#sel_level").multiselect("clearSelection");
		   $("#sel_course").multiselect("clearSelection");
		   return ajax_combo3("AssignValidDteSave.php","#asign_validte","#td_courselist","",".body_overlay","QuataAssiTy")';
    	});

	});	

function assign_prgm()
{
	var html_elements = ['sel_college','sel_faculty'];
	var html_captions = ['Select College','Select Faculty'];
	for (var i = 0, len = html_elements.length; i < len; i++) {
		var html=html_elements[i];
		var spj=html_captions[i];
		var avg=document.getElementsByName(html)[0].value;
		if(avg=='')
		{
			alert("Please " + spj + "...!");
			document.getElementsByName(html)[0].focus();
			return false;
		}	
	}
	
	var co_code = document.asign_cocolg.elements['approve[]'];
	var co_intake = document.asign_cocolg.elements['intake[]'];
	for(var i=0; i < co_code.length; i++)
	{
		var name=co_code[i].checked;
		if(name == true)
		{
			var intake=co_intake[i].value;
			if(intake=="")
			{
				alert("Please Enter Intake Capacity...!");
				co_intake[i].focus();
				return false;
			}
		}
	}
	return true;
}

function assn_prg_do_this()
{
	var checkboxes = document.getElementsByName('approve[]');
	var textboxes = document.getElementsByName('intake[]');
	var button = document.getElementById('toggle');

	if(button.value == 'Select All'){
		button.value = 'Deselect All';
		for (var i in checkboxes){
			checkboxes[i].checked = 'FALSE';
			var a=checkboxes[i].value;
			if(a!=="" || a!=undefined)
			{textboxes[i].removeAttribute("disabled");}
		}
	}
	else{
		button.value = 'Select All';
		for (var i in checkboxes){
			checkboxes[i].checked = '';
			textboxes[i].value='';
			textboxes[i].setAttribute("disabled", false);
		}
	}
}
function checkthis(id1, id2)
{
	var checkBox = document.getElementById(id1);
	if (checkBox.checked == true)
	{
		$("#"+id2).prop("disabled",false);
	}
	else
	{
		$("#"+id2).val("");
		$("#"+id2).prop("disabled",true);
	}
}

</script>
<script>
function ToPdf()
{
    document.getElementById("asign_validte").target = "_blank";
    document.asign_validte.action = "AssignValidDtePdf.php";
    document.asign_validte.submit();
}

</script>
</head>
<body onload="changeHashOnLoad();">
	<form id="asign_validte" name="asign_validte" method="POST" autocomplete="off"  class="form-group">
		<div class="body_overlay"><div><img src="../images/loading11.gif" width="80px" height="80px"/></div></div>
		<div class="container-fluid" style="margin-top:-05px">
			<div class="panel panel-default"><div class="panel-heading" style="padding-top:3px;padding-bottom:3px;"><strong>Assign Validity Date</strong>
				<button class="Print" name="Entpdf" id="Entpdf"  onclick='ToPdf();' style="float: right;background-color: #ececec; border: #ededed;"><i style="color:red; height: 15px; font-size: 18px; float: right;" class="fa fa-file-pdf-o" aria-hidden="true" title="PDF" style="color:red;"></i></button>
				</div>
		
				<div class="panel-body" style="background-color:#EEEEEE;">
					<div class="row" style="font-size:12px!important;">
						
						<div class="col-md-2 form-group" id="td_session">
							<?SelectCodes($condition,"1","form-control input-sm","Entrylvl",'return ajax_combo3("AssignValidDteSave.php","#asign_validte","#td_course","",".body_overlay","Entrylvl")','1',"Entry Level","FEESLVL",$disabled,$multicheckbox); ?>
						</div>
						<div class="col-md-2 form-group" id="td_session">
							<?select_session("1","","","","form-control input-sm",$disabled,'return ajax_combo3("AssignValidDteSave.php","#asign_validte","#sel_lvl","",".body_overlay","session")','1'); ?>
						</div>

						<div class="form-group col-md-2" id="Fac"><?php 
							select_faculty("","0","0","","form-control input-sm","0",$onclickFac,$label,$name,$value,'1'); ?>
						</div>
						
						<div class="col-md-2 form-group" id="sel_lvl">
							<? if($Entrylvl!='1'){$onclick='return ajax_combo3("AssignValidDteSave.php","#asign_validte","#td_courselist","",".body_overlay","QuataAssiTy")';}
							
			   				select_level($condition,"1","",$size,'form-control input-sm','0',"Course Level",$name,$value,$onclick,$compl);?>
		                </div>
		                <div class="col-md-2 form-group" id="td_course">
		                </div>
						 
						<div class="col-md-1 form-group"  style="padding-top: 25px;">
							<button type="button" name="BtnSave" id="BtnSave" class="btn btn-primary btn-sm" onclick='ajax_combo3("AssignValidDteSave.php","#asign_validte","#SaveMsg","",".body_overlay","BtnSave")' style="width:100%;">Save</button>
						</div>
						<!--<div class="col-md-1 form-group"  style="padding-top: 25px;">
						<input class="btn btn-primary btn-sm" formtarget="_blank" type="submit" value="Print" id="btn_print" name="btn_print" style="width:100%;" onclick='ToPdf();' />
						</div>-->
						
					</div>
				</div>
			</div>
			<div id="td_courselist" class="table_responsive">
			</div>
			<div id="SaveMsg"></div>
		</div>
	</form>
	<script type="text/javascript">
		$(".chosen").chosen();
	</script>
</body>
</html>