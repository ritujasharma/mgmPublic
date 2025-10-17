<?php 
require_once("../shared/shared_files.php");
extract($_POST);
$login_id=$_SESSION['login_id'];
$SpclValue=$_REQUEST['spcl_value'];
$fact_login=$_SESSION['froleid'];
$scrut_login=$_SESSION['scroleid'];
$hod_login=$_SESSION['hroleid'];


$mode=$_GET['mode']; 
$DelId=$_REQUEST['del_id'];
$stu_count=$_REQUEST['no_of_stu'];
$sel_subject=$_REQUEST['sel_pracsubject'];

if ($SpclValue=='Td_Exam') 
{
	$ArrBlank=['ExmId','FacId','sel_course','sel_branch','EmId','sel_pracsubject','sel_center','sel_college','no_of_stu'];
	foreach($ArrBlank as $Element)
    {
        ?><script>$("#<?echo $Element;?>").val("");</script><?
    }
    ?> <script type="text/javascript">
    	$("#ShowList").hide();
    </script> <?
	select_exm_def("","","","form-control input-sm",$disabled,"where ExmStat='1' and SnNo='$sel_session'",$onclick,'','1','');
}
elseif ($SpclValue=='Td_Fac') 
{
	$ArrBlank=['FacId','sel_course','sel_branch','EmId','sel_pracsubject','sel_center','sel_college','no_of_stu'];
	foreach($ArrBlank as $Element)
    {
        ?><script>$("#<?echo $Element;?>").val("");</script><?
    }
    ?> <script type="text/javascript">
    	$("#ShowList").hide();
    </script> <?
	select_faculty("","1","","","form-control input-sm",$disabled,'ajax_combo3("assign_student_pr_save.php","#assign_student","#td_course","",".body_overlay","Td_Course")',"","FacId","FacId","1");
}
elseif ($SpclValue=='Td_Course') 
{
	$ArrBlank=['sel_course','sel_branch','EmId','sel_pracsubject','sel_center','sel_college','no_of_stu'];
	foreach($ArrBlank as $Element)
    {
        ?><script>$("#<?echo $Element;?>").val("");</script><?
    }
    ?> <script type="text/javascript">
    	$("#ShowList").hide();
    </script> <?
	$condition="where CfFcId='$FacId'";
    select_course($condition,"1","","","form-control input-sm",$disabled,'ajax_combo3("assign_student_pr_save.php","#assign_student","#td_branch","",".body_overlay","Td_Branch");','','','','1','','','','','','','','1');
    $condition="";
}
elseif ($SpclValue=='Td_Branch') 
{
	$ArrBlank=['sel_branch','EmId','sel_pracsubject','sel_center','sel_college','no_of_stu'];
	foreach($ArrBlank as $Element)
    {
        ?><script>$("#<?echo $Element;?>").val("");</script><?
    }
    ?> <script type="text/javascript">
    	$("#ShowList").hide();
    </script> <?
	select_branch("1","","","form-control input-sm",$disabled,"",'ajax_combo3("assign_student_pr_save.php","#assign_student","#DivExam","",".body_overlay","Exam");','','1');
}
elseif ($SpclValue=='Exam') 
{
	$ArrBlank=['EmId','sel_pracsubject','sel_center','sel_college','no_of_stu'];
	foreach($ArrBlank as $Element)
    {
        ?><script>$("#<?echo $Element;?>").val("");</script><?
    }
    ?> <script type="text/javascript">
    	$("#ShowList").hide();
    </script> <?
	select_exam("1","","","form-control input-sm",$disabled," and EmId in (select EmId from Exams where CfCoId='$sel_course' and CfBrId='$sel_branch' and EntryStat='1')",'ajax_combo3("assign_student_pr_save.php","#assign_student","#Td_Subject","",".body_overlay","Subject");',"","","","1");
}
elseif ($SpclValue=='Subject') 
{
	$ArrBlank=['sel_pracsubject','sel_center','sel_college','no_of_stu'];
	foreach($ArrBlank as $Element)
    {
        ?><script>$("#<?echo $Element;?>").val("");</script><?
    }
    ?> <script type="text/javascript">
    	$("#ShowList").hide();
    </script> <?
	select_practicalsubject("1",$required,$size,"form-control input-sm",$disabled,$condition,'ajax_combo3("assign_student_pr_save.php","#assign_student","#Td_Center","",".body_overlay","Center");','');
}
elseif ($SpclValue=='Center') 
{
	$ArrBlank=['sel_center','sel_college','no_of_stu'];
	foreach($ArrBlank as $Element)
    {
        ?><script>$("#<?echo $Element;?>").val("");</script><?
    }
	?> <script type="text/javascript">
    	$("#ShowList").hide();
    </script> <?
    if (PARAM_CONFIG_MODE=='MGM') 
	{
	 	$FacCond="CfFcId='$FacId' and";
	}
	select_center("1",$required,$size,"form-control input-sm",$disabled," where $FacCond CgId IN(SELECT CgId from ". TABLE_ASSIGN_COLLEGE ." where FcId='$FacId' and CoId='$m_sel_course'and BrId='$sel_branch' and EmId='$EmId' and Sub_id like '%|$sel_subject|%' and Centre_type='PR' and ExmId='$ExmId' and EntryStat='1')",'ajax_combo3("assign_student_pr_save.php","#assign_student","#Td_College","",".body_overlay","CollegeList");','1');
}
elseif ($SpclValue=='CollegeList') 
{
	$ArrBlank=['sel_college','no_of_stu'];
	foreach($ArrBlank as $Element)
    {
        ?><script>$("#<?echo $Element;?>").val("");</script><?
    }
	?> <script type="text/javascript">
    	$("#ShowList").hide();
    </script> <?
    
	$ClbCentId=get_val("select ClbCentId from PracticalTimeTable where SnNo='$sel_session' and FacId='$FacId' and CoId='$sel_course' and BrId='$sel_branch' and EmId='$EmId' and CgId='$sel_center' and EntryStat='1' and ExmId='$ExmId' and SubId='$sel_subject' ","ClbCentId"); 
	$ClubCenter=array_filter(explode("|", $ClbCentId));
	array_unshift($ClubCenter,$sel_center);
	if (PARAM_CONFIG_MODE=='MUHS') 
	{
		$ClubCentCond="and CgId in ( '" . implode($ClubCenter, "', '") . "' )";
	}
	if (PARAM_CONFIG_MODE=='MGM') 
	{
	 	$FacCond="CfFcId='$FacId' and";
		$ColMailCond=" where $FacCond  CgId IN(select CfCgId from ". TABLE_COCOLLEGES ." where CfCoId ='$m_sel_course' and SnNo='$m_sel_session')";
	}
	else
	{
		$ColMailCond="where CgId IN(select CfCgId from ". TABLE_COCOLLEGES ." where CfCoId ='$m_sel_course') $ClubCentCond ";
	}
	select_college("1","","","form-control input-sm",$disabled,$ColMailCond,"",'ajax_combo3("assign_student_pr_save.php","#assign_student","#ShowList","",".body_overlay","ShowCollegeList");',"1");
}
elseif ($SpclValue=='SaveCollege') 
{
	$ValidArray=['sel_session','ExmId','FacId','sel_course','sel_branch','EmId','sel_pracsubject','sel_center','sel_college'];
	foreach($ValidArray as $HtmlEle)
    {
        if($$HtmlEle=='')
        {
            new_alert('fa fa-warning', 'WARNING', 'Please Select / Enter All Fields...!', 'Red', 'close','','','',$HtmlEle);
            exit();
        }
    }
	if ($no_of_stu==0 or $no_of_stu=='') 
	{
		new_alert('fa fa-warning', 'Warning', 'Student Count Should Be GreatrThan Zero...!', 'Red', 'close','','','','');
        exit();
	}
	$check_duplicate=get_val("select count(*) as cnt from ". TABLE_ASSIGN_STUDENT . " WHERE SnNo='$m_sel_session' and ExmId='$ExmId' and FacId='$FacId' and CoId='$m_sel_course' and BrId='$sel_branch' and EmId='$EmId' and EsId='$sel_subject' and CgId='$sel_college' and CenterId='$sel_center' limit 1 ","cnt");
	if ($check_duplicate!=0) 
	{	
		new_alert('fa fa-warning', 'Warning', 'Student Allready Assigned To Center...!', 'Red', 'close','','','','');
        exit();
    }
	$sql="INSERT INTO ". TABLE_ASSIGN_STUDENT ." (`SnNo`, `ExmId`, `FacId`, `CoId`, `BrId`, `EmId`, `EsId`, `CgId`, `CenterId`, `Stu_count`) VALUES ('$m_sel_session','$ExmId','$FacId','$m_sel_course','$sel_branch','$EmId','$sel_subject','$sel_college','$sel_center','$stu_count')";
	$res=fexecute($sql);
	if($res)
	{
		new_alert('fa fa-check', 'Success', 'Student Assigned To Center Successfully...!', 'Green', 'close','','','','');
		?>
		<script type="text/javascript">
			ajax_combo3("assign_student_pr_save.php","#assign_student","#ShowList","",".body_overlay","ShowCollegeList");
		</script>
		<?
        exit();
	}
	else
	{
		new_alert('fa fa-warning', 'Warning', 'Failed Assigned Student To Center...!', 'Red', 'close','','','','');
        exit();
	}
	
}
elseif ($SpclValue=='DeletId') 
{
	$sql_del="DELETE FROM ". TABLE_ASSIGN_STUDENT ." WHERE id='$DelId'";
	$res=fexecute($sql_del);
	if ($res) 
	{
		new_alert('fa fa-check', 'Success', 'Assigned Student Deleted Successfully...!', 'Green', 'close','','','','');
		?>
		<script type="text/javascript">
			ajax_combo3("assign_student_pr_save.php","#assign_student","#ShowList","",".body_overlay","ShowCollegeList");
		</script>
		<?
        exit();
	}
	else
	{
		new_alert('fa fa-warning', 'Warning', 'Failed Assigned Student To Delete...!', 'Red', 'close','','','','');
        exit();
	}
}
elseif ($SpclValue=='ShowCollegeList') 
{
	$ArrBlank=['no_of_stu'];
	foreach($ArrBlank as $Element)
    {
        ?><script>$("#<?echo $Element;?>").val("");</script><?
    }
    if ($sel_college!='') 
    {	
		?> <script type="text/javascript">
	    	$("#ShowList").show();
	    </script> <?
	}
	$CtAdmForm=get_val("select count(c.RgNo) as RgNoCount from CtStuWrkFlwElgMaster as c inner join ExamForms as e on c.RgNo=e.EfRgId where c.SnNo='$m_sel_session' and c.ExmId='$ExmId' and c.WrkFlwId='5' and c.EmId='$EmId' and c.ElgStat='1' and c.Extra1 like '%|$sel_subject|%' and c.CgId ='$sel_college' and c.SnNo=e.SnNo and c.ExmId=e.ExmId and c.EmId=e.EfEmId and c.CgId=e.EfCgId order by e.EfRollNo ","RgNoCount");
	?>
	<script type="text/javascript">
		$("#no_of_stu").val("<? echo $CtAdmForm; ?>");
	</script>

	<div class="container-fluid">
		<div class="col-md-12">

		<h4>Practical College Student Appearing List</h4>
			<div class="row">
				<div class="table-responsive">
					<table class="table mytable table-hover table-bordered table-inverse" style="margin-bottom:0px;">
						<tr style="background-color: #d8d6d4; color: Black;font-family:arial;">
							<th width="10%" style="padding-left:10px;">Name Of Exam</th>
							<th width="10%" style="text-align:left;padding-left:10px;">Course</th>
							<th width="10%" style="text-align:left;padding-left:10px;">Branch</th>
							<th width="10%" style="text-align:left;padding-left:10px;">Exam</th>
							<th width="10%" style="text-align:left;padding-left:10px;">Subject</th>
							<th width="10%" style="text-align:left;padding-left:10px;">College Name</th>
							<th width="10%" style="text-align:left;padding-left:10px;">Practical Center</th>
							<th width="10%" style="text-align:center;">No Of Students</th>
							<th width="10%" style="text-align:center;">Action</th>
						</tr>
					
						<?
						$query="select * from CtAssign_student_pr where ExmId='$ExmId' and SnNo='$m_sel_session'";
						$res=fexecute($query);
						while ($data=farray_fetch($res)) 
						{
							$id=$data['id'];
							$ExmId1=$data['ExmId'];
							$sn_name=get_val("select ExmFullName from " . TABLE_DEFINE_EXM . " where ExmId='$ExmId1' ","ExmFullName"); 
							
							$course=$data['CoId'];
							$course_name=get_val("select CoName from ". TABLE_COURSES ." where CfCoId='$course'","CoName");
							
							$BrId=$data['BrId'];
							
							$branch_name=get_val("select branch_name from ". TABLE_BRANCH ." where CfBrId='$BrId'","branch_name");
							
							$Exam=$data['EmId'];
							$Exam_name=get_val("select EmName from ". TABLE_EXAMS ." where EmId='$Exam'","EmName");
							
							$subject=$data['EsId'];
							$subject_code=get_val("select EsCode from ". TABLE_EXAMSUB ." where EsId='$subject'","EsCode");
							$subject_name=get_val("select EsName from ". TABLE_EXAMSUB ." where EsId='$subject'","EsName");
							
							
							$college=$data['CgId'];
							$college_code=get_val("select CgCode from ". TABLE_COLLEGE ." where CgId='$college'","CgCode");
							$college_name=get_val("select CgName from ". TABLE_COLLEGE ." where CgId='$college'","CgName");
							
							$center=$data['CenterId'];
							$center_code=get_val("select CgCode from ". TABLE_COLLEGE ." where CgId='$center'","CgCode");
							$center_name=get_val("select CgName from ". TABLE_COLLEGE ." where CgId='$center'","CgName");
							
							$student_count=$data['Stu_count'];

					 ?>
							<tr>
								<td width="10%" style="padding-left:10px;"><? echo $sn_name;?></td>
								<td width="10%" style="padding-left:10px;"><? echo $course_name;?></td>
								
								<td width="10%" style="padding-left:10px;text-align:left;"><? echo $branch_name;?></td>

								<td width="10%" style="padding-left:10px;"><? echo $Exam_name;?></td>
								<td width="10%" style="padding-left:10px;"><? echo $subject_code.'-'.' '.$subject_name; ?></td>	
								<td width="10%" style="padding-left:10px;"><? echo $college_code.'-'.' '.$college_name; ?></td>
								<td width="10%" style="padding-left:10px;"><? echo $center_code.'-'.' '.$center_name;?></td>
								<td width="10%" style="padding-left:10px;text-align:center"><? echo $student_count;?></td>
								<td width="10%" style="padding-left:10px;text-align:center;padding-top: 12px;"> 
									<a href="#" class="btn btn-danger btn-xs" onclick="return del_sess(<?echo $id; ?>);">Delete</a>
								</td>
							</tr>
							
							<? } ?>
					</table>
				</div>
			</div>
		</div>
	</div>

	<?
}

?>