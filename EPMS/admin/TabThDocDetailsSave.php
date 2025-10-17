<?
session_start();
$login_id=$_SESSION['login_id'];
$sturoleid=$_SESSION['sturoleid'];
require_once("../shared/shared_files.php");
extract($_POST);
$spcl_value=$_GET['spcl_value'];
date_default_timezone_set('Asia/Kolkata');
$date=date('Y-m-d h:i:s');
// $StuId=get_val("select StuId from ".TABLE_THESIS."   where EfId='$EfId'","StuId");
$SqlTH="select * from ".TABLE_THESIS."  where AfId='$AfId'";
$ResTH=fexecute($SqlTH);
$DataTH=farray_fetch($ResTH);
extract($DataTH);
$AfIds=base64_encode($AfId);
$loc="ApplyThesisForm.php?stage=tabs3&A=$AfIds";

//validation of session calendar for documents//
if(SESSION_CALENDAR=="True")
{
	//$sql="select ExmId,SnSrNo,EfEmId from ExamForms   where EfId='$EfId'  and EfRollNo!='' and EfPayStat='E' ";
	$sql="select ExmId,SnSrNo,EmId from CtAdmsnForm   where AfId='$AfId' ";
	$res=fexecute($sql);
	$count=0;
	while($data=farray_fetch($res))
	{
		extract($data);
	}
	$SnDtType=DataEntryStat($ExmId, $EmId, $sel_doc, $CurrentDate, $ExtraParam, "1", "Exam Form Filling Date Is Closed...!");
	if($SnDtType=="")
	{
		?><script>
			$("#savediv").hide();
		</script><?
		$msg="Session is Closed...!";
		?><div class="col-md-12" style="color:red;font-size:15px;margin-left: 70px;margin-top: -11%;">
			<? echo $msg; ?><br>
			<? echo $msg1; ?><br>
		</div><?
	}
	else
	{
		?><script>
			$("#savediv").show();
		</script><?
	}
}



if($_REQUEST['spcl_value']=='Div_response')
	{
		?><script>$("#btn_save").val("Save");
		$('#btn_save').attr('onclick','return ajax_combo3("TabThDocDetailsSave.php","#FormTabMenu","#DivResponse","",".body_overlay","SaveDocDetails");');
		</script><?
		 exit();
	}
	
	
	if($_REQUEST['spcl_value']=='SaveDocDetails')
	{
       
		if($StuId!='')
		{
				$path="../uploads/Thesis/".$StuId;
				if(!file_exists($path))
				{
					mkdir($path,0777);
				}
		}
		if($doc!=='')
		{
			$TcFilePath="../uploads/Thesis/".$StuId;

			if(!file_exists($TcFilePath))
			{
				mkdir($TcFilePath,0777,true);
			}

			$DocTcCertFilePath=$_FILES['doc']['tmp_name'];
			if($DocTcCertFilePath=='')
			{
				new_alert('fa fa-warning', 'WARNING', 'Please Upload Document..!', 'Red', 'close','','','','doc');
				exit();
			}

			unset($allowed_image_extension);
			$allowed_image_extension = array("pdf");
			$ArrAllowedFile = array("application/pdf");
			$AlertAllowedImages=implode(',', $allowed_image_extension);

			$MimeTypeDoc = ChkFileExt($DocTcCertFilePath,$ArrAllowedFile);
			if ($MimeTypeDoc != '1' ) 
			{
				new_alert('fa fa-warning', 'WARNING', 'Invalid File, Only '.$AlertAllowedImages.' File Formats Are Allowed...!', 'Red', 'close','','','','');
				exit();
			}

			$DocTcCertFile=$_FILES['doc']['name'];
			if($DocTcCertFile!="")
			{
				$ext=pathinfo($DocTcCertFile, PATHINFO_EXTENSION);
				if($ext!='')
				{
					$FileName=$sel_doc."_".$StuId.".".$ext;
					$FileName_Path=$TcFilePath."/".$FileName;
					move_uploaded_file($_FILES['doc']['tmp_name'], $FileName_Path);
				}
				else
				{
					$FileName='';
				}
				$StuFileName=$FileName;
			}
			// else
			// {
			// 		new_alert('fa fa-warning', 'WARNING', 'Please Upload Document..!', 'Red', 'close','','','','doc');
			// 	exit();
			// }
		}
		
		// Validation Starts...
		$ValidArray=['sel_doc'];
	   
		
		foreach($ValidArray as $HtmlEle)
		{
			if($$HtmlEle=='')
			{	
						?>
						<script>
						ajax_combo3("TabThDocDetailsSave.php","#FormTabMenu","#DivResponse","",".body_overlay","DivResponse");
						</script>
						<?
				new_alert('fa fa-warning', 'WARNING', 'Please Select / Enter All Fields...!', 'Red', 'close','','','',$HtmlEle); exit();
			}
		}

		//to check whether document is already uploaded or not//
		$chkdoc=get_val("select StuFileDocId from ".TABLE_DOCUPLOAD." where StuId='$StuId' and StuFileDocId='$sel_doc' limit 1","StuFileDocId");
		if($chkdoc==0)
		{
			$SqlDocDetails="INSERT INTO ".TABLE_DOCUPLOAD." ( `StuId`,`StuFileDocId`,`RgNo`,`AfId`,`EfId`,`EmId`,`StuFileName`,`StuFileDesc`,`EntryStat`, `EntryTime`) VALUES ('$StuId','$sel_doc','$RgNo','$AfId','$EfId','$EmId','$StuFileName','$StuFileDesc','1','$date')";
			$ResDocumentsDetails=fexecute($SqlDocDetails);
		}
		else
		{
			$docname=get_val("select docName from ".TABLE_DOCUMENT." where DocId='$sel_doc' limit 1","docName");
			new_alert('fa fa-warning', 'Warning', 'Already The Document For '.$docname.' Is Uploaded', 'Red', 'close','','','','');
			exit();
		}
		
		
		$SuccessMessage="Documents Details Saved Successfully...!";
		$FailureMessage="Unable To Save Documents  Details...!";
						
		if($ResDocumentsDetails)
		{
           new_alert('fa fa-check', 'Success', $SuccessMessage, 'Green', 'close',$loc,'','','');
			exit();
		}
		else
		{
			new_alert('fa fa-warning', 'Warning', $FailureMessage, 'Red', 'close',$loc,'','','');
			exit();
		}
	}
    if($_REQUEST['spcl_value']=='delete_state')
    {
        $del_id=$_REQUEST['del_id'];
        $SqlDelDoc="DELETE FROM ".TABLE_DOCUPLOAD." WHERE Id='$del_id'";
        $StuFileName=get_val("select StuFileName from ".TABLE_DOCUPLOAD." where StuId='$StuId' and Id='$del_id' limit 1","StuFileName");
        $ResSqlDelDoc=fexecute($SqlDelDoc);
        if($ResSqlDelDoc)
        {
            //to delete file from folder
            $url="../uploads/Thesis/".$StuId."/".$StuFileName;
            unlink($url);
            new_alert('fa fa-check', 'Success', 'Record Deleted Successfully', 'Green', 'close',$loc,'','','');
            exit();
        }
        else
        {
            new_alert('fa fa-warning', 'Warning', 'Please try again..!', 'Red', 'close',$loc,'','','');
            exit();
        }
    }

?>
 
 