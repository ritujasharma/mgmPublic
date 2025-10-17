<?
echo "<br><br><br><br><br><br><br><br>Test".PARAM_CONFIG_MODE;
if(PARAM_CONFIG_MODE=="MUHS")
{
    define('MSG_SENDER','MUHS, Nashik');
    define('EMAIL_SENDER','MUHS, Nashik');
    define('EMAIL_HOST','mail.muhs.ac.in');
	define('EMAIL_USERNAME','otd@muhs.ac.in');
	define('EMAIL_PASSWORD','muhs@2020');
	define('EMAIL_PORT','25');
	define('EMAIL_SMTP','SMTP');
}
elseif(PARAM_CONFIG_MODE=="MGM")
{
	define('MSG_SENDER','MGMIHS, Navi Mumbai');
    define('EMAIL_SENDER','MGMIHS, Navi Mumbai');
    define('EMAIL_HOST','180.149.241.246');
	define('EMAIL_USERNAME','donotreply@onlineuniv.in');
	define('EMAIL_PASSWORD','MGM@2018');
    define('EMAIL_PORT','587');
    define('EMAIL_SMTP','');
}
elseif(PARAM_CONFIG_MODE=="KLE")
{
	define('MSG_SENDER','KLE, Belagavi');
    define('EMAIL_SENDER','KLE, Belagavi');
    define('EMAIL_HOST','180.149.241.246');
	define('EMAIL_USERNAME','support@onlineuniv.in');
	define('EMAIL_PASSWORD','x$pWz481');
    define('EMAIL_PORT','25');
    define('EMAIL_SMTP','');
}
else 
{
    define('MSG_SENDER','KLE, Belagavi');
    define('EMAIL_SENDER','KLE, Belagavi');
    define('EMAIL_HOST','smtp.gmail.com');
	define('EMAIL_USERNAME','smb.exxon@gmail.com');
	define('EMAIL_PASSWORD','smbsupport');
    define('EMAIL_PORT','465');
    define('EMAIL_SMTP','ssl');
}

function TEXT_MSG($MobNo,$Message)
{
    if(PARAM_CONFIG_MODE=="KLE")
    {
        //$encodedMessage="Dear User, Your Username for KLE Onscreen Evaluation Login is: ".$text_uname_user." and Password is: ".$text_pass_user." From: KLE, Belagavi.";
        //$encodedMessage=urlencode($encodedMessage);
        $request ="";
        $param[method]= "sendMessage";
        $param[send_to] = $MobNo;
        $param[msg] =$Message; 
        $param[userid] = "2000139487"; 
        $param[password] ="kleuit02"; 
        $param[v] = "1.1";
        $param[msg_type] = "TEXT";
        foreach($param as $key=>$val) 
        {
            $request.= $key."=".urlencode($val);
            $request.= "&";
        }
        $request = substr($request, 0, strlen($request)-1); //remove final (&) sign from the request
        $url = "http://enterprise.smsgupshup.com/GatewayAPI/rest?".$request;
        $ch = curl_init($url);
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, true); $curl_scraped_page = curl_exec($ch); curl_close($ch);
        $curl_scraped_page;
    }
    elseif(PARAM_CONFIG_MODE=="MUHS")
    {
        $url = "http://smschilly.in/SMS_API/sendsms.php?username=ratkale258&password=Mhas369MTa&mobile=".$MobNo."&sendername=MUHSMR&message=".$Message."&routetype=1";
        $api = file_get_contents($url);
    }
    elseif(PARAM_CONFIG_MODE=="MGM")
    {
        echo "<br>".$url = "https://enterprise.smsgupshup.com/GatewayAPI/rest?method=SendMessage&send_to=".$MobNo."&msg=".$Message."&msg_type=TEXT&userid=2000126413&auth_scheme=plain&password=MGMCO@2017&v=1.1&format=text";
        die();
        $api = file_get_contents($url);
    }
    else 
    {
        $url = "http://control.msg91.com/sendhttp.php?authkey=133938AMJEGOZ3xodT585286cd&mobiles=".$MobNo."&message=".$Message."&sender=OnlReg&route=4";
	    $api = file_get_contents($url);
    }
}

function EMAIL_MSG($RecipientEmail,$SenderEmail,$SenderName,$Subject,$Message,$Path,$FileName)
{
	if(file_exists("../mail/mail.php"))
	{
		include('../mail/mail.php');
	}
    elseif(file_exists("./mail/mail.php"))
	{
		include('./mail/mail.php');
	}
    $sentmail= smtpmailer($RecipientEmail,$SenderEmail,$SenderName,$Subject,$Message,$Path,$FileName);
}

//TEXT_MSG('7219439733','Dear User');
//$RecipientEmail="parteakshay2017@gmail.com";
//$Message=$Subject="Ashi";
//EMAIL_MSG($RecipientEmail,$SenderEmail,$SenderName,$Subject,$Message,$Path,$FileName)
?>