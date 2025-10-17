<?
ob_start();
require_once("../shared/shared_files.php");
extract($_POST);
include('../MPDF/mpdf.php');
$mpdf=new mPDF('win-1252','legal-L','','',5,5,85,25,15,10);
$mpdf->SetDisplayMode('fullpage');
$mpdf->useSubstitutions = false; 
$mpdf->simpleTables = true;

$TimeStamp=date('d-m-Y h:i:s A');
extract($_POST);


if($_SESSION['CgId']!='')
{   
    $sel_college=$_SESSION['CgId'];;
}
// echo "<pre>";
// print_r($_POST);
// echo "</pre>";
$SqlSoReserv="SELECT SocialResvId,SocialResvName,SocialResvCode FROM `SocialResvMaster`";
$ResSoReserv=fexecute($SqlSoReserv);
$SocialResvMaster=array();
while($GetSoReserv=farray_fetch($ResSoReserv))
{
    extract($GetSoReserv);
    $SocialResvMaster[$SocialResvId]=$SocialResvName;
    $SocialResvMasterCode[$SocialResvId]=$SocialResvCode;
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
                <td align="center" ><h2>'.UNIVERSITY_NAME_HALLTICKET.'</h2><br>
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
$mpdf->SetHTMLHeader($header);

$footer='
<table width="100%" style="border:0px !important;">
    <tr>
        <td width="33.33%" align="left" style="font-size:12px !important; border:0px;">Print Date:'.$TimeStamp.'</td>
        <td width="13.33%"  style="font-size:12px; border:0px !important; text-align:center;">&nbsp;&nbsp;Page {PAGENO} of {nb}</td> 
    </tr>
</table>
';
$mpdf->SetHTMLFooter($footer);

?>
<html>
<head>
<style type="text/css">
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
		<table  border="1" width="100%" style="border-collapse: collapse;font-size:10px !important ;" >
		    <thead>
		        <tr>
		        	<?
		            $Heading = array("Sr No.","Registration No.","Candidate Name","Contact No.","Email-Id","Category","Gender","Percentage","Pass Year","Is PH");
		            foreach($Heading as $Index =>$Titles)
		            {
		                ?><th style="text-align:center"> <span title="<? echo $Heading[$Index];?> "><? echo $Titles;?></span></th><?
		            }
		            foreach($SocialResvMasterCode as $Index =>$SociRes)
		            {
		                ?><th style="text-align:center"> <span title="<? echo $SocialResvMaster[$Index];?> "><? echo $SociRes;?></span></th><?
		            }
		            $colspan = count(array_merge($Heading,$SocialResvMasterCode));
		            ?>
		        </tr>
		    </thead>
		    <tbody>
	        <?
            $C=1;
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
                $WhereCondi=$WhereCondi." and  sr.StuInHouse='$InHouse'";
                if($InHouse=='1')
                {
                    $WhereCondi=$WhereCondi." and StuQualClg='$sel_college'";
                }
            }
            $EmId=get_val("SELECT EmId FROM `Exams` where CfBrId='$sel_branch' and CfCoId='$sel_course' and EntryStat='1' and EmSrNo='1' limit 1","EmId");
            $PaymentCondi="select StuId from PaymentResponse as r join StuAdmPaymentDetails as d on StuId=StuAdmPayStuId and SnNo=StuAdmPaySnNo and EmId=StuAdmPayEmId  and PaymentId=StuAdmPayResId where PaymentStat='1' and r.Module='AF' and StuAdmPaySnNo='$sel_session' and StuAdmPayEmId='$EmId' and StuAdmPayCgId='$sel_college' and SnNo='$sel_session' and EmId='$EmId' and StuAdmPayStat='1' and StuAdmPaidStat='1'";
            if($AdmModeStatus!='')
            {
                //echo $WhereCondi=$WhereCondi." and  StuPrefAllotStat='$AdmModeStatus'";
                if($AdmModeStatus=='4')
                {
                    $WhereCondi=$WhereCondi." and  StuPrefAllotStat='0' and  r.StudReqPayStat='1' and StudAllotedPref=0"; 
                }
                elseif($AdmModeStatus=='5')
                {
                    $WhereCondi=$WhereCondi." and  StuPrefAllotStat='4' and  r.StudReqPayStat='1'";
                }
                elseif($AdmModeStatus=='2')
                {
                    //echo $AdmFeeCond="and s.StuId IN (select StuId from PaymentResponse where Module='AF' and SnNo='$sel_session' and EmId in (SELECT EmId FROM `Exams` where CfBrId='$sel_branch' and CfCoId='$sel_course' and EntryStat='1' and EmSrNo='1') and PaymentStat='1')";
                    
                    $AdmFeeCond=" and s.StuId IN ($PaymentCondi)" ;
                    $WhereCondi=$WhereCondi." and  StuPrefAllotStat='4' and  r.StudReqPayStat='1' $AdmFeeCond";
                }
                else
                {
                    $WhereCondi=$WhereCondi." and  StuPrefAllotStat='$AdmModeStatus' and  r.StudReqPayStat='1'";
                }
            }
           
             $PrefAdmIntake=get_val("SELECT PrefAdmIntake FROM `AdmModePref` where PrefSnNo='$sel_session' and PrefAdmMode='2' and PrefAdmModeId='$AdmModeId' and PrefAdmFacId='$sel_faculty' and PrefAdmCoId='$sel_course' and PrefAdmBrId='$sel_branch' and PrefAdmCgId='$sel_college' and PrefAdmEmSrNo='1' and PrefAdmStat='1' limit 1","PrefAdmIntake");

           $SqlForCount="select StuPrefAllotStat from PreAdmStudRequest as par join PreAdmStudPref as pap on StudPreStudId=StudReqStuId and StudPrefUniqId=StudReqUniqId  and StudPrefSnNo=StudReqSnNo and StudReqAdmMode=StudPrefAdmMode and    StudReqAdmModeId=StudPrefAdmModeId  where StudReqPayStat='1'  and StudPrefAdmModeId='$AdmModeId'and StudReqStat='1' and StudPrefCoId='$sel_course' and StudPrefBrId='$sel_branch' and  StudPrefStat='1' and StudPrefCgId='$sel_college' ";//and StudAllotedPref=StudPrefAutoId
            $ResSqlForCount=fexecute($SqlForCount);
            $RejectedCount=0; $AdmittedCount=0;$EligibleToAdmCount=0;
            while($DataForCount=farray_fetch($ResSqlForCount))
            {
                extract($DataForCount);
                if($StuPrefAllotStat=='1') {   $AdmittedCount++; }
                elseif($StuPrefAllotStat=='3') {   $RejectedCount++; }
                elseif($StuPrefAllotStat=='4') {   $EligibleToAdmCount++; }
            } 
            if(PARAM_CONFIG_MODE=='HBSU')
            {
                $GenderMaster=array("M"=>"Male","F"=>"Female","T"=>"Do Not Wish To Specify");
            }
            else
            {
                $GenderMaster=array("M"=>"Male","F"=>"Female","T"=>"Transgender");
            }


	           $SqlCoColleges1="SELECT  distinct concat(StuLastNameEng,' ',StuFirstNameEng,' ',StuMidNameEng) as Name,StuLoginId,StuGender,StudReqStuId,StudReqUniqId,sr.StuConstiCate as CategoryId,StuWrkFlwMode,StudPrefAutoId,StudAllotedPref,StuPrefAllotStat,StuMobNo,StuEmailId,StudPrefCoId,StudPrefBrId,StudPrefCgId, if(sr.StuInHouse=1,'Yes','No')  as StuInHouse,StuQualPassYr,StuQualMarksObt,LevelName,StuQualName,StuQualMarksTot,StuQualPercent,StuQualLvl FROM 
            
            `PreAdmStudRequest` as r join PreAdmStudPref as p join TabStuPersonal as s join TabStuReservation as sr join TabStuAddress as ad join TabStuQualification as q join CtCourseLevel as l 
            
             on p.StudPreStudId=r.StudReqStuId and p.StudPrefUniqId=r.StudReqUniqId and r.StudReqAdmMode=p.StudPrefAdmMode and r.StudReqAdmModeId=p.StudPrefAdmModeId
             and r.StudReqStuId=s.StuId  and r.StudReqUniqId=s.StuUniqId and 
             r.StudReqStuId=sr.StuId  and r.StudReqUniqId=sr.StuUniqId and
              r.StudReqStuId=ad.StuId  and r.StudReqUniqId=ad.StuUniqId and r.StudReqUniqId=q.StuUniqId and  r.StudReqStuId=q.StuId and q.StuQualLvl=l.LevelId $OnCondition 
              
              where r.StudReqSnNo='$sel_session' and p.StudPrefSnNo='$sel_session' and r.StudReqStat='1' and StudPrefStat='1' and r.StudReqAdmMode='2' and q.StuStat='1' and s.StuStat='1' and sr.StuStat='1' and StudReqAdmModeId='$AdmModeId' and s.EntryStat in ('12','-22','8') $WhereCondi  and StuQualName in (SELECT distinct ElgCoPId FROM `CoursesElg` where ElgCoSnNo='$sel_session' and AdmCoId='$sel_course' and AdmBrId='$sel_branch' and AdmEmSrNo='1' and ElgCoAdmMode like '%|2|%' and ElgCoStat='1') order by l.LevelSeq,StuQualPercent desc";


	            $SqlCoColleges=$SqlCoColleges1.$PagiCondi;
	            $ResCoCollege=fexecute($SqlCoColleges);
	            $Count=mysqli_num_rows($ResCoCollege);
	            if($Count > 0)
	            {
	                // For Serial Number
	                if ($page==1) {$count = 1;}else{$count=$start+1;}
	                while($CocollegesData=farray_fetch($ResCoCollege))
	                {
	                    extract($CocollegesData);
	                    $Uname=get_val("SELECT uname FROM `CtLogin` where login_id='$StuLoginId' limit 1","uname");
	                    ?>
	                    <tr>
	                        <td align="center" width='5%'><? echo $count++;?></td>
	                        <td align="center" width="9%" style="padding-left:15px;"><?echo $Uname;?></td>
	                        <td align="left"><?echo $Name; //.' '.$StudReqStuId;?></td>
	                        <td align="left"><?echo $StuMobNo;?></td>
	                        <td align="left"><?echo $StuEmailId;?></td>
	                        <td align="left" width="5%"><?echo $CatMaster[$CategoryId];?></td>
	                        <td align="left" width="5%"><?echo $GenderMaster[$StuGender];?></td>
	                        <td align="center" width="6%"><?echo $StuQualPercent;?></td>
	                        <td align="center" width="6%"><?echo $StuQualPassYr;?></td>
	                        <td align="center" width="6%"><? if($StuPhyHand=='-11'){ echo "No";} else{ echo "Yes";}?></td>
	                        <?
		                        $ArrStuSocialRes=explode('|',$StuSocialRes);
		                        foreach($SocialResvMaster as $Index =>$SociRes)
		                        {
		                           ?>
		                           <td style="text-align:center"> <? if(in_array($Index,$ArrStuSocialRes)){ echo "Y";}else{ echo "N";}?></td>
		                           <?
		                        }
	                       ?>
	                    </tr><?
	                }
	            }
	            else 
	            {
	                echo "<tr><td colspan='$colspan' align='center'><span style='color:red;' > No Records </span></td></tr>";
	            }
	        ?>
    		</tbody>
		</table>
	</div>
</div>
</body>
</html>
<?
$html = ob_get_contents();
ob_end_clean();
$mpdf->WriteHTML($html);
$mpdf->Output(); 
exit;

?>