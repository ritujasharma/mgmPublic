<?php
ob_start();
require_once("../shared/shared_files.php");
require_once("numtoword.php");
$login_id=$_SESSION['login_id'];
$CgId=$_SESSION['CgId'];

date_default_timezone_set('Asia/Kolkata');
$TimeStamp=date('d-m-Y h:i:s A');

$View = $_REQUEST['A'];

if($_SESSION['CgId']!='') 
{
    $CgId=$_SESSION['CgId'];
}
else
{
	$CgId=$sel_college;
}

$CollegeName = get_val("select CgName from Colleges where CgId='$CgId' limit 1","CgName");
$CollegeCode = get_val("select CgCode from Colleges where CgId='$CgId' limit 1","CgCode");

$SnName=GetSnName($sel_session);
$CoName=GetMasterName("Courses",$sel_course);
$BrName=GetMasterName("branch",$sel_branch);
$EmName=GetEmName($EmId);

if ($View=="PDF") 
{
	include('../MPDF/mpdf.php');
	$mpdf=new mPDF('win-1252','A4','','',10,10,42,10,10,10);
	$mpdf->SetDisplayMode('fullpage');
	$mpdf->setFooter("||Print Date: $TimeStamp");

	$header='
	<table  border="1" width="100%" style="border-collapse: collapse;">
	    <tbody>
	        <tr>
	            <td align="center"><img src="'.UNIVERSITY_LOGO.'" height="08%" width="08%" /></td>
	            <td align="center" colspan="3">
	                <h3>'.UNIVERSITY_NAME_HALLTICKET.'</h3>
	            </td>
	        </tr>
	    </tbody>
	</table>
    <table  border="1" width="100%" style="border-collapse: collapse;">
	    <tbody>
	        <tr>
	        	<td align="center" colspan="4">
	        		<h3>Payment List Report</h3>
                    <h4>College Name : '.$CollegeName.'</h4>
	                <h4>Session : '.$SnName.'<br>
	                Exam : '.$EmName.' '.$CoName.'( '.$BrName.' )'.'</h4>
	            </td>
	        </tr>
	    </tbody>
	</table>
	';
	$mpdf->SetHTMLHeader($header);

	$footer='
	<table width="100%" style="border:0px !important;">
	    <tr>
	        <td width="13.33%"  style="font-size:12px; border:0px !important; text-align:center;">&nbsp;&nbsp;Page {PAGENO} of {nb}</td>
	    </tr>
	</table>
	';
	$mpdf->setFooter("||Print Date: $TimeStamp");
}
else
{
    header("Content-type: application/octet-stream");  
    header("Content-Disposition: attachment; filename=InstallmentPaymentListReport_".$TimeStamp.".xls");  
    header("Pragma: no-cache");  
    header("Expires: 0");  
}
?>
<html>
<head>
    <style type="text/css">
    table thead th {
        font-size:10px;
        padding:3px !important;
        padding-left:05px !important;
    }
    table tbody td {
        font-size:10px;
        padding:2px !important;
        padding-left:05px !important;
    }
    </style>
</head>
<body>
<div class="">
    <?php
    if ($View!="PDF") 
    {
    ?>
    <table  border="1" width="100%" style="border-collapse: collapse;">
        <tbody>
            <tr>
                <!-- <td align="center"><img src="<?php ///echo UNIVERSITY_LOGO;?>" height="08%" width="08%" /></td> -->
                <td align="center" colspan="24">
                    <h3><?php echo UNIVERSITY_NAME_HALLTICKET;?></h3>
                </td>
            </tr>
        </tbody>
    </table>
    <table  border="1" width="100%" style="border-collapse: collapse;">
        <tbody>
            <tr>
                <td align="center" colspan="24">
                    <h3>Installment Payment Report</h3>
                    <h4>College Name : <?php echo $CollegeName;?></h4>
                    <h4>Session : <?php echo $SnName.'<br>
                    Exam :  '.$EmName.' '.$CoName.'( '.$BrName.' )';?></h4>
                </td>
            </tr>
        </tbody>
    </table>
    <?php
    }
    ?>
    <table id="abc2" class="table table-hover" border="1" style="width:100%!important;border-collapse: collapse;">
    <thead>
        <tr>
        	<th style="text-align:center;vertical-align: middle;width:3px;">SrNo</th>
            <th style="text-align:left;vertical-align: middle;">Initiated User</th>
            <th style="text-align:left;vertical-align: middle;">UserName</th>
            <th style="text-align:left;vertical-align: middle;">MobNo</th>
            <th style="text-align:left;vertical-align: middle;">EmailId</th>
            <th style="text-align:left;vertical-align: middle;">Id</th>
            <th style="text-align:left;vertical-align: middle;">FormNo</th>
            <th style="text-align:left;vertical-align: middle;">Installment SrNo</th>
            <th style="text-align:left;vertical-align: middle;">Create Date</th>
            <th style="text-align:left;vertical-align: middle;">Amount</th>
            <th style="text-align:left;vertical-align: middle;">Module Name</th>
            <th style="text-align:left;vertical-align: middle;">Payment Gateway</th>
            <th style="text-align:left;vertical-align: middle;">ServiceId</th>
            <th style="text-align:left;vertical-align: middle;">RecordId</th>
            <th style="text-align:left;vertical-align: middle;">Response DateTime</th>
            <th style="text-align:left;vertical-align: middle;">Bank RefId</th>
            <th style="text-align:left;vertical-align: middle;">Response Txn Id</th>
            <th style="text-align:left;vertical-align: middle;">Course</th>
            <th style="text-align:left;vertical-align: middle;">Exam</th>
            <th style="text-align:left;vertical-align: middle;">College</th>
            <th style="text-align:left;vertical-align: middle;">Txn Id</th>
            <th style="text-align:left;vertical-align: middle;">Txn Status</th>
            <th style="text-align:left;vertical-align: middle;">Payment Msg</th>
            <th style="text-align:left;vertical-align: middle;">Updated By</th>
            <th style="text-align:left;vertical-align: middle;">PaymentMode</th>
        </tr>
    </thead>
    <tbody>
    	<?php
            $PaymentGateway = PARAM_CONFIG_MODE;
            $PCount = 0;
            
            if ($TxtSearch!='') 
            {
                $SearchSql = "SELECT a.StuId as SearchStuId from TabStuPersonal as a join TabStuAddress as b ON a.StuId=b.StuId where a.StuAppNo like '%$TxtSearch%' or a.StuFirstNameEng like '%$TxtSearch%' or b.StuMobNo like '%$TxtSearch%' or b.StuEmailId like '%$TxtSearch%' and a.StuStat=1";
                $SearchRes = fexecute($SearchSql);
                $Nsr = mysqli_num_rows($SearchRes);
                if($Nsr>0)
                {
                    while($SearchRw = farray_fetch($SearchRes))
                    {
                       $ArrOfSearchStuId[] = $SearchRw['SearchStuId'];
                    }
                    $ImplodeArrOfSearchStuId = "'".implode("','", $ArrOfSearchStuId)."'";
                    
                    $SearchCondi = " and StuAdmFeesStuId IN ($ImplodeArrOfSearchStuId)";
                }
                 /*else
                {
                    ///$TxnStuId = get_val("SELECT StuId From PaymentResponse where PaymentTxnNo like '%$TxtSearch%'","StuId");
                    $TxnSearchSql = "SELECT StuId,PaymentId From PaymentResponse where PaymentTxnNo like '%$TxtSearch%'";
                    $TxnSearchRes = fexecute($TxnSearchSql);
                    echo $Ntsr = mysqli_num_rows($TxnSearchRes);
                    if($Ntsr>0)
                    {
                        $TxnSearchRw = farray_fetch($TxnSearchRes);
                        $TxnStuId = $TxnSearchRw['StuId'];
                        $TxnPaymentId = $TxnSearchRw['PaymentId'];
                        
                        echo $SearchCondi = " and StuAdmFeesStuId = '$TxnStuId'";
                        echo $TxnSearchCondi = " and payres.PaymentTxnNo like '%$TxtSearch%' and payres.PaymentId='$TxnPaymentId'";
                    }   
                }*/
            }
            
            /*if ($FromDate!='' and $ToDate!='') 
            {
                $From =date('Y-m-d',strtotime($FromDate));
                $To =date('Y-m-d',strtotime($ToDate));
                
                $DtWiseTxnSql = "SELECT StuId,PaymentId From PaymentResponse where PaymentStat=1 and (InitiateTime like  '%$From%' OR InitiateTime like  '%$To%')";
                $DtWiseTxnRes = fexecute($DtWiseTxnSql);
                $Ndr = mysqli_num_rows($DtWiseTxnRes);
                if($Ndr>0)
                {
                    while($DtWiseTxnRw = farray_fetch($DtWiseTxnRes))
                    {
                        $ArrOfDtStuId[] = $DtWiseTxnRw['StuId'];
                        $ArrOfDtPaymentId[] = $DtWiseTxnRw['PaymentId'];
                        $ImplodeArrOfDtStuId = "'".implode("','", $ArrOfDtStuId)."'";
                        $ImplodeArrOfDtPaymentId = "'".implode("','", $ArrOfDtPaymentId)."'";
                    }
                }
                $ParentDateCondition = " and StuAdmFeesStuId IN ($ImplodeArrOfDtStuId)";
                $DateCondition = " and (payres.InitiateTime like  '%$From%' OR payres.InitiateTime like  '%$To%') ";
                ///$DateCondition = " and PaymentId IN ($ImplodeArrOfDtPaymentId)";
            }*/
         
            $Module=get_val("SELECT CdCode FROM `codes` WHERE `CdType`='FormType' and CdId='$FeeFormType' limit 1","CdCode");
           
            $PaymentModuleName=get_val("SELECT CdDesc FROM `codes` WHERE `CdType`='FormType' and CdId='$FeeFormType' limit 1","CdDesc");

            if($sel_course!="" and $sel_college!="")
            {
                $ParentCourseCollegeCondi = " and StuAdmFeesSnNo='$sel_session' and StuAdmFeesExmId='$ExmId' and StuAdmFeesCgId='$sel_college' and StuAdmFeesCoId='$sel_course' and StuAdmFeesEmId='$EmId'";
                $CourseCollegeCondi = " and payres.SnNo='$sel_session' and payres.ExmId='$ExmId' and payres.CgId='$sel_college' and payres.CoId='$sel_course' and payres.EmId='$EmId'";
            }

            if ($NoOfInstallment!='') 
            {
                $PartPaymentParentSql = "SELECT a.StuAdmFeesId as StuAdmFeesId,a.StuAdmFeesStuId as StuAdmFeesStuId  FROM `StuAdmFeesParent` as a join StuAdmFeesChild as b on a.StuAdmFeesId=b.StuAdmFeesId WHERE `StuAdmFeesStat` = 1 and (`StuAdmFeesDue` != '0' and `StuAdmFeesDue` != '' and StuAdmFeesDue NOT Like'%-%' ) and StuAdmFeesHeadStat =1 and StuAdmFeesHeadUnPaid!='0' $ParentCourseCollegeCondi $SearchCondi $ParentDateCondition group by b.StuAdmFeesId having count(b.StuAdmFeesId)=$NoOfInstallment order by StuAdmFeesStuId";
            }
            else
            {
                $PartPaymentParentSql = "SELECT StuAdmFeesId,StuAdmFeesStuId FROM `StuAdmFeesParent` WHERE `StuAdmFeesStat` = 1 and (`StuAdmFeesDue` != '0' and `StuAdmFeesDue` != '' and StuAdmFeesDue NOT Like'%-%' ) $ParentCourseCollegeCondi $SearchCondi $ParentDateCondition order by StuAdmFeesStuId";
            }
            $PartPaymentParentRes = fexecute($PartPaymentParentSql);
            while($PartPaymentParentRw = farray_fetch($PartPaymentParentRes))
            {
                $PCount ++;
                $ParentFeeAutoId = $PartPaymentParentRw['StuAdmFeesId'];
                $EachPaidStuId = $PartPaymentParentRw['StuAdmFeesStuId'];
                
                $StuDetailSql = "SELECT per.StuId,concat(per.StuFirstNameEng,' ',per.StuMidNameEng,' ',per.StuLastNameEng) as StuName ,per.StuRgNo,per.StuAppNo,per.StuUniqId,per.StuLoginId,ad.StuMobNo,ad.StuEmailId from TabStuPersonal as per join TabStuAddress as ad on per.stuId=ad.StuId where per.StuId='$EachPaidStuId' and per.StuStat=1 limit 1";
                $StuDetailRes = fexecute($StuDetailSql);
                $StuDetailRow = farray_fetch($StuDetailRes);
                $StuLoginId = $StuDetailRow['StuLoginId'];
                $StuName = $StuDetailRow['StuName'];
                $StuAppNo = $StuDetailRow['StuAppNo'];
                $StuMobNo = $StuDetailRow['StuMobNo'];
                $StuEmailId = $StuDetailRow['StuEmailId'];
                $UserName=get_val("SELECT uname FROM `CtLogin` where login_id='$StuLoginId' limit 1","uname");

                $CCount=0;
                $PartPaymntChildSql = "SELECT StuAdmFeesId,StuAdmFeesChId FROM `StuAdmFeesChild` where StuAdmFeesId ='$ParentFeeAutoId' and StuAdmFeesHeadStat =1 and StuAdmFeesHeadUnPaid!='0'";
           
                $PartPaymntChildRes = fexecute($PartPaymntChildSql);
                $X='';$Ncr='';
                $X = mysqli_num_rows($PartPaymntChildRes);
                if($X!=1){$Ncr=$X+$X;}
                ?>
                <tr>
                    <td rowspan='<?php echo $Ncr;?>' align="center"><?echo $PCount;?></td>
                    <td rowspan='<?php echo $Ncr;?>' align="center"><?echo $StuName;?></td>
                    <td rowspan='<?php echo $Ncr;?>' align="center"><?echo $UserName;?></td>
                    <td rowspan='<?php echo $Ncr;?>' align="center"><?echo $StuMobNo;?></td>
                    <td rowspan='<?php echo $Ncr;?>' align="center"><?echo $StuEmailId;?></td>
                    <td rowspan='<?php echo $Ncr;?>' align="center"><?echo $EachPaidStuId;?></td>
                    <td rowspan='<?php echo $Ncr;?>' align="center"><?echo $StuAppNo;?></td>
                <?php 
                    if($X!=1)
                    {
                ?>
                    </tr>
                <?
                    }
                ?>
               
                <?php
                while($PartPaymntChildRw = farray_fetch($PartPaymntChildRes))
                {
                    $CCount ++;
                    $ChildFeeAutoId = $PartPaymntChildRw['StuAdmFeesChId'];
                    $PaymentId = get_val("SELECT StuAdmPayResId from StuAdmPaymentDetails where StuAdmFeesId='$ParentFeeAutoId' and StuAdmFeesChId='$ChildFeeAutoId' and StuAdmPayStuId ='$EachPaidStuId' limit 1","StuAdmPayResId");
                    $PayResponseSql = "SELECT per.StuId,payres.PaymentId,payres.PaymentTxnNo,payres.PaymentAmnt,payres.PaymentTime,payres.PaymentStat,payres.PaymentMsg,payres.PaymentDate,payres.PaymentServiceId,payres.PaymentId,payres.PaymentRefId,payres.PaymentTxnId,payres.PaymentBy,payres.Msg,payres.CoId,payres.CgId,payres.EmId,payres.EfId,payres.InitiateTime from TabStuPersonal as per join PaymentResponse as payres ON per.StuId = payres.StuId where per.StuStat='1' and payres.Module='$Module' and payres.StuId ='$EachPaidStuId' and payres.PaymentId ='$PaymentId' and payres.PaymentStat='1' $CourseCollegeCondi $TxnSearchCondi $DateCondition  order by payres.StuId  DESC";
                    $ResPayResponse = fexecute($PayResponseSql);
                    $RowPayResponse = farray_fetch($ResPayResponse);

                    $PaymentStatus = "";
                    extract($RowPayResponse);
                    $ExpldMsg = explode("|", $Msg);
                    $PaymentStatus = $ExpldMsg[0];
                    $BankId = $ExpldMsg[4];
                    if ($PaymentBy=="0") 
                    {
                        $PaymentBy = $StuLoginId;
                    }
                    $StuAcadCoId = $CoId;
                    $StuAcadCgId = $CgId;
                    $StuAcadEmId = $EmId;
                    $StuAcadBrId = GetCfBrId($StuAcadEmId);

                    $StuCoName = GetMasterName("Courses",$StuAcadCoId);
                    $StuCollegeName = get_val("select CgName from Colleges where CgId='$StuAcadCgId' limit 1","CgName");
                    $StuBrName = get_val("SELECT branch_name FROM `branch` where CfBrId='$StuAcadBrId' limit 1","branch_name");
                    $StuEmName = GetEmName($StuAcadEmId);
                ?>
                <?php 
                    if($X!=1)
                    {
                ?>
                    <tr>
                <?
                    }
                ?>
                        <td align="center" style="vertical-align: middle;"><?echo $CCount;?></td> 
                        <td align="center"><?echo $InitiateTime;?></td>
                        <td align="center"><?echo $PaymentAmnt;?></td>
                        <td align="center">
                            <?
                            if($PaymentModuleName!="")
                            {echo $PaymentModuleName;}
                            else
                            {echo $Module;}
                            ?>  
                        </td>
                        <td align="center"><?echo $PaymentGateway;?></td>
                        <td align="center"><?echo $PaymentServiceId;?></td>
                        <td align="center"><?echo $PaymentId;?></td>
                        <td align="center"><?echo $PaymentTime;?></td>
                        <td align="center" style="mso-number-format:'\@';"><?echo $PaymentRefId;?></td>
                        <td align="center" style="mso-number-format:'\@';"><?echo $PaymentTxnId;?></td>
                        <td align="left">
                            <?echo /*$StuAcadCoId."-".*/$StuCoName."<b> ["./*$StuAcadBrId."-".*/$StuBrName."]</b>";?>
                        </td>
                        <td align="left"><?echo /*$StuAcadEmId."-".*/$StuEmName;?></td>
                        <td align="left"><?echo $StuAcadCgId."-".$StuCollegeName;?></td>
                        <td align="center"><?echo $PaymentTxnNo;?>
                        <td align="center"><?echo $PaymentStatus;?></td>
                        <td align="left"><?echo $PaymentMsg;?></td>
                        <td align="center"><?echo $PaymentBy;?></td>
                        <td align="center"><?echo $BankId;?></td>    
                    <tr>
                    <?php
                }
            }
        ?>
    	<?php
    	if ($PCount==0) 
            {
        ?>
               	<tr>
                    <td style="text-align:center;color:red" colspan="22">No Records Found...!</td>
                </tr>
        <?php
            }
        ?>
    </tbody>
    </table>
</div>
</body>
</html>
<?
if ($View=="PDF") 
{
	$html=ob_get_contents();
	ob_end_clean();
	$mpdf->WriteHTML($html); 
	$mpdf->Output();
}	
?>