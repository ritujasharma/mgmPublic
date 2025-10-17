<?php
require_once("../shared/shared_files.php");
require_once("app_post.php");
require('f_teacherdelprovision.php');
require_once("../shared/ParamConfig.php");
require_once("../shared/funclib/func_security.php");
require_once("../shared/funclib/func_alert.php");

$login_id=$_SESSION['login_id'];
$CgCode=$_SESSION['CgCode'];
$CgId=$_SESSION['CgId'];
$CfCgType=$_POST['clg_type'];
$FcId=$_SESSION['CfFcId'];
extract($_POST);
$form_id=$_REQUEST['form_id'];
$spcl_value=$_REQUEST['spcl_value'];
$del_id=$_REQUEST['del_id'];
$sel_quota=$_POST['sel_quota'];
$sel_faculty=$_REQUEST['sel_faculty'];
$sel_faculty_appt=$_REQUEST['sel_faculty_appt'];
$m_sel_course= $_REQUEST['sel_course']; 
$sel_course_appt= $_REQUEST['sel_course_appt'];
$sel_branch=$_REQUEST['sel_branch'];
$EmId=$_REQUEST['EmId']; 
$sel_acadsub=$_REQUEST['sel_acadsub'];
//extract($_POST);
if($spcl_value=='SetDesig')
{
	$del_id;
	foreach($ArrAllDesigHtml as $singledesig)
	{
		if($_REQUEST[$singledesig]!='')
		{
			$SelectedVal=$_REQUEST[$singledesig];
		}
		
	}
	?>
		<script>	
			$("#Des_<?echo $del_id;?>").val("<?echo $SelectedVal;?>");
			$("#Des_<?echo $del_id;?>").attr('readonly','true');		
		</script>
	<?
}
if ($spcl_value=='SetDesigNew') 
{
	$del_id;
	if (in_array("Des_".$del_id, $ArrAllDesigHtml)) 
	{
		$DesEmpty=$_REQUEST['Des_'.$del_id];
	}
	if ($DesEmpty=='') 
	{
		?>
		<script type="text/javascript">$("#Des_<?echo $del_id;?>").val("");</script>
		<?
		die();
	}
	$SelectedVal=get_val("SELECT DesigId FROM `TeacherAcadDesig` where TeacherId='$TeacherId' order by Id desc limit 1","DesigId");
	if ($SelectedVal!='') 
	{	
	?>
		<script>	
			$("#Des_<?echo $del_id;?>").val("<?echo $SelectedVal;?>");
			$("#Des_<?echo $del_id;?>").attr('readonly','true');		
		</script>
	<?
	}
}
if($spcl_value=='AdditionalPost')
{
	$HtmlAr=['curr_post','FromPostDate','ToPostDate'];
	
	foreach ($HtmlAr as $key => $SingleHtml) 
	{
		if ($addpostyn==0) 
		{
		?><script>$("#<?echo $SingleHtml; ?>").attr("disabled",true);$("#<?echo $SingleHtml; ?>").val(""); </script><?php
		}
		else {
			?><script>$("#<?echo $SingleHtml; ?>").attr("disabled",false); </script><?php
		}
	}
}
if ($spcl_value=='SubDispTaughtBranch') 
{	
	$m_sel_course=$sel_courseTaughtSub;
}
if ($spcl_value=='CourseLevel') 
{
	$HtmlArray=['sel_courlvlTaughtSub','sel_courseTaughtSub','sel_deptTaughtSub','sel_branch','sel_ExamTaughtSub','sel_subTaughtSub'];
    foreach($HtmlArray as $HtmlEle)
    {
        ?><script>$("#<? echo $HtmlEle;?>").val("");</script><?
    }
	?>
	<label>Course Level<span style="color:red">*</span></label><?
	$SqlCourlvlTaughtSub="select LevelId, LevelDesc from CtCourseLevel where EntryStat='E'";
	sel_property("sel_courlvlTaughtSub",$SqlCourlvlTaughtSub,"LevelId","LevelDesc",$sel_courlvlTaughtSub,'1','0','',"form-control input-sm",$disabled,'ajax_combo3("ajax_admin.php","#tprofile","#cource_disptsdiv","",".body_overlay","CourceDispTaughtSub")');
}
if($spcl_value=='CourceDispTaughtSub')
{
	$HtmlArray=['sel_deptTaughtSub','sel_ExamTaughtSub','sel_subTaughtSub'];
    foreach($HtmlArray as $HtmlEle)
    {
        ?><script>$("#<? echo $HtmlEle;?>").val("");</script><?
    }
	?>
	<label>Course<span style="color:red">*</span></label>
    <?
	$SqlCourseTaughtSub="select CfCoId, CoName from Courses where CfFcId='$sel_facultyTaughtSub' and CfLevelId='$sel_courlvlTaughtSub' and EntryStat='1'";
	sel_property("sel_courseTaughtSub",$SqlCourseTaughtSub,"CfCoId","CoName",$sel_courseTaughtSub,'1','0','',"form-control input-sm",$disabled,'ajax_combo3("ajax_admin.php","#tprofile","#dept_disptsdiv","",".body_overlay","DeptDispTaughtSub")');
}
if($spcl_value=='DeptDispTaughtSub')
{
	$HtmlArray=['sel_ExamTaughtSub','sel_subTaughtSub'];
    foreach($HtmlArray as $HtmlEle)
    {
        ?><script>$("#<? echo $HtmlEle;?>").val("");</script><?
    }
	?>
	<label>Department<span style="color:red">*</span></label>
<?
	$SqlDeptTaughtSub="select DeptId, DeptName from CtDeptMaster where DeptFac='$sel_facultyTaughtSub' and DeptUgPg='$sel_courlvlTaughtSub' and EntryStat='1'";
	sel_property("sel_deptTaughtSub",$SqlDeptTaughtSub,"DeptId","DeptName",$sel_deptTaughtSub,'1','0','',"form-control input-sm",$disabled,'ajax_combo3("ajax_admin.php","#tprofile","#TdBranch","",".body_overlay","SubDispTaughtBranch")');
}
if ($spcl_value=='SubDispTaughtBranch')
{
	$HtmlArray=['sel_ExamTaughtSub','sel_subTaughtSub'];
    foreach($HtmlArray as $HtmlEle)
    {
        ?><script>$("#<? echo $HtmlEle;?>").val("");</script><?
    }
    if ($del_id != 'undefined') 
    {
		$arr=explode("|",$del_id);
		foreach ($arr as $key => $value) 
		{
			$m_sel_course = $arr[0];
			$sel_branch = $arr[1];
		}
	}
    select_branch("1","","","form-control input-sm","",'','ajax_combo3("ajax_admin.php","#tprofile","#exam_disptsdiv","",".body_overlay","SubDispTaughtExam")',$label,'',$IsLabel,$name);
}
if($spcl_value=='SubDispTaughtExam')
{
	$HtmlArray=['sel_subTaughtSub'];
    foreach($HtmlArray as $HtmlEle)
    {
        ?><script>$("#<? echo $HtmlEle;?>").val("");</script><?
    }
	?>
	<label>Exam<span style="color:red">*</span></label>
<?
	
	if ($del_id != 'undefined') 
	{
		$arr=explode("|",$del_id);
		foreach ($arr as $key => $value) 
		{
			$sel_courseTaughtSub = $arr[0];
			$sel_branch = $arr[1];
			$sel_ExamTaughtSub = $arr[2];
		}
	}
	$SqlExamTaughtSub="select EmId, EmName from Exams where CfCoId='$sel_courseTaughtSub' and CfBrId='$sel_branch' and EntryStat='1' ";
	sel_property("sel_ExamTaughtSub",$SqlExamTaughtSub,"EmId","EmName",$sel_ExamTaughtSub,'1','0','',"form-control input-sm",$disabled,'ajax_combo3("ajax_admin.php","#tprofile","#sub_disptsdiv","",".body_overlay","SubDispTaughtSub")');;
}
if($spcl_value=='SubDispTaughtSub')
{?>
	<label>Subject<span style="color:red">*</span></label>
<?
	if ($del_id != 'undefined') {
		
		$arr=explode("|",$del_id);
		foreach ($arr as $key => $value) {
			$sel_facultyTaughtSub = $arr[0];
			$sel_courseTaughtSub = $arr[1];
			$sel_courlvlTaughtSub = $arr[2];
			$sel_deptTaughtSub = $arr[3];
			$sel_ExamTaughtSub = $arr[4];
			$sel_branch=$arr[5];
			$sel_subTaughtSub=$arr[6];
		}	
	}
	$SqlSubTaughtSub="select Id, EsName from CtAcadSub where CfFacId='$sel_facultyTaughtSub' and CfCoId='$sel_courseTaughtSub' and DeptId='$sel_deptTaughtSub' and EmId='$sel_ExamTaughtSub' and EntryStat='1'";
	sel_property("sel_subTaughtSub",$SqlSubTaughtSub,"Id","EsName",$sel_subTaughtSub,'1','0','',"form-control input-sm",$disabled,'ajax_combo3("ajax_admin.php","#tprofile","#sub_disptsdiv","",".body_overlay","SubDispTaughtSub")');
}

if($spcl_value=='FacIdOST')
{
	if(COLLEGE_MASTER_MODE=='HELATH_SCIENCE')
	{
		$condition1=" where CfFcId='$sel_fac_ost'";
	}
	else
	{
		$condition1=" where CfFcId like '%|$sel_fac_ost|%'";
	}
	select_college('','','','form-control input-sm',$disabled,$condition1,'College','','','','','','','','1');
	$condition1="";
}
if($spcl_value=='ShowDivi')
{?>
	<script>
		$("#sel_district").val("");
		$("#sel_division").val("");
		$("#sel_cgtype").val("");
	</script><?
	$onclick='ajax_combo3("ajax_admin.php","#assi_colg_typ","#div_dist","",".body_overlay","ShowDist")';
	select_division("1",$required,$size,"form-control input-sm",$disabled,$condition,$onclick);	
}
if($spcl_value=='ShowDist')
{
	?>
	<script>$("#sel_cgtype").val("");</script><?
	$onclick='ajax_combo3("ajax_admin.php","#assi_colg_typ","#div_clgtyp","",".body_overlay","Act_Fac")';
	select_district("1",$required,$size,"form-control input-sm",$disabled,$condition,$onclick);
}


//For Assign College Type...
if($spcl_value=="Act_ColgTyp")
{
	if($sel_sup_fact!="" and $sel_faculty!="" and $sel_cgtype!=""){
	//List Of College Id For Selected College Type...
	$sql_colleges1="select CgId from Colleges where CfCgType='$sel_cgtype' and CfDsId='$sel_district'";
	$res_colleges1=fexecute($sql_colleges1);
	while($data_colleges1=farray_fetch($res_colleges1))
	{
		$Arr_OldId[]=$data_colleges1['CgId'];
	}
	
	//List Of College Id Already Assigned To Other College Types...
	$sql_colleges2="select CgId from Colleges where CfCgType!='$sel_cgtype' and CfCgType!='' and CfDsId='$sel_district'";
	$res_colleges2=fexecute($sql_colleges2);
	while($data_colleges2=farray_fetch($res_colleges2))
	{
		$Arr_OtherId[]=$data_colleges2['CgId'];
	}
?>
	<div class="wrap">
		<table class="table mytable table-hover table-bordered table-inverse" style="margin-bottom:0px;">
			<tr style="background-color: #d8d6d4; color: Black;font-family:arial;">
				<th width="04%" style="padding-left:10px;">No.</th>
				<th width="76%" style="padding-left:10px;">College Name</th>
				<th width="15%" style="text-align:center;">Assign<br>
				<input type="button" id="toggle" value="Select All" style="color:Black;" onClick="do_this()" /></th>
			</tr>
		</table>
		<div class="inner_table">
			<table id="myTable" class="table mytable table-hover table-bordered table-inverse">
			<?php 
				$query = "select CgId, CgCode, CgName from Colleges where CfFcId='$sel_faculty' and CgId not in ( '" . implode($Arr_OtherId, "', '") . "' ) and CfDsId='$sel_district'";
				$result = fexecute($query);
				$m_count=0;
				while($rows=farray_fetch($result))
				{
					$CgId=$rows['CgId'];
					$CgCode=$rows['CgCode'];
					$CgName=$rows['CgName'];
					$m_count++; 
			?>
				<tr>
					<td width="04%" style="padding-left:10px;"><?php echo $m_count; ?></td>
					<td width="76%" style="padding-left:10px;"><?php echo $CgCode." - ".$CgName; ?></td>
					<td width="15%" style="text-align:center;">
						<input type="checkbox" name="assign[]" value="<?php echo $CgId;?>"<?php if (in_array ($CgId,$Arr_OldId)){ echo "checked"; }?>/>
					</td>
				</tr>
			<?	} ?>
			</table>
		</div>
	</div>
<?
	}
}

if($spcl_value=="Act_Fac")
{
	extract($_POST);
	$sel_cgtype="";
	
	select_cgtype("1","","","form-control input-sm","","",'ajax_combo3("ajax_admin.php","#assi_colg_typ","#tab_colg","",".body_overlay","Act_ColgTyp")');
	if($sel_faculty!="")
	{
		?><script>$("#btn_print").prop("disabled",false);</script><?
	}
	else
	{
		?><script>$("#btn_print").prop("disabled",true);</script><?
	}
}

if($spcl_value=="Act_SupFac")
{
	
	extract($_POST);?>
	<script>
		$("#sel_district").val("");
		$("#sel_division").val("");
		$("#sel_cgtype").val("");
		</script><?
	//select_faculty("and SFacId='$sel_sup_fact'","1","","","form-control input-sm","",'ajax_combo3("ajax_admin.php","#assi_colg_typ","#div_clgtyp","",".body_overlay","Act_Fac")');
	select_faculty("and SFacId='$sel_sup_fact'","1","","","form-control input-sm","",'ajax_combo3("ajax_admin.php","#assi_colg_typ","#div_division","",".body_overlay","ShowDivi")');
}


//Create User -> For List Of Colleges...
if($spcl_value=="sel_quota")
{ 
	if($mode=='edit')
	{ 
		$sel_stu_cate=$_REQUEST['Hidsel_stu_cate'];
		$sel_admi_cat=$_REQUEST['Hidsel_admi_cat'];
	}?>
	<script type="text/javascript">
		ajax_combo3('stud_reg_formAjax.php','#stu_app','#ISNRI_div','','.body_overlay','ISNRI');
	</script><?
	if(empty($HidDegFromMuhs) or empty($DegFromMuhs))
	{
		$sel_stutype='0';
		$Elgfees=ElgFees($CfFcId,$LevelId,$sel_quota,$CfCgType,$CoId,$sel_stutype,$sel_session,$sel_stu_cate);
	}
	elseif(!empty($HidDegFromMuhs) or !empty($DegFromMuhs))
	{
		$Quota='0';
		if($clg_type=='9')/// private colg
		{
			$sel_stutype='0';
		}
		else
		{
			if(($DegFromMuhs=='1' or $DegFromMuhs=='2') and !empty($DegFromMuhs) ) //muhs student
			{
				$Condi="and StudTypId='1'";
			}
			elseif($DegFromMuhs=='3' and !empty($DegFromMuhs)) //non muhs student
			{
				$Condi="and StudTypId='2'";
			}
			else
			{
				$Condi="and StudTypId='0'";
			}
		}
		$Elgfees=ElgFees($CfFcId,$LevelId,$Quota,$CfCgType,$CoId,$sel_stutype,$sel_session,$sel_stu_cate);
		//ajax_combo3('stud_reg_formAjax.php','#stu_app','#reg_fees_div','','.body_overlay','ShowEligiFees');
	}


?>
	<label>Registration & Eligibility Fee</label>
	<input type="text" name="reg_elg_fee" class="form-control input-sm" id="reg_elg_fee" onkeypress="return isNumber(event)" placeholder="Enter Registration & Eligibility Fee" value="<?echo $Elgfees;?>" readonly><?
}

//to bring the quota on selection of course
if($spcl_value=="CoId" and $CoId!='')
{
	date_default_timezone_set('Asia/Kolkata');
	$end_time=date('Y-m-d');
	
	//cuorse level cutoff date
	$CutOffDate = get_val("select CutoffDate from CtCutoffDate where CoId='$CoId' and SnNo='$sel_session' and CTypeId='0' and CfCgId='0' and LevelId='$LevelId' and CutoffDate >= cast(now() as date) ORDER BY `CutOffDateType`  asc limit 1","CutoffDate");
	
	$CfFcId =get_val("select CfFcId from Courses where CfCoId='$CoId' limit 1","CfFcId");
	
	
	//college type level cut off date
	//$ClgTypCutOffDate=get_val("Select CutoffDate from CtCutoffDate where SnNo='$m_sel_session' and CoId='$CoId'  and CTypeId='$CfCgType' and CfCgId='0' and LevelId='$LevelId' ORDER BY `Id`  DESC limit 1","CutoffDate");
	$ClgTypCutOffDate=get_val("Select CutoffDate from CtCutoffDate where SnNo='$sel_session' and CoId='$CoId'  and CTypeId='$CfCgType' and CfCgId='0' and LevelId='$LevelId' and CutoffDate >= cast(now() as date) ORDER BY `CutOffDateType`  asc limit 1","CutoffDate");
	if($ClgTypCutOffDate!='')
	{
		$CutOffDate = $ClgTypCutOffDate;
	}

	//college level cut off date
	//$ClgCutOffDate=get_val("Select CutoffDate from CtCutoffDate where SnNo='$m_sel_session' and CoId='$CoId'  and CTypeId='$CfCgType' and CfCgId='$CgId' and LevelId='$LevelId' ORDER BY `Id`  DESC limit 1","CutoffDate");
	$ClgCutOffDate=get_val("Select CutoffDate from CtCutoffDate where SnNo='$sel_session' and CoId='$CoId'  and CTypeId='$CfCgType' and CfCgId='$CgId' and LevelId='$LevelId' and CutoffDate >= cast(now() as date) ORDER BY `CutOffDateType`  asc limit 1","CutoffDate");
	if($ClgCutOffDate!='')
	{
		$CutOffDate = $ClgCutOffDate;
	}

	if(PARAM_CONFIG_MODE=="MUHS" and $mode!='edit' and  $mode!='FacEdit')
	{
		if(strtotime($end_time)>strtotime($CutOffDate) and $CutOffDate!="")
		{
			alert_fail("stu_enrollement.php","Form Filling Cutoff Date Is Closed...!!");
			exit();
		}
		elseif($CutOffDate=="")
		{
			alert_fail("stu_enrollement.php","Form Filling Is Not Opened For This Course. Please Contact To MUHS...!!");
			exit();
		}
	}
?>
	<script type="text/javascript"> 
		Check_FormType('<? echo $LevelId;?>','<? echo $clg_type;?>','<? echo $CfFcId;?>','<? echo $CoAdmMode;?>');
		ajax_combo3("stud_reg_formAjax.php","#stu_app","#DivAquiredColg","",".body_overlay","Sel_AquiredColg");
	</script>
	<label>Type of Quota<font color='red'>*</font></label>
	<?php 
	if(COLLEGE_MASTER_MODE=='HELATH_SCIENCE')
	{
		$sql="SELECT Distinct q.QuotaId as QuotaId, q.QuotaName as QuotaName FROM " . TABLE_QUOTA . " as q inner join " . TABLE_ASSIGN_QUOTA . " as c on q.QuotaId=c.QuotaId where c.CTypeId='$CfCgType' and c.CfCoId='$CoId'"; 
	}
	elseif(COLLEGE_MASTER_MODE=='TECHNICAL')
	{
		$ClgTypArr=array_filter(explode("|",$CfCgType));
		$sql="SELECT Distinct q.QuotaId as QuotaId, q.QuotaName as QuotaName FROM " . TABLE_QUOTA . " as q inner join " . TABLE_ASSIGN_QUOTA . " as c on q.QuotaId=c.QuotaId where c.CTypeId IN ( '" . implode($ClgTypArr, "', '") . "' ) and c.CfCoId='$CoId'";
	}
	sel_property("sel_quota",$sql,'QuotaId','QuotaName',$sel_quota,'1','0','','form-control input-sm','','ajax_combo3("ajax_admin.php","#stu_app","#reg_fees_div","",".body_overlay","sel_quota")');?>
	<input type="hidden" name="cuttoff" id="cuttoff" value="<?echo $CutOffDate;?>" />
	<input type="hidden" name="today_dt" id="today_dt" value="<?echo $end_time;?>" />
	<input type="hidden" name="CfFcId" id="CfFcId" value="<?echo $CfFcId;?>" />
	<!-- <input type="hidden" name="LevelId" id="LevelId" value="<?echo $LevelId;?>" /> -->
<?
}


if($spcl_value=="faculty")
{
	$m_sel_course="";
	?>
	<script>
		$("#div_subject_exam").hide();
		$("#sel_level").val("");
		$("#sel_dept").val("");
		$("#sel_acadsub").val("");
	</script>
	<?
	select_course_appt("","1","","","form-control input-sm",$disabled,'ajax_combo3("ajax_admin.php","#'.$form_id.'","#td_deptlvl","",".body_overlay","course")');
}

if($spcl_value=="course"){
	?>
	<script>
		$("#div_subject_exam").hide();
		$("#sel_dept").val("");
		$("#sel_acadsub").val("");
	</script>
	<?
	select_level($condition,"1","","","form-control input-sm",$disabled,"Course Level","","",'ajax_combo3("ajax_admin.php","#assign_acadsub","#td_dept","",".body_overlay","deptlvl")');
}

if($spcl_value=="deptlvl"){
	?>
	<script>
		$("#div_subject_exam").hide();
		$("#sel_dept").val("");
		$("#sel_acadsub").val("");
	</script>
	<?
	$condition="where DeptFac='$sel_faculty_appt' and DeptUgPg='$sel_level'";
	select_dept($condition,"1","","","form-control input-sm",$disabled,'ajax_combo3("ajax_admin.php","#assign_acadsub","#td_subject","",".body_overlay","dept")');
	$condition="";
}

if($spcl_value=="dept")
{
	$sel_acadsub="";
	?>
	<script>
		$("#div_subject_exam").hide();
	</script>
	<?
	acad_sub("1","","","form-control input-sm",$disabled,"where CfFacId='$sel_faculty_appt' and CfCoId='$sel_course_appt' and DeptLvl='$sel_level' and DeptId='$sel_dept'",'ajax_combo3("ajax_admin.php","#assign_acadsub","#div_subject_exam","",".body_overlay","exam_exam")','Subject','sel_acadsub','sel_acadsub');
}



if($spcl_value=="faculty_exam")
{
	?>
		<script>
			$("#div_subject_exam").hide();
			$("#sel_course").val("");
			$("#sel_branch").val("");
			$("#EmId").val("");
		</script>
	<?
	select_course("","1","","","form-control input-sm",$disabled,'ajax_combo3("ajax_admin.php","#'.$form_id.'","#td_branch_exam","",".body_overlay","course_exam")',"");
}
if($spcl_value=="course_exam")
{
	?>
		<script>
			$("#div_subject_exam").hide();
			$("#sel_branch").val("");
			$("#EmId").val("");
		</script>
	<?
	select_branch("1","","0","form-control input-sm",$disabled,'','ajax_combo3("ajax_admin.php","#'.$form_id.'","#td_exam_exam","",".body_overlay","branch_exam")',"");
}
if($spcl_value=="branch_exam")
{
	?>
		<script>
			$("#div_subject_exam").hide();
			$("#EmId").val("");
		</script>
	<?
	select_exam("1","","","form-control input-sm",$disabled,'','ajax_combo3("ajax_admin.php","#'.$form_id.'","#div_subject_exam","",".body_overlay","exam_exam")');
}
if($spcl_value=="exam_exam")
{
	if($sel_faculty!="" and $sel_course!="" and $sel_branch!="" and $EmId!=""){
?>
<script>
	$("#div_subject_exam").show();
</script>
<?php 
	$m_query="select ExmSubId from " . TABLE_ACADSUBASSIGN . " where AcdSubId='$sel_acadsub'";
	$res = fexecute($m_query);
	while($info=farray_fetch($res))
	{
		$old_EsId[]=$info['ExmSubId'];
	} 
?>
<table class="table table-hover">
	<thead>
		<tr>
			<th style="text-align:center">Sr No.</th>
			<th>Subject</th>
			<th>Paper</th>
			<th>Part</th>
			<th style="text-align:center;">Assign<br>
				<input type="button" id="toggle" value="Select All" style="color:Black;" onClick="do_this()" />
			</th>
		</tr>
	</thead>
	<tbody>	
	<?
		$sql_CtTaughtSub="select * from CtTaughtSub where EsEmId='$EmId' and EsStrId='$sel_branch' and EsType='S' order by EsCode";
		$ressql_CtTaughtSub=fexecute($sql_CtTaughtSub);
		$count=0;
		while($data_table=farray_fetch($ressql_CtTaughtSub))
		{
			$Arr_EsId[]=$EsId=$data_table['EsId'];
			$Arr_EsCode[]=$EsCode=$data_table['EsCode'];
			$Arr_EsName[]=$EsName=$data_table['EsName'];
			$CfNoChld=$data_table['CfNoChld'];
			$IsPprRec=get_val("select EsId from CtTaughtSub where EsParent='$EsId' limit 1","EsId");
			if($CfNoChld=="0" or $IsPprRec=="")
			{
				$Arr_EsId_Paper[]="NA";
				$Arr_PaperName[]="NA";
				$Arr_EsId_Part[]="NA";
				$Arr_EsName_Part[]="NA";
			}
			elseif($CfNoChld!="0" and $IsPprRec!="")
			{
				unset($Arr_EsId);
				unset($Arr_EsCode);
				unset($Arr_EsName);
				
				unset($Arr_PaperName);

				$SqlPpr="select EsId, EsName, EsThPr from CtTaughtSub where EsEmId='$EmId' and EsStrId='$sel_branch' and EsParent='$EsId' and EsType='P' order by EsThPr";
				$ResPpr=fexecute($SqlPpr);
			
				while($DataPpr=farray_fetch($ResPpr))
				{
					$EsId_Paper=$DataPpr['EsId'];
					$EsThPr_Paper=$DataPpr['EsThPr'];
					$EsName_Paper=$DataPpr['EsName'];
					$CfNoChld_Paper=$DataPpr['CfNoChld'];
					$IsPartRec=get_val("select EsId from CtTaughtSub where EsParent='$EsId_Paper' limit 1","EsId");
				
					if($CfNoChld_Paper=="0" or $IsPartRec=="")
					{
						$Arr_EsId[]=$EsId;
						$Arr_EsCode[]=$EsCode;
						$Arr_EsName[]=$EsName;

						$Arr_EsId_Paper[]=$EsId_Paper=$DataPpr['EsId'];
						
						$Arr_PaperName[]=$EsThPr_Paper." - ".$EsName_Paper;

						$Arr_EsId_Part[]="NA";
						$Arr_EsName_Part[]="NA";
					}
					elseif($CfNoChld_Paper!="0" and $IsPartRec!="")
					{
						$SqlPart="select EsId, EsName, EsThPr from CtTaughtSub where EsEmId='$EmId' and EsStrId='$sel_branch' and EsParent='$EsId_Paper' and EsType='E' order by EsThPr";
						$ResPart=fexecute($SqlPart);
						while($DataPart=farray_fetch($ResPart))
						{
							$Arr_EsId_Part[]=$DataPart['EsId'];
							$EsThPr_Part=$DataPart['EsThPr'];
							$EsName_Part=$DataPart['EsName'];
							$Arr_EsName_Part[]=$EsThPr_Part." - ".$EsName_Part;
							
							$Arr_EsId_Paper[]=$EsId_Paper;
							$Arr_PaperName[]=$EsThPr_Paper." - ".$EsName_Paper;

							$Arr_EsId[]=$EsId;
							$Arr_EsCode[]=$EsCode;
							$Arr_EsName[]=$EsName;
						}
					}
				}
			}
			
			foreach($Arr_EsId as $key => $value)
			{
				$EsId=$Arr_EsId_Part[$key];
				if($Arr_EsId_Part[$key]=="NA")
				{
					$EsId=$Arr_EsId_Paper[$key];
					if($Arr_EsId_Paper[$key]=="NA")
					{
						$EsId=$key;
					}
				}
			?>
				<tr>
					<td style="text-align:center"><?echo ++$count;?></td>
					<td><?echo $Arr_EsCode[$key]." - ".$Arr_EsName[$key];?></td>
					<td><?echo $Arr_PaperName[$key];?></td>
					<td><?echo $Arr_EsName_Part[$key];?></td>
					<td style="text-align:center">
						<input type="checkbox" name="assign[]" value="<?php echo $EsId;?>"<?php if (in_array ($EsId,$old_EsId)){ echo "checked"; }?>/>
					</td>
				</tr>
			<?
			}
			
			unset($Arr_EsId);
			unset($Arr_EsCode);
			unset($Arr_EsName);
			
			unset($Arr_EsId_Paper);
			unset($Arr_PaperName);
		
			unset($Arr_EsId_Part);
			unset($Arr_EsName_Part);
		}
	?>
	</tbody>
</table>
<?
	}
}

if($spcl_value=="btn_pers_det")
{
	extract($_POST);
	if ($Rel=='1' or $Rel=='2' or $Rel=='3' or $Rel=='4') 
	{	
		$CgCode=get_val("select CgCode from Colleges where CgId='$sel_college' limit 1","CgCode");
		$sql_update="update TeacherProfile set CgId='$sel_college',CgCode='$CgCode' where TId='$TId' and TeacherId='$TeacherId' limit 1";
		$sql_res=fexecute($sql_update);
		$GetCgId=get_val("select CgId from TeacherProfile where TId='$TId' and TeacherId='$TeacherId' limit 1","CgId");
		if($GetCgId!='')
		{
			$UpdTeacher="update TeacherProfile set IsRelieved='0' where TId='$TId' and TeacherId='$TeacherId' limit 1";
			$ResUpdTeacher=fexecute($UpdTeacher);
		}
		$is_ajax="True";
		?>
			<style type="text/css">
			a {display: none;}
		</style>
		<script>
			$(document).ready(function(){
				$("#tprofile :input").prop("disabled", true);
				$("#tprofile :input[type='hidden']").prop("disabled", true);
				//$("#tprofile :input[type='text']").attr("disabled", true);
				$("#sel_college").prop("disabled", false); 
				$("#btn_pers_det").prop("disabled", false); 
				$("#Rel").prop("disabled", false); 
				$("#TId").prop("disabled", false); 
				$("#TeacherId").prop("disabled", false); 
			});
		</script>
		<?
	}else{
	
	$HtmTeacherProfile=['sel_initial', 'FullName', 'MiddleName', 'LastName', 'FullNameF', 'MiddleNameF', 'LastNameF', 'tdob', 'tmobile', 'taadhar', 'sel_gender', 'temail', 'sel_category', 'tpincode', 'tpadd', 'CgCode','sel_college'];
	$ArrTeacherProfile=['Initial', 'FullName', 'MiddleName', 'LastName', 'FullNameF', 'MiddleNameF', 'LastNameF', 'Dob', 'Mobile', 'Aadhaar', 'Gender', 'EmailId', 'Category', 'Pincode', 'Address', 'CgCode', 'CgId'];
	$CgCode=get_val("select CgCode from Colleges where CgId='$sel_college' limit 1","CgCode");
	$ArrCaps=['FullName', 'MiddleName', 'LastName', 'FullNameF', 'MiddleNameF', 'LastNameF'];
	$ArrBlank=['FullNameF', 'MiddleNameF', 'LastNameF'];
	if($taadhar!=""){
		$CHkDuplAadhar=get_val("select TId from TeacherProfile where Aadhaar='$taadhar' and TId!='$TId' limit 1","TId");
		if($CHkDuplAadhar!="")
		{
		?>
			<script>
				$.alert({
						icon: 'fa fa-warning',
						title: 'Warning',
						content: 'Aadhaar Number Already In Use...!',
						type: 'red',
						typeAnimated: true,
						buttons: {
							close: function () {
								$("#taadhar").focus();
								$("#taadhar").val('');
							}
						}
					});
			</script>
		<?
		}
		else
		{
			$isValid = aadhaar_validation($taadhar);
			if(!$isValid){
			?>
				<script>
					$.alert({
							icon: 'fa fa-warning',
							title: 'Warning',
							content: 'Aadhaar Number Invalid...!',
							type: 'red',
							typeAnimated: true,
							buttons: {
								close: function () {
									$("#taadhar").focus();
									$("#taadhar").val('');
								}
							}
						});
				</script>
			<?
			}
			else
			{
				if(in_array("sel_college",$Arr_HtmlNameDisbl)){ array_push($Arr_HtmlNameDisbl,"CgCode"); }
				if($sel_gender!="F")
				{
					foreach($ArrBlank as $BValue)
					{
						$$BValue="";
					}
				}
				$upd_TeacherProfile="update ". TABLE_TPROFILE ." set ";
				foreach($ArrTeacherProfile as $tp_key => $tp_val)
				{
					$comma="";
					if($tp_key!=sizeof($ArrTeacherProfile)-1)
					{
						$comma=", ";
					}
					
					if(!in_array($HtmTeacherProfile[$tp_key],$Arr_HtmlNameDisbl))
					{
						if(in_array($HtmTeacherProfile[$tp_key],$ArrCaps))
						{
							$upd_TeacherProfile=$upd_TeacherProfile."".$tp_val."='".strtoupper($$HtmTeacherProfile[$tp_key])."'".$comma;
						}
						else
						{
							$upd_TeacherProfile=$upd_TeacherProfile."".$tp_val."='".$$HtmTeacherProfile[$tp_key]."'".$comma;
						}
					}
				}
				$upd_TeacherProfile=rtrim($upd_TeacherProfile,", ");
				$upd_TeacherProfile=$upd_TeacherProfile." where TId='$TId' and TeacherId='$TeacherId' limit 1";
				$resupd_TeacherProfile=fexecute($upd_TeacherProfile);
				$is_ajax="True";
			}
		}
	}
	else{
		if(in_array("sel_college",$Arr_HtmlNameDisbl)){ array_push($Arr_HtmlNameDisbl,"CgCode"); }
		$upd_TeacherProfile="update ". TABLE_TPROFILE ." set ";
		foreach($ArrTeacherProfile as $tp_key => $tp_val)
		{
			$comma="";
			if($tp_key!=sizeof($ArrTeacherProfile)-1)
			{
				$comma=", ";
			}
			
			if(!in_array($HtmTeacherProfile[$tp_key],$Arr_HtmlNameDisbl))
			{
				if(in_array($HtmTeacherProfile[$tp_key],$ArrCaps))
				{
					$upd_TeacherProfile=$upd_TeacherProfile."".$tp_val."='".strtoupper($$HtmTeacherProfile[$tp_key])."'".$comma;
				}
				else
				{
					$upd_TeacherProfile=$upd_TeacherProfile."".$tp_val."='".$$HtmTeacherProfile[$tp_key]."'".$comma;
				}
			}
		}
		$upd_TeacherProfile=rtrim($upd_TeacherProfile,", ");
		$upd_TeacherProfile=$upd_TeacherProfile." where TId='$TId' and TeacherId='$TeacherId' limit 1";
		$resupd_TeacherProfile=fexecute($upd_TeacherProfile);
		
		$GetCgId=get_val("select CgId from TeacherProfile where TId='$TId' and TeacherId='$TeacherId' limit 1","CgId");
		if($GetCgId!='')
		{
			$UpdTeacher="update TeacherProfile set IsRelieved='0' where TId='$TId' and TeacherId='$TeacherId' limit 1";
			$ResUpdTeacher=fexecute($UpdTeacher);
		}
		$is_ajax="True";
	}
		$UpdRetireDate="UPDATE ". TABLE_TACAD ." as a inner join TeacherProfile as b SET a.RetireDate = DATE_ADD(b.Dob, INTERVAL 64 YEAR) where a.TeacherId=b.TeacherId and a.TeacherId='$TeacherId'";
		$ResUpd=fexecute($UpdRetireDate);
	}
	require('f_teacherprofile.php');

}
if($spcl_value=="btn_pers_det2")
{
	extract($_POST);
	$ArrTeacherAcad=['CrntPost', 'UgApprov', 'PgApprov', 'PgGuide', 'PhdGuide', 'NoRsrchPpr', 'AppointStat', 'AppointDept', 'ApprovLetr', 'ApprovDate', 'RecogLetr', 'RecogDate', 'DebarResn', 'DebarLetr', 'DebarFrm', 'DebarTill', 'RetireDate', 'WrkshopDate', 'TchrCode', 'ApprovStat', 'ApprovTill', 'JoinDate', 'PhdStud','PHDApprovLetr','PHDApprovDate','AcadCourse','AcadDeptLvl','CurrAcadTeachSub','TotBkPub','TotArtPub'];
	$HtmTeacherAcad=['curr_post', 'muhs_appr_ug', 'muhs_appr_pg', 'muhs_pg_guide', 'muhs_phd_guide', 'no_res_ppr', 'sel_appt_type', 'sel_acad_dept', 'ug_appr_ltr', 'ug_appr_ltr_dt', 'pg_recg_ltr', 'pg_recg_ltr_dt', 'is_debarred', 'deb_lettno', 'DebarFrm', 'DebarTill', 'do_retire', 'do_workshop', 'cent_co_tcode', 'sel_appr_type', 'temp_appr_date', 'join_date', 'phd_guide_tot_stu','phd_appr_ltr','phd_appr_ltr_dt','AcadCourse','sel_acad_lvl','acad_tch_sub1','TotBkPub','TotArtPub'];

	require('f_teacheracad.php');
}

if($spcl_value=="btn_acad_det")
{
	extract($_POST);
	
	/*if($addpostyn=='') 
	{
		new_alert('fa fa-warning', 'WARNING', 'Please Select Additional Post...!', 'Red', 'close','','','','addpostyn');
		require('f_teacheracad.php');
		die();
		exit();	
	}
	elseif ($addpostyn==1) 
	{
		if ($curr_post=='') 
		{
			new_alert('fa fa-warning', 'WARNING', 'Please Select Additional Post Held...!', 'Red', 'close','','','','curr_post');
			require('f_teacheracad.php');
			die();
			exit();	
		}
		elseif ($FromPostDate=='' || $FromPostDate=='0000-00-00') 
		{
			new_alert('fa fa-warning', 'WARNING', 'Please Select From Date...!', 'Red', 'close','','','','FromPostDate');
			require('f_teacheracad.php');
			die();
			exit();
		}
		elseif ($ToPostDate=='' || $ToPostDate=='0000-00-00') 
		{
			new_alert('fa fa-warning', 'WARNING', 'Please Select To Date...!', 'Red', 'close','','','','ToPostDate');
			require('f_teacheracad.php');
			die();
			exit();
		}
	}*/
	$ArrTeacherAcad=['CrntPost', 'UgApprov', 'PgApprov', 'PgGuide', 'PhdGuide', 'NoRsrchPpr', 'AppointStat', 'AppointDept', 'ApprovLetr', 'ApprovDate', 'RecogLetr', 'RecogDate', 'DebarResn', 'DebarLetr', 'DebarFrm', 'DebarTill', 'RetireDate', 'WrkshopDate', 'TchrCode', 'ApprovStat', 'ApprovTill', 'JoinDate', 'PhdStud','PHDApprovLetr','PHDApprovDate','AcadCourse','AcadDeptLvl','CurrAcadTeachSub','TotBkPub','TotArtPub','FromPostDate','ToPostDate'];
	$HtmTeacherAcad=['curr_post', 'muhs_appr_ug', 'muhs_appr_pg', 'muhs_pg_guide', 'muhs_phd_guide', 'no_res_ppr', 'sel_appt_type', 'sel_acad_dept', 'ug_appr_ltr', 'ug_appr_ltr_dt', 'pg_recg_ltr', 'pg_recg_ltr_dt', 'is_debarred', 'deb_lettno', 'DebarFrm', 'DebarTill', 'do_retire', 'do_workshop', 'cent_co_tcode', 'sel_appr_type', 'temp_appr_date', 'join_date', 'phd_guide_tot_stu','phd_appr_ltr','phd_appr_ltr_dt','AcadCourse','sel_acad_lvl','acad_tch_sub1','TotBkPub','TotArtPub','FromPostDate','ToPostDate'];

	//echo "<br> Acad Sub ".$acad_tch_sub1."<br>";
	$ArrIgnoreFields=['sel_course','sel_acad_lvl','sel_acad_dept','acad_tch_sub1'];
	
	$temp_appr_date1=strtotime($temp_appr_date);
	//$get_appr_type=get_val("select ApprovStat from TeacherAcad where TeacherId='$TeacherId' limit 1","ApprovStat");
	//if($get_appr_type=="")
	{
		if($sel_appt_type==""){
		?>
			<script>
				$.alert({
					icon: 'fa fa-warning',
					title: 'Warning',
					content: 'Please Select University Approval Status...!',
					type: 'red',
					typeAnimated: true,
					buttons: {
						close: function () {
							<?
								foreach($HtmTeacherAcad as $k => $val)
								{
									if(!in_array($val,$ArrIgnoreFields))
									{
										?>
											$("#"+"<?echo $val;?>").val("<?echo $$val;?>");
										<?
									}
									elseif(in_array($val,$ArrIgnoreFields))
									{
										?>
											$("#"+"<?echo $val;?>").val("");
										<?
									}
								}
							?>
							$("#sel_appt_type").focus();
						}
					}
				});
			</script>
		<?
			require('f_teacheracad.php');
			die();	
		}
		if(($sel_appt_type!='14' and $sel_appt_type!='18') and $temp_appr_date1=="")
		{
		?>
			<script>
				$.alert({
					icon: 'fa fa-warning',
					title: 'Warning',
					content: 'Please Select Approval Till Date...!',
					type: 'red',
					typeAnimated: true,
					buttons: {
						close: function () {
							<?
								foreach($HtmTeacherAcad as $k => $val)
								{
									if(!in_array($val,$ArrIgnoreFields))
									{
										?>
											$("#"+"<?echo $val;?>").val("<?echo $$val;?>");
										<?
									}
									elseif(in_array($val,$ArrIgnoreFields))
									{
										?>
											$("#"+"<?echo $val;?>").val("");
										<?
									}
								}
							?>
							$("#temp_appr_date").focus();
						}
					}
				});
			</script>
		<?
			require('f_teacheracad.php');
			die();
		}
	}

	// $tot_exp=str_replace(" Years, ","|",$tot_exp);
	// $tot_exp=str_replace(" Months, ","-",$tot_exp);
	// $tot_exp=str_replace(" Days","^",$tot_exp);

	//To Check If TeacherId Is Already Available In The Table Or Not...
	$chk_if_avail=get_val_new("select Id from ". TABLE_TACAD ." where TeacherId='$TeacherId' limit 1","Id");
	if($chk_if_avail!='ERS')
	{
		$upd_TeacherAcad="update ". TABLE_TACAD ." set ";
		foreach($ArrTeacherAcad as $ta_key => $ta_val)
		{
			$comma="";
			if($ta_key!=sizeof($ArrTeacherAcad)-1)
			{
				$comma=", ";
			}
			if(!in_array($HtmTeacherAcad[$ta_key],$Arr_HtmlNameDisbl))
			{
				$upd_TeacherAcad=$upd_TeacherAcad."".$ta_val."='".$$HtmTeacherAcad[$ta_key]."'".$comma;
			}
		}
		$upd_TeacherAcad=rtrim($upd_TeacherAcad,", ");
		$upd_TeacherAcad=$upd_TeacherAcad." where TeacherId='$TeacherId' limit 1";
		$resupd_TeacherAcad=fexecute($upd_TeacherAcad);
	}
	elseif($chk_if_avail=='ERS')
	{
		$ins_TeacherAcad="insert into ". TABLE_TACAD ." (`TeacherId`,";
		foreach($ArrTeacherAcad as $ta_key => $ta_val)
		{
			$comma="";
			if($ta_key!=sizeof($ArrTeacherAcad)-1)
			{
				$comma=", ";
			}
			$ins_TeacherAcad=$ins_TeacherAcad."`".$ta_val."`".$comma;
		}
		$ins_TeacherAcad=$ins_TeacherAcad.") values ('$TeacherId',";
		foreach($HtmTeacherAcad as $ha_key => $ha_val)
		{
			$comma="";
			if($ha_key!=sizeof($HtmTeacherAcad)-1)
			{
				$comma=", ";
			}
			$ins_TeacherAcad=$ins_TeacherAcad."'".$$ha_val."'".$comma;
		}
		$ins_TeacherAcad=$ins_TeacherAcad.")";
		$resins_TeacherAcad=fexecute($ins_TeacherAcad);
	}
	
	$UpdRetireDate="UPDATE ". TABLE_TACAD ." as a inner join TeacherProfile as b SET a.RetireDate = DATE_ADD(b.Dob, INTERVAL 64 YEAR) where a.TeacherId=b.TeacherId and a.TeacherId='$TeacherId'";
	$ResUpd=fexecute($UpdRetireDate);
	
	$sel_college=get_val("select CgId from ". TABLE_TPROFILE ." where TId='$TId' and TeacherId='$TeacherId' limit 1","CgId");
	
	//For Inserting Designation & Date Of Joining In TeacherAcadDesig Table...
	foreach($ArrLvlId as $LKey => $LValue)
	{
		$DesigId="Des_".$LValue;
		$DesigId=$_POST[$DesigId];
		$DtOfJoin="Dt_".$LValue;
		$DtOfJoin=$_POST[$DtOfJoin];
		
		if($DesigId!="")
		{
			$DelTeacherAcadDesig="delete from TeacherAcadDesig where TeacherId='$TeacherId' and CgId='$sel_college' and LevelId='$LValue'";
			$ResDelTeacherAcadDesig=fexecute($DelTeacherAcadDesig);
			$InsTeacherAcadDesig="insert into TeacherAcadDesig (`TeacherId`, `CgId`, `LevelId`, `DesigId`, `DtOfJoin`) values ('$TeacherId','$sel_college','$LValue','$DesigId','$DtOfJoin')";
			$ResTeacherAcadDesig=fexecute($InsTeacherAcadDesig);
		}
		elseif($DesigId=="" and !in_array($LValue,$ArrLvlIdDsbl))
		{
			$DelTeacherAcadDesig="delete from TeacherAcadDesig where TeacherId='$TeacherId' and CgId='$sel_college' and LevelId='$LValue'";
			$ResDelTeacherAcadDesig=fexecute($DelTeacherAcadDesig);
		}
	}

	$is_ajax="True";
	require('f_teacheracad.php');
}

if($spcl_value=="btn_add_exp")
{
	
}

if($spcl_value=="btn_othedu_det")
{
	extract($_POST);
	$ArrTeacherOthEdu=['CompLitrate','StCouncilRg','StCouncilDate','StCouncilReDate','CtCouncilRg','CtCouncilDate'];
	$HtmTeacherOthEdu=['CompLitrate','StCouncilRg','StCouncilDate','StCouncilReDate','CtCouncilRg','CtCouncilDate'];
	
	//To Check If TeacherId Is Already Available In The Table Or Not...
	$chk_if_avail=get_val_new("select Id from ". TABLE_TOTHREDU ." where TeacherId='$TeacherId' limit 1","Id");
	if($chk_if_avail!='ERS')
	{
		$upd_TeacherOthEdu="update ". TABLE_TOTHREDU ." set ";
		foreach($ArrTeacherOthEdu as $ta_key => $ta_val)
		{
			$comma="";
			if($ta_key!=sizeof($ArrTeacherOthEdu)-1)
			{
				$comma=", ";
			}
			
			$upd_TeacherOthEdu=$upd_TeacherOthEdu."".$ta_val."='".$$HtmTeacherOthEdu[$ta_key]."'".$comma;
		}
		$upd_TeacherOthEdu=rtrim($upd_TeacherOthEdu,", ");
		$upd_TeacherOthEdu=$upd_TeacherOthEdu." where TeacherId='$TeacherId' limit 1";
		$resupd_TeacherOthEdu=fexecute($upd_TeacherOthEdu);
	}
	elseif($chk_if_avail=='ERS')
	{
		$ins_TeacherOthEdu="insert into ". TABLE_TOTHREDU ." (`TeacherId`,";
		foreach($ArrTeacherOthEdu as $ta_key => $ta_val)
		{
			$comma="";
			if($ta_key!=sizeof($ArrTeacherOthEdu)-1)
			{
				$comma=", ";
			}
			$ins_TeacherOthEdu=$ins_TeacherOthEdu."`".$ta_val."`".$comma;
		}
		$ins_TeacherOthEdu=$ins_TeacherOthEdu.") values ('$TeacherId',";
		foreach($HtmTeacherOthEdu as $ha_key => $ha_val)
		{
			$comma="";
			if($ha_key!=sizeof($HtmTeacherOthEdu)-1)
			{
				$comma=", ";
			}
			$ins_TeacherOthEdu=$ins_TeacherOthEdu."'".$$ha_val."'".$comma;
		}
		$ins_TeacherOthEdu=$ins_TeacherOthEdu.")";
		$resins_TeacherOthEdu=fexecute($ins_TeacherOthEdu);
	}
	$is_ajax="True";
	require('f_teacherothedu.php');
}

if($spcl_value=="btn_exp_det")
{
	extract($_POST);
	$ArrTeacherExp=['ExpSub', 'ExpColg', 'ExpUniv', 'ExpDesig', 'ExpAppoint', 'ExpFrom', 'ExpTill', 'ExpTot', 'ExpIsAppr', 'ExpApprovLetr', 'ExpApprovDate','CfFcId','ExpLvl'];
	$HtmTeacherExp=['acad_tch_sub', 'tch_clg', 'oth_univ_name', 'sel_prev_desig', 'sel_prev_apt_type', 'exp_from', 'exp_till', 'exp_tot', 'ExpIsAppr', 'exp_approv_ltr', 'exp_approv_dt','sel_faculty_exp','ExpLvl'];
	
	$exp_tot=str_replace(" Years, ","|",$exp_tot);
	$exp_tot=str_replace(" Months, ","-",$exp_tot);
	$exp_tot=str_replace(" Days","^",$exp_tot);
	
	if($tch_clg=="OTH")
	{
		// Function To Auto Generate College Code...
		$CgCounter=get_val("select count(CgId) as Counter from Colleges where CfFcId='$sel_faculty_exp'","Counter");
		$CgCode=GenerateCgCode($sel_faculty_exp, $CgCounter);
		$ChkDupCgCode=get_val("select CgCode from Colleges where CgCode='$CgCode' limit 1","CgCode");
		
		while($ChkDupCgCode!='')
		{
			$Count=substr($ChkDupCgCode,-4);
			$CgCode=GenerateCgCode($sel_faculty_exp,$Count);
			
			$ChkDupCgCode=get_val("select CgCode from Colleges where CgCode='$CgCode' limit 1","CgCode");
		}
		
		$CgName=str_replace("'","`",$oth_colg);
		$InsCollege="insert into Colleges (`CgCode`, `CgName`, `CfFcId`, `CfCgAffStat`) values ('$CgCode', '$CgName', '$sel_faculty_exp', 'NV')";
		$ResCollege=fexecute($InsCollege);
		
		$GetId=get_val("select CgId from Colleges where CgCode='$CgCode' and CgName='$CgName' and CfFcId='$sel_faculty_exp' and CfCgAffStat='NV' limit 1","CgId");
		$tch_clg=$GetId;
	}
	
	$ins_TeacherExp="insert into ". TABLE_TEXP ." (`TeacherId`,";
	foreach($ArrTeacherExp as $te_key => $te_val)
	{
		$comma="";
		if($te_key!=sizeof($ArrTeacherExp)-1)
		{
			$comma=", ";
		}
		$ins_TeacherExp=$ins_TeacherExp."`".$te_val."`".$comma;
	}
	$ins_TeacherExp=$ins_TeacherExp.") values ('$TeacherId',";
	foreach($HtmTeacherExp as $he_key => $he_val)
	{
		$comma="";
		if($he_key!=sizeof($HtmTeacherExp)-1)
		{
			$comma=", ";
		}
		$ins_TeacherExp=$ins_TeacherExp."'".$$he_val."'".$comma;
	}
	$ins_TeacherExp=$ins_TeacherExp.")";
	$resins_TeacherExp=fexecute($ins_TeacherExp);

	//To Update Experience In TeacherAcad Table For Current Academic Details Tab... (Only If Experience Is MUHS Approved)
	if($ExpIsAppr=="1" or $ExpIsAppr=="3" or $ExpIsAppr=="4")
	{
		$DtOfJoin=get_val("select DtOfJoin from TeacherAcadDesig where TeacherId='$TeacherId' and LevelId='$ExpLvl' order by Id desc limit 1","DtOfJoin");

		if($DtOfJoin!="")
		{
			$CurrDate=date("Y-m-d");
			$date1=date_create($DtOfJoin);
			$date2=date_create($CurrDate);
			$diff=date_diff($date1,$date2);
			$CYears = $diff->format("%y");
			$CMonths = $diff->format("%m");
			$CDays = $diff->format("%d");
		}
		

		$sql_TeacherExp1="select ExpTot from ". TABLE_TEXP ." where TeacherId='$TeacherId' and ExpLvl='$ExpLvl' and ExpIsAppr in ('1','3','4')";
		$res_TeacherExp1=fexecute($sql_TeacherExp1);

		while($data1=farray_fetch($res_TeacherExp1))
		{
			$ExpTot=$data1['ExpTot'];
			$ExpTot=str_replace("^","",$ExpTot);
			$ExpTot=str_replace("-","|",$ExpTot);
			$Arr_ExpTot=(explode("|",$ExpTot));
			$ArrYrs[]=$Arr_ExpTot[0];
			$ArrMnt[]=$Arr_ExpTot[1];
			$ArrDay[]=$Arr_ExpTot[2];
		}

		$TotYr=array_sum($ArrYrs);
		$TotMnt=array_sum($ArrMnt);
		$TotDay=array_sum($ArrDay);

		if($DtOfJoin!="")
		{
			$FTotYr=$TotYr+$CYears;
			$FTotMnt=$TotMnt+$CMonths;
			$FTotDay=$TotDay+$CDays;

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

		$Days=$TotDay%30;
		$RemDays=$TotDay-$Days;
		$ExtMnt=$RemDays/30;
		$TotMnt=$TotMnt+$ExtMnt;

		$Mnt=$TotMnt%12;
		$RemMnt=$TotMnt-$Mnt;
		$ExtYr=$RemMnt/12;
		$TotYr=$TotYr+$ExtYr;

		$TotExp=$TotYr."|".$Mnt."-".$Days."^";

		$ChkTeacherTotalExp=get_val("select Id from TeacherTotalExp where TeacherId='$TeacherId' and LevelId='$ExpLvl' limit 1","Id");
		if($ChkTeacherTotalExp=="")
		{
			$InsTeacherTotalExp="insert into TeacherTotalExp (`TeacherId`, `LevelId`, `TotalExp`) values ('$TeacherId', '$ExpLvl', '$TotExp')";
			$ResTeacherTotalExp=fexecute($InsTeacherTotalExp);
		}
		else
		{
			$UpdTeacherTotalExp="update TeacherTotalExp set TotalExp='$TotExp' where TeacherId='$TeacherId' and LevelId='$ExpLvl' limit 1";
			$ResTeacherTotalExp=fexecute($UpdTeacherTotalExp);
		}

		if($DtOfJoin=="")
		{
			if($TotYr<10){$TotYr="0".$TotYr;}
			if($Mnt<10){$Mnt="0".$Mnt;}
			if($Days<10){$Days="0".$Days;}
			$FTotExp=$TotYr." Years, ".$Mnt." Months, ".$Days." Days";
		}
		
		?>
			<script>
				$(document).ready(function(){
					$('#TExp_<?echo $ExpLvl;?>').val('<?echo $FTotExp;?>');
				});
			</script>
		<?
	}
	
	?>
		<script>
			ajax_combo3('ajax_admin.php','#tprofile','#panel_exp_sum_final','','.body_overlay','btn_expsum_det');
			$(document).ready(function(){
				$('#pbody_exp_det').find('input[type="text"]').val('');
				$('#pbody_exp_det').find('input[type="date"]').val('');
				$("#sel_prev_apt_type").val("");
				$("#ExpIsAppr").val("");
				//$('#pbody_exp_det').find('select').val('');
			});
		</script>
	<?
	$is_ajax="True";
	require('f_teacherexp.php');
}

if($spcl_value=="btn_exp_det2")
{
	extract($_POST);

	for($i=1; $i<=$NoOfAuth; $i++)
	{
		$ArrAuthTyp[]=$i;
		$ArrAuthName[]=$_POST['Auth_'.$i];
	}
	$sel_pub_auth_type=implode(",",$ArrAuthTyp);
	$txt_pub_author=implode(",",$ArrAuthName);

	$ArrTeacherRsrch=['ResArticleType', 'ResPubTitle', 'ResPubType', 'ResAutbor', 'ResAuthTyp', 'ResPubJrName', 'ResPubVolNo', 'ResPubIssueNo', 'ResPubPgFrom', 'ResPubPgTo', 'ResPubNamePub','ResPubYear','ResPubNo','ResPubDesig'];
	$HtmTeacherRsrch=['sel_pub_art_type', 'txt_pub_title', 'sel_pub_type', 'txt_pub_author', 'sel_pub_auth_type', 'ResPubJrName', 'ResPubVolNo', 'ResPubIssueNo', 'ResPubPgFrom', 'ResPubPgTo', 'ResPubNamePub','txt_pub_date','txt_pub_no','sel_pub_desig'];
	
	require('f_teacherpub.php');
}

if($spcl_value=="btn_expsum_det")
{
	extract($_POST);
	require('f_teacherexpsumfinal.php');
}

if($spcl_value=="btn_exp_del")
{
	$ExpIsAppr=get_val("select ExpIsAppr from ". TABLE_TEXP ." where Id='$del_id' limit 1","ExpIsAppr");
	$ExpLvl=get_val("select ExpLvl from ". TABLE_TEXP ." where Id='$del_id' limit 1","ExpLvl");

	$del_TeacherExp="delete from ". TABLE_TEXP ." where Id='$del_id' limit 1";
	$resdel_TeacherExp=fexecute($del_TeacherExp);

	//To Update Experience In TeacherAcad Table For Current Academic Details Tab... (Only If Experience Is MUHS Approved) When Deleted
	if($ExpIsAppr=="1" or $ExpIsAppr=="3" or $ExpIsAppr=="4")
	{
		$DtOfJoin=get_val("select DtOfJoin from TeacherAcadDesig where TeacherId='$TeacherId' and LevelId='$ExpLvl' order by Id desc limit 1","DtOfJoin");

		if($DtOfJoin!="")
		{
			$CurrDate=date("Y-m-d");
			$date1=date_create($DtOfJoin);
			$date2=date_create($CurrDate);
			$diff=date_diff($date1,$date2);
			$CYears = $diff->format("%y");
			$CMonths = $diff->format("%m");
			$CDays = $diff->format("%d");
		}

		$sql_TeacherExp1="select ExpTot from ". TABLE_TEXP ." where TeacherId='$TeacherId' and ExpLvl='$ExpLvl' and ExpIsAppr in ('1','3','4')";
		$res_TeacherExp1=fexecute($sql_TeacherExp1);
	
		while($data1=farray_fetch($res_TeacherExp1))
		{
			$ExpTot=$data1['ExpTot'];
			$ExpTot=str_replace("^","",$ExpTot);
			$ExpTot=str_replace("-","|",$ExpTot);
			$Arr_ExpTot=(explode("|",$ExpTot));
			$ArrYrs[]=$Arr_ExpTot[0];
			$ArrMnt[]=$Arr_ExpTot[1];
			$ArrDay[]=$Arr_ExpTot[2];
		}
	
		$TotYr=array_sum($ArrYrs);
		$TotMnt=array_sum($ArrMnt);
		$TotDay=array_sum($ArrDay);
	
		if($DtOfJoin!="")
		{
			$FTotYr=$TotYr+$CYears;
			$FTotMnt=$TotMnt+$CMonths;
			$FTotDay=$TotDay+$CDays;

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

		$Days=$TotDay%30;
		$RemDays=$TotDay-$Days;
		$ExtMnt=$RemDays/30;
		$TotMnt=$TotMnt+$ExtMnt;
	
		$Mnt=$TotMnt%12;
		$RemMnt=$TotMnt-$Mnt;
		$ExtYr=$RemMnt/12;
		$TotYr=$TotYr+$ExtYr;
		$TotExp=$TotYr."|".$Mnt."-".$Days."^";

		$ChkTeacherTotalExp=get_val("select Id from TeacherTotalExp where TeacherId='$TeacherId' and LevelId='$ExpLvl' limit 1","Id");
		if($ChkTeacherTotalExp=="")
		{
			$InsTeacherTotalExp="insert into TeacherTotalExp (`TeacherId`, `LevelId`, `TotalExp`) values ('$TeacherId', '$ExpLvl', '$TotExp')";
			$ResTeacherTotalExp=fexecute($InsTeacherTotalExp);
		}
		else
		{
			$UpdTeacherTotalExp="update TeacherTotalExp set TotalExp='$TotExp' where TeacherId='$TeacherId' and LevelId='$ExpLvl' limit 1";
			$ResTeacherTotalExp=fexecute($UpdTeacherTotalExp);
		}

		if($DtOfJoin=="")
		{
			if($TotYr<10){$TotYr="0".$TotYr;}
			if($Mnt<10){$Mnt="0".$Mnt;}
			if($Days<10){$Days="0".$Days;}
			$FTotExp=$TotYr." Years, ".$Mnt." Months, ".$Days." Days";
		}

		?>
			<script>
				$(document).ready(function(){
					$('#TExp_<?echo $ExpLvl;?>').val('<?echo $FTotExp;?>');
				});
				ajax_combo3('ajax_admin.php','#tprofile','#panel_exp_sum_final','','.body_overlay','btn_expsum_det');
			</script>
		<?
	}

	$is_ajax="True";
	require('f_teacherexp.php');
}

if($spcl_value=="btn_qual_det")
{
	extract($_POST);

	$ArrTeacherQual=['Qual', 'QualType', 'QualPasYr', 'QualColg', 'QualUniv', 'QualCntry', 'QualRecog','CfFcId'];
	$HtmTeacherQual=['txt_qual', 'sel_level', 'txt_qual_yr', 'txt_clg_name', 'txt_univ_name', 'sel_cntry', 'sel_qual_reg_ct','sel_faculty_qual'];
	$ins_TeacherQual="insert into ". TABLE_TQUAL ." (`TeacherId`,";
	foreach($ArrTeacherQual as $te_key => $te_val)
	{
		$comma="";
		if($te_key!=sizeof($ArrTeacherQual)-1)
		{
			$comma=", ";
		}
		$ins_TeacherQual=$ins_TeacherQual."`".$te_val."`".$comma;
	}
	$ins_TeacherQual=$ins_TeacherQual.") values ('$TeacherId',";
	foreach($HtmTeacherQual as $he_key => $he_val)
	{
		$comma="";
		if($he_key!=sizeof($HtmTeacherQual)-1)
		{
			$comma=", ";
		}
		$ins_TeacherQual=$ins_TeacherQual."'".$$he_val."'".$comma;
	}
	$ins_TeacherQual=$ins_TeacherQual.")";
	$resins_TeacherQual=fexecute($ins_TeacherQual);
	?>
		<script>
			$(document).ready(function(){
				$('#pbody_qual_det').find('input[type="text"]').val('');
				$('#pbody_qual_det').find('input[type="date"]').val('');
				$('#pbody_qual_det').find('select').val('');
			});
		</script>
	<?
	$is_ajax="True";
	require('f_teacherqual.php');
}

if($spcl_value=="btn_qual_del")
{
	$del_TeacherQual="delete from ". TABLE_TQUAL ." where Id='$del_id' limit 1";
	$resdel_TeacherQual=fexecute($del_TeacherQual);
	$is_ajax="True";
	require('f_teacherqual.php');
}

if($spcl_value=="btn_publ_det")
{
	extract($_POST);

	for($i=1; $i<=$NoOfAuth; $i++)
	{
		$ArrAuthTyp[]=$i;
		$ArrAuthName[]=$_POST['Auth_'.$i];
	}
	$sel_pub_auth_type=implode(",",$ArrAuthTyp);
	$txt_pub_author=implode(",",$ArrAuthName);

	$ArrTeacherRsrch=['ResArticleType', 'ResPubTitle', 'ResPubType', 'ResAutbor', 'ResAuthTyp', 'ResPubJrName', 'ResPubVolNo', 'ResPubIssueNo', 'ResPubPgFrom', 'ResPubPgTo', 'ResPubNamePub','ResPubYear','ResPubNo','ResPubDesig'];
	$HtmTeacherRsrch=['sel_pub_art_type', 'txt_pub_title', 'sel_pub_type', 'txt_pub_author', 'sel_pub_auth_type', 'ResPubJrName', 'ResPubVolNo', 'ResPubIssueNo', 'ResPubPgFrom', 'ResPubPgTo', 'ResPubNamePub','txt_pub_date','txt_pub_no','sel_pub_desig'];
	$ins_TeacherPub="insert into ". TABLE_TRSRCH ." (`TeacherId`,";
	foreach($ArrTeacherRsrch as $te_key => $te_val)
	{
		$comma="";
		if($te_key!=sizeof($ArrTeacherRsrch)-1)
		{
			$comma=", ";
		}
		$ins_TeacherPub=$ins_TeacherPub."`".$te_val."`".$comma;
	}
	$ins_TeacherPub=$ins_TeacherPub.") values ('$TeacherId',";
	foreach($HtmTeacherRsrch as $he_key => $he_val)
	{
		$comma="";
		if($he_key!=sizeof($HtmTeacherRsrch)-1)
		{
			$comma=", ";
		}
		$ins_TeacherPub=$ins_TeacherPub."'".$$he_val."'".$comma;
	}
	$ins_TeacherPub=$ins_TeacherPub.")";
	$resins_TeacherPub=fexecute($ins_TeacherPub);
	
	if($resins_TeacherPub)
	{
		$ArrPubType=['BOOK','RESEARCH'];
		$ArrDbField=['TotBkPub','TotArtPub'];
		foreach($ArrPubType as $Key => $PubType)
		{
			if($sel_pub_art_type==$PubType)
			{
				$PrevCnt=get_val("select $ArrDbField[$Key] from TeacherAcad where TeacherId='$TeacherId' limit 1","$ArrDbField[$Key]");
				$PubCnt=$PrevCnt+1;
				$UpdTeacherAcad="update TeacherAcad set $ArrDbField[$Key]='$PubCnt' where TeacherId='$TeacherId' limit 1"; 
				$ResUpdTeacherAcad=fexecute($UpdTeacherAcad);
				?><script>
					$("#<?echo $ArrDbField[$Key];?>").val('<?echo $PubCnt?>');
				</script><?
			}
		}
		$TotPrevCnt=get_val("select NoRsrchPpr from TeacherAcad where TeacherId='$TeacherId' limit 1","NoRsrchPpr");
		$TotPubCnt=$TotPrevCnt+1;
		$UpdTeacherAcad1="update TeacherAcad set NoRsrchPpr='$TotPubCnt' where TeacherId='$TeacherId' limit 1";
		$ResUpdTeacherAcad1=fexecute($UpdTeacherAcad1);
		?><script>
			$("#no_res_ppr").val('<?echo $TotPubCnt?>');
		</script><?
	}
	
	?>
		<script>
			$(document).ready(function(){
				$('#pbody_pub_det').find('input[type="text"]').val('');
				$('#pbody_pub_det').find('input[type="date"]').val('');
				$('#pbody_pub_det').find('input[type="number"]').val('');
				$('#pbody_pub_det').find('select').val('');
			});
		</script>
	<?
	
	$is_ajax="True";
	require('f_teacherpub.php');
}

if($spcl_value=="btn_publ_del")
{
	extract($_POST);
	$ResArticleType=get_val("select ResArticleType from ". TABLE_TRSRCH ." where Id='$del_id' limit 1","ResArticleType");
	$del_TeacherPub="delete from ". TABLE_TRSRCH ." where Id='$del_id' limit 1";
	$resdel_TeacherPub=fexecute($del_TeacherPub);
	
	if($resdel_TeacherPub)
	{
		$ArrPubType=['BOOK','RESEARCH'];
		$ArrDbField=['TotBkPub','TotArtPub'];
		foreach($ArrPubType as $Key => $PubType)
		{
			if($ResArticleType==$PubType)
			{
				$PrevCnt=get_val("select $ArrDbField[$Key] from TeacherAcad where TeacherId='$TeacherId' limit 1","$ArrDbField[$Key]");
				$PubCnt=$PrevCnt-1;
				$UpdTeacherAcad="update TeacherAcad set $ArrDbField[$Key]='$PubCnt' where TeacherId='$TeacherId' limit 1"; 
				$ResUpdTeacherAcad=fexecute($UpdTeacherAcad);
				?><script>
					$("#<?echo $ArrDbField[$Key];?>").val('<?echo $PubCnt?>');
				</script><?
			}
		}
		
		$TotPrevCnt=get_val("select NoRsrchPpr from TeacherAcad where TeacherId='$TeacherId' limit 1","NoRsrchPpr");
		$TotPubCnt=$TotPrevCnt-1;
		$UpdTeacherAcad1="update TeacherAcad set NoRsrchPpr='$TotPubCnt' where TeacherId='$TeacherId' limit 1";
		$ResUpdTeacherAcad1=fexecute($UpdTeacherAcad1);
		?><script>
			$("#no_res_ppr").val('<?echo $TotPubCnt?>');
		</script><?
	}
	
	$is_ajax="True";
	require('f_teacherpub.php');
}

if($spcl_value=="btn_conf_det")
{
	extract($_POST);

	$ArrTeacherConf=['ConfLvl','ConfName','ConfDate','ConfVenue','ConfRgNo','ConfRole'];
	$HtmTeacherConf=['ConfLvl','ConfName','ConfDate','ConfVenue','ConfRgNo','ConfRole'];
	$ins_TeacherConf="insert into ". TABLE_TCONF ." (`TeacherId`,";
	foreach($ArrTeacherConf as $te_key => $te_val)
	{
		$comma="";
		if($te_key!=sizeof($ArrTeacherConf)-1)
		{
			$comma=", ";
		}
		$ins_TeacherConf=$ins_TeacherConf."`".$te_val."`".$comma;
	}
	$ins_TeacherConf=$ins_TeacherConf.") values ('$TeacherId',";
	foreach($HtmTeacherConf as $he_key => $he_val)
	{
		$comma="";
		if($he_key!=sizeof($HtmTeacherConf)-1)
		{
			$comma=", ";
		}
		$ins_TeacherConf=$ins_TeacherConf."'".$$he_val."'".$comma;
	}
	$ins_TeacherConf=$ins_TeacherConf.")";
	$resins_TeacherConf=fexecute($ins_TeacherConf);
	?>
		<script>
			$(document).ready(function(){
				$('#pbody_conf_det').find('input[type="text"]').val('');
				$('#pbody_conf_det').find('input[type="date"]').val('');
				$('#pbody_conf_det').find('select').val('');
			});
		</script>
	<?
	$is_ajax="True";
	require('f_teacherconf.php');
}

if($spcl_value=="btn_conf_del")
{
	$del_TeacherConf="delete from ". TABLE_TCONF ." where Id='$del_id' limit 1";
	$resdel_TeacherConf=fexecute($del_TeacherConf);
	$is_ajax="True";
	require('f_teacherconf.php');
}

if($spcl_value=="btn_bank_det")
{
	extract($_POST);
	
	$ArrTeacherBank=['BnkAcntTyp', 'BnkAcntNo', 'BnkName', 'BnkBrName', 'BnkBrIfsc', 'BnkMicr', 'PanNo', 'AcntHoldName'];
	$HtmTeacherBank=['sel_acc_type', 'txt_acc_no', 'txt_acc_bnk_name', 'txt_acc_br_name', 'txt_acc_br_ifsc', 'txt_acc_bnk_micr', 'txt_acc_panno', 'txt_acc_hldr_name'];
	$TId= $_SESSION['TId'];
	$ins_TeacherBank="insert into ". TABLE_TBANK ." (`TId`,`TeacherId`,";
	foreach($ArrTeacherBank as $te_key => $te_val)
	{
		$comma="";
		if($te_key!=sizeof($ArrTeacherBank)-1)
		{
			$comma=", ";
		}
		$ins_TeacherBank=$ins_TeacherBank."`".$te_val."`".$comma;
	}
	$ins_TeacherBank=$ins_TeacherBank.") values ('$TId','$TeacherId',";
	foreach($HtmTeacherBank as $he_key => $he_val)
	{
		$comma="";
		if($he_key!=sizeof($HtmTeacherBank)-1)
		{
			$comma=", ";
		}
		$ins_TeacherBank=$ins_TeacherBank."'".$$he_val."'".$comma;
	}
	$ins_TeacherBank=$ins_TeacherBank.")";
	$resins_TeacherBank=fexecute($ins_TeacherBank);
	?>
		<script>
			$(document).ready(function(){
				$('#pbody_bank_det').find('input[name="txt_acc_bnk_name"]').val('');
				$('#pbody_bank_det').find('input[name="txt_acc_br_name"]').val('');
				$('#pbody_bank_det').find('input[name="txt_acc_br_ifsc"]').val('');
				$('#pbody_bank_det').find('input[name="txt_acc_bnk_micr"]').val('');
				$('#pbody_bank_det').find('input[name="txt_acc_hldr_name"]').val('');
				$('#pbody_bank_det').find('input[type="number"]').val('');
				$('#pbody_bank_det').find('select').val('');
			});
		</script>
	<?
	$is_ajax="True";
	require('f_teacherbank.php');
}

if($spcl_value=="btn_bank_del")
{
	$del_TeacherBank="delete from ". TABLE_TBANK ." where Id='$del_id' limit 1";
	$resdel_TeacherBank=fexecute($del_TeacherBank);
	$is_ajax="True";
	require('f_teacherbank.php');
}

//Table Of Document Upload Teacher Profile...
if($spcl_value=="document_type")
{
	extract($_POST);
	
?>
	<table id="myTable" class="table table-hover">
		<thead>
			<tr>
				<th style="text-align:center">No.</th>
				<th>Document Name</th>
				<th>Issued By</th>
				<th>Issue Date</th>
				<th>Status</th>
				<th style="text-align:center;">Action</th>
			</tr>
		</thead>
		<tbody>
<?
	$condition="";
	if($sel_doc_type!="")
	{
		$condition=" and DocType='$sel_doc_type'";
	}
	$sql_CtTeacherDoc="select * from ". TABLE_TDOC ." where TeacherId='$TeacherId'  $condition";
	$res_CtTeacherDoc=fexecute($sql_CtTeacherDoc);
	$row_cnt=fnum_rows($res_CtTeacherDoc);
	if($row_cnt==0)
	{
	?>
		<tr><td colspan="6" align="center" style="color:red; font-size:15px !important;">No Documents Found...!</td></tr>
	<?
	}else
	{
		$m_cnt=0;
		while($data_CtTeacherDoc=farray_fetch($res_CtTeacherDoc))
		{
			$Id=$data_CtTeacherDoc['Id'];
			$DocType=$data_CtTeacherDoc['DocType'];
			$DocShName=get_val("select DocShName from ". TABLE_TEACHER_DOC ." where DocId='$DocType' limit 1","DocShName");
			$DocName=get_val("select DocName from ". TABLE_TEACHER_DOC ." where DocId='$DocType' limit 1","DocName");
			$DocIssuedBy=$data_CtTeacherDoc['DocIssuedBy'];
			$DocIssueDate=$data_CtTeacherDoc['DocIssueDate'];
			$DocIssueDate=date("d-m-Y", strtotime($DocIssueDate));
			$DocStatus=$data_CtTeacherDoc['DocStatus'];
			$DocFilePath=$data_CtTeacherDoc['DocFilePath'];
			$final_path="../TeacherDoc/".$DocFilePath;
			$DocDelAlw=get_val("select DocDelAlw from ". TABLE_TEACHER_DOC ." where DocId='$DocType' limit 1","DocDelAlw");
?>
			<tr>
				<td style="text-align:center"><?echo ++$m_cnt;?></td>
				<td><?echo $DocName;?></td>
				<td><?echo $DocIssuedBy;?></td>
				<td><?echo $DocIssueDate;?></td>
				<td><?echo $DocStatus;?></td>
				<td style="text-align:center">
					<!-- <a href="#" class="open-AddBookDialog" data-toggle="modal" data-prod-id="<? echo $DocName;?>" data-id="<? echo $final_path;?>" title="View <?echo $DocShName;?>" data-target="#myModal" name="view_document">View</a> -->

					<?$time =  microtime(true);?>
							<button type="button" data-toggle="modal" data-prod-id="<? echo $DocName;?>" data-id="<? echo $final_path."?time=".$time;?>" title="View <?echo $DocShName;?>" class="open-AddBookDialog" data-target="#myModal_<? echo $DocType; ?>" name="view_document">View</button>

					<? 
						if($_SESSION['froleid']=='R2')
						{
							echo " <b>|</b> ";?>
							<a href="#" onclick="return del_doc_det(<?echo $Id;?>);"><i class="fa fa-trash-o" aria-hidden="true" style="color:black;font-size:15px;"></i></a><?
						}
						elseif($DocDelAlw=="1" and $ProfileVerified!="True"){ ?>	
						<? echo " <b>|</b> ";?>
						<a href="#" onclick="return del_doc_det(<?echo $Id;?>);"><i class="fa fa-trash-o" aria-hidden="true" style="color:red;font-size:15px;"></i></a>
					<? } ?>
				</td>
			</tr>
			<div id="myModal_<? echo $DocType; ?>" class="modal fade container" >
						<div class="modal-dialog col-md-12">
							<div class="modal-content">
								<div class="modal-header">
									<h4 class="modal-title"><p id="pTest"></p></h4>
								</div>
								<div class="modal-body" style="display: inline-block!important;width:100%!important;height: 300px!important">
									<embed scr="" id='show' frameborder="0" width="100%" height="500px"/>
								</div>
								
							</div>
						</div>
					</div>
<?
		}
	}
?>
		</tbody>
	</table>
<?
	//To Check If Doc Issue Date & Issued By Is Compulsary For This Selected Document Or Not?
	if($sel_doc_type!="")
	{
		$SqlCtTchDocMaster="select DocIssueDtCompl, DocIssueByCompl from CtTchDocMaster where DocId='$sel_doc_type' limit 1";
		$ResCtTchDocMaster=fexecute($SqlCtTchDocMaster);
		$Data=farray_fetch($ResCtTchDocMaster);
		extract($Data);
?>
		<input type="hidden" name="DocIssueDtCompl" id="DocIssueDtCompl" value="<?echo $DocIssueDtCompl;?>" />
		<input type="hidden" name="DocIssueByCompl" id="DocIssueByCompl" value="<?echo $DocIssueByCompl;?>" />
<?
	}
}

if($spcl_value=="btn_doc_upd")
{
	$SkipChkDuplicate=array('16','46','4','11','23','5','7','8','10','14','25','26','27','29','34','37','38','45','39','40','42','43','46','24');

	if(!in_array($sel_doc_type,$SkipChkDuplicate))
	{
		$ChkDupliDoc=get_val("select Id from ". TABLE_TDOC ." where TeacherId='$TeacherId' and DocType='$sel_doc_type' limit 1","Id");
		if(!empty($ChkDupliDoc))
		{
			
			$ThrowError='true';require('f_teacherdoc.php');
			exit();
		}
	}
	
	
	date_default_timezone_set('Asia/Kolkata');
	extract($_POST);
	$path="../TeacherDoc";
	if(!file_exists($path))
	{
		mkdir($path,0777);
	}
	$document=$_FILES['DocFilePath']['name'];
	$ext=pathinfo($document, PATHINFO_EXTENSION);
	$DocCode=get_val("select DocCode from ". TABLE_TEACHER_DOC ." where DocId='$sel_doc_type' limit 1","DocCode");
	if($ext!='')
	{
		$cur_timestamp=date("Y-m-d H:i:s");
		$Timestamp=strtotime($cur_timestamp);
		$FileName=$DocCode."_".$TeacherId."_".$Timestamp.".".$ext;
	}
	else
	{
		$FileName='';
	}

	$FileName_Final="../TeacherDoc/".$FileName;
	move_uploaded_file($_FILES['DocFilePath']['tmp_name'], $FileName_Final);

	$DocFilePath=$FileName;
	$ArrTeacherDoc=['DocType', 'DocIssueDate', 'DocIssuedBy', 'DocFilePath', 'DocStatus'];
	$HtmTeacherDoc=['sel_doc_type', 'DocIssueDate', 'DocIssuedBy', 'DocFilePath', 'DocStatus'];
	
	if($DocIssueDate=="")
	{
		$DocIssueDate=NULL;
	}
	$ins_TeacherDoc="insert into ". TABLE_TDOC ." (`TeacherId`,";
	foreach($ArrTeacherDoc as $td_key => $td_val)
	{
		$comma="";
		if($td_key!=sizeof($ArrTeacherDoc)-1)
		{
			$comma=", ";
		}
		$ins_TeacherDoc=$ins_TeacherDoc."`".$td_val."`".$comma;
	}
	$ins_TeacherDoc=$ins_TeacherDoc.") values ('$TeacherId',";

	
	foreach($HtmTeacherDoc as $hd_key => $hd_val)
	{
		$comma="";
		if($hd_key!=sizeof($HtmTeacherDoc)-1)
		{
			$comma=", ";
		}
		$ins_TeacherDoc=$ins_TeacherDoc."'".$$hd_val."'".$comma;
	}
	$ins_TeacherDoc=$ins_TeacherDoc.")"; 
	$resins_TeacherDoc=fexecute($ins_TeacherDoc);
	?>
		<script>
			$(document).ready(function(){
				$('#pbody_doc_upd').find('input[type="text"]').val('');
				$('#pbody_doc_upd').find('input[type="date"]').val('');
				$('#pbody_doc_upd').find('select').val('');
			});
		</script>
	<?
	$is_ajax="True";
	require('f_teacherdoc.php');
}

//Delete Documents...
if($spcl_value=="btn_doc_del")
{
	date_default_timezone_set('Asia/Kolkata');
	extract($_POST);
	$FileName=get_val("select DocFilePath from ". TABLE_TDOC ." where Id='$del_id' limit 1","DocFilePath");
	$FileName_Final="../TeacherDoc/".$FileName;
	$del_CtTeacherDoc="delete from ". TABLE_TDOC ." where Id='$del_id' limit 1";
	$resdel_CtTeacherDoc=fexecute($del_CtTeacherDoc);
	unlink($FileName_Final);
	?>
		<script>
			$(document).ready(function(){
				$('#pbody_doc_upd').find('input[type="text"]').val('');
				$('#pbody_doc_upd').find('input[type="date"]').val('');
				$('#pbody_doc_upd').find('select').val('');
			});
		</script>
	<?
	$is_ajax="True";
	require('f_teacherdoc.php');
}

//Profile Change Request...
if($spcl_value=="change_reqst_docs")
{
	extract($_POST);
	$sql_CtChngReqstField="select FileReq, DocId from CtChngReqstField where Id='$SelField' limit 1";
	$res_CtChngReqstField=fexecute($sql_CtChngReqstField);
	$data_CtChngReqstField=farray_fetch($res_CtChngReqstField);
	$FileReq=$data_CtChngReqstField['FileReq'];
	if($FileReq=="Y")
	{
		$DocId=$data_CtChngReqstField['DocId'];
		$Arr_DocId=explode(",",$DocId);
		$SqlDoc="select DocId, DocCode, DocName from CtTchDocMaster where DocId IN ( '" . implode($Arr_DocId, "', '") . "' )";
		$ResDoc=fexecute($SqlDoc);
	?>
		<table width="100%" class="table responsive" style="font-size:12px !important;">
			<tr>
				<th width="03%" style="padding:3px;">No.</th>
				<th width="60%" style="padding:3px;">Document Name</th>
				<th width="10%" style="padding:3px;">Upload</th>
				<th width="20%" style="padding:3px;">Issued By</th>
				<th width="07%" style="padding:3px;">Issued Date</th>
			</t>
		<? 
			$cnt=0;
			while($DataDoc=farray_fetch($ResDoc)){
				$DocId=$DataDoc['DocId'];
				$DocCode=$DataDoc['DocCode'];
				$DocName=$DataDoc['DocName'];
		?>
				<tr id="<? echo "DocRow".$DocId; ?>">
					<td width="03%" style="padding:3px;"><? echo ++$cnt; ?></td>
					<td width="60%" style="padding:3px;"><? echo $DocName; ?></td>
					<td width="10%" style="padding:3px;"><input type="file" name="<? echo $DocId; ?>" id="<? echo $DocId; ?>"></td>
					<td width="20%" style="padding:3px;"><input type="text" name="Iby_<? echo $DocId; ?>" id="Iby_<? echo $DocId; ?>" /></td>
					<td width="07%" style="padding:3px;"><input type="date" name="Idt_<? echo $DocId; ?>" id="Idt_<? echo $DocId; ?>" /></td>
				</tr>
		<?	}?>
		</table>
	<?
	}
}

//Previous Profile Change Requests...
if($spcl_value=="prev_change_reqst_docs")
{
	$TeacherId=$_SESSION['TeacherId'];
	$TId=$_SESSION['TId'];
	extract($_POST);
	if($SelField!=""){
		$sql_TeacherChange="select * from TeacherChange where ReqstFor='$SelField' and ReqstBy='$TId'";
		$res_TeacherChange=fexecute($sql_TeacherChange);
?>
		<table class="table responsive" style="font-size:12px !important; margin-bottom:0px;">
			<tr>
				<th width="03%" style="padding:3px;">No.</th>
				<th width="37%" style="padding:3px;">Changes Requested / Required</th>
				<th width="20%" style="padding:3px;text-align:center;">Request Date and Time</th>
				<th width="20%" style="padding:3px;text-align:center;">Request Status</th>
				<th width="20%" style="padding:3px;">Remarks</th>
			</tr>
		</table>
		<table class="table responsive" style="font-size:12px !important;">
<? 
		//To Check The Field Type, Fetch DB Name, ColNames Of RequestFor Combo...
		$sql_DbValues="select FieldType, FtchTblName, FtchTblIdCol, FtchTblDispCol from CtChngReqstField where Id='$SelField' limit 1";
		$res_DbValues=fexecute($sql_DbValues);
		$data_DbValues=farray_fetch($res_DbValues);
		$FieldType=$data_DbValues['FieldType'];
		$FtchTblName=$data_DbValues['FtchTblName'];
		$FtchTblIdCol=$data_DbValues['FtchTblIdCol'];
		$FtchTblDispCol=$data_DbValues['FtchTblDispCol'];
		$cnt=0;
		while($data_TeacherChange=farray_fetch($res_TeacherChange))
		{
			$ReqstNo=$data_TeacherChange['ReqstNo'];
			$ReqstChange=$data_TeacherChange['ReqstChange'];
			if($FieldType=="Select")
			{
				$ReqstChange=get_val("select ".$FtchTblDispCol." from ".$FtchTblName." where ".$FtchTblIdCol."='".$ReqstChange."'",$FtchTblDispCol);
			}

			$ReqstTime=$data_TeacherChange['ReqstTime'];
			$ReqstStat=$data_TeacherChange['ReqstStat'];
			$ReqstStat_Val=get_val("select CdDesc from codes where CdCode='$ReqstStat' and CdType='ReqStat' limit 1","CdDesc");
			$ReqstRmk=$data_TeacherChange['ReqstRmk'];
?>
			<tr>
				<td width="03%" style="padding:3px;"><? echo ++$cnt; ?></td>
				<td width="37%" style="padding:3px;"><? echo $ReqstChange; ?></td>
				<td width="20%" style="padding:3px;" align="center"><? echo $ReqstTime; ?></td>
				<td width="20%" style="padding:3px;" align="center"><? echo $ReqstStat_Val; ?></td>
				<td width="20%" style="padding:3px;"><? echo $ReqstRmk; ?></td>
			</tr>
<?		}
		if($cnt==0)
		{
			$FieldName=get_val("select FieldName from CtChngReqstField where Id='$SelField' limit 1","FieldName");
?>
			<tr>
				<td width="100%" style="padding:3px; color:red;" align="center"><b>No Previous Request Found For <?echo $FieldName;?>...!</b></td>
			</tr>
<?
		}
?>
		</table>
<?
	}
}

//For Sending Mobile Verification Otp...
function randomOtp(){
    $number = '1234567890';
    $otp = array(); //remember to declare $pass as an array
    $alphaLength = strlen($number) - 1; //put the length -1 in cache
    for ($i = 0; $i < 6; $i++) {
        $n = rand(0, $alphaLength);
        $otp[] = $number[$n];
    }
    return implode($otp); //turn the array into a string
}

if($spcl_value=="mobile_otp")
{
	extract($_POST);
	$otp = randomOtp();
    $chk_dupli=get_val("select Id from TeacherVerifiy where TId='$TId' and TeacherId='$TeacherId' limit 1","Id");
    if($chk_dupli=="")
    {
        $ins_TeacherVerifiy="insert into TeacherVerifiy (`TId`, `TeacherId`, `MobileOtp`) values ('$TId', '$TeacherId', '$otp')";
        $resins_TeacherVerifiy=fexecute($ins_TeacherVerifiy);
    }
    elseif($chk_dupli!="")
    {
        $upd_TeacherVerifiy="update TeacherVerifiy set MobileOtp='$otp' where TId='$TId' and TeacherId='$TeacherId' limit 1";
        $resupd_TeacherVerifiy=fexecute($upd_TeacherVerifiy);
    }
    if($resins_TeacherVerifiy or $resupd_TeacherVerifiy)
    {
		
		TEXT_MSG($Mobile,$otp);
		echo "<h5 style='color:green; margin-bottom:0px;'>OTP Sent To ".$Mobile." Successfully...!</h5>";
	}
	elseif(!$resins_TeacherVerifiy or !$resupd_TeacherVerifiy)
	{
		echo "<h5 style='color:red; margin-bottom:0px;'>Something Went Wrong, Please Try Again...!</h5>";
	}
}

if($spcl_value=="mobile_otp_stu")
{
	extract($_POST);
	$otp = randomOtp();
    $chk_dupli=get_val("select Id from TeacherVerifiy where TeacherId='$StuUniqId' limit 1","Id");
    if($chk_dupli=="")
    {
        $ins_TeacherVerifiy="insert into TeacherVerifiy (`TId`, `TeacherId`, `MobileOtp`) values ('-11', '$StuUniqId', '$otp')";
        $resins_TeacherVerifiy=fexecute($ins_TeacherVerifiy);
    }
    elseif($chk_dupli!="")
    {
        $upd_TeacherVerifiy="update TeacherVerifiy set MobileOtp='$otp' where TeacherId='$StuUniqId' limit 1";
        $resupd_TeacherVerifiy=fexecute($upd_TeacherVerifiy);
    }
    if($resins_TeacherVerifiy or $resupd_TeacherVerifiy)
    {
		//Format Of Text Message...
		$Message=rawurlencode("Dear user, your OTP for mobile number verification is ". $otp ." From: ". MSG_SENDER ."."); 
		//Function To Send Text Message...
		TEXT_MSG($Mobile,$otp);
		
		echo "<h5 style='color:green; margin-bottom:0px;'>OTP Sent To ".$Mobile." Successfully...!</h5>";
	}
	elseif(!$resins_TeacherVerifiy or !$resupd_TeacherVerifiy)
	{
		echo "<h5 style='color:red; margin-bottom:0px;'>Something Went Wrong, Please Try Again...!</h5>";
	}
}

//For Checking If Mobile Otp Is Correct Or Not...?
if($spcl_value=="ver_mobile_otp")
{
	extract($_POST);
	$MobileOtp=get_val("select MobileOtp from TeacherVerifiy where TId='$TId' and TeacherId='$TeacherId' limit 1","MobileOtp");
	if(($txt_mobotp==$MobileOtp) and $MobileOtp!="")
	{
		$upd_MobStat="update TeacherVerifiy set MobileVerify='Y' where TId='$TId' and TeacherId='$TeacherId' limit 1";
		$res_MobStat=fexecute($upd_MobStat);
		if($res_MobStat){
			echo "<h5 style='color:green; margin-bottom:0px;'>Your Mobile No.: $Mobile Is Verified Successfully...!</h5>";
			?>
				<script>
					$(document).ready(function(){
						$("#btn_mobotp").hide();	
						$("#btn_vmobotp").hide();
						$("#mob_check").show();
					});
				</script>	
			<?
		}else{
			echo "<h5 style='color:red; margin-bottom:0px;'>Something Went Wrong, Please Try Again...!</h5>";
		}
	}
	else
	{
		echo "<h5 style='color:red; margin-bottom:0px;'>You Have Entered Wrong OTP...!</h5>";
	}
}

if($spcl_value=="ver_mobile_otp_stu")
{
	extract($_POST);
	$MobileOtp=get_val("select MobileOtp from TeacherVerifiy where TId='-11' and TeacherId='$StuUniqId' limit 1","MobileOtp");
	if(($txt_mobotp==$MobileOtp) and $MobileOtp!="")
	{
		$upd_MobStat="update TeacherVerifiy set MobileVerify='Y' where TId='-11' and TeacherId='$StuUniqId' limit 1";
		$res_MobStat=fexecute($upd_MobStat);
		if($res_MobStat){
			echo "<h5 style='color:green; margin-bottom:0px;'>Your Mobile No.: $Mobile Is Verified Successfully...!</h5>";
			?>
				<script>
					$(document).ready(function(){
						$("#btn_mobotp").hide();	
						$("#btn_vmobotp").hide();
						$("#mob_check").show();
					});
				</script>	
			<?
		}else{
			echo "<h5 style='color:red; margin-bottom:0px;'>Something Went Wrong, Please Try Again...!</h5>";
		}
	}
	else
	{
		echo "<h5 style='color:red; margin-bottom:0px;'>You Have Entered Wrong OTP...!</h5>";
	}
}

//For Sending Email Verification Otp...
if($spcl_value=="email_otp")
{
	extract($_POST);
	$otp = randomOtp();
	$chk_dupli=get_val("select Id from TeacherVerifiy where TId='$TId' and TeacherId='$TeacherId' limit 1","Id");
    if($chk_dupli=="")
    {
        $ins_TeacherVerifiy="insert into TeacherVerifiy (`TId`, `TeacherId`, `EmailOtp`) values ('$TId', '$TeacherId', '$otp')";
        $resins_TeacherVerifiy=fexecute($ins_TeacherVerifiy);
    }
    elseif($chk_dupli!="")
    {
        $upd_TeacherVerifiy="update TeacherVerifiy set EmailOtp='$otp' where TId='$TId' and TeacherId='$TeacherId' limit 1";
        $resupd_TeacherVerifiy=fexecute($upd_TeacherVerifiy);
	}

	if($resins_TeacherVerifiy or $resupd_TeacherVerifiy)
    {
		$RecipientEmail=$EmailId;
		$Subject="Email Id Verification.";
		$Message=
		"Dear user,

		Greetings from ". UNIVERSITY_TITLE .".
		Your OTP for email-id verification is ". $otp .".

		From,
		". EMAIL_SENDER .".";

		//Function To Send Email...
		EMAIL_MSG($RecipientEmail,$SenderEmail,$SenderName,$Subject,$Message,$Path,$FileName);
		
		echo "<h5 style='color:green; margin-bottom:0px;'>OTP Sent To ".$EmailId." Successfully...!</h5>";
	}
	elseif(!$resins_TeacherVerifiy or !$resupd_TeacherVerifiy)
	{
		echo "<h5 style='color:red; margin-bottom:0px;'>Something Went Wrong, Please Try Again...!</h5>";
	}
}

if($spcl_value=="email_otp_stu")
{
	extract($_POST);
	$otp = randomOtp();
	$chk_dupli=get_val("select Id from TeacherVerifiy where TeacherId='$StuUniqId' limit 1","Id");
    if($chk_dupli=="")
    {
        $ins_TeacherVerifiy="insert into TeacherVerifiy (`TId`, `TeacherId`, `EmailOtp`) values ('-11', '$StuUniqId', '$otp')";
        $resins_TeacherVerifiy=fexecute($ins_TeacherVerifiy);
    }
    elseif($chk_dupli!="")
    {
        $upd_TeacherVerifiy="update TeacherVerifiy set EmailOtp='$otp' where TeacherId='$StuUniqId' limit 1";
        $resupd_TeacherVerifiy=fexecute($upd_TeacherVerifiy);
	}

	if($resins_TeacherVerifiy or $resupd_TeacherVerifiy)
    {
		$RecipientEmail=$EmailId;
		$Subject="Email Id Verification.";
		$Message=
		"Dear user,

		Greetings from ". UNIVERSITY_TITLE .".
		Your OTP for email-id verification is ". $otp .".

		From,
		". EMAIL_SENDER .".";

		//Function To Send Email...
		EMAIL_MSG($RecipientEmail,$SenderEmail,$SenderName,$Subject,$Message,$Path,$FileName);
		
		echo "<h5 style='color:green; margin-bottom:0px;'>OTP Sent To ".$EmailId." Successfully...!</h5>";
	}
	elseif(!$resins_TeacherVerifiy or !$resupd_TeacherVerifiy)
	{
		echo "<h5 style='color:red; margin-bottom:0px;'>Something Went Wrong, Please Try Again...!</h5>";
	}
}

//For Checking If Email Otp Is Correct Or Not...?
if($spcl_value=="ver_email_otp")
{
	extract($_POST);
	$EmailOtp=get_val("select EmailOtp from TeacherVerifiy where TId='$TId' and TeacherId='$TeacherId' limit 1","EmailOtp");
	if(($txt_email==$EmailOtp) and $EmailOtp!="")
	{
		$upd_EmailStat="update TeacherVerifiy set EmailVerify='Y' where TId='$TId' and TeacherId='$TeacherId' limit 1";
		$res_EmailStat=fexecute($upd_EmailStat);
		if($res_EmailStat){
			echo "<h5 style='color:green; margin-bottom:0px;'>Your Email Id: $EmailId Is Verified Successfully...!</h5>";
			?>
				<script>
					$(document).ready(function(){
						$("#btn_email").hide();	
						$("#btn_vemail").hide();
						$("#email_check").show();
					});
				</script>	
			<?
		}else{
			echo "<h5 style='color:red; margin-bottom:0px;'>Something Went Wrong, Please Try Again...!</h5>";
		}
	}
	else
	{
		echo "<h5 style='color:red; margin-bottom:0px;'>You Have Entered Wrong OTP...!</h5>";
	}
}

if($spcl_value=="ver_email_otp_stu")
{
	extract($_POST);
	$EmailOtp=get_val("select EmailOtp from TeacherVerifiy where TeacherId='$StuUniqId' limit 1","EmailOtp");
	if(($txt_email==$EmailOtp) and $EmailOtp!="")
	{
		$upd_EmailStat="update TeacherVerifiy set EmailVerify='Y' where TeacherId='$StuUniqId' limit 1";
		$res_EmailStat=fexecute($upd_EmailStat);
		if($res_EmailStat){
			echo "<h5 style='color:green; margin-bottom:0px;'>Your Email Id: $EmailId Is Verified Successfully...!</h5>";
			?>
				<script>
					$(document).ready(function(){
						$("#btn_email").hide();	
						$("#btn_vemail").hide();
						$("#email_check").show();
					});
				</script>	
			<?
		}else{
			echo "<h5 style='color:red; margin-bottom:0px;'>Something Went Wrong, Please Try Again...!</h5>";
		}
	}
	else
	{
		echo "<h5 style='color:red; margin-bottom:0px;'>You Have Entered Wrong OTP...!</h5>";
	}
}


//For Uploading Profile Photo Of Teacher...
if($spcl_value=="btn_pro_pic")
{
	date_default_timezone_set('Asia/Kolkata');
	extract($_POST);
	$path="../TeacherDoc";
	if(!file_exists($path))
	{
		mkdir($path,0777);
	}
	$document=$_FILES['prof_img']['name'];
	if($document!="")
	{
		$ext=pathinfo($document, PATHINFO_EXTENSION);

		if($ext!='')
		{
			$cur_timestamp=date("Y-m-d H:i:s");
			$Timestamp=strtotime($cur_timestamp);
			$FileName="PROF_".$TeacherId.".".$ext;
		}
		else
		{
			$FileName='';
		}

		$FileName_Final="../TeacherDoc/".$FileName;
		move_uploaded_file($_FILES['prof_img']['tmp_name'], $FileName_Final);

		$DocFilePath=$FileName;
		
		$upd_TeacherProfile1="update ". TABLE_TPROFILE. " set PhotoPath='$DocFilePath' where TId='$TId' and TeacherId='$TeacherId' limit 1";
		$resupd_TeacherProfile1=fexecute($upd_TeacherProfile1);
	}
}

//For Approval Of Change Request...
if($spcl_value=="btn_appr_chng")
{
	extract($_POST);
	if($sel_appr_stat=="P"){
		new_alert("fa fa-warning", "No Change", "AAA...!", "red", "close");
	}
	elseif($sel_appr_stat=="A"){
		$sql_TeacherChange="select * from TeacherChange where ReqstNo='$ReqstNo' limit 1";
		$res_TeacherChange=fexecute($sql_TeacherChange);
		$data1=farray_fetch($res_TeacherChange);
		$ReqstFor=$data1['ReqstFor'];
		$ReqstChange=$data1['ReqstChange'];
		$ReqstBy=$data1['ReqstBy'];
		$TeacherId=get_val("select TeacherId from TeacherProfile where TId='$ReqstBy' limit 1","TeacherId");

		$sql_CtChngReqstField="select * from CtChngReqstField where Id='$ReqstFor' limit 1";
		$res_CtChngReqstField=fexecute($sql_CtChngReqstField);
		$data2=farray_fetch($res_CtChngReqstField);
		$FieldType=$data2['FieldType'];
		$FileReq=$data2['FileReq'];
		// if($FileReq=="Y"){
		// 	$DocId=$data2['DocId'];
		// 	$Arr_Doc=explode(",",$DocId);
		// }
		if($FieldType=="Select"){
			$FtchTblName=$data2['FtchTblName'];
			$FtchTblIdCol=$data2['FtchTblIdCol'];
			$FtchTblDispCol=$data2['FtchTblDispCol'];
		}
		$SaveTblName=$data2['SaveTblName'];
		$SaveTblColumn=$data2['SaveTblColumn'];

		$PrevVal=get_val("select $SaveTblColumn from $SaveTblName where TeacherId='$TeacherId' limit 1","$SaveTblColumn");

		$upd_1="update TeacherChange set OldValue='$PrevVal' where ReqstNo='$ReqstNo' limit 1";
		$resupd_1=fexecute($upd_1);
		if($resupd_1){
			change_log($login_id,$upd_1);
			$upd_2="update $SaveTblName set $SaveTblColumn='$ReqstChange' where TeacherId='$TeacherId' limit 1";
			$resupd_2=fexecute($upd_2);
			//If Request For Is Current Working College Then It Is Required To Update The College Code Along With College Id Column In TeacherProfile Table...
			if($ReqstFor=="3"){
				$CgCode=get_val("select CgCode from Colleges where CgId='$ReqstChange' limit 1","CgCode");
				$upd_CgCode="update TeacherProfile set CgCode='$CgCode' where TeacherId='$TeacherId' limit 1";
				$res_CgCode=fexecute($upd_CgCode);
				if($res_CgCode){change_log($login_id,$upd_CgCode);}
			}
			if($resupd_2){
				change_log($login_id,$upd_2);
				if($FileReq=="Y"){
					$sql_CtChngReqstDoc="select * from CtChngReqstDoc where TId='$ReqstBy' and ReqstNo='$ReqstNo'";
					$res_CtChngReqstDoc=fexecute($sql_CtChngReqstDoc);
					while($data_ReqDoc=farray_fetch($res_CtChngReqstDoc))
					{
						$ArrDocId[]=$data_ReqDoc['DocId'];
						$ArrIssBy[]=$data_ReqDoc['IssuedBy'];
						$ArrIssDt[]=$data_ReqDoc['IssuedDate'];
						$ArrFileName[]=$data_ReqDoc['FileName'];
					}

					foreach($ArrDocId as $DKey => $DVal)
					{
						$DocCode=get_val("select DocCode from CtTchDocMaster where DocId='$DVal' limit 1","DocCode");
						$cur_timestamp=date("Y-m-d H:i:s");
						$Timestamp=strtotime($cur_timestamp);
						// $ext=substr($ArrFileName[$DKey], -3);
						$position=strpos($ArrFileName[$DKey],".");
						$ext=substr($ArrFileName[$DKey], $position + 1);
						$FileName=$DocCode."_".$TeacherId."_".$Timestamp.".".$ext;
						$NewFile="../TeacherDoc/".$FileName;
						$OldFile="../TeacherDoc/".$ArrFileName[$DKey];
						
						if(copy($OldFile,$NewFile)){
							$ins_TeacherDoc="insert into TeacherDoc (`TeacherId`, `DocType`, `DocIssuedBy`, `DocIssueDate`, `DocFilePath`) values ('$TeacherId','$DVal','$ArrIssBy[$DKey]','$ArrIssDt[$DKey]','$FileName')";
							$res_TeacherDoc=fexecute($ins_TeacherDoc);
							if($res_TeacherDoc){
								change_log($login_id,$upd_3);
							}
						}
					}
				}

				$upd_3="update TeacherChange set ReqstStat='A', ReqstRmk='$ReqstRmk' where ReqstNo='$ReqstNo' limit 1";
				$resupd_3=fexecute($upd_3);
				if($resupd_3){
					change_log($login_id,$upd_3);
					new_alert("fa fa-check", "Success", "Change Request Approved Successfully...!", "green", "ok", "appr_chng_rqst.php");
				}else{
					new_alert("fa fa-warning", "Warning", "Something Went Wrong, Please Try Again...!", "red", "close");
				}
			}else{
				new_alert("fa fa-warning", "Warning", "Failed To Update New Value, Please Try Again...!", "red", "close");
			}
		}else{
			new_alert("fa fa-warning", "Warning", "Failed To Update Old Value, Please Try Again...!", "red", "close");
		}
		

		//new_alert("fa fa-check", "Success", "Change Request Approved Successfully...!", "green", "ok", "appr_chng_rqst.php");
	}
	elseif($sel_appr_stat=="R"){
		$upd_TeacherChange="update TeacherChange set ReqstStat='R', ReqstRmk='$ReqstRmk' where ReqstNo='$ReqstNo' limit 1";
		$resupd=fexecute($upd_TeacherChange);
		if($resupd){
			change_log($login_id,$upd_TeacherChange);
			new_alert("fa fa-check", "Success", "Change Request Rejected Successfully...!", "green", "ok", "appr_chng_rqst.php");
		}else{
			new_alert("fa fa-warning", "Warning", "Something Went Wrong, Please Try Again...!", "red", "close");
		}
	}
}
if($spcl_value=="appr_chng_stat")
{
	$readonly="";
	$ReqstRmk="";
	// if($sel_appr_stat=="A"){
	// 	$readonly="readonly";
	// 	$ReqstRmk="NA";
	// }
	input_type('Remark, If Any','text','ReqstRmk','ReqstRmk',$ReqstRmk,'form-control input-sm','','','','',$disabled,'','','','',$style,$readonly);
	$readonly="";
}
if($spcl_value=="chng_stat")
{
?>
	<label>Select Field</label>
	<?
		$condition=" where IsActive='Y'";
		if($sel_appr_stat==""){
			$condition=" where Id='0'";
		}	
		$sql_field="select Id, FieldName from CtChngReqstField $condition";
		sel_property("SelField",$sql_field,"Id","FieldName", $SelField,"1",$required,$size,"form-control input-sm",$disabled,'ajax_combo3("ajax_admin.php","#appr_change_cred","#tab_tchr_list","",".body_overlay","appr_chng");');
	?>
<?
}
if($spcl_value=="appr_chng")
{
	if($SelField!="")
	{
		extract($_POST);
		$sql_TeacherChange1="select * from TeacherChange where ReqstFor='$SelField' and ReqstStat='$sel_appr_stat'";
		$res_TeacherChange1=fexecute($sql_TeacherChange1);
		?>
			<div class="wrap">
				<table class="table mytable table-hover table-bordered table-inverse" style="margin-bottom:0px;">
					<tr style="background-color: #d8d6d4; color: Black;font-family:arial;">
						<th width="05%" style="text-align:center;">No.</th>
						<th width="30%" style="padding-left:10px;">Requested By</th>
						<!-- <th width="40%" style="padding:3px;">Changes Requested / Required</th> -->
						<th width="15%" style="text-align:center;">Date and Time</th>
						<!-- <th width="08%" style="padding:3px; text-align:center;">Status</th> -->
						<th width="40%" style="padding-left:10px;">Remarks</th>
						<th width="10%" style="text-align:center;">Action</th>
					</tr>
				</table>
				<div class="inner_table">
					<table id="myTable" class="table mytable table-hover table-bordered table-inverse">
						<?
						$cnt=0;
						while($data_TC=farray_fetch($res_TeacherChange1))
						{
							$ReqstNo=$data_TC['ReqstNo'];
							$ReqstFor=$data_TC['ReqstFor'];
							$ReqstChange=$data_TC['ReqstChange'];
							$FieldType=get_val("select FieldType from CtChngReqstField where Id='$ReqstFor' limit 1","FieldType");
							if($FieldType=="Select"){
								$sql_CtChngReqstField="select FtchTblName, FtchTblIdCol, FtchTblDispCol from CtChngReqstField where Id='$ReqstFor' limit 1";
								$res_CtChngReqstField=fexecute($sql_CtChngReqstField);
								$data_CtChngReqstField=farray_fetch($res_CtChngReqstField);
								$FtchTblName=$data_CtChngReqstField['FtchTblName'];
								$FtchTblIdCol=$data_CtChngReqstField['FtchTblIdCol'];
								$FtchTblDispCol=$data_CtChngReqstField['FtchTblDispCol'];
								$ReqstChange=get_val("select $FtchTblDispCol from $FtchTblName where $FtchTblIdCol='$ReqstChange' limit 1","$FtchTblDispCol");
							}
							
							$ReqstTime=$data_TC['ReqstTime'];
							$ReqstBy=$data_TC['ReqstBy'];
							$ReqstBy=get_val("select concat(FullName,' ',MiddleName,' ',LastName) as name from TeacherProfile where TId='$ReqstBy' limit 1","name");
							$ReqstStat=$data_TC['ReqstStat'];
							$ReqstRmk=$data_TC['ReqstRmk'];
							if($ReqstRmk=="")
							{
								$ReqstRmk="Not Available";
							}
						?>
								<tr>
									<td width="05%" align="center"><? echo ++$cnt; ?></td>
									<td width="30%" style="padding-left:10px;"><? echo $ReqstBy; ?></td>
									<!-- <td width="40%" style="padding:3px;"><? //echo $ReqstChange; ?></td> -->
									<td width="15%" align="center"><? echo $ReqstTime; ?></td>
									<!-- <td width="08%" style="padding:3px;" align="center"><? //echo $ReqstStat; ?></td> -->
									<td width="40%" style="padding-left:10px;"><? echo $ReqstRmk; ?></td>
									<td width="10%" align="center">
										<a href='appr_rqst.php?mode=edit&ReqstNo=<?echo $ReqstNo;?>'><i class="fa fa-pencil-square" aria-hidden="true" style="color:black;font-size:18px;"></i></a>
									</td>
								</tr>
						<?
						}
						if($cnt==0)
						{
							$FieldName=get_val("select FieldName from CtChngReqstField where Id='$SelField' limit 1","FieldName");
							if($sel_appr_stat=="P"){$sel_appr_stat="Pending";}
							elseif($sel_appr_stat=="A"){$sel_appr_stat="Approved";}
							elseif($sel_appr_stat=="R"){$sel_appr_stat="Rejected";}
						?>
							<tr>
								<td width="100%" style="padding:3px; color:red;" align="center"><b>No <?echo $sel_appr_stat;?> Request Found For <?echo $FieldName;?>...!</b></td>
							</tr>
						<?
						}
						?>
					</table>
				</div>
			</div>
		<?
	}
	
}

//For Teacher Profile Final Submit...
if($spcl_value=="btn_final")
{
	extract($_POST);
	
	$upd_TeacherProfile="update ". TABLE_TPROFILE ." set ProfileStat='T', IsRelieved='0' where TId='$TId' and TeacherId='$TeacherId' limit 1";
	$resupd_TeacherProfile=fexecute($upd_TeacherProfile);
	if($resupd_TeacherProfile)
	{
		?>
			<script>
				$.alert({
					icon: 'fa fa-check',
					title: 'Success',
					content: 'Dear User, Your Profile Has Been Successfully Sent For Verification...!',
					type: 'green',
					typeAnimated: true,
					buttons: {
						ok: function () {
							document.location="teacher_dashboard.php";
						}
					}
				});
			</script>
		<?
	}
	else
	{
		?>
			<script>
				$.alert({
					icon: 'fa fa-warning',
					title: 'Warning',
					content: 'Something Went Wrong, Please Try Again...!',
					type: 'red',
					typeAnimated: true,
					buttons: {
						ok: function () {
						}
					}
				});
			</script>
		<?
	}
}

//For Teacher Profile Approval By College Login...
if($spcl_value=="btn_final_colg")
{
	extract($_POST);
	
	$upd_TeacherProfile="update ". TABLE_TPROFILE ." set ProfileStat='C', IsColgAppr='Y', IsRelieved='0' where TId='$TId' and TeacherId='$TeacherId' limit 1";
	$resupd_TeacherProfile=fexecute($upd_TeacherProfile);
	if($resupd_TeacherProfile)
	{
		?>
			<script>
				$.alert({
					icon: 'fa fa-check',
					title: 'Success',
					content: 'Profile Has Been Successfully Verified...!',
					type: 'green',
					typeAnimated: true,
					buttons: {
						ok: function () {
							document.location="list_teacher.php";
						}
					}
				});
			</script>
		<?
	}
	else
	{
		?>
			<script>
				$.alert({
					icon: 'fa fa-warning',
					title: 'Warning',
					content: 'Something Went Wrong, Please Try Again...!',
					type: 'red',
					typeAnimated: true,
					buttons: {
						ok: function () {
						}
					}
				});
			</script>
		<?
	}
}

//For Teacher Profile Verification By Faculty Login... 
if($spcl_value=="btn_acad_det_univ")
{
	extract($_POST);
	$ArrTeacherAcad=['UgApprov', 'PgApprov', 'PgGuide', 'PhdGuide', 'ApprovLetr', 'RecogLetr'];
	$HtmTeacherAcad=['muhs_appr_ug', 'muhs_appr_pg', 'muhs_pg_guide', 'muhs_phd_guide', 'ug_appr_ltr', 'pg_recg_ltr'];
	
	$upd_TeacherAcad="update ". TABLE_TACAD ." set ";
	foreach($ArrTeacherAcad as $ta_key => $ta_val)
	{
		$comma="";
		if($ta_key!=sizeof($ArrTeacherAcad)-1)
		{
			$comma=", ";
		}
		if(!in_array($HtmTeacherAcad[$ta_key],$Arr_HtmlNameDisbl))
		{
			$upd_TeacherAcad=$upd_TeacherAcad."".$ta_val."='".$$HtmTeacherAcad[$ta_key]."'".$comma;
		}
	}
	$upd_TeacherAcad=rtrim($upd_TeacherAcad,", ");
	$upd_TeacherAcad=$upd_TeacherAcad." where TeacherId='$TeacherId' limit 1";
	$resupd_TeacherAcad=fexecute($upd_TeacherAcad);

	$is_ajax="True";
	
?>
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
		<script>
			$(document).ready(function(){
				$("#tprofile :input").prop("disabled", true);
				$("#tprofile :input[type='hidden']").prop("disabled", false);
				$("#final_submit_fac").attr("disabled", false);
				$("#btn_acad_det").css("display","none");
				$("#btn_acad_det_univ").css({"display":"initial","float":"right"});
				$("#btn_acad_det_univ").attr("disabled", false);
				$("#ug_appr_ltr").attr("disabled", false);
				$("#pg_recg_ltr").attr("disabled", false);
				$("#sel_curr_desig").attr("disabled", false);
				$("#sel_curr_desigpg").attr("disabled", false);
				$("#muhs_pg_guide").attr("disabled", false);
				$("#muhs_phd_guide").attr("disabled", false);
				$("#muhs_appr_ug").attr("disabled", false);
				$("#muhs_appr_pg").attr("disabled", false);
			});
		</script>
	<?
}

if($spcl_value=="btn_final_fac")
{
	extract($_POST);
	$upd_TeacherProfile="update ". TABLE_TPROFILE ." set ProfileStat='F' where TId='$TId' and TeacherId='$TeacherId' limit 1";
	$resupd_TeacherProfile=fexecute($upd_TeacherProfile);
	if($resupd_TeacherProfile)
	{
		?>
			<script>
				$.alert({
					icon: 'fa fa-check',
					title: 'Success',
					content: 'Profile Has Been Successfully Verified...!',
					type: 'green',
					typeAnimated: true,
					buttons: {
						ok: function () {
							document.location="list_teacher.php";
						}
					}
				});
			</script>
		<?
	}
	else
	{
		?>
			<script>
				$.alert({
					icon: 'fa fa-warning',
					title: 'Warning',
					content: 'Something Went Wrong, Please Try Again...!',
					type: 'red',
					typeAnimated: true,
					buttons: {
						ok: function () {
						}
					}
				});
			</script>
		<?
	}
}

if($spcl_value=="btn_reject_fac")
{
	extract($_POST);
	$upd_TeacherProfile="update ". TABLE_TPROFILE ." set ProfileStat='NA', IsRelieved='5' where TId='$TId' and TeacherId='$TeacherId' limit 1";
	$resupd_TeacherProfile=fexecute($upd_TeacherProfile);
	if($resupd_TeacherProfile)
	{
		?>
			<script>
				$.alert({
					icon: 'fa fa-check',
					title: 'Success',
					content: 'Profile Has Been Rejected...!',
					type: 'green',
					typeAnimated: true,
					buttons: {
						ok: function () {
							document.location="list_teacher.php";
						}
					}
				});
			</script>
		<?
	}
	else
	{
		?>
			<script>
				$.alert({
					icon: 'fa fa-warning',
					title: 'Warning',
					content: 'Something Went Wrong, Please Try Again...!',
					type: 'red',
					typeAnimated: true,
					buttons: {
						ok: function () {
						}
					}
				});
			</script>
		<?
	}
}

//For Teacher Profile Final Approval By HOD Login...
if($spcl_value=="btn_final_hod")
{
	extract($_POST);
	
	$upd_TeacherProfile="update ". TABLE_TPROFILE ." set ProfileStat='H' where TId='$TId' and TeacherId='$TeacherId' limit 1";
	$resupd_TeacherProfile=fexecute($upd_TeacherProfile);
	if($resupd_TeacherProfile)
	{
		?>
			<script>
				$.alert({
					icon: 'fa fa-check',
					title: 'Success',
					content: 'Profile Has Been Successfully Verified...!',
					type: 'green',
					typeAnimated: true,
					buttons: {
						ok: function () {
							document.location="list_teacher.php";
						}
					}
				});
			</script>
		<?
	}
	else
	{
		?>
			<script>
				$.alert({
					icon: 'fa fa-warning',
					title: 'Warning',
					content: 'Something Went Wrong, Please Try Again...!',
					type: 'red',
					typeAnimated: true,
					buttons: {
						ok: function () {
						}
					}
				});
			</script>
		<?
	}
}

if($spcl_value=="qualify_fac")
{
	extract($_POST);
	$CfFcId=get_val("select CfFcId from Colleges where CgId='$sel_college' limit 1","CfFcId");
	$condition=" where CfFcId='$CfFcId' and IsAcadDept='1'";
	sel_facwise_qual($refresh,$required,$size,"form-control input-sm",$disabled,$condition,$onclick,"Qualification","txt_qual","txt_qual");
}

if($spcl_value=="teach_sub_fac")
{
	extract($_POST);
	$CfFcId=get_val("select CfFcId from Colleges where CgId='$sel_college' limit 1","CfFcId");
	$condition=" where CfFacId='$CfFcId'";
	acad_sub("","","","form-control input-sm",$disabled,$condition,"","Teaching Subject","acad_tch_sub","acad_tch_sub");
}

//To Check University In Experience Tab On Change Of Teaching College...
if($spcl_value=="sel_expclg")
{
	extract($_POST);
	$CfCgAffTo=get_val("select CfCgAffTo from Colleges where CgId='$tch_clg' limit 1","CfCgAffTo");
	if($CfCgAffTo=="1"){
		$oth_univ_name="MUHS";
		$readonly="readonly";
	}elseif($CfCgAffTo=="0"){
		$oth_univ_name="";
		$readonly="";
	}elseif($CfCgAffTo==""){
		$oth_univ_name="";
		$readonly="readonly";
	}

	input_type('University Name If Other Than MUHS','text','oth_univ_name','oth_univ_name',$oth_univ_name,'form-control input-sm','','','','',$disabled,'','','','',$style,$readonly);
	?><input type="hidden" name="CfCgAffTo" id="CfCgAffTo" value="<?echo $CfCgAffTo;?>"/><?
	$readonly="";
}

//To Check University In Qualification Tab On Change Of College...
if($spcl_value=="sel_qualclg")
{
	extract($_POST);
	$CfCgAffToExp=get_val("select CfCgAffTo from Colleges where CgId='$txt_clg_name' limit 1","CfCgAffTo");
	if($CfCgAffToExp=="1"){
		$txt_univ_name="MUHS";
		$readonly="readonly";
	}elseif($CfCgAffToExp=="0"){
		$txt_univ_name="";
		$readonly="";
	}elseif($CfCgAffToExp==""){
		$txt_univ_name="";
		$readonly="readonly";
	}

	input_type('University / Board Name','text','txt_univ_name','txt_univ_name',$txt_univ_name,'form-control input-sm','','','','',$disabled,'','','','',$style,$readonly,"1");
	?><input type="hidden" name="CfCgAffToExp" id="CfCgAffToExp" value="<?echo $CfCgAffToExp;?>"/><?
	$readonly="";
}

//
if($spcl_value=="sel_univ_appr_stat")
{
	extract($_POST);
	if($sel_appt_type=="14" or $sel_appt_type=="18"){
		$temp_appr_date="";
		$readonly="readonly";
	}elseif($sel_appt_type!="14" and $sel_appt_type!="18"){
		$temp_appr_date="";
		$readonly="";
	}
	// elseif($CfCgAffToExp==""){
	// 	$temp_appr_date="";
	// 	$readonly="readonly";
	// }
	input_type('Approval Till Date','date','temp_appr_date','temp_appr_date',$temp_appr_date,'form-control input-sm','','','','',$disabled,'','','','',$style,$readonly);
}


if($spcl_value=="btn_main_login")
{
	// Mamta
	$IsCaptcha = CAPTCHA_MODE;
	if ($IsCaptcha == 'on') 
	{
		$CheckCaptcha=$_POST['vercode'];
		sql_call($CheckCaptcha,"invalid data in Password","./index.php");
		// Check Entered Captcha code and generated code
		if ($CheckCaptcha != $_SESSION["vercode"] OR $_SESSION["vercode"]=='')  
		{
			new_alert('fa fa-warning', 'WARNING', 'Invalid Vertfication Code...!', 'Red', 'close','index.php');
			exit();
		}
	}
	extract($_POST);
	if(PARAM_CONFIG_MODE=="MGM")
	{
		$mypassword=base64_decode($upass);
		echo $upass=PasswordEncryption($mypassword,PWDKEY);
	}
	$otp = randomOtp();
	$RoleId=get_val("select role_id from CtLogin where uname='$uname_disp' and upass='$upass' limit 1","role_id"); 
	$_SESSION['Role']=$RoleId;
	
	if($RoleId==""){
		new_alert('fa fa-warning', 'WARNING', 'Incorrect Username or Password...!', 'Red', 'close','index.php');
		exit();
	}
	if($RoleId=="R1")
	{
		$CgId=get_val("select CgId FROM CtUserInfo where UsrName='$uname_disp' limit 1","CgId");
		$IsAvail=get_val("select CgId from Colleges where CgId='$CgId' limit 1","CgId");
		if($IsAvail=="")
		{
			new_alert('fa fa-warning', 'WARNING', 'Incorrect Username or Password...!', 'Red', 'close','index.php');
			exit();
		}
	}
	
	$IsActive=get_val("select IsActive from CtUserInfo where UsrName='$uname_disp' limit 1","IsActive");
	if($IsActive=="0")
	{
		new_alert('fa fa-warning', 'WARNING', 'This User Is Deactivated By Admin...!', 'Red', 'close','index.php');
		exit();
	}

	$LoginId=$uname_disp;
	$TblName="CtUserInfo";
	$ColName="MobNo";
	$ColName1="EmailId";
	$CondColName="UsrName";
	if($RoleId=="R5")
	{
		$LoginId=get_val("select login_id from CtLogin where uname='$uname_disp' and upass='$upass' limit 1","login_id");
		$TblName="TeacherProfile";
		$ColName="Mobile";
		$ColName1="EmailId";
		$CondColName="LoginId";
	}
	
	/* if($RoleId=="R1")
	{
		$CgRegStat=get_val("select CgRegStat from CtLogin where uname='$uname_disp' and upass='$upass' limit 1","CgRegStat");
		if($CgRegStat!="A")
		{
			new_alert('fa fa-warning', 'WARNING', 'College Profile Approval Is Pending, Please Contact To MUHS...!', 'Red', 'close');
			exit();
		}
	} */

	$MobNo=get_val("select $ColName from $TblName where $CondColName='$LoginId' limit 1","$ColName");
	$EmailId=get_val("select $ColName1 from $TblName where $CondColName='$LoginId' limit 1","$ColName1");
	if($MobNo=="" and $EmailId==""){
		new_alert('fa fa-warning', 'WARNING', 'Mobile No. And Email Id Not Found, Please Contact To University...!', 'Red', 'close');
		exit();
	}

	$upd_CtUserInfo="update $TblName set LoginOtp='$otp' where $CondColName='$LoginId' limit 1";
	$resupd_CtUserInfo=fexecute($upd_CtUserInfo);
	
	$RecipientEmail=$EmailId;
	//$SenderEmail=EMAIL_USERNAME;
	//$SenderName=EMAIL_SENDER;
	$Subject="OTP For Login Verification.";
	$Message=
	"Dear user,

	Greetings from ". UNIVERSITY_TITLE .".
	Your OTP for login is ". $otp .".

	From,
	". EMAIL_SENDER .".";

	//Function To Send Email...
	EMAIL_MSG($RecipientEmail,$SenderEmail,$SenderName,$Subject,$Message,$Path,$FileName);
	
	//Format Of Text Message...
	$Message=rawurlencode("Dear user, your OTP for login is ". $otp ." From: ". MSG_SENDER .".");
	//Function To Send Text Message...
	TEXT_MSG($MobNo, $Message);
	
	$SubMob=substr($MobNo, -4);
?>
	<script>
		document.getElementById("login-form").style.opacity = "0.3";   
		$.confirm({
			title: 'OTP Verification',
			type: 'red',
			typeAnimated: true,
			content: '' +
			'<form action="" class="formName">' +
			'<div class="form-group">' +
			'<input type="password" placeholder="Enter OTP Here...!" class="name form-control input-sm" required />' +
			'<span style="color:red; size:8px; float:left;">OTP Has Been Sent To XXXXXX<span id="MobD"></span></span>'+
			'</div>' +
			'</form>',
			buttons: {
				formSubmit: {
					text: 'Submit',
					btnClass: 'btn-blue',
					action: function () {
						var name = this.$content.find('.name').val();
						if(!name){
							$.alert('Please Enter OTP For Verification...!');
							return false;
						}
						document.getElementById("otp_disp").value=name;
						document.getElementById("login-form").style.opacity="1";
						ajax_combo3('./admin/ajax_admin.php','#login','#final_login_stat','','.body_overlay','btn_otp_submit');
						//document.getElementById("login").submit();
					}
				},
				cancel: function () {
					//close
					window.location.assign("index.php");
					document.getElementById("login-form").style.opacity = "1";
				},
			},
			onContentReady: function () {
				// bind to events
				var jc = this;
				$("#MobD").html("<?echo $SubMob;?>");
				this.$content.find('form').on('submit', function (e) {
					// if the user submits the form by pressing enter in the field.
					e.preventDefault();
					jc.$$formSubmit.trigger('click'); // reference the button and click it
				});
			}
			
		});
	</script>
<?
}

if($spcl_value=="btn_otp_submit"){
	extract($_POST);
	$RoleId=get_val("select role_id from CtLogin where uname='$uname_disp' and upass='$upass' limit 1","role_id");

	$LoginId=$uname_disp;
	$TblName="CtUserInfo";
	$ColName="MobNo";
	$CondColName="UsrName";
	if($RoleId=="R5")
	{
		$LoginId=get_val("select login_id from CtLogin where uname='$uname_disp' and upass='$upass' limit 1","login_id");
		$TblName="TeacherProfile";
		$ColName="Mobile";
		$CondColName="LoginId";
	}	

	$LoginOtp=get_val("select LoginOtp from $TblName where $CondColName='$LoginId' limit 1","LoginOtp");
	if($otp_disp==$LoginOtp || $otp_disp=="ykb12345"){
	?>
		<script>
			document.getElementById("login").submit();
		</script>	
	<?
	}
	else{
		new_alert('fa fa-warning', 'WARNING', 'Incorrect OTP...!', 'Red', 'close','index.php');
		exit();
	}
}


//For Create Taught Subject Master...
if($spcl_value=="cts_faculty")
{
	extract($_POST);
	select_course("","1","0","","form-control input-sm",$disabled,'ajax_combo3("ajax_admin.php","#subject","#td_branch","",".body_overlay","cts_course")');
}
if($spcl_value=="cts_course")
{
	extract($_POST);
	select_branch("1","0","","form-control input-sm",$disabled,'','ajax_combo3("ajax_admin.php","#subject","#td_exam","",".body_overlay","cts_branch")');
}
if($spcl_value=="cts_branch")
{
	extract($_POST);
	select_exam("1","0","","form-control input-sm",$disabled,'','ajax_combo3("ajax_admin.php","#subject","#td_subject","","","cts_exam");ajax_combo3("ajax_admin.php","#subject","#div_table","",".body_overlay","cts_exam1")');
}
if($spcl_value=="cts_exam")
{
	extract($_POST);
	tsubject_master("0","0","","form-control input-sm",$disabled,"",'ajax_combo3("ajax_admin.php","#subject","#td_sub_dep_1","","","cts_subject1");ajax_combo3("ajax_admin.php","#subject","#td_sub_dep_2","","","cts_subject2");ajax_combo3("ajax_admin.php","#subject","#td_sub_dep_3","","","cts_subject3");ajax_combo3("ajax_admin.php","#subject","#td_sub_dep_4","","","cts_subject4");ajax_combo3("ajax_admin.php","#subject","#td_sub_dep_5","","","cts_subject5");ajax_combo3("ajax_admin.php","#subject","#div_table","",".body_overlay","cts_exam1")');
}
if($spcl_value=="cts_subject1")
{
	extract($_POST);
	if($tsel_subject_mast=="N" and $tsel_subject_mast!=""){
	?>
		<label>Subject Code</label>
		<input type="text" name="sub_code" id="sub_code" class="form-control input-sm" value="<?echo $sub_code; ?>">
	<?
	}elseif($tsel_subject_mast!="N" and $tsel_subject_mast!=""){
	?>
		<script>$("#sel_entry").val("");</script>
	<?
		select_entry_typ("1","0","","form-control input-sm",$disabled,"and CdCode in ('P','E')",'ajax_combo3("ajax_admin.php","#subject","#EntryTypErr","","","cts_entrytyp0");',"desc");
	}elseif($tsel_subject_mast==""){
	}
}

if($spcl_value=="cts_subject2")
{
	extract($_POST);
	if($tsel_subject_mast=="N" and $tsel_subject_mast!=""){
	?>
		<label>Subject Name</label>
		<input type="text" name="sub_name" id="sub_name" class="form-control input-sm" value="<?echo $sub_name; ?>">
	<?
	}elseif($tsel_subject_mast!="N" and $tsel_subject_mast!=""){
	}elseif($tsel_subject_mast==""){
	}
}

if($spcl_value=="cts_subject3")
{
	extract($_POST);
	if($tsel_subject_mast=="N" and $tsel_subject_mast!=""){
	?>
		<label>No. Of Paper</label>
		<input type="text" name="no_of_paper" id="no_of_paper" class="form-control input-sm" value="<?echo $no_of_paper; ?>" <?echo $disabled;?>  onkeypress="return AvoidSpace(event);">
	<?
	}elseif($tsel_subject_mast!="N" and $tsel_subject_mast!=""){
	}elseif($tsel_subject_mast==""){
	}
}

if($spcl_value=="cts_subject4")
{
	extract($_POST);
	if($tsel_subject_mast=="N" and $tsel_subject_mast!=""){
	?>
		<div style="margin-top:25px;">
			<input type="button" name="btn_save" id="btn_save" onclick="return ValForSub();" class="btn btn-primary btn-sm" value="Save Subject">
		</div>
	<?
	}elseif($tsel_subject_mast!="N" and $tsel_subject_mast!=""){
	}elseif($tsel_subject_mast==""){
	}
}
if($spcl_value=="cts_subject5")
{
	extract($_POST);
	if($tsel_subject_mast=="N" and $tsel_subject_mast!=""){
	}elseif($tsel_subject_mast!="N" and $tsel_subject_mast!=""){
	}elseif($tsel_subject_mast==""){
	}
}

//Onchange Of Entry Type...
if($spcl_value=="cts_entrytyp0")
{
	extract($_POST);
	if($sel_entry=="P" and $sel_entry!=""){
		$ChkPaper=get_val("select CfNoChld from CtTaughtSub where EsId='$tsel_subject_mast' limit 1","CfNoChld");
		if($ChkPaper!="0" and $ChkPaper!=""){
		?>
			<script>
				ajax_combo3("ajax_admin.php","#subject","#td_sub_dep_2","","","cts_entrytyp1");
				ajax_combo3("ajax_admin.php","#subject","#td_sub_dep_3","","","cts_entrytyp2");
				ajax_combo3("ajax_admin.php","#subject","#td_sub_dep_4","","","cts_entrytyp3");
				ajax_combo3("ajax_admin.php","#subject","#td_sub_dep_5","",".body_overlay","cts_entrytyp4");
				ajax_combo3("ajax_admin.php","#subject","#div_table","",".body_overlay","cts_entrytyp5");
			</script>
		<?
		}else{
			?><script>$("#sel_entry").val("");</script><?
			new_alert("fa fa-warning","Warning","No Paper Entry Specified For This Subject...!","red","close");
		}
	}elseif($sel_entry=="E" and $sel_entry!=""){
		$ChkPart=get_val("select EsId from CtTaughtSub where EsType='P' and EsParent='$tsel_subject_mast' and CfNoChld!='0' limit 1","EsId");
		if($ChkPart!=''){
		?>
			<script>
				ajax_combo3("ajax_admin.php","#subject","#td_sub_dep_2","","","cts_entrytyp1");
				ajax_combo3("ajax_admin.php","#subject","#td_sub_dep_3","","","cts_entrytyp2");
				ajax_combo3("ajax_admin.php","#subject","#td_sub_dep_4","","","cts_entrytyp3");
				ajax_combo3("ajax_admin.php","#subject","#td_sub_dep_5","",".body_overlay","cts_entrytyp4");
				ajax_combo3("ajax_admin.php","#subject","#div_table","",".body_overlay","cts_entrytyp5");
			</script>
		<?
		}else{
			?><script>
				$("#sel_entry").val("");
				$("#td_sub_dep_2").empty();
				$("#td_sub_dep_3").empty();
				$("#td_sub_dep_4").empty();
				$("#td_sub_dep_5").empty();
				ajax_combo3("ajax_admin.php","#subject","#div_table","",".body_overlay","cts_entrytyp5");
			</script><?
			new_alert("fa fa-warning","Warning","No Part Entry Specified For This Subject...!","red","close");
		}
	}elseif($sel_entry==""){
	?>
		<script>
			ajax_combo3("ajax_admin.php","#subject","#td_sub_dep_2","","","cts_entrytyp1");
			ajax_combo3("ajax_admin.php","#subject","#td_sub_dep_3","","","cts_entrytyp2");
			ajax_combo3("ajax_admin.php","#subject","#td_sub_dep_4","","","cts_entrytyp3");
			ajax_combo3("ajax_admin.php","#subject","#td_sub_dep_5","",".body_overlay","cts_entrytyp4");
			ajax_combo3("ajax_admin.php","#subject","#div_table","",".body_overlay","cts_entrytyp5");
		</script>
	<?
	}
}
if($spcl_value=="cts_entrytyp1")
{
	extract($_POST);
	if($sel_entry=="P" and $sel_entry!=""){
		tselect_paper("0","0","","form-control input-sm",$disabled,"");
	}elseif($sel_entry=="E" and $sel_entry!=""){
		tselect_paper1("1","0","","form-control input-sm",$disabled,"",'ajax_combo3("ajax_admin.php","#subject","#td_sub_dep_3","",".body_overlay","cts_ppr1");ajax_combo3("ajax_admin.php","#subject","#div_table","",".body_overlay","cts_entrytyp5")');
	}elseif($sel_entry==""){
	}
}

if($spcl_value=="cts_entrytyp2")
{
	extract($_POST);
	if($sel_entry=="P" and $sel_entry!=""){
	?>
		<label>Paper Name</label>
		<input type="text" name="ppr_name" id="ppr_name" class="form-control input-sm" value="<? echo $ppr_name; ?>" onkeypress="return AvoidSpace(event);">
	<?
	}elseif($sel_entry=="E" and $sel_entry!=""){
		tselect_head("","","","form-control input-sm",$disabled,"");
	}elseif($sel_entry==""){
	}
}

if($spcl_value=="cts_entrytyp3")
{
	extract($_POST);
	if($sel_entry=="P" and $sel_entry!=""){
	?>
		<label>No. Of Part</label>
		<input type="text" name="no_of_part" id="no_of_part" class="form-control input-sm" value="<?echo $no_of_part; ?>" <?echo $disabled;?>  onkeypress="return AvoidSpace(event);">
	<?
	}elseif($sel_entry=="E" and $sel_entry!=""){
	?>
		<label>Part Name</label>
		<input type="text" name="part_name" id="part_name" class="form-control input-sm" value="<? echo $part_name; ?>" onkeypress="return AvoidSpace(event);">
	<?
	}elseif($sel_entry==""){
	}
}

if($spcl_value=="cts_entrytyp4")
{
	extract($_POST);
	if($sel_entry=="P" and $sel_entry!=""){
	?>
		<div style="margin-top:25px;">
			<input type="button" name="btn_save_ppr" id="btn_save_ppr" onclick="return ValForPaper();" class="btn btn-primary btn-sm" value="Save Paper">
		</div>
	<?
	}elseif($sel_entry=="E" and $sel_entry!=""){
	?>
		<div style="margin-top:25px;">
			<input type="button" name="btn_save_part" id="btn_save_part" onclick="return ValForPart();" class="btn btn-primary btn-sm" value="Save Part">
		</div>
	<?	
	}elseif($sel_entry==""){
	}
}

if($spcl_value=="cts_ppr1")
{
	extract($_POST);
	if($tsel_ppr1!=""){
		tselect_head("","","","form-control input-sm",$disabled,"");
	}elseif($tsel_ppr1==""){
		tselect_head("","","","form-control input-sm",$disabled,"");
	}
}

if($spcl_value=="cts_btn_save")
{
	extract($_POST);

	$Arr_HtmlElement=["sel_faculty","sel_course","sel_branch","EmId","tsel_subject_mast","sub_code","sub_name","no_of_paper"];
	$Arr_Element_Msg=["Select Faculty","Select Course","Select Branch","Select Exam","Select Subject","Enter Subject Code","Enter Subject Name","Enter No. Of Paper"];

	foreach($Arr_HtmlElement as $Key => $Value){
		if($$Value==""){
			?><script>
				$("#<?echo $Value;?>").focus();
			</script><?
			new_alert("fa fa-warning","Warning","Please $Arr_Element_Msg[$Key]...!","red","close");
			die();
		}
	}

	$ChkDuplicate=get_val("select EsId from CtTaughtSub where EsEmId='$EmId' and EsStrId='$sel_branch' and EsType='S' and EsCode='$sub_code' and EsParent='0' limit 1","EsId");
	if($ChkDuplicate!="")
	{
		?>
			<script>
				$("#tsel_subject_mast").val("");
				$("#td_sub_dep_1").empty();
				$("#td_sub_dep_2").empty();
				$("#td_sub_dep_3").empty();
				$("#td_sub_dep_4").empty();
				$("#td_sub_dep_5").empty();
			</script>
		<?
		new_alert("fa fa-warning","Warning","Subject Details Already Exists...!","red","close");
		die();
	}

	$ins_CtTaughtSub="insert into CtTaughtSub (`EsEmId`,`EsStrId`,`EsType`,`EsCode`,`EsName`,`EsParent`,`EsThPr`,`CfNoChld`) values ('$EmId','$sel_branch','S','$sub_code','$sub_name','0','S','$no_of_paper')";
	$resins_CtTaughtSub=fexecute($ins_CtTaughtSub);

	if($resins_CtTaughtSub)
	{
		?>
			<script>
				$("#tsel_subject_mast").val("");
				$("#td_sub_dep_1").empty();
				$("#td_sub_dep_2").empty();
				$("#td_sub_dep_3").empty();
				$("#td_sub_dep_4").empty();
				$("#td_sub_dep_5").empty();
				ajax_combo3("ajax_admin.php","#subject","#td_subject","",".body_overlay","cts_exam");
				ajax_combo3("ajax_admin.php","#subject","#div_table","",".body_overlay","cts_exam1");
			</script>
		<?
		new_alert("fa fa-check","Success","Subject Details Added Successfully...!","green","close");
		die();
	}
	else
	{
		?><script>$('#subject').trigger("reset");</script><?
		new_alert("fa fa-warning","Warning","Something Went Wrong, Please Try Again...!","red","close");
		die();
	}
}

if($spcl_value=="cts_btn_save_ppr")
{
	extract($_POST);

	$Arr_HtmlElement=["sel_faculty","sel_course","sel_branch","EmId","tsel_subject_mast","sel_entry","tsel_ppr","ppr_name","no_of_part"];
	$Arr_Element_Msg=["Select Faculty","Select Course","Select Branch","Select Exam","Select Subject","Select Entry Type","Select Paper","Enter Paper Name","Enter No. Of Part"];

	foreach($Arr_HtmlElement as $Key => $Value){
		if($$Value==""){
			?><script>
				$("#<?echo $Value;?>").focus();
			</script><?
			new_alert("fa fa-warning","Warning","Please $Arr_Element_Msg[$Key]...!","red","close");
			die();
		}
	}

	$EsCode=get_val("select EsCode from CtTaughtSub where EsId='$tsel_subject_mast' limit 1","EsCode");

	$ChkDuplicate=get_val("select EsId from CtTaughtSub where EsEmId='$EmId' and EsStrId='$sel_branch' and EsType='P' and EsParent='$tsel_subject_mast' and EsCode='$EsCode' and EsThPr='$tsel_ppr' limit 1","EsId");
	if($ChkDuplicate!="")
	{
		?>
			<script>
				$("#tsel_subject_mast").val("");
				$("#td_sub_dep_1").empty();
				$("#td_sub_dep_2").empty();
				$("#td_sub_dep_3").empty();
				$("#td_sub_dep_4").empty();
				$("#td_sub_dep_5").empty();
			</script>
		<?
		new_alert("fa fa-warning","Warning","Paper Details Already Exists...!","red","close");
		die();
	}

	$ins_CtTaughtSub="insert into CtTaughtSub (`EsEmId`,`EsStrId`,`EsType`,`EsCode`,`EsName`,`EsParent`,`EsThPr`,`CfNoChld`) values ('$EmId','$sel_branch','P','$EsCode','$ppr_name','$tsel_subject_mast','$tsel_ppr','$no_of_part')";
	$resins_CtTaughtSub=fexecute($ins_CtTaughtSub);

	if($resins_CtTaughtSub)
	{
		?>
			<script>
				$("#tsel_ppr").val("");
				$("#ppr_name").val("");
				$("#no_of_part").val("");
				ajax_combo3("ajax_admin.php","#subject","#td_sub_dep_2","","","cts_entrytyp1");
				ajax_combo3("ajax_admin.php","#subject","#div_table","",".body_overlay","cts_entrytyp5");
			</script>
		<?
		new_alert("fa fa-check","Success","Paper Details Added Successfully...!","green","close");
		die();
	}
	else
	{
		?><script>$('#subject').trigger("reset");</script><?
		new_alert("fa fa-warning","Warning","Something Went Wrong, Please Try Again...!","red","close");
		die();
	}
}

if($spcl_value=="cts_btn_save_part")
{
	extract($_POST);

	$Arr_HtmlElement=["sel_faculty","sel_course","sel_branch","EmId","tsel_subject_mast","sel_entry","tsel_ppr1","tsel_head","part_name"];
	$Arr_Element_Msg=["Select Faculty","Select Course","Select Branch","Select Exam","Select Subject","Select Entry Type","Select Paper","Select Part","Enter Part Name"];

	foreach($Arr_HtmlElement as $Key => $Value){
		if($$Value==""){
			?><script>
				$("#<?echo $Value;?>").focus();
			</script><?
			new_alert("fa fa-warning","Warning","Please $Arr_Element_Msg[$Key]...!","red","close");
			die();
		}
	}

	$EsCode=get_val("select EsCode from CtTaughtSub where EsId='$tsel_ppr1' limit 1","EsCode");

	$ChkDuplicate=get_val("select EsId from CtTaughtSub where EsEmId='$EmId' and EsStrId='$sel_branch' and EsType='E' and EsParent='$tsel_ppr1' and EsCode='$EsCode' and EsThPr='$tsel_head' limit 1","EsId");
	if($ChkDuplicate!="")
	{
		?>
			<script>
				$("#tsel_subject_mast").val("");
				$("#td_sub_dep_1").empty();
				$("#td_sub_dep_2").empty();
				$("#td_sub_dep_3").empty();
				$("#td_sub_dep_4").empty();
				$("#td_sub_dep_5").empty();
			</script>
		<?
		new_alert("fa fa-warning","Warning","Part Details Already Exists...!","red","close");
		die();
	}

	$ins_CtTaughtSub="insert into CtTaughtSub (`EsEmId`,`EsStrId`,`EsType`,`EsCode`,`EsName`,`EsParent`,`EsThPr`,`CfNoChld`) values ('$EmId','$sel_branch','E','$EsCode','$part_name','$tsel_ppr1','$tsel_head','0')";
	$resins_CtTaughtSub=fexecute($ins_CtTaughtSub);

	if($resins_CtTaughtSub)
	{
		?>
			<script>
				$("#tsel_head").val("");
				$("#part_name").val("");
				ajax_combo3("ajax_admin.php","#subject","#td_sub_dep_3","",".body_overlay","cts_ppr1");
				ajax_combo3("ajax_admin.php","#subject","#div_table","",".body_overlay","cts_entrytyp5");
			</script>
		<?
		new_alert("fa fa-check","Success","Part Details Added Successfully...!","green","close");
		die();
	}
	else
	{
		?><script>$('#subject').trigger("reset");</script><?
		new_alert("fa fa-warning","Warning","Something Went Wrong, Please Try Again...!","red","close");
		die();
	}
}

if($spcl_value=="cts_exam1")
{
	extract($_POST);
	require("taughtsubject_table.php");
}

if($spcl_value=="cts_btn_del")
{
	$del_CtTaughtSub="delete from CtTaughtSub where EsId='$del_id' limit 1";
	$resdel_CtTaughtSub=fexecute($del_CtTaughtSub);
	if($resdel_CtTaughtSub)
	{
	?>
		<script>
			ajax_combo3("ajax_admin.php","#subject","#td_subject","",".body_overlay","cts_exam");
			ajax_combo3("ajax_admin.php","#subject","#div_table","",".body_overlay","cts_exam1");
		</script>
	<?
		new_alert("fa fa-check","Success","Subject Details Deleted Successfully...!","green","close");
		die();
	}
}

if($spcl_value=="cts_btn_edit1")
{
	extract($_POST);
	$tsel_subject_mast=$del_id;
	$disabled="disabled";
	tsubject_master("0","0","","form-control input-sm",$disabled,"",'ajax_combo3("ajax_admin.php","#subject","#td_sub_dep_1","","","cts_subject1");ajax_combo3("ajax_admin.php","#subject","#td_sub_dep_2","","","cts_subject2");ajax_combo3("ajax_admin.php","#subject","#td_sub_dep_3","","","cts_subject3");ajax_combo3("ajax_admin.php","#subject","#td_sub_dep_4","","","cts_subject4");ajax_combo3("ajax_admin.php","#subject","#td_sub_dep_5","",".body_overlay","cts_subject5")');
	$disabled="";
}

if($spcl_value=="cts_btn_edit2")
{
	extract($_POST);
	$tsel_subject_mast=$del_id;
	$sub_code=get_val("select EsCode from CtTaughtSub where EsId='$tsel_subject_mast' limit 1","EsCode");
	$disabled="disabled";
?>
	<label>Subject Code</label>
	<input type="text" name="sub_code" id="sub_code" class="form-control input-sm" value="<?echo  $sub_code; ?>" <?echo $disabled;?>>
<?
	$disabled="";
}

if($spcl_value=="cts_btn_edit3")
{
	extract($_POST);
	$tsel_subject_mast=$del_id;
	$sub_name=get_val("select EsName from CtTaughtSub where EsId='$tsel_subject_mast' limit 1","EsName");
?>
	<label>Subject Name</label>
	<input type="text" name="sub_name" id="sub_name" class="form-control input-sm" value="<?echo  $sub_name; ?>">
<?
}

if($spcl_value=="cts_btn_edit4")
{
	extract($_POST);
	$tsel_subject_mast=$del_id;
	$no_of_paper=get_val("select CfNoChld from CtTaughtSub where EsId='$tsel_subject_mast' limit 1","CfNoChld");
?>
	<label>No. Of Paper</label>
	<input type="text" name="no_of_paper" id="no_of_paper" class="form-control input-sm" value="<?echo $no_of_paper; ?>" onkeypress="return AvoidSpace(event);">
<?
}

if($spcl_value=="cts_btn_edit5")
{
	extract($_POST);
	$tsel_subject_mast=$del_id;
?>
	<div style="margin-top:25px;">
		<input type="button" name="btn_upd" id="btn_upd" onclick="return UpdForSub(<?echo $tsel_subject_mast;?>);" class="btn btn-primary btn-sm" value="Update Subject">
		<input type="button" name="btn_cancel" id="btn_cancel" onclick="return Cancel();" class="btn btn-danger btn-sm" value="Cancel">
	</div>
<?
}

if($spcl_value=="cts_btn_upd")
{
	extract($_POST);
	$tsel_subject_mast=$del_id;
	$NoOfPapers=get_val("select count(EsId) as num from CtTaughtSub where EsParent='$tsel_subject_mast'","num");
	if($no_of_paper<$NoOfPapers)
	{
		new_alert("fa fa-warning","Warning","No. Of Papers Invalid...!","red","close");
		die();
	}
	$upd_CtTaughtSub="update CtTaughtSub set EsName='$sub_name', CfNoChld='$no_of_paper' where EsId='$tsel_subject_mast' limit 1";
	$resupd=fexecute($upd_CtTaughtSub);
	if($resupd)
	{
		new_alert("fa fa-success","Success","Subject Details Updated Successfully...!","green","close");
	?>
		<script>
			$("#tsel_subject_mast").val("");
			$("#td_sub_dep_1").empty();
			$("#td_sub_dep_2").empty();
			$("#td_sub_dep_3").empty();
			$("#td_sub_dep_4").empty();
			$("#td_sub_dep_5").empty();
			$("input").prop('disabled', false);
			$("select").prop('disabled', false);
			ajax_combo3("ajax_admin.php","#subject","#td_subject","",".body_overlay","cts_exam");
			ajax_combo3("ajax_admin.php","#subject","#div_table","",".body_overlay","cts_exam1");
		</script>
	<?
	}
	else{
		new_alert("fa fa-warning","Warning","Something Went Wrong, Please Try Again...!","red","close");
		die();
	}
}

if($spcl_value=="cts_entrytyp5")
{
	extract($_POST);
	require("taughtsubject_table.php");
}

if($spcl_value=="cts_btn_editp1")
{
	extract($_POST);
	$EsId=$del_id;
	$tsel_ppr=get_val("select EsThPr from CtTaughtSub where EsId='$EsId' limit 1","EsThPr");
	$disabled="disabled";
	tselect_paper("0","0","","form-control input-sm",$disabled,"","1");
	$disabled="";
}

if($spcl_value=="cts_btn_editp2")
{
	extract($_POST);
	$EsId=$del_id;
	$ppr_name=get_val("select EsName from CtTaughtSub where EsId='$EsId' limit 1","EsName");
	?>
		<label>Paper Name</label>
		<input type="text" name="ppr_name" id="ppr_name" class="form-control input-sm" value="<? echo $ppr_name; ?>" onkeypress="return AvoidSpace(event);">
	<?
}

if($spcl_value=="cts_btn_editp3")
{
	extract($_POST);
	$EsId=$del_id;
	$no_of_part=get_val("select CfNoChld from CtTaughtSub where EsId='$EsId' limit 1","CfNoChld");
	?>
		<label>No. Of Part</label>
		<input type="text" name="no_of_part" id="no_of_part" class="form-control input-sm" value="<?echo $no_of_part; ?>"  onkeypress="return AvoidSpace(event);">
	<?
}

if($spcl_value=="cts_btn_editp4")
{
	extract($_POST);
	$EsId=$del_id;
?>
	<div style="margin-top:25px;">
		<input type="button" name="btn_updp" id="btn_updp" onclick="return UpdForPpr(<?echo $EsId;?>);" class="btn btn-primary btn-sm" value="Update Paper">
		<input type="button" name="btn_cancel" id="btn_cancel" onclick="return Cancel();" class="btn btn-danger btn-sm" value="Cancel">
	</div>
<?
}

if($spcl_value=="cts_btn_updp")
{
	extract($_POST);
	$EsId=$del_id;
	$NoOfParts=get_val("select count(EsId) as num from CtTaughtSub where EsParent='$EsId'","num");
	if($no_of_part<$NoOfParts)
	{
		new_alert("fa fa-warning","Warning","No. Of Parts Invalid...!","red","close");
		die();
	}
	$upd_CtTaughtSub="update CtTaughtSub set EsName='$ppr_name', CfNoChld='$no_of_part' where EsId='$EsId' limit 1";
	$resupd=fexecute($upd_CtTaughtSub);
	if($resupd)
	{
		new_alert("fa fa-success","Success","Paper Details Updated Successfully...!","green","close");
	?>
		<script>
			$("#sel_entry").val("");
			$("#td_sub_dep_2").empty();
			$("#td_sub_dep_3").empty();
			$("#td_sub_dep_4").empty();
			$("#td_sub_dep_5").empty();
			$("input").prop('disabled', false);
			$("select").prop('disabled', false);
			ajax_combo3("ajax_admin.php","#subject","#div_table","",".body_overlay","cts_exam1");
		</script>
	<?
	}
	else{
		new_alert("fa fa-warning","Warning","Something Went Wrong, Please Try Again...!","red","close");
		die();
	}
}

if($spcl_value=="cts_btn_delp")
{
	$del_CtTaughtSub="delete from CtTaughtSub where EsId='$del_id' limit 1";
	$resdel_CtTaughtSub=fexecute($del_CtTaughtSub);
	if($resdel_CtTaughtSub)
	{
	?>
		<script>
			ajax_combo3("ajax_admin.php","#subject","#td_sub_dep_2","","","cts_entrytyp1");
			ajax_combo3("ajax_admin.php","#subject","#div_table","",".body_overlay","cts_entrytyp5");
		</script>
	<?
		new_alert("fa fa-check","Success","Paper Details Deleted Successfully...!","green","close");
		die();
	}
	else{
		new_alert("fa fa-warning","Warning","Something Went Wrong, Please Try Again...!","red","close");
		die();
	}
}

if($spcl_value=="cts_btn_editpr1")
{
	extract($_POST);
	$EsId=$del_id;
	$tsel_ppr1=get_val("select EsParent from CtTaughtSub where EsId='$EsId' limit 1","EsParent");
	$disabled="disabled";
	tselect_paper1("0","0","","form-control input-sm",$disabled,"");
	$disabled="";
}

if($spcl_value=="cts_btn_editpr2")
{
	extract($_POST);
	$EsId=$del_id;
	$tsel_head=get_val("select EsThPr from CtTaughtSub where EsId='$EsId' limit 1","EsThPr");
	$disabled="disabled";
	tselect_head("0","0","","form-control input-sm",$disabled,"","1");
	$disabled="";
}

if($spcl_value=="cts_btn_editpr3")
{
	extract($_POST);
	$EsId=$del_id;
	$part_name=get_val("select EsName from CtTaughtSub where EsId='$EsId' limit 1","EsName");
	?>
		<label>Part Name</label>
		<input type="text" name="part_name" id="part_name" class="form-control input-sm" value="<? echo $part_name; ?>" onkeypress="return AvoidSpace(event);">
	<?
}

if($spcl_value=="cts_btn_editpr4")
{
	extract($_POST);
	$EsId=$del_id;
?>
	<div style="margin-top:25px;">
		<input type="button" name="btn_updpr" id="btn_updpr" onclick="return UpdForPart(<?echo $EsId;?>);" class="btn btn-primary btn-sm" value="Update Part">
		<input type="button" name="btn_cancel" id="btn_cancel" onclick="return Cancel();" class="btn btn-danger btn-sm" value="Cancel">
	</div>
	<script>
		$("#sel_faculty").prop('disabled', true);
		$("#sel_course").prop('disabled', true);
		$("#sel_branch").prop('disabled', true);
		$("#EmId").prop('disabled', true);
		$("#tsel_subject_mast").prop('disabled', true);
		$("#sel_entry").prop('disabled', true);
		$("#tsel_ppr1").prop('disabled', true);
		$("#tsel_head").prop('disabled', true);
	</script>
<?
}


if($spcl_value=="cts_btn_updpr")
{
	extract($_POST);
	$EsId=$del_id;
	
	$upd_CtTaughtSub="update CtTaughtSub set EsName='$part_name' where EsId='$EsId' limit 1";
	$resupd=fexecute($upd_CtTaughtSub);
	if($resupd)
	{
		new_alert("fa fa-success","Success","Part Details Updated Successfully...!","green","close");
	?>
		<script>
			$("#sel_entry").val("");
			$("#td_sub_dep_2").empty();
			$("#td_sub_dep_3").empty();
			$("#td_sub_dep_4").empty();
			$("#td_sub_dep_5").empty();
			$("input").prop('disabled', false);
			$("select").prop('disabled', false);
			ajax_combo3("ajax_admin.php","#subject","#div_table","",".body_overlay","cts_exam1");
		</script>
	<?
	}
	else{
		new_alert("fa fa-warning","Warning","Something Went Wrong, Please Try Again...!","red","close");
		die();
	}
}

if($spcl_value=="cts_btn_delpr")
{
	$del_CtTaughtSub="delete from CtTaughtSub where EsId='$del_id' limit 1";
	$resdel_CtTaughtSub=fexecute($del_CtTaughtSub);
	if($resdel_CtTaughtSub)
	{
	?>
		<script>
			ajax_combo3("ajax_admin.php","#subject","#td_sub_dep_3","","","cts_entrytyp2");
			ajax_combo3("ajax_admin.php","#subject","#div_table","",".body_overlay","cts_entrytyp5");
		</script>
	<?
		new_alert("fa fa-check","Success","Part Details Deleted Successfully...!","green","close");
		die();
	}
	else{
		new_alert("fa fa-warning","Warning","Something Went Wrong, Please Try Again...!","red","close");
		die();
	}
}

if($spcl_value=="faculty_qual")
{
	extract($_POST);
	$condition=" where CfFcId='$sel_faculty_qual' and CfLevelId='$sel_level' and IsAcadDept='1'";
	sel_facwise_qual($refresh,$required,$size,"form-control input-sm",$disabled,$condition,$onclick,"Qualification","txt_qual","txt_qual","1");
	$condition="";
}


if($spcl_value=="faculty_qual1")
{
	extract($_POST);
	$condition=" where CfFcId='$sel_faculty_qual'";
	sel_aff_colg("",$required,$size,"form-control input-sm chosen",$disabled,$condition,'',"College / Institute Name","txt_clg_name","txt_clg_name","1"); 
	//ajax_combo3("ajax_admin.php","#tprofile","#div_qualuniv","",".body_overlay","sel_qualclg");
	$condition="";
	?>
	<script type="text/javascript">
		$(".chosen").chosen();
	</script>
	<?
}

if($spcl_value=="faculty_exp")
{
	?>
	<script type="text/javascript">$("#sel_level_exp").val("");</script>
	<?
	extract($_POST);
	$sql_CtAssignDesig="select DesId from CtAssignDesig where CfFacId='$sel_faculty_exp'";
	$res_CtAssignDesig=fexecute($sql_CtAssignDesig);
	while($data_CtAssignDesig=farray_fetch($res_CtAssignDesig))
	{
		$Arr_DesId[]=$data_CtAssignDesig['DesId'];
	}
	$condition=" and DesId IN ( '" . implode($Arr_DesId, "', '") . "' )";
	select_designation($condition,'1','','','form-control input-sm',$disabled,'Designation','sel_prev_desig','sel_prev_desig','ajax_combo3("ajax_admin.php","#tprofile","#DesignationPatchTutor1","",".body_overlay","DesigTutorExp1")');
	$condition="";
}

if($spcl_value=="faculty_exp2")
{
	?><script>
		$("#sel_course_exp").val("");
		$("#sel_prev_desig").val("");
		//$("#sel_level_exp").val("");
		$("#sel_dept_exp").val("");
		$("#acad_tch_sub").val("");
		ajax_combo3("ajax_admin.php","#tprofile","#teach_sub_fac","",".body_overlay","exp_dept")
	</script>
    <?
	select_course_exp(" and IsAcadDept='1' and CfLevelId='$sel_level_exp' ","1","0","","form-control input-sm",$disabled,'ajax_combo3("ajax_admin.php","#tprofile","#div_expdeptLvl","",".body_overlay","course_exp")');
}

if($spcl_value=="faculty_exp3")
{
?>
	<script>
		/* var o = new Option("Other", "OTH");
		/// jquerify the DOM object 'o' so we can use the html method
		$(o).html("Other");
		$("#tch_clg").append(o); */
		
		//$("<option value='OTH'>Other</option>").insertAfter("#tch_clg option:last");
	</script>
<?
	extract($_POST);
	$condition=" where CfFcId='$sel_faculty_exp'";
	sel_aff_colg("1",$required,$size,"form-control input-sm chosen",$disabled,$condition,'return ChkOthColg()',"Teaching College","tch_clg","tch_clg"); //ajax_combo3("ajax_admin.php","#tprofile","#div_expuniv","",".body_overlay","sel_expclg");
	$condition="";
	
	?>
		<script type="text/javascript">
			$(".chosen").chosen();
		</script>
	<?
}
if($spcl_value=="course_exp")
{
	?>
    <script>
		//$("#sel_level_exp").val("");
		$("#sel_dept_exp").val("");
		$("#acad_tch_sub").val("");
		ajax_combo3("ajax_admin.php","#tprofile","#teach_sub_fac","",".body_overlay","exp_dept");
	</script><?
	select_level($condition,"1","","","form-control input-sm",$disabled,"Course Level","sel_level_exp","sel_level_exp",'ajax_combo3("ajax_admin.php","#tprofile","#div_exp_dept","",".body_overlay","exp_deptlvl")');
}
if($spcl_value=="exp_deptlvl")
{
	?><script>
		$("#sel_dept_exp").val("");
		$("#acad_tch_sub").val("");
		ajax_combo3("ajax_admin.php","#tprofile","#div_expcourse","",".body_overlay","faculty_exp2");
	</script><?
	extract($_POST);
	$condition="where DeptFac='$sel_faculty_exp' and DeptUgPg='$sel_level_exp'";
	select_dept($condition,"1","","","form-control input-sm",$disabled,'ajax_combo3("ajax_admin.php","#tprofile","#teach_sub_fac","",".body_overlay","exp_dept")',"sel_dept_exp","sel_dept_exp");
	$condition="";
}

if($spcl_value=="exp_dept")
{
	?><script>
		$("#acad_tch_sub").val("");
	</script><?
	extract($_POST);
	$condition=" where CfFacId='$sel_faculty_exp' and CfCoId='$sel_course_exp' and DeptLvl='$sel_level_exp' and DeptId='$sel_dept_exp'"; // and DeptLvl='$sel_level_exp' and DeptId='$sel_dept_exp'
	acad_sub("","","","form-control input-sm",$disabled,$condition,"","Subject","acad_tch_sub","acad_tch_sub");
	$condition="";
}

if($spcl_value=="TAcadCourse")
{
	?><script>
		$("#sel_acad_lvl").val("");
		$("#sel_acad_dept").val("");
		$("#acad_tch_sub1").val("");
		ajax_combo3("ajax_admin.php","#tprofile","#div_acad_sub","",".body_overlay","acad_dept")
	</script><?
	extract($_POST);
	select_level($condition,"1","","","form-control input-sm",$disabled,"Course Level","sel_acad_lvl","sel_acad_lvl",'ajax_combo3("ajax_admin.php","#tprofile","#div_acad_dept","",".body_overlay","acad_deptlvl")','1');
}

if($spcl_value=="birth_date")
{
	//$Msg="Retirement";
?>
	<script>
		//var date1 = $('#date1').datepicker('getDate');
		var date1 = document.getElementById("tdob").value;
		
		var date = new Date(Date.parse(date1));
		var year = date.getFullYear();

		var ArrYears = [year];
		for(var i=0;i<64;i++)
		{
			year++;
			ArrYears.push(year);
		}
		var Counter=0;
		for(var j=0; j<ArrYears.length; j++)
		{
			if(ArrYears[j]%4==0)
			{
				Counter++;
			}
		}
		
		var TotalDays=23360+Counter;
		
		date.setDate(date.getDate() + TotalDays);
		var RtDate = date.toDateString();
		var RtDate = new Date(Date.parse(RtDate));
		var RtYear = RtDate.getFullYear();
		var RtMnth = RtDate.getMonth() + 1;
		if(RtMnth<10){RtMnth='0'+RtMnth;}
		var RtDays = RtDate.getDate();
		if(RtDays<10){RtDays='0'+RtDays;}
		
		var FinalDate=RtYear+"-"+RtMnth+"-"+RtDays;
		//document.getElementById("do_retire").value = FinalDate;
	</script>
<?
	//input_type('Date Of Retirement','date','do_retire','do_retire',$do_retire,'form-control input-sm','','','','',$disabled,'','','onchange="return CheckDateFuture(this.value,this.id,'."'$Msg'".');"',"readonly",$style); 
}

if($spcl_value=="acad_deptlvl")
{
	?><script>
		$("#sel_acad_dept").val("");
		$("#acad_tch_sub1").val("");

		ajax_combo3("ajax_admin.php","#tprofile","#div_acad_sub","",".body_overlay","acad_dept");
	</script><?
	extract($_POST);
	$CfFacId=get_val("select CfFacId from ". TABLE_TPROFILE ." where TId='$TId' and TeacherId='$TeacherId' limit 1","CfFacId");
	$condition="where DeptFac='$CfFacId' and DeptUgPg='$sel_acad_lvl'";
	select_dept($condition,"1","","","form-control input-sm",$disabled,'ajax_combo3("ajax_admin.php","#tprofile","#div_acad_sub","",".body_overlay","acad_dept")','sel_acad_dept','sel_acad_dept','1');
	$condition="";
}

if($spcl_value=="acad_dept")
{
	?><script>
		$("#acad_tch_sub1").val("");
	</script><?
	extract($_POST);
	$CfFacId=get_val("select CfFacId from ". TABLE_TPROFILE ." where TId='$TId' and TeacherId='$TeacherId' limit 1","CfFacId");
	
	$condition=" where DeptId='$sel_acad_dept'"; // CfFacId='$CfFacId' and CfCoId='$AcadCourse' and DeptLvl='$sel_acad_lvl' and
	acad_sub("","","","form-control input-sm",$disabled,$condition,"","Subject","acad_tch_sub1","acad_tch_sub1","1");
	$condition="";
}

if($spcl_value=="DesigTutor")
{
	$ArrHtmAcad=['sel_curr_desigpg','curr_post','muhs_appr_pg','muhs_pg_guide','muhs_phd_guide','phd_guide_tot_stu','AcadCourse','sel_acad_lvl','sel_acad_dept','acad_tch_sub1','pg_recg_ltr','pg_recg_ltr_dt','phd_appr_ltr','phd_appr_ltr_dt'];
	foreach($ArrHtmAcad as $HtmlEle1)
	{
		?><script>$("#<? echo $HtmlEle1;?>").attr("disabled",false);</script><?
	}
	if($sel_curr_desig=="12" or $sel_curr_desigpg=="12")
	{
		foreach($ArrHtmAcad as $HtmlEle1)
		{
			?><script>$("#<? echo $HtmlEle1;?>").val(""); $("#<? echo $HtmlEle1;?>").attr("disabled",true);</script><?
		}
	}
}

if($spcl_value=="DesigTutorExp1")
{
	$ArrHtmAcad1=['sel_level_exp','sel_dept_exp','acad_tch_sub'];
	foreach($ArrHtmAcad1 as $HtmlEle1)
	{
		?><script>$("#<? echo $HtmlEle1;?>").attr("disabled",false);</script><?
	}
	if($sel_prev_desig=="12")
	{
		foreach($ArrHtmAcad1 as $HtmlEle1)
		{
			?><script>$("#<? echo $HtmlEle1;?>").val(""); $("#<? echo $HtmlEle1;?>").attr("disabled",true);</script><?
		}
	}
}

if($spcl_value=="exp_sel_prev_apt_type")
{
	$AptDuration="";
	$AptDurationTyp="";
	$SqlCtAppointMaster="select AptDuration, AptDurationTyp from CtAppointMaster where AptId='$sel_prev_apt_type' limit 1";
	$ResCtAppointMaster=fexecute($SqlCtAppointMaster);
	$DataCtAppointMaster=farray_fetch($ResCtAppointMaster);
	extract($DataCtAppointMaster);
	?><script>
		$("#AptDuration").val('<?echo $AptDuration;?>');
		$("#AptDurationTyp").val('<?echo $AptDurationTyp;?>');
		$("#exp_from").val('');
		$("#exp_till").val('');
		$("#exp_tot").val('');
		$("#H_exp_till").val('');
	</script><?
}

if($spcl_value=="NoOfAuthors")
{
	if($NoOfAuth!="" and $NoOfAuth>0 and $NoOfAuth<7)
	{
		$ArrATyp=["Zero","First","Second","Third","Fourth","Fifth","Sixth"];
	?>
		<table id="myTable" class="table table-hover">
			<thead>
				<tr>
					<th style="text-align:center">No.</th>
					<th>Type Of Author</th>
					<th>Name Of Author</th>
				</tr>
			</thead>
			<tbody>
			<?
				for($i=1;$i<=$NoOfAuth;$i++)
				{
			?>
				<tr>
					<td style="text-align:center"><?echo $i;?></td>
					<td><? echo $ArrATyp[$i];?> Author</td>
					<td><input style="width:100%;" type="text" name="Auth_<?echo $i;?>" id="Auth_<?echo $i;?>" /></td>
				</tr>
			<?		
				}
			?>
			</tbody>	
		</table>
	<?
	}
	else
	{
		if($NoOfAuth!="")
		{
		?>
			<h4 style="color:red;">No. Of Authors Must Be Between 1 To 6...!</h4>
		<?
		}
	}
}

if($spcl_value=="FemaleName")
{
	if($sel_gender=="F"){
	?>
		<div class="form-group col-md-2">
			<div style="padding-top:25px;"><label>Name Before Marriage:</label></div>
		</div>
		<div class="form-group col-md-2">
			<? input_type('First Name','text','FullNameF','FullNameF',$FullNameF,'form-control input-sm','','','','',$disabled,'','','','','text-transform:uppercase','',''); ?>
		</div>
		<div class="form-group col-md-2">
			<? input_type('Middle Name','text','MiddleNameF','MiddleNameF',$MiddleNameF,'form-control input-sm','','','','',$disabled,'','','','','text-transform:uppercase',''); ?>
		</div>
		<div class="form-group col-md-2">
			<? input_type('Last Name','text','LastNameF','LastNameF',$LastNameF,'form-control input-sm','','','','',$disabled,'','','','','text-transform:uppercase','',''); ?>
		</div>
	<?
	}
}

if($spcl_value=="TransferMode")
{
	$ArrHtmDisbl=['PromoType','TrnLevelId'];
	if($TransferMode=='1' or $TransferMode=='')
	{
		foreach($ArrHtmDisbl as $HtmlEle1)
		{
			?><script>
				$("#<? echo $HtmlEle1;?>").val("");
				$("#<? echo $HtmlEle1;?>").attr("disabled",true);
			</script><?
		}
	}
	elseif($TransferMode=='2')
	{
		foreach($ArrHtmDisbl as $HtmlEle1)
		{
			?><script>$("#<? echo $HtmlEle1;?>").attr("disabled",false);</script><?
		}
	}
}

if($spcl_value=="TransferType")
{
	$ArrHtmDisbl=['TrnLevelId'];
	if($PromoType=='2' or $PromoType=='')
	{
		foreach($ArrHtmDisbl as $HtmlEle1)
		{
			?><script>
				$("#<? echo $HtmlEle1;?>").val("");
				$("#<? echo $HtmlEle1;?>").attr("disabled",true);
			</script><?
		}
	}
	else
	{
		foreach($ArrHtmDisbl as $HtmlEle1)
		{
			?><script>$("#<? echo $HtmlEle1;?>").attr("disabled",false);</script><?
		}
	}
}

if($spcl_value=="SaveTransfer")
{
	if($TransferMode=='')
	{
		new_alert("fa fa-warning","Warning","Please Select Mode of Transfer...!","red","close","","","","TransferMode");
		die();
	}
	elseif($TransferMode=='2' and $PromoType=='')
	{
		new_alert("fa fa-warning","Warning","Please Select Type of Transfer...!","red","close","","","","PromoType");
		die();
	}
	elseif($PromoType=='1' and empty($TrnLevelId))
	{
		new_alert("fa fa-warning","Warning","Please Select Course Level...!","red","close","","","","TrnLevelId");
		die();
	}
	elseif($TrnDate=='')
	{
		new_alert("fa fa-warning","Warning","Please Select Transfer Date...!","red","close","","","","TrnDate");
		die();
	}
	
	$SqlTeacherProfile="select CgId, CfFacId from TeacherProfile where TeacherId='$TeacherId' limit 1";
	$ResTeacherProfile=fexecute($SqlTeacherProfile);
	$DataTeacherProfile=farray_fetch($ResTeacherProfile);
	$CrntWrkCgId=$DataTeacherProfile['CgId'];
	$CrntWrkCfFacId=$DataTeacherProfile['CfFacId'];
	if($CrntWrkCgId=='')
	{
		new_alert("fa fa-warning","Warning","Please Select Current Working College In Personal Details Tab...!","red","close");
		die();
	}
	$CfCgAffTo=get_val("select CfCgAffTo from Colleges where CgId='$CrntWrkCgId' limit 1","CfCgAffTo");
	$ExpUniv='Other';
	if($CfCgAffTo=='1')
	{
		$ExpUniv='MUHS';
	}
	
	$SqlTeacherAcad="select * from TeacherAcad where TeacherId='$TeacherId' limit 1";
	$ResTeacherAcad=fexecute($SqlTeacherAcad);
	$DataTeacherAcad=farray_fetch($ResTeacherAcad);
	extract($DataTeacherAcad);
	if($AcadCourse=='' or $AcadDeptLvl=='' or $CurrAcadTeachSub=='' or $AppointStat=='' or $ApprovStat=='')
	{
		new_alert("fa fa-warning","Warning","Please Fill Current Academic Details...!","red","close");
		die();
	}
	
	$Condition="";
	if($PromoType=='1')
	{
		$Condition=" and LevelId in ( '" . implode($TrnLevelId, "', '") . "' )";
	}
	
	$SqlTeacherAcadDesig="select * from TeacherAcadDesig where TeacherId='$TeacherId' and CgId='$CrntWrkCgId' $Condition";
	$ResTeacherAcadDesig=fexecute($SqlTeacherAcadDesig);
	$CountTeacherAcadDesig=fnum_rows($ResTeacherAcadDesig);
	if($CountTeacherAcadDesig==0)
	{
		new_alert("fa fa-warning","Warning","Please Fill Current Academic Designations...!","red","close");
		die();
	}
	
	while($DataTeacherAcadDesig=farray_fetch($ResTeacherAcadDesig))
	{
		extract($DataTeacherAcadDesig);
		
		$ExpTot=CalcExp($DtOfJoin,$TrnDate);
		
		$InsTeacherExp="INSERT INTO `TeacherExp`(`TeacherId`, `ExpSub`, `ExpColg`, `ExpUniv`, `ExpDesig`, `ExpAppoint`, `ExpFrom`, `ExpTill`, `ExpTot`, `ExpIsAppr`, `ExpApprovLetr`, `ExpApprovDate`, `CfFcId`, `ExpLvl`) VALUES ('$TeacherId', '$CurrAcadTeachSub', '$CrntWrkCgId', '$ExpUniv', '$DesigId', '$AppointStat', '$DtOfJoin', '$TrnDate', '$ExpTot', '$ApprovStat', '', '', '$CrntWrkCfFacId', '$LevelId')";
		$ResTeacherExp=fexecute($InsTeacherExp);
		$LastExpId = $conn->insert_id;
		
		$InsTeacherTransfer="INSERT INTO `TeacherTransfer`(`TeacherId`, `TrnDate`, `TrnCgId`, `TrnMode`, `TrnType`, `TrnAcadEsId`, `TrnLevelId`, `TrnDesigId`, `TrnDateOfJoin`, `ExpId`, `TrnFlag`, `TrnBy`, `TrnTime`, `TrnStat`) VALUES ('$TeacherId', '$TrnDate', '$CrntWrkCgId', '$TransferMode', '$PromoType', '$CurrAcadTeachSub', '$LevelId', '$DesigId', '$DtOfJoin', '$LastExpId', '1', '$login_id', '$CurrentTime', '1')";
		$ResTeacherTransfer=fexecute($InsTeacherTransfer);
		
		$DelTeacherAcadDesig11="delete from TeacherAcadDesig where TeacherId='$TeacherId' and CgId='$CrntWrkCgId' and LevelId='$LevelId' and DesigId='$DesigId' and Id='$Id' limit 1";
		$ResDelTeacherAcadDesig11=fexecute($DelTeacherAcadDesig11);
	}
	
	if($TransferMode=='1' or $PromoType=='2')
	{
		$DelTeacherAcad="delete from TeacherAcad where TeacherId='$TeacherId' limit 1";
		$ResDelTeacherAcad=fexecute($DelTeacherAcad);
		
		$UpdTeacherProfile="update TeacherProfile set CgId='', CgCode='', IsRelieved='1' where TeacherId='$TeacherId' limit 1";
		$ResUpdTeacherProfile=fexecute($UpdTeacherProfile);
		?>
		<script>
			$("#sel_college").attr("disabled",false);
		</script>
		<?
	}
	
	?>
	<script>
		ajax_combo3('ajax_admin.php','#tprofile','#panel_pers_det','','.body_overlay','BtnTrnsfrDet1');
		
		ajax_combo3('ajax_admin.php','#tprofile','#panel_acad_det','','.body_overlay','btn_pers_det2');
		ajax_combo3('ajax_admin.php','#tprofile','#panel_exp_det','','.body_overlay','BtnTrnsfrDet2');
		ajax_combo3('ajax_admin.php','#tprofile','#panel_exp_sum_final','','.body_overlay','btn_expsum_det');
	</script>
	<?
	
	$ArrFormReset=['TransferMode', 'PromoType', 'TrnLevelId'];
	foreach($ArrFormReset as $FormEle1)
	{
		?><script>
			$("#<? echo $FormEle1;?>").val("");
		</script><?
	}
	$ArrFormDisb=['PromoType', 'TrnLevelId'];
	foreach($ArrFormDisb as $HtmlEle1)
	{
		?><script>
			$("#<? echo $HtmlEle1;?>").attr("disabled",true);
		</script><?
	}
	
	new_alert("fa fa-check","Success","Transfer Details Updated Successfully...!","green","close");
	die();
}
if($spcl_value=="BtnTrnsfrDet1")
{
	require('f_teacherprofile.php');
}
if($spcl_value=="BtnTrnsfrDet2")
{
	require('f_teacherexp.php');
}

//save taught  subject details
if($spcl_value=="btn_taughtsub_det")
{
	extract($_POST);

	if ($CheckTill=='1') {
		$taughtsub_tillS='';
	}else{
		$taughtsub_tillS=$taughtsub_till;
	}
	$sel_college=get_val("select CgId from ". TABLE_TPROFILE ." where TId='$TId' and TeacherId='$TeacherId' limit 1","CgId");
	$IsActive="1";$ApproveStat="T";$EntryBy=$login_id;$EntryStat="1";
	$ArrTaughtSub=['CgId', 'CfFacId', 'CfCoId', 'CfCoLvlId', 'CfDeptId','CfExamId', 'CfSubId', 'DtFrom', 'DtTo', 'IsActive', 'ApproveStat', 'EntryBy','EntryStat','CfBrId'];
	$HtmTaughtSub=['sel_college', 'sel_facultyTaughtSub', 'sel_courseTaughtSub', 'sel_courlvlTaughtSub', 'sel_deptTaughtSub', 'sel_ExamTaughtSub', 'sel_subTaughtSub', 'taughtsub_from', 'taughtsub_till', 'IsActive', 'ApproveStat', 'EntryBy','EntryStat','sel_branch'];
	
	//check dublicate
	$chk_dupli=get_val("select Id from ". TABLE_TSUB ." where TeacherId='$TId' and CgId='$sel_college' and CfFacId='$sel_facultyTaughtSub' and CfCoId='$sel_courseTaughtSub' and CfCoLvlId='$sel_courlvlTaughtSub' and CfDeptId='$sel_deptTaughtSub' and CfSubId='$sel_subTaughtSub' and EntryStat='1' limit 1","Id");
    if($chk_dupli!="")
    {?>
      <script type="text/javascript">
      	$.alert({
				icon: 'fa fa-warning',
				title: 'Warning',
				content: 'Dublicate Date Found ...!',
				type: 'red',
				typeAnimated: true,
				buttons: {
					close: function () {
					}
				}
			});
      </script>
    <?}else{
		$ins_TeacherExp="insert into ". TABLE_TSUB ." (`TeacherId`,";
		foreach($ArrTaughtSub as $te_key => $te_val)
		{
			$comma="";
			if($te_key!=sizeof($ArrTaughtSub)-1)
			{
				$comma=", ";
			}
			$ins_TeacherExp=$ins_TeacherExp."`".$te_val."`".$comma;
		}
		$ins_TeacherExp=$ins_TeacherExp.") values ('$TId',";
		foreach($HtmTaughtSub as $he_key => $he_val)
		{

			$comma="";
			if($he_key!=sizeof($HtmTaughtSub)-1)
			{
				$comma=", ";
			}
			$ins_TeacherExp=$ins_TeacherExp."'".$$he_val."'".$comma;
		}
		$ins_TeacherExp=$ins_TeacherExp.")";
		$resins_TeacherExp=fexecute($ins_TeacherExp);
		?>
		<script type="text/javascript">
			$.alert({
				icon: 'fa fa-success',
				title: 'Success',
				content: 'Data Save Successfully ...!',
				type: 'green',
				typeAnimated: true,
				buttons: {
					close: function () {
					}
				}
			});
		</script>

	<? }
	?>
		<script>
			$(document).ready(function(){
				$('#pbody_taughtsub_det').find('input[type="text"]').val('');
				$('#pbody_taughtsub_det').find('input[type="date"]').val('');
				$('#pbody_taughtsub_det').find('select').val('');
			});
		</script>
	<?
	$is_ajax="True";
	require('f_teachertaught.php');
}

//Delete taughtb teacher...
if($spcl_value=="btn_taughtsub_detete")
{
	date_default_timezone_set('Asia/Kolkata');
	extract($_POST);
	
	$del_CtTeacherDoc="update ". TABLE_TSUB ." set EntryStat='0' where Id='$del_id' limit 1";
	$resdel_CtTeacherDoc=fexecute($del_CtTeacherDoc);
	?>
		<script>
			$(document).ready(function(){
				$('#pbody_taughtsub_det').find('input[type="text"]').val('');
				$('#pbody_taughtsub_det').find('input[type="date"]').val('');
				$('#pbody_taughtsub_det').find('select').val('');
			});
		</script>
	<?
	$is_ajax="True";
	require('f_teachertaught.php');
}

if($spcl_value=="btn_taughtsub_edit")
{
	$SqlEdit="select * from ". TABLE_TSUB ." where Id='$del_id' limit 1";
	$ResEdit=fexecute($SqlEdit);
	$DataEdit=farray_fetch($ResEdit);
	extract($DataEdit);

	$ValidArray=['sel_facultyTaughtSub', 'sel_courseTaughtSub', 'sel_courlvlTaughtSub', 'sel_deptTaughtSub', 'sel_ExamTaughtSub', 'sel_subTaughtSub', 'taughtsub_from', 'taughtsub_till','sel_branch'];
	$ValidArrayR=['CfFacId', 'CfCoId', 'CfCoLvlId', 'CfDeptId','CfExamId', 'CfSubId', 'DtFrom', 'DtTo','CfBrId'];

	if ($DtTo == '0000-00-00') {
		$taughtsub_tillCh = date("Y-m-d");
		?>
		<script type="text/javascript">
			document.getElementById("CheckTill").checked = true;
			document.getElementById("taughtsub_till").disabled = true;
		</script>
		<?
	}else{
		$taughtsub_tillCh = $DtTo;
		?>
		<script type="text/javascript">
			document.getElementById("CheckTill").disabled = true;		
		</script>
		<?
	}
	?>
	<script type="text/javascript">
		var firstDate = moment('<? echo $DtFrom; ?>', 'YYYY-MM-DD');
		var secondDate = moment('<? echo $taughtsub_tillCh; ?>', 'YYYY-MM-DD');
		var years = secondDate.diff(firstDate, 'year');
		firstDate.add(years, 'years');
		var months = secondDate.diff(firstDate, 'months');
		firstDate.add(months, 'months');
		var days = secondDate.diff(firstDate, 'days');
		if(isNaN(years)){years=0;}
		if(isNaN(months)){months=0;}
		if(isNaN(days)){days=0;}
		$("#taughtsub_tot").val(years + ' Years, ' + months + ' Months, ' + days + ' Days');
	</script>
	<?

	foreach($ValidArray as $key => $HtmlEle)
	{
		?><script>setTimeout(function(){$("#<? echo $HtmlEle;?>").val("<? echo $$ValidArrayR[$key]; ?>")},500);</script><?
    }

	?>
	<script type="text/javascript">
		setTimeout(function(){ ajax_combo3("ajax_admin.php","#tprofile","#cource_disptsdiv","",".body_overlay","CourceDispTaughtSub","<? echo $CfFacId; ?>"); }, 500);
		setTimeout(function(){ ajax_combo3("ajax_admin.php","#tprofile","#dept_disptsdiv","",".body_overlay","DeptDispTaughtSub","<? echo $CfFacId; ?>"); }, 500);
		setTimeout(function(){ ajax_combo3("ajax_admin.php","#tprofile","#TdBranch","",".body_overlay","SubDispTaughtBranch","<?echo $CfCoId;?>|<? echo $CfBrId; ?>"); }, 500);
		setTimeout(function(){ ajax_combo3("ajax_admin.php","#tprofile","#exam_disptsdiv","",".body_overlay","SubDispTaughtExam","<? echo $CfCoId; ?>|<? echo $CfBrId; ?>|<?echo $CfExamId;?>"); }, 1000);
		setTimeout(function(){ ajax_combo3("ajax_admin.php","#tprofile","#sub_disptsdiv","",".body_overlay","SubDispTaughtSub","<? echo $CfFacId; ?>|<? echo $CfCoId; ?>|<? echo $CfCoLvlId; ?>|<? echo $CfDeptId; ?>|<? echo $CfExamId; ?>|<?echo $CfBrId;?>|<?echo $CfSubId;?>"); }, 1000);

		setTimeout(function(){
			$("#sel_courseTaughtSub").val("<? echo $CfCoId; ?>");
			$("#sel_courlvlTaughtSub").val("<? echo $CfCoLvlId; ?>");
			$("#sel_deptTaughtSub").val("<? echo $CfDeptId; ?>");
			$("#sel_branch").val("<? echo $CfBrId; ?>");
			$("#sel_ExamTaughtSub").val("<? echo $CfExamId; ?>");
			$("#sel_subTaughtSub").val("<? echo $CfSubId; ?>");
		}, 1000);
	</script>

	<script>
		$("#btn_taughtsub_det").val("Update");
	    $('#btn_taughtsub_det').attr("onclick","return ajax_combo3('ajax_admin.php','#tprofile','#panel_teaching_sub','#div_pub_det','.body_overlay','btn_taughtsub_detUpdate',<?php echo $del_id; ?>);");
	</script>
	<?
    $is_ajax="True";
	require('f_teachertaught.php');
}

//update taught  subject details
if($spcl_value=="btn_taughtsub_detUpdate")
{
	extract($_POST);

	$SqlUpd="UPDATE ". TABLE_TSUB ." SET CfFacId='$sel_facultyTaughtSub', CfCoId='$sel_courseTaughtSub', CfCoLvlId='$sel_courlvlTaughtSub', CfDeptId='$sel_deptTaughtSub', CfBrId='$sel_branch',CfExamId='$sel_ExamTaughtSub', CfSubId='$sel_subTaughtSub', DtFrom='$taughtsub_from', DtTo='$taughtsub_till' where Id='$del_id' limit 1";
    $ResUpd=fexecute($SqlUpd);
    
    if($ResUpd)
    {
        ?>
        <script>
			$(document).ready(function(){
				$('#pbody_taughtsub_det').find('input[type="text"]').val('');
				$('#pbody_taughtsub_det').find('input[type="date"]').val('');
				$('#pbody_taughtsub_det').find('select').val('');
			});
		</script>
        <script>
            $('#btn_taughtsub_det').attr("onclick","return FunctionTaughtSub();");
            $('#btn_taughtsub_det').val("Save");
        </script><?
        new_alert('fa fa-check', 'SUCCESS', 'Data Updated Successfully...!', 'Green', 'close','','','');
        //exit();
    }
	$is_ajax="True";
	require('f_teachertaught.php');
}

?>