<?
$ShowHeader='1';
$ShowFooter='1';
require_once("../shared/shared_files.php");
?>
<html>
<head>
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
<div class="container-fluid">
  	<div class="panel panel-default">
		<div class="panel-heading" style="padding-top:3px;padding-bottom:3px;"><strong>Notification List</strong></div>
		<div class="panel-body">
			<table id="myTable" class="table table-hover" width="100%">
				<thead>
					<tr>
						<th width="" style="text-align:center">Sr No.</th>
						<th width="">Notification Title</th>
						<!-- <th width="">Notification Level</th>
						<th width="">Notification For</th>
						<th width="">User Type</th>
						<th width="">Department</th> -->
						<th width="">Academic Year</th>
						<th width="">Name of Examination</th>
						<th width="">Faculty</th>
						<th width="">Course</th>
						<th width="">Branch</th>
						<th width="">Exam</th>
						<th width="">From Date</th>
						<th width="">To Date</th>
						<th width="">View</th>
					</tr>
				</thead>
				<tbody>
					<?
					$urole=get_val("select role_id from RoleMaster where role_type='LOGIN' and role_id='$check_login' limit 1","role_id");
					$count=0;
					$SqlFetch="select * from NotificationMaster where NotifyStat='1' and UsrRole like '%|$urole|%' and ToDate >='$TodaysDate'";
					$ResFetch=fexecute($SqlFetch);
					$NumCount=fnum_rows($ResFetch);
					while($GetFetch=farray_fetch($ResFetch))
					{
						extract($GetFetch);
						$NotifyLevel=get_val("select CdDesc from codes where CdId='$NotifyLevel' and CdType='LvlMaster' limit 1","CdDesc");
						$NotifyFor=get_val("select CdDesc from codes where CdId='$NotifyFor' and CdType='NOT_FOR' limit 1","CdDesc");
						$UsrRole=get_val("select role_description from RoleMaster where role_id='$UsrRole' and role_type='LOGIN' limit 1","role_description");
						$SnName=get_val("select SnNo, Concat(SnYear) as SnName from " . TABLE_SESSION . " where SnStatus='O' and SnNo='$SnNo' limit 1","SnName");
						$ExmFullName=get_val("select ExmId, ExmFullName from " . TABLE_DEFINE_EXM . " where ExmId='$ExmId' and ExmStat='1' limit 1","ExmFullName");
						$FcDesc=get_val("select FcDesc from " . TABLE_FACULTY . " where CfFacId!='' and CfFacId='$CfFcId' limit 1","FcDesc");
						$CoName=get_val("select CoName from " . TABLE_COURSES . " where CfCoId='$CfCoId' limit 1","CoName");
						$branch_name=get_val("select branch_name from " . TABLE_BRANCH . " where CfBrId='$BrId' limit 1","branch_name");
						$EmName=get_val("select EmName from " . TABLE_EXAMS . " where EmId='$EmId' limit 1","EmName");
						$FromDate=date("d/m/Y", strtotime($FromDate));
						$ToDate=date("d/m/Y", strtotime($ToDate));
						$UsrDeptIdArr=array_filter(explode("|", $UsrDeptId));
						$path="../NotificationMaster/".$NotifyFilePath;
						?>
						<tr>
							<td style="text-align:center"><?echo ++$count;?></td>
							<td><?echo $NotiTitle;?></td>
							<!-- <td><?echo $NotifyLevel;?></td>
							<td><?echo $NotifyFor;?></td>
							<td><?echo $UsrRole;?></td>
							<td><?
								foreach ($UsrDeptIdArr as $key => $value) 
								{
									$UdptName=get_val("select UsrDeptName from CtUserDept where UsrDeptId ='$value' and UsrDeptStat='1' limit 1","UsrDeptName");
									echo $UdptName."<br>";
								}?>	
							</td> --> 
							<td><?echo $SnName;?></td>
							<td><?echo $ExmFullName;?></td> 
							<td><?echo $FcDesc;?></td>
							<td><?echo $CoName;?></td>  
							<td><?echo $branch_name;?></td>  
							<td><?echo $EmName;?></td>  
							<td><?echo $FromDate;?></td>  
							<td><?echo $ToDate;?></td>
							<td><a href="<?echo $path;?>" target="_blank" >Click Here</a> </td>
						</tr>
						<?
					}
					if($NumCount==0)
			        {
			    ?>
			            <tr>
			                <td style="text-align:center;color:red" colspan="14">No Records Found...!</td>
			            </tr>
			    <?
			        }
			    ?>
				</tbody>
			</table>
		</div>
	</div>
</div>
</body>
</html>
