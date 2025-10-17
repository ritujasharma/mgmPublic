<?php
require_once("../shared/shared_files.php");
extract($_POST);
$Id=$_GET['del_id'];
$login_id=$_SESSION['login_id'];
$TimeStamp=date('Y-m-d h:i:sa');
$SpclValue=$_REQUEST['spcl_value'];
$sel_college=$_SESSION['CgId'];
$CheckBNo=$TxtBatchOrBNo;
$TxtBatchOrBNo=trim(substr($TxtBatchOrBNo,1));

if($SpclValue=="ShowBundleNo")
{
	$condition=" and SnNo='$sel_session' and ExmId='$ExmId' and EmId='$EmId' and EsId='$EsId' and ChildEsId='$ChildEsId' and CapCentId='$sel_college' and (BundleSize>BundleSizeReg or BundleSizeReg Is NULL)";
	select_BundleNo($refresh,$required,$size,"form-control input-sm",$disabled,$condition,$label,$onclick,$compl,$multicheckbox);
}

if($SpclValue=="UpdateBundleNo")
{
	$ValidArray=['TxtBatchOrBNo','sel_bundleno'];
    foreach($ValidArray as $Element)
    {
        if($$Element=='')
        {
			new_alert('fa fa-check', 'WARNING', 'Please Select / Enter All Fields...!', 'Red', 'close','','','',$Element); 
			exit();
        }
	}

	$SqlBundleMaster="select BundleId, BundleSizeReg, BundleSize from BundleMaster where BundleStat='1' and EntryStat='1' and SnNo='$sel_session' and ExmId='$ExmId' and EmId='$EmId' and EsId='$EsId' and ChildEsId='$ChildEsId' and BundleNo='$sel_bundleno' and CapCentId='$sel_college' limit 1";
	$ResBundleMaster=fexecute($SqlBundleMaster);
	$GetBundleMaster=farray_fetch($ResBundleMaster);
	extract($GetBundleMaster);
	
	if($BundleSize < $GetBundleSizeReg and !empty($BundleSizeReg))
	{
		new_alert('fa fa-check', 'WARNING', 'Dear User, You Can Register Only '.$BundleSize.' Answersheets In This Bundle...!', 'Red', 'close','','','',"TxtBatchOrBNo");exit();
	}
	else
	{
		$SqlUpdAnsExmPrintMaster="update `AnsExmPrintMaster` set  AnsBundleNo='$sel_bundleno', CapCentId='$sel_college' where  (AnsBNo='$CheckBNo' or AnsExmBarcode='$TxtBatchOrBNo' ) and AnsStat='1' and EntryStat='1' and AnsBundleNo='0' and AnsBundleStat='1' limit 1";
		$ResAnsExmPrintMaster=fexecute($SqlUpdAnsExmPrintMaster);
		if($ResAnsExmPrintMaster)
		{
			if($EndOfBundle=='Yes')
			{
				$Cond=", BundleSize='$GetBundleSizeReg'";
				?><script>$("#EndOfBundle").prop('checked', false); </script><?php
			}
			$GetBundleSizeReg=$BundleSizeReg +1;
			$SqlUpdBundleMaster="update `BundleMaster` set  BundleSizeReg='$GetBundleSizeReg' $Cond where BundleId='$BundleId' and BundleStat='1' and EntryStat='1'  limit 1";
			$ResSqlUpdBundleMaster=fexecute($SqlUpdBundleMaster);
		}
		
		if($ResAnsExmPrintMaster and $ResSqlUpdBundleMaster)
		{
			?><script>$('#TxtBatchOrBNo').val(''); $('#ShowAnsDetails').hide(); $('#UpdBundNo').prop('disabled', true); $('#HidBundleNo').val('<?php echo $sel_bundleno; ?>'); $('#sel_bundleno').val('');</script><?
			new_alert('fa fa-check', 'SUCESS', 'Answersheet Registered Successfully...!', 'Green', 'close','','','',"");
			exit();
		}
		else
		{
			new_alert('fa fa-check', 'WARNING', 'Unable to Register Answersheet...!', 'Green', 'close','','','',"");
			exit();
		}
	}
}
if($SpclValue=="ShowAnsDetails")
{
	?><script>$('#ShowAnsDetails').show(); </script><?php
	$ValidArray=['TxtBatchOrBNo'];
    foreach($ValidArray as $Element)
    {
        if($$Element=='')
        {
			new_alert('fa fa-check', 'WARNING', 'Please Select / Enter All Fields...!', 'Red', 'close','','','',$Element); exit();
        }
	}?>
	<script>$('#UpdBundNo').prop('disabled', false);</script><?
	include("AnsSheetRegistrationTbl.php");
}