<!DOCTYPE html>
<html lang="en">
<head>
	<style>
	.mytable>tbody>tr>td, .mytable>tbody>tr>th, .mytable>thead>tr>td, .mytable>thead>tr>th {
	    padding: 1px;
		font-size:12px!important;
	}
	.wrap table {
		width: 1300px;
	}

	table tr td {
	    border: 1px solid #eee; 
	}

	table.head tr td {
	    background: #eee;
	}

	.inner_table {
	    
	}
	</style>
	<script src="../js/jquery.js"></script>
</head>
<body>
<?php
include("../shared/header.php");
include("../shared/menu.php");
require_once('../shared/funclib/func_combobox.php');
check_board_logged();
$u_id=$_SESSION['u_id'];
$uname=$_SESSION['uname'];
extract($_POST);
?>
<form name="StuPhotoZip" id="StuPhotoZip" method="POST" autocomplete="off">
	<div class="container-fluid" style="margin-top:-20px">
		<div class="panel panel-default">
			<div class="panel-heading" style="padding-top:3px;padding-bottom:3px;"><strong>Download Student Photo</strong></div>
			<div class="panel-body" style="background-color:#EEEEEE;">
				<div class="col-md-12 col-md-offset-0" style="height:70px;">
					<div class="col-md-2 form-group">
						<label>Session<font style="color:red;"> *</font></label>
						<?php
							$sql="select concat(SnName,' ',SnYear) as session_name,SnNo from Sessions ORDER BY SnNo desc";
							sel_property("sel_session",$sql,"SnNo","session_name",$sel_session,"1","1","160","form-control");
						?>
					</div>
						
					<!-- div class="col-md-2 form-group">
						<label>Faculty<font style="color:red;"> *</font></label>
						<?php
						sel_property("sel_fac","select FcCode,FcDesc from Faculty","FcCode","FcDesc",$sel_fac,"1","1","160","form-control");
						?>
					</div> -->
						
					<!-- <div class="col-md-2 form-group">
						<label>Program<font style="color:red;"> *</font></label>
						<?php
							$sql="select distinct(a.CoCode), a.CoName from Courses as a inner join CoSchedules as b on a.CoCode=b.CShCoCode where a.CoFcCode='$sel_fac' and b.CShSnNO='$sel_session' $cond_uroles_1";
							sel_property("sel_course",$sql,"CoCode","CoName",$sel_course,"1","1","160","form-control");
						?>
					</div>

					<div class="col-md-2 form-group">
						<label>Category<font style="color:red;"> *</font></label>
						<?php 
							$sql="select code,name from rs_namespace where is_stop='$sel_course' $cond_cate";
							sel_property("sel_cat",$sql,"code","name",$sel_cat,"1","1","160","form-control");
						?>
					</div>
						
					<div class="col-md-2 form-group">
						<label>Semester<font style="color:red;"> *</font></label>
						<?php
							$sql_flag="select code from rs_namespace where type='stat_exam'";
							$res_flag=fexecute($sql_flag);
							while($row=F_db_fetch_array($res_flag)){
								$code[]=$row['code'];
							}
							$sql="select distinct(a.EmCode), a.EmName from Exams as a where a.EmCoCode='$sel_course'";
							sel_property("sel_exam",$sql,"EmCode","EmName",$sel_exam,"1","1","160","form-control");
						?>
					</div> -->
					<div class="col-md-2" style="margin-top: 25px;">
						<button class="btn btn-primary" type="submit" name="DownloadImg" id="DownloadImg" onclick="return DownloadImageZip()" value="Download">Download</button> 
					</div>
				</div>
			</div>
		</div>
	</div>
	<?php
		if($sel_session!=""){?>
			<div class="container-fluid" style="margin-top:20px">
				<div class="col-md-12">
					<div class="wrap">
						<table class="table mytable table-hover table-bordered table-inverse" style="margin-top:-20px;">
							<tr style="background-color: #d8d6d4; color: Black;font-family:arial;">
								<th width="03%" style="padding-left:10px;">No.</th>
								<th width="22%" style="padding-left:10px;">Candidate Name</th>
								<th width="17%" style="padding-left:10px;">PRN No.</th>
								<th width="08%" style="padding-left:10px;">Mobile No.</th>
							</tr>
						</table>
						<div class="inner_table" style="margin-top:-20px;">
						<table id="myTable" class="table mytable table-hover table-bordered table-inverse">
						<?php 
							$sql="select * from rs_stu_app where session='$sel_session' order by prn_no";
							$res_stud=fexecute($sql);
							$m_count=0;
							while ($rows = F_db_fetch_array($res_stud)) 
							{
								extract($rows);
								$Name=strtoupper($fname." ".$fath_name." ".$surname);
								?>
								<tr>
									<td width="03%" style="padding-left:10px;"><?php echo  ++$m_count; ?></td>
									<td width="22%" style="padding-left:10px;"><?php echo $Name; ?></td>
									<td width="17%" style="padding-left:10px;"><?php echo $prn_no; ?></td>
									<td width="08%" style="padding-left:10px;"><?php echo $mob_pa; ?></td>
									<Input type="hidden" name="StuPhoto[]" value="<?php echo $photo; ?>">
									<Input type="hidden" name="StuSign[]" value="<?php echo $sign; ?>">
								</tr>
						<? 	} ?>
						</table>
						</div>
					</div>
				</div>
			</div>
		<?php } ?>
</form>
<script> 
	function DownloadImageZip()
	{
		document.StuPhotoZip.target='_blank';	
		document.StuPhotoZip.action='StuPhotoZipSave.php';	
		return true;
	}
</script>
</body>
</html>