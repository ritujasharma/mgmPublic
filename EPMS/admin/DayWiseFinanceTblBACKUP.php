<?
$ShowPagination='1';
require("../shared/shared_files.php");
define('SECTION_CODE', '1');

if ($sel_faculty != '') { $FacCondi = " AND CfFcId = '$sel_faculty'"; }
$SqlCourseMaster="select CfCoId, CoName, CoSpSub from Courses where EntryStat=1 $FacCondi";
$ResCourseMaster=fexecute($SqlCourseMaster);
while($GetCourseMaster=farray_fetch($ResCourseMaster)){
    extract($GetCourseMaster);
    $ArrOfCourseMaster[$CfCoId]=array('CourseId'=>$CfCoId,'CourseName'=>$CoName,'CoSpSub'=>$CoSpSub);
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

$SqlClgMaster="select CgId, CgName, CgCode, CfCgOtherCode from Colleges where EntryStat=1";
$ResClgMaster=fexecute($SqlClgMaster);
while($GetClgMaster=farray_fetch($ResClgMaster)){
    extract($GetClgMaster);
    $ArrOfCgId[] = $CgId;
    $ArrOfClgMaster[$CgId]= array('CgName' => $CgCode." - ".$CgName, 'CgCode' => $CgCode,'CgOtherCode' => $CfCgOtherCode);
}
$ArrOfCgId=array_filter($ArrOfCgId);


?>
<style type="text/css">
table tr tr {
background-color:#d8d6d4;
}
table tr th {
font-size:10px!important;
padding:3px !important;
padding-left:05px !important;
background: #ccc!important;
color: #000!important;
}
table tbody td {
font-size:12px;
padding:2px !important;
padding-left:05px !important;
vertical-align: middle!important;
}
.th-subhead{
    background: #21315e !important;
    color: #fff;
    height: 10px;
}
.th-subhead:hover{
   background: #21315e !important;
}
#pagination{margin-top: 20px!important;}
</style>
<div  class="col-md-12">
    <table class="abc table table-hover" border="1" style="width:100%!important;">
    <thead>
        <tr>
            <th style="text-align:center;vertical-align: middle;width:3px;" rowspan="2">Receipt SrNo</th>
            <th style="text-align:left;vertical-align: middle;" rowspan="2">Receipt / Transaction Date</th>
            <th style="text-align:left;vertical-align: middle;" rowspan="2">Received From Code</th>
            <th style="text-align:left;vertical-align: middle;" rowspan="2">Received From <br>(Name)</th>
            <th style="text-align:left;vertical-align: middle;" rowspan="2">Description</th>
            <th style="text-align:center;vertical-align: middle;" rowspan="2">Section Code</th>
            <th style="text-align:center;vertical-align: middle;" rowspan="2">Is Aided Transaction</th>
            <th style="text-align:center;vertical-align: middle;" rowspan="2">Cash Amount</th>
            <th style="text-align:center;vertical-align: middle;" colspan="5">Instrument</th>

            <th style="text-align:center;vertical-align: middle;" colspan="2">Ledger</th>
            <th style="text-align:center;vertical-align: middle;" colspan="4">OUTPUT DATA</th>
        </tr>
        <tr>
            <th style="text-align:center;vertical-align: middle;">Type</th>
            <th style="text-align:center;vertical-align: middle;">Number</th>
            <th style="text-align:center;vertical-align: middle;">Date</th>
            <th style="text-align:center;vertical-align: middle;">Name Of Bank</th>
            <th style="text-align:center;vertical-align: middle;">Amount</th>
            <th style="text-align:center;vertical-align: middle;">Code</th>
            <th style="text-align:center;vertical-align: middle;">Amount</th>
            <th style="text-align:center;vertical-align: middle;">Receipt No</th>
            <th style="text-align:center;vertical-align: middle;">Receipt Amount</th>
            <th style="text-align:center;vertical-align: middle;">System Data</th>
            <th style="text-align:center;vertical-align: middle;">Remark</th>
        </tr>
    </thead>
    <tbody>
        <?php
            $perPage = new PerPage("30");
            $paginationlink = "DayWiseFinanceTbl.php?page=";
            $formid='#DayWiseFincForm';
            $responseid='#ShowList';
            $loaderclass='.body_overlay';
            $page = 1;
            $OptionalCondi = '';
            if(!empty($_REQUEST["page"]))
            {
                $page = $_REQUEST["page"];
            }
            $start = ($page-1)*$perPage->perpage;
            if($start < 0) { $start = 0; }

            $PaymentGateway = PARAM_CONFIG_MODE;
            $StuCount = 0;
                     
            $Module=get_val("SELECT CdCode FROM `codes` WHERE `CdType`='FormType' and CdId='$FeeFormType' limit 1","CdCode");
            $ModuleDesc=get_val("SELECT CdDesc FROM `codes` WHERE `CdType`='FormType' and CdId='$FeeFormType' limit 1","CdDesc");
           
            $PaymentModuleName=get_val("SELECT CdDesc FROM `codes` WHERE `CdType`='FormType' and CdId='$FeeFormType' limit 1","CdDesc");
            if(PARAM_CONFIG_MODE=="HBSU")
            {   
                $TABLE_TABACAD = "TabStuAcademicTemp";
            }
            else
            {
                $TABLE_TABACAD = "TabStuAcademic";
            }

            if ($FromDate!='') 
            {
                // $FromDt =date('Y-m-d',strtotime($FromDate));
                // $DateCondition = " and payres.InitiateTime LIKE  '%$FromDt%'";
                $From =date('Y-m-d',strtotime($FromDate));
                if (!empty($ToDate)) 
                {
                    $To =date('Y-m-d',strtotime($ToDate));
                }
                
                ///$DateCondition = " and payres.PaymentDate BETWEEN  '$From' AND '$To' ";
                if ($From != '' AND $To != '') 
                {
                    
                    // $DateCondition = " and payres.InitiateTime BETWEEN '$From' AND '$To' ";
                    $DateCondition = " and DATE(payres.InitiateTime) BETWEEN '$From' AND '$To' ";
                }
                else
                {
                    $DateCondition = " and payres.InitiateTime LIKE '%$From%' ";
                }
            }
            
            if ($TxtSearch!='') 
            {
                $SearchCondi = " and payres.PaymentTxnNo like '%$TxtSearch%'";
            }
            
            if ($Module!="") 
            {
                // if in college combo all is selected
                if (!empty($sel_college)) 
                {
                    if (sizeof(explode('|', $sel_college)) > 1) 
                    { 
                        $sel_college = array_filter(explode('|', $sel_college));
                        $OptionalCondi .= " and payres.CgId IN ( '" . implode($sel_college, "', '") . "' )";
                    }
                    else
                    { 
                        $OptionalCondi .= " and payres.CgId='$sel_college'"; 
                    }
                }
                else
                {
                     $OptionalCondi .= " and payres.CgId IN ( '" . implode($ArrOfCgId, "', '") . "' )"; 
                }

                if($sel_course!="")
                {
                    if ($Module == 'AF') 
                    {
                        $OptionalCondi .= " and CoId='$sel_course' and StuAdmPayCoId='$sel_course'";
                    }
                    else
                    {
                        $OptionalCondi .= " and CoId='$sel_course'";
                    }
                }
                else
                {
                    $OptionalCondi .= " AND payres.CoId IN ( '" . implode($ArrOfCourseId, "', '") . "' )";
                }

                if ($EmId != '') 
                {
                    if ($Module == 'AF') 
                    {
                        $OptionalCondi .= " and EmId='$EmId' and StuAdmPayEmId='$EmId' ";
                    }
                    else
                    {
                        $OptionalCondi .= " and EmId='$EmId'";
                    }
                    
                }

                if ($Module == 'AF') 
                {
                    $PaidStuSql = "SELECT StuId ,PaymentId,InitiateTime from PaymentResponse as payres  JOIN StuAdmPaymentDetails ON StuId = StuAdmPayStuId and PaymentId = StuAdmPayResId  where SnNo='$sel_session' and StuAdmPaySnNo='$sel_session' and Module='$Module' and StuAdmPayModule='$Module' and StuAdmPaidStat='1' and StuAdmPayStat='1' and PaymentStat='1' $OptionalCondi $DateCondition";
                }
                else
                {
                    $PaidStuSql = "SELECT StuId ,PaymentId from PaymentResponse as payres where SnNo='$sel_session' and Module='$Module' AND PaymentStat='1' $OptionalCondi $DateCondition";
                }
            }
          
            // echo $PaidStuSql; echo "<br>";
            $PaidStuRes = fexecute($PaidStuSql);
            while($PaidStuRow = farray_fetch($PaidStuRes))
            {
                $ArrOfPaidStud[] = $PaidStuRow['StuId'];
                $ArrOfPaidAutoPayId[] = $PaidStuRow['PaymentId'];
            }
            
            $ImplodeArrOfPaidStud = "'".implode("','", $ArrOfPaidStud)."'";
            $ImplodeArrOfPaidAutoPayId = "'".implode("','", $ArrOfPaidAutoPayId)."'";


            $PayStatusCondi = " and  payres.PaymentStat ='1' and payres.StuId IN ($ImplodeArrOfPaidStud) and payres.PaymentId IN($ImplodeArrOfPaidAutoPayId)";
        

            if ($Module!="")
            {
                $PayResponseSql = "SELECT distinct(per.StuId),per.StuFirstNameEng,per.StuMidNameEng,per.StuLastNameEng,per.StuRgNo,per.StuAppNo,per.StuUniqId,per.StuSnNo,per.StuGender,per.StuLoginId,payres.PaymentId,payres.PaymentTxnNo,payres.PaymentAmnt,payres.PaymentTime,payres.PaymentStat,payres.PaymentMsg,payres.PaymentDate,payres.PaymentServiceId,payres.PaymentId,payres.PaymentRefId,payres.PaymentTxnId,payres.PaymentBy,payres.Msg,payres.CoId,payres.EmId,payres.CgId,payres.InitiateTime from  TabStuPersonal as per join PaymentResponse as payres ON per.StuId = payres.StuId  where per.StuStat='1' and payres.Module='$Module' $PayStatusCondi $DateCondition $SearchCondi order by payres.InitiateTime DESC";
            }

            $Query =  $PayResponseSql . " limit " . $start . "," . $perPage->perpage;
            $StuCount=$start;

            $ResPayResponse = fexecute($Query);
            unset($StuHeadId);
            unset($ExpldStuHeadAmt);
            while($RowPayResponse = farray_fetch($ResPayResponse))
            {
                $StuCount++;
                $PaymentStatus = "";
                extract($RowPayResponse);
                if ($PaymentStat=="1"){ $PaymentStatus = "Success"; }
                elseif ($PaymentStat=="0"){ $PaymentStatus = "Failed"; }

                if ($PaymentBy=="0"){ $PaymentBy = $StuLoginId; }
                
                $StuName=$StuFirstNameEng." ".$StuMidNameEng." ".$StuLastNameEng;
                $UserName=get_val("SELECT uname FROM `CtLogin` where login_id='$StuLoginId' limit 1","uname");


                $BrId = GetCfBrId($EmId);
                $StuCoName = $ArrOfCourseMaster[$CoId]['CourseName'];
                $SECTION_CODE = $ArrOfCourseMaster[$CoId]["CoSpSub"];
                $StuCollegeName = $ArrOfClgMaster[$CgId]['CgName'];
                $StuCollegeCode = $ArrOfClgMaster[$CgId]['CgCode'];
                $CfCgOtherCode = $ArrOfClgMaster[$CgId]['CgOtherCode'];
               
                $PrefixCgCode = get_val("select uname from CtLogin where CgCode='$StuCollegeCode' and (uname like '%EN%' or uname like '%PH%' or uname like '%AR%') limit 1","uname");
                $StuBrName = $ArrOfBranchMaster[$BrId]["branch_name"];
                $StuEmName = $ArrOfEmIdEmName[$EmId];

                $StuAdmFeesChId = get_val("SELECT StuAdmFeesChId FROM StuAdmPaymentDetails where StuAdmPayStuId='$StuId' and StuAdmPaidStat='1' and StuAdmPayStat='1' and StuAdmPayResId='$PaymentId' and StuAdmPayModule='$Module' limit 1","StuAdmFeesChId");

                $ExpldMsg = explode("|", $Msg);
                $BankId = $ExpldMsg[4];

                if ($Module == 'AF') 
                {
                    $AdmFeeChildSql = "SELECT * FROM `StuAdmFeesChild` WHERE `StuAdmFeesChId` = '$StuAdmFeesChId' and StuAdmFeesHeadStat='1' limit 1";
                    $AdmFeeChildRes = fexecute($AdmFeeChildSql);
                    $AdmFeeChildRow = farray_fetch($AdmFeeChildRes);

                    $StuAdmFeesHeadId = str_replace("\n", "", $AdmFeeChildRow['StuAdmFeesHeadId']);
                    $StuHeadId = array_filter(explode('|', $StuAdmFeesHeadId));
                    ///print_r($StuHeadId);

                    $ExpldStuHeadAmt = array_filter(explode('|', $AdmFeeChildRow['StuAdmFeesHeadAmt']));

                    $TdRwSpn = sizeof($StuHeadId)+1;
                
                    foreach ($StuHeadId as $key => $HeadId) 
                    {
                        $HeadCode = get_val("SELECT HeadCode from ExamFeesHead where HeadId='$HeadId' and HeadStat='1' limit 1","HeadCode");
                        $StuHeadAmt = array_filter(explode('*', $ExpldStuHeadAmt[$key]));
                        ///print_r($StuHeadAmt);
                        $HeadAmt = array_sum($StuHeadAmt);
                        if ($key==1) 
                        {
                            $PayTxnNo = $PaymentTxnNo;
                           
                            $PayDt = date('d.m.Y',strtotime($InitiateTime));
                            $PayBankId = $BankId;
                            $PayAmnt = $PaymentAmnt;
                        }
                        else
                        {
                            $PayTxnNo = "";
                            $PayDt = "";
                            $PayBankId = "";
                            $PayAmnt = "";
                        }
                        ?>
                        <tr>
                            <td align="center"><?echo $StuCount;?></td>
                            <td align="center"><?echo $PayDt;?></td>
                            <td align="center"><?echo $StuCollegeCode//$PrefixCgCode//.$CfCgOtherCode//."-".$StuCollegeName;?></td>
                            <td align="left"><?echo $StuName;?></td>
                            <td align="left"><?echo $ModuleDesc ." Fees For ".$StuEmName;?></td>
                            <td align="center"><?echo $SECTION_CODE;?></td>
                            <td align="center"></td>
                            <td align="center"></td>
                            <td align="center"></td>
                            <td align="center" style="mso-number-format:'@';"><?echo $PayTxnNo;?></td>
                            <td align="center"><?echo $PayDt;?></td>
                            <td align="center"><?echo $PayBankId;?></td>
                            <td align="center"><?echo $PayAmnt;?></td>
                            <td align="center"><?echo $HeadCode;?></td>
                            <td align="center"><?echo $HeadAmt;?></td>
                            <td align="center"></td>
                            <td align="center"></td>
                            <td align="center"></td>
                            <td align="center"></td>
                        </tr>
                        <?php
                    }
                }
                else
                {
                    $PayDt = date('d.m.Y',strtotime($InitiateTime));
                    $PayTxnNo = $PaymentTxnNo;
                    $PayBankId = $BankId;
                    $PayAmnt = $PaymentAmnt;
                    ?>
                    <tr>
                        <td align="center"><?echo $StuCount;?></td>
                        <td align="center"><?echo $PayDt;?></td>
                        <td align="center"><?echo $StuCollegeCode//$PrefixCgCode//.$CfCgOtherCode//."-".$StuCollegeName;?></td>
                        <td align="left"><?echo $StuName;?></td>
                        <td align="left"><?echo $ModuleDesc ." Fees For ".$StuEmName;?></td>
                        <td align="center"><?echo $SECTION_CODE;?></td>
                        <td align="center"></td>
                        <td align="center"></td>
                        <td align="center"></td>
                        <td align="center" style="mso-number-format:'@';"><?echo $PayTxnNo;?></td>
                        <td align="center"><?echo $PayDt;?></td>
                        <td align="center"><?echo $PayBankId;?></td>
                        <td align="center"><?echo $PayAmnt;?></td>
                        <td align="center"><?echo $HeadCode;?></td>
                        <td align="center"><?echo $HeadAmt;?></td>
                        <td align="center"></td>
                        <td align="center"></td>
                        <td align="center"></td>
                        <td align="center"></td>
                    </tr>
                    <?php
                }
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