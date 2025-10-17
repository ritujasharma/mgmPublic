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
$EmId=$_REQUEST['EmId'];
$condition="order by EmSrNo DESC limit 1";
if($m_mode=='edit')
{
	$sql_edit="select * from " . TABLE_EXAMS . " where EmId='$EmId'";
	$res_edit=fexecute($sql_edit);
	$data=farray_fetch($res_edit);
	$m_sel_course=$data['CfCoId'];
	$sel_faculty=get_val("select CfFcId from " . TABLE_COURSES . " where CfCoId='$m_sel_course'","CfFcId");
	$m_txt_srno=$data['EmSrNo'];
	$m_txt_code=$data['EmCode'];	
	$m_txt_name=$data['EmName'];
	$m_txt_branch=$data['EmStreams'];
	$m_txt_sub=$data['EmTotSub'];
	$m_txt_marks=$data['EmMaxTot'];
	$Pass_per=$data['EmPassPC'];
	$sel_branch=$data['CfBrId'];
	$pieces = explode(".", $Pass_per);
	$m_txt_per1=$pieces[0];
	$m_txt_per2=$pieces[1];
	$m_chk_colg_exam=$data['EmColg'];
	$disabled='disabled';
	if($m_txt_srno!='0'){
		$EmSrNo=$m_txt_srno-1;
	}
	$condition="";
}
?>
<!DOCTYPE html>
<head>
<meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
<style type="text/css">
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
    height: 310px;
    overflow-y: auto;
}
</style>
<script type="text/javascript">
function chk()
{
	var html_elements = ["sel_faculty","sel_course","txt_code","txt_name","txt_sub","txt_marks","txt_per1"];
	var html_captions = ["Faculty","Course","Exam Code","Exam Name","Total Subjects","Total Marks","Passing Percentage"];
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
	document.exam_info.action="exam_save.php"
	return true;
}
</script>
</head>
<body>
<div class="container-fluid">
	<div class="panel panel-default">
		<div class="panel-heading" style="padding-top:3px;padding-bottom:3px;"><strong>Create Exam</strong></div>
		<div class="panel-body" style="background-color:#eeeeee;">
			<? $width=100/10; $style="style='padding:0px 4px 0px 4px; border:0px; white-space:nowrap;'"?>
			<form method="post" name="exam_info" autocomplete="off">
				<div class="table-responsive">
					<table class="table table-responsive" border="0" width="100%" style="margin-bottom:0px;">
						<tr>
							<td width="<? echo $width; ?>%" <?echo $style;?>>
								<?php select_faculty("","1","1","","form-control input-sm",$disabled); ?>
							</td>
							<td width="<? echo $width; ?>%" <?echo $style;?>>
								<?php select_course("","1","1","","form-control input-sm",$disabled); ?>
							</td>
							<td width="<? echo $width; ?>%" <?echo $style;?>>
								<?php select_branch("1","1","","form-control input-sm",$disabled); ?>
							</td>
							<? $cnt_sem=get_val("Select Count(*) as cnt from Exams where CfCoId='$m_sel_course' and CfBrId='$sel_branch'","cnt");?>
							<td width="<? echo $width; ?>%" <?echo $style;?>>
								<label><b>Previous Exam</b><font color="red">*</font></label>
								<?if($cnt_sem=='0' or $m_txt_srno=='1'){?>
								<select name="txt_srno" class="form-control input-sm" <? if($m_txt_srno=='1'){?> disabled<?}?>>
									<option>Select</option>
									<option value="1" <? if($m_txt_srno=='1'){?> Selected<?}?> >NA</option>
								</select>
								<? } 
								else{ 
									$sql_sem="select EmName, EmSrNo from " . TABLE_EXAMS . " where CfCoId='$m_sel_course' and CfBrId='$sel_branch' $condition";
									sel_property("EmSrNo",$sql_sem,"EmSrNo","EmName",$EmSrNo,"1","1","","form-control input-sm",$disabled);
								}?>
							</td>
							<td width="<? echo $width; ?>%" <?echo $style;?>>
								<label><b>Exam Code</b><font color="red">*</font></label>
								<input type="text" name="txt_code" id="txt_code" value="<? echo $m_txt_code;?>" maxlength="10" class="form-control input-sm" onkeypress="return IsAlphaNumeric(event);" <? echo $disabled;?>/>
							</td>
							<td width="<? echo $width; ?>%" <?echo $style;?>>
								<label><b>Exam Name</b><font color="red">*</font></label>
								<input type="text" name="txt_name" id="txt_name" value="<? echo $m_txt_name;?>" maxlength="50" class="form-control input-sm"/>
							</td>
							<td width="<? echo $width; ?>%" <?echo $style;?>>
								<label><b>Total Subjects</b><font color="red">*</font></label>
		    					<input type="text" name="txt_sub" id="txt_sub" value="<? echo $m_txt_sub;?>" maxlength="5" class="form-control input-sm" onkeypress="javascript:return isNumber(event);"/>
							</td>
							<td width="<? echo $width; ?>%" <?echo $style;?>>
								<label>Total Marks<font color="red">*</font></label>
		    					<input type="text" name="txt_marks" id="txt_marks" value="<? echo $m_txt_marks;?>" maxlength="4" class="form-control input-sm" onkeypress="javascript:return isNumber(event);"/>
							</td>
							<td width="<? echo $width; ?>%" <?echo $style;?>>
								<label style="font-family:arial"><b>Exam Pass %</b><font color="red">*</font></label>
								<input type="text" name="txt_per1" id="txt_per1" value="<? echo $m_txt_per1;?>" maxlength="5" class="form-control input-sm" onkeypress="javascript:return isNumber(event);"/>
							</td>
							<td width="<? echo $width; ?>%" <?echo $style;?>>
								<div style="margin-top:25px;">
									<label for="Colg Exam" style="font-family:arial"><b>Colg Exam: </b></label>
									<input type="checkbox" name="chk_colg_exam" id="chk_colg_exam" value="Y" <?php if($m_chk_colg_exam=='Y'){?>Checked<?}?> />
								</div>
							</td>
							<td width="<? echo $width; ?>%" <?echo $style;?>>
								<div style="margin-top:22px;">
									<button type="submit" name="btn_save" id="btn_save" onclick="return chk()" class="btn btn-primary btn-sm"> Save</button>
									<button type="button" name="btn_cancel" id="btn_cancel" onclick="window.location.href='list_exam.php'" class="btn btn-danger btn-sm">Back</button>
								</div>
							</td>
						</tr>
					</table>
				</div>
				<input type="hidden" name="mode" value="<? echo $m_mode;?>">
				<input type="hidden" name="EmId" value="<? echo $EmId;?>">
			</form>
		</div>
	</div>
</div>
<? require_once("../shared/footer.php");?>
</body>
</html>