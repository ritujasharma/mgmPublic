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
echo "<h4>Teacher Taught Data In Excel Format</h4>"; 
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
if ($sel_paper=='Not Applicable') 
{
	$sel_subject=$sel_subject;
}
else{$sel_subject=$sel_paper;}
foreach ($CgId_arr as $key => $CgId) 
{
	
	$sql="SELECT distinct(TeacherId) FROM `TeacherTaughtExp`  where AcadFcId='$AcadSelFaculty' and AcadCoId='$AcadCourse' and AcadEsId='$acad_subject' and CgId='$CgId' and TauEsId='$sel_subject' and EntryStat=1";
    $ResSql=fexecute($sql);$SrNo=0;
    while ($Data=farray_fetch($ResSql)) 
    {
        $SubTecherId=$Data['TeacherId'];
        $Subtaud="select TauEsId from TeacherTaughtExp where AcadFcId='$AcadSelFaculty' and AcadCoId='$AcadCourse' and AcadEsId='$acad_subject' and CgId='$CgId' and TeacherId='$SubTecherId' and EntryStat='1' ";
        $ResTau=fexecute($Subtaud);unset($ArrOfTauEsId);
        while ($TauData=farray_fetch($ResTau)) 
        {
            extract($TauData);
            $ArrOfTauEsId[]=$TauEsId;
        }

        $sqlteacherprofile="select FullName,LastName,Mobile,EmailId,Address,CgId,TeacherId from TeacherProfile where TId='$SubTecherId'";
        $resteacherprofile=fexecute($sqlteacherprofile);
        $tprofiledata=farray_fetch($resteacherprofile);
        extract($tprofiledata);

        $tacad="select CrntDesig,CurrAcadTeachSub,AppointDept from TeacherAcad where TeacherId='$TeacherId'";
        $tacadres=fexecute($tacad);
        $tacadata=farray_fetch($tacadres);
        extract($tacadata);

        $tbank="select PanNo,AcntHoldName,BnkName,BnkBrName,BnkBrIfsc,BnkAcntNo from TeacherBank where TeacherId='$TeacherId'";
        $tres=fexecute($tbank);
        $tbdata=farray_fetch($tres);
        extract($tbdata);

        $College_name=get_val("select CgName from Colleges where CgId='$CgId' limit 1","CgName");
        $CrntDesigname=get_val("select DesName from CtDesigMaster where DesId='$CrntDesig' limit 1","DesName");
        $DeptName=get_val("SELECT DeptName FROM `CtDeptMaster` where DeptId='$AppointDept' limit 1","DeptName");

		?>
		<tr>
			<td><? echo ++$SrNo; ?></td>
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
			<td>
			<? 
				foreach ($ArrOfTauEsId as $key => $SignleEsId) 
				{
					$ExamSub="select * from ExamSub where EsId='$SignleEsId' ";
					$ResSub=fexecute($ExamSub);
					$SubData=farray_fetch($ResSub);
					extract($SubData);
					if ($EsType=='P' AND $EsCode=='NA') 
					{
						$PaperCode='';
					}
					else{
						$PaperCode="-".$EsCode;
					}
					echo $EsPSubCode." ".$PaperCode;echo "<br>";
				}
			?>	
			</td>
			<td><? echo $AcntHoldName;?></td>
			<td><? echo $BnkName;?></td>
			<td><? echo $BnkBrName;?></td>
			<td><? echo $BnkAcntNo;?></td>
			<td><? echo $BnkBrIfsc;?></td>
		</tr>
	<?
	}
}
	echo "</table>";

?>
