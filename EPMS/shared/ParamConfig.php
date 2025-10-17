<?php
if(PARAM_CONFIG_MODE=="MGM")
{	
	if ($_SESSION['Role'] == 'R25'){ $menuBartyp = "Fixed"; }
	else{ $menuBartyp = "Overlay"; }
	define('MENUBAR',$menuBartyp); //Overlay, Toggle, Fixed
	define('COURSE_CAPTION','Course'); //Overlay, Toggle, Fixed
	define('SEATNO_CAPTION','Seat No');
	define('MENUBAR','Fixed'); //Overlay, Toggle, Fixed
	define('PRN_DUAL_FORM','2'); //1:SAME FOR ALL  APPLICATION 2: DIFFERENT FOR ALL APPLICATION
	define('UNIVERSITY_TITLE','MGM');
	define('DO_NOT_PROCESS_RESULT_IF_MARK_ENTRY_MISSING','False');
	define('MARKS_FAIL_LEVEL','SUBJECT'); //HEAD or SUBJECT, in muhs if student is failed in single head then he/she has to appear for complete subject again
	define('SHOW_DIV_DISTRICT', 'False'); // Show division and district while defining theroy center
	define('UNIVERSITY_NAME','MGM INSTITUTE OF HEALTH SCIENCES, NAVI MUMBAI');
	define('UNIVERSITY_ADDRESS', 'MGM Educational Campus, Sector 1, Kamothe, Navi Mumbai-410209, Maharashtra State (India)');
	define('UNIVERSITY_NAME_HALLTICKET','MGM INSTITUTE OF HEALTH SCIENCES, NAVI MUMBAI');
	define('UNIVERSITY_LOGO','../shared/images/Mgm_Logo.jpg');
	define('UNIVERSITY_LOGO_FRONT','./shared/images/Mgm_Logo.jpg');
	define('UNIVERSITY_HEADER_LOGO','../shared/images/Mgm_Logo.jpg');
	define('STUDENT_REGFORM_STATUS','DISABLED');
	define('STUDENT_CENTER_ASSIGN_TH','SFACULTY');
	define('BLOCK_ATTENDANCE','RAM_ATT');
	define('ADMISSION_QUOTA','False'); //show admission quota in reservation tab if True [show], False[hide]
	define('MSG_SENDER','MGMIHS, NAVI MUMBAI');
	define('MARK_ENTRY_BATCH_MODE','True');
	define('SESSION_CALENDAR','True');
	define('SHOW_DIVISION','True');
	define('SHOW_DISTRICT','True');
	define('CLG_EXTH_DISABLE','False');
	define('CLG_INMARKS','True'); // For Internal Marks Entry in college login.
	define('MARATHIMASTER','True');
	define('COLLEGE_MASTER_MODE','HELATH_SCIENCE'); //TECHNICAL,
	define('GRPPASSFAILDEPENDENCY','True'); // If Group Is Failed Then Subject Is Failed...
	define('AUTOCLGCODE','True');
	define('EXM_TIME_TBL','PPR_LVL');  //PPR_LVL, IS_EXM_LVL
	define('OPT_WORKFLOW_PROCESS','1'); //optimization of workflow process i.e. only such candidates whose criterial values are changed after workflow processing
	define('CLASS_IMP_MODE','SUB'); //EXM or SUB
	define('WEB_API_MODE','False'); //Web api mode true / false
	define('EXAM_FPRM_CENT_COL_PREF','False'); //Ask for prefrences in exam form at college level
	define('EXM_TIME_TBL_MODE','Traditional'); //Exam Time Table Mode MUHS-->SrNo / Traditional
	define('PRN_TEXTBOX','False'); // To enter PR No. if already generated...
	define('STU_INTIMATE_LOGIN_CRED','False'); // To intimate username and password to student in college level enrollment
	define('STU_INTIMATE_PROF_SUBMIT','False'); // To intimate profile sumbmission to student
	define('STU_INTIMATE_PROF_STAT','False'); // To intimate profile status
	define('STU_INTIMATE_PRN','False'); // To intimate PR No to student
	define('INTIMATE_MERIT_BASED_ADM_STAT','True'); // To intimate MERIT ALLOTMENT to student
	define('STU_INTIMATE_ADM_CNCL','False'); // To intimate aadmission cancellation status
	define('NAAC_CAPTION','False'); // To Display NAAC Description
	define('OP_SUB_CODE','MULTI'); // Optional subject selection mode SINGLE / MULTI
	define('OMR_CODE','1'); // OMR Code
	define('STUD_EXM_PREF_CENT', 'NA'); //CITY,NA
	define('OTP_BASED_LOGIN', '0');
	define('IS_OTHER_THAN_HOME_UNIV', 'True');// For TC, added Other than home university option in college combo
	define('SHOW_MARKS_MODE', 'DECIMAL');// INTEGER OR DECIMAL
	define('SHOW_MARKSHEET_HEADER', '0');
	define('SHOW_F_FAIL_SUB_MARKS_DASH','True'); // To show F in front of marks in marks dashborad  to failed head
	define('PLACE_IN_MARKSHEET','MGMIHS, NAVI MUMBAI');
	define('THF_MODE','False');
	define('SHOW_SUB_IN_TAB_FORM','False');
	define('CLUB_MARKS_IF_ABSENT','True'); //Ture, False --> If candidate is abstent in single head then club the marks of remaining heds to his upper head
	define('SHOW_COURSE_FORMAT','COMBO'); // COMBO: Show COURSE COMBO , TEXT:COURSE TEXTBOX IN EDUCATION/QUALIFICATION TAB
	define('SHOW_BOARD_OR_UNIVERSITY_FORMAT','TEXT'); // COMBO: Show BOARD/UNIVERSITY COMBO , TEXT: BOARD/UNIVERSITY TEXTBOX IN EDUCATION/QUALIFICATION TAB
	define('SHOW_COLLEGE_NAME','0'); // 1:show 2:hide
	$ApiArrOfSsoDetails=array('0','https://iums19-live-130002.campusnexus.cloud/api.php/user/usersync/createuser','d6423c99f11b20693cb9cc78b3ea3c14'); //Sso Login
	$ApiArrOfCoCollegesDetails=array('0','https://amsiapi19-live-130002.campusnexus.cloud/API/Admission/InstituteDetails','SVVNU0FQSTpDUVZQUzA4MTRD'); //Affilation Data
	$ApiArrOfEsCollegesDetails=array('0','https://amsiapi23-live-130002.campusnexus.cloud/API/Admission/InstituteSubjectDetails','SVVNU0FQSTpDUVZQUzA4MTRD'); //Affilation Subject Data
	$ApiArrOfHrmsDetails=array('0','http://iums19-live-130002.campusnexus.cloud/system/hrappservices/EmployeeMaster','d6423c99f11b20693cb9cc78b3ea3c14'); //Hrms Data
	$ApiArrOfMasterDetails=array('0','https://amsiapi19-live-130002.campusnexus.cloud/API/Admission/PostMasterDetails','IUMSAPI','CQVPS0814C','SVVNU0FQSTpDUVZQUzA4MTRD'); //Masters for Affilation Details
	$ApiArrOfSsoLoginCheck=array('0','https://iums19-live-130002.campusnexus.cloud/index.php'); //SSO Login Check
	$ApiArrOfIndexUrl1=array('0','https://iums19-live-130002.campusnexus.cloud/index.php'); //Logout URL
	$ApiArrOfDashboardUrl1=array('0','https://iums19-live-130002.campusnexus.cloud/index.php/dashboard'); //Dashboard URL
	
	define('ASGN_COLG_MARK_ENTRY_USER','1');
	define('FOOTER_MODE','SMB'); //SMB, CMI
	define('SHOW_PROV_PRN_IDENTIFIER','False');
	define('PROV_PRN_IDENTIFIER','T');
	define('IS_INTERNATIONAL_STUD','true');
	define('APPNO_DUAL_FORM','1'); //1:SAME FOR ALL  APPLICATION, 2: DIFFERENT FOR ALL APPLICATION, 3: Dual Admission Not Applicable
	define('ALLOW_PARTIAL_PAYMENT','0'); //0: Pay Full Fees | 1:Student Allow to Pay Partial Fees
	define('STATE_IN_PRN_GENRATION','false');
	define('AUTO_PRN_FETCH','false');//TRUE:IN DUAL APLLICATION AUTOMATICALLY ADD SAME PRN NO,FALSE:FOR PRN NO USES THE GENRATE PRN MODULE
	define('BYPASS_ADM_FEE_MODULE','True');
	define('PAYMENT_KIT_PATH_1','OnlinePayment/PaymentCode'); //online payment kit folder path
	define('PAYMENT_RESP_URL_1','https://epms.mgmuhsonline.in/OnlinePayment/PaymentCode/meTrnSuccess.php'); 
	define('PAYMENT_PAY_URL_1','OnlinePayment/PaymentCode/meTrnPay.php');
	define('BYPASS_AFFILIATION_SUB','True'); //To bypass affiliation subject assignment procees, college wise subjects for selection
	define('PAYMENT_MERCHANT_ID',''); //MerchantId 
	define('PAYMENT_MERCHANT_KEY',''); //MerchantKey
	define('PAYMENT_OPTION','3'); //1:PayOnline 2:PayOffline 3:Show Both
	define('ONLINE_PAYMENT_AUTO_RECON','False'); //True:Online Payment Reconcilation is done on payment transaction success
	define('PAYMENT_SERVICE_ID',''); //ServiceId 
	define('PAYMENT_SERVICE_NAME',''); //ServiceName 
	define('CHK_ADMFEE_CLG_TO_UNIV_IN_UNIV_LOGIN','True'); //In university login fetch only such candidates whose college to university payment transfer is done
	define('PRE_ADM_EXM_CENTER','Centers'); //Centers or Colleges : External centers of same college master is used as center
	define('CAPTCHA_MODE', 'off');
	define('PWDKEY', '{smb22');//password key for mgm
	define('MARK_PREV_PASSED_HEAD', 'NA'); // To show identifier in marks dashboard, define as NA if not applicable
	define('SHOW_VALUE_TO_PREV_PASS_SUB', 'EX'); // To show identifier in marks dashboard for previously passed subjects, define as NA if not applicable
	define('MRK_SHT_LGC', 'on'); //for mgm marksheet for EmId 722 // on or off
}
?>