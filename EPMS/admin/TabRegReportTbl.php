
<?
require_once("../shared/shared_files.php");
//$ShowPagination='1';
require_once("../shared/pagination.class.php");
extract($_POST);
if ($_SESSION['CgId']!='') 
{
    $sel_college=$_SESSION['CgId'];
}elseif ($_SESSION['CgId']=='') 
{
    $sel_college;
}
$sel_level=get_val("select CfLevelId from Courses where CfCoId='$sel_course' and CfFcId='$sel_faculty' and EntryStat='1' limit 1","CfLevelId");
?>
<style>
.body_overlay {background-color: rgba(0, 0, 0, 0.6);z-index: 999;position: fixed;left: 0;top: 0;width: 100%;height: 100%;display: none;}
.body_overlay div {position:absolute;left:50%;top:50%;margin-top:-32px;margin-left:-32px;}
</style>

<?
if ($sel_session!='')
{
    $perPage = new PerPage("20");
    $paginationlink = "TabRegReportTbl.php?page=";
    $formid='#StuReport';
    $responseid='#StudentAttendList';
    $loaderclass='.body_overlay';
    $page = 1;
    if(!empty($_REQUEST["page"])) {
        $page = $_REQUEST["page"];
    }
    
    if ($sel_session!='' and $sel_faculty=='') 
	{
		$Sql="select StuFirstNameEng,StuMidNameEng,StuLastNameEng, StuUniqId,StuId from TabStuPersonal where StuSnNo='$sel_session' and StuStat='1'";
	}
	elseif ($sel_session!='' and $sel_faculty!='' and $sel_course=='') 
	{
		$Sql="select p.StuUniqId,p.StuFirstNameEng,p.StuMidNameEng,p.StuLastNameEng,p.StuSnNo,p.StuId from TabStuPersonal as p join TabStuAcademic as a on p.StuUniqId=a.StuUniqId and p.StuId=a.StuId  and p.StuStat=a.StuStat where a.StuAcadFacId='$sel_faculty' and p.StuSnNo='$sel_session' and a.StuStat='1' and p.StuStat='1'";
	}
	elseif ($sel_session!='' and $sel_faculty!='' and $sel_course!='' and $sel_college=='') 
	{
		$Sql="select p.StuUniqId,p.StuFirstNameEng,p.StuMidNameEng,p.StuLastNameEng,p.StuSnNo,p.StuId from TabStuPersonal as p join TabStuAcademic as a on p.StuUniqId=a.StuUniqId where a.StuAcadFacId='$sel_faculty' and p.StuSnNo='$sel_session' and a.StuAcadFacId='$sel_faculty' and a.StuAcadCoId='$sel_course' and a.StuStat='1' and p.StuStat='1'";
	}
	elseif ($sel_session!='' and $sel_faculty!='' and $sel_course!='' and $sel_college!='' and $sel_branch=='') 
	{
		$Sql="select p.StuUniqId,p.StuFirstNameEng,p.StuMidNameEng,p.StuLastNameEng,p.StuSnNo,p.StuId from TabStuPersonal as p join TabStuAcademic as a on p.StuUniqId=a.StuUniqId and p.StuId=a.StuId  and p.StuStat=a.StuStat where a.StuAcadFacId='$sel_faculty' and p.StuSnNo='$sel_session' and a.StuAcadFacId='$sel_faculty' and a.StuAcadCoId='$sel_course' and a.StuAcadCgId='$sel_college' and a.StuStat='1' and p.StuStat='1'";
	}
	elseif ($sel_session!='' and $sel_faculty!='' and $sel_course!='' and $sel_college!='' and $sel_branch!='' and $EmId=='') 
	{
		$Sql="select p.StuUniqId,p.StuFirstNameEng,p.StuMidNameEng,p.StuLastNameEng,p.StuSnNo,p.StuId from TabStuPersonal as p join TabStuAcademic as a on p.StuUniqId=a.StuUniqId and p.StuId=a.StuId  and p.StuStat=a.StuStat where a.StuAcadFacId='$sel_faculty' and p.StuSnNo='$sel_session' and a.StuAcadFacId='$sel_faculty' and a.StuAcadCoId='$sel_course' and a.StuAcadCgId='$sel_college' and a.StuAcadBrId='$sel_branch' and a.StuStat='1' and p.StuStat='1'";
	}
	elseif ($sel_session!='' and $sel_faculty!='' and $sel_course!='' and $sel_college!='' and $sel_branch!='' and $EmId!='') 
	{
		$Sql="select p.StuUniqId,p.StuFirstNameEng,p.StuMidNameEng,p.StuLastNameEng,p.StuSnNo,p.StuId from TabStuPersonal as p join TabStuAcademic as a on p.StuUniqId=a.StuUniqId and p.StuId=a.StuId  and p.StuStat=a.StuStat where a.StuAcadFacId='$sel_faculty' and p.StuSnNo='$sel_session' and a.StuAcadFacId='$sel_faculty' and a.StuAcadCoId='$sel_course' and a.StuAcadCgId='$sel_college' and a.StuAcadBrId='$sel_branch' and a.StuAcadEmId='$EmId' and a.StuStat='1' and p.StuStat='1'";

	}
    $start = ($page-1)*$perPage->perpage;
    $Query =  $Sql . " limit " . $start . "," . $perPage->perpage;
    $ResFinalSql=fexecute($Query);
    //if(empty($rowcount)) 
    {
        $Result  = mysqli_query($conn,$Sql);
        $rowcount=mysqli_num_rows($Result);
    }
    ?><script>
    	$("#rowcount").val('<? echo $rowcount; ?>');
	</script>
<?
    $perpageresult = $perPage->getAllPageLinks($rowcount,$paginationlink,$formid,$responseid,$loaderclass);
    $ShowTable="True";
}else
{
    $ShowTable="False";
}
$ArrTabOrder=[1, 2, 4, 5, 7, 10, 14];// 13
$ArrTab=['Personal Details', 'Contact Details', 'Reservation Details', 'Additional Details', 'Qualification Details', 'Photo & Signature', 'Document Upload']; // 'Bank Details', 'Insurance / Guardian Details'
$StuWrkFlwMode=2;
if($StuWrkFlwMode==2)
{
    array_splice($ArrTabOrder, 2, 0, 3);
    array_splice($ArrTab, 2, 0, "Admission Details");
}
if($StuAdmMode==7)
{
    array_splice($ArrTabOrder, 6, 0, 11);
    array_splice($ArrTab, 6, 0, "Publication Details");
}

if(PARAM_CONFIG_MODE=='SUK')
{
    array_splice($ArrTabOrder, 6, 0, 8);
    array_splice($ArrTab, 6, 0, "Bank Details");

    array_splice($ArrTabOrder,8, 0, 13);
    array_splice($ArrTab, 8, 0, "Insurance / Guardian Details");
}
if($ShowTable=="True")
{
?>
<div class="container-fluid">
    <div class="row">
        <div class="resummain mb0 hidden-xs col-md-12">
            <table class="table table-responsive reslis pd0 mb0">
                <tr>
                <td></td>
                <td><b>Tab Name</b></td>
                <?
                    foreach($ArrTab as $TabKey => $Tab)
                    {
                ?>   
                        <td align="center" id="<? echo $Tab; ?>">
                            <? echo $Tab; ?>
                        </td>
                <?
                    }        
                ?>
                	<td align="center">Action</td>
                </tr>
                <?
                	
                ?>
               <tr>
               	<td align="center"><b>Sr.No</b></td>
               <td><b>Student Name</b></td>
               </tr>
               <tr><?
               		$SrNo=$start;
                	while ($Fdata=farray_fetch($ResFinalSql)) 
                	{
                		extract($Fdata);
                		$PersonalCont=get_val("select count(StuUniqId) as PCount from TabStuPersonal where StuUniqId='$StuUniqId' and StuStat='1' and StuId='$StuId'","PCount");
                		if ($PersonalCont > 0) 
                		{
                			$CheckIcon='<i class="fa fa-check" aria-hidden="true"></i>';
                			$Color="text-align: center;color: green;font-size: 15px;";
                		}
                		elseif ($PersonalCont == 0) 
                		{
                			$CheckIcon='<i class="fa fa-close" aria-hidden="true"></i>';
                			$Color="text-align: center;color: red;font-size: 15px;";
                		}
						$StuAddressCont=get_val("select count(StuUniqId) as ACount from TabStuAddress where StuUniqId='$StuUniqId' and StuStat='1' and StuId='$StuId'","ACount");
                		if ($StuAddressCont > 0) 
                		{
                			$AddCheckIcon='<i class="fa fa-check" aria-hidden="true"></i>';
                			$AColor="text-align: center;color: green;font-size: 15px;";
                		}
                		elseif ($StuAddressCont == 0) 
                		{
                			$AddCheckIcon='<i class="fa fa-close" aria-hidden="true"></i>';
                			$AColor="text-align: center;color: red;font-size: 15px;";
                		}
						$TabStuAcademicCont=get_val("select count(StuUniqId) as AcCount from TabStuAcademic where StuUniqId='$StuUniqId' and StuStat='1' and StuId='$StuId'","AcCount");
						if ($TabStuAcademicCont > 0) 
                		{
                			$AcadmicCheckIcon='<i class="fa fa-check" aria-hidden="true"></i>';
                			$AcadColor="text-align: center;color: green;font-size: 15px;";
                		}
                		elseif ($TabStuAcademicCont == 0) 
                		{
                			$AcadmicCheckIcon='<i class="fa fa-close" aria-hidden="true"></i>';
                			$AcadColor="text-align: center;color: red;font-size: 15px;";
                		}
						$TabStuReservationCont=get_val("select count(StuUniqId) as ResCount from TabStuReservation where StuUniqId='$StuUniqId' and StuStat='1' and StuId='$StuId'","ResCount");
						if ($TabStuReservationCont > 0) 
                		{
                			$ReserCheckIcon='<i class="fa fa-check" aria-hidden="true"></i>';
                			$ReserColor="text-align: center;color: green;font-size: 15px;";
                		}
                		elseif ($TabStuReservationCont == 0) 
                		{
                			$ReserCheckIcon='<i class="fa fa-close" aria-hidden="true"></i>';
                			$ReserColor="text-align: center;color: red;font-size: 15px;";
                		}
						$TabStuExtraInfoCont=get_val("select count(StuUniqId) as ExtCount from TabStuExtraInfo where StuUniqId='$StuUniqId' and StuStat='1' and StuId='$StuId'","ExtCount");
						if ($TabStuExtraInfoCont > 0) 
                		{
                			$ExtraCheckIcon='<i class="fa fa-check" aria-hidden="true"></i>';
                			$ExtraColor="text-align: center;color: green;font-size: 15px;";
                		}
                		elseif ($TabStuExtraInfoCont == 0) 
                		{
                			$ExtraCheckIcon='<i class="fa fa-close" aria-hidden="true"></i>';
                			$ExtraColor="text-align: center;color: red;font-size: 15px;";
                		}
						$TabStuProfSignCont=get_val("select count(StuUniqId) as ProfCount from TabStuProfSign where StuUniqId='$StuUniqId' and StuStat='1' and StuId='$StuId'","ProfCount");
						if ($TabStuProfSignCont > 0) 
                		{
                			$ProfCheckIcon='<i class="fa fa-check" aria-hidden="true"></i>';
                			$ProfColor="text-align: center;color: green;font-size: 15px;";
                		}
                		elseif ($TabStuProfSignCont == 0) 
                		{
                			$ProfCheckIcon='<i class="fa fa-close" aria-hidden="true"></i>';
                			$ProfColor="text-align: center;color: red;font-size: 15px;";
                		}
						$TabStuDocumentCont=get_val("select count(StuUniqId) as DocCount from TabStuDocument where StuUniqId='$StuUniqId' and StuStat='1' and StuId='$StuId'","DocCount");
						if ($TabStuDocumentCont > 0) 
                		{
                			$DocCheckIcon='<i class="fa fa-check" aria-hidden="true"></i>';
                			$DocColor="text-align: center;color: green;font-size: 15px;";
                		}
                		elseif ($TabStuDocumentCont == 0) 
                		{
                			$DocCheckIcon='<i class="fa fa-close" aria-hidden="true"></i>';
                			$DocColor="text-align: center;color: red;font-size: 15px;";
                		}
						$TabStuQualificationCont=get_val("select count(StuUniqId) as QaulCount from TabStuQualification where StuUniqId='$StuUniqId' and StuStat='1' and StuId='$StuId'","QaulCount");
						if ($TabStuQualificationCont > 0) 
                		{
                			$QaulCheckIcon='<i class="fa fa-check" aria-hidden="true"></i>';
                			$QualColor="text-align: center;color: green;font-size: 15px;";
                		}
                		elseif ($TabStuQualificationCont == 0) 
                		{
                			$QaulCheckIcon='<i class="fa fa-close" aria-hidden="true"></i>';
                			$QualColor="text-align: center;color: red;font-size: 15px;";
                		}
						
                		?>
                		<td align="center"><? echo ++$SrNo; ?></td>
                		<td><? echo $StuLastNameEng.' '.$StuFirstNameEng.' '.$StuMidNameEng;?></td>
                		<td align="center">
                			<span style="<? echo $Color; ?>"><? echo $CheckIcon; ?></span>
                		</td>
                		<td align="center"><span style="<? echo $AColor; ?>"><? echo $AddCheckIcon; ?></span></td>
                		<td align="center"><span style="<? echo $AcadColor; ?>"><? echo $AcadmicCheckIcon; ?></span></td>
						<td align="center"><span style="<? echo $ReserColor; ?>"><? echo $ReserCheckIcon; ?></span></td>
                		<td align="center"><span style="<? echo $ExtraColor; ?>"><? echo $ExtraCheckIcon; ?></span></td>
                		<td align="center"><span style="<? echo $QualColor; ?>"><? echo $QaulCheckIcon; ?></span></td>
                		<td align="center"><span style="<? echo $ProfColor; ?>"><? echo $ProfCheckIcon; ?></span></td>
                		<td align="center"><span style="<? echo $DocColor; ?>"><? echo $DocCheckIcon; ?></span></td>
                		<td align="center"><a style="color:green; text-decoration:none;" href="TabStudRegForm.php?A=<? echo base64_encode($StuUniqId); ?>&DD=<? echo base64_encode($StuId); ?>&Mode=DirectEnroll&sel_session=<? echo $sel_session; ?>&FacId=<? echo $sel_faculty; ?>&sel_level=<? //echo $sel_level; ?>&sel_course=<? echo $sel_course; ?>&sel_branch=<? echo $sel_branch; ?>&EmId=<? echo $EmId; ?>&sel_college=<? echo $sel_college; ?>" title="Edit Profile">Edit Profile</a> </span></td>
                		
               </tr>
               <?
                	}
                	if ($SrNo==0) 
                	{
                		?>
                		<tr>
                			<td align="center" colspan="11"><p style="color: red;" >No Records Found..!</p></td>
                		</tr>
                		<?
                	}
                	?>
            </table>
        </div>
    </div>
	<div class="col-md-12" style="margin-top:1%;">
	<?
		if ($SrNo!=0) 
        {
		    if(!empty($perpageresult))
		    {
		        ?> <div id="pagination"><? echo $perpageresult; ?></div> <?
		    }
		}
	}
	?>
	</div>
</div>


