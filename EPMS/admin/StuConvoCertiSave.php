<?php 
session_start();
require_once("../shared/shared_files.php");
date_default_timezone_set('Asia/Kolkata');
$CurrentTime=date('Y-m-d h:i:sa');
$CurrentDate=date('Y-m-d');
$loginId = $_SESSION['login_id'];
$SpclValue=$_REQUEST['spcl_value'];
$del_id=$_REQUEST['del_id'];
// print_r($_POST);
extract($_POST);
?><script>$('#BtnSave').prop('disabled', true);</script><?php
if ($SpclValue == 'SaveConvoApplication')
{
	$CertId = get_val("SELECT CdId FROM codes WHERE CdType='CERT_MAST' AND CdCode='CONC' LIMIT 1","CdId");
	// echo "<pre>";
	// print_r($_POST);
	// print_r($_FILES);
	// exit;
	$ArrBlank=["takeType","agree"];
	// if we donot have stu data collect images
	if ($studentType == 'standalone') 
	{ 
		array_push($ArrBlank, "StuFatherName","StuMotherName","StuDob","StuNationality","Sex","StuConstiCate","Aadhar","StuRgNo","Mobile","EMail","StuAcadCoId","CfAdmiDate","PassYearDate");
		// CgId

		$path="../uploads/Conovocation/".$StuRgNo;
		if(!file_exists($path))
		{
			mkdir($path,0777,true);
		}
		$DocProfile=$_FILES['StuProfFile']['name'];
		$DocSign=$_FILES['StuSignFile']['name'];

		if($DocProfile=="" OR $DocSign=="")
		{
			new_alert('fa fa-warning', 'WARNING', 'Please Upload Profile/Signature Picture...!', 'Red', 'close','','','','');
			exit();
		}
		$allowed_image_extension = array("png", "jpg", "jpeg", "PNG", "JPG", "JPEG");
		$AlertAllowedImages=implode(',', $allowed_image_extension);
		$SizeDesc="100 KB";
		$SizeValu="100000";
		$file_extension = pathinfo($_FILES["StuProfFile"]["name"], PATHINFO_EXTENSION);
		$file_extensionSign = pathinfo($_FILES["StuSignFile"]["name"], PATHINFO_EXTENSION);
		if (! in_array($file_extension, $allowed_image_extension) or ! in_array($file_extensionSign, $allowed_image_extension) ) 
		{
			new_alert('fa fa-warning', 'WARNING', 'Upload Valid Images. Only '.$AlertAllowedImages.' File Formats Are Allowed....!', 'Red', 'close','','','','');
			exit();
		}
		else if ($_FILES["StuProfFile"]["size"] > $SizeValu) 
		{
			new_alert('fa fa-warning', 'WARNING', 'Please Upload Photo File Size Less Than '.$SizeDesc.'...!', 'Red', 'close','','','','');
			exit();
		}
		elseif ($_FILES["StuSignFile"]["size"] > $SizeValu) 
		{
			new_alert('fa fa-warning', 'WARNING', 'Please Upload Signature File Size Less Than '.$SizeDesc.'...!', 'Red', 'close','','','','');
			exit();
		}
		if($DocProfile!="")
		{
			$ext=pathinfo($DocProfile, PATHINFO_EXTENSION);

			if($ext!='')
			{
				$ProfileFileName="PROF_".$StuRgNo.".".$ext;
			}
			else
			{
				$ProfileFileName='';
			}
			$FileName_Final="../uploads/Conovocation/".$StuRgNo."/".$ProfileFileName;
			move_uploaded_file($_FILES['StuProfFile']['tmp_name'], $FileName_Final);
		}
		if($DocSign!="")
		{
			$ext=pathinfo($DocSign, PATHINFO_EXTENSION);

			if($ext!='')
			{
				$SignFileName="SIGN_".$StuRgNo.".".$ext;
			}
			else
			{
				$SignFileName='';
			}

			$FileName_Final1="../uploads/Conovocation/".$StuRgNo."/".$SignFileName;
			move_uploaded_file($_FILES['StuSignFile']['tmp_name'], $FileName_Final1);
		}
	}
    foreach($ArrBlank as $Element)
    {
        if ($$Element == '') 
        {
        	echo $Element;
            new_alert('fa fa-warning', 'WARNING', 'Please Select/Enter All Compulsory Fields...!', 'Red', 'close','','','',"");
            exit();
        }
    }
	// Create JSON Data
	if ($studentType == 'integrated') 
	{
		$JsonData = array("StuType" => $studentType, "IcrId" => $icrId, "CfCoId" => $CfCoId, "CgId" => $CgId,"CfAdmiDate" => $CfAdmiDate,"PassYearDate" => $PassYearDate,"takeType" =>$takeType, "PaidStat" => '0', "DateSubmitted" => $CurrentTime, "DateApproved" => '');
		$EncodeJson = json_encode($JsonData);
	}
	else
	{
		$JsonData = array("StuType" => $studentType, "Course" => $StuAcadCoId, "StuFatherName" => $StuFatherName,"StuMotherName" => $StuMotherName , "StuNationality" => $StuNationality, "Sex" => $Sex, "StuConstiCate" => $StuConstiCate, "Aadhar" => $Aadhar, "Mobile" => $Mobile, "EMail" => $EMail, "CfAdmiDate" => $CfAdmiDate,"PassYearDate" => $PassYearDate,"takeType" =>$takeType, "PaidStat" => '0', "StuPhoto" => $FileName_Final, "StuSign" => $FileName_Final1, "DateSubmitted" => $CurrentTime, "DateApproved" => '');
		$EncodeJson = json_encode($JsonData);
	}
	$Message = "Successfully Applied For Convocation Certificate...!";
	$StuConvoData = "INSERT INTO `CertForms`(`CertId`, `SnNo`, `ExmId`, `EmId`, `CgId`, `RgNo`, `CertInfo`, `EntryStatus`, `EntryFlag`) VALUES ('$CertId','$PassYearSession','$Examination','$LastYearEmId','$CgId','$StuRgNo','$EncodeJson','0','S')";
	// echo "<pre>";
	// print_r($_POST);
	// die();
	$ResInsertData = fexecute($StuConvoData);
	if ($ResInsertData)
	{
		new_alert('fa fa-check', 'SUCCESS', $Message, 'Green', 'close');
		?>
		<script type="text/javascript">
			setTimeout(function () {  window.location.replace("StuConvoCerti.php");}, 1500);
		</script>
		<?php
	}
	else
	{
		new_alert('fa fa-warning', 'WARNING', 'Something Went Wrong...!', 'Red', 'close','','','','');
	}
}
elseif ($SpclValue == 'Submit')
{
	?>
	<script>
	$.confirm({
	    title: 'Confirm!',
	    content: 'Note: After Submission You Can Not Edit Your Request...! Are You Sure To Submit Your Request?',
		type: 'red',
	    buttons: 
		{
	        Yes: function () {
				<?php
				$func = 'SaveConvoApplicationRqst()';
				// $func = 'ajax_combo3("BranchChangeRqstSave.php","#BranchChange","#ajax_response","",".body_overlay","SaveBranchChange","submit");';
				 echo $func; ?>
	        },
	        No: function () {
	        	$("#BtnSubmit").show();
				// window.location.assign("StuCorrReq.php");
				// $.alert('Canceled!');
	        }
	    }
	});
	</script>
	<?php
}
elseif ($SpclValue == 'PayConvoFee') 
{
	define('PAYMENT_MERCHANT_ID','IUMS@2006047302'); //MerchantId 
	define('PAYMENT_MERCHANT_KEY','d5HqSxp8eNeJw7P'); //MerchantKey
	// module = CA (Convocation application)
	$PayAmt = 1000;
	// echo $del_id;
	echo "<pre>";
	// print_r($_POST);
	$RgNo = $_POST['RgNo_'.$del_id];
	// $PayAmt = $_POST['ConvoFees_'.$del_id];
	$ExtraInfo = $_POST['ExtraInfo_'.$del_id];

	$json_decode=json_decode($ExtraInfo,true);
	extract($json_decode);
	define('PAYMENT_REDIRECT_DOMAIN','http://192.168.1.188:81/dev/EDPS/');
	if(PAYMENT_REDIRECT_DOMAIN=='PAYMENT_REDIRECT_DOMAIN')
	{
		new_alert('fa fa-warning', 'WARNING', 'Please Configured the Payment Url...!', 'Red', 'close','StuConvoCerti.php');exit();
	}
	
	$SqlExam="SELECT  FormNo, Mobile, EMail, StuId, uniq_id FROM `icrregnforms` WHERE RgNo='$RgNo' limit 1";
	$ResExam=fexecute($SqlExam);
	$data=farray_fetch($ResExam);
	extract($data);
	$email=$EMail;
	$mobile=$Mobile;
	
	$ArrPayInfoHeaders=["Module","PaymentAmnt","SnNo","ExmId","EmId","CgId","RgNo","MasterType","MasterId","StuEmailId","StuMobNo","CoId","StuId","UniqId"];
	$ArrPayInfoValues=["CC",$PayAmt,$SnNo,$ExmId,$EmId,$CgId,$RgNo,"ConvoApp",$FormNo,$email,$mobile,$CoId,$StuId,$uniq_id];
	// print_r($ArrPayInfoValues);
	$StrPayInfoHeaders=implode("*", $ArrPayInfoHeaders);
	$StrPayInfoValues=implode("*", $ArrPayInfoValues);
	$ArrPayInfo=[$StrPayInfoHeaders, $StrPayInfoValues];
	$StrPayInfo=implode("^", $ArrPayInfo);

	$OnClick = "../MOPG/PayRequest.php?A=".base64_encode($StrPayInfo);?>
	<script> window.location.href='<? echo $OnClick;?>';</script><?
}