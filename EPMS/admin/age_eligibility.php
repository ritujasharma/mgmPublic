<?
require_once("../shared/config.php");
require_once("../shared/funclib/func_fetch.php");
require_once("../shared/funclib/func_alert.php");
require_once("../shared/funclib/func_combobox.php");
require_once("../shared/header_menu2.php");
require_once("../shared/table_config.php");
require_once("../shared/combo.php");
$elgdate=$_REQUEST['elgdate'];
$disabled1="disabled"; 
	if ($m_sel_session!="" and $sel_faculty!="" && $elgdate!="") 
	{
		$disabled1="";
	}
?>
<html>
<head>
<style type="text/css">
.mytable>tbody>tr>td, .mytable>tbody>tr>th, .mytable>thead>tr>td, .mytable>thead>tr>th {
    padding: 2px;
	font-size:12px!important;
}
.wrap table {
	width:600px;
}
table tr td {
    border: 1px solid #eee; 
	font-size:12px!important;
}
table.head tr td {
    background: #eee;
}
.inner_table {
    height: 380px;
    overflow-y: auto;
}
.block
{
	display: block;
}
</style>
<script>
function save1()
{
	document.group_list.action="age_eligibility_save.php";
	return true;
}
function save() 
{
	
	var html_elements = ['sel_session','sel_faculty','elgdate'];
	var html_captions = ['Session','Faculty','Date'];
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
</head>
<body>
<form  method="post" name="group_list" id="group_list" autocomplete="off" class="form-group" method="post">
<div class="container">
	<div class="panel panel-default"><div class="panel-heading" style="padding-top:3px;padding-bottom:3px;"><b>Age Eligibility Master</b></div>
		<div class="panel-body" style="background-color:#EEEEEE; padding-right:0px;">
			<?php $width=96/5; $style="style='padding:0px 3px 0px 3px; border:0px;'" ?>
			<div class="table-responsive">
				<table class="table table-responsive" width="100%" style="margin-bottom:0px;">
					<tr>
						<td width="<? echo $width; ?>%" <?echo $style;?>> 
						<? select_session("1","0","","form-control input-sm",$disabled); ?>
						</td>
						<td width="<? echo $width; ?>%" <?echo $style;?>> 
						<? select_faculty("","0","","","form-control input-sm",$disabled); ?>
						</td>
						<td width="<? echo $width; ?>%" <?echo $style;?>>
							<label>Date</label>
							<input type="date" name="elgdate" id="elgdate" class="form-control input-sm" value="<?php echo $elgdate ?>">
						</td>
						<td  width="<? echo $width; ?>%" <?echo $style;?>>
							<input type="submit" style="margin-top:25px;" class="btn-primary btn-xs" name="view" id="view" onclick="return save();" value="VIEW">
						</td>
						<td  width="<? echo $width; ?>%" <?echo $style;?>>
						<input type="submit" style="margin-top:25px;" class="btn-primary btn-xs" name="btn_submit" id="btn_submit" onclick="return save1();" value="SAVE" <? echo $disabled1; ?>>
						</td>
                    </tr>
				</table>
			</div>
		</div>
	</div>
	<div class="col-md-6 col-md-offset-3">
		<div class="row">
				<?php
					$m_query="select * from ". TABLE_AGE_ELEGIBILITY ." where SnNo='$m_sel_session' and FcId='$sel_faculty' and ElgDate='$elgdate'"; 
					$res = fexecute($m_query);
					while($info=farray_fetch($res))
					{
						$old_CfCoId[]=$info['CfCoId'];
					} 
				?>
			<div class="wrap">
				<table class="table mytable table-hover table-bordered table-inverse" style="margin-bottom:0px;">
					<tr style="background-color: #d8d6d4; color: Black;font-family:arial;">
						<th width="07%" style="padding-left:10px;">No.</th>
						<th width="43%" style="padding-left:10px;">Course Name</th>
						<th width="15%" style="text-align:center;">Action<br>
							<input type="button" id="toggle" value="Select All" style="color:Black;" onClick="do_this()" />
						</th>
					</tr>
				</table>
				<div class="inner_table">
					<table class="table mytable table-hover table-bordered table-inverse">
					<?php
					$query="select CfCoId,CoName from ". TABLE_COURSES ." where CfFcId='$sel_faculty'";	
					$result = fexecute($query);
					$m_count=0;
					while($rows=farray_fetch($result))
					{
						$CfCoId = $rows['CfCoId'];
						$CoName = $rows['CoName'];
						$m_count++; ?>
						<tr>
							<td width="07%" style="padding-left:10px;"><?php echo $m_count; ?></td>
							<td width="43%" style="padding-left:10px;"><?php echo $CoName; ?></td>	
							<td width="15%" style="text-align:center;">
								<input type="checkbox" name="assign[]" value="<?php echo $CfCoId;?>"<?php if (in_array ($CfCoId,$old_CfCoId)){ echo "checked"; }?>/>
								<input type="hidden" name="atid_arr[]" value="<?php echo $m_id;?>"
							</td>
						</tr>
					<? }
						flush();
						ob_flush();?>
					</table>
				</div>
			</div>
		</div>
		
	</div>
</div>
</form>
</body>
<?php require_once ("../shared/footer.php"); ?>
</html>