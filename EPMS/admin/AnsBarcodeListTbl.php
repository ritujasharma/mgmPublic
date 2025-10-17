<?php
$ShowPagination=1;
require_once("../shared/shared_files.php");

if($CgId!='')
{
    $sel_college=$CgId;
}

$ArrOfChildEsId=array_filter(explode("|",$AnsChildEsId));
$SubjectId=$ArrOfChildEsId[1];
$EndOfSeq=$ArrOfChildEsId[sizeof($ArrOfChildEsId)];

$SqlExamSub="select EsMaxMarks from ExamSub where EsId=$EndOfSeq and EntryStat=1 limit 1";
$ResExamSub=fexecute($SqlExamSub);
while($GetExamSub=farray_fetch($ResExamSub))
{
    extract($GetExamSub);
}

$GetInsStuMarksParentId=GetInsStuMarksParentId($sel_session, $ExmId, $EmId, $SubjectId, $AnsChildEsId, $ChildSeq, $Mode, $EsMaxMarks);
//$GetPlTemplate=get_val("select ChkAppId from ChkAppMarksHead where EsIdComb='$AnsChildEsId' and EmId='$EmId' limit 1","ChkAppId");

$sql="select RgNo, Extra1 from CtStuWrkFlwElgMaster where ElgStat=1 and EmId=$EmId and ExmId=$ExmId and CgId=$sel_college and WrkFlwId=5 and Extra1 like '%|$SubjectId|%'";

$perPage = new PerPage("20");
$paginationlink = "AnsBarcodeListTbl.php?page=";
$formid='#BarcodeAttend';
$responseid='#StudentMarksList';
$loaderclass='.body_overlay';
$page = 1;
if(!empty($_REQUEST["page"])) {
    $page = $_REQUEST["page"];
}
$start = ($page-1)*$perPage->perpage;
if($start < 0) { $start = 0; }
$LimitCond =" limit " . $start . "," . $perPage->perpage; 
if(empty($rowcount)) {
    $Result  = mysqli_query($conn,$sql);
    $rowcount=mysqli_num_rows($Result);
}

?><script>
    $("#rowcount").val('<? echo $rowcount; ?>');
</script><?
$perpageresult = $perPage->getAllPageLinks($rowcount,$paginationlink,$formid,$responseid,$loaderclass);

$SqlHallTktWrkFlw="select RgNo, Extra1 from CtStuWrkFlwElgMaster where ElgStat=1 and  EmId=$EmId and ExmId=$ExmId and CgId=$sel_college and WrkFlwId=5 and Extra1 like '%|$SubjectId|%'";
$ResHallTktWrkFlw=fexecute($SqlHallTktWrkFlw);
while($GetHallTktWrkFlw=farray_fetch($ResHallTktWrkFlw))
{
    extract($GetHallTktWrkFlw);
    $ArrofWrkFlwHallTktSub[$RgNo]=$Extra1;
    $ArrOfHallTktRgNo[]=$RgNo;
}

$SqlExmSub="select EfId, EfRgId, EfRollNo, EfFormNo from ExamForms where ExmId=$ExmId and EfEmId=$EmId and EfCgId=$sel_college and EfAprEsId like '%|$SubjectId|%' and EfRgId IN ( '" . implode($ArrOfHallTktRgNo, "', '") . "' ) order by EfRollNo  $LimitCond";
$ResExmSub=fexecute($SqlExmSub);
while($GetExmSub=farray_fetch($ResExmSub))
{
    extract($GetExmSub);
    $ArrOfExmFormEfId[$EfRgId]=$EfId;
    $ArrOfExmFormEfRgId[]=$EfRgId;
    $ArrOfExmFormEfRollNo[$EfRgId]=$EfRollNo;
    $ArrOfExmFormEfFormNo[$EfRgId]=$EfFormNo;
}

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

$SqlIcrName="select RgNo, $NameColumns as StudentName, CfIsProv, uniq_id, ProfImg from icrregnforms where RgNo IN ( '" . implode($ArrOfExmFormEfRgId, "', '") . "' ) and CfCoId=$sel_course";
$ResIcrName=fexecute($SqlIcrName);
while($GetIcrName=farray_fetch($ResIcrName))
{
    extract($GetIcrName);
    if(SHOW_PROV_PRN_IDENTIFIER=='True' and $CfIsProv=='Y')
    {
        $ArrOfProvRgNo[$RgNo]=PROV_PRN_IDENTIFIER;
    }

    $ArrOfStudentName[$RgNo]=$StudentName;
    $ArrOfStudentUnqId[$RgNo]=$uniq_id;
    $ArrOfStudentProfImg[$RgNo]=$ProfImg;
}
?>
<center>
<table id="myTable" class="table table-hover abc" style="margin-top:10px;width:80%;">
    <thead>
    <tr>
        <th width="10%" style="text-align:center">No.</th>
        <th width="20%" style="text-align:center">PR No.</th>
        <th width="20%" style="text-align:center">Seat No.</th>
        <th width="30%" style="text-align:left">Candidate Name</th>
        <th width="20%" style="text-align:center">Barcode</th>
    </tr>
    </thead>
    <tbody>
    <?php
    $AutoCount=$start+1;
    foreach($ArrOfExmFormEfRgId as $SingleEfRgId)
    {
        $Key=encode('0', $GetInsStuMarksParentId, $ArrOfExmFormEfFormNo[$SingleEfRgId], '1');
        ?>
        <tr>
            <td width="10%" style="text-align:center"><?php echo $AutoCount++; ?></td>
            <td width="15%" style="text-align:center"><?php echo $ArrOfProvRgNo[$SingleEfRgId].$SingleEfRgId; ?></td>
            <td width="15%" style="text-align:center"><?php echo $ArrOfExmFormEfRollNo[$SingleEfRgId]; ?></td>
            <td width="40%" style="text-align:left"><?php echo $ArrOfStudentName[$SingleEfRgId]; ?></td>
            <td width="20%" style="text-align:center"><?php echo $Key; ?></td>
        </tr>
        <input type="hidden" name="HidFormNo[]" id="HidFormNo[]" value="<?php echo $ArrOfExmFormEfFormNo[$SingleEfRgId]; ?>">
        <input type="hidden" name="HidStuName[]" id="HidStuName[]" value="<?php echo $ArrOfStudentName[$SingleEfRgId]; ?>">
        <input type="hidden" name="HidRollNo[]" id="HidRollNo[]" value="<?php echo $ArrOfExmFormEfRollNo[$SingleEfRgId]; ?>">
        <input type="hidden" name="HidEfRgId[]" id="HidEfRgId[]" value="<?php echo $SingleEfRgId; ?>">
        <input type="hidden" name="HidBarId[]" id="HidBarId[]" value="<?php echo $Key; ?>">
        <input type="hidden" name="HidUnqId[]" id="HidUnqId[]" value="<?php echo $ArrOfStudentUnqId[$SingleEfRgId]; ?>">
        <input type="hidden" name="HidProfImg[]" id="HidProfImg[]" value="<?php echo $ArrOfStudentProfImg[$SingleEfRgId]; ?>">
        <?php
    }
    ?>
    </tbody>
</table>
</center>
<input type='hidden' name='page_href' id='page_href' value='<? echo $page; ?>'>
<?php
if(!empty($perpageresult))
{
    ?> 
    <font style='color:red;font-weight:bold;float:right'>Note : Barcode PDF will be generated for the student list shown above.</font>
    <br>
    <br>
    <div id="pagination" style="margin-bottom:25px;"><? echo $perpageresult; ?></div> <?
}
?>