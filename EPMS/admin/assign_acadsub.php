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
<html>
<head>
<script>
function selection()
{ 
    var html_elements = ['sel_faculty_appt','sel_course_appt','sel_level','sel_dept','sel_acadsub','sel_faculty','sel_course','sel_branch','EmId'];
	var html_captions = ['Select Appointment Faculty','Select Appointment Course','Select Department Level','Select Department','Select Appointment Subject','Select Exam Faculty','Select Exam Course','Select Exam Branch','Select Exam'];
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
	document.assign_acadsub.action="assign_acadsub_save.php";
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
	}
	else{
		for (var i in checkboxes){
			checkboxes[i].checked = '';
		}
		button.value = 'Select All';
	}
}
</script>
<style>
table thead tr {
    background-color:#d8d6d4;
}
table thead th {
    font-size:12px;
    padding:3px !important;
    padding-left:05px !important;
}
table tbody td {
    font-size:12px;
    padding:2px !important;
    padding-left:05px !important;
}
.body_overlay {background-color: rgba(0, 0, 0, 0.6);z-index: 999;position: absolute;left: 0;top: 0;width: 100%;height: 100%;display: none;}
.body_overlay div {position:absolute;left:50%;top:50%;margin-top:-32px;margin-left:-32px;}
</style>
</head>
<body onload="changeHashOnLoad();">
	<h5 style="color:red;text-align:center;">This Is For Testing Purpose Only...</h5>
	<div class="body_overlay"><div><img src="../images/loading11.gif" width="80px" height="80px"/></div></div>
    <form name="assign_acadsub" id="assign_acadsub" method="POST">
		<input type="hidden" name="form_id" value="assign_acadsub" />
        <div class="container-fluid" style="margin-top:-05px; padding:0px 10px 0px 10px;">
            <div class="panel panel-default">
				<div class="panel-heading" style="padding-top:3px;padding-bottom:3px;"><strong>Assignment of Academic Subjects</strong></div>
				<div class="panel-body" style="background-color:#EEEEEE;">
					<? $width=100/8; $style="style='padding:0px 3px 0px 3px; border:0px; white-space:nowrap;'"?>
					<div class="row">
						<div class="col-md-6 table-responsive" style="border-right: solid 1px;">
							<legend style="font-size:14px;"><b>Academic Subjects</b></legend>
							<table class="table table-responsive" border="0" width="100%" style="margin-bottom:0px;">
								<tr>
									<td width="<? echo $width; ?>%" <?echo $style;?>>
										<? select_faculty("","1","","","form-control input-sm",$disabled,'ajax_combo3("ajax_admin.php","#assign_acadsub","#td_course","",".body_overlay","faculty")',"","sel_faculty_appt","sel_faculty_appt"); ?>
									</td>
									<td width="<? echo $width; ?>%" <?echo $style;?> id="td_course">
										<?php select_course_appt("","1","","","form-control input-sm",$disabled,'ajax_combo3("ajax_admin.php","#assign_acadsub","#td_deptlvl","",".body_overlay","course")'); ?>
									</td>
									<td width="<? echo $width; ?>%" <?echo $style;?> id="td_deptlvl">
										<? select_level($condition,"1","","","form-control input-sm",$disabled,"Department Level","","",'ajax_combo3("ajax_admin.php","#assign_acadsub","#td_dept","",".body_overlay","deptlvl")'); ?>
									</td>
									<td width="<? echo $width; ?>%" <?echo $style;?> id="td_dept">
									<? 
										$condition="where DeptFac='$sel_faculty_appt' and DeptUgPg='$sel_level'";
										select_dept($condition,"1","","","form-control input-sm",$disabled,'ajax_combo3("ajax_admin.php","#assign_acadsub","#td_subject","",".body_overlay","dept")');
										$condition="";
									?>
									</td>
									<td width="<? echo $width; ?>%" <?echo $style;?> id="td_subject">
										<?php acad_sub("1","","","form-control input-sm",$disabled,"where CfFacId='$sel_faculty_appt' and CfCoId='$sel_course_appt' and DeptLvl='$sel_level' and DeptId='$sel_dept'",'ajax_combo3("ajax_admin.php","#assign_acadsub","#div_subject_exam","",".body_overlay","exam_exam")','Subject','sel_acadsub','sel_acadsub'); ?>
									</td>
								</tr>
							</table>
						</div>
						<div class="col-md-6 table-responsive">
							<legend style="font-size:14px;"><b>Taught Subjects</b></legend>
							<table class="table table-responsive" border="0" width="100%" style="margin-bottom:0px;">
								<tr>
									<td width="<? echo $width; ?>%" <?echo $style;?>>
										<? select_faculty("","1","","","form-control input-sm",$disabled,'ajax_combo3("ajax_admin.php","#assign_acadsub","#td_course_exam","",".body_overlay","faculty_exam")',""); ?>
									</td>
									<td width="<? echo $width; ?>%" <?echo $style;?> id="td_course_exam">
										<?php select_course("","1","","","form-control input-sm",$disabled,'ajax_combo3("ajax_admin.php","#assign_acadsub","#td_branch_exam","",".body_overlay","course_exam")',""); ?>
									</td>
									<td width="<? echo $width; ?>%" <?echo $style;?> id="td_branch_exam">
										<? select_branch("1","","0","form-control input-sm",$disabled,'','ajax_combo3("ajax_admin.php","#assign_acadsub","#td_exam_exam","",".body_overlay","branch_exam")',"");?>
									</td>
									
									<td width="<? echo $width; ?>%" <?echo $style;?> id="td_exam_exam">
										<? select_exam("1","","","form-control input-sm",$disabled,'','ajax_combo3("ajax_admin.php","#assign_acadsub","#div_subject_exam","",".body_overlay","exam_exam")'); ?>
									</td>
									
									<td width="<? echo $width; ?>%" <?echo $style;?>>
										<div style="margin-top:22px;">
											<button class="btn btn-primary btn-sm" type="submit" name="btn_save" onclick="return selection()" title="Click Here To Assign Academic Subjects...!" >Save</button>
											<a href="univ_home.php"><input class="btn btn-danger btn-sm" type="button" name="btn_back" value="Back"/></a>
										</div>
									</td>
								</tr>
							</table>
						</div>
					</div>
				</div>
			</div>
			<div id="div_subject_exam">
			<?if($EmId!=""){?>
				<?php 
					$m_query="select ExmSubId from " . TABLE_ACADSUBASSIGN . " where AcdSubId='$sel_acadsub'";
					$res = fexecute($m_query);
					while($info=farray_fetch($res))
					{
						$old_EsId[]=$info['ExmSubId'];
					} 
				?>
					<table class="table table-hover">
						<thead>
							<tr>
								<th style="text-align:center">Sr No.</th>
								<th>Subject</th>
								<th>Paper</th>
								<th>Part</th>
								<th style="text-align:center;">Assign<br>
									<input type="button" id="toggle" value="Select All" style="color:Black;" onClick="do_this()" />
								</th>
							</tr>
						</thead>
						<tbody>	
						<?
							$sql_CtTaughtSub="select * from CtTaughtSub where EsEmId='$EmId' and EsStrId='$sel_branch' and EsType='S' order by EsCode";
							$ressql_CtTaughtSub=fexecute($sql_CtTaughtSub);
							$count=0;
							while($data_table=farray_fetch($ressql_CtTaughtSub))
							{
								$Arr_EsId[]=$EsId=$data_table['EsId'];
								$Arr_EsCode[]=$EsCode=$data_table['EsCode'];
								$Arr_EsName[]=$EsName=$data_table['EsName'];
								$CfNoChld=$data_table['CfNoChld'];
								$IsPprRec=get_val("select EsId from CtTaughtSub where EsParent='$EsId' limit 1","EsId");
								if($CfNoChld=="0" or $IsPprRec=="")
								{
									$Arr_EsId_Paper[]="NA";
									$Arr_PaperName[]="NA";
									$Arr_EsId_Part[]="NA";
									$Arr_EsName_Part[]="NA";
								}
								elseif($CfNoChld!="0" and $IsPprRec!="")
								{
									unset($Arr_EsId);
									unset($Arr_EsCode);
									unset($Arr_EsName);
									
									unset($Arr_PaperName);

									$SqlPpr="select EsId, EsName, EsThPr from CtTaughtSub where EsEmId='$EmId' and EsStrId='$sel_branch' and EsParent='$EsId' and EsType='P' order by EsThPr";
									$ResPpr=fexecute($SqlPpr);
								
									while($DataPpr=farray_fetch($ResPpr))
									{
										$EsId_Paper=$DataPpr['EsId'];
										$EsThPr_Paper=$DataPpr['EsThPr'];
										$EsName_Paper=$DataPpr['EsName'];
										$CfNoChld_Paper=$DataPpr['CfNoChld'];
										$IsPartRec=get_val("select EsId from CtTaughtSub where EsParent='$EsId_Paper' limit 1","EsId");
									
										if($CfNoChld_Paper=="0" or $IsPartRec=="")
										{
											$Arr_EsId[]=$EsId;
											$Arr_EsCode[]=$EsCode;
											$Arr_EsName[]=$EsName;

											$Arr_EsId_Paper[]=$EsId_Paper=$DataPpr['EsId'];
											
											$Arr_PaperName[]=$EsThPr_Paper." - ".$EsName_Paper;

											$Arr_EsId_Part[]="NA";
											$Arr_EsName_Part[]="NA";
										}
										elseif($CfNoChld_Paper!="0" and $IsPartRec!="")
										{
											$SqlPart="select EsId, EsName, EsThPr from CtTaughtSub where EsEmId='$EmId' and EsStrId='$sel_branch' and EsParent='$EsId_Paper' and EsType='E' order by EsThPr";
											$ResPart=fexecute($SqlPart);
											while($DataPart=farray_fetch($ResPart))
											{
												$Arr_EsId_Part[]=$DataPart['EsId'];
												$EsThPr_Part=$DataPart['EsThPr'];
												$EsName_Part=$DataPart['EsName'];
												$Arr_EsName_Part[]=$EsThPr_Part." - ".$EsName_Part;
												
												$Arr_EsId_Paper[]=$EsId_Paper;
												$Arr_PaperName[]=$EsThPr_Paper." - ".$EsName_Paper;

												$Arr_EsId[]=$EsId;
												$Arr_EsCode[]=$EsCode;
												$Arr_EsName[]=$EsName;
											}
										}
									}
								}
								
								foreach($Arr_EsId as $key => $value)
								{
									$EsId=$Arr_EsId_Part[$key];
									if($Arr_EsId_Part[$key]=="NA")
									{
										$EsId=$Arr_EsId_Paper[$key];
										if($Arr_EsId_Paper[$key]=="NA")
										{
											$EsId=$key;
										}
									}
								?>
									<tr>
										<td style="text-align:center"><?echo ++$count;?></td>
										<td><?echo $Arr_EsCode[$key]." - ".$Arr_EsName[$key];?></td>
										<td><?echo $Arr_PaperName[$key];?></td>
										<td><?echo $Arr_EsName_Part[$key];?></td>
										<td style="text-align:center">
											<input type="checkbox" name="assign[]" value="<?php echo $EsId;?>"<?php if (in_array ($EsId,$old_EsId)){ echo "checked"; }?>/>
										</td>
									</tr>
								<?
								}
								
								unset($Arr_EsId);
								unset($Arr_EsCode);
								unset($Arr_EsName);
								
								unset($Arr_EsId_Paper);
								unset($Arr_PaperName);
							
								unset($Arr_EsId_Part);
								unset($Arr_EsName_Part);
							}
						?>
					</tbody>
				</table>
			<?}?>
			</div>
		</div>
    </form>
</body>
<?php require_once("shared/footer.php"); ?>
</html>