<?
require_once("../shared/shared_files.php");
extract($_POST);
$login_id=$_SESSION['login_id'];
$SpclId=$_REQUEST['del_id'];
$SpclValue=$_REQUEST['spcl_value'];
$ArrForSInjection=[$StuExpDesignation,$StuExpOrgName,$StuExpSubject,$StuExpTot,$StudExpId,$StuAdmMode];

$ArrForSInjectionMsg=['Designation','Organization / College Name','Subjects Taken','Year and Month','Hidden Element','Hidden Element'];
SqlInjectionChk($ArrForSInjection,$ArrForSInjectionMsg);
if ($SpclValue=='TeachType') 
{
    if ($StuExpType=='2') 
    {
        ?>
        <script type="text/javascript">
            $('#StuExpDesignation').attr('readonly',true);
            $('#StuExpSubject').attr('readonly',false); 
        </script>
        <?
    }
    elseif ($StuExpType=='1') 
    {
        ?>
        <script type="text/javascript">
            $('#StuExpDesignation').attr('readonly',false);
            $('#StuExpSubject').attr('readonly',true);    
        </script>
        <?
    }else
    {
        ?>
        <script type="text/javascript">
            $('#StuExpDesignation').attr('readonly',false);
            $('#StuExpSubject').attr('readonly',false); 
           // $('#OrgClg label:eq(1)').text('Name of the College');
                
        </script>
        <?
    }
}
if ($SpclValue=='CountryExp') 
{
    $condition=" where CountryId='$StuExpCountry'";
    select_state("1","","","form-control input-sm",$disabled,$condition,'ajax_combo3("TabStudExpDetailsSave.php","#FormTabMenu","#DivDistrictExp","",".body_overlay","StateExp");',"StuExpState","0");
    $condition="";
}
if($SpclValue=='StateExp')
{
    select_district("0",$required,$size,"form-control input-sm",$disabled,"1",'',"1","StuExpDist","",$StuExpState,"0");
}

if ($SpclValue=='TotalDate') 
{
    $datetime1 = new DateTime($StuExpFromDate);
    $datetime2 = new DateTime($StuExpToDate);
    $interval = $datetime1->diff($datetime2);
 
    ?>
    <input type="text" name="StuExpTot" id="StuExpTot" class="form-control input-sm" value="<? echo $interval->format('%y Years %m Months');?>" readonly="">
    <?
}

if($SpclValue=='SaveExpDetails')
{
    // Validation Starts...
    $ValidArray=['StuExpType'];//,'StuExpOrgName','StuExpDesignation','StuExpFromDate','StuExpToDate','StuExpTot','StuExpCountry','StuExpState','StuExpDist','StuExpSubject','StuExpFile'
    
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
	$DocStuExpFile=$_FILES['StuExpFile']['name'];
    if (in_array('StuExpFile',$ValidArray)) 
    {
        
    	$allowed_image_extension = array(
    	        "pdf"
        	);

    	$file_extension = pathinfo($_FILES["StuExpFile"]["name"], PATHINFO_EXTENSION);
    	$file_extensionSign = pathinfo($_FILES["StuExpFile"]["name"], PATHINFO_EXTENSION);
        if (! in_array($file_extension, $allowed_image_extension) ) 
        {
        	new_alert('fa fa-warning', 'WARNING', 'Upload Valid File. Only PDF Allowed...!', 'Red', 'close','','','','');
            exit();
        }    // Validate image file size
        else if (($_FILES["StuExpFile"]["size"] > 104857600)) 
        {
            new_alert('fa fa-warning', 'WARNING', 'Please Upload Softcopy  Less Than 100 MB...!', 'Red', 'close','','','','');
            exit();
        }
    }
	$Rand=rand(10,100);
	$FileName="EXP_".$StuUniqId."_".$Rand."_".$DocStuExpFile;
	$FileName_Final="../uploads/".$StuUniqId."/".$FileName;
	move_uploaded_file($_FILES['StuExpFile']['tmp_name'], $FileName_Final);

	$StuExpFile=$FileName;
    $SqlExperienceDetails="INSERT INTO `TabStuExpDetails`(`StuUniqId`, `StuRgNo`, `StuExpType`, `StuExpOrgName`, `StuExpDesignation`, `StuExpFromDate`, `StuExpToDate`, `StuExpTot`, `StuExpCountry`, `StuExpState`, `StuExpDist`, `StuExpSubject`, `StuExpFile`, `StuExpStat`, `EntryRemark`, `EntryStat`, `EntryBy`, `EntryTime`, `StuId`) VALUES ('$StuUniqId', '$StuRgNo', '$StuExpType', '$StuExpOrgName', '$StuExpDesignation', '$StuExpFromDate' , '$StuExpToDate','$StuExpTot', '$StuExpCountry', '$StuExpState', '$StuExpDist', '$StuExpSubject','$StuExpFile','1','$EntryRemark','1','$login_id','$CurrentTime','$HidStuId')";
    $ResExperienceDetails=fexecute($SqlExperienceDetails);
    $SuccessMessage="Student Experience Details Saved Successfully...!";
    $FailureMessage="Unable To Save Student Experience Details...!";
  
    
    if($ResExperienceDetails)
    {
    	$ValidArray=['StuExpType','StuExpOrgName','StuExpDesignation','StuExpFromDate','StuExpToDate','StuExpTot','StuExpCountry','StuExpState','StuExpDist','StuExpSubject','StuExpFile'];//
        if($SpclId==1)
        {
        	foreach($ValidArray as $HtmlEle)
		    {
		    	?><script type="text/javascript">$("#<? echo $HtmlEle; ?>").val(); </script> <?
		    }
            ?><script>
                ajax_combo3("TabStudRegFormSave.php","#FormTabMenu","#DivResponse","",".body_overlay",'<? echo $NextTabExpDets; ?>');
            </script><?
        }
        
	    foreach($ValidArray as $HtmlEle)
	    {
	    	?><script type="text/javascript">$("#<? echo $HtmlEle; ?>").val(""); </script> <?
	    }
        ?><script>
                ajax_combo3("TabStudExpDetailsSave.php","#FormTabMenu","#DivExpTbl","",".body_overlay",'ShowExpList');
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
if ($SpclValue=='ShowExpList') 
{
	 require("TabStudExpDetailsTbl.php");
}
if ($SpclValue=='DelExp') 
{
	$UpDateExp="UPDATE `TabStuExpDetails` SET `EntryStat`='0',`EntryBy`='$login_id',`EntryTime`='$CurrentTime' WHERE StuExpId='$SpclId'";
	$ResUpDateExp=fexecute($UpDateExp);
	if ($ResUpDateExp) 
	{
		?><script>
                ajax_combo3("TabStudExpDetailsSave.php","#FormTabMenu","#DivExpTbl","",".body_overlay",'ShowExpList');
            </script><?
        new_alert('fa fa-check', 'Success', 'Record Deleted Successfully...!', 'Green', 'close','','','','');
    	exit();
	}
	else
	{
		new_alert('fa fa-warning', 'Warning', 'Failed To Delete Record..!', 'Red', 'close','','','','');
        exit();
	}
}
?>