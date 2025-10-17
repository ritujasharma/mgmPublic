<?php 
extract($_POST);
require_once("../shared/shared_files.php");
require_once("../shared/pagination.class.php");
$login_id=$_SESSION['login_id'];
date_default_timezone_set('Asia/Kolkata');
$TimeStamp=date('d-m-Y h:i:s A');
	
	$StuSearch = $_POST['StudentData'];
	$UserId = get_val("SELECT uname FROM CtLogin WHERE uname='$StuSearch'","uname");
	if ($UserId != '') { $UserId=$UserId;}else{$UserId=$StuSearch;}

	// Pagination Code
	$perPage = new PerPage("10");
    $paginationlink = "SearchStudentTbl.php?page=";
    $formid='#FormView';
    $responseid='#display';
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

	$studata ="SELECT p.StuRgNo, p.StuId,p.StuWrkFlwMode,p.EntryStat,p.StuStat,p.StuUniqId,p.StuLoginId,p.StuFirstNameEng,p.StuMidNameEng,p.StuLastNameEng,p.StuAppNo,a.StuId,a.StuUniqId, a.StuMobNo, a.StuEmailId, l.login_id, l.uname FROM TabStuPersonal AS p JOIN TabStuAddress AS a ON p.StuUniqId = a.StuUniqId AND p.StuId = a.StuId JOIN CtLogin AS l ON p.StuLoginId = l.login_id where StuAppNo='$StuSearch' OR p.StuRgNo='$StuSearch' OR l.uname='$UserId' OR CONCAT( StuFirstNameEng, ' ', StuMidNameEng, ' ', StuLastNameEng) LIKE '%$StuSearch%' OR CONCAT( StuLastNameEng, ' ', StuFirstNameEng, ' ', StuMidNameEng ) LIKE '%$StuSearch%' OR CONCAT( StuFirstNameEng, ' ', StuLastNameEng ) LIKE '%$StuSearch%' OR CONCAT( StuLastNameEng, ' ', StuFirstNameEng ) LIKE '%$StuSearch%' OR StuFirstNameEng LIKE '%$StuSearch%' OR StuMidNameEng LIKE '%$StuSearch%' OR StuLastNameEng LIKE '%$StuSearch%' OR StuMobNo LIKE '%$StuSearch%' OR StuEmailId LIKE '%$StuSearch%'";
	$SelStuData=$studata.$PagiCondi;
	$Qry = fexecute($SelStuData);
	$rowcount = fnum_rows($Qry);

		if ($rowcount == 0)
		{
			new_alert('fa fa-warning', 'WARNING', 'No Student Record Found...!', 'Red', 'close','','','','StudentData','StudentData');
			exit();
		}
		else
		{?>

		<div class="container-fluid">
			<table class="table table-bordered">
				<thead>
					<tr>
						<th style="text-align: center;">Sr No.</th>
						<th>Candidate Name</th>
						<th style="text-align: center;">Mobile No.</th>
						<th>Email-Id</th>
						<th style="text-align: center;">View</th>
					</tr>
				</thead>

				<?
				if ($page==1) {$count = 1;}else{$count=$start+1;}
			  	while ($Res = farray_fetch($Qry))
				{
					extract($Res);
					?>
					<tr>
						<td style="text-align: center;"><?=$count;?></td>
						<td><?=$StuFirstNameEng.' '.$StuMidNameEng.' '.$StuLastNameEng;?></td>
						<td style="text-align: center;"><?=$StuMobNo;?></td>
						<td><?=$StuEmailId;?></td>
						<td style="text-align: center;"><a href="SearchStudentView.php?uid=<?= base64_encode($StuUniqId);?>&stuid=<? echo base64_encode($StuId); ?>&ES=<?=$EntryStat;?>&StuStat=<?=$StuStat;?>" target="_blank" style="color:green; text-decoration:none;" title="View Profile">View</a></td>
					</tr>
					<?
					$count++;
				}

				// For Pagination
				$Result=fexecute($studata);
                $rowcount=mysqli_num_rows($Result);
				$perpageresult = $perPage->getAllPageLinks($rowcount,$paginationlink,$formid,$responseid,$loaderclass); ?>
				<!-- Hidden Field On front Page -->
            	<script>   $("#rowcount").val('<? echo $rowcount; ?>');</script>
            	<!-- For Pagination-->
			</table>

            <input type='hidden' name='page_href' id='page_href' value='<? echo $page; ?>'>
			<div id="pagination"><? echo $perpageresult; ?></div>
		</div>
			<!-- Container Fluid-->
	<? } // if Record found

