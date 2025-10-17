<?php
session_start();
require_once("table_config.php");
$m_fac=$_SESSION['fac_id'];
$m_course =$_SESSION['pipe_course_id'];
$m_branch=$_SESSION['pipe_branch_id'];
$mco_lvl=$_SESSION['co_lvl'];

$m_fac=array_filter(explode('|',$m_fac));
$co_lvl=array_filter(explode('|',$mco_lvl));
$arr_m_course=array_filter(explode('|',$m_course));
$arr_m_branch=array_filter(explode('|',$m_branch));

$m_sel_session=$_REQUEST['sel_session'];
$ExmId=$_REQUEST['ExmId']; 
$sel_sup_fact=$_REQUEST['sel_sup_fact']; 
$sel_faculty=$_REQUEST['sel_faculty']; 
$sel_faculty_appt=$_REQUEST['sel_faculty_appt'];
$m_sel_course= $_REQUEST['sel_course'];
$sel_course_appt= $_REQUEST['sel_course_appt']; 
$sel_branch=$_REQUEST['sel_branch']; 
$EmId=$_REQUEST['EmId']; 
$sel_college=$_REQUEST['sel_college']; 
$sel_role=$_REQUEST['sel_role'];
$sel_teacher=$_REQUEST['sel_teacher'];
$sel_subject=$_REQUEST['sel_subject'];
$sel_state=$_REQUEST['sel_state'];
$sel_division=$_REQUEST['sel_division'];
$sel_district=$_REQUEST['sel_district'];
$sel_town=$_REQUEST['sel_town'];
$sel_quota=$_REQUEST['sel_quota'];
$sel_cgtype=$_REQUEST['sel_cgtype'];
$sel_crncy=$_REQUEST['sel_crncy'];
$sel_feetype=$_REQUEST['sel_feetype'];
$sel_level=$_REQUEST['sel_level'];
$sel_stutype=$_REQUEST['sel_stutype'];
$sel_center=$_REQUEST['sel_center'];
$sel_initial=$_REQUEST['sel_initial'];
$sel_gender=$_REQUEST['sel_gender'];
$sel_category=$_REQUEST['sel_category'];
$sel_curr_desig=$_REQUEST['sel_curr_desig'];
$curr_post=$_REQUEST['curr_post'];
$muhs_appr_ug=$_REQUEST['muhs_appr_ug'];
$muhs_appr_pg=$_REQUEST['muhs_appr_pg'];
$muhs_pg_guide=$_REQUEST['muhs_pg_guide'];
$sel_appt_type=$_REQUEST['sel_appt_type'];
$sel_dept=$_REQUEST['sel_dept'];
$sel_appr_type=$_REQUEST['sel_appr_type'];
$sel_prev_desig=$_REQUEST['sel_prev_desig'];
$sel_prev_apt_type=$_REQUEST['sel_prev_apt_type'];
$sel_appt_status=$_REQUEST['sel_appt_status'];
$sel_pub_type=$_REQUEST['sel_pub_type'];
$sel_pub_desig=$_REQUEST['sel_pub_desig'];
$sel_pub_auth_type=$_REQUEST['sel_pub_auth_type'];
$sel_pub_art_type=$_REQUEST['sel_pub_art_type'];
$sel_acc_type=$_REQUEST['sel_acc_type'];
$sel_entry=$_REQUEST['sel_entry'];
$sel_head=$_REQUEST['sel_head'];
$sel_ppr=$_REQUEST['sel_ppr'];
$sel_part_type=$_REQUEST['sel_part_type'];
$sel_acadsub=$_REQUEST['sel_acadsub'];
$sel_section=$_REQUEST['sel_section'];
$sel_sub_sect=$_REQUEST['sel_sub_sect'];
$sel_capcenter=$_REQUEST['sel_capcenter'];
$sel_subject_mast=$_REQUEST['sel_subject_mast'];
$sel_doc_type=$_REQUEST['sel_doc_type'];
$ConfRole=$_REQUEST['ConfRole'];
$sel_desig_type=$_REQUEST['sel_desig_type'];
$txt_qual=$_REQUEST['txt_qual'];
$sel_appr_stat=$_REQUEST['sel_appr_stat'];
$sel_appr_lvl=$_REQUEST['sel_appr_lvl'];
$tsel_subject_mast=$_REQUEST['tsel_subject_mast'];
$ExpIsAppr=$_REQUEST['ExpIsAppr'];
$ExpLvl=$_REQUEST['ExpLvl'];
$teaching_subject=$_REQUEST['teaching_subject'];
$WrkFlwId=$_REQUEST['WrkFlwId'];
$SelPart=$_REQUEST['SelPart'];
$fees_type=$_REQUEST['fees_type'];
$stu_type=$_REQUEST['stu_type'];
$session_name=$_REQUEST['session_name'];
$session_status=$_REQUEST['status'];
$sel_teacher_type=$_REQUEST['sel_teacher_type'];
$sel_workflow_type=$_REQUEST['sel_workflow_type'];
$menu_type=$_REQUEST['menu_type'];
$parent_menu=$_REQUEST['parent_menu'];
$sel_pracsubject=$_REQUEST['sel_pracsubject'];
$ClubCenter=$_REQUEST['ClubCenter'];

function AttendCrit($refresh,$required,$size,$m_bootstrap_css,$disabled,$condition,$onclick)
{?>
	<label>Attendance Level</label>
	<? global $AtndLevel;
	$sql="select CdDesc, CdId from ". TABLE_CODES ." where CdType='AtndType' order by CdSeq";
	sel_property("AtndLevel",$sql,"CdId","CdDesc",$AtndLevel,$refresh,$required,$size,$m_bootstrap_css,$disabled,$onclick);
}

function variance_crit($refresh,$required,$size,$m_bootstrap_css,$disabled,$condition,$onclick)
{?>
	<label>Variance ( % )</label>
	<? global $Variance;
	$VarianceArray[]="Not Applicable";
	for($i=10;$i<=30;$i++)
	{
		$VarianceArray[]=$i;
	}
	?>
		<select name="Variance" id="Variance" class="form-control input-sm" onchange='<? echo $onclick;?>'>
			<option value="">Select</option>
			<?
			foreach($VarianceArray as $SingleValue)
			{
			?>
			<option value="<? echo $SingleValue; ?>"><? echo $SingleValue; ?></option>
			<?
			}
			?>
		</select>
	<?
}

function select_session_calendar($refresh,$required,$size,$m_bootstrap_css,$disabled,$condition,$onclick,$compl=0)
{?>
	<label>Session Calendar For <?if($compl=="1"){?><span style="color:red">*</span><?}?></label>
	<? global $SnCalendar;
	$sql="select CdDesc, CdId from ". TABLE_CODES ." where CdType IN ('SNCAL','TcLc') order by CdSeq";
	//$sql="select CdDesc, CdId from ". TABLE_CODES ." where CdType='SNCAL' order by CdSeq";
	sel_property("SnCalendar",$sql,"CdId","CdDesc",$SnCalendar,$refresh,$required,$size,$m_bootstrap_css,$disabled,$onclick);
}

function select_eval_crit($refresh,$required,$size,$m_bootstrap_css,$disabled,$condition,$onclick)
{?>
	<label>Evaluation Count</label>
	<? global $EvalCrit;
	$sql="select CdDesc, CdCode from ". TABLE_CODES ." where CdType='EVALCRIT'";
	sel_property("EvalCrit",$sql,"CdCode","CdDesc",$EvalCrit,$refresh,$required,$size,$m_bootstrap_css,$disabled,$onclick);
}

function select_operator($refresh,$required,$size,$m_bootstrap_css,$disabled,$condition,$onclick,$label){ ?>
	<? if($label!='None'){ ?><label>Condition Operator</label> <? } ?>
	<? global $CondCriteria;
	sel_property("CondCriteria","select CdId, CdDesc from codes where CdType='OPRTR' $condition","CdId","CdDesc",$CondCriteria,$refresh,$required,$size,$m_bootstrap_css,$disabled,$onclick);
}

function select_elgcond($refresh,$required,$size,$m_bootstrap_css,$disabled,$condition,$onclick,$label)
{
	?>
	<label><? echo $label; ?></label>
    <?
    $SqlWrkFlw="select CondId, CondName from CtExmWrkFlwCond where CondStat='1' $condition";
    sel_property("CondId",$SqlWrkFlw,"CondId","CondName",$CondId,$refresh,$required,$size,"form-control input-sm",$disabled,$onclick);
}

function select_wrkflw_stage($refresh,$required,$size,$m_bootstrap_css,$disabled,$condition,$onclick,$label)
{ global $WrkFlwId;
	?>
    <label><? if($label==''){?> Workflow Status <? } else { echo $label; } ?></label>
    <?
    $SqlWrkFlw="select WrkFlwId, WrkFlwName from CtExmWrkFlwMaster where WrkFlwStat='1' $condition order by WrkFlwOrder";
    sel_property("WrkFlwId",$SqlWrkFlw,"WrkFlwId","WrkFlwName",$WrkFlwId,$refresh,$required,$size,"form-control input-sm",$disabled,$onclick);
}

function select_login_type($refresh,$required,$size,$m_bootstrap_css,$disabled,$condition,$onclick,$AllId,$AllLabel,$multicheckbox){ ?>
	<label>User Type</label>
	<?
	if ($required == '1') { ?> <strong style="color:red;">*</strong> <?php }

	global $user_type;
	sel_property("user_type","select role_id, role_description from RoleMaster where role_type='LOGIN' $condition order by role_order","role_id","role_description",$user_type,$refresh,$required,$size,"form-control input-sm",$disabled,$onclick,$AllId,$AllLabel,$multicheckbox);
} 

function select_session($refresh,$required,$size,$m_bootstrap_css,$disabled,$condition,$onclick,$compl){ ?>
<label class="control-label" for="textinput">Academic Year <?if($compl=="1"){?><span style="color:red">*</span><?}?></label>
<? 
	global $m_sel_session;
	$Sql="select SnNo, Concat(SnYear) as SnName from " . TABLE_SESSION . " where SnStatus='O' $condition";
	if(PARAM_CONFIG_MODE=='KKSU-ODL')
	{
		$Sql="select SnNo, Concat(SnYear,' - ',SnName) as SnName from " . TABLE_SESSION . " where SnStatus='O' $condition";
	}

	sel_property("sel_session",$Sql,"SnNo","SnName",$m_sel_session,$refresh,$required,$size,"form-control input-sm",$disabled,$onclick);
} 

function select_session_name($refresh,$required,$size,$m_bootstrap_css,$disabled,$condition,$onclick){ ?>
<label>Session Name</label>
<? 
	global $session_name;
	sel_property("session_name","select code,name from " . TABLE_NAMESPACE . " where type='sess_yr'","code","name",
	$session_name,$refresh,$required,$size,"form-control input-sm",$disabled,$onclick);
} 

function select_session_status($refresh,$required,$size,$m_bootstrap_css,$disabled,$condition,$onclick){ ?>
<label>Session Status</label>
<? global $session_status;
	$sql="select code,name from " . TABLE_NAMESPACE . " $condition";	
	sel_property("status",$sql,"code","name",$session_status,$refresh,$required,$size,"form-control input-sm",$disabled,$onclick);
}

function SelPrevSess($refresh,$required,$size,$m_bootstrap_css,$disabled,$condition,$onclick,$label)
{ global $previous_session;?>
<label><? echo $label; ?></label>
<?
sel_property("previous_session","select SnNo, Concat(SnName,'-',SnYear) as SnName from " . TABLE_SESSION ." $condition","SnNo","SnName",$previous_session,$refresh,$required,$size,"form-control input-sm",$disabled,$onclick);
}
//Code for College Marks Entry (R77) User 30-07-2024 
	$login_id		= $_SESSION['login_id'];
	$UsrRoleId		= $_SESSION['UsrRoleId'];
	$is_checkR77 = ($UsrRoleId == 'R77')? 1:0;
	$pageName = basename($_SERVER['PHP_SELF']);

	$SqlMarksEntryUser="select MeExmId, MeEmId, MeEsId, MeChildEsId from MarksEntryUser where MeLoginId='$login_id' and MeStat = '1' ";
	$ResMarksEntryUser=fexecute($SqlMarksEntryUser);
	while($GetMarksEntryUser=farray_fetch($ResMarksEntryUser))
	{
		$array_MeExmId[]		= $GetMarksEntryUser['MeExmId'];
		$array_MeEmId[]			= $GetMarksEntryUser['MeEmId'];
		$array_MeEsId[]			= $GetMarksEntryUser['MeEsId'];
		$array_MeChildEsId[]	= $GetMarksEntryUser['MeChildEsId'];
	}
	$array_MeExmId = array_unique($array_MeExmId); // Remove duplicate values
//
function select_exm_def($refresh,$required,$size,$m_bootstrap_css,$disabled,$condition,$onclick,$label,$compl){ ?>
<label><? if($label==''){?> Name of Examination <? } else { echo $label; } ?><?if($compl=="1"){?><span style="color:red">*</span><?}?></label>
<? global $ExmId, $sel_session, $array_MeExmId,$pageName,$is_checkR77;
if($condition==''){ $CustomCond=" where SnNo='$sel_session' and ExmStat='1'";}
elseif($condition!=''){ $CustomCond="";}
//Code for College Marks Entry (R77) User 29-07-2024

	if($is_checkR77 == 1 && $pageName == 'ClgStudMarksSave.php'){
		$College_Marks_Entry_condition = "and ExmId IN ( '" . implode($array_MeExmId, "', '") . "' )";
		$sql_sel_property = "select ExmId, ExmFullName from " . TABLE_DEFINE_EXM . " $condition $CustomCond $College_Marks_Entry_condition";
	}else{
		$sql_sel_property = "select ExmId, ExmFullName from " . TABLE_DEFINE_EXM . " $condition $CustomCond";
	}
	// sel_property("ExmId","select ExmId, ExmFullName from " . TABLE_DEFINE_EXM . " $condition $CustomCond","ExmId","ExmFullName",$ExmId,$refresh,$required,$size,"form-control input-sm",$disabled,$onclick); old_condition
//
	sel_property("ExmId",$sql_sel_property,"ExmId","ExmFullName",$ExmId,$refresh,$required,$size,"form-control input-sm",$disabled,$onclick);
} 

function select_season($refresh,$required,$size,$m_bootstrap_css,$disabled,$condition,$onclick,$compl){ ?>
<label>Exam Season <?if($compl=="1"){?><span style="color:red">*</span><?}?></label>
<? global $ExmSeason;
sel_property("ExmSeason","select CdCode, CdDesc from codes where CdType='SN' limit 2","CdCode","CdDesc",$ExmSeason,$refresh,$required,$size,"form-control input-sm",$disabled,$onclick);
} 

function select_udept($refresh,$required,$size,$m_bootstrap_css,$disabled,$condition,$onclick){ ?>
	<label>Department</label>
	<? global $UsrDeptId;
	sel_property("UsrDeptId","select UsrDeptId, UsrDeptName from ". TABLE_USR_DEPT ." $condition","UsrDeptId","UsrDeptName",$UsrDeptId,$refresh,$required,$size,"form-control input-sm",$disabled,$onclick);
} 

function select_phase($refresh,$required,$size,$m_bootstrap_css,$disabled,$condition,$onclick,$compl){ ?>
	<label>Exam Phase <?if($compl=="1"){?><span style="color:red">*</span><?}?></label>
	<? global $ExmPhase;
	sel_property("ExmPhase","select CdCode, CdDesc from codes where CdType='Phase'","CdCode","CdDesc",$ExmPhase,$refresh,$required,$size,"form-control input-sm",$disabled,$onclick);
}

function select_Sfaculty($refresh,$required,$size,$m_bootstrap_css,$disabled,$condition,$onclick,$compl){ ?>
<label>Super Faculty <?if($compl=="1"){?><span style="color:red">*</span><?}?></label>
<? global $sel_sup_fact;
$sql_s="select * from " . TABLE_SUP_FACULTY." where EntryStat='1'";
sel_property("sel_sup_fact",$sql_s,"SFacId","SFacName",$sel_sup_fact,$refresh,$required,$size,$m_bootstrap_css,$disabled,$onclick);
}

function select_faculty($condition,$refresh,$required,$size,$m_bootstrap_css,$disabled,$onclick,$label,$name,$value,$compl,$IsLabel,$multicheckbox,$AllFaculty){ 
$_SESSION['CgId'];
if($IsLabel!='1')
{
	if ($label!='') { $facultyTitle = $label; }
	else{ $facultyTitle = "Faculty"; }
	?>
		<label class="control-label"><?echo $facultyTitle." ";?> <?if($compl=="1"){?><span style="color:red">*</span><?}?></label>
	<?php
} 

if($name=="" and $value==""){
	$name="sel_faculty";
	$value="sel_faculty";
}
global $$value; global $m_fac;
if($_SESSION['fac_id']!=''){$cond1=" and CfFacId in ( '" . implode($m_fac, "', '") . "' )";}
if($_SESSION['CgId']!='' and FOOTER_MODE=='CMI')
{
	$CustCgId=$_SESSION['CgId'];
	$CustCfFcId=get_val("select CfFcId from " . TABLE_COLLEGE . " where CgId=$CustCgId limit 1","CfFcId");
	$CgFcIdArr=explode("|",$CustCfFcId); $cond1=" and CfFacId in ( '" . implode($CgFcIdArr, "', '") . "' )";
}

$sql_faculty="select CfFacId, FcDesc from " . TABLE_FACULTY . " where CfFacId!='' and EntryStat='1' $cond1 $condition ORDER BY FcDesc REGEXP '^[A-Za-z]+$' ,CAST(FcDesc as SIGNED INTEGER) ,CAST(REPLACE(FcDesc,'-','')AS SIGNED INTEGER) ,FcDesc";
sel_property($name,$sql_faculty,"CfFacId","FcDesc", $$value,$refresh,$required,$size,$m_bootstrap_css,$disabled,$onclick,$AllFaculty,'','','','',$multicheckbox);
}

function Select_Course_Elg($condition,$refresh,$required,$size,$m_bootstrap_css,$disabled,$onclick,$label,$name,$value,$compl,$ShowComboFormat)
{
	if(empty($label)){?><label> Qualification Course</label><?} else{ ?><label><?echo $label; ?></label><?}
	if($compl=="1"){?><span style="color:red">*</span><?}
	if(!empty($ShowComboFormat))
	{
		$Para=$ShowComboFormat;
	}
	else{
		$Para=" ElgCoId,ElgCoName ";
	}
	
	$SqlCourseElg="SELECT $Para FROM `CoursesElg` where EntryStat='E' and ElgCoStat='1'  $condition";
	sel_property($name,$SqlCourseElg,"ElgCoId","ElgCoName", $$value,$refresh,$required,$size,$m_bootstrap_css,$disabled,$onclick,'','','','','',$multicheckbox);
}
//Code for College Marks Entry (R77) User 30-07-2024 
	$array_MeEmId = array_unique($array_MeEmId);
	$SqlExams	= "select CfCoId,EmId, CfBrId from Exams where EmId  IN ( '" . implode($array_MeEmId, "', '") . "' ) and EntryStat = '1' ";
	$ResExams	= fexecute($SqlExams); 
	while($GetExams = farray_fetch($ResExams))
	{
		$array_CfCoId[]	= $GetExams['CfCoId'];
		$array_CfBrId[] = $GetExams['CfBrId'];
		$array_EmId[] = $GetExams['EmId'];
	}
	$array_CfCoId = array_unique($array_CfCoId); // Remove duplicate values
//
function select_course($condition,$refresh,$required,$size,$m_bootstrap_css,$disabled,$onclick,$label,$name,$value,$compl,$IsAcad,$IsExam,$IsBoth,$IsLevel,$AllId,$AllLabel,$NoDept,$IsLabel,$selectAllActive,$multicheckbox)
{
	global $arr_m_course,$pageName,$is_checkR77,$array_CfCoId,$UsrRoleId;
	$label=COURSE_CAPTION;
	//Code for College Marks Entry (R77) User 30-07-2024 
	if($is_checkR77 == 1 && $pageName == 'ClgStudMarksSave.php'){
		$CourseCondition=" and CfCoId IN ( '" . implode($array_CfCoId, "', '") . "' )";
	}else{
		if(sizeof($arr_m_course)!=0)
			{
				$CourseCondition=" and CfCoId IN ( '" . implode($arr_m_course, "', '") . "' )";
			}
	}
	//if($IsLabel!='1')
	{?>
		<label><?echo $label." ";?><?if($compl=="1"){?><span style="color:red">*</span><?}?></label><?		
	}
	
	if($name=="" and $value==""){
		$name="sel_course";
		$value="m_sel_course";
	}
	global $sel_faculty, $$value, $sel_faculty_appt, $co_lvl, $sel_level;
	$Cond=" where CfCoId!='0'";
	
	if($sel_faculty!="")
	{
		if(COLLEGE_MASTER_MODE=='HELATH_SCIENCE')
		{
			$Cond=" where CfFcId='$sel_faculty' $condition";
		}
		elseif(COLLEGE_MASTER_MODE=='TECHNICAL')
		{
			$FacultyArray=array_filter(explode("|",$sel_faculty));
			$Cond=" where CfFcId IN ( '" . implode($FacultyArray, "', '") . "' ) $condition";
		}
		if($UsrRoleId != 'R77'){ //Code for College Marks Entry (R77) User 30-07-2024 
			if($IsLevel=='1')
			{
				$Cond=$Cond." and CfLevelId='$sel_level'";
			}
			elseif($_SESSION['co_lvl']!='' and  COLLEGE_MASTER_MODE=='HELATH_SCIENCE')
			{
				$Cond=$Cond." and CfLevelId  in ( '" . implode($co_lvl, "', '") . "' )";
			}
		}

		if($IsBoth=="1")
		{
			$Cond=$Cond." and IsExamDept='1' and IsAcadDept='1'";
		}
		else
		{
			if($IsAcad=="1"){
				$Cond=$Cond." and IsAcadDept='1' and CoStat='1'";
			}elseif($NoDept==""){
				$Cond=$Cond." and IsExamDept='1'";
			}
		}
	}
	elseif($condition!='' and $IsLabel=='1')
	{
		//$Cond=$Cond.$condition;
		if($sel_faculty=="")
		{
			$Cond=$Cond;
		}
		$Cond=$condition;
	} 
	else
	{
		 $Cond=$Cond.$condition;
	}
	// print_r(array_unique($array_MeEmId));
   	$sql_course="select CfCoId, CoName from " . TABLE_COURSES . "  $Cond and EntryStat='1' $CourseCondition ORDER BY CoName REGEXP '^[A-Za-z]+$' ,CAST(CoName as SIGNED INTEGER) ,CAST(REPLACE(CoName,'-','')AS SIGNED INTEGER) ,CoName";
	sel_property($name,$sql_course,"CfCoId","CoName",$$value,$refresh,$required,$size,$m_bootstrap_css,$disabled,$onclick,$AllId,$AllLabel,$multicheckbox,$selectAllActive);
}

function select_course_appt($condition,$refresh,$required,$size,$m_bootstrap_css,$disabled,$onclick){ ?>
<label>Course</label>
<? global $sel_course_appt, $sel_faculty_appt;
$sql_course="select CfCoId, CoName from " . TABLE_COURSES . " where CfFcId='$sel_faculty_appt' $condition";
sel_property("sel_course_appt",$sql_course,"CfCoId","CoName",$sel_course_appt,$refresh,$required,$size,$m_bootstrap_css,$disabled,$onclick);
}

function select_op_code($condition,$refresh,$required,$size,$m_bootstrap_css,$disabled,$onclick,$compl){ ?>
<label>Elective Group <?php if($compl==1){ echo "<font color='red'>*</font>"; }?></label>
<? global $EsOpCode, $EmId, $sel_branch;
$SqlOpCode="select OpCode, concat(OpCode ,' - ', OpGrpName) as OpGrpName from EsOptions where OpEmId='$EmId' and OpStrId='$sel_branch'";
sel_property("EsOpCode",$SqlOpCode,"OpCode","OpGrpName",$EsOpCode,$refresh,$required,$size,$m_bootstrap_css,$disabled,$onclick);
}

function select_course_exp($condition,$refresh,$required,$size,$m_bootstrap_css,$disabled,$onclick){ ?>
<label>Course</label>
<? global $sel_course_exp, $sel_faculty_exp;
$sql_course="select CfCoId, CoName from " . TABLE_COURSES . " where CfFcId='$sel_faculty_exp' $condition";
sel_property("sel_course_exp",$sql_course,"CfCoId","CoName",$sel_course_exp,$refresh,$required,$size,$m_bootstrap_css,$disabled,$onclick);
}

function select_branch($refresh,$required,$size,$m_bootstrap_css,$disabled,$condition,$onclick,$label,$compl,$IsLabel,$name)
{
if($label==''){ $label='Branch - Pattern'; }
?><label><? echo $label; if($compl=='1'){?><span style="color:red"> *</span><? } ?></label><?
	if($name=="")
	{
		$name="sel_branch";
	}
	global $$name, $m_sel_course, $arr_m_branch,$array_CfBrId,$UsrRoleId;
	if(!empty($m_sel_course))
	{
		$CouCondi="and CfCoId='$m_sel_course'";
	}
	//Code for College Marks Entry (R77) User 30-07-2024 
	if($UsrRoleId == 'R77'){ 
		$BranchCondition=" and CfBrId IN ( '" . implode($array_CfBrId, "', '") . "' )";
	}elseif($UsrRoleId != 'R77'){
		if(sizeof($arr_m_branch)!=0)
		{
			$BranchCondition=" and CfBrId IN ( '" . implode($arr_m_branch, "', '") . "' )";
		}
	}

	$sql_branch="select CfBrId, concat('Branch : ', branch_name,' - Pattern : ',pattern_name) as branch_name from " . TABLE_BRANCH . " where  CfCoId!='' $CouCondi and EntryStat='1' $condition $BranchCondition";
	sel_property($name,$sql_branch ,"CfBrId","branch_name",$$name,$refresh,$required,$size,$m_bootstrap_css,$disabled,$onclick);
}

function select_specialization($refresh,$m_bootstrap_css,$condition,$onclick,$label,$IsMust,$value){
	if($label!=''){ ?><label><? echo $label; ?><?php if($IsMust=='1'){ ?><span style="color:red">*</span><?php } ?></label><?php }
	$Sql="select SpecId, SpecName from SpecializationMaster where EntryStat='1' $condition"; 
	sel_property($value,$Sql,"SpecId","SpecName",$$value=NULL,$refresh=NULL,$required=NULL,$size=NULL,$m_bootstrap_css=NULL,$onclick=NULL,$AllId=NULL,$AllLabel=NULL,$multicheckbox=NULL,$selectAllActive=NULL);
}

function select_course_year($refresh,$required,$size,$m_bootstrap_css,$disabled,$condition,$onclick,$multicheckbox,$label){?>
<label><?php echo $label; ?><span style="color:red;font-weight:bold;"> *</span></label>
<?
$sql="select CoYearSrNo, CoYearName from CoursesYear where CoYearStat='1' $condition";
sel_property("EmYrSrNo",$sql,"CoYearSrNo","CoYearName",$EmYrSrNo,$refresh,$required,$size,$m_bootstrap_css,$disabled,$onclick,$AllId,$AllLabel,$multicheckbox);
}

function select_exam($refresh,$required,$size,$m_bootstrap_css,$disabled,$condition,$onclick,$label,$value,$IsLabel,$compl,$multicheckbox,$CustomComboVal){?>
<? if($IsLabel!='1'){?><label><? if($label==''){?> Exam <? } else { echo $label; } ?> <?if($compl=="1"){?><span style="color:red"> <b>*</b></span><?}?></label><?}?>
<? 
if($value==""){
	$value="EmId";
}
global $$value,$m_sel_course,$sel_branch,$array_EmId,$UsrRoleId;
if(!empty($m_sel_course))
{
	$CouCondi="and CfCoId='$m_sel_course'";
}
if(!empty($sel_branch))
{
	$BrCondi="and CfBrId='$sel_branch'";
}
if($CustomComboVal=='')
{
	$CustomComboVal='EmId';
}
//Code for College Marks Entry (R77) User 30-07-2024 
if($UsrRoleId == 'R77'){ 
	$R77_condi = "and EmId IN ( '" . implode($array_EmId, "', '") . "' )";
}
$sql_sem="select EmName, $CustomComboVal from " . TABLE_EXAMS . " where  EntryStat='1' $R77_condi $BrCondi $CouCondi  $condition";
sel_property($value,$sql_sem,$CustomComboVal,"EmName",$$value,$refresh,$required,$size,$m_bootstrap_css,$disabled,$onclick,$AllId,$AllLabel,$multicheckbox,$selectAllActive);
}

function select_subject($refresh,$required,$size,$m_bootstrap_css,$disabled,$condition,$onclick,$multicheckbox){?>
<label>Subject<span style="color:red;font-weight:bold;"> *</span></label>
<? global $sel_subject,$EmId, $sel_branch,$array_MeEsId,$UsrRoleId;
if($UsrRoleId == 'R77'){ 
	$R77_condi = "and EsId IN ( '" . implode($array_MeEsId, "', '") . "' )";
}
$sql="select EsId, EsName from ". TABLE_EXAMSUB . " where EsEmId='$EmId' and EsStrId='$sel_branch' and EsParent='0' and EsThPr='S' and EntryStat='1' $R77_condi $condition";
sel_property("sel_subject",$sql,"EsId","EsName",$sel_subject,$refresh,$required,$size,$m_bootstrap_css,$disabled,$onclick,$AllId,$AllLabel,$multicheckbox);
}

function select_practicalsubject($refresh,$required,$size,$m_bootstrap_css,$disabled,$condition,$onclick,$multicheckbox){?>
<label>Subject<span style="color:red;font-weight:bold;"> *</span></label>
<? global $sel_pracsubject,$EmId, $sel_branch;
$sqlP="select distinct(EsPSubId) from ExamSub where EsType='H' and EsThPr='PR' and EsEmId='$EmId' and EntryStat='1' ";
$ResP=fexecute($sqlP);//unset($ArrEsPSubId);
while ($DataP=farray_fetch($ResP)) 
{
	$ArrEsPSubId[]=$DataP['EsPSubId'];
}
$sql="select EsId, EsName from ". TABLE_EXAMSUB . " where EsId in ( '" . implode($ArrEsPSubId, "', '") . "' ) $condition";
sel_property("sel_pracsubject",$sql,"EsId","EsName",$sel_pracsubject,$refresh,$required,$size,$m_bootstrap_css,$disabled,$onclick,$AllId,$AllLabel,$multicheckbox);
}

function select_clubcenter($selectedval,$refresh,$required,$size,$m_bootstrap_css,$disabled,$condition,$onclick,$multicheckbox){?>
<label>Club Center<span style="color:red;font-weight:bold;"> *</span></label>
<? global $ClubCenter,$m_sel_session, $m_sel_course;
$queryClub = "select `CfCgId` from " . TABLE_COCOLLEGES ." where `CfCoId`='$m_sel_course' and SnNo='$m_sel_session'"; 
$resultClub = fexecute($queryClub);
while ($DataC=farray_fetch($resultClub)) 
{
	$ArrCfCgId[]=$DataC['CfCgId'];
}
 $sql="select CgId,CgName from " . TABLE_COLLEGE . " where CgId in ( '" . implode($ArrCfCgId, "', '") . "' ) $condition ";
sel_property("ClubCenter",$sql,"CgId","CgName",$ClubCenter,$refresh,$required,$size,$m_bootstrap_css,$disabled,$onclick,$AllId,$AllLabel,$multicheckbox);
}

function select_college($refresh,$required,$size,$m_bootstrap_css,$disabled,$condition,$label,$onclick,$compl,$AllId,$AllLabel,$IncludeCgCode,$name,$IsLabel,$NonAff_CgId)
{
	if(COLLEGE_CAPTION!='' and COLLEGE_CAPTION!='COLLEGE_CAPTION' and $IsLabel!='2')
	{
		?><label><? echo COLLEGE_CAPTION; ?></label><? if($compl=="1"){?><span style="color:red"><b> *</b></span><?}
	}
	elseif($IsLabel=='2')
	{
		?><label><? echo $label; ?></label><? if($compl=="1"){?><span style="color:red"><b> *</b></span><?}
	}
	else
	{
		if($IsLabel!='1'){?><label><?if($label==""){ echo 'College'; }else{echo $label;}?> <?if($compl=="1"){?><span style="color:red">*</span><?}?></label><?}
	}

if($name==''){$name='sel_college';}
global $$name,$college_code;
if($condition=="")
{
	if($NonAff_CgId=="")
	{
		$condition=" where CfCgAffTo='1'";
	}
	elseif($NonAff_CgId=="1")
	{
		$condition=" where CfCgAffTo!='1'";
	}
}
else
{
	if($NonAff_CgId=="")
	{
		$condition=$condition." and CfCgAffTo='1'";
	}
	elseif($NonAff_CgId=="1")
	{
		$condition=$condition." and CfCgAffTo!='1'";
	}
	
}
$CgName="CgName";
if($IncludeCgCode=='1')
{
	$CgName="concat(CgCode,' - ',CgName) as CgName";
}

  $sql="select ". $CgName .", CgId from  ". TABLE_COLLEGE . " "  . $condition . " and EntryStat='1' ORDER BY CgName REGEXP '^[A-Za-z]+$' ,CAST(CgName as SIGNED INTEGER) ,CAST(REPLACE(CgName,'-','')AS SIGNED INTEGER) ,CgName";
sel_property($name,$sql,"CgId","CgName",$$name,$refresh,$required,$size,$m_bootstrap_css,$disabled,$onclick,$AllId,$AllLabel);
$college_code=get_val("select CgCode from ". TABLE_COLLEGE . " where CgId='$$name' limit 1","CgCode");
}

function select_center($refresh,$required,$size,$m_bootstrap_css,$disabled,$condition,$onclick,$compl,$multicheckbox,$IncludeCgCode){?>
<label>Center<?if($compl=="1"){?><span style="color:red"> *</span><?}?></label>
<? global $sel_center,$center_code;
$CgName="CgName";
if($IncludeCgCode=='1')
{
	$CgName="concat(CgCode,' - ',CgName) as CgName";
}
$sql="select ".$CgName.",CgId from ". TABLE_COLLEGE." " . $condition." order by CgName";
sel_property("sel_center",$sql,"CgId","CgName",$sel_center,$refresh,$required,$size,$m_bootstrap_css,$disabled,$onclick,$AllId,$AllLabel,$multicheckbox,$selectAllActive);
$center_code=get_val("select CgCode from ". TABLE_COLLEGE . " where CgId='$sel_center' limit 1","CgCode");
}

function select_capcenter($refresh,$required,$size,$m_bootstrap_css,$disabled,$condition){?>
<label>CAP Center</label>
<? global $sel_capcenter,$cap_center_code;
$sql="select CgId,CgName from ". TABLE_COLLEGE." " . $condition." order by CgName";
sel_property("sel_capcenter",$sql,"CgId","CgName",$sel_capcenter,$refresh,$required,$size,$m_bootstrap_css,$disabled);
$cap_center_code=get_val("select CgCode from ". TABLE_COLLEGE . " where CgId='$sel_capcenter' limit 1","CgCode");
}

function select_role($refresh,$required,$size,$m_bootstrap_css,$disabled,$condition,$label,$onclick){
	if(!empty($label)){ echo "<label>".$label."</label>";}else{?><label>Role <span style="color:red">*</span></label><?}
	global $sel_role; 
$sql="select role_id, role_description from RoleMaster $condition";
sel_property("sel_role",$sql,"role_id","role_description",$sel_role,$refresh,$required,$size,$m_bootstrap_css,$disabled,$onclick);
}

function select_teacher($refresh,$required,$size,$m_bootstrap_css,$disabled,$condition,$onclick){?>
<label>Teacher</label>
<? global $sel_teacher;
$sql="select TId, FullName from ". TABLE_TPROFILE . " $condition";
sel_property("sel_teacher",$sql,"TId","FullName",$sel_teacher,$refresh,$required,$size,$m_bootstrap_css,$disabled,$onclick);
} 

function select_teacher_type($refresh,$required,$size,$m_bootstrap_css,$disabled,$condition,$onclick){?>
<label>Teacher Type</label>
<? global $sel_teacher_type;
$sql="select CdDesc,CdCode from codes $condition";
sel_property("sel_teacher_type",$sql,"CdCode","CdDesc",$sel_teacher_type,$refresh,$required,$size,$m_bootstrap_css,$disabled,$onclick);
}

function select_workflow_type($refresh,$required,$size,$m_bootstrap_css,$disabled,$condition,$onclick,$Compl=1){?>
<label>Workflow Type <?php if($Compl=='1'){ ?><span style="color:red"> *</span><?php } ?></label>
<? global $sel_workflow_type;
$sql="select CdDesc,CdCode from codes $condition";
sel_property("sel_workflow_type",$sql,"CdCode","CdDesc",$sel_workflow_type,$refresh,$required,$size,$m_bootstrap_css,$disabled,$onclick);
}

function select_state($refresh,$required,$size,$m_bootstrap_css,$disabled,$condition,$onclick,$name,$label,$Compl){?>

<label><?if($label!='0'){ echo "State"; }if($Compl=='1'){?><span style="color:red"> *</span><?} ?></label>
<? 
if($name==''){ $name="sel_state"; }

global $$name;
if($condition!=""){ $SubCond=" and StateStat='1'";}
else if($condition==""){ $SubCond=" where StateStat='1'";}
$sql="select StateId, StateName from CtState ".$condition. $SubCond." order by StateName";
sel_property($name,$sql,"StateId","StateName",$$name,$refresh,$required,$size,"form-control input-sm chosen",$disabled,$onclick);
} 


function select_division($refresh,$required,$size,$m_bootstrap_css,$disabled,$condition,$onclick,$name,$label,$Compl,$AllId,$AllLabel){?>
<?if($label!='0'){?><label>Division</label><?}elseif($label=='0'){?><label>Region</label><?}if($Compl=='1'){?><span style="color:red"> *</span><?}?>
<? 
if($name==''){ $name="sel_division"; }
if($condition!=""){ $SubCond=" and DivStat='1'";}
else if($condition==""){ $SubCond="  where DivStat='1'";}
global $$name;
$sql="select DivId, DivName from ". TABLE_DIVISION ." ".$condition. $SubCond."";
sel_property($name,$sql,"DivId","DivName",$$name,$refresh,$required,$size,$m_bootstrap_css,$disabled,$onclick,$AllId,$AllLabel);
} 

function select_district($refresh,$required,$size,$m_bootstrap_css,$disabled,$condition,$onclick,$dependant,$name,$sel_division, $sel_state, $label,$Compl)
{?>
	<label> <?if($label!='0'){ echo "District";}elseif($label!='0' and $label!=''){  echo $label;} 
	if($Compl=='1'){?><span style="color:red"> *</span> <?}?> </label><?
 
if($name==''){ $name="sel_district"; }
global $$name, $sel_division;
$cond="";
if($condition!="1"){
	$cond="where CfDivId='$sel_division'";
}

$DependCond="";
if($dependant==1)
{
	$DependCond=" where CfDivId in (select DivId from CfDivision where StateId='$sel_state')";
}

$sql="select CfDsId, DsName from ". TABLE_DISTRICT . " $cond $DependCond and DsStat='1' order by DsName";
sel_property($name,$sql,"CfDsId","DsName",$$name,$refresh,$required,$size,$m_bootstrap_css,$disabled,$onclick);
}

function select_town($refresh,$required,$size,$m_bootstrap_css,$disabled,$condition,$onclick,$name,$label){?>
<?if($label!='0'){?><label><?if($label==""){?>Taluka<?}else{echo $label;}?></label><?}?>
<? 
if($name==''){ $name="sel_town"; }

global $sel_district, $sel_division, $$name;
$sql="select CfTnId, TnName from ". TABLE_TOWNS . " $condition and TnStat='1'";
sel_property($name,$sql,"CfTnId","TnName",$$name,$refresh,$required,$size,$m_bootstrap_css,$disabled,$onclick);
} 

function select_quota($refresh,$required,$size,$m_bootstrap_css,$disabled,$condition,$onclick){?>
<label>Quota</label>
<? global $sel_quota;

$sql="select QuotaId, QuotaName from ". TABLE_QUOTA;
sel_property("sel_quota",$sql,"QuotaId","QuotaName",$sel_quota,$refresh,$required,$size,"form-control input-sm",$disabled,$onclick);
}

function select_cgtype($refresh,$required,$size,$m_bootstrap_css,$disabled,$condition,$onclick){?>
<label>College Type</label>
<? global $sel_cgtype;
$sql="select CTypeId, CoType from ". TABLE_COL_TYPE ." where CoTypeStat='1'";
sel_property("sel_cgtype",$sql,"CTypeId","CoType",$sel_cgtype,$refresh,$required,$size,"form-control input-sm",$disabled,$onclick);
}

function select_currency($refresh,$required,$size,$m_bootstrap_css,$disabled,$condition){?>
<label>Currency</label>
<? global $sel_crncy;
$sql="select CdDesc, CdCode from ". TABLE_CODES ." where CdType='CUR'";
sel_property("sel_crncy",$sql,"CdCode","CdDesc",$sel_crncy,$refresh,$required,$size,"form-control input-sm",$disabled,$onclick);
}

function select_feetype($condition,$refresh,$required,$size,$m_bootstrap_css,$disabled){ ?>
<label>Fee Type</label>
<? global $sel_feetype;
$sql="select CdDesc, CdCode from ". TABLE_CODES ." where CdType='FEES' limit 2";
sel_property("sel_feetype",$sql,"CdCode","CdDesc",$sel_feetype,$refresh,$required,$size,$m_bootstrap_css,$disabled,$onclick);
}

function select_level($condition,$refresh,$required,$size,$m_bootstrap_css,$disabled,$label,$name,$value,$onclick,$compl,$AllId,$multicheckbox,$IsLabel,$IsEduDets,$AllLabel,$sql){
	
if(COURSE_CAPTION!='' and COURSE_CAPTION!='COURSE_CAPTION' and $label=='')
{
	$label=COURSE_CAPTION;
	$label=$label." Level";	
}

?>
<label><? echo $label; ?><span style="color:red"> *</span></label>
<? 
if($name=="" and $value==""){
	$name="sel_level";
	$value="sel_level";
}
global $co_lvl;
if($_SESSION['co_lvl']!='' and $IsEduDets!=1 and COLLEGE_MASTER_MODE=='HELATH_SCIENCE')
{

	if(!empty($condition))
	{
		$condition=$condition." and  LevelId  in ( '" . implode($co_lvl, "', '") . "' )  and EntryStat='E'";
	}
	else
	{
		$condition=" where LevelId  in ( '" . implode($co_lvl, "', '") . "' )  and EntryStat='E'";
	}
	
}
else
{
	$condition=" where EntryStat='E' $condition";
}
global $$value;

if($sql=='1') 
{
	$condition=" where EntryStat='E' and LevelId not in('-111','-112')";
	$sql="select LevelId, LevelDesc from ". TABLE_COURSE_LEVEL ." ".$condition. " ORDER BY LevelSeq ";
}
else
{
	$sql="select LevelId, LevelDesc from ". TABLE_COURSE_LEVEL ." ".$condition. " ORDER BY LevelSeq ";
}

sel_property($name,$sql,"LevelId","LevelDesc",$$value,$refresh,$required,$size,$m_bootstrap_css,$disabled,$onclick,$AllId,$AllLabel,$multicheckbox);
}

function select_studtype($condition,$refresh,$required,$size,$m_bootstrap_css,$disabled,$onclick){ ?>
<label>Student Type</label>
<? global $sel_level;
$sql="select CdDesc, CdCode from ". TABLE_CODES ." where CdType='STYPE' order by CdSeq limit 3";
sel_property("sel_stutype",$sql,"CdCode","CdDesc",$sel_stutype,$refresh,$required,$size,$m_bootstrap_css,$disabled,$onclick);
}

function select_examtype($condition,$refresh,$required,$size,$m_bootstrap_css,$disabled,$label,$onclick){ ?>
<label><? if($label==''){ echo "Examination Type"; } else {  echo $label; } ?></label>
<? global $ExamType;
$sql="select CdDesc, CdId from ". TABLE_CODES ." where CdType='StudType' order by CdSeq limit 2";
sel_property("ExamType",$sql,"CdId","CdDesc",$ExamType,$refresh,$required,$size,$m_bootstrap_css,$disabled,$onclick);
}

function select_gender($refresh,$onclick,$label,$name){	
if($name==""){$name="sel_gender";}
global $$name;?>
<?if($label!="0"){?><label>Gender <span style="color:red">*</span></label> <?}if(CHECKBOX == "True"){?><input type="checkbox"><?}?>
<?if(PARAM_CONFIG_MODE=='HBSU'){ $GenTypeLbl ="Do Not Wish To Specify";}else{$GenTypeLbl = "Transgender";}?>
<select name="<?echo $name;?>" id="<?echo $name;?>" class="form-control input-sm" <? if($refresh==1){ if(empty($onclick)){ ?>onchange='form.submit()'<?}else{ ?> onchange='<? echo $onclick;?>;'<? }} ?> >
	<option value="">Select</option>
	<option value="M" <? if($$name=='M') {?> Selected <?}?> >Male</option>
	<option value="F" <? if($$name=='F') {?> Selected <?}?> >Female</option>
	<option value="T" <? if($$name=='T') {?> Selected <?}?> ><?echo $GenTypeLbl;?></option>
</select>
<?}

function select_initial($condition,$refresh,$required,$size,$m_bootstrap_css,$disabled){ ?>
<label>Initial <span style="color:red">*</span></label>
<? global $sel_initial;
$sql="select IniId, IniName from ". TABLE_INITIALMASTER ." where IniStat='1' and EntryStat='E' $condition";
sel_property("sel_initial",$sql,"IniId","IniName",$sel_initial,$refresh,$required,$size,$m_bootstrap_css,$disabled,$onclick);
}

function select_castecate($condition,$refresh,$required,$size,$m_bootstrap_css,$disabled,$name,$onclick,$compl){ ?>
<label>Category <?if($compl=="1"){?><span style="color:red">*</span><?}?></label>
<?
if($name==""){
	$name="sel_category";
}
global $$name;
$sql="select CdId, CdDesc from codes where CdType='CS'";
sel_property($name,$sql,"CdId","CdDesc",$$name,$refresh,$required,$size,$m_bootstrap_css,$disabled,$onclick);
}

function select_designation($condition,$refresh,$required,$size,$m_bootstrap_css,$disabled,$label,$name,$value,$onclick,$compl,$NoLabel){ 
if($NoLabel!="1"){
?>
<label><?echo $label;?> <?if($compl=="1"){?><span style="color:red">*</span><?}?></label>
<?
} global $$value;
$sql="select DesId, DesName from ". TABLE_DESIGMASTER ." where DesStat='1' $condition order by DesOrder";
sel_property($name,$sql,"DesId","DesName",$$value,$refresh,$required,$size,$m_bootstrap_css,$disabled,$onclick);
}

function select_post($condition,$refresh,$required,$size,$m_bootstrap_css,$disabled){ ?>
<label>Additional Post Held</label>
<? global $curr_post;
$sql="select PostId, PostName from ". TABLE_POSTMASTER ."";
sel_property("curr_post",$sql,"PostId","PostName",$curr_post,$refresh,$required,$size,$m_bootstrap_css,$disabled,$onclick);
}

function select_yesno($label,$name,$value,$disabled,$onclick,$ymsg,$nmsg,$compl,$refresh){ global $$value; ?>
<?if($label!=''){?><label><?echo $label;?> <?if($compl=="1"){?><span style="color:red">*</span><?}?></label><?}
?>
<select name="<?echo $name;?>" id="<?echo $name;?>" class="form-control input-sm" <?echo $disabled;?> <?if($refresh==1){ if(empty($onclick)){?>onchange='form.submit()'<?}else{ ?> onchange='<? echo $onclick;?>;'<?} } ?>>
	<option value="">Select</option>
	<option value="1" <? if($$value=='1') {?> Selected <?}?> >Yes<?if($ymsg!=""){echo ", ".$ymsg;}?></option>
	<option value="0" <? if($$value=='0') {?> Selected <?}?> >No<?if($nmsg!=""){echo ", ".$nmsg;}?></option>
</select>
<?}

function select_appoint($condition,$refresh,$required,$size,$m_bootstrap_css,$disabled,$label,$name,$value,$onclick,$compl){ ?>
<label><?echo $label;?> <?if($compl=="1"){?><span style="color:red">*</span><?}?></label>
<? global $$value;
$sql="select AptId, AptName from ". TABLE_APPOINTMASTER ."";
sel_property($name,$sql,"AptId","AptName",$$value,$refresh,$required,$size,$m_bootstrap_css,$disabled,$onclick);
}

function select_dept($condition,$refresh,$required,$size,$m_bootstrap_css,$disabled,$onclick,$name,$value,$compl,$label,$AllId,$AllLabel){ ?>
<label><? if($label==''){ echo "Department"; } else { echo $label; } ?></label> <?if($compl=="1"){?><span style="color:red">*</span><?}?>
<?
if($name=="" and $value==""){
	$name="sel_dept";
	$value="sel_dept";
}
global $$value;
$sql="select DeptId, DeptName from ". TABLE_DEPTMASTER ." $condition";
sel_property($name,$sql,"DeptId","DeptName",$$value,$refresh,$required,$size,$m_bootstrap_css,$disabled,$onclick,$AllId,$AllLabel);
}

function select_country($condition,$refresh,$required,$size,$m_bootstrap_css,$disabled,$label,$compl,$name,$onclick){ ?>
<?if($label!=''){?><label><?echo $label;?> <?if($compl=="1"){?><span style="color:red">*</span><?}?></label><?}?>
<? 
if($name==''){ $name='sel_cntry'; }
global $$name;
$sql="select CountryId, CountryName from ". TABLE_COUNTRYMASTER ." where CountryStat='1'";
sel_property($name,$sql,"CountryId","CountryName",$$name,$refresh,$required,$size,$m_bootstrap_css,$disabled,$onclick);
}

function select_pubtype($label,$name,$comp){ global $$name;?>
<label><?echo $label;?><?if (PARAM_CONFIG_MODE!='KIMS_KARAD') {?> <span style="color:red">*</span><?}?></label> <?if(CHECKBOX == "True"){?><input type="checkbox"><?}?>
<select name="<?echo $name;?>" id="<?echo $name;?>" class="form-control input-sm" <?echo $disabled;?>>
	<option value="">Select</option>
	<option value="I" <? if($$name=='I') {?> Selected <?}?> >International</option>
	<option value="N" <? if($$name=='N') {?> Selected <?}?> >National</option>
</select>
<?}

function select_auth_type(){ global $sel_pub_auth_type;?>
<label>Type Of Author <span style="color:red">*</span></label> <?if(CHECKBOX == "True"){?><input type="checkbox"><?}?>
<select name="sel_pub_auth_type" id="sel_pub_auth_type" class="form-control input-sm">
	<option value="">Select</option>
	<option value="1st" <? if($sel_pub_auth_type=='1st') {?> Selected <?}?> >First Author</option>
	<option value="2nd" <? if($sel_pub_auth_type=='2nd') {?> Selected <?}?> >Second Author</option>
	<option value="3rd" <? if($sel_pub_auth_type=='3rd') {?> Selected <?}?> >Any Other</option>
	<option value="NIL" <? if($sel_pub_auth_type=='NIL') {?> Selected <?}?> >Not Specified</option>
</select>
<?}

function select_article_type(){ global $sel_pub_art_type;?>
<label>Article / Book Type <span style="color:red">*</span></label> <?if(CHECKBOX == "True"){?><input type="checkbox"><?}?>
<select name="sel_pub_art_type" id="sel_pub_art_type" class="form-control input-sm">
	<option value="">Select</option>
	<option value="RESEARCH" <? if($sel_pub_art_type=='RESEARCH') {?> Selected <?}?> >Research Article</option>
	<option value="BOOK" <? if($sel_pub_art_type=='BOOK') {?> Selected <?}?> >Book Published</option>
</select>
<?}

function select_acnt_type($refresh,$onclick,$label,$name,$comp=1)
{
 global $sel_acc_type;?>
<label>Account Type <?if($comp==1){?> <span style="color:red">*</span><?}?></label> <?if(CHECKBOX == "True"){?><input type="checkbox"><?}?>
<!-- <select name="sel_acc_type" id="sel_acc_type" class="form-control input-sm"> -->
<select name="<?echo $name;?>" id="<?echo $name;?>" class="form-control input-sm" <? if($refresh==1){ if(empty($onclick)){ ?>onchange='form.submit()'<?}else{ ?> onchange='<? echo $onclick;?>;'<? }} ?> >
	<option value="">Select</option>
	<option value="CA" <? if($sel_acc_type=='CA') {?> Selected <?}?> >Current Account</option>
	<option value="SB" <? if($sel_acc_type=='SB') {?> Selected <?}?> >Saving Account</option>
</select>
<?}

function select_entry_typ($refresh,$required,$size,$m_bootstrap_css,$disabled,$condition,$onclick,$order,$label){ ?>
<label><?php if($label==''){ ?>Entry Type<?php } else { echo $label; } ?></label>
<? global $sel_entry;
$sql_s="select CdCode, CdDesc from " . TABLE_CODES ." where CdType='Etyp' $condition order by CdSeq $order";
sel_property("sel_entry",$sql_s,"CdCode","CdDesc",$sel_entry,$refresh,$required,$size,$m_bootstrap_css,$disabled,$onclick);
}

function select_head($refresh,$required,$size,$m_bootstrap_css,$disabled,$condition,$onclick){ ?>
<label>Head Type</label>
<? global $sel_head, $sel_entry;
$sql_s="select CdCode, CdDesc from " . TABLE_CODES ." where CdType='EHIH' $condition order by CdSeq";
sel_property("sel_head",$sql_s,"CdCode","CdDesc",$sel_head,$refresh,$required,$size,$m_bootstrap_css,$disabled,$onclick);
}

function select_paper($refresh,$required,$size,$m_bootstrap_css,$disabled,$condition,$onchange,$EsThPr,$PartType,$ByPass,$IsSubMstr,$IsEdit){ 
global $sel_ppr, $sel_subject, $sel_subject_mast, $sel_part_type, $sel_head, $EmId, $sel_branch, $sel_entry;
$EsParent=get_val_new("select EsId from ExamSub where EsParent='$sel_subject_mast' and EsThPr='$sel_part_type'  and EsEmId='$EmId' and EsStrId='$sel_branch' and EsType='E' and EntryStat='1' limit 1","EsId");
$CfNoPpr=get_val("select CfNoChld from ExamSub where EsParent='$EsParent' and EsThPr='$sel_head'  and EsEmId='$EmId' and EsStrId='$sel_branch' and EntryStat='1' limit 1","CfNoChld");
$CfPrId=get_val("select EsId from ExamSub where EsParent='$EsParent' and EsThPr='$sel_head'  and EsEmId='$EmId' and EsStrId='$sel_branch' and EntryStat='1' limit 1","EsId");

if($IsEdit=="")
{
	if($sel_entry=='P')
	{
		$SqlAlready="select EsThPr from ExamSub where EsParent='$CfPrId' and EsEmId='$EmId' and EsStrId='$sel_branch' and EsType='P' and EntryStat='1'";
		$ResAlready=fexecute($SqlAlready);
		while($DataAlready=farray_fetch($ResAlready))
		{
			$Ppprs[]=$DataAlready['EsThPr'];
		}
	}
	elseif($ByPass=="1"){
		$SqlAlready="select EsThPr from ExamSub where EsParent='$CfPrId' and EsEmId='$EmId' and EsStrId='$sel_branch' and EsType='P' $condition and EntryStat='1'";
		$ResAlready=fexecute($SqlAlready);
		while($DataAlready=farray_fetch($ResAlready))
		{
			$Ppprs[]=$DataAlready['EsThPr'];
		}
	}	
}

if($CfNoPpr=='0' and !in_array("NA",$Ppprs))
{ $paper_name=array('Not Applicable'); $paper_code=array('NA');}
else 
{
	for($i=1;$i<=$CfNoPpr;$i++)
	{
		if(!in_array("P".$i,$Ppprs))
		{
			$paper_code[]="P".$i; 
			$paper_name[]="Paper - ".$i;
		}
	}
}
?>
<label>Paper</label>
<select name="sel_ppr" id="sel_ppr" class="form-control input-sm" <? if($refresh=='1') {?> onchange="form.submit();" <? } ?> <?if($onchange!=''){?> onchange='<?echo $onchange;?>'<?}?>>
	<option value="">Select</option>
	<? foreach($paper_code as $index => $pcode){?>
	<option value="<? echo $pcode;?>" <? if($sel_ppr==$pcode) {?> Selected <?}?> ><?  echo $paper_name[$index];?></option>
	<? } ?>
</select><?
}

function tselect_paper($refresh,$required,$size,$m_bootstrap_css,$disabled,$condition,$ByPass){ 
global $tsel_ppr, $tsel_subject_mast;
if($ByPass!="1")
{
	$sql_CtTaughtSub1="select EsThPr from CtTaughtSub where EsType='P' and EsParent='$tsel_subject_mast'";
	$ressql_1=fexecute($sql_CtTaughtSub1);
	while($data_1=farray_fetch($ressql_1))
	{
		$Arr_Ppr[]=$data_1['EsThPr'];
	}
}
$CfNoPpr=get_val("select CfNoChld from CtTaughtSub where EsId='$tsel_subject_mast' limit 1","CfNoChld");


if($CfNoPpr=='0'){ $paper_name=array('Not Applicable'); $paper_code=array('NA');}
else {
	for($i=1;$i<=$CfNoPpr;$i++)
	{
		$ppr="P".$i;
		if(!in_array($ppr,$Arr_Ppr))
		{
			$paper_code[]="P".$i; 
			$paper_name[]="Paper - ".$i;
		}
	}
}
?>
<label>Paper</label>
<select name="tsel_ppr" id="tsel_ppr" class="form-control input-sm" <? if($refresh=='1') {?> onchange="form.submit();" <? } ?> <?echo $disabled;?>>
	<option value="">Select</option>
	<? foreach($paper_code as $index => $pcode){?>
	<option value="<? echo $pcode;?>" <? if($tsel_ppr==$pcode) {?> Selected <?}?> ><?  echo $paper_name[$index];?></option>
	<? } ?>
</select><?
}

function tselect_paper1($refresh,$required,$size,$m_bootstrap_css,$disabled,$condition,$onclick){ 
	global $tsel_ppr1, $tsel_subject_mast; 
?>
<label>Paper</label>
<? global $tsel_ppr1, $sel_entry;
$sql_s="select EsId, EsName from CtTaughtSub where EsType='P' and EsParent='$tsel_subject_mast' and CfNoChld!='0' order by EsThPr";
sel_property("tsel_ppr1",$sql_s,"EsId","EsName",$tsel_ppr1,$refresh,$required,$size,$m_bootstrap_css,$disabled,$onclick);
}

function tselect_head($refresh,$required,$size,$m_bootstrap_css,$disabled,$condition,$ByPass){ 
global $tsel_ppr1, $tsel_subject_mast, $tsel_head;
$CfNoPpr=get_val("select CfNoChld from CtTaughtSub where EsId='$tsel_ppr1' limit 1","CfNoChld");
if($ByPass!="1")
{
	$sql_CtTaughtSub2="select EsThPr from CtTaughtSub where EsType='E' and EsParent='$tsel_ppr1'";
	$ressql_2=fexecute($sql_CtTaughtSub2);
	while($data_2=farray_fetch($ressql_2))
	{
		$Arr_Part[]=$data_2['EsThPr'];
	}
}


if($CfNoPpr=='0'){ $head_name=array('Not Applicable'); $head_code=array('NA');}
else {
	for($i=1;$i<=$CfNoPpr;$i++)
	{
		$part="E".$i;
		if(!in_array($part,$Arr_Part))
		{
			$head_code[]="E".$i; 
			$head_name[]="Part - ".$i;
		}
	}
}

?>

<label>Part</label>
<select name="tsel_head" id="tsel_head" class="form-control input-sm" <? if($refresh=='1') {?> onchange="form.submit();" <? } ?> >
	<option value="">Select</option>
	<? foreach($head_code as $index => $hcode){?>
	<option value="<? echo $hcode;?>" <? if($tsel_head==$hcode) {?> Selected <?}?> ><?  echo $head_name[$index];?></option>
	<? } ?>
</select><?
}

function select_section($refresh,$required,$size,$m_bootstrap_css,$disabled,$condition,$onchange,$EsThPr,$PartType,$ByPass,$IsEdit){ 
global $sel_ppr, $sel_subject, $sel_part_type, $sel_section, $sel_head, $sel_subject_mast, $EmId, $sel_branch, $sel_entry;
$PartAutoId=get_val("select EsId from ExamSub where EsParent='$sel_subject_mast' and EsStrId='$sel_branch' and EsEmId='$EmId' and EsType='E' and EsThPr='$sel_part_type' and EntryStat='1'","EsId");
$HeadAutoId=get_val("select EsId from ExamSub where EsParent='$PartAutoId' and EsStrId='$sel_branch' and EsEmId='$EmId' and EsType='H' and EsThPr='$sel_head' and EntryStat='1'","EsId");
$PaperAutoId=get_val("select EsId from ExamSub where EsParent='$HeadAutoId' and EsStrId='$sel_branch' and EsEmId='$EmId' and EsType='P' and EsThPr='$sel_ppr' and EntryStat='1'","EsId");
$NoOfSection=get_val("Select CfNoChld from ExamSub where EsId='$PaperAutoId' and EsEmId='$EmId' and EsStrId='$sel_branch' and EntryStat='1'","CfNoChld");

if($IsEdit=="")
{
	if($sel_entry=='Sx')
	{
		$SqlAlready="select EsThPr from ExamSub where EsParent='$PaperAutoId' and EsEmId='$EmId' and EsStrId='$sel_branch' and EsType='Sx' and EntryStat='1'";
		$ResAlready=fexecute($SqlAlready);
		while($DataAlready=farray_fetch($ResAlready))
		{
			$Sections[]=$DataAlready['EsThPr'];
		}
	}
	elseif($ByPass=="1")
	{
		$SqlAlready="select EsThPr from ExamSub where EsParent='$PaperAutoId' and EsEmId='$EmId' and EsStrId='$sel_branch' and EsType='Sx' $condition and EntryStat='1'";
		$ResAlready=fexecute($SqlAlready);
		while($DataAlready=farray_fetch($ResAlready))
		{
			$Sections[]=$DataAlready['EsThPr'];
		}
	}
}

if(($NoOfSection=='0' or $NoOfSection=='') and !in_array("NA",$Sections))
{ $section_name=array('Not Applicable'); $section_code=array('NA');}
else 
{
	for($i=1;$i<=$NoOfSection;$i++)
	{
		$Sect=chr($i+64);
		if(!in_array($Sect,$Sections))
		{
			$section_code[]=chr($i+64);
			$section_name[]="Section - ".chr($i+64);
		}
	}
}
?>
<label>Section</label>
<select name="sel_section" id="sel_section" class="form-control input-sm" <? if($refresh=='1') {?> onchange="form.submit();" <? } ?> <?if($onchange!=''){?> onchange='<?echo $onchange;?>'<?}?>>
	<option value="">Select</option>
	<? foreach($section_code as $index => $scode){?>
	<option value="<? echo $scode;?>" <? if($sel_section==$scode) {?> Selected <?}?> ><?  echo $section_name[$index];?></option>
	<? } ?>
</select><?
}

function select_sub_sect($refresh,$required,$size,$m_bootstrap_css,$disabled,$condition,$onchange,$IsEdit){ 
global $sel_ppr, $sel_subject, $sel_part_type, $sel_section, $sel_head, $sel_sub_sect, $sel_subject_mast, $EmId, $sel_branch, $sel_section,$sel_entry;
$CfPartId=get_val("select EsId from ExamSub where  EsParent='$sel_subject_mast' and EsThPr='$sel_part_type' and EsType='E' and EsEmId='$EmId' and EsStrId='$sel_branch' and EntryStat='1' limit 1","EsId");
$CfParents=get_val("select EsId from ExamSub where EsParent='$CfPartId' and EsThPr='$sel_head' and EsType='H' and EsEmId='$EmId' and EsStrId='$sel_branch' and EntryStat='1' limit 1","EsId");
$CfParentPpr=get_val("select EsId from ExamSub where EsThPr='$sel_ppr' and EsType='P' and EsParent='$CfParents'  and EsEmId='$EmId' and EsStrId='$sel_branch' and EntryStat='1' limit 1","EsId");
$CfParent=get_val("select EsId from ExamSub where EsThPr='$sel_section' and EsType='Sx' and EsParent='$CfParentPpr'  and EsEmId='$EmId' and EsStrId='$sel_branch' and EntryStat='1' limit 1","EsId");
$CfNoPpr=get_val("select CfNoChld from ExamSub where EsThPr='$sel_section' and EsType='Sx' and EsId='$CfParent'  and EsEmId='$EmId' and EsStrId='$sel_branch' and EntryStat='1' limit 1","CfNoChld");
$roman_array_name=array("I","II","III","IV","V","VI","VII","VIII","IX","X");
$roman_array_code=array("1","2","3","4","5","6","7","8","9","10");

if($sel_entry=='Sbx' and $IsEdit!="1")
{
	$SqlAlready="select EsThPr from ExamSub where EsParent='$CfParent' and EsEmId='$EmId' and EsStrId='$sel_branch' and EsType='Sbx' and EntryStat='1'";
	$ResAlready=fexecute($SqlAlready);
	while($DataAlready=farray_fetch($ResAlready))
	{
		$SubSections[]=$DataAlready['EsThPr'];
	}
}

for($i=0;$i<$CfNoPpr;$i++)
{
	if(!in_array($roman_array_code[$i],$SubSections))
	{
	$sub_sect_code[]=$roman_array_code[$i];
	$sub_sect_name[]="Sub Section ".$roman_array_name[$i];
	}
}
?>
<label>Sub Section</label>
<select name="sel_sub_sect" id="sel_sub_sect" class="form-control input-sm" <? if($refresh=='1') {?> onchange="form.submit();" <? } ?> <?if($onchange!=''){?> onchange="<? echo $onchange; ?>" <?}?>>
	<option value="">Select</option>
	<? foreach($sub_sect_code as $index => $sbcode){?>
	<option value="<? echo $sbcode;?>" <? if($sel_sub_sect==$sbcode) {?> Selected <?}?> ><?  echo $sub_sect_name[$index];?></option>
	<? } ?>
</select><?
}

function select_part_type($refresh,$required,$size,$m_bootstrap_css,$disabled,$condition,$onchange){ global $sel_part_type;?>
<label>Part Type</label>
<select name="sel_part_type" id="sel_part_type" class="form-control input-sm" <? if($refresh=='1'){?> onchange="form.submit();" <?}?> <?if($onchange!=''){?> onchange="<? echo $onchange; ?>" <?}?>>
	<option value="">Select</option>
	<option value="IN" <? if($sel_part_type=='IN') {?> Selected <?}?> >Internal</option>
	<option value="EX" <? if($sel_part_type=='EX') {?> Selected <?}?> >External</option>
</select>
<?} 

function acad_sub($refresh,$required,$size,$m_bootstrap_css,$disabled,$condition,$onclick,$label,$name,$value,$compl,$AllId,$AllLabel)
{ global $$value; global $sel_faculty_appt; global $sel_course_appt;?>
	<label><?echo $label;?> <?if($compl=="1"){?><span style="color:red">*</span><?}?></label>
<?
   $sql_s="select Id,EsName from " . TABLE_ACADSUB ." $condition";
	sel_property($name,$sql_s,"Id","EsName",$$value,$refresh,$required,$size,$m_bootstrap_css,$disabled,$onclick,$AllId,$AllLabel);
}													

function select_year($label,$name,$value,$disabled,$session_start,$session_end,$compl,$required,$refresh,$onclick,$CustomStrYr,$m_bootstrap_css)
{ 
	
	global $$value;?>
	<label><?echo $label;?> <?if($compl=="1"){?><span style="color:red">*</span><?}?></label> <?if(CHECKBOX == "True"){?><input type="checkbox"><?}

	if($session_start=="1")
	{
		$start_yr=date("Y");
	}
	elseif(!empty($CustomStrYr))
	{
		$start_yr=$CustomStrYr;
	}
	else
	{ 
		$start_yr=date("Y",strtotime("-68 year"));//$start_yr=date("Y",strtotime("+0 year"));anuja
	}
	
	if($session_end=="1")
	{
		$end_yr=date("Y");
	}
	else
	{
		$end_yr=date("Y")+82;
	} 
	if(empty($m_bootstrap_css)){ $m_bootstrap_css="form-control input-sm";}?>
	
	<select name="<?echo $name;?>" id="<?echo $name;?>" class="<?echo $m_bootstrap_css;?>" <?echo $disabled;?> class="a" <? if($required=="1"){?> required="required" <?}?><?if($refresh==1){ if(empty($onclick)){?>onchange='form.submit()'<?}else{ ?> onchange='<? echo $onclick;?>;'<?} } ?>>
		<option value="">Select</option><?
		for($i=$start_yr; $i<=$end_yr; $i++)
		{?>
			<option value="<?echo $i;?>" <? if($$value==$i) {?> Selected <?}?> ><?echo $i;?></option><?		
		}	?>
	</select><?
}

function get_desig($DesigId)
{
	$DesigName=get_val_new("select DesName from CtDesigMaster where DesId='$DesigId' limit 1","DesName");
	return $DesigName;
}

function get_appoint($AppointId)
{
	$AptName=get_val_new("select AptName from CtAppointMaster where AptId='$AppointId' limit 1","AptName");
	return $AptName;
}


function get_acadsub($AcadSub)
{
	$AcadSub=get_val("select EsName from CtAcadSub where Id='$AcadSub' limit 1","EsName");
	return $AcadSub;
}

function get_college($CgId)
{
	$CgName=get_val("select CgName from Colleges where CgId='$CgId' limit 1","CgName");
	return $CgName;
}

function get_course($CoCode)
{
	$CoName=get_val("select CoName from Courses where CoCode='$CoCode' limit 1","CoName");
	return $CoName;
}

function subject_master($refresh,$required,$size,$m_bootstrap_css,$disabled,$condition,$onclick)
{ global $sel_subject_mast; global $EmId;
	$ArrEsId=array('N');
	$ArrEsName=array('Add New Subject');
	$sql="select EsId, EsName from ExamSub where EsEmId='$EmId' and EsType='S' and EntryStat='1'";
	$res=fexecute($sql);
	while($data=farray_fetch($res))
	{
		$ArrEsId[]=$data['EsId'];
		$ArrEsName[]=$data['EsName'];
	}
?>
	<label>Subject</label>
	<select name="sel_subject_mast" id="sel_subject_mast" class="form-control input-sm" <? if($refresh=='1'){?> onchange="form.submit();" <?}?> <?if($onclick!=''){?> onchange='<?echo $onclick;?>'<?}?> >
		<option value="">Select</option>
		<?
		foreach($ArrEsId as $index => $SubId)
		{
		?>
		<option value="<? echo $SubId;?>" <? if($sel_subject_mast==$SubId) {?> Selected <?}?> ><? echo $ArrEsName[$index];?></option>
		<?	
		}
		?>
	</select>
<?
}

function tsubject_master($refresh,$required,$size,$m_bootstrap_css,$disabled,$condition,$onclick)
{ global $tsel_subject_mast; global $EmId;
	$ArrEsId=array('N');
	$ArrEsName=array('Add New Subject');
	$sql="select EsId, EsName from CtTaughtSub where EsEmId='$EmId' and EsType='S'";
	$res=fexecute($sql);
	while($data=farray_fetch($res))
	{
		$ArrEsId[]=$data['EsId'];
		$ArrEsName[]=$data['EsName'];
	}
?>
	<label>Subject</label>
	<select name="tsel_subject_mast" id="tsel_subject_mast" class="form-control input-sm" <? if($refresh=='1'){?> onchange="form.submit();" <?}?> <?if($onclick!=''){?> onchange='<?echo $onclick;?>'<?}?> <?echo $disabled;?> >
		<option value="">Select</option>
		<?
		foreach($ArrEsId as $index => $SubId)
		{
		?>
		<option value="<? echo $SubId;?>" <? if($tsel_subject_mast==$SubId) {?> Selected <?}?> ><? echo $ArrEsName[$index];?></option>
		<?	
		}
		?>
	</select>
<?
}

function document_type($refresh,$required,$size,$m_bootstrap_css,$disabled,$condition,$onclick)
{ global $sel_doc_type; ?>
	<label>Document Type</label>
<?
	$sql_s="select DocId, DocName from ". TABLE_TEACHER_DOC ." where IsActive='1'";
	sel_property("sel_doc_type",$sql_s,"DocId","DocName",$sel_doc_type,$refresh,$required,$size,$m_bootstrap_css,$disabled,$onclick);
}

function select_confrole($refresh,$required,$size,$m_bootstrap_css,$disabled,$condition,$onclick)
{ global $ConfRole; ?>
	<label>Participated As <span style="color:red">*</span></label>
<?
	$sql_s="select CrId, CrName from CtConfRoleMaster where CrStat='1' order by CrOrder";
	sel_property("ConfRole",$sql_s,"CrId","CrName",$ConfRole,$refresh,$required,$size,$m_bootstrap_css,$disabled,$onclick);
}
function select_desig_type($condition,$refresh,$required,$size,$m_bootstrap_css,$disabled,$Name){ ?>
<label>Designation Type</label>
<? 

if($Name==""){
	$Name="sel_desig_type";
}
global $$Name;
$sql="select CdCode, CdDesc from ". TABLE_CODES ." where CdType ='DT' order by CdSeq";
sel_property($Name,$sql,"CdCode","CdDesc",$$Name,$refresh,$required,$size,$m_bootstrap_css,$disabled,$onclick);
}

function sel_facwise_qual($refresh,$required,$size,$m_bootstrap_css,$disabled,$condition,$onclick,$label,$name,$value,$compl){ global $$value;?>
	<label><?echo $label;?> <?if($compl=="1"){?><span style="color:red">*</span><?}?></label>
<?
	$sql_s="select CoCode,CoName from Courses $condition";
	sel_property($name,$sql_s,"CoCode","CoName",$$value,$refresh,$required,$size,$m_bootstrap_css,$disabled,$onclick);
}

function sel_aff_colg($refresh,$required,$size,$m_bootstrap_css,$disabled,$condition,$onclick,$label,$name,$value,$compl){ global $$value;?>
	<label><?echo $label;?> <?if($compl=="1"){?><span style="color:red">*</span><?}?></label>
<?
	$sql_s="select CgId, concat(CgCode,' - ',CgName) as CgName from Colleges $condition";
	sel_property($name,$sql_s,"CgId","CgName",$$value,$refresh,$required,$size,$m_bootstrap_css,$disabled,$onclick);
}

function select_affilation($refresh,$required,$size,$m_bootstrap_css,$disabled,$condition,$onchange){  global $sel_affi_type;?>
	<label>Affilated To</label>
	<select name="sel_affi_type" id="sel_affi_type" class="form-control input-sm" <? if($refresh=='1' and $onchange!=''){?> onchange='<? echo $onchange;?>' <?}?> <? if($refresh=='1'){?> onchange="form.submit();" <?}?> >
		<option value="">Select</option>
		<option value="1" <? if($sel_affi_type=='1') {?> Selected <?}?> >University</option>
		<option value="0" <? if($sel_affi_type=='0') {?> Selected <?}?> >Other Than University</option>
	</select>
	<?} 

function select_affi_status($refresh,$required,$size,$m_bootstrap_css,$disabled,$condition,$onchange){  global $sel_affi_stat;?>
<label>Affilation Status</label>
<select name="sel_affi_stat" id="sel_affi_stat" class="form-control input-sm" <? if($refresh=='1' and $onchange!=''){?> onchange='<? echo $onchange;?>' <?}?> <? if($refresh=='1'){?> onchange="form.submit();" <?}?> >
	<option value="">Select</option>
	<option value="CA" <? if($sel_affi_stat=='CA') {?> Selected <?}?> >Currently Affiliated</option>
	<option value="PA" <? if($sel_affi_stat=='PA') {?> Selected <?}?> >Previously Affiliated</option>
	<option value="NA" <? if($sel_affi_stat=='NA') {?> Selected <?}?> >De-Affiliated</option>
	<option value="DU" <? if($sel_affi_stat=='DU') {?> Selected <?}?> >Deemed / University</option>
	<option value="OM" <? if($sel_affi_stat=='OM') {?> Selected <?}?> >Other Than Maharashtra</option>
	<option value="NV" <? if($sel_affi_stat=='NV') {?> Selected <?}?> >Not Verified</option>
</select>
<?} 

function sel_chng_stat($refresh,$required,$size,$m_bootstrap_css,$disabled,$condition,$onclick){  global $sel_appr_stat;?>
	<label>Verification Status</label>
<?
	$sql_s="select CdCode, CdDesc from codes where CdType='ReqStat' $condition order by CdSeq";
	sel_property("sel_appr_stat",$sql_s,"CdCode","CdDesc",$sel_appr_stat,$refresh,$required,$size,$m_bootstrap_css,$disabled,$onclick);
}

function select_appr_lvl($refresh,$required,$size,$m_bootstrap_css,$disabled,$condition,$onchange){  global $sel_appr_lvl;?>
<label>Verification Level</label>
<select name="sel_appr_lvl" id="sel_appr_lvl" class="form-control input-sm" <? if($refresh=='1' and $onchange!=''){?> onchange="<? echo $onchange;?>" <?}?> <? if($refresh=='1'){?> onchange="form.submit();" <?}?> >
	<option value="">Select</option>
	<option value="CL" <? if($sel_appr_lvl=='CL') {?> Selected <?}?> >College</option>
	<option value="FL" <? if($sel_appr_lvl=='FL') {?> Selected <?}?> >Faculty</option>
	<option value="HL" <? if($sel_appr_lvl=='HL') {?> Selected <?}?> >HOD</option>
</select>
<?}

function select_approve_exp($onclick, $label, $disabled, $name, $value, $compl){
	if($value==""){ $value="ExpIsAppr"; }
	global $$value;
	if($name==""){ $name="ExpIsAppr"; }?>
	<label><?if($label==""){?>Approved Experience<?}else{ echo $label; }?><?if($compl=="1"){?><span style="color:red">*</span><?}?></label>
	<select name="<?echo $name;?>" id="<?echo $name;?>" class="form-control input-sm" <?if($onclick!=""){?>onchange="<?echo $onclick;?>"<?} echo $disabled;?>>
		<option value="">Select</option>
		<option value="1" <? if($$value=='1') {?> Selected <?}?> >University Approved</option>
		<option value="3" <? if($$value=='3') {?> Selected <?}?> >Deemed / University</option>
		<option value="2" <? if($$value=='2') {?> Selected <?}?> >NON University</option>
		<option value="0" <? if($$value=='0') {?> Selected <?}?> >NOT Approved</option>
		<option value="4" <? if($$value=='4') {?> Selected <?}?> >Experience Validated</option>
	</select>
<?}

//Subjects Function Used In Teaching Experience Summary Module  Subjects Are Backtracked On The Basis Of Academic Subject Assignment Module)
function TeachingSubject($onclick)
{
	global $sel_branch, $EmId, $sel_acadsub, $teaching_subject;
	unset($Arr_ExamSub);
	unset($Arr_SubId);
	unset($Arr_FinalSubs);
	unset($Arr_FinalSubsName);

	$sql1="select EsId from CtTaughtSub where EsEmId='$EmId' and EsStrId='$sel_branch'";
	$res1=fexecute($sql1);
	while($data1=farray_fetch($res1))
	{
		$Arr_ExamSub[]=$data1['EsId'];
	}
	
	$sql2="select ExmSubId from CtAcadSubAsgn where AcdSubId='$sel_acadsub' and ExmSubId in ( '" . implode($Arr_ExamSub, "', '") . "' )";
	$res2=fexecute($sql2);
	while($data2=farray_fetch($res2))
	{
		$Arr_SubId[]=$data2['ExmSubId'];
	}

	foreach($Arr_SubId as $key => $SubId)
	{
		$EsType=get_val("select EsType from CtTaughtSub where EsId='$SubId' limit 1","EsType");
		if($EsType=="S")
		{
			if(!in_array($SubId,$Arr_FinalSubs))
			{
				$Arr_FinalSubs[]=$SubId;
				$Arr_FinalSubsName[]=get_val("select EsName from CtTaughtSub where EsId='$SubId' limit 1","EsName");
			}
		}
		elseif($EsType=="P")
		{
			//EsId Of Subject...
			$EsParent=get_val("select EsParent from CtTaughtSub where EsId='$SubId' limit 1","EsParent");
			if(!in_array($EsParent,$Arr_FinalSubs))
			{
				$Arr_FinalSubs[]=$EsParent;
				$Arr_FinalSubsName[]=get_val("select EsName from CtTaughtSub where EsId='$EsParent' limit 1","EsName");
			}
		}
		elseif($EsType=="E")
		{
			//EsId Of Subject...
			$EsParent1=get_val("select EsParent from CtTaughtSub where EsId='$SubId' limit 1","EsParent");
			$EsParent=get_val("select EsParent from CtTaughtSub where EsId='$EsParent1' limit 1","EsParent");
			if(!in_array($EsParent,$Arr_FinalSubs))
			{
				$Arr_FinalSubs[]=$EsParent;
				$Arr_FinalSubsName[]=get_val("select EsName from CtTaughtSub where EsId='$EsParent' limit 1","EsName");
			}
		}
	}?>
	<label>Subject</label>
	<select name="teaching_subject" id="teaching_subject" class="form-control input-sm" <?if($onclick!=''){?> onchange='<?echo $onclick;?>'<?}?> <?echo $disabled;?> >
		<option value="">Select</option>
		<?
		foreach($Arr_FinalSubs as $SKey => $SValue)
		{
		?>
		<option value="<? echo $SValue;?>" <? if($teaching_subject==$SValue) {?> Selected <?}?> ><? echo $Arr_FinalSubsName[$SKey];?></option>
		<?	
		}
		?>
	</select>
<?
}

//Paper Combo For Teacher Experience Summary...
function TeachingPaper($onclick)
{
	global $sel_branch, $EmId, $sel_acadsub, $teaching_subject, $teaching_paper;
	unset($Arr_ExamSub);
	unset($Arr_SubId);
	unset($Arr_FinalSubs);
	unset($Arr_FinalSubsName);
	unset($Arr_Ppr);
	unset($Arr_PprName);

	$sql1="select EsId from CtTaughtSub where EsEmId='$EmId' and EsStrId='$sel_branch'";
	$res1=fexecute($sql1);
	while($data1=farray_fetch($res1))
	{
		$Arr_ExamSub[]=$data1['EsId'];
	}
	
	$sql2="select ExmSubId from CtAcadSubAsgn where AcdSubId='$sel_acadsub' and ExmSubId in ( '" . implode($Arr_ExamSub, "', '") . "' )";
	$res2=fexecute($sql2);
	while($data2=farray_fetch($res2))
	{
		$Arr_SubId[]=$data2['ExmSubId'];
	}
	
	foreach($Arr_SubId as $key => $SubId)
	{
		$EsType=get_val("select EsType from CtTaughtSub where EsId='$SubId' limit 1","EsType");
		if($EsType=="P")
		{
			if(!in_array($SubId,$Arr_FinalSubs))
			{
				$Arr_FinalSubs[]=$SubId;
				$Arr_FinalSubsName[]=get_val("select EsName from CtTaughtSub where EsId='$SubId' limit 1","EsName");
			}
		}
		elseif($EsType=="E")
		{
			//EsId Of Subject...
			$EsParent=get_val("select EsParent from CtTaughtSub where EsId='$SubId' limit 1","EsParent");
			if(!in_array($EsParent,$Arr_FinalSubs))
			{
				$Arr_FinalSubs[]=$EsParent;
				$Arr_FinalSubsName[]=get_val("select EsName from CtTaughtSub where EsId='$EsParent' limit 1","EsName");
			}
		}
	}

	$sql3="select EsId, EsName from CtTaughtSub where EsEmId='$EmId' and EsStrId='$sel_branch' and EsParent='$teaching_subject' and EsType='P'";
	$res3=fexecute($sql3);
	while($data3=farray_fetch($res3))
	{
		$Arr_Ppr[]=$data3['EsId'];
		$Arr_PprName[]=$data3['EsName'];
	}
	
	$Arr_FinalSubs=array_intersect($Arr_FinalSubs,$Arr_Ppr);
	$Arr_FinalSubsName=array_intersect($Arr_FinalSubsName,$Arr_PprName);?>
	<label>Paper</label>
	<select name="teaching_paper" id="teaching_paper" class="form-control input-sm" <?if($onclick!=''){?> onchange='<?echo $onclick;?>'<?}?> <?echo $disabled;?> >
		<option value="">Select</option>
		<?
		foreach($Arr_FinalSubs as $SKey => $SValue)
		{
		?>
		<option value="<? echo $SValue;?>" <? if($teaching_paper==$SValue) {?> Selected <?}?> ><? echo $Arr_FinalSubsName[$SKey];?></option>
		<?	
		}

		if(empty($Arr_FinalSubs) and $teaching_subject!="")
		{
		?>
		<option value="NA" <? if($teaching_paper=="NA") {?> Selected <?}?>>Not Applicable</option>
		<?	
		}
		?>
	</select>
<?
}

function TeachingPart($onclick)
{
	global $sel_branch, $EmId, $sel_acadsub, $teaching_subject, $teaching_paper, $teaching_part;
	unset($Arr_ExamSub);
	unset($Arr_SubId);
	unset($Arr_FinalSubs);
	unset($Arr_FinalSubsName);
	unset($Arr_Part);
	unset($Arr_PartName);

	$sql1="select EsId from CtTaughtSub where EsEmId='$EmId' and EsStrId='$sel_branch'";
	$res1=fexecute($sql1);
	while($data1=farray_fetch($res1))
	{
		$Arr_ExamSub[]=$data1['EsId'];
	}
	
	$sql2="select ExmSubId from CtAcadSubAsgn where AcdSubId='$sel_acadsub' and ExmSubId in ( '" . implode($Arr_ExamSub, "', '") . "' )";
	$res2=fexecute($sql2);
	while($data2=farray_fetch($res2))
	{
		$Arr_SubId[]=$data2['ExmSubId'];
	}
	
	foreach($Arr_SubId as $key => $SubId)
	{
		$EsType=get_val("select EsType from CtTaughtSub where EsId='$SubId' limit 1","EsType");
		if($EsType=="E")
		{
			if(!in_array($SubId,$Arr_FinalSubs))
			{
				$Arr_FinalSubs[]=$SubId;
				$Arr_FinalSubsName[]=get_val("select EsName from CtTaughtSub where EsId='$SubId' limit 1","EsName");
			}
		}
	}

	$sql3="select EsId, EsName from CtTaughtSub where EsEmId='$EmId' and EsStrId='$sel_branch' and EsParent='$teaching_paper' and EsType='E'";
	$res3=fexecute($sql3);
	while($data3=farray_fetch($res3))
	{
		$Arr_Part[]=$data3['EsId'];
		$Arr_PartName[]=$data3['EsName'];
	}
	
	$Arr_FinalSubs=array_intersect($Arr_FinalSubs,$Arr_Part);
	$Arr_FinalSubsName=array_intersect($Arr_FinalSubsName,$Arr_PartName);
?>
	<label>Part</label>
	<select name="teaching_part" id="teaching_part" class="form-control input-sm" <?if($onclick!=''){?> onchange='<?echo $onclick;?>'<?}?> <?echo $disabled;?> >
		<option value="">Select</option>
		<?
		foreach($Arr_FinalSubs as $SKey => $SValue)
		{
		?>
		<option value="<? echo $SValue;?>" <? if($teaching_part==$SValue) {?> Selected <?}?> ><? echo $Arr_FinalSubsName[$SKey];?></option>
		<?	
		}

		if(empty($Arr_FinalSubs) and $teaching_paper!="")
		{
		?>
		<option value="NA" <? if($teaching_part=="NA") {?> Selected <?}?>>Not Applicable</option>
		<?	
		}
		?>
	</select>
<?
}

function sel_intrviw_comit($refresh,$required,$m_bootstrap_css,$disabled,$condition,$onclick,$label,$name,$value){ global $$value;?>
	<label><?echo $label;?></label>
<?
	$sql_s="select MemberId, MemberPost from CtIntrviwPanelMaster where Status='1' $condition";
	sel_property($name,$sql_s,"MemberId","MemberPost",$$value,$refresh,$required,$size,$m_bootstrap_css,$disabled,$onclick);
}
//Code for College Marks Entry (R77) User 01-08-2024 
$SqlMeChildEsId="select MeChildEsId from MarksEntryUser where MeLoginId='$login_id' and MeStat = '1' and MeEsId = $sel_subject";
$ResMeChildEsId=fexecute($SqlMeChildEsId);
while($GetMeChildEsId=farray_fetch($ResMeChildEsId))
{
	$arr_MeChildEsId[]	= $GetMeChildEsId['MeChildEsId'];
}
//
function SelectPart($refresh,$required,$size,$m_bootstrap_css,$disabled,$condition,$onclick,$compl)
{
	global $SelPart, $sel_subject,$is_checkR77,$pageName,$login_id,$arr_MeChildEsId;
	?><label>Part</label><? if($compl=='1'){?><span style="color:red;font-weight:bold;"> *</span><? }
	//Code for College Marks Entry (R77) User 01-08-2024 
	$simple_array = explode('|', implode('', $arr_MeChildEsId));
	$childesid_arr = array_values(array_unique(array_filter($simple_array)));

	if($is_checkR77 == 1 && $pageName == 'ClgStudMarksSave.php'){
		$SqlExamSub="select EsId, (select CdDesc from codes where CdType='part' and CdCode=EsThPr limit 1) as Name from ExamSub where EsParent='$sel_subject' and EsType='E' and EntryStat='1' and EsId IN ( '" . implode($childesid_arr, "', '") . "' ) $condition";
	}else{
		$SqlExamSub="select EsId, (select CdDesc from codes where CdType='part' and CdCode=EsThPr limit 1) as Name from ExamSub where EsParent='$sel_subject' and EsType='E' and EntryStat='1' $condition";
	}
	
	sel_property("SelPart",$SqlExamSub,"EsId","Name",$SelPart,$refresh,$required,$size,$m_bootstrap_css,$disabled,$onclick);
}

function SelectHead($refresh,$required,$size,$m_bootstrap_css,$disabled,$condition,$onclick,$compl)
{
	global $SelHead, $SelPart, $sel_subject,$is_checkR77,$pageName,$login_id,$arr_MeChildEsId;
	?><label>Head</label><? if($compl=='1'){?><span style="color:red;font-weight:bold;"> *</span><? }

	//Code for College Marks Entry (R77) User 01-08-2024 
	$simple_array = explode('|', implode('', $arr_MeChildEsId));
	$childesid_arr = array_values(array_unique(array_filter($simple_array)));

	if($is_checkR77 == 1 && $pageName == 'ClgStudMarksSave.php'){
		$SqlExamSub="select EsId, (select CdDesc from codes where CdType='EHIH' and CdCode=EsThPr limit 1) as Name from ExamSub where EsParent='$SelPart' and EsType='H' and EntryStat='1' and EsId IN ( '" . implode($childesid_arr, "', '") . "' ) $condition";
	}else{
		$SqlExamSub="select EsId, (select CdDesc from codes where CdType='EHIH' and CdCode=EsThPr limit 1) as Name from ExamSub where EsParent='$SelPart' and EsType='H' and EntryStat='1' $condition";
	}
	
	sel_property("SelHead",$SqlExamSub,"EsId","Name",$SelHead,$refresh,$required,$size,$m_bootstrap_css,$disabled,$onclick);
}

function SelectPaper($refresh,$required,$size,$m_bootstrap_css,$disabled,$condition,$onclick,$compl)
{
	global $SelPaper, $SelHead, $SelPart, $sel_subject;
	?><label>Paper</label><? if($compl=='1'){?><span style="color:red;font-weight:bold;"> *</span><? }
	$SqlExamSub="select EsId, EsName from ExamSub where EsParent='$SelHead' and EsType='P' and EntryStat='1' $condition";
	sel_property("SelPaper",$SqlExamSub,"EsId","EsName",$SelPaper,$refresh,$required,$size,$m_bootstrap_css,$disabled,$onclick);
}

function SelectSection($refresh,$required,$size,$m_bootstrap_css,$disabled,$condition,$onclick,$compl)
{
	global $SelSection, $SelPaper, $SelHead, $SelPart, $sel_subject,$arr_MeChildEsId,$is_checkR77,$pageName;
	?><label>Section</label><? if($compl=='1'){?><span style="color:red;font-weight:bold;"> *</span><? }
	//Code for College Marks Entry (R77) User 01-08-2024 
	$simple_array = explode('|', implode('', $arr_MeChildEsId));
	$childesid_arr = array_values(array_unique(array_filter($simple_array)));

	if($is_checkR77 == 1 && $pageName == 'ClgStudMarksSave.php'){
		$SqlExamSub="select EsId, EsName from ExamSub where EsParent='$SelPaper' and EsType='Sx' and EntryStat='1' and EsId IN ( '" . implode($childesid_arr, "', '") . "' ) $condition";
	}else{
		$SqlExamSub="select EsId, EsName from ExamSub where EsParent='$SelPaper' and EsType='Sx' and EntryStat='1' $condition";
	}
	sel_property("SelSection",$SqlExamSub,"EsId","EsName",$SelSection,$refresh,$required,$size,$m_bootstrap_css,$disabled,$onclick);
}

function SelectSubSection($refresh,$required,$size,$m_bootstrap_css,$disabled,$condition,$onclick,$compl)
{
	global $SelSubSection, $SelSection, $SelPaper, $SelHead, $SelPart, $sel_subject;
	?><label>Sub Section</label><? if($compl=='1'){?><span style="color:red;font-weight:bold;"> *</span><? }
	$SqlExamSub="select EsId, EsName from ExamSub where EsParent='$SelSection' and EsType='Sbx' and EntryStat='1' $condition";
	sel_property("SelSubSection",$SqlExamSub,"EsId","EsName",$SelSubSection,$refresh,$required,$size,$m_bootstrap_css,$disabled,$onclick);
}

function FeesType($refresh,$required,$size,$m_bootstrap_css,$disabled,$condition,$onclick)
{
	global $fees_type?>
	<label>Fees Type</label>
	<select name="fees_type" id="fees_type" class="form-control input-sm" onchange='<? echo $onclick;?>;'>
		<option value="">Select</option>
		<option value="EL" <?if($fees_type=="EL"){echo "selected";}?>>Semester Level</option>
		<option value="SL" <?if($fees_type=="SL"){echo "selected";}?>>Subject Level</option>
		<option value="PL" <?if($fees_type=="CL"){echo "selected";}?>>Paper Level </option>
		<option value="CL" <?if($fees_type=="CL"){echo "selected";}?>>Subject Count wise Level </option>
		<option value="RL" <?if($fees_type=="CL"){echo "selected";}?>>Revaluation Level </option>
		
	</select><?
}
function StudentType($refresh,$required,$size,$m_bootstrap_css,$disabled,$condition,$onclick)
{ global $stu_type;?>
	<label>Student Type</label>
	<select name="stu_type" id="stu_type" class="form-control input-sm" onchange='<? echo $onclick;?>;'>
		<option value="">Select</option>
		<option value="R" <?if($stu_type=="R"){echo "selected";}?>>Regular/Fresh</option>
		<option value="X" <?if($stu_type=="X"){echo "selected";}?>>Repeater</option>
	</select><?
}

function FuncHrs($refresh,$required,$m_bootstrap_css,$disabled,$condition,$onclick,$label,$name,$value){
	global $$value;
	if($label!=""){
		?><label><?echo $label;?></label><?
	}
?>
	<select name="<?=$name;?>" id="<?=$name;?>" class="<?=$m_bootstrap_css;?>" <? echo $disabled;?> <? if($required=="1"){?> required="required" <?}?> <?if($refresh==1){ if(empty($onclick)){?>onchange='form.submit()'<?}else{ ?> onchange='<? echo $onclick;?>;'<?} } ?> >
		<option value="">Hours</option>
		<?  
			for($i=1; $i<=12; $i++)
			{
				if($i<10){
					$a='0'.$i;
				}
				else{
					$a=$i;
				}
		 ?>
				<option value="<?=$a;?>"<?if($$value == $a) {?> selected <?}?>><?=$a;?></option>
		<? 	} ?>
	</select>
<?
}

function FuncMins($refresh,$required,$m_bootstrap_css,$disabled,$condition,$onclick,$label,$name,$value){
	global $$value;
	if($label!=""){
		?><label><?echo $label;?></label><?
	}
?>
	<select name="<?=$name;?>" id="<?=$name;?>" class="<?=$m_bootstrap_css;?>" <? echo $disabled;?> <? if($required=="1"){?> required="required" <?}?> <?if($refresh==1){ if(empty($onclick)){?>onchange='form.submit()'<?}else{ ?> onchange='<? echo $onclick;?>;'<?} } ?> >
		<option value="">Minutes</option>
		<?  
			for($i=1; $i<60; $i++)
			{
				if($i%15==0){
					if($i<10){
						$a='0'.$i;
					}
					else{
						$a=$i;
					}
		 ?>
					<option value="<?=$a;?>"<?if($$value == $a) {?> selected <?}?>><?=$a;?></option>
		<? 	
				}
			} ?>
	</select>
<?
}

function FuncAmPm($refresh,$required,$m_bootstrap_css,$disabled,$condition,$onclick,$label,$name,$value)
{ global $$value;?>
	<select name="<?=$name;?>" id="<?=$name;?>" class="<?=$m_bootstrap_css;?>" onchange='<? echo $onclick;?>;'>
		<option value="">AM / PM</option>
		<option value="AM" <?if($$value=="R"){echo "selected";}?>>AM</option>
		<option value="PM" <?if($$value=="X"){echo "selected";}?>>PM</option>
	</select><?
}

Function SelectTime($refresh,$required,$m_bootstrap_css,$style,$disabled,$condition,$onclick,$label,$name,$value,$id)
{
	global $$value;
	unset($ArrHrs);
	unset($ArrMins);
	unset($ArrAmPm);
	if(empty($id)){ $id=$name;}
	//Hours Array...
	//for($i=1; $i<=12; $i++) { if($i<10){ $ArrHrs[]='0'.$i; } else{ $ArrHrs[]=$i; } }
	$ArrHrs=['12','01','02','03','04','05','06','07','08','09','10','11'];
	//Minutes Array...
	for($i=0; $i<60; $i) { if($i<10){ $ArrMins[]='0'.$i; } else{ $ArrMins[]=$i; } $i=$i+15; }
	$ArrAmPm=['AM','PM'];
	
	foreach($ArrAmPm as $Key1 => $AmPm)
	{
		foreach($ArrHrs as $Key2 => $Hrs)
		{
			foreach($ArrMins as $Key3 => $Mins)
			{
				$ArrTime[]=$Hrs.":".$Mins." ".$AmPm;
			}
		}
	}
	
	if($label!=""){ ?><label><?echo $label;?></label><? }
?>
	<select name="<?=$name;?>" id="<?=$id;?>" class="<?=$m_bootstrap_css;?>" <? echo $disabled;?> <? if($required=="1"){?> required="required" <?}?> <?if($refresh==1){ if(empty($onclick)){?>onchange='form.submit()'<?}else{ ?> onchange='<? echo $onclick;?>;'<?} } if($style=="1"){ ?> style="width:70%; height:20px;" <?}?> >
		<option value="">Select</option>
<?
	
	foreach($ArrTime as $Time)
	{
	?>
		<option value="<?=$Time;?>"<?if($$value == $Time) {?> selected <?}?>><?=$Time;?></option>
	<?
	}
?>
	</select>
<?
}

function select_reval_types($refresh,$required,$size,$m_bootstrap_css,$disabled,$condition,$onclick,$label,$Name,$Value){ ?>
	<? if($label!='') {?><label><? echo $label; ?></label><? } ?>
	<? global $$Value;
	sel_property($Name,"select CdId, CdDesc from codes where CdType='REVAL' $condition order by CdSeq","CdId","CdDesc",$$Value,$refresh,$required,$size,$m_bootstrap_css,$disabled,$onclick);
}

function select_exmfeelvl($condition,$refresh,$required,$size,$m_bootstrap_css,$disabled,$name,$onclick,$compl){ ?>
	<label>Fees Level <?if($compl=="1"){?><span style="color:red">*</span><?}?></label>
    <?
	global $$name;
	$sql="select CdId, CdDesc from codes where CdType='FEELVL'";
	sel_property($name,$sql,"CdId","CdDesc",$$name,$refresh,$required,$size,$m_bootstrap_css,$disabled,$onclick);
}

function SelectMasterLevel($refresh,$required,$size,$m_bootstrap_css,$disabled,$condition,$onclick,$label,$Name,$Value){ ?>
	<label><? if($label!='') {?><? echo $label; ?><? } else { echo "Level"; }?><span style="color:red"> *</span></label>
	<? global $$Value;
	sel_property($Name,"select CdId, CdDesc from codes where CdType='LvlMaster' $condition order by CdSeq","CdId","CdDesc",$$Value,$refresh,$required,$size,$m_bootstrap_css,$disabled,$onclick);
}

function SelectNotificationFor ($refresh,$required,$size,$m_bootstrap_css,$disabled,$condition,$onclick,$label,$Name,$Value){ ?>
	<label><? if($label!='') {?><? echo $label; ?><? } else { echo "Notification For"; }?></label>
	<? 
	if ($required == '1') { ?> <strong style="color:red;">*</strong> <?php }
	global $$Value;
	sel_property($Name,"select CdId, CdDesc from codes where CdType='NOT_FOR' $condition order by CdSeq","CdId","CdDesc",$$Value,$refresh,$required,$size,$m_bootstrap_css,$disabled,$onclick);
}

function SelectCtOfDtType($refresh,$required,$size,$m_bootstrap_css,$disabled,$condition,$onclick,$label,$Name,$Value){ ?>
	<label><? if($label!='') {?><? echo $label; ?><? } else { echo "Level"; }?></label>
	<? global $$Value;
	sel_property($Name,"select CdId, CdDesc from codes where CdType='CtOfDt' $condition order by CdSeq","CdId","CdDesc",$$Value,$refresh,$required,$size,$m_bootstrap_css,$disabled,$onclick);
}

// Teacher Profile Mode of Transfer For Relieve / Promotion...
function select_tansfermode($condition,$refresh,$required,$size,$m_bootstrap_css,$disabled,$name,$onclick,$compl){ ?>
	<label>Mode of Transfer<?if($compl=="1"){?><span style="color:red">*</span><?}?></label>
    <?
	global $$name;
	$sql="select CdId, CdDesc from codes where CdType='RelProType'";
	sel_property($name,$sql,"CdId","CdDesc",$$name,$refresh,$required,$size,$m_bootstrap_css,$disabled,$onclick);
}

function select_promotype($condition,$refresh,$required,$size,$m_bootstrap_css,$disabled,$name,$onclick,$compl){ ?>
	<label>Type of Transfer<?if($compl=="1"){?><span style="color:red">*</span><?}?></label>
    <?
	global $$name;
	$sql="select CdId, CdDesc from codes where CdType='PROMOTYP'";
	sel_property($name,$sql,"CdId","CdDesc",$$name,$refresh,$required,$size,$m_bootstrap_css,$disabled,$onclick);
}

function select_orientation($condition,$refresh,$required,$size,$m_bootstrap_css,$disabled,$name,$onclick,$compl){ ?>
	<label>Select Orientation<?if($compl=="1"){?><span style="color:red">*</span><?}?></label>
    <?
	global $$name;
	$sql="select CdId, CdDesc from codes where CdType='ORIEN'";
	sel_property($name,$sql,"CdId","CdDesc",$$name,$refresh,$required,$size,$m_bootstrap_css,$disabled,$onclick);
}

function select_marksheet($condition,$refresh,$required,$size,$m_bootstrap_css,$disabled,$name,$onclick,$compl){ ?>
	<label>Select Marksheet<?if($compl=="1"){?><span style="color:red">*</span><?}?></label>
    <?
	global $$name;
	$sql="select MarkSheetId, MarkSheetName from MarkSheetMaster where MarkSheetStat='1' $condition";
	sel_property($name,$sql,"MarkSheetId","MarkSheetName",$$name,$refresh,$required,$size,$m_bootstrap_css,$disabled,$onclick);
}
function select_Hallticket($condition,$refresh,$required,$size,$m_bootstrap_css,$disabled,$name,$onclick,$compl){ ?>
	<label>Select HallTicket<?if($compl=="1"){?><span style="color:red">*</span><?}?></label>
    <?
	global $$name;
	$sql="select HallticketId, HallticketName from HallticketMaster where HallticketStat='1'";
	sel_property($name,$sql,"HallticketId","HallticketName",$$name,$refresh,$required,$size,$m_bootstrap_css,$disabled,$onclick);
}
function SelectAuthMeetType($condition,$refresh,$required,$size,$m_bootstrap_css,$disabled,$name,$onclick,$compl,$label){ 

?>
	<? if($label==''){ ?><label>Meeting Type<?}elseif($label!=''){ ?><label> <?echo $label;} if($compl=="1"){?><span style="color:red">*</span><?}?></label>
    <?
	global $$name;
	$sql="select CdId, CdDesc from codes where CdType='MEET_TYP' $condition order by CdSeq";
	sel_property($name,$sql,"CdId","CdDesc",$$name,$refresh,$required,$size,$m_bootstrap_css,$disabled,$onclick);
}

function SelectBosFac($condition,$refresh,$required,$size,$m_bootstrap_css,$disabled,$name,$onclick,$compl,$label){ ?>
	<? if($label==''){ ?><label>BOS / Faculty Name<?}elseif($label!=''){ ?><label> <?echo $label;}if($compl=="1"){?><span style="color:red"> *</span><?}?></label>
    <?
	global $$name;
	$BosFacId=get_val("select BosFacId from BosFacMaster where BosFacStat='1' and EntryStat='E' $condition limit 1","BosFacId");
	$sql="select BosFacChId, BosFacName from BosFacChild where BosFacId='$BosFacId'";
	sel_property($name,$sql,"BosFacChId","BosFacName",$$name,$refresh,$required,$size,$m_bootstrap_css,$disabled,$onclick);
}
function SelectRoute($condition,$refresh,$required,$size,$m_bootstrap_css,$disabled,$name,$onclick,$compl,$label){ ?>
	<? if($label==''){ ?><label>Route Name<?}elseif($label!=''){ ?><label> <?echo $label;}if($compl=="1"){?><span style="color:red">*</span><?}?></label>
    <?
	global $$name;
	//$RouteId=get_val("select RouteId from RouteMaster where RouteStat='1' and EntryStat='E' $condition limit 1","RouteId");
	$sql="select RouteId, RouteName from RouteMaster where  RouteStat='1' and EntryStat='E' $condition";
	sel_property($name,$sql,"RouteId","RouteName",$$name,$refresh,$required,$size,$m_bootstrap_css,$disabled,$onclick);
}


function SelectBosFacAgenda($condition,$refresh,$required,$size,$m_bootstrap_css,$disabled,$name,$onclick,$compl,$label){ ?>
	<label><?echo $label;?> <?if($compl=="1"){?><span style="color:red">*</span><?}?></label>
    <?
	global $$name;
	$sql="select AgendaId, AgendaTitle from BosFacAgenda where AgendaStat='1' and EntryStat='E' $condition";
	sel_property($name,$sql,"AgendaId","AgendaTitle",$$name,$refresh,$required,$size,$m_bootstrap_css,$disabled,$onclick);
}

function SelectLic($condition,$refresh,$required,$size,$m_bootstrap_css,$disabled,$name,$onclick,$compl){ ?>
	<label>LIC / Impact Assessment Name<?if($compl=="1"){?><span style="color:red">*</span><?}?></label>
    <?
	global $$name;
	$LicId=get_val("select LicId from LicMaster where LicStat='1' and EntryStat='E' $condition limit 1","LicId");
	$sql="select LicChId, LicName from LicChild where LicId='$LicId'";
	sel_property($name,$sql,"LicChId","LicName",$$name,$refresh,$required,$size,$m_bootstrap_css,$disabled,$onclick);
}

function SelectMemberType($condition,$refresh,$required,$size,$m_bootstrap_css,$disabled,$name,$onclick,$compl,$label){ 
	if($label=='1')
	{
?>
	<label>Member Type<?if($compl=="1"){?><span style="color:red">*</span><?}?></label>
<?		
	}
	global $$name;
	$sql="select CdId, CdDesc from codes where CdType='MEMB_TYP' order by CdSeq";
	sel_property($name,$sql,"CdId","CdDesc",$$name,$refresh,$required,$size,$m_bootstrap_css,$disabled,$onclick);
}

function SelectEmTotLevel($condition,$refresh,$required,$size,$m_bootstrap_css,$disabled,$name,$onclick,$compl){
?>
	<label>Totalling Level<?if($compl=="1"){?><span style="color:red">*</span><?}?></label>
<?		
	global $$name;
	$sql="select CdId, CdDesc from codes where CdType='EmTotLvl' order by CdSeq";
	sel_property($name,$sql,"CdId","CdDesc",$$name,$refresh,$required,$size,$m_bootstrap_css,$disabled,$onclick);
}

function SelectAtnd($condition,$refresh,$required,$size,$m_bootstrap_css,$disabled,$name,$value,$onclick,$compl)
{		
	global $$value;
	$sql="select CdId, CdDesc from codes where CdType='Exm_Atnd' order by CdSeq";
	sel_property($name,$sql,"CdId","CdDesc",$$value,$refresh,$required,$size,$m_bootstrap_css,$disabled,$onclick);
}

function SelectCodes($condition,$refresh,$m_bootstrap_css,$name,$onclick,$compl,$label,$CdType,$disabled,$multicheckbox,$CustomComboVal,$size)
{?>
	<?if($label!=''){?><label><? echo $label; ?><?if($compl=="1"){?><span style="color:red"> *</span><?}?></label><?}?>
<?		
	global $$name;
	if(empty($CustomComboVal))
	{
		$CustomComboVal='CdId';
	}
  
    $sql="select $CustomComboVal,CdDesc from codes where CdType='$CdType' $condition order by CdSeq";
	sel_property($name,$sql,$CustomComboVal,"CdDesc",$$name,$refresh,$required,$size,$m_bootstrap_css,$disabled,$onclick,$AllId,$AllLabel,$multicheckbox,$selectAllActive);
}

function SelectCategory($condition,$refresh,$m_bootstrap_css,$disabled,$onclick,$name,$label,$StudCate,$AdmCate)
{
	if($label!=''){ ?> <label><? echo $label; ?> </label> <? }
	global $$name;
	$StudCateCon="";
	if($StudCateCon!=""){ $StudCateCon="and IsStuCate='1'"; }
	$AdmCateCon="";
	if($AdmCateCon!=""){ $AdmCateCon="and IsAdmCate='1'"; }
	$SqlCtCatMaster="select CatId, CatName from CtCatMaster where CatType='1' $StudCateCon $AdmCateCon and IsActive='1' $condition order by CatSeq";
	sel_property($name,$SqlCtCatMaster,"CatId","CatName",$$name,$refresh,$required,$size,$m_bootstrap_css,$disabled,$onclick);
}

function SelectSubCategory($condition,$refresh,$m_bootstrap_css,$disabled,$onclick,$name,$label,$StudCate,$AdmCate,$PCatId)
{
	if($label!=''){ ?> <label><? echo $label; ?> </label> <? }
	global $$name;
	$StudCateCon="";
	if($StudCateCon!=""){ $StudCateCon="and IsStuCate='1'"; }
	$AdmCateCon="";
	if($AdmCateCon!=""){ $AdmCateCon="and IsAdmCate='1'"; }
	$SqlCtCatMaster="select CatId, CatName from CtCatMaster where PCatId='$PCatId' and CatType='2' $StudCateCon $AdmCateCon and IsActive='1' order by CatSeq";
	sel_property($name,$SqlCtCatMaster,"CatId","CatName",$$name,$refresh,$required,$size,$m_bootstrap_css,$disabled,$onclick);
}

function SelectCaste($condition,$refresh,$m_bootstrap_css,$disabled,$onclick,$name,$label)
{
	if($label!=''){ ?> <label><? echo $label; ?> </label> <? }
	global $$name;
	$SqlCasteMaster="select CasteId, CasteName from CasteMaster where CasteStat='1' $condition order by CasteName";
	sel_property($name,$SqlCasteMaster,"CasteId","CasteName",$$name,$refresh,$required,$size,$m_bootstrap_css,$disabled,$onclick);
}

function SelectCetType($condition,$refresh,$m_bootstrap_css,$name,$onclick,$compl,$label){
?>
	<?if($label!=''){?><label><? echo $label; ?><?if($compl=="1"){?><span style="color:red">*</span><?}?></label><?}?>
<?		
	global $$name;
	$sql="select EntName,EntId from `CtEntranceExm` where ParentEntId='0' and $condition";
	sel_property($name,$sql,"EntId","EntName",$$name,$refresh,$required,$size,$m_bootstrap_css,$disabled,$onclick);
}

function SelectMenu($refresh,$required,$size,$m_bootstrap_css,$name,$disabled,$condition,$onclick,$compl){ ?>
<label class="control-label" for="textinput">Parent Menu<?if($compl==""){?><span style="color:red">*</span><?}?></label>
<? global $$name;

$sql="select menu_caption, menu_id from menu ".$condition;

sel_property($name,$sql,"menu_id","menu_caption",$$name,$refresh,$required,$size,"form-control input-sm",$disabled,$onclick);
} 
 
function CapRounds($condition,$refresh,$m_bootstrap_css,$name,$onclick,$compl,$label,$CdType,$disabled,$CapRounds)
{
    ?>
    <label><? echo $label; ?><span style="color:red">*</span></label>
    <select name="<? echo $name; ?>" id="<? echo $name; ?>" class="form-control input-sm" <?if($refresh==1){ if(empty($onclick)){?>onchange='form.submit()'<?}else{ ?> onchange='<? echo $onclick;?>;'<?} } ?> >
        <option value="">Select</option>
        <?
        for($i=1; $i<=$CapRounds; $i++)
        {
            ?>
            <option value="<? echo $i; ?>">Cap Round - <? echo $i; ?></option>
            <?
        }
        ?>
    </select>
    <?
}

function SelectBoardUniversity($condition,$refresh,$m_bootstrap_css,$name,$onclick,$compl,$label,$disabled)
{
	if($label!='')
	{
		?>
		<label><?php echo $label; ?>
		<?php if($compl=="1"){?><span style="color:red">*</span><?php } ?>
		</label>
		<?php 
	}
	if (PARAM_CONFIG_MODE == 'SSUHS') 
	{
		$sql = "SELECT `UnivBoardId`, CONCAT ( (SELECT StateName FROM CtState WHERE StateId=`UnivBoardState`), ' - ', `UnivBoardName` ) AS UnivBoardName FROM `UnivBoardMaster`
		order by UnivBoardState";
	}
	else 
	{
		$sql="SELECT `UnivBoardId`, `UnivBoardName` FROM `UnivBoardMaster` where UnivBoardStat='1' $condition order by UnivBoardSeq";
	}
	global $$name;
	
	sel_property($name,$sql,"UnivBoardId","UnivBoardName",$$name,$refresh,$required,$size,$m_bootstrap_css,$disabled,$onclick);
}

function SelectUser($condition,$refresh,$m_bootstrap_css,$name,$onclick,$compl,$label,$disabled){
?>
	<?if($label!=''){?><label><? echo $label; ?><?if($compl=="1"){?><span style="color:red">*</span><?}?></label><?}?>
<?		
	global $$name;
	$sql="SELECT concat(a.Fname,' ',a.Mname,' ',a.Lname) as UserFullName, concat(a.Id,'-',b.login_id) as UserId FROM `CtUserInfo` as a inner join CtLogin as b on a.UsrName=b.uname where a.IsActive='1' $condition";
	sel_property($name,$sql,"UserId","UserFullName",$$name,$refresh,$required,$size,$m_bootstrap_css,$disabled,$onclick);
}

function SelectFeesHead($condition,$refresh,$m_bootstrap_css,$name,$onclick,$compl,$label,$disabled,$HeadFor){
	?>
		<?if($label!=''){?><label><? echo $label; ?><?if($compl=="1"){?><span style="color:red">*</span><?}?></label><?}?>
	<?		
		global $$name;
		$sql="select HeadName, HeadId FROM `ExamFeesHead` where HeadStat='1' and EntryStat='E' and  HeadFormType like '%$HeadFor%' $condition";
		sel_property($name,$sql,"HeadId","HeadName",$$name,$refresh,$required,$size,$m_bootstrap_css,$disabled,$onclick);
	}
	
function SelectMarkCaptSchema($condition,$refresh,$m_bootstrap_css,$name,$onclick,$compl,$label,$disabled){
?>
	<?if($label!=''){?><label><? echo $label; ?><?if($compl=="1"){?><span style="color:red">*</span><?}?></label><?}?>
<?		
	global $$name;
	$sql="SELECT MCaptSchmId, MCaptSchmName FROM `MarkCaptSchmMaster` where MCaptSchmStat='1' and EntryStat='E' $condition";
	sel_property($name,$sql,"MCaptSchmId","MCaptSchmName",$$name,$refresh,$required,$size,$m_bootstrap_css,$disabled,$onclick);
}

function SelectMarkCaptQualification($condition,$refresh,$m_bootstrap_css,$name,$onclick,$compl,$label,$disabled){
?>
	<?if($label!=''){?><label><? echo $label; ?><?if($compl=="1"){?><span style="color:red">*</span><?}?></label><?}?>
<?		
	global $$name;
	$sql="SELECT QualId, QualName FROM `MarkCaptQualMaster` where QualStat='1' and EntryStat='E' $condition";
	sel_property($name,$sql,"QualId","QualName",$$name,$refresh,$required,$size,$m_bootstrap_css,$disabled,$onclick);
}

function SelectMarkCaptExam($condition,$refresh,$m_bootstrap_css,$name,$onclick,$compl,$label,$disabled){
?>
	<?if($label!=''){?><label><? echo $label; ?><?if($compl=="1"){?><span style="color:red">*</span><?}?></label><?}?>
<?		
	global $$name;
	$sql="SELECT ExmId, ExmName FROM `MarkCaptExmMaster` where ExmStat='1' and EntryStat='E' $condition";
	sel_property($name,$sql,"ExmId","ExmName",$$name,$refresh,$required,$size,$m_bootstrap_css,$disabled,$onclick);
}

function SelectMarkCaptSub($condition,$refresh,$m_bootstrap_css,$name,$onclick,$compl,$label,$disabled){
?>
	<?if($label!=''){?><label><? echo $label; ?><?if($compl=="1"){?><span style="color:red">*</span><?}?></label><?}?>
<?		
	global $$name;
	$sql="SELECT SubId, SubName FROM `MarkCaptSubMaster` where SubStat='1' and EntryStat='E' $condition";
	sel_property($name,$sql,"SubId","SubName",$$name,$refresh,$required,$size,$m_bootstrap_css,$disabled,$onclick);
}

function select_ExamDate($refresh,$required,$size,$m_bootstrap_css,$disabled,$condition,$label,$onclick,$compl,$multicheckbox)
{
	if(!empty($label)){ echo "<label>".$label."</label>";}else{?><label>Exam Date</label><?}
	 if($compl=='1'){?><span style="color: red"> *</span><? }
	global $sel_role; 
	$sql="select sr_no,  DATE_FORMAT(date_of_exam,'%d-%m-%Y') as date_of_exam  from CtDateMaster $condition";
	sel_property("sel_exam_date",$sql,"sr_no","date_of_exam",$sel_role,$refresh,$required,$size,$m_bootstrap_css,$disabled,$onclick,$AllId,$AllLabel,$multicheckbox,$selectAllActive);
}

function select_BundleNo($refresh,$required,$size,$m_bootstrap_css,$disabled,$condition,$label,$onclick,$compl,$multicheckbox)
{
	if(!empty($label)){ echo "<label>".$label."</label>";}else{?><label>Bundle No.</label><?}
	if($compl=='1'){?><span style="color: red"> *</span><? }
	global $sel_role; 
	$sql="select BundleNo from BundleMaster where BundleStat='1' and EntryStat='1' $condition";
	sel_property("sel_bundleno",$sql,"BundleNo","BundleNo",$sel_role,$refresh,$required,$size,$m_bootstrap_css,$disabled,$onclick,$AllId,$AllLabel,$multicheckbox,$selectAllActive);
}

function SelectModCrit($condition,$refresh,$required,$size,$m_bootstrap_css,$disabled,$name,$onclick,$compl){ ?>
	<label>Moderation Criteria<?if($compl=="1"){?><span style="color:red">*</span><?}?></label>
    <?
	global $$name;
	//$ModCriId=get_val("select ModCriId from ModCriteriaMaster where ModCriStat='1' and EntryStat='E' $condition limit 1","ModCriId");
	 $sql="select ModCriId, ModCriName from ModCriteriaMaster where ModCriStat='1' and EntryStat='E' $condition";
	sel_property($name,$sql,"ModCriId","ModCriName",$$name,$refresh,$required,$size,$m_bootstrap_css,$disabled,$onclick);
}

function SelectModCritVal($condition,$refresh,$required,$size,$m_bootstrap_css,$disabled,$name,$onclick,$compl){ ?>
	<label>Criteria<?if($compl=="1"){?><span style="color:red">*</span><?}?></label>
    <?
	global $$name;
	$sql="select ModChildId, concat (ModFromValue, ' - ' ,ModToValue) as criteria from ModCriteriaChild where ModChildStat='1' and EntryStat='E' $condition";
	sel_property($name,$sql,"ModChildId","criteria",$$name,$refresh,$required,$size,$m_bootstrap_css,$disabled,$onclick);
}

function SelectEvalCrit($condition,$refresh,$m_bootstrap_css,$name,$onclick,$compl,$label,$disabled,$multicheckbox)
{
	if($label!=''){?><label><? echo $label; ?><?if($compl=="1"){?><span style="color:red"> *</span><?}?></label><?}
	sel_property("EmVal","SELECT EvalCritName,EvalCritId FROM `EvalCritMaster` where EvalCritStat='1' order by EvalCritOrder asc","EvalCritId","EvalCritName",$EmVal,$refresh,$required,$size,"form-control input-sm",$disabled,$onclick);
}

function select_ExamTimeDate($refresh,$required,$size,$m_bootstrap_css,$disabled,$condition,$label,$onclick,$compl,$multicheckbox)
{
	if(!empty($label)){ echo "<label>".$label."</label>";}else{?><label>Exam Date</label><?}
	if($compl=='1'){?><span style="color: red"> *</span><? }
	global $sel_role; 
	///$sql="select sr_no,  DATE_FORMAT(date_of_exam,'%d-%m-%Y') as date_of_exam  from CtDateMaster $condition";
	$sql="select distinct(ExmDate), DATE_FORMAT(ExmDate,'%d-%m-%Y') as date_of_exam from CtExmTimeMaster $condition";
	sel_property("sel_exam_date",$sql,"ExmDate","date_of_exam",$sel_role,$refresh,$required,$size,$m_bootstrap_css,$disabled,$onclick,$AllId,$AllLabel,$multicheckbox,$selectAllActive);
}

function SelectAdmModeType($condition,$refresh,$m_bootstrap_css,$name,$onclick,$compl,$label){
?>
<? if($label!=''){?><label><? echo $label; ?><?if($compl=="1"){?><span style="color:red"> *</span><?}?></label><?}?>
<?	
	global $$name;
	$sql="select AdmModeName, AdmModeId from `AdmModeConfig` where AdmModeStat='1' $condition";
	sel_property($name,$sql,"AdmModeId","AdmModeName",$$name,$refresh,$required,$size,$m_bootstrap_css,$disabled,$onclick);
}

function SelectPreAdmWrkFlw($condition,$refresh,$m_bootstrap_css,$name,$onclick,$compl,$label,$CdType,$disabled,$multicheckbox)
{?>
	<?if($label!=''){?><label><? echo $label; ?><?if($compl=="1"){?><span style="color:red"> *</span><?}?></label><?}?>
<?		
	global $$name;
    $sql="select PreAdmWrkFlwId, PreAdmWrkFlwName from PreAdmWrkFlwMaster where PreAdmWrkFlwStat='1' $condition order by PreAdmWrkFlwOrder";
	sel_property($name,$sql,"PreAdmWrkFlwId","PreAdmWrkFlwName",$$name,$refresh,$required,$size,$m_bootstrap_css,$disabled,$onclick,$AllId,$AllLabel,$multicheckbox,$selectAllActive);
}

function SelectPreAdmCapConfig($condition,$refresh,$m_bootstrap_css,$name,$onclick,$compl,$label,$disabled)
{
	$SqlPreAdmCapConfig="SELECT `CapConfigRndSrNo`,`CapConfigRndName` FROM `PreAdmCapConfig` WHERE  `CapConfigStat`='1' and `EntryStat`='E' $condition";
    $DataPreAdmCapConfig=farray_fetch(fexecute($SqlPreAdmCapConfig));
    extract($DataPreAdmCapConfig);
	$ArrForCapConfigRndSrNo=array_filter(explode('|',$CapConfigRndSrNo));
	$ArrForCapConfigRndName=array_filter(explode('|',$CapConfigRndName));
	
	if($label!=''){?><label><? echo $label; ?><?if($compl=="1"){?><span style="color:red"> *</span><?}?></label><?}?>
    
	<select class="<?php echo $m_bootstrap_css; ?>" name="<?php echo $name; ?>" id="<?php echo $name; ?>" 
		<?php if($refresh==1){ if(empty($onclick)){?>onchange='form.submit()'<?}else{ ?> onchange='<? echo $onclick;?>;'<?} } ?> <? echo $disabled;?> >
            <option value=""> Select </option>
            <?
            foreach($ArrForCapConfigRndSrNo as $IndexCapRnd=>$CapRndSrNo)
            {
                ?><option value="<? echo $CapRndSrNo;?>"> <? echo $ArrForCapConfigRndName[$IndexCapRnd];?> </option><?
            }?>
    </select><?
}

function select_PreAdmCenters($refresh,$required,$size,$m_bootstrap_css,$disabled,$condition,$label,$onclick,$compl,$AllId,$AllLabel,$name,$IsLabel)
{
	
	if($IsLabel!='1'){?><label><?if($label==""){ echo 'Center'; }else{echo $label;}?> <?if($compl=="1"){?><span style="color:red">*</span><?}?></label><?}

	if($name==''){$name='sel_PreadmCent';}
	$CgName="CgName";
	 $sql="select ". $CgName .", CgId from  Centers where ". $condition . " EntryStat='1' ORDER BY CgName REGEXP '^[A-Za-z]+$' ,CAST(CgName as SIGNED INTEGER) ,CAST(REPLACE(CgName,'-','')AS SIGNED INTEGER) ,CgName";
	sel_property($name,$sql,"CgId","CgName",$$name,$refresh,$required,$size,$m_bootstrap_css,$disabled,$onclick,$AllId,$AllLabel);
}

function selectRandomNumberCombo($refresh,$required,$size,$m_bootstrap_css,$disabled,$condition,$onclick,$compl,$name,$id)
{
	if(empty($id)){ $id=$name;}?>
	<select name="<? echo $name?>" id="<? echo $id?>" class="<? echo $m_bootstrap_css?>" style="width:<? echo $size?>%" <? if(!empty($onclick)){?> onchange='<? echo $onclick;?>' <? }?>>
		<option value="" >Select</option>
		<?
		if(empty($condition)){ $RangeLimit="100"; } else{ $RangeLimit=$condition;}
		foreach(range('1',$RangeLimit) as $v)
		{
			?><option value="<? echo $v;?>" > <? echo $v;?> </option><? 
		}
		?>
	</select><?
}
function select_qpaperschem($refresh,$required,$size,$m_bootstrap_css,$disabled,$condition,$label,$onclick,$compl,$AllId,$AllLabel,$name,$IsLabel,$EmId,$multicheckbox)
{
	if($IsLabel!='1'){?><label><?if($label==""){ echo 'Q-Paper Subjects'; }else{echo $label;}?> <?if($compl=="1"){?><span style="color:red">*</span><?}?></label><?}

	if(EXM_TIME_TBL=="PPR_LVL")
	{
        $ArrEsName=array();
        $SqlExamSub1="select EsId as SEsId, EsName as SEsName from ExamSub where EsEmId='$EmId' and EsType='S' and CfCoreSub='N' and EntryStat='1'";
        $ResExamSub1=fexecute($SqlExamSub1);
        while($DataExamSub1=farray_fetch($ResExamSub1))
        {
            extract($DataExamSub1); //Subject Level EsId (EsType => S)
            $SqlExamSub2="select EsId as EEsId from ExamSub where EsType='E' and EsParent='$SEsId' and EsThPr='EX' and EntryStat='1'";
            $ResExamSub2=fexecute($SqlExamSub2);
            while($DataExamSub2=farray_fetch($ResExamSub2))
            {
                extract($DataExamSub2);
                $SqlExamSub3="select EsId as HEsId from ExamSub where EsType='H' and EsParent='$EEsId' and EsThPr='TH' and EntryStat='1'";
                $ResExamSub3=fexecute($SqlExamSub3);
                while($DataExamSub3=farray_fetch($ResExamSub3))
                {
                    extract($DataExamSub3);
                    $SqlExamSub4="select EsId, EsName from ExamSub where EsType='P' and EsParent='$HEsId' and EntryStat='1'";
                    $ResExamSub4=fexecute($SqlExamSub4);
                    while($DataExamSub4=farray_fetch($ResExamSub4))
                    {
                        extract($DataExamSub4);
                        $ArrEsName[$EsId]=$SEsName." ".$EsName;
                    }
                }
            }
        }
	}
	elseif(EXM_TIME_TBL=="IS_EXM_LVL")
	{
		$ArrEsName=array();
		$SqlExamSub1="select EsId from ExamSub where EsEmId='$EmId' and CfIsExam='1' and EntryStat='1' and EsPSubId IN (select EsId from ExamSub where EsType='S' and EsEmId='$EmId' and EntryStat='1')";
		$ResExamSub1=fexecute($SqlExamSub1);
		while($DataExamSub1=farray_fetch($ResExamSub1))
		{
			extract($DataExamSub1);
			$ChildEsId=GetChildEsId($EsId);
			$CaptionArray=GetHeaderName($ChildEsId,'0','1');
			$ArrEsName[$EsId]=implode(" - ",$CaptionArray);
		}
	}
	
	$sqlEPaperMaster="SELECT QpId as QpId1 ,ChildEsId FROM `EPaperMaster` where QpStat='1'". $condition;
	$ResEPaperMaster=fexecute($sqlEPaperMaster);
	while($DataEPaperMaster=farray_fetch($ResEPaperMaster))
	{
		extract($DataEPaperMaster);
		$SchemaName[$QpId1]=$ArrEsName[$ChildEsId];
		?><input type="hidden" name="SchemaName[<?php echo $QpId1 ?>]" value="<?php echo $ArrEsName[$ChildEsId] ?>"> <?
	}
	?>
	<select <? if ($multicheckbox==1){?> name="<?=$name;?>[]"<?}else{?>name="<?=$name;?>" <? } ?> id="<?=$name;?>"  class='<? echo $m_bootstrap_css;?>' <?php if ($multicheckbox==1){?> multiple="multiple" <? }?> <? echo $disabled;?> <?if($size){?> style="width:<?echo $size;?>px" <?}?><? if($required=="1"){?> required="required" <?}?><?if($refresh==1){ if(empty($onclick)){?>onchange='form.submit()'<?}else{ ?> onchange='<? echo $onclick;?>;'<?} } ?> >
       <? foreach($SchemaName as $QpId1 => $Name)
		{
			?> <option value="<?php echo $QpId1 ?>"> <?php echo $Name;?></option><?
		}?>
    </select><?
}

function SelectBroadcastTemplate($refresh,$required,$size,$m_bootstrap_css,$disabled,$condition,$onclick,$label,$Name,$Value){ ?>
	<label><? if($label!='') {?><? echo $label; ?><? } else { echo "Broadcast Template"; }?><span style="color:red"> *</span></label>
	<? global $$Value;
	sel_property($Name,"select BroadCastId, BroadCastTemplate from BroadcastInformation where EntryStat=1 and EntryActive=1","BroadCastId","BroadCastTemplate",$$Value,$refresh,$required,$size,$m_bootstrap_css,$disabled,$onclick);
}

function select_TypDiss($refresh,$required,$size,$m_bootstrap_css,$disabled,$condition,$onclick){ ?>
<label>Type Of Dissertation<span style="color:red">*</span></label>
<? global $sel_dissertation;
$sql_s="select code,name from ".TABLE_NAMESPACE."  $condition";
sel_property("sel_dissertation",$sql_s,"code","name",$sel_dissertation,$refresh,$required,$size,$m_bootstrap_css,$disabled,$onclick);
}

function SelectInEval($refresh,$required,$size,$m_bootstrap_css,$disabled,$condition,$onclick,$sql){ ?>
<label class="control-label" for="textinput">Internal Evaluator</label>
<?
	global $sel_ineval,$sel_course,$sel_branch,$sel_eval;
	
	
	sel_property("sel_ineval",$sql,"TId","FullName",$sel_ineval,$refresh,$required,$size,$m_bootstrap_css,$disabled,$onclick);
}

function SelectRemarks($refresh,$required,$size,$m_bootstrap_css,$disabled,$condition,$onclick){ ?>
	<label>Remarks Status</label>
	<? global $sel_dissertation;
	$sql_s="select code,name  from ".TABLE_NAMESPACE." where type='rem_stat'";
	sel_property("remstat",$sql_s,"code","name",$remstat,$refresh,$required,$size,$m_bootstrap_css,$disabled,$onclick);
	}

function SelectEvalName($refresh,$required,$size,$m_bootstrap_css,$disabled,$condition,$onclick){ ?>
	<label class="control-label" for="textinput">Evaluator Name</label>
	<?
		global $sel_eval;
		$condition="where TeacherId IN (select distinct(TeacherId) from ".TABLE_THESIS_DETAILS." where TeacherId=TeacherId and  Assign_Stat='R' and EntryStat='1') ";
		sel_property("sel_eval","SELECT TeacherId,concat(FullName,' ',	MiddleName,' ',LastName) as full_name FROM TeacherProfile $condition ","TeacherId","full_name",$sel_eval,$refresh,$required,$size,$m_bootstrap_css,$disabled,$onclick);
	}	

function SelectExEval($refresh,$required,$size,$m_bootstrap_css,$disabled,$condition,$onclick,$sql){ ?>
	<label class="control-label" for="textinput">External Evaluator</label>
	<?
		global $sel_exeval,$sel_course,$sel_branch,$sel_eval;
		
		
		sel_property("sel_exeval",$sql,"TId","FullName",$sel_exeval,$refresh,$required,$size,$m_bootstrap_css,$disabled,$onclick);
	}


function SelectEvalType($refresh,$required,$size,$m_bootstrap_css,$disabled,$condition,$onclick){ ?>
	<label>Evaluator Type<span style="color:red">*</span></label>
	<? global $sel_evaltype;
	$sql_s="select CdDesc, CdId from ". TABLE_CODES ." where  	CdCode IN ('THIE','THEE') order by CdSeq";
	sel_property("sel_evaltype",$sql_s,"CdId","CdDesc",$sel_evaltype,$refresh,$required,$size,$m_bootstrap_css,$disabled,$onclick);
	}

function select_uptech($refresh,$required,$size,$m_bootstrap_css,$disabled,$condition,$onclick){ ?>
	<label>Files<span style="color:red">*</span></label>
	<? global $sel_tech;
	$sql_s="select CdDesc, CdId from ". TABLE_CODES ." where  	CdCode='TUD' order by CdSeq";
	sel_property("sel_tech",$sql_s,"CdId","CdDesc",$sel_tech,$refresh,$required,$size,$m_bootstrap_css,$disabled,$onclick);
	}

function select_schema($condition,$refresh,$required,$size,$m_bootstrap_css,$disabled,$font_size,$onchange,$label,$name)
{ 
	if (!empty($label)) 
	{
		?>
		<label style="font-size:<? echo $font_size;?>px;">Scheme</label>
		<?php
	}
	global $sel_scheme;
	$sql_schema="select scheme_id, scheme_name from " . TABLE_SCHM_MASTER . " $condition";
	sel_property($name,$sql_schema,"scheme_id","scheme_name",$sel_scheme,$refresh,$required,$size,$m_bootstrap_css,$disabled,$onchange);
}
?>

