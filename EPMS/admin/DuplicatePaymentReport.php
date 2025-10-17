<?
$ShowHeader='1';
$ShowFooter='1';
require_once("../shared/shared_files.php");
?>
<html>
<head>
	<link rel="stylesheet" href="../css/styles.css">
	<script src="../js/choosen.js"></script>
	<style type="text/css">
		table thead tr {
			background-color:#d8d6d4;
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
	</style>
</head>
<body>
	<table class="table">
		<thead>
			<tr>
				<th>Sr. No.</th>
				<th>Username</th>
				<th>Full Name</th>
				<th>Mobile No</th>
				<th>Email Id</th>
				<th>Course Name</th>
				<th>College Name</th>
			</tr>
		</thead>
		<tbody>
			<?php
			$Count = 0;
			//StuAdmPaymentDetails table name
			$SqlCheckDupPayStudId = "SELECT StuId FROM PaymentResponse WHERE Module='AF' AND PaymentStat='1' GROUP BY StuId HAVING COUNT(StuId) > 1 ORDER BY StuId DESC";
			$ResCheckDupPayStudId = fexecute($SqlCheckDupPayStudId); 
			while($DataCheckDupPayStudId = farray_fetch($ResCheckDupPayStudId))
			{
				extract($DataCheckDupPayStudId);
				$SqlStudData = "SELECT * FROM `StuAdmPaymentDetails` where StuAdmPayStuId='$StuId' and StuAdmPayModule='AF' and StuAdmPayStat='1' and StuAdmPaidStat='1' ";
				//$SqlStudData = "SELECT * FROM `PreAdmStudPref` as a join `PreAdmStudRequest` as b on a.StudPreStudId = b.StudReqStuId where a.StudPreStudId LIKE '$StuId' and a.StudPrefStat='1' and b.StudReqStat='1'";// and a.StuPrefAllotStat='1'
				$ResStudData = fexecute($SqlStudData);
				while($DataStudData = farray_fetch($ResStudData))
				{
					extract($DataStudData);
					$GetLoginId=get_val("select StuLoginId from TabStuPersonal where StuId='".$StuAdmPayStuId."' limit 1","StuLoginId");
					$GetFirstName=get_val("select StuFirstNameEng from TabStuPersonal where StuId='".$StuAdmPayStuId."' limit 1","StuFirstNameEng");
					$GetMiddleName=get_val("select StuMidNameEng from TabStuPersonal where StuId='".$StuAdmPayStuId."' limit 1","StuMidNameEng");
					$GetLastName=get_val("select StuLastNameEng from TabStuPersonal where StuId='".$StuAdmPayStuId."' limit 1","StuLastNameEng");
					$GetUsername=get_val("select uname from CtLogin where login_id='".$GetLoginId."' limit 1","uname");
					$GetMobileNo=get_val("select StuMobNo from TabStuAddress where StuId='".$StuAdmPayStuId."' limit 1","StuMobNo");
					$GetEmail=get_val("select StuEmailId from TabStuAddress where StuId='".$StuAdmPayStuId."' limit 1","StuEmailId");
					$GetCourseName=get_val("select CoName from Courses where CfCoId='".$StuAdmPayCoId."' limit 1","CoName");
					$GetClgName=get_val("select CgName from Colleges where CgId='".$StuAdmPayCgId."' limit 1","CgName");
					?>
					<tr>
						<td><?php echo ++$Count; ?></td>
						<td><?php echo $GetUsername; ?></td>
						<td><?php echo $GetFirstName . " " . $GetMiddleName . " " . $GetLastName; ?></td>
						<td><?php echo $GetMobileNo; ?></td>
						<td><?php echo $GetEmail; ?></td>
						<td><?php echo $GetCourseName; ?></td>
						<td><?php echo $GetClgName; ?></td>
					</tr>
					<?
				}
			}
			?>
		</tbody>
	</table>
</body>
</html>