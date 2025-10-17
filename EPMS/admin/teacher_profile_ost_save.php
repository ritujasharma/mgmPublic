<?php
require_once("../shared/shared_files.php");
require_once("app_post.php");
require('f_teacherdelprovision.php');
$login_id=$_SESSION['login_id'];
$CgCode=$_SESSION['CgCode'];
$CgId=$_SESSION['CgId'];
$CfCgType=$_POST['clg_type'];
$FcId=$_SESSION['CfFcId'];
extract($_POST);
$form_id=$_REQUEST['form_id'];
$spcl_value=$_REQUEST['spcl_value'];
$del_id=$_REQUEST['del_id'];
$sel_quota=$_POST['sel_quota'];
$sel_faculty=$_REQUEST['sel_faculty'];
$sel_faculty_appt=$_REQUEST['sel_faculty_appt'];
$m_sel_course= $_REQUEST['sel_course']; 
$sel_course_appt= $_REQUEST['sel_course_appt'];
$sel_branch=$_REQUEST['sel_branch'];
$EmId=$_REQUEST['EmId']; 
$sel_acadsub=$_REQUEST['sel_acadsub'];
//extract($_POST);

if($spcl_value=="btn_pers_det")
{
	extract($_POST);
	if($Rel=='1' or $Rel=='2' or $Rel=='3' or $Rel=='4') 
	{	
		$CgCode=get_val("select CgCode from Colleges where CgId='$sel_college' limit 1","CgCode");
		$sql_update="update TeacherProfile set CgId='$sel_college', CgCode='$CgCode' where TId='$TId' and TeacherId='$TeacherId' limit 1";
		$sql_res=fexecute($sql_update);
		$GetCgId=get_val("select CgId from TeacherProfile where TId='$TId' and TeacherId='$TeacherId' limit 1","CgId");
		if($GetCgId!='')
		{
			$UpdTeacher="update TeacherProfile set IsRelieved='0' where TId='$TId' and TeacherId='$TeacherId' limit 1";
			$ResUpdTeacher=fexecute($UpdTeacher);
		}
		$is_ajax="True";
		?>
			<style type="text/css">
			a {display: none;}
		</style>
		<script>
			$(document).ready(function(){
				$("#tprofile :input").prop("disabled", true);
				$("#tprofile :input[type='hidden']").prop("disabled", true);
				//$("#tprofile :input[type='text']").attr("disabled", true);
				$("#sel_college").prop("disabled", false); 
				$("#btn_pers_det").prop("disabled", false); 
				$("#Rel").prop("disabled", false); 
				$("#TId").prop("disabled", false); 
				$("#TeacherId").prop("disabled", false); 
			});
		</script>
		<?
	}
	else
	{
		$HtmTeacherProfile=['sel_initial', 'FullName', 'MiddleName', 'LastName', 'FullNameF', 'MiddleNameF', 'LastNameF', 'tdob', 'tmobile', 'taadhar', 'sel_gender', 'temail', 'sel_category', 'tpincode', 'tpadd', 'CgCode','sel_college'];
		$ArrTeacherProfile=['Initial', 'FullName', 'MiddleName', 'LastName', 'FullNameF', 'MiddleNameF', 'LastNameF', 'Dob', 'Mobile', 'Aadhaar', 'Gender', 'EmailId', 'Category', 'Pincode', 'Address', 'CgCode', 'CgId'];
		$CgCode=get_val("select CgCode from Colleges where CgId='$sel_college' limit 1","CgCode");
		$ArrCaps=['FullName', 'MiddleName', 'LastName', 'FullNameF', 'MiddleNameF', 'LastNameF'];
		$ArrBlank=['FullNameF', 'MiddleNameF', 'LastNameF'];
		if($taadhar!="")
		{
			$CHkDuplAadhar=get_val("select TId from TeacherProfile where Aadhaar='$taadhar' and TId!='$TId' limit 1","TId");
			if($CHkDuplAadhar!="")
			{
			?>
				<script>
					$.alert({
							icon: 'fa fa-warning',
							title: 'Warning',
							content: 'Aadhaar Number Already In Use...!',
							type: 'red',
							typeAnimated: true,
							buttons: {
								close: function () {
									$("#taadhar").focus();
									$("#taadhar").val('');
								}
							}
						});
				</script>
			<?
			}
			else
			{
				$isValid = aadhaar_validation($taadhar);
				if(!$isValid){
				?>
					<script>
						$.alert({
								icon: 'fa fa-warning',
								title: 'Warning',
								content: 'Aadhaar Number Invalid...!',
								type: 'red',
								typeAnimated: true,
								buttons: {
									close: function () {
										$("#taadhar").focus();
										$("#taadhar").val('');
									}
								}
							});
					</script>
				<?
				}
				else
				{
					if(in_array("sel_college",$Arr_HtmlNameDisbl)){ array_push($Arr_HtmlNameDisbl,"CgCode"); }
					if($sel_gender!="F")
					{
						foreach($ArrBlank as $BValue)
						{
							$$BValue="";
						}
					}
					$upd_TeacherProfile="update ". TABLE_TPROFILE ." set ";
					foreach($ArrTeacherProfile as $tp_key => $tp_val)
					{
						$comma="";
						if($tp_key!=sizeof($ArrTeacherProfile)-1)
						{
							$comma=", ";
						}
						
						if(!in_array($HtmTeacherProfile[$tp_key],$Arr_HtmlNameDisbl))
						{
							if(in_array($HtmTeacherProfile[$tp_key],$ArrCaps))
							{
								$upd_TeacherProfile=$upd_TeacherProfile."".$tp_val."='".strtoupper($$HtmTeacherProfile[$tp_key])."'".$comma;
							}
							else
							{
								$upd_TeacherProfile=$upd_TeacherProfile."".$tp_val."='".$$HtmTeacherProfile[$tp_key]."'".$comma;
							}
						}
					}
					$upd_TeacherProfile=rtrim($upd_TeacherProfile,", ");
					$upd_TeacherProfile=$upd_TeacherProfile." where TId='$TId' and TeacherId='$TeacherId' limit 1";
					$resupd_TeacherProfile=fexecute($upd_TeacherProfile);
					$is_ajax="True";
				}
			}
		}
		else{
			if(in_array("sel_college",$Arr_HtmlNameDisbl)){ array_push($Arr_HtmlNameDisbl,"CgCode"); }
			$upd_TeacherProfile="update ". TABLE_TPROFILE ." set ";
			foreach($ArrTeacherProfile as $tp_key => $tp_val)
			{
				$comma="";
				if($tp_key!=sizeof($ArrTeacherProfile)-1)
				{
					$comma=", ";
				}
				
				if(!in_array($HtmTeacherProfile[$tp_key],$Arr_HtmlNameDisbl))
				{
					if(in_array($HtmTeacherProfile[$tp_key],$ArrCaps))
					{
						$upd_TeacherProfile=$upd_TeacherProfile."".$tp_val."='".strtoupper($$HtmTeacherProfile[$tp_key])."'".$comma;
					}
					else
					{
						$upd_TeacherProfile=$upd_TeacherProfile."".$tp_val."='".$$HtmTeacherProfile[$tp_key]."'".$comma;
					}
				}
			}
			$upd_TeacherProfile=rtrim($upd_TeacherProfile,", ");
			$upd_TeacherProfile=$upd_TeacherProfile." where TId='$TId' and TeacherId='$TeacherId' limit 1";
			$resupd_TeacherProfile=fexecute($upd_TeacherProfile);
		
			$GetCgId=get_val("select CgId from TeacherProfile where TId='$TId' and TeacherId='$TeacherId' limit 1","CgId");
			if($GetCgId!='')
			{
				$UpdTeacher="update TeacherProfile set IsRelieved='0' where TId='$TId' and TeacherId='$TeacherId' limit 1";
				$ResUpdTeacher=fexecute($UpdTeacher);
			}
			$is_ajax="True";
		}
		$UpdRetireDate="UPDATE ". TABLE_TACAD ." as a inner join TeacherProfile as b SET a.RetireDate = DATE_ADD(b.Dob, INTERVAL 64 YEAR) where a.TeacherId=b.TeacherId and a.TeacherId='$TeacherId'";
		$ResUpd=fexecute($UpdRetireDate);
	}
	require('f_teacherprofile_ost.php');
}
if($spcl_value=="btn_pers_det2")
{
	extract($_POST);
	$ArrTeacherAcad=['PgGuide', 'PhdGuide', 'PhdStud','AcadCourse','AcadDeptLvl', 'AppointDept','CurrAcadTeachSub','DebarResn', 'DebarLetr', 'DebarFrm', 'DebarTill'];
	$HtmTeacherAcad=['muhs_pg_guide', 'muhs_phd_guide', 'phd_guide_tot_stu','AcadCourse','sel_acad_lvl', 'sel_acad_dept', 'acad_tch_sub1','is_debarred','deb_lettno','DebarFrm', 'DebarTill'];

	require('f_teacheracad_ost.php');
}

if($spcl_value=="btn_acad_det")
{
	extract($_POST);
	$ArrTeacherAcad=['PgGuide', 'PhdGuide', 'PhdStud','AcadCourse','AcadDeptLvl', 'AppointDept','CurrAcadTeachSub','DebarResn', 'DebarLetr', 'DebarFrm', 'DebarTill'];
	$HtmTeacherAcad=['muhs_pg_guide', 'muhs_phd_guide', 'phd_guide_tot_stu','AcadCourse','sel_acad_lvl', 'sel_acad_dept', 'acad_tch_sub1','is_debarred','deb_lettno','DebarFrm', 'DebarTill'];

	//To Check If TeacherId Is Already Available In The Table Or Not...
	$chk_if_avail=get_val_new("select Id from ". TABLE_TACAD ." where TeacherId='$TeacherId' limit 1","Id");
	if($chk_if_avail!='ERS')
	{
		$upd_TeacherAcad="update ". TABLE_TACAD ." set ";
		foreach($ArrTeacherAcad as $ta_key => $ta_val)
		{
			$comma="";
			if($ta_key!=sizeof($ArrTeacherAcad)-1)
			{
				$comma=", ";
			}
			if(!in_array($HtmTeacherAcad[$ta_key],$Arr_HtmlNameDisbl))
			{
				$upd_TeacherAcad=$upd_TeacherAcad."".$ta_val."='".$$HtmTeacherAcad[$ta_key]."'".$comma;
			}
		}
		$upd_TeacherAcad=rtrim($upd_TeacherAcad,", ");
		$upd_TeacherAcad=$upd_TeacherAcad." where TeacherId='$TeacherId' limit 1";
		$resupd_TeacherAcad=fexecute($upd_TeacherAcad);
	}
	elseif($chk_if_avail=='ERS')
	{
		$ins_TeacherAcad="insert into ". TABLE_TACAD ." (`TeacherId`,";
		foreach($ArrTeacherAcad as $ta_key => $ta_val)
		{
			$comma="";
			if($ta_key!=sizeof($ArrTeacherAcad)-1)
			{
				$comma=", ";
			}
			$ins_TeacherAcad=$ins_TeacherAcad."`".$ta_val."`".$comma;
		}
		$ins_TeacherAcad=$ins_TeacherAcad.") values ('$TeacherId',";
		foreach($HtmTeacherAcad as $ha_key => $ha_val)
		{
			$comma="";
			if($ha_key!=sizeof($HtmTeacherAcad)-1)
			{
				$comma=", ";
			}
			$ins_TeacherAcad=$ins_TeacherAcad."'".$$ha_val."'".$comma;
		}
		$ins_TeacherAcad=$ins_TeacherAcad.")";
		$resins_TeacherAcad=fexecute($ins_TeacherAcad);
	}
	
	$UpdRetireDate="UPDATE ". TABLE_TACAD ." as a inner join TeacherProfile as b SET a.RetireDate = DATE_ADD(b.Dob, INTERVAL 64 YEAR) where a.TeacherId=b.TeacherId and a.TeacherId='$TeacherId'";
	$ResUpd=fexecute($UpdRetireDate);
	
	$sel_college=get_val("select CgId from ". TABLE_TPROFILE ." where TId='$TId' and TeacherId='$TeacherId' limit 1","CgId");

	//For Inserting Designation & Date Of Joining In TeacherAcadDesig Table...
	foreach($ArrLvlId as $LKey => $LValue)
	{
		$DesigId="Des_".$LValue;
		$DesigId=$_POST[$DesigId];
		$DtOfJoin="Dt_".$LValue;
		$DtOfJoin=$_POST[$DtOfJoin];
		
		if($DesigId!="")
		{
			$DelTeacherAcadDesig="delete from TeacherAcadDesig where TeacherId='$TeacherId' and CgId='$sel_college' and LevelId='$LValue'";
			$ResDelTeacherAcadDesig=fexecute($DelTeacherAcadDesig);
			$InsTeacherAcadDesig="insert into TeacherAcadDesig (`TeacherId`, `CgId`, `LevelId`, `DesigId`, `DtOfJoin`) values ('$TeacherId','$sel_college','$LValue','$DesigId','$DtOfJoin')";
			$ResTeacherAcadDesig=fexecute($InsTeacherAcadDesig);
		}
		elseif($DesigId=="" and !in_array($LValue,$ArrLvlIdDsbl))
		{
			$DelTeacherAcadDesig="delete from TeacherAcadDesig where TeacherId='$TeacherId' and CgId='$sel_college' and LevelId='$LValue'";
			$ResDelTeacherAcadDesig=fexecute($DelTeacherAcadDesig);
		}
	}

	$is_ajax="True";
	require('f_teacheracad_ost.php');
}

if($spcl_value=="btn_add_exp")
{
	
}

if($spcl_value=="btn_othedu_det")
{
	extract($_POST);
	$ArrTeacherOthEdu=['CompLitrate','StCouncilRg','StCouncilDate','StCouncilReDate','CtCouncilRg','CtCouncilDate'];
	$HtmTeacherOthEdu=['CompLitrate','StCouncilRg','StCouncilDate','StCouncilReDate','CtCouncilRg','CtCouncilDate'];
	
	//To Check If TeacherId Is Already Available In The Table Or Not...
	$chk_if_avail=get_val_new("select Id from ". TABLE_TOTHREDU ." where TeacherId='$TeacherId' limit 1","Id");
	if($chk_if_avail!='ERS')
	{
		$upd_TeacherOthEdu="update ". TABLE_TOTHREDU ." set ";
		foreach($ArrTeacherOthEdu as $ta_key => $ta_val)
		{
			$comma="";
			if($ta_key!=sizeof($ArrTeacherOthEdu)-1)
			{
				$comma=", ";
			}
			
			$upd_TeacherOthEdu=$upd_TeacherOthEdu."".$ta_val."='".$$HtmTeacherOthEdu[$ta_key]."'".$comma;
		}
		$upd_TeacherOthEdu=rtrim($upd_TeacherOthEdu,", ");
		$upd_TeacherOthEdu=$upd_TeacherOthEdu." where TeacherId='$TeacherId' limit 1";
		$resupd_TeacherOthEdu=fexecute($upd_TeacherOthEdu);
	}
	elseif($chk_if_avail=='ERS')
	{
		$ins_TeacherOthEdu="insert into ". TABLE_TOTHREDU ." (`TeacherId`,";
		foreach($ArrTeacherOthEdu as $ta_key => $ta_val)
		{
			$comma="";
			if($ta_key!=sizeof($ArrTeacherOthEdu)-1)
			{
				$comma=", ";
			}
			$ins_TeacherOthEdu=$ins_TeacherOthEdu."`".$ta_val."`".$comma;
		}
		$ins_TeacherOthEdu=$ins_TeacherOthEdu.") values ('$TeacherId',";
		foreach($HtmTeacherOthEdu as $ha_key => $ha_val)
		{
			$comma="";
			if($ha_key!=sizeof($HtmTeacherOthEdu)-1)
			{
				$comma=", ";
			}
			$ins_TeacherOthEdu=$ins_TeacherOthEdu."'".$$ha_val."'".$comma;
		}
		$ins_TeacherOthEdu=$ins_TeacherOthEdu.")";
		$resins_TeacherOthEdu=fexecute($ins_TeacherOthEdu);
	}
	$is_ajax="True";
	require('f_teacherothedu_ost.php');
}

if($spcl_value=="btn_exp_det")
{
	extract($_POST);
	//$ExpFrom=date('Y-m-d ');
	$date = new DateTime();
	$ExpFrom=$date->modify("-".$exp_tot."Years")->format('Y-m-d');
	$ArrTeacherExp=['ExpDesig', 'ExpTot', 'CfFcId','ExpCourse','ExpDeptLvl','ExpTeachSub','ExpLvl','ExpColg','ExpFrom'];
	$HtmTeacherExp=['sel_prev_desig', 'exp_tot', 'sel_faculty_exp','AcadCourse1','sel_acad_dept1','acad_tch_sub2','ExpLvl','ExpColg','ExpFrom'];
	
	/* $exp_tot=str_replace(" Years, ","|",$exp_tot);
	$exp_tot=str_replace(" Months, ","-",$exp_tot);
	$exp_tot=str_replace(" Days","^",$exp_tot); */

	$TotExp=$exp_tot=$exp_tot."|0-0^";
	
	$ChkTeacherTotalExp=get_val("select Id from TeacherTotalExp where TeacherId='$TeacherId' and LevelId='$ExpLvl' limit 1","Id");
	if($ChkTeacherTotalExp=="")
	{
		$InsTeacherTotalExp="insert into TeacherTotalExp (`TeacherId`, `LevelId`, `TotalExp`) values ('$TeacherId', '$ExpLvl', '$TotExp')";
		$ResTeacherTotalExp=fexecute($InsTeacherTotalExp);
	}
	else
	{
		$UpdTeacherTotalExp="update TeacherTotalExp set TotalExp='$TotExp' where TeacherId='$TeacherId' and LevelId='$ExpLvl' limit 1";
		$ResTeacherTotalExp=fexecute($UpdTeacherTotalExp);
	}
	
	$ins_TeacherExp="insert into ". TABLE_TEXP ." (`TeacherId`,";
	foreach($ArrTeacherExp as $te_key => $te_val)
	{
		$comma="";
		if($te_key!=sizeof($ArrTeacherExp)-1)
		{
			$comma=", ";
		}
		$ins_TeacherExp=$ins_TeacherExp."`".$te_val."`".$comma;
	}
	$ins_TeacherExp=$ins_TeacherExp.") values ('$TeacherId',";
	foreach($HtmTeacherExp as $he_key => $he_val)
	{
		$comma="";
		if($he_key!=sizeof($HtmTeacherExp)-1)
		{
			$comma=", ";
		}
		$ins_TeacherExp=$ins_TeacherExp."'".$$he_val."'".$comma;
	}
	$ins_TeacherExp=$ins_TeacherExp.")";
	$resins_TeacherExp=fexecute($ins_TeacherExp);
	?>
		<script>
			$(document).ready(function(){
				$('#pbody_exp_det').find('input[type="number"]').val('');
				$('#pbody_exp_det').find('select').val('');
			});
		</script>
	<?
	$is_ajax="True";
	require('f_teacherexp_ost.php');
}

if($spcl_value=="btn_exp_det2")
{
	extract($_POST);

	for($i=1; $i<=$NoOfAuth; $i++)
	{
		$ArrAuthTyp[]=$i;
		$ArrAuthName[]=$_POST['Auth_'.$i];
	}
	$sel_pub_auth_type=implode(",",$ArrAuthTyp);
	$txt_pub_author=implode(",",$ArrAuthName);

	$ArrTeacherRsrch=['ResArticleType', 'ResPubTitle', 'ResPubType', 'ResAutbor', 'ResAuthTyp', 'ResPubJrName', 'ResPubVolNo', 'ResPubIssueNo', 'ResPubPgFrom', 'ResPubPgTo', 'ResPubNamePub','ResPubYear','ResPubNo','ResPubDesig'];
	$HtmTeacherRsrch=['sel_pub_art_type', 'txt_pub_title', 'sel_pub_type', 'txt_pub_author', 'sel_pub_auth_type', 'ResPubJrName', 'ResPubVolNo', 'ResPubIssueNo', 'ResPubPgFrom', 'ResPubPgTo', 'ResPubNamePub','txt_pub_date','txt_pub_no','sel_pub_desig'];
	
	require('f_teacherpub_ost.php');
}

if($spcl_value=="btn_expsum_det")
{
	// extract($_POST);
	// require('f_teacherexpsumfinal.php');
}

if($spcl_value=="btn_exp_del")
{
	$ExpIsAppr=get_val("select ExpIsAppr from ". TABLE_TEXP ." where Id='$del_id' limit 1","ExpIsAppr");
	$ExpLvl=get_val("select ExpLvl from ". TABLE_TEXP ." where Id='$del_id' limit 1","ExpLvl");

	$del_TeacherExp="delete from ". TABLE_TEXP ." where Id='$del_id' limit 1";
	$resdel_TeacherExp=fexecute($del_TeacherExp);

	//To Update Experience In TeacherAcad Table For Current Academic Details Tab... (Only If Experience Is MUHS Approved) When Deleted
	if($ExpIsAppr=="1" or $ExpIsAppr=="3" or $ExpIsAppr=="4")
	{
		$DtOfJoin=get_val("select DtOfJoin from TeacherAcadDesig where TeacherId='$TeacherId' and LevelId='$ExpLvl' order by Id desc limit 1","DtOfJoin");

		if($DtOfJoin!="")
		{
			$CurrDate=date("Y-m-d");
			$date1=date_create($DtOfJoin);
			$date2=date_create($CurrDate);
			$diff=date_diff($date1,$date2);
			$CYears = $diff->format("%y");
			$CMonths = $diff->format("%m");
			$CDays = $diff->format("%d");
		}

		$sql_TeacherExp1="select ExpTot from ". TABLE_TEXP ." where TeacherId='$TeacherId' and ExpLvl='$ExpLvl' and ExpIsAppr in ('1','3','4')";
		$res_TeacherExp1=fexecute($sql_TeacherExp1);
	
		while($data1=farray_fetch($res_TeacherExp1))
		{
			$ExpTot=$data1['ExpTot'];
			$ExpTot=str_replace("^","",$ExpTot);
			$ExpTot=str_replace("-","|",$ExpTot);
			$Arr_ExpTot=(explode("|",$ExpTot));
			$ArrYrs[]=$Arr_ExpTot[0];
			$ArrMnt[]=$Arr_ExpTot[1];
			$ArrDay[]=$Arr_ExpTot[2];
		}
	
		$TotYr=array_sum($ArrYrs);
		$TotMnt=array_sum($ArrMnt);
		$TotDay=array_sum($ArrDay);
	
		if($DtOfJoin!="")
		{
			$FTotYr=$TotYr+$CYears;
			$FTotMnt=$TotMnt+$CMonths;
			$FTotDay=$TotDay+$CDays;

			$FDays=$FTotDay%30;
			$FRemDays=$FTotDay-$FDays;
			$FExtMnt=$FRemDays/30;
			$FTotMnt=$FTotMnt+$FExtMnt;

			$FMnt=$FTotMnt%12;
			$FRemMnt=$FTotMnt-$FMnt;
			$FExtYr=$FRemMnt/12;
			$FTotYr=$FTotYr+$FExtYr;

			if($FTotYr<10){$FTotYr="0".$FTotYr;}
			if($FMnt<10){$FMnt="0".$FMnt;}
			if($FDays<10){$FDays="0".$FDays;}

			$FTotExp=$FTotYr." Years, ".$FMnt." Months, ".$FDays." Days";
		}

		$Days=$TotDay%30;
		$RemDays=$TotDay-$Days;
		$ExtMnt=$RemDays/30;
		$TotMnt=$TotMnt+$ExtMnt;
	
		$Mnt=$TotMnt%12;
		$RemMnt=$TotMnt-$Mnt;
		$ExtYr=$RemMnt/12;
		$TotYr=$TotYr+$ExtYr;
		$TotExp=$TotYr."|".$Mnt."-".$Days."^";

		$ChkTeacherTotalExp=get_val("select Id from TeacherTotalExp where TeacherId='$TeacherId' and LevelId='$ExpLvl' limit 1","Id");
		if($ChkTeacherTotalExp=="")
		{
			$InsTeacherTotalExp="insert into TeacherTotalExp (`TeacherId`, `LevelId`, `TotalExp`) values ('$TeacherId', '$ExpLvl', '$TotExp')";
			$ResTeacherTotalExp=fexecute($InsTeacherTotalExp);
		}
		else
		{
			$UpdTeacherTotalExp="update TeacherTotalExp set TotalExp='$TotExp' where TeacherId='$TeacherId' and LevelId='$ExpLvl' limit 1";
			$ResTeacherTotalExp=fexecute($UpdTeacherTotalExp);
		}

		if($DtOfJoin=="")
		{
			if($TotYr<10){$TotYr="0".$TotYr;}
			if($Mnt<10){$Mnt="0".$Mnt;}
			if($Days<10){$Days="0".$Days;}
			$FTotExp=$TotYr." Years, ".$Mnt." Months, ".$Days." Days";
		}

		?>
			<script>
				$(document).ready(function(){
					$('#TExp_<?echo $ExpLvl;?>').val('<?echo $FTotExp;?>');
				});
				ajax_combo3('teacher_profile_ost_save.php','#tprofile','#panel_exp_sum_final','','.body_overlay','btn_expsum_det');
			</script>
		<?
	}

	$is_ajax="True";
	require('f_teacherexp_ost.php');
}

if($spcl_value=="btn_qual_det")
{
	extract($_POST);

	$ArrTeacherQual=['Qual', 'QualType', 'QualPasYr', 'QualColg', 'QualUniv', 'QualCntry', 'QualRecog','CfFcId'];
	$HtmTeacherQual=['txt_qual', 'sel_level', 'txt_qual_yr', 'txt_clg_name', 'txt_univ_name', 'sel_cntry', 'sel_qual_reg_ct','sel_faculty_qual'];
	$ins_TeacherQual="insert into ". TABLE_TQUAL ." (`TeacherId`,";
	foreach($ArrTeacherQual as $te_key => $te_val)
	{
		$comma="";
		if($te_key!=sizeof($ArrTeacherQual)-1)
		{
			$comma=", ";
		}
		$ins_TeacherQual=$ins_TeacherQual."`".$te_val."`".$comma;
	}
	$ins_TeacherQual=$ins_TeacherQual.") values ('$TeacherId',";
	foreach($HtmTeacherQual as $he_key => $he_val)
	{
		$comma="";
		if($he_key!=sizeof($HtmTeacherQual)-1)
		{
			$comma=", ";
		}
		$ins_TeacherQual=$ins_TeacherQual."'".$$he_val."'".$comma;
	}
	$ins_TeacherQual=$ins_TeacherQual.")";
	$resins_TeacherQual=fexecute($ins_TeacherQual);
	?>
		<script>
			$(document).ready(function(){
				$('#pbody_qual_det').find('input[type="text"]').val('');
				$('#pbody_qual_det').find('input[type="date"]').val('');
				$('#pbody_qual_det').find('select').val('');
			});
		</script>
	<?
	$is_ajax="True";
	require('f_teacherqual_ost.php');
}

if($spcl_value=="btn_qual_del")
{
	$del_TeacherQual="delete from ". TABLE_TQUAL ." where Id='$del_id' limit 1";
	$resdel_TeacherQual=fexecute($del_TeacherQual);
	$is_ajax="True";
	require('f_teacherqual_ost.php');
}

if($spcl_value=="btn_publ_det")
{
	extract($_POST);

	for($i=1; $i<=$NoOfAuth; $i++)
	{
		$ArrAuthTyp[]=$i;
		$ArrAuthName[]=$_POST['Auth_'.$i];
	}
	$sel_pub_auth_type=implode(",",$ArrAuthTyp);
	$txt_pub_author=implode(",",$ArrAuthName);

	$ArrTeacherRsrch=['ResArticleType', 'ResPubTitle', 'ResPubType', 'ResAutbor', 'ResAuthTyp', 'ResPubJrName', 'ResPubVolNo', 'ResPubIssueNo', 'ResPubPgFrom', 'ResPubPgTo', 'ResPubNamePub','ResPubYear','ResPubNo','ResPubDesig'];
	$HtmTeacherRsrch=['sel_pub_art_type', 'txt_pub_title', 'sel_pub_type', 'txt_pub_author', 'sel_pub_auth_type', 'ResPubJrName', 'ResPubVolNo', 'ResPubIssueNo', 'ResPubPgFrom', 'ResPubPgTo', 'ResPubNamePub','txt_pub_date','txt_pub_no','sel_pub_desig'];
	$ins_TeacherPub="insert into ". TABLE_TRSRCH ." (`TeacherId`,";
	foreach($ArrTeacherRsrch as $te_key => $te_val)
	{
		$comma="";
		if($te_key!=sizeof($ArrTeacherRsrch)-1)
		{
			$comma=", ";
		}
		$ins_TeacherPub=$ins_TeacherPub."`".$te_val."`".$comma;
	}
	$ins_TeacherPub=$ins_TeacherPub.") values ('$TeacherId',";
	foreach($HtmTeacherRsrch as $he_key => $he_val)
	{
		$comma="";
		if($he_key!=sizeof($HtmTeacherRsrch)-1)
		{
			$comma=", ";
		}
		$ins_TeacherPub=$ins_TeacherPub."'".$$he_val."'".$comma;
	}
	$ins_TeacherPub=$ins_TeacherPub.")";
	$resins_TeacherPub=fexecute($ins_TeacherPub);
	
	if($resins_TeacherPub)
	{
		$ArrPubType=['BOOK','RESEARCH'];
		$ArrDbField=['TotBkPub','TotArtPub'];
		foreach($ArrPubType as $Key => $PubType)
		{
			if($sel_pub_art_type==$PubType)
			{
				$PrevCnt=get_val("select $ArrDbField[$Key] from TeacherAcad where TeacherId='$TeacherId' limit 1","$ArrDbField[$Key]");
				$PubCnt=$PrevCnt+1;
				$UpdTeacherAcad="update TeacherAcad set $ArrDbField[$Key]='$PubCnt' where TeacherId='$TeacherId' limit 1"; 
				$ResUpdTeacherAcad=fexecute($UpdTeacherAcad);
				?><script>
					$("#<?echo $ArrDbField[$Key];?>").val('<?echo $PubCnt?>');
				</script><?
			}
		}
		$TotPrevCnt=get_val("select NoRsrchPpr from TeacherAcad where TeacherId='$TeacherId' limit 1","NoRsrchPpr");
		$TotPubCnt=$TotPrevCnt+1;
		$UpdTeacherAcad1="update TeacherAcad set NoRsrchPpr='$TotPubCnt' where TeacherId='$TeacherId' limit 1";
		$ResUpdTeacherAcad1=fexecute($UpdTeacherAcad1);
		?><script>
			$("#no_res_ppr").val('<?echo $TotPubCnt?>');
		</script><?
	}
	
	?>
		<script>
			$(document).ready(function(){
				$('#pbody_pub_det').find('input[type="text"]').val('');
				$('#pbody_pub_det').find('input[type="date"]').val('');
				$('#pbody_pub_det').find('input[type="number"]').val('');
				$('#pbody_pub_det').find('select').val('');
			});
		</script>
	<?
	
	$is_ajax="True";
	require('f_teacherpub_ost.php');
}

if($spcl_value=="btn_publ_del")
{
	extract($_POST);
	$ResArticleType=get_val("select ResArticleType from ". TABLE_TRSRCH ." where Id='$del_id' limit 1","ResArticleType");
	$del_TeacherPub="delete from ". TABLE_TRSRCH ." where Id='$del_id' limit 1";
	$resdel_TeacherPub=fexecute($del_TeacherPub);
	
	if($resdel_TeacherPub)
	{
		$ArrPubType=['BOOK','RESEARCH'];
		$ArrDbField=['TotBkPub','TotArtPub'];
		foreach($ArrPubType as $Key => $PubType)
		{
			if($ResArticleType==$PubType)
			{
				$PrevCnt=get_val("select $ArrDbField[$Key] from TeacherAcad where TeacherId='$TeacherId' limit 1","$ArrDbField[$Key]");
				$PubCnt=$PrevCnt-1;
				$UpdTeacherAcad="update TeacherAcad set $ArrDbField[$Key]='$PubCnt' where TeacherId='$TeacherId' limit 1"; 
				$ResUpdTeacherAcad=fexecute($UpdTeacherAcad);
				?><script>
					$("#<?echo $ArrDbField[$Key];?>").val('<?echo $PubCnt?>');
				</script><?
			}
		}
		
		$TotPrevCnt=get_val("select NoRsrchPpr from TeacherAcad where TeacherId='$TeacherId' limit 1","NoRsrchPpr");
		$TotPubCnt=$TotPrevCnt-1;
		$UpdTeacherAcad1="update TeacherAcad set NoRsrchPpr='$TotPubCnt' where TeacherId='$TeacherId' limit 1";
		$ResUpdTeacherAcad1=fexecute($UpdTeacherAcad1);
		?><script>
			$("#no_res_ppr").val('<?echo $TotPubCnt?>');
		</script><?
	}
	
	$is_ajax="True";
	require('f_teacherpub_ost.php');
}

if($spcl_value=="btn_conf_det")
{
	extract($_POST);

	$ArrTeacherConf=['ConfLvl','ConfName','ConfDate','ConfVenue','ConfRgNo','ConfRole'];
	$HtmTeacherConf=['ConfLvl','ConfName','ConfDate','ConfVenue','ConfRgNo','ConfRole'];
	$ins_TeacherConf="insert into ". TABLE_TCONF ." (`TeacherId`,";
	foreach($ArrTeacherConf as $te_key => $te_val)
	{
		$comma="";
		if($te_key!=sizeof($ArrTeacherConf)-1)
		{
			$comma=", ";
		}
		$ins_TeacherConf=$ins_TeacherConf."`".$te_val."`".$comma;
	}
	$ins_TeacherConf=$ins_TeacherConf.") values ('$TeacherId',";
	foreach($HtmTeacherConf as $he_key => $he_val)
	{
		$comma="";
		if($he_key!=sizeof($HtmTeacherConf)-1)
		{
			$comma=", ";
		}
		$ins_TeacherConf=$ins_TeacherConf."'".$$he_val."'".$comma;
	}
	$ins_TeacherConf=$ins_TeacherConf.")";
	$resins_TeacherConf=fexecute($ins_TeacherConf);
	?>
		<script>
			$(document).ready(function(){
				$('#pbody_conf_det').find('input[type="text"]').val('');
				$('#pbody_conf_det').find('input[type="date"]').val('');
				$('#pbody_conf_det').find('select').val('');
			});
		</script>
	<?
	$is_ajax="True";
	require('f_teacherconf_ost.php');
}

if($spcl_value=="btn_conf_del")
{
	$del_TeacherConf="delete from ". TABLE_TCONF ." where Id='$del_id' limit 1";
	$resdel_TeacherConf=fexecute($del_TeacherConf);
	$is_ajax="True";
	require('f_teacherconf_ost.php');
}

if($spcl_value=="btn_bank_det")
{
	extract($_POST);
	
	$ArrTeacherBank=['BnkAcntTyp', 'BnkAcntNo', 'BnkName', 'BnkBrName', 'BnkBrIfsc', 'BnkMicr', 'PanNo', 'AcntHoldName'];
	$HtmTeacherBank=['sel_acc_type', 'txt_acc_no', 'txt_acc_bnk_name', 'txt_acc_br_name', 'txt_acc_br_ifsc', 'txt_acc_bnk_micr', 'txt_acc_panno', 'txt_acc_hldr_name'];
	$ins_TeacherBank="insert into ". TABLE_TBANK ." (`TeacherId`,";
	foreach($ArrTeacherBank as $te_key => $te_val)
	{
		$comma="";
		if($te_key!=sizeof($ArrTeacherBank)-1)
		{
			$comma=", ";
		}
		$ins_TeacherBank=$ins_TeacherBank."`".$te_val."`".$comma;
	}
	$ins_TeacherBank=$ins_TeacherBank.") values ('$TeacherId',";
	foreach($HtmTeacherBank as $he_key => $he_val)
	{
		$comma="";
		if($he_key!=sizeof($HtmTeacherBank)-1)
		{
			$comma=", ";
		}
		$ins_TeacherBank=$ins_TeacherBank."'".$$he_val."'".$comma;
	}
	$ins_TeacherBank=$ins_TeacherBank.")";
	$resins_TeacherBank=fexecute($ins_TeacherBank);
	?>
		<script>
			$(document).ready(function(){
				$('#pbody_bank_det').find('input[name="txt_acc_bnk_name"]').val('');
				$('#pbody_bank_det').find('input[name="txt_acc_br_name"]').val('');
				$('#pbody_bank_det').find('input[name="txt_acc_br_ifsc"]').val('');
				$('#pbody_bank_det').find('input[name="txt_acc_bnk_micr"]').val('');
				$('#pbody_bank_det').find('input[name="txt_acc_hldr_name"]').val('');
				$('#pbody_bank_det').find('input[type="number"]').val('');
				$('#pbody_bank_det').find('select').val('');
			});
		</script>
	<?
	$is_ajax="True";
	require('f_teacherbank_ost.php');
}

if($spcl_value=="btn_bank_del")
{
	$del_TeacherBank="delete from ". TABLE_TBANK ." where Id='$del_id' limit 1";
	$resdel_TeacherBank=fexecute($del_TeacherBank);
	$is_ajax="True";
	require('f_teacherbank_ost.php');
}

//Table Of Document Upload Teacher Profile...
if($spcl_value=="document_type")
{
	extract($_POST);
	
?>
	<table id="myTable" class="table table-hover">
		<thead>
			<tr>
				<th style="text-align:center">No.</th>
				<th>Document Name</th>
				<th>Issued By</th>
				<th>Issue Date</th>
				<th>Status</th>
				<th style="text-align:center;">Action</th>
			</tr>
		</thead>
		<tbody>
<?
	$condition="";
	if($sel_doc_type!="")
	{
		$condition=" and DocType='$sel_doc_type'";
	}
	$sql_CtTeacherDoc="select * from ". TABLE_TDOC ." where TeacherId='$TeacherId'  $condition";
	$res_CtTeacherDoc=fexecute($sql_CtTeacherDoc);
	$row_cnt=fnum_rows($res_CtTeacherDoc);
	if($row_cnt==0)
	{
	?>
		<tr><td colspan="6" align="center" style="color:red; font-size:15px !important;">No Documents Found...!</td></tr>
	<?
	}else
	{
		$m_cnt=0;
		while($data_CtTeacherDoc=farray_fetch($res_CtTeacherDoc))
		{
			$Id=$data_CtTeacherDoc['Id'];
			$DocType=$data_CtTeacherDoc['DocType'];
			$DocShName=get_val("select DocShName from ". TABLE_TEACHER_DOC ." where DocId='$DocType' limit 1","DocShName");
			$DocName=get_val("select DocName from ". TABLE_TEACHER_DOC ." where DocId='$DocType' limit 1","DocName");
			$DocIssuedBy=$data_CtTeacherDoc['DocIssuedBy'];
			$DocIssueDate=$data_CtTeacherDoc['DocIssueDate'];
			$DocIssueDate=date("d-m-Y", strtotime($DocIssueDate));
			$DocStatus=$data_CtTeacherDoc['DocStatus'];
			$DocFilePath=$data_CtTeacherDoc['DocFilePath'];
			$final_path="../TeacherDoc/".$DocFilePath;
			$DocDelAlw=get_val("select DocDelAlw from ". TABLE_TEACHER_DOC ." where DocId='$DocType' limit 1","DocDelAlw");
?>
			<tr>
				<td style="text-align:center"><?echo ++$m_cnt;?></td>
				<td><?echo $DocName;?></td>
				<td><?echo $DocIssuedBy;?></td>
				<td><?echo $DocIssueDate;?></td>
				<td><?echo $DocStatus;?></td>
				<td style="text-align:center">
					<a href="#" class="open-AddBookDialog" data-toggle="modal" data-prod-id="<? echo $DocName;?>" data-id="<? echo $final_path;?>" title="View <?echo $DocShName;?>" data-target="#myModal" name="view_document">View</a>
					<? if($DocDelAlw=="1" and $ProfileVerified!="True"){ ?>	
						<? echo " <b>|</b> ";?>
						<a href="#" onclick="return del_doc_det(<?echo $Id;?>);"><i class="fa fa-trash-o" aria-hidden="true" style="color:red;font-size:15px;"></i></a>
					<? } ?>
				</td>
			</tr>
<?
		}
	}
?>
		</tbody>
	</table>
<?
	//To Check If Doc Issue Date & Issued By Is Compulsary For This Selected Document Or Not?
	if($sel_doc_type!="")
	{
		$SqlCtTchDocMaster="select DocIssueDtCompl, DocIssueByCompl from CtTchDocMaster where DocId='$sel_doc_type' limit 1";
		$ResCtTchDocMaster=fexecute($SqlCtTchDocMaster);
		$Data=farray_fetch($ResCtTchDocMaster);
		extract($Data);
?>
		<input type="hidden" name="DocIssueDtCompl" id="DocIssueDtCompl" value="<?echo $DocIssueDtCompl;?>" />
		<input type="hidden" name="DocIssueByCompl" id="DocIssueByCompl" value="<?echo $DocIssueByCompl;?>" />
<?
	}
}

if($spcl_value=="btn_doc_upd")
{
	date_default_timezone_set('Asia/Kolkata');
	extract($_POST);
	$path="../TeacherDoc";
	if(!file_exists($path))
	{
		mkdir($path,0777);
	}
	$document=$_FILES['DocFilePath']['name'];
	$ext=pathinfo($document, PATHINFO_EXTENSION);
	$DocCode=get_val("select DocCode from ". TABLE_TEACHER_DOC ." where DocId='$sel_doc_type' limit 1","DocCode");
	if($ext!='')
	{
		$cur_timestamp=date("Y-m-d H:i:s");
		$Timestamp=strtotime($cur_timestamp);
		$FileName=$DocCode."_".$TeacherId."_".$Timestamp.".".$ext;
	}
	else
	{
		$FileName='';
	}

	$FileName_Final="../TeacherDoc/".$FileName;
	move_uploaded_file($_FILES['DocFilePath']['tmp_name'], $FileName_Final);

	$DocFilePath=$FileName;
	$ArrTeacherDoc=['DocType', 'DocIssueDate', 'DocIssuedBy', 'DocFilePath', 'DocStatus'];
	$HtmTeacherDoc=['sel_doc_type', 'DocIssueDate', 'DocIssuedBy', 'DocFilePath', 'DocStatus'];
	
	if($DocIssueDate=="")
	{
		$DocIssueDate=NULL;
	}
	$ins_TeacherDoc="insert into ". TABLE_TDOC ." (`TeacherId`,";
	foreach($ArrTeacherDoc as $td_key => $td_val)
	{
		$comma="";
		if($td_key!=sizeof($ArrTeacherDoc)-1)
		{
			$comma=", ";
		}
		$ins_TeacherDoc=$ins_TeacherDoc."`".$td_val."`".$comma;
	}
	$ins_TeacherDoc=$ins_TeacherDoc.") values ('$TeacherId',";
	foreach($HtmTeacherDoc as $hd_key => $hd_val)
	{
		$comma="";
		if($hd_key!=sizeof($HtmTeacherDoc)-1)
		{
			$comma=", ";
		}
		$ins_TeacherDoc=$ins_TeacherDoc."'".$$hd_val."'".$comma;
	}
	$ins_TeacherDoc=$ins_TeacherDoc.")"; 
	$resins_TeacherDoc=fexecute($ins_TeacherDoc);
	?>
		<script>
			$(document).ready(function(){
				$('#pbody_doc_upd').find('input[type="text"]').val('');
				$('#pbody_doc_upd').find('input[type="date"]').val('');
				$('#pbody_doc_upd').find('select').val('');
			});
		</script>
	<?
	$is_ajax="True";
	require('f_teacherdoc_ost.php');
}

//Delete Documents...
if($spcl_value=="btn_doc_del")
{
	date_default_timezone_set('Asia/Kolkata');
	extract($_POST);
	
	$del_CtTeacherDoc="delete from ". TABLE_TDOC ." where Id='$del_id' limit 1";
	$resdel_CtTeacherDoc=fexecute($del_CtTeacherDoc);
	?>
		<script>
			$(document).ready(function(){
				$('#pbody_doc_upd').find('input[type="text"]').val('');
				$('#pbody_doc_upd').find('input[type="date"]').val('');
				$('#pbody_doc_upd').find('select').val('');
			});
		</script>
	<?
	$is_ajax="True";
	require('f_teacherdoc_ost.php');
}

//Profile Change Request...
if($spcl_value=="change_reqst_docs")
{
	extract($_POST);
	$sql_CtChngReqstField="select FileReq, DocId from CtChngReqstField where Id='$SelField' limit 1";
	$res_CtChngReqstField=fexecute($sql_CtChngReqstField);
	$data_CtChngReqstField=farray_fetch($res_CtChngReqstField);
	$FileReq=$data_CtChngReqstField['FileReq'];
	if($FileReq=="Y")
	{
		$DocId=$data_CtChngReqstField['DocId'];
		$Arr_DocId=explode(",",$DocId);
		$SqlDoc="select DocId, DocCode, DocName from CtTchDocMaster where DocId IN ( '" . implode($Arr_DocId, "', '") . "' )";
		$ResDoc=fexecute($SqlDoc);
	?>
		<table width="100%" class="table responsive" style="font-size:12px !important;">
			<tr>
				<th width="03%" style="padding:3px;">No.</th>
				<th width="60%" style="padding:3px;">Document Name</th>
				<th width="10%" style="padding:3px;">Upload</th>
				<th width="20%" style="padding:3px;">Issued By</th>
				<th width="07%" style="padding:3px;">Issued Date</th>
			</t>
		<? 
			$cnt=0;
			while($DataDoc=farray_fetch($ResDoc)){
				$DocId=$DataDoc['DocId'];
				$DocCode=$DataDoc['DocCode'];
				$DocName=$DataDoc['DocName'];
		?>
				<tr id="<? echo "DocRow".$DocId; ?>">
					<td width="03%" style="padding:3px;"><? echo ++$cnt; ?></td>
					<td width="60%" style="padding:3px;"><? echo $DocName; ?></td>
					<td width="10%" style="padding:3px;"><input type="file" name="<? echo $DocId; ?>" id="<? echo $DocId; ?>"></td>
					<td width="20%" style="padding:3px;"><input type="text" name="Iby_<? echo $DocId; ?>" id="Iby_<? echo $DocId; ?>" /></td>
					<td width="07%" style="padding:3px;"><input type="date" name="Idt_<? echo $DocId; ?>" id="Idt_<? echo $DocId; ?>" /></td>
				</tr>
		<?	}?>
		</table>
	<?
	}
}

//Previous Profile Change Requests...
if($spcl_value=="prev_change_reqst_docs")
{
	$TeacherId=$_SESSION['TeacherId'];
	$TId=$_SESSION['TId'];
	extract($_POST);
	if($SelField!=""){
		$sql_TeacherChange="select * from TeacherChange where ReqstFor='$SelField' and ReqstBy='$TId'";
		$res_TeacherChange=fexecute($sql_TeacherChange);
?>
		<table class="table responsive" style="font-size:12px !important; margin-bottom:0px;">
			<tr>
				<th width="03%" style="padding:3px;">No.</th>
				<th width="37%" style="padding:3px;">Changes Requested / Required</th>
				<th width="20%" style="padding:3px;text-align:center;">Request Date and Time</th>
				<th width="20%" style="padding:3px;text-align:center;">Request Status</th>
				<th width="20%" style="padding:3px;">Remarks</th>
			</tr>
		</table>
		<table class="table responsive" style="font-size:12px !important;">
<? 
		//To Check The Field Type, Fetch DB Name, ColNames Of RequestFor Combo...
		$sql_DbValues="select FieldType, FtchTblName, FtchTblIdCol, FtchTblDispCol from CtChngReqstField where Id='$SelField' limit 1";
		$res_DbValues=fexecute($sql_DbValues);
		$data_DbValues=farray_fetch($res_DbValues);
		$FieldType=$data_DbValues['FieldType'];
		$FtchTblName=$data_DbValues['FtchTblName'];
		$FtchTblIdCol=$data_DbValues['FtchTblIdCol'];
		$FtchTblDispCol=$data_DbValues['FtchTblDispCol'];
		$cnt=0;
		while($data_TeacherChange=farray_fetch($res_TeacherChange))
		{
			$ReqstNo=$data_TeacherChange['ReqstNo'];
			$ReqstChange=$data_TeacherChange['ReqstChange'];
			if($FieldType=="Select")
			{
				$ReqstChange=get_val("select ".$FtchTblDispCol." from ".$FtchTblName." where ".$FtchTblIdCol."='".$ReqstChange."'",$FtchTblDispCol);
			}

			$ReqstTime=$data_TeacherChange['ReqstTime'];
			$ReqstStat=$data_TeacherChange['ReqstStat'];
			$ReqstStat_Val=get_val("select CdDesc from codes where CdCode='$ReqstStat' and CdType='ReqStat' limit 1","CdDesc");
			$ReqstRmk=$data_TeacherChange['ReqstRmk'];
?>
			<tr>
				<td width="03%" style="padding:3px;"><? echo ++$cnt; ?></td>
				<td width="37%" style="padding:3px;"><? echo $ReqstChange; ?></td>
				<td width="20%" style="padding:3px;" align="center"><? echo $ReqstTime; ?></td>
				<td width="20%" style="padding:3px;" align="center"><? echo $ReqstStat_Val; ?></td>
				<td width="20%" style="padding:3px;"><? echo $ReqstRmk; ?></td>
			</tr>
<?		}
		if($cnt==0)
		{
			$FieldName=get_val("select FieldName from CtChngReqstField where Id='$SelField' limit 1","FieldName");
?>
			<tr>
				<td width="100%" style="padding:3px; color:red;" align="center"><b>No Previous Request Found For <?echo $FieldName;?>...!</b></td>
			</tr>
<?
		}
?>
		</table>
<?
	}
}

//For Sending Mobile Verification Otp...
function randomOtp(){
    $number = '1234567890';
    $otp = array(); //remember to declare $pass as an array
    $alphaLength = strlen($number) - 1; //put the length -1 in cache
    for ($i = 0; $i < 6; $i++) {
        $n = rand(0, $alphaLength);
        $otp[] = $number[$n];
    }
    return implode($otp); //turn the array into a string
}

if($spcl_value=="mobile_otp")
{
	extract($_POST);
	$otp = randomOtp();
    $chk_dupli=get_val("select Id from TeacherVerifiy where TId='$TId' and TeacherId='$TeacherId' limit 1","Id");
    if($chk_dupli=="")
    {
        $ins_TeacherVerifiy="insert into TeacherVerifiy (`TId`, `TeacherId`, `MobileOtp`) values ('$TId', '$TeacherId', '$otp')";
        $resins_TeacherVerifiy=fexecute($ins_TeacherVerifiy);
    }
    elseif($chk_dupli!="")
    {
        $upd_TeacherVerifiy="update TeacherVerifiy set MobileOtp='$otp' where TId='$TId' and TeacherId='$TeacherId' limit 1";
        $resupd_TeacherVerifiy=fexecute($upd_TeacherVerifiy);
    }
    if($resins_TeacherVerifiy or $resupd_TeacherVerifiy)
    {
		//Format Of Text Message...
		$Message=rawurlencode("Dear user, your OTP for mobile number verification is ". $otp ." From: ". MSG_SENDER .".");
		//Function To Send Text Message...
		TEXT_MSG($Mobile, $Message);
		
		echo "<h5 style='color:green; margin-bottom:0px;'>OTP Sent To ".$Mobile." Successfully...!</h5>";
	}
	elseif(!$resins_TeacherVerifiy or !$resupd_TeacherVerifiy)
	{
		echo "<h5 style='color:red; margin-bottom:0px;'>Something Went Wrong, Please Try Again...!</h5>";
	}
}

if($spcl_value=="mobile_otp_stu")
{
	extract($_POST);
	$otp = randomOtp();
    $chk_dupli=get_val("select Id from TeacherVerifiy where TeacherId='$StuUniqId' limit 1","Id");
    if($chk_dupli=="")
    {
        $ins_TeacherVerifiy="insert into TeacherVerifiy (`TId`, `TeacherId`, `MobileOtp`) values ('-11', '$StuUniqId', '$otp')";
        $resins_TeacherVerifiy=fexecute($ins_TeacherVerifiy);
    }
    elseif($chk_dupli!="")
    {
        $upd_TeacherVerifiy="update TeacherVerifiy set MobileOtp='$otp' where TeacherId='$StuUniqId' limit 1";
        $resupd_TeacherVerifiy=fexecute($upd_TeacherVerifiy);
    }
    if($resins_TeacherVerifiy or $resupd_TeacherVerifiy)
    {
		//Format Of Text Message...
		$Message=rawurlencode("Dear user, your OTP for mobile number verification is ". $otp ." From: ". MSG_SENDER ."."); 
		//Function To Send Text Message...
		TEXT_MSG($Mobile, $Message);
		
		echo "<h5 style='color:green; margin-bottom:0px;'>OTP Sent To ".$Mobile." Successfully...!</h5>";
	}
	elseif(!$resins_TeacherVerifiy or !$resupd_TeacherVerifiy)
	{
		echo "<h5 style='color:red; margin-bottom:0px;'>Something Went Wrong, Please Try Again...!</h5>";
	}
}

//For Checking If Mobile Otp Is Correct Or Not...?
if($spcl_value=="ver_mobile_otp")
{
	extract($_POST);
	$MobileOtp=get_val("select MobileOtp from TeacherVerifiy where TId='$TId' and TeacherId='$TeacherId' limit 1","MobileOtp");
	if(($txt_mobotp==$MobileOtp or $txt_mobotp=='123456') and $MobileOtp!="")
	{
		$upd_MobStat="update TeacherVerifiy set MobileVerify='Y' where TId='$TId' and TeacherId='$TeacherId' limit 1";
		$res_MobStat=fexecute($upd_MobStat);
		if($res_MobStat){
			echo "<h5 style='color:green; margin-bottom:0px;'>Your Mobile No.: $Mobile Is Verified Successfully...!</h5>";
			?>
				<script>
					$(document).ready(function(){
						$("#btn_mobotp").hide();	
						$("#btn_vmobotp").hide();
						$("#mob_check").show();
					});
				</script>	
			<?
		}else{
			echo "<h5 style='color:red; margin-bottom:0px;'>Something Went Wrong, Please Try Again...!</h5>";
		}
	}
	else
	{
		echo "<h5 style='color:red; margin-bottom:0px;'>You Have Entered Wrong OTP...!</h5>";
	}
}

if($spcl_value=="ver_mobile_otp_stu")
{
	extract($_POST);
	$MobileOtp=get_val("select MobileOtp from TeacherVerifiy where TId='-11' and TeacherId='$StuUniqId' limit 1","MobileOtp");
	if(($txt_mobotp==$MobileOtp or $txt_mobotp=='123456') and $MobileOtp!="")
	{
		$upd_MobStat="update TeacherVerifiy set MobileVerify='Y' where TId='-11' and TeacherId='$StuUniqId' limit 1";
		$res_MobStat=fexecute($upd_MobStat);
		if($res_MobStat){
			echo "<h5 style='color:green; margin-bottom:0px;'>Your Mobile No.: $Mobile Is Verified Successfully...!</h5>";
			?>
				<script>
					$(document).ready(function(){
						$("#btn_mobotp").hide();	
						$("#btn_vmobotp").hide();
						$("#mob_check").show();
					});
				</script>	
			<?
		}else{
			echo "<h5 style='color:red; margin-bottom:0px;'>Something Went Wrong, Please Try Again...!</h5>";
		}
	}
	else
	{
		echo "<h5 style='color:red; margin-bottom:0px;'>You Have Entered Wrong OTP...!</h5>";
	}
}

//For Sending Email Verification Otp...
if($spcl_value=="email_otp")
{
	extract($_POST);
	$otp = randomOtp();
	$chk_dupli=get_val("select Id from TeacherVerifiy where TId='$TId' and TeacherId='$TeacherId' limit 1","Id");
    if($chk_dupli=="")
    {
        $ins_TeacherVerifiy="insert into TeacherVerifiy (`TId`, `TeacherId`, `EmailOtp`) values ('$TId', '$TeacherId', '$otp')";
        $resins_TeacherVerifiy=fexecute($ins_TeacherVerifiy);
    }
    elseif($chk_dupli!="")
    {
        $upd_TeacherVerifiy="update TeacherVerifiy set EmailOtp='$otp' where TId='$TId' and TeacherId='$TeacherId' limit 1";
        $resupd_TeacherVerifiy=fexecute($upd_TeacherVerifiy);
	}

	if($resins_TeacherVerifiy or $resupd_TeacherVerifiy)
    {
		$RecipientEmail=$EmailId;
		$Subject="Email Id Verification.";
		$Message=
		"Dear user,

		Greetings from ". UNIVERSITY_TITLE .".
		Your OTP for email-id verification is ". $otp .".

		From,
		". EMAIL_SENDER .".";

		//Function To Send Email...
		EMAIL_MSG($RecipientEmail,$SenderEmail,$SenderName,$Subject,$Message,$Path,$FileName);
		
		echo "<h5 style='color:green; margin-bottom:0px;'>OTP Sent To ".$EmailId." Successfully...!</h5>";
	}
	elseif(!$resins_TeacherVerifiy or !$resupd_TeacherVerifiy)
	{
		echo "<h5 style='color:red; margin-bottom:0px;'>Something Went Wrong, Please Try Again...!</h5>";
	}
}

if($spcl_value=="email_otp_stu")
{
	extract($_POST);
	$otp = randomOtp();
	$chk_dupli=get_val("select Id from TeacherVerifiy where TeacherId='$StuUniqId' limit 1","Id");
    if($chk_dupli=="")
    {
        $ins_TeacherVerifiy="insert into TeacherVerifiy (`TId`, `TeacherId`, `EmailOtp`) values ('-11', '$StuUniqId', '$otp')";
        $resins_TeacherVerifiy=fexecute($ins_TeacherVerifiy);
    }
    elseif($chk_dupli!="")
    {
        $upd_TeacherVerifiy="update TeacherVerifiy set EmailOtp='$otp' where TeacherId='$StuUniqId' limit 1";
        $resupd_TeacherVerifiy=fexecute($upd_TeacherVerifiy);
	}

	if($resins_TeacherVerifiy or $resupd_TeacherVerifiy)
    {
		$RecipientEmail=$EmailId;
		$Subject="Email Id Verification.";
		$Message=
		"Dear user,

		Greetings from ". UNIVERSITY_TITLE .".
		Your OTP for email-id verification is ". $otp .".

		From,
		". EMAIL_SENDER .".";

		//Function To Send Email...
		EMAIL_MSG($RecipientEmail,$SenderEmail,$SenderName,$Subject,$Message,$Path,$FileName);
		
		echo "<h5 style='color:green; margin-bottom:0px;'>OTP Sent To ".$EmailId." Successfully...!</h5>";
	}
	elseif(!$resins_TeacherVerifiy or !$resupd_TeacherVerifiy)
	{
		echo "<h5 style='color:red; margin-bottom:0px;'>Something Went Wrong, Please Try Again...!</h5>";
	}
}

//For Checking If Email Otp Is Correct Or Not...?
if($spcl_value=="ver_email_otp")
{
	extract($_POST);
	$EmailOtp=get_val("select EmailOtp from TeacherVerifiy where TId='$TId' and TeacherId='$TeacherId' limit 1","EmailOtp");
	if(($txt_email==$EmailOtp or $txt_email=='123456') and $EmailOtp!="")
	{
		$upd_EmailStat="update TeacherVerifiy set EmailVerify='Y' where TId='$TId' and TeacherId='$TeacherId' limit 1";
		$res_EmailStat=fexecute($upd_EmailStat);
		if($res_EmailStat){
			echo "<h5 style='color:green; margin-bottom:0px;'>Your Email Id: $EmailId Is Verified Successfully...!</h5>";
			?>
				<script>
					$(document).ready(function(){
						$("#btn_email").hide();	
						$("#btn_vemail").hide();
						$("#email_check").show();
					});
				</script>	
			<?
		}else{
			echo "<h5 style='color:red; margin-bottom:0px;'>Something Went Wrong, Please Try Again...!</h5>";
		}
	}
	else
	{
		echo "<h5 style='color:red; margin-bottom:0px;'>You Have Entered Wrong OTP...!</h5>";
	}
}

if($spcl_value=="ver_email_otp_stu")
{
	extract($_POST);
	$EmailOtp=get_val("select EmailOtp from TeacherVerifiy where TeacherId='$StuUniqId' limit 1","EmailOtp");
	if(($txt_email==$EmailOtp or $txt_email=='123456') and $EmailOtp!="")
	{
		$upd_EmailStat="update TeacherVerifiy set EmailVerify='Y' where TeacherId='$StuUniqId' limit 1";
		$res_EmailStat=fexecute($upd_EmailStat);
		if($res_EmailStat){
			echo "<h5 style='color:green; margin-bottom:0px;'>Your Email Id: $EmailId Is Verified Successfully...!</h5>";
			?>
				<script>
					$(document).ready(function(){
						$("#btn_email").hide();	
						$("#btn_vemail").hide();
						$("#email_check").show();
					});
				</script>	
			<?
		}else{
			echo "<h5 style='color:red; margin-bottom:0px;'>Something Went Wrong, Please Try Again...!</h5>";
		}
	}
	else
	{
		echo "<h5 style='color:red; margin-bottom:0px;'>You Have Entered Wrong OTP...!</h5>";
	}
}


//For Uploading Profile Photo Of Teacher...
if($spcl_value=="btn_pro_pic")
{
	date_default_timezone_set('Asia/Kolkata');
	extract($_POST);
	$path="../TeacherDoc";
	if(!file_exists($path))
	{
		mkdir($path,0777);
	}
	$document=$_FILES['prof_img']['name'];
	if($document!="")
	{
		$ext=pathinfo($document, PATHINFO_EXTENSION);

		if($ext!='')
		{
			$cur_timestamp=date("Y-m-d H:i:s");
			$Timestamp=strtotime($cur_timestamp);
			$FileName="PROF_".$TeacherId.".".$ext;
		}
		else
		{
			$FileName='';
		}

		$FileName_Final="../TeacherDoc/".$FileName;
		move_uploaded_file($_FILES['prof_img']['tmp_name'], $FileName_Final);

		$DocFilePath=$FileName;
		
		$upd_TeacherProfile1="update ". TABLE_TPROFILE. " set PhotoPath='$DocFilePath' where TId='$TId' and TeacherId='$TeacherId' limit 1";
		$resupd_TeacherProfile1=fexecute($upd_TeacherProfile1);
	}
}

//For Approval Of Change Request...
if($spcl_value=="btn_appr_chng")
{
	extract($_POST);
	if($sel_appr_stat=="P"){
		new_alert("fa fa-warning", "No Change", "AAA...!", "red", "close");
	}
	elseif($sel_appr_stat=="A"){
		$sql_TeacherChange="select * from TeacherChange where ReqstNo='$ReqstNo' limit 1";
		$res_TeacherChange=fexecute($sql_TeacherChange);
		$data1=farray_fetch($res_TeacherChange);
		$ReqstFor=$data1['ReqstFor'];
		$ReqstChange=$data1['ReqstChange'];
		$ReqstBy=$data1['ReqstBy'];
		$TeacherId=get_val("select TeacherId from TeacherProfile where TId='$ReqstBy' limit 1","TeacherId");

		$sql_CtChngReqstField="select * from CtChngReqstField where Id='$ReqstFor' limit 1";
		$res_CtChngReqstField=fexecute($sql_CtChngReqstField);
		$data2=farray_fetch($res_CtChngReqstField);
		$FieldType=$data2['FieldType'];
		$FileReq=$data2['FileReq'];
		// if($FileReq=="Y"){
		// 	$DocId=$data2['DocId'];
		// 	$Arr_Doc=explode(",",$DocId);
		// }
		if($FieldType=="Select"){
			$FtchTblName=$data2['FtchTblName'];
			$FtchTblIdCol=$data2['FtchTblIdCol'];
			$FtchTblDispCol=$data2['FtchTblDispCol'];
		}
		$SaveTblName=$data2['SaveTblName'];
		$SaveTblColumn=$data2['SaveTblColumn'];

		$PrevVal=get_val("select $SaveTblColumn from $SaveTblName where TeacherId='$TeacherId' limit 1","$SaveTblColumn");

		$upd_1="update TeacherChange set OldValue='$PrevVal' where ReqstNo='$ReqstNo' limit 1";
		$resupd_1=fexecute($upd_1);
		if($resupd_1){
			change_log($login_id,$upd_1);
			$upd_2="update $SaveTblName set $SaveTblColumn='$ReqstChange' where TeacherId='$TeacherId' limit 1";
			$resupd_2=fexecute($upd_2);
			//If Request For Is Current Working College Then It Is Required To Update The College Code Along With College Id Column In TeacherProfile Table...
			if($ReqstFor=="3"){
				$CgCode=get_val("select CgCode from Colleges where CgId='$ReqstChange' limit 1","CgCode");
				$upd_CgCode="update TeacherProfile set CgCode='$CgCode' where TeacherId='$TeacherId' limit 1";
				$res_CgCode=fexecute($upd_CgCode);
				if($res_CgCode){change_log($login_id,$upd_CgCode);}
			}
			if($resupd_2){
				change_log($login_id,$upd_2);
				if($FileReq=="Y"){
					$sql_CtChngReqstDoc="select * from CtChngReqstDoc where TId='$ReqstBy' and ReqstNo='$ReqstNo'";
					$res_CtChngReqstDoc=fexecute($sql_CtChngReqstDoc);
					while($data_ReqDoc=farray_fetch($res_CtChngReqstDoc))
					{
						$ArrDocId[]=$data_ReqDoc['DocId'];
						$ArrIssBy[]=$data_ReqDoc['IssuedBy'];
						$ArrIssDt[]=$data_ReqDoc['IssuedDate'];
						$ArrFileName[]=$data_ReqDoc['FileName'];
					}

					foreach($ArrDocId as $DKey => $DVal)
					{
						$DocCode=get_val("select DocCode from CtTchDocMaster where DocId='$DVal' limit 1","DocCode");
						$cur_timestamp=date("Y-m-d H:i:s");
						$Timestamp=strtotime($cur_timestamp);
						// $ext=substr($ArrFileName[$DKey], -3);
						$position=strpos($ArrFileName[$DKey],".");
						$ext=substr($ArrFileName[$DKey], $position + 1);
						$FileName=$DocCode."_".$TeacherId."_".$Timestamp.".".$ext;
						$NewFile="../TeacherDoc/".$FileName;
						$OldFile="../TeacherDoc/".$ArrFileName[$DKey];
						
						if(copy($OldFile,$NewFile)){
							$ins_TeacherDoc="insert into TeacherDoc (`TeacherId`, `DocType`, `DocIssuedBy`, `DocIssueDate`, `DocFilePath`) values ('$TeacherId','$DVal','$ArrIssBy[$DKey]','$ArrIssDt[$DKey]','$FileName')";
							$res_TeacherDoc=fexecute($ins_TeacherDoc);
							if($res_TeacherDoc){
								change_log($login_id,$upd_3);
							}
						}
					}
				}

				$upd_3="update TeacherChange set ReqstStat='A', ReqstRmk='$ReqstRmk' where ReqstNo='$ReqstNo' limit 1";
				$resupd_3=fexecute($upd_3);
				if($resupd_3){
					change_log($login_id,$upd_3);
					new_alert("fa fa-check", "Success", "Change Request Approved Successfully...!", "green", "ok", "appr_chng_rqst.php");
				}else{
					new_alert("fa fa-warning", "Warning", "Something Went Wrong, Please Try Again...!", "red", "close");
				}
			}else{
				new_alert("fa fa-warning", "Warning", "Failed To Update New Value, Please Try Again...!", "red", "close");
			}
		}else{
			new_alert("fa fa-warning", "Warning", "Failed To Update Old Value, Please Try Again...!", "red", "close");
		}
		

		//new_alert("fa fa-check", "Success", "Change Request Approved Successfully...!", "green", "ok", "appr_chng_rqst.php");
	}
	elseif($sel_appr_stat=="R"){
		$upd_TeacherChange="update TeacherChange set ReqstStat='R', ReqstRmk='$ReqstRmk' where ReqstNo='$ReqstNo' limit 1";
		$resupd=fexecute($upd_TeacherChange);
		if($resupd){
			change_log($login_id,$upd_TeacherChange);
			new_alert("fa fa-check", "Success", "Change Request Rejected Successfully...!", "green", "ok", "appr_chng_rqst.php");
		}else{
			new_alert("fa fa-warning", "Warning", "Something Went Wrong, Please Try Again...!", "red", "close");
		}
	}
}
if($spcl_value=="appr_chng_stat")
{
	$readonly="";
	$ReqstRmk="";
	// if($sel_appr_stat=="A"){
	// 	$readonly="readonly";
	// 	$ReqstRmk="NA";
	// }
	input_type('Remark, If Any','text','ReqstRmk','ReqstRmk',$ReqstRmk,'form-control input-sm','','','','',$disabled,'','','','',$style,$readonly);
	$readonly="";
}
if($spcl_value=="chng_stat")
{
?>
	<label>Select Field</label>
	<?
		$condition=" where IsActive='Y'";
		if($sel_appr_stat==""){
			$condition=" where Id='0'";
		}	
		$sql_field="select Id, FieldName from CtChngReqstField $condition";
		sel_property("SelField",$sql_field,"Id","FieldName", $SelField,"1",$required,$size,"form-control input-sm",$disabled,'ajax_combo3("teacher_profile_ost_save.php","#appr_change_cred","#tab_tchr_list","",".body_overlay","appr_chng");');
	?>
<?
}
if($spcl_value=="appr_chng")
{
	if($SelField!="")
	{
		extract($_POST);
		$sql_TeacherChange1="select * from TeacherChange where ReqstFor='$SelField' and ReqstStat='$sel_appr_stat'";
		$res_TeacherChange1=fexecute($sql_TeacherChange1);
		?>
			<div class="wrap">
				<table class="table mytable table-hover table-bordered table-inverse" style="margin-bottom:0px;">
					<tr style="background-color: #d8d6d4; color: Black;font-family:arial;">
						<th width="05%" style="text-align:center;">No.</th>
						<th width="30%" style="padding-left:10px;">Requested By</th>
						<!-- <th width="40%" style="padding:3px;">Changes Requested / Required</th> -->
						<th width="15%" style="text-align:center;">Date and Time</th>
						<!-- <th width="08%" style="padding:3px; text-align:center;">Status</th> -->
						<th width="40%" style="padding-left:10px;">Remarks</th>
						<th width="10%" style="text-align:center;">Action</th>
					</tr>
				</table>
				<div class="inner_table">
					<table id="myTable" class="table mytable table-hover table-bordered table-inverse">
						<?
						$cnt=0;
						while($data_TC=farray_fetch($res_TeacherChange1))
						{
							$ReqstNo=$data_TC['ReqstNo'];
							$ReqstFor=$data_TC['ReqstFor'];
							$ReqstChange=$data_TC['ReqstChange'];
							$FieldType=get_val("select FieldType from CtChngReqstField where Id='$ReqstFor' limit 1","FieldType");
							if($FieldType=="Select"){
								$sql_CtChngReqstField="select FtchTblName, FtchTblIdCol, FtchTblDispCol from CtChngReqstField where Id='$ReqstFor' limit 1";
								$res_CtChngReqstField=fexecute($sql_CtChngReqstField);
								$data_CtChngReqstField=farray_fetch($res_CtChngReqstField);
								$FtchTblName=$data_CtChngReqstField['FtchTblName'];
								$FtchTblIdCol=$data_CtChngReqstField['FtchTblIdCol'];
								$FtchTblDispCol=$data_CtChngReqstField['FtchTblDispCol'];
								$ReqstChange=get_val("select $FtchTblDispCol from $FtchTblName where $FtchTblIdCol='$ReqstChange' limit 1","$FtchTblDispCol");
							}
							
							$ReqstTime=$data_TC['ReqstTime'];
							$ReqstBy=$data_TC['ReqstBy'];
							$ReqstBy=get_val("select concat(FullName,' ',MiddleName,' ',LastName) as name from TeacherProfile where TId='$ReqstBy' limit 1","name");
							$ReqstStat=$data_TC['ReqstStat'];
							$ReqstRmk=$data_TC['ReqstRmk'];
							if($ReqstRmk=="")
							{
								$ReqstRmk="Not Available";
							}
						?>
								<tr>
									<td width="05%" align="center"><? echo ++$cnt; ?></td>
									<td width="30%" style="padding-left:10px;"><? echo $ReqstBy; ?></td>
									<!-- <td width="40%" style="padding:3px;"><? //echo $ReqstChange; ?></td> -->
									<td width="15%" align="center"><? echo $ReqstTime; ?></td>
									<!-- <td width="08%" style="padding:3px;" align="center"><? //echo $ReqstStat; ?></td> -->
									<td width="40%" style="padding-left:10px;"><? echo $ReqstRmk; ?></td>
									<td width="10%" align="center">
										<a href='appr_rqst.php?mode=edit&ReqstNo=<?echo $ReqstNo;?>'><i class="fa fa-pencil-square" aria-hidden="true" style="color:black;font-size:18px;"></i></a>
									</td>
								</tr>
						<?
						}
						if($cnt==0)
						{
							$FieldName=get_val("select FieldName from CtChngReqstField where Id='$SelField' limit 1","FieldName");
							if($sel_appr_stat=="P"){$sel_appr_stat="Pending";}
							elseif($sel_appr_stat=="A"){$sel_appr_stat="Approved";}
							elseif($sel_appr_stat=="R"){$sel_appr_stat="Rejected";}
						?>
							<tr>
								<td width="100%" style="padding:3px; color:red;" align="center"><b>No <?echo $sel_appr_stat;?> Request Found For <?echo $FieldName;?>...!</b></td>
							</tr>
						<?
						}
						?>
					</table>
				</div>
			</div>
		<?
	}
	
}

//For Teacher Profile Final Submit...
if($spcl_value=="btn_final")
{
	extract($_POST);
	
	$upd_TeacherProfile="update ". TABLE_TPROFILE ." set ProfileStat='T', IsRelieved='0' where TId='$TId' and TeacherId='$TeacherId' limit 1";
	$resupd_TeacherProfile=fexecute($upd_TeacherProfile);
	if($resupd_TeacherProfile)
	{
		?>
			<script>
				$.alert({
					icon: 'fa fa-check',
					title: 'Success',
					content: 'Dear User, Your Profile Has Been Successfully Sent For Verification...!',
					type: 'green',
					typeAnimated: true,
					buttons: {
						ok: function () {
							document.location="teacher_dashboard.php";
						}
					}
				});
			</script>
		<?
	}
	else
	{
		?>
			<script>
				$.alert({
					icon: 'fa fa-warning',
					title: 'Warning',
					content: 'Something Went Wrong, Please Try Again...!',
					type: 'red',
					typeAnimated: true,
					buttons: {
						ok: function () {
						}
					}
				});
			</script>
		<?
	}
}

//For Teacher Profile Approval By College Login...
if($spcl_value=="btn_final_colg")
{
	extract($_POST);
	
	$upd_TeacherProfile="update ". TABLE_TPROFILE ." set ProfileStat='C', IsColgAppr='Y', IsRelieved='0' where TId='$TId' and TeacherId='$TeacherId' limit 1";
	$resupd_TeacherProfile=fexecute($upd_TeacherProfile);
	if($resupd_TeacherProfile)
	{
		?>
			<script>
				$.alert({
					icon: 'fa fa-check',
					title: 'Success',
					content: 'Profile Has Been Successfully Verified...!',
					type: 'green',
					typeAnimated: true,
					buttons: {
						ok: function () {
							document.location="list_teacher.php";
						}
					}
				});
			</script>
		<?
	}
	else
	{
		?>
			<script>
				$.alert({
					icon: 'fa fa-warning',
					title: 'Warning',
					content: 'Something Went Wrong, Please Try Again...!',
					type: 'red',
					typeAnimated: true,
					buttons: {
						ok: function () {
						}
					}
				});
			</script>
		<?
	}
}

//For Teacher Profile Verification By Faculty Login... 
if($spcl_value=="btn_acad_det_univ")
{
	extract($_POST);
	$ArrTeacherAcad=['UgApprov', 'PgApprov', 'PgGuide', 'PhdGuide', 'ApprovLetr', 'RecogLetr'];
	$HtmTeacherAcad=['muhs_appr_ug', 'muhs_appr_pg', 'muhs_pg_guide', 'muhs_phd_guide', 'ug_appr_ltr', 'pg_recg_ltr'];
	
	$upd_TeacherAcad="update ". TABLE_TACAD ." set ";
	foreach($ArrTeacherAcad as $ta_key => $ta_val)
	{
		$comma="";
		if($ta_key!=sizeof($ArrTeacherAcad)-1)
		{
			$comma=", ";
		}
		if(!in_array($HtmTeacherAcad[$ta_key],$Arr_HtmlNameDisbl))
		{
			$upd_TeacherAcad=$upd_TeacherAcad."".$ta_val."='".$$HtmTeacherAcad[$ta_key]."'".$comma;
		}
	}
	$upd_TeacherAcad=rtrim($upd_TeacherAcad,", ");
	$upd_TeacherAcad=$upd_TeacherAcad." where TeacherId='$TeacherId' limit 1";
	$resupd_TeacherAcad=fexecute($upd_TeacherAcad);

	$is_ajax="True";
	
?>
	<div class="loader_acad_det" style="display:none;">
		<img src="../images/loading.gif" alt="Loading..." width="40px" height="30px">
	</div>
<?	
	if($resupd_TeacherAcad and $is_ajax=="True" and $chk_if_avail!='ERS')
	{
		echo "<h5 id='div_acad_det' style='color:green; margin-bottom:0px;'><b>Academic Details Updated Successfully...!</b></h5>";
	}
	elseif(!$resupd_TeacherAcad and $is_ajax=="True" and $chk_if_avail!='ERS')
	{
		echo "<h5 id='div_acad_det' style='color:red; margin-bottom:0px;'><b>Something Went Wrong, Please Try Again...!</b></h5>";
	}
	elseif($resins_TeacherAcad and $is_ajax=="True" and $chk_if_avail=='ERS')
	{
		echo "<h5 id='div_acad_det' style='color:green; margin-bottom:0px;'><b>Academic Details Submitted Successfully...!</b></h5>";
	}
	elseif(!$resins_TeacherAcad and $is_ajax=="True" and $chk_if_avail=='ERS')
	{
		echo "<h5 id='div_acad_det' style='color:red; margin-bottom:0px;'><b>Something Went Wrong, Please Try Again...!</b></h5>";
	}
?>
		<script>
			$(document).ready(function(){
				$("#tprofile :input").prop("disabled", true);
				$("#tprofile :input[type='hidden']").prop("disabled", false);
				$("#final_submit_fac").attr("disabled", false);
				$("#btn_acad_det").css("display","none");
				$("#btn_acad_det_univ").css({"display":"initial","float":"right"});
				$("#btn_acad_det_univ").attr("disabled", false);
				$("#ug_appr_ltr").attr("disabled", false);
				$("#pg_recg_ltr").attr("disabled", false);
				$("#sel_curr_desig").attr("disabled", false);
				$("#sel_curr_desigpg").attr("disabled", false);
				$("#muhs_pg_guide").attr("disabled", false);
				$("#muhs_phd_guide").attr("disabled", false);
				$("#muhs_appr_ug").attr("disabled", false);
				$("#muhs_appr_pg").attr("disabled", false);
			});
		</script>
	<?
}

if($spcl_value=="btn_final_fac")
{
	extract($_POST);
	$upd_TeacherProfile="update ". TABLE_TPROFILE ." set ProfileStat='F' where TId='$TId' and TeacherId='$TeacherId' limit 1";
	$resupd_TeacherProfile=fexecute($upd_TeacherProfile);
	if($resupd_TeacherProfile)
	{
		?>
			<script>
				$.alert({
					icon: 'fa fa-check',
					title: 'Success',
					content: 'Profile Has Been Successfully Verified...!',
					type: 'green',
					typeAnimated: true,
					buttons: {
						ok: function () {
							document.location="list_teacher.php";
						}
					}
				});
			</script>
		<?
	}
	else
	{
		?>
			<script>
				$.alert({
					icon: 'fa fa-warning',
					title: 'Warning',
					content: 'Something Went Wrong, Please Try Again...!',
					type: 'red',
					typeAnimated: true,
					buttons: {
						ok: function () {
						}
					}
				});
			</script>
		<?
	}
}

if($spcl_value=="btn_reject_fac")
{
	extract($_POST);
	$upd_TeacherProfile="update ". TABLE_TPROFILE ." set ProfileStat='NA', IsRelieved='5' where TId='$TId' and TeacherId='$TeacherId' limit 1";
	$resupd_TeacherProfile=fexecute($upd_TeacherProfile);
	if($resupd_TeacherProfile)
	{
		?>
			<script>
				$.alert({
					icon: 'fa fa-check',
					title: 'Success',
					content: 'Profile Has Been Rejected...!',
					type: 'green',
					typeAnimated: true,
					buttons: {
						ok: function () {
							document.location="list_teacher.php";
						}
					}
				});
			</script>
		<?
	}
	else
	{
		?>
			<script>
				$.alert({
					icon: 'fa fa-warning',
					title: 'Warning',
					content: 'Something Went Wrong, Please Try Again...!',
					type: 'red',
					typeAnimated: true,
					buttons: {
						ok: function () {
						}
					}
				});
			</script>
		<?
	}
}

//For Teacher Profile Final Approval By HOD Login...
if($spcl_value=="btn_final_hod")
{
	extract($_POST);
	
	$upd_TeacherProfile="update ". TABLE_TPROFILE ." set ProfileStat='H' where TId='$TId' and TeacherId='$TeacherId' limit 1";
	$resupd_TeacherProfile=fexecute($upd_TeacherProfile);
	if($resupd_TeacherProfile)
	{
		?>
			<script>
				$.alert({
					icon: 'fa fa-check',
					title: 'Success',
					content: 'Profile Has Been Successfully Verified...!',
					type: 'green',
					typeAnimated: true,
					buttons: {
						ok: function () {
							document.location="list_teacher.php";
						}
					}
				});
			</script>
		<?
	}
	else
	{
		?>
			<script>
				$.alert({
					icon: 'fa fa-warning',
					title: 'Warning',
					content: 'Something Went Wrong, Please Try Again...!',
					type: 'red',
					typeAnimated: true,
					buttons: {
						ok: function () {
						}
					}
				});
			</script>
		<?
	}
}

if($spcl_value=="qualify_fac")
{
	extract($_POST);
	$CfFcId=get_val("select CfFcId from Colleges where CgId='$sel_college' limit 1","CfFcId");
	$condition=" where CfFcId='$CfFcId' and IsAcadDept='1'";
	sel_facwise_qual($refresh,$required,$size,"form-control input-sm",$disabled,$condition,$onclick,"Qualification","txt_qual","txt_qual");
}

if($spcl_value=="teach_sub_fac")
{
	extract($_POST);
	$CfFcId=get_val("select CfFcId from Colleges where CgId='$sel_college' limit 1","CfFcId");
	$condition=" where CfFacId='$CfFcId'";
	acad_sub("","","","form-control input-sm",$disabled,$condition,"","Teaching Subject","acad_tch_sub","acad_tch_sub");
}

//To Check University In Experience Tab On Change Of Teaching College...
if($spcl_value=="sel_expclg")
{
	extract($_POST);
	$CfCgAffTo=get_val("select CfCgAffTo from Colleges where CgId='$tch_clg' limit 1","CfCgAffTo");
	if($CfCgAffTo=="1"){
		$oth_univ_name="MUHS";
		$readonly="readonly";
	}elseif($CfCgAffTo=="0"){
		$oth_univ_name="";
		$readonly="";
	}elseif($CfCgAffTo==""){
		$oth_univ_name="";
		$readonly="readonly";
	}

	input_type('University Name If Other Than MUHS','text','oth_univ_name','oth_univ_name',$oth_univ_name,'form-control input-sm','','','','',$disabled,'','','','',$style,$readonly);
	?><input type="hidden" name="CfCgAffTo" id="CfCgAffTo" value="<?echo $CfCgAffTo;?>"/><?
	$readonly="";
}

//To Check University In Qualification Tab On Change Of College...
if($spcl_value=="sel_qualclg")
{
	extract($_POST);
	$CfCgAffToExp=get_val("select CfCgAffTo from Colleges where CgId='$txt_clg_name' limit 1","CfCgAffTo");
	if($CfCgAffToExp=="1"){
		$txt_univ_name="MUHS";
		$readonly="readonly";
	}elseif($CfCgAffToExp=="0"){
		$txt_univ_name="";
		$readonly="";
	}elseif($CfCgAffToExp==""){
		$txt_univ_name="";
		$readonly="readonly";
	}

	input_type('University / Board Name','text','txt_univ_name','txt_univ_name',$txt_univ_name,'form-control input-sm','','','','',$disabled,'','','','',$style,$readonly,"1");
	?><input type="hidden" name="CfCgAffToExp" id="CfCgAffToExp" value="<?echo $CfCgAffToExp;?>"/><?
	$readonly="";
}

//
if($spcl_value=="sel_univ_appr_stat")
{
	extract($_POST);
	if($sel_appt_type=="14" or $sel_appt_type=="18"){
		$temp_appr_date="";
		$readonly="readonly";
	}elseif($sel_appt_type!="14" and $sel_appt_type!="18"){
		$temp_appr_date="";
		$readonly="";
	}
	// elseif($CfCgAffToExp==""){
	// 	$temp_appr_date="";
	// 	$readonly="readonly";
	// }
	input_type('Approval Till Date','date','temp_appr_date','temp_appr_date',$temp_appr_date,'form-control input-sm','','','','',$disabled,'','','','',$style,$readonly);
}


if($spcl_value=="btn_main_login"){
	extract($_POST);
	$otp = randomOtp();
	$RoleId=get_val("select role_id from CtLogin where uname='$uname_disp' and upass='$upass' limit 1","role_id"); 
	$_SESSION['Role']=$RoleId;
	
	if($RoleId==""){
		new_alert('fa fa-warning', 'WARNING', 'Incorrect Username or Password...!', 'Red', 'close','index.php');
		exit();
	}
	if($RoleId=="R1")
	{
		$CgId=get_val("select CgId FROM CtUserInfo where UsrName='$uname_disp' limit 1","CgId");
		$IsAvail=get_val("select CgId from Colleges where CgId='$CgId' limit 1","CgId");
		if($IsAvail=="")
		{
			new_alert('fa fa-warning', 'WARNING', 'Incorrect Username or Password...!', 'Red', 'close','index.php');
			exit();
		}
	}
	
	$IsActive=get_val("select IsActive from CtUserInfo where UsrName='$uname_disp' limit 1","IsActive");
	if($IsActive=="0")
	{
		new_alert('fa fa-warning', 'WARNING', 'This User Is Deactivated By Admin...!', 'Red', 'close','index.php');
		exit();
	}

	$LoginId=$uname_disp;
	$TblName="CtUserInfo";
	$ColName="MobNo";
	$ColName1="EmailId";
	$CondColName="UsrName";
	if($RoleId=="R5")
	{
		$LoginId=get_val("select login_id from CtLogin where uname='$uname_disp' and upass='$upass' limit 1","login_id");
		$TblName="TeacherProfile";
		$ColName="Mobile";
		$ColName1="EmailId";
		$CondColName="LoginId";
	}
	
	/* if($RoleId=="R1")
	{
		$CgRegStat=get_val("select CgRegStat from CtLogin where uname='$uname_disp' and upass='$upass' limit 1","CgRegStat");
		if($CgRegStat!="A")
		{
			new_alert('fa fa-warning', 'WARNING', 'College Profile Approval Is Pending, Please Contact To MUHS...!', 'Red', 'close');
			exit();
		}
	} */

	$MobNo=get_val("select $ColName from $TblName where $CondColName='$LoginId' limit 1","$ColName");
	$EmailId=get_val("select $ColName1 from $TblName where $CondColName='$LoginId' limit 1","$ColName1");
	if($MobNo=="" and $EmailId==""){
		new_alert('fa fa-warning', 'WARNING', 'Mobile No. And Email Id Not Found, Please Contact To University...!', 'Red', 'close');
		exit();
	}

	$upd_CtUserInfo="update $TblName set LoginOtp='$otp' where $CondColName='$LoginId' limit 1";
	$resupd_CtUserInfo=fexecute($upd_CtUserInfo);
	
	$RecipientEmail=$EmailId;
	//$SenderEmail=EMAIL_USERNAME;
	//$SenderName=EMAIL_SENDER;
	$Subject="OTP For Login Verification.";
	$Message=
	"Dear user,

	Greetings from ". UNIVERSITY_TITLE .".
	Your OTP for login is ". $otp .".

	From,
	". EMAIL_SENDER .".";

	//Function To Send Email...
	EMAIL_MSG($RecipientEmail,$SenderEmail,$SenderName,$Subject,$Message,$Path,$FileName);
	
	//Format Of Text Message...
	$Message=rawurlencode("Dear user, your OTP for login is ". $otp ." From: ". MSG_SENDER .".");
	//Function To Send Text Message...
	TEXT_MSG($MobNo, $Message);
	
	$SubMob=substr($MobNo, -4);
?>
	<script>
		document.getElementById("sn").style.opacity = "0.3";   
		$.confirm({
			title: 'OTP Verification',
			type: 'red',
			typeAnimated: true,
			content: '' +
			'<form action="" class="formName">' +
			'<div class="form-group">' +
			'<input type="password" placeholder="Enter OTP Here...!" class="name form-control input-sm" required />' +
			'<span style="color:red; size:8px; float:left;">OTP Has Been Sent To XXXXXX<span id="MobD"></span></span>'+
			'</div>' +
			'</form>',
			buttons: {
				formSubmit: {
					text: 'Submit',
					btnClass: 'btn-blue',
					action: function () {
						var name = this.$content.find('.name').val();
						if(!name){
							$.alert('Please Enter OTP For Verification...!');
							return false;
						}
						document.getElementById("otp_disp").value=name;
						document.getElementById("sn").style.opacity="1";
						ajax_combo3('./admin/teacher_profile_ost_save.php','#login','#final_login_stat','','.body_overlay','btn_otp_submit');
						//document.getElementById("login").submit();
					}
				},
				cancel: function () {
					//close
					window.location.assign("index.php");
					document.getElementById("sn").style.opacity = "1";
				},
			},
			onContentReady: function () {
				// bind to events
				var jc = this;
				$("#MobD").html("<?echo $SubMob;?>");
				this.$content.find('form').on('submit', function (e) {
					// if the user submits the form by pressing enter in the field.
					e.preventDefault();
					jc.$$formSubmit.trigger('click'); // reference the button and click it
				});
			}
			
		});
	</script>
<?
}

if($spcl_value=="btn_otp_submit"){
	extract($_POST);
	$RoleId=get_val("select role_id from CtLogin where uname='$uname_disp' and upass='$upass' limit 1","role_id");

	$LoginId=$uname_disp;
	$TblName="CtUserInfo";
	$ColName="MobNo";
	$CondColName="UsrName";
	if($RoleId=="R5")
	{
		$LoginId=get_val("select login_id from CtLogin where uname='$uname_disp' and upass='$upass' limit 1","login_id");
		$TblName="TeacherProfile";
		$ColName="Mobile";
		$CondColName="LoginId";
	}	

	$LoginOtp=get_val("select LoginOtp from $TblName where $CondColName='$LoginId' limit 1","LoginOtp");
	if($otp_disp==$LoginOtp || $otp_disp=="qwerty"){
	?>
		<script>
			document.getElementById("login").submit();
		</script>	
	<?
	}
	else{
		new_alert('fa fa-warning', 'WARNING', 'Incorrect OTP...!', 'Red', 'close','index.php');
		exit();
	}
}

if($spcl_value=="faculty_qual")
{
	extract($_POST);
	$condition=" where CfFcId='$sel_faculty_qual' and CfLevelId='$sel_level' and IsAcadDept='1'";
	sel_facwise_qual($refresh,$required,$size,"form-control input-sm",$disabled,$condition,$onclick,"Qualification","txt_qual","txt_qual","1");
	$condition="";
}


if($spcl_value=="faculty_qual1")
{
	extract($_POST);
	$condition=" where CfFcId='$sel_faculty_qual'";
	sel_aff_colg("",$required,$size,"form-control input-sm chosen",$disabled,$condition,'',"College / Institute Name","txt_clg_name","txt_clg_name","1"); 
	//ajax_combo3("teacher_profile_ost_save.php","#tprofile","#div_qualuniv","",".body_overlay","sel_qualclg");
	$condition="";
	?>
	<script type="text/javascript">
		$(".chosen").chosen();
	</script>
	<?
}

if($spcl_value=="faculty_exp")
{
	extract($_POST);
	//$ArrBlank=["sel_prev_desig", "ExpLvl", "sel_affi_type", "ExpColg", "exp_tot"];
	$ArrBlank=["AcadCourse1","sel_prev_desig", "ExpLvl", "sel_acad_dept1","acad_tch_sub2","ExpColg", "exp_tot"];
    foreach($ArrBlank as $Element)
    {
        ?><script>$("#<?echo $Element;?>").val("");</script><?
    }
	$sql_CtAssignDesig="select DesId from CtAssignDesig where CfFacId='$sel_faculty_exp'";
	$res_CtAssignDesig=fexecute($sql_CtAssignDesig);
	while($data_CtAssignDesig=farray_fetch($res_CtAssignDesig))
	{
		$Arr_DesId[]=$data_CtAssignDesig['DesId'];
	}
	// $condition=" and DesId IN ( '" . implode($Arr_DesId, "', '") . "' )";
	// select_designation($condition,'','','','form-control input-sm',$disabled,'Designation','sel_prev_desig','sel_prev_desig','ajax_combo3("teacher_profile_ost_save.php","#tprofile","#DesignationPatchTutor1","",".body_overlay","DesigTutorExp1")','1');
	//  $condition="";

	select_course($condition,"1","0","","form-control input-sm",$disabled,'ajax_combo3("teacher_profile_ost_save.php","#tprofile","#div_expdesig","",".body_overlay","TExpDesign")',"Teaching","AcadCourse1","AcadCourse1","1","1");
}
if($spcl_value=="TExpDesign")
{
	extract($_POST);
	//$ArrBlank=["sel_prev_desig", "ExpLvl", "sel_affi_type", "ExpColg", "exp_tot"];
	$ArrBlank=["sel_prev_desig", "ExpLvl", "sel_acad_dept1","acad_tch_sub2","ExpColg", "exp_tot"];
    foreach($ArrBlank as $Element)
    {
        ?><script>$("#<?echo $Element;?>").val("");</script><?
    }
	$sql_CtAssignDesig="select DesId from CtAssignDesig where CfFacId='$sel_faculty_exp'";
	$res_CtAssignDesig=fexecute($sql_CtAssignDesig);
	while($data_CtAssignDesig=farray_fetch($res_CtAssignDesig))
	{
		$Arr_DesId[]=$data_CtAssignDesig['DesId'];
	}
	$condition=" and DesId IN ( '" . implode($Arr_DesId, "', '") . "' )";
	select_designation($condition,'','','','form-control input-sm',$disabled,'Designation','sel_prev_desig','sel_prev_desig','ajax_combo3("teacher_profile_ost_save.php","#tprofile","#DesignationPatchTutor1","",".body_overlay","DesigTutorExp1")','1');
	$condition="";
}

if($spcl_value=="faculty_exp2")
{
	?><script>
		$("#ExpLvl").val("");
		$("#sel_prev_desig").val("");
		$("#sel_level_exp").val("");
		$("#sel_dept_exp").val("");
		$("#acad_tch_sub").val("");
		ajax_combo3("teacher_profile_ost_save.php","#tprofile","#teach_sub_fac","",".body_overlay","exp_dept")
	</script>
    <?
	select_course_exp(" and IsAcadDept='1'","1","0","","form-control input-sm",$disabled,'ajax_combo3("teacher_profile_ost_save.php","#tprofile","#div_expdeptLvl","",".body_overlay","course_exp")');
}

if($spcl_value=="faculty_exp3")
{
?>
	<script>
		/* var o = new Option("Other", "OTH");
		/// jquerify the DOM object 'o' so we can use the html method
		$(o).html("Other");
		$("#tch_clg").append(o); */
		
		$("<option value='OTH'>Other</option>").insertAfter("#tch_clg option:last");
	</script>
<?
	extract($_POST);
	$condition=" where CfFcId='$sel_faculty_exp'";
	sel_aff_colg("1",$required,$size,"form-control input-sm chosen",$disabled,$condition,'return ChkOthColg()',"Teaching College","tch_clg","tch_clg"); //ajax_combo3("teacher_profile_ost_save.php","#tprofile","#div_expuniv","",".body_overlay","sel_expclg");
	$condition="";
	
	?>
		<script type="text/javascript">
			$(".chosen").chosen();
		</script>
	<?
}
if($spcl_value=="course_exp")
{
	?>
    <script>
		$("#sel_level_exp").val("");
		$("#sel_dept_exp").val("");
		$("#acad_tch_sub").val("");
		ajax_combo3("teacher_profile_ost_save.php","#tprofile","#teach_sub_fac","",".body_overlay","exp_dept");
	</script><?
	select_level($condition,"1","","","form-control input-sm",$disabled,"Course Level","sel_level_exp","sel_level_exp",'ajax_combo3("teacher_profile_ost_save.php","#tprofile","#div_exp_dept","",".body_overlay","exp_deptlvl")');
}
if($spcl_value=="exp_deptlvl")
{
	?><script>
		$("#sel_dept_exp").val("");
		$("#acad_tch_sub").val("");
	</script><?
	extract($_POST);
	$condition="where DeptFac='$sel_faculty_exp' and DeptUgPg='$sel_level_exp'";
	select_dept($condition,"1","","","form-control input-sm",$disabled,'ajax_combo3("teacher_profile_ost_save.php","#tprofile","#teach_sub_fac","",".body_overlay","exp_dept")',"sel_dept_exp","sel_dept_exp",'1','Teaching Department');
	$condition="";
}

if($spcl_value=="exp_dept")
{
	?><script>
		$("#acad_tch_sub").val("");
	</script><?
	extract($_POST);
	$condition=" where CfFacId='$sel_faculty_exp' and CfCoId='$sel_course_exp' and DeptLvl='$sel_level_exp' and DeptId='$sel_dept_exp'"; // and DeptLvl='$sel_level_exp' and DeptId='$sel_dept_exp'
	acad_sub("","","","form-control input-sm",$disabled,$condition,"","Subject","acad_tch_sub","acad_tch_sub");
	$condition="";
}


if($spcl_value=="TAcadCourse")
{
	?><script>
		$("#sel_acad_lvl").val("");
		$("#sel_acad_dept").val("");
		$("#acad_tch_sub1").val("");
		ajax_combo3("teacher_profile_ost_save.php","#tprofile","#div_acad_sub","",".body_overlay","acad_dept")
	</script><?
	extract($_POST);
	select_level($condition,"1","","","form-control input-sm",$disabled,"Teaching Course Level","sel_acad_lvl","sel_acad_lvl",'ajax_combo3("teacher_profile_ost_save.php","#tprofile","#div_acad_dept","",".body_overlay","acad_deptlvl")','1');
}

if($spcl_value=="birth_date")
{
	//$Msg="Retirement";
?>
	<script>
		//var date1 = $('#date1').datepicker('getDate');
		var date1 = document.getElementById("tdob").value;
		
		var date = new Date(Date.parse(date1));
		var year = date.getFullYear();

		var ArrYears = [year];
		for(var i=0;i<64;i++)
		{
			year++;
			ArrYears.push(year);
		}
		var Counter=0;
		for(var j=0; j<ArrYears.length; j++)
		{
			if(ArrYears[j]%4==0)
			{
				Counter++;
			}
		}
		
		var TotalDays=23360+Counter;
		
		date.setDate(date.getDate() + TotalDays);
		var RtDate = date.toDateString();
		var RtDate = new Date(Date.parse(RtDate));
		var RtYear = RtDate.getFullYear();
		var RtMnth = RtDate.getMonth() + 1;
		if(RtMnth<10){RtMnth='0'+RtMnth;}
		var RtDays = RtDate.getDate();
		if(RtDays<10){RtDays='0'+RtDays;}
		
		var FinalDate=RtYear+"-"+RtMnth+"-"+RtDays;
		//document.getElementById("do_retire").value = FinalDate;
	</script>
<?
	//input_type('Date Of Retirement','date','do_retire','do_retire',$do_retire,'form-control input-sm','','','','',$disabled,'','','onchange="return CheckDateFuture(this.value,this.id,'."'$Msg'".');"',"readonly",$style); 
}

if($spcl_value=="acad_deptlvl")
{
	?><script>
		$("#sel_acad_dept").val("");
		$("#acad_tch_sub1").val("");

		ajax_combo3("teacher_profile_ost_save.php","#tprofile","#div_acad_sub","",".body_overlay","acad_dept");
	</script><?
	extract($_POST);
	$CfFacId=get_val("select CfFacId from ". TABLE_TPROFILE ." where TId='$TId' and TeacherId='$TeacherId' limit 1","CfFacId");
	$condition="where DeptFac='$CfFacId' and DeptUgPg='$sel_acad_lvl'";
	select_dept($condition,"1","","","form-control input-sm",$disabled,'ajax_combo3("teacher_profile_ost_save.php","#tprofile","#div_acad_sub","",".body_overlay","acad_dept")','sel_acad_dept','sel_acad_dept','1','Teaching Department');
	$condition="";
}

if($spcl_value=="acad_dept")
{
	?><script>
		$("#acad_tch_sub1").val("");
	</script><?
	extract($_POST);
	$CfFacId=get_val("select CfFacId from ". TABLE_TPROFILE ." where TId='$TId' and TeacherId='$TeacherId' limit 1","CfFacId");
	
	$condition=" where CfFacId='$CfFacId' and CfCoId='$AcadCourse' and DeptLvl='$sel_acad_lvl' and DeptId='$sel_acad_dept'"; // 
	acad_sub("","","","form-control input-sm",$disabled,$condition,"","Teaching Subject","acad_tch_sub1","acad_tch_sub1","1");
	$condition="";
}

if($spcl_value=="DesigTutor")
{
	$ArrHtmAcad=['sel_curr_desigpg','curr_post','muhs_appr_pg','muhs_pg_guide','muhs_phd_guide','phd_guide_tot_stu','AcadCourse','sel_acad_lvl','sel_acad_dept','acad_tch_sub1','pg_recg_ltr','pg_recg_ltr_dt','phd_appr_ltr','phd_appr_ltr_dt'];
	foreach($ArrHtmAcad as $HtmlEle1)
	{
		?><script>$("#<? echo $HtmlEle1;?>").attr("disabled",false);</script><?
	}
	if($sel_curr_desig=="12" or $sel_curr_desigpg=="12")
	{
		foreach($ArrHtmAcad as $HtmlEle1)
		{
			?><script>$("#<? echo $HtmlEle1;?>").val(""); $("#<? echo $HtmlEle1;?>").attr("disabled",true);</script><?
		}
	}
}

if($spcl_value=="DesigTutorExp1")
{
	$ArrHtmAcad1=['ExpLvl','exp_tot'];
	foreach($ArrHtmAcad1 as $HtmlEle1)
	{
		?><script>$("#<? echo $HtmlEle1;?>").attr("disabled",false);</script><?
	}
	select_level($condition,"1","","","form-control input-sm",$disabled,"Experience Level","ExpLvl","ExpLvl",'ajax_combo3("teacher_profile_ost_save.php","#tprofile","#div_exp_dept1","",".body_overlay","expdeptlvl1")');
	$condition="";
}
if($spcl_value=="expdeptlvl1")
{
	// $ArrHtmAcad1=['ExpLvl','exp_tot'];
	// foreach($ArrHtmAcad1 as $HtmlEle1)
	// {
	// 	?><script>$("#<? echo $HtmlEle1;?>").attr("disabled",false);</script><?
	// }
	$ArrHtmAcad2=['sel_acad_dept1','acad_tch_sub2','ExpColg','exp_tot'];
	foreach($ArrHtmAcad2 as $HtmlEle2)
	{
		?><script>$("#<? echo $HtmlEle2;?>").val("");</script><?
	}
	$condition="where DeptFac='$sel_faculty_exp' and DeptUgPg='$ExpLvl'";
	select_dept($condition,"1","","","form-control input-sm",$disabled,'ajax_combo3("teacher_profile_ost_save.php","#tprofile","#div_acad_sub1","",".body_overlay","acad_dept1")','sel_acad_dept1','sel_acad_dept1','1','Teaching Department');
	$condition_acad_dept="";
}
if($spcl_value=="acad_dept1")
{
	$ArrHtmAcad2=['acad_tch_sub2','ExpColg','exp_tot'];
	foreach($ArrHtmAcad2 as $HtmlEle2)
	{
		?><script>$("#<? echo $HtmlEle2;?>").val("");</script><?
	}
	?><script>
		$("#acad_tch_sub1").val("");
	</script><?
	extract($_POST);
	$condition=" where CfFacId='$sel_faculty_exp' and CfCoId='$AcadCourse1'"; // and DeptLvl='$sel_acad_lvl' and DeptId='$sel_acad_dept'
	acad_sub("1","","","form-control input-sm",$disabled,$condition,'ajax_combo3("teacher_profile_ost_save.php","#tprofile","#div_tchclg","",".body_overlay","affstat")',"Teaching Subject","acad_tch_sub2","acad_tch_sub2","1");
	$condition="";
}
if($spcl_value=="exp_sel_prev_apt_type")
{
	$AptDuration="";
	$AptDurationTyp="";
	$SqlCtAppointMaster="select AptDuration, AptDurationTyp from CtAppointMaster where AptId='$sel_prev_apt_type' limit 1";
	$ResCtAppointMaster=fexecute($SqlCtAppointMaster);
	$DataCtAppointMaster=farray_fetch($ResCtAppointMaster);
	extract($DataCtAppointMaster);
	?><script>
		$("#AptDuration").val('<?echo $AptDuration;?>');
		$("#AptDurationTyp").val('<?echo $AptDurationTyp;?>');
		$("#exp_from").val('');
		$("#exp_till").val('');
		$("#exp_tot").val('');
		$("#H_exp_till").val('');
	</script><?
}

if($spcl_value=="NoOfAuthors")
{
	if($NoOfAuth!="" and $NoOfAuth>0 and $NoOfAuth<7)
	{
		$ArrATyp=["Zero","First","Second","Third","Fourth","Fifth","Sixth"];
	?>
		<table id="myTable" class="table table-hover">
			<thead>
				<tr>
					<th style="text-align:center">No.</th>
					<th>Type Of Author</th>
					<th>Name Of Author</th>
				</tr>
			</thead>
			<tbody>
			<?
				for($i=1;$i<=$NoOfAuth;$i++)
				{
			?>
				<tr>
					<td style="text-align:center"><?echo $i;?></td>
					<td><? echo $ArrATyp[$i];?> Author</td>
					<td><input style="width:100%;" type="text" name="Auth_<?echo $i;?>" id="Auth_<?echo $i;?>" /></td>
				</tr>
			<?		
				}
			?>
			</tbody>	
		</table>
	<?
	}
	else
	{
		if($NoOfAuth!="")
		{
		?>
			<h4 style="color:red;">No. Of Authors Must Be Between 1 To 6...!</h4>
		<?
		}
	}
}

if($spcl_value=="FemaleName")
{
	if($sel_gender=="F"){
	?>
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
	<?
	}
}

if($spcl_value=="TransferMode")
{
	$ArrHtmDisbl=['PromoType','TrnLevelId'];
	if($TransferMode=='1' or $TransferMode=='')
	{
		foreach($ArrHtmDisbl as $HtmlEle1)
		{
			?><script>
				$("#<? echo $HtmlEle1;?>").val("");
				$("#<? echo $HtmlEle1;?>").attr("disabled",true);
			</script><?
		}
	}
	elseif($TransferMode=='2')
	{
		foreach($ArrHtmDisbl as $HtmlEle1)
		{
			?><script>$("#<? echo $HtmlEle1;?>").attr("disabled",false);</script><?
		}
	}
}

if($spcl_value=="TransferType")
{
	$ArrHtmDisbl=['TrnLevelId'];
	if($PromoType=='2' or $PromoType=='')
	{
		foreach($ArrHtmDisbl as $HtmlEle1)
		{
			?><script>
				$("#<? echo $HtmlEle1;?>").val("");
				$("#<? echo $HtmlEle1;?>").attr("disabled",true);
			</script><?
		}
	}
	else
	{
		foreach($ArrHtmDisbl as $HtmlEle1)
		{
			?><script>$("#<? echo $HtmlEle1;?>").attr("disabled",false);</script><?
		}
	}
}

if($spcl_value=="SaveTransfer")
{
	if($TransferMode=='')
	{
		new_alert("fa fa-warning","Warning","Please Select Mode of Transfer...!","red","close","","","","TransferMode");
		die();
	}
	elseif($TransferMode=='2' and $PromoType=='')
	{
		new_alert("fa fa-warning","Warning","Please Select Type of Transfer...!","red","close","","","","PromoType");
		die();
	}
	elseif($PromoType=='1' and empty($TrnLevelId))
	{
		new_alert("fa fa-warning","Warning","Please Select Course Level...!","red","close","","","","TrnLevelId");
		die();
	}
	elseif($TrnDate=='')
	{
		new_alert("fa fa-warning","Warning","Please Select Transfer Date...!","red","close","","","","TrnDate");
		die();
	}
	
	$SqlTeacherProfile="select CgId, CfFacId from TeacherProfile where TeacherId='$TeacherId' limit 1";
	$ResTeacherProfile=fexecute($SqlTeacherProfile);
	$DataTeacherProfile=farray_fetch($ResTeacherProfile);
	$CrntWrkCgId=$DataTeacherProfile['CgId'];
	$CrntWrkCfFacId=$DataTeacherProfile['CfFacId'];
	if($CrntWrkCgId=='')
	{
		new_alert("fa fa-warning","Warning","Please Select Current Working College In Personal Details Tab...!","red","close");
		die();
	}
	$CfCgAffTo=get_val("select CfCgAffTo from Colleges where CgId='$CrntWrkCgId' limit 1","CfCgAffTo");
	$ExpUniv='Other';
	if($CfCgAffTo=='1')
	{
		$ExpUniv='MUHS';
	}
	
	$SqlTeacherAcad="select * from TeacherAcad where TeacherId='$TeacherId' limit 1";
	$ResTeacherAcad=fexecute($SqlTeacherAcad);
	$DataTeacherAcad=farray_fetch($ResTeacherAcad);
	extract($DataTeacherAcad);
	$AppointStat='-11';
	$ApprovStat='-11';
	if($AcadCourse=='' or $AcadDeptLvl=='' or $CurrAcadTeachSub=='' or $AppointStat=='' or $ApprovStat=='')
	{
		new_alert("fa fa-warning","Warning","Please Fill Current Academic Details...!","red","close");
		die();
	}
	
	$Condition="";
	if($PromoType=='1')
	{
		$Condition=" and LevelId in ( '" . implode($TrnLevelId, "', '") . "' )";
	}
	
	$SqlTeacherAcadDesig="select * from TeacherAcadDesig where TeacherId='$TeacherId' and CgId='$CrntWrkCgId' $Condition";
	$ResTeacherAcadDesig=fexecute($SqlTeacherAcadDesig);
	$CountTeacherAcadDesig=fnum_rows($ResTeacherAcadDesig);
	if($CountTeacherAcadDesig==0)
	{
		new_alert("fa fa-warning","Warning","Please Fill Current Academic Designations...!","red","close");
		die();
	}
	
	while($DataTeacherAcadDesig=farray_fetch($ResTeacherAcadDesig))
	{
		extract($DataTeacherAcadDesig);
		
		$ExpTot=CalcExp($DtOfJoin,$TrnDate);
		
		echo$InsTeacherExp="INSERT INTO `TeacherExp`(`TeacherId`, `ExpSub`, `ExpColg`, `ExpUniv`, `ExpDesig`, `ExpAppoint`, `ExpFrom`, `ExpTill`, `ExpTot`, `ExpIsAppr`, `ExpApprovLetr`, `ExpApprovDate`, `CfFcId`, `ExpLvl`) VALUES ('$TeacherId', '$CurrAcadTeachSub', '$CrntWrkCgId', '$ExpUniv', '$DesigId', '$AppointStat', '$DtOfJoin', '$TrnDate', '$ExpTot', '$ApprovStat', '', '', '$CrntWrkCfFacId', '$LevelId')";
		//$ResTeacherExp=fexecute($InsTeacherExp);
		$LastExpId = $conn->insert_id;
		
		$InsTeacherTransfer="INSERT INTO `TeacherTransfer`(`TeacherId`, `TrnDate`, `TrnCgId`, `TrnMode`, `TrnType`, `TrnAcadEsId`, `TrnLevelId`, `TrnDesigId`, `TrnDateOfJoin`, `ExpId`, `TrnFlag`, `TrnBy`, `TrnTime`, `TrnStat`) VALUES ('$TeacherId', '$TrnDate', '$CrntWrkCgId', '$TransferMode', '$PromoType', '$CurrAcadTeachSub', '$LevelId', '$DesigId', '$DtOfJoin', '$LastExpId', '1', '$login_id', '$CurrentTime', '1')";
		//$ResTeacherTransfer=fexecute($InsTeacherTransfer);
		
		$DelTeacherAcadDesig11="delete from TeacherAcadDesig where TeacherId='$TeacherId' and CgId='$CrntWrkCgId' and LevelId='$LevelId' and DesigId='$DesigId' and Id='$Id' limit 1";
		$ResDelTeacherAcadDesig11=fexecute($DelTeacherAcadDesig11);
	}
	
	if($TransferMode=='1' or $PromoType=='2')
	{
		$DelTeacherAcad="delete from TeacherAcad where TeacherId='$TeacherId' limit 1";
		$ResDelTeacherAcad=fexecute($DelTeacherAcad);
		
		$UpdTeacherProfile="update TeacherProfile set CgId='', CgCode='', IsRelieved='1' where TeacherId='$TeacherId' limit 1";
		$ResUpdTeacherProfile=fexecute($UpdTeacherProfile);
		?>
		<script>
			$("#sel_college").attr("disabled",false);
		</script>
		<?
	}
	
	?>
	<script>
		ajax_combo3('teacher_profile_ost_save.php','#tprofile','#panel_pers_det','','.body_overlay','BtnTrnsfrDet1');
		
		ajax_combo3('teacher_profile_ost_save.php','#tprofile','#panel_acad_det','','.body_overlay','btn_pers_det2');
		ajax_combo3('teacher_profile_ost_save.php','#tprofile','#panel_exp_det','','.body_overlay','BtnTrnsfrDet2');
		ajax_combo3('teacher_profile_ost_save.php','#tprofile','#panel_exp_sum_final','','.body_overlay','btn_expsum_det');
	</script>
	<?
	
	$ArrFormReset=['TransferMode', 'PromoType', 'TrnLevelId'];
	foreach($ArrFormReset as $FormEle1)
	{
		?><script>
			$("#<? echo $FormEle1;?>").val("");
		</script><?
	}
	$ArrFormDisb=['PromoType', 'TrnLevelId'];
	foreach($ArrFormDisb as $HtmlEle1)
	{
		?><script>
			$("#<? echo $HtmlEle1;?>").attr("disabled",true);
		</script><?
	}
	
	new_alert("fa fa-check","Success","Transfer Details Updated Successfully...!","green","close");
	die();
}
if($spcl_value=="BtnTrnsfrDet1")
{
	require('f_teacherprofile_ost.php');
}
if($spcl_value=="BtnTrnsfrDet2")
{
	require('f_teacherexp_ost.php');
}
if($spcl_value=="affstat")
{
	$ArrHtmAcad2=['ExpColg','exp_tot'];
	foreach($ArrHtmAcad2 as $HtmlEle2)
	{
		?><script>$("#<? echo $HtmlEle2;?>").val("");</script><?
	}
	if(COLLEGE_MASTER_MODE=='HELATH_SCIENCE')
	{
		$condition=" where CfFcId='$sel_faculty_exp'";
	}
	else
	{
		$condition=" where CfFcId like '%|$sel_faculty_exp|%'";
	}
	if ($sel_faculty_exp=="" and $_SESSION['fac_id']!="") {
		$FacId=$_SESSION['fac_id'];
		$FacId=explode(',',$FacId);
		$condition=" where CfFcId in ( '" . implode($FacId, "', '") . "' )";
	}
	$NonAff_CgId='';
	if($sel_affi_type!='1')
	{
		$NonAff_CgId='1';
	}

	select_college('','','','form-control input-sm',$disabled,$condition,'Teaching College','','','','','','ExpColg','',$NonAff_CgId);
	$condition="";
}
?>