<?error_reporting(0);
session_start();
//$reg_id=$_SESSION['reg_id'];
$user_type="C";
$user="MFS Director";
require_once("../shared/function_library.php");
include '../shared/config.php';
$id=$_REQUEST['id'];
$mode=$_REQUEST['mode'];

$sql_note="select reg_id ,file_no ,certificate , owner_email , uploaded_certi from prop_details where id='$id'";
$result = fexecute($sql_note);
$row = mysqli_fetch_array($result);  
$note=$row['certificate'];
$owner_email=$row['owner_email'];
$fileno=$row['file_no']; 
$reg_id=$row['reg_id']; 
 $uploaded_certi=$row['uploaded_certi']; 
$file=substr($fileno,15); 
require_once('../tcpdf/tcpdf.php');  
      $obj_pdf = new TCPDF('P', PDF_UNIT, PDF_PAGE_FORMAT, true, 'UTF-8', false);  
      $obj_pdf->SetCreator(PDF_CREATOR);  
      $obj_pdf->SetTitle("Certificate");  
      $obj_pdf->SetHeaderData('', '', PDF_HEADER_TITLE, PDF_HEADER_STRING);  
      $obj_pdf->setHeaderFont(Array(PDF_FONT_NAME_MAIN, '', PDF_FONT_SIZE_MAIN));  
      $obj_pdf->setFooterFont(Array(PDF_FONT_NAME_DATA, '', PDF_FONT_SIZE_DATA));  
      $obj_pdf->SetDefaultMonospacedFont('helvetica');  
      $obj_pdf->SetFooterMargin(PDF_MARGIN_FOOTER);  
      $obj_pdf->SetMargins(PDF_MARGIN_LEFT, '5', PDF_MARGIN_RIGHT);  
      $obj_pdf->setPrintHeader(false);  
      $obj_pdf->setPrintFooter(false);  
      $obj_pdf->SetAutoPageBreak(TRUE, 10);  
      $obj_pdf->SetFont('helvetica', '', 12);  
      $obj_pdf->AddPage();	
      $content = '';  
      $content .= '  
    <table height="50" style=" font-family: Arial ;" border="0" width="100%">
	  <tr>
	  <center>
	  	 <th align="center"><h2> <font style="padding-left:50px;border-left-style: solid; color:black;">
		 GOVERNMENT OF MAHARASHTRA</font></h2>	</th></center>
      </tr>
      </table><br><br>
	  <table style="font-family: Arial Narrow; font-size:10px;" border="0" width="100%" cellpadding="0" cellspacing="0">
<tr>
<td width="50%">Out No.MFS/' . date('Y') . '/' . $file .'</td>
<td style="font-size:12px"><b>Directorate of Maharashtra Fire Service</b></td>
</tr> 
<tr>
<td>Tel No. 2667 7555    </td>
<td>Maharashtra Fire Service Academy ,Vidyanagri, </td>
</tr>
<tr>
<td>Fax No.2666 0287</td>
<td>Hans Bhugra Marg,Santacruz (East),Mumbai – 400 098 </td>
</tr>
<tr>
<td> </td>
<td>Date: </td>
</tr>
</table>
<hr>
 <div id="rightWrapper"> ' . $note. '</div>
      ';  
     // $content .= fetch_data();  
     // $content .= '</table>';  
     
	
if($mode!='mail'){
 $obj_pdf->writeHTML($content);  
      $obj_pdf->Output('mfs_Certificate_' . $file . '.pdf', 'D');  
}else
{
////	$counter =dirname(__FILE__)."/uploads/" .$reg_id. "/" . $id . "/";
	//// $main_product ="certificate_" . $id.".pdf";
	//$html = ob_get_contents();
	//ob_end_clean();
	//$mpdf->WriteHTML(utf8_encode($html));
	//// $obj_pdf->writeHTML($content);
	//// ob_clean();
	////  $contents =$obj_pdf->Output("{$counter}{$main_product}",'F');
	//$content = $mpdf->Output("{$counter}{$main_product}",'F'); 
	//$email="anu.benkar@gmail.com";
	$email=$owner_email;
	$m_sub="Application For " . $stud_name . " ";
	$m_content.="Respected,";
	$m_content.="\n";
	$m_content.="\t\tThe Executive Chairman,";
	$m_content.="\n\n";
	$m_content.="Attachment";
	 $path="uploads/" .$reg_id. "/" . $id . "/" . $uploaded_certi;
	/////$filename="certificate_" . $id.".pdf";
	$filename=$uploaded_certi;

	require("mail/mail_attach_file.php");
	$sentmail= smtpmailer($email,"smb.exxon@gmail.com",$from_name,$m_sub,$m_content,$path,$filename);	
		  if(!$sentmail && $email)
			{  
				 echo "<script>
				alert('Some problem has occured while sending the mail.');
				document.location='assign_application.php';
				</script>";
			}   
			else
			{
				$error= "Certificate has been sent to your email address...!";	
				echo "<script>
				alert(' " . $error . "');
				document.location='assign_application.php';
				</script>";
			}  
			
	}

?> 
	 
	  