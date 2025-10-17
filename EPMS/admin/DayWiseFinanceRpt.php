<?php
$View = $_REQUEST['A'];
// if ($View=="PDF" OR $View == 'EXCEL') 
// {
//     include 'DayWiseFinanceTbl.php';
// }
// exit;

// **************** NOT IN USE ***********************
ob_start();
$TimeStamp=date('Y-m-d');
$XLMode='True';
$JqueryInclude='1';
$TableStyle = ' border="1" style="width:100%!important;border-collapse: collapse;" ';
$TblRowLeftSty = '';
$TblRowCenterSty = '';
require_once("../shared/shared_files.php");
require_once("numtoword.php");
ini_set("memory_limit", "-1");
set_time_limit(0);
define('SECTION_CODE', '1');
/* ********** Masters ********** */
    unset($ArrOfCourseId);
    unset($ArrOfCourseMaster);
    if ($sel_faculty != '') { $FacCondi = " AND CfFcId = '$sel_faculty'"; }
    $SqlCourseMaster="select CfCoId, CoName, CoSpSub from Courses where EntryStat=1 $FacCondi";
    $ResCourseMaster=fexecute($SqlCourseMaster);
    while($GetCourseMaster=farray_fetch($ResCourseMaster)){
        extract($GetCourseMaster);
        $ArrOfCourseMaster[$CfCoId]=array('CourseId'=>$CfCoId,'CourseName'=>$CoName,'CoSpSub'=>$CoSpSub);
        $ArrOfCourseId[]=$CfCoId;
    }
    // Branch Master
    unset($ArrOfBranchId);
    unset($ArrOfBranchMaster);
    $SqlBranchMaster="select CfBrId, branch_name, pattern_name from branch where CfCoId IN ( '" . implode($ArrOfCourseId, "', '") . "' ) and EntryStat=1 order by CfCoId";
    $ResBranchMaster=fexecute($SqlBranchMaster);
    while($GetBranchMaster=farray_fetch($ResBranchMaster)){
        extract($GetBranchMaster);
        $ArrOfBranchMaster[$CfBrId]=array('CfBrId'=>$CfBrId,'branch_name'=>$branch_name,'pattern_name'=>$pattern_name);
        $ArrOfBranchId[$CfBrId]=$CfBrId;
    }
    // Exam Master
    unset($ArrOfEmIdEmName);
    if($EmId!=''){ $ExamComboCondition=" and EmId='$EmId' limit 1"; }
    $SqlExamMaster="select EmId AS MastEmId, EmName, CfBrId, CfCoId from Exams where CfBrId IN ( '" . implode($ArrOfBranchId, "', '") . "' ) and CfCoId IN ( '" . implode($ArrOfCourseId, "', '") . "' ) and EntryStat='1' $ExamComboCondition";
    $ResExamMaster=fexecute($SqlExamMaster);
    while($GetExamMaster=farray_fetch($ResExamMaster))
    {
        extract($GetExamMaster);
        $ArrOfEmIdEmName[$MastEmId]=$EmName;
    }

    unset($ArrOfCgId);
    unset($ArrOfClgMaster);
    $SqlClgMaster="select CgId, CgName, CgCode, CfCgOtherCode from Colleges where EntryStat=1";
    $ResClgMaster=fexecute($SqlClgMaster);
    while($GetClgMaster=farray_fetch($ResClgMaster))
    {
        extract($GetClgMaster);
        $ArrOfCgId[] = $CgId;
        $ArrOfClgMaster[$CgId]= array('CgName' => $CgCode." - ".$CgName, 'CgCode' => $CgCode,'CgOtherCode' => $CfCgOtherCode);
    }
    $ArrOfCgId=array_filter($ArrOfCgId);

    unset($ArrOfEmFeeHead);
    $EmFeeHeadMast = "SELECT HeadId,HeadCode FROM `ExamFeesHead` WHERE EntryStat = 'E' AND HeadStat = 1";
    $ResEmFeeHeadMast=fexecute($EmFeeHeadMast);
    while($GetEmFeeHeadMast=farray_fetch($ResEmFeeHeadMast))
    {
        extract($GetEmFeeHeadMast);
        $ArrOfEmFeeHead[$HeadId] = $HeadCode;
    }
/* ********** Masters ********** */
/* ********** Reports ********** */
$CollegeName = $ArrOfClgMaster[$CgId]['CgName'];
$CollegeCode = $ArrOfClgMaster[$CgId]['CgCode'];
$SnName=GetSnName($sel_session);
$CoName=$ArrOfCourseMaster[$sel_course]['CourseName'];
$BrName=$ArrOfBranchMaster[$sel_branch]['branch_name'].' - '.$ArrOfBranchMaster[$sel_branch]['pattern_name'];
$EmName=$ArrOfEmIdEmName[$EmId];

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
	        		<h3>DayWise Finance Report</h3>
                    <h4>'.$MasterDes.'</h4>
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
elseif ($View=="EXCEL")
{ 
    header("Content-type: application/octet-stream");  
    header("Content-Disposition: attachment; filename=DayWiseFinanceReport_".$TimeStamp.".xls");  
    header("Pragma: no-cache");  
    header("Expires: 0");  
    ?>
    <table  border="1" width="100%" style="border-collapse: collapse;">
        <tbody>
            <tr>
                <!-- <td align="center"><img src="<?php ///echo UNIVERSITY_LOGO;?>" height="08%" width="08%" /></td> -->
                <td align="center" colspan="19">
                    <h3><?php echo UNIVERSITY_NAME_HALLTICKET;?></h3>
                </td>
            </tr>
        </tbody>
    </table>
    <table  border="1" width="100%" style="border-collapse: collapse;">
        <tbody>
            <tr>
                <td align="center" colspan="19">
                    <h3>DayWise Finance Report</h3>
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
                            if ($ExmId != '') 
                            {
                                echo "Examination : ". GetExmName($ExmId); echo "<br>";
                            }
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
<html>
<body>
    <table <?php echo $TableStyle; ?>>
    <thead>
        <tr>
            <?php 
            if ($View!="PDF" AND $View != 'EXCEL')
            {
                ?>
                <caption><p id="TotalRec">Total : </p></caption>
                <?php 
            }
            ?>
            <th <?php echo $TblRowCenterSty; ?> rowspan="2">Receipt SrNo</th>
            <th <?php echo $TblRowLeftSty; ?> rowspan="2">Receipt / Transaction Date</th>
            <th <?php echo $TblRowLeftSty; ?> rowspan="2">Received From Code</th>
            <th <?php echo $TblRowLeftSty; ?> rowspan="2">Received From <br>(Name)</th>
            <th <?php echo $TblRowLeftSty; ?> rowspan="2">Description</th>
            <th <?php echo $TblRowCenterSty; ?> rowspan="2">Section Code</th>
            <th <?php echo $TblRowCenterSty; ?> rowspan="2">Is Aided Transaction</th>
            <th <?php echo $TblRowCenterSty; ?> rowspan="2">Cash Amount</th>
            <th <?php echo $TblRowCenterSty; ?> colspan="5">Instrument</th>
            <th <?php echo $TblRowCenterSty; ?> colspan="2">Ledger</th>
            <th <?php echo $TblRowCenterSty; ?> colspan="4">OUTPUT DATA</th>
        </tr>
        <tr>
            <th <?php echo $TblRowCenterSty; ?>>Type</th>
            <th <?php echo $TblRowCenterSty; ?>>Number</th>
            <th <?php echo $TblRowCenterSty; ?>>Date</th>
            <th <?php echo $TblRowCenterSty; ?>>Name Of Bank</th>
            <th <?php echo $TblRowCenterSty; ?>>Amount</th>
            <th <?php echo $TblRowCenterSty; ?>>Code</th>
            <th <?php echo $TblRowCenterSty; ?>>Amount</th>
            <th <?php echo $TblRowCenterSty; ?>>Receipt No</th>
            <th <?php echo $TblRowCenterSty; ?>>Receipt Amount</th>
            <th <?php echo $TblRowCenterSty; ?>>System Data</th>
            <th <?php echo $TblRowCenterSty; ?>>Remark</th>
        </tr>
    </thead>
    <tbody>
        <?php
            if ($View!='PDF' AND $View!='EXCEL') 
            {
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
            }

            $PaymentGateway = PARAM_CONFIG_MODE;
            $StuCount = 0;
                     
            $Module=get_val("SELECT CdCode FROM `codes` WHERE `CdType`='FormType' and CdId='$FeeFormType' limit 1","CdCode");
            $ModuleDesc=get_val("SELECT CdDesc FROM `codes` WHERE `CdType`='FormType' and CdId='$FeeFormType' limit 1","CdDesc");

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
                $From =date('Y-m-d',strtotime($FromDate));
                if (!empty($ToDate)) 
                {
                    $To =date('Y-m-d',strtotime($ToDate));
                }
                if ($From != '' AND $To != '') 
                {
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
                    $PaidStuSql = "SELECT StuId AS PRStuId ,PaymentId AS PRPaymentId, InitiateTime AS PRInitiateTime, payres.PaymentTxnNo AS PRPaymentTxnNo, payres.PaymentAmnt AS PRPaymentAmnt, payres.PaymentTime AS PRPaymentTime, payres.PaymentStat AS PRPaymentStat, payres.PaymentMsg AS PRPaymentMsg, payres.PaymentDate AS PRPaymentDate, payres.PaymentServiceId AS PRPaymentServiceId, payres.PaymentRefId AS PRPaymentRefId, payres.PaymentTxnId AS PRPaymentTxnId, payres.PaymentBy AS PRPaymentBy, payres.Msg AS PRMsg, payres.CoId AS PRCoId, payres.EmId AS PREmId, payres.CgId AS PRCgId, StuAdmFeesChId from PaymentResponse as payres  JOIN StuAdmPaymentDetails ON StuId = StuAdmPayStuId and PaymentId = StuAdmPayResId  where SnNo='$sel_session' and StuAdmPaySnNo='$sel_session' and Module='$Module' and StuAdmPayModule='$Module' and StuAdmPaidStat='1' and StuAdmPayStat='1' and PaymentStat='1' $OptionalCondi $PayStatusCondi $DateCondition $SearchCondi order by payres.InitiateTime DESC";
                }
                else
                {
                    $PaidStuSql = "SELECT StuId AS PRStuId ,PaymentId AS PRPaymentId, InitiateTime AS PRInitiateTime, payres.PaymentTxnNo AS PRPaymentTxnNo, payres.PaymentAmnt AS PRPaymentAmnt, payres.PaymentTime AS PRPaymentTime, payres.PaymentStat AS PRPaymentStat, payres.PaymentMsg AS PRPaymentMsg, payres.PaymentDate AS PRPaymentDate, payres.PaymentServiceId AS PRPaymentServiceId, payres.PaymentRefId AS PRPaymentRefId, payres.PaymentTxnId AS PRPaymentTxnId, payres.PaymentBy AS PRPaymentBy, payres.Msg AS PRMsg, payres.CoId AS PRCoId, payres.EmId AS PREmId, payres.CgId AS PRCgId from PaymentResponse as payres where SnNo='$sel_session' and ExmId = '$ExmId' and Module='$Module' AND PaymentStat='1' $OptionalCondi $PayStatusCondi $DateCondition $SearchCondi order by payres.InitiateTime DESC";
                }
            }
            // echo $PaidStuSql; echo "<br>";
            unset($ArrOfPaidStud);
            $PaidStuRes = fexecute($PaidStuSql);
            while($PaidStuRow = farray_fetch($PaidStuRes))
            {
                extract($PaidStuRow);
                $ArrOfPaidStud[] = $PRStuId; 
                $PayResMast[$PRStuId] = array('PayResStuId'=>$PRStuId,'PaymentId'=>$PRPaymentId,'PaymentTxnNo'=>$PRPaymentTxnNo,'PaymentAmnt'=>$PRPaymentAmnt,'PaymentTime'=>$PRPaymentTime,'PaymentStat'=>$PRPaymentStat,'PaymentMsg'=>$PRPaymentMsg,'PaymentDate'=>$PRPaymentDate,'PaymentServiceId'=>$PRPaymentServiceId,'PaymentRefId'=>$PRPaymentRefId,'PaymentTxnId'=>$PRPaymentTxnId,'PaymentBy'=>$PRPaymentBy,'Msg'=>$PRMsg,'CoId'=>$PRCoId,'EmId'=>$PREmId,'CgId'=>$PRCgId,'StuAdmFeesChId'=>$StuAdmFeesChId,'InitiateTime'=>$PRInitiateTime);
            }
            // echo "<pre>"; print_r(count($ArrOfPaidStud)); exit;

            $ImplodeArrOfPaidStud = "'".implode("','", $ArrOfPaidStud)."'";
            $ImplodeArrOfPaidAutoPayId = "'".implode("','", $ArrOfPaidAutoPayId)."'";

            $PayResponseSql = "SELECT per.StuId,per.StuFirstNameEng,per.StuMidNameEng,per.StuLastNameEng,per.StuRgNo,per.StuAppNo,per.StuUniqId,per.StuSnNo,per.StuGender,per.StuLoginId from  TabStuPersonal as per where per.StuStat='1' AND StuId IN ($ImplodeArrOfPaidStud)";

            if ($View!='PDF' AND $View!='EXCEL') 
            {
                $Query =  $PayResponseSql . " limit " . $start . "," . $perPage->perpage;
            }
            else
            {
                $Query = $PayResponseSql;
                $start = 0;
            }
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

                $SinglePRData = $PayResMast[$StuId];
                $StuEmName = $ArrOfEmIdEmName[$SinglePRData['EmId']];

                $StuAdmFeesChId = $SinglePRData['StuAdmFeesChId'];

                $ExpldMsg = explode("|", $SinglePRData['Msg']);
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
                        //$HeadCode = get_val("SELECT HeadCode from ExamFeesHead where HeadId='$HeadId' and HeadStat='1' limit 1","HeadCode");
                        $HeadCode = $ArrOfEmFeeHead[$HeadId];
                        $StuHeadAmt = array_filter(explode('*', $ExpldStuHeadAmt[$key]));
                        ///print_r($StuHeadAmt);
                        $HeadAmt = array_sum($StuHeadAmt);
                        if ($key==1) 
                        {
                            $PayTxnNo = $SinglePRData['PaymentTxnNo'];
                            $PayDt = date('d.m.Y',strtotime($SinglePRData['InitiateTime']));
                            $PayBankId = $BankId;
                            $PayAmnt = $SinglePRData['PaymentAmnt'];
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
                            <td align="left"><?echo $StuName;?></td>
                            <td align="left"><?echo $ModuleDesc ." Fees For ".$StuEmName;?></td>
                            <td align="center"><?echo $SECTION_CODE;?></td>
                            <td align="center"></td>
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
                    $PayDt = date('d.m.Y',strtotime($SinglePRData['InitiateTime']));
                    $PayTxnNo = $SinglePRData['PaymentTxnNo'];
                    $PayBankId = $BankId;
                    $PayAmnt = $SinglePRData['PaymentAmnt'];
                    ?>
                    <tr>
                        <td align="center"><?echo $StuCount;?></td>
                        <td align="center"><?echo $PayDt;?></td>
                        <td align="left"><?echo $StuName;?></td>
                        <td align="left"><?echo $ModuleDesc ." Fees For ".$StuEmName;?></td>
                        <td align="center"><?echo $SECTION_CODE;?></td>
                        <td align="center"></td>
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
            if ($View!='PDF' AND $View!='EXCEL') 
            {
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