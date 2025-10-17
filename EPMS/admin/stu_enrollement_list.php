<br>
<div class="col-md-12 table-responsive">
	<table id="myTable" class="table table-hover">
		<thead>
			<tr style="background-color: #d8d6d4; color: Black;font-family:arial;">
				<th width="04%" style="text-align:center">Sr. No.</th>
				<th width="20%" style="padding-left:4px;">Name of the Student</th>
				<th width="05%" style="text-align:center;">Gender</th>
				<th width="05%" style="text-align:center;">Birth Date</th>
				<th width="07%" style="padding-left:4px;">College Name</th>
				<th width="15%" style="padding-left:4px;">Course Name</th>
				<th width="05%" style="text-align:center">Action</th>
			</tr>
		</thead>
		<tbody>
		<?php
		//echo  $sql_stud="select FormNo,Name,Father,CfLastName,Sex,uniq_id,BirthDate,Caste,CfAdmiCate,CfCetType,CfCetMk,app_date,CfQuotaId,CfState from " . TABLE_ICRREGN . " where CgCode='$CgCode' and CfCoId='$sel_course' and BatchNo='$sel_session' and EmId='$EmId' and Branch='$branch_name' ";
		$sql_stud="select FormNo,Name,Father,CfLastName,Sex,uniq_id,BirthDate,CgId,CfCoId from " . TABLE_ICRREGN . " where CgId='$sel_college' and  BatchNo='$sel_session' and EmId='$EmId'";

		$result_stud=fexecute($sql_stud);
		$i=1;
		while($fetch=farray_fetch($result_stud))
		{
			$FormNo=$fetch['FormNo'];
			$uniq_id=$fetch['uniq_id'];
			$Name=$fetch['Name'];
			$gender=$fetch['Sex'];
			$uniq_id=$fetch['uniq_id'];
			$stu_dob1=$fetch['BirthDate'];
			$stu_dob=substr($stu_dob1,0,10);
			$admi_date1=$fetch['app_date'];
			$admi_date=substr($admi_date1,0,10);
			$state_id=$fetch['CfState'];
			$sel_college = $fetch['CgId'];
		    $College = get_val("select Cgname from Colleges where CgId='$sel_college' limit 1","Cgname");
		    $m_sel_course = $fetch['CfCoId'];
		    $Course = get_val("select CoName from Courses where CfCoId='$m_sel_course' limit 1","CoName");
			if($delete!='#')
			{
				$delete="delete_form.php?FormNo=".$FormNo."&UniqId=".$uniq_id;
			}
			?>
			<tr>
				<td width="04%" style="text-align:center"><?php echo $i++;?></td>
				<td width="20%" style="padding-left:4px;"><?php echo  strtoupper($Name); ?></td>
				<td width="05%" style="text-align:center;">
					<?php 
						if($gender=='M'){ echo "Male";}
						elseif($gender=='F'){echo "Female";}
						elseif($gender=='T'){echo "TransGender";}
					?>
				</td>
				<td width="05%" style="text-align:center;"><?php echo date("d/m/Y", strtotime($stu_dob1)); ?></td>
				<td width="07%" style="padding-left:4px;"><?php echo $College; ?></td>
				<td width="15%" style="padding-left:4px;"><?php echo $Course; ?></td>
				<td width="05%" style="text-align:center">
					<a href="stud_reg_form.php?page=enroll&mode=view&FormNo=<? echo $FormNo; ?>&UniqId=<? echo $uniq_id;?>" data-toggle="tooltip" title="View Form">
						<i class="fa fa-eye" aria-hidden="true" style="color:black;font-size:15px;"></i>
					</a><? echo " | "; ?>
					<a href="stu_enrollement_pdf.php?FormNo=<? echo $FormNo; ?>&UniqId=<? echo $uniq_id;?>" target="_blank"  data-toggle="tooltip" title="PDF">
						<i class="fa fa-file-pdf-o" aria-hidden="true" style="color:black;font-size:15px;"></i>
					</a><? echo " | "; ?>
					<a href="stu_registration_pdf.php?FormNo=<? echo $FormNo; ?>&UniqId=<? echo $uniq_id;?>" target="_blank"  data-toggle="tooltip" title="Registration Card">
						<i class="fa fa-file-text-o" aria-hidden="true" style="color:black;font-size:15px;"></i>
					</a><? echo " | "; ?>
					<!-- <a href="#" onclick='return ajax_combo3("stu_enrollement_ajax.php","#app_list","#td_list","",".body_overlay","del","<? echo $FormNo; ?>")'  data-toggle="tooltip" title="Delete Record"> 
						<i class="fa fa-trash" aria-hidden="true" style="color:#DC143C;font-size:15px;"></i>
					</a> -->
					<a href="#" onclick='del_conf_stud("<? echo $FormNo;?>")'  data-toggle="tooltip" title="Delete Record">
						<i class="fa fa-trash" aria-hidden="true" style="color:#DC143C;font-size:15px;"></i>
					</a>
				</td>
			</tr>
		<? } ?>
		</tbody>
	</table>
</div>