<?require("f_teacherchngrqst.php");?>
<script>
$(document).ready(function (e) {
	/* var ProfileStat=$("#ProfileStat").val();
	if(ProfileStat!="NA" && ProfileStat!="")
	{
		var hid_elements = document.tprofile.elements['Arr_HtmlNameDisbl[]'];
		for(var i=0; i < hid_elements.length; i++)
		{
			var a=hid_elements[i].value;
			$("#"+a).attr("disabled",true);
		}
	} */
	
	$("#deb_lettno").attr("disabled", true);
	$("#DebarFrm").attr("disabled", true);
	$("#DebarTill").attr("disabled", true);
	var isdebar=$("#is_debarred").val();
	if(isdebar=='1')
	{
		$("#deb_lettno").attr("disabled", false);
		$("#DebarFrm").attr("disabled", false);
		$("#DebarTill").attr("disabled", false);
	}
	else
	{
		$("#deb_lettno").val("");
		$("#DebarFrm").val("");
		$("#DebarTill").val("");
		$("#deb_lettno").attr("disabled", true);
		$("#DebarFrm").attr("disabled", true);
		$("#DebarTill").attr("disabled", true);
	}

	var ArrLvlIdCalc = document.tprofile.elements['ArrLvlIdCalc[]'];
	var TodayDate=document.getElementById("TodayDate").value;
	TodayDate = moment(TodayDate, 'YYYY-MM-DD');
	for(var i=0; i < ArrLvlIdCalc.length; i++)
	{
		var html=ArrLvlIdCalc[i].value;
		if(html!="Blank")
		{
			var JoinDate=document.getElementById("Dt_"+html).value;
			JoinDate = moment(JoinDate, 'YYYY-MM-DD');

			var years = TodayDate.diff(JoinDate, 'year');
			JoinDate.add(years, 'years');

			var months = TodayDate.diff(JoinDate, 'months');
			JoinDate.add(months, 'months');
			

			var days = TodayDate.diff(JoinDate, 'days');
			
			if(years<10){years='0'+years;}
			if(months<10){months='0'+months;}
			if(days<10){days='0'+days;}

			var FinalDate=years+" Years - "+months+" Months - "+days+" Days";
			//alert(FinalDate);
			document.getElementById("Exp_"+html).value = FinalDate;
		}
		
	}
	var sel_appt_type=$("#sel_appt_type").val();
	$("#temp_appr_date").attr("disabled", false);
	if(sel_appt_type=="14" || sel_appt_type=="18")
	{
		$("#temp_appr_date").attr("disabled", true);
	}
});
</script>
<?
$sql_TeacherAcad="select * from ". TABLE_TACAD ." where TeacherId='$TeacherId' limit 1";
$res_TeacherAcad=fexecute($sql_TeacherAcad);
$m_cnt=fnum_rows($res_TeacherAcad);
$data_TeacherAcad=farray_fetch($res_TeacherAcad);
foreach($ArrTeacherAcad as $key => $TeacherAcad)
{
	$key=$HtmTeacherAcad[$key];
	$$key=$data_TeacherAcad[$TeacherAcad];
}
if($curr_post!='')
{
	$addpostyn=1;
}
else{
	$addpostyn=0;
	?><script type="text/javascript">
		ajax_combo3("ajax_admin.php","#tprofile","#MessageDivId","#div_acad_det",".body_overlay","AdditionalPost");
		</script> <?
}
?>
<div class="row">
	<div class="form-group col-md-12">
		<table id="myTable" class="table table-hover">
			<thead>
				<tr>
					<th width="05%" style="text-align:center">Sr No.</th>
					<th width="30%" style="text-align:left;">Designations</th>
					<th width="15%" style="text-align:left">Designation Heads</th>
					<th width="10%" style="text-align:center">Date Of Joining</th>
					<th width="20%" style="text-align:center">Current Experience</th>
					<!--<th width="20%" style="text-align:center">Total Experience</th>-->
				</tr>
			</thead>
			<tbody>
			<?
				$sel_college=get_val("select CgId from ". TABLE_TPROFILE ." where TId='$TId' and TeacherId='$TeacherId' limit 1","CgId");
				$CfFacId=get_val("select CfFacId from ". TABLE_TPROFILE ." where TId='$TId' and TeacherId='$TeacherId' limit 1","CfFacId");
				$sql_CtAssignDesig="select DesId from CtAssignDesig where CfFacId='$CfFacId'";
				$res_CtAssignDesig=fexecute($sql_CtAssignDesig);
				while($data_CtAssignDesig=farray_fetch($res_CtAssignDesig))
				{
					$Arr_DesId[]=$data_CtAssignDesig['DesId'];
				}
				$condition=" and DesId IN ( '" . implode($Arr_DesId, "', '") . "' )";

				$sql="select * from CtCourseLevel where AlwCrntAcad='1' order by AlwCrntAcadOdr";
				$res=fexecute($sql);
				$count=0;
				while($data=farray_fetch($res))
            	{
					extract($data);
					$DesigId="";
					$DtOfJoin="";

					$TotalExp=get_val("select TotalExp from TeacherTotalExp where TeacherId='$TeacherId' and LevelId='$LevelId' limit 1","TotalExp");
					$TotalExp=str_replace("^","",$TotalExp);
					$TotalExp=str_replace("-","|",$TotalExp);
					$Arr_TotalExp=(explode("|",$TotalExp));
					$Yrs=$Arr_TotalExp[0];
					$Mnt=$Arr_TotalExp[1];
					$Day=$Arr_TotalExp[2];
					$NewArrLvlId[]=$LevelId;


					$SqlTeacherAcadDesig="select DesigId, DtOfJoin from TeacherAcadDesig where TeacherId='$TeacherId' and CgId='$sel_college' and LevelId='$LevelId' order by Id desc limit 1";
					$ResTeacherAcadDesig=fexecute($SqlTeacherAcadDesig);
					$DataTeacherAcadDesig=farray_fetch($ResTeacherAcadDesig);
					extract($DataTeacherAcadDesig);
					if($DesigId!="") {
						$Disable="";
						$Readonly="";
						if(($ProfileStat=="T" and $_SESSION['TeacherId']!="") or ($ProfileStat=="C" and $_SESSION['CgCode']!=""))
						{
							$Disable="disabled"; 
							$Readonly="readonly"; 
							?><input type="hidden" name="ArrLvlIdDsbl[]" id="ArrLvlIdDsbl[]" value="<?echo $LevelId;?>" /><?
						}
						?><input type="hidden" name="ArrLvlIdCalc[]" id="ArrLvlIdCalc[]" value="<?echo $LevelId;?>" /><?
					}
					else { 
						$Disable="";
						$Readonly="";
					}
					
					?><input type="hidden" name="ArrLvlId[]" id="ArrLvlId[]" value="<?echo $LevelId;?>" /><?

					$Star="";
					if($AlwCrntAcadCompl=="1")
					{
						$Star="<font style='color:red'>*</font>";
						?>
							<input type="hidden" name="ArrComplDesigHtml[]" id="ArrComplDesigHtml[]" value="Des_<?echo $LevelId;?>" />
							<input type="hidden" name="ArrComplDesigCaption[]" id="ArrComplDesigCaption[]" value="<?echo $LevelDesc;?>" />
						<?
					}

					$FTotExp="";
					if($DtOfJoin!="")
					{
						$CurrDate=date("Y-m-d");
						$date1=date_create($DtOfJoin);
						$date2=date_create($CurrDate);
						$diff=date_diff($date1,$date2);
						$CYears = $diff->format("%y");
						$CMonths = $diff->format("%m");
						$CDays = $diff->format("%d");

						$FTotYr=$Yrs+$CYears;
						$FTotMnt=$Mnt+$CMonths;
						$FTotDay=$Day+$CDays;

						$FDays=$FTotDay%30;
						$FRemDays=$FTotDay-$FDays;
						$FExtMnt=$FRemDays/30;
						$FTotMnt=$FTotMnt+$FExtMnt;

						$FMnt=$FTotMnt%12;
						$FRemMnt=$FTotMnt-$FMnt;
						$FExtYr=$FRemMnt/12;
						$FTotYr=$FTotYr+$FExtYr;

						if($FTotYr<10){$FTotYr="0".$FTotYr;}
						if($FMnt<10){$FMnt="0".$FMnt;}
						if($FDays<10){$FDays="0".$FDays;}

						$FTotExp=$FTotYr." Years, ".$FMnt." Months, ".$FDays." Days";
					}
					elseif($TotalExp!="")
					{
						if($Yrs<10){$Yrs="0".$Yrs;}
						if($Mnt<10){$Mnt="0".$Mnt;}
						if($Day<10){$Day="0".$Day;}
						$FTotExp=$Yrs." Years, ".$Mnt." Months, ".$Day." Days";
					}
				?>
                    <tr>
                        <td style="text-align:center; vertical-align:middle;"><?echo ++$count;?></td>
                        
                        <td style="text-align:left">
							<? select_designation($condition,"1",'','','form-control input-sm',$Disable,'','Des_'.$LevelId,'DesigId','ajax_combo3("ajax_admin.php","#tprofile","#MessageDivId","#div_acad_det",".body_overlay","SetDesigNew",'.$LevelId.')','','1'); ?>
							<input type="hidden" name="ArrAllDesigHtml[]" id="ArrAllDesigHtml[]" value="Des_<?echo $LevelId;?>" />
						</td>
						<td style="text-align:left; vertical-align:middle;">
							<?echo $LevelDesc." ".$Star;?>
							<input type="hidden" name="ArrAllDesigCap[]" id="ArrAllDesigCap[]" value="<?echo $LevelDesc;?>" />
						</td>
						<td style="text-align:left">
							<? $Msg=$LevelDesc; ?>
							<input class="form-control input-sm" type="date" name="Dt_<?echo $LevelId;?>" onchange="return ajax_combo3('ajax_admin.php','#tprofile','#MessageDivId','#div_acad_det','.body_overlay','SetDesig','<?echo $LevelId;?>');" id="Dt_<?echo $LevelId;?>" value="<?echo $DtOfJoin;?>" <?echo $Readonly;?> 
							max="<?echo $CurrentDate; ?>" />
							<input type="hidden" name="ArrAllDtHtml[]" id="ArrAllDtHtml[]" value="Dt_<?echo $LevelId;?>" />
						</td>

                        <td style="text-align:left">
							<input class="form-control input-sm" type="text" name="Exp_<?echo $LevelId;?>" id="Exp_<?echo $LevelId;?>" readonly />
						</td>
						<!--<td style="text-align:left">
							<input class="form-control input-sm" type="text" name="TExp_<? //echo $LevelId;?>" id="TExp_<? //echo $LevelId;?>" value="<? //echo $FTotExp;?>" readonly />
						</td>-->
                    </tr>
                <?
				}
				$condition="";
			?>
				<input type="hidden" name="ArrLvlIdDsbl[]" id="ArrLvlIdDsbl[]" value="Blank" />
				<input type="hidden" name="ArrLvlIdDsbl[]" id="ArrLvlIdDsbl[]" value="Blank" />
				<input type="hidden" name="ArrLvlIdCalc[]" id="ArrLvlIdCalc[]" value="Blank" />
				<input type="hidden" name="ArrLvlIdCalc[]" id="ArrLvlIdCalc[]" value="Blank" />
				<input type="hidden" name="ArrComplDesigHtml[]" id="ArrComplDesigHtml[]" value="Blank" />
				<input type="hidden" name="ArrComplDesigHtml[]" id="ArrComplDesigHtml[]" value="Blank" />
				<input type="hidden" name="ArrComplDesigCaption[]" id="ArrComplDesigCaption[]" value="Blank" />
				<input type="hidden" name="ArrComplDesigCaption[]" id="ArrComplDesigCaption[]" value="Blank" />
				<input type="hidden" name="TodayDate" id="TodayDate" value="<? echo date('Y-m-d');?>" />
			</tbody>
		</table>
	</div>
</div>

<br>
<div class="row">
	<input type="hidden" name="IsAcademicDet" id="IsAcademicDet" value=<?echo $m_cnt;?> />
	<div class="form-group col-md-2">
		<? select_yesno('Additional Post','addpostyn','addpostyn',$disabled,'ajax_combo3("ajax_admin.php","#tprofile","#MessageDivId","#div_acad_det",".body_overlay","AdditionalPost")','','','1','1');?>
	</div>
	<div class="form-group col-md-2">
		<? select_post($condition,'','','','form-control input-sm',$disabled); ?>
	</div>
	<div class="form-group col-md-2">
		<?php
			$Msg="From ";
			input_type('From Date','date','FromPostDate','FromPostDate',$FromPostDate,'form-control input-sm','','','','','','','','onchange="CheckDate(this.value,this.id,'."'$Msg'".');"','',$style);
		?>
	</div>
	<div class="form-group col-md-2">
		<?php
			$Msg="To ";
			input_type('To Date','date','ToPostDate','ToPostDate',$ToPostDate,'form-control input-sm','','','','','','','','','onchange="CheckDate(this.value,this.id,'."'$Msg'".');"',$style);
		?>
	</div>
	<div class="form-group col-md-2">
		<? select_yesno('MUHS Approved UG Teacher','muhs_appr_ug','muhs_appr_ug',$disabled);?>
	</div>
	<div class="form-group col-md-2">
		<? select_yesno('MUHS Recognised PG Teacher','muhs_appr_pg','muhs_appr_pg',$disabled);?>
	</div>
	
</div>
<div id="MessageDivId">
</div>
<div class="row">
	<div class="form-group col-md-2">
		<? select_yesno('MUHS PG Guide','muhs_pg_guide','muhs_pg_guide',$disabled);?>
	</div>
	<div class="form-group col-md-2">
		<? select_yesno('MUHS PHD Guide','muhs_phd_guide','muhs_phd_guide',$disabled);?>
	</div>
	<div class="form-group col-md-2">
		<? input_type('PHD Guide For Total Student','number','phd_guide_tot_stu','phd_guide_tot_stu',$phd_guide_tot_stu,'form-control input-sm','','','','',$disabled,'','','','',$style); ?>
	</div>
	<!-- <div class="form-group col-md-4"> -->
	<?
		
		// $sel_college=get_val("select CgId from ". TABLE_TPROFILE ." where TId='$TId' and TeacherId='$TeacherId' limit 1","CgId");
		//statrt $sel_faculty=$CfFacId=get_val("select CfFacId from ". TABLE_TPROFILE ." where TId='$TId' and TeacherId='$TeacherId' limit 1","CfFacId");
		// $sql_cocolleges="select CfCoId from cocolleges where CfCgId='$sel_college'";
		// $res_cocolleges=fexecute($sql_cocolleges);
		// while($data_cocolleges=farray_fetch($res_cocolleges))
		// {
		// 	$Arr_CoId[]=$data_cocolleges['CfCoId'];
		// }
		// // $condition="";
		// // if($sel_college!=""){
		// 	$condition=" and CfCoId in ( '" . implode($Arr_CoId, "', '") . "' )";
		// // }
		// select_course($condition,"1","0","","form-control input-sm",$disabled,'ajax_combo3("ajax_admin.php","#tprofile","#TdDeptLevel","",".body_overlay","TAcadCourse")',"","AcadCourse","AcadCourse","1","1");
		// $sel_faculty="";
		// $condition="" end
	?>
	<!-- </div>
	<div class="form-group col-md-2" id="TdDeptLevel"> -->
	<?
		//$condition=" where LevelId='0'";
		// start select_level($condition,"1","","","form-control input-sm",$disabled,"Course Level","sel_acad_lvl","sel_acad_lvl",'ajax_combo3("ajax_admin.php","#tprofile","#div_acad_dept","",".body_overlay","acad_deptlvl")','1');
		// $condition="";end
	?>
	<!-- </div> -->

	
	<!--<div class="form-group col-md-2">
		<? //input_type('Research Papers Published','text','no_res_ppr','no_res_ppr',$no_res_ppr,'form-control input-sm','','','','',"",'','','','',$style,'readonly'); ?>
	</div>-->
	<div class="form-group col-md-3" id="div_acad_dept">
	<? 
		$CfFacId=get_val("select CfFacId from ". TABLE_TPROFILE ." where TId='$TId' and TeacherId='$TeacherId' limit 1","CfFacId");
		$condition_acad_dept="where DeptFac='$CfFacId'";//and DeptUgPg='$sel_acad_lvl'
		select_dept($condition_acad_dept,"1","","","form-control input-sm",$disabled,'ajax_combo3("ajax_admin.php","#tprofile","#div_acad_sub","",".body_overlay","acad_dept")','sel_acad_dept','sel_acad_dept','1');
		$condition_acad_dept="";
	?>
	</div>

	<div class="form-group col-md-3" id="div_acad_sub">
	<?
		$CfFacId=get_val("select CfFacId from ". TABLE_TPROFILE ." where TId='$TId' and TeacherId='$TeacherId' limit 1","CfFacId");
		$condition=" where DeptId='$sel_acad_dept'";// CfFacId='$CfFacId' and CfCoId='$AcadCourse' // and DeptLvl='$sel_acad_lvl' and DeptId='$sel_acad_dept'
		acad_sub("","","","form-control input-sm",$disabled,$condition,"","Subject","acad_tch_sub1","acad_tch_sub1","1");
		$condition="";
	?>
	</div>
</div>
<div class="row">
	
	<div class="form-group col-md-2">
		<? select_approve_exp('','University Approval Status', $disabled, "sel_appr_type", "sel_appr_type","1"); ?>
	</div>
	<div class="form-group col-md-4">
		<? select_appoint($condition,'1','','','form-control input-sm',$disabled,'Type Of Appointment','sel_appt_type','sel_appt_type','ajax_combo3("ajax_admin.php","#tprofile","#div_acad_apprtdt","",".body_overlay","sel_univ_appr_stat");','1'); ?>
	</div>
	<div class="form-group col-md-2" id="div_acad_apprtdt">
		<? 	$Msg="Approval Till";
			input_type('Approval Till Date','date','temp_appr_date','temp_appr_date',$temp_appr_date,'form-control input-sm','','','','',$disabled,'','','onchange="return CheckDateFuture(this.value,this.id,'."'$Msg'".');"','',$style);
		?>
	</div>
	<div class="form-group col-md-4">
		<?
			input_type('Central Council Teacher Id (For Ayurved & Unani Only)','text','cent_co_tcode','cent_co_tcode',$cent_co_tcode,'form-control input-sm','','20','','',$disabled,'','','','',''); 
		?>
	</div>
</div>
<div class="row">
	
	<!--<div class="form-group col-md-2">
		<? 	// $Msg="Retirement";
			// input_type('Date Of Retirement','date','do_retire','do_retire',$do_retire,'form-control input-sm','','','','',$disabled,'','','onchange="return CheckDateFuture(this.value,this.id,'."'$Msg'".');"',"readonly",$style);
		?>
	</div>-->
	
	<div class="form-group col-md-2">
		<? select_yesno('If Debarred, Specify','is_debarred','is_debarred',$disabled,'IsDebared()','','','1','1');?>
	</div>
	<div class="form-group col-md-4">
		<? input_type('Debarred Letter Ref. No.','text','deb_lettno','deb_lettno',$deb_lettno,'form-control input-sm','','','','',$disabled,'','','','',$style); ?>
	</div>
	<div class="form-group col-md-3">
		<? 	input_type('Debarred From','date','DebarFrm','DebarFrm',$DebarFrm,'form-control input-sm','','','','',$disabled,'','','','',$style); ?>
	</div>
	<div class="form-group col-md-3">
		<? 
			$LabelDate1="Debarred From Date";
			$LabelDate2="Debarred Till Date";
			input_type('Debarred Till','date','DebarTill','DebarTill',$DebarTill,'form-control input-sm','','','','',$disabled,'','','onchange="return CompareDates('."'DebarFrm'".','."'DebarTill'".','."'$LabelDate1'".','."'$LabelDate2'".');"','',$style); 
		?>
	</div>
</div>
<div id="DivSetRtDate"></div>
<div class="row">
	
	<div class="form-group col-md-4">
		<? input_type('Attended Date In MUHS Research Methodology Workshop','date','do_workshop','do_workshop',$do_workshop,'form-control input-sm','','','','',$disabled,'','','','',''); ?>
	</div>
	<div class="form-group col-md-4">
		<? input_type('Latest MUHS UG Approval Letter No.','text','ug_appr_ltr','ug_appr_ltr',$ug_appr_ltr,'form-control input-sm','','','','','','','','','',$style); ?>
	</div>
	<div class="form-group col-md-4">
		<? input_type('Latest MUHS UG Approval Letter Date','date','ug_appr_ltr_dt','ug_appr_ltr_dt',$ug_appr_ltr_dt,'form-control input-sm','','','','','','','','','',$style); ?>
	</div>
</div>
<div class="row">
	
	<div class="form-group col-md-3">
		<? input_type('Latest MUHS PG Recognition Letter No.','text','pg_recg_ltr','pg_recg_ltr',$pg_recg_ltr,'form-control input-sm','','','','','','','','','',$style); ?>
	</div>
	<div class="form-group col-md-3">
		<? input_type('Latest MUHS PG Recognition Letter Date','date','pg_recg_ltr_dt','pg_recg_ltr_dt',$pg_recg_ltr_dt,'form-control input-sm','','','','','','','','','',$style); ?>
	</div>
	<div class="form-group col-md-3">
		<? input_type('Latest MUHS PHD Approval Letter No.','text','phd_appr_ltr','phd_appr_ltr',$phd_appr_ltr,'form-control input-sm','','','','','','','','','',$style); ?>
	</div>
	<div class="form-group col-md-3">
		<? input_type('Latest MUHS PHD Approval Letter Date','date','phd_appr_ltr_dt','phd_appr_ltr_dt',$phd_appr_ltr_dt,'form-control input-sm','','','','','','','','','',$style); ?>
	</div>
</div>
<div class="row">
	
	<!--<div class="form-group col-md-2">
		<? //input_type('Books Published','text','TotBkPub','TotBkPub',$TotBkPub,'form-control input-sm','','','','','','','','','',$style,'readonly'); ?>
	</div>
	<div class="form-group col-md-2">
		<? //input_type('Review Articles Published','text','TotArtPub','TotArtPub',$TotArtPub,'form-control input-sm','','','','','','','','','',$style,'readonly'); ?>
	</div>-->
</div>
<div class="row">
	<div class="col-md-8" id="col_acad_msg">
		<div class="loader_acad_det" style="display:none;">
			<img src="../images/loading.gif" alt="Loading..." width="40px" height="30px">
		</div>
	<?	
		if($resupd_TeacherAcad and $is_ajax=="True" and $chk_if_avail!='ERS')
		{
			echo "<h5 id='div_acad_det' style='color:green; margin-bottom:0px;'><b>Academic Details Updated Successfully...!</b></h5>";
		}
		elseif(!$resupd_TeacherAcad and $is_ajax=="True" and $chk_if_avail!='ERS')
		{
			echo "<h5 id='div_acad_det' style='color:red; margin-bottom:0px;'><b>Something Went Wrong, Please Try Again...!</b></h5>";
		}
		elseif($resins_TeacherAcad and $is_ajax=="True" and $chk_if_avail=='ERS')
		{
			echo "<h5 id='div_acad_det' style='color:green; margin-bottom:0px;'><b>Academic Details Submitted Successfully...!</b></h5>";
		}
		elseif(!$resins_TeacherAcad and $is_ajax=="True" and $chk_if_avail=='ERS')
		{
			echo "<h5 id='div_acad_det' style='color:red; margin-bottom:0px;'><b>Something Went Wrong, Please Try Again...!</b></h5>";
		}
	?>
	</div>
	<div class="col-md-2">
		<?if($_SESSION['CgId']){?>
			<!-- <button type="button" style="float:right;" class="btn btn-primary btn-sm" name="btn_add_exp" id="btn_add_exp" onclick="return val_acad_addexp();">Add To Experience Details</button> -->
		<?}?>
	</div>
	<div class="col-md-2">
		<button type="button" style="float:right;" class="btn btn-primary btn-sm" name="btn_acad_det" id="btn_acad_det" onclick="return val_acad_det();">Save Academic Details</button>
		<button style="display:none;" type="button" style="float:right;" class="btn btn-primary btn-sm" name="btn_acad_det_univ" id="btn_acad_det_univ" onclick="return val_acad_det_univ();">Save Academic Details</button>
	</div>
</div>
<?
	//To Check If User Has Filled Academic Details Before Filling Experience Details...
	$chk_acad=get_val("select Id from TeacherAcad where TeacherId='$TeacherId' limit 1","Id");
	$value="0";
	if($chk_acad!=""){
		$value="1";
	}
	?><input type="hidden" name="IsAcadDet" id="IsAcadDet" value="<?echo $value;?>"/><?
?>

<?
//For Validating The Academic Details Fields Which Are Included In Change Request...
$ArrActiveStat[]="Y";
if($ProfileStat=="T" and $_SESSION['TeacherId']!=""){
	$ArrActiveStat[]="P";
}
$sql_ValFlds="select FieldName, HtmlName, SaveTblName, SaveTblColumn from CtChngReqstField where SaveTblName='TeacherAcad' and IsActive in ( '" . implode($ArrActiveStat, "', '") . "' )";
$res_ValFlds=fexecute($sql_ValFlds);
while($data_ValFlds=farray_fetch($res_ValFlds))
{
	//Array Of Fields For Validation In Academic Details Tab...
	$Arr_HtmlName_AD[]=$HtmlName_AD=$data_ValFlds['HtmlName'];
	$Arr_FieldName_AD[]=$FieldName_AD=$data_ValFlds['FieldName'];
	$Arr_SaveTblName_AD[]=$data_ValFlds['SaveTblName'];
	$Arr_SaveTblColumn_AD[]=$data_ValFlds['SaveTblColumn'];
}
$ta_empty="True";

foreach($Arr_SaveTblName_AD as $stkey => $stval)
{
	if($Arr_HtmlName_AD[$stkey]!="temp_appr_date" and $Arr_HtmlName_AD[$stkey]!="sel_appr_type" and $Arr_HtmlName_AD[$stkey]!="sel_acad_dept" and $Arr_HtmlName_AD[$stkey]!="sel_curr_desigpg" and $Arr_HtmlName_AD[$stkey]!="sel_curr_desigphd"){
		$chkempty=get_val("select ".$Arr_SaveTblColumn_AD[$stkey]." from ".$stval." where TeacherId='$TeacherId' limit 1",$Arr_SaveTblColumn_AD[$stkey]);
		if($chkempty=="")
		{
			$ta_empty="False";
			?><input type="hidden" name="Arr_HtmlName_AD[]" value="<?echo $Arr_HtmlName_AD[$stkey];?>" /><?
			?><input type="hidden" name="Arr_FieldName_AD[]" value="<?echo $Arr_FieldName_AD[$stkey];?>" /><?
		}
	}
}
?>
<input type="hidden" name="Arr_HtmlName_AD[]" value="AcadCourse" />
<!-- <input type="hidden" name="Arr_HtmlName_AD[]" value="sel_acad_lvl" />
<input type="hidden" name="Arr_HtmlName_AD[]" value="sel_acad_dept" /> -->
<input type="hidden" name="Arr_HtmlName_AD[]" value="acad_tch_sub1" />
<input type="hidden" name="Arr_FieldName_AD[]" value="Course" />
<!-- <input type="hidden" name="Arr_FieldName_AD[]" value="Course Level" />
<input type="hidden" name="Arr_FieldName_AD[]" value="Department" /> -->
<input type="hidden" name="Arr_FieldName_AD[]" value="Teaching Subject" />
<input type="hidden" name="ta_empty" id="ta_empty" value="<?echo $ta_empty;?>" />

	