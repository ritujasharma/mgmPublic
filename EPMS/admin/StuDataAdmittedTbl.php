<?php
ini_set ('max_execution_time', 1200000); 
$JqueryInclude='1';
require_once("../shared/shared_files.php");
extract($_POST);
header("Content-type: application/octet-stream");  
header("Content-Disposition: attachment; filename=Studentdata.xls");  
header("Pragma: no-cache");  
header("Expires: 0");

?>

<table  id="myTable" class="table table-hover" style="margin-bottom:0px;width: 100%;" border="1">
				<thead>
				<tr>
					<th>Sr.No.</th>
					<th>PRN</th>
					<th>Course Code</th>
					<th>Course Name</th>
					<th>First Name</th>
					<th>Last Name</th>
					<th>Email Id</th>
					<th>Mobile</th>
					<th>Address</th>
					<th>Country</th>
					<th>City</th>
					<th>Gender</th>
					<th>Date Of Birth</th>
				</tr>
				</thead>
				<tbody>
					<?

					$count=0;
					//$branch_name=get_val("SELECT branch_name FROM `branch` where CfBrId='$sel_branch' and EntryStat='1' limit 1","branch_name");comment by anuja 04-05-2020 due to mismatch branch name
					//$sql="select a.RgNo, a.Name, a.CfLastName, a.EMail, a.Mobile, a.Addr1, a.Place, d.CdDesc, a.BirthDate, c.CountryName, b.CoCode, b.CoName from icrregnforms as a inner join Courses as b on a.CfCoId=b.CfCoId inner join CtCountryMaster as c on a.Country=c.CountryId inner join codes as d on a.Sex=d.CdCode and d.CdType='SX' where a.CfApprovStat='H' and a.RgNo!='' order by a.CfCoId";
					$sql="select * from icrregnforms where CfApprovStat='H' and RgNo!='' order by CfCoId";
					$ResUp=fexecute($sql);
					while($DataRoll=farray_fetch($ResUp))
					{
						$count++;
						extract($DataRoll);
						$Gender=get_val("select CdDesc from codes where CdCode='$Sex' and CdType='SX' limit 1","CdDesc");
						$CoName=get_val("select CoName from Courses where CfCoId='$CfCoId' and EntryStat='1' limit 1","CoName");
						$CoCode=get_val("select CoCode from Courses where CfCoId='$CfCoId' and EntryStat='1' limit 1","CoCode");
						$CountryName=get_val("select CountryName from CtCountryMaster where CountryId='$Country' limit 1","CountryName");
					?>
					<tr>
						<td align="center"><? echo $count; ?></td>
						<td style="mso-number-format:'\@';" ><? echo $RgNo; ?></td>
						<td ><? echo $CoCode; ?></td>
						<td ><? echo $CoName; ?></td>
						<td ><? echo $Name; ?></td>
						<td ><? echo $CfLastName; ?></td>
						<td ><? echo $EMail; ?></td>
						<td ><? echo $Mobile; ?></td>
						<td ><? echo $Addr1; ?></td>
						<td ><? echo $CountryName; ?></td>
						<td ><? echo $Place; ?></td>
						<td ><? echo $Gender; ?></td>
						<td ><? echo date("d/m/Y", strtotime($BirthDate)); ?></td>
					</tr>	
				<?	}if($count==0){?>
					<tr>
						<td colspan="3" style="color: red;text-align: center;"><p>No Record Found..!</p></td>
					</tr>
					<? }?>		
				</tbody>
			</table>
