<?
ob_start();
require_once("../shared/shared_files.php");
include "../QrCode/qrlib.php"; 
$PNG_WEB_DIR = '../uploads/QRCode/';
$login_id=$_SESSION['login_id'];
date_default_timezone_set('Asia/Kolkata');
$TimeStamp=date('d-m-Y h:i:s A');
include('../MPDF/mpdf.php');
$mpdf=new mPDF('win-1252','A4','','',15,15,25,25);
$mpdf->SetDisplayMode('fullpage');

if ($_GET['StuData'] != '') 
{
	echo "<pre>";
	$StuArr = unserialize(urldecode(base64_decode($_GET['StuData'])));
	print_r($StuArr);
	extract($StuArr);
}
else
{
	//$ProfilePath='../uploads/NoImgProf.PNG';
	// echo "<pre>";
	// extract($_POST);
	// print_r($_POST);exit;
}

if (PARAM_CONFIG_MODE!='MGM')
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
			<style type="text/css">
			    p{ font-size: 20px; }
			    p,h1,h2,h3,h4,h5,h6,div
			    { 
			    	box-sizing: border-box;margin: 0px;padding: 0px; 
			    	font-family: monotype; 
			    	text-align: center; 
			    	letter-spacing: 1px;
			    	line-height: 30px;
			    }
			</style>
		</head>
		<body>	
			<div style="width: 100%;">
				<div style="width: 80%;float: left;">
					<p>
					Navi Mumbai<br>
					We, the Chancellor, Vice Chancellor and Members of the Board<br>
					of Management, on the recommendation of the Academic Council of
					MGM Institute of Health Sciences<br>
					Certify that the withinsigned
					</p>
					<h2>
						<?php 
						if ($prefix!= '') { echo $prefix; } echo $name ?>
					</h2>
					<p>
						PRN : <?php echo $RgNo; ?>&nbsp; DOB : <?php echo $dob; ?>
					</p>
					<p>
						 Father's Name : <?php echo $father; ?> <br>
						 Mother's Name : <?php echo $mother; ?>
					</p>
					<p> of <?php echo $college; ?></p>
					<p>having been examined for the Degree of</p>
					<p><img src="../images/design_cono_certi.png"></p>
					<h1><?php echo $course; ?></h1>
					<p><img src="../images/design_cono_certi.png"></p>
					<p>
					has passed the Examination in regular mode held in January 2020
					and completed one year Compulsory Rotatory Internship.
					The said Degree has been conferred on him / her at the Fourteenth Convocation
					held on the 25th day of April, 2021 at Navi Mumbai. <br>
					<b>In testimony whereof are set the Seal of the said University
					and the signature of the Vice Chancellor.</b>
					</p>
				</div>
				<div style="width: 10%;float: right;text-align: center;">

					<div id="DivQrCode" style="height: 20%">
						<?php 
							$errorCorrectionLevel ='L';   //array('L','M','Q','H')
							$matrixPointSize = 4;
							unset($QRData);
							$QRData=array("prn"=>$RgNo);
							$QRData=json_encode($QRData);
							$filename='';
							$filename = $PNG_WEB_DIR.'QR_Convocation_'.$RgNo.'.png';

							QRcode::png($QRData, $filename, $errorCorrectionLevel, $matrixPointSize, 2);
			                ?><img id="QrCode" src="<?php echo $filename; ?>" /><?php
						?>
					</div>
					<div>
					<img src="<?php echo $photo; ?>" height="100px" width="100px">
					</div>
					<div>
					<img src="<?php echo $sign; ?>" height="80px" width="100px">
					</div>
				</div>
			</div>
			<div style="position: fixed;bottom: 10px;right: 10px;">
				<h1>Vice Chancellor</h1>      
			</div>
			<pagebreak />
		</body>
	</html>
<?php

$html = ob_get_contents();
ob_end_clean();
$mpdf->WriteHTML($html);
$blankpage = $mpdf->page + 1;
$mpdf->DeletePages($blankpage);
$mpdf->Output("ConvocationCertificate.pdf","I"); 
foreach($ArrStuRgNo as $Key => $RgNo)
{
	unlink("../uploads/QRCode/QR_Convocation_".$RgNo.".png");
}
exit;
?>