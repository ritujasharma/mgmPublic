<?
require_once("../shared/shared_files.php");
date_default_timezone_set('Asia/Kolkata');
$TimeStamp=date('d-m-Y h:i:s A');
$curtdate=date('d/m/Y');

extract($_POST);
$del_id=$_REQUEST['del_id'];

$CgId=$_SESSION['CgId'];
$CfFcId=$_SESSION['CfFcId'];
$login_id=$_SESSION['login_id'];

$sturoleid=$_SESSION['sturoleid'];
$UniqId=$_SESSION['uniq_id'];
$RgNo=$_SESSION['RgNo'];

if($_REQUEST['spcl_value']=='UploadDocument')
{
	//$ValidArray=["MultiDocFile","MultiDocName"];
	foreach($ValidArray as $Element)
    {
        if($$Element=='')
        {
            new_alert('fa fa-warning', 'WARNING', 'Please Select / Enter All Fields...!', 'Red', 'close','','','',$Element);
            exit();
        }
    }
	if ($MasterType=='TCLC') 
	{
		if ($UniqId!='') 
	    {
	        $path="../uploads/TcLcUploads/".$UniqId;
	        if(!file_exists($path))
	        {
	            mkdir($path,0777);
	        }
	        $DocProfile=$_FILES['MultiDocFile']['name'];

	        if($DocProfile!="")
	        {
	            $ext=pathinfo($DocProfile, PATHINFO_EXTENSION);
	            if($ext!='')
	            {
	               $FileName="TcLc_".strtotime($CurrentTime).".".$ext;
	            }
	            else
	            {
	                $FileName='';
	            }
	            $FileName_Final= $path."/".$FileName;
	            move_uploaded_file($_FILES['MultiDocFile']['tmp_name'], $FileName_Final);

	            $MultiDocFile=$FileName;
	            
	           	$InsTcLcDoc="INSERT INTO `TcLcDocs`(`TcLcId`, `StuUniqId`, `StuRgNo`, `TcLcDocFile`, `TcLcDocName`, `TcLcDocStat`, `EntryStat`, `EntryBy`, `EntryTime`) VALUES ('$MasterId','$UniqId','$RgNo','$MultiDocFile','$MultiDocName','1','E','$login_id','$CurrentTime')";
	            $ResTcLcDoc=fexecute($InsTcLcDoc);

	            if ($ResTcLcDoc) 
	            {
	            	$ArrBlank=["MultiDocFile","MultiDocName"];
				    foreach($ArrBlank as $Element)
				    {
				        ?><script>$("#<?echo $Element;?>").val("");</script><?
				    }
				    ?>
				        <script type="text/javascript">
				            ajax_combo3("UploadMultipleDocSave.php", "#UploadMultiDocsForm","#MultiDocList","", ".body_overlay", "ShowMultiDocList");
				        </script>
			        <?
	            	new_alert('fa fa-check', 'SUCCESS',' Document Uploaded Successfully...!', 'green', 'close','','','');
                	exit();
	            }
	            else
	            {
	            	new_alert('fa fa-warning', 'WARNING', 'Unable To Upload Document..!', 'Red', 'close','','','','MultiDocFile');
                	exit();	
	            }   
	        }
	        else
	        {
	            new_alert('fa fa-warning', 'WARNING', 'Please Upload Document..!', 'Red', 'close','','','','MultiDocFile');
	            exit();
	        }
	    }
	}
}
elseif($_REQUEST['spcl_value']=='DeleteSingleDoc')
{
    $DelTcLcDoc="update TcLcDocs set TcLcDocStat='0' where TcLcDocId='$del_id' limit 1";
    $ResDelTcLcDoc=fexecute($DelTcLcDoc);
    if($ResDelTcLcDoc)
    {
       	?>
	        <script type="text/javascript">
	            ajax_combo3("UploadMultipleDocSave.php", "#UploadMultiDocsForm","#MultiDocList","", ".body_overlay", "ShowMultiDocList");
	        </script>
        <?
        new_alert('fa fa-check', 'SUCCESS', 'Document Deleted Successfully...!', 'green', 'close','','','');
        exit();
    }
    else
    {
        new_alert('fa fa-warning', 'WARNING', 'Unable To Delete Document...!', 'Red', 'close','','','');
        exit();
    }
}
elseif($_REQUEST['spcl_value']=='ShowMultiDocList')
{	                
   	//if($MasterType=='TCLC')
    {
        ?><script>$(".abc").show();</script><?
        require('UploadMultipleDocTbl.php');  
    }  
}
?>