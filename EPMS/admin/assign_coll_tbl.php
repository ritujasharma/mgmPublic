
<style>
.mytable>tbody>tr>td, .mytable>tbody>tr>th, .mytable>thead>tr>td, .mytable>thead>tr>th {
    padding: 2px;
	font-size:12px!important;
}
/*.wrap table {
	width: 840px;
}*/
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
.body_overlay {background-color: rgba(0, 0, 0, 0.6);z-index: 999;position: fixed;left: 0;top: 0;width: 100%;height: 100%;width: 100%;height: 100%;display: none;}
	.body_overlay div {position:absolute;left:50%;top:50%;margin-top:-32px;margin-left:-32px;}
	
label { font-size:12px; }
</style>

<? if ($sel_session!="" and $ExmId!="" and $sel_faculty!="" and $_GET['spcl_value']!='UpdCap') //and $sel_division!="" and $sel_district!=""
{?>
<div class="container-fluid">
<div class="col-md-12">
		<div class="row">
				<?php
					if(COLLEGE_MASTER_MODE=='HELATH_SCIENCE')
					{
						$condition=" CfFcId='$sel_faculty' and CfCgAffTo='1'";
					}
					elseif(COLLEGE_MASTER_MODE=='TECHNICAL')
					{
						$condition=" CfFcId like '%|$sel_faculty|%' ";
					}
					if ($SHOW_DIV_DISTRICT=='True') 
					{
						$DivDisCond=" and Div_id='$sel_division' and Dis_id='$sel_district'";
					}
					elseif ($SHOW_DIV_DISTRICT=='False') 
					{
						$DivDisCond="";
					}
					if(STUDENT_CENTER_ASSIGN_TH=='MFACULTY')
					{
						$m_query="select CgId from ". TABLE_ASSIGN_COLLEGE ." where ExmId='$ExmId' and Centre_type='TH' and EntryStat='1' $DivDisCond";
					}
					elseif(STUDENT_CENTER_ASSIGN_TH=='SFACULTY')
					{
						$m_query="select CgId from ". TABLE_ASSIGN_COLLEGE ." where ExmId='$ExmId' and FcId='$sel_faculty' and Centre_type='TH' and EntryStat='1' $DivDisCond";
					}
					
					$res = fexecute($m_query);
					while($info=farray_fetch($res))
					{
						$old_co_id[]=$info['CgId'];
						
					} 

					?>
			<div class="wrap">
				<table class="table mytable table-hover table-bordered table-inverse" style="margin-bottom:0px;">
					<tr style="background-color: #d8d6d4; color: Black;font-family:arial;">
						<th width="07%" style="padding-left:10px;">No.</th>
						<th width="20%" style="padding-left:10px;"> College Code</th>
						<th width="58%" style="padding-left:10px;">Name of College</th>
						<th width="15%" style="text-align:center;">Assign<br>
							<input type="button" id="toggle" value="Select All" style="color:Black;" onClick="do_this()" />
						</th>
					</tr>
				</table>
				<div class="inner_table">
					<table class="table mytable table-hover table-bordered table-inverse">
					<?php
					if (SHOW_DIV_DISTRICT=='True') 
					{
						$query = "select `CgId`,CgName,CgCode from " . TABLE_COLLEGE ." where `CfDsId`='$sel_district' and $condition and CgId not in ( '" . implode($old_co_id, "', '") . "' ) ";
					}
					else
					{
						$query = "select `CgId`,CgName,CgCode from " . TABLE_COLLEGE ." where $condition and CgId not in ( '" . implode($old_co_id, "', '") . "' ) ";//`CfDsId`='$sel_district' and
					}
					$result = fexecute($query);
					$m_count=0;
					while($rows=farray_fetch($result))
					{
						$m_id = $rows['CgId'];
						$m_name = $rows['CgName'];
						$CgCode=$rows['CgCode'];
						$m_count++; 
						$count=get_val("select count(*) as cnt from CtAssiColgThEx where CgId='$m_id' and ExmId='$ExmId' and Div_id='$sel_division' and Dis_id='$sel_district' and SnNo='$sel_session' and FcId='$sel_faculty' and centre_type='TH' and EntryStat='1'","cnt"); 
						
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
							<td width="20%" style="padding-left: 10px"><? echo $CgCode;?></td>
							<td width="58%" style="padding-left:10px;"><?php echo $m_name; ?></td>
							<td width="15%" style="text-align:center;">
							<input type="checkbox" name="assign[]" value="<?php echo $m_id;?>"<?php if (in_array ($m_id,$old_co_id)){ echo "checked"; }?> <? echo $disabled;?>/>
							<input type="hidden" name="all_cg_arr[]" value="<?php echo $m_id; ?>">
							</td>
						</tr>
					<?php } ?>
					</table>
				</div>
			</div>
		</div>
	</div>
</div>
<? } ?>
<div class="container-fluid">
	<div class="col-md-12">
	<h4>All Theory Center Details</h4>
		<div class="row">
			<div class="">
				<table class="table mytable table-hover table-bordered table-inverse" style="margin-bottom:0px;width: 100%;">
					<tr style="background-color: #d8d6d4; color: Black;font-family:arial;">
						<th width="" style="text-align:center;">Center No</th>
						<th width="" style="text-align:center;">Seating Capacity</th>
						<th width="" style="text-align:center;">Center Session</th>
						<th width="" style="padding-left:10px;">Theory Center College Code</th>
						<th width="" style="padding-left:10px;">Name Of Theory Center</th>
						<th width="" style="padding-left:10px;">Name Of Faculty</th>
						<th width="" style="text-align:center;">Action</th>
					</tr>
					<?
					if ($_GET['spcl_value']=='UpdCap') 
					{
						$query="select * from ". TABLE_ASSIGN_COLLEGE ." where Centre_type='TH' and id='$id' and EntryStat='1'";
					}
					else
					{
						$query="select * from ". TABLE_ASSIGN_COLLEGE ." where Centre_type='TH' and ExmId='$ExmId' and EntryStat='1' and SnNo='$sel_session' order by th_sr_no";
					}
					$disabled="";
					
					$res=fexecute($query);unset($exp);
					$numcount=fnum_rows($res);
					while ($data=farray_fetch($res)) 
					{
						$disabled="disabled";
						$id=$data['id'];
						$cap_sr_no=$data['th_sr_no'];
						$IntekCp=$data['IntekCp'];
						$FcId=$data['FcId'];
						if ($cap_sr_no=='0') 
						{
						 	$cap_sr_no="";
						} 
						if ($IntekCp=='0') {
							$IntekCp="";
						}
						$CgId=$data['CgId'];
						$CenterSession=$data['CenterSession'];
						$exp=explode("|", $CenterSession);
						$center_code=get_val("select CgCode from ". TABLE_COLLEGE ." where CgId='$CgId'","CgCode");
						$center_name=get_val("select CgName from ". TABLE_COLLEGE ." where CgId='$CgId'","CgName");
						$FacultyName=get_val("select FcDesc from Faculty where CfFacId='$FcId'","FcDesc");
				 ?>

					<tr>
						<td width="" style="text-align:center;">
							<input type="text" id="sr_no_cap_<?echo $CgId?>" name="sr_no_cap_<?echo $CgId?>" maxlength="4" value="<? echo $cap_sr_no; ?>" style="width: 30%" <? if($_GET['spcl_value']=='UpdCap' or $cap_sr_no==''){$disabled=''; }else echo $disabled; ?> onmouseleave="myFunction(this.value,'#sr_error_<?echo $CgId?>','sr_no_cap_<?echo $CgId?>','sr_no_th','<? echo $ExmId ?>');" onkeypress="return isNumber(event)" ><br>
							
							<input type="hidden" name="hid_<?echo $CgId?>" value="<? echo $cap_sr_no; ?>">
							<span id="sr_error_<?echo $CgId?>" style="color: red;font-size: 12px;"></span>
						</td>
						<td width="" style="text-align:center;">
							<input type="text" id="sit_cap_<?echo $CgId?>" name="sit_cap_<?echo $CgId?>" maxlength="4" value="<? echo $IntekCp; ?>" style="width: 30%" <? if($_GET['spcl_value']=='UpdCap' or $IntekCp==''){$disabled=''; }else echo $disabled; ?> onkeypress="return isNumber(event)" ><br>
							
							<input type="hidden" name="hidint_<?echo $CgId?>" value="<? echo $IntekCp; ?>">
							<span id="int_error_<?echo $CgId?>" style="color: red;font-size: 12px;"></span>
						</td>
						<td width="">
							<select name="csession_<?echo $CgId?>[]" multiple>
								
								<option value="M" <? if(in_array("M",$exp)) {?> selected <? } ?>>Morning </option>
								<option value="E" <? if(in_array("E",$exp)) {?> selected <? } ?>>Evening</option>
							</select>
						</td>
						<td width="" style="padding-left:10px;"><input type="hidden" name="<? echo $center_code;?>" value="<? echo $center_code;?>"><? echo $center_code;?></td>
						<td width="" style="padding-left:10px;"><? echo $center_name;?><input type="hidden" name="EditId" value="<? echo $id; ?>"></td>
						<td width="" style="padding-left:10px;"><? echo $FacultyName;?></td>
						<td width="" style="text-align:center;">  
							<a href="#" class="btn btn-success btn-xs" onclick='ajax_combo3("assign_coll_save.php","#assign_center","#td_courselist","",".body_overlay","UpdCap","<? echo $id; ?>")'>Edit</a> &nbsp;&nbsp;
						<a href="#" class="btn btn-danger btn-xs" onclick="return del_sess(<?echo $id; ?>);">Delete</a>
						</td>
					</tr>
						<input type="hidden" name="CgId[]" value="<? echo $CgId;?>">
					<? } if($numcount==0){ ?>
						<script type="text/javascript">$('#btn_up').attr("disabled",true);</script>
					<tr>
						<td colspan="6">
							<p class="text-center" style="color: red">No Record Found..!</p>
						</td>
					</tr><?}else{?>
							<script type="text/javascript">$('#btn_up').attr("disabled",false);</script>
					<?}?>
					<tr>
						<td width="" style="text-align:center;" colspan="7">
						<input type="button" name="btn_up" id="btn_up" value="Save Center No" class="btn btn-primary btn-xs" onclick='return ajax_combo3("assign_coll_save.php","#assign_center","#td_courselist","",".body_overlay","BtnCap")'>
						<a href="assign_college_print.php?ExmId=<? echo $ExmId;?>&sel_session=<? echo $sel_session;?>" target="_blank" class="btn btn-success btn-xs">Print</a>
					
						</td>
					</tr>
				</table>
			</div>
		</div>
	</div>
</div><br><br>
