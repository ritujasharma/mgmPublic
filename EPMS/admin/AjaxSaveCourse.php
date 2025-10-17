<style>
table thead tr {
    background-color:#d8d6d4;
}
table thead th {
    font-size:12px;
    padding:3px !important;
    padding-left:05px !important;
}
table tbody td {
    font-size:12px;
    padding:2px !important;
    padding-left:05px !important;
}
.body_overlay {background-color: rgba(0, 0, 0, 0.6);z-index: 999;position: fixed;left: 0;top: 0;width: 100%;height: 100%;display: none;}
.body_overlay div {position:absolute;left:50%;top:50%;margin-top:-32px;margin-left:-32px;}
</style>
<?
require_once("../shared/shared_files.php");
extract($_POST);

$loginId=$_SESSION['login_id'];

if($_REQUEST['spcl_value']=='save_course')
{
	$CoCode=trim($CoCode);
    $CoCode = mysqli_real_escape_string($conn, $CoCode);
	$CoName=trim($CoName);
    $CoName = mysqli_real_escape_string($conn, $CoName);
	$CfCoShName=trim($CfCoShName);
    $CfCoShName = mysqli_real_escape_string($conn, $CfCoShName);

	$ValidArray=['sel_faculty','CfLevelId','CoCode','CoName','CfCoShName','CoPattern','CoYears','CoDuYears','CoMaxYr','CoMaxSn','CfCaryFrwrd','CoMediums','CoRegDist','CoSeatNo','CoAdmMode','CoCate','CoMarkList'];
	if(PARAM_CONFIG_MODE=="KKH")
	{
		// Remove element from array
	    $RemoveEle = array("CoMaxSn","CoSeatNo");
	    $ValidArray = array_diff($ValidArray, $RemoveEle);
	}
	foreach($ValidArray as $HtmlEle)
	{
		if($$HtmlEle=='')
		{
			new_alert('fa fa-warning', 'WARNING', 'Please Select / Enter All Fields...!', 'Red', 'close','','','',$HtmlEle);
			$SaveDetails="False";
			include("AjaxCourseTbl.php");
			exit();
		}
	}

	if($SaveDetails!="False")
	{
		$DupCheck=get_val("select CfCoId from Courses where CoCode='$CoCode' and CfFcId='$sel_faculty' and EntryStat='1' limit 1","CfCoId");
		if($DupCheck!='')
		{
			?><script>$("#CoCode").val("");</script><?
			$msg="Course Code Already In Use...!";
			$alert_type="Warning";
			new_alert('fa fa-warning', 'WARNING', $msg, 'Red', 'close','','','','');
			include("AjaxCourseTbl.php");
			exit();
		}

		if(sizeof($CoursesYrCode)!=sizeof(array_unique($CoursesYrCode)))
		{
			new_alert('fa fa-warning', 'WARNING', 'Year Code Should Be Unique...!', 'Red', 'close','','','','');
			exit();
		}
		elseif(sizeof($CoursesYrName)!=sizeof(array_unique($CoursesYrName)))
		{
			new_alert('fa fa-warning', 'WARNING', 'Year Name Should Be Unique...!', 'Red', 'close','','','','');
			exit();
		}
		elseif(sizeof($CoursesYrCode)!=sizeof(array_unique(array_filter($CoursesYrCode))))
		{
			new_alert('fa fa-warning', 'WARNING', 'Year Code Should Not Be Blank...!', 'Red', 'close','','','','');
			exit();
		}
		elseif(sizeof($CoursesYrName)!=sizeof(array_unique(array_filter($CoursesYrName))))
		{
			new_alert('fa fa-warning', 'WARNING', 'Year Name Should Not Be Blank...!', 'Red', 'close','','','','');
			exit();
		}
		
		if($DupCheck=='')
		{
			if(sizeof($CoMediums)>0)
			{
				$ImplodeCoMediums="|". implode("|",$CoMediums)."|";
			}
			
			if(sizeof($CoAdmMode)>0)
			{
				$ImplodeCoAdmMode="|". implode("|",$CoAdmMode)."|";
			}

			$is_branch="Y";
			if($IsExamDept=="Y") { $IsExamDept="1"; } else { $IsExamDept="0"; }
			if($IsAcadDept=="Y") { $IsAcadDept="1"; } else { $IsAcadDept="0"; }
			if($IsElgDept=="Y") { $IsElgDept="1"; } else { $IsElgDept="0"; }

			$CoFcCode=get_val("select FcCode from Faculty where CfFacId='$sel_faculty' limit 1","FcCode");
			$SqlCourse="insert into Courses (`CfCoId`, `CoCode`, `CoName`, `CoFcCode`, `CoRgPrfx`, `CoYears`, `CoDuYears`, `CoMaxYr`, `CoMaxSn`, `CoMediums`, `CoRegDist`, `CoSpSub`, `CoLedger`, `CoMarkList`, `CoPattern`, `CoRule`, `CoPassPc`, `CoProgCGPA`, `CoCBCS`, `CoPassCr`,`CoCalEC`, `is_branch`, `CfFcId`, `CfLevelId`, `CfCoShName`, `CfCaryFrwrd`, `IsExamDept`, `IsAcadDept`, `IsElgDept`, `CoStat`, `CoSeatNo`, `CoAdmMode`, `CoCate`, `EntryBy`, `EntryStat`, `EntryTime`, `IsScaleDown`) VALUES ('','$CoCode','$CoName','$CoFcCode',Null,'$CoYears','$CoDuYears','$CoMaxYr','$CoMaxSn','$ImplodeCoMediums','$CoRegDist',NULL,NULL,'$CoMarkList','$CoPattern',NULL,NULL,NULL,NULL,NULL,'$CoCalEC','$is_branch','$sel_faculty','$CfLevelId','$CfCoShName','$CfCaryFrwrd','$IsExamDept','$IsAcadDept', '$IsElgDept', '1','$CoSeatNo','$ImplodeCoAdmMode', '$CoCate', '$loginId','1','$CurrentTime','$IsScaleDown')"; 
			$ResCourse=fexecute($SqlCourse);
			$LastInsId = $conn->insert_id;

			$SqlUpdatePrevEntry="update CoursesYear set CoYearStat='0' where CoYearStat='1' and CoId='$LastInsId'";
			$ResUpdatePrevEntry=fexecute($SqlUpdatePrevEntry);

			foreach($CoursesYrSrNo as $YrIndex => $YrSrNo)
			{
				$YrCode=$CoursesYrCode[$YrIndex];
				$YrName=$CoursesYrName[$YrIndex];
				$SqlCoYear="INSERT INTO `CoursesYear`(`CoId`, `CoYearSrNo`, `CoYearCode`, `CoYearName`, `CoYearStat`) VALUES ('$LastInsId','$YrSrNo','$YrCode','$YrName','1')";
				$ResCoYear=fexecute($SqlCoYear);
			}
			
			$ValidArray=['CfLevelId','CoCode','CoName','CfCoShName','CoPattern','CoYears','CoMaxYr','CoMaxSn','CfCaryFrwrd','CoMediums','CoRegDist','CoSeatNo','CoAdmMode','CoCate','CoMarkList','IsScaleDown'];
			foreach($ValidArray as $HtmlEle)
			{
				?><script>$("#<? echo $HtmlEle;?>").val("");</script><?
			}

			$ValidArray=['IsExamDept','IsAcadDept','CoCalEC','IsElgDept','CoStat'];
			foreach($ValidArray as $HtmlEle)
			{
				?><script>$("#<? echo $HtmlEle;?>").prop("checked", false);</script><?
			}
			?><script>$(".CourseYearTbl").hide();</script><?php
			if($ResCourse)
			{
				new_alert('fa fa-success', 'Success', $CourseCaption. ' Details Saved Succsessfully...!', 'Green', 'close','','','','');
				include("AjaxCourseTbl.php");
				exit();
			}
			else 
			{
				new_alert('fa fa-warning', 'WARNING', 'Unable To Save '.$CourseCaption.' Details...!', 'Red', 'close','','','','');
				exit();
			}
		}
	}
}
elseif($_REQUEST['spcl_value']=='show_course')
{
	$ValidArray=['CfLevelId','CoCode','CoName','CfCoShName','CoPattern','CoYears','CoDuYears','CoMaxYr','CoMaxSn','is_branch','CfCaryFrwrd','CoCate','CoAdmMode','CoSeatNo','CoRegDist','CoMediums',"CoMarkList","IsScaleDown"];
	foreach($ValidArray as $HtmlEle)
	{
		?><script>$("#<? echo $HtmlEle;?>").val("");</script><?
	}

	$ValidArray=['CoCode'];
	foreach($ValidArray as $HtmlEle)
	{
		?><script>$("#<? echo $HtmlEle;?>").attr("disabled",false);</script><?
	}
	?><script>
	$(".CourseYearTbl").hide();
	$("#btn_save").val("Save");
	$('#btn_save').attr('onclick','return ajax_combo3("AjaxSaveCourse.php","#course_info","#course_display","",".body_overlay","save_course");');
	</script><?
	include("AjaxCourseTbl.php");
	exit();
}
elseif($_REQUEST['spcl_value']=='CourseCode')
{
	$ValidArray=['CoName','CfCoShName','CoPattern','CoYears','CoDuYears','CoMaxYr','CoMaxSn','is_branch','CfCaryFrwrd','CoCate','CoAdmMode','CoSeatNo','CoRegDist','CoMediums','CoMarkList'];
	foreach($ValidArray as $HtmlEle)
	{
		?><script>$("#<? echo $HtmlEle;?>").val("");</script><?
	}

	?><script>ajax_combo3("AjaxSaveCourse.php","#course_info","#course_display","",".body_overlay","ShowCourseList");</script><?
	$FacCode=get_val("select FcCode from Faculty where CfFacId='$sel_faculty' limit 1","FcCode");
	$LevelCode=get_val("select LevelCode from CtCourseLevel where LevelId='$CfLevelId' limit 1","LevelCode");
	
	if(AUTOCLGCODE=='True')
	{
		function GenerateCoCode($FacCode,$LevelCode,$CountCourse)
		{
			$CountCourse++;
			$StrLen=strlen($CountCourse);
			$Remainder=5-$StrLen;
			if($Remainder>=0)
			{
				$AppendZero="";
				for($i=0;$i<$Remainder;$i++)
				{
					$AppendZero=$AppendZero."0";
				}
				return $CoCode1=$FacCode.$LevelCode.$AppendZero.$CountCourse;
			}
		}

		$IsDup='False';
	    $k=1;
	    for($i=0;$i<$k;$i++)
	    {
	        if($IsDup=='False')
	        {
	            $Count=get_val("select count(CfCoId) as Counter from Courses where CfFcId='$sel_faculty' and CfLevelId='$CfLevelId'","Counter");
	        }

	    	$CoCode1=GenerateCoCode($FacCode,$LevelCode,$Count);
	    	$DupCoCode=get_val("select CoCode from Courses where CfFcId='$sel_faculty' and CfLevelId='$CfLevelId' and CoCode='$CoCode1' order by CfCoId desc limit 1","CoCode");
	        if($DupCoCode!='')
	        {
	            $Count=substr($DupCoCode,-2);
	            $IsDup='True';
	            $k=$k+1;
	        }
		}?><script>$("#CoCode").val("<? echo $CoCode1; ?>");</script> <?
	}
	?><script>$(".CourseYearTbl").hide();</script><?php
}
elseif($_REQUEST['spcl_value']=='delete_course')
{
	$del_id=$_REQUEST['del_id'];
	$CheckDependency[]=ReferentialIntegrity("cocolleges","id","CfCoId",$del_id,"1"," and EntryStat='1'");
	$CheckDependency[]=ReferentialIntegrity("branch","CfBrId","CfCoId",$del_id,"1"," and EntryStat='1'");
    if(!in_array('True',$CheckDependency))
    {
		$DelCourse="update Courses set EntryStat='0' where CfCoId='$del_id' limit 1";
		$DelRes=fexecute($DelCourse);

		$SqlUpdatePrevEntry="update CoursesYear set CoYearStat='0' where CoYearStat='1' and CoId='$del_id'";
		$ResUpdatePrevEntry=fexecute($SqlUpdatePrevEntry);
	}
	
	$ValidArray=['CfLevelId','CoCode','CoName','CfCoShName','CoPattern','CoYears','CoDuYears','CoMaxYr','CoMaxSn','is_branch','CfCaryFrwrd','CoCate','CoAdmMode','CoSeatNo','CoRegDist','CoMediums','CoMarkList','IsScaleDown'];
	foreach($ValidArray as $HtmlEle)
	{
		?><script>$("#<? echo $HtmlEle;?>").val("");</script><?
	}

	$ValidArray=['CoCode'];
	foreach($ValidArray as $HtmlEle)
	{
		?><script>$("#<? echo $HtmlEle;?>").attr("disabled",false);</script><?
	}

	$ValidArray=['IsExamDept','IsAcadDept','IsElgDept','CoStat'];
	foreach($ValidArray as $HtmlEle)
	{
		?><script>$("#<? echo $HtmlEle;?>").prop("checked", false);</script><?
	}

	?>
	<script>
	$("#btn_save").val("Save");
	$(".CourseYearTbl").hide();
	$('#btn_save').attr('onclick','return ajax_combo3("AjaxSaveCourse.php","#course_info","#course_display","",".body_overlay","save_course");');
	</script><?
	
	include("AjaxCourseTbl.php");
	if($DelRes)
	{
		new_alert('fa fa-check', 'Success', $CourseCaption.' Details Deleted Succsessfully...!', 'Green', 'close','','','','');
		exit();
	}
	if(in_array('True',$CheckDependency))
    {
        new_alert('fa fa-warning', 'WARNING', 'Referential Integrity : Unable To Delete Course Master Record...!', 'Red', 'close');
		exit();
	}
	else 
	{
		new_alert('fa fa-warning', 'WARNING', 'Unable To Delete '.$CourseCaption.' Details...!', 'Red', 'close','','','','');
		exit();
	}
}
elseif($_REQUEST['spcl_value']=='edit_course')
{
	$del_id=$_REQUEST['del_id'];
	$SqlEdit="select CfLevelId, CoCode, CoName, CfCoShName, CoPattern, CoYears, CoDuYears, CoMaxYr, CoMaxSn, CoCalEC, is_branch, CfCaryFrwrd, IsExamDept, IsAcadDept, IsElgDept, CoStat, CoMediums, CoRegDist, CoSeatNo, CoAdmMode, CoCate, CoMarkList, IsScaleDown from Courses where CfCoId='$del_id' limit 1";
	$ResEdit=fexecute($SqlEdit);
	$DataEdit=farray_fetch($ResEdit);
	extract($DataEdit);
	$ValidArray=['CfLevelId','CoCode','CoName','CfCoShName','CoPattern','CoYears','CoDuYears','CoMaxYr','CoMaxSn','CfCaryFrwrd','CoMediums','CoRegDist','CoSeatNo','CoAdmMode','CoCate',"CoMarkList",'IsScaleDown'];
	foreach($ValidArray as $HtmlEle)
	{
		?><script>$("#<? echo $HtmlEle;?>").val("<? echo $$HtmlEle; ?>");</script><?
	}

	// $ArrCoMediums='"'.implode('","',array_filter(explode("|",$CoMediums))).'"';
	// $ArrCoAdmMode='"'.implode('","',array_filter(explode("|",$CoAdmMode))).'"';
	
	// $Array1=['CoMediums','CoAdmMode'];
 //    $Array2=[$ArrCoMediums,$ArrCoAdmMode];
 //    foreach ($Array1 as $Index => $value) 
 //    {
 //        $Element=$Array2[$Index];
 //        ?> <!-- <script>$("#<?echo $value;?>").val([<? echo $Element; ?>]);</script> --> <?
	// }
	?>
	<script>
		$("#CoCode").attr("disabled",true);
		// Mamta
		setTimeout(function () { ajax_combo3("AjaxSaveCourse.php","#course_info","#dropDownSelect","",".body_overlay","CoAdmModeSelect", "<?php echo $CoAdmMode; ?>"); }, 1000);
		setTimeout(function () { ajax_combo3("AjaxSaveCourse.php","#course_info","#dropDownSelect","",".body_overlay","CoMediumsSelect", "<?php echo $CoMediums; ?>"); }, 1000);
	</script>
	<?
	
	$ValidArray=['IsExamDept','IsAcadDept','IsElgDept','CoCalEC','CoStat'];
	foreach($ValidArray as $HtmlEle)
	{
		?><script>$("#<? echo $HtmlEle;?>").prop("checked", false);</script><?
		if($$HtmlEle=="1")
		{
			?><script>$("#<? echo $HtmlEle;?>").prop("checked", true);</script><?
		}
	}
	
	if($CoPattern=='Y')
	{
		?><script>$("#MaxYrLabel").html("No. of Years<font color='red'>*</font>");</script><?
	}
	elseif($CoPattern=='S')
	{
		?><script>$("#MaxYrLabel").html("No. of Semesters<font color='red'>*</font>");</script><?
	}
	elseif($CoPattern=='M')
	{
		?><script>$("#MaxYrLabel").html("No. of Months<font color='red'>*</font>");</script><?
	}
	?>
	<script>
	$("#btn_save").val("Update");
	$('#btn_save').attr('onclick','return ajax_combo3("AjaxSaveCourse.php","#course_info","#course_display","",".body_overlay","update_course","<?php echo $del_id;?>")');
	ajax_combo3("AjaxSaveCourse.php","#course_info","#CourseYearMaster","",".body_overlay","CourseYearMaster","<?php echo $del_id; ?>");
	</script><?
	include("AjaxCourseTbl.php");
	exit();
}
elseif($_REQUEST['spcl_value']=='update_course')
{
	$CoName=trim($CoName);
    $CoName = mysqli_real_escape_string($conn, $CoName);
	$CfCoShName=trim($CfCoShName);
    $CfCoShName = mysqli_real_escape_string($conn, $CfCoShName);

	$ValidArray=['CfLevelId','CoName','CfCoShName','CoPattern','CoYears','CoDuYears','CoMaxYr','CoMaxSn','CfCaryFrwrd','CoAdmMode','CoMediums','CoRegDist','CoSeatNo','CoCate','CoMarkList'];
	if(PARAM_CONFIG_MODE=="KKH")
	{
		// Remove element from array
	    $RemoveEle = array("CoMaxSn","CoSeatNo");
	    $ValidArray = array_diff($ValidArray, $RemoveEle);
	}
	foreach($ValidArray as $HtmlEle)
	{
		if($$HtmlEle=='')
		{
			new_alert('fa fa-warning', 'WARNING', 'Please Select / Enter All Fields...!', 'Red', 'close','','','',$HtmlEle);
			$SaveDetails="False";
			include("AjaxCourseTbl.php");
			exit();
		}
	}
	
	if(sizeof($CoursesYrCode)!=sizeof(array_unique($CoursesYrCode)))
	{
		new_alert('fa fa-warning', 'WARNING', 'Year Code Should Be Unique...!', 'Red', 'close','','','','');
		exit();
	}
	elseif(sizeof($CoursesYrName)!=sizeof(array_unique($CoursesYrName)))
	{
		new_alert('fa fa-warning', 'WARNING', 'Year Name Should Be Unique...!', 'Red', 'close','','','','');
		exit();
	}
	elseif(sizeof($CoursesYrCode)!=sizeof(array_unique(array_filter($CoursesYrCode))))
	{
		new_alert('fa fa-warning', 'WARNING', 'Year Code Should Not Be Blank...!', 'Red', 'close','','','','');
		exit();
	}
	elseif(sizeof($CoursesYrName)!=sizeof(array_unique(array_filter($CoursesYrName))))
	{
		new_alert('fa fa-warning', 'WARNING', 'Year Name Should Not Be Blank...!', 'Red', 'close','','','','');
		exit();
	}

	if($IsExamDept=="Y") { $IsExamDept="1"; } else { $IsExamDept="0"; }
	if($IsAcadDept=="Y") { $IsAcadDept="1"; } else { $IsAcadDept="0"; }
	if($IsElgDept=="Y") { $IsElgDept="1"; } else { $IsElgDept="0"; }
	if($CoCalEC=="Y") { $CoCalEC="1"; } else { $CoCalEC="0"; }

	if(sizeof($CoMediums)>0)
	{
		$ImplodeCoMediums="|". implode("|",$CoMediums)."|";
	}
	
	if(sizeof($CoAdmMode)>0)
	{
		$ImplodeCoAdmMode="|". implode("|",$CoAdmMode)."|";
	}
	
	$del_id=$_REQUEST['del_id'];
	$UpdCourse="update Courses set CfLevelId='$CfLevelId', CoCate='$CoCate', CoName='$CoName',CfCoShName='$CfCoShName',CoPattern='$CoPattern',CoYears='$CoYears',CoMaxYr='$CoMaxYr',CoDuYears='$CoDuYears',CoMaxSn='$CoMaxSn', CfCaryFrwrd='$CfCaryFrwrd', IsExamDept='$IsExamDept', IsAcadDept='$IsAcadDept', IsElgDept='$IsElgDept', CoCalEC='$CoCalEC', CoStat='1', CoMediums='$ImplodeCoMediums', CoRegDist='$CoRegDist', CoSeatNo='$CoSeatNo', CoAdmMode='$ImplodeCoAdmMode', CoMarkList='$CoMarkList', IsScaleDown='$IsScaleDown' where CfCoId='$del_id' limit 1"; 
	$ResCourse=fexecute($UpdCourse);

	$SqlUpdatePrevEntry="update CoursesYear set CoYearStat='0' where CoYearStat='1' and CoId='$del_id'";
	$ResUpdatePrevEntry=fexecute($SqlUpdatePrevEntry);

	foreach($CoursesYrSrNo as $YrIndex => $YrSrNo)
	{
		$YrCode=$CoursesYrCode[$YrIndex];
		$YrName=$CoursesYrName[$YrIndex];
		$SqlCoYear="INSERT INTO `CoursesYear`(`CoId`, `CoYearSrNo`, `CoYearCode`, `CoYearName`, `CoYearStat`) VALUES ('$del_id','$YrSrNo','$YrCode','$YrName','1')";
		$ResCoYear=fexecute($SqlCoYear);
	}

	?><script>$("#CoCode").attr("disabled",false);</script><?
	
	$ValidArray=['CfLevelId','CoCode','CoName','CfCoShName','CoPattern','CoYears','CoDuYears','CoMaxYr','CoMaxSn','is_branch','CfCaryFrwrd','CoCate','CoAdmMode','CoSeatNo','CoRegDist','CoMediums',"CoMarkList","IsScaleDown"];
	foreach($ValidArray as $HtmlEle)
	{
		?><script>$("#<? echo $HtmlEle;?>").val("");</script><?
	}
	
	$ValidArray=['IsExamDept','IsAcadDept','CoCalEC','IsElgDept','CoStat'];
	foreach($ValidArray as $HtmlEle)
	{
		?><script>$("#<? echo $HtmlEle;?>").prop("checked", false);</script><?
	}
	?>
	<script>
	$("#btn_save").val("Save");
	$(".CourseYearTbl").hide();
	$('#btn_save').attr('onclick','return ajax_combo3("AjaxSaveCourse.php","#course_info","#course_display","",".body_overlay","save_course");');
	ajax_combo3("AjaxSaveCourse.php","#course_info","#CoMediumsId","",".body_overlay","CoMediumsShow");
	</script><?

	include("AjaxCourseTbl.php");
	if($ResCourse)
	{
		new_alert('fa fa-success', 'Success', $CourseCaption.' Details Updated Succsessfully...!', 'Green', 'close','','','','');
		exit();
	}
	else {
		new_alert('fa fa-warning', 'WARNING', 'Unable To Update '. $CourseCaption .' Details...!', 'Red', 'close','','','',$HtmlEle);
		exit();
	}
}
elseif($_REQUEST['spcl_value']=='CoMediumsShow') 
{
	?> <label>Course Medium<font color="red">*</font></label><?
	$SqlLang="select LangId, LangName from LanguageMaster where LangStat='1' order by LangName";
	sel_property("CoMediums",$SqlLang,'LangId','LangName',$CoMediums,'0','0','','form-control input-sm','',$onclick,$AllId,$AllLabel,"1");
}
elseif($_REQUEST['spcl_value']=='CourseYearMaster')
{
	if($CoDuYears<=0 and $CoDuYears!='')
	{
		?><script>$("#CoDuYears").val('');</script><?
		new_alert('fa fa-warning', 'WARNING', 'Course Duration In Years Should Be Greater Than Zero...!', 'Red', 'close','','','','CoDuYears');
		exit();
	}
	elseif($CoDuYears!='')
	{
		?>
		<script>$(".CourseYearTbl").show();</script>
		<table id="myTable" class="table table-hover CourseYearTbl">
			<thead>
				<tr>
					<th style="text-align:center;">Year Sequence</th>
					<th style="text-align:center;">Year Code</th>
					<th style="text-align:center;">Year Name</th>
				</tr>
			</thead>
			<tbody>
		<?php
		if($_REQUEST['del_id']!='')
		{
			$CoId=$_REQUEST['del_id'];
			$SqlYearMaster="select CoYearSrNo, CoYearCode, CoYearName from CoursesYear where CoId='$CoId' and CoYearStat='1'";
			$ResYearMaster=fexecute($SqlYearMaster);
			while($GetYearMaster=farray_fetch($ResYearMaster))
			{
				extract($GetYearMaster);
				$ArrCoYearSrNo[]=$CoYearSrNo;
				$ArrCoYearCode[]=$CoYearCode;
				$ArrCoYearName[]=$CoYearName;
			}
		}

		for($YearId=0;$YearId<$CoDuYears;$YearId++)
		{
			$YearSrNo=$YearId+1;
			?>
			<tr>
				<td style="text-align:center;"><input type='text' name='CoursesYrSrNo[]' id='CoursesYrSrNo' size='05' value='<?php echo $YearSrNo;?>' readonly></td>
				<td style="text-align:center;"><input type='text' name='CoursesYrCode[]' id='CoursesYrCode' size='15' value='<?php echo $ArrCoYearCode[array_search($YearSrNo,$ArrCoYearSrNo)]; ?>'></td>
				<td style="text-align:center;"><input type='text' name='CoursesYrName[]' id='CoursesYrName' size='45' value='<?php echo $ArrCoYearName[array_search($YearSrNo,$ArrCoYearSrNo)]; ?>'></td>
			</tr>
			<?php
		}
		?>
			</tbody>
		</table>
		<?php
	}
}
elseif($_REQUEST['spcl_value']=='ShowCourseList')
{
	include("AjaxCourseTbl.php");
	exit();
}
elseif($_REQUEST['spcl_value']=='CoAdmModeSelect')
{
	$CoAdmMode=$_REQUEST['del_id'];
	$ArrCoAdmMode=implode(',',array_filter(explode("|",$CoAdmMode)));
	// print_r($ArrEsMustPassEsId);
	?><script type="text/javascript"> SetSelectedValues("CoAdmMode","<? echo $ArrCoAdmMode; ?>"); </script><?
}
elseif($_REQUEST['spcl_value']=='CoMediumsSelect')
{
	$CoMediums=$_REQUEST['del_id'];
	$ArrCoMediums=implode(',',array_filter(explode("|",$CoMediums)));
	// print_r($ArrEsMustPassEsId);
	?><script type="text/javascript"> SetSelectedValues("CoMediums","<? echo $ArrCoMediums; ?>"); </script><?
}
?>
<link rel="stylesheet" href="../css/multiselect.css" type="text/css">
<script type="text/javascript" src="../js/multiselect.js"></script>
<script>
// Mamta Function to set selected values in multi select dropdown
	function SetSelectedValues(ElementId,PHPValue)
	{
		// HTML element Id
		$("#"+ElementId).multiselect({
		selectedText: "#"+ElementId,
		includeSelectAllOption: true
		});
		// Store PHP value in JS variable
		var str = PHPValue;
		var selectedOptions = str.split(",");
		// alert(selectedOptions);
		for(var i in selectedOptions)
		{
			var optionVal = selectedOptions[i];
			// alert(optionVal);
			$("#"+ElementId).find("option[value="+optionVal+"]").prop("selected", "selected");
		}
		$("#"+ElementId).multiselect('refresh');
	}

</script>