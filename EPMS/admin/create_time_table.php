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


$sel_paper=$_REQUEST['sel_paper'];
$mode=$_REQUEST['mode'];
$auto_id=$_REQUEST['id'];
if($mode=='edit')
{
	$sql_edit="select * from ". TABLE_TIME_TABLE ." where id='$auto_id'";
	$res_edit=fexecute($sql_edit);
	
	$row=farray_fetch($res_edit);
	
	$sel_session=$row['SnNo'];
	$sel_faculty=$row['FcId'];
	$m_sel_course=$row['CoId'];
	$sel_branch=$row['BrId'];
	$EmId=$row['EmId'];
	$sel_subject=$row['EsId'];
	$sel_paper=$row['Paper'];
	$n_sr_no=$row['Sr_No'];
	$dt_serial_no=$row['Date_sr_no'];
	$time_serial_no=$row['Time_sr_no'];
	$cap_30=$row['CAP_30'];
	$cap_15=$row['CAP_15'];
	$disabled="disabled";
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
<!--.wrap table {
	width: 840px;
} -->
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
<?

?>
</style>
<script type="text/javascript">
function mark()
{
	document.assign_tt.action="create_time_table_save.php";
	return true;
}

function upd()
{
	document.assign_tt.action="create_time_table_save.php?mode=edit&id=<? echo $auto_id; ?>&sel_session=<?echo $m_sel_session;?>&ExmId=<?echo $ExmId;?>&sel_faculty=<?echo $sel_faculty;?>&sel_course=<?echo $m_sel_course;?>&sel_branch=<?echo $sel_branch;?>&EmId=<?echo $EmId;?>";
	return true;
	
}
function isNumber(evt) {
        var iKeyCode = (evt.which) ? evt.which : evt.keyCode
        if (iKeyCode != 46 && iKeyCode > 31 && (iKeyCode < 48 || iKeyCode > 57) && iKeyCode != 9){
      alert("Please enter numbers only");
            return false;
      }

        return true;
    }

</script>
</head>
<body>
<form name="assign_tt" method="post" autocomplete="off">
<!-- <h4 style="color:red; text-align:center;">Note: This is for testing purpose only...!</h4> -->
<div class="container-fluid">
	<div class="panel panel-default">
		<div class="panel-heading" style="padding-top:3px;padding-bottom:3px;"><strong>Create Time Table</strong></div>
		<div class="panel-body" style="background-color:#EEEEEE;">
			
			<div class="row">
			<div class="col-md-12"> 
		    	
							<div class="col-md-2 form-group">
								<? select_session("1","0","","form-control input-sm",$disabled); ?>					
							</div>
							
							<div class="col-md-4 form-group">
							<?
								select_exm_def("1","0","","form-control input-sm",$disabled,"where ExmStat='1' and SnNo='$m_sel_session'",$onclick);
							?>			
							 </div>
							
							<div class="col-md-3 form-group">
							<? select_faculty("","1","","","form-control input-sm",$disabled); ?>
							</div>
							
							<div class="col-md-3 form-group">
							<? select_course("","1","0","","form-control input-sm",$disabled);?>
							</div>
			</div>		
            <div class="col-md-12"> 			
				<div class="col-md-2 form-group">
				<? select_branch("1","","0","form-control input-sm",$disabled);?>
				</div>
				
				<div class="col-md-4 form-group">
				 <? select_exam("1","","","form-control input-sm",$disabled); ?>
				</div>	

				<div class="col-md-3 form-group">

				<? $sql_fetch_new="select EsId from ". TABLE_EXAMSUB . " where EsEmId='$EmId' and EsStrId='$sel_branch' and EsParent='0' and EsThPr='S' and EntryStat='1'"; 
					$res_fetch_new=fexecute($sql_fetch_new);unset($ArrSubjects);
					while ($myrow=farray_fetch($res_fetch_new)) 
					{
						$SEsId=$myrow['EsId'];
						$PartEsId=get_val("select EsId from ExamSub where EsThPr='EX' and EsType='E' and EsParent='$SEsId' and EntryStat='1' limit 1","EsId");
						if($PartEsId!='')
						{
							$HeadEsId=get_val("select EsId from ExamSub where EsThPr='TH' and EsType='H' and EsParent='$PartEsId' and EntryStat='1' limit 1","EsId");
							
							if($HeadEsId!='')
							{
								$ArrSubjects[]=$SEsId;
							}
						}

					}
					//print_r($ArrSubjects);
				?>
				 <? select_subject("1","","","form-control input-sm",$disabled," and EsId in ( '" . implode($ArrSubjects, "', '") . "' ) " ); ?>
				</div>			

				<div class="col-md-3 form-group"> 	
				<label>Paper</label>
				<?
				 $EsId_Part=get_val("select EsId from ". TABLE_EXAMSUB ." where EsType='E' and EsParent='$sel_subject' and EsThPr='EX' and EsEmId='$EmId' and EntryStat='1'","EsId");
				 $EsId_Th=get_val("select EsId from ". TABLE_EXAMSUB ." where EsEmId='$EmId' and EsParent='$EsId_Part' and EsThPr='TH' and EsType='H' and EntryStat='1'","EsId");
				$sql_paper="select * from ". TABLE_EXAMSUB ." where EsEmId='$EmId' and EsType='P' and EsParent='$EsId_Th' and EntryStat='1'";
				$PaperCount=get_val("select count(*) as PCount from ". TABLE_EXAMSUB ." where EsEmId='$EmId' and EsType='P' and EsParent='$EsId_Th' and EntryStat='1'","PCount");
				 sel_property("sel_paper",$sql_paper,"EsId","EsName",$sel_paper,"0","0","","form-control input-sm",$disabled);	
				?>
				</div>							
		   </div>
		<div class="col-md-12"> 				
				    <div class="col-md-2 form-group"> 	
						<label>Sr.No.</label>
						<input type="text" name="sr_no" maxlength="5" value="<? echo $n_sr_no;?>" class="form-control input-sm" onkeypress="return isNumber(event)">
				    </div>
						
					<!--	<td width="<? //echo $width; ?>%" <?//echo $style;?>>
						<label>CPL code</label>
						<input type="text" name="cpl_code" value="" class="form-control">  //Dnt want this option in new requirement
						</td> -->
						
				    <div class="col-md-2 form-group"> 	
						<label>Date Sr.No</label>
						<input type="text" name="date_sr_no" maxlength="3" value="<?echo $dt_serial_no;?>" class="form-control input-sm" onkeypress="return isNumber(event)">
				    </div>
						
				    <div class="col-md-2 form-group"> 	
						<label>Time Sr.No</label>
						<input type="text" name="time_sr_no" maxlength="3" value="<?echo $time_serial_no; ?>" class="form-control input-sm" onkeypress="return isNumber(event)">
				    </div>	
					
					<div class="col-md-2 form-group"> 	
						<label>CAP-30</label>
						<input type="text" name="cap_30" maxlength="5" value="<?echo $cap_30;?>" class="form-control input-sm" onkeypress="return isNumber(event)">
				   </div>
				   
				   	
				   <div class="col-md-2 form-group"> 	
						<label>CAP-15</label>
						<input type="text" name="cap_15" maxlength="5" value="<?echo $cap_15;?>" class="form-control input-sm" onkeypress="return isNumber(event)">
				  </div>
				  
				  	<!--	<td width="<?// echo $width; ?>%" <?//echo $style;?>>
						<label>Has I.a</label>
						<input type="text" name="has_ia" value="" class="form-control">
						</td>
						
						<td width="<?// echo $width; ?>%" <?//echo $style;?>>
						<label>Common</label>
						<input type="text" name="common" value="" class="form-control">
						</td> -->	
				  <div class="col-md-2 form-group"> 	
							<div style="margin-top:22px;">
							<?if($mode=='edit') {?>
							<button class="btn btn-primary btn-sm" type="submit" name="btn_upd" onclick="return upd()">Update</button>
							<?}else {?>
								<button class="btn btn-primary btn-sm" type="submit" name="btn_save" onclick="return save()">Add Subject</button>
							<?}?>
				            </div>
			     </div>
           </div>
			</div>
		</div>
	</div>
</div>
<?
        $sql_chk_list="select * from ". TABLE_TIME_TABLE ." where Verified like '%F%' and SnNo='$sel_session' and ExmId='$ExmId' and FcId='$sel_faculty' and CoId='$m_sel_course' and BrId='$sel_branch' and EmId='$EmId'";
		$res_chk_list = fexecute($sql_chk_list);
					while($rows=farray_fetch($res_chk_list))
					{
						$chk_auto_id[]=$rows['id'];
					} 				
				
if($sel_session!='' and $sel_faculty!='' and $m_sel_course!='' and $ExmId!='' and $sel_branch!='' and $EmId!=''){?>
<div class="container-fluid">
<div class="col-md-12">
<h5><b>List Of Subjects for Time Table(Verified)</b></h5>
	<div class="row">
		
			<table class="table mytable table-hover table-bordered table-inverse" style="margin-bottom:0px;" width="100%">
				<tr style="background-color: #d8d6d4; color: Black;font-family:arial;">
					<th width="5%" style="text-align:center;">Sr.No.</th>
					<th width="8%" style="text-align:left;padding-left: 10px;">Exam</th>
					<!-- <th width="7%" style="text-align:center;">Sr.No.<br></th> -->
					<th width="18%" style="text-align:left;padding-left: 10px;">CPL Code<br></th>
					<th width="10%" style="text-align:left;padding-left: 10px;">Subject Name<br></th>
					<th width="10%" style="text-align:left;padding-left: 10px;">Paper Name<br></th>
					<th width="6%" style="text-align:center;">Date Sr.No.<br></th>
					<th width="6%" style="text-align:center;">Time Sr.No.<br></th>
					<th width="6%" style="text-align:center;">CAP-30<br></th>
					<th width="6%" style="text-align:center;">CAP-15<br></th>
				<!--	<th width="8.33%" style="text-align:center;">Has I.A<br></th>
					<th width="8.33%" style="text-align:center;">Common<br></th> -->
					<th width="6%" style="text-align:center;">Verified<br></th>
					<th width="10%" style="text-align:center;">Action<br></th>
				</tr>
			</table>
			<div class="inner_table">
				<table class="table mytable table-hover table-bordered table-inverse" width="100%">
					<?php 	
					$query="select * from ". TABLE_TIME_TABLE ." where SnNo='$sel_session' and ExmId='$ExmId' and FcId='$sel_faculty' and CoId='$m_sel_course' and BrId='$sel_branch' and EmId='$EmId' order by Sr_No";						
					$result = fexecute($query);
				
					while($rows=farray_fetch($result))
					{
						$auto_id = $rows['id'];
						$SnNo = $rows['SnNo'];
						$ExmId = $rows['ExmId'];
						$FcId = $rows['FcId'];
						$CoId = $rows['CoId'];
						$BrId = $rows['BrId'];
						$EmId = $rows['EmId'];
						$Verified = $rows['Verified'];
						
						
						if ($Verified=='FS')
						{
							 $disabled="disabled";
					 ?>	
							<input type="hidden" name="disabled_arr[]" value="<?php echo $auto_id;?>">
					 <?
						}
						elseif($Verified=='F')
						{
							$disabled="enabled";
						}
						elseif($Verified=='N')
						{
							$disabled="enabled";
						}
						elseif($Verified=='')
						{
							$disabled="enabled";
						}

						$xam_name=get_val("select EmName from ". TABLE_EXAMS ." where EmId='$EmId'","EmName");
						$Sr_No = $rows['Sr_No'];
						//$Cpl_code = $rows['Cpl_code'];
						
						$EsId = $rows['EsId'];
						$sub_name=get_val("select EsName from ". TABLE_EXAMSUB ." where EsId='$EsId'","EsName");
						$paper_id = $rows['Paper'];
						$paper_name=get_val("select EsName from ". TABLE_EXAMSUB ." where EsId='$paper_id'","EsName");
						$Cpl_code = get_val("select EsCode from ". TABLE_EXAMSUB ." where EsId='$EsId'","EsCode");
						$Date_sr_no = $rows['Date_sr_no'];
						$Time_sr_no = $rows['Time_sr_no'];
						$CAP_30 = $rows['CAP_30'];
						$CAP_15 = $rows['CAP_15'];
						$Has_ia = $rows['Has_ia'];
						$Common = $rows['Common'];
						$del_status=$rows['Delete_stat'];		
					 ?>
						<tr>
						<!--	<td width="07%" style="padding-left:10px;"><?php //echo $m_count; ?></td>		-->					
							<td width="5%" style="text-align:center;"><?php echo $Sr_No;?></td>					
							<td width="8%" style="text-align:left;padding-left: 10px;"><?php echo $xam_name; ?></td>
							<!-- <td width="7%" style="text-align:Center;"><?php echo $Sr_No; ?></td> -->
							<td width="18%" style="text-align:left;padding-left: 10px;"><?php echo $Cpl_code; ?></td>
							<td width="10%" style="text-align:left;padding-left: 10px;"><?php echo $sub_name; ?></td>
							<td width="10%" style="text-align:left;padding-left: 10px;"><?php echo $paper_name; ?></td>
							<td width="6%" style="text-align:Center;"><?php echo $Date_sr_no; ?></td>
							<td width="6%" style="text-align:Center;"><?php echo $Time_sr_no; ?></td>
							<td width="6%" style="text-align:Center;"><?php echo $CAP_30; ?></td>
							<td width="6%" style="text-align:Center;"><?php echo $CAP_15; ?></td>
						<!--	<td width="8.33%" style="text-align:left;"><?php// echo $Has_ia; ?></td>
							<td width="8.33%" style="text-align:left;"><?php// echo $Common; ?></td> -->
							<td width="6%" style="text-align:Center;">
		<input type="checkbox" name="verified[]" id="verified" value="<?php echo $auto_id;?>" <? if (in_array ($auto_id,$chk_auto_id)){ echo "checked"; }?> <? echo $disabled;?>/>
							</td>
	
			
							<td width="10%" style="text-align:left;">
<a class="btn btn-danger btn-xs"  <?if($Verified=='FS' and $del_status!='delete'){?> disabled href='#'<?} else { ?> onclick="return confirm('Do You Want To Delete?')" href="create_time_table_save.php?mode=delete&id=<?echo $auto_id;?>&sel_session=<?echo $m_sel_session;?>&ExmId=<?echo $ExmId;?>&sel_faculty=<?echo $sel_faculty;?>&sel_course=<?echo $m_sel_course;?>&sel_branch=<?echo $sel_branch;?>&EmId=<?echo $EmId;?>"<?}?>>Delete</a>
							
							<a class="btn btn-primary btn-xs"  <?if($Verified=='FS' and $del_status!='delete'){?> disabled href='#'<?} else { ?> href="create_time_table.php?mode=edit&id=<?echo $auto_id;?>&sel_session=<?echo $m_sel_session;?>&ExmId=<?echo $ExmId;?>"<?}?>>Edit</a>	
							</td>
							
							<input type="hidden" name="all_auto_id[]" value="<?echo $auto_id;?>">	
						</tr>
					<?php } ?>
				</table>
				<?$record_cnt=get_val("select count(*) as num from ". TABLE_TIME_TABLE ." where SnNo='$sel_session' and ExmId='$ExmId' and FcId='$sel_faculty' and CoId='$m_sel_course'","num");
				    if($record_cnt>='1'){?>
			<center><button class="btn btn-primary btn-sm" type="submit" name="mark_check" onclick="return mark()">Save</button></center>
					<?}?>
			</div>
	
	</div>	
</div>	
</div>
<?} ?>
<script type="text/javascript">
function save() 
{
	<?
	if ($PaperCount=='0') 
	{?>
		var html_elements = ['sel_session','ExmId','sel_faculty','sel_course','sel_branch','EmId','sel_subject','sr_no','date_sr_no','time_sr_no','cap_30','cap_15'];
		var html_captions = ['Academic Year','Examination','Faculty','Course','Branch','Exam','Subject','Sr No.','Date Sr No.','Time Sr No.','CAP-30','CAP-15'];
	<?}elseif ($PaperCount > '0') 
	{?>
		var html_elements = ['sel_session','ExmId','sel_faculty','sel_course','sel_branch','EmId','sel_subject','sel_paper','sr_no','date_sr_no','time_sr_no','cap_30','cap_15'];
		var html_captions = ['Academic Year','Examination','Faculty','Course','Branch','Exam','Subject','Paper','Sr No.','Date Sr No.','Time Sr No.','CAP-30','CAP-15'];
	<?}
	?>
	
	for (var i = 0, len = html_elements.length; i < len; i++)
	{
		var html=html_elements[i];
		var spj=html_captions[i];
		var avg=document.getElementsByName(html)[0].value;
		if(avg=='')
		{
			alert("Please Select " + spj + "...!");
			$("#"+html).focus();
			return false;
		}	
	}
	
	
	document.assign_tt.action="create_time_table_save.php";
	return true;
}
</script>
</form>
<footer id="main">
<?include("../shared/footer.php");?>	
</footer>
</body>
</html>