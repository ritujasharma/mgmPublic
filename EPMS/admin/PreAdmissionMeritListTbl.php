<?php
session_start();
$CgId=$_SESSION['CgId'];
$CfFcId=$_SESSION['CfFcId'];
$login_id=$_SESSION['login_id'];
$ShowPagination=1;
require_once("../shared/shared_files.php");
extract($_POST);

$SqlCateMaster="select CatId, CatCode from CtCatMaster where IsActive='1'";
$ResCateMaster=fexecute($SqlCateMaster);
while($GetCateMaster=farray_fetch($ResCateMaster))
{
    extract($GetCateMaster);
    $ArrOfCatCode[$CatId]=$CatCode;
}

$SqlCateMaster="select CountryId, CountryName from CtCountryMaster where CountryStat='1' and EntryStat='E'";
$ResCateMaster=fexecute($SqlCateMaster);
while($GetCateMaster=farray_fetch($ResCateMaster))
{
    extract($GetCateMaster);
    $ArrOfCountryName[$CountryId]=$CountryName;
}

$ArrOfPhyHandName['-11']="-";
$SqlCateMaster="select PhyHandId, PhyHandName from PhyHandMaster where PhyHandStat='1'";
$ResCateMaster=fexecute($SqlCateMaster);
while($GetCateMaster=farray_fetch($ResCateMaster))
{
    extract($GetCateMaster);
    $ArrOfPhyHandName[$PhyHandId]=$PhyHandName;
}

$ArrOfCodes["OrphanType-0"]="-";
$SqlCateMaster="select CdId, CdDesc, CdType from codes where CdType IN ('DO','OrphanType')";
$ResCateMaster=fexecute($SqlCateMaster);
while($GetCateMaster=farray_fetch($ResCateMaster))
{
    extract($GetCateMaster);
    $ArrOfCodes[$CdType."-".$CdId]=$CdDesc;
}
?>
<table id="myTable" class="table table-hover">
    <thead>
        <th nowrap style="text-align:center;">No.</th>
        <th nowrap style="text-align:center;">Application ID</th>
        <th nowrap style="text-align:left;">Candidate Name</th>
        <th nowrap style="text-align:left;">Mother Name</th>
        <th nowrap style="text-align:center;">Gender</th>
        <th nowrap style="text-align:center;">Birth Date</th>
        <th nowrap style="text-align:center;">Category</th>
        <th nowrap style="text-align:left;">Nationality</th>
        <th nowrap style="text-align:left;">Domicile</th>
        <th nowrap style="text-align:left;">PH Status</th>
        <th nowrap style="text-align:left;">Orphan</th>
        <th nowrap style="text-align:center;">Tie1 Marks</th>
        <th nowrap style="text-align:center;">Tie2 Marks</th>
        <th nowrap style="text-align:center;">Tie3 Marks</th>
        <th nowrap style="text-align:center;">Tie4 Marks</th>
        <th nowrap style="text-align:center;">Tie5 Marks</th>
        <th nowrap style="text-align:center;">General Merit</th>
        <th nowrap style="text-align:center;">Category Merit</th>
    </thead>
    <tbody>
<?php
$SqlFetchStudData="select a.*, b.StuFirstNameEng, b.StuMidNameEng, b.StuLastNameEng, b.StuMothNameEng, b.StuAppNo from PreAdmStudMerit as a inner join TabStuPersonal as b on a.StuId=b.StuId where a.StuSnNo='$sel_session' and a.AdmModeId='$AdmModeId' and a.StuMeritStat='1' and a.EntryStat='E' order by a.GenMeritNo";

$perPage = new PerPage("100");
$paginationlink = "PreAdmissionMeritListTbl.php?page=";
$formid='#PreAdmMarksImport';
$responseid='#ShowStudList';
$loaderclass='.body_overlay';
$page = 1;
if(!empty($_REQUEST["page"])) {
$page = $_REQUEST["page"];
}
$start = ($page-1)*$perPage->perpage;
if($start < 0) { $start = 0; }
$Result  = mysqli_query($conn,$SqlFetchStudData);
$rowcount=mysqli_num_rows($Result);
$SqlFetchStudData =  $SqlFetchStudData . " limit " . $start . "," . $perPage->perpage;

?><script>
    $("#rowcount").val('<? echo $rowcount; ?>');
</script><?

$perpageresult = $perPage->getAllPageLinks($rowcount,$paginationlink,$formid,$responseid,$loaderclass);

$ResFetchStudData=fexecute($SqlFetchStudData);
$NumRows = fnum_rows($ResFetchStudData);
while($GetFetchStudData=farray_fetch($ResFetchStudData))
{
    extract($GetFetchStudData);
    $StuBirthDate=date("d-m-Y", strtotime($StuBirthDate));
    $ArrStuSocialRes=array_unique(array_filter(explode("|",$StuSocialRes)));
    ?>
    <tr>
        <td  style="text-align:center;"><?php echo ++$Counter+$start; ?></td>
        <td  style="text-align:center;"><?php echo $StuAppNo; ?></td>
        <td  style="text-align:left;"><?php echo $StuFirstNameEng." ".$StuMidNameEng." ".$StuLastNameEng; ?></td>
        <td  style="text-align:left;"><?php echo $StuMothNameEng; ?></td>
        <td  style="text-align:center;"><?php echo $StuGender; ?></td>
        <td  style="text-align:center;"><?php echo $StuBirthDate; ?></td>
        <td  style="text-align:center;"><?php echo $ArrOfCatCode[$StuConstiCate]; ?></td>
        <td  style="text-align:left;"><?php echo $ArrOfCountryName[$StuNationality]; ?></td>
        <td  style="text-align:left;"><?php echo $ArrOfCodes["DO-".$StuDomicile]; ?></td>
        <td  style="text-align:left;"><?php echo $ArrOfPhyHandName[$StuPhyHand]; ?></td>
        <td  style="text-align:left;"><?php echo $ArrOfCodes["OrphanType-".$StuOrphan]; ?></td>
        <td  style="text-align:center;"><?php echo $StuTie1; ?></td>
        <td  style="text-align:center;"><?php echo $StuTie2; ?></td>
        <td  style="text-align:center;"><?php echo $StuTie3; ?></td>
        <td  style="text-align:center;"><?php echo $StuTie4; ?></td>
        <td  style="text-align:center;"><?php echo $StuTie5; ?></td>
        <td  style="text-align:center;"><?php echo $GenMeritNo; ?></td>
        <td  style="text-align:center;"><?php echo $CateMeritNo; ?></td>
    </tr>
    <?php
}
if ($NumRows == 0)
{
    ?>
    <script type="text/javascript">
        $("#pdf1").hide();
        $("#pdf2").hide();
    </script>
    <?php
}
?>
    </tbody>
</table>
<?php
if(!empty($perpageresult))
{
    ?> 
    <div id="pagination"><? echo $perpageresult; ?></div>
    <?php
}
?>