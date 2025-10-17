<?php
$ShowHeader='1';
$ShowFooter='1';
require_once("../shared/shared_files.php");
$CgCode=$_SESSION['CgCode'];
$fact_login=$_SESSION['froleid'];
$scrut_login=$_SESSION['scroleid'];
$hod_login=$_SESSION['hroleid'];
$m_sel_course = $_REQUEST['sel_course'];
$sel_rmkby = $_REQUEST['sel_rmkby'];
$sel_session = $_REQUEST['sel_session'];

$Branch = $_REQUEST['Branch'];
if(!empty($Branch))
{
	$sel_branch=get_val("select CfBrId  from branch where branch_name='$Branch' and CfCoId='$m_sel_course' limit 1","CfBrId");
}

$CgId=$_SESSION['CgId'];
$sel_faculty=get_val("select CfFcId from Colleges where CgCode='$CgCode' limit 1","CfFcId");
$CfCgType=get_val("select CfCgType from Colleges where CgCode='$CgCode' limit 1","CfCgType");
$LevelId =get_val("select CfLevelId from ". TABLE_COURSES ." where CfCoId='$m_sel_course' limit 1","CfLevelId");
$SqlCourse="select CfCoId from cocolleges where CfCgId='$CgId' and SnNo='$sel_session'";

$ResCourse=fexecute($SqlCourse);
while($DataCourse=farray_fetch($ResCourse))
{
	$CfCoIdArr[]=$DataCourse['CfCoId'];
}
?>
<head>
<style type="text/css">
.mytable>tbody>tr>td, .mytable>tbody>tr>th, .mytable>thead>tr>td, .mytable>thead>tr>th {
    padding: 2px;
	font-size:12px!important;
}
.wrap table {
    width: 100%;  
}
table tr td {
    border: 1px solid #eee;
	font-size:12px!important;
}
table.head tr td {
    background: #eee;
}
.inner_table {
    height: 440px;
    overflow-y: auto;
}
</style>
<script type="text/javascript">
	function Paid(){
		document.PaidList.action='IcrPaidStudentSave.php';
	}
	function checkall()
	{
		var checkboxes = document.getElementsByName('Paid[]');
		var button = document.getElementById('toggle');
		var msg="are u sure";
		 
		 if(button.value == 'Select All')
		 {
		 		var msg="Are you sure you want to Check all?";
		 }
		 else
		 {
		 	var msg="Are you sure you want to Uncheck all?";
		 }
		var x = confirm(msg);
		if(x == true)
		{
		 	if(button.value == 'Select All')
		 	{
				button.value = 'Deselect All';
				for (var i in checkboxes){
					checkboxes[i].checked = 'FALSE';
					var a=checkboxes[i].value;
				}
			}
			else
			{
				button.value = 'Select All';
				for (var i in checkboxes){
					checkboxes[i].checked = '';
				}
			}
		 }
		 else
		 {
		 	return false;
		 }
	}
	function IsChkConfirm()
	{
		var x = confirm("Are you sure ?");
	  	if (x == true){ return true;}
	  	else{return false;}
	}
</script>

<link rel="stylesheet" href="../css/font-awesome.min.css">
</head>
<div class="container-fluid">
<form method="POST" name="PaidList" action=''>

	<?
	if($m_sel_session!="" and $m_sel_course!="" and $sel_branch!='' and $EmId!='')
	{
		//course level cutoff date
		$CutOffDate=get_val("Select CutoffDate from CtCutoffDate where SnNo='$m_sel_session' and CoId='$m_sel_course' and CTypeId='0' and CfCgId='0' and LevelId='$LevelId' ORDER BY `Id`  DESC limit 1","CutoffDate");
			$CutOffDate = date("d-m-Y", strtotime($CutOffDate));

		
		//college type level cut off date
		$ClgTypCutOffDate=get_val("Select CutoffDate from CtCutoffDate where SnNo='$m_sel_session' and CoId='$m_sel_course'  and CTypeId='$CfCgType' and CfCgId='0' and LevelId='$LevelId' ORDER BY `Id`  DESC limit 1","CutoffDate");
		if($ClgTypCutOffDate!='')
		{
			 $CutOffDate = date("d-m-Y", strtotime($ClgTypCutOffDate));
		}

		//college level cut off date
		$ClgCutOffDate=get_val("Select CutoffDate from CtCutoffDate where SnNo='$m_sel_session' and CoId='$m_sel_course'  and CTypeId='$CfCgType' and CfCgId='$CgId' and LevelId='$LevelId' ORDER BY `Id`  DESC limit 1","CutoffDate");
		if($ClgCutOffDate!='')
		{
			 $CutOffDate = date("d-m-Y", strtotime($ClgCutOffDate));
		}
			
		$end_time=date('d-m-Y');
			
		$branch_name=get_val("select branch_name from ". TABLE_BRANCH ." where CfBrId='$sel_branch' and CfCoId='$m_sel_course' limit 1","branch_name");
		$sql_stud="select FormNo,Name,Father,CfLastName,Sex,uniq_id,BirthDate,Caste,CfAdmiCate,CfCetType,CfCetMk,app_date, CfAdmiDate, CfQuotaId,CfState,CfRegElgFee from " . TABLE_ICRREGN . " where CgCode='$CgCode' and CfCoId='$m_sel_course' and BatchNo='$m_sel_session' and EmId='$EmId' and Branch='$branch_name' ";
		$result_stud=fexecute($sql_stud);
		$count_stud=fnum_rows($result_stud);
			
	}$msg='';
	?>
	<div class="row" style="padding-bottom:10px;">
		<div class="col-md-2"><?php select_session('1','1',$size,'form-control input-sm','0','',''); ?></div>
		<div class="col-md-2 form-group sel_lvl">
	        <? //select_level(" where LevelId='8' ","1","1",$size,'form-control input-sm','0',"Course Level");?>
	        <? select_level("","1","1",$size,'form-control input-sm','0',"Course Level");?>
	    </div>

		<div class="col-md-2"><? select_course(" and CfCoId IN ( '" . implode($CfCoIdArr, "', '") . "' ) and 	CfLevelId='$sel_level' ","1","1","","form-control input-sm","");?></div>
		<div class="col-md-2"><? select_branch("1","0","","form-control input-sm",$disabled,'','');?></div>
		<div class="col-md-2"><? select_exam("1","","","form-control input-sm",$disabled,' and EmSrNo="1"'); ?></div>
		<div class="col-md-2" style="margin-top: 24px;">
			<? 
			if($sel_level=='8')
			{?>
				<input type="submit" name="Pay"  value="Marked As Paid" class="btn btn-primary" onclick='return Paid();'><?
			}
			if($sel_level!='8')
			{?>
				<input type="submit" name="Pay"  value="Mark For Online Payment" class="btn btn-primary" onclick='return OnliePaid();'><?
			}
			?>
			
		</div>

		<input type="hidden" name="CutOffDate" value="<? echo $CutOffDate;?>">
		
	</div>
	<? 
	if(!empty($msg))
	{
		echo $msg;
	}
	else
	{?><div id="res"></div>
	<div class="wrap">
	<table class="table table-bordered table-hover table-inverse mytable">
		<tr style="background-color: #d8d6d4; color: Black;font-family:arial;">
			<td style="text-align:center">No.</td>
			<td>Name of the Student</td>
			<td>Gender</td>
			<td style="text-align:center">Birth Date</td>
			<td style="text-align:center">Admission Date</td>
			<? if($LevelId!='8'){?><td>Quota</td><? }?>
			<td>Domicile State</td>
			<td>Student Category</td>
			<td>Admitted Category</td>
			<? if($LevelId!='8'){?>
			<td>CET Type</td>
			<td style="text-align:center">CET Marks</td>
			<td style="text-align:center">Eligibility Fee</td>
			<? }?>
			<td style="text-align:center"><input type="button" style="width:80px;" id="toggle" value="Select All" class="btn btn-primary btn-xs" onClick="return checkall();" /></td>
		</tr><?$i=1;
		while($fetch=farray_fetch($result_stud))
		{
			$FormNo=$fetch['FormNo'];
			$CfRegElgFee=$fetch['CfRegElgFee'];
			$uniq_id=$fetch['uniq_id'];
			$Name=$fetch['Name'];
			$Father=$fetch['Father'];
			$CfLastName=$fetch['CfLastName'];
			$gender=$fetch['Sex'];
			//$uniq_id=$fetch['uniq_id'];
			$Caste=$fetch['Caste'];
			$CfAdmiCate=$fetch['CfAdmiCate'];
			$CfCetType=$fetch['CfCetType'];
			$CfCetMk=$fetch['CfCetMk'];
			$stu_dob1=$fetch['BirthDate'];
			$stu_dob=substr($stu_dob1,0,10);
			$admi_date1=$fetch['CfAdmiDate'];
			//$admi_date=substr($admi_date1,0,10);
			$admi_date = date("d-m-Y", strtotime($admi_date1));
			$stu_dob1 = date("d-m-Y", strtotime($stu_dob));
			$QuotaId=$fetch['CfQuotaId'];
			$AdmiCatName=get_val("select CatCode from ". TABLE_CATEMASTER ." WHERE CatType='1' and CatId='$CfAdmiCate' limit 1","CatCode");
			$StuCatName=get_val("select CatCode from ". TABLE_CATEMASTER ." WHERE CatType='1' and CatId='$Caste' limit 1","CatCode");
			$QuotaName=get_val("Select QuotaName from " . TABLE_QUOTA . " where QuotaId='$QuotaId' limit 1","QuotaName");
			$state_id=$fetch['CfState'];
			$domicile=get_val("Select state_name from " . TABLE_STATE . " where state_id='$state_id' limit 1","state_name");
					
			$EntShName=get_val("select EntName from ". TABLE_EntranceExm ." where EntId='$CfCetType' limit 1","EntName");

			if($delete!='#')
			{
				 $delete="delete_form.php?FormNo=".$FormNo."&UniqId=".$uniq_id;
			}
			
			$IsPaid=get_val("select order_id from payment_response where order_id='$FormNo' and order_status='sucess' and merchant_param1='$sel_session' and merchant_param2='AdmFees' and merchant_param5='$EmId' and amount!='' limit 1","order_id");
			?>
			<tr>
				<td width="04%" style="text-align:center"><?php echo $i++;?></td>
				<td width="22%" style="padding-left:4px;"><?php echo $CfLastName.' '. $Name .' '.$Father; ?></td>
				<td width="05%" style="text-align:center"><?php if($gender=='M'){ echo "Male";}elseif($gender=='F'){echo "Female";}elseif($gender=='T'){echo "TransGender";}?></td>
				<td width="07%" style="text-align:center"><?php echo $stu_dob1; ?></td>
				<td width="10%" style="text-align:center"><?php echo $admi_date; ?></td>
				<? if($LevelId!='8'){?>
				<td width="07%" style="padding-left:4px;"><?php echo $QuotaName; ?></td>
				<? }?>
				<td width="08%" style="padding-left:4px;"><?php echo $domicile; ?></td>
				<td width="09%" style="padding-left:4px;"><?php echo $StuCatName; ?></td>
				<td width="10%" style="padding-left:4px;"><?php echo $AdmiCatName; ?></td>
				<? if($LevelId!='8'){?>
				<td width="05%" style="padding-left:4px;"><?php echo $EntShName; ?></td>
				<td width="06%" style="padding-left:4px;"><?php echo $CfCetMk; ?></td>
				<td width="06%" style="padding-left:4px;"><?php echo $CfRegElgFee; ?></td>
				<? }?>
				<td width="07%" style="text-align:center">
					<input type="checkbox" name="Paid[]" id="mychk" onclick="return IsChkConfirm()"  value="<? echo $FormNo;?>" <? if($IsPaid==$FormNo){?> checked  <? }?> >
					
				</td>
			</tr><input type="hidden" name="ArrFormNo[]" value="<? echo $FormNo;?>">
			<? } ?>

	</table>	
	<!-- <table class="table mytable table-hover table-bordered table-inverse" style="margin-bottom:0px;">
		<tr style="background-color: #d8d6d4; color: Black;font-family:arial;">
			<th width="04%" style="text-align:center">No.</th>
			<th width="22%" style="padding-left:4px;">Name of the Student</th>
			<th width="05%" style="text-align:center">Gender</th>
			<th width="07%" style="text-align:center">Birth Date</th>
			<th width="10%" style="text-align:center">Admission Date</th>
			<? if($LevelId!='8'){?>
				<th width="07%" style="padding-left:4px;">Quota</th>
			<? }?>
			<th width="08%" style="padding-left:4px;">Domicile State</th>
			<th width="09%" style="padding-left:4px;">Student Category</th>
			<th width="10%" style="padding-left:4px;">Admitted Category</th>
			<? if($LevelId!='8'){?>
			<th width="05%" style="padding-left:4px;">CET Type</th>
			<th width="06%" style="padding-left:4px;">CET Marks</th>
			<th width="06%" style="padding-left:4px;">Eligibility Fee</th>
			<? }?>
			<th width="07%" style="text-align:center"> <input type="button" style="width:80px;" id="toggle" value="Select All" class="btn btn-primary btn-xs" onClick="return checkall();" /> </th>
		</tr>
	</table>
	<div class="inner_table">
		<table id="myTable" class="table mytable table-hover table-bordered table-inverse">
		<?php
		$i=1;
		while($fetch=farray_fetch($result_stud))
		{
			$FormNo=$fetch['FormNo'];
			$CfRegElgFee=$fetch['CfRegElgFee'];
			$uniq_id=$fetch['uniq_id'];
			$Name=$fetch['Name'];
			$Father=$fetch['Father'];
			$CfLastName=$fetch['CfLastName'];
			$gender=$fetch['Sex'];
			//$uniq_id=$fetch['uniq_id'];
			$Caste=$fetch['Caste'];
			$CfAdmiCate=$fetch['CfAdmiCate'];
			$CfCetType=$fetch['CfCetType'];
			$CfCetMk=$fetch['CfCetMk'];
			$stu_dob1=$fetch['BirthDate'];
			$stu_dob=substr($stu_dob1,0,10);
			$admi_date1=$fetch['CfAdmiDate'];
			//$admi_date=substr($admi_date1,0,10);
			$admi_date = date("d-m-Y", strtotime($admi_date1));
			$stu_dob1 = date("d-m-Y", strtotime($stu_dob));
			$QuotaId=$fetch['CfQuotaId'];
			$AdmiCatName=get_val("select CatCode from ". TABLE_CATEMASTER ." WHERE CatType='1' and CatId='$CfAdmiCate' limit 1","CatCode");
			$StuCatName=get_val("select CatCode from ". TABLE_CATEMASTER ." WHERE CatType='1' and CatId='$Caste' limit 1","CatCode");
			$QuotaName=get_val("Select QuotaName from " . TABLE_QUOTA . " where QuotaId='$QuotaId' limit 1","QuotaName");
			$state_id=$fetch['CfState'];
			$domicile=get_val("Select state_name from " . TABLE_STATE . " where state_id='$state_id' limit 1","state_name");
					
			$EntShName=get_val("select EntName from ". TABLE_EntranceExm ." where EntId='$CfCetType' limit 1","EntName");

			if($delete!='#')
			{
				 $delete="delete_form.php?FormNo=".$FormNo."&UniqId=".$uniq_id;
			}
			
			$IsPaid=get_val("select order_id from payment_response where order_id='$FormNo' and order_status='sucess' and merchant_param1='$sel_session' and merchant_param2='AdmFees' and merchant_param5='$EmId' and amount!='' limit 1","order_id");
			?>
			<tr>
				<td width="04%" style="text-align:center"><?php echo $i++;?></td>
				<td width="22%" style="padding-left:4px;"><?php echo $CfLastName.' '. $Name .' '.$Father; ?></td>
				<td width="05%" style="text-align:center"><?php if($gender=='M'){ echo "Male";}elseif($gender=='F'){echo "Female";}elseif($gender=='T'){echo "TransGender";}?></td>
				<td width="07%" style="text-align:center"><?php echo $stu_dob1; ?></td>
				<td width="10%" style="text-align:center"><?php echo $admi_date; ?></td>
				<? if($LevelId!='8'){?>
				<td width="07%" style="padding-left:4px;"><?php echo $QuotaName; ?></td>
				<? }?>
				<td width="08%" style="padding-left:4px;"><?php echo $domicile; ?></td>
				<td width="09%" style="padding-left:4px;"><?php echo $StuCatName; ?></td>
				<td width="10%" style="padding-left:4px;"><?php echo $AdmiCatName; ?></td>
				<? if($LevelId!='8'){?>
				<td width="05%" style="padding-left:4px;"><?php echo $EntShName; ?></td>
				<td width="06%" style="padding-left:4px;"><?php echo $CfCetMk; ?></td>
				<td width="06%" style="padding-left:4px;"><?php echo $CfRegElgFee; ?></td>
				<? }?>
				<td width="07%" style="text-align:center">
					<input type="checkbox" name="Paid[]" id="mychk" onclick="return IsChkConfirm()"  value="<? echo $FormNo;?>" <? if($IsPaid==$FormNo){?> checked  <? }?> >
					
				</td>
			</tr><input type="hidden" name="ArrFormNo[]" value="<? echo $FormNo;?>">
			<? } ?>
		</table> -->
	</div><?
		}?>
		
</form>
</div>
