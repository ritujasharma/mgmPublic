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

if($_REQUEST['sel_stud']=='GenerateCred')
{
    $ArrOfHtmlEle=['HbsuStudRegNo','HbsuStudMob','HbsuStudEmail'];
    foreach($ArrOfHtmlEle as $SingleHtmlEle)
    {
        if($$SingleHtmlEle=='')
        {
            echo "<b><font color='red'> All * Marked Fields Are Compulosry...!</font></b>";
            exit();
        }
    }

    $MobNoValid=mob_no_validation($HbsuStudMob);
    $EmailIdValid=email_validation($HbsuStudEmail);
    if($MobNoValid=="False")
    {
        echo "<b><font color='red'>Please Enter Valid Mobile Number...!</font></b>";
        exit();
    }
    if($EmailIdValid=="False")
    {
        echo "<b><font color='red'>Please Enter Valid Email Id...!</font></b>";
        exit();
    }

    $CheckPrnRoll=get_val("select EfId from ExamForms where EfRgId='$HbsuStudRegNo' limit 1","EfId");//and EfRollNo='$HbsuStudSeatNo' 
    if($CheckPrnRoll!='')
    {
        $SqlTabStuPersonal="select a.StuId, a.StuSnNo, b.StuAddrId, a.StuLoginId, b.StuEmailId, b.StuMobNo, a.StuUniqId from TabStuPersonal as a inner join TabStuAddress as b on a.StuId=b.StuId where a.StuRgNo='$HbsuStudRegNo' and a.StuStat='1' and b.StuStat='1' limit 1";
        $ResTabStuPersonal=fexecute($SqlTabStuPersonal);
        $GetTabStuPersonal=farray_fetch($ResTabStuPersonal);
        extract($GetTabStuPersonal);
        
        $CheckDupMob=get_val("select StuUniqId from TabStuAddress where StuStat='1' and StuMobNo='$HbsuStudMob' and StuUniqId!='$StuUniqId' limit 1","StuUniqId");
        if($CheckDupMob!='')
        {
            echo "<b><font color='red'>Entered Mobile Number Is Already Registered, Please Enter Another Mobile Number...!</font></b>";
            exit();
        }
        $CheckDupEmail=get_val("select StuUniqId from TabStuAddress where StuStat='1' and StuEmailId='$HbsuStudEmail' and StuUniqId!='$StuUniqId' limit 1","StuUniqId");
        if($CheckDupEmail!='')
        {
            echo "<b><font color='red'>Entered Email Id Is Already Registered, Please Enter Another Email Id...!</font></b>";
            exit();
        }
        
        if($StuId!='' and $StuAddrId!='' and $StuLoginId=='0')
        {
            $UserNameCounter=UserNameCreation('LOCK', $StuSnNo, '-11');
            $uname=$UserNameCounter[0];
            $CounterId=$UserNameCounter[1];
            $Lock=$UserNameCounter[2];

            $StuPassword=$HbsuStudMob;
            $EncPassword=base64_encode($StuPassword);
                
            UserNameCreation('RELEASE', $StuSnNo, $CounterId, $Lock);

            $SqlLogin="insert into CtLogin (`login_id`,`uname`,`upass`,`upass_d`,`role_id`) values ('','$uname','$EncPassword','$StuPassword','R25')";
            $ResLogin=fexecute($SqlLogin);
            $StuLoginId = $conn->insert_id;

            if($ResLogin and $StuLoginId!='')
            {
                $UpdatePersonalTab="update TabStuPersonal set StuLoginId='$StuLoginId' where StuId='$StuId' limit 1";
                $ResultPersonalTab=fexecute($UpdatePersonalTab);

                $UpdateAddressTab="update TabStuAddress set StuMobNo='$HbsuStudMob', StuEmailId='$HbsuStudEmail' where StuAddrId='$StuAddrId' and StuId='$StuId' limit 1";
                $ResultAddressTab=fexecute($UpdateAddressTab);

                $UpdateIcrregn="update `icrregnforms` set EMail='$HbsuStudEmail',Mobile='$HbsuStudMob'  WHERE `RgNo`='$HbsuStudRegNo' limit 1";
				$ResultUpdateIcrregn=fexecute($UpdateIcrregn);
            }

            $MessageUserName=$uname;
            $MessagePassword=$StuPassword;
        }
        elseif($StuId!='' and $StuAddrId!='' and $StuLoginId!='0' and $StuEmailId==$HbsuStudEmail and $StuMobNo==$HbsuStudMob)
        {
            $SqlUnamePwd="select uname, upass_d from CtLogin where login_id='$StuLoginId' limit 1";
            $ResUnamePwd=fexecute($SqlUnamePwd);
            $GetUnamePwd=farray_fetch($ResUnamePwd);
            extract($GetUnamePwd);

            $MessageUserName=$uname;
            $MessagePassword=$upass_d;
        }
        elseif($StuId!='' and $StuAddrId!='' and $StuLoginId!='0' and ($StuEmailId!=$HbsuStudEmail or $StuMobNo!=$HbsuStudMob))
        {
            echo "<font color='red'><b>Dear User, You have already registered with another Email Id & Mobile No. Please provide correct details...!</b></font>";
            exit();
        }

        //Format Of Text Message...
        $TextMessage=rawurlencode("Dear Candidate, Your Username : ".$MessageUserName." And Password : ".$MessagePassword.". From: ". MSG_SENDER .".");

        //Format Of Email Message...
        $Subject="Login Credentials For PR No. ".$HbsuStudRegNo;
        $EmailMessage=
        "Dear Candidate,

        Greetings From ". UNIVERSITY_TITLE .".
        Your Username : ".$MessageUserName." And Password : ".$MessagePassword.".

        From,
        ". EMAIL_SENDER .".";

        if($MessageUserName!='' and $MessagePassword!=''){
            TEXT_MSG($HbsuStudMob, $TextMessage);
            EMAIL_MSG($HbsuStudEmail,$SenderEmail,$SenderName,$Subject,$EmailMessage,$Path,$FileName);
        }
        
        echo "<font color='red'><b>Dear User, Your credentials sent on your registered mobile number & email address. Please check.</b></font>";
        foreach($ArrOfHtmlEle as $SingleHtmlEle)
        {
            ?><script>$("#<?echo $SingleHtmlEle;?>").val("");</script><?
        }
    }
    elseif($CheckPrnRoll=='')
    {
        echo "<font color='red'><b>Invalid PR No.</b></font>";
    }
}
?>