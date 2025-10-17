<?php
ini_set("display_errors","0");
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
require_once("../shared/funclib/func_combobox.php");
require_once("../shared/table_config.php");
require_once("../shared/header_menu2.php");
require_once("../shared/combo.php");
require_once("form_post.php");
$disabled="disabled";
$href="#";
$target="";
if($sel_faculty!="" and $m_sel_course!="" and $sel_branch!="" and $EmId!=""){ 
	$disabled="";
	$href="list_subjects_pdf.php?a=".base64_encode($EmId)."&b=".base64_encode($sel_branch)."&c=".base64_encode($m_sel_course)."&d=".base64_encode($sel_faculty);
	$target="_blank";
}
?>
<!DOCTYPE html>
<html>
<head>
<style type="text/css">
.errorMsg {  /* for error messages */
	color: red;
}
.errorMsg1 {  /* for error messages */
	color: green;
}
</style>
<style>
.mytable>tbody>tr>td, .mytable>tbody>tr>th, .mytable>thead>tr>td, .mytable>thead>tr>th {
    padding: 2px;
	font-size:12px!important;
}
.wrap table {
	width: 1240px;
}
table tr td {
    border: 1px solid #eee; 
	font-size:12px!important;
}
table.head tr td {
    background: #eee;
}
.inner_table {
    height: 390px;
    overflow-y: auto;
}
</style>
</head>
<body>
<form name="sub_list" method="post" autocomplete="off"> 
    <div class="container-fluid">
        <div class="panel panel-default">
			<div class="panel-heading col-md-12" style="padding: 5px 0px 5px 0px;">
				<div class="col-md-11" style="margin-left:0px; padding-top:1px;"><b>List of Subject</b></div>
				<div class="form-group col-md-1" style="text-align:right; margin-bottom:0px;">
					<a href='<?echo $href;?>' class="btn btn-info btn-xs" <?echo $disabled;?> target="<?echo $target;?>">Print</a>
					<a href='create_subject_new.php' class="btn btn-info btn-xs">Add</a>
				</div>
			</div>
			<div class="panel-body">
				<div class="col-md-12" STYLE="margin-top:10px">
					<div class="col-md-2">
						<? select_faculty("","1","","","form-control input-sm",""); ?>
					</div>
					<div class="col-md-2">
						<? select_course("","1","","","form-control input-sm",""); ?>
					</div>
					<div class="col-md-2">
						<? select_branch("1","","","form-control input-sm",""); ?>
					</div>
					<div class="col-md-2">
						<? select_exam("1","","","form-control input-sm",""); ?>
					</div>
				</div>
			</div>
			<?if($sel_faculty!="" and $m_sel_course!="" and $sel_branch!="" and $EmId!=""){?>
			<div class="col-md-12" STYLE="margin-top:15px">
				<div class="wrap">
					<table class="table mytable table-hover table-bordered table-inverse" style="margin-bottom:0px;">
						<tr style="background-color: #d8d6d4; color: Black;font-family:arial;">
							<th width="03%" style="padding-left:05px;">No.</th>
							<th width="21%" style="padding-left:05px;">Course Name</th>
							<th width="08%" style="padding-left:05px;">Branch Name</th>
							<th width="16%" style="padding-left:05px;">Exam Name</th>
							<th width="26%" style="padding-left:05px;">Subject Name</th>
							<th width="08%" style="padding-left:05px;">Subject Type</th>
							<th width="09%" style="padding-left:05px;">Subject Head</th>
							<th width="09%" style="text-align:center;">Min / Max Marks</th>
						</tr>
					</table>
					<div class="inner_table">
						<table class="table mytable table-hover table-bordered table-inverse">
							<?
								$query="SELECT * FROM ExamSub where EsParent='S' and EsEmId='$EmId' ORDER BY EsId desc";
								$result =fexecute($query);
								$m_cnt=0;
								while($data=farray_fetch($result))
								{
									$EsCode=$data['EsCode'];
									$EsName=$data['EsName'];
									$EsId=$data['EsId'];
									$EsEmId=$data['EsEmId'];
									$count=get_val("select count(*) as cnt from " . TABLE_EXAMSUB . " where EsCode='$EsCode' and EsName='$EsName' and EsEmId='$EsEmId'","cnt");
									$EsStrId=$data['EsStrId'];
									$EsStrName=get_val("select branch_name from branch where CfBrId='$EsStrId'","branch_name");
									$EsSeSr=$data['EsSeSr'];
									$EsThPr=$data['EsThPr'];
									$EsMaxMarks=$data['EsMaxMarks'];
									$EsPassMarks=$data['EsPassMarks'];
									$emcode=get_val("select EmCode from ". TABLE_EXAMS ." where EmId='$EsEmId'","EmCode");
									$type=get_val("Select name from namespace where code='$EsThPr' and type='stype' limit 1","name");
									$sel_courseId=get_val("select EmCoCode from " . TABLE_EXAMS . " where EmId='$EsEmId'","EmCoCode");
									$sel_course=get_val("select CoName from " . TABLE_COURSES . " where CoCode='$sel_courseId'","CoName");
									$sem_name=get_val("select EmName from " . TABLE_EXAMS . " where EmId='$EsEmId'","EmName");
							?>
									<tr>
										<td rowspan="<?echo $count;?>" width="03%" style="padding-left:05px; vertical-align:middle;"><? echo ++$m_cnt;?></td>
										<td rowspan="<?echo $count;?>" width="21%" style="padding-left:05px; vertical-align:middle;"><? echo $sel_course;?></td>
										<td rowspan="<?echo $count;?>" width="08%" style="padding-left:05px; vertical-align:middle;"><? echo $EsStrName;?></td>
										<td rowspan="<?echo $count;?>" width="16%" style="padding-left:05px; vertical-align:middle;"><? echo $sem_name;?></td>
										<td rowspan="<?echo $count;?>" width="26%" style="padding-left:05px; vertical-align:middle;"><? echo $EsName;?></td>
										<td width="08%" style="padding-left:05px; vertical-align:middle;"><font color="red"><b><? echo $type;?></b></font></td>
										<td width="09%" style="padding-left:05px; vertical-align:middle;"><font color="red"><b></b></font></td>
										<td width="09%" style="text-align:center; vertical-align:middle;"><font color="red"><b><? echo $EsPassMarks." / ".$EsMaxMarks;?></b></font></td>
									</tr>
									
									<? 
										$sql1="select EsThPr,CfEsHead,EsMaxMarks,EsPassMarks from " . TABLE_EXAMSUB . " where EsParent!='S' and EsCode='$EsCode' and EsEmId='$EsEmId'";
										$res1=fexecute($sql1);
										while($data1=farray_fetch($res1))
										{
											$thpr1=$data1['EsThPr'];
											$thpr1=get_val("Select name from namespace where code='$thpr1' and type='stype' limit 1","name");
											$EsHead=$data1['CfEsHead'];
											$HeadDesc=get_val("Select Head from " . TABLE_SUBHEAD . " where HeadCode='$EsHead'","Head");
											$marks1=$data1['EsMaxMarks'];
											$marks2=$data1['EsPassMarks']; ?>
											<tr>
												<td style="padding-left:05px; vertical-align:middle;"><? echo $thpr1; ?></td>
												<td style="padding-left:05px; vertical-align:middle;"><? echo $HeadDesc; ?></td>
												<td style="text-align:center; vertical-align:middle;"><? echo $marks2." / ".$marks1; ?></td>
											</tr>
									<? }
								}
							?>
						</table>
					</div>
				</div>
			</div>
			<?}?>
		</div>
	</div>
</form>
<?php include ("../shared/footer.php");?>
</body>
</html>