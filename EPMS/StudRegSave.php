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

extract($_POST);
$spcl_val=$_REQUEST['sel_stud'];
function randomPassword()
{
	$alphabet = 'abcdefghijklmnopqrstuvwxyzABCDEFGHIJKLMNOPQRSTUVWXYZ1234567890';
	$pass = array();
	$alphaLength = strlen($alphabet) - 1;
	for ($i = 0; $i < 6; $i++) {
		$n = rand(0, $alphaLength);
		$pass[] = $alphabet[$n];
	}
	return implode($pass);
}

//For Generating Verification Otp...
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

if($spcl_val=="BtnCheck")
{
    if($StudRegNo=="")
    {
        ?><script>
            $("#BtnChkRgNo").show();
            $(".MobEmail").hide();
        </script><?
        echo "<font color='red'>Please Enter PRN...!</font>";
	    die();
    }
	if($StudDob=="")
    {
        ?><script>
            $("#BtnChkRgNo").show();
            $(".MobEmail").hide();
        </script><?
        echo "<font color='red'>Please Enter Date Of Birth...!</font>";
	    die();
    }

   $FormNo=get_val("select FormNo from icrregnforms where RgNo='$StudRegNo' and BirthDate='$StudDob' limit 1","FormNo");
    if($FormNo=="")
    {
        ?><script>
            $("#BtnChkRgNo").show();
            $(".MobEmail").hide();
        </script><?
        echo "<font color='red'>Invalid PRN OR Date Of Birth...!</font>";
	    die();
    }
	
	// and BirthDate='$StudDob'
	$EmId=get_val("select EmId from icrregnforms where RgNo='$StudRegNo' limit 1","EmId");	
	$SnDtType=SessionCalender($ExmId, $EmId, "3", $CurrentDate, "1");
	if($SnDtType=="")
	{
		?><script>
            $("#BtnChkRgNo").show();
            $(".MobEmail").hide();
        </script><?
        echo "<font color='red'>Registration Date Closed...!</font>";
	    die();
	}

    $SqlIcr="select Mobile, EMail from icrregnforms where FormNo='$FormNo' limit 1";
    $ResIcr=fexecute($SqlIcr);
    $DataIcr=farray_fetch($ResIcr);
    extract($DataIcr);

    if($Mobile!="" or $EMail!="")
    {
        ?><script>
            $("#BtnChkRgNo").show();
            $(".MobEmail").hide();
        </script><?
        echo "<font color='red'>You Have Already Registered...!</font>";
	    die();
    }

    ?>
        <input type="hidden" name="FormNo" id="FormNo" value="<?echo $FormNo;?>" />
        <script>
            $("#BtnChkRgNo").hide();
            $(".MobEmail").show();
        </script>
    <?
}

if($spcl_val=="BtnSMOtp")
{
    if($StudMob=="")
    {
        ?><script>$("#BtnSendMOtp").show(); $("#BtnVerifyMOtp").hide(); $("#MobOtp").prop("readonly",true);</script><?
        echo "<font color='red'>Please Enter Mobile No...!</font>";
	    die();
    }

    $Duplicate=get_val("select FormNo from icrregnforms where Mobile='$StudMob' limit 1","FormNo");
    if($Duplicate!="")
    {
        ?><script>$("#BtnSendMOtp").show(); $("#BtnVerifyMOtp").hide(); $("#MobOtp").prop("readonly",true);</script><?
        echo "<font color='red'>Mobile No Already In Use...!</font>";
	    die();
    }

    $otp = randomOtp();

    $chk_dupli=get_val("select Id from TeacherVerifiy where TId='$FormNo' and TeacherId='S' limit 1","Id");
    if($chk_dupli=="")
    {
        $ins_TeacherVerifiy="insert into TeacherVerifiy (`TId`, `TeacherId`, `MobileOtp`) values ('$FormNo', 'S','$otp')";
        $resins_TeacherVerifiy=fexecute($ins_TeacherVerifiy);
    }
    elseif($chk_dupli!="")
    {
        $upd_TeacherVerifiy="update TeacherVerifiy set MobileOtp='$otp' where TId='$FormNo' and TeacherId='S' limit 1";
        $resupd_TeacherVerifiy=fexecute($upd_TeacherVerifiy);
    }
    if($resins_TeacherVerifiy or $resupd_TeacherVerifiy)
    {
		//Format Of Text Message...
		$Message=rawurlencode("Dear student, your OTP for mobile number verification is ". $otp ." From: Controller Of Examination, ". MSG_SENDER .".");
		//Function To Send Text Message...
		TEXT_MSG($StudMob, $Message);
		
		echo "<h5 style='color:green; margin-bottom:0px;'>OTP Sent To ".$StudMob." Successfully...!</h5>";
	}
	elseif(!$resins_TeacherVerifiy or !$resupd_TeacherVerifiy)
	{
		echo "<h5 style='color:red; margin-bottom:0px;'>Something Went Wrong, Please Try Again...!</h5>";
	}

    ?><script>$("#BtnSendMOtp").hide(); $("#BtnVerifyMOtp").show(); $("#StudMob").prop("readonly",true); $("#MobOtp").prop("readonly",false);</script><?
}

if($spcl_val=="BtnVMOtp")
{
    if($MobOtp=="")
    {
        ?><script>//$("#BtnSendMOtp").show(); $("#BtnVerifyMOtp").hide(); $("#MobOtp").prop("readonly",true);</script><?
        echo "<font color='red'>Please Enter OTP...!</font>";
	    die();
    }

    $MobileOtp=get_val("select MobileOtp from TeacherVerifiy where TId='$FormNo' and TeacherId='S' limit 1","MobileOtp");
	if(($MobOtp==$MobileOtp) and $MobileOtp!="")
	{
		$upd_MobStat="update TeacherVerifiy set MobileVerify='Y' where TId='$FormNo' and TeacherId='S' limit 1";
		$res_MobStat=fexecute($upd_MobStat);
		if($res_MobStat){
            $ChkAllVer=get_val("select EmailVerify from TeacherVerifiy where TId='$FormNo' and TeacherId='S' limit 1","EmailVerify");
            if($ChkAllVer=="Y")
            {
            ?>
				<script>
					$(document).ready(function(){
						$(".PwdTab").show();
					});
				</script>	
			<?
            }
			echo "<h5 style='color:green; margin-bottom:0px;'>Your Mobile No.: $StudMob Is Verified Successfully...!</h5>";
			?>
				<script>
					$(document).ready(function(){
						$("#BtnVerifyMOtp").hide();
						$("#MVerify").show();
					});
				</script>	
			<?
		}
		else
		{
			echo "<h5 style='color:red; margin-bottom:0px;'>Something Went Wrong, Please Try Again...!</h5>";
		}
	}
	else
	{
		echo "<h5 style='color:red; margin-bottom:0px;'>You Have Entered Wrong OTP...!</h5>";
	}
}

if($spcl_val=="BtnSEOtp")
{
    if($StudEmail=="")
    {
        ?><script>$("#BtnSendEOtp").show(); $("#BtnVerifyEOtp").hide(); $("#EmailOtp").prop("readonly",true);</script><?
        echo "<font color='red'>Please Enter Email Id...!</font>";
	    die();
    }
	
	$Duplicate=get_val("select FormNo from icrregnforms where EMail='$StudEmail' limit 1","FormNo");
	$DuplicateLogin=get_val("select login_id from CtLogin where uname='$StudEmail' limit 1","login_id");
    if($Duplicate!="" or $DuplicateLogin!="")
    {
        ?><script>$("#BtnSendEOtp").show(); $("#BtnVerifyEOtp").hide(); $("#EmailOtp").prop("readonly",true);</script><?
        echo "<font color='red'>Email Id Already In Use...!</font>";
	    die();
    }

    $otp = randomOtp();

    $chk_dupli=get_val("select Id from TeacherVerifiy where TId='$FormNo' and TeacherId='S' limit 1","Id");
    if($chk_dupli=="")
    {
        $ins_TeacherVerifiy="insert into TeacherVerifiy (`TId`, `TeacherId`, `EmailOtp`) values ('$FormNo', 'S', '$otp')";
        $resins_TeacherVerifiy=fexecute($ins_TeacherVerifiy);
    }
    elseif($chk_dupli!="")
    {
        $upd_TeacherVerifiy="update TeacherVerifiy set EmailOtp='$otp' where TId='$FormNo' and TeacherId='S' limit 1";
        $resupd_TeacherVerifiy=fexecute($upd_TeacherVerifiy);
    }
    if($resins_TeacherVerifiy or $resupd_TeacherVerifiy)
    {
		$RecipientEmail=$StudEmail;
		//$SenderEmail=EMAIL_USERNAME;
		//$SenderName=EMAIL_SENDER;
		$Subject="Email Id Verification.";
		$Message=
		"Dear Student,

		Greetings from ". UNIVERSITY_TITLE .".
		Your OTP for email-id verification is ". $otp .".

		From,
		Controller of Examination,
		". EMAIL_SENDER .".";
		
		//Function To Send Email...
		EMAIL_MSG($RecipientEmail,$SenderEmail,$SenderName,$Subject,$Message,$Path,$FileName);
		
		echo "<h5 style='color:green; margin-bottom:0px;'>OTP Sent To ".$StudEmail." Successfully...!</h5>";
	}
	elseif(!$resins_TeacherVerifiy or !$resupd_TeacherVerifiy)
	{
		echo "<h5 style='color:red; margin-bottom:0px;'>Something Went Wrong, Please Try Again...!</h5>";
	}

    ?><script>$("#BtnSendEOtp").hide(); $("#BtnVerifyEOtp").show(); $("#StudEmail").prop("readonly",true); $("#EmailOtp").prop("readonly",false);</script><?
}

if($spcl_val=="BtnVEOtp")
{
    if($EmailOtp=="")
    {
        ?><script>//$("#BtnSendEOtp").show(); $("#BtnVerifyEOtp").hide(); $("#EmailOtp").prop("readonly",true);</script><?
        echo "<font color='red'>Please Enter OTP...!</font>";
	    die();
    }

    $EmailIdOtp=get_val("select EmailOtp from TeacherVerifiy where TId='$FormNo' and TeacherId='S' limit 1","EmailOtp");
	if(($EmailOtp==$EmailIdOtp) and $EmailIdOtp!="")
	{
		$upd_MobStat="update TeacherVerifiy set EmailVerify='Y' where TId='$FormNo' and TeacherId='S' limit 1";
		$res_MobStat=fexecute($upd_MobStat);
		if($res_MobStat){
            $ChkAllVer=get_val("select MobileVerify from TeacherVerifiy where TId='$FormNo' and TeacherId='S' limit 1","MobileVerify");
            //if($ChkAllVer=="Y")
            {
            ?>
				<script>
					$(document).ready(function(){
						$(".PwdTab").show();
					});
				</script>	
			<?
            }
			echo "<h5 style='color:green; margin-bottom:0px;'>Your Email Id: $StudEmail Is Verified Successfully...!</h5>";
			?>
				<script>
					$(document).ready(function(){
						$("#BtnVerifyEOtp").hide();
						$("#EVerify").show();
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

if($spcl_val=="BtnSavePwd")
{
    if($StudPass=="" or $StudCPass=="")
    {
        ?><script>//$("#BtnSendEOtp").show(); $("#BtnVerifyEOtp").hide(); $("#EmailOtp").prop("readonly",true);</script><?
        echo "<font color='red'>Please Enter Password And Confirm Password...!</font>";
	    die();
    }

    if($StudPass!=$StudCPass)
    {
        ?><script>//$("#BtnSendEOtp").show(); $("#BtnVerifyEOtp").hide(); $("#EmailOtp").prop("readonly",true);</script><?
        echo "<font color='red'>Password And Confirm Password Should Be Same...!</font>";
	    die();
    }
	
	if($StudEmail=="")
    {
        ?><script>//$("#BtnSendEOtp").show(); $("#BtnVerifyEOtp").hide(); $("#EmailOtp").prop("readonly",true);</script><?
        echo "<font color='red'>Please Enter Email Id...!</font>";
	    die();
    }
	
	if($StudMob=="")
    {
        ?><script>//$("#BtnSendEOtp").show(); $("#BtnVerifyEOtp").hide(); $("#EmailOtp").prop("readonly",true);</script><?
        //echo "<font color='red'>Please Enter Mobile No...!</font>";
	    //die();
    }

    $EncPass=base64_encode($StudPass);
	
    if(PARAM_CONFIG_MODE=="MGM")
    {
            $EncPass=PasswordEncryption($StudPass,PWDKEY);
    }
    else{
        $EncPass=base64_encode($StudPass);
    }
	$InsLogin="insert into CtLogin (`uname`, `upass`,`upass_d`,`role_id`) values ('$StudEmail', '$EncPass','$StudPass','R25')";
    $ResLogin=fexecute($InsLogin);
	if($ResLogin)
	{
		$UpdIcr="update icrregnforms set password='$EncPass', Mobile='$StudMob', EMail='$StudEmail' where FormNo='$FormNo' limit 1";
		$ResIcr=fexecute($UpdIcr);
		
		if($ResIcr)
		{
            $EncPass=base64_encode($StudPass);

            $RecipientEmail=$StudEmail;
            //$SenderEmail=EMAIL_USERNAME;
            //$SenderName=EMAIL_SENDER;
            $Subject="Email Id Verification.";
            $Message=
            "Dear Student,

            Greetings from ". UNIVERSITY_TITLE .".
            Your login id for student login is: ". $StudEmail ." and password is: ". $StudPass ."

            From,
            Controller of Examination,
            ". EMAIL_SENDER .".";
            
            //Function To Send Email...
            EMAIL_MSG($RecipientEmail,$SenderEmail,$SenderName,$Subject,$Message,$Path,$FileName);
            
            echo "<h5 style='color:green; margin-bottom:0px;'>OTP Sent To ".$StudEmail." Successfully...!</h5>";
             
            echo "STUREGSUC";
			?><script>
				alert("You Have Registered Successfully...! Your Username For Login Is: <?echo $StudEmail;?>");
				window.location.assign("stud_login.php");
			</script><?
			//new_alert('fa fa-check', 'SUCCESS', 'You Have Registered Successfully, Please Login To Continue...!', 'Green', 'close','stud_login.php');
			//exit();
		}
		else
		{
			echo "STUREGUNSUC";
			?><script>
				alert("Registration Unsuccessful, Please Try Again...!");
				window.location.assign("stud_login.php");
			</script><?
		}
	}
}
?>