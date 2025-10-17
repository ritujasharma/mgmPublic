<?
session_start();
$CgId=$_SESSION['CgId'];
$CfFcId=$_SESSION['CfFcId'];
$login_id=$_SESSION['login_id'];
$UsrRoleId=$_SESSION['UsrRoleId'];
date_default_timezone_set('Asia/Kolkata');
$TimeStamp=date('Y-m-d h:i:sa');
require_once("../shared/shared_files.php");
extract($_POST);
$uniq_id=$_REQUEST['uniq_id'];
$FormNo=$_REQUEST['FormNo'];
$RgNo=$_REQUEST['RgNo'];
$BatchNo=$_REQUEST['BatchNo'];
$EmId=$_REQUEST['EmId'];
$sel_college=$_REQUEST['sel_college'];
$sel_faculty=$_REQUEST['sel_faculty'];
$sel_course=$_REQUEST['sel_course'];
$sel_branch=$_REQUEST['sel_branch'];
$Mobile=$_REQUEST['Mobile'];
$EMail=$_REQUEST['EMail'];

/* define('GUSER','smb.exxon@gmail.com'); // gmail username
define('GPWD', 'smbsupport'); // gmail password
define('HOST', 'smtp.gmail.com'); 
define('PORT', '465'); */

/* $from_name="pooja supe";
$from="From:".GUSER;
require("../mail/class.phpmailer.php"); */

if($_SESSION['CgId']!='')
{
    $sel_college=$_SESSION['CgId']; // For College Login...
}

$ShowStudListFunc='ajax_combo3("AdmsnCancelReqSave.php","#AdmsnCanclFrm","#DivCollege","",".body_overlay","Course1")';
if($_SESSION['CgId']!="")
{
    $ShowStudListFunc='ajax_combo3("AdmsnCancelReqSave.php","#AdmsnCanclFrm","#DivBranch","",".body_overlay","Course2")';
}

?><script>$(".abc").hide();</script><?

if($_REQUEST['spcl_value']=='Session')
{
    $ValidArray=['sel_faculty','sel_course','sel_college','sel_branch','EmId'];
	foreach($ValidArray as $HtmlEle)
	{
		?><script>$("#<? echo $HtmlEle;?>").val("");</script><?
	}
    select_faculty("","1","","","form-control input-sm",$disabled,'ajax_combo3("AdmsnCancelReqSave.php","#AdmsnCanclFrm","#DivCourse","",".body_overlay","Faculty")');
}
elseif($_REQUEST['spcl_value']=='Faculty')
{
    $ValidArray=['sel_course','sel_college','sel_branch','EmId'];
	foreach($ValidArray as $HtmlEle)
	{
		?><script>$("#<? echo $HtmlEle;?>").val("");</script><?
	}
    select_course("","1","0","","form-control input-sm",$disabled,$ShowStudListFunc);
}
elseif($_REQUEST['spcl_value']=='Course1')
{
    $ValidArray=['sel_college','sel_branch','EmId'];
	foreach($ValidArray as $HtmlEle)
	{
		?><script>$("#<? echo $HtmlEle;?>").val("");</script><?
    }
    if(COLLEGE_MASTER_MODE=='HELATH_SCIENCE')
    {
        $condition=" where CfFcId='$sel_faculty' and CgId In (select CfCgId from ". TABLE_COCOLLEGES ." where CfCoId='$sel_course')";
    }
    elseif(COLLEGE_MASTER_MODE=='TECHNICAL')
    {
        $condition=" where CfFcId like '%|$sel_faculty|%' and CgId In (select CfCgId from ". TABLE_COCOLLEGES ." where CfCoId='$sel_course')";
    }
    select_college("1","","","form-control input-sm",$disabled," $condition ","",'ajax_combo3("AdmsnCancelReqSave.php","#AdmsnCanclFrm","#DivBranch","",".body_overlay","Course2")');
}
elseif($_REQUEST['spcl_value']=='Course2')
{
    $ValidArray=['sel_branch','EmId'];
	foreach($ValidArray as $HtmlEle)
	{
		?><script>$("#<? echo $HtmlEle;?>").val("");</script><?
	}
    select_branch("1","0","","form-control input-sm",$disabled,'','ajax_combo3("AdmsnCancelReqSave.php","#AdmsnCanclFrm","#DivExam","",".body_overlay","Branch")');
}
elseif($_REQUEST['spcl_value']=='Branch')
{
    $ValidArray=['EmId'];
	foreach($ValidArray as $HtmlEle)
	{
		?><script>$("#<? echo $HtmlEle;?>").val("");</script><?
	}
    select_exam("1","0","","form-control input-sm",$disabled,'','ajax_combo3("AdmsnCancelReqSave.php","#AdmsnCanclFrm","#StudentList","",".body_overlay","Exam")'); 
}
elseif($_REQUEST['spcl_value']=='Exam')
{	
    /* if ($EmId!='') 
    { */
        ?><script>$(".abc").show();</script><?
        include("AdmsnCancelReqTbl.php");
   // }
}
elseif($_REQUEST['spcl_value']=='SaveFile' )
{
    /* if(STU_INTIMATE_ADM_CNCL=='True')
    {
        echo "send"; 
    }
    else
    {
        echo "send2"; 
    } */
    $ValidArray=["AdmCancReason"];
    foreach($ValidArray as $Element)
    {
        if($$Element=='')
        {
            new_alert('fa fa-warning', 'WARNING', 'Please Select / Enter All Fields...!', 'Red', 'close','','','',$Element);
            exit();
        }
    } 


	$UsrRoleAutoId=get_val("select id from RoleMaster where role_id='$UsrRoleId' and role_type='LOGIN' limit 1","id");
    $CtWrkFlwId=get_val("select WrkFlwPId from CtWrkFlwProcess where WrkFlwRole='$UsrRoleAutoId' and WrkFlwId='5' limit 1","WrkFlwPId"); 
    if($_SESSION['uniq_id']!='') 
    {
        $CtWrkFlwId=$CtWrkFlwId+1;
    }
    $BtnSave="AdmsnCancelReq.php?sel_session=$BatchNo&sel_faculty=$sel_faculty&sel_course=$sel_course&sel_college=$sel_college&sel_branch=$sel_branch&EmId=$EmId"; 
    
    if($uniq_id!='')
    {
        $path="../uploads/".$uniq_id;

        if(!file_exists($path))
        {
            mkdir($path,0777);
        }
        $AdmCncleFile=$_FILES['AdmCancFile']['name'];
        if($AdmCncleFile!="")
        {
           $RandNo= rand();
            $ext=pathinfo($AdmCncleFile, PATHINFO_EXTENSION);
            if($ext!='')
            {
                 $FileName="AdmCncl_".$uniq_id."_".$RandNo.".".$ext;
            }
            else
            {
                $FileName='';
            }
            $FileName_Final="../uploads/".$uniq_id."/".$FileName;
            move_uploaded_file($_FILES['AdmCancFile']['tmp_name'], $FileName_Final);

            $AdmCncleFilenew=$FileName;
        }
        else
        {
            $StudAdmCnclFile=get_val("select AdmCancFile from AdmCancRequest where AdmCancUniqId='$uniq_id' limit 1","AdmCancFile");
            if($StudAdmCnclFile=="")
			{
				new_alert('fa fa-warning', 'WARNING', 'Please Upload Doc..!', 'Red', 'close','','','','AdmCancFile');
            	exit();
			}
        }
    }

    $ChkDup=get_val("select AdmCancId from AdmCancRequest where AdmCancRgNo='$RgNo' and AdmCancUniqId='$uniq_id' and AdmCancStat='1'","AdmCancId");
    if($ChkDup!='')
    {
        new_alert('fa fa-warning', 'WARNING', 'Duplicate Entry...!', 'Red', 'close',$BtnSave,'','','');
        exit();
    }
    else
    {
        
         $InsAdmCncl="INSERT INTO `AdmCancRequest`(`AdmCancId`, `AdmCancFormNo`, `AdmCancUniqId`, `AdmCancRgNo`, `AdmCancSnNo`, `AdmCancEmId`, `AdmCancCgId`, `AdmCancReason`, `AdmCancFile`, `AdmCancDate`, `AdmCancStat`, `AdmCancRmk`, `EntryBy`, `EntryStat`, `EntryTime`) VALUES ('','$FormNo','$uniq_id','$RgNo','$BatchNo','$EmId','$sel_college','$AdmCancReason','$AdmCncleFilenew','$TimeStamp','1','','$login_id','$CtWrkFlwId','$TimeStamp')"; 
        $ResAdmCncl=fexecute($InsAdmCncl);
        if($ResAdmCncl)
        {
            if(STU_INTIMATE_ADM_CNCL=='True')
            {
                $TextMessage=rawurlencode("Dear Candidate, You Have Successfully Requested For Admission Cancellation From : ". MSG_SENDER .".");
                $StuEMail = $EMail;
                $EMAIL_SENDER ='smb.exxon@gmail.com';
                $Subject='Admission Cancellation Request';

                $Message=
                "Dear Candidate,

                Greetings From ". UNIVERSITY_TITLE .".
                You Have Successfully Requested For Admission Cancellation.

                From,
                ". EMAIL_SENDER .".";
                
                EMAIL_MSG($StuEMail,$EMAIL_SENDER,MSG_SENDER,$Subject,$Message,$Path,$FileName);
                TEXT_MSG($Mobile, $TextMessage);
            
            }

            new_alert('fa fa-success', 'Success', 'Admission Cancellation Request Sent Successfully...!', 'Green', 'close',$BtnSave,'','','');
            exit();
        }
        else
        {
            new_alert('fa fa-warning', 'WARNING', 'Unable To Sent Admission Cancellation Request...!', 'Red', 'close',$BtnSave,'','','');
            exit();
        }
    }
}
elseif($_REQUEST['spcl_value']=='CancelReq')
{
    $del_id=$_REQUEST['del_id'];
    $DltReq="update AdmCancRequest set AdmCancStat='0' where AdmCancId='$del_id'";
    $ResDlt=fexecute($DltReq);
  
    $SqlIcr="select * from icrregnforms where uniq_id in (select AdmCancUniqId from AdmCancRequest  where AdmCancId='$del_id')";
    $ResIcr=fexecute($SqlIcr);
    $GetResult=farray_fetch($ResIcr);
    extract($GetResult);
    $CfBrId=get_val("select CfBrId from branch where branch_code='$Branch' and CfCoId='$CfCoId'","CfBrId");
    $BtnSave="AdmsnCancelReq.php?sel_session=$BatchNo&sel_faculty=$CfFcId&sel_course=$CfCoId&sel_college=$CgId&sel_branch=$CfBrId&EmId=$EmId"; 
    if($ResDlt)
    {
        if(STU_INTIMATE_ADM_CNCL=='True')
        {
            $TextMessage=rawurlencode("Dear Candidate, Your Request For Admission Cancellation has been cancelled Successfully From : ". MSG_SENDER .".");

                $StuEMail = $EMail;
                $EMAIL_SENDER ='smb.exxon@gmail.com';
                $Subject='Admission Cancellation Request';

                $Message=
                "Dear Candidate,

                Greetings From ". UNIVERSITY_TITLE .".
                Your Request For Admission Cancellation has been cancelled Successfully.

                From,
                ". EMAIL_SENDER .".";
                
                EMAIL_MSG($StuEMail,$EMAIL_SENDER,MSG_SENDER,$Subject,$Message,$Path,$FileName);
                TEXT_MSG($Mobile, $TextMessage);
        }
        new_alert('fa fa-success', 'Success', 'Request Cancelled Successfully...!', 'Green', 'close',$BtnSave,'','','');
        exit();
    }
    else 
    { 
        new_alert('fa fa-warning', 'WARNING', 'Unable To Cancel Request...!', 'Red', 'close',$BtnSave,'','','');
        exit();
    }
}
elseif($_REQUEST['spcl_value']=='TextPrn')
{
    /* if($myInput!='')
    {
        echo "serch";
    }
    elseif($myInput=='')
    {
        echo "tbl";
    } */
    ?><script>ajax_combo3("AdmsnCancelReqSave.php", "#AdmsnCanclFrm","#StudentList","", ".body_overlay", "Exam");</script><?
}
/* elseif($_REQUEST['spcl_value']=='SearchPrn')
{
   
} */
?>