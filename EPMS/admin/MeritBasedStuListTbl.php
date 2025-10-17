<?
require_once("../shared/shared_files.php");
extract($_POST);
require_once("../shared/pagination.class.php");
$mode='fresh';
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
<table class="table table-bordered table-hover" >
    <thead>
        <tr>
            <th style="text-align:center" >Sr No.</th>
            <th style="text-align:center" >Registration No.</th>
            <th style="text-align:center" >Registration Date</th>
            <th >Candidate Name</th>
            <th >Category</th>
            <th >Allotment Category</th>
            <th >Merit List No.</th>
            <th >Gender</th>
            <?
            if($AdmModeStatus=='6' or $AdmModeStatus=='7')
            {
                echo "<th >Amount</th>";
            }
           
            ?>
            <th >Quali Level</th>
            <th >Quali Name</th>
            <th style="text-align:center">Obt Marks</th>
            <th style="text-align:center">Tot Marks</th>
            <th style="text-align:center">Percentage </th>
            <th style="text-align:center">Pass Year</th>
            <th  style="text-align:center">View</th>
            <th  style="text-align:center">Action</th>
        </tr>
       
    </thead>
    <tbody>
        <?$C=1;
            //$MeritListNo=1;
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
            $WhereCondiForCount=$WhereCondi;
            // if($InHouse!='')
            // {
            //     if($InHouse=='1')
            //     {
            //         $WhereCondi=$WhereCondi." and  sr.StuInHouse='1' ";
            //         $WhereCondi=$WhereCondi." and StuQualClg='$sel_college'";
            //     }
            //     else
            //     {
            //         $WhereCondi=$WhereCondi." and StuQualClg!='$sel_college' ";
            //     }
               
            // }
            

            $EmId=get_val("SELECT EmId FROM `Exams` where CfBrId='$sel_branch' and CfCoId='$sel_course' and EntryStat='1' and EmSrNo='1' limit 1","EmId");
            $PaymentCondi="select distinct StuId,PaymentAmnt from PaymentResponse as r join StuAdmPaymentDetails as d on StuId=StuAdmPayStuId and SnNo=StuAdmPaySnNo and EmId=StuAdmPayEmId  and PaymentId=StuAdmPayResId where PaymentStat='1' and r.Module='AF' and StuAdmPaySnNo='$sel_session' and StuAdmPayEmId='$EmId' and StuAdmPayCgId='$sel_college' and SnNo='$sel_session' and EmId='$EmId' and StuAdmPayStat='1' and StuAdmPaidStat='1'";
            $ResPaymentCondi=fexecute($PaymentCondi);
            unset($ArrPaidStuId); unset($ArrPaidAmountStuId);
            while($PayementData=farray_fetch($ResPaymentCondi))
            {
                $ArrPaidStuId[]=$PayementData['StuId'];
                $ArrPaidAmountStuId[$PayementData['StuId']]=$PayementData['PaymentAmnt'];
            }
             $ImplodePaidStu="'".implode("','",$ArrPaidStuId)."'";
            $TempJoinTblForCount="  join TempAllotMaster as TA";
            $TempJoinTblOnCondiForCount="  and TA.StuId=p.StudPreStudId AND CoId=StudPrefCoId and BrId=StudPrefBrId and CgId=StudPrefCgId";
            $TempTblColForCount=" , AllotmentCategory ";
            $TempTblWhereForCount="  and `MeritListNo`='$MeritListNo' ";
            if($AdmModeStatus!='')
            {
                if($AdmModeStatus=='4')
                {
                    $WhereCondi=$WhereCondi." and  StuPrefAllotStat='0' and  r.StudReqPayStat='1'"; // and StudAllotedPref=0
                
                    $TempJoinTbl="  join TempAllotMaster as TA";
                    $TempJoinTblOnCondi="  and TA.StuId=p.StudPreStudId AND CoId=StudPrefCoId and BrId=StudPrefBrId and CgId=StudPrefCgId";
                    $TempTblCol=" , AllotmentCategory ";
                    $TempTblWhere="  and `MeritListNo`='$MeritListNo' ";
            
                }
                elseif($AdmModeStatus=='5')
                {
                    $WhereCondi=$WhereCondi." and  StuPrefAllotStat='4' and  r.StudReqPayStat='1'";
                    $TempJoinTbl="  join TempAllotMaster as TA";
                    $TempJoinTblOnCondi="  and TA.StuId=p.StudPreStudId AND CoId=StudPrefCoId and BrId=StudPrefBrId and CgId=StudPrefCgId";
                    $TempTblCol=" , AllotmentCategory ";
                    $TempTblWhere="  and `MeritListNo`='$MeritListNo' ";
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
                $SqlTempAllotMaster="SELECT AllotmentCategory,StuId,MeritListNo FROM `TempAllotMaster` where  CoId='$sel_course' and BrId='$sel_branch' and CgId='$sel_college' ";//MeritListNo='$MeritListNo' and
                $ResSqlTempAllotMaster=fexecute($SqlTempAllotMaster);
                $ArrAllotmentCategory=array();
                $ArrMeritListNo=array();
                while($GetTempAllotMaster=farray_fetch($ResSqlTempAllotMaster))
                {
                    extract($GetTempAllotMaster);
                    $ArrAllotmentCategory[$StuId]=$AllotmentCategory;
                    $ArrMeritListNo[$StuId]=$MeritListNo;
                   
                }
            }
            $AllotmentCategory='';
            $SqlCoursse="SELECT CfCoId,CoName,CfLevelId FROM `Courses` WHERE  CoStat='1' ";// CfFcId='$sel_faculty' and $MasterCondi
            $ResCoursse=fexecute($SqlCoursse);
            $CourseMaster=array();
            $ArrCfLevelId=array();
            while($GetCourse=farray_fetch($ResCoursse))
            {
                extract($GetCourse);
                $CourseMaster[$CfCoId]=$CoName;
                ?>
                <input type="hidden" name="CourseMaster[<?echo $CfCoId;?>]" value="<?echo $CoName;?>"/>
                <input type="hidden" name="ArrCfLevelId[<?echo $CfCoId;?>]" value="<?echo $CfLevelId;?>"/>
                <?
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

          
            $PrefAdmIntake=get_val("SELECT PrefAdmIntake FROM `AdmModePref` where PrefSnNo='$sel_session' and PrefAdmMode='2' and PrefAdmModeId='$AdmModeId' and PrefAdmFacId='$sel_faculty' and PrefAdmCoId='$sel_course' and PrefAdmBrId='$sel_branch' and PrefAdmCgId='$sel_college' and PrefAdmEmSrNo='1' and PrefAdmStat='1' limit 1","PrefAdmIntake");
  
            $SqlForCount="SELECT StuPrefAllotStat FROM `PreAdmStudRequest` as r join PreAdmStudPref as p join TabStuPersonal as s join TabStuReservation as sr join TabStuAddress as ad join TabStuQualification as q join CtCourseLevel as l $TempJoinTblForCount
            
             on p.StudPreStudId=r.StudReqStuId and p.StudPrefUniqId=r.StudReqUniqId and r.StudReqAdmMode=p.StudPrefAdmMode and r.StudReqAdmModeId=p.StudPrefAdmModeId
             and r.StudReqStuId=s.StuId  and r.StudReqUniqId=s.StuUniqId and 
             r.StudReqStuId=sr.StuId  and r.StudReqUniqId=sr.StuUniqId and
              r.StudReqStuId=ad.StuId  and r.StudReqUniqId=ad.StuUniqId and r.StudReqUniqId=q.StuUniqId and  r.StudReqStuId=q.StuId and q.StuQualLvl=l.LevelId $OnCondition  $TempJoinTblOnCondiForCount
              
              where r.StudReqSnNo='$sel_session' and p.StudPrefSnNo='$sel_session' and r.StudReqStat='1' and StudPrefStat='1' and r.StudReqAdmMode='2' and q.StuStat='1' and s.StuStat='1' and sr.StuStat='1' and StudReqAdmModeId='$AdmModeId'  $WhereCondiForCount  and StuQualName in (SELECT distinct ElgCoPId FROM `CoursesElg` where ElgCoSnNo='$sel_session' and AdmCoId='$sel_course' and AdmBrId='$sel_branch' and AdmEmSrNo='1' and ElgCoAdmMode like '%|2|%' and ElgCoStat='1') $TempTblWhereForCount";
            $ResSqlForCount=fexecute($SqlForCount);
            
            $RejectedCount=0; $AdmittedCount=0;$EligibleToAdmCount=0;
            while($DataForCount=farray_fetch($ResSqlForCount))
            {
                extract($DataForCount);
                if($StuPrefAllotStat=='1') {   $AdmittedCount++; }
                elseif($StuPrefAllotStat=='3') {   $RejectedCount++; }
                elseif($StuPrefAllotStat=='4') {   $EligibleToAdmCount++; }
            } ?>


            <input type="hidden" name="PrefAdmIntake" value="<?echo $PrefAdmIntake;?>"/>
            <input type="hidden" name="PreAdmCount" value="<?echo $AdmittedCount;?>"/> 
            <input type="hidden" name="EligibletoAdmStuCount" value="<?echo $EligibleToAdmCount;?>"/> 
            <input type="hidden" name="RejectedCount" value="<?echo $RejectedCount;?>"/> 
            
            <input type="hidden" name="PaidStudents" value="<?echo count($ArrPaidStuId);?>"/> 
            <?
         $SqlForCountTot="SELECT StuPrefAllotStat FROM `PreAdmStudRequest` as r join PreAdmStudPref as p join TabStuPersonal as s join TabStuReservation as sr join TabStuAddress as ad join TabStuQualification as q join CtCourseLevel as l
            
        on p.StudPreStudId=r.StudReqStuId and p.StudPrefUniqId=r.StudReqUniqId and r.StudReqAdmMode=p.StudPrefAdmMode and r.StudReqAdmModeId=p.StudPrefAdmModeId
        and r.StudReqStuId=s.StuId  and r.StudReqUniqId=s.StuUniqId and  r.StudReqStuId=sr.StuId  and r.StudReqUniqId=sr.StuUniqId and
         r.StudReqStuId=ad.StuId  and r.StudReqUniqId=ad.StuUniqId and r.StudReqUniqId=q.StuUniqId and  r.StudReqStuId=q.StuId and q.StuQualLvl=l.LevelId $OnCondition 
         
         where r.StudReqSnNo='$sel_session' and p.StudPrefSnNo='$sel_session' and r.StudReqStat='1' and StudPrefStat='1' and r.StudReqAdmMode='2' and q.StuStat='1' and s.StuStat='1' and sr.StuStat='1' and StudReqAdmModeId='$AdmModeId'  $WhereCondiForCount  and StuQualName in (SELECT distinct ElgCoPId FROM `CoursesElg` where ElgCoSnNo='$sel_session' and AdmCoId='$sel_course' and AdmBrId='$sel_branch' and AdmEmSrNo='1' and ElgCoAdmMode like '%|2|%' and ElgCoStat='1') ";
       $ResSqlForCountTot=fexecute($SqlForCountTot);
       
       $TotRejectedCount=0; $TotAdmittedCount=0;$TotEligibleToAdmCount=0;$TotAdmCancelled=0;
       while($DataForCountTot=farray_fetch($ResSqlForCountTot))
       {
           extract($DataForCountTot);
           if($StuPrefAllotStat=='1') {   $TotAdmittedCount++; }
           elseif($StuPrefAllotStat=='3') {   $TotRejectedCount++; }
           elseif($StuPrefAllotStat=='4') {   $TotEligibleToAdmCount++; }
           elseif($StuPrefAllotStat=='6') {   $TotAdmCancelled++; }
       }  ?>    
       <input type="hidden" name="TotAdmit" value="<?echo $TotAdmittedCount;?>"/> 
       <input type="hidden" name="TotEligibleToAdmCount" value="<?echo $TotEligibleToAdmCount;?>"/> 
       <input type="hidden" name="TotRejectedCount" value="<?echo $TotRejectedCount;?>"/> 
       <input type="hidden" name="TotAdmCancelled" value="<?echo $TotAdmCancelled;?>"/> 
       <?
            
            if(PARAM_CONFIG_MODE=='HBSU')
            {
                $GenderMaster=array("M"=>"Male","F"=>"Female","T"=>"Do Not Wish To Specify");
            }
            else
            {
                $GenderMaster=array("M"=>"Male","F"=>"Female","T"=>"Transgender");
            }
            $perPage = new PerPage("200");
            $paginationlink = "MeritBasedStuListTbl.php?page=";
            $formid='#MeritStu';
            $responseid='#ListView';
            $loaderclass='.body_overlay';
            $page = 1;
            if(!empty($_REQUEST["page"]))
            {
                $page = $_REQUEST["page"];
            }
            $start = ($page-1)*$perPage->perpage;
            if($start < 0) { $start = 0; }

            $PagiCondi=" limit " . $start . "," . $perPage->perpage;
            
            
            $SqlCoColleges1="SELECT  distinct concat(StuLastNameEng,' ',StuFirstNameEng,' ',StuMidNameEng) as Name,StuLoginId,StuGender,StudReqStuId,StudReqUniqId,sr.StuConstiCate as CategoryId,StuWrkFlwMode,StudPrefAutoId,StudAllotedPref,StuPrefAllotStat,StuMobNo,StuEmailId,StudPrefCoId,StudPrefBrId,StudPrefCgId, if(sr.StuInHouse=1,'Yes','No')  as StuInHouse,StuQualPassYr,StuQualMarksObt,LevelName,StuQualName,StuQualMarksTot,StuQualPercent,StuQualLvl $TempTblCol FROM 
            
            `PreAdmStudRequest` as r join PreAdmStudPref as p join TabStuPersonal as s join TabStuReservation as sr join TabStuAddress as ad join TabStuQualification as q join CtCourseLevel as l  $TempJoinTbl
            
             on p.StudPreStudId=r.StudReqStuId and p.StudPrefUniqId=r.StudReqUniqId and r.StudReqAdmMode=p.StudPrefAdmMode and r.StudReqAdmModeId=p.StudPrefAdmModeId
             and r.StudReqStuId=s.StuId  and r.StudReqUniqId=s.StuUniqId and 
             r.StudReqStuId=sr.StuId  and r.StudReqUniqId=sr.StuUniqId and
              r.StudReqStuId=ad.StuId  and r.StudReqUniqId=ad.StuUniqId and r.StudReqUniqId=q.StuUniqId and  r.StudReqStuId=q.StuId and q.StuQualLvl=l.LevelId $OnCondition  $TempJoinTblOnCondi
              
              
              where r.StudReqSnNo='$sel_session' and p.StudPrefSnNo='$sel_session' and r.StudReqStat='1' and StudPrefStat='1' and r.StudReqAdmMode='2' and q.StuStat='1' and s.StuStat='1' and sr.StuStat='1' and StudReqAdmModeId='$AdmModeId'  $WhereCondi  and StuQualName in (SELECT distinct ElgCoPId FROM `CoursesElg` where ElgCoSnNo='$sel_session' and AdmCoId='$sel_course' and AdmBrId='$sel_branch' and AdmEmSrNo='1' and ElgCoAdmMode like '%|2|%' and ElgCoStat='1') $TempTblWhere order by l.LevelSeq,StuQualPercent desc";//and s.EntryStat in ('12','-22','8')


            $SqlCoColleges=$SqlCoColleges1.$PagiCondi;
            $ResCoCollege=fexecute($SqlCoColleges);
            $Count=mysqli_num_rows($ResCoCollege);
            if($Count > 0)
            {
                $InCount=0;
                $FirstCount=0;
                $SecondCount=0;
                unset($ArrStudReqStuId);
                while($CocollegesData=farray_fetch($ResCoCollege))
                {
                    extract($CocollegesData);
                    $Uname=get_val("SELECT uname FROM `CtLogin` where login_id='$StuLoginId' limit 1","uname");
                    if(!in_array($StudReqStuId,$ArrStudReqStuId))
                    {
                        $ArrStudReqStuId[]=$StudReqStuId;
                    }
                    else{
                        echo  $Uname;
                    }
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
                        <td align="center" width='5%'><? echo $start+$C++;?></td>
                        <td align="center" width="9%" style="padding-left:15px;"><?echo $Uname;?></td>
                        <td align="center" width="9%" style="padding-left:15px;"><?echo $PaymentTime;?></td>
                        <td align="left"><?echo $Name;?></td>
                        <td align="left" width="5%"><?echo $CatMaster[$CategoryId];?></td>
                        <td align="left" width="5%"><? if(empty($AllotmentCategory)){echo $ArrAllotmentCategory[$StudReqStuId];} else{ echo $AllotmentCategory; }?></td>
                        <td align="left" width="5%"><? echo $ArrMeritListNo[$StudReqStuId];
                        if($ArrMeritListNo[$StudReqStuId]==''){ $InCount++;}
                        elseif($ArrMeritListNo[$StudReqStuId]=='1'){ $FirstCount++;}
                        elseif($ArrMeritListNo[$StudReqStuId]=='2'){ $SecondCount++;}
                        
                        ?></td>
                        <td align="left" width="5%"><?echo $GenderMaster[$StuGender];?></td><?
                         if($AdmModeStatus=='6' or $AdmModeStatus=='7'){ echo ' <td width="5%">'.$ArrPaidAmountStuId[$StudReqStuId].'</td>'; }

                         ?>
                        <td width="5%"><?echo $LevelName;?></td>
                        <td width="10%"><?echo $StuQualCoName;?></td>
                       
                        <td align="center" width="6%"><?echo $StuQualMarksObt;?></td>
                        <td align="center" width="6%"><?echo $StuQualMarksTot;?></td>
                        <td align="center" width="6%"><?echo $StuQualPercent;?></td>
                        <td align="center" width="6%"><?echo $StuQualPassYr;?></td>
                        <td style="text-align:center">
                            <a href="TabStudRegForm.php?A=<? echo base64_encode($StudReqUniqId); ?>&DD=<? echo base64_encode($StudReqStuId); ?>&Z=<? echo base64_encode('Approval');?>&Mode=View" target="_blank" style="color:green; text-decoration:none;" title="View Profile">Profile</a>
                        </td>
                        <td align="center" width="11%">
                            <?
                            if($AdmModeStatus=='6')
                            {
                                ?><input type="checkbox" name="AdmStatus[]" id="AdmStatus" value="<? echo $StudReqStuId;?>">
                                <input type="hidden" name="ArrStudPrefAutoId[]" value="<? echo $StudPrefAutoId;?>">
                                <input type="hidden" name="ArrStudReqUniqId[]" value="<? echo $StudReqUniqId;?>">
                                <input type="hidden" name="ArrStuMobNo[]" value="<? echo $StuMobNo;?>">
                                <input type="hidden" name="ArrStuEmailId[]" value="<? echo $StuEmailId;?>">
                                 <input type="hidden" name="ArrStudId[]" value="<? echo $StudReqStuId;?>"><?
                            }
                            elseif( $StuPrefAllotStat=='0' and $AdmModeStatus=='4' and $StudAllotedPref=='0')
                            {
                                ?><input type="checkbox" name="AdmStatus[]" id="AdmStatus" value="<? echo $StudReqStuId;?>">
                                <input type="hidden" name="ArrStudId[]" value="<? echo $StudReqStuId;?>">
                                <input type="hidden" name="ArrStudReqUniqId[]" value="<? echo $StudReqUniqId;?>">
                                <input type="hidden" name="ArrStuMobNo[]" value="<? echo $StuMobNo;?>">
                                <input type="hidden" name="ArrStuEmailId[]" value="<? echo $StuEmailId;?>">
                                <input type="hidden" name="ArrStudPrefAutoId[]" value="<? echo $StudPrefAutoId;?>"><?
                            }
                            elseif($StuPrefAllotStat=='4' and $StuPrefAllotStat!='0' and $AdmModeStatus=='2' and  $StudAllotedPref=='0' )
                            {
                                SelectCodes(" and CdId in ('1')","","","AdmStatus[]",'',$compl,"","ADM_STATUS");?>
                                <input type="hidden" name="ArrStudId[]" value="<? echo $StudReqStuId;?>">
                                <input type="hidden" name="ArrStudReqUniqId[]" value="<? echo $StudReqUniqId;?>">
                                <input type="hidden" name="ArrStuMobNo[]" value="<? echo $StuMobNo;?>">
                                <input type="hidden" name="ArrStuEmailId[]" value="<? echo $StuEmailId;?>">
                                <input type="hidden" name="ArrStudPrefAutoId[]" value="<? echo $StudPrefAutoId;?>"><?
                            }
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
                                    if($AdmModeStatus=='5')
                                    {
                                        SelectCodes(" and CdId in ('3')","","","AdmStatus[]",'',$compl,"","ADM_STATUS");?>
                                        <input type="hidden" name="ArrStudId[]" value="<? echo $StudReqStuId;?>">
                                        <input type="hidden" name="ArrStudReqUniqId[]" value="<? echo $StudReqUniqId;?>">
                                        <input type="hidden" name="ArrStuMobNo[]" value="<? echo $StuMobNo;?>">
                                        <input type="hidden" name="ArrStuEmailId[]" value="<? echo $StuEmailId;?>">
                                        <input type="hidden" name="ArrStudPrefAutoId[]" value="<? echo $StudPrefAutoId;?>"><?
                                    }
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
               
                $Result=fexecute($SqlCoColleges1);
                $rowcount=mysqli_num_rows($Result);
                $perpageresult = $perPage->getAllPageLinks($rowcount,$paginationlink,$formid,$responseid,$loaderclass); ?>
                <script>   $("#rowcount").val('<? echo $rowcount; ?>'); </script><?
            }
            else 
            {
                echo "<tr><td colspan='13' align='center'><span style='color:red;' > No Records </span></td></tr>";
            }
            //  echo "InCount".$InCount."<br>";
            //  echo "FirstCount".$FirstCount."<br>";
            // echo "SecondCount".$SecondCount."<br>";
           
        ?>
         <input type="hidden" name="mode" value="<? echo $mode;?>">
         <input type='hidden' name='page_href' id='page_href' value='<? echo $page; ?>'>
    </tbody>
</table>
<div id="pagination"><? echo $perpageresult; ?></div>
</div>
</div> 