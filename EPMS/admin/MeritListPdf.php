<?
ob_start();
require_once("../shared/shared_files.php");
extract($_POST);
include('../MPDF/mpdf.php');
$TimeStamp=date('d-m-Y h:i:s A');

$SqlCtCatMaster="SELECT CatId,CatCode FROM `CtCatMaster`";
$ResCtCatMaster=fexecute($SqlCtCatMaster);
$CatMaster=array();
while($GetCtCatMaster=farray_fetch($ResCtCatMaster))
{
    extract($GetCtCatMaster);
    $CatMaster[$CatId]=$CatCode;
    ?><input type="hidden" name="CatMaster[<?echo $CatId;?>]" value="<?echo $CatCode;?>"/><?
}
$SqlSoReserv="SELECT SocialResvId,SocialResvName,SocialResvCode FROM `SocialResvMaster`";
$ResSoReserv=fexecute($SqlSoReserv);
$SocialResvMaster=array();
while($GetSoReserv=farray_fetch($ResSoReserv))
{
    extract($GetSoReserv);
    $SocialResvMaster[$SocialResvId]=$SocialResvName;
    $SocialResvMasterCode[$SocialResvId]=$SocialResvCode;
}

if($_SESSION['CgId']!='')
{   
    $sel_college=$_SESSION['CgId'];;
}
$SnYear=get_val("select concat(SnYear) as  SnYear from Sessions where SnNo='$sel_session' limit 1","SnYear");
$FacName=GetMasterName('Faculty',$sel_faculty);
if($InHouse=='1'){$InHouseStatus='Yes';}else{$InHouseStatus='No'; }
$SqlAdmMode="SELECT AdmModeName,AdmModeType,AdmModeLevel FROM `AdmModeConfig` where AdmModeId='$AdmModeId' and AdmModeStat='1' limit 1";
$ResAdmMode=fexecute($SqlAdmMode);
$GetAdmMode=farray_fetch($ResAdmMode);
extract($GetAdmMode);
$AdmMode=get_val("select CdDesc from codes where CdId='$AdmModeType' and CdType='ADM_TYPE' limit 1","CdDesc");
$LevelDesc=get_val("select LevelDesc from CtCourseLevel where LevelId='$AdmModeLevel' limit 1","LevelDesc");
$CoName=get_val("SELECT CoName FROM `Courses` where CfCoId='$sel_course' limit 1","CoName");
$branch_name=get_val("select concat('Branch : ', branch_name,' - Pattern : ',pattern_name) as branch_name from branch where EntryStat='1' and CfBrId='$sel_branch'","branch_name");
$CgName=get_val("select CgName from Colleges where EntryStat='1' and CgId='$sel_college' limit 1","CgName");

$mpdf=new mPDF('win-1252','legal-L','','',5,5,85,25,15,10);
$mpdf->SetDisplayMode('fullpage');
$mpdf->useSubstitutions = false; 
$mpdf->simpleTables = true;

$header='
    <table border="1" width="100%" style="border-collapse: collapse;">
        <tbody>
            <tr>
                <td align="center" width="15%"><img src="'.UNIVERSITY_LOGO.'" height="08%" width="08%" /></td>
                <td align="center" ><h2>'.UNIVERSITY_NAME_HALLTICKET.'</h2><h5>'.$NaacDesc.'</h5><br>
                </td>
            </tr>
            <tr> <td colspan="2" align="center" style="padding-top:10px !important;padding-bottom:10px !important;"> <h3>General Merit List </h3></td></tr>   
        </tbody>
    </table>
    <table border="1" width="100%" style="border-collapse: collapse;">
    <tbody>        
            <tr>
                <td><b>Academic Year</b> : '.$SnYear.'</td>
                <td><b>Admission Mode </b> : '.$AdmMode.'</td>
            </tr>
            <tr>
                <td colspan="2"><b>Admission Type </b> : '.$AdmModeName.'</td>
                
            </tr>
            <tr>
                <td><b>Faculty </b> : '.$FacName.'</td>
                <td><b>Course </b> : '.$CoName.'</td>
            </tr>
            <tr>
                <td colspan="2"><b>College </b> : '.$CgName.'</td>
            </tr>
        </tbody>
    </table>
';
$mpdf->SetHTMLHeader($header);

$footer='
<table width="100%" style="border:0px !important;">
    <tr>
        <td colspan="2" style="font-size:12px; border:0px !important; "> Abbreviation :  WES:- Ward of Ex-Servicemen, WDP:- Ward of Defence Personnel, PA :- Project Affected, EA:- Earthquake Affected, WFF:- Ward of Freedom Fighter, SP:- Sports Person, J&K:- J & K Migrant,  WCSG:- Ward of Central/State Govt (Transferred Employ), WWP:- Ward of Widow / Paritakta , Is PH : Physically Handicapped
       </td>
    </tr>
    <tr>
        <td colspan="2" style="font-size:12px; border:0px !important; text-align:center;"> <span style="color:red;">** This is a Computer Generated Merit List</span></td>
    </tr>
</table>
';
$mpdf->SetHTMLFooter($footer);?>

<table border="1" width="100%" style="border-collapse: collapse;font-size:10px !important ;" >
    <thead>
        <tr >
            <th style="text-align:center; font-size:11px !important ;" >Merit No.</th>
            <th style="text-align:center;font-size:11px !important ;" >Registration No.</th>
            <th  style="text-align:left">Candidate Name</th>
            <!-- <th  style="text-align:center">Mobile</th>
            <th  style="text-align:center">Email</th> -->
            <th style="text-align:left;font-size:11px !important ;">Gender</th>
            <th style="text-align:left;font-size:11px !important ;">Category</th>
            <? if($sel_course=='5'){?><th style="text-align:left;font-size:11px !important ;">Qualification</th><? }?>
            <th style="text-align:left;font-size:11px !important ;">In-House College</th>
            <th style="text-align:center;font-size:11px !important ;">Percentage </th>
            <th style="text-align:center;font-size:11px !important ;">Pass Year </th>
            <th style="text-align:center;font-size:11px !important ;">Is PH </th>
            <?
            foreach($SocialResvMasterCode as $Index =>$SociRes)
            {
                ?><th style="text-align:center;font-size:11px !important ;"> <span title="<? echo $SocialResvMaster[$Index];?> "><? echo $SociRes;?></span></th><?
            }
            ?>
        </tr>
    </thead>
    <tbody>
        <?$C=1;
            if(!empty($sel_course))
            {
                $WhereCondi=$WhereCondi." and  StudPrefCoId='$sel_course'";
            }
            if(!empty($sel_branch))
            {
                $WhereCondi=$WhereCondi." and  StudPrefBrId='$sel_branch'";
            } 
            if(!empty($sel_college))
            {
                $WhereCondi=$WhereCondi." and  StudPrefCgId='$sel_college'";
            }
            if(PARAM_CONFIG_MODE=='HBSU')
            {
                $GenderMaster=array("M"=>"Male","F"=>"Female","T"=>"Do Not Wish To Specify");
            }
            else
            {
                $GenderMaster=array("M"=>"Male","F"=>"Female","T"=>"Transgender");
            }
            $CollegeName=get_val("select CgName from Colleges as c join cocolleges as co on c.CgId=co.CfCgId  where c.EntryStat='1' and CgId='$sel_college' limit 1","CgName");

            //bring such students whose entry is in temp table...
            $SqlAcadTemp="select StuId as StuIdTemp from TabStuAcademicTemp where StuAcadFacId='$sel_faculty' and StuAcadCoId='$sel_course' and StuAcadBrId='$sel_branch' and StuAcadCgId='$sel_college' and StuStat='1'";
            $ResAcadTemp=fexecute($SqlAcadTemp);
            while($GetAcadTemp=farray_fetch($ResAcadTemp))
            {
                extract($GetAcadTemp);
                $ArrOfStuId[]=$StuIdTemp;
            }
            
            $SqlCoColleges1="SELECT  distinct concat(StuLastNameEng,' ',StuFirstNameEng,' ',StuMidNameEng) as Name,StuLoginId,StuGender,StudReqStuId,StudReqUniqId,sr.StuConstiCate as CategoryId,StudPrefAutoId,StuQualPercent,StuSocialRes, StuPhyHand ,StuMobNo,StuEmailId ,StuQualPassYr,StuInHouse,StuQualClg,StuQualName,StuWrkFlwMode FROM 
            
            `PreAdmStudRequest` as r join PreAdmStudPref as p join TabStuPersonal as s join TabStuReservation as sr join TabStuQualification as q join TabStuAddress as adr
            
             on p.StudPreStudId=r.StudReqStuId and p.StudPrefUniqId=r.StudReqUniqId and r.StudReqAdmMode=p.StudPrefAdmMode and r.StudReqAdmModeId=p.StudPrefAdmModeId and r.StudReqStuId=s.StuId  and r.StudReqUniqId=s.StuUniqId and  r.StudReqStuId=sr.StuId  and r.StudReqUniqId=sr.StuUniqId and  r.StudReqUniqId=q.StuUniqId and  r.StudReqStuId=q.StuId and r.StudReqStuId=adr.StuId  and r.StudReqUniqId=adr.StuUniqId and r.StudReqAdmMode=s.StuAdmMode
              
              where r.StudReqSnNo='$sel_session' and p.StudPrefSnNo='$sel_session'  and r.StudReqStat='1' and StudPrefStat='1' and r.StudReqAdmMode='2' and q.StuStat='1' and s.StuStat='1' and sr.StuStat='1' and StudReqAdmModeId='$AdmModeId'  $WhereCondi  and StuQualName in (SELECT distinct ElgCoPId FROM `CoursesElg` where ElgCoSnNo='$sel_session' and AdmCoId='$sel_course' and AdmBrId='$sel_branch' and AdmEmSrNo='1' and ElgCoAdmMode like '%|2|%' and ElgCoStat='1') and StudReqPayStat='1' and StuPrefAllotStat='0' and s.StuId Not IN ( '" . implode($ArrOfStuId, "', '") . "' ) and r.StudReqStuId Not IN ( '" . implode($ArrOfStuId, "', '") . "' )  order by StuQualPercent desc ";//and s.EntryTime < '$RegDt' and s.EntryStat  in ('12','-22','8')  and StudAllotedPref='0' 

            $SqlCoColleges=$SqlCoColleges1;
            $ResCoCollege=fexecute($SqlCoColleges);
            $Count=mysqli_num_rows($ResCoCollege);
            if($Count > 0)
            {
                $InhouseCounter=1;
                while($CocollegesData=farray_fetch($ResCoCollege))
                {
                    extract($CocollegesData);
                    $Uname=get_val("SELECT uname FROM `CtLogin` where login_id='$StuLoginId' limit 1","uname");
                    if(is_numeric($StuQualName))
                    {
                        if($StuWrkFlwMode=='2' OR $StuWrkFlwMode=='3' and $sel_course=='5')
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
                    ?>
                    <tr>
                    <td align="center" width='5%'><? echo $C++;?></td>
                        <td align="center" width="8%" ><?echo $Uname;?></td>
                        <td align="left" width="10%"><?echo $Name;?></td>
                        <!-- <td align="left"><?echo $StuMobNo;?></td>
                        <td align="left"><?echo $StuEmailId;?></td> -->
                        <td align="left" width="5%"><?echo $GenderMaster[$StuGender];?></td>
                        <td align="left" width="5%"><?echo $CatMaster[$CategoryId];?></td>
                        <? if($sel_course=='5'){?><td align="left" width="5%"><?echo $StuQualCoName;?></td><?}?>
                        <td align="left"  width="10%"><? if($StuInHouse=='1' and $StuQualClg==$sel_college){ $InhouseCounter++; echo $CollegeName;}else{ echo "-";}?></td>
                        
                        <td align="center" width="5%"><?echo $StuQualPercent;?></td>
                        <td align="center" width="4%"><?echo $StuQualPassYr;?></td>
                        <td align="center" width="4%"><? if($StuPhyHand=='-11'){ echo "No";} else{ echo "Yes";}?></td>
                       <?
                       $ArrStuSocialRes=explode('|',$StuSocialRes);
                       foreach($SocialResvMaster as $Index =>$SociRes)
                       {
                           ?><td style="text-align:center" width="4%"> <? if(in_array($Index,$ArrStuSocialRes)){ echo "Y";}else{ echo "N";}?></td><?
                       }
                       ?>
                    </tr><?
                }
            }
            else 
            {
                echo "<tr><td colspan='13' align='center'><span style='color:red;' > No Records </span></td></tr>";
            }?>
    </tbody>
 </table><?
$html=ob_get_contents();
ob_end_clean();
$mpdf->WriteHTML($html);
$mpdf->Output();