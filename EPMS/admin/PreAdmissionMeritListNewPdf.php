<?
ob_start();
require_once("../shared/shared_files.php");
extract($_POST);
include('../MPDF/mpdf.php');
$mpdf=new mPDF('win-1252','A4-L','','',5,5,55,10,10,10);
$mpdf->SetDisplayMode('fullpage');

$SnName=GetSnName($sel_session);
$AdmMode = get_val("SELECT AdmModeName FROM AdmModeConfig WHERE AdmModeId='$AdmModeId'","AdmModeName");

$header='
<table border="1" width="100%" style="border-collapse: collapse;">
    <tbody>
        <tr>
            <td align="center"><img src="'.UNIVERSITY_LOGO.'" height="08%" width="08%" /></td>
            <td align="center" colspan="2"><h3>'.UNIVERSITY_NAME.'</h3><h4>'.$CgName.'</h3><br><h4>Pre Admission Merit List</h4></td>
        </tr>
        <tr>
            <td width="20%" style="padding-top:10px;padding-bottom:10px;">&nbsp;<b>Academic Year: </b>'.$SnName.'</td>
            <td width="80%" style="padding-top:10px;padding-bottom:10px;">&nbsp;<b>Admission Mode Child: </b>'.$AdmMode.'</td>
        </tr>
    </tbody>
</table>
';
$mpdf->SetHTMLHeader($header);

$footer='
<table width="100%" style="border:0px !important;">
    <tr>
        <td width="33.33%" align="left" style="font-size:12px !important; border:0px;">Print Date:'.$CurrentTime.'</td>
        <td width="13.33%"  style="font-size:12px; border:0px !important; text-align:center;">&nbsp;&nbsp;Page {PAGENO} of {nb}</td>
        <td width="53.33%" style="font-size:14px; border:0px !important; text-align:right;"><b></b></td>
    </tr>
</table>
';
$mpdf->SetHTMLFooter($footer);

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
<html>
<body>
    <table border="1" style="width: 100%;border-collapse: collapse;font-size: 12px;" cellpadding="5px">
        <tr>
            <th  style="text-align:center;">Sr No.</th>
            <th  style="text-align:center;">Category</th>
            <th  style="text-align:center;">Application ID</th>
            <th  style="text-align:left;padding-left: 5px;">Candidate Name</th>
            <th  style="text-align:left;">Mother Name</th>
            <th  style="text-align:center;">Gender</th>
            <th  style="text-align:center;">Birth Date</th>
            <th  style="text-align:left;">Nationality</th>
            <th  style="text-align:left;">Domicile</th>
            <th  style="text-align:left;">PH Status</th>
            <th  style="text-align:left;">Orphan</th>
            <th  style="text-align:center;">Tie1 Marks</th>
            <th  style="text-align:center;">Tie2 Marks</th>
            <th  style="text-align:center;">Tie3 Marks</th>
            <th  style="text-align:center;">Tie4 Marks</th>
            <th  style="text-align:center;">Tie5 Marks</th>
            <th  style="text-align:center;">General Merit</th>
            <th  style="text-align:center;">Category Merit</th>
        </tr>
        <tbody>
            <?php
            $SqlStuCat = "SELECT DISTINCT(StuConstiCate) FROM PreAdmStudMerit WHERE StuMeritStat=1";
            $ResStuCat=fexecute($SqlStuCat);
            while($GetStuCat=farray_fetch($ResStuCat))
            {
            	extract($GetStuCat);
	            $SqlFetchStudData="SELECT a.*, b.StuFirstNameEng, b.StuMidNameEng, b.StuLastNameEng, b.StuMothNameEng, b.StuAppNo FROM PreAdmStudMerit AS a inner join TabStuPersonal AS b ON a.StuId=b.StuId WHERE a.StuSnNo='$sel_session' AND a.AdmModeId='$AdmModeId' AND a.StuMeritStat='1' AND a.EntryStat='E' AND a.StuConstiCate='$StuConstiCate' ORDER BY a.GenMeritNo";
	            ?>
	            <tr>
	            	<th colspan="18" align="center"><?php echo $ArrOfCatCode[$StuConstiCate].' - Merit';?></th>
	            </tr>
	            <?php
	            $ResFetchStudData=fexecute($SqlFetchStudData);
	            while($GetFetchStudData=farray_fetch($ResFetchStudData))
	            {
		            extract($GetFetchStudData);
		            $StuBirthDate=date("d-m-Y", strtotime($StuBirthDate));
		            $ArrStuSocialRes=array_unique(array_filter(explode("|",$StuSocialRes)));
		            $FullName = $StuFirstNameEng." ".$StuMidNameEng." ".$StuLastNameEng;
		            ?>
		                <tr>
		                <td  style="text-align:center;"><?php echo ++$Counter+$start; ?></td>
		                <td  style="text-align:center;"><?php echo $ArrOfCatCode[$StuConstiCate]; ?></td>
		                <td  style="text-align:center;"><?php echo $StuAppNo; ?></td>
		                <td  style="text-align:left;padding-left: 5px;"><?php echo $FullName; ?></td>
                        <td  style="text-align:left;"><?php echo $StuMothNameEng; ?></td>
		                <td  style="text-align:center;"><?php echo $StuGender; ?></td>
		                <td  style="text-align:center;"><?php echo $StuBirthDate; ?></td>
		                <td  style="text-align:left;"><?php echo $ArrOfCountryName[$StuNationality]; ?></td>
		                <td  style="text-align:left;"><?php echo $ArrOfCodes["DO-".$StuDomicile]; ?></td>
		                <td  style="text-align:center;"><?php echo $ArrOfPhyHandName[$StuPhyHand]; ?></td>
		                <td  style="text-align:center;"><?php echo $ArrOfCodes["OrphanType-".$StuOrphan]; ?></td>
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
	        }
            ?>
        </tbody>
    </table>
</body>
</html>
<?
$html=ob_get_contents();
ob_end_clean();
$mpdf->WriteHTML($html);
$mpdf->Output();
?>