<style type="text/css">
    table thead tr {
        background-color:#d8d6d4;
    }
    table  th {
        font-size:12px;
        padding:3px !important;
        padding-left:05px !important;
    }
    table tbody td {
        font-size:12px;
        padding:2px !important;
        padding-left:05px !important;
    }
</style>
<table>
<?php
if($_SESSION['CgId']!='')
{
    $sel_college=$_SESSION['CgId'];
}
if($sel_course!=''){ $CourseComboCondition=" and CfCoId='$sel_course' limit 1"; }
//query to get all the courses if course selection is empty
$SqlCourseMaster="select CfCoId, CoName from Courses where CfFcId='$sel_faculty' and EntryStat='1' $CourseComboCondition";
$ResCourseMaster=fexecute($SqlCourseMaster);
while($GetCourseMaster=farray_fetch($ResCourseMaster))
{
    extract($GetCourseMaster);
    $ArrOfCfCoId[]=$CfCoId;
    $ArrOfCoName[]=$CoName;
    $ArrOfCoIdCoName[$CfCoId]=$CoName;
}

if($sel_branch!=''){ $BranchComboCondition=" and CfBrId='$sel_branch' limit 1"; }
//query to get all the branches if branch selection is empty
$SqlBranchMaster="select CfBrId, branch_name, pattern_name from branch where CfCoId IN ( '" . implode($ArrOfCfCoId, "', '") . "' ) and EntryStat='1' $BranchComboCondition";
$ResBranchMaster=fexecute($SqlBranchMaster);
while($GetBranchMaster=farray_fetch($ResBranchMaster))
{
    extract($GetBranchMaster);
    $ArrOfBrId[]=$CfBrId;
    $ArrOfBrName[]=$branch_name;
    $ArrOfBrIdBrName[$CfBrId]=$branch_name;
}

if($EmId!=''){ $ExamComboCondition=" and EmId='$EmId' limit 1"; }
//query to get all the exams if exam selection is empty
$SqlExamMaster="select EmId, EmName, CfBrId, CfCoId from Exams where CfBrId IN ( '" . implode($ArrOfBrId, "', '") . "' ) and CfCoId IN ( '" . implode($ArrOfCfCoId, "', '") . "' ) and EntryStat='1' $ExamComboCondition";
$ResExamMaster=fexecute($SqlExamMaster);
while($GetExamMaster=farray_fetch($ResExamMaster))
{
    extract($GetExamMaster);
    $ArrOfEmId[]=$EmId;
    $ArrOfEmName[]=$EmName;
    $ArrOfEmIdEmName[$EmId]=$EmName;
    $ArrOfEmIdBrName[$EmId]=$ArrOfBrIdBrName[$CfBrId];
    $ArrOfEmIdCrName[$EmId]=$ArrOfCoIdCoName[$CfCoId];
}

if($sel_subject!=''){ $SubjectComboCondition=" and EsId='$sel_subject' limit 1"; }
//query to get all the subjects if subject selection is empty
$SqlExamSub="select EsId, EsName from ExamSub where EsEmId IN ( '" . implode($ArrOfEmId, "', '") . "' ) and EntryStat='1' $SubjectComboCondition";
$ResExamSub=fexecute($SqlExamSub);
while($GetExamSub=farray_fetch($ResExamSub))
{
    extract($GetExamSub);
    $ArrOfEsId[]=$EsId;
    $ArrOfEsName[]=$EsName;
    $ArrOfEsIdEmName[$EsId]=$EsName;
}

if($sel_college!=''){ $CollegeComboCondition=" and CgId='$sel_college' limit 1"; }
//query to get all the colleges if college selection is empty
$SqlCollegeMaster="select CgCode, CgName, CgId from Colleges where EntryStat='1' $CollegeComboCondition";
$ResCollegeMaster=fexecute($SqlCollegeMaster);
while($GetCollegeMaster=farray_fetch($ResCollegeMaster))
{
    extract($GetCollegeMaster);
    $ArrOfCgId[]=$CgId;
    $ArrOfCgIdCgName[$CgId]=$CgCode." - ".$CgName;
}

//query to fetch registered answersheet
$SqlRegAnsData="select AnsExmBarcode, AnsBNo, ChildEsId, CapCentId, AnsBundleNo from AnsExmPrintMaster where SnNo='$sel_session' and ExmId='$ExmId' and EmId IN ( '" . implode($ArrOfEmId, "', '") . "' ) and EsId IN ('" . implode($ArrOfEsId, "', '") . "') and CapCentId IN ('" . implode($ArrOfCgId, "', '") . "') and AnsBundleStat='1' and AnsStat='1' and EntryStat='1'";
$ResRegAnsData=fexecute($SqlRegAnsData);
while($GetRegAnsData=farray_fetch($ResRegAnsData))
{
    extract($GetRegAnsData);
    $ArrOfCombination[]=$ChildEsId."_".$CapCentId."_".$AnsBundleNo;
    $ArrOfAnsSheetBNO[]=$AnsBNo;
    $ArrOfAnsSheetBNO1[$AnsExmBarcode]=$AnsBNo;
}

//query to get marks id of all the combinations
$SqlCtStuMarkMaster="select MarksId, ChildEsId from CtStuMarkMaster where ExmId='$ExmId' and EmId IN ( '" . implode($ArrOfEmId, "', '") . "' ) and EsId IN ('" . implode($ArrOfEsId, "', '") . "')";
$ResCtStuMarkMaster=fexecute($SqlCtStuMarkMaster);
while($GetCtStuMarkMaster=farray_fetch($ResCtStuMarkMaster))
{
    extract($GetCtStuMarkMaster);
    $ArrOfMarksMasterChildEsId[$ChildEsId]=$MarksId;
    $ArrOfMarksMasterMarksId[$MarksId]=$ChildEsId;
}

//Marks entry examiner wise
$SqlMarksEntryTrack="select a.Barcode, a.EntryFlag, b.AnsBNo, b.AnsBundleNo, b.CapCentId, b.ChildEsId from CtStuMarkEntry as a inner join AnsExmPrintMaster as b on a.RgNo=b.EfRgId and a.BarCode=b.AnsExmBarcode and a.EntryFlag!='N' and b.ExmId='$ExmId' and EvalType='$EvalType' and b.EmId IN ( '" . implode($ArrOfEmId, "', '") . "' ) and b.EsId IN ('" . implode($ArrOfEsId, "', '") . "') ";
$ResMarksEntryTrack=fexecute($SqlMarksEntryTrack);
while($GetMarksEntryTrack=farray_fetch($ResMarksEntryTrack))
{
    extract($GetMarksEntryTrack);

    //this array is used to find out marks entery, verification and confirmation status
    $BundleWiseCount[]=$CapCentId."-".$ChildEsId."-".$AnsBundleNo."-".$EntryFlag;
    $ArrEntryBNo[$CapCentId."-".$ChildEsId."-".$AnsBundleNo."-".$EntryFlag."-".$AnsBNo]=$AnsBNo;
}

$BundleWiseCountEntryVerifyConfirm = array_count_values($BundleWiseCount);

//query to fetch bundle details
$SqlBundleMaster="select BundleId, EmId, EsId, ChildEsId, CapCentId, BundleNo, BundleSize, BundleSizeReg from BundleMaster where SnNo='$sel_session' and ExmId='$ExmId' and EmId IN ( '" . implode($ArrOfEmId, "', '") . "' ) and EsId IN ('" . implode($ArrOfEsId, "', '") . "') and CapCentId IN ('" . implode($ArrOfCgId, "', '") . "') and BundleStat='1' and EntryStat='1' order by EmId, EsId, ChildEsId, CapCentId, BundleNo asc";
$ResBundleMaster=fexecute($SqlBundleMaster);
while($GetBundleMaster=farray_fetch($ResBundleMaster))
{
    extract($GetBundleMaster);

    $MarksCnfrmCount=0;
    $MarksVerifCount=0;
    $MarksEntryCount=0;
    
    $MarksCnfrmCount=$BundleWiseCountEntryVerifyConfirm[$CapCentId."-".$ChildEsId."-".$BundleNo."-E"];
    $MarksVerifCount=$BundleWiseCountEntryVerifyConfirm[$CapCentId."-".$ChildEsId."-".$BundleNo."-C"];
    $MarksEntryCount=$BundleWiseCountEntryVerifyConfirm[$CapCentId."-".$ChildEsId."-".$BundleNo."-V"];

    if($BundleSizeReg==''){ $BundleSizeReg=0; }
    if($AlreadyVisitedComb[$CapCentId."_".$EmId."_".$ChildEsId]=='')
    {
        $AlreadyVisitedComb[$CapCentId."_".$EmId."_".$ChildEsId]=$BundleId;
        ?>
        <script>
            $("#TotBundle_<?php echo $IdRand; ?>").text("<?php echo $TotalBundleCount; ?>");
            $("#CompBundle_<?php echo $IdRand; ?>").text("<?php echo $TotalBundleRegComplete; ?>");
            $("#PartBundle_<?php echo $IdRand; ?>").text("<?php echo $TotalBundleRegPartial; ?>");
            $("#PendBundle_<?php echo $IdRand; ?>").text("<?php echo $TotalBundleRegNot; ?>");
        </script>
        <?php $IdRand=rand(10,1000);?>
        </table>
        <table id="myTable" width="100%" class="table mytable table-hover table-bordered" style="margin-bottom:10px;font-weight:bold;">
            <tr>
                <th width="50%"><? echo "CAP Center : ".$ArrOfCgIdCgName[$CapCentId]; ?></th>
                <th width="50%"><? echo "Course : ".$ArrOfEmIdCrName[$EmId]; ?></th>
            </tr>
            <tr>
                <th><? echo "Branch : ".$ArrOfEmIdBrName[$EmId]; ?></th>
                <th><? echo "Exam : ".$ArrOfEmIdEmName[$EmId]; ?></th>
            </tr>
            <tr>
                <th><? echo "Subject : ".$ArrOfEsIdEmName[$EsId]; ?></th>
                <th><? echo "Subject Details : ".implode("|",GetHeaderName($ChildEsId,'','1')); ?></th>
            </tr>
        </table>
        <table id="myTable" width="100%" class="table mytable table-hover table-bordered" style="margin-bottom:10px;font-weight:bold;">
            <tr>
                <th width="25%"><? echo "Total No. of Bundles : <span id='TotBundle_$IdRand'></span>"; ?></th>
                <th width="25%"><? echo "Completely Registered Bundle : <span id='CompBundle_$IdRand'></span>"; ?></th>
                <th width="25"><? echo "Partially Registered Bundle : <span id='PartBundle_$IdRand'></span>"; ?></th>
                <th width="25"><? echo "Not Registered Bundle : <span id='PendBundle_$IdRand'></span>"; ?></th>
            </tr>
        </table>
        <table id="myTable" width="100%" class="table mytable table-hover table-bordered">
        <tr style="font-weight:bold;">
            <th width="05%" style="text-align:center;">No.</th>
            <th width="06%" style="text-align:center;">Bundle No.</th>
            <th width="06%" style="text-align:center;">Bundle Size</th>
            <th width="06%" style="text-align:center;">Registered</th>
            <!-- <th width="08%" style="text-align:center;">Not Registered</th> -->
            <th width="08%" style="text-align:center;">Marks Entered</th>
            <th width="08%" style="text-align:center;">Marks Verified</th>
            <th width="10%" style="text-align:center;">Marks Confirmed</th>
            <th width="51%" style="text-align:center;background:white !important;"><font color='black'>Answersheets BNo. [ Color -> </font><font color='Black'>Black : Marks Entered</font><font color='Blue'>, Blue : Marks Verified,</font><font color='Green'> Green : Marks Confirmed  ]</font></th>
        </tr>
        <?php
        $TotalBundleCount=0;
        $TotalBundleRegComplete=0;
        $TotalBundleRegPartial=0;
        $TotalBundleRegNot=0;
    }    
    ?>
    <tr>
        <td style="text-align:center;"><?php echo ++$SrNo; ?></td>
        <td style="text-align:center;"><?php echo $BundleNo; ?></td>
        <td style="text-align:center;"><?php echo $BundleSize; ?></td>
        <td style="text-align:center;"><?php echo $BundleSizeReg; ?></td>
        <!-- <td style="text-align:center;"><?php echo $BundleSize-$BundleSizeReg; ?></td> -->
        <td style="text-align:center;"><?php echo $MarksEntryCount+$MarksVerifCount+$MarksCnfrmCount; ?></td>
        <td style="text-align:center;"><?php echo $MarksVerifCount+$MarksCnfrmCount; ?></td>
        <td style="text-align:center;"><?php echo $MarksCnfrmCount; ?></td>
        <td style="text-align:left;"><b>
            <?php foreach($ArrEntryBNo as $IndexOfBNO => $SingleCombination){ if(strpos($IndexOfBNO, $CapCentId."-".$ChildEsId."-".$BundleNo."-V") !== false){echo "<font color='black'>".$SingleCombination.", </font>"; }}?>
            <?php foreach($ArrEntryBNo as $IndexOfBNO => $SingleCombination){ if(strpos($IndexOfBNO, $CapCentId."-".$ChildEsId."-".$BundleNo."-C") !== false){echo "<font color='blue'>".$SingleCombination.", </font>"; }}?>
            <?php foreach($ArrEntryBNo as $IndexOfBNO => $SingleCombination){ if(strpos($IndexOfBNO, $CapCentId."-".$ChildEsId."-".$BundleNo."-E") !== false){echo "<font color='green'>".$SingleCombination.", </font>"; }}?>
        </b></td>
    </tr>
    <?php
    $TotalBundleCount++;
    if($BundleSize==$BundleSizeReg){ $TotalBundleRegComplete++; }
    if($BundleSize!=$BundleSizeReg and $BundleSizeReg>0){ $TotalBundleRegPartial++; }
    if($BundleSize!=$BundleSizeReg and $BundleSizeReg==0){ $TotalBundleRegNot++; }

}
?>
<script>
    setTimeout(function(){ $("#TotBundle_<?php echo $IdRand; ?>").text("<?php echo $TotalBundleCount; ?>"); }, 3000);
    setTimeout(function(){ $("#CompBundle_<?php echo $IdRand; ?>").text("<?php echo $TotalBundleRegComplete; ?>"); }, 3000);
    setTimeout(function(){ $("#PartBundle_<?php echo $IdRand; ?>").text("<?php echo $TotalBundleRegPartial; ?>"); }, 3000);
    setTimeout(function(){ $("#PendBundle_<?php echo $IdRand; ?>").text("<?php echo $TotalBundleRegNot; ?>"); }, 3000);
</script>