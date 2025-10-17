<?php
ini_set('display_errors',0);
require_once('PHPMailer.php');
require_once('SMTP.php');
require('Exception.php');
use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\SMTP;
/* define('UNIVERSITY_NAME','MGM');
define('EMAIL_HOST','150.242.14.70');
define('EMAIL_USERNAME','donotreply@exams.mgmuhsonline.in');
define('EMAIL_SETFROM','donotreply@exams.mgmuhsonline.in');
define('EMAIL_PASSWORD','bBS(O!7Kbd}q');
define('EMAIL_PORT','587');
define('EMAIL_SMTP','tls');  */
//define('EMAIL_PORT','465');
//define('EMAIL_SMTP','ssl'); 
global $error;  
function smtpmailer($to, $from, $from_name, $subject, $body,$path, $filename) 
{ 
    $mail = new PHPMailer();  // create a new object
    $mail->IsSMTP(); // enable SMTP
    $mail->Host = EMAIL_HOST;
    $mail->SMTPDebug = 0;  // debugging: 1 = errors and messages, 2 = messages only,0 = No error shown
    $mail->SMTPAuth = true;  // authentication enabled
    $mail->SMTPSecure = EMAIL_SMTP; 
    $mail->Port = EMAIL_PORT;
    $mail->Username = EMAIL_USERNAME;  
    $mail->Password = EMAIL_PASSWORD;
    $mail->SMTPOptions = array('ssl' => array('verify_peer' => false,'verify_peer_name' => false,'allow_self_signed' => true,'crypto_method' => STREAM_CRYPTO_METHOD_TLSv1_1_CLIENT));
    $mail->SetFrom(EMAIL_SETFROM, UNIVERSITY_NAME);
    $mail->Subject = $subject; 
	///$subject;
   $mail->Body = $body; ;
	///$body;
     /* $mail->Subject = "OTP verification for Rollno 8790"; 
    $mail->Body = 'This is a test mail'; */
    $mail->isHTML(true);            // Set email format to HTML

    $mail->Body;
    if($filename!="" & $path!="")
    {
        $mail->AddAttachment($path, $filename);
    }
    $mail->AddAddress($to);
    //$mail->AddAddress("rajiv.s@smbgroup.co.in");
	
    if(!$mail->Send()) 
	{
	    $error = 'Mail error: '.$mail->ErrorInfo; 
        return false;
	}
	else
	{
        return true;
    }		
}  
 ///smtpmailer($RecipientEmail,$SenderEmail,$SenderName,$Subject,$Message,$Path,$FileName);
?>