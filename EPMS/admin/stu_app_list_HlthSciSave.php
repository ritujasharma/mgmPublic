<?
require_once("../shared/shared_files.php");
extract($_POST);
$login_id=$_SESSION['login_id'];
$TimeStamp=date('Y-m-d h:i:sa');
$del_id=$_REQUEST['del_id'];

$Arrsel_college=explode("|",$sel_college);
$condiLevelId=" CfLevelId IN ( '" . implode($sel_level, "', '") . "' )";

if($PageType=="Approv") ///to change spl valu for approved and un-approved page
{
	$RemarkSplVal="AppRmk";
	$RemarkId="#Rmk";
	$Showtable="stu_aprove_list_HlthSciTbl.php";
	$ResIdCou="#Rmk"; 
}
elseif($PageType=="Elg") ///to change spl valu for approved and un-approved page
{
	$RemarkSplVal="EligiDte";
	$RemarkId="#ShowList";
	$Showtable="eligible_stu_listTbl.php";
	$ResIdCou="#ShowList"; 
}
else
{
	$RemarkSplVal="Rmk";
	$RemarkId="#Rmk";
	$ResIdCou="#Rmk"; 
	$Showtable="stu_app_list_HlthSciTbl.php";
}

if(!$_SESSION['CgCode'])
{ 
	$CourseCondi="and  $condiLevelId and  CfCoId IN (select CfCoId from cocolleges where CfCgId in( '" . implode($Arrsel_college, "', '") . "' ) and $condiLevelId ) ";
	$ResIdCoLvl="#Clg";
	$SplValCoLvl="Colg";
}
else
{ 
	$CgCode=$_SESSION['CgCode'];
	
	$sel_faculty=get_val("select CfFcId from Colleges where CgCode='$CgCode' limit 1","CfFcId");
	$CourseCondi="and  $condiLevelId and CfCoId IN (select CfCoId from cocolleges where CCgCode='$CgCode')";
	$sel_college='|'.$_SESSION['CgId'].'|';
	$ResIdCoLvl="#Cour";
	$SplValCoLvl="Course";
}
$SplValCou=$RemarkSplVal;


$m_sel_course=explode('|', $sel_course);
$Count=count($m_sel_course);
if(count($sel_level) > 1){
	$selectAllActive='1';
}
else{
	 $selectAllActive='0';
}
$condiCourse=" CfCoId IN ( '" . implode($m_sel_course, "', '") . "' )";

if($_REQUEST['spcl_value']=='Faculty')
{
	$phparray=array('#sel_faculty','#sel_level','#sel_course','#sel_college','#sel_rmkby');Valuesflush($phparray);unset($sel_level);
	$onclickFac='ajax_combo3("stu_app_list_HlthSciSave.php","#app_list","#Lvl","",".body_overlay","CoLVl")';
	select_faculty("","1","1","","form-control input-sm","0",$onclickFac);
}

if($_REQUEST['spcl_value']=='CoLVl') 
{?>
	<script type="text/javascript">
		$(function() {
			$('.multiselect-ui').multiselect({
				includeSelectAllOption: true
			});
		});
	</script><?
	$phparray=array('#sel_level','#sel_course','#sel_college','#sel_rmkby');Valuesflush($phparray);
	$onclickLvl='ajax_combo3("stu_app_list_HlthSciSave.php","#app_list","'.$ResIdCoLvl.'","",".body_overlay","'.$SplValCoLvl.'")';
	select_level($condition,"1","1",$size,'multiselect-ui form-control input-sm','0',"Course Level","","",$onclickLvl,$compl,$AllId,"1",$IsLabel,$IsEduDets);
}

if($_REQUEST['spcl_value']=='Course')
{
	$phparray=array('#sel_rmkby');
	if($selectAllActive=='1')
	{
		if(!$_SESSION['CgCode'])
		{ ?>
			<script type="text/javascript">
				ajax_combo3("stu_app_list_HlthSciSave.php","#app_list","<? echo $RemarkId;?>","",".body_overlay","<? echo $RemarkSplVal;?>");
			</script><?
		}
	}
	else{
		array_push($phparray,"#sel_course");
	}
	Valuesflush($phparray);
	$onclickCou='ajax_combo3("stu_app_list_HlthSciSave.php","#app_list","'.$ResIdCou.'","",".body_overlay","'.$SplValCou.'")';
	select_course($CourseCondi,"1","1","","form-control input-sm chosen","",$onclickCou,"",$name,$value,$compl,$IsAcad,$IsExam,$IsBoth,$IsLevel,'1',"Courses","","",$selectAllActive);
}
if($_REQUEST['spcl_value']=='EligiDte')
{
	?><script> $('#ElgDt').val(''); </script><?
}

if($_REQUEST['spcl_value']=='Colg')
{
	$phparray=array('#sel_course','#sel_rmkby');Valuesflush($phparray);
	if(!empty($sel_faculty))
	{
		if(COLLEGE_MASTER_MODE=='HELATH_SCIENCE')
		{
			$FacultyCondi="  CfFcId='$sel_faculty' AND ";
		}
		elseif(COLLEGE_MASTER_MODE=='TECHNICAL')
		{
			$FacultyCondi="  CfFcId like '%|$sel_faculty|%' AND ";
		}
	}
	else{
		$FacultyCondi="";
	}
	$onclickClg='ajax_combo3("stu_app_list_HlthSciSave.php","#app_list","#Cour","",".body_overlay","Course")';
	select_college("1","1","","form-control input-sm chosen","","where $FacultyCondi CgId IN ( select CfCgId from ". TABLE_COCOLLEGES ." where SnNo='$sel_session' and CfLevelId in ( '" . implode($sel_level, "', '") . "' ))","",$onclickClg,"","1","College");
}

if($_REQUEST['spcl_value']=='Rmk')
{
	$phparray=array('#sel_rmkby');Valuesflush($phparray);?>
	<label>Remark By</label><?php 
	sel_property("sel_rmkby","select CdCode,CdDesc from " . TABLE_CODES . " WHERE CdType='RB' order by CdSeq",'CdCode','CdDesc',$sel_rmkby,'1','0','','form-control input-sm',"",'ajax_combo3("stu_app_list_HlthSciSave.php","#app_list","#res","",".body_overlay","ShowList")');?>
	<script type="text/javascript">
	ajax_combo3("stu_app_list_HlthSciSave.php","#app_list","#ShowBtn","",".body_overlay","ShowBtn");	
	ajax_combo3("stu_app_list_HlthSciSave.php","#app_list","#res","",".body_overlay","ShowList")
	</script><?
}

if($_REQUEST['spcl_value']=='AppRmk')
{
	$phparray=array('#sel_rmkby');Valuesflush($phparray);?>
	<label>Approved By</label><?php 
	sel_property("sel_rmkby","select CdCode,CdDesc from " . TABLE_CODES . " WHERE CdType='RB' and  CdCode not in ('CF') order by CdSeq",'CdCode','CdDesc',$sel_rmkby,'1','0','','form-control input-sm',"",'ajax_combo3("stu_app_list_HlthSciSave.php","#app_list","#res","",".body_overlay","ShowList")');?>
	<script type="text/javascript">
	ajax_combo3("stu_app_list_HlthSciSave.php","#app_list","#ShowBtn","",".body_overlay","ShowBtn");	
	ajax_combo3("stu_app_list_HlthSciSave.php","#app_list","#res","",".body_overlay","ShowList")
	</script><?
}

if($_REQUEST['spcl_value']=='ShowList')
{
	
	$StringSel_level='|'.implode('|',$sel_level).'|';
	$Arrsel_college=explode("|",$sel_college);
	include $Showtable;?>
	<script type="text/javascript">
	ajax_combo3("stu_app_list_HlthSciSave.php","#app_list","#ShowBtn","",".body_overlay","ShowBtn");	
	</script><?	
}

if($_REQUEST['spcl_value']=='Bulkapprov_profile')
{
	$returnval=ApproveProfile($Approve,$ArrFormNo,$ArrUniqId);
	if($returnval==true)
	{
		new_alert('fa fa-check','WARNING','Profile Approved Successfully...!!', 'green', 'close','','','',$Element); ?>
		<script type="text/javascript">ajax_combo3("stu_app_list_HlthSciSave.php","#app_list","#res","",".body_overlay","ShowList")</script><?
	}
	else
	{
		new_alert('fa fa-check','WARNING','OOPS Something Went Wrong...!!', 'Red', 'close','','','',$Element);exit();
	}

}

if($_REQUEST['spcl_value']=='ShowBtn')
{
	$Arrsel_college=explode("|",$sel_college);
	
	if($sel_session!='' && $sel_course!='' or $sel_rmkby='')
	{
		$Impsel_level='|'.implode('|', $sel_level).'|';
		$Encodepara=base64_encode("$m_sel_session,$sel_faculty,$sel_course,$sel_rmkby,$sel_college,$Impsel_level");
		?>
		<div class="col-md-1"> 
			<a href="stu_app_list_pdf.php?para=<? echo $Encodepara;?>" target="_blank"><i class="fa fa-file-pdf-o" style="color:red;font-size: 25px; margin-top: 28px;"></i></a> 
		</div>
		<? if(empty($_REQUEST['sel_rmkby']))
		{?>
			<div class="col-md-2" style="padding-top: 25px;"> 
				<input class="btn btn-primary btn-sm" type="button" name="approv_prof" id="approv_prof" value="Bulk Approve Profile" onclick='ajax_combo3("stu_app_list_HlthSciSave.php","#app_list","#res","",".body_overlay","Bulkapprov_profile")'>
			</div><? 
		}?>
		<div id="res1"></div><?
	}
	
	if(count($m_sel_course)=='1' and count($Arrsel_college)=='1' )
	{
		$sql_stud="select Branch from " . TABLE_ICRREGN . " where CgId='$sel_college' and $condiCourse and BatchNo='$m_sel_session'";
		$result_stud=fexecute($sql_stud);
		$count_stud=fnum_rows($result_stud);
		unset($ArrBr);
		unset($GetIntkCap);
		$SqlBr="select distinct CfBrId from branch where $condiCourse and CfCoId!=''";
		$ResBr=fexecute($SqlBr);
		while($fetch=farray_fetch($ResBr)){$CfBrId=$fetch['CfBrId'];}
		$CgCode=get_val("select CgCode from Colleges where CgId='$sel_college' limit 1","CgCode");
		foreach ($m_sel_course as $key => $valu_sel_course) 
		{
			$GetIntkCap[]=ChkIntakeLevel($CgCode,$sel_session,$valu_sel_course,$CfBrId);//anuja
		}

		$SumIntake=array_sum($GetIntkCap);
		$seats=$SumIntake-$count_stud;

		?>
		<div class="col-md-6" style="padding-top: 25px;float: right"> 
			<?echo "<center><font color='green' > Total Seats=". $SumIntake ."&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;Admitted Seats= ". $count_stud ."&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;    Vacant Seats= ".$seats."</font></center>";?>
		</div>	<? 
	}
}
?>
<link rel="stylesheet" href="../css/multiselect.css" type="text/css">
<script type="text/javascript" src="../js/multiselect.js"></script>
