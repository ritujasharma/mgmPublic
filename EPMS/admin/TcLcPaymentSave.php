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
    $ValidArray=["PaymentDate","PaymentOrdId"];
    foreach($ValidArray as $Element)
    {
        if($$Element=='')
        {
            new_alert('fa fa-warning', 'WARNING', 'Please Select / Enter All Fields...!', 'Red', 'close','','','',$Element);
            exit();
        }
    }
    // validation 

    /// challen Upload  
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
            $StuPayRcp=get_val("SELECT PaymentRcpt FROM PaymentResponse WHERE `UniqId`='$uniq_id' and `StuId`='$StuId' and PaymentBillNo='$TcLcReqNo'  LIMIT 1","PaymentRcpt");
			if($StuPayRcp=="")
			{
				new_alert('fa fa-warning', 'WARNING', 'Please Upload Doc..!', 'Red', 'close','','','','PaymentRcpt');
            	exit();
			}
        }
    }
    //Chllen Ends here///

    $PaymentMode="OFFLINE";
    $PaymentCrncy="INR";
    $PaymentRcpt=$PaymentRcptnew;
    $PaymentBy=$login_id;
	$PaymentType='2';
    $PaymentStat='1';
    $SnNo=$StuSnNo;
    $EmId=$StuEmId;
	$ShId=$StuDestCgId;
    $RgNo=$StuRgNo;
    $PaymentBillNo=$TcLcReqNo;
    $PaymentAmnt=$amount;
    $PaymentDate = date('Y-m-d',strtotime($PaymentDate));
    $PaymentTime=$TimeStamp;
    $Module=get_val("select CdCode from codes where CdId='$TcLcMode' and CdType='TcLc' limit 1","CdCode");
    //$SqlResult=PaymentResponse($StrPayInfo, $Module, $SnNo, $ExmId, $EmId, $ShId, $RgNo, $AfId, $EfId, $StuCate, $EsId, $PaymentOrdId, $amount, $PaymentCrncy, $PaymentRefId, $PaymentTxnId, $PaymentTxnNo, $PaymentResCode, $PaymentType, $PaymentMode, $PaymentStat, 'SUCCESS', $PaymentRcpt, $PaymentTime, $PaymentBy, $uniq_id, $PaymentTime);
    echo $SqlResult=PaymentResponse($StrPayInfo, $Module, $SnNo, $ExmId, $EmId, $ShId, $RgNo, $AfId, $EfId, $StuCate, $EsId, $PaymentOrdId, $PaymentAmnt, $PaymentCrncy, $PaymentRefId, $PaymentTxnId, $PaymentTxnNo, $PaymentResCode, $PaymentType, $PaymentMode, $PaymentStat, 'SUCCESS', $PaymentRcpt, $PaymentTime, $PaymentBy, $StuUniqId, $PaymentDate,$StuId,$PaymentReconcileStat,$PaymentReconcileBy,$PaymentReconcileTime,$PaymentBillNo);

    if($SqlResult)
	{ 
		$UpdExamForms="update TcLcMaster set StuPayStat='2' where TcLcId='$TcLcId' limit 1"; 
        $ResUpdExamForms=fexecute($UpdExamForms);
        $BackUrl ="ApplyTcLc.php?A=".base64_encode($StuId)."&B=".base64_encode($TcLcMode)."&C=".base64_encode($StuFacId)."&D=".base64_encode($StuCoId)."&E=".base64_encode($StuBrId)."&F=".base64_encode($StuEmId);
        new_alert('fa fa-check', 'SUCCESS', 'Payment Details Saved Successfully...!', 'Green', 'close', $BackUrl);
		exit();
	}
	else
	{
		new_alert('fa fa-warning', 'WARNING', 'Failed To Save Payment Details...!', 'Red', 'close', $BackUrl);
		exit();
	}
}
?>