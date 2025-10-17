<?php
ob_start();
require_once("../shared/shared_files.php");
require_once("numtoword.php");
$login_id=$_SESSION['login_id'];
$CgId=$_SESSION['CgId'];

date_default_timezone_set('Asia/Kolkata');
$TimeStamp=date('d-m-Y h:i:s A');

// Course Master
if ($sel_faculty != '') { $FacCondi = " AND CfFcId = '$sel_faculty'"; }
$SqlCourseMaster="select CfCoId, CoName from Courses where EntryStat=1 $FacCondi";
$ResCourseMaster=fexecute($SqlCourseMaster);
while($GetCourseMaster=farray_fetch($ResCourseMaster)){
    extract($GetCourseMaster);
    $ArrOfCourseMaster[$CfCoId]=array('CourseId'=>$CfCoId,'CourseName'=>$CoName);
    $ArrOfCourseId[]=$CfCoId;
}
// Branch Master
$SqlBranchMaster="select CfBrId, branch_name, pattern_name from branch where CfCoId IN ( '" . implode($ArrOfCourseId, "', '") . "' ) and EntryStat=1 order by CfCoId";
$ResBranchMaster=fexecute($SqlBranchMaster);
while($GetBranchMaster=farray_fetch($ResBranchMaster)){
    extract($GetBranchMaster);
    $ArrOfBranchMaster[$CfBrId]=array('CfBrId'=>$CfBrId,'branch_name'=>$branch_name,'pattern_name'=>$pattern_name);
    $ArrOfBranchId[$CfBrId]=$CfBrId;
}
// Exam Master
if($EmId!=''){ $ExamComboCondition=" and EmId='$EmId' limit 1"; }
$SqlExamMaster="select EmId AS MastEmId, EmName, CfBrId, CfCoId from Exams where CfBrId IN ( '" . implode($ArrOfBranchId, "', '") . "' ) and CfCoId IN ( '" . implode($ArrOfCourseId, "', '") . "' ) and EntryStat='1' $ExamComboCondition";
$ResExamMaster=fexecute($SqlExamMaster);
while($GetExamMaster=farray_fetch($ResExamMaster))
{
    extract($GetExamMaster);
    $ArrOfEmIdEmName[$MastEmId]=$EmName;
}

$SqlClgMaster="select CgId, CgName, CgCode from Colleges where EntryStat=1";
$ResClgMaster=fexecute($SqlClgMaster);
while($GetClgMaster=farray_fetch($ResClgMaster)){
    extract($GetClgMaster);
    $ArrOfCgId[] = $CgId;
    $ArrOfClgMaster[$CgId]=$CgCode." - ".$CgName;
}
$ArrOfCgId=array_filter($ArrOfCgId);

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
$CoName=$ArrOfCourseMaster[$sel_course]['CourseName'];
$BrName=$ArrOfBranchMaster[$sel_branch]['branch_name'].' - '.$ArrOfBranchMaster[$sel_branch]['pattern_name'];
$EmName=$ArrOfEmIdEmName[$EmId];
// Payment Conditions
    $PaymentGateway = PARAM_CONFIG_MODE;
    $StuCount = 0;

    if ($TxtSearch!='') 
    {
        $SearchCondi = " and payres.PaymentTxnNo like '%$TxtSearch%'";
    }

    $Module=get_val("SELECT CdCode FROM `codes` WHERE `CdType`='FormType' and CdId='$FeeFormType' limit 1","CdCode");

    $PaymentModuleName=get_val("SELECT CdDesc FROM `codes` WHERE `CdType`='FormType' and CdId='$FeeFormType' limit 1","CdDesc");

    if ($PayStatusType!="") 
    {
        if ($PayStatusType=="1") //Success/Paid
        {
            $PayStatusCondi = " and  payres.PaymentStat ='1'";
            $PaidStuCondi = " GROUP BY payres.StuId";
        }
        elseif ($PayStatusType=="2") //UnPaid
        {
            $PayStatusCondi = " and  payres.PaymentStat !='1'";
        }
        elseif ($PayStatusType=="3") //Refund
        {
            if($Module=="EF")
            {
                $RefundCondi = "GROUP BY payres.StuId,payres.EmId having count(payres.StuId)>1";
            }
            else
            {
                $RefundCondi = "GROUP BY payres.StuId having count(payres.StuId)>1";
            }
            $PaidStuSql = " SELECT StuId,PaymentId FROM `PaymentResponse` as payres where Module='$Module' and PaymentStat='1' and PaymentType='1' $RefundCondi";
            $PaidStuRes = fexecute($PaidStuSql);
            while($PaidStuRow = farray_fetch($PaidStuRes))
            {
                $ArrOfPaidStud[] = $PaidStuRow['StuId'];
                $ArrOfPaidAutoPayId[] = $PaidStuRow['PaymentId'];
            }
            $ImplodeArrOfPaidStud = "'".implode("','", $ArrOfPaidStud)."'";
            $ImplodeArrOfPaidAutoPayId = "'".implode("','", $ArrOfPaidAutoPayId)."'";
            $PayStatusCondi = " $ExamPayCondi and payres.PaymentStat ='1' and payres.StuId IN ($ImplodeArrOfPaidStud)";
        }
        elseif ($PayStatusType=="4") //Pending
        {
            $PayStatusCondi = " and payres.PaymentStat ='0' and payres.Msg like'Pending%'";
        }
        elseif ($PayStatusType=="5") //Failed
        {
            $PayStatusCondi = " and payres.PaymentStat='0' and payres.Msg like'Failed%'";
        }

        if($Module=="EF")
        {
            $ExamPayCondi = " and ExmId = '$ExmId' and StuCate = '$StuType'";
            $PayStatusCondi .= $ExamPayCondi;
        }
    }

    if ($FromDate!='' and $ToDate!='') 
    {
        $From =date('Y-m-d',strtotime($FromDate));
        $To =date('Y-m-d',strtotime($ToDate));
        ///$DateCondition = " and payres.PaymentDate BETWEEN  '$From' AND '$To' ";
        if ($From == $To) 
        {
            $DateCondition = " and payres.InitiateTime LIKE '%$From%' ";

        }
        else
        {
            $DateCondition = " and payres.InitiateTime BETWEEN  '$From' AND '$To' ";
        }
    }

    if($Module=="")//Consolidated Report 
    {
        $PayResponseSql = "SELECT distinct(per.StuId),per.StuFirstNameEng,per.StuMidNameEng,per.StuLastNameEng,per.StuRgNo,per.StuAppNo,per.StuUniqId,per.StuSnNo,per.StuGender,per.StuLoginId,payres.PaymentId,payres.PaymentTxnNo,payres.PaymentAmnt,payres.PaymentTime,payres.PaymentStat,payres.PaymentMsg,payres.PaymentDate,payres.PaymentServiceId,payres.PaymentId,payres.PaymentRefId,payres.PaymentTxnId,payres.PaymentBy ,payres.Module from  TabStuPersonal as per  join PaymentResponse as payres ON per.StuId = payres.StuId  where per.StuStat='1' and  payres.PaymentStat ='1' and payres.PaymentAmnt >50 order by payres.PaymentDate DESC";
    }
    else
    {
        if($sel_course!="")
        {
            $CourseCollegeCondi = " and payres.SnNo='$sel_session' and payres.ExmId='$ExmId' and payres.CoId='$sel_course'";
        }
        else
        {
            $CourseCollegeCondi .= " AND payres.CoId IN ( '" . implode($ArrOfCourseId, "', '") . "' )";
        }
        if ($EmId != '') 
        {
            $CourseCollegeCondi .= " and payres.EmId='$EmId'";
        }
        if ($sel_college!="") 
        {
            // if in college combo all is selected
            if (sizeof(explode('|', $sel_college)) > 1) 
            { 
                $sel_college = array_filter(explode('|', $sel_college));
                $CourseCollegeCondi .= " and payres.CgId IN ( '" . implode($sel_college, "', '") . "' )"; 
            }
            else
            { 
                $CourseCollegeCondi .= " and payres.CgId='$sel_college'"; 
            }
        }

        $PayResponseSql = "SELECT per.StuId,per.StuFirstNameEng,per.StuMidNameEng,per.StuLastNameEng,per.StuRgNo,per.StuAppNo,per.StuUniqId,per.StuSnNo,per.StuGender,per.StuLoginId,payres.PaymentId,payres.PaymentTxnNo,payres.PaymentAmnt,payres.PaymentTime,payres.PaymentStat,payres.PaymentMsg,payres.PaymentDate,payres.PaymentServiceId,payres.PaymentId,payres.PaymentRefId,payres.PaymentTxnId,payres.PaymentBy,payres.Msg,payres.CoId,payres.CgId,payres.EmId,payres.EfId,payres.InitiateTime,payres.StuCate from TabStuPersonal as per join PaymentResponse as payres ON per.StuId = payres.StuId where per.StuStat='1' and payres.Module='$Module' $CourseCollegeCondi $PayStatusCondi $DateCondition $SearchCondi $PaidStuCondi order by payres.StuId ,payres.PaymentTime DESC";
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
        echo $PayResponseSql = "SELECT StudPrefCoId as StuAcadCoId,StudPrefBrId,StudPrefCgId as StuAcadCgId,per.StuId,per.StuFirstNameEng,per.StuMidNameEng,per.StuLastNameEng,per.StuRgNo,per.StuAppNo,per.StuUniqId,per.StuSnNo,per.StuGender,per.StuLoginId,payres.PaymentId,payres.PaymentTxnNo,payres.PaymentAmnt,payres.PaymentTime,payres.PaymentStat,payres.PaymentMsg,payres.PaymentDate,payres.PaymentServiceId,payres.PaymentId,payres.PaymentRefId,payres.PaymentTxnId,payres.PaymentBy from PaymentResponse as payres join PreAdmStudPref on payres.StuId=StudPreStudId join TabStuPersonal as per on payres.StuId=per.StuId where Module='MA' and PaymentStat='1' and PaymentAmnt>50 and StudPrefStat='1'";
    }*/

    //$PayTxnSql = "SELECT distinct(payres.StuId),MAX(payres.PaymentTxnNo) as StuTxn from  PaymentResponse as payres where  payres.Module='$Module' $PayStatusCondi $DateCondition $SearchCondi group by payres.StuId order by payres.StuId ,payres.PaymentTxnNo DESC";
    $PayTxnSql = "SELECT distinct(payres.StuId),payres.PaymentTxnNo as StuTxn from  PaymentResponse as payres where  payres.Module='$Module' $PayStatusCondi $DateCondition $SearchCondi group by payres.StuId order by payres.StuId ,payres.PaymentTime DESC";
    $PayTxnRes = fexecute($PayTxnSql);
    while($PayTxnRow = farray_fetch($PayTxnRes))
    {
        $PayStuTxn = $PayTxnRow['StuTxn'];
        $PayStuId = $PayTxnRow['StuId'];
        $ArrOfPayStuId[] = $PayStuId;
        $ArrOfStuWiseTxn[$PayStuId] = $PayStuTxn;
    }
$SqlStuCat = "SELECT CdCode, CdId, CdDesc FROM `codes` WHERE `CdType` = 'StudType'";
$ResStuCat=fexecute($SqlStuCat);
while($RowStuCat=farray_fetch($ResStuCat))
{
    extract($RowStuCat);
    $ArrStuCat[$CdCode] = $CdDesc;
}
    // print_r($PayResponseSql);    
// Payment Conditions
if ($View=="PDF") 
{
    $MasterDes = '';
    if (sizeof(explode('|', $sel_college)) == 1 AND $sel_college != '') 
    { 
        $MasterDes = "College Name :". $CollegeName. "<br>";
    }
    $MasterDes .=  "Examination : ". GetExmName($ExmId). "<br>";
    if ($sel_faculty != '') 
    {
        $MasterDes .= "Faculty : ".GetMasterName('Faculty',$sel_faculty). "<br>";
    }
    if ($EmName!='') 
    {
        $MasterDes .= 'Exam :'. $EmName. "<br>";
    } 
    if ($CoName!='') 
    {
        $MasterDes .= 'Course :'. $CoName. "<br>";
    } 
    if ($sel_branch!='') 
    {
        $MasterDes .= 'Branch : ( '. $BrName.' )'. "<br>";
    }
    // echo $MasterDes;  exit;
	include('../MPDF/mpdf.php');
	$mpdf=new mPDF('win-1252','A4','','',10,10,55,10,10,10);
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
	                <h4>Session : '.$SnName.'<br>
	                '.$MasterDes.'</h4>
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
    .FeesPaid{ color: green; }
    .FeesRefund{ color: red; }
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
                    <h3>Payment List Report</h3>
                    <?php 
                    if (sizeof(explode('|', $sel_college)) == 1 AND $sel_college != '') 
                    { 
                        ?>
                        <h4>College Name : <?php echo $CollegeName;?></h4>
                        <?php 
                    } 
                    ?>
                    <h4>
                        Session : <?php echo $SnName; ?><br>
                        <?php 
                            echo "Examination : ". GetExmName($ExmId); echo "<br>";
                            if ($sel_faculty != '') 
                            {
                                echo "Faculty : ".GetMasterName('Faculty',$sel_faculty);
                            }
                            if ($EmName!='') 
                            {
                                echo 'Exam :'. $EmName; echo "<br>";
                            } 
                            if ($CoName!='') 
                            {
                                echo 'Course :'. $CoName; echo "<br>";
                            } 
                            if ($sel_branch!='') 
                            {
                                echo 'Branch : ( '. $BrName.' )'; echo "<br>";
                            } 
                        ?>
                    </h4>
                </td>
            </tr>
        </tbody>
    </table>
    <?php
    }
    ?>
    <table id="abc2" class="table table-hover" border="1" style="width:100%!important;border-collapse: collapse;">
        <caption>
            <p id="moduleName"><?php echo $PaymentModuleName; ?></p>
        </caption>
    <thead>
        <tr>
            <th class="text-middle text-center">SrNo</th>
            <th class="text-middle text-center">Create Date</th>
            <th class="text-middle text-center">Amount</th>
            <th class="text-middle text-center">RgNo</th>
            <th class="text-middle text-center">Student Type</th>
            <th class="text-middle text-center">FormNo</th>
            <th class="text-middle text-left">UserName</th>
            <th class="text-middle text-left">Initiated User</th>
            <th class="text-middle text-center">MobNo</th>
            <th class="text-middle text-left">EmailId</th>
            <th class="text-middle text-left">Course</th>
            <th class="text-middle text-left">Exam</th>
            <th class="text-middle text-left">College</th>
            <th class="text-middle text-center">Id</th>
            <th class="text-middle text-center">Txn Id</th>
            <th class="text-middle text-center">Remark</th>
            <th class="text-middle text-center">Txn Status</th>
            <?php 
            // if ($PayStatusType=="1")
            // {
                ?>
                <th class="text-middle text-center">Bank RefId</th>
                <th class="text-middle text-center">Response Txn Id</th>
                <?
            //}
            ?>
            <?php 
            if ($PayStatusType=="2")
            {
                ?><th class="text-middle">Payment Msg</th><?
            }
            ?>
            <th class="text-middle text-center">Payment Gateway</th>
            <th class="text-middle text-center">ServiceId</th>
            <th class="text-middle text-center">RecordId</th>
            <th class="text-middle text-center">Response DateTime</th>

            <th class="text-middle text-center">Updated By</th>
            <th class="text-middle text-left">PaymentMode</th>
            <?php
            if ($PayStatusType=="3")
            {
                ?> <!-- <th class="text-middle">Action</th> --> <?
            }
            ?>
        </tr>
    </thead>
    <tbody>
    	<?php
            $ResPayResponse = fexecute($PayResponseSql);
            while($RowPayResponse = farray_fetch($ResPayResponse))
            {
                $StuCount++;
                $PaymentStatus = "";

                extract($RowPayResponse);
                $IsExistEfId = get_val("SELECT EfId FROM `ExamForms` where EfId = '$EfId'","EfId");
                
                // If refund status is selected then skip success records only show refund(latest payment) records
                if($PayStatusType=="3")
                {
                    if($Module=="EF")
                    {
                        if($IsExistEfId==""){ $RemarkVal = "<p style='color:red;'>Exam Form Is Deleted"; }
                        elseif($PaymentTxnNo != $ArrOfStuWiseTxn[$StuId])
                        { 
                            $RemarkVal = "<p class='FeesRefund'><b>Refund</b></p>"; 
                        }
                        else
                        { 
                            $RemarkVal = "<p class='FeesPaid'><b>Final</b></p>";
                            // continue; 
                        }
                    }
                    else
                    {
                        if($PaymentTxnNo != $ArrOfStuWiseTxn[$StuId])
                        { 
                            $RemarkVal = "<p class='FeesRefund'><b>Refund</b></p>"; 
                        }
                        else
                        { 
                            $RemarkVal = "<p class='FeesPaid'><b>Final</b></p>";
                            // continue; 
                        }
                    } 
                }

                $ExpldMsg = explode("|", $Msg);
                $PaymentStatus = $ExpldMsg[0];
                $BankId = $ExpldMsg[4];
                if($ExpldMsg[0]=="")
                {
                    if ($PayStatusType=="1" OR $PayStatusType=="3"){ $PaymentStatus = "Success"; }
                    elseif ($PayStatusType=="2"){ $PaymentStatus = "Unpaid"; }
                    elseif ($PayStatusType=="4"){ $PaymentStatus = "Pending"; }
                    elseif ($PayStatusType=="5"){ $PaymentStatus = "Failed"; }
                }

                if ($PaymentBy=="0"){ $PaymentBy = $StuLoginId; }
                
                $StuName=$StuFirstNameEng." ".$StuMidNameEng." ".$StuLastNameEng;
                $UserName=get_val("SELECT uname FROM `CtLogin` where login_id='$StuLoginId' limit 1","uname");

                $StuAddrSql = "SELECT StuMobNo,StuEmailId FROM `TabStuAddress` where StuId='$StuId' and StuStat='1' limit 1";
                $StuAddrRes = fexecute($StuAddrSql);
                $StuAddrRow = farray_fetch($StuAddrRes);
                $StuMobNo = $StuAddrRow['StuMobNo'];
                $StuEmailId = $StuAddrRow['StuEmailId'];

                $StuAcadCoId = $CoId;
                $StuAcadCgId = $CgId;
                $StuAcadEmId = $EmId;
                $StuAcadBrId = GetCfBrId($StuAcadEmId);

                $StuCoName = $ArrOfCourseMaster[$StuAcadCoId]['CourseName'];
                $StuBrName = $ArrOfBranchMaster[$StuAcadBrId]['branch_name'].' - '.$ArrOfBranchMaster[$StuAcadBrId]['pattern_name'];
                $StuEmName = $ArrOfEmIdEmName[$StuAcadEmId];
                ?>
                    <tr>
                        <td class="text-middle text-center"><?echo $StuCount;?></td>
                        <td class="text-middle text-center"><?echo $PaymentDate;?></td>
                        <td class="text-middle text-center"><?echo $PaymentAmnt;?></td>
                        <td class="text-middle text-center" style="mso-number-format:'@';"><?echo $StuRgNo;?></td>
                        <td class="text-middle text-center"><?echo $ArrStuCat[$StuCate];?></td>
                        <td class="text-middle text-center" style="mso-number-format:'@';"><?echo $StuAppNo;?></td>
                        <td class="text-middle text-left"><?echo $UserName;?></td>
                        <td class="text-left"><?echo $StuName;?></td>
                        <td class="text-left" style="mso-number-format:'@';"><?echo $StuMobNo;?></td>
                        <td class="text-left"><?echo $StuEmailId;?></td>
                        <td class="text-left"><?echo $StuCoName."<b> [".$StuBrName."]</b>";?></td>
                        <td class="text-left"><?echo $StuEmName;?></td>
                        <td class="text-left"><?echo $ArrOfClgMaster[$StuAcadCgId];?></td>
                        <td class="text-middle text-center"><?echo $StuId;?></td>
                        <td class="text-middle text-center" style="mso-number-format:'@';"><?echo $PaymentTxnNo;?>
                        <td class="text-middle text-center"><?php echo $RemarkVal;?></td>
                        <td class="text-middle text-center"><?echo $PaymentStatus;?></td>
                        <?php 
                        //if ($PayStatusType=="1"){?>
                        <td class="text-middle text-center" style="mso-number-format:'@';"><?echo $PaymentRefId;?></td>
                        <td class="text-middle text-center" style="mso-number-format:'@';"><?echo $PaymentTxnId;?></td>
                        <?//}?>

                        <?php 
                        if ($PayStatusType=="2")
                        {
                            ?><td class="text-left"><?echo $PaymentMsg;?></td><?
                        }
                        ?>
                        <td class="text-middle text-center"><?echo $PaymentGateway;?></td>
                        <td class="text-middle text-center"><?echo $PaymentServiceId;?></td>
                        <td class="text-middle text-center"><?echo $PaymentId;?></td>
                        <td class="text-middle text-center"><?echo $PaymentTime;?></td>

                        <td class="text-middle text-center"><?echo $PaymentBy;?></td>
                        <td class="text-middle text-center" style="mso-number-format:'@';"><?echo $BankId;?></td>
                        <?php 
                        if ($PayStatusType=="3")
                        {
                            ?>
                            <!-- <td class="text-middle text-center"> -->
                            <?php
                            /*if($PaymentTxnNo != $ArrOfStuWiseTxn[$StuId])
                                { 
                            ?>   
                                <a href="#" onclick="return RefundPayment('<?php echo $PaymentTxnNo;?>');" style="<?echo $HideDel;?>">
                                    <i class="fa fa-undo" aria-hidden="true" style="color:red;font-size:15px;"></i>
                                </a>
                            <?php
                                } */   
                            ?> 
                            <!-- </td> -->
                            <?
                        }
                        ?>
                        <!-- <td>
                            <a data-toggle="tooltip" title="Download" data-placement="left" href="PendingPaymentDetails.php?A=<?php //echo base64_encode($PaymentId);?>&B=<?php //echo base64_encode($Module);?>" >View Transaction Details</a>
                        </td> -->
                    </tr>
                <?
            }
        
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