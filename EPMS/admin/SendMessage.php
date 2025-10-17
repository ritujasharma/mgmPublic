<?
require_once("../shared/shared_files.php");
extract($_POST);

if($_REQUEST['spcl_value']='SendMessage')
{
    if(sizeof($SendMeg)==0)
    {
        new_alert('fa fa-success','Check',"Please Select Atleast One Recipient...!", 'green', 'close','','','',$Element);
        exit();
    }

    foreach($SendMeg as $Index => $SingleSendMeg)
    {
        $DecodeSendMessage=base64_decode($SingleSendMeg);
        
        unset($ArrayOfCredentials);
        $ArrayOfCredentials=explode("|",$DecodeSendMessage);
        $MobileNo=$ArrayOfCredentials[0];
        $EmailId=$ArrayOfCredentials[1];
        $Password=base64_decode($ArrayOfCredentials[2]);
        echo $Message=rawurlencode("Dear user, your Username: " . $EmailId ." and Password: ". $Password ." From: MUHS.edu.in");
        TEXT_MSG($MobileNo, $Message);
        ?><script>$("#SendMeg_<? echo $MobileNo;  ?>").prop('checked', false); </script><?
    }

    if(sizeof($SendMeg)>0)
	{
        new_alert('fa fa-success','Check',"Login Credentials Sent Successfully...!", 'green', 'close','','','',$Element);
        exit();
	}
	else
	{
        new_alert('fa fa-warning','WARNING',"Failed To Send Login Credentials", 'Red', 'close','','','',$Element);
        exit();
	}	
}
?>

