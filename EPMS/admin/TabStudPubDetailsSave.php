<?
require_once("../shared/shared_files.php");
extract($_POST);
$login_id=$_SESSION['login_id'];
$SpclId=$_REQUEST['del_id'];
$SpclValue=$_REQUEST['spcl_value'];

$ArrForSInjection=[$StuPubTitle,$StuPubJournal,$StuPubPlace,$StuPubYear,$StudPubId,$StuAdmMode];

$ArrForSInjectionMsg=['Title of the Paper / Book','Name of the / Journal / Publisher','Year of Publication','Hidden Element','Hidden Element'];

SqlInjectionChk($ArrForSInjection,$ArrForSInjectionMsg);
if($SpclValue=='SavePubDetails')
{
    // Validation Starts...
    $ValidArray=['StuPubTitle','StuPubJournal','StuPubPlace','StuPubYear'];//
    
    foreach($ValidArray as $HtmlEle)
    {
        if($$HtmlEle=='')
        {	
            new_alert('fa fa-warning', 'WARNING', 'Please Select / Enter All Fields...!', 'Red', 'close','','','',$HtmlEle);
            exit();
        }
    }
	
	$path="../uploads/".$StuUniqId;
	if(!file_exists($path))
	{
		mkdir($path,0777);
	}
	$DocStuPubFile=$_FILES['StuPubFile']['name'];
	$allowed_image_extension = array(
	        "pdf"
    	);

	$file_extension = pathinfo($_FILES["StuPubFile"]["name"], PATHINFO_EXTENSION);
	$file_extensionSign = pathinfo($_FILES["StuPubFile"]["name"], PATHINFO_EXTENSION);
    if (! in_array($file_extension, $allowed_image_extension) ) 
    {
    	new_alert('fa fa-warning', 'WARNING', 'Upload Valid File. Only PDF Allowed...!', 'Red', 'close','','','','');
        exit();
    }    // Validate image file size
    else if (($_FILES["StuPubFile"]["size"] > 104857600)) 
    {
        new_alert('fa fa-warning', 'WARNING', 'Please Upload Softcopy  Less Than 100 MB...!', 'Red', 'close','','','','');
        exit();
    }

	$Rand=rand(10,100);
	$FileName="PUB_".$StuUniqId."_".$Rand."_".$DocStuPubFile;
	$FileName_Final="../uploads/".$StuUniqId."/".$FileName;
	move_uploaded_file($_FILES['StuPubFile']['tmp_name'], $FileName_Final);

	$StuPubFile=$FileName;
    $SqlPublicationDetails="INSERT INTO `TabStuPubDetails`(`StuUniqId`, `StuRgNo`, `StuPubTitle`, `StuPubJournal`, `StuPubPlace`, `StuPubYear`, `StuPubFile`, `StuPubStat`, `EntryRemark`, `EntryStat`, `EntryBy`, `EntryTime`, `StuId`) VALUES ('$StuUniqId', '$StuRgNo', '$StuPubTitle', '$StuPubJournal', '$StuPubPlace', '$StuPubYear' , '$StuPubFile','1', '$EntryRemark', 'E', '$login_id', '$CurrentTime', '$HidStuId')";
    $ResPublicationDetails=fexecute($SqlPublicationDetails);
    $SuccessMessage="Student Publication Details Saved Successfully...!";
    $FailureMessage="Unable To Save Student Publication Details...!";
  
    
    if($ResPublicationDetails)
    {
    	$ValidArray=['StuPubTitle','StuPubJournal','StuPubPlace','StuPubYear','StuPubFile'];//
        if($SpclId==1)
        {
        	foreach($ValidArray as $HtmlEle)
		    {
		    	?><script type="text/javascript">$("#<? echo $HtmlEle; ?>").val(); </script> <?
		    }
            ?><script>
                ajax_combo3("TabStudRegFormSave.php","#FormTabMenu","#DivResponse","",".body_overlay",'<? echo $NextTabPubDets; ?>');
            </script><?
        }
        
	    foreach($ValidArray as $HtmlEle)
	    {
	    	?><script type="text/javascript">$("#<? echo $HtmlEle; ?>").val(""); </script> <?
	    }
        ?><script>
                ajax_combo3("TabStudPubDetailsSave.php","#FormTabMenu","#DivPubTbl","",".body_overlay",'ShowPubList');
            </script><?
        new_alert('fa fa-check', 'Success', $SuccessMessage, 'Green', 'close','','','','');
    	exit();
    }
    else
    {
        new_alert('fa fa-warning', 'Warning', $FailureMessage, 'Red', 'close','','','','');
        exit();
    }
}
if ($SpclValue=='ShowPubList') 
{
	 require("TabStudPubDetailsTbl.php");
}
if ($SpclValue=='DelPub') 
{
	$UpDatePub="UPDATE `TabStuPubDetails` SET `EntryStat`='0',`EntryBy`='$login_id',`EntryTime`='$CurrentTime' WHERE StudPubId='$SpclId'";
	$ResUpDatePub=fexecute($UpDatePub);
	if ($ResUpDatePub) 
	{
		?><script>
                ajax_combo3("TabStudPubDetailsSave.php","#FormTabMenu","#DivPubTbl","",".body_overlay",'ShowPubList');
            </script><?
        new_alert('fa fa-check', 'Success', 'Record Delete Successfully...!', 'Green', 'close','','','','');
    	exit();
	}
	else
	{
		new_alert('fa fa-warning', 'Warning', 'Failed To Delete Record..!', 'Red', 'close','','','','');
        exit();
	}
}
?>