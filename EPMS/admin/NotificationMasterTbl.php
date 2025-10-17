<table id="myTable" class="table table-hover" width="100%">
	<thead>
		<tr>
			<th style="text-align:center">Sr No.</th>
			<th>Notification Title</th>
			<th>Notification Level</th>
			<th>Notification For</th>
			<th>User Type</th>
			<th>Department</th>
			<th>Academic Year</th>
			<th>Name of Examination</th>
			<th>Faculty</th>
			<th>Course</th>
			<th>Branch</th>
			<th>Exam</th>
			<th>From Date</th>
			<th>To Date</th>
			<th>Status</th>
			<th>View</th>
			<th>Action</th>
		</tr>
	</thead>
	<tbody>
		<?
		$ArrStatus = array('1' => 'Active', '0' => 'Expired');
		$count=0;
		unset($condi);
		if ($sel_session!="") { $condi = " and SnNo = '$sel_session'"; }
		if ($ExmId!="") { $condi .= " and ExmId = '$ExmId'"; }
		// if ($LevelMaster!="") { $condi .= " and NotifyLevel = '$LevelMaster'"; }
		// if ($NotiFor!="") { $condi .= " and NotifyFor = '$NotiFor'"; }

		$SqlFetch="select * from NotificationMaster where NotifyStat='1' $condi";
		$ResFetch=fexecute($SqlFetch);
		$NumCount=fnum_rows($ResFetch);
		while($GetFetch=farray_fetch($ResFetch))
		{
			extract($GetFetch);
			$NotifyLevel=get_val("select CdDesc from codes where CdId='$NotifyLevel' and CdType='LvlMaster' limit 1","CdDesc");
			$NotifyFor=get_val("select CdDesc from codes where CdId='$NotifyFor' and CdType='NOT_FOR' limit 1","CdDesc");
			$ArrUsrRole=array_filter(explode('|', $UsrRole));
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

			if ($ToDate < date('d/m/Y')) { $NotiStatus = 'Expired'; }else{ $NotiStatus = 'Active'; }
			?>
			<tr>
				<td class="text-center text-middle"><?echo ++$count;?></td>
				<td class="text-middle"><?echo $NotiTitle;?></td>
				<td class="text-middle"><?echo $NotifyLevel;?></td>
				<td class="text-middle"><?echo $NotifyFor;?></td>
				<td class="text-middle" width="10%"><?
					foreach ($ArrUsrRole as $Ukey => $Uvalue) 
					{
						$UsrRoleDis=get_val("select role_description from RoleMaster where role_id='$Uvalue' and role_type='LOGIN' limit 1","role_description");
						echo $UsrRoleDis."<br>";
					}
					?>
				</td>
				<td class="text-middle">
					<?
					foreach ($UsrDeptIdArr as $key => $value) 
					{
						$UdptName=get_val("select UsrDeptName from CtUserDept where UsrDeptId ='$value' and UsrDeptStat='1' limit 1","UsrDeptName");
						echo $UdptName."<br>";
					}?>	
				</td> 
				<td class="text-middle"><?echo $SnName;?></td>
				<td class="text-middle"><?echo $ExmFullName;?></td> 
				<td class="text-middle"><?echo $FcDesc;?></td>
				<td class="text-middle"><?echo $CoName;?></td>  
				<td class="text-middle"><?echo $branch_name;?></td>  
				<td class="text-middle"><?echo $EmName;?></td>  
				<td class="text-middle"><?echo $FromDate;?></td>  
				<td class="text-middle"><?echo $ToDate;?></td>
				<td class="text-middle"><?echo $NotiStatus;?></td>
				<td class="text-center text-middle">
					<?php if ($NotifyFilePath != '') {  ?>
					<a href="<?echo $path;?>" target="_blank">
						<i class="fa fa-file-pdf-o" aria-hidden="true" title="Notification Document" 
						style="color:red; height: 15px; font-size: 18px;"></i></a> 
					<?php }else{ echo "-"; } ?>
				</td>
				<td class="text-center text-middle">
				<a href="#" onclick='return ajax_combo3("NotificationMasterSave.php","#NotificationMaster","#ShowList","",".body_overlay","EditNot","<? echo $NotifyId; ?>")'><i class="fa fa-pencil-square" aria-hidden="true" style="color:black;font-size:18px;"></i></a>
				<b>|</b>
				<a href="#" onclick="return del_sess(<?echo $NotifyId; ?>);"><i class="fa fa-trash-o" aria-hidden="true" style="color:red;font-size:18px;"></i></a>
				</td>
			</tr>
			<?
		}
		if($NumCount==0)
        {
    ?>
            <tr>
                <td style="text-align:center;color:red" colspan="16">No Records Found...!</td>
            </tr>
    <?
        }
    ?>
	</tbody>
</table>

