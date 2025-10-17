<?php
require_once("../shared/config.php");
require_once("../shared/funclib/func_chklogs.php");
require_once("../shared/combo.php");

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

$start_date=$_REQUEST['sdate'];
$end_date=$_REQUEST['edate'];
$seminar_date=$_REQUEST['semdate'];
$te_id=$_REQUEST['TeId'];
$auto_id=$_REQUEST['id'];
$m_mode=$_REQUEST['mode'];
$todays_date=date('Y-m-d');
$label_name="Start Date";
if ($sel_role=='R5') 
{
	$label_name="Date Of Seminar";
}
if ($m_mode=="edit") 
{
	$query="select * from ". TABLE_ASSIGN_SEM ." where id='$auto_id' limit 1";
	$result = fexecute($query);
	while ($rows=farray_fetch($result)) 
	{
		$m_sel_session=$rows['SnNo'];
		$sel_division=$rows['Div_id'];
		$sel_district=$rows['Dis_id'];
		$sel_college=$rows['CgId'];
		$sel_role=$rows['RoleId'];
		$sel_teacher=$rows['TeId'];
		$start_date=$rows['Start_date'];
		/*$end_date=$rows['End_date'];*/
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
	width:1050px;
}
table tr td {
    border: 1px solid #eee;
	font-size:12px!important;
}
table.head tr td {
    background: #eee;
}
.inner_table {
    height: 320px;
    overflow-y: auto;
}
</style>
<script type="text/javascript">
function save() 
{
	var html_elements = ['sel_session','sel_division','sel_district','sel_college','sel_role','sel_teacher','sdate'];
	var html_captions = ['Session','Division','District','College','Role','Teacher','Start Date'];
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
	document.assign_seminar.action="assign_seminar_save.php?mode=add";
	return true;
}
function updatedata()
{
	document.assign_seminar.action="assign_seminar_save.php?mode=edit&TeId=<? echo $te_id; ?>";
	return true;
}
</script>
</head>
<body>
<form name="assign_seminar" id="assign_seminar" method="POST" autocomplete="off">
<div class="container-fluid">
	<div class="panel panel-default">
		<div class="panel-heading" style="padding-top:3px;padding-bottom:3px;"><strong>Assign Seminar For Teacher </strong></div>
		<div class="panel-body" style="background-color:#EEEEEE;">
			<? $width=100/9; $style="style='padding:0px 3px 0px 3px; border:0px;'"?>
			<div class="table-responsive">
				<table class="table table-responsive" border="0" width="100%" style="margin-bottom:0px;">
					<tr>
						<td width="<? echo $width; ?>%" <?echo $style;?>> 
							<? select_session("1","0","","form-control input-sm",$disabled); ?>
						</td>	
						<td width="<? echo $width; ?>%" <?echo $style;?>> 
							<? select_division("1","0","","form-control input-sm",$disabled); ?>
						</td>
						<td width="<? echo $width; ?>%" <?echo $style;?>> 
							<? select_district("1","0","","form-control  input-sm",$disabled); ?>
						</td>
						<td width="<? echo $width; ?>%" <?echo $style;?>> 
							<? select_college("1","0","","form-control input-sm",$disabled,"where CgId IN(SELECT CgId from ". TABLE_ASSIGN_COLLEGE ." where Div_id='$sel_division' and Dis_id='$sel_district' and Centre_type='TH')"); ?>
						</td>
						<td width="<? echo $width; ?>%" <?echo $style;?>> 
							<? select_role("1","0","","form-control input-sm",$disabled); ?>
						</td>	
						
						<?
							$sql="select TeId from ". TABLE_ASSIGN_ROLE ." where CntId='$sel_college' and RoleId='$sel_role'";
							$res=fexecute($sql);
							while($rows=farray_fetch($res))
							{
								$t_id[] = $rows['TeId'];
							}
						?>
						<td width="<? echo $width; ?>%" <?echo $style;?>> 
							<? select_teacher("0","0","","form-control  input-sm",$disabled," where TId IN ( '" . implode($t_id, "', '") . "' )"); ?>
						</td>
						<td width="<? echo $width; ?>%" <?echo $style;?>>
							<label><? echo $label_name; ?></label>
							<input type="date" name="sdate" min="<? echo $todays_date; ?>" id="sdate" value="<? echo $start_date; ?>" class="form-control input-sm">
						</td>
						

						<td width="<? echo $width; ?>%" <?echo $style;?>>
							<div style="margin-top:22px;">
								<?php if($m_mode=="edit"){ ?>
									<button type="submit" class="btn btn-primary btn-sm" onclick="return updatedata()" name="update">Update</button>
								<?} else {?>     
									<button class="btn btn-primary btn-sm" type="submit" name="btn_save" onclick="return save()" title="Click Here To Assign Seminar Schedule...!">Save</button>
								<?} ?>
									<a href="univ_home.php"><input class="btn btn-danger btn-sm" type="button" name="btn_back" value="Back"/></a>
							</div>
						</td>
					</tr>
				</table>
			</div>
		</div>
	</div>
</div>
<div class="col-md-10 col-md-offset-1">
	<div class="row">
		<div class="wrap">
			<table class="table mytable table-hover table-bordered table-inverse" style="margin-bottom:0px;">
				<tr style="background-color: #d8d6d4; color: Black;font-family:arial;">
					<th width="06%" style="padding-left:10px;">No.</th>
					<th width="34%" style="padding-left:10px;">Name of Teacher</th>
					<th width="10%" style="padding-left:10px;"><? echo $label_name; ?></th>
					<th width="10%" style="text-align:center;">Action</th>
				</tr>
			</table>
			<div class="inner_table">
				<table class="table mytable table-hover table-bordered table-inverse">
				<?php
				$query="select * from ". TABLE_ASSIGN_SEM ." where SnNo='$m_sel_session' and Div_id='$sel_division' and Dis_id='$sel_district' and CgId='$sel_college' and RoleId='$sel_role'";
				$result = fexecute($query);
				$m_count=0;
				while($rows=farray_fetch($result))
				{
					$auto_id=$rows['id'];
					$t_role=$rows['RoleId'];
					$tc_id = $rows['TeId'];
					$t_name =get_val("select TId,FullName from " . TABLE_TPROFILE . " where TId='$tc_id'","FullName");
					$start_date=$rows['Start_date'];
					$end_date=$rows['End_date'];
					$m_count++; ?>
					<tr>
						<td width="06%" style="padding-left:10px;"><?php echo $m_count; ?></td>
						<td width="34%" style="padding-left:10px;"><?php echo $t_name; ?></td>
						<?
							$start_date=date("d/m/Y", strtotime($start_date));
						?>	
						
						<td width="10%" style="padding-left:10px;"><? echo $start_date;?></td>
						<td width="10%" style="text-align:center;">
							<a href="assign_seminar.php?mode=edit&id=<? echo $auto_id;?>" class="btn btn-primary btn-xs">Edit</a>&nbsp;
							<a href="assign_seminar_save.php?mode=delete&id=<? echo $auto_id;?>&sel_session=<? echo $m_sel_session; ?>&sel_division=<? echo $sel_division; ?>&sel_district=<? echo $sel_district; ?>&sel_college=<? echo $sel_college; ?>&sel_role=<? echo $sel_role;?>" class="btn btn-danger btn-xs" onclick="return confirm('Do You want to delete ?')">Delete</a>
						</td>
					</tr>
				<?php } ?>
				</table>
			</div>
		</div>
	</div>
</div>
	<input type="hidden" name="id" value="<? echo $auto_id; ?>" />
</form>
<footer id="main">
<?include("../shared/footer.php");?>	
</footer>
</body>
</html>