<script>
$(document).ready(function (e) {
	$("#exp_approv_ltr").attr("disabled", true);
	$("#exp_approv_dt").attr("disabled", true);
	var isappr=$("#ExpIsAppr").val();
	if(isappr=='1')
	{
		$("#exp_approv_ltr").attr("disabled", false);
		$("#exp_approv_dt").attr("disabled", false);
	}
	else
	{
		$("#exp_approv_ltr").val("");
		$("#exp_approv_dt").val("");
		$("#exp_approv_ltr").attr("disabled", true);
		$("#exp_approv_dt").attr("disabled", true);
	}
	
	/* var o = new Option("Other", "OTH");
	/// jquerify the DOM object 'o' so we can use the html method
	$(o).html("Other");
	$("#tch_clg").append(o); */
	
	//$("<option value='OTH'>Other</option>").insertAfter("#tch_clg option:last");
});
</script>

<div class="panel panel-default" style="margin-bottom:10px;">
	<div class="panel-heading" style="padding-top:3px;padding-bottom:3px;"><strong>Previous Experience Details (Approved / Unapproved)</strong></div>
	<div class="panel-body" style="background-color:#EEEEEE;" id="pbody_exp_det">
		<div class="row">
			<div class="form-group col-md-2">
				<? 
				if ($check_login=='R5') 
				{
					$condition=" and LevelId in ('2','3','5','6')";
				}
				
				select_level($condition,'','','','form-control input-sm',$disabled,'Experience Level','ExpLvl','ExpLvl',$onclick,$compl,$AllId,$multicheckbox,$IsLabel,$IsEduDets,$AllLabel,'0'); 
				$condition="";

				?>
			</div>
			<div class="form-group col-md-3">
				<? select_faculty("","1","","","form-control input-sm",$disabled,'ajax_combo3("ajax_admin.php","#tprofile","#div_expdesig","","","faculty_exp");ajax_combo3("ajax_admin.php","#tprofile","#div_expcourse","",".body_overlay","faculty_exp2");ajax_combo3("ajax_admin.php","#tprofile","#div_exp_teach_colg","",".body_overlay","faculty_exp3");',"","sel_faculty_exp","sel_faculty_exp"); ?>
			</div>
			<div class="form-group col-md-2" id="div_expdeptLvl">
				<?
					$condition="";
					select_level($condition,"1","","","form-control input-sm",$disabled,"Course Level","sel_level_exp","sel_level_exp",'ajax_combo3("ajax_admin.php","#tprofile","#div_exp_dept","",".body_overlay","exp_deptlvl")');
					$condition="";
				?>
			</div>
			<div class="form-group col-md-3" id="div_expcourse">
				<? select_course_exp(" and IsAcadDept='1'","1","0","","form-control input-sm",$disabled,'ajax_combo3("ajax_admin.php","#tprofile","#div_expdeptLvl","",".body_overlay","course_exp")'); ?>
			</div>
			<div class="form-group col-md-2" id="div_exp_dept">
				<? 
					$condition="where DeptFac='$sel_faculty_exp' and DeptUgPg='$sel_level_exp'";
					select_dept($condition,"1","","","form-control input-sm",$disabled,'ajax_combo3("ajax_admin.php","#tprofile","#teach_sub_fac","",".body_overlay","exp_dept")',"sel_dept_exp","sel_dept_exp");
					$condition="";
				?>
			</div>
			<div class="form-group col-md-3" id="teach_sub_fac">
				<?
					//$CfFacId=get_val("select CfFacId from ". TABLE_TPROFILE ." where TId='$TId' and TeacherId='$TeacherId' limit 1","CfFacId");
					$condition=" where CfFacId='$sel_faculty_exp' and CfCoId='$sel_course_exp' and DeptLvl='$sel_level_exp' and DeptId='$sel_dept_exp'"; // and DeptLvl='$sel_level_exp' and DeptId='$sel_dept_exp'
					acad_sub("","","","form-control input-sm",$disabled,$condition,"","Subject","acad_tch_sub","acad_tch_sub");
					$condition="";
				?>
			</div>
			<div class="form-group col-md-2" id="div_expdesig">
				<?
					//$CfFacId=get_val("select CfFacId from ". TABLE_TPROFILE ." where TId='$TId' and TeacherId='$TeacherId' limit 1","CfFacId");
					$sql_CtAssignDesig="select DesId from CtAssignDesig where CfFacId='$sel_faculty_exp'";
					$res_CtAssignDesig=fexecute($sql_CtAssignDesig);
					unset($Arr_DesId);
					while($data_CtAssignDesig=farray_fetch($res_CtAssignDesig))
					{
						$Arr_DesId[]=$data_CtAssignDesig['DesId'];
					}
					$condition=" and DesId IN ( '" . implode($Arr_DesId, "', '") . "' )";
					select_designation($condition,'1','','','form-control input-sm',$disabled,'Designation','sel_prev_desig','sel_prev_desig','ajax_combo3("ajax_admin.php","#tprofile","#DesignationPatchTutor1","",".body_overlay","DesigTutorExp1")');
					$condition="";
				?>
			</div>
			<div class="form-group col-md-7" id="div_exp_teach_colg">
				<?
					$condition=" where CfFcId='$sel_faculty_exp'";
					sel_aff_colg("1",$required,$size,"form-control input-sm",$disabled,$condition,'return ChkOthColg()',"Teaching College","tch_clg","tch_clg");
					$condition="";
				?>
			</div>
		</div>
		<div class="row">
			<div class="form-group col-md-5">
				<? input_type('Enter College Name','text','oth_colg','oth_colg',$oth_colg,'form-control input-sm','','','','','disabled','','','','',$style,''); ?>
			</div>
			<div class="form-group col-md-5" id="div_expuniv">
				<? input_type('University Name','text','oth_univ_name','oth_univ_name',$oth_univ_name,'form-control input-sm','','','','',$disabled,'','','','',$style,''); ?>
				<input type="hidden" name="CfCgAffTo" id="CfCgAffTo" value="0"/>
			</div>
			<div class="form-group col-md-2">
				<? select_appoint($condition,'1','','','form-control input-sm',$disabled,'Appointment Type','sel_prev_apt_type','sel_prev_apt_type', 'ajax_combo3("ajax_admin.php","#tprofile","#AptDurationDiv","",".body_overlay","exp_sel_prev_apt_type")'); ?>
				<div id="AptDurationDiv">
				</div>
				<input type="hidden" name="AptDuration" id="AptDuration" />
				<input type="hidden" name="AptDurationTyp" id="AptDurationTyp" />
			</div>
		</div>
		<div class="row">
			<div class="form-group col-md-2">
				<? 	$Msg="Experience From";
					$LabelDateE1="Experience From Date";
					$LabelDateE2="Experience Till Date";
					//CompareDates('."'exp_from'".','."'exp_till'".','."'$LabelDateE1'".','."'$LabelDateE2'".');
					input_type('Experience From','date','exp_from','exp_from',$exp_from,'form-control input-sm','','','','',$disabled,'','','onchange="CheckDate(this.value,this.id,'."'$Msg'".');"','onblur="CalExp();"',$style);
				?>
			</div>
			<div class="form-group col-md-2">
				<? 	$Msg="Experience Till";
					$LabelDateE1="Experience From Date";
					$LabelDateE2="Experience Till Date";
					//CompareDates('."'exp_from'".','."'exp_till'".','."'$LabelDateE1'".','."'$LabelDateE2'".');
					input_type('','hidden','H_exp_till','H_exp_till',$H_exp_till,'form-control input-sm','','','','',$disabled,'','','onblur="CalExp();"','onchange="CheckDate(this.value,this.id,'."'$Msg'".');"',$style); 
					input_type('Experience Till','date','exp_till','exp_till',$exp_till,'form-control input-sm','','','','',$disabled,'','','onblur="CalExp();"','onchange="CheckDate(this.value,this.id,'."'$Msg'".');"',$style);
				?>
			</div>
			<div class="form-group col-md-2">
				<? input_type('Total Experience','text','exp_tot','exp_tot',$exp_tot,'form-control input-sm','','','','',$disabled,'','','','',$style,'readonly'); ?>
			</div>
			<div class="form-group col-md-2">
				<? select_approve_exp('return IsApproveExp();','Approved Experience', $disabled, "ExpIsAppr", "ExpIsAppr"); ?>
			</div>
			<div class="form-group col-md-2">
				<? input_type('University Letter No.','text','exp_approv_ltr','exp_approv_ltr',$exp_approv_ltr,'form-control input-sm','','','','',$disabled,'','','','',$style); ?>
			</div>
			<div class="form-group col-md-2">
				<? 	$Msg="University Letter";
					input_type('University Letter Date','date','exp_approv_dt','exp_approv_dt',$exp_approv_dt,'form-control input-sm','','','','',$disabled,'','','onchange="return CheckDate(this.value,this.id,'."'$Msg'".');"','',$style); 
				?>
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
				<th>Exp. Level</th>
				<th>Faculty</th>
				<th>College</th>
				<th>University</th>
				<th>Designation</th>
				<th>Subject</th>
				<th>Appt. Type</th>
				<th>Exp. From</th>
				<th>Exp. Till</th>
				<th>Exp. Total</th>
				<th>Approved Exp.</th>
				<th>Exp. Letter No. & Date</th>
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
			unset($Arr_EId);unset($Arr_ETeacherId);unset($Arr_EExpSub);unset($Arr_EExpColg);unset($Arr_EExpUniv);unset($Arr_EExpDesig);unset($Arr_EExpAppoint);unset($Arr_EExpFrom);unset($Arr_EExpTill);unset($Arr_EExpApprovLetr);unset($Arr_EExpApprovDate);

			while($data_TeacherExp=farray_fetch($res_TeacherExp))
			{
				$Arr_EId[]=$data_TeacherExp['Id'];
				$Arr_ETeacherId[]=$data_TeacherExp['TeacherId'];

				$ELvlId=$data_TeacherExp['ExpLvl'];
				$Arr_ELvl[]=get_val("select LevelDesc from CtCourseLevel where LevelId='$ELvlId' limit 1","LevelDesc");
				$EFacId=$data_TeacherExp['CfFcId'];
				$Arr_EFac[]=get_val("select FcDesc from Faculty where CfFacId='$EFacId' limit 1","FcDesc");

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
				if($EExpFrom!=""){$EExpFrom=date("d-m-Y", $EExpFrom);}
				else{$EExpFrom="Not Applicable";}
				$Arr_EExpFrom[]=$EExpFrom;
				$EExpTill=$data_TeacherExp['ExpTill'];
				$EExpTill=strtotime($EExpTill);
				if($EExpTill!=""){$EExpTill=date("d-m-Y", $EExpTill);}
				else{$EExpTill="Not Applicable";}
				$Arr_EExpTill[]=$EExpTill;
				unset($Arr_ExpTot); unset($ArrYrs); unset($ArrMnt); unset($ArrDay);
				$EExpTot=$data_TeacherExp['ExpTot'];
				$EExpTot=str_replace("^","",$EExpTot);
				$EExpTot=str_replace("-","|",$EExpTot);
				$Arr_ExpTot=(explode("|",$EExpTot));
				$ArrYrs[]=$Arr_ExpTot[0];
				$ArrMnt[]=$Arr_ExpTot[1];
				$ArrDay[]=$Arr_ExpTot[2];
				
				$TotYr=array_sum($ArrYrs);
				$TotMnt=array_sum($ArrMnt);
				$TotDay=array_sum($ArrDay);

				$Days=$TotDay%30;
				$RemDays=$TotDay-$Days;
				$ExtMnt=$RemDays/30;
				$TotMnt=$TotMnt+$ExtMnt;

				$Mnt=$TotMnt%12;
				$RemMnt=$TotMnt-$Mnt;
				$ExtYr=$RemMnt/12;
				$TotYr=$TotYr+$ExtYr;
				
				if($TotYr<10){ $TotYr="0".$TotYr; }
				if($Mnt<10){ $Mnt="0".$Mnt; }
				if($Days<10){ $Days="0".$Days; }
				
				$EExpTot=$TotYr." Y - ".$Mnt." M - ".$Days." D";
				$Arr_EExpTot[]=$EExpTot;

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
				<td><? echo $Arr_ELvl[$ekey];?></td>
				<td><? echo $Arr_EFac[$ekey];?></td>
				<td><? echo $Arr_EExpColg[$ekey];?></td>
				<td><? echo $Arr_EExpUniv[$ekey];?></td>
				<td><? echo $Arr_EExpDesig[$ekey];?></td>
				<td><? echo $Arr_EExpSub[$ekey];?></td>
				<td><? echo $Arr_EExpAppoint[$ekey];?></td>
				<td><? echo $Arr_EExpFrom[$ekey];?></td>
				<td><? echo $Arr_EExpTill[$ekey];?></td>
				<td><? echo $Arr_EExpTot[$ekey];?></td>
				<td><? echo $Arr_EExpIsAppr[$ekey];?></td>
				<td><?echo $Arr_EExpApprovLetr[$ekey]." ";if($Arr_EExpApprovDate[$ekey]=="0000-00-00" or $Arr_EExpApprovDate[$ekey]==""){echo "";}else{ echo $Arr_EExpApprovDate[$ekey];}?></td>
				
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