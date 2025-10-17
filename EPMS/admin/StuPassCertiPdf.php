<?
ob_start();
require_once("../shared/shared_files.php");
require_once("numtoword.php");
include "../QrCode/qrlib.php"; 
$PNG_WEB_DIR = '../uploads/QRCode/';

$login_id=$_SESSION['login_id'];

date_default_timezone_set('Asia/Kolkata');
$TimeStamp=date('d-m-Y h:i:s A');
$SesnYear=get_val("select SnYear from Sessions where SnNo='$sel_session' limit 1","SnYear");
$PcPrefix=substr($SesnYear, 5, 4);
$CgName=get_val("select CgName from " . TABLE_COLLEGE . " where CgId='$sel_college' limit 1","CgName");
// echo "<h1>".$CgName."</h1>";
include('../MPDF/mpdf.php');
if (PARAM_CONFIG_MODE=='MGM')
{
	$mpdf=new mPDF('win-1252','A4','','',13,13,75,25,15,15);
}
elseif (PARAM_CONFIG_MODE == 'HBSU') 
{
	$mpdf=new mPDF('win-1252','A4','','',13,13,25,25,15,15);
}
else
{
	$mpdf=new mPDF('win-1252','A3','','',20,20,75,25,25,25);
}

$mpdf->SetDisplayMode('fullpage');

$ArrGender = ['S/o','D/o'];
if ($_GET['StuData'] != '') 
{
	$StuArr = unserialize(urldecode(base64_decode($_GET['StuData'])));
	$RollNo = $StuArr['Roll'];
	$PCD = date_create(str_replace('"', '', $StuArr['CD']));
	$CertiDate[] = date_format($PCD,"d-M-Y");
	$IcrId = $StuArr['FormId'];
	$SqlIcrData = "SELECT CgId, CfCoId FROM icrregnforms WHERE FormNo=$IcrId LIMIT 1";
	$ResIcrData = fexecute($SqlIcrData);
	$RowIcrData = farray_fetch($ResIcrData); extract($RowIcrData);
	$ArrOfStuImg[$StuArr['Rg']] = $StuArr['StuImg'];
	if (!file_exists($ArrOfStuImg[$StuArr['Rg']])) { $ProfilePath='../uploads/NoImgProf.PNG'; }
	$sel_college = $CgId; $sel_course = $CfCoId;
	$CgName=get_val("select CgName from " . TABLE_COLLEGE . " where CgId='$CgId' limit 1","CgName");
	// echo $CgName;
	$ArrStuRgNo[] = $StuArr['Rg'];
	$ArrStuRollNo[] = $RollNo;
	$ArrOfStudentName[] = $StuArr['StuName'];
	$StuFullName = explode('_', $ArrOfStudentName[0]);
	$ExamDate = $StuArr['ExamDate'];
	$ArrOfStuPrefix[] = $StuArr['Prefix'];
	$ArrOfHidChkBox[$StuArr['Rg']] = "1_1";
	$BranchName = $StuArr['Branch'];
	$ArrStuCGPA[] = $StuArr['CGPA'];
	$ArrStuResDate[] = $StuArr['ResultDate'];
	$JsonData[$StuArr['Rg']] = $StuArr['jsonData'];
	$SesnYear=get_val("select SnYear from Sessions where SnNo='".$StuArr['session']."' limit 1","SnYear");
	$PcPrefix=substr($SesnYear, 5, 4);

}
else
{
	//$ProfilePath='../uploads/NoImgProf.PNG';
	// echo "<pre>";
	// extract($_POST);
	// print_r($_POST);exit;
}

$ExamDate = explode('-', $ExamDate);
$ExamDate = $ExamDate[1].' '.$ExamDate[2];

if (PARAM_CONFIG_MODE == 'MGM') 
{
	$CourseName = get_val("SELECT CoName FROM `Courses` WHERE CfCoId = '$sel_course' LIMIT 1","CoName");
}
else
{
	$CourseName = GetMasterName('Courses',$sel_course);
}

$GetCourseDuration = get_val("SELECT CoDuYears FROM `Courses` WHERE CfCoId = '$sel_course' LIMIT 1","CoDuYears");
$CoDurationInLetters = numberToWords($GetCourseDuration);

if (PARAM_CONFIG_MODE!='MGM' && PARAM_CONFIG_MODE != 'HBSU')
{
	$header='
	    <table border="0" width="100%" style="border-collapse: collapse;">
	        <tbody>
	            <tr>
	                <td align="center" width="15%"><img src="'.UNIVERSITY_LOGO.'" height="08%" width="08%" /></td>
	                
	            </tr>
	            <tr>
	            	<td align="center"><h1>'.UNIVERSITY_NAME_PC.'</h1>
	                '.UNIVERSITY_ADDRESS.'<br>
	                </td>
	            </tr>
	        </tbody>
	    </table>
	';
	$mpdf->SetHTMLHeader($header);
}
?>
	<html>
		<head>
			<link rel="preconnect" href="https://fonts.gstatic.com">
			<link href="https://fonts.googleapis.com/css2?family=Tangerine:wght@700&display=swap" rel="stylesheet">
			<style type="text/css">
				table thead tr {
			        background-color:#d8d6d4;
			    }
			    table thead th {
			        font-size:10px;
			        padding:3px !important;
			        padding-left:05px !important;
			    }
			    table tbody tr td {
			        font-size:10px;
			        padding:2px !important;
			        padding-left:05px !important;
			    }
			    *{ box-sizing: border-box;margin: 0px;padding: 0px; }
			    #institute{ text-align: center;padding: 15px; }
			    #main{ width: 100%;} #mainHBSU{ width: 100%;margin-top: 10%;}
			    #prn{ width: 50%; float: left; }
			    #roll{ width: 50%; float: left; text-align: right; }
			    #centerContent { text-align: center;padding-top: 10%;width: 80%;float: left;}
			    #centerContentHBSU { text-align: center;padding-top: 10%;width: 80%; margin: auto;}
			    #DivProfile { width: 10%;float: left;}
			    #DivQrCode { width: 10%;float: left; margin: 0px !important; }
			    #certitle{ text-transform: uppercase;text-decoration: underline; letter-spacing: 1px; margin: 10px 0px;font-size: 20px; font-weight: bolder; }
			    #content{ font-size: 15px; }
			    #profile{ height: 100px; width: 100px; }
			    #QrCode{ height: 100px; width: 100px;float: right; }
			    #stuName{ font-size: 18px; margin:  5px 0px; letter-spacing: 1px; }
			    .italicFont{ font-size: 14px; line-height: 28px; letter-spacing: 1px; font-family: 'Tangerine', cursive; }
			    #Quali { font-size: 20px; }
			    .word-space { word-spacing: 10px; }
			    .uppercase{ text-transform: uppercase; }
			    .bold-text{ font-weight: bold !important; }
			    .set-center{ text-align: center; }
			</style>
		</head>
		<body>
			<?php 
			// $_SESSION['CgCode']=$CgCode;
			foreach ($ArrStuRgNo as $IndexRg => $RgNo) 
			{ 
				
				$CheckBox = $ArrOfHidChkBox[$RgNo];
				$CertFormIdStat = explode('_', $CheckBox);
		        if ($CertFormIdStat[1] != 1) { continue; }
				$StuFullName = explode('_', $ArrOfStudentName[$IndexRg]);
				$StudentName = $StuFullName[0];
				$StuFatherName = $StuFullName[1];
				$StuMotherName = $StuFullName[2];
				$StuGender = $StuFullName[3];
				$PCD = date_create(str_replace('"', '', $CertiDate[$IndexRg]));
				$PassCertiDate = date_format($PCD,"d-M-Y");
				$StuRoll = $ArrStuRollNo[$IndexRg];
				$salutation = $ArrOfStuPrefix[$IndexRg];
				$CGPAPoints = $ArrStuCGPA[$IndexRg];

				$ResultDate = date_format(date_create($ArrStuResDate[$IndexRg]),"d M Y");
				$CertiNumber = json_decode($JsonData[$RgNo]);
				$CertiNumber = $CertiNumber->CertNo;
				//print_r($ArrOfStuImg[$RgNo]);echo"<br>";
				// print_r($JsonData);
				// exit;
				// $ResultDate = $ArrStuResDate[$IndexRg];
				// echo $_SESSION['CgCode'];die;
				if (PARAM_CONFIG_MODE == 'MGM') 
				{
					?>
					<!-- Border Div -->
					<!-- <div style="border: 1px solid black;"> -->
						<div id="main">
							<div id="prn">P. R. No:&nbsp;&nbsp;&nbsp;<b><?php echo $RgNo; ?></b></div>
							<div id="roll">Seat No:&nbsp;&nbsp;&nbsp;<b><?php echo $StuRoll; ?></b></div>
						</div>
						
						<h4 id="institute"><span style="font-weight: normal;">Institute: </span><?php echo $CgName;
						 /*$CollegeName;*/ ?></h4>
						<div style="width: 100%;">
							<div id="DivProfile">
								<?php 
									if (file_exists($ArrOfStuImg[$RgNo])) 
									{
										?><img id="profile" src="<?php echo $ArrOfStuImg[$RgNo]; ?>"><?php
									}
									else
									{
										?><img id="profile" src="<?php echo $ProfilePath; ?>"><?php
									}
								 ?>
							</div>

							<div id="centerContent">
								<p id="certitle"><b> passing certificate </b></p>
								<p id="content">This is to certify that</p>
								<p id="stuName"> <?php echo $salutation.' '.$StudentName; ?></p>
								<p class="italicFont"> 
									<?php 
										if ($StuGender == 'M') 
										{
											$prefix = $ArrGender[0]; 
										} 
										else 
										{ 
											$prefix = $ArrGender[1]; 
										}
										echo $prefix.'  '.$StuFatherName.' and <br> '.$StuMotherName.' <br> Appeared in the'; 
									?>
								</p>
								<p id="Quali">
									<?php echo $CourseName; ?>
									<?php if ($BranchName != '') { echo " in ". $BranchName; } ?>
								</p>
								<p class="italicFont" style="text-align: left !important;">
									examination held under the MGM Institute of Health Sciences,
									Navi Mumbai  <br> in the month of <?php echo $ExamDate; ?> and was declared as passed.
								</p>
							</div>
							<div id="DivQrCode">
								<?php 
									$errorCorrectionLevel ='L';   //array('L','M','Q','H')
									$matrixPointSize = 4;
									unset($QRData);
									$QRData=array("rollno"=>$RollNo,"prn"=>$RgNo);
									$QRData=json_encode($QRData);
									$filename='';
									$filename = $PNG_WEB_DIR.'QR_Marksheet_'.$RgNo.'.png';
									QRcode::png($QRData, $filename, $errorCorrectionLevel, $matrixPointSize, 2);
					                ?><img id="QrCode" src="<?php echo $filename; ?>" /><?php
								?>
							</div>
						</div>
					<!-- </div> -->
					<!-- Border Div -->
					<div style="position: fixed;bottom: 0px;">
						<table width="100%" style="border:0px !important;">
						    <tr>
						        <td width="33.33%" align="left" style="font-size:12px !important;">
						        	<b>DATE : <?php echo $PassCertiDate; ?></b>
						        </td>
						    </tr>
						   <!--  <tr>
						        <td width="13.33%"  style="font-size:15px; text-align:right;color: gray;">Controller of Examinations</td> 
						    </tr> -->
						</table>
					</div>
					<?php 
				}
				elseif (PARAM_CONFIG_MODE == 'HBSU')
				{
					?>
					<!-- Border Div -->
					<div style="border: 1px solid black;padding: 5px;">
						<!-- <div style="width:100%; text-align: center;margin-top: -15px;z-index: 1;">
							<div style="margin: auto; width:20%; background-color: #fff;">
								<img src="<?php echo UNIVERSITY_LOGO; ?>" style="" height="50%" width="50%" />
							</div>
						</div> -->
						<table border="0" width="100%" style="border-collapse: collapse;">
					        <tbody>
					            <tr>
					                <td align="center" width="15%">
					                	<img src="<?php echo UNIVERSITY_LOGO; ?>" height="08%" width="08%" />
					                </td>
					            </tr>
					            <tr>
					            	<td align="center"><h1><?php echo UNIVERSITY_NAME_PC; ?></h1><br>
					                <h2><u>PASSING CERTIFICATE</u></h2><br>
					                </td>
					            </tr>
					        </tbody>
					    </table>
						<div id="mainHBSU">
							<div id="prn">P. R. No:&nbsp;&nbsp;&nbsp;<b><?php echo $RgNo; ?></b></div>
							<div id="roll">&nbsp;&nbsp;&nbsp;<b><?php echo "HBSU/".$PcPrefix."/".$CertiNumber; ?></b></div>
						</div>
						
						<div style="width: 100%;">
							<div id="centerContentHBSU">
								<p><b> This is to certify that </b></p>
								<p id="stuName word-space"> <?php echo $StudentName; ?></p>
								<p class="uppercase word-space">Passed The 
									<?php echo $CoDurationInLetters .' year '. $CourseName. ' program'; ?>
									<?php if ($BranchName != '') { echo " in ". $BranchName; } ?>
								</p>
								<p class="italicFont">
									<span class="bold-text">held by <?php echo UNIVERSITY_NAME_HALLTICKET; ?> in the month of </span><br>
									<?php echo $ExamDate; ?> with <?php echo $CGPAPoints; ?> CGPA.
								</p>
							</div>
						</div>
						<!-- bottom -->
						<div style="width: 100%;margin-top: 50%;">
							<table width="100%" style="border:0px !important;">
								<tr><td colspan="2" class="bold-text" style="font-size:12px; text-align:right; padding-right: 100px !important;">DIRECTOR</td></tr>
							    <tr>
							        <td width="50%" class="bold-text" align="left" style="font-size:12px !important;">
							        	<?php echo $ResultDate; ?>
							        </td>
							        <td width="50%" class="bold-text" style="font-size:12px; text-align:right;">BOARD OF EXAMINATIONS & EVALUATION</td> 
							    </tr>
							</table>
						</div>
						<!-- bottom -->
					</div>
					<!-- Border Div -->
					<?php 
				}
				?>
				<pagebreak />
				<?php
			} 
			?>
		</body>
	</html>
<?php

$html = ob_get_contents();
ob_end_clean();
$mpdf->WriteHTML($html);
$blankpage = $mpdf->page + 1;
$mpdf->DeletePages($blankpage);
$mpdf->Output("PassingCertificate.pdf","I");
foreach($ArrStuRgNo as $Key => $RgNo)
{
	unlink("../uploads/QRCode/QR_Marksheet_".$RgNo.".png");
}
exit;
?>