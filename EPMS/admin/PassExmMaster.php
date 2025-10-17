<?
$ShowHeader='1';
$ShowFooter='1';
require_once("../shared/shared_files.php");
$Url="PassExmSave.php";
$FormID="#Passexm";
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
			if (checkBox.checked == true)
			{
				$("#"+id1).prop('checked', true);
			}else{
				$("#"+id2).prop('checked', false);
			}
		}
		else{
			
			if (checkBox.checked == true){
				$("#"+id2).prop("disabled",false);//document.getElementById(id2).removeAttribute("disabled");
			}else
			{
				$("#"+id2).val("");//document.getElementById(id2).value="";
				$("#"+id2).prop("disabled",true);
			}
		}
		
	} 
	function assn_doc_do_this()
	{
		var checkboxes = document.getElementsByName('ChkDocId[]');
		var textboxes = document.getElementsByName('DocOrder[]');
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
</script>
</head>
<body>
<form method="post" name="Passexm" id="Passexm" autocomplete="off">
<div class="body_overlay"><div><img src="../images/loading11.gif" width="80px" height="80px"/></div></div>
<div class="container-fluid">
<div class="panel panel-default">
<div class="panel-heading" style="padding-top:3px;padding-bottom:3px;"><strong>Passed Examination Master</strong></div>
<div class="panel-body" style="background-color:#eeeeee;">
<div class="row">
	<div class="col-md-2 form-group">
        <label>Action</label><font style="color: red;">*</font>
        <?  $onclick='ajax_combo3("'.$Url.'","'.$FormID.'","#td_session","",".body_overlay","ActionTyp");';
        sel_property("ActionTyp","select CdId,CdDesc from " . TABLE_CODES . " WHERE CdType='PasExm' order by CdSeq",'CdId','CdDesc',$ActionTyp,'1','0','','form-control input-sm','',$onclick);?>
    </div>
    <div class="col-md-2 form-group" id="td_session" style="display: none;">
        <? $onclick='ajax_combo3("'.$Url.'","'.$FormID.'","#DivFaculty","",".body_overlay","Faculty");';
        select_session('1','1',$size,'form-control input-sm','0','',$onclick);?>
    </div>
    <div class="col-md-2 form-group" id="DivFaculty" style="display: none;">
    	<?$onclick='ajax_combo3("'.$Url.'","'.$FormID.'","#DivCourse","",".body_overlay","Courses");';
    	select_faculty($condition,"1","1",$size,'form-control input-sm','0',$onclick,"",$name,$value,'1');?>
    </div>
  <!--   <div class="col-md-3 form-group" id="DivCollege">
    	<?
    	//$onclick='ajax_combo3("'.$Url.'","'.$FormID.'","#DivCourse","",".body_overlay","Courses");';
		//select_college("1","","","form-control input-sm chosen",$disabled," where CfFcId='$sel_faculty'","",$onclick,'1');?>
    </div> -->
    <div class="col-md-3 form-group" id="DivCourse" style="display: none;">
    	<? 
    	$onclick='ajax_combo3("'.$Url.'","'.$FormID.'","#EntranceExm","",".body_overlay","EntranceExm");';	
    	select_course($condition,"1","1",$size,"form-control input-sm chosen",$disabled,$onclick,'','','','1');?>
    </div>
    <div class="col-md-2 form-group" id="DivPassExmName" style="display: none;">
		<label>Passed Exam Name <span style="color:red">*</span></label>
		<input type="text" name="PassExmName" id="PassExmName" value="<? echo $PassExmName;?>" class="form-control input-sm" placeholder="Passed Exam Name">
	</div>
	<div class="col-md-2 form-group" id="DivPassShExmName" style="display: none;">
	<label>Passed Exam Short Name<span style="color:red">*</span></label>
	<input type="text" name="PassShExmName" id="PassShExmName" value="<? echo $PassShExmName;?>" class="form-control input-sm" placeholder="Passed Exam Short Name">
	</div>
    
    <div class="col-md-2 form-group" style="padding-top: 25px;display: none;" id="DivBtn">
    	<input type="button" name="AddExm" id="AddExm" value="Add" class="btn btn-primary btn-sm" onclick='ajax_combo3("PassExmSave.php","#Passexm","#LisPassExm","",".body_overlay","AddEntranceExm");'>
    	<input type="button" name="Back" id="Back" value="Back" class="btn btn-danger btn-sm" onclick='window.location.href="univ_home.php"'> 
    </div>
</div>
</div>

</div>
<div id="LisPassExm" class="table-responsive"><?include 'PassExmTbl.php';?></div>
</div>   

</form>
</body>
</html>