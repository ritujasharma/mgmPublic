<?php
require_once("../shared/shared_files.php");
require_once("../shared/pagination.class.php");
extract($_POST);

// Pagination Code
$perPage = new PerPage("50");
$paginationlink = "StuDegreeCertiTbl.php?page=";
$formid='#BarcodeAttend';
$responseid='#StudentList';
$loaderclass='.body_overlay';
$page = 1;
if(!empty($_REQUEST["page"]))
{
    $page = $_REQUEST["page"];
}
$start = ($page-1)*$perPage->perpage;
if($start < 0) { $start = 0; }

$PagiCondi=" limit " . $start . "," . $perPage->perpage;
// Pagination Code

//exam master
$SqlExams="select EmSrNo, EmId, EmName, EmConv from Exams where CfCoId=$sel_course and CfBrId=$sel_branch and EntryStat=1";
$ResExams=fexecute($SqlExams);
while($GetExams=farray_fetch($ResExams))
{
    extract($GetExams);
    $ArrOfAllEmId[]=$EmId;
    $ArrOfAllEmIdSrNo[$EmId]=$EmSrNo;
    if($EmConv=='Y')
    {
        $ConvEmId=$EmId;
    }
}

//hallticket eligible students
$SqlWrkFlwData="select RgNo from CtStuWrkFlwElgMaster where ElgStat=1 and ExmId=$ExmId and EmId=$EmId and CgId=$sel_college and WrkFlwId=5 and ElgStat=1";
$SqlWrkFlwStuData=$SqlWrkFlwData.$PagiCondi;
$ResWrkStuFlwData=fexecute($SqlWrkFlwStuData);
while($GetWrkFlwStuData=farray_fetch($ResWrkStuFlwData))
{
    extract($GetWrkFlwStuData);
    $ArrOfStudRgNo[]=$RgNo;
}

//fetch data of all exams
$SqlExamForms="select EfId, AfId, EfFormNo, EfEmId, EfRgId, EfRollNo, EfResult from ExamForms where EfCgId=$sel_college and EfRgId IN ('" . implode($ArrOfStudRgNo, "', '") . "') and EfEmId IN ('" . implode($ArrOfAllEmId, "', '") . "') order by EfId desc";
$ResExamForms=fexecute($SqlExamForms);
while($GetExamForms=farray_fetch($ResExamForms))
{
    extract($GetExamForms);
    if($EfResult==''){ $EfResult='F'; }

    if($EfResult=='P'){ $EfResultShow='<font color="green">Pass</font>'; }
    elseif($EfResult=='F'){ $EfResultShow='<font color="red">Fail</font>'; }

    if($ArrOfAlready[$EfRgId."_".$EfEmId]=='')
    {
        $ArrOfAlready[$EfRgId."_".$EfEmId]=$EfResultShow;
        $ArrOfStudData[]=array('EfEmId'=>$EfEmId, 'EfId'=>$EfId, 'AfId'=>$AfId, 'EfFormNo'=>$EfFormNo, 'EfRgId'=>$EfRgId, 'EfRollNo'=>$EfRollNo, 'EfResult'=>$EfResult);
    }
}

//query to fectch student names
if(PARAM_CONFIG_MODE=='MUHS' or PARAM_CONFIG_MODE=='SSUHS')
{
    $NameColumns="FullName";
}
elseif(PARAM_CONFIG_MODE=='MGM')
{
    $NameColumns="Name";
}
else
{
    $NameColumns="concat(Name,' ',Father,' ',CfLastName)";
}

$SqlIcrName="select RgNo, $NameColumns as StudentName from icrregnforms where RgNo IN ( '" . implode($ArrOfStudRgNo, "', '") . "' )  and CgId=$sel_college and CfCoId='$sel_course'";
$ResIcrName=fexecute($SqlIcrName);
while($GetIcrName=farray_fetch($ResIcrName))
{
    extract($GetIcrName);
    $ArrOfStudNames[$RgNo]=$StudentName;
}

$SqlExistingApproval="select Id, RgNo, CertInfo, EntryStatus, EntryFlag from CertForms where ExmId=$ExmId and EmId=$ConvEmId and CgId=$sel_college and CertId=$CertId and RgNo IN ( '" . implode($ArrOfStudRgNo, "', '") . "' )";
$ResExistingApproval=fexecute($SqlExistingApproval);
while($GetExistingApproval=farray_fetch($ResExistingApproval))
{
    extract($GetExistingApproval);
    $ArrOfApprovalAutoId[$RgNo]=$Id;
    $ArrOfApprovalData[$RgNo]=$CertInfo;
    $ApprovalStatus[$RgNo]=$EntryStatus;
    $PaymentStatus[$RgNo]=$EntryFlag;
}
?>
<center>
<table id="myTable" class="table table-hover" style="margin-top:10px;width:100%;">
    <thead>
    <tr>
        <th width="05%" style="text-align:center">No.</th>
        <th width="08%" style="text-align:center">PR No.</th>
        <th width="08%" style="text-align:center">Seat No.</th>
        <th width="20%" style="text-align:left">Candidate Name</th>
        <?php
        foreach($ArrOfAllEmIdSrNo as $SingleEmSrNo)
        {
            ?><th style="text-align:center"><?php echo "Exam Sr No. ".$SingleEmSrNo; ?></th><?php
        }
        ?>
        <th width="10%" style="text-align:center">
            <input type="button" style="width:100px;" id="SelectAll" value="Select All" class="btn btn-primary btn-xs" onclick="FuncSelectAll()" />
        </th>
    </tr>
    </thead>
    <tbody>
        <?php
        $Counter=0;
        if ($page==1) {$Counter = 1;}else{$Counter=$start+1;}
        foreach($ArrOfStudData as $SingleStudData)
        {
            $StudentEmId=$SingleStudData['EfEmId'];
            $StudentResult=$SingleStudData['EfResult'];

            //show record if candidate is passed in convocation examination
            if($ConvEmId==$StudentEmId and $StudentResult=='P')
            {
                $StudentNotElgForDegCert=0;
                $StudentRgNo=$SingleStudData['EfRgId'];
                $StudentRoll=$SingleStudData['EfRollNo'];
                $StudentEfId=$SingleStudData['EfId'];
                $StudentForm=$SingleStudData['EfFormNo'];
                $StudentAfId=$SingleStudData['AfId'];
                ?>
                <input type="hidden" name="HidAllRgNo[]" id="HidAllRgNo[]" value="<?php echo $StudentRgNo; ?>">
                <input type="hidden" name="HidAllRoll[]" id="HidAllRoll[]" value="<?php echo $StudentRoll; ?>">
                <input type="hidden" name="HidAllEfId[]" id="HidAllEfId[]" value="<?php echo $StudentEfId; ?>">
                <input type="hidden" name="HidAllAfId[]" id="HidAllAfId[]" value="<?php echo $StudentAfId; ?>">
                <input type="hidden" name="HidAllForm[]" id="HidAllForm[]" value="<?php echo $StudentForm; ?>">
                <input type="hidden" name="HidAllDetails[]" id="HidAllDetails[]" value='<?php echo $ArrOfApprovalData[$StudentRgNo]; ?>'>
                <input type="hidden" name="HidAllAutoId[]" id="HidAllAutoId[]" value='<?php echo $ArrOfApprovalAutoId[$StudentRgNo]; ?>'>
                <tr>
                    <td style="text-align:center"><?php echo $Counter++; ?></td>
                    <td style="text-align:center"><?php echo $StudentRgNo; ?></td>
                    <td style="text-align:center"><?php echo $StudentRoll; ?></td>
                    <td style="text-align:left"><?php echo $ArrOfStudNames[$StudentRgNo]; ?></td>
                    <?php
                    //pass fail status of student for each exam
                    foreach($ArrOfAllEmIdSrNo as $IndexEmId => $SingleEmSrNo)
                    {
                        //if student cleared all examination then only show action checkbox
                        if($ArrOfAlready[$StudentRgNo."_".$IndexEmId]=='Pass')
                        {
                            $StudentNotElgForDegCert=1;
                        }

                        if($ArrOfAlready[$StudentRgNo."_".$IndexEmId]==''){ $ArrOfAlready[$StudentRgNo."_".$IndexEmId]='<font color="red">NA</font>'; }
                        ?><td style="text-align:center;font-weight:bold;"><?php echo $ArrOfAlready[$StudentRgNo."_".$IndexEmId]; ?></td><?php
                    }
                    ?>
                    <td style="text-align:center">
                    <?php if($StudentNotElgForDegCert==0){ ?>
                    <input type="checkbox" name="ApprovDegCert[]" id="ApprovDegCert_<?php echo $StudentRgNo; ?>" value="<?php echo $StudentRgNo; ?>">
                    <?php } ?>
                    </td>
                </tr>
                <?php
            }
        }
        ?>
    </tbody>
    <?php
    // For Pagination
    $Result=fexecute($SqlWrkFlwData);
    $rowcount=mysqli_num_rows($Result);
    $perpageresult = $perPage->getAllPageLinks($rowcount,$paginationlink,$formid,$responseid,$loaderclass); ?>
    <!-- Hidden Field On front Page -->
    <script>   $("#rowcount").val('<? echo $rowcount; ?>');</script>
</table>
<!-- For Pagination-->
<input type='hidden' name='page_href' id='page_href' value='<? echo $page; ?>'>
<div id="pagination"><? echo $perpageresult; ?></div>
</center>
<input type='hidden' name='EmId' id='EmId' value='<?php echo $ConvEmId; ?>'>
<?php
foreach($ApprovalStatus as $ApprovalIndex => $SingleStatus)
{
    if($SingleStatus!=0)
    {
        ?><script>$("#ApprovDegCert_<?php echo $ApprovalIndex; ?>").prop( "checked", true );</script><?php
    }
}
?>