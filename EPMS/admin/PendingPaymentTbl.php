<?
$ShowPagination='1';
require("../shared/shared_files.php");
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

$SqlStuCat = "SELECT CdCode, CdId, CdDesc FROM `codes` WHERE `CdType` = 'StudType'";
$ResStuCat=fexecute($SqlStuCat);
while($RowStuCat=farray_fetch($ResStuCat))
{
    extract($RowStuCat);
    $ArrStuCat[$CdCode] = $CdDesc;
}
// Payment Conditions

    $perPage = new PerPage("300");
    $paginationlink = "PendingPaymentTbl.php?page=";
    $formid='#PendingPaymentForm';
    $responseid='#ShowList';
    $loaderclass='.body_overlay';
    $page = 1;
    if(!empty($_REQUEST["page"]))
    {
        $page = $_REQUEST["page"];
    }
    $start = ($page-1)*$perPage->perpage;
    if($start < 0) { $start = 0; }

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
            $StudentType = array_filter(explode('|', $StuType));
            $StudentTypeVal = "'".implode("','", $StudentType)."'";
            $ExamPayCondi = " and ExmId = '$ExmId' and StuCate IN ($StudentTypeVal)";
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

    // print_r($PayResponseSql);
// Payment Conditions

?>
<div  class="col-md-12">
    <table class="abc table table-hover" border="1" style="width:100%!important;">
    <caption>
        <p id="moduleName"></p>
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
            $Query =  $PayResponseSql . " limit " . $start . "," . $perPage->perpage;
            $StuCount=$start;
            $ResPayResponse = fexecute($Query);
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
            if(empty($rowcount))
            {
                $Result=fexecute($PayResponseSql);
                $rowcount=mysqli_num_rows($Result);
            }
            $perpageresult = $perPage->getAllPageLinks($rowcount,$paginationlink,$formid,$responseid,$loaderclass);
            ?>
            <script>
                $("#rowcount").val('<? echo $rowcount; ?>');
            </script>
 
        <?php
        if ($StuCount==0) 
        {
            ?>
            <script>
                $(".abc").show();
                $("#EntPdf").prop("disabled", true);
                $("#EntExcl").prop("disabled", true);
            </script>

            <tr>
                <td style="text-align:center;color:red" colspan="22">No Records Found...!</td>
            </tr>
            <?php
        }
        ?>
    </tbody>
    </table>
</div>

<div class="col-md-12">
<?
if(!empty($perpageresult))
{
    ?> <div id="pagination"><? echo $perpageresult; ?></div> <?
}
?>
</div>
<script type="text/javascript"> 
    $("#moduleName").html("Module : <?php echo $PaymentModuleName; ?>");
    function RefundPayment(PaymentTxnNo)
    {
        $.confirm({
            icon: 'fa fa-trash',
            title: 'Refund Payment',
            content: 'Are You Sure?',
            type: 'red',
            typeAnimated: true,
            buttons: {
                yes: function () {
                    ajax_combo3('PendingPaymentSave.php','#PendingPaymentForm','#ShowList','','.body_overlay','RefundPayment',PaymentTxnNo);
                },
                cancel: function () {
                }
            }
        });
    }
</script>
