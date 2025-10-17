<?php
require_once("../shared/shared_files.php");
require_once("../shared/pagination.class.php");
extract($_POST);
if(PARAM_CONFIG_MODE=='MUHS' or PARAM_CONFIG_MODE=='SSUHS')
{
    $NameColumns="FullName";
}
elseif(PARAM_CONFIG_MODE=='MGM'){ $NameColumns="Name"; }
else{ $NameColumns="concat(Name,' ',Father,' ',CfLastName)"; }

// Student name permutation/combination
$CandidateNameFormat=array("LFM"=> "concat(CfLastName,' ',Name,' ',Father)","FML"=> "concat(Name,' ',Father,' ',CfLastName)","LFMMO"=> "concat(CfLastName,' ',Name,' ',Father, ' (',Mother,') ')","FMLMO"=> "concat(Name,' ',Father,' ',CfLastName, ' (',Mother,') ')" ,"TABNAME"=>"StuFullNameEng","FNAME"=> "Name","ICRFNAME"=>"FullName");

// Pagination Code
$perPage = new PerPage("50");
$paginationlink = "StuPassCertiTbl.php?page=";
$formid='#StuPassCertiAppr';
$responseid='#StudentMarksList';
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

$SalutationMaster = "SELECT IniName,IniId FROM CtInitialMaster WHERE IniStat='1' AND EntryStat='E'";
$ResSalutation=fexecute($SalutationMaster);
while($GetSalutation=farray_fetch($ResSalutation))
{
	extract($GetSalutation);
	$ArrSalutation[$IniId] = $IniName;
}
$BranchComboCond="";
if($sel_branch!='')
{
	$BranchComboCond=" and CfBrId=$sel_branch";
}

$SqlBranchMaster="select CfBrId, branch_name, pattern_name from branch where  CfCoId=$sel_course $BranchComboCond and EntryStat=1";
$ResBranchMaster=fexecute($SqlBranchMaster);
while($GetBranchMaster=farray_fetch($ResBranchMaster))
{
	extract($GetBranchMaster);
	$ArrBranchName[$CfBrId] = $branch_name;
	$ArrOfBranchMaster[$CfBrId]=$branch_name." - Pattern Name : ".$pattern_name;
	$ArrOfBranchIds[]=$CfBrId;
}

$SqlExamMaster="select CfCoId, CfBrId, EmId, EmName, EmConv from Exams where CfCoId=$sel_course and CfBrId IN ('" . implode($ArrOfBranchIds, "', '") . "')  and EntryStat=1";
$ResExamMaster=fexecute($SqlExamMaster);
while($GetExamMaster=farray_fetch($ResExamMaster))
{
	extract($GetExamMaster);
	$ArrOfBrId[$EmId]=$CfBrId;
	$ArrOfCoId[$EmId]=$CfCoId;
	$ArrOfExamMaster[$EmId]=$EmName;
	$ArrOfIsConvocation[$EmId]=$EmConv;
}
//Pc_Certi_Counter('LOCK',$sel_session,'1');
$ExmSrNo = GetExmSrNo($ExmId);
$CertId = get_val("SELECT CdId FROM codes WHERE CdType='CERT_MAST' AND CdCode='PC' LIMIT 1","CdId");
foreach($ArrOfIsConvocation as $IOfCovEmId => $IsConvocation)
{
	if($IsConvocation=='Y')
	{
		?>
		<table id="myTable" class="table table-hover abc">
			<thead>
			    <tr>
			        <th width="50%" style="text-align:left" colspan="3">Branch Name : <?php echo $ArrOfBranchMaster[$ArrOfBrId[$IOfCovEmId]]; ?></th>
			        <th width="50%" style="text-align:left" colspan="3">Exam Name : <?php echo $ArrOfExamMaster[$IOfCovEmId]; ?></th>
			    </tr>
			</thead>
		</table>
		<?php

		/* 
			Show branch in marksheet if configured in marksheet master get it from there 
		*/
		$MarkSheetId=get_val("SELECT MarkSheetId from AssignMarkSheet where ExmSrNo<='$ExmSrNo' and EmId='$IOfCovEmId' and EntryStat='1' order by Id desc limit 1","MarkSheetId");
		$SqlMarkSheetMaster="SELECT MarkSheetHeader, MarkSheetShowTyp from MarkSheetMaster where MarkSheetId='$MarkSheetId' and MarkSheetStat='1' limit 1";
		$ResMarkSheetMaster=fexecute($SqlMarkSheetMaster);
		$GetMarkSheetMaster=farray_fetch($ResMarkSheetMaster);
		extract($GetMarkSheetMaster);
		$JsonArrOfMarkSheetHeader=json_decode($MarkSheetHeader,true);
		// echo "<pre>"; print_r($JsonArrOfMarkSheetHeader); exit;
		foreach($JsonArrOfMarkSheetHeader as $SubHeaderConfig)
		{
			$ArrForColList=$SubHeaderConfig[ColumnName];
			if(in_array('SBRANCH',$ArrForColList)){ $BranchName = $ArrBranchName[$sel_branch]; }
		}


		if (PARAM_CONFIG_MODE == 'HBSU') 
		{
			// fetch student name based on marksheet config (hbsu)
		    $MarksheetWiseShowTyp=array_filter(explode('|',$MarkSheetShowTyp));
		    $implodeMarksheetWiseShowTyp='"'.implode('","',$MarksheetWiseShowTyp).'"';

			$ShowCandiName=get_val("select CdCode from codes where CdType='NAMEFORMAT' and CdCode in ($implodeMarksheetWiseShowTyp)","CdCode");
			            
	        if(!empty($ShowCandiName))
	        {
	            $NameColumns=$CandidateNameFormat[$ShowCandiName]; 
	        }
	        elseif ($ShowCandiName == 'TABNAME') 
	        {
	        	$NameColumns=$CandidateNameFormat['LFM']; 
	        }
	        else
	        {
	            $NameColumns=$CandidateNameFormat['LFM']; 
	        }
		}

		// Examination Held Date
		$ExamDate = get_val("SELECT ExmDate FROM `CtExmTimeMaster` WHERE `SnNo` = $sel_session AND `EmId` = $IOfCovEmId and ExmId=$ExmId ORDER BY `ExmDate` ASC LIMIT 1","ExmDate");
		if ($ExamDate=='') // for date on certificate 16-10-24 yb
		{
			$ExamDate=get_val("select EfResDeclDt as ExmDate from ExamForms where SnNo='$sel_session' and ExmId='$ExmId' and EfEmId='$IOfCovEmId' and EfCgId='$sel_college' order by EfResDeclDt asc limit 1","ExmDate");
		}
		$ExamDate = date_create($ExamDate);
	
		$ExamDate = date_format($ExamDate,"d-F-Y");

		unset($ArrOfRgNo);
		unset($ArrOfStudentName);

		$SqlStudentData="select EfId, EfFormNo, EfRgId, AfId, EfRollNo, EfCGPA, EfResDeclDt from ExamForms where ExmId=$ExmId and EfEmId=$IOfCovEmId and EfCgId=$sel_college and EfResult='P' and EfStatus='E' order by EfRollNo";
		$SelStuData=$SqlStudentData.$PagiCondi;
		$ResStuData = fexecute($SelStuData);
		while($GetStudentData=farray_fetch($ResStuData))
		{
			extract($GetStudentData);
			$ArrOfRgNo[]=$EfRgId;
			$ArrOfRoll[$EfRgId]=$EfRollNo;
			$ArrOfIcrId[$EfRgId]=$EfFormNo; // Icr Auto Id
			$ArrOfEfId[$EfRgId]=$EfId; // Exam Form
			$ArrOfAfId[$EfRgId]=$AfId; // Admission Form
			$ArrOfCGPA[$EfRgId]=$EfCGPA; // CGPA
			$ArrOfResultDate[$EfRgId]=$EfResDeclDt; // Result Declare Date
		}

		$SqlIcrName="select RgNo, uniq_id, ProfImg, Father, Mother, Title, Sex, $NameColumns as StudentName from icrregnforms where RgNo IN ( '" . implode($ArrOfRgNo, "', '") . "' )";
	    $ResIcrName=fexecute($SqlIcrName);
	    while($GetIcrName=farray_fetch($ResIcrName))
	    {
	        extract($GetIcrName);
	        $ArrOfStuName[$RgNo]=$StudentName;
	        $ArrOfStuPrefix[$RgNo]=$ArrSalutation[$Title];
	        $ArrOfStudentName[$RgNo]=$StudentName.'_'.$Father.'_'.$Mother.'_'.$Sex;
	        if ($ProfImg=='') 
			{
				$ProfImg=get_val("select StuProfFile from TabStuProfSign where StuUniqId='$uniq_id' and StuStat='1' and EntryStat='E' limit 1","StuProfFile");
				$ArrOfStuImg[$RgNo]="../uploads/".$uniq_id."/".$ProfImg;
				// $ArrOfStuSign[$RgNo]="../uploads/".$uniq_id."/".$SignImg;
			}
			
			if($ProfImg!='' and PARAM_CONFIG_MODE=='MGM')
            {
                $ArrOfStuImg[$RgNo]="../uploads/".$uniq_id."/".$ProfImg;
			}
			if(!file_exists($ArrOfStuImg[$RgNo]))
			{
				$ProfilePath="../uploads/NoImgProf.jpg";
			}
			// if(!file_exists($ArrOfStuImg[$RgNo]))
			// {
			// 	$SignPath="../uploads/NoImgProf.jpg";
			// }
	    }
		

	    $SqlCheckedBox = "SELECT EntryStatus,RgNo,Id,CertInfo,DeptInfo FROM CertForms WHERE CertId='$CertId' AND RgNo IN ( '" . implode($ArrOfRgNo, "', '") . "' )";

	    $ResCheckedBox=fexecute($SqlCheckedBox);
	    while($GetCheckedBox=farray_fetch($ResCheckedBox))
	    {
	        extract($GetCheckedBox);
	        $ApprovalStatus[$RgNo]=$EntryStatus;
	        $JsonDecode = json_decode($CertInfo);
	        // $DeptData = json_decode($DeptInfo);
	        $ArrJsonData[$RgNo] = $CertInfo;
	        $ArrDeptData[$RgNo] = $DeptInfo;
	        $CertiDate[$RgNo] = json_encode($JsonDecode->PublishDate);
			
	        if ($EntryStatus == 1) 
	        { 
	        	?>
	        	<input type="hidden" name="ArrOfHidChkBox[<?php echo $RgNo; ?>]" id="ArrOfHidChkBox_<?php echo $RgNo; ?>" value="<?php echo $Id; ?>_1">
	        	<input type="hidden" name="JsonData[<?php echo $RgNo; ?>]" value='<?php echo $CertInfo; ?>'>
	        	<?php

	        }
	        else
	        { 
	        	?>
	        	<input type="hidden" name="ArrOfHidChkBox[<?php echo $RgNo; ?>]" id="ArrOfHidChkBox_<?php echo $RgNo; ?>" value="<?php echo $Id; ?>_0">
	        	<input type="hidden" name="JsonData[<?php echo $RgNo; ?>]" value='<?php echo $CertInfo; ?>'>
	        	<input type="hidden" name="DeptData[<?php echo $RgNo; ?>]" value='<?php echo $CertInfo; ?>'>
	        	<?php
	        }
	    }
	    ?>
		<table id="myTable" class="table table-hover abc" style="margin-top:-15px;">
			<thead>
			    <tr>
			        <th style="text-align: center;">Sr. No.</th>
			        <th style="text-align: center;">PR No.</th>
			        <th style="text-align: center;">Roll No.</th>
			        <th>Candidate Name</th>
					<!-- //rituja -->
					<!-- <th>CLG NAME</th>  -->
			        <th style="text-align: center;">Certificate</th>
			        <th style="text-align: center;">
			        	<input type="button" style="width:100px;" id="SelectAll" value="Select All" class="btn btn-primary btn-xs" onclick="FuncSelectAll()" />
			        </th>
			    </tr>
			</thead>
			<tbody>
			<?php
			// $AutoCounter=0;
			if ($page==1) {$AutoCounter = 1;}else{$AutoCounter=$start+1;}

			foreach($ArrOfRgNo as $SingleRgNo)
			{
				?>
					<tr>
				        <td style="text-align: center;"><?php echo $AutoCounter++; ?></td>
				        <td style="text-align: center;"><?php echo $SingleRgNo; ?></td>
				        <td style="text-align: center;"><?php echo $ArrOfRoll[$SingleRgNo]; ?></td>

				        <td><?php echo $ArrOfStuName[$SingleRgNo]; ?></td>
				        <td style="text-align: center;">
				        	<?php 
				        	if ($ApprovalStatus[$SingleRgNo] == 1)
				        	{
				        		$data = array('Rg' => $SingleRgNo, 'Roll' => $ArrOfRoll[$SingleRgNo], 'FormId' => $ArrOfIcrId[$SingleRgNo], 'CD' => $CertiDate[$SingleRgNo], 'StuName' => $ArrOfStudentName[$SingleRgNo], 'StuImg' => $ArrOfStuImg[$SingleRgNo], 'ExamDate' => $ExamDate, 'Prefix' => $ArrOfStuPrefix[$SingleRgNo],'Branch'=>$BranchName, 'CGPA' => $ArrOfCGPA[$SingleRgNo], 'ResultDate' => $ArrOfResultDate[$SingleRgNo], 'jsonData' => $ArrJsonData[$SingleRgNo], 'session' => $sel_session ,'branch_id' => $sel_branch,'DeptData' => $ArrDeptData[$SingleRgNo] );
								//fellowship new logic
									$baseUrl = ($sel_course == '472') ? "StuPassCertiPdfFlwshp.php?StuData=" : "StuPassCertiPdf.php?StuData=";
									$baseUrl .= base64_encode(urlencode(serialize($data)));
									$MarkHref = $baseUrl;
								//
				        		?>
				        		<!-- <a style="color:red; text-decoration:none;" href="StuPassCertiPdf.php?StuData=<?php echo base64_encode(urlencode(serialize($data)));?>" target='_blank'><i class="fa fa-file-pdf-o" aria-hidden="true" style="color:red;font-size:18px;"></i></a> -->
								<a style="color:red; text-decoration:none;" href="<?php echo $MarkHref;?>" target='_blank'><i class="fa fa-file-pdf-o" aria-hidden="true" style="color:red;font-size:18px;"></i></a>
				        		<?php
				        	}
				        	?>
				        </td>
				        <td style="text-align: center;">
				        	<input type="checkbox" name="PassCertiApprove[]" id="PassCertiApprove_<?php echo $SingleRgNo; ?>" value="<?php echo $SingleRgNo; ?>">
				        	<input type="hidden" name="ArrStuRgNo[]" id="ArrStuRgNo[]" value="<?php echo $SingleRgNo; ?>">
				        	<input type="hidden" name="ArrStuEmId[]" id="ArrStuEmId[]" value="<?php echo $IOfCovEmId; ?>">
				        	<input type="hidden" name="ArrStuEfId[]" id="ArrStuEfId[]" value="<?php echo $ArrOfEfId[$SingleRgNo]; ?>">
				        	<input type="hidden" name="ArrStuAfId[]" id="ArrStuAfId[]" value="<?php echo $ArrOfAfId[$SingleRgNo]; ?>">
				        	<input type="hidden" name="ArrStuCGPA[]" id="ArrStuCGPA[]" value="<?php echo $ArrOfCGPA[$SingleRgNo]; ?>">
				        	<input type="hidden" name="ArrStuResDate[]" id="ArrStuResDate[]" value="<?php echo $ArrOfResultDate[$SingleRgNo]; ?>">
				        	<input type="hidden" name="ArrEfFormNo[]" id="ArrEfFormNo[]" value="<?php echo $ArrOfIcrId[$SingleRgNo]; ?>">
        					<input type="hidden" name="ArrStuRollNo[]" id="ArrStuRollNo[]" value='<?php echo $ArrOfRoll[$SingleRgNo]; ?>'>
        					<input type="hidden" name="ArrOfStuImg[<?php echo $SingleRgNo; ?>]" id="ArrOfStuImg[]" value='<?php echo $ArrOfStuImg[$SingleRgNo]; ?>'>
        					<input type="hidden" name="ArrOfStudentName[]" id="ArrOfStudentName[]" value='<?php echo $ArrOfStudentName[$SingleRgNo]; ?>'>
        					<input type="hidden" name="ArrOfStuPrefix[]" id="ArrOfStuPrefix[]" value='<?php echo $ArrOfStuPrefix[$SingleRgNo]; ?>'>
        					<input type="hidden" name="CertiDate[]" id="ArrOfStuCertiDate[]" value='<?php echo $CertiDate[$SingleRgNo]; ?>'>
        					<input type="hidden" name="DeptDatahide[<?echo $SingleRgNo?>]" id="ArrDeptData[]" value='<?php echo $ArrDeptData[$SingleRgNo];?>'>
				        </td>
				    </tr>
				<?php
			}
			?>
			<!-- Exam Date -->
			<input type="hidden" name="ExamDate" id="ExamDate" value="<?php echo $ExamDate; ?>">
			<!-- Branch -->
			<input type="hidden" name="BranchName" id="BranchName" value="<?php echo $BranchName; ?>">
			</tbody>
			<?php
			// For Pagination
			$Result=fexecute($SqlStudentData);
            $rowcount=mysqli_num_rows($Result);
			$perpageresult = $perPage->getAllPageLinks($rowcount,$paginationlink,$formid,$responseid,$loaderclass); ?>
			<!-- Hidden Field On front Page -->
        	<script>   $("#rowcount").val('<? echo $rowcount; ?>');</script>
        	<!-- For Pagination-->
		</table>
		<input type='hidden' name='page_href' id='page_href' value='<? echo $page; ?>'>
		<div id="pagination"><? echo $perpageresult; ?></div>
		<?php
	}
}
?>
<?php
foreach($ApprovalStatus as $ApprovalIndex => $SingleStatus)
{
    if($SingleStatus!=0)
    {
        ?><script>$("#PassCertiApprove_<?php echo $ApprovalIndex; ?>").prop( "checked", true );</script><?php
    }
}
?>