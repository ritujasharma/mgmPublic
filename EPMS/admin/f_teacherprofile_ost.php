<?
	$ArrTeacherProfile=['TId', 'TeacherId', 'TeacherNo', 'Initial', 'FullName', 'MiddleName', 'LastName', 'FullNameF', 'MiddleNameF', 'LastNameF', 'Dob', 'Mobile', 'Aadhaar', 'Gender', 'EmailId', 'PhotoPath', 'Category',  'Pincode', 'Address', 'CgCode', 'CgId'];
	$HtmTeacherProfile=['TId', 'TeacherId', 'TeacherNo', 'sel_initial', 'FullName', 'MiddleName', 'LastName', 'FullNameF', 'MiddleNameF', 'LastNameF', 'tdob', 'tmobile', 'taadhar', 'sel_gender', 'temail', 'prof_img', 'sel_category', 'tpincode', 'tpadd', 'CgCode','sel_college'];
	$sql_TeacherProfile="select * from ". TABLE_TPROFILE ." where TId='$TId' limit 1";
	$res_TeacherProfile=fexecute($sql_TeacherProfile);
	$data_TeacherProfile=farray_fetch($res_TeacherProfile);
	foreach($ArrTeacherProfile as $key => $TeacherProfile)
	{
		$key=$HtmTeacherProfile[$key];
		$$key=$data_TeacherProfile[$TeacherProfile];
	}
	$ProfileStat=$data_TeacherProfile['ProfileStat'];
	if($tpincode==0){$tpincode="";}
?>
<input type="hidden" name="ProfileStat" id="ProfileStat" value="<?echo $ProfileStat;?>" />
<div class="row">
	<div class="col-md-10">
		<div class="row">
			<div class="form-group col-md-2">
				<? select_initial($condition,'','','','form-control input-sm',$disabled); ?>
			</div>
			<div class="form-group col-md-2">
				<? input_type('First Name','text','FullName','FullName',$FullName,'form-control input-sm','','','','',$disabled,'','','','','text-transform:uppercase','','1'); ?>
			</div>
			<div class="form-group col-md-2">
				<? input_type('Middle Name','text','MiddleName','MiddleName',$MiddleName,'form-control input-sm','','','','',$disabled,'','','','','text-transform:uppercase',''); ?>
			</div>
			<div class="form-group col-md-2">
				<? input_type('Last Name','text','LastName','LastName',$LastName,'form-control input-sm','','','','',$disabled,'','','','','text-transform:uppercase','','1'); ?>
			</div>
			<div class="form-group col-md-2">
				<? 
					//$OnBlur='ajax_combo3("teacher_profile_ost_save.php","#tprofile","#DivSetRtDate","",".body_overlay","birth_date");';
					input_type('Date of Birth','date','tdob','tdob',$tdob,'form-control input-sm','','','','',$disabled,'','','',"",$style,'','1'); // onblur=$OnBlur ?>
				<input type="hidden" name="hid_tdob" id="hid_tdob" value="<?echo $tdob;?>" />
			</div>
			
			<div class="form-group col-md-2">
				<? input_type('Mobile Number','number','tmobile','tmobile',$tmobile,'form-control input-sm','','10','','',$disabled,'','','','',$style,'','1'); ?>
			</div>
		</div>

		<div class="row">
			<div class="form-group col-md-2">
				<? input_type('Aadhaar Number','text','taadhar','taadhar',$taadhar,'form-control input-sm','','12','','',$disabled,'return IsNumber(event)','','','',$style,''); ?>
			</div>
			<div class="form-group col-md-2">
				<? select_gender("1",'ajax_combo3("teacher_profile_ost_save.php","#tprofile","#FemName","",".body_overlay","FemaleName")'); ?>
			</div>
			<div class="form-group col-md-4">
				<? input_type('Email ID','email','temail','temail',$temail,'form-control input-sm','','','','',$disabled,'','','','',$style,'','1'); ?>
			</div>
			<div class="form-group col-md-2">
				<? select_castecate('','','','','form-control input-sm',$disabled,'',''); ?>
			</div>
			<div class="form-group col-md-2">
				<? input_type('Pincode','text','tpincode','tpincode',$tpincode,'form-control input-sm','','6','','',$disabled,'return IsNumber(event)','','','',$style); ?>
			</div>
		</div>
		
		<div class="row" id="FemName">
			<?if($sel_gender=="F"){?>
				<div class="form-group col-md-2">
					<div style="padding-top:25px;"><label>Name Before Marriage:</label></div>
				</div>
				<div class="form-group col-md-2">
					<? input_type('First Name','text','FullNameF','FullNameF',$FullNameF,'form-control input-sm','','','','',$disabled,'','','','','text-transform:uppercase','',''); ?>
				</div>
				<div class="form-group col-md-2">
					<? input_type('Middle Name','text','MiddleNameF','MiddleNameF',$MiddleNameF,'form-control input-sm','','','','',$disabled,'','','','','text-transform:uppercase',''); ?>
				</div>
				<div class="form-group col-md-2">
					<? input_type('Last Name','text','LastNameF','LastNameF',$LastNameF,'form-control input-sm','','','','',$disabled,'','','','','text-transform:uppercase','',''); ?>
				</div>
			<?}?>
		</div>
		
		<div class="row">
			<div class="form-group col-md-8">
				<? input_type('Permanent Residential Address','text','tpadd','tpadd',$tpadd,'form-control input-sm','','','','',$disabled,'','','','',$style); ?>
			</div>
			<div class="form-group col-md-4">
				<?
					$CfFacId=get_val("select CfFacId from ". TABLE_TPROFILE ." where TId='$TId' and TeacherId='$TeacherId' limit 1","CfFacId");
					if(COLLEGE_MASTER_MODE=='HELATH_SCIENCE')
					{
						$condition=" where CfFcId='$CfFacId'";
					}
					else
					{
						$condition=" where CfFcId like '%|$CfFacId|%'";
					}
					if ($CfFacId=="" and $_SESSION['fac_id']!="") {
						$FacId=$_SESSION['fac_id'];
						$FacId=explode(',',$FacId);
						$condition=" where CfFcId in ( '" . implode($FacId, "', '") . "' )";
					} 
					select_college('','','','form-control input-sm',$disabled,$condition,'Current Working College','','1','','','','','','1');
					$condition="";
				?>
				<input type="hidden" id="Rel" name="Rel" value="<?echo $Rel; ?>">
			</div>
		</div>
	</div>
	<div class="col-md-2">
			<div class="row">
				<div class="form-group col-md-12 text-center" id="targetLayer">
					<?
						if($prof_img!=""){
							$DocPath="../TeacherDoc/".$prof_img;
							if(!file_exists($DocPath)){
								$DocPath="../images/noimage.jpg";
								$prof_img="";
							}
						}
						else{
							$DocPath="../images/noimage.jpg";
							$prof_img="";
						}
						$time = date("H:i:s");
					?>
					<img id="profile_img" name="profile_img" src="<?echo $DocPath;?>?time=<?=$time;?>" width="150px" height="135px" alt="Profile Image" />
				</div>
			</div>
			<?if($prof_img!=""){?>
			<input type="hidden" name="IsProfile" id="IsProfile" value="<?echo $prof_img;?>" />
			<?}else{?>
			<input type="hidden" name="IsProfile" id="IsProfile" value="" />
			<?}?>
			<div class="row">
				<div class="form-group col-md-12">
					<? input_type('','file','prof_img','prof_img',$prof_img,'form-control input-sm','','','','','','','','onchange="showPreview(this);ChkProfPic(this);"','',$style,'',''); ?>
					<span style="color:red;"><b>Note: </b>Profile photo size must be less than 50Kb and must be in .jpg format.</span>
				</div>
			</div>
	</div>
</div>
<div class="row">
	<div class="col-md-10">
		<div class="loader_pers_det" style="display:none;">
			<img src="../images/loading.gif" alt="Loading..." width="40px" height="30px">
		</div>
	<?	
		if(($resupd_TeacherProfile or $sql_res) and $is_ajax=="True")
		{
			echo "<h5 id='div_pers_msg' style='color:green; margin-bottom:0px;'><b>Personal Details Updated Successfully...!</b></h5>";
		}elseif((!$resupd_TeacherProfile or $sql_res) and $is_ajax=="True")
		{
			echo "<h5 id='div_pers_msg' style='color:red; margin-bottom:0px;'><b>Something Went Wrong, Please Try Again...!</b></h5>";
		}
	?>
	</div>
	<div class="col-md-2">
		<button type="button" style="float:right;" class="btn btn-primary btn-sm" name="btn_pers_det" id="btn_pers_det" onclick="return val_pers_det();">Save Personal Details</button>
	</div>
</div>