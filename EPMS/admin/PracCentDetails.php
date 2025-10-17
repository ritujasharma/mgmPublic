<?
$ShowHeader='1';
$ShowFooter='1';
require("../shared/shared_files.php");
if ($_SESSION['CgId']!='') 
{
	$CgId=$_SESSION['CgId'];
}
?>
<!DOCTYPE html>
<html>
    <head>
    	<script src="../js/jquery.min.js"></script>
		<script src="../js/ajax_js.js"></script>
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
			.body_overlay {background-color: rgba(0, 0, 0, 0.6);z-index: 999;position: fixed;left: 0;top: 0;width: 100%;height: 100%;width: 100%;height: 100%;display: none;}
			.body_overlay div {position:absolute;left:50%;top:50%;margin-top:-32px;margin-left:-32px;}
		</style>
		<script type="text/javascript">
			function del_sess(Id)
			{
				$.confirm({
					icon: 'fa fa-trash',
					title: 'Delete',
					content: 'Are You Sure?',
					type: 'red',
					typeAnimated: true,
					buttons: {
						yes: function () {
							ajax_combo3("PrTimeTableSave.php","#PrTimeTable","#ShowTList","",".body_overlay","DeletPr",Id);
						},
						cancel: function () {
						}
					}
				});
			}
		</script>
    </head>
	<body>
		<form id="PrTimeTable" name="PrTimeTable" method="post" enctype="multipart/form-data" autocomplete="off" class="form-group">
			<div class="body_overlay"><div><img src="../images/loading11.gif" width="80px" height="80px"/></div></div>
			<div class="container-fluid">
				<!-- Panel Start -->
				<div class="panel panel-default">
					<div class="panel-heading" style="padding-top:3px;padding-bottom:3px;">
						<strong>Practical Center Detail</strong>
					</div>
				</div>
				<!-- Panel End -->
				<div class="row">
					<div class="table-responsive">
						<table class="table mytable table-hover table-bordered table-inverse table-responsive" style="margin-bottom:0px;width: 100%;">
						<tr style="background-color: #d8d6d4; color: Black;font-family:arial;">
						<th style="padding-left:10px;width: 8%;text-align: center;">Sr. No</th>
						<th style="padding-left:10px;width: 8%">Academic Year </th>
						<th style="padding-left:10px;width: 8%">Name of Examination </th>
						<th style="padding-left:10px;width: 8%">Name of Course </th>
						<th style="padding-left:10px;width: 8%">Name of Exam </th>
						<th style="padding-left:10px;width: 8%">Role</th>
						<th style="padding-left:10px;width: 8%">Subject</th>
						<th style="text-align:left;width: 9%">Name Of Teacher
						</th>
						<th style="text-align:left;width: 8%">Mobile</th>
						<th style="text-align:left;width: 8%">Email</th>
						<th style="text-align:left;width: 8%">From Date </th>
						<th style="text-align:left;width: 8%">To Date </th>
						<th style="text-align: center;width: 4%">Status</th>
						</tr>

						<?
						$query="select * from ". TABLE_ASSIGN_ROLE ." where Centre_type='PR' and CntId='$CgId' order by id DESC ";
						$res=fexecute($query);$SrNo=0;
						while ($data=farray_fetch($res)) 
						{
						$id=$data['id'];
						$TeId = $data['TeId'];
						$session=$data['SnNo'];
						$CoId=$data['CoId'];
						$CoName=get_val("select CoName from " . TABLE_COURSES . "  where CfCoId='$CoId' and EntryStat='1' limit 1","CoName");
						$EmId=$data['EmId'];
						$BrId=$data['BrId'];
						$EmName=get_val("select EmName from " . TABLE_EXAMS . " where CfBrId='$BrId' and EmId='$EmId'  and EntryStat='1'","EmName");
						$RoleId=$data['RoleId'];
						$role=get_val("select role_description from RoleMaster where role_type='SUPRVSR' and role_id='$RoleId' ","role_description");
						//echo "select role_description from RoleMaster where role_type='EXSQUAD' and role_id='$RoleId'";
						//$TeId=$data['TeId'];
						$t_name=get_val("select FullName from " . TABLE_TPROFILE ." where TId='$TeId'","FullName");
						$t_mname=get_val("select MiddleName from " . TABLE_TPROFILE ." where TId='$TeId'","MiddleName");
						$t_lname=get_val("select LastName from " . TABLE_TPROFILE ." where TId='$TeId'","LastName");
						$t_mono=get_val("select Mobile from " . TABLE_TPROFILE ." where TId='$TeId'","Mobile");
						$t_email=get_val("select EmailID from " . TABLE_TPROFILE ." where TId='$TeId'","EmailID");
						$CntId=$data['CntId'];

						$center_code=get_val("select CgCode from ". TABLE_COLLEGE ." where CgId='$CntId'","CgCode");
						$center_name=get_val("select CgName from ". TABLE_COLLEGE ." where CgId='$CntId'","CgName");
						//$count=get_val("select count(*) as num from ". TABLE_ASSIGN_STU ." where CenterId='$sel_center'","num");
						$stu_count=$data['No_of_students'];
						$sem_d=$data['sem_date'];
						$sem_date = date("d/m/Y", strtotime($sem_d));
						$from_d=$data['from_date'];
						$from_date = date("d/m/Y", strtotime($from_d));
						$to_d=$data['to_date'];
						$to_date = date("d/m/Y", strtotime($to_d));
						$AcptStat=$data['AcptStat'];
						$SentDate=$data['SentDate'];
						$Remark=$data['Remark'];
						$EsId=$data['EsId'];
						$EsName=get_val("select EsName from ExamSub where EsId='$EsId' limit 1","EsName");
						$SnName=get_val("select  Concat(SnYear) as SnName from " . TABLE_SESSION . " where SnStatus='O' and SnNo='$session' limit 1","SnName");
						$ExmFullName=get_val("select ExmFullName from " . TABLE_DEFINE_EXM . " where SnNo='$session' and ExmStat='1' limit 1","ExmFullName");
						?>
						<tr>
							<td style="padding-left:10px;width: 8%;text-align: center;"></td>
							<td style="padding-left:10px;width: 8%"><? echo $SnName;?></td>
							<td style="padding-left:10px;width: 8%"><? echo $ExmFullName;?></td>
							<td style="padding-left:10px;width: 8%"><? echo $CoName;?></td>
							<td style="padding-left:10px;width: 8%"><? echo $EmName;?></td>
							<td style="padding-left:10px;width: 8%"><? echo $role;?></td>
							<td style="padding-left:10px;width: 9%"><? echo $EsName;?></td>
							<td style="padding-left:10px;width: 8%"><? echo $t_name." ".$t_mname." ".$t_lname; ?></td>
							<td style="padding-left:10px;width: 8%"><? echo $t_mono; ?></td>
							<td style="padding-left:10px;width: 8%"><? echo $t_email; ?></td>
							<td style="padding-left:10px;width: 8%"><? echo $from_date; ?></td>
							<td style="padding-left:10px;width: 8%"><? echo $to_date; ?></td>
							
							
							<td style="text-align: center;width: 4%" ><? if($AcptStat=='Y'){ echo "Accepted";}elseif($AcptStat=='N'){ echo "Rejectd";} ?></td>
							
						</tr>

						<? } ?>
						
						<input type="hidden" name="m_view" value="<? echo $m_view; ?>">
						<input type="hidden" name="m_mode" value="<? echo $m_mode; ?>">
					</table>
					</div>

					</div>

			</div>
			<div id="ShowTList" class="table-responsive abc"></div>
			<div id="SaveMessage"></div>
		</form>
		<script type="text/javascript">
			$(".chosen").chosen();
		</script>
	</body>
</html>
