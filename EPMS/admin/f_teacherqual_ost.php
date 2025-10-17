<script>
$(document).ready(function(){
	$("#sel_cntry").val("101");
});
</script>
<link rel="stylesheet" href="../css/styles.css">
<script src="../js/choosen.js"></script>
<div class="panel panel-default" style="margin-bottom:10px;">
<div class="panel-heading" style="padding-top:3px;padding-bottom:3px;"><strong>Qualification Details</strong></div>
<div class="panel-body" style="background-color:#EEEEEE;" id="pbody_qual_det">
	<div class="row">
		<div class="form-group col-md-4">
			<? select_faculty("","1","","","form-control input-sm",$disabled,'ajax_combo3("teacher_profile_ost_save.php","#tprofile","#div_qualify","",".body_overlay","faculty_qual");',"","sel_faculty_qual","sel_faculty_qual","1"); //ajax_combo3("teacher_profile_ost_save.php","#tprofile","#div_qual_colg","",".body_overlay","faculty_qual1") ?>
		</div>
		<div class="form-group col-md-2">
			<? 
				// $sql_TeacherQual2="select QualType from TeacherQual where TeacherId='$TeacherId'";
				// $ressql=fexecute($sql_TeacherQual2);
				// while($datasql=farray_fetch($ressql))
				// {
				// 	$Arr_QualTypes[]=$datasql['QualType'];
				// }
				// $condition="where LevelId not in ( '" . implode($Arr_QualTypes, "', '") . "' )";
				select_level($condition,'1','','','form-control input-sm',$disabled,'Qualification Type','','','ajax_combo3("teacher_profile_ost_save.php","#tprofile","#div_qualify","",".body_overlay","faculty_qual");','1'); 
				$condition="";
			?>
		</div>
		<div class="form-group col-md-4" id="div_qualify">
			<? 
				$condition=" where CfFcId='$sel_faculty_qual' and CfLevelId='$sel_level' and IsAcadDept='1' and CoStat='1'";
				sel_facwise_qual($refresh,$required,$size,"form-control input-sm",$disabled,$condition,$onclick,"Qualification","txt_qual","txt_qual","1");
				$condition="";
			?>   
		</div>
		
		<div class="form-group col-md-2">
			<? select_year("Qualification Year","txt_qual_yr","txt_qual_yr",$disabled,"","1"); ?>
		</div>
	</div>
	<div class="row">
		<div class="form-group col-md-6" id="div_qual_colg">
			<? 
				/* $condition=" where CfFcId='$sel_faculty_qual'";
				sel_aff_colg("1",$required,$size,"form-control input-sm",$disabled,$condition,'ajax_combo3("teacher_profile_ost_save.php","#tprofile","#div_qualuniv","",".body_overlay","sel_qualclg");',"College / Institute Name","txt_clg_name","txt_clg_name","1");
				$condition=""; */
				input_type('College / Institute Name','text','txt_clg_name','txt_clg_name',$txt_clg_name,'form-control input-sm','','','','',$disabled,'','','','',$style,"");
			?>
		</div>
		<div class="form-group col-md-6" id="div_qualuniv">
			<? input_type('University / Board Name','text','txt_univ_name','txt_univ_name',$txt_univ_name,'form-control input-sm','','','','',$disabled,'','','','',$style,""); ?>
			<input type="hidden" name="CfCgAffToExp" id="CfCgAffToExp" value="0"/>
		</div>
	</div>
	<div class="row">
		<div class="form-group col-md-4">
			<? 
				//$sel_cntry="101";
				select_country($condition,'','','','form-control input-sm',$disabled,'University / Board Country');
			?>
		</div> 
		<div class="form-group col-md-4">
			<? select_yesno('Qualification Recognised By Central Council?','sel_qual_reg_ct','sel_qual_reg_ct',$disabled,'','','');?>
		</div>
	</div>
	<div class="row">
		<div class="col-md-8">
			<div class="loader_qual_det" style="display:none;">
				<img src="../images/loading.gif" alt="Loading..." width="40px" height="30px">
			</div>
		<?	
			if($resins_TeacherQual and $is_ajax=="True")
			{
				echo "<h5 id='div_qual_det' style='color:green; margin-bottom:0px;'><b>Qualification Details Added Successfully...!</b></h5>";
			}
			elseif($resdel_TeacherQual and $is_ajax=="True")
			{
				echo "<h5 id='div_qual_det' style='color:green; margin-bottom:0px;'><b>Qualification Details Deleted Successfully...!</b></h5>";
			}
			elseif((!$resins_TeacherExp or !$resdel_TeacherQual)and $is_ajax=="True")
			{
				echo "<h5 id='div_qual_det' style='color:red; margin-bottom:0px;'><b>Something Went Wrong, Please Try Again...!</b></h5>";
			}
		?>
		</div>
		<div class="col-md-2">
			<!-- <button type="button" style="float:right;" class="btn btn-primary btn-sm" data-toggle="collapse" data-target="#qual_demo">View Records</button> -->
		</div>
		<div class="col-md-2">
			<button type="button" style="float:right;" class="btn btn-primary btn-sm" name="btn_qual_det" id="btn_qual_det" onclick="return val_qual_det();">Save Qualification Details</button>
		</div>
	</div>
</div>
</div>
<!-- collapse -->
<div class="table-responsive" id="qual_demo">
	<table id="myTable" class="table table-hover">
		<thead>
			<tr>
				<th style="text-align:center">No.</th>
				<th>Faculty</th>
				<th>Qualification</th>
				<th>Type</th>
				<th>Year</th>
				<th>College</th>
				<th>University</th>
				<th>Country</th>
				<th>Recognised (Central Council)</th>
				<?if($ProfileVerified!="True")
				{?>
				<th style="text-align:center;">Action</th>
				<?}?>
			</tr>
		</thead>
		<tbody>
		<?
			$sql_TeacherQual="select * from ". TABLE_TQUAL ." where TeacherId='$TeacherId'";
			$res_TeacherQual=fexecute($sql_TeacherQual);
			while($data_TeacherQual=farray_fetch($res_TeacherQual))
			{
				$Arr_QId[]=$data_TeacherQual['Id'];
				$Arr_QTeacherId[]=$data_TeacherQual['TeacherId'];
				$QFacId=$data_TeacherQual['CfFcId'];
				$Arr_QFac[]=get_val("select FcDesc from Faculty where CfFacId='$QFacId' limit 1","FcDesc");
				$QQual=$data_TeacherQual['Qual'];
				$Arr_QQual[]=get_course($QQual);
				$QQualType=$data_TeacherQual['QualType'];
				$QQualType=get_val("select LevelDesc from ". TABLE_COURSE_LEVEL ." where LevelId='$QQualType' limit 1","LevelDesc");
				$Arr_QQualType[]=$QQualType;
				$Arr_QQualPasYr[]=$data_TeacherQual['QualPasYr'];
				$Arr_QQualColg[]=$data_TeacherQual['QualColg'];
				//$Arr_QQualColg[]=get_college($QQualColg);
				$Arr_QQualUniv[]=$data_TeacherQual['QualUniv'];
				$QQualCntry=$data_TeacherQual['QualCntry'];
				$QQualCntry=get_val("select CountryName from ". TABLE_COUNTRYMASTER ." where CountryId='$QQualCntry' limit 1","CountryName");
				$Arr_QQualCntry[]=$QQualCntry;
				$QQualRecog=$data_TeacherQual['QualRecog'];
				if($QQualRecog=="1"){ $QQualRecog="Yes";}
				elseif($QQualRecog=="0"){ $QQualRecog="No";}
				$Arr_QQualRecog[]=$QQualRecog;
			}
			$m_cnt=0;
			foreach($Arr_QId as $qkey => $qvalue){
		?>
			<tr>
				<td style="text-align:center"><?echo ++$m_cnt;?></td>
				<td><? echo $Arr_QFac[$qkey];?></td>
				<td><? echo $Arr_QQual[$qkey];?></td>
				<td><? echo $Arr_QQualType[$qkey];?></td>
				<td><? echo $Arr_QQualPasYr[$qkey];?></td>
				<td><? echo $Arr_QQualColg[$qkey];?></td>
				<td><? echo $Arr_QQualUniv[$qkey];?></td>
				<td><? echo $Arr_QQualCntry[$qkey];?></td>
				<td><? echo $Arr_QQualRecog[$qkey];?></td>
				<?if($ProfileVerified!="True")
				{?>
				<td style="text-align:center;">
					<!--<a href=""><i class="fa fa-pencil-square" aria-hidden="true" style="color:black;font-size:15px;"></i></a>-->
					<? //echo " <b>|</b> ";?>
					<a href="#" onclick="return del_qual_det(<?echo $qvalue;?>);"><i class="fa fa-trash-o" aria-hidden="true" style="color:black;font-size:15px;"></i></a>
				</td>
				<?}?>
			</tr>
		<?
			}
		?>
		</tbody>
	</table>
	<input type="hidden" name="IsQualifyDet" id="IsQualifyDet" value=<?echo $m_cnt;?> />
</div>
<script type="text/javascript">
    $(".chosen").chosen();
</script>
