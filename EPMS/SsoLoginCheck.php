<?
require_once("./shared/config.php");
require_once("./shared/funclib/func_alert.php"); 
require_once("./shared/funclib/func_fetch.php");
require_once("./shared/funclib/func_security.php");
require_once("./shared/ParamConfig.php");
$uknowva_session_token = $_GET['ntk']; //get the session token passed by uKnowva

if(!empty($uknowva_session_token))
{
    $ch = curl_init();

    $SsoStat=$ApiArrOfSsoLoginCheck[0];
    if($SsoStat=='1')
    {
        $SsoLoginCheckUrl=$ApiArrOfSsoLoginCheck[1];
    }

	echo "<br>".$SsoLoginCheckUrl.'?option=com_custom&cmd=checkSessionToken&ntk='.$uknowva_session_token."<br>"; 
    curl_setopt($ch, CURLOPT_URL, $SsoLoginCheckUrl.'?option=com_custom&cmd=checkSessionToken&ntk='.$uknowva_session_token);
    curl_setopt($ch, CURLOPT_TIMEOUT, 1);
    curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, false);
    curl_setopt($ch, CURLOPT_RETURNTRANSFER,1);
    $data = curl_exec($ch);
    var_dump($data);
    if (!curl_errno($ch))
    {
        curl_close($ch);
        $result = json_decode($data);
		//echo "Response From SSO : ";
		print_r($result);
        if(!empty($result))
        {
            if(is_object($result)) $result = get_object_vars($result);

            if($result['status']==1 and $Mode=='')
            {
                $result = $result['user'];
                if(is_object($result)) $result = get_object_vars($result);
                if(is_array($result))
                {
                    extract($result);
                    $myusername= $username;
                    $LoginMode="SSO";

                    $RoleOfUser=get_val("select role_id from CtLogin where uname='$myusername' limit 1","role_id");
					$_SESSION['SsoToken']=$uknowva_session_token;
                    if($RoleOfUser!='R25')
                    {
                        header('Location: login_check.php?LoginMode=SSO&uname='.$myusername);
                    }
                    elseif($RoleOfUser=='R25')
                    {
                        header('Location: stu_login_chk.php?LoginMode=SSO&uname='.$myusername);
                    }
                }
            }
            else
            {
                //session token is not valid
				print_r($result);
                echo "<br>Invalid SSO Token Generation...!";
            }
        }
        else
        {
            //the json data received was not proper
			print_r($result);
            echo "<br>Invalid SSO Token Generation...!";
        }
    }
    else
    {
        //Some network error occurrred, the uknowva web service could not be called
        echo "May be SSO site is down, not getting response from SSO.";
		echo "<br>Response : <br>";
		var_dump($data);
    }
}
else{
	echo "SSO token is empty.";
}
?>