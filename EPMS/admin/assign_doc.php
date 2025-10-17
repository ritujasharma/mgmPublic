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
?>
<!DOCTYPE html>
<html>
<head>
<script>
function selection()
{ 
    var html_elements = ['sel_session','sel_sup_fact','sel_faculty','sel_course','sel_clg_type','sel_cet','sel_cate'];
	var html_captions = ['Select Session','Select Super Faculty','Select Faculty','Select Course','Select College Type','Select CET Type','Select Category'];
	for (var i = 0, len = html_elements.length; i < len; i++)
	{
		var html=html_elements[i];
		var spj=html_captions[i];
		var avg=document.getElementsByName(html)[0].value;
		if(avg=='')
		{
			alert("Please " + spj + "...!");
			document.getElementById(html).focus();
			return false;
		}	
	}
	document.assign_doc.action="assign_doc_save.php";
	return true;
}
function do_this(){
	var checkboxes = document.getElementsByName('assign[]');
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
    height: 370px;
    overflow-y: auto;
}
</style>
</head>
<body onload="changeHashOnLoad();">
    <form name="assign_doc" method="POST">
        <div class="container-fluid" style="margin-top:-05px; padding:0px 10px 0px 10px;">
            <div class="panel panel-default">
				<div class="panel-heading" style="padding-top:3px;padding-bottom:3px;"><strong>Assignment of Documents</strong></div>
				<div class="panel-body" style="background-color:#EEEEEE;">
					<? $width=100/8; $style="style='padding:0px 3px 0px 3px; border:0px; white-space:nowrap;'"?>
					<div class="table-responsive">
						<table class="table table-responsive" border="0" width="100%" style="margin-bottom:0px;">
							<tr>
								<td width="<? echo $width; ?>%" <?echo $style;?>>
									<? select_session("1","","","form-control input-sm",""); ?>
								</td>
								<td width="<? echo $width; ?>%" <?echo $style;?>>
									<? select_Sfaculty("1","","","form-control input-sm",$disabled); ?>
								</td>
								<td width="<? echo $width; ?>%" <?echo $style;?>>
									<? select_faculty("","1","","","form-control input-sm",$disabled); ?>
								</td>
								<td width="<? echo $width; ?>%" <?echo $style;?>>
									<?php select_course("","1","","","form-control input-sm",$disabled); ?>
								</td>
								<td width="<? echo $width; ?>%" <?echo $style;?>>
									<label>Select Quota<font style="color:red;">* </font></label>
									<? $sql="select * from CtQuotaType";
									sel_property("sel_clg_type",$sql,"QuotaId","QuotaName",$sel_clg_type,"1","","","form-control input-sm","");?>
								</td>
								<td width="<? echo $width; ?>%" <?echo $style;?>>
									<label>Type of CET<font style="color:red;">* </font></label>
									<? sel_property("sel_cet","select CdCode,CdDesc from " . TABLE_CODES . " WHERE CdType='CET'",'CdCode','CdDesc',$m_sel_cet,'1','','','form-control input-sm');?>
								</td>
								<td width="<? echo $width; ?>%" <?echo $style;?>>
									<label>Category<font style="color:red;">* </font></label>
									<? sel_property("sel_cate","select CdCode,CdDesc from " . TABLE_CODES . " WHERE CdType='CS' and CdCode not in('GEN','STP','STH','MOBC')",'CdCode','CdDesc',$m_sel_cate,"1","","","form-control input-sm");?>
								</td>
								<td width="<? echo $width; ?>%" <?echo $style;?>>
									<div style="margin-top:22px;">
										<button class="btn btn-primary btn-sm" type="submit" name="btn_save" onclick="return selection()" title="Click Here To Assign Documents...!" >Save</button>
										<a href="univ_home.php"><input class="btn btn-danger btn-sm" type="button" name="btn_back" value="Back"/></a>
									</div>
								</td>
								
							</tr>
						</table>
					</div>
				</div>
			</div>
		<?if($m_sel_session!="" and $sel_sup_fact!="" and $sel_faculty!="" and $m_sel_course!="" and $sel_clg_type!="" and $m_sel_cet!="" and $m_sel_cate!=""){?>
			<div class="col-md-6 col-md-offset-3">
				<div class="row">
					<?php $m_query="select * from " . TABLE_ASSIGN_DOC . " where CfFcId='$sel_faculty' and CfCoId='$m_sel_course' and CTypeId='$sel_clg_type' and CasteCode='$m_sel_cate' and SnNo='$m_sel_session'";
						$res = fexecute($m_query);
						while($info=farray_fetch($res))
						{
							$doc_id[]=$info['DocId'];
						} ?>
					<div class="wrap">
						<table class="table mytable table-hover table-bordered table-inverse" style="margin-bottom:0px;">
							<tr style="background-color: #d8d6d4; color: Black;font-family:arial;">
								<th width="08%" style="padding-left:10px;">No.</th>
								<th width="71%" style="padding-left:10px;">Name of Document</th>
								<th width="20%" style="text-align:center;">Assign<br>
								<input type="button" id="toggle" value="Select All" style="color:Black;" onClick="do_this()" /></th>
							</tr>
						</table>
						<div class="inner_table">
							<table class="table mytable table-hover table-bordered table-inverse">
							<?php $query = "select * from " . TABLE_DOCUMENT;
							$result = fexecute($query);
							$m_count=0;
							while($rows=farray_fetch($result))
							{
								$m_id = $rows['DocId'];
								$m_doc = $rows['DocName'];
								$m_count++; ?>
								<tr>
									<td width="08%" style="padding-left:10px;"><?php echo $m_count; ?></td>
									<td width="71%" style="padding-left:10px;"><?php echo $m_doc; ?></td>
									<td width="20%" style="text-align:center;"><input type="checkbox" name="assign[]" value="<?php echo $m_id;?>"<?php if (in_array ($m_id,$doc_id)){ echo "checked"; }?>/></td>
								</tr>
							<?php } ?>
							</table>
						</div>
					</div>
			   </div>
			</div>
		<?}?>
		</div>
    </form>
</body>
<?php require_once("shared/footer.php"); ?>
</html>