<?
$ShowHeader='1';
$ShowFooter='1';
require_once("../shared/shared_files.php");
$disabled1="";
$implodeLevel="|".implode('|', $sel_level)."|";
$para="sel_faculty=".base64_encode($sel_faculty)."&sel_course=".base64_encode($m_sel_course)."&sel_college=".base64_encode($sel_college)."&sel_session=".base64_encode($m_sel_session)."&sel_level=".base64_encode($implodeLevel)."";


$href="StatAdmitedPGPdf.php?".$para;
$target="_blank";
extract($_POST);
$condiLevelId=" CfLevelId IN ( '" . implode($sel_level, "', '") . "' )";
?>
<!DOCTYPE html>
<html>
<head>
<link rel="stylesheet" href="../css/font-awesome.min.css">
<style type="text/css">
.mytable>tbody>tr>td, .mytable>tbody>tr>th, .mytable>thead>tr>td, .mytable>thead>tr>th {
padding: 2px;
font-size:12px!important;
text-align:left; 
}
table tr td {
border: 1px solid #eee;
font-size:12px!important;
text-align:left;
}
table.head tr td {
background: #eee; color: Black;font-family:arial;
}
table tr th{background-color: #d8d6d4;}
</style>
<script src="../js/choosen.js"></script>
<link rel="stylesheet" href="../jquery_confirm/dist/jquery-confirm.min.css">
<script src="../jquery_confirm/dist/jquery-confirm.min.js"></script>
<link rel="stylesheet" href="../css/styles.css">
<script src="../js/choosen.js"></script>
<script type="text/javascript">
	function ToPdf()
	{
	    document.getElementById("app_list").target = "_blank";
	    document.app_list.action = "StatAdmitedPGPdf.php";
	    document.app_list.submit();

	}

</script>
</head>
<body>
<div class="container-fluid">
<form method="Post" name="app_list" id="app_list" >
<div class="panel panel-default">
<div class="panel-heading" style="padding-top: 3px;padding-bottom: 3px;"><strong>Admitted Student Statistics Course college Wise</strong></div>
<div class="panel-body " style="background-color:#EEEEEE;"> 
	
	<div class="col-md-2"><? select_session('1','1',"",'form-control input-sm','0','',''); ?></div>
	
	<div class="col-md-2"><? select_faculty("","1","1","","form-control input-sm",""); ?></div>
	
	<div class="col-md-2"><?  
		select_level($condition,"1","1",$size,'multiselect-ui form-control input-sm','0',"Course Level","","",$onclick,$compl,$AllId,"1",$IsLabel,$IsEduDets);?>
	</div>
	<div class="col-md-2"><?
		select_college("1","1","","form-control input-sm chosen","","where CgId IN ( select DISTINCT CfCgId from ". TABLE_COCOLLEGES ." where SnNo='$sel_session' and CfLevelId in ( '" . implode($sel_level, "', '") . "' ))","",$onclickClg,"","1","College");?>
	</div>

	<div class="col-md-2" id="Cour"><?php 
		select_course(" and ".$condiLevelId." and CfCoId in (select CfCoId from ". TABLE_COCOLLEGES ." where SnNo='$sel_session' and CfLevelId in ( '" . implode($sel_level, "', '") . "' ) ) ","1","1","","form-control input-sm chosen","",$onclickCou,"",$name,$value,$compl,$IsAcad,$IsExam,$IsBoth,$IsLevel,'1',"Courses","","",$selectAllActive);?>
	</div><? 
		if($sel_session!="" and $sel_faculty!="" and $sel_level!="" and $sel_college!="" and $sel_course!="")
		{ ?>
			<div class="col-md-2" style="margin-top:25px;">
				<a href="<? echo $href;?>" target="<? echo $target;?>"><i class="fa fa-file-pdf-o" aria-hidden="true" style="color:red;font-size: 25px"></i></a>
		
			</div><?
		} ?>

</div>
</div>
<?
$ArrayOfColleges=explode('|',$sel_college);
$ArrayOfCourse=array_filter(explode('|',$sel_course));

if($sel_session!="" and $sel_faculty!="" and $sel_level!="" and $sel_college!="" and $sel_course!="")
{
	$ArrayOfColleges=array_filter($ArrayOfColleges);
	foreach ($ArrayOfColleges as $key => $SingleCollege) 
	{
		$CheckClgData=get_val("select id from cocolleges where SnNo='$sel_session' and CfCgId='$SingleCollege' and CfCoId in ( '" . implode($ArrayOfCourse, "', '") . "') and $condiLevelId  limit 1","id");
		if($CheckClgData!='')
		{
			$ClgName=get_val("select CgName from Colleges where CgId='$SingleCollege' limit 1","CgName");
			echo "<font color='Orange'><b>College Name: </b>" .$ClgName ."</b></font><br>";
		}

		foreach($ArrayOfCourse as $Index2 => $SingleCourse)
		{
			$CheckData=get_val("select id from cocolleges where SnNo='$sel_session' and CfCgId='$SingleCollege' and CfCoId='$SingleCourse' and $condiLevelId  limit 1","id");
			if($CheckData!='')
			{	
				$CoName=get_val("select CoName from Courses where CfCoId='$SingleCourse' limit 1","CoName");
				echo "<font color='green'><b>Course Name: </b>" .$CoName ."</b></font>";?>
				 <table width="100%" class="table mytable table-hover table-bordered">
					<tr>
						<th>Intake</th>
						<th>Admitted Students</th>
						<th>Vacant Seat</th>
					</tr><?
					
					$intake=get_val("select sum(Intake) as Intake from cocolleges where SnNo='$sel_session' And CfCoId='$SingleCourse' And CfCgId='$SingleCollege' and $condiLevelId","Intake");
					
					$Admitd_stud=get_val("select count(*) As num from icrregnforms where BatchNo='$sel_session' AND CfCoId='$SingleCourse' AND CgId='$SingleCollege'","num");?>
					<tr>
						<td><?echo $intake; ?></td>
						<td><?echo $Admitd_stud ?></td>
						<td><?echo $vacant=($intake - $Admitd_stud); ?></td>
					</tr>
				</table><?
			}
		}
	}
}
?>
</div>
</form>
</div>
</body>
<script type="text/javascript">
	$(".chosen").chosen();
</script>
</html>
 	