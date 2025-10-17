<?php
require_once("shared/config.php");
require_once("shared/funclib/func_fetch.php");
require_once("shared/funclib/func_alert.php");
require_once("shared/funclib/func_combobox.php");
require_once("shared/combo.php");
require_once("shared/table_config.php");
require_once("shared/CustomFunctions.php");
require_once("shared/ResProFunctions.php");
require_once("shared/ParamConfig.php");
require_once("shared/ApiFunctions.php");
require_once("./reg_post.php");
$email=$_SESSION['EMail'];
$uniq_id=$_SESSION['uniq_id'];
$RgNo=$_SESSION['RgNo'];
$FormNo=$_SESSION['FormNo'];
$txt_pass1=base64_encode($txt_pass);

if($_SERVER["REQUEST_METHOD"]=="POST")
{	
	if($m_mode=="Add")
	{
		//$RgNo=rand(1000,9999);
		$m_uniq_id=get_guid(false);
		//$sql="insert into " . TABLE_ICRREGN . " (RgNo,Name,Mobile,EMail,password,uniq_id) values
		//('$RgNo','$Name','$Mobile','$EMail','$txt_pass1','$m_uniq_id')";
		$sql="insert into " . TABLE_ICRREGN . " (Name,Mobile,EMail,password,uniq_id) values
		('$Name','$Mobile','$EMail','$txt_pass1','$m_uniq_id')";
		$result=fexecute($sql);
		if($result)
		{
			
			//Format Of Text Message...
			$Message=rawurlencode("Congratulations ". $Name .", you have successfully registered. Your username is ". $EMail ." and password is: ". $txt_pass .". Keep this information for further reference or login. From: ". MSG_SENDER .".");
			//Function To Send Text Message...
			TEXT_MSG($Mobile, $Message);
			
			alert_sucess("index.php","Registered Successfully...!!");
		}
		else
		{
			alert_fail("index.php","Please try again..!");
		}
	}
	elseif($m_mode=="edit")
	{
		if($txt_stage1=='yes')//saving personal details
		{
			$photo_img=$_FILES['photo_img']['name'];
			$m_photo_img_path = "uploads/photo/".$photo_img;
			$ext = pathinfo($m_photo_img_path, PATHINFO_EXTENSION);
			if($ext!='')
			{
				$m_photo_img_name=$uniq_id."_P".".".$ext;
			}
			else
			{
				$m_photo_img_name=$photo;
			}
			$m_photo_imgfile1="uploads/photo/".$m_photo_img_name;
			rename($m_photo_img_path,$m_photo_imgfile1);
			move_uploaded_file($_FILES['photo_img']['tmp_name'], $m_photo_imgfile1); 
						
			//for uploading sign 
			$sign_img=$_FILES['sign_img']['name'];
			$m_sign_img_path = "uploads/sign/".$sign_img;
			$ext = pathinfo($m_sign_img_path, PATHINFO_EXTENSION);
			if($ext!='')
			{
				$m_sign_img_name=$uniq_id."_S".".".$ext;
			}
			else
			{
				$m_sign_img_name=$sign;
			}
			$m_sign_imgfile1="uploads/sign/".$m_sign_img_name;
			rename($m_sign_img_path,$m_sign_imgfile1);
			move_uploaded_file($_FILES['sign_img']['tmp_name'], $m_sign_imgfile1);
			
			$sql="Update " . TABLE_ICRREGN . " set Name='$Name',Father='$Father',Mother='$Mother',Sex='$Sex',BirthDate='$BirthDate',
			Caste='$Caste',Nation='$Nation',Medium='',Addr1='$Addr1',Addr2='$Addr2',Addr3='$Addr3',Place='$Place',Pin='$Pin',
			Addr1P='$Addr1P',Addr2P='$Addr2P',Addr3P='$Addr3P',PlaceP='$PlaceP',PinP='$PinP',Reli='$Reli',LandLine='$LandLine',
			Mobile='$Mobile',Aadhar='$Aadhar',PhyHand='$PhyHand',Marital='$Marital',photo='$m_photo_img_name',sign='$m_sign_img_name',
			stage1='yes' WHERE EMail='$email' and RgNo='$RgNo' and FormNo='$FormNo' and uniq_id='$uniq_id' limit 1"; 
			$result=fexecute($sql); 
			if($result)
			{
				alert_sucess("Registration.php?mode=$m_mode&stage=tabs2","Personal Details Entered Successfully.");
			}
			else
			{
				alert_fail("Registration.php","Please try again..!");
			}
		}
		elseif($txt_stage3=='yes')//saving course details
		{
			$emsrno=get_val("select EmSrNo from webexamsregn where EmId='$m_sel_EmCode'","EmSrNo");
			$sql1="select * from websuboptregn where OpEmId='$m_sel_EmCode' and OpStrId='$m_sel_StrCode'";
			$res1=fexecute($sql1);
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
					//getting count of selected subjects and comparing with min & max from fetched from table
					$cnt=count($EsCode_opt);
					if($cnt < $opmin)
					{
						alert_fail("Registration.php?mode=$m_mode&stage=tabs3","Please select minimum " . $opmin . " subject in option " . $opcode. "..!");
						exit();
					}
					if($cnt > $opmax)
					{
						alert_fail("Registration.php?mode=$m_mode&stage=tabs3","You cannot select more than " . $opmax . " subject in option " . $opcode. "..!");
						exit();
					}
				}
				//for checking combination subjects & no combination subjs
				foreach($EsCode as $a)
				{
					//fetching nocomb subjs one by one according to the subjs selected.
					$no_combo=get_val("select EsNoComb from websubregn where EsEmId='$m_sel_EmCode' and EsStrId='$m_sel_StrCode' and EsCode='$a'","EsNoComb");
					$nc=explode(",",$no_combo); //if comma seperated then make an array
					foreach($nc as $val)
					{
						//checking if nocombo value exists in array of subjs selected by user
						if(in_array($val,$EsCode))
						{
							alert_fail("Registration.php?mode=$m_mode&stage=tabs3","Wrong subjects selected..!");
							exit();  
						}
					}
					//fetching comb subjs one by one according to the subjs selected.
					$combo=get_val("select EsCombCode from websubregn where EsEmId='$m_sel_EmCode' and EsStrId='$m_sel_StrCode' and EsCode='$a'","EsCombCode");
					$cmb=explode(",",$combo);	//if comma seperated then make an array
					foreach($cmb as $val1)
					{
						if($val1!='')
						{
							//checking if combo value exists in array of subjs selected by user
							if(!in_array($val1,$EsCode))
							{
								alert_fail("Registration.php?mode=$m_mode&stage=tabs3","Essential subjects not selected..!");
								exit(); 
							}
						}
					}
				}
				$list=implode(',', $EsCode);
				$sql="Update " . TABLE_ICRREGN . " set CgCode='$m_sel_CgCode',CoCode='$m_sel_CoCode',Branch='$m_sel_StrCode',ExamSrNo='$emsrno',
				Sub='$list',stage3='yes' WHERE EMail='$email' and FormNo='$FormNo' and uniq_id='$uniq_id' limit 1";//die();
				$result=fexecute($sql);
				if($result)
				{
					alert_sucess("Registration.php?mode=$m_mode&stage=tabs4","Course Details Entered Successfully.");
				}
				else
				{
					alert_fail("Registration.php","Please try again..!");
				}
			}
		} 
	}
}
mysqli_close($conn);?>