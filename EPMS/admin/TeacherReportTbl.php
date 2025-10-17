<div class="col-md-10 col-md-offset-1">
		<div class="row">
			<div class="">
				<table class="table mytable table-hover table-bordered table-inverse" style="margin-bottom:0px;width: 100%;">
					<tr style="background-color: #d8d6d4; color: Black;font-family:arial;">
						<th width="5%" style="text-align:center;">Sr No</th>
						<th width="40%" style="padding-left:10px;">Teacher Name</th>
						<th width="15%" style="padding-left:10px;">Mobile No</th>
						<th width="15%" style="padding-left:10px;">Email Id</th>
						<th width="15%" style="padding-left:10px;">Aadhar No</th>
						<th width="10%" style="padding-left:10px;">DOB</th>
					</tr>
				
					<? if ($sel_teacher_type=='NRT') {
						$Sql="select TId, FullName,MiddleName,LastName,Dob,Mobile,EmailId,Aadhaar from ". TABLE_TPROFILE . " where $Condition and TeacherTyp='N' and ProfileStat=''";
					}else{
						$Sql="select TId, FullName,MiddleName,LastName,Dob,Mobile,EmailId,Aadhaar from ". TABLE_TPROFILE . " where $Condition and TeacherTyp='$sel_teacher_type'";
						}
						$sql_res=fexecute($Sql);
						$no=1;
						$m_count=0;
						while ($data=farray_fetch($sql_res)) 
						{
							$m_count++;
							extract($data);
							$Dob=date("d-m-Y", strtotime($Dob));
					?>
					<tr>
						<td width="5%" style="text-align:center;">
							<? echo $no++;?>
						</td>
						<td width="40%" style="padding-left:10px;"><? echo $FullName." ". $MiddleName." ". $LastName;?></td>
						<td width="15%" style="padding-left:10px;"><? echo $Mobile;?></td>
						<td width="15%" style="padding-left:10px;"><? echo $EmailId;?></td>
						<td width="15%" style="padding-left:10px;"><? echo $Aadhaar;?></td>
						<td width="10%" style="padding-left:10px;"><? echo $Dob;?></td>
						
					</tr>
					<? } if($m_count==0){
					?>
						<tr style="font-size: 13px;">
							<td colspan="6" style="padding:2px;padding-top: 5px;text-align:center; color:red;">No Records Found...!</td>
						</tr>
					<?
					}	
					?>
					</table>
				
				<input type="hidden" name="CgId" value="<?echo $_SESSION['CgId']; ?>">
			</div>
		</div>
	</div>