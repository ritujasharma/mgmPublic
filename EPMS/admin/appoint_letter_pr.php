<?php
require_once("../shared/config.php");
require_once("../shared/funclib/func_chklogs.php");
require_once("../shared/combo.php");

$fact_login=$_SESSION['froleid'];
$scrut_login=$_SESSION['scroleid'];
$hod_login=$_SESSION['hroleid'];

require_once("../shared/funclib/func_fetch.php");
require_once("../shared/funclib/func_alert.php");
require_once("../shared/funclib/func_combobox.php");
require_once("../shared/header_menu2.php");
require_once("../shared/table_config.php");
require_once("../shared/combo.php");
require_once("form_post.php");

$m_mode=$_REQUEST['mode'];
$sel_course=$_REQUEST['m_sel_course'];
$todays_date=date('Y-m-d');
$start_date=$_REQUEST['sdate'];
$end_date=$_REQUEST['edate'];
$auto_id=$_REQUEST['id']; 
 
if ($m_mode=="edit") 
{
	$query="select * from CtAppointPr where id='$auto_id' limit 1";
	$result = fexecute($query);
	while ($rows=farray_fetch($result)) 
	{
		$m_sel_session=$rows['SnNo'];
		$sel_faculty=$rows['FacId'];
		$m_sel_course=$rows['CoId'];
		$sel_branch=$rows['BrId'];
		$EmId=$rows['EmId'];
		$sel_subject=$rows['EsId'];
		$sel_center=$rows['CntId'];
		$sel_role=$rows['RoleId'];
		$sel_teacher=$rows['TId'];
		$start_date=$rows['FromDate'];
		$end_date=$rows['ToDate'];
		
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
<script type="text/javascript">
function save() 
{
	
	var html_elements = ['sel_session','sel_faculty','sel_course','sel_branch','EmId','sel_subject','sel_center','sel_role','sel_teacher','sdate','edate'];
	var html_captions = ['Session','Faculty','Course','Branch','Exam','Subject','Center','Role','Teacher','From Date','To Date'];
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

	document.appoint_letter.action="appoint_letter_pr_save.php?mode=add";
	return true;
}
function updatedata()
{
	document.appoint_letter.action="appoint_letter_pr_save.php?mode=edit&id=<? echo $auto_id; ?>";
	return true;
}
</script>
</head>
<body>
<form name="appoint_letter" method="post" autocomplete="off">
<div class="container-fluid">
	<div class="panel panel-default">
		<div class="panel-heading" style="padding-top:3px;padding-bottom:3px;"><strong>Generate Appoinment Letter For Practical Exam</strong></div>
		<div class="panel-body" style="background-color:#EEEEEE;">
			<? $width=100/12; $style="style='padding:0px 3px 0px 3px; border:0px;'"?>
			<div class="table-responsive">
				<table class="table table-responsive" border="0" width="100%" style="margin-bottom:0px;">
					<tr>
						<td width="<? echo $width; ?>%" <?echo $style;?>>
                        <? select_session("1","0","","form-control input-sm",$disabled); ?>
						</td>
		
						<td width="<? echo $width; ?>%" <?echo $style;?>>
						<? select_faculty("","1","","","form-control input-sm",$disabled); ?>
						</td>
						
						<td width="<? echo $width; ?>%" <?echo $style;?>>
						<label>Course</label>
						<? 
						$sql="select CfCoId, CoName from Courses WHERE CfFcId='$sel_faculty' and CfCoId IN(select CoId from CtScheduleBatch)";
                        sel_property("sel_course",$sql,"CfCoId","CoName",$m_sel_course,'1','1',$size,"form-control input-sm");
                         ?>
						</td>
						
						<td width="<? echo $width; ?>%" <?echo $style;?>>
						<? select_branch("1","","0","form-control input-sm","",$disabled);?>
						</td>
						
						<td width="<? echo $width; ?>%" <?echo $style;?>>
						 <? select_exam("1","","","form-control input-sm",$disabled); ?>
						</td>
						<td width="<? echo $width; ?>%" <?echo $style;?>>
						 <? select_subject("1","","","form-control input-sm",$disabled); ?>
						</td>
						
						<td width="<? echo $width; ?>%" <?echo $style;?>>
						<? 
							select_center("1","0","","form-control input-sm",$disabled," where CgId IN(select CentreId from CtScheduleBatch)"); ?>
					   </td>
					   
						<td width="<? echo $width; ?>%" <?echo $style;?>>
						<? select_role("1","","","form-control input-sm",$disabled," where role_id IN(select Role FROM CtScheduleBatch WHERE CentreId='$sel_center')"); ?>
						</td>
						
                         <td width="<? echo $width; ?>%" <?echo $style;?>> 
                         <? select_teacher("1","0","","form-control input-sm",$disabled," where TId IN(select TId from CtScheduleBatch where CentreId='$sel_center' and Role='$sel_role')"); ?>
                        </td>
						
						<td width="<? echo $width; ?>%" <?echo $style;?>>
						<label>From Date</label>
						<input type="date" name="sdate" min="<? echo $todays_date; ?>" id="sdate" value="<? echo $start_date; ?>" class="form-control input-sm">
                        </td>
						
						<td width="<? echo $width; ?>%" <?echo $style;?>>
						<label>To Date</label>
						<input type="date" name="edate" min="<? echo $todays_date; ?>" id="edate" value="<? echo $end_date; ?>" class="form-control input-sm">
						</td>
						
						<td width="<? echo $width; ?>%" <?echo $style;?>>
							<div style="margin-top:22px;">
							<?php if($m_mode=="edit"){ ?>
									<button type="submit" class="btn btn-primary btn-xs" onclick="return updatedata()" name="update">Update</button>
								<?} else {?>   
								<button class="btn btn-primary btn-xs" type="submit" name="btn_save" onclick="return save()">Save</button>
								<?}?>
								<a href="univ_home.php"><input class="btn btn-danger btn-xs" type="button" name="btn_back" value="Back"/></a>
							</div>
						</td>
					</tr>
				</table>
			</div>
		</div>
	</div>
</div>
<?if($sel_session!="" and $sel_faculty!="" and $m_sel_course!="" and $sel_branch!="" and $EmId!="" and $sel_subject!="" and $sel_center!=""){?>
<div class="col-md-8 col-md-offset-2">
	<div class="row">
		<div class="wrap">
			<table class="table mytable table-hover table-bordered table-inverse" style="margin-bottom:0px;">
				<tr style="background-color: #d8d6d4; color: Black;">
					<th width="06%" style="padding-left:10px;">No.</th>
					<th width="34%" style="padding-left:10px;">Name of Teacher</th>
					<th width="10%" style="padding-left:10px;">From Date</th>
					<th width="10%" style="padding-left:10px;">To Date</th>
					<th width="10%" style="padding-left:10px;">Generate PDF</th>
					<th width="10%" style="text-align:center;">Action</th>
				</tr>
			</table>
			<div class="inner_table">
				<table class="table mytable table-hover table-bordered table-inverse">
					<?php 
					$query = "SELECT * FROM CtAppointPr where SnNo='$m_sel_session' and FacId='$sel_faculty' and CoId='$m_sel_course' and BrId='$sel_branch' and EmId='$EmId' and EsId='$sel_subject' and CntId='$sel_center'";
					$result = fexecute($query);
					$m_count=0;
					while($rows=farray_fetch($result))
					{   $auto_id=$rows['id']; 
						$t_id = $rows['TId'];
						$tchr_name=get_val("select FullName from TeacherProfile where TId='$t_id'","FullName" );
						$start_date=$rows['FromDate'];
						$new_start_date = date("d/m/Y", strtotime($start_date));
						$end_date=$rows['ToDate'];
						$new_end_date = date("d/m/Y", strtotime($end_date));
						$m_count++; ?>
						
					<tr>
						<td width="06%" style="padding-left:10px;"><?php echo $m_count; ?></td>
						<td width="34%" style="padding-left:10px;"><?php echo $tchr_name; ?></td>
						<td width="10%" style="padding-left:10px;"><?php echo $new_start_date; ?></td>
						<td width="10%" style="padding-left:10px;"><?php echo $new_end_date; ?></td>	
						<td width="10%" style="padding-left:10px;">	
						<a href="letter_appointment_pr.php?id=<? echo $auto_id;?>" target="_blank">generatepdf</a>
						</td>
						
						<td width="10%" style="text-align:center;">
							<a href="appoint_letter_pr.php?mode=edit&id=<? echo $auto_id;?>" class="btn btn-primary btn-xs">Edit</a>&nbsp;
							<a href="appoint_letter_pr_save.php?mode=delete&id=<? echo $auto_id;?>&sel_session=<? echo $m_sel_session; ?>&sel_faculty=<? echo $sel_faculty; ?>&sel_course=<? echo $m_sel_course; ?>&sel_branch=<? echo $sel_branch; ?>&EmId=<? echo $EmId;?>&sel_subject=<?echo $sel_subject;?>&sel_center=<?echo $sel_center;?>&sel_role=<? echo $sel_role;?>&sel_teacher=<?echo $sel_teacher;?>&sdate=<?echo $start_date;?>&edate=<?echo $end_date;?>" class="btn btn-danger btn-xs" onclick="return confirm('Do You want to delete ?')">Delete</a>		
	
						</td>
					</tr>
					
					<?php }?>
				</table>
			</div>
		</div>
	</div>
</div>
<? } ?>
</form>
<footer id="main">
<?include("../shared/footer.php");?>	
</footer>
</body>
</html>