<?php
ini_set("display_errors","0");
$ShowHeader='1';
$ShowFooter='1';
require_once("../shared/shared_files.php");
$SFacCode=get_val("select SFacCode from " . TABLE_SUP_FACULTY . " where SFacId='$sel_sup_fact'", "SFacCode");
$TblArray[]='Faculty';
?>
<!DOCTYPE html>
<html>
<head>
<script>
	$(document).ready(function(){
		$("#myInput").on("keyup", function() {
			var value = $(this).val().toLowerCase();
			$("#myTable tr").filter(function() {
				$(this).toggle($(this).text().toLowerCase().indexOf(value) > -1)
			});
		});
	});

	function FacultyEdit(edit_id)
	{
		ajax_combo3("AjaxSaveFaculty.php","#faculty_master","#td_sfaculty","",".body_overlay","FacEdit1",edit_id);
		ajax_combo3("AjaxSaveFaculty.php","#faculty_master","#td_fcode","",".body_overlay","FacEdit2",edit_id);
		ajax_combo3("AjaxSaveFaculty.php","#faculty_master","#td_fname","",".body_overlay","FacEdit3",edit_id);
		ajax_combo3("AjaxSaveFaculty.php","#faculty_master","#td_btn","",".body_overlay","FacEdit4",edit_id);
	}

	function FacultyDel(del_id)
	{
		//$('#sel_sup_fact').val('');
		$('#FcCode').val('');
		$('#FcDesc').val('');
		$('#sel_sup_fact').prop("disabled",false);
		$('#FcCode').prop("disabled",false);
		ajax_combo3("AjaxSaveFaculty.php","#faculty_master","#td_btn","",".body_overlay","FacAftrUpd");
		
		$.confirm({
			icon: 'fa fa-trash',
			title: 'Delete',
			content: 'Are You Sure?',
			type: 'red',
			typeAnimated: true,
			buttons: {
				yes: function () {
					ajax_combo3('AjaxSaveFaculty.php','#faculty_master','#DelMsg','','.body_overlay','FacDel',del_id);
				},
				cancel: function () {
				}
			}
		});
	}
function PrintExcel()
{
	document.faculty_master.action="FacultyMasterXls.php";
	return true;
}
function ToPdf()
{
	document.getElementById("faculty_master").target = "_blank";
	document.faculty_master.action = "FacultyMasterPdf.php";
	document.faculty_master.submit();
}
</script>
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
	.body_overlay {background-color: rgba(0, 0, 0, 0.6);z-index: 999;position: fixed;left: 0;top: 0;width: 100%;height: 100%;display: none;}
	.body_overlay div {position:absolute;left:50%;top:50%;margin-top:-32px;margin-left:-32px;}
.Print{
	border: none;
    background-color: #f5f5f5;
    color: green;
}
</style>
</head>
<body onload="changeHashOnLoad();">
	<div class="body_overlay"><div><img src="../images/loading11.gif" width="80px" height="80px"/></div></div>
    <form name="faculty_master" id="faculty_master" method="POST" autocomplete="off">
        <div class="container-fluid">
			<div class="panel panel-default">
					<div class="panel-heading col-md-12"><b><?php echo $FacTitle; ?> Master</b>
						<button class="Print" name="Entpdf" id="Entpdf"  onclick='ToPdf();' ><i class="fa fa-file-pdf-o" aria-hidden="true" title="PDF" style="color:red;"></i></button>
						<button class="Print" type="submit" onclick="return PrintExcel();"><i class="fa fa-file-excel-o" ></i></button>
					</div>
				<div class="panel-body">
					<div class="col-md-12">
						<div class="row">
							<div class="col-md-2" id="td_sfaculty" style="">
								<? select_Sfaculty("1","","","form-control input-sm",$disabled,'','ajax_combo3("AjaxSaveFaculty.php","#faculty_master","#showfaculty","",".body_overlay","FM_SFac")'); ?>
							</div>
							<div class="col-md-2" id="td_fcode">
								<label><?php echo $FacTitle; ?> Code<font style="color:red;"> *</font></label>
								<input type="text" name="FcCode" id="FcCode" value="<?echo $FcCode;?>" class="form-control input-sm"  ondrop="return false;" onpaste="return false;" maxlength="20"><!--onkeypress="return IsAlphaNumeric(event);"-->
							</div>
							<div class="col-md-2" id="td_fname">
								<label><?php echo $FacTitle; ?> Name<font style="color:red;"> *</font></label>
								<input type="text" name="FcDesc" id="FcDesc" value="<?echo $FcDesc;?>" class="form-control input-sm" maxlength="200">
							</div>
							<div class="col-md-1" id="td_btn">
								<input class="btn btn-primary btn-sm" type="button" name="btn_save" value="Save" style="margin-top:22px; width:100%;" onclick='ajax_combo3("AjaxSaveFaculty.php","#faculty_master","#SaveMsg","",".body_overlay","FM_BtnSave")'/>
							</div>
							<div class="col-md-1">
								<a href="univ_home.php"><input class="btn btn-danger btn-sm" type="button" name="btn_back" value="Back" style="margin-top:22px; width:100%;" /></a>
							</div>
							<div class="col-md-4">
								<input class="form-control input-sm" id="myInput" type="text" style="margin-top:22px;" placeholder="Enter To Search...!" />
							</div>
						</div>  
					</div>
				</div>
			</div>

			<div id="showfaculty">
				<? 
				require("AjaxFacultyTbl.php"); ?>
			</div>
			<?$InfoSchem=GetINFORMATION_SCHEMA($TblArray,$TabFields,$mysql_database);?>
			<div id="SaveMsg"></div>
			<div id="DelMsg"></div>
		</div>
	</form> 
<?
if (PARAM_CONFIG_MODE=='KIMS_KARAD') 
{
?>
<script type="text/javascript">
    $("#td_sfaculty").show();
</script>
<?
}
else
{?>
<script type="text/javascript">
    $("#td_sfaculty").hide();
</script>
<?
}
?>
</body>
<footer id="main">
<?php require_once("shared/footer.php"); ?>
</footer>
</html>
