<?php
	$sel_college=$_REQUEST['sel_college'];
	$sel_role=$_REQUEST['sel_role'];
	$sel_subject=$_REQUEST['sel_subject'];
	$sel_center=$_REQUEST['sel_center'];
	$sel_division=$_REQUEST['sel_division'];
	$sel_district=$_REQUEST['sel_district'];
	$sel_sup_fact=$_REQUEST['sel_sup_fact'];
	$sel_teacher=$_REQUEST['sel_teacher'];
	$sel_doc_type=$_REQUEST['sel_doc_type'];
	$sel_level=$_REQUEST['sel_level'];
	$sel_dept=$_REQUEST['sel_dept'];
	
	$ExmId=$_REQUEST['ExmId']; // For Exam
	$batch_input=$_REQUEST['batch_input'];
	$batch_opt=$_REQUEST['batch_opt'];
	
	$login_id=$_SESSION['login_id']; //university session variable
	date_default_timezone_set('Asia/Kolkata');
    $activity_date=date('Y-m-d h:i:sa');
	$m_mode=$_REQUEST['mode'];

	//for district
	$m_txt_dist_no=mysqli_real_escape_string($conn,$_POST['txt_dstcode']);
	$m_txt_dist_name=$_POST['txt_dist_name'];
	$m_dscode=$_REQUEST['DsCode'];
	$m_dsid=$_REQUEST['CfDsId'];
	
	//for town
	$m_txt_town_no=$_POST['txt_towncode'];
	$m_txt_town_name=$_POST['txt_town_name'];
	$m_sel_district=$_REQUEST['sel_district'];
	$m_tncode=$_REQUEST['TnCode'];
	$m_tnid=$_REQUEST['CfTnId'];
	
	//For Super Faculty
	$SFacId=$_REQUEST['SFacId'];
	$SFcCode=$_REQUEST['FcCode'];
	$SFcDesc=$_REQUEST['txt_fc_name'];

	//for faculty
	$m_txt_faculty_no=$_POST['txt_facode'];
	$m_txt_faculty_name=$_POST['txt_faname'];
	$m_fccode=$_REQUEST['FcCode'];
	
	//for course
	$m_txt_cocode=$_POST['txt_cocode'];
	$sel_faculty=$_REQUEST['sel_faculty'];
	$m_txt_coname=mysqli_real_escape_string($conn,$_POST['txt_coname']);
	$m_sel_pattern=$_POST['sel_pattern'];
	$m_txt_years=$_POST['txt_years'];
	$m_txt_exams=$_POST['txt_exams'];
	$m_txt_maxyears=$_POST['txt_maxyears'];
	$m_txt_sessions=$_POST['txt_sessions'];
	$CfCoId=$_REQUEST['CfCoId'];
	$is_branch=$_REQUEST['is_branch'];
	$entry_type=$_REQUEST['entry_type'];
	$co_level=$_REQUEST['co_level'];
	$m_coshname=mysqli_real_escape_string($conn,$_REQUEST['txt_coshname']);
	
	//for branch
	$m_txt_branch_code=$_POST['txt_branch_code'];
	$m_txt_branch_active=$_POST['txt_active'];
	$m_txt_branch_name=$_POST['txt_branch_name'];

	//for exam
	$sel_course=$m_sel_course=$_REQUEST['sel_course'];
	$m_txt_srno=$_POST['txt_srno'];
	$m_txt_name=$_POST['txt_name'];
	$m_txt_code=$_POST['txt_code'];
	$m_txt_sname=$_POST['txt_sname'];
	$m_txt_branch=$_POST['txt_branch'];
	$m_chk_colg_exam=$_POST['chk_colg_exam'];
	$m_txt_sub=$_POST['txt_sub'];
	$m_txt_marks=$_POST['txt_marks'];
	$m_txt_per1=$_POST['txt_per1'];
	$m_txt_per2=$_POST['txt_per2'];
	$m_txt_passpc=$m_txt_per1.$m_txt_per2;
	$m_sel_class=$_POST['sel_class'];
	$EmId=$_REQUEST['EmId'];
	$exm_name=$_POST['exm_name'];
	$EmSrNo=$_REQUEST['EmSrNo'];
	if($EmSrNo!=''){
		$m_txt_srno=$EmSrNo+1;
	}
	
	//subject
	$sub_name=$_REQUEST['sub_name'];
	$sub_code=mysqli_real_escape_string($conn,$_REQUEST['sub_code']);
	$sub_shot_name=$_REQUEST['sub_shot_name'];
	$sub_grades=$_REQUEST['sub_grades'];
	$pass_mks=$_REQUEST['pass_mks'];
	$pass_percentage=$_REQUEST['pass_percentage'];
	$type_thpr=$_REQUEST['type_thpr'];
	$sel_sub_head=$_REQUEST['sel_sub_head'];
	//$credits=$_REQUEST['credits'];
	$EsId=$_REQUEST['EsId'];
	//$branch=$_REQUEST['branch'];
	$sel_branch=$_REQUEST['sel_branch'];
	$EmId=$_REQUEST['EmId'];
	$max_mks=$_REQUEST['max_mks'];
	$sel_group=$_REQUEST['sel_group'];
	$group_name=$_POST['group_name'];
	//for session
	$sessionf=$_REQUEST['sessionf'];
	$sessione=$_REQUEST['sessione'];
	$session=$sessionf."-".$sessione;
	$session_code=$_REQUEST['session_code'];
	$session_name=$_REQUEST['session_name'];
	$status=$_REQUEST['status'];
	$SnNo=$_REQUEST['SnNo'];
	$exm_lvl=$_REQUEST['exm_lvl'];
	$clg_level=$_REQUEST['clg_level'];
	$count_tot=$_REQUEST['count_tot'];
	$sel_entry=$_REQUEST['sel_entry'];
	$is_ppr=$_REQUEST['is_ppr'];
	$sel_head=$_REQUEST['sel_head'];
	$endofsub=$_REQUEST['endofsub'];
	$GrpCode=$_REQUEST['GrpCode'];
	
	//for college
	$col_code=$_REQUEST['CgCode'];
	$col_name=$_POST['col_name'];
	$m_cgintake=$_POST['intake_cap'];
	$sel_clg_type=$_REQUEST['sel_clg_type'];
	$m_affi_no=$_POST['affi_no'];
	$m_clg_add=mysqli_real_escape_string($conn,$_POST['col_addr']);
	$m_col_city=mysqli_real_escape_string($conn,$_POST['col_city']);
	$m_sel_taluka=$_POST['sel_taluka'];
	$m_prin_name=mysqli_real_escape_string($conn,$_POST['prin_name']);
	$m_prin_contact=$_POST['prin_contact'];
	$m_prin_email=$_POST['prin_email'];
	$m_web_address=mysqli_real_escape_string($conn,$_POST['web_address']);
	
	//for session course
	//$sel_session=$_REQUEST['sel_session'];
	$status=$_REQUEST['status'];
	$txt_search=$_REQUEST['txt_search'];
	$CShid=$_REQUEST['CShid'];
	$sel_course_hid=$_REQUEST['sel_course_hid'];

	//exam session
	$ShId=$_REQUEST['ShId'];
	
	$sel_session=$m_sel_session=$_REQUEST['sel_session'];
	$m_sel_cet=$_REQUEST['sel_cet'];
	$m_sel_cate=$_REQUEST['sel_cate'];
	
	//fees master
	$text_fees=$_REQUEST['text_fees'];
	
	$sel_faculty_appt=$_REQUEST['sel_faculty_appt'];
	$sel_course_appt= $_REQUEST['sel_course_appt'];
	$sel_acadsub=$_REQUEST['sel_acadsub'];
	
	//role
	$sel_role=$_REQUEST['sel_role'];
	$sel_teacher=$_REQUEST['sel_teacher'];
	
	//for capcentre
	$sel_capcenter=$_REQUEST['sel_capcenter'];

	//for designation master
	$desig_name = $_REQUEST['desig_name'];
	$sel_desig_type = $_REQUEST['sel_desig_type'];
?>