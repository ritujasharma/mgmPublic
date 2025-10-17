<div class="container-fluid">
	<div class="row">
		<div class="col-md-12">
			<div class="wrap">
				<table class="table mytable table-hover table-bordered table-inverse" style="margin-bottom:0px;">
					<tr style="background-color: #d8d6d4; color: Black;font-family:arial;">
						<th width="" style="padding-left:10px;">Sr.No.</th>
						
						<th width="" style="padding-left:10px;">Name of Teacher</th>
						<th width="" style="padding-left:10px;">Acadamic Subject</th>
						
					</tr>
				
					<?
					//echo $m_query="select a.TId,a.FullName,a.MiddleName,a.LastName,a.TeacherId from " . TABLE_TPROFILE . " as a inner join TeacherAcad as b on a.TeacherId=b.TeacherId where a.TeacherId in (select TeacherId from TeacherAcad where CurrAcadTeachSub in (select distinct(AcdSubId) from AcadExmSubAsgn where ExmSubId='$sel_subject' and AcadSubStat='1' and EntryStat='E'))";
					$m_query="select a.TId,a.FullName,a.MiddleName,a.LastName,a.TeacherId,b.CurrAcadTeachSub from TeacherProfile as a inner join TeacherAcad as b on a.TeacherId=b.TeacherId where a.TeacherId in (select b.TeacherId from TeacherAcad where b.CurrAcadTeachSub in (select distinct(AcdSubId) from AcadExmSubAsgn where ExmSubId='$sel_subject' and AcadSubStat='1' and EntryStat='E')) and CgId='$sel_college' and IsRelieved='0' ";
					$res = fexecute($m_query);
					$m_count=0;
					while($rows=farray_fetch($res))
					{
						extract($rows);
						$m_count++;
						
						$SubName=get_val("select EsName from CtAcadSub where Id='$CurrAcadTeachSub' limit 1","EsName");
						?>
						<tr>
							<td width="" style="padding-left:10px;"><?php echo $m_count; ?></td>
							<td width="" style="padding-left:10px;"><?php echo $FullName." ".$MiddleName." ".$LastName; ?></td>
							<td width="" style="padding-left:10px;"><?php echo $SubName; ?></td>
							
						</tr>
					<? }?>
					</table>
					<?if($m_count==0){?>
						
					<div style="text-align:center; color:red; margin-top:20px;">
						<b>No Records Found..!</b>
					</div>
					<? }?>
				
			</div>
		</div>
	</div>	
</div>