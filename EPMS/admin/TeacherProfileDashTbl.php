<?
$ShowPagination='1';
require_once("../shared/shared_files.php");
extract($_POST);
$ShowTable="False";
if($_SESSION['CgId']!=""){
    unset($ArrCgId);
    unset($ArrCgName);
    $ArrCgId[]=$CgId=$_SESSION['CgId'];
    $ArrCgName[]=get_val("select CgName from Colleges where CgId='$CgId' limit 1","CgName");
    $sel_faculty=get_val("select CfFcId from Colleges where CgId='$CgId' limit 1","CfFcId");
    $ArrNtSubmitted=['NA'];
    $ArrTSubmitted=['T','C','F','H'];
    $ArrVerified=['C','F','H'];
    $ArrPending=['T'];
    $ShowTable="True";
}
else
{
    if($user_type!='' and $sel_session!='' and $sel_faculty!='' and $sel_level!='' and $sel_course!='' and $sel_affi_type!='' and $sel_affi_stat!='')
    {
        if($user_type=="R1")
        {
            $ArrNtSubmitted=['NA'];
            $ArrTSubmitted=['T','C','F','H'];
            $ArrVerified=['C','F','H'];
            $ArrPending=['T'];
        }
        elseif($user_type=="R2")
        {
            $ArrNtSubmitted=['NA'];
            $ArrTSubmitted=['T','C','F','H'];
            $ArrVerified=['F','H'];
            $ArrPending=['C'];
        }
        elseif($user_type=="R4")
        {
            $ArrNtSubmitted=['NA'];
            $ArrTSubmitted=['T','C','F','H'];
            $ArrVerified=['H'];
            $ArrPending=['F'];
        }
        
        $GrandTotal=0;
        $GrandTotalReg=0;
        $GrandTotalUnReg=0;
        $GrandNACnt=0;
        $GrandTCnt=0;
        unset($ArrCgId2);
        unset($ArrCoCgId);
        $Condition="";
        $SqlCoColleges="select CfCgId from cocolleges where SnNo=$sel_session and CfCoId='$sel_course'";
        $ResCoColleges=fexecute($SqlCoColleges);
        while($Data=farray_fetch($ResCoColleges))
        {
            extract($Data);
            $ArrCoCgId[]=$CfCgId;
        }
        $Condition=$Condition." and CfCgAffTo='$sel_affi_type' and CfCgAffStat='$sel_affi_stat' and CgId in ( '" . implode($ArrCoCgId, "', '") . "' )";
        $Sql2="select CgId from Colleges where CfFcId='$sel_faculty' $Condition";
        $Res2=fexecute($Sql2);
        while($Data2=farray_fetch($Res2))
        {
            $ArrCgId2[]=$Data2['CgId'];
        }
        if(!empty($ArrCgId2))
        {
            $GrandTotalReg=get_val("select count(TId) as GrandTotalReg from TeacherProfile where CgId in ( '" . implode($ArrCgId2, "', '") . "' ) and LoginId!=''","GrandTotalReg");
            $GrandTotalUnReg=get_val("select count(TId) as GrandTotalUnReg from TeacherProfile where CgId in ( '" . implode($ArrCgId2, "', '") . "' ) and LoginId=''","GrandTotalUnReg");
            $GrandTotal=$GrandTotalReg+$GrandTotalUnReg;
            $GrandNACnt=get_val("select count(TId) as GrandNACnt from TeacherProfile where CfFacId='$sel_faculty' and CgId in ( '" . implode($ArrCgId2, "', '") . "' ) and ProfileStat in ( '" . implode($ArrNtSubmitted, "', '") . "' ) and LoginId!=''","GrandNACnt");
            $GrandTCnt=get_val("select count(TId) as GrandTCnt from TeacherProfile where CfFacId='$sel_faculty' and CgId in ( '" . implode($ArrCgId2, "', '") . "' ) and ProfileStat in ( '" . implode($ArrTSubmitted, "', '") . "' )  and LoginId!=''","GrandTCnt");
        }
        
        if($SearchValue!="")
        {
            $Condition=$Condition." and CgCode like '%$SearchValue%' or CgName like '%$SearchValue%'";
        }

        unset($ArrCgId);
        unset($ArrCgName);
        $perPage = new PerPage("5");
        $paginationlink = "TeacherProfileDashTbl.php?page=";
        $formid='#TeacherProfileDash';
        $responseid='#ShowTeacherStat';
        $loaderclass='.body_overlay';
        $page = 1;
        if(!empty($_REQUEST["page"])) {
            $page = $_REQUEST["page"];
        }
        $start = ($page-1)*$perPage->perpage;
        if($start < 0) { $start = 0; }
        $Sql="select CgId, CgCode, CgName from Colleges where CfFcId='$sel_faculty' $Condition"; 
        $Query =  $Sql . " limit " . $start . "," . $perPage->perpage; 
        $Result=fexecute($Query);
        while($Row=farray_fetch($Result))
        {
            $ArrCgId[]=$Row['CgId'];
            $ArrCgName[]=$Row['CgCode']." - ".$Row['CgName'];
        }
        if(empty($rowcount)) {
            $Result  = mysqli_query($conn,$Sql);
            $rowcount=mysqli_num_rows($Result);
        }

        ?><script>
            $("#rowcount").val('<? echo $rowcount; ?>');
            $("#GrandTotal").val('<? echo $GrandTotal; ?>');
            $("#GrandTotalReg").val('<? echo $GrandTotalReg; ?>');
            $("#GrandTotalUnReg").val('<? echo $GrandTotalUnReg; ?>');
            $("#GrandNACnt").val('<? echo $GrandNACnt; ?>');
            $("#GrandTCnt").val('<? echo $GrandTCnt; ?>');
        </script><?
        $perpageresult = $perPage->getAllPageLinks($rowcount,$paginationlink,$formid,$responseid,$loaderclass);
        $ShowTable="True";
    }
    else
    {
        $ShowTable="False";
    }
}
if($ShowTable=="True")
{
?>
<div class="col-md-12">
<div class="table-responsive">
<table id="myTable" class="table table-hover abc">
    <thead >
        <tr>
            <th width="05%" style="text-align:center;">Sr No.</th>
            <th width="25%">College Name</th>
            <th width="07%" style="text-align:center;">Grand Total</th>
            <th width="07%" style="text-align:center;">Registered</th>
            <th width="08%" style="text-align:center;">Un-Registered</th>
            <th width="08%" style="text-align:center;">Teacher Type</th>
            <th width="05%" style="text-align:center;">Total</th>
			<th width="13%" style="text-align:center;">Not Submitted By Teacher</th>
			<th width="12%" style="text-align:center;">Submitted By Teacher</th>
            <th width="05%" style="text-align:center;">Verified</th>
            <th width="05%" style="text-align:center;">Pending</th>
            
        </tr>
    </thead>
    <tbody>
	<?
		$Count=$start;
		foreach($ArrCgId as $CKey => $CgId)
		{
            $TotCnt=0;
            $TotReg=get_val("select count(TId) as TotCnt from TeacherProfile where CfFacId='$sel_faculty' and CgId='$CgId' and LoginId!=''","TotCnt");
            $TotUnReg=get_val("select count(TId) as TotCnt from TeacherProfile where CfFacId='$sel_faculty' and CgId='$CgId' and LoginId=''","TotCnt");
            $TotCnt=$TotReg+$TotUnReg;
    ?>
		<tr>
            <td rowspan="2" style="text-align:center; vertical-align:middle;"><? echo ++$Count; ?></td>
            <td rowspan="2" style="vertical-align:middle;"><? echo $ArrCgName[$CKey]; ?></td>
            <td rowspan="2" style="vertical-align:middle; text-align:center;"><? echo $TotCnt; ?></td>
            <td rowspan="2" style="vertical-align:middle; text-align:center;"><? echo $TotReg; ?></td>
            <td rowspan="2" style="vertical-align:middle; text-align:center;"><? echo $TotUnReg; ?></td>
            <td style="text-align:center;">OLD</td>
            <td style="text-align:center;"><? echo $TotCntO=get_val("select count(TId) as TotCnt from TeacherProfile where CfFacId='$sel_faculty' and CgId='$CgId' and TeacherTyp='O' and LoginId!=''","TotCnt"); ?></td>
			<td style="text-align:center;"><? echo $NACnt=get_val("select count(TId) as NACnt from TeacherProfile where CfFacId='$sel_faculty' and CgId='$CgId' and ProfileStat in ( '" . implode($ArrNtSubmitted, "', '") . "' ) and TeacherTyp='O' and LoginId!=''","NACnt");?></td>
			<td style="text-align:center;"><? echo $TCnt=get_val("select count(TId) as TCnt from TeacherProfile where CfFacId='$sel_faculty' and CgId='$CgId' and ProfileStat in ( '" . implode($ArrTSubmitted, "', '") . "' ) and TeacherTyp='O' and LoginId!=''","TCnt");?></td>
            <td style="text-align:center;"><? echo $VerCnt=get_val("select count(TId) as VerCnt from TeacherProfile where CfFacId='$sel_faculty' and CgId='$CgId' and ProfileStat in ( '" . implode($ArrVerified, "', '") . "' ) and TeacherTyp='O' and LoginId!=''","VerCnt");?></td>
            <td style="text-align:center;"><? echo $PenCnt=get_val("select count(TId) as PenCnt from TeacherProfile where CfFacId='$sel_faculty' and CgId='$CgId' and ProfileStat in ( '" . implode($ArrPending, "', '") . "' ) and TeacherTyp='O' and LoginId!=''","PenCnt");?></td>
            
        </tr>
		<tr>
			<td style="text-align:center;">NEW</td>
            <td style="text-align:center;"><? echo $TotCntN=get_val("select count(TId) as TotCnt from TeacherProfile where CfFacId='$sel_faculty' and CgId='$CgId' and TeacherTyp='N' and LoginId!=''","TotCnt"); ?></td>
			<td style="text-align:center;"><? echo $NACnt=get_val("select count(TId) as NACnt from TeacherProfile where CfFacId='$sel_faculty' and CgId='$CgId' and ProfileStat in ( '" . implode($ArrNtSubmitted, "', '") . "' ) and TeacherTyp='N' and LoginId!=''","NACnt");?></td>
			<td style="text-align:center;"><? echo $TCnt=get_val("select count(TId) as TCnt from TeacherProfile where CfFacId='$sel_faculty' and CgId='$CgId' and ProfileStat in ( '" . implode($ArrTSubmitted, "', '") . "' ) and TeacherTyp='N' and LoginId!=''","TCnt");?></td>
            <td style="text-align:center;"><? echo $VerCnt=get_val("select count(TId) as VerCnt from TeacherProfile where CfFacId='$sel_faculty' and CgId='$CgId' and ProfileStat in ( '" . implode($ArrVerified, "', '") . "' ) and TeacherTyp='N' and LoginId!=''","VerCnt");?></td>
            <td style="text-align:center;"><? echo $PenCnt=get_val("select count(TId) as PenCnt from TeacherProfile where CfFacId='$sel_faculty' and CgId='$CgId' and ProfileStat in ( '" . implode($ArrPending, "', '") . "' ) and TeacherTyp='N' and LoginId!=''","PenCnt");?></td>
            
		</tr>
	<?
		}
	?>
    </tbody>
</table>
</div>
</div>
<div class="col-md-12">
<?
if(!empty($perpageresult))
{
    ?> <div id="pagination"><? echo $perpageresult; ?></div> <?
}
}
?>
</div>