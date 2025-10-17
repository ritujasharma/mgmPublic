<?
////////////Registration Form Validation///////////////////////////////////////////
	unset($CompulsoryVal);

	$CompulsoryVal=array("CoId",'admi_date','txt_email','txt_mob_no','sel_gender','txt_dob','sel_nationality','sel_voting','txt_voter','sel_ph','sel_org_donate');
	
	if($mode!='edit')
	{
		array_push($CompulsoryVal,'sel_stu_cate','sel_admi_cat');			
	}
	if($mode=='edit')
	{
		 $sel_admi_cat=$Hidsel_admi_cat;			
		 $sel_stu_cate=$Hidsel_stu_cate;			
	}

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
		new_alert('fa fa-warning', 'WARNING', 'Enter Valid Aadhaar No...!', 'Red', 'close','','','','txt_adhar');?><script>$("#txt_adhar").val("");</script><?exit();
	}
	
	if($sel_ph=='y' and $PhyHandTyp=='')
	{
		new_alert('fa fa-warning', 'WARNING', 'Please Specify Physical Handicapped Type...!', 'Red', 'close','','','','PhyHandTyp');exit();
	}

	if($LevelId=='8' and $LevelId!='')//Fellowship
	{
		unset($CompulsoryVal[14]);unset($CompulsoryVal[15]);unset($CompulsoryVal[16]);unset($CompulsoryVal[17]);
		if($stu_lname=='' and $stu_fname=='' and $stu_mname=='')
		{
			new_alert('fa fa-warning', 'WARNING', 'Please Enter Name Details...!', 'Red', 'close','','','',$val);exit();
		}
	}

	if($LevelId=='2' and $LevelId!='')//ug
	{
		array_push($CompulsoryVal,'stu_lname','stu_fname','stu_mname','stu_mothname','txt_lname_mar','txt_fname_mar','txt_mname_mar','txt_mothname_mar','Addr1');
		if($CoId=='334'){array_push($CompulsoryVal,"urdu_mk");}
	}
	//if($LevelId=='3' and $LevelId!='')//pg
	if(in_array($LevelId, $PGLevelId) and $LevelId!='')//pg
	{
		if($stu_lname=='' and $stu_fname=='' and $stu_mname=='')
		{
			new_alert('fa fa-warning', 'WARNING', 'Please Enter Name Details...!', 'Red', 'close','','','',$val);exit();
		}
		//array_push($CompulsoryVal,'passing_month','DegFromMuhs','InServiceQuoto','cet_mark','cet_per');
		array_push($CompulsoryVal,'passing_month','DegFromMuhs','InServiceQuoto','cet_mark');
		if($InServiceQuoto!='1'){ array_push($CompulsoryVal,"BondedStud");} 
		////////if student is muhs then AquiredColg is Compulsory.
		
		if($DegFromMuhs=='1' and  $chk_dupliDisablefields=='0'){array_push($CompulsoryVal,"AquiredColg");}
		/// if bonded student is yes then BondedDate is Compulsory.if($BondedStud=='1'){array_push($CompulsoryVal,"BondedDate");}//commented on 24-05-2019
		///for goverment colg in compulsory for InternDate.
		if($clg_type=='1'){ array_push($CompulsoryVal,"InternDate");}
		if($sel_quota=='4' and $mode!='FacEdit'){ array_push($CompulsoryVal,"ISNRI");}
		
		/////if faculty is medical then Central/State Council Permanent Valid Upto is Compulsory.
		if($faculty=='1')
		{ 
			array_push($CompulsoryVal,"Councildate");
			if($Councildate < $admi_date)
			{
				new_alert('fa fa-warning', 'WARNING', 'Central/State Council Permanent Validity Should Not Be Less Than Admisiion Date...!', 'Red', 'close','','','','Councildate');exit();
			}
			
/*
			$ValidCouncildate=date('d-m-Y',strtotime($Councildate));
			$ValidCutOffDate = date('d-m-Y', strtotime($CutOffDate . ' +1 day'));
			$ValidCouncildate = strtotime($ValidCouncildate);
			$ValidCutOffDate = strtotime($ValidCutOffDate);
//
			if($ValidCouncildate > $ValidCutOffDate)
			{
				new_alert('fa fa-warning', 'WARNING', 'Central/State Council Permanent Validity Should Not Be Greater Than CutOffDate...!', 'Red', 'close','','','','Councildate');exit();
			}*/
		} 


	}
	if($ISNRI!='1'){ 	array_push($CompulsoryVal,"sel_domi");}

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
	//if($sel_domi!='MS'){array_push($CompulsoryVal,"sel_state");}
	$sel_domi_arr=array('MS','MKB','');
	if(!in_array($sel_domi,$sel_domi_arr)){ array_push($CompulsoryVal,"sel_state"); }
	
	if($LevelId==''){$CompulsoryVal=array('CoId');}	

	$ArrayStuCateSCST = array('3','4'); ///sc.st
	$ArraySC = array('1','3','4','7','8','9','5','11');
	$ArrayOBC = array('1','3','4','7','8','9','5','11','6');
	$ArrayStuCate = array('1','5','7','8','9','6'); ///obc,sbc,nt-1,nt-2,nt-3


	if(in_array($sel_admi_cat, $ArraySC)  and in_array($sel_stu_cate, $ArrayStuCateSCST)) ///stucat=sc,st and admicat=SC,ST,OBC,NT
	{
		array_push($CompulsoryVal,"sel_caste_cert","sel_caste_val");
	}
	
	// IF ADMISSION CATEGORY IS SC,ST,OBC,NT,SEBC AND STUDENT CATEGORY IS obc,sbc,nt-1,nt-2,nt-3 THEN "sel_caste_cert","sel_caste_val","sel_creamy","sel_creamyDte" ARE COMPULSORY 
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