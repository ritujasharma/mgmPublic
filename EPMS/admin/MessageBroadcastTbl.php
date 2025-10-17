<?php
$ShowPagination=1;
require_once("../shared/shared_files.php");
extract($_POST);
if(isset($_SESSION['CgId'])){ $CgId=$_SESSION['CgId']; }
if(isset($_SESSION['CfFcId'])){ $CfFcId=$_SESSION['CfFcId']; }
if(isset($_SESSION['login_id'])){ $login_id=$_SESSION['login_id']; }

$ArrOfCompulsory=["FeeFormType","LevelMaster","sel_session","ExmId","sel_faculty","sel_course","sel_college","sel_branch","EmId","BroadCastId"];

if($LevelMaster==1){
    $ArrOfCompulsory=["sel_session","ExmId","sel_faculty","BroadCastId"];
}elseif($LevelMaster==2){
    $ArrOfCompulsory=["sel_session","ExmId","sel_faculty","sel_course","BroadCastId"];
}elseif($LevelMaster==3){
    $ArrOfCompulsory=["sel_session","ExmId","sel_faculty","sel_course","sel_college","sel_branch","BroadCastId"];
}elseif($LevelMaster==4){
    $ArrOfCompulsory=["sel_session","ExmId","sel_faculty","sel_course","sel_college","sel_branch","EmId","BroadCastId"];
}

foreach($ArrOfCompulsory as $SingleField){
    if($$SingleField=='')
    {
        new_alert('fa fa-warning', 'WARNING', 'Please Select / Enter All Fields...!', 'Red', 'close','','','',$SingleField);
        exit();
    }
}

if($sel_course!=''){
    $CourseIdCondition=" and CfCoId=$sel_course";
}

$SqlCourseMaster="select CfCoId from Courses where CfFcId='$sel_faculty' $CourseIdCondition and EntryStat=1";
$ResCourseMaster=fexecute($SqlCourseMaster);
while($GetCourseMaster=farray_fetch($ResCourseMaster)){
    extract($GetCourseMaster);
    $ArrOfCourseId[]=$CfCoId;
}

$BranchIdCondition="";
if($sel_branch!=''){
    $BranchIdCondition=" and CfBrId=$sel_branch";
}

$SqlBranchMaster="select CfBrId from branch where CfCoId IN ('" . implode($ArrOfCourseId, "', '") . "')  $BranchIdCondition and EntryStat=1";
$ResBranchMaster=fexecute($SqlBranchMaster);
while($GetBranchMaster=farray_fetch($ResBranchMaster)){
    extract($GetBranchMaster);
    $ArrOfBranchId[]=$CfBrId;
}

$ExamIdCondition="";
if($EmId!=''){
    $ExamIdCondition=" and EmId=$EmId";
}

$SqlBranchMaster="select EmId as AEmId from Exams where CfBrId IN ('" . implode($ArrOfBranchId, "', '") . "')  $ExamIdCondition and EntryStat=1";
$ResBranchMaster=fexecute($SqlBranchMaster);
while($GetBranchMaster=farray_fetch($ResBranchMaster)){
    extract($GetBranchMaster);
    $ArrOfExamId[]=$AEmId;
}

$CollegeCondition="";
if($sel_college!='-11' and $sel_college){
    $CollegeCondition=" and CgId=$sel_college";
}

//candidate registration
if($FeeFormType==1){
    $SqlPrnData="select RgNo as PrNo, Mobile, EMail from icrregnforms where BatchNo=$sel_session and EmId IN ('" . implode($ArrOfExamId, "', '") . "') $CollegeCondition";
}
//admission form
elseif($FeeFormType==2){
    $SqlAdmData="select RgNo from CtStuWrkFlwElgMaster where ElgStat=1 and SnNo=$sel_session and ExmId=$ExmId and EmId IN ('" . implode($ArrOfExamId, "', '") . "') and WrkFlwId=2";
    $ResAdmData=fexecute($SqlAdmData);
    while($GetAdmData=farray_fetch($ResAdmData)){
        extract($GetAdmData);
        $ArrOfPrnData[]=$RgNo;
    }

    $SqlPrnData="select RgNo as PrNo, Mobile, EMail from icrregnforms where RgNo IN ('" . implode($ArrOfPrnData, "', '") . "') $CollegeCondition";
}
//examination form
elseif($FeeFormType==3){
    $SqlAdmData="select RgNo from CtStuWrkFlwElgMaster where ElgStat=1 and SnNo=$sel_session and ExmId=$ExmId and EmId IN ('" . implode($ArrOfExamId, "', '") . "') and WrkFlwId=3";
    $ResAdmData=fexecute($SqlAdmData);
    while($GetAdmData=farray_fetch($ResAdmData)){
        extract($GetAdmData);
        $ArrOfPrnData[]=$RgNo;
    }

    $SqlPrnData="select RgNo as PrNo, Mobile, EMail from icrregnforms where RgNo IN ('" . implode($ArrOfPrnData, "', '") . "') $CollegeCondition";
}
//hallticket
elseif($FeeFormType==4){
    $SqlAdmData="select RgNo from CtStuWrkFlwElgMaster where ElgStat=1 and SnNo=$sel_session and ExmId=$ExmId and EmId IN ('" . implode($ArrOfExamId, "', '") . "') and WrkFlwId=5";
    $ResAdmData=fexecute($SqlAdmData);
    while($GetAdmData=farray_fetch($ResAdmData)){
        extract($GetAdmData);
        $ArrOfPrnData[]=$RgNo;
    }

    $SqlPrnData="select RgNo as PrNo, Mobile, EMail from icrregnforms where RgNo IN ('" . implode($ArrOfPrnData, "', '") . "') $CollegeCondition";
}
//result processed
elseif($FeeFormType==5){
    $SqlAdmData="select RgNo from CtStuWrkFlwElgMaster where ElgStat=1 and SnNo=$sel_session and ExmId=$ExmId and EmId IN ('" . implode($ArrOfExamId, "', '") . "') and WrkFlwId=5 and FormStat=1";
    $ResAdmData=fexecute($SqlAdmData);
    while($GetAdmData=farray_fetch($ResAdmData)){
        extract($GetAdmData);
        $ArrOfPrnData[]=$RgNo;
    }

    $SqlPrnData="select RgNo as PrNo, Mobile, EMail from icrregnforms where RgNo IN ('" . implode($ArrOfPrnData, "', '") . "') $CollegeCondition";
}

$perPage = new PerPage("100");
$paginationlink = "MessageBroadcastTbl.php?page=";
$formid='#MessageBoradcast';
$responseid='#UtilitySpace';
$loaderclass='.body_overlay';
$page = 1;
if(!empty($_REQUEST["page"])) {
    $page = $_REQUEST["page"];
}
$start = ($page-1)*$perPage->perpage;
if($start < 0) { $start = 0; }
$Query =  $SqlPrnData . " limit " . $start . "," . $perPage->perpage;

$ResPrnData=fexecute($Query);
while($GetPrnData=farray_fetch($ResPrnData)){
    extract($GetPrnData);
    $ArrOfPrnMobEmailData[]=$GetPrnData;
}

$Result  = mysqli_query($conn,$SqlPrnData." and RgNo!=''");
$rowcount=mysqli_num_rows($Result);

$perpageresult = $perPage->getAllPageLinks($rowcount,$paginationlink,$formid,$responseid,$loaderclass);
?>
<table id="myTable" class="table table-hover">
    <thead>
        <tr>
            <th width="10%" style="text-align:center;">No.</th>
            <th width="20%" style="text-align:center;">PR No.</th>
            <th width="20%" style="text-align:left;">Mobile No.</th>
            <th width="30%" style="text-align:left;">Email Address</th>
            <th width="20%" style="text-align:center;"><input type="button" style="width:100px;" id="toggle" value="Select All" class="btn btn-primary btn-xs" onClick="AssignRightsDoThis()" /></th>
        </tr>
    </thead>
    <tbody>
<?php
$SrNo=0;
foreach($ArrOfPrnMobEmailData as $DataIndex => $PrnMobEmailData){
    $PrnNoToIntimate=$PrnMobEmailData['PrNo'];
    if($PrnNoToIntimate!=''){
        $MobileToIntimate=$PrnMobEmailData['Mobile'];
        $EMailNoToIntimate=$PrnMobEmailData['EMail'];
        ?>
            <tr>
                <td width="10%" style="text-align:center;"><?php echo ++$SrNo + $start; ?></td>
                <td width="20%" style="text-align:center;"><?php echo $PrnNoToIntimate; ?></td>
                <td width="20%" style="text-align:left;"><?php echo $MobileToIntimate; ?></td>
                <td width="30%" style="text-align:left;"><?php echo $EMailNoToIntimate; ?></td>
                <td width="20%" style="text-align:center;"><input type="checkbox" name="ApprovStud[]" id="ApprovStud[]" value="<?php echo $PrnNoToIntimate; ?>"></td>
                <input type="hidden" name="ArrOfMobileNo_<?php echo $PrnNoToIntimate; ?>" id="ArrOfMobileNo[]" value="<?php echo $MobileToIntimate; ?>">
                <input type="hidden" name="ArrOfEmailIds_<?php echo $PrnNoToIntimate; ?>" id="ArrOfEmailIds[]" value="<?php echo $EMailNoToIntimate; ?>">
            </tr>
        <?php
    }
}
?>
    </tbody>
</table>
<input type='hidden' name='page_href' id='page_href' value='<? echo $page; ?>'>
<?
if(!empty($perpageresult))
{
    ?> 
    <font style='color:red;font-weight:bold;float:right'>Note: Please Click On Send Message Button To Send Messgae Before Moving To Next Page.</font>
    <br>
    <br>
    <div id="pagination"><? echo $perpageresult; ?></div> 
    <br>
    <?
}