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
require_once("form_post.php");

$m_mode=$_REQUEST['mode'];
$id=$_REQUEST['id'];
?>
<!DOCTYPE html>
<html>
<head>
<script src="../js/jquery.min.js"></script>
<style>
.mytable>tbody>tr>td, .mytable>tbody>tr>th, .mytable>thead>tr>td, .mytable>thead>tr>th {
    padding: 2px;
	font-size:12px!important;
}
.wrap table {
	width: 840px;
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

</style>
<script>
function selection()
{ 
	var html_elements = ['sel_session','ExmId','sel_division','sel_district','sel_faculty'];
	var html_captions = ['Session','Exam','Division','District','Faculty'];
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
	
	/*var sel_clg = document.assign_cap_center.elements['assign[]'];
	var count=0;
	for(var i=0; i < sel_clg.length; i++)
	{   
        var value=sel_clg[i].value;
		if(value!='blank')
		{
			var name=sel_clg[i].checked;
			if(name == true)
			{
				count++;
			}
		}

	}
	if(count==0)
	{
		alert("Please select atleast one colllege..!");
		return false;	
	}*/
	
    document.assign_cap_center.action="assign_cap_center_save.php";
	return true;
}

function update() 
{
	document.assign_cap_center.action="assign_cap_center_save.php?mode=edit&id=<? echo $id;?>";
	return true;
}

function cap()
{
	document.assign_cap_center.action="assign_cap_center_save.php";
	return true;
}


function do_this(){
	var checkboxes = document.getElementsByName('assign[]');
	var dis_boxes= document.getElementsByName('disabled_arr[]');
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
<form name="assign_cap_center" id="assign_cap_center" method="POST" autocomplete="off">
<? if ($m_mode!='edit') 
{ ?>
<div class="container-fluid">
	<div class="panel panel-default">
		<div class="panel-heading" style="padding-top:3px;padding-bottom:3px;"><strong>Defining Center For Cap</strong></div>
		<div class="panel-body" style="background-color:#EEEEEE;">
			
			<div class="row">
				<div class="col-md-2">
					<? select_session("1","0","","form-control input-sm",$disabled); ?>
				</div>
				<div class="col-md-2">
					<?	select_exm_def("1",0,"","form-control input-sm",$disabled,"where ExmStat='1' and SnNo='$sel_session'",$onclick)?>
				</div>
				<div class="col-md-2">
					<? select_division("1","0","","form-control input-sm",$disabled); ?>
				</div>
				<div class="col-md-2">
					<? select_district("1","0","","form-control input-sm",$disabled); ?>
				</div>
				<div class="col-md-2">
					<? select_faculty("","1","","","form-control input-sm",$disabled); ?>
				</div>
				<div class="col-md-2">
					<div style="margin-top:22px;">
						<button class="btn btn-primary btn-sm" type="submit" name="btn_save" onclick="return selection()" title="Click here to assign...!" >Save</button>
						<a href="univ_home.php"><input class="btn btn-danger btn-sm" type="button" name="btn_back" value="Back" /></a>
					</div>
				</div>
			</div>	
		</div>
	</div>
</div>
	<?if($sel_session!='' and $sel_division!='' and $sel_district!=''){?>
	<div class="col-md-8 col-md-offset-2">
		<div class="row">
				<?php
					$m_query="select * from ". TABLE_ASSIGN_COLLEGE ." where ExmId='$ExmId' and Div_id='$sel_division' and Dis_id='$sel_district' and FcId='$sel_faculty' and Centre_type='CAP'"; 
					$res = fexecute($m_query);
					while($info=farray_fetch($res))
					{
						$old_co_id[]=$info['CgId'];
						
					} ?>
			<div class="table-responsive">
				<table class="table mytable table-hover table-bordered table-inverse" style="margin-bottom:0px;">
					<tr style="background-color: #d8d6d4; color: Black;font-family:arial;">
						<th width="07%" style="padding-left:10px;">No.</th>
						<th width="63%" style="padding-left:10px;">Name of College</th>
						<th width="15%" style="padding-left:10px;">Cap Center Code</th>
						<th width="15%" style="text-align:center;">Assign<br>
							<input type="button" id="toggle" value="Select All" style="color:Black;" onClick="do_this()" />
						</th>
					</tr>
				
					<?php
					 $query = "select `CgId`,CgName,CgCode from " . TABLE_COLLEGE ." where `DsCode`='$sel_district' and CfFcId='$sel_faculty' and CgId not in ( '" . implode($old_co_id, "', '") . "' ) ";
					$result = fexecute($query);
					$m_count=0;
					while($rows=farray_fetch($result))
					{
						$m_id = $rows['CgId'];
						$m_name = $rows['CgName'];
						$CgCode=$rows['CgCode'];
						$m_count++; 
						$count=get_val("select count(*) as cnt from CtAssiColgThEx where CgId='$m_id' and Div_id='$sel_division' and Dis_id='$sel_district' and FcId='$sel_faculty' and centre_type='CAP' and ExmId='$ExmId'","cnt"); 
						$disabled="";
						if ($count>0)
						{
							$disabled="disabled";
							?>
							<input type="hidden" name="disabled_arr[]" value="<? echo $m_id; ?>">
					<?	}
						?>
						<tr>
							<td width="07%" style="padding-left:10px;"><?php echo $m_count; ?></td>
							<td width="63%" style="padding-left:10px;"><?php echo $m_name; ?></td>
							<td width="15%" style="padding-left:10px;"><? echo $CgCode; ?></td>
							<td width="15%" style="text-align:center;">
							<input type="checkbox" name="assign[]" value="<?php echo $m_id;?>"<?php if (in_array ($m_id,$old_co_id)){ echo "checked"; }?> <? echo $disabled;?>/>
							</td>
						</tr>
					<?php } ?>
					</table>
				</div>
			</div>
		</div>

	<? } }
	if ($sel_session!="" and $ExmId!="") {?>
<br><br>
<div class="container-fluid">
<div class="col-md-8 col-md-offset-2">
	<h4 style="margin-top:2%">All Cap Centers Details</h4>
		<div class="row">
			<div class="table-responsive">
				<table class="table mytable table-hover table-bordered table-inverse" style="margin-bottom:0px;width: 100%;">
					<tr style="background-color: #d8d6d4; color: Black;font-family:arial;">
						<th width="20%" style="padding-left:10px;"> CAP Center No</th>
						<th width="20%" style="padding-left:10px;">CAP Center Code</th>
						
						<th width="20%" style="text-align:center;">CAP Center</th>
						<th width="20%" style="text-align:center;">Action</th>
						
					</tr>
				
						<?
						if ($m_mode=='edit') 
						{
							$query="select * from ". TABLE_ASSIGN_COLLEGE ." where Centre_type='CAP' and id='$id'";
						}
						else{
							$query="select * from ". TABLE_ASSIGN_COLLEGE ." where Centre_type='CAP' and ExmId='$ExmId' order by cap_sr_no";
						}
					$disabled="";
					
					$res=fexecute($query);
					while ($data=farray_fetch($res)) 
					{
						$disabled="disabled";
						$id=$data['id'];
						$cap_sr_no=$data['cap_sr_no'];
						if ($cap_sr_no=='0') 
						{
						 	$cap_sr_no="";
						}
						$CgId=$data['CgId'];
						$center_code=get_val("select CgCode from ". TABLE_COLLEGE ." where CgId='$CgId'","CgCode");
						$center_name=get_val("select CgName from ". TABLE_COLLEGE ." where CgId='$CgId'","CgName");
				 ?>

					<tr>
						<td width="20%" style="text-align:center;">
							<!-- <input type="text" name="sr_no_cap_<?//echo $CgId?>" maxlength="4" value="<? //echo $cap_sr_no; ?>" style="width: 30%" <? //if($m_mode=='edit' or $cap_sr_no==''){$disabled=''; }else echo $disabled; ?> >
							 -->
							<input type="text" id="sr_no_cap_<?echo $CgId?>" name="sr_no_cap_<?echo $CgId?>" maxlength="4" value="<? echo $cap_sr_no; ?>" style="width: 30%" <? if($m_mode=='edit' or $cap_sr_no==''){$disabled=''; }else echo $disabled; ?> onmouseleave="myFunction(this.value,'#sr_error_<?echo $CgId?>','sr_no_cap_<?echo $CgId?>','sr_no_cap','<? echo $ExmId?>');" onkeypress="return isNumber(event)" ><br>
							<input type="hidden" name="hid_<?echo $CgId?>" value="<? echo $cap_sr_no; ?>">
							<span id="sr_error_<?echo $CgId?>" style="color: red;font-size: 12px;"></span>
						</td>
						<td width="20%" style="padding-left:10px;"><input type="hidden" name="<? echo $center_code;?>" value="<? echo $center_code;?>"><? echo $center_code;?></td>
						<td width="20%" style="padding-left:10px;"><? echo $center_name;?></td>
						<td width="20%" style="text-align:center;">  <a href="assign_cap_center.php?mode=edit&id=<?echo $id; ?>" class="btn btn-success btn-xs">Edit</a> &nbsp;&nbsp;<a href="assign_cap_center_save.php?mode=delete&id=<? echo $id; ?>" class="btn btn-danger btn-xs" onclick="return confirm('Do You want to delete ?')">Delete</a>
						</td>
					</tr>
						<!-- <input type="hidden" name="code[]" value="<? //echo $center_code;?>"> -->
						<input type="hidden" name="CgId[]" value="<? echo $CgId;?>">
						<? } ?>
						<tr>
						<td width="" style="text-align:center;" colspan="4">
							<? if($m_mode!='edit'){
							?>	<input type="submit" name="btn_up" value="Save Cap Center No" class="btn btn-primary btn-xs" onclick="return cap()">
							<a href="assign_cap_print.php?sel_session=<?echo $sel_session;?>&ExmId=<?echo $ExmId;?>" target="_blank" class="btn btn-success btn-xs">Print</a>
						<? } else{?>
							<input type="submit" name="btn_up" value="Update Cap Center No" class="btn btn-primary btn-xs" onclick="return update()">
						<? } ?>
						</td>
						</tr>
				</table>
			</div>
		</div>
	</div>
</div><br><br>
<? }elseif($m_mode=='edit'){ ?>
<div class="container-fluid">
<div class="col-md-8 col-md-offset-2">
	<h4 style="margin-top:2%">All Centers Details</h4>
		<div class="row">
			<div class="table-responsive">
				<table class="table mytable table-hover table-bordered table-inverse" style="margin-bottom:0px;width: 100%;">
					<tr style="background-color: #d8d6d4; color: Black;font-family:arial;">
						<th width="20%" style="padding-left:10px;"> CAP Center No</th>
						<th width="20%" style="padding-left:10px;">CAP Center Code</th>
						
						<th width="20%" style="text-align:center;">CAP Center</th>
						<th width="20%" style="text-align:center;">Action</th>
						
					</tr>
				
						<?
						if ($m_mode=='edit') 
						{
							$query="select * from ". TABLE_ASSIGN_COLLEGE ." where Centre_type='CAP' and id='$id'";
						}
						else{
							$query="select * from ". TABLE_ASSIGN_COLLEGE ." where Centre_type='CAP' and ExmId='$ExmId' order by cap_sr_no";
						}
					$disabled="";
					
					$res=fexecute($query);
					while ($data=farray_fetch($res)) 
					{
						$disabled="disabled";
						$id=$data['id'];
						$ExmId=$data['ExmId'];
						$cap_sr_no=$data['cap_sr_no'];
						if ($cap_sr_no=='0') 
						{
						 	$cap_sr_no="";
						}
						$CgId=$data['CgId'];
						$center_code=get_val("select CgCode from ". TABLE_COLLEGE ." where CgId='$CgId'","CgCode");
						$center_name=get_val("select CgName from ". TABLE_COLLEGE ." where CgId='$CgId'","CgName");
				 ?>

					<tr>
						<td width="20%" style="text-align:center;">
							<!-- <input type="text" name="sr_no_cap_<?//echo $CgId?>" maxlength="4" value="<? //echo $cap_sr_no; ?>" style="width: 30%" <? //if($m_mode=='edit' or $cap_sr_no==''){$disabled=''; }else echo $disabled; ?> >
							 -->
							<input type="text" id="sr_no_cap_<?echo $CgId?>" name="sr_no_cap_<?echo $CgId?>" maxlength="4" value="<? echo $cap_sr_no; ?>" style="width: 30%" <? if($m_mode=='edit' or $cap_sr_no==''){$disabled=''; }else echo $disabled; ?> onmouseleave="myFunction(this.value,'#sr_error_<?echo $CgId?>','sr_no_cap_<?echo $CgId?>','sr_no_cap','<? echo $ExmId?>');" onkeypress="return isNumber(event)" ><br>
							<input type="hidden" name="hid_<?echo $CgId?>" value="<? echo $cap_sr_no; ?>">
							<span id="sr_error_<?echo $CgId?>" style="color: red;font-size: 12px;"></span>
						</td>
						<td width="20%" style="padding-left:10px;"><input type="hidden" name="<? echo $center_code;?>" value="<? echo $center_code;?>"><? echo $center_code;?></td>
						<td width="20%" style="padding-left:10px;"><? echo $center_name;?></td>
						<td width="20%" style="text-align:center;">  <a href="assign_cap_center.php?mode=edit&id=<?echo $id; ?>" class="btn btn-success btn-xs">Edit</a> &nbsp;&nbsp;<a href="assign_cap_center_save.php?mode=delete&id=<? echo $id; ?>" class="btn btn-danger btn-xs" onclick="return confirm('Do You want to delete ?')">Delete</a>
						</td>
					</tr>
						<!-- <input type="hidden" name="code[]" value="<? //echo $center_code;?>"> -->
						<input type="hidden" name="CgId[]" value="<? echo $CgId;?>">
						<? } ?>
						<tr>
						<td width="" style="text-align:center;" colspan="4">
							<? if($m_mode!='edit'){
							?>	<input type="submit" name="btn_up" value="Save Cap Center No" class="btn btn-primary btn-xs" onclick="return cap()">
							<a href="assign_cap_print.php" target="_blank" class="btn btn-success btn-xs">Print</a>
						<? } else{?>
							<input type="submit" name="btn_up" value="Update Cap Center No" class="btn btn-primary btn-xs" onclick="return update()">
						<? } ?>
						</td>
						</tr>
				</table>
			</div>
		</div>
	</div>
</div>
<? } ?>
</form>
<footer id="main">
<?include("../shared/footer.php");?>	
</footer>
<script type="text/javascript">
	function isNumber(evt) {
        var iKeyCode = (evt.which) ? evt.which : evt.keyCode
        if (iKeyCode != 46 && iKeyCode > 31 && (iKeyCode < 48 || iKeyCode > 57) && iKeyCode != 9){
      alert("Please enter numbers only");
            return false;
      }

        return true;
    }
function myFunction(value,id,name,self_id,ExmId) 
{

  $('#loadimage').show();
  var data=$('#assign_cap_center').serialize();

  if($("form")[0].checkValidity())
 	{
	  $.ajax({
		type: "POST",
		url: 'assign_capcenter_ajax.php' ,
		data:data+"&value="+value+"&self_id="+self_id+"&id="+id+"&name="+name+"&ExmId="+ExmId,
		cache: false,
		success: function(res) 
		{
			$('#loadimage').hide();
			if(res !='')
			{	
			 	$(id).html(res);
			}
			else
			{
				alert("Please try again..!");
			}
	     	exit();
		} 
		});
	}
	 else 
    {
	  $('#loadimage').hide();
	  alert("Please Fill All The Fields");  
	  exit();
	}
}
	
</script>
</body>
</html>