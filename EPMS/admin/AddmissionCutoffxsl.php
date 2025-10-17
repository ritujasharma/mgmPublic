<?
$JqueryInclude='1'; 
require_once("../shared/shared_files.php");
extract($_POST);
header("Content-type: application/octet-stream");  
header("Content-Disposition: attachment; filename=CollegeList.xls");  
header("Pragma: no-cache");  
header("Expires: 0");  
 $setSql = "SELECT CgName FROM `Colleges` where CfFcId='$sel_faculty' and CfCgAffTo='1'";
$setRec = fexecute($setSql);  
echo "<table border='1' style=' border-collapse: collapse;'>";
echo "<tr><th>Sr. No.</th><th>Collegs Name </th></tr>";
$count=0;
while ($rec = farray_fetch($setRec)) 
{
	extract($rec);
	echo "<tr><td>".++$count."</td><td>".$CgName."</td></tr>";	  
}  
	echo "</table>";
?>