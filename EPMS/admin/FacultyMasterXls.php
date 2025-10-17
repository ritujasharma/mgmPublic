<?php  
$JqueryInclude='1'; 
require_once("../shared/shared_files.php");
extract($_POST);
/*if ($sel_sup_fact) 
{
    $cond="and SFacId='$sel_sup_fact'";
}else
{
    $cond="";
}*/

$setSql = "SELECT `FcCode`,`SFacCode`,`FcDesc` FROM `Faculty` where EntryStat='1' $cond";  
$setRec = fexecute($setSql);   
  
header("Content-type: application/octet-stream");  
header("Content-Disposition: attachment; filename=".$FacTitle."_Master.xls");  
header("Pragma: no-cache");  
header("Expires: 0");  
 
echo "<table border='1' style=' border-collapse: collapse;'>";
echo "<tr><th>Sr. No.</th><th>".$FacTitle." Code</th><th style='text-align:left'>".$FacTitle." Name</th></tr>"; //<th>Super Faculty Code</th><th>Super Faculty Name</th>
while ($rec = farray_fetch($setRec)) 
{ 
	extract($rec);  
	$SFac=get_val("select SFacName from CtSuperFaculty where SFacCode='$SFacCode' limit 1","SFacName");
	echo "<tr><td>".++$count."</td><td>".$FcCode."</td><td>".$FcDesc."</td></tr>";	//<td>".$SFacCode."</td><td>".$SFac."</td>  
}  
echo "</table>";
?>
