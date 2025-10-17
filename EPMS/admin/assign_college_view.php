<?php
require_once("../shared/config.php");
require_once("../shared/funclib/func_chklogs.php");
$fact_login=$_SESSION['froleid'];
$scrut_login=$_SESSION['scroleid'];
$hod_login=$_SESSION['hroleid'];

if($fact_login){
	check_faculty_logged();
}
elseif($scrut_login){
	check_scrutny_logged();
}
elseif($hod_login){
	check_hod_logged();
}
else{
	header("Location: ../index.php");
}
require_once("../shared/funclib/func_fetch.php");
require_once("../shared/funclib/func_alert.php");
require_once("../shared/funclib/func_combobox.php");
require_once("../shared/header_menu2.php");
require_once("../shared/table_config.php");
require_once("../shared/combo.php");
require_once("form_post.php");
$m_mode=$_REQUEST['mode'];

$id=$_REQUEST['id'];
$th_sr_no=$_REQUEST['th_sr_no'];
if ($m_mode=='edit') 
{
	$sql="select * from ".TABLE_ASSIGN_COLLEGE ." where id='$id' and Centre_type='TH'";
	$res=fexecute($sql);
	while ($data=farray_fetch($res)) 
	{
		$id=$data['id'];
		$sel_session=$data['SnNo'];
		$m_sel_session=$sel_session;
		$sel_division=$data['Div_id'];
		$sel_district=$data['Dis_id'];
		$sel_faculty=$data['FcId'];
		$sel_college=$data['CgId'];
		$th_sr_no=$data['th_sr_no'];
		
	}
	
}

?>
<!DOCTYPE html>
<html>
<head>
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
</style>
<script>
function selection()
{ 
	var html_elements = ['sel_session','sel_division','sel_district','sel_faculty'];
	var html_captions = ['Session','Division','District','Faculty'];
	for (var i = 0, len = html_elements.length; i < len; i++)
	{
		var html=html_elements[i];
		var spj=html_captions[i];
		var avg=document.getElementsByName(html)[0].value;
		if(avg=='')
		{
			alert("Please Select " + spj + "...!");
			document.getElementById(html).focus();
			return false;
		}	
	}	
	
	/*var sel_clg = document.assign_center.elements['assign[]'];
	var count=0;
	for(var i=0; i < sel_clg.length; i++)
	{   
        var value=sel_clg[i].value;
		if(value!='blank')
		{
			var name=sel_clg[i].checked;
			if(name == true)
			{
				count++;
			}
		}

	}
	if(count==0)
	{
		alert("Please select atleast one colllege..!");
		return false;	
	}*/
	
    document.assign_center.action="assign_college_save.php";
	return true;
}
function update() 
{
	document.assign_center.action="assign_college_save.php?mode=edit&id=<? echo $id;?>";
	return true;
}
function cap()
{
	document.assign_center.action="assign_college_save.php";
	return true;
}
function do_this(){
	var checkboxes = document.getElementsByName('assign[]');
	var dis_boxes= document.getElementsByName('disabled_arr[]');
	var button = document.getElementById('toggle');

	if(button.value == 'Select All'){
		for (var i in checkboxes){

			checkboxes[i].checked = 'FALSE';
		}
		button.value = 'Deselect'
	}else{
		for (var i in checkboxes){
			checkboxes[i].checked = '';
		}
		button.value = 'Select All';
	}
}

</script>
</head>
<body>
<form name="assign_center" id="assign_center" method="POST" autocomplete="off">
<div class="container-fluid">
<div class="col-md-8 col-md-offset-2">
	<h4>All Theory Center Details</h4>
		<div class="row">
			<div class="">
				<table class="table mytable table-hover table-bordered table-inverse" style="margin-bottom:0px;width: 100%;">
					<tr style="background-color: #d8d6d4; color: Black;font-family:arial;">
						<th width="20%" style="text-align:center;">Center No</th>
						<th width="20%" style="padding-left:10px;">Theory Center College Code</th>
						<th width="20%" style="padding-left:10px;">Name Of Theory Center</th>
						<th width="20%" style="text-align:center;">Action</th>
					</tr>
				</table>
				<div class="">
					<table class="table mytable table-hover table-bordered table-inverse" style="width: 100%;">
						<?
					echo $query="select * from ". TABLE_ASSIGN_COLLEGE ." where Centre_type='TH'";
					$res=fexecute($query);
					while ($data=farray_fetch($res)) 
					{
						$id=$data['id'];
						$cap_sr_no=$data['th_sr_no'];
						$CgId=$data['CgId'];
						$center_code=get_val("select CgCode from ". TABLE_COLLEGE ." where CgId='$CgId'","CgCode");
						$center_name=get_val("select CgName from ". TABLE_COLLEGE ." where CgId='$CgId'","CgName");
				 ?>
						<tr>
							<td width="20%" style="text-align:center;">
								<input type="text" name="sr_no_cap[]" value="<? echo $cap_sr_no; ?>" style="width: 30%"></td>
							<td width="20%" style="padding-left:10px;"><input type="hidden" name="<? echo $center_code;?>" value="<? echo $center_code;?>"><? echo $center_code;?></td>
							<td width="20%" style="padding-left:10px;"><? echo $center_name;?></td>
							<td width="20%" style="text-align:center;"> <a href="assign_college.php?mode=edit&id=<? echo $id; ?>" class="btn btn-success btn-xs">Edit</a> &nbsp;&nbsp;<a href="assign_college_save.php?mode=delete&id=<? echo $id; ?>" class="btn btn-danger btn-xs" onclick="return confirm('Do You want to delete ?')">Delete</a>
							</td>
						</tr>
						<input type="hidden" name="code[]" value="<? echo $center_code;?>">
						<? } ?>
						<tr>
							<td width="" style="text-align:center;" colspan="4"><input type="submit" name="btn_up" value="save" class="btn btn-primary btn-xs" onclick="return cap()"></td>
						</tr>
					</table>
				</div>
			</div>
		</div>
	</div>
</div>
</form>
<footer id="main">
<?include("../shared/footer.php");?>	
</footer>
</body>
</html>