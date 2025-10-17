<?
////////////Registration Form Validation///////////////////////////////////////////
	unset($CompulsoryVal);
	GetEntranceExmValidation($CfFcId,$LevelId,$CoId,$sel_session,'1',$sel_stu_cate,$sel_ph);
	
	$FullName=trim($FullName);
	if((in_array($LevelId, $CommonLevelId)) and $LevelId!='' and $mode!='edit' and $LevelId!='2' and $col_login=='R1')
	{
	    $date2 = strtotime($admi_date);  
		$date1 = strtotime($txt_dob);  
		$diff = abs($date2 - $date1);  
		$years = floor($diff / (365*60*60*24)); 
		$a=date('d-m-Y',strtotime($admi_date));

		$admi_mindte=date('Y-m-d', strtotime('-4 months'));	///old is 2 month 29-06-2019
		$admi_selecteddte=date('Y-m-d', strtotime($admi_date));	
		$admi_maxdte=date('Y-m-d');	

		$admi_maxdtenew = strtotime($admi_maxdte);
		$admi_selecteddtenew = strtotime($admi_selecteddte);
		$admi_mindtenew = strtotime($admi_mindte);

		if($admi_selecteddtenew > $admi_maxdtenew)
		{
				$Disdte=date('d-m-Y',strtotime($admi_maxdte));
				$msg="Admission Date Should Not be Greater Than  $Disdte";
				new_alert('fa fa-warning', 'WARNING',$msg, 'Red', 'close','','','','admi_date');exit(); 
		}
		/*if($admi_selecteddtenew < $admi_mindtenew)
		{
				$Disdte=date('d-m-Y',strtotime($admi_mindte));
				$msg="Admission Date Should Not be Less Than  $Disdte";
				new_alert('fa fa-warning', 'WARNING',$msg, 'Red', 'close','','','','admi_date');exit(); 
		}*/
		$msg='';
		if($admi_date > $CourseJoining)
		{
			new_alert('fa fa-warning', 'WARNING',"Date of Joining to the Course Should be Greater than Date of Admission", 'Red', 'close','','','','CourseJoining');exit();
		}
	}	
	
	$CompulsoryVal=array("CoId",'admi_date','txt_email','txt_mob_no','sel_gender','txt_dob','sel_nationality','txt_voter','sel_ph','sel_org_donate',"sel_quota");	// dont delete array element unset($array[14]);

	if($CoAdmMode=='3')
	{
		if($ISNRI!='1')
		{
			if($sel_cntry=='101')//17-03-2020 other than india
			{
				array_push($CompulsoryVal,'cet_type','cet_mark');
				$CetName=get_val("SELECT EntName FROM `CtEntranceExm` where EntId='$cet_type' limit 1","EntName");
				GetEntranceExmValidation($CfFcId,$LevelId,$CoId,$sel_session,'2',$sel_stu_cate,$sel_ph,$CetName);
				GetEntranceExmValidation($CfFcId,$LevelId,$CoId,$sel_session,'3',$sel_stu_cate,$sel_ph,$CetName);
			}
		}
		
	}
	
	$chk_dupliDisablefields=get_val("select count(*) as num from CtStudQual where UniqId='$m_uniq_id' and FormNo='$FormNo'","num");
	if($mode!='edit')
	{
		array_push($CompulsoryVal,'sel_stu_cate','sel_admi_cat');			
	}

	/*  if($sel_admi_cat=='12' and  $sel_stu_cate!='2')
	// {
	// 	new_alert('fa fa-warning', 'WARNING', 'EWS Category Applicable only for Open Constitutional Category of Student...!', 'Red', 'close','','','','sel_stu_cate');?>
	// 	<script>$("#sel_stu_cate").val("");</script><?exit(); 
	 }*/
	if(mob_no_validation($txt_mob_no)=='False')
	{
        new_alert('fa fa-warning', 'WARNING', 'Please Enter Valid Mobile Number...!', 'Red', 'close','','','','txt_mob_no');exit(); 
    }

    if (email_validation($txt_email)=='False')
    {
         new_alert('fa fa-warning', 'WARNING', 'Please Enter Valid Email Address...!', 'Red', 'close','','','','txt_email');exit(); 
    }
   
	$ValAdhar=aadhaar_validation($txt_adhar);
	if(empty($ValAdhar))
	{
		new_alert('fa fa-warning', 'WARNING', 'Enter Valid Aadhaar No...!', 'Red', 'close','','','','txt_adhar');?>
		<script>$("#txt_adhar").val("");</script><?exit();
	}

	if($LevelId=='8' and $LevelId!='')//Fellowship
	{
		unset($CompulsoryVal[14]);unset($CompulsoryVal[15]);unset($CompulsoryVal[16]);unset($CompulsoryVal[17]);

		if($FullName=='')
		{
			new_alert('fa fa-warning', 'WARNING', 'Please Enter Full Name Details...!', 'Red', 'close','','','',$val);exit();
		}
		
		if($faculty=='1')
		{ 
			array_push($CompulsoryVal,"Councildate");
			//if faculty is medical then Central/State Council Permanent Valid Upto is Compulsory.
			if($Councildate < $admi_date)
			{
				new_alert('fa fa-warning', 'WARNING', 'Central/State Council Permanent Validity Should not  Be less Than Admisiion Date...!', 'Red', 'close','','','','Councildate');exit();
			}
		} 
		array_push($CompulsoryVal,'InServiceQuoto');
		if($InServiceQuoto=='1'){ array_push($CompulsoryVal,"InServiceTy");} 
	}

	if($LevelId=='2' and $LevelId!='')//ug
	{
		//array_push($CompulsoryVal,'FullName','txt_lname_mar','txt_fname_mar','txt_mname_mar','txt_mothname_mar','Addr1','txt_board');
		array_push($CompulsoryVal,'FullName','txt_fname_mar','txt_mname_mar','txt_mothname_mar','Addr1','txt_board');
		if($CoId=='334'){array_push($CompulsoryVal,"urdu_mk");}
	}

	if(in_array($LevelId, $PGLevelId) and $LevelId!='')//pg
	{
		if($FullName=='')
		{
			new_alert('fa fa-warning', 'WARNING', 'Please Enter Name Details...!', 'Red', 'close','','','',$val);exit();
		}
		array_push($CompulsoryVal,'DegFromMuhs','InServiceQuoto');
		if($CoAdmMode=='3')
		{
			if($ISNRI!='1')
			{
				array_push($CompulsoryVal,'passing_month','cet_mark');
			}
			
		}
		if($InServiceQuoto!='1'){ array_push($CompulsoryVal,"BondedStud");} 
		//if student is muhs then AquiredColg is Compulsory.	
		if($DegFromMuhs=='1' and  $chk_dupliDisablefields=='0'){array_push($CompulsoryVal,"AquiredColg");}
		///for goverment colg in compulsory for InternDate.
		$ArrayForLvel=array('3','4');
		if($clg_type=='1' and $LevelId!='5')
		{ 
			if($CfFcId!='11' and !in_array($LevelId,$ArrayForLvel))//09-11-2019
			{
				array_push($CompulsoryVal,"InternDate");
			}
			
		}
		if($sel_quota=='4' and $mode!='FacEdit' and $ISNRI=='')
		{ 
			array_push($CompulsoryVal,"ISNRI");
		}
		
		//if faculty is medical then Central/State Council Permanent Valid Upto is Compulsory.
		if($faculty=='1')
		{ 
			array_push($CompulsoryVal,"Councildate");
			if($Councildate < $admi_date)
			{
				new_alert('fa fa-warning', 'WARNING', 'Central/State Council Permanent Validity Should Not Be Less Than Admisiion Date...!', 'Red', 'close','','','','Councildate');exit();
			}
		} 
	}
	if($ISNRI!='1')
	{ 	
		if($sel_cntry=='101')//17-03-2020 other than india
		{
			array_push($CompulsoryVal,"sel_domi");
		}
	}

	if($sel_cntry=='101')//17-03-2020 other than india
	{
		array_push($CompulsoryVal,"sel_voting");
	}
	
	//// if nationality is not indian then selection of country is compulsory
	if($sel_nationality!='IN'){ array_push($CompulsoryVal,"sel_cntry");}
	//if quota=4 (15%NRI then )
	if($ISNRI=='1' and $sel_nationality=='IN')
	{ 
		new_alert('fa fa-warning', 'WARNING', 'Please Select Nationality Other than Indian ', 'Red', 'close','','','','sel_nationality');exit();
	}
	if($ISNRI=='1' and $sel_cntry=='101')
	{ 
		new_alert('fa fa-warning', 'WARNING', 'Please Select Country Other than India ', 'Red', 'close','','','','sel_cntry');exit();
	}

	//// if Domicile is non Maharashtra then selection of state is compulsory
	$sel_domi_arr=array('MS','MKB','');
	if(!in_array($sel_domi,$sel_domi_arr)){ array_push($CompulsoryVal,"sel_state"); }
	
	if($LevelId==''){$CompulsoryVal=array('CoId');}	

	$ArrayStuCateSCST = array('3','4'); ///sc.st
	$ArraySC = array('1','3','4','7','8','9','5','11');
	$ArrayOBC = array('1','3','4','7','8','9','5','11','6');
	$ArrayStuCate = array('1','5','7','8','9','6'); ///obc,sbc,nt-1,nt-2,nt-3


	if(in_array($sel_admi_cat, $ArraySC)  and in_array($sel_stu_cate, $ArrayStuCateSCST))
	{
		array_push($CompulsoryVal,"sel_caste_cert","sel_caste_val");
	}
	elseif(in_array($sel_admi_cat, $ArrayOBC)  and in_array($sel_stu_cate, $ArrayStuCate)) 
	{
		array_push($CompulsoryVal,"sel_caste_cert","sel_caste_val","sel_creamy");
		if($sel_creamy=='1')
		{
			array_push($CompulsoryVal,"sel_creamyDte");
		}
	}

	foreach ($CompulsoryVal as $key => $val)
	{
		if($$val=='')
		{
			//new_alert('fa fa-warning', 'WARNING', 'Please Select / Enter All Fields...!', 'Red', 'close','','','',$val);
			new_alert('fa fa-warning', 'WARNING', $val, 'Red', 'close','','','',$val);exit();
			if($m_mode!='edit'){
				GetListOfCtStudQual($FormNo,$m_uniq_id,$mode,$LevelId);
			}
			exit();
		}
	}
	