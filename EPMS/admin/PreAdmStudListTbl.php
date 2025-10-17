<?
require_once("../shared/shared_files.php");
extract($_POST);
$mode='fresh';
header("Content-type: application/octet-stream");  
header("Content-Disposition: attachment; filename=MeritStudentPrefCount.xls");  
header("Pragma: no-cache");  
header("Expires: 0"); 

$SqlCtCatMaster="SELECT CatId,CatCode FROM `CtCatMaster`";
$ResCtCatMaster=fexecute($SqlCtCatMaster);
$CatMaster=array();
while($GetCtCatMaster=farray_fetch($ResCtCatMaster))
{
    extract($GetCtCatMaster);
    $CatMaster[$CatId]=$CatCode;
    ?><input type="hidden" name="CatMaster[<?echo $CatId;?>]" value="<?echo $CatCode;?>"/><?
}

$Sqlcodes="SELECT CdId,CdDesc FROM `codes` WHERE `CdType`='ADM_STATUS'";
$ResSqlcodes=fexecute($Sqlcodes);
$CodesMaster=array();
while($GetCodes=farray_fetch($ResSqlcodes))
{
    extract($GetCodes);
    $CodesMaster[$CdId]=$CdDesc;
    ?><input type="hidden" name="CodesMaster[<?echo $CdId;?>]" value="<?echo $CdDesc;?>"/><?
}

$SqlUnivBoardMaster="SELECT UnivBoardId,UnivBoardName FROM `UnivBoardMaster` where UnivBoardStat='1'";
$ResUnivBoardMaster=fexecute($SqlUnivBoardMaster);
$ArrUnivBoard=array();
while($GetUnivBoard=farray_fetch($ResUnivBoardMaster))
{
    extract($GetUnivBoard);
    $ArrUnivBoard[$UnivBoardId]=$UnivBoardName;
}

$SqlCtState="SELECT StateId,StateName FROM `CtState`";
$ResSqlCtState=fexecute($SqlCtState);
$ArrState=array();
while($GetState=farray_fetch($ResSqlCtState))
{
    extract($GetState);
    $ArrState[$StateId]=$StateName;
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
<table border="1" >
    <thead>
        <tr>

        </tr>
    </thead>
</table>
<table border="1" >
    <thead>
        <tr>
            <th style="text-align:center" >Sr No.</th>
            <th style="text-align:center" >Registration No.</th>
            <th  style="text-align:left">Candidate Name</th>
            <th style="text-align:left">Gender</th>
            <th style="text-align:left">Category</th>
            <th style="text-align:left">State</th>
            <th style="text-align:left">Board</th>
            <th style="text-align:left">Quali Level</th>
            <th style="text-align:left">Quali Name</th>
            <th >In House</th>
            <th style="text-align:left">In House College</th>
            <th style="text-align:center">Obt Marks</th>
            <th style="text-align:center">Tot Marks</th>
            <th style="text-align:center">Percentage </th>
            <th style="text-align:center">Fee Paid (Y/N)</th>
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
            if($AdmModeStatus!='')
            {
                $WhereCondi=$WhereCondi." and  StuPrefAllotStat='$AdmModeStatus'";
            }
            $SqlCoursse="SELECT CfCoId,CoName FROM `Courses` WHERE  CoStat='1' ";// CfFcId='$sel_faculty' and $MasterCondi
            $ResCoursse=fexecute($SqlCoursse);
            $CourseMaster=array();
            while($GetCourse=farray_fetch($ResCoursse))
            {
                extract($GetCourse);
                $CourseMaster[$CfCoId]=$CoName;
                ?><input type="hidden" name="CourseMaster[<?echo $CfCoId;?>]" value="<?echo $CoName;?>"/><?
            }
            $SqlClg="select CgName,CgId from Colleges as c join cocolleges as co on c.CgId=co.CfCgId  where c.EntryStat='1' ";//$MasterClgCondi
            $ResClg=fexecute($SqlClg);
            $ClgMaster=array();
            while($GetClg=farray_fetch($ResClg))
            {
                extract($GetClg);
                $ClgMaster[$CgId]=$CgName;
               
                ?> <input type="hidden" name="ClgMaster[<?echo $CgId;?>]"  value="<?echo $CgName;?>"/> <?
            }

            $SqlBranch="select concat('Branch : ', branch_name,' - Pattern : ',pattern_name) as branch_name,CfBrId,CfCoId as BrCfCoId from branch where EntryStat='1' $MasterBrCondi ";
            $ResBranch=fexecute($SqlBranch);
            $BranchMaster=array();
            while($GetBranch=farray_fetch($ResBranch))
            {
                extract($GetBranch);
                $BranchMaster[$CfBrId]=$branch_name;
                ?><input type="hidden" name="BranchMaster[<?echo $CfBrId;?>]" value="<?echo $branch_name;?>"/><?
            }
            
            if(PARAM_CONFIG_MODE=='HBSU')
            {
                $GenderMaster=array("M"=>"Male","F"=>"Female","T"=>"Do Not Wish To Specify");
            }
            else
            {
                $GenderMaster=array("M"=>"Male","F"=>"Female","T"=>"Transgender");
            }

            $SqlCoColleges1="SELECT  distinct concat(StuLastNameEng,' ',StuFirstNameEng,' ',StuMidNameEng) as Name,StuLoginId,StuGender,StudReqStuId,StudReqUniqId,sr.StuConstiCate as CategoryId,StuWrkFlwMode,StudPrefAutoId, if(sr.StuInHouse=1,'Yes','No')  as StuInHouseStat,
             
             StudAllotedPref,StuPrefAllotStat,StudPrefCoId,StuQualMarksObt,LevelName,StuQualName,StuQualMarksTot,StuQualPercent,q.StuQualClg,q.StuQualUni,if(StudReqPayStat=1,'Paid','Unpaid') as StudReqPayStat,addr.StuStateC FROM 
            
            `PreAdmStudRequest` as r join PreAdmStudPref as p join TabStuPersonal as s join TabStuReservation as sr join TabStuAddress as ad join TabStuQualification as q join CtCourseLevel as l 
            
             on p.StudPreStudId=r.StudReqStuId and p.StudPrefUniqId=r.StudReqUniqId and r.StudReqAdmMode=p.StudPrefAdmMode and r.StudReqAdmModeId=p.StudPrefAdmModeId
             and r.StudReqStuId=s.StuId  and r.StudReqUniqId=s.StuUniqId and 
             r.StudReqStuId=sr.StuId  and r.StudReqUniqId=sr.StuUniqId and 
              r.StudReqStuId=ad.StuId  and r.StudReqUniqId=ad.StuUniqId and r.StudReqUniqId=q.StuUniqId and  r.StudReqStuId=q.StuId and q.StuQualLvl=l.LevelId $OnCondition 
              
              where r.StudReqSnNo='$sel_session' and p.StudPrefSnNo='$sel_session'  and r.StudReqStat='1' and StudPrefStat='1' and r.StudReqAdmMode='2' and q.StuStat='1' and s.StuStat='1' and sr.StuStat='1' and StudReqAdmModeId='$AdmModeId' and s.EntryStat='12' $WhereCondi  and StuQualName in (SELECT distinct ElgCoPId FROM `CoursesElg` where ElgCoSnNo='$sel_session' and AdmCoId='$sel_course' and AdmBrId='$sel_branch' and AdmEmSrNo='1' and ElgCoAdmMode like '%|2|%' and ElgCoStat='1') order by l.LevelSeq,StuQualPercent desc";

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
                    ?>
                    <tr>
                        <td align="center" width='5%'><? echo $C++;?></td>
                        <td align="center" width="9%" style="padding-left:15px;"><?echo $Uname;?></td>
                        <td align="left"><?echo $Name.' '.$StudReqStuId;?></td>
                        <td align="left" width="5%"><?echo $GenderMaster[$StuGender];?></td>
                        <td align="left" width="5%"><?echo $CatMaster[$CategoryId];?></td>
                        <td align="left" width="5%"><?echo $ArrState[$StuStateC];?></td>
                        <td width="10%"><?echo $ArrUnivBoard[$StuQualUni];?></td>
                        <td width="10%"><?echo $LevelName;?></td>
                        <td width="10%"><?echo $StuQualCoName;?></td>
                         <td width="6%"><? echo $StuInHouseStat;?></td>
                        <td width="10%"><?if($StuInHouseStat=='Yes') {echo $ClgMaster[$StuQualClg]; }?></td>
                       
                        <td align="center" width="6%"><?echo $StuQualMarksObt;?></td>
                        <td align="center" width="6%"><?echo $StuQualMarksTot;?></td>
                        <td align="center" width="6%"><?echo $StuQualPercent;?></td>
                        <td align="center" width="6%"><?echo $StudReqPayStat;?></td>
                       
                        <td align="center" width="11%">
                            <?
                            if($StudAllotedPref=='0' and $StuPrefAllotStat=='0')
                            {
                                
                            }
                            else 
                            {
                                 $Stat='';
                                if($StuPrefAllotStat=='0')
                                {
                                    $QueryStuPrefAllotStat="select StuPrefAllotStat,StudPrefCgId ,StudPrefCoId from PreAdmStudPref where StudPrefAutoId='$StudAllotedPref' and StuPrefAllotStat='1' limit 1";
                                    $ResStufAllotStat=fexecute($QueryStuPrefAllotStat);
                                    $DataAllotStat=farray_fetch($ResStufAllotStat);
                                    extract($DataAllotStat);
                                    if($StudPrefCgId==$sel_college)
                                    { 
                                        $Stat="Admitted In ".$CourseMaster[$StudPrefCoId];
                                    }
                                    else if($StudPrefCgId!=$sel_college)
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
                    </tr>
                   
                    <?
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