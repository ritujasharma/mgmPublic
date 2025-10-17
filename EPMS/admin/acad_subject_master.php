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
$auto_id=$_REQUEST['id']; 

$sel_sup_fact=$_REQUEST['sel_sup_fact'];
$sel_faculty=$_REQUEST['sel_faculty'];
$m_sel_course= $_REQUEST['sel_course']; 

if ($m_mode=="edit") 
{
	$query="select * from CtAcadSub where id='$auto_id' limit 1";
	$result = fexecute($query);
	while ($rows=farray_fetch($result)) 
	{
		$subject_name=$rows['EsName'];
		$subject_code=$rows['EsCode'];
		$course_code=$rows['CoCode'];
		$m_sel_course=$rows['CfCoId'];
		$faculty_code=$rows['FcCode'];
		$sel_faculty=$rows['CfFacId'];
		$sup_fac_code=$rows['SFacCode'];
		$sel_sup_fact=$rows['SFacId'];
		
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
	width: 1100px;
}
table tr td {
    border: 1px solid #eee;
	font-size:12px!important;
}
table.head tr td {
    background: #eee;
}
.inner_table {
    height: 400px;
    overflow-y: auto;
}
label{
	font-size:12px;
}
</style>
<script type="text/javascript">
function add() 
{
	var html_elements = ['sel_sup_fact','sel_faculty','sel_course','subject_name','subject_code'];
	var html_captions = ['Super Faculty','Faculty','Course','Subject Name','Subject Code'];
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
	
	document.acad_subject_master.action="acad_subject_master_save.php?mode=add";
	return true;
}

function savedata()
{
	document.acad_subject_master.action="acad_subject_master_save.php?mode=edit&id=<? echo $auto_id; ?>";
	return true;
}

</script>
</head>
<body>
<form name="acad_subject_master" method="POST" autocomplete="off">
<div class="container-fluid">
	<div class="panel panel-default">
		<div class="panel-heading" style="padding-top:3px;padding-bottom:3px;"><strong>Academic Subject Master</strong></div>
		<div class="panel-body" style="background-color:#EEEEEE;">
			<? $width=99/10; $style="style='padding:0px 3px 0px 3px; border:0px;'"?>
			<div class="table-responsive">
				<table class="table table-responsive" border="0" width="100%" style="margin-bottom:0px;">
					<tr>
			
						<td width="<? echo $width; ?>%" <?echo $style;?>> 
							<? select_Sfaculty("1","0","","form-control input-sm",$disabled); ?>
						</td>
						<td width="<? echo $width; ?>%" <?echo $style;?>>
							<? select_faculty("and SFacId='$sel_sup_fact' ","1","0","","form-control input-sm",$disabled); ?>
						</td>
						<td width="<? echo $width; ?>%" <?echo $style;?>>
							<? select_course("","1","0","","form-control input-sm",$disabled);?>
						</td>
					
					<?	if($m_mode=="edit")
						{ 
					?>     
					
							<td width="<? echo $width; ?>%" <?echo $style;?>>
							<label>Subject Code</label>
							<input type="text" name="subject_code" id="subject_code" value="<?echo $subject_code;?>" class="form-control input-sm" readonly>
							</td>
					
							<td width="<? echo $width; ?>%" <?echo $style;?>>
							<label>Subject Name</label>
							<input type="text" name="subject_name" id="subject_name" value="<?echo $subject_name;?>" class="form-control input-sm">
							</td>
				
						<?	} 
						
						?>
					  
						<td width="<? echo $width; ?>%" <?echo $style;?>>
							<div style="margin-top:21px;">
						<?	if($m_mode=="edit"){ ?>
								<button class="btn btn-primary btn-sm" type="submit" name="btn_save" onclick="return savedata()">Save</button>
								<a href="univ_home.php"><input class="btn btn-danger btn-sm" type="button" name="btn_back" value="Back" /></a>
								<?} else { ?>
								<a class="btn btn-success tp btn-sm" data-toggle="collapse" data-target="#add1">ADD SUBJECT</a>
								<?}?>
							</div>
						</td>
				</tr>
         		
				</table> 
				
				<?if($m_mode!="edit"){?>
				<div id="add1" class="collapse">
					<div class="col-md-3">
							<label>Subject Name</label>
		    				<input type="text" name="subject_name" class="form-control input-sm">
							</div>
							<div class="col-md-3">
		    			  <label>Subject Code</label>
						  <input type="text" name="subject_code" class="form-control input-sm">
						  </div> 
						  <div class="col-md-3">
		    				<input type="submit" name="subject_save" value="SAVE" class="btn btn-primary tp btn-sm" onclick="return add()" style="margin-top:20px;"> 
							<a href="univ_home.php"><input class="btn btn-danger btn-sm" type="button" name="btn_back" value="Back" style="margin-top:20px;"/></a>
						</div> 
				</div> 
				<?}?>  			
			</div>
		</div>
	</div>
</div>
<?if($sel_sup_fact!="" and $sel_faculty!="" and $sel_course!=""){?>
<div class="col-md-10 col-md-offset-1">
	<div class="row">
		<div class="wrap">
			<table class="table mytable table-hover table-bordered table-inverse" style="margin-bottom:0px;">
				<tr style="background-color: #d8d6d4; color: Black;font-family:arial;">
					<th width="07%" style="text-align:center;">No.</th>
					<th width="20%" style="text-align:center;">SuperFaculty</th>
					<th width="15%" style="text-align:center;">Faculty</th>
					<th width="25%" style="text-align:center;">Course</th>
					<th width="25%" style="text-align:center;">Subject</th>
					<th width="15%" style="text-align:center;">Action</th>
				</tr>
			</table>
			<div class="inner_table">
				<table class="table mytable table-hover table-bordered table-inverse">
					<?php 
			
				 	$query="SELECT * FROM CtAcadSub where SFacId='$sel_sup_fact' and CfFacId='$sel_faculty' and CfCoId='$m_sel_course'";
					$result = fexecute($query);
					$m_count=0;
					while($rows=farray_fetch($result))
						{
						$auto_id=$rows['Id'];
					    $SFacId=$rows['SFacId'];
				        $super_faculty=get_val("select SFacName from CtSuperFaculty where SFacId='$SFacId'","SFacName");
						$CfFacId = $rows['CfFacId'];
						$faculty=get_val("select FcDesc from Faculty where CfFacId='$CfFacId'","FcDesc");
						$CfCoId = $rows['CfCoId'];
						$coursename=get_val("select CoName from Courses where CfCoId='$CfCoId'","CoName");
						$EsName = $rows['EsName'];	
						$m_count++; ?>
						<tr>
							<td width="07%" style="padding-left:10px;"><?php echo $m_count; ?></td>
							<td width="20%" style="padding-left:10px;"><?php echo $super_faculty; ?></td>
							<td width="15%" style="padding-left:10px;"><?php echo $faculty; ?></td>
							<td width="25%" style="padding-left:10px;"><?php echo $coursename; ?></td>
							<td width="25%" style="padding-left:10px;"><?php echo $EsName; ?></td>
							<td width="15%" style="padding-left:30px;"><a href="acad_subject_master.php?mode=edit&id=<? echo $auto_id;?>"><i class="fa fa-pencil"></i></a></td>
						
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