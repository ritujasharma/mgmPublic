<?
session_start();
$login_id=$_SESSION['login_id'];
require_once("../shared/shared_files.php");
extract($_POST);
$uniq_id=$_SESSION['uniq_id'];
$TcLcId=$_REQUEST['TcLcId'];
 
$SqlTcLc="select * from TcLcMaster where TcLcId='$TcLcId'";
$ResTcLc=fexecute($SqlTcLc);
$DataRes=farray_fetch($ResTcLc);
extract($DataRes);

if($_REQUEST['spcl_value']=='SaveFees')
{
    $ValidArray=["PaymentTime","PaymentOrdId"];
    foreach($ValidArray as $Element)
    {
        if($$Element=='')
        {
            new_alert('fa fa-warning', 'WARNING', 'Please Select / Enter All Fields...!', 'Red', 'close','','','',$Element);
            exit();
        }
    } // validatiion 

    if($uniq_id!='')
    {
        $path="../uploads/".$uniq_id;
        if(!file_exists($path))
        {
            mkdir($path,0777);
        }
        $DocProfile=$_FILES['PaymentRcpt']['name'];
        if($DocProfile!="")
        {
            $ext=pathinfo($DocProfile, PATHINFO_EXTENSION);
            if($ext!='')
            {
                $FileName="TCCHLN_".$uniq_id.".".$ext;
            }
            else
            {
                $FileName='';
            }
            $FileName_Final="../uploads/".$uniq_id."/".$FileName;
            move_uploaded_file($_FILES['PaymentRcpt']['tmp_name'], $FileName_Final);

            $PaymentRcptnew=$FileName;
        }
        else
        {
            $StuPayRcp=get_val("SELECT PaymentRcpt FROM PaymentResponse WHERE `UniqId`='$uniq_id' LIMIT 1","PaymentRcpt");
			if($StuPayRcp=="")
			{
				new_alert('fa fa-warning', 'WARNING', 'Please Upload Doc..!', 'Red', 'close','','','','PaymentRcpt');
            	exit();
			}
        }
    }
    $PaymentMode="CHALLAN";
    $PaymentCrncy="INR";
    $PaymentRcpt=$PaymentRcptnew;
    $PaymentBy=$login_id;
	$PaymentType='2';
    $PaymentStat='1';
    $SnNo=$StuSnNo;
    $EmId=$StuEmId;
    $Module=get_val("select CdCode from codes where CdId='$TcLcMode' and CdType='DUPCERTI' limit 1","CdCode");
    $SqlResult=PaymentResponse($StrPayInfo, $Module, $SnNo, $ExmId, $EmId, $ShId, $RgNo, $AfId, $EfId, $StuCate, $EsId, $PaymentOrdId, $amount, $PaymentCrncy, $PaymentRefId, $PaymentTxnId, $PaymentTxnNo, $PaymentResCode, $PaymentType, $PaymentMode, $PaymentStat, 'SUCCESS', $PaymentRcpt, $PaymentTime, $PaymentBy, $uniq_id, $PaymentTime);
    if($SqlResult)
	{ 
		$UpdExamForms="update TcLcMaster set StuPayStat='2' where TcLcId='$TcLcId' limit 1";
        $ResUpdExamForms=fexecute($UpdExamForms);

        new_alert('fa fa-check', 'SUCCESS', 'Payment Details Saved Successfully...!', 'Green', 'close', 'StuReqDupCerti.php');
		exit();
	}
	else
	{
		new_alert('fa fa-warning', 'WARNING', 'Failed To Save Payment Details...!', 'Red', 'close', 'StuReqDupCerti.php');
		exit();
	}
}
?>