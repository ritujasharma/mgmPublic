<?

include('ParamConfig.php');

/* define('UNIVERSITY_NAME','MGM');
define('EMAIL_HOST','mail.dibruexam.in');
define('EMAIL_USERNAME','support@dibruexam.in');
define('EMAIL_SETFROM','support@dibruexam.in');
define('EMAIL_PASSWORD','smbdibru123');
define('EMAIL_PORT','465');
define('EMAIL_SMTP','ssl'); */ 

/* define('MSG_SENDER',UNIVERSITY_TITLE);
define('EMAIL_SENDER',UNIVERSITY_TITLE);
define('EMAIL_HOST','smtp.sendgrid.nett');
define('EMAIL_USERNAME','apikey');
define('EMAIL_SETFROM','donotreply@exams.mgmuhsonline.in');
define('EMAIL_PASSWORD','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');
define('EMAIL_PORT','465');
define('EMAIL_SMTP','ssl'); */ 
  
define('MSG_SENDER',UNIVERSITY_TITLE);
define('EMAIL_SENDER',UNIVERSITY_TITLE);
define('EMAIL_HOST','150.242.14.70');
define('EMAIL_USERNAME','donotreply@exams.mgmuhsonline.in');
define('EMAIL_SETFROM','donotreply@exams.mgmuhsonline.in');
define('EMAIL_PASSWORD','bBS(O!7Kbd}q');
define('EMAIL_PORT','587'); 
define('EMAIL_SMTP','tls'); 
//define('EMAIL_SMTP','ssl');  
/* define('MSG_SENDER','MGMIHS, Navi Mumbai');
define('EMAIL_SENDER','MGMIHS, Navi Mumbai');
define('EMAIL_HOST','email-smtp.ap-south-1.amazonaws.com');
define('EMAIL_SETFROM','donotreply@exams.mgmuhsonline.in');
define('EMAIL_USERNAME','AKIAWG7VMZ2XAAIPX7SJ');
// define('EMAIL_PASSWORD','mgmuhs@mgmuhs');
define('EMAIL_PASSWORD','BFFsrDGNWeiDpS5BdxRCthP6Bk1fFCgO60ZYMMJRNjeZ');
//define('EMAIL_PORT','465');
define('EMAIL_PORT','587');
define('EMAIL_SMTP','ssl'); */

function TEXT_MSG($MobNo,$Message)
{
	$url = "https://enterprise.smsgupshup.com/GatewayAPI/rest?method=SendMessage&send_to=".$MobNo."&msg=".$Message."&msg_type=TEXT&userid=2000126413&auth_scheme=plain&password=MGMCO@2017&v=1.1&format=text";
    //$api = file_get_contents($url);
	$ch = curl_init($url);
	curl_setopt($ch, CURLOPT_RETURNTRANSFER, true); $curl_scraped_page = curl_exec($ch); curl_close($ch);
	$curl_scraped_page;
}

function TEXT_MSG_PASS($Mobile, $Username, $Password)
{
    $url="http://123.108.46.13/sms-panel/api/http/index.php?username=muhs2021&apikey=0238F-F1913&apirequest=Text&sender=MUHSKM&mobile=".$Mobile."&message=Your%20credentials%20are%20as%20follows-%20Website:%20Username:%20". $Username ."%20Password:%20". $Password ."%20-FROM%20MUHS%20NASHIK&route=TRANS&TemplateID=1207162253727668987";
        $api = file_get_contents($url);
}

function EMAIL_MSG($RecipientEmail,$SenderEmail,$SenderName,$Subject,$Message,$Path,$FileName)
{
    if(file_exists("../mail/mail.php"))
    {
        require_once('../mail/mail.php');
    }
    elseif(file_exists("./mail/mail.php"))
    {
        require_once('./mail/mail.php');
    }
    smtpmailer($RecipientEmail,$SenderEmail,$SenderName,$Subject,$Message,$Path,$FileName);
}
?>