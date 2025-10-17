<?
require_once("../shared/shared_files.php");
extract($_POST);

$Mode=$_REQUEST['A'];
if($Mode=='X')
{
	header("Content-type: application/octet-stream");  
	header("Content-Disposition: attachment; filename=MeritStudentList.xls");  
	header("Pragma: no-cache");  
	header("Expires: 0"); 

}
else
{
	include('../MPDF/mpdf.php');
	$mpdf=new mPDF('win-1252','A4-L','','',5,5,70,25,15,10);
	$mpdf->SetDisplayMode('fullpage');
}
if($_SESSION['CgId']!='')
{   
    $sel_college=$_SESSION['CgId'];;
}

$SnYear=get_val("select concat(SnYear,' - ',SnName) as  SnYear from Sessions where SnNo='$sel_session' limit 1","SnYear");
$FacName=GetMasterName('Faculty',$sel_faculty);
if($InHouse=='1'){$InHouseStatus='Yes';}else{$InHouseStatus='No'; }
$SqlAdmMode="SELECT AdmModeName,AdmModeType,AdmModeLevel FROM `AdmModeConfig` where AdmModeId='$AdmModeId' and AdmModeStat='1' limit 1";
$ResAdmMode=fexecute($SqlAdmMode);
$GetAdmMode=farray_fetch($ResAdmMode);
extract($GetAdmMode);
$AdmMode=get_val("select CdDesc from codes where CdId='$AdmModeType' and CdType='ADM_TYPE' limit 1","CdDesc");
$LevelDesc=get_val("select LevelDesc from CtCourseLevel where LevelId='$AdmModeLevel' limit 1","LevelDesc");
$header='
    <table border="1" width="100%" style="border-collapse: collapse;">
        <tbody>
            <tr>
                <td align="center" width="15%"><img src="'.UNIVERSITY_LOGO.'" height="08%" width="08%" /></td>
                <td align="center" ><h2>'.UNIVERSITY_NAME_HALLTICKET.'</h2><h5>'.$NaacDesc.'</h5><br>
                </td>
            </tr>
            <tr> <td colspan="2" align="center" style="padding-top:10px !important;padding-bottom:10px !important;"> <h3>Merit Based Admission Student List </h3></td></tr>   
        </tbody>
    </table>
    <table border="1" width="100%" style="border-collapse: collapse;">
    <tbody>        
            <tr>
                <td><b>Academic Year</b> : '.$SnYear.'</td>
                <td><b>Admission Mode </b> : '.$AdmMode.'</td>
                <td ><b>Admission Mode Level</b> : '.$LevelDesc.'</td>
            </tr>
            <tr>
                <td colspan="2"><b>Admission Mode Child Name </b> : '.$AdmModeName.'</td>
                <td><b>Faculty </b> : '.$FacName.'</td>
            </tr>
            <tr>
                <td><b>Course </b> : '.$CourseMaster[$sel_course].'</td>
                <td><b>Branch </b> : '.$BranchMaster[$sel_branch].'</td>
                <td><b>College </b> : '.$ClgMaster[$sel_college].'</td>
            </tr>
            <tr>
                <td><b>In-House </b> : '.$InHouseStatus.'</td>
                <td><b>Statuse </b> : '.$CodesMaster[$AdmModeStatus].'</td>
                <td><b> </b></td>
            </tr>
        </tbody>
    </table>
';

$footer='
<table width="100%" style="border:0px !important;">
    <tr>
        <td width="33.33%" align="left" style="font-size:12px !important; border:0px;">Print Date:'.$TimeStamp.'</td>
        <td width="13.33%"  style="font-size:12px; border:0px !important; text-align:center;">&nbsp;&nbsp;Page {PAGENO} of {nb}</td> 
    </tr>
</table>
';
if($Mode!='X')
{
$mpdf->SetHTMLHeader($header);
$mpdf->SetHTMLFooter($footer); 
}
?>
<html>
<head>
<style type="text/css">
table thead tr {
       
    }
    table thead th {
        font-size:10px;
        padding:3px !important;
        padding-left:05px !important;
    }
    table tbody tr td {
        font-size:10px;
        padding:2px !important;
        padding-left:05px !important;
    }
</style>
</head>
<body>
<div class="container-fluid" id="abc">
<div class="row">
<?
if($Mode=='X')
{
	echo '
    <table border="1" width="100%" style="border-collapse: collapse;">
    <tbody> 
	<tr> <td align="center" colspan="10" style="padding-top:10px !important;padding-bottom:10px !important;"> <h3>Merit Based Admission Student List </h3></td></tr>  
			<tr>
                <td align="center" colspan="10"><h2>'.UNIVERSITY_NAME_HALLTICKET.'</h2><h5>'.$NaacDesc.'</h5><br></td>
            </tr>	
            <tr>
                <td colspan="3"><b>Academic Year</b> : '.$SnYear.'</td>
                <td colspan="3"><b>Admission Mode </b> : '.$AdmMode.'</td>
                <td colspan="4"><b>Admission Mode Level</b> : '.$LevelDesc.'</td>
            </tr>
            <tr>
                <td colspan="7"><b>Admission Mode Child Name </b> : '.$AdmModeName.'</td>
                <td colspan="3"><b>Faculty </b> : '.$FacName.'</td>
            </tr>
            <tr>
                <td colspan="3"><b>Course </b> : '.$CourseMaster[$sel_course].'</td>
                <td colspan="3"><b>Branch </b> : '.$BranchMaster[$sel_branch].'</td>
                <td colspan="4"><b>College </b> : '.$ClgMaster[$sel_college].'</td>
            </tr>
            <tr>
                <td colspan="3"><b>In-House </b> : '.$InHouseStatus.'</td>
                <td colspan="3" ><b>Statuse </b> : '.$CodesMaster[$AdmModeStatus].'</td>
                <td colspan="4"><b> </b></td>
            </tr>
        </tbody>
    </table> <br><br>';
}
?>
<table border="1" width="150%"  style="border-collapse: collapse;">
    <thead>
        <tr>
            <th style="text-align:center" >Sr No.</th>
            <th style="text-align:center" >Registration No.</th>
            <th style="text-align:center" >Registration Date</th>
            <th style="text-align:left" >Candidate Name</th>
            <?if($Mode=='X')
			{?>
				 <th style="text-align:left">Email</th>
				 <th style="text-align:left">Mobile</th>
			<?}?>
            <th style="text-align:left">Category</th>
            <th >Allotment Category</th>
            <th style="text-align:left">Gender</th>
            <?
             if($AdmModeStatus=='6' or $AdmModeStatus=='7')
             {
                 echo "<th >Amount</th>";
             }
            ?>
            <th style="text-align:left">Quali Level</th>
            <th style="text-align:left">Quali Name</th>
            <th style="text-align:center">Obt Marks</th>
            <th style="text-align:center">Tot Marks</th>
            <th style="text-align:center">Percentage </th>
            <th style="text-align:center">Pass Year</th>
            <th  style="text-align:center">Action</th>
        </tr>
       
    </thead>
    <tbody>
        <?$C=1;
            
            if(!empty($sel_faculty) and empty($sel_course))
            {
                $WhereCondi=$WhereCondi." and  StudPrefCoId in ( SELECT CfCoId FROM `Courses` where CfFcId='$sel_faculty' and CoStat='1')";
                $MasterCondi= "";
                $MasterClgCondi= " and CfCoId in ( SELECT CfCoId FROM `Courses` where CfFcId='$sel_faculty' and CoStat='1')";
                $MasterBrCondi= " and CfCoId in (SELECT CfCoId FROM `Courses` where CfFcId='$sel_faculty' and CoStat='1')";
            }
            elseif(!empty($sel_course))
            {
                $WhereCondi=$WhereCondi." and  StudPrefCoId='$sel_course'";
                $MasterClgCondi=$MasterCondi= " and CfCoId='$sel_course'";
                $MasterBrCondi= " and CfCoId='$sel_course'";
                
            }
            if(!empty($sel_branch))
            {
                $WhereCondi=$WhereCondi." and  StudPrefBrId='$sel_branch'";
                $MasterBrCondi= $MasterBrCondi." and CfBrId='$sel_branch'";
            } 
            else
            {
                $MasterBrCondi= $MasterBrCondi;
            }
            if(!empty($sel_college))
            {
                $WhereCondi=$WhereCondi." and  StudPrefCgId='$sel_college'";
                $MasterClgCondi=$MasterClgCondi." and CgId='$sel_college'";
            }
            else
            {
                $MasterClgCondi=$MasterClgCondi."";
            }
           
            if($InHouse!='')
            {
                if($InHouse=='1')
                {
                    $WhereCondi=$WhereCondi." and  sr.StuInHouse='1' ";
                    $WhereCondi=$WhereCondi." and StuQualClg='$sel_college'";
                }
                else
                {
                    $WhereCondi=$WhereCondi." and StuQualClg!='$sel_college' ";
                }
               
            }
            $EmId=get_val("SELECT EmId FROM `Exams` where CfBrId='$sel_branch' and CfCoId='$sel_course' and EntryStat='1' and EmSrNo='1' limit 1","EmId");
            $PaymentCondi="select StuId,PaymentAmnt from PaymentResponse as r join StuAdmPaymentDetails as d on StuId=StuAdmPayStuId and SnNo=StuAdmPaySnNo and EmId=StuAdmPayEmId  and PaymentId=StuAdmPayResId where PaymentStat='1' and r.Module='AF' and StuAdmPaySnNo='$sel_session' and StuAdmPayEmId='$EmId' and StuAdmPayCgId='$sel_college' and SnNo='$sel_session' and EmId='$EmId' and StuAdmPayStat='1' and StuAdmPaidStat='1'";
            $ResPaymentCondi=fexecute($PaymentCondi);
            unset($ArrPaidStuId); unset($ArrPaidAmountStuId);
            while($PayementData=farray_fetch($ResPaymentCondi))
            {
                $ArrPaidStuId[]=$PayementData['StuId'];
                $ArrPaidAmountStuId[$PayementData['StuId']]=$PayementData['PaymentAmnt'];
            }
             $ImplodePaidStu="'".implode("','",$ArrPaidStuId)."'";
            if($AdmModeStatus!='')
            {
                if($AdmModeStatus=='4')
                {
                    $WhereCondi=$WhereCondi." and  StuPrefAllotStat='0' and  r.StudReqPayStat='1' "; //and StudAllotedPref=0
                    $TempJoinTbl="  join TempAllotMaster as TA";
                    $TempJoinTblOnCondi="  and TA.StuId=p.StudPreStudId AND CoId=StudPrefCoId and BrId=StudPrefBrId and CgId=StudPrefCgId";
                    $TempTblCol=" , AllotmentCategory ";
                    $TempTblWhere="  and `MeritListNo`='$MeritListNo' ";
                }
                elseif($AdmModeStatus=='5')
                {
                    $WhereCondi=$WhereCondi." and  StuPrefAllotStat='4' and  r.StudReqPayStat='1'";
                }
                elseif($AdmModeStatus=='2')
                {
                    //$AdmFeeCond=" and s.StuId IN ($PaymentCondi )" ;
                    $AdmFeeCond=" and s.StuId IN ($ImplodePaidStu )" ;
                    $WhereCondi=$WhereCondi." and  StuPrefAllotStat='4' and  r.StudReqPayStat='1' $AdmFeeCond";
                }
                elseif($AdmModeStatus=='6')
                {
                    $WhereCondi=$WhereCondi." and  StuPrefAllotStat='1' and  r.StudReqPayStat='1'";
                }elseif($AdmModeStatus=='7')
                {
                    $WhereCondi=$WhereCondi." and  StuPrefAllotStat='6' and  r.StudReqPayStat='1'";
                }
                else
                {
                    $WhereCondi=$WhereCondi." and  StuPrefAllotStat='$AdmModeStatus' and  r.StudReqPayStat='1'";
                }
            }

            if($AdmModeStatus!='4')
            {
                $SqlTempAllotMaster="SELECT AllotmentCategory,StuId FROM `TempAllotMaster` where CoId='$sel_course' and BrId='$sel_branch' and CgId='$sel_college'";// MeritListNo='$MeritListNo' and
                $ResSqlTempAllotMaster=fexecute($SqlTempAllotMaster);
                $ArrAllotmentCategory=array();
                while($GetTempAllotMaster=farray_fetch($ResSqlTempAllotMaster))
                {
                    extract($GetTempAllotMaster);
                    $ArrAllotmentCategory[$StuId]=$AllotmentCategory;
                }
            }
            $AllotmentCategory='';

            if(PARAM_CONFIG_MODE=='HBSU')
            {
                $GenderMaster=array("M"=>"Male","F"=>"Female","T"=>"Do Not Wish To Specify");
            }
            else
            {
                $GenderMaster=array("M"=>"Male","F"=>"Female","T"=>"Transgender");
            }
             $SqlCoColleges1="SELECT  distinct concat(StuLastNameEng,' ',StuFirstNameEng,' ',StuMidNameEng) as Name,StuLoginId,StuGender,StudReqStuId,StudReqUniqId,sr.StuConstiCate as CategoryId,StuWrkFlwMode,StudPrefAutoId,StudAllotedPref,StuPrefAllotStat,StuMobNo,StuEmailId,StudPrefCoId,StudPrefBrId,StudPrefCgId, if(sr.StuInHouse=1,'Yes','No')  as StuInHouse,StuQualPassYr,StuQualMarksObt,LevelName,StuQualName,StuQualMarksTot,StuQualPercent,StuQualLvl $TempTblCol FROM 
            
            `PreAdmStudRequest` as r join PreAdmStudPref as p join TabStuPersonal as s join TabStuReservation as sr join TabStuAddress as ad join TabStuQualification as q join CtCourseLevel as l $TempJoinTbl
            
             on p.StudPreStudId=r.StudReqStuId and p.StudPrefUniqId=r.StudReqUniqId and r.StudReqAdmMode=p.StudPrefAdmMode and r.StudReqAdmModeId=p.StudPrefAdmModeId
             and r.StudReqStuId=s.StuId  and r.StudReqUniqId=s.StuUniqId and 
             r.StudReqStuId=sr.StuId  and r.StudReqUniqId=sr.StuUniqId and
              r.StudReqStuId=ad.StuId  and r.StudReqUniqId=ad.StuUniqId and r.StudReqUniqId=q.StuUniqId and  r.StudReqStuId=q.StuId and q.StuQualLvl=l.LevelId $OnCondition $TempJoinTblOnCondi
              
              where r.StudReqSnNo='$sel_session' and p.StudPrefSnNo='$sel_session' and r.StudReqStat='1' and StudPrefStat='1' and r.StudReqAdmMode='2' and q.StuStat='1' and s.StuStat='1' and sr.StuStat='1' and StudReqAdmModeId='$AdmModeId' $WhereCondi  and StuQualName in (SELECT distinct ElgCoPId FROM `CoursesElg` where ElgCoSnNo='$sel_session' and AdmCoId='$sel_course' and AdmBrId='$sel_branch' and AdmEmSrNo='1' and ElgCoAdmMode like '%|2|%' and ElgCoStat='1') $TempTblWhere order by l.LevelSeq,StuQualPercent desc";// and s.EntryStat in ('12','-22','8')

             
            $SqlCoColleges=$SqlCoColleges1;
            $ResCoCollege=fexecute($SqlCoColleges);
            $Count=mysqli_num_rows($ResCoCollege);
            if($Count > 0)
            {
                while($CocollegesData=farray_fetch($ResCoCollege))
                {
                    extract($CocollegesData);
                    $Uname=get_val("SELECT uname FROM `CtLogin` where login_id='$StuLoginId' limit 1","uname");
                    if(is_numeric($StuQualName))
                    {
                        if($StuWrkFlwMode=='2' OR $StuWrkFlwMode=='3')
                        {
                            $StuQualCoName=get_val("select ElgCoName from CoursesElg where ElgCoPId='$StuQualName' limit 1","ElgCoName");
                        }
                        else{
                            $StuQualCoName=get_val("select CoName from Courses where CfCoId='$StuQualName' limit 1","CoName");
                        }
                    }
                    else
                    {
                        $StuQualCoName=$StuQualName;
                    }
                    $PaymentTime=get_val("SELECT PaymentDate FROM `PaymentResponse` WHERE `Module`='MA' AND `StuId`='$StudReqStuId' AND PaymentStat='1' AND SnNo='$sel_session' limit 1","PaymentDate");
                    ?>
                    <tr>
                        <td align="center" width='5%'><? echo $C++;?></td>
                        <td align="center" width="9%" style="padding-left:15px;"><?echo $Uname;?></td>
                        <td align="center" width="9%" style="padding-left:15px;"><?echo $PaymentTime;?></td>
                        <td align="left" width="9%" ><?echo $Name;?></td>
                        <?if($Mode=='X')
						{?>
							<td align="left"><?echo $StuEmailId;?></td><td align="left"><?echo $StuMobNo;?></td>
							
						<?}?>
                        <td align="left" width="5%"><?echo $CatMaster[$CategoryId];?></td>
                        <td align="left" width="5%"><? if(empty($AllotmentCategory)){echo $ArrAllotmentCategory[$StudReqStuId];} else{ echo $AllotmentCategory; }?></td>
                        <td align="left" width="5%"><?echo $GenderMaster[$StuGender];?></td><?
                        if($AdmModeStatus=='6' or $AdmModeStatus=='7'){ echo ' <td width="5%">'.$ArrPaidAmountStuId[$StudReqStuId].'</td>'; }
                         ?>
                        <td width="10%"><?echo $LevelName;?></td>
                        <td width="10%"><?echo $StuQualCoName;?></td>
                       
                        <td align="center" width="6%"><?echo $StuQualMarksObt;?></td>
                        <td align="center" width="6%"><?echo $StuQualMarksTot;?></td>
                        <td align="center" width="6%"><?echo $StuQualPercent;?></td>
                        <td align="center" width="6%"><?echo $StuQualPassYr;?></td>
                       
                        <td align="center" width="11%">
                        <?
                            if( $StuPrefAllotStat=='0' and $AdmModeStatus=='4' and $StudAllotedPref=='0') {}
                            elseif($StuPrefAllotStat=='4' and $StuPrefAllotStat!='0' and $AdmModeStatus=='2' and  $StudAllotedPref=='0' ){ }
                            else 
                            {
                                $Stat='';
                                if(($StuPrefAllotStat=='4' or $StuPrefAllotStat=='0') and $StudAllotedPref!='0')
                                {
                                    $QueryStuPrefAllotStat="select StuPrefAllotStat,StudPrefCgId ,StudPrefCoId from PreAdmStudPref where StudPrefAutoId='$StudAllotedPref' and StuPrefAllotStat='1' limit 1";
                                    $ResStufAllotStat=fexecute($QueryStuPrefAllotStat);
                                    $DataAllotStat=farray_fetch($ResStufAllotStat);
                                    extract($DataAllotStat);
                                    if($StudPrefCgId==$sel_college and $StuPrefAllotStat=='1')
                                    { 
                                        $Stat="Admitted In ".$CourseMaster[$StudPrefCoId];
                                    }
                                    else if($StudPrefCgId!=$sel_college and $StuPrefAllotStat=='1')
                                    { 
                                        $Stat="Admitted In ".$ClgMaster[$StudPrefCgId];
                                    }
                                    echo "<span style='color:green'> ".$Stat."</span>"; 
                                }
                                else 
                                {
                                    echo "<span style='color:green'> ".$CodesMaster[$StuPrefAllotStat]."</span>"; 
                                }
                                  
                            }?>
                        </td>
                    </tr><?
                }
            }
            else 
            {
                echo "<tr><td colspan='13' align='center'><span style='color:red;' > No Records </span></td></tr>";
            } ?>
    </tbody>
</table>
</div>
</div>
</body>
</html>
<?
if($Mode!='X')
{
	$html=ob_get_contents();
	ob_end_clean();
	$mpdf->WriteHTML($html);
	$mpdf->Output();
}