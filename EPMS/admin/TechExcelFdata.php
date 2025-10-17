<?php
ini_set ( 'max_execution_time', 1200000); 
$JqueryInclude='1'; 
$JqueryInclude='1'; 
require_once("../shared/shared_files.php");
require_once("form_post.php");
extract($_POST);

header("Content-type: application/octet-stream");  
header("Content-Disposition: attachment; filename=TeacherData.xls");  
header("Pragma: no-cache");  
header("Expires: 0"); 
echo "<h3>MAHARASHTRA UNIVERSITY OF HEALTH SCIENCES, NASHIK</h3>"; 
echo "<h4>Teacher Data In Excel Format</h4>"; 
echo "<table border='1' style=' border-collapse: collapse;'>";
echo "<tr>
		<th>Sr. No.</th>
		<th>FirstName</th>
		<th>Last Name </th>
		<th align='left'>Mobile</th>
		<th align='left'>EmailId</th>
		<th align='left'>Address</th>
		<th align='left'>PAN NO</th>
		<th align='left'>InstituteName</th>
		<th align='left'>Department</th>
		<th align='left'>Office Address</th>
		<th align='left'>Designation</th>
		<th align='left'>SubjectCode</th>
		<th align='left'>AccountHoldersName</th>
		<th align='left'>Bank Name</th>
		<th align='left'>Branch Name</th>
		<th align='left'>Account No</th>
		<th align='left'>IFSC Code</th>
	</tr>
	";

	$query="SELECT t1.FullName, t1.LastName,t1.Mobile,t1.EmailId, t1.Address,t1.CgId,t2.CrntDesig,t2.CurrAcadTeachSub,t2.AppointDept,t3.PanNo,t3.AcntHoldName,t3.BnkName,t3.BnkBrName,t3.BnkBrIfsc,t3.BnkAcntNo FROM TeacherProfile as t1 join TeacherAcad as t2 ON t1.TeacherId = t2.TeacherId join TeacherBank as t3 ON t2.TeacherId = t3.TeacherId";
	$ResSql=fexecute($query);
	$count=0;
	while ($data=farray_fetch($ResSql)) 
	{
		extract($data);
		$College_name=get_val("select CgName from Colleges where CgId='$CgId' limit 1","CgName");
		$CrntDesigname=get_val("select DesName from CtDesigMaster where DesId='$CrntDesig' limit 1","DesName");
		$DeptName=get_val("SELECT DeptName FROM `CtDeptMaster` where DeptId='$AppointDept' limit 1","DeptName");
		$EsCode=get_val("SELECT EsCode FROM `ExamSub` where EsId='$CurrAcadTeachSub' limit 1","EsCode");
		?>
		<tr>
			<td><? echo ++$count; ?></td>
			<td><? echo $FullName; ?></td>
			<td><? echo $LastName; ?></td>
			<td><? echo $Mobile; ?></td>
			<td><? echo $EmailId;?></td>
			<td><? echo $Address;?></td>
			<td><? echo $PanNo;?></td>
			<td><? echo $College_name;?></td>
			<td><? echo $DeptName;?></td>
			<td><? echo $Officeaddr;?></td>
			<td><? echo $CrntDesigname;?></td>
			<td><? echo $EsCode;?></td>
			<td><? echo $AcntHoldName;?></td>
			<td><? echo $BnkName;?></td>
			<td><? echo $BnkBrName;?></td>
			<td><? echo $BnkAcntNo;?></td>
			<td><? echo $BnkBrIfsc;?></td>
		</tr>
	<?
	}
	echo "</table>";
?>
