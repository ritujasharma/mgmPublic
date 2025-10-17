<?php
/* this table is the master for menu*/
define ('TABLE_MENU','menu');

/* this table is the master for Subject for Exam Form menu*/
define ('TABLE_LOGIN','CtLogin');

/* this table stores schema information regarding Student form*/
define ('TABLE_ICRREGN','icrregnforms');

/* This table stores information regarding Upload Documents List. */
define ('TABLE_UPLOAD','doc_upload');

/* this table stores schema information regarding Colleges*/
define ('TABLE_COLLEGE','Colleges');

/* this table stores schema information regarding Collegewise Course*/
define ('TABLE_COCOLLEGES','cocolleges');

/* this table is same as namespace which contains different codes*/
define ('TABLE_CODES','codes');

define ('TABLE_NAMESPACE','namespace');

/* this table is the master for district*/
define ('TABLE_DISTRICTS','Districts');

/* this table is the master for towns*/
define ('TABLE_TOWNS','Towns');

/* This table stores information regarding Super Faculty.*/
define ('TABLE_SUP_FACULTY','CtSuperFaculty');

/* This table stores information regarding Faculty.*/
define ('TABLE_FACULTY','Faculty');

/* this table stores schema information regarding Course*/
define ('TABLE_COURSES','Courses');

/* this table is the master for Course Level*/
define ('TABLE_COURSE_LEVEL','CtCourseLevel');

/* this table is the master for Branch for particular course*/
define ('TABLE_BRANCH','branch');

/* this table is the master for semesters*/
define ('TABLE_EXAMS','Exams');

/* this table is the master for subject*/
define ('TABLE_EXAMSUB','ExamSub');

/* this table is the master for taught subject*/
define ('TABLE_TAUGHTSUB','CtTaughtSub');

/* This table stores information regarding College Types.*/
define ('TABLE_COL_TYPE','CtCoType');

/* This table stores information regarding Quota Types. */
define ('TABLE_ASSIGN_QUOTA','CtAssignQuota');

/* this table is the Quata master*/
define ('TABLE_QUOTA','CtQuotaType');

/* This table stores information regarding Quota Types. */
define ('TABLE_ASSIGN_DOC','CtAssignDoc');

/* This table stores information regarding Documents List. */
define ('TABLE_DOCUMENT','CtListDoc');

/* this table is the master for edu_details*/
define ('TABLE_EDU_DETAILS','edu_details');

/* this table is the State master*/
define ('TABLE_STATE','CtState');

/* this table is the master for CHANGE log of delete and update query*/
define ('TABLE_CHANGELOG','CtChangeLog');

/* this table is the Session master*/
define ('TABLE_SESSION','Sessions');

/* this table is the master for Course Session*/
define ('TABLE_CO_SCHEDULES','CoSchedules');

/* this table is the master for Course Session*/
define ('TABLE_COUNTER','CtCounter');

/* this table is the represents Subject Heads Details*/
define ('TABLE_SUBHEAD','SubHead');

/* this table is the represents Subject Heads Group Details*/
define ('TABLE_GROUP','CtGroupMaster');

/* this table is tO represents Coursewise Fee Details*/
define ('TABLE_FEES','CtCourseFees');

/* this table is to represent division details*/
define ('TABLE_DIVISION','CfDivision');

/* this table is to represent district details*/
define ('TABLE_DISTRICT','Districts');

/* this table is to represent list of documents for teacher profile*/
define ('TABLE_TEACHER_DOC','CtTchDocMaster');

/* this table is to represent different roles assigned to teacher*/
define ('TABLE_ASSIGN_ROLE','CtAssignRole');

/* this table is to assign college as exam centre for practical and theory*/
define ('TABLE_ASSIGN_COLLEGE','CtAssiColgThEx');

/* this table is to assign batches for students for practical exam*/
define('TABLE_ASSIGN_BATCH','CtAssignBatch');

define('TABLE_EXAMFORMS','ExamForms');

// This table for assign seminar shedule
define('TABLE_ASSIGN_SEM','CtAssignsemnr');

// This table for assign cutoff date
define('TABLE_CUTOFFDATE', 'CtCutoffDate');

//This table assigns batch and date to teacher for practical exams subjectwise
define('TABLE_SCHEDULE_BATCH','CtScheduleBatch');

// This table for Genrate Appoint letter
define('TABLE_APPOINT_TH', 'CtAppointTh');

//This table for assign student for theory
define('TABLE_ASSIGN_STU', 'CtAssign_student_th');

//This table for assign time for theory timetable
define('TABLE_TIME_MASTER', 'CtTimeMaster');

//This table for saving time table of theory exam
define('TABLE_TIME_TABLE', 'CtTimeTable');

//This table for saving date entry for theory time table
define('TABLE_DATE_MASTER', 'CtDateMaster');

//Assign pratcical center to students 
define('TABLE_ASSIGN_STUDENT', 'CtAssign_student_pr');

//Create Batch and assign date and time to batches for practical exam
define('TABLE_BATCH_MASTER', 'BatchMaster');

//This table contains different roles that can be assigned to teachers
define('TABLE_ROLEMASTER','RoleMaster');
define('TABLE_INITIALMASTER','CtInitialMaster');
define('TABLE_CASTEMASTER','CtCasteMaster');
define('TABLE_DESIGMASTER','CtDesigMaster');
define('TABLE_POSTMASTER','CtPostMaster');
define('TABLE_APPOINTMASTER','CtAppointMaster');
define('TABLE_DEPTMASTER','CtDeptMaster');
define('TABLE_COUNTRYMASTER','CtCountryMaster');
define('TABLE_ACADSUB','CtAcadSub');
define('TABLE_ACADSUBASSIGN','CtAcadSubAsgn');

/* this table is the represents Teacher Main Profile*/
define ('TABLE_TSUB','TeacherTaughtSub');
define ('TABLE_TPROFILE','TeacherProfile');
define('TABLE_TACAD','TeacherAcad');
define('TABLE_TBANK','TeacherBank');
define('TABLE_TCHANGE','TeacherChange');
define('TABLE_TDOC','TeacherDoc');
define('TABLE_TEXP','TeacherExp');
define('TABLE_TQUAL','TeacherQual');
define('TABLE_TRSRCH','TeacherRsrch');
define('TABLE_TCONF','TeacherConf');
define('TABLE_TOTHREDU','TeacherOthEdu');
define('TABLE_AGE_ELEGIBILITY', 'CtAgeElgMaster');
define('TABLE_DEFINE_EXM', 'CtDefExam');
define('TABLE_ADVERTISE', 'CtAdvtMaster');
define('TABLE_RECRUIT', 'CtRecruitMaster');
define('TABLE_USR_DEPT', 'CtUserDept');
define('TABLE_INTRVW_CAND', 'CtIntrviwCand');
define ('TABLE_PANEL_LIST','CtIntrviwPanelList');
define ('TABLE_ADMFORMS','CtAdmsnForm');
define ('TABLE_STUWRKFLWELGMASTER','CtStuWrkFlwElgMaster');

/* this table is to represent different designation assigned to teacher*/
define ('TABLE_ASSIGN_DESIGNATION','CtAssignDesig');
define ('TABLE_AsignDoc','CtAsignDoc');
define ('TABLE_EntranceExm','CtEntranceExm');
define ('TABLE_CATEMASTER','CtCatMaster');

define ('TABLE_TCLCMASTER','TcLcMaster');
define ('TABLE_TABACAD','TabStuAcademic');
define('TABLE_TSUB','teachertaughtsub');


// Mgm Convocation Student Master table if student data is not in our system
define('TABLE_STUDENT_MASTER', 'StudentMaster');

//Mgm Thesis module
define ('TABLE_THESIS','ThesisInfo');
define ('TABLE_DOCUPLOAD','THStudDoc');
define ('TABLE_GUIDE_DETAILS','THGuideDet');
define ('TABLE_THESIS_RESULTS','ThesisResults');
define ('TABLE_THESIS_DETAILS','ThesisDetail');
define ('TABLE_THESIS_RATINGS','ThesisRating');
define ('TABLE_THESIS_Remu','ThesisRemuneration');
define ('TABLE_THESIS_RemuTran','THRemuTransaction');
/* this is used for constant variable to define number of evaluators required  */
define('ASSIGN_EVAL','3');
define ('TABLE_SCHM_MASTER','scheme_master');
define ('TABLE_ASSIGN_SCHEME','OeAsgnSchm');
?>