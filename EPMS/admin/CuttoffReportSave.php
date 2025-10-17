<?
require_once("../shared/shared_files.php");
extract($_POST);
$login_id=$_SESSION['login_id'];
$TimeStamp=date('Y-m-d h:i:sa');
$del_id=$_REQUEST['del_id'];

if($_REQUEST['spcl_value']=='Faculty')
{
	$phparray=array('#sel_faculty','#sel_level','#sel_course','#sel_college','#sel_rmkby');Valuesflush($phparray);
	$onclickFac='ajax_combo3("CuttoffReportSave.php","#app_list","#Lvl","",".body_overlay","CoLVl")';
	select_faculty("","1","1","","form-control input-sm","0",$onclickFac);
}

if($_REQUEST['spcl_value']=='CoLVl') 
{
	$phparray=array('#sel_level','#sel_course','#sel_college','#sel_rmkby');Valuesflush($phparray);
	$onclickLvl='ajax_combo3("CuttoffReportSave.php","#app_list","#Cour","",".body_overlay","Course")';
	select_level($condition,"1","1",$size,'multiselect-ui form-control input-sm','0',"Course Level","","",$onclickLvl,$compl,$AllId,"1",$IsLabel,$IsEduDets);
}

if($_REQUEST['spcl_value']=='Course')
{
	$phparray=array('#sel_college','#sel_rmkby');
	
	if($selectAllActive=='1')
	{
		if(!$_SESSION['CgCode'])
		{ ?>
			<script type="text/javascript">
				ajax_combo3("CuttoffReportSave.php","#app_list","#Clg","",".body_overlay","Colg");
			</script><?
		}
		else
		{ ?>
			<script type="text/javascript">
				ajax_combo3("CuttoffReportSave.php","#app_list","#Rmk","",".body_overlay","Rmk");
			</script><?
		}
	}
	else{
		array_push($phparray,"#sel_course");
	}
	Valuesflush($phparray);
	$onclickCou='ajax_combo3("CuttoffReportSave.php","#app_list","'.$ResIdCou.'","",".body_overlay","'.$SplValCou.'")';
	select_course($CourseCondi,"1","1","","form-control input-sm","",$onclickCou,$label,$name,$value,$compl,$IsAcad,$IsExam,$IsBoth,$IsLevel,'1',"Courses","","",$selectAllActive);
}

if($_REQUEST['spcl_value']=='Colg')
{
	$phparray=array('#sel_college','#sel_rmkby');Valuesflush($phparray);
	$m_sel_course=explode('|', $sel_course);
	$onclickClg='ajax_combo3("CuttoffReportSave.php","#app_list","#Rmk","",".body_overlay","Rmk")';
	select_college("1","1","","form-control input-sm","","where CgId IN ( select CfCgId from ". TABLE_COCOLLEGES ." where CfCoId IN ( '" . implode($m_sel_course, "', '") . "' ) )","",$onclickClg,"","1","College");
}
