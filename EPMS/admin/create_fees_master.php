<?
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

$fees_type=$_REQUEST['fees_type'];
$fid=$_REQUEST['fid'];
$mode=$_REQUEST['mode'];
$sel_subject=$_REQUEST['sel_subject'];
if($mode=='edit'){
	$sql1="SELECT * FROM `CtFeeMaster` where Id='$fid'";
	$result1 =fexecute($sql1);
	$row1=farray_fetch($result1);
	$courses=$row1['CoCode'];
	$faculty=get_val("select CoFcCode from Courses where CoCode='$courses'","CoFcCode");
	$branch=$row1['StrId'];
	$semester=$row1['EmId'];
	$semester=get_val("SELECT ShId FROM `WebScheduleEf` where EmCoCode='$courses' and EmId='$semester'","ShId");
	$EsId=$row1['EsId'];
	$fees_type=$row1['FeeLvl'];
	$sql="SELECT * FROM `CtFeeMasterChild` where FeeMasterId='$fid'";
	$result =fexecute($sql);
	while($row=farray_fetch($result))
    {
    	$IndFee=$row['IndFee'];
    }
}
?>
<!doctype html>
<html>
<head>	
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<script type="text/javascript">
function save()
{
	document.fees_master.action="fees_master_save.php";
	return true;
}

function check_valid_num(val,id)
{ 
	
	if (parseInt(val) < 0 || isNaN(val)) 
	{
		alert("Please Enter Numbers Only...!");
		$(id).val("");
		$(id).focus();
	}
}	
$(document).ready(function(){
   $("input:text").val("0"); 
});
</script>
<style>
.mytable>tbody>tr>td, .mytable>tbody>tr>th, .mytable>thead>tr>td, .mytable>thead>tr>th {
    padding: 2px;
	font-size:12px!important;
}
.wrap table {
	width: 1200px;
}
table tr td {
    border: 1px solid #grey; 
	font-size:12px!important;
	padding: 5px !important;
}
table.head tr td {
    background: grey;
}
.inner_table {
    height: 280px;
    width: 1200px;
    overflow-y: auto;
}
.tdclass{
	padding-bottom: 3px ! important;
	padding-top: 3px ! important;
}
</style>
</head>
<body>
<div class="container-fluid" >
<form name="fees_master" id="fees_master" method="post" autocomplete="off">
<div class="panel panel-default" style="margin-top:10px;">
<div class="panel-heading" style="padding-top:3px;padding-bottom:3px;"><b>Fees Master</b></div>
<div class="panel-body">
<? $width=100/10; $style="style='font-size:14px;;padding:0px 3px 0px 3px; border:0px; white-space:nowrap;'"?>	
<table class="table table-responsive" border="0" width="100%" style="margin-bottom:10px;">
   <tr>
		<td width="<? echo $width; ?>%" <?echo $style;?>>
			<?select_Sfaculty("1","0","","form-control input-sm",$disabled);?>
		</td>
		<td width="<? echo $width; ?>%" <?echo $style;?>>
		 	<? select_faculty("","1","","","form-control input-sm",$disabled); ?>
		</td>
		<td width="<? echo $width; ?>%" <?echo $style;?>>
		 	<? select_course("","1","0","","form-control input-sm",$disabled);?>
		</td>
		<td width="<? echo $width; ?>%" <?echo $style;?>>
		 	<? select_branch("1","","0","form-control input-sm","",$disabled);?>
			<input type="hidden" name="EmId" id="EmId" value="<?echo $EmId;?>" />
	    </td>
	    <td width="<? echo $width; ?>%" <?echo $style;?>>
	    		<? select_exam("1","","","form-control input-sm",$disabled); ?>
		</td>
		<td width="<? echo $width; ?>%" <?echo $style;?>>
	    	<label>Fees Type</label>
			<select name="fees_type" id="fees_type" class="form-control input-sm" onchange="form.submit()">
				<option value="">Select</option>
				<option value="EL" <?if($fees_type=="EL"){echo "selected";}?>>Semester Level</option>
				<option value="SL" <?if($fees_type=="SL"){echo "selected";}?>>Subject Level</option>
			</select>
		</td>
		
	</tr>
</table>


<div class="row">
<div class="col-md-12">
<div class="wrap" align="center">
	<table class="table table-bordered" style="margin-bottom:0px;">
		<tr style="background-color: #808080; color:white;">
			<th class="tdclass">No.</th>
			<?if($fees_type=="SL"){?><th class="tdclass">Subjects</th><?}?>
			<th class="tdclass">Name</th>
			<th class="tdclass">Indian</th>
			<th class="tdclass">Foriegn</th>
			<th class="tdclass">Regular/Repeater</th>
			
		</tr>
		<? 
		if($fees_type=="SL")
		{
			$sql_sub="SELECT EsName,EsId FROM `WebSubEf` where EsEmId='$EmId'";
			$result_sub =fexecute($sql_sub);
			$m_cnt=1;
			while ($sub = farray_fetch($result_sub))
			{
				$EsName=$sub['EsName'];
				$EsId=$sub['EsId'];
				$query = "select * from CtFeeHeads where HeadType='$fees_type'";
				$result =fexecute($query);
				
				while ($data = farray_fetch($result))
				{
					$Id=$data['Id'];
					$HeadName=$data['HeadName'];?>
					<tr>
						<td><? echo $m_cnt++;?></td>
						<td ><? echo $EsName;?></td>
						<td><? echo $HeadName;?></td>
						<td align="center">
							<input style="width:100px; height:20px;" type="text" name="indfees_<? echo $EsId."_".$Id;?>" id="indfees_<? echo $EsId."_".$Id;?>" onkeyup='check_valid_num(this.value,"#indfees_<? echo $EsId."_".$Id;?>");' >
						</td>
						<td align="center">
							<input style="width:100px; height:20px;" type="text" name="forfees_<? echo $EsId."_".$Id;?>" id="forfees_<? echo $EsId."_".$Id;?>" onkeyup='check_valid_num(this.value,"#forfees_<? echo $EsId."_".$Id;?>");' >
						</td>
						<td width="12%" align="center">
							<select name="<?echo $EsId."_".$Id."_";?>s_type">
								<option value="">Select</option>
								<option  value="R">Reegular</option>
								<option  value="X">Repeater</option>
								<option  value="R,X">Both Regular and Repeater</option>
							</select>
						</td>
						<!-- <td align="center">
							<input type="checkbox" name="<?echo $EsId."_".$Id."_";?>R_fees" id="<?echo $EsId."_".$Id."_";?>R_fees" value="Y">
						</td>
						<td align="center">
							<input type="checkbox" name="<?echo $EsId."_".$Id."_";?>X_fees" id="<?echo $EsId."_".$Id."_";?>X_fees" value="Y">
						</td> -->
					</tr>
				<?  
				}?> 
				<input type="hidden" name="hid_EsId[]" value="<? echo $EsId;?>" >
				<input type="hidden" name="CtFeeHeads_id[]" value="<? echo $Id;?>" >
			<?
			}	
		}
		elseif($fees_type=="EL")
		{
			
			$query = "select * from CtFeeHeads where HeadType in ('$fees_type','LF')";
			$result =fexecute($query);
			$m_cnt=0;
			while ($data = farray_fetch($result))
			{
				$Id=$data['Id'];
				$HeadName=$data['HeadName'];?>
				<tr>
					<td width="03%" style="padding-left:05px;"><? echo ++$m_cnt;?></td>
					<td width="39%" style="padding-left:05px;"><? echo $HeadName;?></td>
					<td width="12%" align="center">
						<input style="width:100px; height:20px;" type="text" name="<?echo $Id."_";?>I_fees" id="<?echo $Id."_";?>I_fees" onkeyup='check_valid_num(this.value,"#<?echo $Id."_";?>I_fees");' required>
					</td>
					<td width="12%" align="center">
						<input style="width:100px; height:20px;" type="text" name="<?echo $Id."_";?>F_fees" id="<?echo $Id."_";?>F_fees" onkeyup='check_valid_num(this.value,"#<?echo $Id."_";?>F_fees");' required>
					</td>
					<td width="12%" align="center">
					<select name="<?echo $EsId."_".$Id."_";?>s_type">
						<option value="">Select</option>
						<option  value="R">Reegular</option>
						<option  value="X">Repeater</option>
						<option  value="R,X">Both Regular and Repeater</option>
					</select>
				</td>
				</tr>
						
			<? }
		} ?>
								
						</table>
</div>
<div class="row">
	<div class="col-md-2 col-md-offset-5">
		<!-- <input type="text" name="fees_type_HID" value="<? echo $fees_type;?>"> -->
		<input type="submit" class="btn btn-primary" name="save_fees" id="save_fees" onclick="return save();" value="Save" />
	</div>
</div>
</div>
</div>
</div>
</form>
</div>
</body>
</html>
					
				
		