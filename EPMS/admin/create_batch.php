<?php
require_once("../shared/config.php");
require_once("../shared/funclib/func_chklogs.php");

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
 
$batch_size=$_REQUEST['batch_size'];
$cr_batch=$_REQUEST['cr_batch'];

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
	width: 600px;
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
label{
	font-size:12px;
}
</style>
<script type="text/javascript">
function save() 
{
	
	var html_elements = ['sel_session','ExmId','sel_sup_fact','sel_faculty','sel_course','sel_branch','EmId','sel_subject'];
	var html_captions = ['Academic Year','Name Of Examination','Super Faculty','Faculty','Course','Branch','Exam','Subject'];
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
}
</script>
</head>
<body>
<form name="create_batch" method="POST" autocomplete="off">
<div class="container-fluid">
	<div class="panel panel-default">
		<div class="panel-heading" style="padding-top:3px;padding-bottom:3px;"><strong>Create Batch</strong></div>
		<div class="panel-body" style="background-color:#EEEEEE;">
			
			<div class="row">
				<div class="col-md-12"> 
				
						<div class="col-md-3">	
							<? select_session("1","0","","form-control input-sm",$disabled);?>
						</div>
						
						<div class="col-md-3">	
							<? select_exm_def("1",0,"","form-control input-sm",$disabled,"where ExmStat='1' and SnNo='$sel_session'",$onclick) ?>
						</div>
						
						
						<div class="col-md-3">	
							<? select_Sfaculty("1","0","","form-control input-sm",$disabled); ?>
						</div>
						
						<div class="col-md-3">	
							<? select_faculty("","1","","","form-control input-sm",$disabled); ?>
						</div>	
				</div>
				
				<div class="col-md-12"> 
				
						<div class="col-md-3">	
							<? select_course("","1","0","","form-control input-sm",$disabled);?>
						</div>
						
						<div class="col-md-3">	
							<? select_branch("1","","0","form-control input-sm","",$disabled);?>
						</div>
						
						<div class="col-md-3">	
							<? select_exam("1","","","form-control input-sm",$disabled); ?>
						</div>
						
						<div class="col-md-3">	
							<? select_subject("1","","","form-control input-sm",$disabled); ?>
						</div>					
				</div>
				
				<div class="col-md-12">
				     <div class="col-md-3">
						<?	 select_center("1","0","","form-control input-sm",$disabled,"  where CgId IN(SELECT CgId from ". TABLE_ASSIGN_COLLEGE ." where FcId='$sel_faculty' and CoId='$m_sel_course'and BrId='$sel_branch' and EmId='$EmId' and Sub_id='$sel_subject' and Centre_type='PR')");
						?>
					 </div>
					 <div class="col-md-3">	
						<label>Batch Size</label>
						<?	
         				   $stu_count=get_val("select Batch_size from BatchMaster where SnNo='$m_sel_session' and ExmId='$ExmId' and FacId='$sel_faculty' and CoId='$m_sel_course' and BrId='$sel_branch' and EmId='$EmId' and EsId='$sel_subject'","Batch_size");
					
						?>		
						<input type="text" name="no_of_stu" id="no_of_stu" readonly class="form-control input-sm" value="<? echo $stu_count; ?>">
					</div>	
					<div class="col-md-3">	
							<div style="margin-top:21px;">
								<button class="btn btn-primary btn-sm" type="submit" name="cr_batch" id="cr_batch" onclick="return save()" value="cr_batch">Create Batch</button>
								<a href="univ_home.php"><input class="btn btn-danger btn-sm" type="button" name="btn_back" value="Back" /></a>
							</div>
				    </div>
			 </div>
		</div></div>
    </div></div>
<?
   if($cr_batch=='cr_batch')
   {
?>	
<div class="container-fluid">
<div class="col-md-12">
  
  	<div class="row">
			<div class="table-responsive">
				<table class="table mytable table-hover table-bordered table-inverse" style="margin-bottom:0px;">
					<tr style="background-color: #d8d6d4; color: Black;font-family:arial;">
						<th width="10%" style="padding-left:10px;">Sr. No</th>
						<th width="10%" style="text-align:center;">Name of Batch</th>
						<th width="10%" style="text-align:center;">From Date</th>
						<th width="10%" style="text-align:center;">To Date</th>
						<th width="10%" style="text-align:center;">From Time</th>

						<th width="10%" style="text-align:center;">To Time</th>
					</tr>


				</table>
			</div>
		</div>
 
  </div>
</div>
	
<?}?>	
	
</form>
<footer id="main">
<?include("../shared/footer.php");?>	
</footer>
</body>
</html>