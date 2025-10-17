<div class="panel panel-default" style="margin-bottom:10px;">
	<div class="panel-heading" style="padding-top:3px;padding-bottom:3px;"><strong>Teaching Subjects</strong></div>
	<div class="panel-body" style="background-color:#EEEEEE;" id="pbody_taughtsub_det">
		<div class="row">
			<div class="form-group col-md-2">
				<label>Faculty<span style="color:red">*</span></label>
				<?
				$SqlFacultyTaughtSub="select CfFacId, FcDesc from Faculty where EntryStat='1'";
				sel_property("sel_facultyTaughtSub",$SqlFacultyTaughtSub,"CfFacId","FcDesc",$sel_facultyTaughtSub,'1','0','',"form-control input-sm",$disabled,'ajax_combo3("ajax_admin.php","#tprofile","#CtLevelDiv","",".body_overlay","CourseLevel")');
				?>
			</div>
			
			<div class="form-group col-md-2" id="CtLevelDiv">
				<label>Course Level<span style="color:red">*</span></label>
				<?
				$SqlCourlvlTaughtSub="select LevelId, LevelDesc from CtCourseLevel where EntryStat='E'";
				sel_property("sel_courlvlTaughtSub",$SqlCourlvlTaughtSub,"LevelId","LevelDesc",$sel_courlvlTaughtSub,'1','0','',"form-control input-sm",$disabled,'ajax_combo3("ajax_admin.php","#tprofile","#dept_disptsdiv","",".body_overlay","DeptDispTaughtSub")');
				?>
			</div>
			<div class="form-group col-md-2" id="cource_disptsdiv">
				<label>Course<span style="color:red">*</span></label>
				<select name="sel_courseTaughtSub" class="form-control input-sm">
					<option value="">Select</option>
				</select>	
			</div>
			<div class="form-group col-md-2" id="dept_disptsdiv">
				<label>Department<span style="color:red">*</span></label>
				<select name="sel_deptTaughtSub" class="form-control input-sm">
					<option value="">Select</option>
				</select>	
			</div>
			<div class="col-md-2 HideForMuhs" id="TdBranch">
                <? select_branch("1","","","form-control input-sm",""," limit 0",'ajax_combo3("ajax_admin.php","#tprofile","#exam_disptsdiv","",".body_overlay","SubDispTaughtExam")',$label,'',$IsLabel,$name); ?>
            </div>
			<div class="form-group col-md-2" id="exam_disptsdiv">
				<label>Exam<span style="color:red">*</span></label>
				<select name="sel_ExamTaughtSub" class="form-control input-sm">
					<option value="">Select</option>
				</select>	
				<?
				//$SqlExamTaughtSub="select EmId, EmName from Exams where CfCoId='$sel_courseTaughtSub' and EntryStat='1' ";
				//sel_property("sel_ExamTaughtSub",$SqlExamTaughtSub,"EmId","EmName",$sel_ExamTaughtSub,'1','0','',"form-control input-sm",$disabled,'ajax_combo3("ajax_admin.php","#tprofile","#sub_disptsdiv","",".body_overlay","SubDispTaughtSub")');
				?>					
			</div>
			
			<div class="form-group col-md-2" id="sub_disptsdiv">
				<label>Subject<span style="color:red">*</span></label>
				<select name="sel_subTaughtSub" class="form-control input-sm">
					<option value="">Select</option>
				</select>	
			</div>
			<div class="form-group col-md-2">
				<? 	$Msg="Date From";
					input_type('Date From','date','taughtsub_from','taughtsub_from',$taughtsub_from,'form-control input-sm','','','','',$disabled,'','','onchange="CheckDate2(this.value,this.id,'."'$Msg'".');"',$style);
				?>
			</div>
			<div class="form-group col-md-2">
			<? 	$Msg="Date Till";
				input_type('Date Till','date','taughtsub_till','taughtsub_till',$taughtsub_till,'form-control input-sm','','','','',$disabled,'','','','onchange="CheckDate2(this.value,this.id,'."'$Msg'".');"',$style);
			?>
			</div>

			<div class="form-group col-md-2" ><br>
			<? 	
				$Msg="Till Date";
				input_type('Date Till','checkbox','CheckTill','CheckTill',$CheckTill,'','','','','',$disabled,'','','','onchange="CheckDate2(this.value,this.id,'."'$Msg'".');"',$style);
			?>
			</div>

			<div class="form-group col-md-2">
			<? 	$Msg="";
			    input_type('Total Years','text','taughtsub_tot','taughtsub_tot',$exp_tot,'form-control input-sm','','','','',$disabled,'','','','',$style,'readonly'); ?>
			</div>

			
			<div class="form-group col-md-8">
				<h5 id="div_pub_det"></h5>
			</div>
			<div class="col-md-4">
				<button type="button" style="float:right;" class="btn btn-primary btn-sm" name="btn_taughtsub_det" id="btn_taughtsub_det" onclick="return FunctionTaughtSub();">Save Taught Subject Details</button>
			</div>
		</div>
	</div>
</div> 
<!-- collapse -->
<div class="table-responsive" id="taught_demo">
	<table id="myTable" class="table table-hover">
		<thead>
			<tr>
				<th>Faculty</th>
				<th>Course</th>
				<th>Course Level</th>
				<th>Department</th>
				<th>Exam</th>
				<th>Subject</th>
				<th>Date From</th>
				<th>Date Till</th>
				<th>Action</th>
			</tr>
		</thead>
		<tbody>
			<?
			$sql_TeacherExp="select Id,CfFacId,CfCoId,CfCoLvlId,CfDeptId,CfSubId,CfExamId,DtFrom,DtTo from ". TABLE_TSUB ." where TeacherId='$TId' and EntryStat='1'";
			$res_TeacherExp=fexecute($sql_TeacherExp);
			while($data_TeacherExp=farray_fetch($res_TeacherExp))
			{
				extract($data_TeacherExp);
				$fac_id = get_val("select FcDesc from Faculty where CfFacId='$CfFacId' limit 1","FcDesc");
				$course_id = get_val("select CoName from Courses where CfCoId='$CfCoId' limit 1","CoName");
				$courselvl_id = get_val("select LevelDesc from CtCourseLevel where LevelId='$CfCoLvlId' limit 1","LevelDesc");
				$dpt_id = get_val("select DeptName from CtDeptMaster where DeptId='$CfDeptId' limit 1","DeptName");
				$sub_id = get_val("select EsName from CtAcadSub where Id='$CfSubId' limit 1","EsName");
				$ExamName = get_val("select EmName from Exams where EmId='$CfExamId' and EntryStat='1' limit 1","EmName");
			?>
			<tr>
				<td><?= $fac_id; ?></td>
				<td><?= $course_id; ?></td>
				<td><?= $courselvl_id; ?></td>
				<td><?= $dpt_id; ?></td>
				<td><?= $ExamName; ?></td>
				<td><?= $sub_id; ?></td>
				<td><?= date('d-m-Y', strtotime($DtFrom)); ?></td>
				<td>
					<?
						if ($DtTo=='0000-00-00') {
							echo date('d-m-Y');
						}
						else{
							echo date('d-m-Y', strtotime($DtTo));
						}
					?>
				</td>
				<td>
					<button type="button" class="btn" onclick="ajax_combo3('ajax_admin.php','#tprofile','#panel_teaching_sub','#div_pub_det','.body_overlay','btn_taughtsub_edit',<?php echo $Id; ?>);"><i class="fa fa-edit" aria-hidden="true" style="color:red;font-size:15px;"></i></button>
					|
					<a href="#" onclick="return del_taughtsub_det(<?echo $Id;?>);"><i class="fa fa-trash-o" aria-hidden="true" style="color:black;font-size:15px;"></i></a>
				</td>
			</tr>
			<?
			}
			?>
		</tbody>
	</table>
</div>