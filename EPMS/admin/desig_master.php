<?php
ini_set("display_errors","0");
require_once("../shared/config.php");
require_once("../shared/funclib/func_chklogs.php");
$fact_login=$_SESSION['froleid'];
$scrut_login=$_SESSION['scroleid'];
$hod_login=$_SESSION['hroleid'];
require_once("../shared/funclib/func_fetch.php");
require_once("../shared/funclib/func_combobox.php");
require_once("../shared/table_config.php");
require_once("../shared/header_menu2.php");
require_once("../shared/combo.php");
require_once("form_post.php");
?>
<!DOCTYPE html>
<head>
<meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
<style type="text/css">
.table>thead>tr>th{vertical-align: middle!important;}
.mytable>tbody>tr>td, .mytable>tbody>tr>th, .mytable>thead>tr>td, .mytable>thead>tr>th {
    padding: 5px;
	font-size:12px!important;
	border: 1px solid #eee;
}
.mytable>tbody>tr>td{
    border-right: 0px;
}
.mytable{
    width: 100%;
    table-layout: fixed;
}

.mytable tbody{
  display:block;
  width: 100%;
  overflow: auto;
  height: 300px;
   border: 1px solid #ccc;
}
.mytable tbody tr{
	display: inline-table;
	width: 100%;
}
.mytable thead tr {
   display: inline-table;
   width: 100%;
}
.top-table tr td {
    border-top: none!important;
	font-size:12px!important;
}
.top-table tr th {
    border: 1px solid #d8d6d4;} 
.panel-default>.panel-heading{
    padding: 10px!important;
    text-align: center!important;
    font-size: 14px!important;
    text-transform: uppercase!important;
}
.custom-btn{padding: 5px 30px;
background-color: #be923e;
color: #fff;
font-size: 11.5px;
text-transform: capitalize;
letter-spacing: 1;}
</style>
<script type="text/javascript">
function chk()
{
	var html_elements = ["desig_name" ,"sel_desig_type"];
	var html_captions = ["Designation Name" ,"Designation Type"];
	for (var i = 0, len = html_elements.length; i < len; i++) {
		var html=html_elements[i];
		var spj=html_captions[i];
		var avg=document.getElementsByName(html)[0].value;
		if(avg=='')
		{
			alert("Please Enter " + spj + "...!");
			document.getElementsByName(html)[0].focus();
			return false;
		}	
	}
	//document.desig_form.action="desig_master_save.php"
	return true;
}
function PrintAcadSub()
{
    document.desig_form.action="design_master_pdf.php";
	return true;
}
</script>
</head>
<body>
<?
$btn_val='Save';
$m_mode=$_REQUEST['mode'];
$DesId = $_REQUEST['DesId'];
$btn_save = $_REQUEST['btn_save'];
$desig_name = $_REQUEST['desig_name'];
$sel_desig_type_new = $_POST['sel_desig_type'];

if($m_mode=='edit')
{
	$btn_val='update';
	$sql_edit="select * from " . TABLE_DESIGMASTER . " where DesId='$DesId'";
	$res_edit=fexecute($sql_edit);
	$data_edit=farray_fetch($res_edit);
	$DesName=$data_edit['DesName'];
	$sel_desig_type=$data_edit['DesType'];
	//$disabled="disabled";
}

if($btn_save=='update')
{
	$sql_update ="update " . TABLE_DESIGMASTER . " set DesName ='$desig_name',DesType ='$sel_desig_type_new' where DesId ='$DesId' limit 1";
	$res_update=fexecute($sql_update);

	if($res_update)
	{
		alert_sucess("desig_master.php","Designation Details Updated Successfully...!");
	}
	else
	{
		alert_fail("desig_master.php","Unable To Update Designation Details...!");
	}
}
?>
<?
if($m_mode=='delete')
{
	$sql_delete ="update " . TABLE_DESIGMASTER . " set DesStat ='0' where DesId ='$DesId'  limit 1";

	$res_delete=fexecute($sql_delete);

	if($res_delete)
	{
		alert_sucess("desig_master.php","Designation Details Deleted Successfully...!");
	}
	else
	{
		alert_fail("desig_master.php","Unable To Delete Designation Details...!");
	}
}
?>

<?
if($btn_save=='Save')
{
	$Des_order =get_val("select DesOrder from " . TABLE_DESIGMASTER . " where DesStat='1' order by DesOrder desc limit 1","DesOrder");
	$Des_order = $Des_order+1;
	$chk_dupli=get_val("select count(*) as cnt from " . TABLE_DESIGMASTER . " where DesName='$desig_name' and DesType='$sel_desig_type'","cnt");
	if($chk_dupli=='0')
	{
		$sql_insert ="INSERT INTO " . TABLE_DESIGMASTER . " (DesCode, DesName, DesShName, DesType, DesStat, DesOrder) VALUES
		('','$desig_name','','$sel_desig_type','1','$Des_order')";
		$result = fexecute($sql_insert);
		if($result)
			{
				alert_sucess("desig_master.php","Designation Added Successfully...!!");
				exit;
			}
			else
			{
				alert_fail("desig_master.php","Unable To Add New Designation. Try again...!!");
				exit;
			}
	}else{

		alert_fail("desig_master.php","Designation Record Already exist...!!");
				exit;
	}

}	
?>
<div class="container-fluid">
	<div class="panel panel-default">
		<div class="panel-heading" style="padding-top:3px;padding-bottom:3px;"><strong>Designation</strong></div>
		<div class="panel-body" style="background-color:#eeeeee;">
			<div class="col-md-7 col-md-offset-3">
			<form method="post" name="desig_form" autocomplete="off">
				<div class="table-responsive">
					<table class="top-table table table-responsive" border="0" width="100%" style="margin-bottom:0px;">
						<tr>
							<td width="20%">
								<label><b>Designation Name :</b><font color="red">*</font></label>
								<input type="text" name="desig_name" id="desig_name" class="form-control input-sm" value="<? echo $DesName;  ?>">
							</td>
							<td width="20%">
								<?php select_desig_type('','0',$required,$size,'form-control input-sm',$disabled);?>
							</td>
							<td width="20%">
								<div style="margin-top:22px;">
								<input type="submit" name="btn_save" id="btn_save" onclick="return chk()" class="btn custom-btn" value="<? echo $btn_val; ?>">
								</div>
								
								<div style="margin-top: -29px;margin-left: 54%;">
								 <input formtarget="_blank" type="submit" name="printBtn" id="printBtn" value="Pdf" class="btn custom-btn" style="width:100%;" onclick="return PrintAcadSub();" />
								 </div>
							</td>
						</tr>
					</table>
				</div>
			</form>
			</div>
		</div>
	</div>
	<input type="hidden" name="mode" value="<?echo $m_mode;?>">
	<div class="col-md-8 col-md-offset-2">
		<?php
			$query = "select * from " . TABLE_DESIGMASTER ." where DesStat ='1'";
			$result = fexecute($query);
			$m_count = 0;
		?>
		<table class="table table-responsive mytable">
			<thead>
			<tr style="background-color: #d8d6d4; color: Black;font-family:arial;">
			<th width="5%">Sr. No.</th>
			<th width="58%">Designation Name</th>
			<th width="24%">Designation Type</th>
			<th width="12%">Action</th>
			</tr>
			</thead>
			<tbody>
		<?
			while($rows = farray_fetch($result))
			{	
				$Designation_Id = $rows['DesId'];
				$Designation_Name = $rows['DesName'];
				$Designation_Type = $rows['DesType'];
				$m_count ++;
			
		?>
			<tr>
				<td width="5%"><? echo $m_count; ?></td>
				<td width="60%"><? echo $Designation_Name; ?></td>
				<td width="25%"><? echo $Designation_Type; ?></td>
				<td width="10%"><a href="desig_master.php?mode=edit&DesId=<?echo $rows['DesId'];?>"><i class="fa fa-pencil" style="color: #000;"></i></a> | <a href="desig_master.php?mode=delete&DesId=<?echo $rows['DesId'];?>" onclick="return confirm('Are you sure?')"><i class="fa fa-trash-o" style="color: #ff0000;"></i></a></td>
			</tr>
		<?
			}
		?>
			</tbody>
		</table>
		
	</div>
</div>
<? require_once("../shared/footer.php");?>
</body>
</html>