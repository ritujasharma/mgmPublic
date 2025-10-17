<?php 
require_once("../shared/shared_files.php");
require_once("../shared/pagination.class.php");

// Faculty Array
$SqlFac = "SELECT CfFacId, FcDesc FROM ".TABLE_FACULTY." WHERE EntryStat='1'";
$ResFac = fexecute($SqlFac);
while ($GetFac = farray_fetch($ResFac))
{
	extract($GetFac);$ArrFaculty[$CfFacId] = $FcDesc;
}
// Course Array
$SqlCourse = "SELECT CfCoId, CoName FROM ".TABLE_COURSES." WHERE EntryStat='1' AND CoStat='1'";
$ResCourse = fexecute($SqlCourse);
while ($GetCourse = farray_fetch($ResCourse))
{
	extract($GetCourse);$ArrCourse[$CfCoId] = $CoName;
}
// College Array
$SqlClg = "SELECT CgId, CgName FROM ".TABLE_COLLEGE." WHERE EntryStat='1'";
$ResClg = fexecute($SqlClg);
while ($GetClg = farray_fetch($ResClg))
{
	extract($GetClg);$ArrCollege[$CgId] = $CgName;
}
// category Array
$SqlCat = "SELECT CatId, CatCode FROM CtCatMaster WHERE IsActive='1' ORDER BY CatSeq";
$ResCat = fexecute($SqlCat);
while ($GetCat = farray_fetch($ResCat))
{
	extract($GetCat);$ArrCat[$CatId] = $CatCode;
}
// Cast Array
$SqlCast = "SELECT CasteId, CasteName FROM CasteMaster WHERE CasteStat='1'";
$ResCast = fexecute($SqlCast);
while ($GetCast = farray_fetch($ResCast))
{
	extract($GetCast);$ArrCast[$CasteId] = $CasteName;
}
// Male,Female array
$ArrSex = array('M' => 'Male', 'F' => 'Female' );

// State/Dist/Town arrays
$SqlDis = "SELECT CfDsId, DsName FROM " . TABLE_DISTRICTS . " WHERE DsStat='1' ORDER BY CfDsId";
$ResDis = fexecute($SqlDis);
while ($GetDis = farray_fetch($ResDis))
{
	extract($GetDis);$ArrDistrict[$CfDsId] = $DsName;
}
$SqlTaluka = "SELECT CfTnId, TnName FROM " . TABLE_TOWNS . " WHERE TnStat='1' ORDER BY CfTnId";
$ResTaluka = fexecute($SqlTaluka);
while ($GetTaluka = farray_fetch($ResTaluka))
{
	extract($GetTaluka);$ArrTaluka[$CfTnId] = $TnName;
}
$SqlState = "SELECT StateId, StateName FROM ". TABLE_STATE ." WHERE StateStat='1' ORDER BY StateId";
$ResState = fexecute($SqlState);
while ($GetState = farray_fetch($ResState))
{
	extract($GetState);$ArrState[$StateId] = $StateName;
}
$SqlCountry = "SELECT CountryId, CountryName FROM ". TABLE_COUNTRYMASTER ." WHERE CountryStat='1' ORDER BY CountryId";
$ResCountry = fexecute($SqlCountry);
while ($GetCountry = farray_fetch($ResCountry))
{
	extract($GetCountry);$ArrCountry[$CountryId] = $CountryName;
}
// Array married or not
$SqlMarriage = "SELECT CdId,CdDesc FROM codes WHERE CdType='RL'";
$ResMarriage = fexecute($SqlMarriage);
while ($GetMarriage = farray_fetch($ResMarriage))
{
	extract($GetMarriage);$ArrMarriage[$CdId] = $CdDesc;
}
// Array Domicile 
$SqlDomicile = "SELECT CdId,CdDesc FROM codes WHERE CdType='DO' AND CdCode='MS'";
$ResDomicile = fexecute($SqlDomicile);
while ($GetDomicile = farray_fetch($ResDomicile))
{
	extract($GetDomicile);$Domicile = $CdId;
}

	// Pagination Code
	$perPage = new PerPage("10");
    $paginationlink = "MahaItReportRegTbl.php?page=";
    $formid='#MahaItReport';
    $responseid='#ShowStudList';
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
?>
<table id="myTable" class="table table-hover" width="100%">
	<thead>
		<tr id="FirstTH">
			<th style="text-align:left;">Sr No.</th>
			<th style="text-align:left;">Create Date</th>
			<th style="text-align:center;">Application ID</th>
			<th style="text-align: left;">Faculty</th>
			<th style="text-align: left;">Course</th>
			<th style="text-align: left;">College</th>
			<th style="text-align:left;">First Name</th>
			<th style="text-align:left;">Middle Name</th>
			<th style="text-align:left;">Last Name</th>
			<th style="text-align:left;">Email</th>
			<th style="text-align:center;">Phone</th>
			<th style="text-align:center;">Aadhar No</th>
			<th style="text-align:left;">Gender</th>
			<th style="text-align:left;">Martial Status</th>		
			<th style="text-align:left;">DOB</th>
			<th style="text-align:left;">Address</th>
			<th style="text-align: left;">District</th>
			<th style="text-align: left;">Taluka</th>
			<th style="text-align: left;">State</th>
			<th style="text-align: left;">Country</th>
			<th style="text-align: left;">Nationality</th>
			<th style="text-align: center;">Pin code</th>
			<th style="text-align: center;">Are you Domicile of Maharashtra?</th>
			<th style="text-align:left;">Action Required Status</th> 
			<th style="text-align: center;">Admission</th>
			<th style="text-align: center;">Specially Abled</th>
			<th style="text-align: center;">Caste Category</th>
			<th style="text-align: center;">Caste</th>
			<th style="text-align: center;">Caste Certificate</th>
			<th style="text-align: center;">Non Creamy Layer Certificate</th>
			<th style="text-align: center;">Photo</th>
			<th style="text-align: center;">Signature</th>
			<th style="text-align: center;">Obtained Marks</th>
			<th style="text-align: center;">Total Marks</th>
			<th style="text-align: center;">Percentage</th>
			<th style="text-align: center;">Year of Passing</th>
		</tr>
	</thead>
	<tbody>
		<?php 
		$count=1;
		$FessTotal=0;
		$Condi = " AND p.StuStat='1' AND p.EntryStat != 6 AND a.StuStat='1' AND ac.StuStat='1' AND r.StuStat='1' AND q.StuStat='1' AND ps.StuStat='1' AND ei.StuStat='1'";
		$SelectField = " p.StuId, p.StuFirstNameEng, p.StuMidNameEng, p.StuLastNameEng, p.StuGender, p.StuBirthDate, p.StuMaritalStat, p.StuAppNo, p.StuAdmDate, ac.StuAcadFacId, ac.StuAcadCoId, ac.StuAcadCgId, ei.StuAadhaarNo, ps.StuProfFile, ps.StuSignFile";
		$AdmCount="SELECT a.*,r.*,$SelectField FROM TabStuPersonal AS p JOIN TabStuAddress AS a JOIN TabStuAcademic AS ac JOIN TabStuReservation AS r JOIN TabStuQualification as q JOIN TabStuProfSign AS ps JOIN TabStuExtraInfo AS ei ON p.StuId=a.StuId AND p.StuId=ac.StuId AND p.StuId=r.StuId AND p.StuId=q.StuId AND p.StuId=ps.StuId AND p.StuId=ei.StuId WHERE p.StuSnNo='$sel_session' $Condi GROUP BY p.StuId";
		$SqlAdmCount = $AdmCount.$PagiCondi;
		$ResAdmCount = fexecute($SqlAdmCount);

		if ($page==1) {$count = 1;}else{$count=$start+1;}
		while ($GetAdmCount = farray_fetch($ResAdmCount))
		{
			extract($GetAdmCount);
			if (array_key_exists($StuAcadFacId,$ArrFaculty)){ $FacultyName = $ArrFaculty[$StuAcadFacId]; }
			if (array_key_exists($StuAcadCoId,$ArrCourse)){ $CourseName = $ArrCourse[$StuAcadCoId]; }
			if (array_key_exists($StuAcadCgId,$ArrCollege)){ $CollegeName = $ArrCollege[$StuAcadCgId]; }
			if (array_key_exists($StuConstiCate,$ArrCat)){ $StuCategory = $ArrCat[$StuConstiCate]; }
			if (array_key_exists($StuGender,$ArrSex)){ $StuGender = $ArrSex[$StuGender]; }
			if (array_key_exists($StuDistrictC,$ArrDistrict)){ $DistrictName = $ArrDistrict[$StuDistrictC]; }
			if (array_key_exists($StuTehsilC,$ArrTaluka)){ $TalukaName = $ArrTaluka[$StuTehsilC]; }
			if (array_key_exists($StuStateC,$ArrState)){ $State = $ArrState[$StuStateC]; }
			if (array_key_exists($StuNationality,$ArrCountry)){ $Nationality = $ArrCountry[$StuNationality]; }
			if (array_key_exists($StuCountryC,$ArrCountry)){ $Country = $ArrCountry[$StuCountryC]; }
			if (array_key_exists($StuMaritalStat,$ArrMarriage)){ $MaritalStat = $ArrMarriage[$StuMaritalStat]; }
			if (array_key_exists($StuCaste,$ArrCast)){ $StuCaste = $ArrCast[$StuCaste]; }else{$StuCaste='-';}
			if ($StuCasteCert == 1) {$StuCasteCert = 'Yes';}else{$StuCasteCert='No';}
			if ($StuNonCrmCert == 1) {$StuNonCrmCert = 'Yes';}else{$StuNonCrmCert='No';}
			if($StuDomicile == $Domicile){$Domicile = 'Yes';}else{$Domicile = 'No';}
			if ($StuPhyHand == 1) {$StuPhyHand = 'Yes';}else{$StuPhyHand = 'No';}
			if ($StuAadhaarNo != '') {$StuAadhaarNo = $StuAadhaarNo;}else{$StuAadhaarNo = '-';}
			if ($StuProfFile != '') { $Photo='Yes'; }else{ $Photo='No'; }
			if ($StuSignFile != '') { $Sign='Yes'; }else{ $Sign='No'; }
			$AppNo = get_val("SELECT StuAppNo FROM TabStuPersonal WHERE StuId='$StuId'","StuAppNo");
		    ?>
			<tr>
				<td style="text-align: center;"><?php echo $count; ?></td>
				<td style="text-align: center;">
					<?php echo $StuAdmDate = date("d-m-Y", strtotime($StuAdmDate)); ?>
				</td>
				<td style="text-align: center;"><?php echo $AppNo; ?></td>

				<td><?php echo $FacultyName; ?></td>
				<td><?php echo $CourseName; ?></td>
				<td><?php echo $CollegeName; ?></td>
				<td><?php echo $StuFirstNameEng; ?></td>
				<td><?php echo $StuMidNameEng; ?></td>
				<td><?php echo $StuLastNameEng; ?></td>

				<td><?php echo $StuEmailId; ?></td>
				<td style="text-align: center;"><?php echo $StuMobNo; ?></td>
				<td style="text-align: center;"><?php echo $StuAadhaarNo; ?></td>

				<td><?php echo $StuGender; ?></td>
				<td><?php echo $MaritalStat; ?></td>
				<td style="text-align: center;">
					<?php echo $StuBirthDate = date("d-m-Y", strtotime($StuBirthDate)); ?>
				</td>
				<td><?php echo $StuAddrC; ?></td>
				<td><?php echo $DistrictName; ?></td>
				<td><?php echo $TalukaName; ?></td>
				<td><?php echo $State; ?></td>
				<td><?php echo $Country; ?></td>
				<td><?php echo $Nationality; ?></td>
				<td style="text-align: center;"><?php echo $StuPinC; ?></td>
				<td style="text-align: center;"><?php echo $Domicile; ?></td>

				<td style="text-align: center;">Registered</td>
				<td style="text-align: center;">Provisional</td>
				<td style="text-align: center;"><?php echo $StuPhyHand; ?></td>
				<td style="text-align: center;"><?php echo $StuCategory; ?></td>
				<td style="text-align: center;"><?php echo $StuCaste; ?></td>
				<td style="text-align: center;"><?php echo $StuCasteCert; ?></td>
				<td style="text-align: center;"><?php echo $StuNonCrmCert; ?></td>
				<td style="text-align: center;"><?php echo $Photo; ?></td>
				<td style="text-align: center;"><?php echo $Sign; ?></td>

				<?php 
				$ArrStuQualificationFields=['StuQualId', 'StuQualLvl', 'StuQualStr', 'StuQualUni', 'StuQualName', 'StuQualPassYr', 'StuQualRgNo', 'StuQualSeatNo', 'StuQualMarksObt', 'StuQualMarksTot', 'StuQualPercent', 'StuQualClass','StuQualGrade','StuQualSubjName','StuQualPlace','StuQualDoc','StuQualClg','StuQualMarksJsonData'];
		        $SqlTabStuQualification="SELECT `" . implode($ArrStuQualificationFields, "`, `") . "` FROM `TabStuQualification` WHERE `StuStat`='1' AND `EntryStat`='E' and StuId='$StuId'";
		        $ResTabStuQualification=fexecute($SqlTabStuQualification);
		        $Count=0;
		        while($RowTabStuQualification=farray_fetch($ResTabStuQualification))
		        {
		            extract($RowTabStuQualification);
		            if ($Count == 0)
		            {
		            	?>
			            <td style="text-align:center;"><? echo $StuQualMarksObt; ?></td>
			            <td style="text-align:center;"><? echo $StuQualMarksTot; ?></td>
			            <td style="text-align:center;"><? echo $StuQualPercent; ?></td>
			            <td style="text-align:center;"><? echo $StuQualPassYr; ?></td>
		            	<?php 
		        	}
		            else
		            {	
		            	?>
		            	<tr>
				            <td colspan="32"></td>
				            <td style="text-align:center;"><? echo $StuQualMarksObt; ?></td>
				            <td style="text-align:center;"><? echo $StuQualMarksTot; ?></td>
				            <td style="text-align:center;"><? echo $StuQualPercent; ?></td>
				            <td style="text-align:center;"><? echo $StuQualPassYr; ?></td>
			            </tr>
		            	<?php 
		        	}
		            $Count++;
		        }
				?>
			</tr>
			<?php
			$count++;
		}
		if ($count==1)
		{
			?>
			<script type="text/javascript">$("#excel").hide();</script>
			<tr><td colspan="37" style="text-align: center;color: red;">No Record Found...!</td></tr>
			<?php
		}
		?>
	</tbody>
	<?php
	// For Pagination
	$Result=fexecute($AdmCount);
	$rowcount=mysqli_num_rows($Result);
	$perpageresult = $perPage->getAllPageLinks($rowcount,$paginationlink,$formid,$responseid,$loaderclass); ?>
	<!-- Hidden Field On front Page -->
	<script>   $("#rowcount").val('<? echo $rowcount; ?>');</script>
	<!-- For Pagination-->
	<input type='hidden' name='page_href' id='page_href' value='<? echo $page; ?>'>
</table>
<div id="pagination"><? echo $perpageresult; ?></div>


