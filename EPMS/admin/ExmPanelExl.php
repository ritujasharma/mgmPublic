<?php
ini_set ( 'max_execution_time', 1200000); 
$JqueryInclude='1'; 
$JqueryInclude='1'; 
require_once("../shared/shared_files.php");

extract($_POST);  
header("Content-type: application/octet-stream");  
header("Content-Disposition: attachment; filename=TeacherData.xls");  
header("Pragma: no-cache");  
header("Expires: 0"); 
echo "<h3>MAHARASHTRA UNIVERSITY OF HEALTH SCIENCES, NASHIK</h3>"; 
echo "<h4>TEACHER DATA</h4>";
echo "<table border='1' style=' border-collapse: collapse;'>";
echo "<tr>
		<th>Sr. No.</th>
		<th>First Name</th>
		<th>Last Name</th>
		<th>Mobile</th>
		<th>Email Id</th>
		<th>Address</th>
		<th >PAN NO</th>
		<th>Institute Name</th>
		<th>DepartMent</th>
		<th>Ofice Address</th>
		<th>Designation</th>
		<th>Academic Subject Code</th>
		<th>Academic Subject Name</th>
		<th>Account Holders Name</th>
		<th>Bank Name</th>
		<th>Branch Name</th>
		<th>Account No</th>
		<th>IFSC Code</th>
	</tr>
	";
$Query="select distinct(TeacherId),AcadEsId from TeacherTaughtExp where TauCoId='$TaughtCourse' and TauStrId='$sel_branch' and TauEmId='$EmId' and TauEsId='$SelPaper' and EntryStat='1' ";	
$ResQuery=fexecute($Query);
while ($QeryData=farray_fetch($ResQuery)) 
{
	$TId=$QeryData['TeacherId'];
	$AcadEsId=$QeryData['AcadEsId'];
 	$sql="select * From TeacherProfile where IsRelieved='0' and TId='$TId'";
    $sql_res=fexecute($sql);
	$Count=fnum_rows($sql_res);
	if($Count>0)
	{
		while ($data=farray_fetch($sql_res)) 
		{
			extract($data);
			$CrntDesig1=get_val("select DesigId from TeacherAcadDesig where TeacherId='$TeacherId' and CgId='$CgId' order by Id DESC limit 1","DesigId");
			$SubId=get_val("select CurrAcadTeachSub from TeacherAcad where TeacherId='$TeacherId' order by Id desc  limit 1","CurrAcadTeachSub");
			$College_name=get_val("select CgName from Colleges where CgId='$CgId' limit 1","CgName");
			$AppointDept=get_val("select AppointDept from TeacherAcad where TeacherId='$TeacherId' order by Id desc  limit 1","AppointDept");
			$DeptNme=get_val("SELECT DeptName FROM `CtDeptMaster` where DeptId='$AppointDept' and EntryStat='1' limit 1","DeptName");
			$Subsql="select EsCode,EsName from CtAcadSub where Id='$AcadEsId' and EntryStat='1' ";
			$ResSub=fexecute($Subsql);
			$SubData=farray_fetch($ResSub);
			extract($SubData);
			echo "<tr><td>".++$count."</td><td>".$FullName."</td><td>".$LastName."</td>";?>
			<?  
			$TeacherBank="select AcntHoldName,BnkName,BnkBrName,BnkAcntNo,BnkBrIfsc,PanNo from TeacherBank where TeacherId='$TeacherId'";
			$ResBank=fexecute($TeacherBank);
			$BankData=farray_fetch($ResBank);
			extract($BankData);
			?>
			<td><?echo $Mobile; ?></td>
			<td><?echo $EmailId; ?></td>
			<td><? echo $Address; ?></td>
			<td><? echo $PanNo; ?></td>
			<td><? echo $College_name; ?></td>
			<td><? echo $DeptNme; ?></td>
			<td><? echo $OfficeAddress; ?></td>
			<td><? echo $CrntDesigname=get_val("select DesName from CtDesigMaster where DesId='$CrntDesig1' limit 1","DesName");?>   
			</td>
			<td><? echo $AcadEsId; ?></td>
			<td><? echo $EsName; ?></td>
			<td><? echo $AcntHoldName; ?></td>
			<td><? echo $BnkName; ?></td>
			<td><? echo $BnkBrName; ?></td>
			<td><? echo $BnkAcntNo; ?></td>
			<td><? echo $BnkBrIfsc; ?></td>
			<?

		}
	}
}
	echo "</table>";
?>
