<div class="panel panel-default" style="margin-bottom:10px;">
	<div class="panel-heading" style="padding-top:3px;padding-bottom:3px;"><strong>Previous Experience Details (Approved / Unapproved)</strong></div>
	<div class="panel-body" style="background-color:#EEEEEE;" id="pbody_exp_det">
		<div class="row">
		<!-- <div class="form-group col-md-2">
				<? 
					// $Msg="Experience From";
					// $LabelDateE1="Experience From Date";
					// $LabelDateE2="Experience Till Date";
					//CompareDates('."'exp_from'".','."'exp_till'".','."'$LabelDateE1'".','."'$LabelDateE2'".');
					input_type('Experience From','date','exp_from','exp_from',$exp_from,'form-control input-sm','','','','',$disabled,'','','onchange="CheckDate(this.value,this.id,'."'$Msg'".');"','onblur="CalExp();"',$style);
				?>
			</div>
			<div class="form-group col-md-2">
				<? 	
					// $Msg="Experience Till";
					// $LabelDateE1="Experience From Date";
					// $LabelDateE2="Experience Till Date";
					//CompareDates('."'exp_from'".','."'exp_till'".','."'$LabelDateE1'".','."'$LabelDateE2'".');
					input_type('','hidden','H_exp_till','H_exp_till',$H_exp_till,'form-control input-sm','','','','',$disabled,'','','onblur="CalExp();"','onchange="CheckDate(this.value,this.id,'."'$Msg'".');"',$style); 
					input_type('Experience Till','date','exp_till','exp_till',$exp_till,'form-control input-sm','','','','',$disabled,'','','onblur="CalExp();"','onchange="CheckDate(this.value,this.id,'."'$Msg'".');"',$style);
				?>
			</div> -->
			<div class="form-group col-md-3">
				<? //select_faculty("","1","","","form-control input-sm",$disabled,'ajax_combo3("teacher_profile_ost_save.php","#tprofile","#div_expdesig","",".body_overlay","faculty_exp");',"","sel_faculty_exp","sel_faculty_exp","1");
				select_faculty("","1","","","form-control input-sm",$disabled,'ajax_combo3("teacher_profile_ost_save.php","#tprofile","#div_expcourse","",".body_overlay","faculty_exp");',"","sel_faculty_exp","sel_faculty_exp","1");
				 ?>
			</div>
			<div class="form-group col-md-3" id="div_expcourse">
				<?select_course($condition,"1","0","","form-control input-sm",$disabled,'ajax_combo3("teacher_profile_ost_save.php","#tprofile","#div_expdesig","",".body_overlay","TExpDesign")',"Teaching","AcadCourse1","AcadCourse1","1","1");?>
			</div>
			<div class="form-group col-md-3" id="div_expdesig">
				<?
					$sql_CtAssignDesig="select DesId from CtAssignDesig where CfFacId='$sel_faculty_exp'";
					$res_CtAssignDesig=fexecute($sql_CtAssignDesig);
					unset($Arr_DesId);
					while($data_CtAssignDesig=farray_fetch($res_CtAssignDesig))
					{
						$Arr_DesId[]=$data_CtAssignDesig['DesId'];
					}
					$condition=" and DesId IN ( '" . implode($Arr_DesId, "', '") . "' )";
					//select_designation($condition,'','','','form-control input-sm',$disabled,'Designation','sel_prev_desig','sel_prev_desig','','1');
					select_designation($condition,'','','','form-control input-sm',$disabled,'Designation','sel_prev_desig','sel_prev_desig','ajax_combo3("teacher_profile_ost_save.php","#tprofile","#DesignationPatchTutor1","",".body_overlay","DesigTutorExp1")','1');
					$condition="";
				?>
			</div>
			<div class="form-group col-md-3" id="div_expdeptLvl">
				<?
					// $condition="";
					// select_level($condition,"","","","form-control input-sm",$disabled,"Experience Level","ExpLvl","ExpLvl",'','1');
					// $condition="";
					select_level($condition,"1","","","form-control input-sm",$disabled,"Experience Level","ExpLvl","ExpLvl",'ajax_combo3("teacher_profile_ost_save.php","#tprofile","#div_exp_dept1","",".body_overlay","expdeptlvl1")');
					$condition="";
				?>
			</div>
			<div class="form-group col-md-3" id="div_exp_dept1">
				<?$condition="where DeptFac='$sel_faculty_exp' and DeptUgPg='$ExpLvl'";
					// select_dept($condition,"1","","","form-control input-sm",$disabled,'ajax_combo3("teacher_profile_ost_save.php","#tprofile","#teach_sub_fac","",".body_overlay","exp_dept")',"sel_dept_exp","sel_dept_exp",'1','Teaching Department');
					// $condition="";
					select_dept($condition,"1","","","form-control input-sm",$disabled,'ajax_combo3("teacher_profile_ost_save.php","#tprofile","#div_acad_sub1","",".body_overlay","acad_dept1")','sel_acad_dept1','sel_acad_dept1','1','Teaching Department');
					$condition="";
				?>
			</div>
			
			<div class="form-group col-md-2" id="div_acad_sub1">
			<?
				$condition=" where CfFacId='$sel_faculty_exp' and CfCoId='$AcadCourse1'"; // and DeptLvl='$sel_acad_lvl' and DeptId='$sel_acad_dept'
				acad_sub("1","","","form-control input-sm",$disabled,$condition,'ajax_combo3("teacher_profile_ost_save.php","#tprofile","#div_tchclg","",".body_overlay","affstat")',"Teaching Subject","acad_tch_sub2","acad_tch_sub2","1");
				$condition="";
			?>
			</div>
			<!-- <div class="form-group col-md-3" id="div_affstat">
			<?
				//select_affilation("1","",$size,"form-control input-sm",$disabled,$condition,'ajax_combo3("teacher_profile_ost_save.php","#tprofile","#div_tchclg","",".body_overlay","affstat");');
			?>
			</div> -->

			<div class="form-group col-md-3" id="div_tchclg">
			<?
				if(COLLEGE_MASTER_MODE=='HELATH_SCIENCE')
				{
					$condition=" where CfFcId='$sel_faculty_exp'";
				}
				else
				{
					$condition=" where CfFcId like '%|$sel_faculty_exp|%'";
				}
				if ($sel_faculty_exp=="" and $_SESSION['fac_id']!="") {
					$FacId=$_SESSION['fac_id'];
					$FacId=explode(',',$FacId);
					$condition=" where CfFcId in ( '" . implode($FacId, "', '") . "' )";
				}
				$NonAff_CgId='';
				if($sel_affi_type!='1')
				{
					$NonAff_CgId='1';
				}

				select_college('','','','form-control input-sm',$disabled,$condition,'Teaching College','','','','','','ExpColg','',$NonAff_CgId);
				$condition="";
			?>
			</div>
			
			<div class="form-group col-md-2">
				<? input_type('Total Experience','number','exp_tot','exp_tot',$exp_tot,'form-control input-sm','','','','',$disabled,'','','','',$style,'','1'); ?>
			</div>
		</div>
		<div class="row">
			<div class="col-md-8">
				<div class="loader_exp_det" style="display:none;">
					<img src="../images/loading.gif" alt="Loading..." width="40px" height="30px">
				</div>
			<?	
				if($resins_TeacherExp and $is_ajax=="True")
				{
					echo "<h5 id='div_exp_det' style='color:green; margin-bottom:0px;'><b>Experience Details Added Successfully...!</b></h5>";
				}
				elseif($resdel_TeacherExp and $is_ajax=="True")
				{
					echo "<h5 id='div_exp_det' style='color:green; margin-bottom:0px;'><b>Experience Details Deleted Successfully...!</b></h5>";
				}
				elseif((!$resins_TeacherExp or !$resdel_TeacherExp) and $is_ajax=="True")
				{
					echo "<h5 id='div_exp_det' style='color:red; margin-bottom:0px;'><b>Something Went Wrong, Please Try Again...!</b></h5>";
				}
			?>
			</div>
			<div class="col-md-2">
				<!-- <button type="button" style="float:right;" class="btn btn-primary btn-sm" data-toggle="collapse" data-target="#exp_demo">View Records</button> -->
			</div>
			<div class="col-md-2">
				<button type="button" style="float:right;" class="btn btn-primary btn-sm" name="btn_exp_det" id="btn_exp_det" onclick="return FunctionExp();">Save Experience Details</button>
			</div>
		</div>
	</div>
</div> 
<!-- collapse -->
<div class="table-responsive" id="exp_demo">
	<table id="myTable" class="table table-hover">
		<thead>
			<tr>
				<th style="text-align:center">No.</th>
				<th>Faculty</th>
				<th>Course</th>
				<th>Experience Level</th>
				<th>Designation</th>
				<th>Teaching Deparment </th>
				<th>Teaching Subject </th>
				<th>Teaching College</th>
				<th>Exp. Total</th>
				<?if($ProfileVerified!="True")
				{?>
				<th style="text-align:center;">Action</th>
				<?}?>
			</tr>
		</thead>
		<tbody>
		<?
			$sql_TeacherExp="select * from ". TABLE_TEXP ." where TeacherId='$TeacherId'";
			$res_TeacherExp=fexecute($sql_TeacherExp);
			unset($Arr_EId);unset($Arr_ETeacherId);unset($Arr_EExpSub);unset($Arr_EExpColg);unset($Arr_EExpUniv);unset($Arr_EExpDesig);unset($Arr_EExpAppoint);unset($Arr_EExpFrom);unset($Arr_EExpApprovLetr);unset($Arr_EExpApprovDate);

			while($data_TeacherExp=farray_fetch($res_TeacherExp))
			{
                
				$Arr_EId[]=$data_TeacherExp['Id'];
				$Arr_ETeacherId[]=$data_TeacherExp['TeacherId'];

				$ELvlId=$data_TeacherExp['ExpLvl'];
				$Arr_ELvl[]=get_val("select LevelDesc from CtCourseLevel where LevelId='$ELvlId' limit 1","LevelDesc");
				$EFacId=$data_TeacherExp['CfFcId'];
				$Arr_EFac[]=get_val("select FcDesc from Faculty where CfFacId='$EFacId' limit 1","FcDesc");
				$Ecourse=$data_TeacherExp['ExpCourse'];
				$Arr_ECourse[] = get_val("SELECT CoName FROM `Courses` where CfCoId='$Ecourse' limit 1","CoName");
				$EDeptLvl=$data_TeacherExp['ExpDeptLvl'];
				$Arr_EDeptLvl[] = get_val("select DeptName from ". TABLE_DEPTMASTER ." where DeptId='$EDeptLvl'","DeptName");
				$ETeachSub=$data_TeacherExp['ExpTeachSub'];
				$Arr_ETeachSub[] = get_val("SELECT EsName FROM " . TABLE_ACADSUB ." where Id='$ETeachSub' limit 1","EsName");

				$EExpColg=$data_TeacherExp['ExpColg'];
				$Arr_EExpColg[]=get_college($EExpColg);
				$Arr_EExpUniv[]=$data_TeacherExp['ExpUniv'];
				
				$EExpSub=$data_TeacherExp['ExpSub'];
				$EExpSub1=get_acadsub($EExpSub);
				if($EExpSub1=="")
				{
					$EExpSub1="Not Applicable";
				}
				$Arr_EExpSub[]=$EExpSub1;

				$EExpDesigId=$data_TeacherExp['ExpDesig'];
				$Arr_EExpDesig[]=get_desig($EExpDesigId);

				$EExpAppoint=$data_TeacherExp['ExpAppoint'];
				$Arr_EExpAppoint[]=get_appoint($EExpAppoint);

				$EExpFrom=$data_TeacherExp['ExpFrom'];
				$EExpFrom=strtotime($EExpFrom);
				if($EExpFrom!=""){$EExpFrom=date("Y-m-d", $EExpFrom);}
				else{$EExpFrom="Not Applicable";}
                $Arr_EExpFrom[]=$EExpFrom;
				
				// $EExpTill=$data_TeacherExp['ExpTill'];
				// //$EExpTill=date("d-m-Y");
				// $EExpTill=date("d-m-Y");
				// unset($Arr_ExpTot); unset($ArrYrs); unset($ArrMnt); unset($ArrDay);
				// $EExpTot=$data_TeacherExp['ExpTot'];
				// $Arr_EExpTot[]=$EExpTot;

				$EExpIsAppr=$data_TeacherExp['ExpIsAppr'];
				if($EExpIsAppr=="0" or $EExpIsAppr=="2"){$EExpIsAppr="No";}
				elseif($EExpIsAppr=="1" or $EExpIsAppr=="3" or $EExpIsAppr=="4"){$EExpIsAppr="Yes";}
				$Arr_EExpIsAppr[]=$EExpIsAppr;

				$Arr_EExpApprovLetr[]=$data_TeacherExp['ExpApprovLetr'];
				$EExpApprovDate=$data_TeacherExp['ExpApprovDate'];
				$EExpApprovDate=strtotime($EExpApprovDate);
				if($EExpApprovDate!=""){$EExpApprovDate=date("d-m-Y", $EExpApprovDate);}
				else{$EExpApprovDate="Not Applicable";}
				$Arr_EExpApprovDate[]=$EExpApprovDate;
			}
			
			$m_cnt=0;
			foreach($Arr_EId as $ekey => $evalue){
		?>
			<tr>
				<td style="text-align:center"><?echo ++$m_cnt;?></td>
				<td><? echo $Arr_EFac[$ekey];?></td>
				<td><? echo $Arr_ECourse[$ekey];?></td>
				<td><? echo $Arr_ELvl[$ekey];?></td>
				<td><? echo $Arr_EExpDesig[$ekey];?></td>
				<td><? echo $Arr_EDeptLvl[$ekey];?></td>
				<td><? echo $Arr_ETeachSub[$ekey];?></td>
				<td><? echo $Arr_EExpColg[$ekey];?></td>
				<td>
					<input type="hidden" id="exp_from" name="exp_from" value="<?echo $Arr_EExpFrom[$ekey]; ?>"> 
					<span id="TotOst_<? echo $evalue;?>" > </span>
					<script>
						calexpost("<? echo $evalue;?>","<? echo $Arr_EExpFrom[$ekey];?>");
					</script>
                </td>
				<?if($ProfileVerified!="True")
				{?>
				<td style="text-align:center;">
					<!--<a href=""><i class="fa fa-pencil-square" aria-hidden="true" style="color:black;font-size:15px;"></i></a>-->
					<? //echo " <b>|</b> ";?>
					<a href="#" onclick="del_exp_det(<?echo $evalue;?>);"><i class="fa fa-trash-o" aria-hidden="true" style="color:black;font-size:15px;"></i></a>
				</td>
				<?}?>
			</tr>
		<?
			}
		?>
		</tbody>
	</table>
</div>