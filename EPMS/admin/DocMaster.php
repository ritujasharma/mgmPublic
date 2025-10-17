<?
$ShowHeader='1';
$ShowFooter='1';
require_once("../shared/shared_files.php");
extract($_POST);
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
		font-size:12px;
		padding:2px !important;
		padding-left:05px !important;
	}
	#Divupdate{display: none;}
	.body_overlay {background-color: rgba(0, 0, 0, 0.6);z-index: 999;position: fixed;left: 0;top: 0;width: 100%;height: 100%;width: 100%;height: 100%;display: none;}
	.body_overlay div {position:absolute;left:50%;top:50%;margin-top:-32px;margin-left:-32px;}
</style><script src="../js/choosen.js"></script><link rel="stylesheet" href="../css/styles.css">

<script>
	function checkthis(id1, id2,ChkDocAssigned)
	{
		var checkBox = document.getElementById(id1);
		if(ChkDocAssigned >0)
		{
			alert('Selected Document Is In Used.Unable to change');
			$("#"+id2).prop('checked', false);
			$("#"+id1).prop('checked', false);
			exit();
			if (checkBox.checked == true)
			{
				$("#"+id1).prop('checked', true);
			}else{
				$("#"+id2).prop('checked', false);
			}
		}
		else
		{
			if (checkBox.checked == true){
				$("#"+id2).prop("disabled",false);
			}else
			{
				$("#"+id2).val("");
				$("#"+id2).prop("disabled",true);
			}
		}
	} 
	function assn_doc_do_this()
	{
		var checkboxes = document.getElementsByName('ChkDocId[]');
		
		var textboxes = document.getElementsByName('DocOrder[]');
		
		var button = document.getElementById('toggle'); 

		if(button.value == 'Assign All'){
			button.value = 'Remove All';
			for (var i in checkboxes){
				checkboxes[i].checked = 'FALSE';
				var a=checkboxes[i].value;
				if(a!=="" || a!=undefined)
				{textboxes[i].removeAttribute("disabled");}
			}
		}
		else{
			button.value = 'Assign All';
			for (var i in checkboxes){
				checkboxes[i].checked = '';
				textboxes[i].value='';
				textboxes[i].setAttribute("disabled", false);
			}
		}
	} 

	function ToPdf()
	{
		 document.getElementById("DocMaster").target = "_blank";
		document.DocMaster.action = "DocMasterPdf.php";
		document.DocMaster.submit();
	}
</script>
<script>
$(document).ready(function(){
  $("#myInput").on("keyup", function() {
    var value = $(this).val().toLowerCase();
    $("#myTable tr").filter(function() {
      $(this).toggle($(this).text().toLowerCase().indexOf(value) > -1)
    });
  });
});
</script>
</head>
<body>
<form method="post" name="DocMaster" id="DocMaster" autocomplete="off">
<div class="body_overlay"><div><img src="../images/loading11.gif" width="80px" height="80px"/></div></div>
<div class="container-fluid">
<div class="panel panel-default">
<div class="panel-heading" ><strong>Documents Master</strong>
	<div class="form-group" style="float: right;">
   		<label>Search</label>
    	<input style="height:22px;width:200px;" id="myInput" type="text" placeholder="Enter To Search...">
       <button title="PDF" name="docmaster" id="docmaster"  onclick='ToPdf();' style="float: right;background-color: #ececec; border: #ededed;"><i class="fa fa-file-pdf-o" aria-hidden="true" style="color:red; height: 20px; font-size: 18px; float: right;"></i></button>
 </div>

</div>
<div class="panel-body" style="background-color:#eeeeee;">
<div class="row">
    <div class="col-md-2 form-group">
        <label>Action</label><font style="color: red;">*</font>
        <? sel_property("ActionTyp","select CdId,CdDesc from " . TABLE_CODES . " WHERE CdType='DOC' order by CdSeq",'CdId','CdDesc',$ActionTyp,'1','0','','form-control input-sm','','ajax_combo3("DocMasterSave.php","#DocMaster","#Docname","",".body_overlay","ActionTyp");')?>
    </div>
	

    <div class="col-md-7 form-group" id="Docname"></div>
    <div class="col-md-3 form-group" id="DocShortname" style="display:none">
		<label>Document Short Name<font style="color: red;">*</font></label>
		<input type="text" name="DocShName" id="DocShName" value="<? echo $DocName;?>" class="form-control input-sm" placeholder="Enter Document Name">
	</div>
	<div class="col-md-3 form-group" id="DocumentType"> </div>
	<div class="col-md-3 form-group" id="DocCondi"> </div>
    <!-- Update button -->
    <div class="col-md-1 form-group" id="Divupdate">
        <input class="btn btn-success btn-sm" type="button" name="btn_update" id="btn_update" value="Update" style="margin-top:25px; width:100%;" onclick=''>
    </div>
    <!-- Update button -->
    <div class="col-md-2 form-group" id="DivAssLvl"></div>
    <div class="col-md-2 form-group" id="DivSession"></div>
    <div class="col-md-2 form-group" id="DivCourseLvl"></div>
    <div class="col-md-2 form-group" id="DivFaculty"></div>
    <div class="col-md-3 form-group" id="DivCourse"></div>
    <div class="col-md-1 form-group" id="DivAssign" style="padding-top: 25px;"></div>
    <div class="col-md-2 form-group" id="DivAddBtn" style="padding-top: 25px;"></div>
    <div class="col-md-2 form-group" id="DocEdit"></div>

</div>

</div>
</div>
<div id="DocList" class="table-responsive"></div>
<div id="DocMsg"></div>
</div>   
</form>
</body>
</html><script type="text/javascript">
		$(function() {
    $('.multiselect-ui').multiselect({
        includeSelectAllOption: true
    });
});
</script>