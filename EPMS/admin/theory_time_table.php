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

$sel_session=$_REQUEST['sel_session'];
$mode=$_REQUEST['mode'];
$copy_subject=$_REQUEST['copy_subject'];

 if($copy_subject=='CS')
	{
		$sql_set_flag="UPDATE ". TABLE_TIME_TABLE ." SET `Copy_flag`='CS' where SnNo='$m_sel_session' and ExmId='$ExmId' and FcId='$sel_faculty' and CoId='$m_sel_course' and BrId='$sel_branch' and EmId='$EmId'	";
		$res_flag=fexecute($sql_set_flag);
	}
	
$copy_flag=get_val("select Copy_flag from ". TABLE_TIME_TABLE ." where SnNo='$m_sel_session' and ExmId='$ExmId' and FcId='$sel_faculty' and CoId='$m_sel_course' and BrId='$sel_branch' and EmId='$EmId'","Copy_flag");
if ($copy_flag== 'CS')
{
	$disable_flag='disabled';
}
$sql_sub="select EsId, EsName from ". TABLE_EXAMSUB . " where EsEmId='$EmId' and EsStrId='$sel_branch' and EsParent='0' and EsThPr='S' and EntryStat=1";
$res_sub=fexecute($sql_sub);unset($sub);
while($rows=farray_fetch($res_sub))
{
	$sub[]=$rows['EsId']; 
}
unset($sql_paper_1);
foreach($sub as $sub_val)
{
	$EsId_Part_1=get_val("select EsId from ". TABLE_EXAMSUB ." where EsType='E' and EsParent='$sub_val' and EsThPr='EX' and EsEmId='$EmId'","EsId"); 
	if($EsId_Part_1!='')
	{
		$EsId_Th_1=get_val("select EsId from ". TABLE_EXAMSUB ." where EsEmId='$EmId' and EsParent='$EsId_Part_1' and EsThPr='TH' and EsType='H'","EsId"); 

		if($EsId_Th_1!='')
		{
			$cnt_paper=get_val("select count(*) as num from ". TABLE_EXAMSUB ." where EsEmId='$EmId' and EsType='P' and EsParent='$EsId_Th_1'","num"); 
			if($cnt_paper=='0')
			{ 
				$cnt_paper='1';
			}
		 	$sql_paper_1[]=$cnt_paper;
		}
	}
} 
		
$total_sub_cnt=(array_sum($sql_paper_1));
$cnt_assgn_sub=get_val("select count(*) as num from ". TABLE_TIME_TABLE ." where SnNo='$m_sel_session' and ExmId='$ExmId' and FcId='$sel_faculty' and CoId='$m_sel_course' and BrId='$sel_branch' and EmId='$EmId' and Verified like '%F%'","num");

if($total_sub_cnt!=$cnt_assgn_sub)
{
	$disable_flag='disabled';
}

$disabled1="disabled";
$href="#";
$target="";
$flag=get_val("select Verified from CtTimeTable where SnNo='$m_sel_session' and ExmId='$ExmId' and FcId='$sel_faculty' and CoId='$m_sel_course' and BrId='$sel_branch' and EmId='$EmId' and delete_stat!='delete' limit 1 ","Verified");
if($flag=='FS')  
{
	$disabled1="";
	$href="theory_time_table_report_pdf.php?sel_session=$sel_session&ExmId=$ExmId&FcId=$sel_faculty&CoId=$m_sel_course&BrId=$sel_branch&EmId=$EmId";
	$target="_blank";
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

label
{
	font-size:12px;
}
</style>
<script type="text/javascript">
function fetch() 
{
	
	var html_elements = ['sel_session','sel_faculty','sel_course','sel_branch','EmId'];
	var html_captions = ['Session','Faculty','Course','Branch','Exam'];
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
	
	document.assign_letter.action="theory_time_table.php";
	return true;
}

function save() 
{
	document.assign_letter.action="theory_time_table_save.php";
	return true;
}
function pdf_do() 
{
	document.assign_letter.action="theory_time_table_report_pdf.php";
	return true;
}
</script>
</head>
<body>
<!-- <h4 style="color:red; text-align:center;">Note: This is for testing purpose only...!</h4> -->
<form name="assign_letter" method="post" autocomplete="off">
<div class="container-fluid">
	<div class="panel panel-default">
		<div class="panel-heading" style="padding-top:3px;padding-bottom:3px;"><strong>Time Table </strong></div>
		<div class="panel-body" style="background-color:#EEEEEE;">
			
			<div class="row">
				<div class="col-md-12"> 
					<div class="col-md-2">
					    <? 
							select_session("1","0","","form-control input-sm",$disabled);
						?>
					 </div>	
						
						<div class="col-md-4">
						<?
							select_exm_def("1","0","","form-control input-sm",$disabled,"where ExmStat='1' and SnNo='$m_sel_session'",$onclick);
						?>	
						</div>	
						
						<div class="col-md-3">
							<? select_faculty("","1","","","form-control input-sm",$disabled); ?>
						</div>	
						
						<div class="col-md-3">
							<? select_course("","1","0","","form-control input-sm",$disabled);?>
						</div>	
					</div>	
					<div class="col-md-12"> 	

						<div class="col-md-2">
							<? select_branch("1","","0","form-control input-sm","",$disabled);?>
						</div>	
						
						<div class="col-md-4">
							<? select_exam("1","","","form-control input-sm",$disabled); ?>
						</div>	

						<div class="col-md-4">		
							<button type="submit" name="copy_subject" onclick="return fetch()" class="btn btn-primary btn-sm" style="margin-top:20px" value="CS" id="copy_subject" <?php echo $disable_flag;?>>Copy Subject</button>&nbsp;&nbsp;&nbsp;&nbsp;
							<a href='<?echo $href;?>' target="<?echo $target;?>" style="margin-top:20px" class="btn btn-primary btn-sm" <? echo $disabled1; ?> >Genrate Report</a>			
						</div>	
					</div>
			</div>
		</div>
	</div>
</div>

<? 
        $sql_chk_list="select * from ". TABLE_TIME_TABLE ." where Verified like 'FS' and delete_stat!='delete'";
		$res_chk_list = fexecute($sql_chk_list);
					while($rows=farray_fetch($res_chk_list))
					{
						$chk_auto_id[]=$rows['id'];
					} 

if($copy_flag=='CS')
{
?>
<div class="container-fluid">
<div class="col-md-12">
	<div class="row"> 
		<div class="wrap">
			<table class="table mytable table-hover table-bordered table-inverse" style="margin-bottom:0px;" width="100%">
				<tr style="background-color: #d8d6d4; color: Black;font-family:arial;">
					<th width="6%" style="text-align:center;">Day</th>
					<th width="6%" style="text-align:center;">Date</th>
					<th width="7%" style="text-align:center;">Time<br></th>
					<th width="7%" style="text-align:center;">Subject</th>
					<th width="14%" style="text-align:center;">Sub. Code</th>
					<th width="6%" style="text-align:center;">Version Type</th>
					<th width="6%" style="text-align:center;">Ver-I</th>
					<th width="6%" style="text-align:center;">Ver-II</th>
					<th width="6%" style="text-align:center;">Ver-III</th>
					<th width="6%" style="text-align:center;">Ver-IV</th> 
					<th width="5%" style="text-align:center;">Cap-30</th>
					<th width="5%" style="text-align:center;">Cap-15</th>
					<th width="8%" style="text-align:center;">Remarks</th>
				<!--	<th width="7%" style="text-align:center;">Action</th> -->
					<th width="5%" style="text-align:center;">Verify</th>
				</tr>
			</table>
			<div class="inner_table">
				<table class="table mytable table-hover table-bordered table-inverse" width="100%">
					<?php 	
					$query="select * from ". TABLE_TIME_TABLE ." where SnNo='$m_sel_session' and ExmId='$ExmId' and FcId='$sel_faculty' and CoId='$m_sel_course' and BrId='$sel_branch' and EmId='$EmId' and Verified like '%F%' and delete_stat!='delete' order by Sr_No";					
					$result = fexecute($query);
					$m_count=0; 
					while($rows=farray_fetch($result))
					{   
				        $auto_id=$rows['id'];
						$date_sr_no=$rows['Date_sr_no'];
					
					    $date_value=get_val("select date_of_exam from ". TABLE_DATE_MASTER ." where sr_no='$date_sr_no' and SnNo='$m_sel_session' and ExmId='$ExmId'","date_of_exam"); 
					    if($date_value=='')
						{
							$day='';
						}
						else
						{
                         $day=date('l', strtotime($date_value));
						}
						$newDate = date("d-m-Y", strtotime($date_value));
						$Time_sr_no=$rows['Time_sr_no'];
						
						$Stime=get_val("select Stime from ". TABLE_TIME_MASTER ." where SrNo='$Time_sr_no' and SnNo='$m_sel_session' and ExmId='$ExmId'","Stime"); 
						$Etime=get_val("select Etime from ". TABLE_TIME_MASTER ." where SrNo='$Time_sr_no' and SnNo='$m_sel_session' and ExmId='$ExmId'","Etime"); 
						$EsId=$rows['EsId'];	
						$sub_name=get_val("select EsName from ". TABLE_EXAMSUB ." where EsId='$EsId'","EsName");
					    $paper_id=$rows['Paper'];
						$paper_name=get_val("select EsName from ". TABLE_EXAMSUB ." where EsId='$paper_id'","EsName");
						$paper_code=get_val("select EsThPr from ". TABLE_EXAMSUB ." where EsId='$paper_id'","EsThPr");
						if ($paper_name=='Not Applicable' or $paper_name=='NA' or $paper_name=='') 
						{
							$paper_name="";
						}else{$paper_name='-'.$paper_name;}
						if ($paper_code=='Not Applicable' or $paper_code=='NA' or $paper_code=='') 
						{
							$paper_code="";
						}else{$paper_code='-'.$paper_code;}
						$sub_code=get_val("select EsCode from ". TABLE_EXAMSUB ." where EsId='$EsId'","EsCode");
						$CAP_30=$rows['CAP_30'];
						$CAP_15=$rows['CAP_15'];
						$ver_type=$rows['Version_type'];
						$versn1=$rows['Ver1'];
						$versn2=$rows['Ver2'];
						$versn3=$rows['Ver3'];
						$versn4=$rows['Ver4'];
						$remark=$rows['Remark'];
						//$m_count++;  ?>
						<tr>
							<td width="6%" style="padding-left:10px;"><?php echo $day; ?></td>					
							<td width="6%" style="text-align:left;"><?php echo $newDate; ?></td>					
							<td width="7%" style="text-align:left;"><?php echo $Stime.' to '.$Etime; ?></td>
							<td width="7%" style="text-align:left;"><?php echo $sub_name.$paper_name; ?></td>
							<td width="14%" style="text-align:center;"><?php echo $sub_code.$paper_code; ?></td>
							
							<td width="6%" style="text-align:left;">
								<input type="text" maxlength="15" name="vtype[]" style="width:95%" value="<?echo $ver_type;?>">
							</td>
							
							<td width="6%" style="text-align:left;">
								<input type="text" maxlength="15" name="ver1[]" style="width:95%" value="<?echo $versn1?>">
							</td>
							
							<td width="6%" style="text-align:left;">
							   <input type="text" maxlength="15" name="ver2[]" style="width:95%" value="<?echo $versn2?>">
							</td>
							
							<td width="6%" style="text-align:left;">
							    <input type="text" maxlength="15" name="ver3[]" style="width:95%" value="<?echo $versn3?>">
							</td>
							
							<td width="6%" style="text-align:left;">
							    <input type="text" maxlength="15" name="ver4[]" style="width:95%" value="<?echo $versn4?>">
							</td> 
							
							<td width="5%" style="text-align:left;"><?php echo $CAP_30; ?></td>
							<td width="5%" style="text-align:left;"><?php echo $CAP_15; ?></td>
							<td width="8%" style="text-align:left;">
							  <input type="text" maxlength="120" name="remark[]" style="width:95%" value="<?echo $remark?>">
							</td>
							
						<!--		<td width="7%" style="text-align:center;"> -->
						<!--	<a href="theory_time_table_save.php?mode=edit&id=<?//echo $auto_id;?>" class="btn btn-success btn-xs">Edit</a> -->
						<!--	<a href="theory_time_table_save.php?mode=delete&id=<?//echo $auto_id;?>&sel_session=<?//echo $m_sel_session;?>&ExmId=<?//echo $ExmId;?>&sel_faculty=<?//echo $sel_faculty;?>&sel_course=<?//echo $m_sel_course;?>&sel_branch=<?//echo $sel_branch;?>&EmId=<?//echo $EmId;?>" class="btn btn-danger btn-xs" onclick="return confirm('Do You Want To Delete?')" style="margin-top:6px">Delete</a> -->
						<!--	</td>  -->
							
							<td width="5%" style="text-align:center;">
							<input type="checkbox" name="verified[]" id="verified" value="<?php echo $auto_id;?>" <? if(in_array ($auto_id,$chk_auto_id)){ echo "checked"; } ?>/>
							</td>
						
						</tr>
							<input type="hidden" name="hid_ids[]" value="<?echo $auto_id;?>">
					<?php } ?>
				</table>
				<center><button class="btn btn-primary btn-sm" type="submit" name="btn_save" onclick="return save()">Save</button></center>
			
			</div>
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