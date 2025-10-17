<?
require_once("../shared/shared_files.php");
extract($_POST);
$StuId=$_REQUEST['StuId'];
$role_id=$_SESSION['UsrRoleId'];
date_default_timezone_set('Asia/Kolkata');
$date=date('Y-m-d h:i:sa');
$SqlTH="select * from ".TABLE_THESIS." where StuId='$StuId'";
$ResTH=fexecute($SqlTH);
$DataTH=farray_fetch($ResTH);
extract($DataTH);

if($_REQUEST['spcl_value']=='SaveStuDetails')
{
	foreach($DocId as $key => $value)
	{
		if(!in_array($value,$disstatus))
		{
			$test=$_REQUEST['chk_approve_'.$value];
			$coll=$_REQUEST['chk_remarks'.$value];
			
			//if(the document is unapprove then mail will be send)
			if($test=='N' && $coll=='')
			{
				new_alert('fa fa-warning', 'WARNING', 'Please Added Comments...!', 'Red', 'close','','','',$HtmlEle); 
				exit();
			}
			//to insert record of research login//
			if(isset($_SESSION['login_id'])){ $login_id=$_SESSION['login_id']; }
            $TeacherId=get_val("select TeacherId from ".TABLE_TPROFILE." where  LoginId='$login_id' ","TeacherId");
			//echo "select count(*) as cnt from ".TABLE_THESIS_RESULTS." where ThesisId='$StuId' and DocId='$value' and App_Stat='Y' and EntryStat='1'";
			$cnt=get_val("select count(*) as cnt from ".TABLE_THESIS_RESULTS." where ThesisId='$StuId' and DocId='$value' and App_Stat!='Y' and EntryStat='1'","cnt");
			
			if($cnt=='1')
			{
				$SqlUpd="UPDATE `".TABLE_THESIS_RESULTS."` SET `Comments`='$coll',`App_Stat`='$test' WHERE ThesisId='$StuId' and AfId='$AfId' and EmId='$EmId' and DocId='$value' and `Role_Id`='$role_id' and EntryStat='1'";
				$ResSqlUpd=fexecute($SqlUpd);
				
			}
			elseif($test!='')
			{
				$SqlIns="INSERT INTO `".TABLE_THESIS_RESULTS."`( `ThesisId`, `TeacherId`,`RgNo`,`AfId`,`EfId`,`EmId`,`DocId`,`Comments`,`App_Stat`,`WorkFlowId`,`Role_Id` ,`EntryStat`, `EntryTime`) VALUES ('$StuId','$TeacherId','$RgNo','$AfId','$EfId','$EmId','$value','$coll','$test','5','$role_id','1','$date') ";
				$ResSqlIns=fexecute($SqlIns);
			}
			
			if($test=='Y')
			{
				$app="chk_approve_".$value;
				$rem="chk_remarks".$value;
				?><script>
				$("#<?echo $app;?>").prop("disabled",true);	
				$("#<?echo $rem;?>").prop("disabled",true);	
				</script><?
			}
		}
	}
	
		if($ResSqlIns || $ResSqlUpd)
		{
			//if(all record of document are approve then flag is updated has R of app_stat in thesis_info table)//
			$Main_count=get_val("SELECT count(*)cnts from ".TABLE_DOCUPLOAD." where  EntryStat='1' and StuId='$StuId' and StuFileDocId!='31' ","cnts");
			$appstat=get_val("select count(*) as cnt from ".TABLE_THESIS_RESULTS." where EntryStat='1' and App_Stat='Y'  and ThesisId='$StuId' and Role_Id='$role_id'","cnt");
			if($appstat == $Main_count)
			{
				$SqlInfoUpdate="Update " . TABLE_THESIS . " set `App_Stat`='R',App_Id='$login_id',App_Date='$date' where StuId='$StuId' and EfId='$EfId' and EmId='$EmId'";
				$ResSqlInfoUpdate=fexecute($SqlInfoUpdate);
				
				?><script>
				$("#app_stat").attr("disabled",true);	
				$("#BtnSave").attr("disabled",true);
				// ajax_combo3("StudDetailViewSave.php",	"#StuDetail","#ShowTbl","",".body_overlay","Div_response");
				</script><?
			}
			else
			{
				?><script>
				$("#app_stat").attr("disabled",true);
				// ajax_combo3("StudDetailViewSave.php",	"#StuDetail","#ShowTbl","",".body_overlay","Div_response");
				</script><?
			} 
			 
			 //Mail shot for students//
			$ftchr_email=get_val("SELECT EMail from icrregnforms  where RgNo='$RgNo'","EMail");
			$RecipientEmail=$ftchr_email;
			$SenderEmail=EMAIL_USERNAME;
			$SenderName=EMAIL_SENDER;
			$Subject="Researcher Remarks";
			$Message=
				"Dear Student,
				<br>
				Researcher has been updated remark to check login in application.
				<br>
				From,
				". EMAIL_SENDER .".";
			//Function To Send Email...
			EMAIL_MSG($RecipientEmail,$SenderEmail,$SenderName,$Subject,$Message,$Path,$FileName); 
				
			
			//mail shot for guide when researcher give remarks//
			$SqlICC="select Name,Father,Mother,CoCode,Branch from ".TABLE_ICRREGN." where RgNo='$RgNo' ";
			$ResSqlICC=fexecute($SqlICC);
			$DataResSqlICC=farray_fetch($ResSqlICC);
			extract($DataResSqlICC);
			
			// $SqlThesis="select CfCoId,CfBrId from ".TABLE_THESIS." where StuId='$StuId' ";
			// $ResSqlThesis=fexecute($SqlThesis);
			// $DataResSqlThesis=farray_fetch($ResSqlThesis);
			// extract($DataResSqlThesis);
			
			$SqlThesisDet="select Comments,DocId,	App_Stat from ".TABLE_THESIS_RESULTS." where ThesisId='$StuId' and EntryStat='1'";
			$ResSqlThesisDet=fexecute($SqlThesisDet);
			unset($Comments);
			while($DataSqlThesisDet=farray_fetch($ResSqlThesisDet))
			{
				extract($DataSqlThesisDet);
				$DocName[]=get_val("select DocName from ".TABLE_DOCUMENT." where DocId='$DocId'","DocName");
				$Com[]=$Comments;
				$status[]=$App_Stat;
			}
		
			foreach($DocName as $key => $val)
			{
				if($status[$key]=='Y'){$Stat="Approved";}elseif($status[$key]=='N'){$Stat="Unapproved";}
				if($Com[$key]!=''){$$Com[$key]=$Com[$key];}elseif($Com[$key]==''){$Com[$key]="NA";}
				
				$main[]= "<br> <b>Document Name : </b>".$val." <b> Comment : </b>".$Com[$key]." <b> Status : </b>".$Stat;
			}
			$MainRemarks=implode(" ",$main);
			
			
			$Coursename=get_val("select CoName from ".TABLE_COURSES." where CoCode='$CoCode' limit 1","CoName");
			$Branchname=get_val("select branch_name from ".TABLE_BRANCH." where course_code='$CoCode' limit 1","branch_name");
			$Guide=get_val("SELECT TeacherId from " . TABLE_THESIS . "   where StuId='$StuId' limit 1","TeacherId");
			$ftchr_emails=get_val("SELECT  EmailId from ".TABLE_TPROFILE."  where TeacherId='$Guide'","EmailId");
			$RecipientEmails=$ftchr_emails;
			$SenderEmails=EMAIL_USERNAME;
			$SenderNames=EMAIL_SENDER;
			$Subjects="Researcher Remarks";
			$Messages=
			"Dear Sir,
			<br>
			Research remark notification
			<br><br>
			<b>Student Name:- </b>".$Name."
			<br>
			<b>Course Name :-</b>".$Coursename."
			<br>
			<b>Branch Name :- </b>".$Branchname."
			<br>
			<b>Remark :-</b>
			<br>
			".$MainRemarks."
			<br>
			From,
			". EMAIL_SENDER .".";
			//Function To Send Email...
			EMAIL_MSG($RecipientEmails,$SenderEmails,$SenderNames,$Subjects,$Messages,$Paths,$FileNames);
			
			
			new_alert('fa fa-check', 'SUCCESS', 'Students Details Saved Successfully...!', 'Green', 'close');
			exit();
		}
		elseif($test=='' )
		{
			new_alert('fa fa-warning', 'WARNING', 'Please select Status', 'Red', 'close');
			exit();
			
		}	
}
?>