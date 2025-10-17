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
    header("Content-Disposition: attachment; filename=PaymentListReport_".$TimeStamp.".xls");  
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
                    <h3>DayWise Finance Report</h3>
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
        	<th style="text-align:center;vertical-align: middle;width:8px;">SrNo</th>
            <th style="text-align:left;vertical-align: middle;">Create Date</th>
            <th style="text-align:left;vertical-align: middle;">Amount</th>
            <th style="text-align:left;vertical-align: middle;">Module Name</th>
            <th style="text-align:left;vertical-align: middle;">Payment Gateway</th>
            <th style="text-align:left;vertical-align: middle;">ServiceId</th>
            <th style="text-align:left;vertical-align: middle;">RecordId</th>
            <th style="text-align:left;vertical-align: middle;">Response DateTime</th>
            <?php if ($PayStatusType=="1"){?>
            <th style="text-align:left;vertical-align: middle;">Bank RefId</th>
            <th style="text-align:left;vertical-align: middle;">Response Txn Id</th>
            <?}?>
            <th style="text-align:left;vertical-align: middle;">Id</th>
            <th style="text-align:left;vertical-align: middle;">FormNo</th>
            <th style="text-align:left;vertical-align: middle;">UserName</th>
            <th style="text-align:left;vertical-align: middle;">Initiated User</th>
            <th style="text-align:left;vertical-align: middle;">MobNo</th>
            <th style="text-align:left;vertical-align: middle;">EmailId</th>
            <th style="text-align:left;vertical-align: middle;">Course</th>
            <th style="text-align:left;vertical-align: middle;">Exam</th>
            <th style="text-align:left;vertical-align: middle;">College</th>
            <th style="text-align:left;vertical-align: middle;">Txn Id</th>
            <th style="text-align:left;vertical-align: middle;">Remark</th>
            <th style="text-align:left;vertical-align: middle;">Txn Status</th>
            <?php if ($PayStatusType=="2"){?>
                <th style="text-align:left;vertical-align: middle;">Payment Msg</th>
            <?}?>
            <th style="text-align:left;vertical-align: middle;">Updated By</th>
            <th style="text-align:left;vertical-align: middle;">PaymentMode</th>
        </tr>
    </thead>
    <tbody>
    	<?php
            $PaymentGateway = PARAM_CONFIG_MODE;
    		$StuCount = 0;
    		if ($ExmId!='') 
            {
                $ExmCondition = "  and payres.ExmId='$ExmId'";
            }
            if ($sel_college!='') 
            {
                $ColgCondition = "  and acad.StuAcadCgId ='$sel_college'";
            }
            
            if ($TxtSearch!='') 
            {
                $SearchCondi = " and payres.PaymentTxnNo like '%$TxtSearch%'";
            }
    	 	$Module=get_val("SELECT CdCode FROM `codes` WHERE `CdType`='FormType' and CdId='$FeeFormType' limit 1","CdCode");
            $PaymentModuleName=get_val("SELECT CdDesc FROM `codes` WHERE `CdType`='FormType' and CdId='$FeeFormType' limit 1","CdDesc");
            if(PARAM_CONFIG_MODE=="HBSU")
            {   
                $TABLE_TABACAD = "TabStuAcademicTemp";
            }
            else
            {
                $TABLE_TABACAD = "TabStuAcademic";
            }

            /*$PayResponseSql = "SELECT per.StuFirstNameEng,per.StuMidNameEng,per.StuLastNameEng,per.StuRgNo,per.StuId,per.StuAppNo,per.StuUniqId,per.StuSnNo,per.StuGender,acad.StuAcadFacId,acad.StuAcadCoId,acad.StuAcadBrId,acad.StuAcadEmId,acad.StuAcadCgId,payres.PaymentId,payres.PaymentTxnNo,payres.PaymentAmnt,payres.PaymentTime,payres.PaymentStat,payres.PaymentMsg from  TabStuPersonal as per join $TABLE_TABACAD as acad ON per.StuId = acad.StuId join PaymentResponse as payres ON per.StuId = payres.StuId  where payres.Module='$Module' and payres.SnNo='$sel_session' and payres.PaymentType='1' and payres.PaymentMode='ONLINE' and  payres.PaymentStat!='1' and payres.EmId='$EmId' $ExmCondition $SearchCondi $ColgCondition  ";*/

            if ($Module!="" and  $sel_course=="" and $sel_college=="") 
            {
                if($Module=="EF")
                {
                    $PaidStuSql = "SELECT DISTINCT(payres.StuId), PaymentId from PaymentResponse as payres JOIN ExamForms as Ef ON RgNo=EfRgId and CgId=EfCgId and EmId=EfEmId where Module='EF' and PaymentStat='1' and PaymentType='1'"; 

                    if ($PayStatusType=="3") 
                    {
                        $PaidStuSql = " SELECT StuId FROM `PaymentResponse` where Module='$Module' and PaymentStat='1' and PaymentType='1' GROUP BY StuId,EmId having count(StuId)>1";
                    }
                }
                else
                {
                    $PaidStuSql = "SELECT distinct(payres.StuId), PaymentId from PaymentResponse as payres  JOIN StuAdmPaymentDetails JOIN $TABLE_TABACAD as acad ON payres.StuId = StuAdmPayStuId and payres.PaymentId = StuAdmPayResId and payres.EmId=StuAdmPayEmId and payres.StuId=acad.StuId and StuAdmPayCoId=StuAcadCoId  and StuAdmPayEmId=StuAcadEmId and StuAdmPayCgId=StuAcadCgId where Module='$Module' and StuAdmPayModule='$Module' and StuAdmPaidStat='1' and StuAdmPayStat='1' and PaymentStat='1' and acad.StuStat='1' and payres.PaymentType='1'"; 
                    if ($PayStatusType=="3") 
                    {
                       $PaidStuSql = " SELECT StuId FROM `PaymentResponse` where Module='$Module' and PaymentStat='1' and PaymentType='1' GROUP BY (StuId) having count(StuId)>1";
                       //echo $PaidStuSql = "SELECT StuId FROM `PaymentResponse` where Module='AF' and PaymentStat='1' GROUP BY (StuId) having count(StuId)>1";
                    }
                } 
            }
            else
            {
                if($Module=="EF")
                {
                    if ($PayStatusType=="3") 
                    {
                       $RefundCondi = " and PaymentType='1' GROUP BY StuId,EmId having count(StuId)>1";
                    }
                    $PaidStuSql = "SELECT DISTINCT(payres.StuId), PaymentId from PaymentResponse as payres JOIN ExamForms as Ef ON RgNo=EfRgId and CgId=EfCgId and EmId=EfEmId where Module='EF' and PaymentStat='1' $RefundCondi"; 
                }
                else
                {
                    if ($PayStatusType=="3") 
                    {
                       $RefundCondi = " GROUP BY (StuId) having count(StuId)>1";
                    }
                    $PaidStuSql = "SELECT StuId ,PaymentId from PaymentResponse as payres  JOIN StuAdmPaymentDetails ON StuId = StuAdmPayStuId and PaymentId = StuAdmPayResId  where SnNo='$sel_session' and Module='$Module' and EmId='$EmId' and StuAdmPaySnNo='$sel_session' and StuAdmPayModule='$Module' and StuAdmPayExmId='$ExmId' and StuAdmPayCoId='$sel_course' and StuAdmPayEmId='$EmId' and StuAdmPayCgId='$sel_college' and StuAdmPaidStat='1' and StuAdmPayStat='1' and PaymentStat='1' $RefundCondi";
                }
            }
            
            $PaidStuRes = fexecute($PaidStuSql);
            while($PaidStuRow = farray_fetch($PaidStuRes))
            {
                $ArrOfPaidStud[] = $PaidStuRow['StuId'];
                $ArrOfPaidAutoPayId[] = $PaidStuRow['PaymentId'];
            }
            
            $ImplodeArrOfPaidStud = "'".implode("','", $ArrOfPaidStud)."'";
            $ImplodeArrOfPaidAutoPayId = "'".implode("','", $ArrOfPaidAutoPayId)."'";

            if ($PayStatusType!="") 
            {
                if ($PayStatusType=="1") 
                {
                    $PayStatusCondi = " and  payres.PaymentStat ='1' and payres.StuId IN ($ImplodeArrOfPaidStud) and payres.PaymentId IN($ImplodeArrOfPaidAutoPayId)";
                }
                elseif ($PayStatusType=="2") 
                {
                    $PayStatusCondi = " and  payres.PaymentStat !='1' and payres.StuId NOT IN ($ImplodeArrOfPaidStud) and payres.PaymentId IN($ImplodeArrOfPaidAutoPayId)";
                }
                elseif ($PayStatusType=="3") 
                {
                    $PayStatusCondi = " and payres.PaymentStat ='1' and payres.StuId IN ($ImplodeArrOfPaidStud)";
                }
            }

            if ($FromDate!='' and $ToDate!='') 
            {
                $From =date('Y-m-d',strtotime($FromDate));
                $To =date('Y-m-d',strtotime($ToDate));
                $DateCondition = " and payres.PaymentDate BETWEEN  '$From' AND '$To' ";
            }

            if($Module=="")//Consolidated Report 
            {
                $PayResponseSql = "SELECT distinct(per.StuId),per.StuFirstNameEng,per.StuMidNameEng,per.StuLastNameEng,per.StuRgNo,per.StuAppNo,per.StuUniqId,per.StuSnNo,per.StuGender,per.StuLoginId,payres.PaymentId,payres.PaymentTxnNo,payres.PaymentAmnt,payres.PaymentTime,payres.PaymentStat,payres.PaymentMsg,payres.PaymentDate,payres.PaymentServiceId,payres.PaymentId,payres.PaymentRefId,payres.PaymentTxnId,payres.PaymentBy,payres.Module  from  TabStuPersonal as per  join PaymentResponse as payres ON per.StuId = payres.StuId  where per.StuStat='1' and  payres.PaymentStat ='1' and payres.PaymentAmnt >50 order by payres.PaymentDate DESC";
            }
            elseif ($Module!="" and  $sel_course=="" and $sel_college=="") 
            {
                $PayResponseSql = "SELECT distinct(per.StuId),per.StuFirstNameEng,per.StuMidNameEng,per.StuLastNameEng,per.StuRgNo,per.StuAppNo,per.StuUniqId,per.StuSnNo,per.StuGender,per.StuLoginId,payres.PaymentId,payres.PaymentTxnNo,payres.PaymentAmnt,payres.PaymentTime,payres.PaymentStat,payres.PaymentMsg,payres.PaymentDate,payres.PaymentServiceId,payres.PaymentId,payres.PaymentRefId,payres.PaymentTxnId,payres.PaymentBy,payres.Msg,payres.CoId,payres.CgId,payres.EmId,payres.EfId from  TabStuPersonal as per join PaymentResponse as payres ON per.StuId = payres.StuId  where per.StuStat='1' and payres.Module='$Module' $PayStatusCondi $DateCondition $SearchCondi order by payres.StuId ,payres.PaymentTxnNo DESC";
            }
            else
            {
                if($Module=="EF")
                {
                    $PayResponseSql = "SELECT distinct(per.StuId) as StuId,per.StuFirstNameEng,per.StuMidNameEng,per.StuLastNameEng,per.StuRgNo,per.StuAppNo,per.StuUniqId,per.StuSnNo,per.StuGender,per.StuLoginId,Ef.EfStrId,Ef.EfEmId,Ef.EfCgId,payres.PaymentId,payres.PaymentTxnNo,payres.PaymentAmnt,payres.PaymentTime,payres.PaymentStat,payres.PaymentMsg,payres.PaymentDate,payres.PaymentServiceId,payres.PaymentId,payres.PaymentRefId,payres.PaymentTxnId,payres.PaymentBy,payres.EmId,payres.CgId,payres.CoId,payres.EfId from  TabStuPersonal as per join ExamForms as Ef ON per.StuRgNo = Ef.EfRgId join PaymentResponse as payres ON per.StuRgNo = payres.RgNo  where per.StuStat='1' and Ef.EfStrId='$sel_branch' and Ef.EfEmId='$EmId' and payres.Module='$Module' and payres.SnNo='$sel_session' and payres.EmId='$EmId' and payres.ExmId='$ExmId' and Ef.EfCgId ='$sel_college' $PayStatusCondi $DateCondition $SearchCondi order by payres.StuId ,payres.PaymentTxnNo  DESC";
                }
                else
                {
                    $PayResponseSql = "SELECT distinct(per.StuId),per.StuFirstNameEng,per.StuMidNameEng,per.StuLastNameEng,per.StuRgNo,per.StuAppNo,per.StuUniqId,per.StuSnNo,per.StuGender,per.StuLoginId,acad.StuAcadFacId,acad.StuAcadCoId,acad.StuAcadBrId,acad.StuAcadEmId,acad.StuAcadCgId,payres.PaymentId,payres.PaymentTxnNo,payres.PaymentAmnt,payres.PaymentTime,payres.PaymentStat,payres.PaymentMsg,payres.PaymentDate,payres.PaymentServiceId,payres.PaymentId,payres.PaymentRefId,payres.PaymentTxnId,payres.PaymentBy from  TabStuPersonal as per join $TABLE_TABACAD as acad ON per.StuId = acad.StuId join PaymentResponse as payres ON per.StuId = payres.StuId  where per.StuStat='1' and acad.StuAcadCoId ='$sel_course' and acad.StuAcadBrId='$sel_branch' and acad.StuAcadEmId='$EmId' and acad.StuStat='1' and payres.Module='$Module' and payres.SnNo='$sel_session' and payres.EmId='$EmId' and payres.ExmId='$ExmId' and acad.StuAcadCgId ='$sel_college' $PayStatusCondi $DateCondition $SearchCondi order by payres.StuId ,payres.PaymentTxnNo  DESC";
                }
            }

            /*echo $Module= "MA";
            if ($Module=="MA") 
            {
                $PayResponseSql = "SELECT distinct(per.StuId),per.StuFirstNameEng,per.StuMidNameEng,per.StuLastNameEng,per.StuRgNo,per.StuAppNo,per.StuUniqId,per.StuSnNo,per.StuGender,per.StuLoginId,payres.PaymentId,payres.PaymentTxnNo,payres.PaymentAmnt,payres.PaymentTime,payres.PaymentStat,payres.PaymentMsg,payres.PaymentDate,payres.PaymentServiceId,payres.PaymentId,payres.PaymentRefId,payres.PaymentTxnId,payres.PaymentBy from  TabStuPersonal as per  join PaymentResponse as payres ON per.StuId = payres.StuId  where per.StuStat='1' and payres.Module='$Module' and  payres.PaymentStat ='1' ";
            }*/

            /*if($Module=="")//Consolidated Report 6PM
            {
                $PayResponseSql = "SELECT distinct(per.StuId),per.StuFirstNameEng,per.StuMidNameEng,per.StuLastNameEng,per.StuRgNo,per.StuAppNo,per.StuUniqId,per.StuSnNo,per.StuGender,per.StuLoginId,payres.PaymentId,payres.PaymentTxnNo,payres.PaymentAmnt,payres.PaymentTime,payres.PaymentStat,payres.PaymentMsg,payres.PaymentDate,payres.PaymentServiceId,payres.PaymentId,payres.PaymentRefId,payres.PaymentTxnId,payres.PaymentBy from  TabStuPersonal as per  join PaymentResponse as payres ON per.StuId = payres.StuId  where per.StuStat='1' and  payres.PaymentStat ='1' and payres.PaymentAmnt >50 ";
            }*/

            /*$Module= "MA";
            if ($Module=="MA") //Merit Admission Paid Stud list with Preferences
            {
                $PayResponseSql = "SELECT StudPrefCoId as StuAcadCoId,StudPrefBrId,StudPrefCgId as StuAcadCgId,per.StuId,per.StuFirstNameEng,per.StuMidNameEng,per.StuLastNameEng,per.StuRgNo,per.StuAppNo,per.StuUniqId,per.StuSnNo,per.StuGender,per.StuLoginId,payres.PaymentId,payres.PaymentTxnNo,payres.PaymentAmnt,payres.PaymentTime,payres.PaymentStat,payres.PaymentMsg,payres.PaymentDate,payres.PaymentServiceId,payres.PaymentId,payres.PaymentRefId,payres.PaymentTxnId,payres.PaymentBy from PaymentResponse as payres join PreAdmStudPref on payres.StuId=StudPreStudId join TabStuPersonal as per on payres.StuId=per.StuId where Module='MA' and PaymentStat='1' and PaymentAmnt>50 and StudPrefStat='1'";
            }*/

            $PayTxnSql = "SELECT distinct(payres.StuId),MAX(payres.PaymentTxnNo) as StuTxn from  PaymentResponse as payres where  payres.Module='$Module' $PayStatusCondi $DateCondition $SearchCondi group by payres.StuId order by payres.StuId ,payres.PaymentTxnNo DESC";
            $PayTxnRes = fexecute($PayTxnSql);
            while($PayTxnRow = farray_fetch($PayTxnRes))
            {
                $PayStuTxn = $PayTxnRow['StuTxn'];
                $PayStuId = $PayTxnRow['StuId'];
                $ArrOfPayStuId[] = $PayStuId;
                $ArrOfStuWiseTxn[$PayStuId] = $PayStuTxn;
            }

            $ResPayResponse = fexecute($PayResponseSql);
            while($RowPayResponse = farray_fetch($ResPayResponse))
            {
                $StuCount++;
                $PaymentStatus = "";
                extract($RowPayResponse);
                if ($PaymentStat=="1") 
                {
                    $PaymentStatus = "Success";
                }
                elseif ($PaymentStat=="0") 
                {
                    $PaymentStatus = "Failed";
                }

                if ($PaymentBy=="0") 
                {
                    $PaymentBy = $StuLoginId;
                }
                
                $StuName=$StuFirstNameEng." ".$StuMidNameEng." ".$StuLastNameEng;
                $UserName=get_val("SELECT uname FROM `CtLogin` where login_id='$StuLoginId' limit 1","uname");

                $StuAddrSql = "SELECT StuMobNo,StuEmailId FROM `TabStuAddress` where StuId='$StuId' and StuStat='1' limit 1";
                $StuAddrRes = fexecute($StuAddrSql);
                $StuAddrRow = farray_fetch($StuAddrRes);
                $StuMobNo = $StuAddrRow['StuMobNo'];
                $StuEmailId = $StuAddrRow['StuEmailId'];


                /*$StuAcadCoId = get_val("SELECT StuAcadCoId FROM $TABLE_TABACAD where StuId='$StuId' and StuStat='1' limit 1","StuAcadCoId");*/
                /*$StuAcadSql = "SELECT StuAcadCoId ,StuAcadCgId FROM $TABLE_TABACAD where StuId='$StuId' and StuStat='1' limit 1";*/
                if($Module=="EF")
                {
                    $StuAcadCoId = $CoId;
                    $StuAcadCgId = $CgId;
                    $StuAcadEmId = $EmId;
                }
                else
                {
                    $StuAcadSql = "SELECT StuAdmPayCoId ,StuAdmPayCgId,StuAdmPayEmId FROM StuAdmPaymentDetails where StuAdmPayStuId='$StuId' and StuAdmPaidStat='1' and StuAdmPayStat='1' and StuAdmPayResId='$PaymentId'";
                    $StuAcadRes = fexecute($StuAcadSql);
                    $StuAcadRow = farray_fetch($StuAcadRes);

                    $StuAcadCoId = $StuAcadRow['StuAdmPayCoId'];
                    $StuAcadCgId = $StuAcadRow['StuAdmPayCgId'];
                    $StuAcadEmId = $StuAcadRow['StuAdmPayEmId'];
                }
                $StuAcadBrId = GetCfBrId($StuAcadEmId);

                $StuCoName = GetMasterName("Courses",$StuAcadCoId);
                $StuCollegeName = get_val("select CgName from Colleges where CgId='$StuAcadCgId' limit 1","CgName");
                $StuBrName = get_val("SELECT branch_name FROM `branch` where CfBrId='$StuAcadBrId' limit 1","branch_name");
                $StuEmName = GetEmName($StuAcadEmId);

                $ExpldMsg = explode("|", $Msg);
                $BankId = $ExpldMsg[4];

                $IsExistEfId = get_val("SELECT EfId FROM `ExamForms` where EfId = '$EfId'","EfId");
                ?>
                    <tr>
                        <td align="center"><?echo $StuCount;?></td>
                        <td align="center"><?echo $PaymentDate;?></td>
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
                        <?php if ($PayStatusType=="1"){?>
                        <td align="center"  style="mso-number-format:'\@';"><?echo $PaymentRefId;?></td>
                        <td align="center"  style="mso-number-format:'\@';"><?echo $PaymentTxnId;?></td>
                        <?}?>
                        <td align="center"><?echo $StuId;?></td>
                        <td align="center"><?echo $StuAppNo;?></td>
                        <td align="center"><?echo $UserName;?></td>
                        <td align="left"><?echo $StuName;?></td>
                        <td align="left"><?echo $StuMobNo;?></td>
                        <td align="left"><?echo $StuEmailId;?></td>
                        <td align="left"><?echo $StuCoName." - ".$StuBrName;?></td>
                        <td align="left"><?echo $StuEmName;?></td>
                        <td align="left"><?echo $StuAcadCgId."-".$StuCollegeName;?></td>
                        <td align="center"><?echo $PaymentTxnNo;?></td>
                        <td align="center" style="color:red">
                        <?php
                        if($Module=="EF")
                        {
                            if($IsExistEfId=="")
                            {
                                echo "<p style='color:red;font-size:10px;'>Exam Form Is Deleted</p>";
                            }
                            if($PaymentTxnNo != $ArrOfStuWiseTxn[$StuId])
                            {
                                echo "Refund";
                            }
                        }
                        else
                        {
                            if($PaymentTxnNo != $ArrOfStuWiseTxn[$StuId])
                            {
                                echo "Refund";
                            }
                        }   
                        ?>               
                        </td>
                        <td align="center"><?echo $PaymentStatus;?></td>
                        <?php if ($PayStatusType=="2"){?>
                        <td align="left"><?echo $PaymentMsg;?></td>
                        <?}?>
                        <td align="center"><?echo $PaymentBy;?></td>
                        <td align="center"><?echo $BankId;?></td>
                    </tr>
                <?
            }
        ?>
    	<?php
    	if ($StuCount==0) 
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