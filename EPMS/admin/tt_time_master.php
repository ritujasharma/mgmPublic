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

$sr_no=$_REQUEST['sr_no'];
$start_time=$_REQUEST['start_time'];
$end_time=$_REQUEST['end_time'];
$exm_session=$_REQUEST['exm_session'];
$id=$_REQUEST['id'];
$mode=$_REQUEST['mode'];
/* 
if($mode=='edit')
{
	           $sql="select * from Ct_time_master where id='$id'";
				   $result = fexecute($sql); 
				   while($rows=farray_fetch($result))
				   {    
					   $id=$rows['id'];
					   $m_sel_session=$rows['SnNo'];
					   $sr_no=$rows['SrNo'];
					   $start_time=$rows['Stime'];
					   $end_time=$rows['Etime'];
					   $exm_session=$rows['Exm_session'];
					  // $exm_session=get_val("select CdDesc from Codes where CdCode='$ex_sess' and CdType='Exm_Sessn'","CdDesc");
				   }
} 
 */

?>
<!DOCTYPE HTML>
<html>
<head>
<link href="../css/pagination.css" rel="stylesheet" type="text/css" />
<style>
.mytable>tbody>tr>td, .mytable>tbody>tr>th, .mytable>thead>tr>td, .mytable>thead>tr>th {
    padding: 2px;
	font-size:13px!important;
}
.wrap table {
    width: 1120px;
}

table tr td {
    border: 1px solid #eee; 
}

table.head tr td {
    background: #eee;
}

.inner_table {
    height: 400px;
    overflow-y: auto;
}
label
{
	font-size:13px;
}
</style>
<link rel="stylesheet" href="../css/datetimepicker1.css" />
<script type="text/javascript" src="../js/jquery.min.js"></script>
<script type="text/javascript" src="../js/datetimepicker.js"></script>
<link rel="stylesheet" type="text/css" href="../css/daterangepicker1.css" />
<script>
function selection()
{
	
	var html_elements = ['sel_session','ExmId','sr_no','start_time','end_time','exm_session'];
	var html_captions = ['Academic Year','Examination','Sr.No','Start Time','End Time','Exam Session'];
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
	var start_time = document.getElementById("start_time");
	var end_time = document.getElementById("end_time");
	
	var today = new Date();
	var dd = today.getDate();
	var mm = today.getMonth()+1;
	var yyyy = today.getFullYear();

	if(dd<10) {
		dd = '0'+dd
	} 
	if(mm<10) {
		mm = '0'+mm
	} 
	today = mm + '/' + dd + '/' + yyyy;
	
	var s_time = start_time.value;
	var hours = Number(s_time.match(/^(\d+)/)[1]);
	var minutes = Number(s_time.match(/:(\d+)/)[1]);
	var AMPM = s_time.match(/\s(.*)$/)[1];
	if (AMPM == "PM" && hours < 12) hours = hours + 12;
	if (AMPM == "AM" && hours == 12) hours = hours - 12;
	var sHours = hours.toString();
	var sMinutes = minutes.toString();
	if (hours < 10) sHours = "0" + sHours;
	if (minutes < 10) sMinutes = "0" + sMinutes;

	var e_time = end_time.value;
	var hours = Number(e_time.match(/^(\d+)/)[1]);
	var minutes = Number(e_time.match(/:(\d+)/)[1]);
	var AMPM = e_time.match(/\s(.*)$/)[1];
	if (AMPM == "PM" && hours < 12) hours = hours + 12;
	if (AMPM == "AM" && hours == 12) hours = hours - 12;
	var eHours = hours.toString();
	var eMinutes = minutes.toString();
	if (hours < 10) eHours = "0" + eHours;
	if (minutes < 10) eMinutes = "0" + eMinutes;
		
	//Create date object and set the time to that
	var startTimeObject = new Date();
	startTimeObject.setHours(sHours, sMinutes);

	//Create date object and set the time to that
	var endTimeObject = new Date(startTimeObject);
	endTimeObject.setHours(eHours, eMinutes);
		
	if(startTimeObject > endTimeObject)
	{
		alert("Exam Start Time Should Be Less Than End Time...!");
		start_time.value="";
		end_time.value="";
		document.getElementById("start_time").focus();
		document.getElementById("end_time").focus();
		return false;
	}
	
	document.time_master.action="tt_time_master_save.php?mode=add";
	return true;
}
/* function update()
{
	document.time_master.action="tt_time_master_save.php?mode=edit&id=<?echo $id;?>";
	return true;
} */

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
<form name="time_master" method="POST" autocomplete="off">
	<div class="container-fluid">
	<div class="panel panel-default">
	<div class="panel-heading" style="padding-top:3px;padding-bottom:3px;"><strong> Time Master For Time-Table</strong></div>
		<div class="panel-body" style="background-color:#EEEEEE;">
		<div class="col-md-12" style="height:60px;">
				<? $width=100/7; $style="style='padding:0px 3px 0px 3px; border:0px;'"?>
			<div class="table-responsive">
			<table class="table table-responsive" border="0" width="100%" style="margin-bottom:0px;">
			<tr>
					<td width="<? echo $width; ?>%" <?echo $style;?>>
					<?
						select_session("1","0","","form-control input-sm",$disabled); 
					?>		
					</td>
			
					<td width="<? echo $width; ?>%" <?echo $style;?>>
					<?
						select_exm_def("1","0","","form-control input-sm",$disabled,"where ExmStat='1' and SnNo='$m_sel_session'",$onclick);
					?>			
					</td>
					
					<td width="<? echo $width; ?>%" <?echo $style;?>>
						<label>Sr No.</label>
						<input type="text" name="sr_no" id="sr_no" value="<?echo $sr_no;?>" class="form-control input-sm" maxlength="3" onkeypress="return isNumber(event)">	
					</td>
					
					<td width="<? echo $width; ?>%" <?echo $style;?>>
						<label>Start Time Of Exam</label>
						<input type="text" id="start_time" name="start_time" value="<? echo $start_time;?>" class="form-control input-sm">
					</td>
					
					<td width="<? echo $width; ?>%" <?echo $style;?>>
						<label>End Time Of Exam</label>
						<input type="text" id="end_time" name="end_time" value="<? echo $end_time;?>" class="form-control input-sm">
					</td>
					
					<td width="<? echo $width; ?>%" <?echo $style;?>>
						<label>Exam Session</label>
					<?
				    $sql="select CdDesc,CdCode from codes where CdType='Exm_Sessn' order by CdSeq";
					sel_property("exm_session",$sql,"CdCode","CdDesc",$exm_session,"0","1","","form-control input-sm");
					?>
					</td>
					
					<td width="<? echo $width; ?>%" <?echo $style;?>>
					<?if($mode=='edit') {?>
					<input class="btn btn-primary btn-sm" type="submit" name="btn_upd" onclick="return update()" value="Update" title="Click here to assign...!" style="margin-top:25px;margin-bottom:0px;">
					<?}else { ?>
					<input class="btn btn-primary btn-sm" type="submit" name="btn_save" onclick="return selection()" title="Click here to assign...!" style="margin-top:25px;margin-bottom:0px;" value="Add Time">
					<?}?>
					<a href="univ_home.php"><input class="btn btn-danger btn-sm" type="button" name="btn_back" value="Back" style="margin-top:25px;margin-bottom:0px;"/></a>
					</td>
			</tr>
			</table>	
			</div>
		</div>
		</div>
	</div>
	</div>
	<div class="col-md-10 col-md-offset-1" style="margin-top:-10px;">
		<div class="row">	
		<div class="wrap">
		<table class="table mytable table-hover table-bordered table-inverse" style="margin-bottom:0px;">
			<tr style="background-color: #d8d6d4; color: Black;font-family:arial;">
				<th width="5%" style="padding-left:10px;text-align:center;" >Sr No.</th>
				<th width="35%" style="padding-left:10px;text-align:center;">Exam Time</th>
				<th width="12%" style="padding-left:10px;text-align:center;">Session</th>
				<th width="20%" style="padding-left:10px;text-align:center;">Action</th>
			</tr>
		</table>	
		<div class="inner_table">
		<table class="table mytable table-hover table-bordered table-inverse ">
				<? $sql="select * from " .TABLE_TIME_MASTER. " where SnNo='$m_sel_session' and ExmId='$ExmId' order by SrNo";
				   $result = fexecute($sql); 
				   while($rows=farray_fetch($result))
				   {    
					   $id=$rows['id'];
					   $serial_no=$rows['SrNo'];
					   $ex_s_date=$rows['Stime'];
					   $ex_e_date=$rows['Etime'];
					   $ex_sess=$rows['Exm_session'];
					   $ex_sess_name=get_val("select CdDesc from Codes where CdCode='$ex_sess' and CdType='Exm_Sessn'","CdDesc");
					   
					   $chk_tme_entry=get_val("select count(*) as num  from ". TABLE_TIME_TABLE ." where SnNo='$m_sel_session' and ExmId='$ExmId' and Time_sr_no='$serial_no'","num");  
				?>
				<tr>
				<td width="5%" style="padding-left:10px;padding-top:10px;text-align:center;"><?php echo $serial_no; ?></td>
				<td width="35%" style="padding-left:10px;padding-top:10px;text-align:center;"><?php echo $ex_s_date.' '.'to'.' '.$ex_e_date; ?></td>
				<td width="12%" style="padding-left:10px;padding-top:10px;text-align:center;"><?php echo $ex_sess_name; ?></td>
				<td width="20%" style="padding-left:10px;padding-top:10px;text-align:center;">
		<!--		<a href="tt_time_master.php?mode=edit&id=<?// echo $id; ?>" class="btn btn-success btn-xs">Edit</a>&nbsp;&nbsp;&nbsp; -->
		<!--		<a href="tt_time_master_save.php?mode=delete&id=<? echo $id; ?>&sel_session=<?echo $m_sel_session?>&ExmId=<?echo $ExmId;?>" class="btn btn-danger btn-xs" onclick="return confirm('Do You want to delete ?')" <?php echo $disable_flag;?>>Delete</a> -->
				
				<a class="btn btn-danger btn-xs"  <?if($chk_tme_entry>='1'){?> disabled href='#'<?} else { ?> onclick="return confirm('Do You Want To Delete?')" href="tt_time_master_save.php?mode=delete&id=<?echo $id;?>&sel_session=<?echo $m_sel_session;?>&ExmId=<?echo $ExmId;?>"<?}?>>Delete</a>
				
				
				</td>
				</tr>
				<?
				   }
				   
				?>
		</table>
		</div>
		</div>
	   </div>
	</div>
   <input type="hidden" name="t_id" id="t_id" value="<? echo $get_tid;?>">
</form>
</body>
<link rel="stylesheet" href="../css/jquery.timepicker.min.css">
<script src="../js/jquery.timepicker.min.js"></script>
<script type="text/javascript">
$("#start_time").timepicker();
$("#end_time").timepicker();
</script>
<footer id="main">
<?include("../shared/footer.php");?>	
</footer>
</html>


