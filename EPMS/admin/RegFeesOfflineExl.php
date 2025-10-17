<?php
$JqueryInclude='1'; 
$JqueryInclude='1'; 
require_once("../shared/shared_files.php");
header("Content-type: application/octet-stream");  
header("Content-Disposition: attachment; filename=RegistrationFeesData.xls");  
header("Pragma: no-cache");  
header("Expires: 0"); 
$SessionName = GetSnName($sel_session);
extract($_POST);
// echo "<pre>"; 
// print_r($_POST); 

?>
<!DOCTYPE html>
<html>
<head>
	<style type="text/css">
    table thead tr {
        
    }
    table thead th {
        font-size:12px;
        padding:3px !important;
        padding-left:05px !important;
    }
    table tbody td {
        font-size:12px;
        padding:2px !important;
        padding-left:05px !important;
    }
	.text-middle{ vertical-align: middle !important; }
	.text-center{text-align: center;}
</style>
</head>
<body>
	<?php
	// echo "<pre>"; 
	// Master Description
	foreach ($StuDataExl as $Index => $MasterData)
	{
		$JsonDataExl = json_decode($MasterData,true);
		
		$ArrFaculty = $JsonDataExl['Faculty'];
		$ArrCourse = $JsonDataExl['Course'];
		$ArrBranch = $JsonDataExl['Branch'];
		$ArrExam = $JsonDataExl['Exam'];
		$ArrCollege = $JsonDataExl['College'];
	}

	foreach ($StuId as $Index => $SingleStuId) 
	{
		$JsonData = json_decode($StuData[$Index]);
		// echo "<br><br>".$JsonData->$SingleStuId->Faculty; print_r($JsonData);
		$SnNo = $JsonData->$SingleStuId->session;
		$FacId = $JsonData->$SingleStuId->Faculty;
		$CoId = $JsonData->$SingleStuId->Course;
		$BrId = $JsonData->$SingleStuId->Branch;
		$EmId = $JsonData->$SingleStuId->Exam;
		$CgId = $JsonData->$SingleStuId->College;
		$UniqId = $JsonData->$SingleStuId->UniqId;
		$name = $JsonData->$SingleStuId->name;
		$dob = $JsonData->$SingleStuId->dob;
		$sex = $JsonData->$SingleStuId->sex;
		$StuEnroll = $JsonData->$SingleStuId->EnrollNo;

		$MasterArr = $JsonDataExl[$CoId]; // description

		$Faculty = $MasterArr[$FacId];
		$Course = $MasterArr[$CoId];
		$Branch = $MasterArr[$BrId];
		$Exam = $MasterArr[$EmId];
		$College = $MasterArr[$CgId];

		$Amount = $Fees[$Index];
		$LateAmount = $LateFees[$Index];
		$TransactionNo = $txnNo[$Index];
		$AdmissionDate = $admDate[$Index];
		if ($TransactionNo == '' OR $AdmissionDate == '') { continue; }

		if($AlreadyVisitedComb[$FacId."_".$CoId."_".$BrId."_".$EmId."_".$CgId] == '')
		{
			$AlreadyVisitedComb[$FacId."_".$CoId."_".$BrId."_".$EmId."_".$CgId] = $CgId;

			$HeadArr = ['Sr. No.','Student Name','DOB','Gender','Enrollment No','Registration Fees','Late Fees','Transaction No.','Transaction Date'];
			$HeadPos = ['text-center','text-left','text-center','text-left','text-center','text-center','text-center','text-center','text-center'];
	    	?>
	    	<table  border="1" width="100%">
			    <thead>
			    	<tr>
			    		<th colspan="3">Academic Year: <?php echo $SessionName;?></th>
			            <th colspan="4">Faculty: <?php echo $ArrFaculty[$FacId];?></th>
			    	</tr>
			    	<tr>
			            <th colspan="2"><?php echo COURSE_CAPTION; ?>: <?php echo $ArrCourse[$CoId];?></th>
			            <th colspan="3">Branch - Pattern: <?php echo $ArrBranch[$BrId];?></th>
			            <th colspan="2">Exam: <?php echo $ArrExam[$EmId];?></th>
			    	</tr>
			    	<tr>
			            <th colspan="7">College: <?php echo $ArrCollege[$CgId];?></th>
			    	</tr>
			    </thead>
			</table>
			<br>
			<table  border="1" width="100%">
				<thead>
			        <?php
			        foreach ($HeadArr as $HeadIndex => $HeadVal) 
					{
						?>
						<th class="<?php echo $HeadPos[$HeadIndex]; ?>"><?php echo $HeadVal; ?></th>
						<?php
					}
					?>
				</thead>
			<tbody>
			<?
			$Count = 0;
		} // visited
		?>
		<tr>
			<td style="text-align: center;width: 10%;"><? echo ++$Count; ?></td>
			<td style="text-align: left;"><? echo $name; ?></td>
			<td style="text-align: center;"><? echo $dob; ?></td>
			<td style="text-align: center;"><? echo $sex; ?></td>
			<td style="text-align: center;"><? echo $StuEnroll; ?></td>
			<td style="text-align: center;"><? echo $Amount; ?></td>
			<td style="text-align: center;"><? echo $LateAmount; ?></td>
			<td style="text-align: center;" style="mso-number-format:'@';"><? echo $TransactionNo; ?></td>
			<td style="text-align: center;"><? echo $AdmissionDate; ?></td>
		</tr>
		<?php
	}
	?>
</tbody>
</table>
</body>
</html>