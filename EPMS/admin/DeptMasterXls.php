<?
$JqueryInclude='1'; 
$JqueryInclude='1'; 
require_once("../shared/shared_files.php");
extract($_POST);
// $ExmName=GetExmName('1');
// $SnName=GetSnName('1'); 

header("Content-type: application/octet-stream");  
header("Content-Disposition: attachment; filename=DeptMaster.xls");  
header("Pragma: no-cache");  
header("Expires: 0"); 
echo "<h3>MAHARASHTRA UNIVERSITY OF HEALTH SCIENCES, NASHIK</h3>"; 
echo "<h4>Department LIST</h4>";
// echo "<h4><b>All Theory Center Details</b></h4>";
// echo "<h4>Faculty: ".$Faculty. "</h4>";
// echo "<h4>Course Level: ".$courselevel. "</h4>";

?>

<table border="1" width="100%" style="border-collapse: collapse;">
       	<thead repeat_header="1">
            <tr>		
				<th width="10%" style="text-align:center">No.</th>
				<th width="40%">Faculty Name</th>
				<th width="40%">Course Level</th>
				<th width="10%">Department Code</th>
                <th width="40%" style="text-align:left">Department Name</th>
			</tr>
		</thead>
		<?
		if($sel_faculty!=''){$condi="and DeptFac='$sel_faculty'";}if($DeptUgPg!=''){$condis="and DeptUgPg='$DeptUgPg'";}
		//$query="select DeptId, DeptName from CtDeptMaster where DeptFac='$sel_faculty' and DeptUgPg='$DeptUgPg' and EntryStat='1'"; 
		$query="select DeptId, DeptName ,DeptFac ,DeptUgPg,	DeptCode  from CtDeptMaster where EntryStat='1' $condi $condis"; 
		$res=fexecute($query);
		$count=0;
		while ($data=farray_fetch($res)) 
		{
			extract($data);
			$GetDeptId=get_val("select Id from CtAcadSub where DeptId='$DeptId' limit 1","Id");
			$OnClickDel='return ajax_combo3("DeptMasterAjaxSave.php","#DeptMast","#ShowDeptMaster","",".body_overlay","delete_dept","'.$DeptId.'");';
			if($GetDeptId!="")
			{
				$OnClickDel="";
			}
			$Faculty=GetMasterName('Faculty',$DeptFac);
			$courselevel=GetMasterName('CtCourseLevel',$DeptUgPg);
			?>
 			<tr>
				<td style="text-align:center"><?echo ++$count;?></td>
				<td style="text-align:center"><?echo $Faculty;?></td>
				<td style="text-align:center"><?echo $courselevel;?></td>
				<td style="text-align:center"><?echo $DeptCode;?></td>
				<td style="text-align:left"><?echo $DeptName;?></td>
			 </tr>
		<?}?>
	</tbody>
</table><br>
