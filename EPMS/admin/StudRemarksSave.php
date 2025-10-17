<?
require_once("../shared/shared_files.php");
extract($_POST);
$Id=$_REQUEST['Id'];
$StuId=$_REQUEST['StuId'];
$role_id=$_SESSION['UsrRoleId']; 
date_default_timezone_set('Asia/Kolkata');
$date=date('Y-m-d h:i:sa');
$ArrOfStuRgNo=$_SESSION['ArrOfStuRgNo'];
$SqlTH="select * from ".TABLE_THESIS." where RgNo IN ( '" . implode($ArrOfStuRgNo, "', '") . "' )";
$ResTH=fexecute($SqlTH);
$DataTH=farray_fetch($ResTH);
extract($DataTH);
$Role_Id=get_val("select Role_Id from ".TABLE_THESIS_RESULTS." where `Id`='$Id'","Role_Id");

if($_REQUEST['spcl_value']=='Div_response')
{
    
    ?><script>$("#BtnSave").val("Save");
    $('#BtnSave').attr('onclick','return ajax_combo3("StudRemarksSave.php","#StudRemarks","#DivResponse","",".body_overlay","SaveStuDetails");');
    </script><?
        exit();
}


if($_REQUEST['spcl_value']=='SaveStuDetails')
{
	$doc=$_REQUEST['doc'];
	$code=$_REQUEST['chk_remarks'.$Id];
	$DocId=get_val("select DocId from ".TABLE_THESIS_RESULTS." where `Id`='$Id'","DocId");
	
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

        $DocTcCertFile=$_FILES['doc_'.$Id]['name'];
		if($DocTcCertFile!="")
		{
			$ext=pathinfo($DocTcCertFile, PATHINFO_EXTENSION);
			if($ext!='')
			{
				$R=(rand(10,1000));
				if($DocId=="0"){$DocId='35';}else{$DocId=$DocId;}
				$FileName=$DocId."_".$StuId."_".$R.".".$ext;
				$FileName_Path=$TcFilePath."/".$FileName;
				move_uploaded_file($_FILES['doc_'.$Id]['tmp_name'], $FileName_Path);
			}
			else
			{
				$FileName='';
			}
			$StuFileName=$FileName;
			
			if($DocId!='0')
			{
				$sqlupd="UPDATE `".TABLE_DOCUPLOAD."` SET `EntryStat`='0' WHERE `StuFileDocId`='$DocId' and RgNo='$RgNo' and StuId='$StuId' and  AfId='$AfId' and EmId='$EmId'";
                $ressqlupd=fexecute($sqlupd);
				
				 $SqlDocDetails="INSERT INTO `".TABLE_DOCUPLOAD."`( `StuId`,`StuFileDocId`,`RgNo`,`AfId`,`EFId`,`EmId`,`StuFileName`,`EntryStat`, `EntryTime`) VALUES ('$StuId','$DocId','$RgNo','$AfId','$EfId','$EmId','$StuFileName','1','$date')";
				$ResDocumentsDetails=fexecute($SqlDocDetails);
			}
			elseif($DocId=='0' and $StuFileName!='')
			{
				$SqlDocDetails="INSERT INTO `".TABLE_DOCUPLOAD."`( `StuId`,`StuFileDocId`,`RgNo`,`AfId`,`EFId`,`EmId`, `StuFileName`,`EntryStat`, `EntryTime`) VALUES ('$StuId','35','$RgNo','$AfId','$EfId','$EmId','$StuFileName','1','$date')";
				$ResDocumentsDetails=fexecute($SqlDocDetails);
			}
		}
		elseif($$Role_Id!='R5' and $DocId!='' and  $DocTcCertFile!="")
		{
			$docname='doc_'.$Id;
			new_alert('fa fa-warning', 'WARNING', 'Please Upload Document..!', 'Red', 'close','','','',$docname);
			exit();
		}
    }

    if($Role_Id=="TH2" and $code!='')
	{
		if($StuFileName=='')
		{
			$sqlupd="UPDATE `".TABLE_THESIS_RESULTS."` SET `Stu_Comments`='$code' WHERE `Id`='$Id'  and RgNo='$RgNo' and  AfId='$AfId' and EmId='$EmId' and Role_Id='$Role_Id'";
			$ressqlupd=fexecute($sqlupd);
		}
		else
		{
			$sqlupd="UPDATE `".TABLE_THESIS_RESULTS."` SET `Stu_Comments`='$code',`EntryStat`='0' WHERE `Id`='$Id' and  ThesisId='$StuId' and Role_Id='$Role_Id'";
			$ressqlupd=fexecute($sqlupd);
			
			$TeacherId=get_val("select TeacherId from ".TABLE_THESIS_RESULTS." where`Id`='$Id' and  ThesisId='$StuId'","TeacherId");
			$SqlIns="INSERT INTO `".TABLE_THESIS_RESULTS."`( `ThesisId`, `TeacherId`,`RgNo`,`AfId`,`EfId`,`EmId`,`DocId`,`Stu_Comments`,`Role_Id`,`WorkFlowId`,`EntryStat`, `EntryTime`) VALUES ('$StuId','$TeacherId','$RgNo','$AfId','$EfId','$EmId','$DocId','$code','$Role_Id','5','1','$date') ";
			$ResSqlIns=fexecute($SqlIns);
		}
		
	}
	elseif($Role_Id=="R5" and $code!='')
	{
		/* if($StuFileName=='')
		{
			$sqlupd="UPDATE `".TABLE_THESIS_RESULTS."` SET `Stu_Comments`='$code',WorkFlowId='3' WHERE `Id`='$Id' and  ThesisId='$StuId' and Role_Id='$Role_Id'";
			$ressqlupd=fexecute($sqlupd);
		}
		else
		{ */
			$sqlupd="UPDATE `".TABLE_THESIS_RESULTS."` SET `Stu_Comments`='$code',`EntryStat`='0' WHERE `Id`='$Id' and  ThesisId='$StuId' and Role_Id='$Role_Id'";
			$ressqlupd=fexecute($sqlupd);
			
			$DocIds=get_val("select DocId from ".TABLE_THESIS_RESULTS." where`Id`='$Id' and  ThesisId='$StuId' ","DocId");
			if($DocId=='0'){$DocId='35';}elseif($DocId==''){$DocId='$DocIds';}
			$TeacherId=get_val("select TeacherId from ".TABLE_THESIS_RESULTS." where`Id`='$Id' and  ThesisId='$StuId'","TeacherId");
			$Comments=get_val("select Comments from ".TABLE_THESIS_RESULTS." where`Id`='$Id' and  ThesisId='$StuId' ","Comments");
			$SqlIns="INSERT INTO `".TABLE_THESIS_RESULTS."`( `ThesisId`, `TeacherId`,`RgNo`,`AfId`,`EfId`,`EmId`,`DocId`,`Comments`,`Stu_Comments`,`Role_Id`,`WorkFlowId`,`EntryStat`, `EntryTime`) VALUES ('$StuId','$TeacherId','$RgNo','$AfId','$EfId','$EmId',$DocId,'$Comments','$code','$Role_Id','3','1','$date') ";
			$ResSqlIns=fexecute($SqlIns);
		//}
	}
	
    $SuccessMessage="Reply Saved  Successfully...!";
	$FailureMessage="Unable To Reply ...!";
    $url="StudRemarks.php";
	if($ressqlupd || $ResDocumentsDetails)
	{
        new_alert('fa fa-check', 'Success', $SuccessMessage, 'Green', 'close',$url,'','','');
         exit();
    }
	else
	{
		 new_alert('fa fa-warning', 'Warning', $FailureMessage, 'Red', 'close',$url,'','','');
			exit();
	}
}
?>