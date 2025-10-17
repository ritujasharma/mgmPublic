<?
require_once("../shared/shared_files.php");
extract($_POST);
$login_id=$_SESSION['login_id'];
$SpclId=$_REQUEST['del_id'];
$SpclValue=$_REQUEST['spcl_value'];

if($SpclValue=="Session")
{
	?>
	<table id="myTable" class="table table-hover" width="100%">
		<thead>
			<tr>
				<th style="text-align:center;">Sr. No</th>
				<th style="text-align: left;">Registration no</th>
				<th style="text-align: left;">Course Id</th>
				<th style="text-align: left;">Course Name</th>
				<th style="text-align: left;">Student Name</th>
				<th style="text-align: left;">Faculty Id</th>
				<th style="text-align: left;">Faculty Name</th>
				<th style="text-align: left;">Branch Id</th>
				<th style="text-align: left;">Branch Name</th>
				<th style="text-align: left;">Gender</th>
				<th style="text-align: left;">Category</th>
				<th style="text-align: left;">Is Ph</th>
				<th style="text-align: left;">Is Ph Details</th>
				<th style="text-align: left;">District</th>
				<th style="text-align: left;">Taluka</th>
				<th style="text-align: left;">State</th>
				<th style="text-align: left;">Is Home University</th>
				<th style="text-align: left;">Registration Date</th>
				<th style="text-align: left;">Is Minority</th>
				<th style="text-align: left;">Is Minority Details</th>
				<th style="text-align: left;">College Id</th>
				<th style="text-align: left;">College Code</th>
				<th style="text-align: left;">College District</th>
				<th style="text-align: left;">College Taluka</th>
				<th style="text-align: left;">College State</th>
				<th style="text-align: left;">College Name</th>
				<th style="text-align: left;">Academic Year</th>			
			</tr>
		</thead>
		<tbody>
			<?php 
			$count=1;
			$FessTotal=0;
			$SqlGetAdmStudents="select * from icrregnforms where CfApprovStat='H' and BatchNo='$sel_session'";
			$ResSelClg = fexecute($SqlGetAdmStudents);
			while ($GetSelClg = farray_fetch($ResSelClg))
			{
				extract($GetSelClg);
				extract($GetExam);
				$CourseName = GetMasterName("Courses",$CfCoId);
				$BranchName = GetMasterName("branch",$Branch);
				$FacultyName = GetMasterName("Faculty",$CfFcId);
				$SessionName = GetSnName($BatchNo);
				$CollegeName = GetMasterName("Colleges",$CgId);
				$FullName = $Name." ".$Father." ".$Mother;
				$StuCaste=get_val("select CatCode from CtCatMaster where CatId=$Caste limit 1","CatCode");
				$ClgName=get_val("select CgName from  Colleges where CgId='$CgId' limit 1","CgName");
				$ClgDistrId=get_val("select CfDsId from  Colleges where CgId='$CgId' limit 1","CfDsId");
				$ClgTalukaId=get_val("select CfTnId from  Colleges where CgId='$CgId' limit 1","CfTnId");
				$ClgStateId=get_val("select CgCode from  Colleges where CgId='$CgId' limit 1","CgCode");
				$ClgCode=get_val("select CgCode from  Colleges where CgId='$CgId' limit 1","CgCode");

			    $ClgDistrName=get_val("select DsName from " . TABLE_DISTRICTS . " where CfDsId='$ClgDistrId'","DsName");
			    $ClgTalukaName=get_val("select TnName from " . TABLE_TOWNS . " where CfTnId='$ClgTalukaId'","TnName");
			    				?>
				<tr>
					<td style="text-align: center;"><?php echo $count; ?></td>
					<td><?php echo $RgNo; ?></td>
					<td><?php echo $CfCoId; ?></td>
					<td><?php echo $CourseName; ?></td>
					<td><?php echo $FullName; ?></td>
					<td><?php echo $CfFcId; ?></td>
					<td><?php echo $FacultyName; ?></td>
					<td><?php echo $Branch; ?></td>
					<td><?php echo $BranchName; ?></td>
					<td><?php echo $Sex; ?></td>
					<td><?php echo $StuCaste; ?></td>
					<td><?php echo $PhyHand; ?></td>
					<td><?php echo $PhyHandTyp; ?></td>
					<td><?php echo $Addr2; ?></td>
					<td><?php echo $Addr3; ?></td>
					<td><?php echo $CfState; ?></td>
					<td><?php echo $CollegeName; ?></td>
					<td><?php echo $CfAdmiDate; ?></td>
					<td><?php echo $CollegeName; ?></td>
					<td><?php echo $CollegeName; ?></td>
					<td><?php echo $CgId; ?></td>
					<td><?php echo $ClgCode; ?></td>
					<td><?php echo $ClgDistrName; ?></td>
					<td><?php echo $ClgTalukaName; ?></td>
					<td><?php echo $CollegeName; ?></td>
					<td><?php echo $ClgName; ?></td>
					<td><?php echo $SessionName; ?></td>		
				</tr>
				<?php
				$count++;
			}
			if ($count==1)
			{
				?>
				<tr><td colspan="12" style="text-align: center;color: red;">No Record Found...!</td></tr>
				<?php
			}
			?>
		</tbody>
	</table>

	<?
}

?>