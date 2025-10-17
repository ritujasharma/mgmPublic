<?php
require_once ("shared/config.php");
require_once ("shared/funclib/func_fetch.php");
require_once ("shared/funclib/func_combobox.php");
require_once ("shared/funclib/func_alert.php");
require_once ("shared/combo.php");
require_once ("shared/ParamConfig.php");
require_once ("shared/CustomFunctions.php");
require_once ("shared/ApiFunctions.php");
extract($_POST);
$uname="S".$StuMobNo;
$CurrentDate=date('Y-m-d');
$actual_link = (isset($_SERVER['HTTPS']) && $_SERVER['HTTPS'] === 'on' ? "https" : "https") . "://$_SERVER[HTTP_HOST]$_SERVER[REQUEST_URI]";
$url = explode('/', $actual_link);
array_pop($url);
$links=implode('/', $url);
$studurl=$links."/stud_login.php"; 

if($ApiArrOfIndexUrl1[0]!='1')
{
	$Location='./stud_login.php';
}
elseif($ApiArrOfIndexUrl1[0]=='1')
{
	$studurl=$Location=$ApiArrOfIndexUrl1[1];
}

if($StuAdmMode=='1')
{
	$StuSnNo=get_val("select SnNo from Sessions where SnStatus='O' and SnAdmStat='1' limit 1","SnNo");
}
else
{
   $StuSnNo=get_val("SELECT SnCalSnNo FROM `PreAdmSnCalChild` WHERE `SnCalForId` = 1 and SnCalAdmModeId in (SELECT AdmModeId FROM `AdmModeConfig` where AdmModeStat='1') and SnCalAdmFrmDt <='$CurrentDate'  and SnCalAdmEndDt >='$CurrentDate' and SnCalAdmStat='1' limit 1","SnCalSnNo");
}

$GetAdmStat=get_val("select SnAdmStat from Sessions where SnNo='$StuSnNo' limit 1","SnAdmStat");
if($GetAdmStat!='1')
{
    new_alert('fa fa-warning', 'Warning', 'New Student Enrollment Is Not Open. Please Contact To University...!', 'Red', 'close','','','','','');
	exit();
}


if($_GET['spcl_value']=='SaveRegistration' and $StuSnNo!='')
{
    if ( (PARAM_CONFIG_MODE=="HBSU" AND $StuAdmMode=="2") OR PARAM_CONFIG_MODE=='SSUHS' )
    {
        $HtmlValidArr=['StuFirstNameEng','StuLastNameEng','StuMothNameEng','StuGender','StuBirthDate','StuEmailId','StuMobNo'];
        if (PARAM_CONFIG_MODE=='SSUHS') 
        {
            // Remove element from array
            $RemoveEle = array("StuFirstNameEng","StuLastNameEng");
            $HtmlValidArr = array_diff($HtmlValidArr, $RemoveEle);
            array_push($HtmlValidArr,'StuFullNameEng','StuMidNameEng');
        }
    }
    else
    {
        $HtmlValidArr=['StuFirstNameEng','StuMidNameEng','StuLastNameEng','StuMothNameEng','StuGender','StuBirthDate','StuEmailId','StuMobNo'];
    }
    
    if (PARAM_CONFIG_MODE == 'KKH') 
    {
        // Remove element from array
        $RemoveEle = array("StuMothNameEng","StuMidNameEng","StuLastNameEng");
        $HtmlValidArr = array_diff($HtmlValidArr, $RemoveEle);
    }
    foreach($HtmlValidArr as $HtmlEle)
    {
        if($$HtmlEle=='')
        {
            new_alert('fa fa-warning', 'WARNING', 'Please Select / Enter All Fields...!'.$HtmlEle, 'Red', 'close','','','',$HtmlEle);
            exit();
        }
    }

    $MobNoValid=mob_no_validation($StuMobNo);
    $EmailIdValid=email_validation($StuEmailId);
    if($MobNoValid=="False")
    {
        new_alert('fa fa-warning', 'Warning', 'Please Enter Valid Mobile Number...!', 'Red', 'close','','','','StuMobNo','StuMobNo');
        exit();
    }
    if($EmailIdValid=="False")
    {
        new_alert('fa fa-warning', 'Warning', 'Please Enter Valid Email Id...!', 'Red', 'close','','','','StuEmailId','StuEmailId');
        exit();
    }
    $CheckDupMob=get_val("select StuUniqId from TabStuAddress where StuStat='1' and StuMobNo='$StuMobNo' limit 1","StuUniqId");
    if($CheckDupMob!='')
    {
        new_alert('fa fa-warning', 'Warning', 'Entered Mobile Number Is Already Registered, Please Enter Another Mobile Number....!', 'Red', 'close','','','','');
        exit();
    }
    $CheckDupEmail=get_val("select StuUniqId from TabStuAddress where StuStat='1' and StuEmailId='$StuEmailId' limit 1","StuUniqId");
    if($CheckDupEmail!='' and $StuEmailId!='')
    {
        new_alert('fa fa-warning', 'Warning', 'Entered Email Id Is Already Registered, Please Enter Another Email Id. ...!', 'Red', 'close','','','','');
        exit();
    }

    $StuFirstNameEng=strtoupper($StuFirstNameEng);
    $StuMidNameEng=strtoupper($StuMidNameEng);
    $StuLastNameEng=strtoupper($StuLastNameEng);
    $StuMothNameEng=strtoupper($StuMothNameEng);
    $StuFullNameEng=strtoupper($StuFullNameEng);
    $UserNameCounter=UserNameCreation('LOCK', $StuSnNo, '-11');
    $uname=$UserNameCounter[0];
    $CounterId=$UserNameCounter[1];
    $Lock=$UserNameCounter[2];
    $StuPassword=$StuMobNo;
    $EncPassword=base64_encode($StuPassword);

    $SsoStat=$ApiArrOfSsoDetails[0];
    if($SsoStat=='1')
    {
        $SsoUrl=$ApiArrOfSsoDetails[1];
        $SsoPwd=$ApiArrOfSsoDetails[2];
        $Name= $StuFirstNameEng." ".$StuMidNameEng." ".$StuLastNameEng;
        $SsoStat=SsoLogin($SsoUrl, $SsoPwd, $Name, $StuMobNo, $StuEmailId, $uname, $StuPassword, 'i', '166', '0');
                
        $Status=$SsoStat['status'];
        $Payload=$SsoStat['payload'];
        $Stat=$Payload['status'];
        $Msg=$Payload['message'];
        if($Msg=='JLIB_DATABASE_ERROR_EMAIL_INUSE')
        {
            $CounterId++;
            UserNameCreation('RELEASE', $StuSnNo, $CounterId, $Lock); 
            new_alert('fa fa-warning', 'WARNING', 'SSO Error : Mobile No. / Email Id Already In Use...!<br>'.$Msg, 'Red', 'close','','','');
            exit();
        }
        elseif($Stat!='1')
        {
            $CounterId++;
            UserNameCreation('RELEASE', $StuSnNo, $CounterId, $Lock); 
            new_alert('fa fa-warning', 'WARNING', 'SSO Error : Unable To Register, Please Try Again...!<br>'.$Msg, 'Red', 'close','','','');
            exit();
        }
    }
    
   
    if(PARAM_CONFIG_MODE=="MGM")
    {
            $EncPassword=PasswordEncryption($StuPassword,PWDKEY);
    }
    else{
        $EncPassword=base64_encode($StuPassword);
    }
		
    $SqlLogin="insert into CtLogin (`login_id`,`uname`,`upass`,`role_id`) values ('','$uname','$EncPassword','R25')";
    $ResLogin=fexecute($SqlLogin);
    $LastInsId = $conn->insert_id;
    
    UserNameCreation('RELEASE', $StuSnNo, $CounterId, $Lock); 
    
    if($ResLogin)
    {
        if($StuAdmMode==1)
        {
            $WrkFlwId=2;
            $FirstWrkFlwPid=get_val("select WrkFlwPId from CtWrkFlwProcess where WrkFlwId='$WrkFlwId' and WrkFlwOrder='1' limit 1","WrkFlwPId");
            $EntryStat=$FirstWrkFlwPid;
        }
        elseif($StuAdmMode==2)
        {
            $WrkFlwId=3;
            $FirstWrkFlwPid=get_val("select WrkFlwPId from CtWrkFlwProcess where WrkFlwId='$WrkFlwId' and WrkFlwOrder='1' limit 1","WrkFlwPId");
            $EntryStat=$FirstWrkFlwPid;
        }
        elseif($StuAdmMode==3)
        {
            $WrkFlwId=3;
            $FirstWrkFlwPid=get_val("select WrkFlwPId from CtWrkFlwProcess where WrkFlwId='$WrkFlwId' and WrkFlwOrder='1' limit 1","WrkFlwPId");
            $EntryStat=$FirstWrkFlwPid;
        }
        else
        {
            $WrkFlwId=3;
            $FirstWrkFlwPid=get_val("select WrkFlwPId from CtWrkFlwProcess where WrkFlwId='$WrkFlwId' and WrkFlwOrder='1' limit 1","WrkFlwPId");
            $EntryStat=$FirstWrkFlwPid;
        }

        $StuUniqId=guid();
        $StuAdmDate = date('Y-m-d');
        $SqlPersonalDetails="insert into `TabStuPersonal` (`StuSnNo`, `StuLoginId`, `StuUniqId`, `StuRgNo`, `StuFirstNameEng`, `StuMidNameEng`, `StuLastNameEng`, `StuMothNameEng`,`StuGender`, `StuBirthDate`, `StuStat`, `EntryStat`, `EntryTime`, `StuAdmMode`, `StuWrkFlwMode`, `StuAdmDate`,`StuFullNameEng`) value ('$StuSnNo', '$LastInsId', '$StuUniqId', '$StuRgNo', '$StuFirstNameEng', '$StuMidNameEng', '$StuLastNameEng', '$StuMothNameEng', '$StuGender', '$StuBirthDate', '1','$EntryStat','$CurrentTime','$StuAdmMode', '$WrkFlwId', '$StuAdmDate','$StuFullNameEng')";
        $ResPersonalDetails=fexecute($SqlPersonalDetails);
        $LastInsIdPersonal=$conn->insert_id;

        $SqlAddressDetails="insert into `TabStuAddress`(`StuId`,`StuUniqId`, `StuRgNo`, `StuMobNo`, `StuEmailId`, `StuStat`, `EntryRemark`, `EntryStat`, `EntryBy`, `EntryTime`) VALUES ('$LastInsIdPersonal','$StuUniqId', '$StuRgNo', '$StuMobNo', '$StuEmailId', '1', '$EntryRemark', 'E', '$login_id', '$CurrentTime')";
        $ResAddressDetails=fexecute($SqlAddressDetails);

        //Format Of Text Message...
        $TextMessage=rawurlencode("Dear Candidate, You Have Successfully Registered For University Online Portal. Your Username Is ".$uname." And Password Is ".$StuPassword." From: ". MSG_SENDER .".");

        //Format Of Email Message...
        $Subject="Profile Registration";
        $EmailMessage=
        "Dear Candidate,

        Greetings From ". UNIVERSITY_TITLE .".
        You Have Successfully Registered On Online Portal. Your Username Is ".$uname." And Password Is ".$StuPassword." URL For Login: ".$studurl.".

        From,
        ". EMAIL_SENDER .".";

        $AlertMessage='Dear Candidate, You Have Successfully Registered On Online Portal. Your Login Credentials Are Sent On Your Registered Mobile Number And Email Id.';
        
        TEXT_MSG($StuMobNo, $TextMessage);
        EMAIL_MSG($StuEmailId,$SenderEmail,$SenderName,$Subject,$EmailMessage,$Path,$FileName);
    }
    else
    {
        ?>
        <script>$("#StuMobNo").value();</script>
        <script>$("#StuEmailId").value();</script>
        <?
        new_alert('fa fa-warning', 'WARNING', 'Mobile No. / Email Id Already In Use...!', 'Red', 'close','','','');
        exit();
    }
    
    if($ResPersonalDetails and $ResAddressDetails and $ResLogin)
    {
        new_alert('fa fa-check', 'Success', $AlertMessage, 'Green', 'close',$Location,'','','');
        exit();
    }
    else 
    {
        new_alert('fa fa-warning', 'WARNING', 'Failed to save registration details, Please try again...!', 'Red', 'close',$Location,'','');
        exit();
    }
}
else
{
    new_alert('fa fa-warning', 'WARNING', 'Registration Is Not Open Now..!', 'Red', 'close','stud_login.php','','');
    exit();
}
?>