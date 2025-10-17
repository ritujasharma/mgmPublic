<?php
session_start(); 
require_once("./shared/config.php");
require_once("./shared/funclib/func_alert.php");
require_once("./shared/funclib/func_fetch.php");
require_once("./shared/funclib/func_security.php");
require_once("./shared/table_config.php");
require_once("./reg_post.php");
require("./mail/mail.php");
$txt_pass1=base64_encode($txt_pass);
date_default_timezone_set('Asia/Kolkata');
$app_date=date('Y-m-d h:i:s');
$role=$_REQUEST['role'];
$curr_date = date('Y-m-d');
$m_mode=freal_escape($conn,$_REQUEST['mode']);
$DigiLockerId=freal_escape($conn,$_REQUEST['DigiLockerId']);
$TempCourseArray=['BA','BAH','BC','BCH','BS','BSH','BMUS','BMUS','BSC'];// 24-12-2020
if($role=='s')
{
	$m_uniq_id=$_SESSION['uniq_id'];
	$FormNo=$_SESSION['FormNo'];
	$Mobile=$_SESSION['Mobile'];
	$reurl="Registration.php";
}
elseif($role=='c' || $role=='u')
{
	$m_uniq_id=$_REQUEST['uniq_id'];
	$FormNo=$_REQUEST['FormNo'];
	if($role=='c')
	{
		$reurl="institute/Registration.php";
		$where_co=",user_id='$m_sel_CgCode'";
		
	}
	elseif($role=='u'){
		$reurl="university/Registration.php";
		$where_co=",reg_status='$reg_status',reg_desc='$txt_desc', jail_inti='$chk_jail_inti'";
	
	}

	
}

if($role=='c')
{ 
	if($m_mode=="add" and $txt_stage1=='yes')
	{

		$blank=array($Name,$Father,$Mother,$Addr1,$Mobile,$Pin,$BirthDate,$Sex,$Marital,$Caste,$txt_pass1);
		$error=array("Full Name Empty","Father Name Empty","Mother Name Empty","Address Field is Empty","Mobile Number is Empty","Pin is Empty","Select BirthDate","Select Gender","Select Marital Status","Select Category","Please Genrate The Password");
		empty_field($blank,$error,$reurl.'?mode=add&stage=tabs1');

		$m_uniq_id=get_guid(false);
	 	//$txt_pass=base64_encode($txt_pass);
		$sql="insert into " . TABLE_ICRREGN . " (RgNo,CgCode,Name,Father,Mother,Sex,BirthDate,Caste,Nation,Addr1,Addr2,Addr3,Place,Pin,Addr1P,Addr2P,Addr3P,PlaceP,PinP,Reli,LandLine,Mobile,EMail,Aadhar,PhyHand,Marital,password,uniq_id,user_id,app_date,stage1,DigiLockerId) values ('','$m_sel_CgCode','$Name','$Father','$Mother',
		'$Sex','$BirthDate','$Caste','$Nation','$Addr1','$Addr2','$Addr3', '$Place','$Pin','$Addr1P','$Addr2P','$Addr3P','$PlaceP','$PinP','$Reli','$LandLine','$Mobile','$EMail','$Aadhar','$PhyHand', '$Marital','$txt_pass1','$m_uniq_id','$m_sel_CgCode','$app_date','yes','$DigiLockerId')";
		$result=fexecute($sql);
		if($result)
		{
			$update="Update " . TABLE_ICRREGN . " SET stage1='yes' where uniq_id='$m_uniq_id'";
			$res=fexecute($update);
			if($res)
			{
				alert_sucess("institute/Registration.php?mode=edit&stage=tabs2&uniq_id=$m_uniq_id","Personal Details Save Successfully...!!");
				/* $message = "Congratulations%20".$Name."%20,You%20have%20successfully%20registered.%20Your%20Username%20is%20".$EMail."%20and%20Password%20is%20".$txt_pass.".%20Keep%20this%20information%20for%20further%20reference%20or%20login";
			$encodedMessage = $message;
			$url = "http://control.msg91.com/sendhttp.php?authkey=115487ASLXYRme3U5757b138&mobiles=".$Mobile."&message=".$encodedMessage."&sender=OnlReg&route=4";
			$api = file_get_contents($url);  */
			}
			else
			{
				alert_fail("institute/Registration.php?mode=$m_mode&stage=tabs1","Please try again..!");
				exit();
			}

		}
		else
		{
			alert_fail("institute/Registration.php?mode=$m_mode&stage=tabs1","Please try again..!");
			
		}
	}

}



$id=$_REQUEST['id'];
$chk_fess=$_REQUEST['chk_fess'];

if(empty($chk_fess)){
	$chk_fess='no';
}
if($id=='save1'){
	$txt_stage3='yes';
}


if($_SERVER["REQUEST_METHOD"]=="POST")
{	
	
	if($m_mode=="Add" and $txt_stage1!='yes')
	{
		$blank=array($Name,$Mobile,$txt_pass1);
		$error=array("Name Empty","Mobile Empty","password Empty");
		empty_field($blank,$error,'login.php');

		$chk_email=get_val("select EMail from ". TABLE_ICRREGN ." where EMail='$EMail'","EMail");
		if($chk_email){
			alert_fail("login.php","Duplicate Email Address Found...!");
			exit();
		}
		$chk_mob=get_val("select Mobile from ". TABLE_ICRREGN ." where Mobile='$Mobile'","Mobile");
		if($chk_mob){
			alert_fail("login.php","Duplicate Mobile Number Found...!");
			exit();
		}
		$chk_hscroll=get_val("select hsc_roll_no from ". TABLE_EDU_DETAILS ." where hsc_roll_no='$hss_roll'","hsc_roll_no");
		if($chk_hscroll){
			alert_fail("login.php","Duplicate Hsc Roll Number Found...!");
			exit();
		}
		//$RgNo=rand(1000,9999);
		$m_uniq_id=get_guid(false);
		
		$sql="insert into " . TABLE_ICRREGN . " (Name,Mobile,EMail,password,uniq_id ,app_date) values
		('$Name','$Mobile','$EMail','$txt_pass1','$m_uniq_id' ,'$app_date')";
		$result=fexecute($sql);
		if($result)
		{
			$session_year=get_val("select session_year from seession_master where sess_start_dte <= '$curr_date' and sess_close_dte >= '$curr_date' and module='R' ","session_year");
			$stuins="INSERT INTO `stulogindetails`(`stumobile`, `stupassword`, `stuname`, `stumodule`,`stuappdate`) VALUES ('$Mobile','$txt_pass1','$Name','R','$session_year')";
			$resstu=fexecute($stuins);
			$GetformNo=get_val("select FormNo from " . TABLE_ICRREGN . " where Mobile='$Mobile' limit 1","FormNo");
			$icrupdate="update " . TABLE_ICRREGN . " set RgNo='$GetformNo' where Mobile='$Mobile' limit 1";
			$resicup=fexecute($icrupdate);
			$subject="Acknowledgement Mail for ".$Name;	
			$messages= "Your Username is ".$Mobile." and Your password is ".$txt_pass. " Thank you!";
			$sentmail= smtpmailer($EMail,GUSER,$from_name,$subject,$messages,"","");

			alert_sucess("login.php","Registered Successfully...!!");
			$message = "Congratulations%20".$Name."%20,You%20have%20successfully%20registered.%20Your%20Username%20is%20".$EMail."%20or%20".$Mobile."and%20Password%20is%20".$txt_pass.".%20Keep%20this%20information%20for%20further%20reference%20or%20login";
			$encodedMessage = $message;
			$url = "http://control.msg91.com/sendhttp.php?authkey=115487ASLXYRme3U5757b138&mobiles=".$Mobile."&message=".$encodedMessage."&sender=OnlReg&route=4";
			$api = file_get_contents($url);
		}
		else
		{
			alert_fail("login.php","Please try again....!");
		}
	}
	
	
	elseif($m_mode=="edit")
	{
		if($txt_stage1=='yes')//saving personal details
		{
			if ($BirthDate=="0000-00-00") 
			{
				$BirthDate="";
			}
			$blank=array($Father,$Mother,$Addr1,$Pin,$BirthDate,$Sex,$Marital,$Caste);
			$error=array("Father Name Empty","Mother Name Empty","Address Field is Empty","Pin is Empty","Select BirthDate","Select Gender","Select Marital Status","Select Category");
			empty_field($blank,$error,'Registration.php?mode=edit&stage=tabs1');

			$sql="Update " . TABLE_ICRREGN . " set Name='$Name',Father='$Father',Mother='$Mother',Sex='$Sex',BirthDate='$BirthDate',
			Caste='$Caste',Nation='$Nation',Medium='',Addr1='$Addr1',Addr2='$Addr2',Addr3='$Addr3',Place='$Place',Pin='$Pin',
			Addr1P='$Addr1P',Addr2P='$Addr2P',Addr3P='$Addr3P',PlaceP='$PlaceP',PinP='$PinP',Reli='$Reli',LandLine='$LandLine',
			Mobile='$Mobile',Aadhar='$Aadhar',PhyHand='$PhyHand',Marital='$Marital',stage1='yes',DigiLockerId='$DigiLockerId' $where_co  WHERE uniq_id='$m_uniq_id' limit 1";//die();
				
			$result=fexecute($sql); 
			if($result)
			{
				alert_sucess($reurl."?mode=$m_mode&stage=tabs2&uniq_id=$m_uniq_id","Personal Details Entered Successfully.");
			}
			else
			{
				alert_fail($reurl,"Please try again..!");
			}
		}
		elseif($txt_stage3=='yes')//saving course details
		{
			
			if($role=='c')
			{
				$blank=array($m_sel_CoCode,$m_sel_EmCode);
				$error=array("Select Course","Select Exam");
			}
			elseif($role=='s'){
				$blank=array($m_sel_CgCode,$m_sel_CoCode,$m_sel_EmCode);
				$error=array("Select College","Select Course","Select Exam");
			}
			
			empty_field($blank,$error,$reurl.'?mode=edit&stage=tabs2','1');
			empty_field($blank,$error,$reurl.'?mode=edit&stage=tabs2','1');
			$emsrno=get_val("select EmSrNo from ". TABLE_WEBEXAM ." where EmId='$m_sel_EmCode' limit 1","EmSrNo");

		if (in_array($m_sel_CoCode, $TempCourseArray)) 
		{
			$sql1="select * from ". TABLE_WEBSUBOPTREGN ." where OpEmId='$m_sel_EmCode' and OpStrId='$m_sel_StrCode'";
			$res1=fexecute($sql1);
			$cnt_for_branch=fnum_rows($res1);
			if($cnt_for_branch=='0'){
				$sql="select * from ". TABLE_WEBSUBOPTREGN ." where OpEmId='$m_sel_EmCode' ";//die();
				$res1=fexecute($sql);unset($EsCode);
			}
			if($res1)
			{
				while($rows=farray_fetch($res1))
				{
					//Post subjects with opcode
					$opmin=$rows['OpMin'];
					$opmax=$rows['OpMax'];
					$opcode=$rows['OpCode'];
					$chk_sub='chk_sub_opt_'.$opcode;
					$EsCode_opt=$_REQUEST[$chk_sub];
					//making array of selected subjects
					for($i=0;$i<sizeof($EsCode_opt);$i++)
					{
						$EsCode[]=$EsCode_opt[$i];
					}
					$ArrOpCodeName=$_REQUEST['ArrOpCodeName'];
					//getting count of selected subjects and comparing with min & max from fetched from table
					$cnt=count($EsCode_opt);
					if($cnt < $opmin)
					{
					  echo "Please select minimum " . $opmin . " subject in " . $ArrOpCodeName[$opcode]. "..!";
					//alert_fail("Registration.php?mode=$m_mode&stage=tabs2","Please select minimum " . $opmin . " subject in option " . $opcode. "..!");
					exit();
					}
					if($cnt > $opmax)
					{
						/*alert_fail("Registration.php?mode=$m_mode&stage=tabs2","You cannot select more than " . $opmax . " subject in option " . $opcode. "..!");
						*/
						echo "You cannot select more than " . $opmax . " subject in " . $ArrOpCodeName[$opcode]. "..!";
   					    exit();
					}
				}
				//for checking combination subjects & no combination subjs
				foreach($EsCode as $a)
				{
					//fetching nocomb subjs one by one according to the subjs selected.
					if($cnt_for_branch=='0'){
						$no_combo=get_val("select EsNoComb from ". TABLE_SUBJECTS ." where EsEmId='$m_sel_EmCode' and  EsCode='$a'","EsNoComb");
					}else{
						$no_combo=get_val("select EsNoComb from ". TABLE_SUBJECTS ." where EsEmId='$m_sel_EmCode' and EsStrId='$m_sel_StrCode' and EsCode='$a'","EsNoComb");
					}
					
					$nc=explode(",",$no_combo); //if comma seperated then make an array
					foreach($nc as $val)
					{
						//checking if nocombo value exists in array of subjs selected by user
						if(in_array($val,$EsCode))
						{
							/*alert_fail("Registration.php?mode=$m_mode&stage=tabs2","Wrong subjects selected..!");
							exit();  */
							echo "Wrong subjects selected..!";exit();
						}
					}
					//fetching comb subjs one by one according to the subjs selected.
					if($cnt_for_branch=='0'){
						$combo=get_val("select EsCombCode from ". TABLE_SUBJECTS ." where EsEmId='$m_sel_EmCode' and EsCode='$a'","EsCombCode");
					}else{
						$combo=get_val("select EsCombCode from ". TABLE_SUBJECTS ." where EsEmId='$m_sel_EmCode' and EsStrId='$m_sel_StrCode' and EsCode='$a'","EsCombCode");
					}
					//$combo=get_val("select EsCombCode from websubregn where EsEmId='$m_sel_EmCode' and EsStrId='$m_sel_StrCode' and EsCode='$a'","EsCombCode");
					$cmb=explode(",",$combo);	//if comma seperated then make an array
					foreach($cmb as $val1)
					{
						if($val1!='')
						{
							//checking if combo value exists in array of subjs selected by user
							if(!in_array($val1,$EsCode))
							{
								echo "Essential subjects not selected..!"; exit();
							}
						}
					}
				}
			}
			
				// below code added for max subject selection // yogeeraj - 05-01-2021

				$EmSql="select EmTotSub from ". TABLE_WEBEXAM ." where EmId='$m_sel_EmCode' limit 1";
				$ResEm=fexecute($EmSql);
				$EmData=farray_fetch($ResEm);
				$EmTotSub=$EmData['EmTotSub'];
				$HidCompSub=$_REQUEST['HidCompSub'];
				$SelectedElectiveSub=sizeof($EsCode)+$HidCompSub;
				if ($SelectedElectiveSub > $EmTotSub) 
				{
					echo "Please Select Maximum Subject is ".$EmTotSub." including Compulsory Subject..!";
					exit();
				}
				elseif ($SelectedElectiveSub!=$EmTotSub) 
				{
					echo "Please Select Minimum Subject is ".$EmTotSub." including Compulsory Subject..!";
					exit();
				}
		}		
				//end
				$list=implode(',', $EsCode);
				$app_no=date(y).$m_sel_CgCode.$FormNo; ///Application Number 
				$sql="Update " . TABLE_ICRREGN . " set CgCode='$m_sel_CgCode',CoCode='$m_sel_CoCode',Branch='$m_sel_StrCode',ExamSrNo='$emsrno',
				Sub='$list',stage3='yes',language='$language',chk='$chk_fess',app_no='$app_no',extra_fees_status='$chk_fess' WHERE uniq_id='$m_uniq_id' limit 1"; //die();
				$result=fexecute($sql);
				if($result)
				{
					echo "Course Details Added Successfully...!!";
				}
				else
				{
					echo "Please try again..!";exit();
				}
			
		} 
	}
}
mysqli_close($conn);?>