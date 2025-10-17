<?php 
extract($_POST);
require_once("../shared/shared_files.php");
require_once("../shared/pagination.class.php");
$login_id=$_SESSION['login_id'];
date_default_timezone_set('Asia/Kolkata');
$TimeStamp=date('d-m-Y h:i:s A');
	
	$StuSearch = $_POST['Student_PRN'];
	$UserId = get_val("SELECT uname FROM CtLogin WHERE uname='$StuSearch'","uname");
	if ($UserId != '') { $UserId=$UserId;}else{$UserId=$StuSearch;}

	// Pagination Code
	$perPage = new PerPage("10");
    $paginationlink = "RegFormByPRNTbl.php?page=";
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

	// echo $studata = "SELECT p.StuId,StuUniqId,StuFirstNameEng,StuMidNameEng,StuLastNameEng,StuRgNo,StuAppNo,StuLoginId, l.login_id, l.uname, a.StuMobNo, a.StuEmailId FROM TabStuPersonal AS p JOIN TabStuAddress AS a ON p.StuId = a.StuId JOIN CtLogin AS l ON p.StuLoginId = l.login_id where StuAppNo='$StuSearch' OR StuRgNo='$StuSearch' OR CONCAT( StuFirstNameEng, ' ', StuMidNameEng, ' ', StuLastNameEng) LIKE '%$StuSearch%' OR CONCAT( StuLastNameEng, ' ', StuFirstNameEng, ' ', StuMidNameEng ) LIKE '%$StuSearch%' OR CONCAT( StuFirstNameEng, ' ', StuLastNameEng ) LIKE '%$StuSearch%' OR
	// CONCAT( StuLastNameEng, ' ', StuFirstNameEng ) LIKE '%$StuSearch%' OR 
	// StuFirstNameEng LIKE '%$StuSearch%' OR StuMidNameEng LIKE '%$StuSearch%' OR 
	// StuLastNameEng LIKE '%$StuSearch%' OR l.uname='$UserId' OR StuMobNo LIKE '%$StuSearch%' OR StuEmailId LIKE '%$StuSearch%'";

	$studata ="SELECT p.StuRgNo, p.StuId,p.StuWrkFlwMode,p.EntryStat,p.StuStat,p.StuUniqId,p.StuLoginId, p.StuFullNameEng,p.StuFirstNameEng,p.StuMidNameEng,p.StuLastNameEng,p.StuAppNo,a.StuId,a.StuUniqId, a.StuMobNo, a.StuEmailId, l.login_id, l.uname, l.upass_d FROM TabStuPersonal AS p JOIN TabStuAddress AS a ON p.StuUniqId = a.StuUniqId AND p.StuId = a.StuId JOIN CtLogin AS l ON p.StuLoginId = l.login_id where StuAppNo='$StuSearch' OR p.StuRgNo='$StuSearch' OR l.uname='$UserId' OR CONCAT( StuFirstNameEng, ' ', StuMidNameEng, ' ', StuLastNameEng) LIKE '%$StuSearch%' OR CONCAT( StuLastNameEng, ' ', StuFirstNameEng, ' ', StuMidNameEng ) LIKE '%$StuSearch%' OR CONCAT( StuFirstNameEng, ' ', StuLastNameEng ) LIKE '%$StuSearch%' OR CONCAT( StuLastNameEng, ' ', StuFirstNameEng ) LIKE '%$StuSearch%' OR StuFirstNameEng LIKE '%$StuSearch%' OR StuMidNameEng LIKE '%$StuSearch%' OR StuLastNameEng LIKE '%$StuSearch%' OR StuMobNo LIKE '%$StuSearch%' OR StuEmailId LIKE '%$StuSearch%'";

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
						<th class="text-center">Sr No.</th>
						<th>User Name</th>
						<th>Candidate Name</th>
						<th class="text-center">App No.</th>
						<th class="text-center">PRN/Rg.No.</th>
						<th class="text-center">Mobile</th>
						<th>Email</th>
						<th class="text-center">View</th>
					</tr>
				</thead>

				<?
				if ($page==1) {$count = 1;}else{$count=$start+1;}
			  	while ($Res = farray_fetch($Qry))
				{
					extract($Res);
					if(PARAM_CONFIG_MODE=='SSUHS'){
						$StuFirstNameEng=$StuFullNameEng;
						$StuMidNameEng="";
						$StuLastNameEng="";
					}
					?>
					<tr>
						<td class="text-center"><?=$count;?></td>
						<td>
							<?php 
							// ShowStuId pass in get variable for internal use
							if ($ShowStuId == 1) { echo '<b>Stuid : ( '.$StuId.' ) <br> Pass : '.$upass_d.'<br></b> '; }
							echo $uname; ?>
						</td>
						<td><?=$StuFirstNameEng.' '.$StuMidNameEng.' '.$StuLastNameEng;?></td>
						<td class="text-center"><?=$StuAppNo;?></td>
						<td class="text-center"><?=$StuRgNo;?></td>
						<td class="text-center"><?=$StuMobNo;?></td>
						<td ><?=$StuEmailId;?></td>
						<td class="text-center"><a href="RegFormViewDual.php?uid=<?= base64_encode($StuUniqId);?>&stuid=<? echo base64_encode($StuId); ?>&ES=<?=$EntryStat;?>&StuStat=<?=$StuStat;?>" target="_blank" style="color:green; text-decoration:none;" title="View Profile">View</a></td>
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

