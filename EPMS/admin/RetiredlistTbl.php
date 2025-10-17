<?
if($_SESSION['CgId']==""){
    $CgId=$sel_college;
}
?>
<div class="panel-body" style="background-color:#eeeeee;">
    <table id="myTable" class="table table-hover abc">
		<thead>
			<tr>
				<th style="padding: 2px;text-align:center;">No</th>
				<th style="padding: 2px; padding-left:5px;">Full Name</th>
				<th style="padding: 2px; padding-left:5px;">Mobile No.</th>
				<th style="padding: 2px; padding-left:5px;">Email Id</th>
				<th style="padding: 2px; padding-left:5px;">Date Of Birth</th>
				<th style="padding: 2px; padding-left:5px;">Date Of Retire</th>
				<th style="padding: 2px;text-align:center;">View Profile</th>
				<!--<th style="padding: 2px;text-align:center;" width="10%">Add Teaching Experience</th>-->
			</tr>
		</thead>
		<tbody>
		<? 
		
		    if($currentDate <= $dateToFifty) {
		        $result = $dateToFifty;
		    }
		    //echo $result;

			$condtition="";	
			if($_SESSION['froleid']) 
			{
				if ($sel_faculty!="") {
					$condtition=$condtition." and CfFacId='$sel_faculty'";
				}
				if ($sel_college!="") {
					$condtition=$condtition." and CgId='$sel_college' ";
				}
				
			}elseif ($_SESSION['CgId']) 
			{
				$CgId=$_SESSION['CgId'];
				$condtition=$condtition." and CgId='$CgId'";
			}
			
			$SqlTeacherProfile="select * from TeacherProfile where TId!='' $condtition order by Dob DESC";
			$ResTeacherProfile=fexecute($SqlTeacherProfile);
			while ($Data=farray_fetch($ResTeacherProfile))
			{
				
				extract($Data);
				if ($Dob!="0000-00-00") {
				$dob = new DateTime($Dob);
				//We need to compare the user's date of birth with today's date.
				$now = new DateTime();
				//Calculate the time difference between the two dates.
				$difference = $now->diff($dob);
				//Get the difference in years, as we are looking for the user's age.
				$age = $difference->y;
				//Print it out.
					if($age>64 or $IsRelieved=='4')
					{
						$ArrTId[]=$TId;
					}
				}
			}
			//print_r($ArrTId);
			$m_count=0;
			foreach ($ArrTId as $TId) 
			{
				$sql_fetch="select TId,TeacherId,FullName,MiddleName,LastName,Mobile,EmailId,Dob,IsRelieved from TeacherProfile where TId='$TId'";
				$res_sql=fexecute($sql_fetch);
				while ($Data_fetch=farray_fetch($res_sql)) 
				{
					extract($Data_fetch);
				 	$Dob = date('d-m-Y',strtotime($Dob));
				 	/*$dateToRetire = date('Y-m-d', strtotime($Dob . '+64 Years')); */
				 	$dateToRetire=get_val("select RetireDate from TeacherAcad where TeacherId='$TeacherId' limit 1","RetireDate");
				 	//echo "select RetireDate from TeacherAcad where TeacherId='$TeacherId' limit 1";
				 	//$dateToRetire = date('d-m-Y',strtotime($dateToRetire));
				 	//$dateToRetire = date_format($dateToRetire,'Y-m-d H:i:s');
				
				 	if ($IsRelieved=='4') {
				 		$color="color:blue;";
				 	}else{
				 		$color="color:red";
				 	}
		?>
			<tr style="font-size: 13px;">
				<td style="padding:2px;padding-top: 5px;text-align:center;"> <?php echo ++$m_count;?></td>
				<td style="padding:2px; padding-left:5px;"><?php echo $FullName." ".$MiddleName." ".$LastName;?></td>
				<td style="padding:2px; padding-left:5px;"><?php echo $Mobile;?></td>
				<td style="padding:2px; padding-left:5px;"><?php echo $EmailId;?></td>
				<td style="padding:2px; padding-left:5px;"><?php echo $Dob;?></td>
				<td style="padding:2px; padding-left:5px;"><?php echo $dateToRetire;?></td>
				<td style="padding:2px;text-align:center;">
					<a href='teacher_profile.php?mode=edit&TId=<?echo base64_encode($TId);?>&TeacherId=<?echo base64_encode($TeacherId);?>&Rel=4'><i class="fa fa-pencil-square" aria-hidden="true" style="color:black;font-size:18px;"></i></a>
				</td> 
			</tr>
		<? 
				}
			}
			if($m_count==0){
		?>
			<tr style="font-size: 13px;">
				<td colspan="5" style="padding:2px;padding-top: 5px;text-align:center; color:red;">No Records Found...!</td>
			</tr>
		<?
			}			
		?>
		</tbody>
	</table>
</div>