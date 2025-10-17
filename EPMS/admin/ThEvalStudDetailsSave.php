<?
require_once("../shared/shared_files.php");
extract($_POST);
$StuId=$_REQUEST['StuId'];
$Id=$_REQUEST['Id'];
$TeacherId= $_SESSION['TeacherId'];
$TId= $_SESSION['TId'];
if(isset($_SESSION['CgId'])){ $CgId=$_SESSION['CgId']; }
if(isset($_SESSION['CfFcId'])){ $CfFcId=$_SESSION['CfFcId']; }
if(isset($_SESSION['login_id'])){ $login_id=$_SESSION['login_id']; }

if($_REQUEST['spcl_value']=='SaveThEvalStudDetails')
{
    foreach ($StuId as $key => $value) 
	{
		$code=$_POST['chk_approve_'.$value];
        if($code!='')
        {
            $AfId=get_val("select AfId from ".TABLE_THESIS." where StuId='$value' limit 1","AfId");
           // $EmId=get_val("select EmId from ".TABLE_THESIS." where StuId='$value' limit 1","EmId");
            if($code=="N"){$condi=",`EntryStat`='0'";}elseif($code!="N"){$condi="";}
           // $sqlupd="UPDATE ".TABLE_THESIS_DETAILS." SET `Assign_Stat`='$code' $condi WHERE `ThesisId`='$value'  and AfId='$AfId' and EmId='$EmId' and TId='$TId' and TeacherId='$TeacherId'";
            $sqlupd="UPDATE ".TABLE_THESIS_DETAILS." SET `Assign_Stat`='$code' $condi WHERE `ThesisId`='$value'  and AfId='$AfId'  and TId='$TId' and TeacherId='$TeacherId'";
            $ressqlupd=fexecute($sqlupd);
            if($code=="N")
            {
                //$ftchr_email=get_val("SELECT EmailId from teacherprofile  where TeacherId='$value'","EmailId");
                $ftchr_email=get_val("SELECT EMail from icrregnforms  where StuId='$value'","EMail");
                //$ftchr_email="pooja.t@smbgroup.co.in";
                $RecipientEmail=$ftchr_email;
                $SenderEmail=EMAIL_USERNAME;
                $SenderName=EMAIL_SENDER;
                
                if($TechType=="G")
                {
                    $Subject="Guide Rejection";
                    $Message=
                    "Dear user,
                    
                    The Guide has Rejected the particular students from ". UNIVERSITY_TITLE .".
                    Thank you  .
                    
                    From,
                    ". EMAIL_SENDER .".";
                }
                elseif($TechType!="G")
                {
                    $Subject="Rejected Topic";
                    $Message=
                    "Dear user,
                    Your topic has been rejected by  evaluator  from ". UNIVERSITY_TITLE .".
                    Thank you  .
                    
                    From,
                    ". EMAIL_SENDER .".";
                }
                //Function To Send Email...
                EMAIL_MSG($RecipientEmail,$SenderEmail,$SenderName,$Subject,$Message,$Path,$FileName);
            }
        }
        $SuccessMessage="Students Approved Successfully...!";
		$FailureMessage="Unable To Approve Students...!";
        $loc="THEvalStudDetails.php";
    }
    if($ressqlupd)
	{
		?>
        <!-- <script>
            ajax_combo3("ThEvalStudDetailsSave.php","#ThEvalStudDetails","#StudentList","",".body_overlay","ShowTbl");
        </script> -->
        <?
		new_alert('fa fa-check', 'Success', $SuccessMessage, 'Green', 'close',$loc,'','','');
		exit();
	}
	else
	{
		 new_alert('fa fa-warning', 'Warning', $FailureMessage, 'Red', 'close','','','','');
			exit();
	}
}

if($_REQUEST['spcl_value']=='SaveFinalSub')
{
    foreach ($StuId as $key => $value) 
	{
        $AfId=get_val("select AfId from ".TABLE_THESIS." where StuId='$value' limit 1","AfId");
        //$EmId=get_val("select EmId from ".TABLE_THESIS." where StuId='$value' limit 1","EmId");
        //$SqlUpdThesisDet="UPDATE ".TABLE_THESIS_DETAILS." SET `FinalApprove`='1' $condi WHERE Id='$Id' and `ThesisId`='$value'  and AfId='$AfId' and EmId='$EmId' and TId='$TId' and TeacherId='$TeacherId'";
        $SqlUpdThesisDet="UPDATE ".TABLE_THESIS_DETAILS." SET `FinalApprove`='1' $condi WHERE Id='$Id' and `ThesisId`='$value'  and AfId='$AfId' and TId='$TId' and TeacherId='$TeacherId'";
        $ResSqlUpdThesisDet=fexecute($SqlUpdThesisDet);

        //ASSIGN_EVAL (it is defined in table_config for evalutor count)
        //$Main_count=get_val("SELECT count(*)cnts from ".TABLE_THESIS_DETAILS." where FinalApprove='1' and  EntryStat='1' and ThesisId='$value' and AfId='$AfId' and EmId='$EmId' ","cnts");
        $Main_count=get_val("SELECT count(*)cnts from ".TABLE_THESIS_DETAILS." where FinalApprove='1' and  EntryStat='1' and ThesisId='$value' and AfId='$AfId' ","cnts");
        if($Main_count == ASSIGN_EVAL) 
        {
            $SqlUpdCtAdmsn="UPDATE CtAdmsnForm  SET  `ThesisStat`='1' $condi WHERE AfId='$AfId' ";
            $ResSqlUpdCtAdmsn=fexecute($SqlUpdCtAdmsn);
        }
        $SuccessMessages="Students FinalLy Approve  Successfully...!";
		$FailureMessages="Unable To  Finally Approve Students...!";
        $loc="THEvalStudDetails.php";
    }
    
    if($ResSqlUpdThesisDet || $ResSqlUpdCtAdmsn)
	{
        ?>
        <script>
            ajax_combo3("ThEvalStudDetailsSave.php","#ThEvalStudDetails","#StudentList","",".body_overlay","ShowTbl");
        </script>
        <?
		new_alert('fa fa-check', 'Success', $SuccessMessages, 'Green', 'close',$loc,'','','');
        exit();
	}
	else
	{
		 new_alert('fa fa-warning', 'Warning', $FailureMessages, 'Red', 'close','','','','');
			exit();
	}
}

?>