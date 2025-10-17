<?
require_once("../shared/shared_files.php");
extract($_POST);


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
?>
<style type="text/css">
    table thead tr {
		background-color:#d8d6d4;
	}
	table thead th {
		font-size:10px;
		padding:3px !important;
		padding-left:05px !important;
	}
	table tbody td {
		font-size:11px;
		padding:2px !important;
		padding-left:05px !important;
	}
    </style>
<div class="container-fluid" id="abc">
<div class="row">

<table class="table table-bordered" >
    <thead>
        <tr>
            <th style="text-align:center" >Merit List Number</th>
            <th style="text-align:center" >Registration No.</th>
            <th  style="text-align:left">Candidate Name</th>
            <!-- <th  style="text-align:center">Mobile</th>
            <th  style="text-align:center">Email</th> -->
            <th style="text-align:left">Gender</th>
            <th style="text-align:left">Category</th>
            <th style="text-align:left">In-House College</th>
            <th style="text-align:center">Percentage </th>
            <th style="text-align:center">Pass Year </th>
            <th style="text-align:center">Is PH </th>
            <?
            foreach($SocialResvMasterCode as $Index =>$SociRes)
            {
                ?><th style="text-align:center"> <span title="<? echo $SocialResvMaster[$Index];?> "><? echo $SociRes;?></span></th><?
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

            $PaymentCondi="select StuId from PaymentResponse as r join StuAdmPaymentDetails as d on StuId=StuAdmPayStuId and SnNo=StuAdmPaySnNo and EmId=StuAdmPayEmId  and PaymentId=StuAdmPayResId where PaymentStat='1' and r.Module='AF' and StuAdmPaySnNo='$sel_session'  and SnNo='$sel_session'  and StuAdmPayStat='1' and StuAdmPaidStat='1'";
            $ResPaymentCondi=fexecute($PaymentCondi);
            unset($ArrPaidStuId);
            while($PayementData=farray_fetch($ResPaymentCondi))
            {
                $ArrPaidStuId[]=$PayementData['StuId'];
            }
            $ImplodePaidStu="'".implode("','",$ArrPaidStuId)."'";

            $SqlCoColleges1="SELECT  distinct concat(StuLastNameEng,' ',StuFirstNameEng,' ',StuMidNameEng) as Name,StuLoginId,StuGender,StudReqStuId,StudReqUniqId,sr.StuConstiCate as CategoryId,StudPrefAutoId,StuQualPercent,StuSocialRes, StuPhyHand ,StuMobNo,StuEmailId ,StuQualPassYr,StuInHouse,StuQualClg FROM 
            
            `PreAdmStudRequest` as r join PreAdmStudPref as p join TabStuPersonal as s join TabStuReservation as sr join TabStuQualification as q join TabStuAddress as adr
            
             on p.StudPreStudId=r.StudReqStuId and p.StudPrefUniqId=r.StudReqUniqId and r.StudReqAdmMode=p.StudPrefAdmMode and r.StudReqAdmModeId=p.StudPrefAdmModeId and r.StudReqStuId=s.StuId  and r.StudReqUniqId=s.StuUniqId and  r.StudReqStuId=sr.StuId  and r.StudReqUniqId=sr.StuUniqId and  r.StudReqUniqId=q.StuUniqId and  r.StudReqStuId=q.StuId and r.StudReqStuId=adr.StuId  and r.StudReqUniqId=adr.StuUniqId and r.StudReqAdmMode=s.StuAdmMode
              
              where r.StudReqSnNo='$sel_session' and p.StudPrefSnNo='$sel_session'  and r.StudReqStat='1' and StudPrefStat='1' and r.StudReqAdmMode='2' and q.StuStat='1' and s.StuStat='1' and sr.StuStat='1' and StudReqAdmModeId='$AdmModeId' $WhereCondi   and StudReqPayStat='1' and  StuPrefAllotStat='0' and StuQualName in (SELECT distinct ElgCoPId FROM `CoursesElg` where ElgCoSnNo='$sel_session' and AdmCoId='$sel_course' and AdmBrId='$sel_branch' and AdmEmSrNo='1' and ElgCoAdmMode like '%|2|%' and ElgCoStat='1')and  r.StudReqStuId not in ($ImplodePaidStu) and StudAllotedPref='0' order by StuQualPercent desc";
              //and s.EntryTime < '$RegDt'   and s.EntryStat in ('12','-22','8')  and  and s.StuId Not IN ( '" . implode($ArrOfStuId, "', '") . "' ) and r.StudReqStuId Not IN ( '" . implode($ArrOfStuId, "', '") . "' ) 

            $SqlCoColleges=$SqlCoColleges1;
            $ResCoCollege=fexecute($SqlCoColleges);
            $Count=mysqli_num_rows($ResCoCollege);
            if($Count > 0)
            {$InhouseCounter=1;
                while($CocollegesData=farray_fetch($ResCoCollege))
                {
                    extract($CocollegesData);
                    $Uname=get_val("SELECT uname FROM `CtLogin` where login_id='$StuLoginId' limit 1","uname");
                    
                    ?>
                    <tr>
                        <td align="center" width='10%'><? echo $C++;?></td>
                        <td align="center" width="9%" style="padding-left:15px;"><?echo $Uname;?></td>
                        <td align="left"><?echo $Name.' '.$StudReqStuId;?></td>
                        <!-- <td align="left"><?echo $StuMobNo;?></td>
                        <td align="left"><?echo $StuEmailId;?></td> -->
                        <td align="left" width="5%"><?echo $GenderMaster[$StuGender];?></td>
                        <td align="left" width="5%"><?echo $CatMaster[$CategoryId];?></td>
                        <td align="left" width="5%"><? if($StuInHouse=='1' and $StuQualClg==$sel_college){ $InhouseCounter++;echo $CollegeName;}else{ echo "-";}?></td>
                        
                        <td align="center" width="6%"><?echo $StuQualPercent;?></td>
                        <td align="center" width="6%"><?echo $StuQualPassYr;?></td>
                        <td align="center" width="6%"><? if($StuPhyHand=='-11'){ echo "No";} else{ echo "Yes";}?></td>
                       <?
                       $ArrStuSocialRes=explode('|',$StuSocialRes);
                       foreach($SocialResvMaster as $Index =>$SociRes)
                       {
                           ?><td style="text-align:center"> <? if(in_array($Index,$ArrStuSocialRes)){ echo "Y";}else{ echo "N";}?></td><?
                       }
                       ?>
                    </tr><?
                }
            }
            else 
            {
                echo "<tr><td colspan='13' align='center'><span style='color:red;' > No Records </span></td></tr>";
            }
           ?>
    </tbody>
</table>
</div>
</div>