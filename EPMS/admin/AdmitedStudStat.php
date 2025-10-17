<?
$ShowHeader='1';
$ShowFooter='1';
require_once("../shared/shared_files.php");
$disabled1="";
//$href="DataChkListPdf.php?sel_faculty=$sel_faculty&sel_course=$m_sel_course&sel_college=$sel_college&sel_session=$m_sel_session&sel_level=$sel_level";
$target="_blank";
extract($_POST);

$SnSrNo=GetSnSrNo($sel_session);
$condiLevelId=" CfLevelId IN ( '" . implode($sel_level, "', '") . "' )";
$SqlCoType="select * from CtCoType";
$ResCoType=fexecute($SqlCoType);
unset($ArrCTypeId); 
unset($ArrCoType);
while($GetCotype=farray_fetch($ResCoType))
{
	extract($GetCotype);
	$ArrCTypeId[]=$CTypeId;
	$ArrCoType[]=$CoType;
}

?>
<!DOCTYPE html>
<html>
<head>
<style type="text/css">
.mytable>tbody>tr>td, .mytable>tbody>tr>th, .mytable>thead>tr>td, .mytable>thead>tr>th {
padding: 2px;
font-size:12px!important;
text-align:center; 
}

table tr td {
border: 1px solid #eee;
font-size:12px!important;
}

table.head tr td {
background: #eee; color: Black;font-family:arial;
}

table tr th{background-color: #d8d6d4;}
.Print{
	border: none;
    background-color: #f5f5f5;
	float: right;
	font-size: 20px;
	}
</style>
<link rel="stylesheet" href="../css/font-awesome.min.css">
<link rel="stylesheet" href="../css/multiselect.css" type="text/css">
<script type="text/javascript" src="../js/multiselect.js"></script>
<script>
function ToPdf()
{
    document.getElementById("app_list").target = "_blank";
    document.app_list.action = "AdmittedStudStatPdf.php";
    document.app_list.submit();
}
</script>
</head>
<body>
<div class="container-fluid">
<form method="Post" name="app_list" id="app_list" >
<div class="panel panel-default">
<div class="panel-heading" style="padding-top: 3px;padding-bottom: 3px;"><strong>Coursewise Admitted Student Statistics</strong>
<button  class="Print" name="Entpdf" id="Entpdf"  onclick='ToPdf();' style="float: right; "><i class="fa fa-file-pdf-o" aria-hidden="true" title="PDF" style="color:red;"></i></button>
</div>
<div class="panel-body " style="background-color:#EEEEEE;"> 

	<div class="col-md-2"><? select_session('1','1',"",'form-control input-sm','0','',''); ?></div>
	<div class="col-md-2"><? select_faculty("","1","1","","form-control input-sm",""); ?></div>
	<div class="col-md-2"><? select_level($condition,"1","1",$size,'multiselect-ui form-control input-sm','0',"Course Level","","",$onclick,$compl,$AllId,"1",$IsLabel,$IsEduDets); 
	
	//select_level($condition,"1","1",$size,'multiselect-ui form-control input-sm','0',"Course Level",$name,$value,'ajax_combo3("DataCheckListAjax.php","#app_list","#sel_college","",".body_overlay","College")','','','1');
	?>
	</div>
	<div class="col-md-2">
	<?select_course(" and ".$condiLevelId." and CfCoId in (select CfCoId from ". TABLE_COCOLLEGES ." where SnNo='$sel_session' and CfLevelId in ( '" . implode($sel_level, "', '") . "' ) ) ","1","1","","form-control input-sm chosen","",$onclickCou,"",$name,$value,$compl,$IsAcad,$IsExam,$IsBoth,$IsLevel,"1","Courses","","",$selectAllActive);?>
	</div>
	

</div>
</div>
	<?

	$ArrayOfCourse=array_filter(explode('|',$sel_course));
	if($sel_session!="" and $sel_faculty!="" and $sel_level!="" and $sel_course!="")
	{
		foreach($ArrayOfCourse as $Index2 => $SingleCourse)
		{
			//$CoNameIndex=array_search($SingleCourse,$ArrCfCoId);
			//$CoName=$ArrCoName[$CoNameIndex];
			$CoName=get_val("select CoName from Courses where CfCoId='$SingleCourse' limit 1","CoName");
			echo "<font color='green'><b>Course Name: </b>".$CoName."  </font><br>";
			include 'Course_stat_Report.php'; echo "<br><br>";
			include 'Collage_type_Report.php'; echo "<br><br>";
			include 'Domi_Nation_Report.php'; echo "<br><br>";
			include 'Category_Stat_Report.php'; echo "<br><br>";
		}
	}
	?>

</div>
</form>
</div>
<script type="text/javascript">
$(function() {
    $('.multiselect-ui').multiselect({
        includeSelectAllOption: true
    });
});
</script>
</body>
</html>