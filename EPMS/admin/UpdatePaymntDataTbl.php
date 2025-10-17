<?
$ShowPagination='1';
require("../shared/shared_files.php");
define("MODULE","AF");
?>
<style type="text/css">
table tr tr {
background-color:#d8d6d4;
}
table tr th {
font-size:12px;
padding:3px !important;
padding-left:05px !important;
}
table tbody td {
font-size:12px;
padding:2px !important;
padding-left:05px !important;
vertical-align: middle!important;
}
.th-subhead{
    background: #21315e !important;
    color: #fff;
    height: 10px;
}
.th-subhead:hover{
   background: #21315e !important;
}
#pagination{margin-top: 20px!important;}
</style>
<table>
	<tr>
		<thead>
			<th>Student Name</th>
			<th>Course</th>
			<th>Branch</th>
			<th>Exam</th>
			<th></th>
		</thead>
	</tr>
</table>
<?php
$GetStuPayResDetSql = "SELECT PaymentId,Module,StuId,SnNo,CoId,CgId,EmId from PaymentResponse where PaymentTxnNo='$TxnNo' and Module='".MODULE."' limit 1";

$GetStuPayResDetRes = fexecute($GetStuPayResDetSql);
$GetStuPayResDetRow = farray_fetch($GetStuPayResDetRes);
$GetStuPayNoOfRw = mysqli_num_rows($GetStuPayResDetRes);

if($GetStuPayNoOfRw!="")
{
	echo "--->".$PayAutoId = $GetStuPayResDetRow['PaymentId'];
	echo "--->".$PayModule = $GetStuPayResDetRow['Module'];
	echo "--->".$PayStuId = $GetStuPayResDetRow['StuId'];
	echo "--->".$PaySnNo = $GetStuPayResDetRow['SnNo'];
	echo "--->".$PayCoId = $GetStuPayResDetRow['CoId'];
	echo "--->".$PayCgId = $GetStuPayResDetRow['CgId'];
	echo "--->".$PayEmId = $GetStuPayResDetRow['EmId'];

	echo $StuName = get_val("SELECT concat(`StuFirstNameEng`,' ',`StuMidNameEng`,' ',`StuLastNameEng`) as StuFullName FROM `TabStuPersonal` WHERE `StuId`='$PayStuId'","StuFullName");
	echo $StuCoName = GetMasterName("Courses",$PayCoId);
	echo $StuEmName = GetMasterName("Exam",$PayEmId);
	echo $StuCgName = GetMasterName("Colleges",$PayCgId);
	?>
	<tbody>
		<tr>
			<td><?php echo $StuCoName;?></td>
		</tr>
	</tbody>
	<?
	//First Check stuid success pay status
	echo "AAA-->".$CheckPayStat = get_val("SELECT StuAdmPayId from StuAdmPaymentDetails where StuAdmPaySnNo='$PaySnNo' and StuAdmPayCoId='$PayCoId' and  StuAdmPayEmId='$PayEmId' and  StuAdmPayCgId='$PayCgId' and StuAdmPayStuId='$PayStuId' and StuAdmPayModule='".MODULE."' and StuAdmPayType='1' and StuAdmPaidStat='1' and StuAdmPayStat='1'","StuAdmPayId");
	if($CheckPayStat!="")
	{
		echo "<p></p>";
		////new_alert('fa fa-warning', 'WARNING', 'SS..!', 'Red', 'close','','','',$Element);
        exit();
	}
	else
	{

	}
}
?>