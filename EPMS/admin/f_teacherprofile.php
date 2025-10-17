<?
	$ArrTeacherProfile=['TId', 'TeacherId', 'TeacherNo', 'Initial', 'FullName', 'MiddleName', 'LastName', 'FullNameF', 'MiddleNameF', 'LastNameF', 'Dob', 'Mobile', 'Aadhaar', 'Gender', 'EmailId', 'PhotoPath', 'Category',  'Pincode', 'Address', 'CgCode', 'CgId','TeacherTyp'];
	$HtmTeacherProfile=['TId', 'TeacherId', 'TeacherNo', 'sel_initial', 'FullName', 'MiddleName', 'LastName', 'FullNameF', 'MiddleNameF', 'LastNameF', 'tdob', 'tmobile', 'taadhar', 'sel_gender', 'temail', 'prof_img', 'sel_category', 'tpincode', 'tpadd', 'CgCode','sel_college','TeacherTyp'];
	$sql_TeacherProfile="select * from ". TABLE_TPROFILE ." where TId='$TId' limit 1";
	$res_TeacherProfile=fexecute($sql_TeacherProfile);
	$data_TeacherProfile=farray_fetch($res_TeacherProfile);
	foreach($ArrTeacherProfile as $key => $TeacherProfile)
	{
		$key=$HtmTeacherProfile[$key];
		$$key=$data_TeacherProfile[$TeacherProfile];
	}
	$ProfileStat=$data_TeacherProfile['ProfileStat'];
	$TeacherTyp=$data_TeacherProfile['TeacherTyp'];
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
					//$OnBlur='ajax_combo3("ajax_admin.php","#tprofile","#DivSetRtDate","",".body_overlay","birth_date");';
					input_type('Date of Birth','date','tdob','tdob',$tdob,'form-control input-sm','','','','',$disabled,'','','',"",$style,'','1'); // onblur=$OnBlur ?>
				<input type="hidden" name="hid_tdob" id="hid_tdob" value="<?echo $tdob;?>" />
			</div>
			
			<div class="form-group col-md-2">
				<? input_type('Mobile Number','number','tmobile','tmobile',$tmobile,'form-control input-sm','','10','','',$disabled,'','','','',$style,'','1'); ?>
			</div>
		</div>

		<div class="row">
			<div class="form-group col-md-2">
				<? input_type('Aadhaar Number','text','taadhar','taadhar',$taadhar,'form-control input-sm','','12','','',$disabled,'return IsNumber(event)','','','',$style,'','1'); ?>
			</div>
			<div class="form-group col-md-2">
				<? select_gender("1",'ajax_combo3("ajax_admin.php","#tprofile","#FemName","",".body_overlay","FemaleName")'); ?>
			</div>
			<div class="form-group col-md-4">
				<? input_type('Email ID','email','temail','temail',$temail,'form-control input-sm','','','','',$disabled,'','','','',$style,'','1'); ?>
			</div>
			<div class="form-group col-md-2">
				<? select_castecate('','','','','form-control input-sm',$disabled,'','','1'); ?>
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
				
				if ($TeacherTyp=='OST') 
				{
					$NonAff_CgId=1;
				}
				$CfFacId=get_val("select CfFacId from ". TABLE_TPROFILE ." where TId='$TId' and TeacherId='$TeacherId' limit 1","CfFacId");
				
				$condition=" where CfFcId='$CfFacId'";
				if ($CfFacId=="" and $_SESSION['fac_id']!="") {
					$FacId=$_SESSION['fac_id'];
					$FacId=explode(',',$FacId);
					$condition=" where CfFcId in ( '" . implode($FacId, "', '") . "' )";
				} 
				select_college('','','','form-control input-sm','',$condition,'Current Working College','','1','','','','','',$NonAff_CgId);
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
<?require("f_teacherchngrqst.php");?>
<?
//For Validating The Personal Details Fields Which Are Included In Change Request...
$ArrActiveStat[]="Y";
if($ProfileStat!="NA" and $ProfileStat!=""){
	$ArrActiveStat[]="P";
}
$sql_ValFlds="select FieldName, HtmlName, SaveTblName, SaveTblColumn from CtChngReqstField where SaveTblName='TeacherProfile' and IsActive in ( '" . implode($ArrActiveStat, "', '") . "' )";
$res_ValFlds=fexecute($sql_ValFlds);
while($data_ValFlds=farray_fetch($res_ValFlds))
{
	//Array Of Fields For Validation In Personal Details Tab...
	$Arr_HtmlName_PD[]=$HtmlName_PD=$data_ValFlds['HtmlName'];
	$Arr_FieldName_PD[]=$FieldName_PD=$data_ValFlds['FieldName'];
	$Arr_SaveTblName_PD[]=$data_ValFlds['SaveTblName'];
	$Arr_SaveTblColumn_PD[]=$data_ValFlds['SaveTblColumn'];
}
$tp_empty="True";
foreach($Arr_SaveTblName_PD as $stkey => $stval)
{
	$chkempty=get_val("select ".$Arr_SaveTblColumn_PD[$stkey]." from ".$stval." where TeacherId='$TeacherId' limit 1",$Arr_SaveTblColumn_PD[$stkey]);
	if($chkempty=="")
	{
		$tp_empty="False";
		?><input type="hidden" name="Arr_HtmlName_PD[]" value="<?echo $Arr_HtmlName_PD[$stkey];?>" /><?
		?><input type="hidden" name="Arr_FieldName_PD[]" value="<?echo $Arr_FieldName_PD[$stkey];?>" /><?
	}
}
?>
<input type="hidden" name="Blank1" id="Blank1" value="Blank" />
<input type="hidden" name="Arr_HtmlName_PD[]" value="Blank1" />
<input type="hidden" name="Arr_FieldName_PD[]" value="Blank1" />
<input type="hidden" name="tp_empty" id="tp_empty" value="<?echo $tp_empty;?>" />
<script>
$(document).ready(function (e) {
	/* var ProfileStat=$("#ProfileStat").val();
	if(ProfileStat!="NA" && ProfileStat!="")
	{ */
		var hid_elements = document.tprofile.elements['Arr_HtmlNameDisbl[]'];
		for(var i=0; i < hid_elements.length; i++)
		{
			var a=hid_elements[i].value;
			$("#"+a).attr("disabled",true);
		}
	/* } */
});
</script>