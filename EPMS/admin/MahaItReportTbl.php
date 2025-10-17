<?php 
require_once("../shared/shared_files.php");
require_once("../shared/pagination.class.php");
	// Pagination Code
	$perPage = new PerPage("10");
    $paginationlink = "MahaItReportTbl.php?page=";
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
		<tr>
			<th style="text-align:center;">Sr. No</th>
			<th style="text-align: left;">Faculty</th>
			<th style="text-align: left;">Course</th>
			<th style="text-align: left;">College</th>
			<th style="text-align:left;">Create Date</th>
			<th style="text-align:center;">Application ID</th>
			<th style="text-align:left;">First Name</th>
			<th style="text-align:left;">Middle Name</th>
			<th style="text-align:left;">Last Name</th>
			<th style="text-align:left;">Gender</th>
			<th style="text-align:left;">Martial Status</th>		
			<th style="text-align:left;">DOB</th>
			<th style="text-align:left;">Email</th>
			<th style="text-align:center;">Phone</th>
			<th style="text-align:left;">Address</th>
			<th style="text-align: left;">District</th>
			<th style="text-align: left;">Taluka</th>
			<th style="text-align: left;">State</th>
			<th style="text-align: left;">Country</th>
			<th style="text-align: left;">Nationality</th>
			<th style="text-align: center;">Pin code</th>
			<th style="text-align: left;">Category</th>
			<th style="text-align: center;">Are you Domicile of Maharashtra?</th>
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
		$AdmCount="SELECT i.*,a.StuDistrictC,a.StuTehsilC,p.StuAppNo,p.StuMaritalStat from icrregnforms AS i JOIN TabStuAddress a JOIN TabStuPersonal as p ON i.StuId=a.StuId AND i.StuId=p.StuId where i.CfApprovStat='H' and i.BatchNo='$sel_session'";
		$SqlAdmCount = $AdmCount.$PagiCondi;
		$ResAdmCount = fexecute($SqlAdmCount);

		if ($page==1) {$count = 1;}else{$count=$start+1;}
		while ($GetAdmCount = farray_fetch($ResAdmCount))
		{
			extract($GetAdmCount);
			$CourseName = GetMasterName("Courses",$CfCoId);
			$FacultyName = GetMasterName("Faculty",$CfFcId);
			$CollegeName = GetMasterName("Colleges",$CgId);
			$StuCaste=get_val("SELECT CatCode from CtCatMaster where CatId=$Caste limit 1","CatCode");
			$ClgName=get_val("SELECT CgName from  Colleges where CgId='$CgId' limit 1","CgName");

			if($Sex == 'M'){$Sex = 'Male';}else{$Sex = 'Female';}
			if($CfDomicile == 'MS'){$Domicile = 'Yes';}else{$Domicile = 'No';}
		    $DistrictName=get_val("SELECT DsName from " . TABLE_DISTRICTS . " where CfDsId='$StuDistrictC'","DsName");
		    if ($DistrictName!='') {$District=$DistrictName;}else{$District='-';}
		    $TalukaName=get_val("SELECT TnName from " . TABLE_TOWNS . " where CfTnId='$StuTehsilC'","TnName");
		    if ($TalukaName!='') {$Taluka=$TalukaName;}else{$Taluka='-';}

			$State = get_val("SELECT StateName FROM CtState WHERE StateId='$CfState'","StateName");
			$Nationality = get_val("SELECT CountryName FROM CtCountryMaster WHERE CountryId='$Nation'","CountryName");
			$Country = get_val("SELECT CountryName FROM CtCountryMaster WHERE CountryId='$Country'","CountryName");
			$AppNo = get_val("SELECT StuAppNo FROM TabStuPersonal WHERE StuId='$StuId'","StuAppNo");
			$MaritalStat = get_val("SELECT CdDesc FROM codes WHERE CdId='$StuMaritalStat' AND CdType='RL'","CdDesc");
		    ?>
			<tr>
				<td style="text-align: center;"><?php echo $count; ?></td>
				<td><?php echo $FacultyName; ?></td>
				<td><?php echo $CourseName; ?></td>
				<td><?php echo $ClgName; ?></td>
				<td><?php echo $app_date; ?></td>
				<td><?php echo $AppNo; ?></td>
				<td><?php echo $Name; ?></td>
				<td><?php echo $Father; ?></td>
				<td><?php echo $CfLastName; ?></td>
				<td><?php echo $Sex; ?></td>
				<td><?php echo $MaritalStat; ?></td>
				<td><?php echo $BirthDate; ?></td>
				<td><?php echo $EMail; ?></td>
				<td><?php echo $Mobile; ?></td>
				<td><?php echo $Addr1.' '.$Addr2.' '.$Addr3; ?></td>
				<td><?php echo $District; ?></td>
				<td><?php echo $Taluka; ?></td>
				<td><?php echo $State; ?></td>
				<td><?php echo $Country; ?></td>
				<td><?php echo $Nationality; ?></td>
				<td><?php echo $Pin; ?></td>
				<td><?php echo $ClgTalukaName; ?></td>
				<td style="text-align: center;"><?php echo $Domicile; ?></td>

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
				            <td colspan="23"></td>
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
			<tr><td colspan="12" style="text-align: center;color: red;">No Record Found...!</td></tr>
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


