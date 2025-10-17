<style type="text/css">
table tr tr {
background-color:#d8d6d4;
}
table tr th {
font-size:12px;
padding:3px !important;
padding-left:05px !important;
}
table tbody td {
font-size:12px;
padding:2px !important;
padding-left:05px !important;
}
</style>
<?
$total_count=get_val("SELECT SUM(No_of_students) AS Totalstucount FROM ". TABLE_ASSIGN_STU ." where ExmId='$ExmId' and SnNo='$sel_session' and EntryStat='1' ","Totalstucount");
$AssCentTotalCount=get_val("SELECT SUM(No_of_students) AS Totalstucount FROM ". TABLE_ASSIGN_STU ." where ExmId='$ExmId' and SnNo='$sel_session' and CenterId='$sel_center' and EntryStat='1' ","Totalstucount");
    $TotCnt=$AssCentTotalCount + $no_of_stu;
$AssignCent=get_val("select CgName from ". TABLE_COLLEGE ." where CgId='$sel_center'","CgName");
?>
<input type="hidden" name="TotCnt" id="TotCnt" value="<? echo $TotCnt; ?>">
<div class="container-fluid">
	<div class="col-md-12">
	<h4>Theory College Student Appearing List(Total Students : <? echo $total_count;?>)&nbsp; Center Name : <? echo $AssignCent;?> Student Count : <? echo $AssCentTotalCount; ?> </h4>
		<div class="row">
			<div class="table-responsive">
				<table class="table mytable table-hover table-bordered table-inverse" style="margin-bottom:0px;">
					<tr style="background-color: #d8d6d4; color: Black;font-family:arial;">
						<th width="10%" style="padding-left:10px;">Name Of Exam</th>
						<th width="10%" style="padding-left:10px;">College Code</th>
						<th width="10%" style="text-align:left;padding-left:10px;">College Name
						</th>
						<th width="10%" style="text-align:left;padding-left:10px;">Course</th>
						<th width="10%" style="text-align:left;padding-left:10px;">Session</th>
						<th width="10%" style="text-align:left;padding-left:10px;">Exam</th>
						<th width="10%" style="text-align:left;padding-left:10px;">Theory Center</th>
						<th width="10%" style="text-align:center;">Theory Center No</th>
						<th width="10%" style="text-align:center;">No Of Students</th>
						<th width="10%" style="text-align:center;">Action</th>
					</tr>
				
					<?
					if ($sel_center!='') 
					{
						$Centcond=" and CenterId='$sel_center'";
					}
					
					if($_GET['spcl_value']=='Update')
					{
						$query="select * from ". TABLE_ASSIGN_STU ." where id='$id' and EntryStat='1'";
					}else{
						$query="select * from ". TABLE_ASSIGN_STU ." where ExmId='$ExmId' and SnNo='$sel_session' and EntryStat='1' $Centcond"; //and EmId='$EmId' GROUP BY CoId, EmId, CenterId
					}
					$res=fexecute($query);
					while ($data=farray_fetch($res)) 
					{
						$id=$data['id'];
						$ExmId1=$data['ExmId'];
						$BrId=$data['BrId'];
						$session=$data['SnNo'];
						$sn_name=get_val("select ExmFullName from " . TABLE_DEFINE_EXM . " where ExmId='$ExmId1' ","ExmFullName"); 
						/*$divsion=$data['Div_id'];
						$district=$data['Dis_id']*/;
						$faculty=$data['FacId'];
						$course=$data['CoId'];
						$course_name=get_val("select CoName from ". TABLE_COURSES ." where CfCoId='$course'","CoName");
						$Exam=$data['EmId'];
						$Exam_name=get_val("select EmName from ". TABLE_EXAMS ." where EmId='$Exam'","EmName");
						$college=$data['CgId'];
						$college_code=get_val("select CgCode from ". TABLE_COLLEGE ." where CgId='$college'","CgCode");
						$college_name=get_val("select CgName from ". TABLE_COLLEGE ." where CgId='$college'","CgName");
						$center=$data['CenterId'];
						//$center_code=get_val("select CgCode from ". TABLE_COLLEGE ." where CgId='$center'","CgCode");
						$center_code=get_val("select th_sr_no from CtAssiColgThEx where CgId='$center' and Centre_type='TH' and ExmId='$ExmId1' and SnNo='$session' and EntryStat='1' limit 1","th_sr_no");
						$center_name=get_val("select CgName from ". TABLE_COLLEGE ." where CgId='$center'","CgName");
						//$count=get_val("select count(*) as num from ". TABLE_ASSIGN_STU ." where CenterId='$sel_center'","num");
						$stu_count=$data['No_of_students'];
						$session_id=get_val("select Time_sr_no from CtTimeTable where SnNo='$session' and ExmId='$ExmId1' and FcId='$faculty' and CoId='$course' and BrId='$BrId' and EmId='$Exam' ","Time_sr_no");
						$session_exm=get_val("select Exm_session from CtTimeMaster where SnNo='$session' and ExmId='$ExmId1' and SrNo='$session_id' ","Exm_session");
						$session_name=get_val("select CdDesc from codes where CdCode='$session_exm' and CdType='Exm_Sessn' ","CdDesc");
				 ?>
						<tr>
							<td width="10%" style="padding-left:10px;"><? echo $sn_name;?></td>
							<td width="10%" style="padding-left:10px;"><? echo $college_code;?></td>
							<td width="10%" style="padding-left:10px;"><? echo $college_name; ?></td>
							<td width="10%" style="padding-left:10px;"><? echo $course_name; ?></td>
							<td width="10%" style="padding-left:10px;"><? echo $session_name; ?></td>
							<td width="10%" style="padding-left:10px;"><? echo $Exam_name; ?></td>
							<td width="10%" style="padding-left:10px;"><? echo $center_name;?></td>
							<td width="10%" style="padding-left:10px;text-align: center;"><? echo $center_code; ?></td>
							<td width="10%" style="padding-left:10px;text-align: center;"><? echo $stu_count; ?></td>
							<td width="10%" style="padding-left:10px;text-align: center;"> <!-- <a href="#" class="btn btn-success btn-xs" onclick='return ajax_combo3("assign_student_th_save.php","#assign_student_th","#td_showstud","",".body_overlay","Update","<? echo $id; ?>")'>Edit</a>&nbsp;&nbsp; -->
								<a href="#" class="btn btn-danger btn-xs" onclick="return del_sess(<?echo $id; ?>);">Delete</a></td>
						</tr>
						
						<? } ?>
						<tr>
							<td colspan="10" align="center"><a href="assign_student_print.php?ExmId=<? echo $ExmId; ?>&sel_session=<? echo $m_sel_session; ?>&EmId=<? echo $EmId; ?>" target="_blank" class="btn btn-success btn-sm" id="btn_print">Print</a></td>
						</tr>
				</table>
			</div>
		</div>
	</div>
	
</div>
	