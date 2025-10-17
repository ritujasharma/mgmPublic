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

$fact_login=$_SESSION['froleid'];
$scrut_login=$_SESSION['scroleid'];
$hod_login=$_SESSION['hroleid'];
$sel_sup_fact=$_REQUEST['sel_sup_fact'];
$sel_faculty=$_REQUEST['sel_faculty']; 
$sel_course= $_REQUEST['sel_course'];
$sel_branch=$_REQUEST['sel_branch'];

$m_mode=$_REQUEST['mode'];
$m_sel_session=$_REQUEST['sel_session'];
$sr_no=$_REQUEST['sr_no'];
$date_exam=$_REQUEST['date_exam'];
$today = date("Y-m-d");
$id=$_REQUEST['id'];
/* if($m_mode=='edit')
{
	$sql_fetch="select * from Ct_date_master where id='$id'";
	$sql_res=fexecute($sql_fetch);
	$data=farray_fetch($sql_res);
	$sr_no=$data['sr_no'];
	$date_exam=$data['date_of_exam'];
	$m_sel_session=$data['session'];

} */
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
    width: 600px;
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
function save()
{
	var html_elements = ['sel_session','ExmId','sr_no','date_exam'];
	var html_captions = ['Academic Year','Examination','Sr.No','Date Of Exam'];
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
	
	
	document.date_master.action="tt_date_master_save.php?mode=add";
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
/* function update()
{
	document.date_master.action="tt_date_master_save.php?mode=edit&id=<? echo $id; ?>";
	return true;
} */
</script>
</head>
<body>

<form name="date_master" id="date_master" method="POST" autocomplete="off">
	<div class="container">
	<div class="panel panel-default">
	<div class="panel-heading" style="padding-top:3px;padding-bottom:3px;"><strong>Date Master</strong></div>
		<div class="panel-body" style="background-color:#EEEEEE;">
		<div class="col-md-12" style="height:60px;">
			<? $width=100/7; $style="style='padding:0px 3px 0px 3px; border:0px;'"?>
			<div class="table-responsive">
			<table class="table table-responsive" border="0" width="100%" style="margin-bottom:0px;">
			<tr>
				<td width="<? echo $width; ?>%" <?echo $style;?>>
				<? select_session("1","1","","form-control input-sm",$disabled);?>
				</td>
				
				<td width="<? echo $width; ?>%" <?echo $style;?>>
				<?
				  select_exm_def("1","0","","form-control input-sm",$disabled,"where ExmStat='1' and SnNo='$m_sel_session'",$onclick);
				?>
				</td>
				
				<td width="<? echo $width; ?>%" <?echo $style;?>>
				<label>Sr.No</label>
				<input type="text" name="sr_no" value="<? echo $sr_no; ?>" id="sr_no" class="form-control input-sm" maxlength="3" onkeypress="return isNumber(event)" required> 
				</td>
				
				<td width="<? echo $width; ?>%" <?echo $style;?>>
				<label>Date Of Exam</label>
				<input type="date" name="date_exam" value="<? echo $date_exam; ?>" required min="<? echo $today;?>" class="form-control input-sm">
				</td>
				
				<td width="<? echo $width; ?>%" <?echo $style;?>>
					<? if($m_mode!='edit'){ ?>
					<button class="btn btn-primary btn-sm" type="submit" name="btn_save" onclick="return save()" style="margin-top:25px;margin-bottom:0px;" >Add Date</button>
					<? } //else{?>
					<!--<button class="btn btn-primary" type="submit" name="btn_save" onclick="return update()" style="margin-top:25px;margin-bottom:0px;" >Update Date</button> -->
					<? //}?>
					<a href="univ_home.php"><input class="btn btn-danger btn-sm" type="button" name="btn_back" value="Back" style="margin-top:25px;margin-bottom:0px;"/></a>
				</td>		
			</tr>
			</table>
			</div>
		</div>
		</div>
	</div>
	</div>
	<div class="col-md-6 col-md-offset-3" style="margin-top:-10px;">
		<div class="row">
			<label>Dates Of Exam</label>
		<div class="wrap">
		<table class="table mytable table-hover table-bordered table-inverse" style="margin-bottom:0px;">
			<tr style="background-color: #d8d6d4; color: Black;font-family:arial;">
				<th style="padding-left:10px;text-align:center; width: 10%;" >Sr.No</th>
				<th style="padding-left:10px;width:20%;text-align:center;">Date Of Exam</th>
				<th style="padding-left:10px;width:20%;text-align:center;">Action</th>
			</tr>
		</table>	
		<div class="inner_table">
		<table class="table mytable table-hover table-bordered table-inverse ">
			<? 
			$sql_fetch="select * from ". TABLE_DATE_MASTER ." where SnNo='$m_sel_session' and ExmId='$ExmId' order by sr_no";
			$sql_res=fexecute($sql_fetch);
			while ($data=farray_fetch($sql_res)) 
			{
				$id=$data['id'];
				$sr_no=$data['sr_no'];
				$date_exam=$data['date_of_exam'];
				$m_sel_session=$data['SnNo'];
				$date=date("d-m-Y", strtotime($date_exam));
			    $chk_dt_entry=get_val("select count(*) as num  from CtTimeTable where SnNo='$m_sel_session' and ExmId='$ExmId' and Date_sr_no='$sr_no'","num"); 
			?>
			<tr>
				<td style="padding-left:10px;text-align:center;width: 10%;"><?echo $sr_no; ?></td>
				<td style="padding-left:10px;width:20%;text-align:center;"><?echo $date; ?></td>
				<td style="padding-left:10px;width:20%;text-align:center;">
				<!--<a href="tt_date_master.php?mode=edit&id=<? //echo $id; ?>" class="btn btn-success btn-xs">Edit</a> -->&nbsp;&nbsp;&nbsp;
				<!--	<a href="tt_date_master_save.php?mode=delete&id=<? echo $id;?>&sel_session=<?echo $m_sel_session;?>&ExmId=<?echo $ExmId;?>" class="btn btn-danger btn-xs" onclick="return confirm('Do You want to delete ?')">Delete</a> </td> -->
				
				<a class="btn btn-danger btn-xs"  <?if($chk_dt_entry>='1'){?> disabled href='#'<?} else { ?> onclick="return confirm('Do You Want To Delete?')" href="tt_date_master_save.php?mode=delete&id=<?echo $id;?>&sel_session=<?echo $m_sel_session;?>&ExmId=<?echo $ExmId;?>"<?}?>>Delete</a>
			</tr>
			<? } ?>		
		</table>
		</div>
		</div>
	   </div>
	</div>
   
</form>
</body>
<footer id="main">
<?include("../shared/footer.php");?>	
</footer>
</html>