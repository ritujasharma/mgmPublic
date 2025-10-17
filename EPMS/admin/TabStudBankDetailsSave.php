<?
require_once("../shared/shared_files.php");
extract($_POST);
$login_id=$_SESSION['login_id'];
$SpclId=$_REQUEST['del_id'];
$SpclValue=$_REQUEST['spcl_value'];
$ArrForSInjection=[$StuBankAcntNo,$StuBankIfsc,$StuBankAddr,$StuBankName,$StuBankBrName,$StuBankMIcr,$StuBankPanNo,$StuBankAcntHoldName,$StuBankId];

$ArrForSInjectionMsg=['Account Number','IFSC Code','Address','Bank Name','Branch Name','MICR Code','PAN Number','Account Holder Name','Hidden Element'];
SqlInjectionChk($ArrForSInjection,$ArrForSInjectionMsg);

if($SpclValue=='SaveBankDetails')
{

    // if($StuBankAcntNo!='')
    // {
    //     $AccNoValid=acc_no_check($StuBankAcntNo);
    //     if($AccNoValid=="False")
    //     {
    //         new_alert('fa fa-warning', 'Warning', 'Please Enter Valid Account Number...!', 'Red', 'close','','','','StuBankAcntNo','StuBankAcntNo');
    //         exit();
    //     }
    // }

    if($StuBankPanNo!='')
    {
        $PanNoValid=pancard_validation($StuBankPanNo);
        if($PanNoValid=="False")
        {
            new_alert('fa fa-warning', 'Warning', 'Please Enter Valid PAN Number...!', 'Red', 'close','','','','StuBankPanNo','StuBankPanNo');
            exit();
        }
    }
  
    $ValidArray=['StuBankAcntNo','StuBankIfsc','StuBankAcntType','StuBankName','StuBankBrName','StuBankAcntHoldName'];
    foreach($ValidArray as $HtmlEle)
    {
        if($$HtmlEle=='')
        {
            new_alert('fa fa-warning', 'WARNING', 'Please Select / Enter All Fields...!', 'Red', 'close','','','',$HtmlEle);
            exit();
        }
    }

  

    
    // Validation Ends...

    if($StuUniqId!='')
    {
        $path="../uploads/".$StuUniqId;
        if(!file_exists($path))
		{
			mkdir($path,0777);
        }

        $DocPassBook=$_FILES['StuBankPassBookFile']['name'];
        $DocChkBook=$_FILES['StuBankCheqBookFile']['name'];

        if($DocPassBook!="")
		{
			$ext=pathinfo($DocPassBook, PATHINFO_EXTENSION);

			if($ext!='')
			{
				$FileName1="PASS_".$StuUniqId.".".$ext;
			}
			else
			{
				$FileName1='';
			}

			$FileName_Final1="../uploads/".$StuUniqId."/".$FileName1;
			move_uploaded_file($_FILES['StuBankPassBookFile']['tmp_name'], $FileName_Final1);

			$StuBankPassBookFile=$FileName1;
        }
        /* else
        {
            $StuBankPassBookFile=get_val("SELECT StuBankPassBookFile FROM TabStuBank WHERE `StuBankId`='$StuBankId' LIMIT 1","StuBankPassBookFile");
            if($StuBankPassBookFile=="")
			{
				new_alert('fa fa-warning', 'WARNING', 'Please Upload Document...!', 'Red', 'close','','','','StuBankPassBookFile');
            	exit();
			}
        } */
        //

        if($DocChkBook!="")
		{
			$ext=pathinfo($DocChkBook, PATHINFO_EXTENSION);

			if($ext!='')
			{
				$FileName="CHK_".$StuUniqId.".".$ext;
			}
			else
			{
				$FileName='';
			}

			$FileName_Final="../uploads/".$StuUniqId."/".$FileName;
			move_uploaded_file($_FILES['StuBankCheqBookFile']['tmp_name'], $FileName_Final);

			$StuBankCheqBookFile=$FileName;
        }
        /* else
        {
            $StuBankCheqBookFile=get_val("SELECT StuBankCheqBookFile FROM TabStuBank WHERE `StuBankId`='$StuBankId' LIMIT 1","StuBankCheqBookFile");
            if($StuBankCheqBookFile=="")
			{
				new_alert('fa fa-warning', 'WARNING', 'Please Upload Document...!', 'Red', 'close','','','','StuBankCheqBookFile');
            	exit();
			}
        } */

    }


    if($StuBankId=='')
    {
         $SqlBankDetails="INSERT INTO `TabStuBank` (`StuUniqId`, `StuRgNo`, `StuBankAcntNo`, `StuBankIfsc`, `StuBankAcntType`, `StuBankName`, `StuBankAddr`, `StuBankBrName`, `StuBankMIcr`, `StuBankPanNo`, `StuBankAcntHoldName`, `StuBankPassBookFile`, `StuBankCheqBookFile`, `StuStat`, `EntryRemark`, `EntryStat`, `EntryBy`, `EntryTime`,`StuId`) VALUES ('$StuUniqId', '$StuRgNo', '$StuBankAcntNo', '$StuBankIfsc', '$StuBankAcntType', '$StuBankName', '$StuBankAddr', '$StuBankBrName', '$StuBankMIcr', '$StuBankPanNo', '$StuBankAcntHoldName', '$StuBankPassBookFile', '$StuBankCheqBookFile', '1', '$EntryRemark', 'E', '$login_id', '$CurrentTime','$HidStuId')"; 

        $ResBankDetails=fexecute($SqlBankDetails);
        $LastInsId=$conn->insert_id;
        ?><script>$("#StuBankId").val("<? echo $LastInsId; ?>");</script><?
        $SuccessMessage="Student Bank Details Saved Successfully...!";
        $FailureMessage="Unable To Save Student Bank Details...!";
    }
    else
    {
      $SqlBankDetails="UPDATE `TabStuBank` SET StuBankAcntNo='$StuBankAcntNo' , StuBankIfsc='$StuBankIfsc', StuBankAcntType='$StuBankAcntType', StuBankName='$StuBankName', StuBankAddr='$StuBankAddr', StuBankBrName='$StuBankBrName', StuBankMIcr='$StuBankMIcr', StuBankPanNo='$StuBankPanNo', StuBankAcntHoldName='$StuBankAcntHoldName', StuBankPassBookFile='$StuBankPassBookFile', StuBankCheqBookFile='$StuBankCheqBookFile', StuStat='1', EntryRemark='$EntryRemark', EntryStat='E', EntryBy='$login_id', EntryTime='$CurrentTime' where StuBankId='$StuBankId' limit 1";

    $ResBankDetails=fexecute($SqlBankDetails);
    $SuccessMessage="Student Bank Details Updated Successfully...!";
    $FailureMessage="Unable To Update Student Bank Details...!";
    }

    if($ResBankDetails)
    {
        if($SpclId==1)
        {
            ?><script>
                ajax_combo3("TabStudRegFormSave.php","#FormTabMenu","#DivResponse","",".body_overlay",'<? echo $NextTabBankDets; ?>');
            </script><?
        }
        new_alert('fa fa-check', 'Success', $SuccessMessage, 'Green', 'close','','','','');
        exit();
    }
    else
    {
        new_alert('fa fa-warning', 'Warning', $FailureMessage, 'Red', 'close','','','','');
        exit();
    }
    
}
?>