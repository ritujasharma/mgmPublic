<?php
extract($_POST);
function NaacCaption($SnNo)
{
    return $GetNMDesc=get_val("select NMDesc from NaacMaster where NMSnNo='$SnNo' and NMStat='1' limit 1","NMDesc");
}

//To insert THF details for MUHS
function ThfConfiguration($ExmId,$EmId,$ThfEsCount,$ThfEsId,$ThfMarks,$ThfMarksComb,$ThfDesc,$ThfStat,$EntryBy,$EntryStat,$EntryTime)
{
    $CheckDupThf=get_val("select ThfId from ThfConfig where ThfExmId='$ExmId' and ThfEmId='$EmId' and ThfEsId='$ThfEsId' and ThfEsCount='$ThfEsCount' and ThfMarks='$ThfMarks' and ThfMarksComb='$ThfMarksComb' and ThfStat='$ThfStat' and EntryStat='$EntryStat' order by ThfId desc limit 1","ThfId");
    if($CheckDupThf=='')
    {
        $SqlThfMaster="insert into ThfConfig (`ThfExmId`, `ThfEmId`, `ThfEsCount`, `ThfEsId`, `ThfMarks`, `ThfMarksComb`, `ThfDesc`, `ThfStat`, `EntryBy`, `EntryStat`, `EntryTime`) VALUES ('$ExmId', '$EmId', '$ThfEsCount', '$ThfEsId', '$ThfMarks', '$ThfMarksComb', '$ThfDesc', '$ThfStat', '$EntryBy', '$EntryStat', '$EntryTime')";
        $ResThfMaster=fexecute($SqlThfMaster);

        $CheckDupThf=get_val("select ThfId from ThfConfig where ThfExmId='$ExmId' and ThfEmId='$EmId' and ThfEsId='$ThfEsId' and ThfEsCount='$ThfEsCount' and ThfMarks='$ThfMarks' and ThfMarksComb='$ThfMarksComb' and ThfStat='1' and EntryStat='E' order by ThfId desc limit 1","ThfId");
    }
    return $CheckDupThf;
}

//to get session serial number
function GetDisplayGraceWithMArks($SumOfObt,$ordinanceSign,$GrraceCondi)
{
    
    if(SHOW_MARKS_MODE=='INTEGER')
    {
        if(!empty($GrraceCondi)){$GrraceCondi=intval($GrraceCondi); } 
    }
    if(PARAM_CONFIG_MODE=='MU')
    {
        $time=$SumOfObt. "".$ordinanceSign."".$GrraceCondi;
        $str = '$time';
        eval("\$str = \"$str\";");
        return $str;
    }
    elseif(PARAM_CONFIG_MODE=='HBSU')
    {
        $time=$SumOfObt. "".$ordinanceSign."".$GrraceCondi;
        $str = '$time';
        eval("\$str = \"$str\";");
        return $str;
    }
    elseif(PARAM_CONFIG_MODE=='MUHS')
    {
        if(!empty($GrraceCondi)){
            $GraceConditionWithSign="+".$GrraceCondi;
        }
        $time=$SumOfObt.$GraceConditionWithSign. "".$ordinanceSign."";
        $str = '$time';
        eval("\$str = \"$str\";");
        return $str;
    }
    else
    {
        $time=$SumOfObt. " ".$ordinanceSign."".$GrraceCondi;
        $str = '$time';
        eval("\$str = \"$str\";");
        return $str;
        
    }
    
}
function GetValidityDate($sel_session,$GetSnSrNo,$LevelId,$FieldId,$CfFcId,$CoId,$SelectedDt,$DateNAme,$HtmlId)
{
    $GetFieldName=get_val("SELECT name FROM `namespace` WHERE `type`='ValidDte' and is_stop='$FieldId' limit 1","name");
    
    echo $SqlIcrValidDtMaster="select StartValidDt,EndValidDt from IcrValidDtMaster where SnNo='$sel_session' and SnSrNo='$GetSnSrNo' and CfLevelId like '%|$LevelId|%' and FieldId='$FieldId' and EntryStat='1' and CfFcId='$CfFcId' and CfCoId='$CoId' order by DtId desc limit 1";
    $ResIcrValidDtMaster=fexecute($SqlIcrValidDtMaster);
    $CountIcrValidDtMaster = mysqli_num_rows($ResIcrValidDtMaster);
    if($CountIcrValidDtMaster=='0')
    {
        $SqlIcrValidDtMaster="select StartValidDt,EndValidDt from IcrValidDtMaster where SnNo='$sel_session' and SnSrNo='$GetSnSrNo' and CfLevelId like '%|$LevelId|%' and FieldId='$FieldId' and EntryStat='1' and CfFcId='$CfFcId' order by DtId desc limit 1";
        $ResIcrValidDtMaster=fexecute($SqlIcrValidDtMaster);
        $CountIcrValidDtMaster = mysqli_num_rows($ResIcrValidDtMaster);
        if($CountIcrValidDtMaster=='0')
        {
            $ErrorMsg= "Please Assign Validity Date Master For ". $GetFieldName;
            new_alert('fa fa-warning','WARNING',$ErrorMsg, 'Red', 'close','','','',$Element);exit();
        }
        else
        {
            $GetIcrValidDtMaster=farray_fetch($ResIcrValidDtMaster);   
        }
    }
    else
    {
        $GetIcrValidDtMaster=farray_fetch($ResIcrValidDtMaster);
    }
    extract($GetIcrValidDtMaster);

    if($SelectedDt < $StartValidDt)
    {
        $StartValidDtFmt=date("d-m-Y", strtotime($StartValidDt));
        new_alert('fa fa-warning','WARNING',"$DateNAme Date should not be Less Than $StartValidDtFmt  ", 'Red', 'close','','','','',$HtmlId);
        exit();
    }
    elseif($EndValidDt < $SelectedDt)
    {
        $EndValidDtFmt=date("d-m-Y", strtotime($EndValidDt));
        new_alert('fa fa-warning','WARNING',"$DateNAme Date should not be Greater Than $EndValidDtFmt  ", 'Red', 'close','','','','',$HtmlId);exit();
    }

    //$valdte=get_val("select ValidDt from IcrValidDtMaster where SnNo='$sel_session' and SnSrNo='$GetSnSrNo' and CfLevelId='$LevelId' and FieldId='$FieldId' and EntryStat='1' limit 1","ValidDt");
    //return $valdte;
}

function GetSnSrNo($SnNo)
{
    $SnSrNo=get_val("select SnSrNo from Sessions where SnNo='$SnNo' limit 1","SnSrNo");
    return $SnSrNo;
}

//to get session id
function GetSnNo($SnSrNo)
{
    $SnNo=get_val("select SnNo from Sessions where SnSrNo='$SnSrNo' limit 1","SnNo");
    return $SnNo;
}

//to get session id from ExmId
function GetSnNoFromExmId($ExmId)
{
    $SnNo=get_val("select SnNo from CtDefExam where ExmId='$ExmId' limit 1","SnNo");
    return $SnNo;
}

//to get session name
function GetSnName($SnNo)
{
    $SnName=get_val("select SnYear from Sessions where SnNo='$SnNo' limit 1","SnYear");
    return $SnName;
}

//to get examination name
function GetExmName($ExmId)
{
    $ExmFullName=get_val("select ExmFullName from CtDefExam where ExmId='$ExmId' limit 1","ExmFullName");
    return $ExmFullName;
}

//to get examination serial number
function GetExmSrNo($ExmId)
{
    $ExmSrNo=get_val("select ExmSrNo from CtDefExam where ExmId='$ExmId' limit 1","ExmSrNo");
    return $ExmSrNo;
}
//to get Codes table value
function GetCodeTblVal($CdType,$CdId)
{
    $CdDesc=get_val("select CdDesc from codes where CdType='$CdType' and CdId='$CdId' limit 1","CdDesc");
    return $CdDesc;
}

//to get exam id
function GetExmId($ExmSrNo)
{
    $ExmId=get_val("select ExmId from CtDefExam where ExmSrNo='$ExmSrNo' limit 1","ExmId");
    return $ExmId;
}

//function to get Exam Serial No
function GetEmSrNo($EmId)
{
    $EmSrNo=get_val("select EmSrNo from Exams where EmId='$EmId' limit 1","EmSrNo");
    return $EmSrNo;
}

//function to get exam name
function GetEmName($EmId)
{
    $EmName=get_val("select EmName from Exams where EmId='$EmId' limit 1","EmName");
    return $EmName;
}

//function to get admission mode child name
function GetChildAdmModeName($AdmModeId)
{
    $AdmModeName=get_val("select AdmModeName from AdmModeConfig where AdmModeId='$AdmModeId' limit 1","AdmModeName");
    return $AdmModeName;
}

//to get exam schedule status name
function GetSchdlName($WrkFlwId)
{
    $WrkFlwName=get_val("select WrkFlwName from CtExmWrkFlwMaster where WrkFlwId='$WrkFlwId' limit 1","WrkFlwName");
    return $WrkFlwName;
}

//to get course id from exam id
function GetCfCoId($EmId)
{
    $CfCoId=get_val("select CfCoId from Exams where EmId='$EmId' limit 1","CfCoId");
    return $CfCoId; 
}

//to get branch id from exam id
function GetCfBrId($EmId)
{
    $CfBrId=get_val("select CfBrId from Exams where EmId='$EmId' limit 1","CfBrId");
    return $CfBrId;
}

function ElgFees($FcId,$GetCourseLevel,$sel_quota,$CfCgType,$CoId,$sel_stutype,$sel_session,$sel_stu_cate)
{
    $GetSnSrNo=GetSnSrNo($sel_session);
    // $reg_fee=get_val("select Fees from CtCourseFees where FcId='$FcId' and LevelId='$GetCourseLevel' and QuotaId='$sel_quota' and ClgTypId='$CfCgType' and FeeType='1' and CfCoId='$CoId' and EntryStat='1' limit 1","Fees");
    // if(empty($reg_fee))
    // {
    //     $reg_fee=get_val("select Fees from CtCourseFees where FcId='$FcId' and LevelId='$GetCourseLevel' and QuotaId='$sel_quota' and ClgTypId='$CfCgType' and FeeType='1' and EntryStat='1' limit 1","Fees");
    // }

    // $elg_fee=get_val("select Fees from CtCourseFees where FcId='$FcId' and LevelId='$GetCourseLevel' and QuotaId='$sel_quota' and ClgTypId='$CfCgType' and FeeType='2' and CfCoId='$CoId' and EntryStat='1' limit 1","Fees");
    // if(empty($elg_fee))
    // {
    //     $elg_fee=get_val("select Fees from CtCourseFees where FcId='$FcId' and LevelId='$GetCourseLevel' and QuotaId='$sel_quota' and ClgTypId='$CfCgType' and FeeType='2' and  EntryStat='1' limit 1","Fees");
    // }

    // $returnarr=array($reg_fee,$elg_fee);

    $SqlCtCourseFees="SELECT CatId,Fees,FeeType FROM `CtCourseFees` where SnNo='$sel_session' and SnSrNo='$GetSnSrNo' and LevelId='$GetCourseLevel' and FcId='$FcId' and QuotaId='$sel_quota' and ClgTypId='$CfCgType' and StudTypId='$sel_stutype' and Currency='1' and CfCoId='$CoId' and EntryStat='1' limit 1";
    $ResCtCourseFees =fexecute($SqlCtCourseFees); unset($ArrCatId);unset($ArrFees);unset($ArrFeeType);
    $CountCtCourseFees=mysqli_num_rows($ResCtCourseFees);
    if($CountCtCourseFees=='0')
    {
        $SqlCtCourseFees="SELECT CatId,Fees,FeeType FROM `CtCourseFees` where SnNo='$sel_session' and SnSrNo='$GetSnSrNo' and LevelId='$GetCourseLevel' and FcId='$FcId' and QuotaId='$sel_quota' and ClgTypId='$CfCgType' and StudTypId='$sel_stutype' and Currency='1' and CfCoId='0' and EntryStat='1' limit 1";
        $ResCtCourseFees =fexecute($SqlCtCourseFees); unset($ArrCatId);unset($ArrFees);unset($ArrFeeType);
    }
    while($DataCtCourseFees=farray_fetch($ResCtCourseFees))
    {
        extract($DataCtCourseFees);
        $ArrCatId=array_filter(explode("|",$CatId));
        $ArrFees=array_filter(explode("|",$Fees));
        $ArrFeeType=array_filter(explode("|",$FeeType));
    }
    $ArrIndexOfCat= array_keys($ArrCatId, $sel_stu_cate);
    $RegFees='';
    $ElgFees='';
    foreach ($ArrIndexOfCat as $key => $KeyIndexOfCat) 
    {
        $FeeTyp=$ArrFeeType[$KeyIndexOfCat];
        if($FeeTyp=='1')
        {
            $RegFees=$ArrFees[$KeyIndexOfCat];
        }
        elseif($FeeTyp=='2')
        {
           $ElgFees=$ArrFees[$KeyIndexOfCat];
        }
    }
    $Fees=$RegFees+$ElgFees;

    return $Fees;
}

//to get FormNo from icrregnforms
function GetFormNo($RgNo,$CrId)
{
    $FormNo=get_val("select FormNo from icrregnforms where RgNo='$RgNo' and CfCoId='$CrId' limit 1","FormNo");
    return $FormNo;
}

function ApproveProfile($Approve,$ArrFormNo,$ArrUniqId,$ReturnUrl)
{
    $login_id=$_SESSION['login_id'];
    if(!empty($Approve))
    {
        if($_SESSION['froleid']){ $ApprovStat='F'; }
        elseif($_SESSION['scroleid']){ $ApprovStat='S'; }
        elseif($_SESSION['hroleid']){ $ApprovStat='H'; }
        elseif($_SESSION['CgCode']){ $ApprovStat='C'; }

        foreach($ArrFormNo as $key => $FormNo)
        {
            $m_uniq_id=$ArrUniqId[$key];
            if(in_array($FormNo, $Approve) and !empty($ApprovStat))
            {
                $update_remark="update doc_upload set Remark='', RmkStatus='0', RmkBy='' where FormNo='$FormNo' and uniq_id='$m_uniq_id'";
                $result_remark=fexecute($update_remark);
                $sql="update icrregnforms set CfApprovStat='$ApprovStat' where FormNo='$FormNo' and uniq_id='$m_uniq_id' and RgNo=''";
                $res=fexecute($sql);
                if($res)
                {
                    change_log($FormNo,$ApprovStat,$login_id,"Approval");
                }
                
            }
        }

        if($res)
        {
            
            return true;
        }
        else
        {
            return false;
        }
        unset($ArrUniqId);
        unset($Approve);
        unset($ArrFormNo); 
    }
    else
    {
       return false;
    }
}
function GenrateCertificateSrNo($FormNo,$uniq_id,$StuId,$PrevRgCertSrNo)
{
    global $conn;
    $PrevRgCertSrNo;
    $sel_course='-11';
    $sel_session='-11';
    $CounterFor='CERTISRNO';
    $WhereCondi=" CSnNo='$sel_session' and CfCoId='$sel_course' and CounterFor='$CounterFor'";
    $ChkDupCounter=get_val("select Counter from counter where $WhereCondi limit 1","Counter");
    if($ChkDupCounter=='')
    {
        $Sqlcounter="INSERT INTO `counter` (`CSnNo`, `CfCoId`, `CounterFor`, `Counter`, `CounterLock`,`CgId`,`EmId`,`CfBrId`) VALUES ('$sel_session', '$sel_course', '$CounterFor', '0', '0','','','')";
        $resSqlcounter=fexecute($Sqlcounter); 
    }
    if($ChkDupCounter!='' or $resSqlcounter)
    {
        $k=5;
        $Lock=rand();
        for($i=0;$i<=$k;$i++)
        {
            if($i==1000000)
            {
                $SqlLockCounter="update counter set CounterLock='$Lock' where $WhereCondi and CounterLock='$OldLock' limit 1";
            }
            else
            {
                $SqlLockCounter="update counter set CounterLock='$Lock' where $WhereCondi and CounterLock='0' limit 1";
            }
           
            $ResLockCounter=fexecute($SqlLockCounter);
            $AfftectedRows =mysqli_affected_rows($conn);
            if($AfftectedRows==1)
            {
                $k=0;
            }
            else
            {
                if($i==0 and $OldLock=='')
                {
                    $SqlLock="select CounterLock as OldLock from counter where $WhereCondi and CounterLock!='0' limit 1";
                    $ResLock=fexecute($SqlLock);
                    $GetLock=farray_fetch($ResLock);
                    extract($GetLock);
                }
                $k=$k+1;
            }
        }
    }
    $SqlCounterVal="select  Counter as CounterForCSrNo from counter where $WhereCondi and CounterLock='$Lock' limit 1";
    $ResCounterVal=fexecute($SqlCounterVal);
    $GetCounterVal=farray_fetch($ResCounterVal);
    extract($GetCounterVal);
    $CounterForCSrNo++;
    $ChkDupliRgCertSrNo=get_val("select RgCertSrNo from icrregnforms WHERE RgCertSrNo like '%|$CounterForCSrNo|%' limit 1 ","RgCertSrNo");
    if(!empty($ChkDupliRgCertSrNo))
    {    
        //return false;  
        $NewMaxPrnCounter=$CounterForCSrNo+2;
        $NewPrnCounter=$CounterForCSrNo+1;
        for($p=$NewPrnCounter;$p<=$NewMaxPrnCounter;$p++)
        {
            $ForDuplipaddedNum = $p;
            $CounterForCSrNo=$ForDuplipaddedNum;
            $ChkDupliRgCertSrNo=get_val("select RgCertSrNo from icrregnforms WHERE RgCertSrNo like '%|$CounterForCSrNo|%' limit 1 ","RgCertSrNo");
            if(!empty($ChkDupliRgCertSrNo))
            {
                $NewMaxPrnCounter=$NewMaxPrnCounter+1;
            }
            else 
            {
                $NewMaxPrnCounter=$p; 
                $CounterForCSrNo=$p;
            }
        }  
    }
    
    if(!empty($PrevRgCertSrNo))
    {
        $ForamtCSrNo=$PrevRgCertSrNo.$CounterForCSrNo.'|';
    }
    else 
    {
        $ForamtCSrNo= '|'.$CounterForCSrNo.'|';
    }
    $sql_prn="Update icrregnforms SET RgCertSrNo='$ForamtCSrNo' where FormNo='$FormNo'  and uniq_id='$uniq_id' and StuId='$StuId' limit 1";
    $res_prn=fexecute($sql_prn);

     // unlock counter
    $UpdUnLock="update counter set Counter='$CounterForCSrNo', CounterLock='0' where $WhereCondi  and  CounterLock='$Lock' limit 1";
    $ResUpdUnLock=fexecute($UpdUnLock);
    $returnarray=array($ResUpdUnLock);
    return true;
}
function GenrateCertificateSrNo1($FormNo,$uniq_id,$StuId,$PrevRgCertSrNo)
{
    $sel_course='-11';
    $sel_session='-11';
    $CounterDupli=get_val("select count(CId) as num  from counter where CSnNo='$sel_session' and CfCoId='$sel_course' and CounterFor='CERTISRNO' limit 1","num"); 
    $CounterForCSrNo=CountBlockUnBlock($sel_session,$sel_course,'CERTISRNO',$CounterDupli);
    $CounterForCSrNo++;
    $ChkDupliRgCertSrNo=get_val("select RgCertSrNo from icrregnforms WHERE RgCertSrNo like '%|$CounterForCSrNo|%' limit 1 ","RgCertSrNo");
    if(!empty($ChkDupliRgCertSrNo))
    {    
        return false;    
    }
    else
    {
        if(!empty($PrevRgCertSrNo))
        {
            $ForamtCSrNo=$PrevRgCertSrNo.$CounterForCSrNo.'|';
        }
        else 
        {
            $ForamtCSrNo= '|'.$CounterForCSrNo.'|';
        }
        $sql_prn="Update icrregnforms SET RgCertSrNo='$ForamtCSrNo' where FormNo='$FormNo'  and uniq_id='$uniq_id' and StuId='$StuId' limit 1";
        $res_prn=fexecute($sql_prn);

        $UpdCounter="update counter set Counter='$CounterForCSrNo', CounterLock='0' where CSnNo='-11'  and CounterFor='CERTISRNO' and CounterLock='1' and CfCoId='-11' limit 1";
        $ResCounter=fexecute($UpdCounter);
        return true;
    }
   
}

function GenratePRNNew($PrnPara,$StuList,$AllStuData,$ArrRemk)
{
    global $conn;
   
    
    extract($PrnPara);
    $AllStuData=array_filter($AllStuData);
    $ArrCgId=array_keys($AllStuData);
    $login_id=$_SESSION['login_id'];
    $last_updated=date('Y-m-d h:i:s');
    $CfEligiTrack="|".$is_provi."*".$last_updated."*";
    $CounterFor="PRN";
    $LogFileName='EligibilityForm.txt';	
    $Module="GenPRNB";
    //lock counter
    $ArrForPaddedDigit=array("MUHS"=>"04","SSUHS"=>"06","KKSU-ODL"=>"04","GU"=>"09","SRTMU"=>"08","BATU"=>"03","HBSU"=>"06","YCMOU"=>"06","PAHSU"=>"06","RS"=>"04");
    $ArrForCourseId=array("MUHS"=>$CoId,"SSUHS"=>"-1","KKSU-ODL"=>"-1","GU"=>"-1","SRTMU"=>"-1","BATU"=>$CoId,"HBSU"=>"-1","YCMOU"=>"-1","PAHSU"=>"-1","RS"=>$CoId);
    $ArrForIcrColmn=array("MUHS"=>",EmId,Branch,CfAdmiDate,CgId","SSUHS"=>",RgCertSrNo","KKSU-ODL"=>",CfAdmiDate,CgId","GU"=>"","SRTMU"=>"","BATU"=>",EmId,Branch,CgId","HBSU"=>"","YCMOU"=>"","PAHSU"=>"");
    $ArrForMasterDetails=array("MUHS"=>"COURSE|COLLEGE","KKSU-ODL"=>"COLLEGE|UNIVBOARD","GU"=>"UNIVBOARD","BATU"=>"COLLEGE","PAHSU"=>"UNIVBOARD|","SRTMU"=>"UNIVBOARD|","RS"=>"COURSE");
    $ArrForSnYearSubPart=array("MUHS"=>"","SSUHS"=>"-5","KKSU-ODL"=>"-5","GU"=>"5","SRTMU"=>"-5","BATU"=>"2","HBSU"=>"-5","YCMOU"=>"-5","PAHSU"=>"5");

    $IcrFetchColumn="Mobile,uniq_id,FormNo,StuId";
    $CoId=$ArrForCourseId[PARAM_CONFIG_MODE];
    $PaddedDigit=$ArrForPaddedDigit[PARAM_CONFIG_MODE];
    $SnYearSubStr=$ArrForSnYearSubPart[PARAM_CONFIG_MODE]; 
    $IcrFetchColumn=$IcrFetchColumn.$ArrForIcrColmn[PARAM_CONFIG_MODE];
    $WhereCondi1="CounterFor='$CounterFor' and CSnNo='$SnNO' and CfCoId='$CoId'";
    $SnYear=get_val("select SnYear from Sessions where SnNo='$SnNO' limit 1","SnYear");
    if(PARAM_CONFIG_MODE=='GU' or PARAM_CONFIG_MODE=='PAHSU')
    {
        $Year=substr($SnYear,$SnYearSubStr);
    }
    elseif(PARAM_CONFIG_MODE=='BATU')
    {
         $Year=substr($SnYear,2,$SnYearSubStr);
    } 
    elseif(PARAM_CONFIG_MODE=='RS')
    {
        
        $StartYear=substr($SnYear,'2','2');
        $EndYear=substr($SnYear,'7','2');
        $Year=$StartYear.'-'.$EndYear;
    }
    else {
        $Year=substr($SnYear,0,$SnYearSubStr); 
    }
 
    $MasterDetails=explode("|",$ArrForMasterDetails[PARAM_CONFIG_MODE]);
    foreach($MasterDetails as $Master)
    {
        if($Master=='COURSE')
        {
            $CoCode=get_val("SELECT CoCode FROM `Courses` where CfCoId='$CoId' limit 1","CoCode");
        } 
        elseif($Master=='COLLEGE')
        {
            $SqlColleges="SELECT CgCode,CgId as MasterCgId FROM `Colleges` where  CgId IN ('" . implode($ArrCgId, "', '") . "') ";
            $ResSqlColleges=fexecute($SqlColleges); $ListOfCollegeMaster=array();
            while ($DataColleges=farray_fetch($ResSqlColleges)) 
            {
                extract($DataColleges);
                $ListOfCollegeMaster[$MasterCgId]=$CgCode;
            }
        }
        elseif($Master=='UNIVBOARD')
        {
            $UniversityId=get_val("select UnivBoardDisId from UnivBoardMaster where EntryStat='E' and UnivBoardIsHome='1' and UnivBoardStat='1' order by UnivBoardId desc limit 1","UnivBoardDisId");
            if(empty($UniversityId))
            {
                new_alert('fa fa-close', 'WARNING', 'Please Defined University Id...!', 'Red', 'close','','','',$Element);      exit();
            }
        }
    }
   
    foreach($ArrCgId as $SingleCgId)
    {
        $WhereCondi='';
        $CgCode=$ListOfCollegeMaster[$SingleCgId];
       
        if(PARAM_CONFIG_MODE=="BATU") 
        {
            $WhereCondi=$WhereCondi1." and CgId='$SingleCgId' and EmId='$EmId'  and CfBrId='$BrId'";//used in update condi 
        }
        elseif(PARAM_CONFIG_MODE=="RS") 
        {
            $WhereCondi=$WhereCondi1."";
        }
        elseif(PARAM_CONFIG_MODE=="KKSU-ODL") 
        {
            $CgCode = sprintf("%04d", $CgCode);
            $SingleCgId=$EmId=$BrId='';  
        }
        else 
        {
            $SingleCgId=$EmId=$BrId='';
        }
        if (!array_key_exists(PARAM_CONFIG_MODE,$ArrForPaddedDigit))
        {
            $PaddedDigit='03';
            $WhereCondi=$WhereCondi1." and CgId='$SingleCgId' and EmId='$EmId'  and CfBrId='$BrId'";//used in update condi 
            $IcrFetchColumn=" Mobile,CgCode,EmId,uniq_id,FormNo,Branch,StuId";
        }
       
        $ChkDupCounter=get_val("select Counter from counter where $WhereCondi limit 1","Counter"); 
        if($ChkDupCounter=='')
        {
            $EmRgNoCnt=get_val("SELECT EmRgNoCnt FROM `Exams` WHERE `EmId` = '$EmId'  and EntryStat='1' limit 1","EmRgNoCnt");
            if($EmRgNoCnt!='0'){$EmRgNoCnt--;}
            if($EmRgNoCnt==''){$EmRgNoCnt=0;}
            $Sqlcounter="INSERT INTO `counter` (`CSnNo`, `CfCoId`, `CounterFor`, `Counter`, `CounterLock`,`CgId`,`EmId`,`CfBrId`) VALUES ('$SnNO', '$CoId', '$CounterFor', '$EmRgNoCnt', '0','$SingleCgId','$EmId','$BrId')";
            $resSqlcounter=fexecute($Sqlcounter); 
        }
        
        if($ChkDupCounter!='' or $resSqlcounter)
        {
            $k=5;
            $Lock='';
            $Lock=rand();
            $OldLock='';
            for($i=0;$i<=$k;$i++)
            {
                if($i==2)
                {
                    $SqlLockCounter="update counter set CounterLock='$Lock' where $WhereCondi and CounterLock='$OldLock' limit 1";
                }
                else
                {
                    $SqlLockCounter="update counter set CounterLock='$Lock' where $WhereCondi and CounterLock='0' limit 1";
                }
                $ResLockCounter=fexecute($SqlLockCounter);
                $AfftectedRows =mysqli_affected_rows($conn);
                if($AfftectedRows==1)
                {
                    $k=0;
                }
                else
                {
                    if($i==0 and $OldLock=='')
                    {
                        $SqlLock="select CounterLock as OldLock from counter where $WhereCondi and CounterLock!='0' limit 1";
                        $ResLock=fexecute($SqlLock);
                        $GetLock=farray_fetch($ResLock);
                        extract($GetLock);
                    }
                    $k=$k+1;
                }
            }
        }
        $SqlCounterVal="select  Counter from counter where $WhereCondi and CounterLock='$Lock' limit 1";
        $ResCounterVal=fexecute($SqlCounterVal);
        $GetCounterVal=farray_fetch($ResCounterVal);
        extract($GetCounterVal);

        if(empty($is_provi)){  $is_provi="N"; }
        $StuListCollegeWise=explode('|',$AllStuData[$SingleCgId]);
        $sqlicrFetch="SELECT $IcrFetchColumn  FROM `icrregnforms` where FormNo IN ('" . implode($StuListCollegeWise, "', '") . "') ";
        $RessqlicrFetch=fexecute($sqlicrFetch);
        unset($IcrCgCode); unset($IcrBranch); unset($IcrMobile); unset($ArrUniqid); unset($ArrStuId); unset($ArrCfAdmiDate);
        while($DataicrFetch=farray_fetch($RessqlicrFetch))
        {
            extract($DataicrFetch);
            $IcrBranch[$FormNo]=trim($Branch);
            $IcrMobile[$FormNo]=$Mobile;
            $ArrUniqid[$FormNo]=$uniq_id;
            $ArrStuId[$FormNo]=$StuId;
            $ArrCfAdmiDate[$FormNo]=$CfAdmiDate;
            $ArrRgCertSrNo[$FormNo]=$RgCertSrNo;
        }
        //PRN Logic
        foreach($StuListCollegeWise as $key => $FormNo)
        {
            if(in_array($FormNo,$StuList))
            {
                $m_uniq_id=$ArrUniqid[$FormNo];
                $StuId=$ArrStuId[$FormNo];
                $remk=$provi_rem[$FormNo];
                $CfElgTrack=$CfEligiTrack.$remk."|";
                $Counter++;
                $paddedNum = sprintf("%".$PaddedDigit."d", $Counter);
                $Branch=$IcrBranch[$FormNo];
                $Mobile=$IcrMobile[$FormNo];

                if(PARAM_CONFIG_MODE=="MUHS")
                {
                    $oldDateUnix=strtotime($ArrCfAdmiDate[$FormNo]);
                    $CfAdmissionDate=date("Y", $oldDateUnix);
                    $PrnCombi=$CoCode.$CfAdmissionDate;
                    $prn=$PrnCombi.$paddedNum;
                }
                elseif(PARAM_CONFIG_MODE=="RS")
                {
                    $PrnCombi=$CoCode.$Year;
                    $prn=$PrnCombi.$paddedNum;
                }
                elseif(PARAM_CONFIG_MODE=="BATU")
                {
                    $PrnCombi=$Year.$CgCode.$Branch;
                    $prn=$PrnCombi.$paddedNum;
                }
                elseif(PARAM_CONFIG_MODE=="KKSU-ODL")
                {
                    $PrnCombi=$Year.$UniversityId.$CgCode;
                    $prn=$PrnCombi.$paddedNum;
                }
                elseif(PARAM_CONFIG_MODE=="SRTMU")
                {
                    $PrnCombi=$Year.$UniversityId;
                    $prn=$PrnCombi.$paddedNum;
                }
                elseif(PARAM_CONFIG_MODE=="GU" or PARAM_CONFIG_MODE=="PAHSU")
                {
                    $PrnCombi=$Year.$UniversityId;
                    $prn=$PrnCombi.$paddedNum;
                }
                elseif(PARAM_CONFIG_MODE=="HBSU" or PARAM_CONFIG_MODE=="YCMOU")
                {
                    $PrnCombi=$Year;
                    $prn=$PrnCombi.$paddedNum;
                }
                elseif(PARAM_CONFIG_MODE=="SSUHS")
                {
                    $RgCertSrNo=$ArrRgCertSrNo[$FormNo];
                    $PrnCombi=$Year;
                    $prn=$PrnCombi.$paddedNum;
                } 
                else 
                {
                    $Year=substr($SnYear,7); 
                    $PrnCombi=$Year.$CgCode.$Branch;
                    $prn=$PrnCombi.$paddedNum;
                }
                
                if(PRN_DUAL_FORM=='1' or PRN_DUAL_FORM=='3')
                {
                    $GetPRNO=get_val("SELECT RgNo FROM `icrregnforms` where  uniq_id='$m_uniq_id' and RgNo!='' order by FormNo desc limit 1","RgNo");
                    if(!empty($GetPRNO))
                    {
                        $prn=$GetPRNO;$Counter--;
                    }
                    else 
                    {
                        $ChkDupliPrn=get_val("select RgNo from icrregnforms WHERE RgNo='$prn' limit 1 ","RgNo");
                        if(!empty($ChkDupliPrn))
                        {
                            $NewMaxPrnCounter=$Counter+2;
                            $NewPrnCounter=$Counter+1;
                            for($p=$NewPrnCounter;$p<=$NewMaxPrnCounter;$p++)
                            {
                                $ForDuplipaddedNum = sprintf("%".$PaddedDigit."d", $p);
                                $prn=$PrnCombi.$ForDuplipaddedNum;
                                $ChkDupliPrn=get_val("select RgNo from icrregnforms WHERE RgNo='$prn' limit 1 ","RgNo");
                                if(!empty($ChkDupliPrn))
                                {
                                    $NewMaxPrnCounter=$NewMaxPrnCounter+1;
                                }
                                else 
                                {
                                    $NewMaxPrnCounter=$p; 
                                    $Counter=$p;
                                }
                            }
                        }
                    }
                }
                elseif(PRN_DUAL_FORM=='2')
                {
                    $ChkDupliPrn=get_val("select RgNo from icrregnforms WHERE RgNo='$prn' limit 1 ","RgNo");
                    if(!empty($ChkDupliPrn))
                    {
                        $NewMaxPrnCounter=$Counter+2;
                        $NewPrnCounter=$Counter+1;
                        for($p=$NewPrnCounter;$p<=$NewMaxPrnCounter;$p++)
                        {
                            $ForDuplipaddedNum = sprintf("%".$PaddedDigit."d", $p);
                            $prn=$PrnCombi.$ForDuplipaddedNum;
                            $ChkDupliPrn=get_val("select RgNo from icrregnforms WHERE RgNo='$prn' limit 1 ","RgNo");
                            if(!empty($ChkDupliPrn))
                            {
                                $NewMaxPrnCounter=$NewMaxPrnCounter+1;
                            }
                            else {
                                $NewMaxPrnCounter=$p; 
                                $Counter=$p;
                            }
                        }
                    }
                }
                if(PARAM_CONFIG_MODE=="SSUHS")
                {
                    $ReturnDSrNo=GenrateCertificateSrNo($FormNo,$m_uniq_id,$StuId,$RgCertSrNo);
                    if(empty($ReturnDSrNo))
                    {  // unlock counter
                        $UpdUnLock="update counter set Counter='$Counter', CounterLock='0' where $WhereCondi  and  CounterLock='$Lock' limit 1";
                        $ResUpdUnLock=fexecute($UpdUnLock);
                        new_alert('fa fa-close', 'WARNING', 'Something Went Wrong.Please Try Again...!', 'Red', 'close','','','',$Element); exit();
                    }
                }
            
                $StuIdCondi="";
                if(PARAM_CONFIG_MODE!="MUHS")
                {
                    $StuIdCondi=" and StuId='$StuId' ";
                }  
                $remk=$ArrRemk[$FormNo];
                $sql_prn="Update icrregnforms SET RgNo='$prn', CfProvPrnRmk='$remk', CfIsProv='$is_provi', CfEligiDate='$last_updated',CfEligiTrack='$CfElgTrack' where FormNo='$FormNo'  and uniq_id='$m_uniq_id'  $StuIdCondi  and  RgNo='' limit 1"; 
                $res_prn=fexecute($sql_prn);
            
                $TrackString=array("Table"=>"icrregnforms","FormNo"=>$FormNo,"StuId"=>$StuId,"RgNo"=>$prn,"CfProvPrnRmk"=>$remk,"CfIsProv"=>$is_provi,"CfEligiDate"=>$last_updated,"CfEligiTrack"=>$CfElgTrack,"login_id"=>$login_id);
                $JsonTrackString=json_encode($TrackString);
                CreateErrorLog($LogFileName,$Module,$TrackString);
                change_log($FormNo,$JsonTrackString,$login_id,"GenPRNB");
                if($res_prn and PARAM_CONFIG_MODE!="MUHS")
                {
                    $ArrTbl=array("TabStuAcademic","TabStuAddress","TabStuBank","TabStuDocument","TabStuExtraInfo","TabStuGuardInfo","TabStuPersonal","TabStuProfSign","TabStuQualification","TabStuReservation");
                    $ArrLimit=array("1","1","1","0","1","0","1","1","0","1");
                    foreach($ArrTbl as $Index =>  $Tbl)
                    {
                        $LimitCondi=" ";
                        if( $ArrLimit[$Index]=='1'){ $LimitCondi=" Limit 1";}
                        $sqlUpd="Update $Tbl set StuRgNo='$prn' where StuUniqId='$m_uniq_id'  and StuId='$StuId' and StuStat='1' $LimitCondi";//
                        $RessqlUpd=fexecute($sqlUpd);
                    }
                }
                if($res_prn and STU_INTIMATE_PRN=='True')
                {
                    $Message="Dear student ,You are eligible for enrolled  course and your PRN Number is $prn. From ".MSG_SENDER;
                // TEXT_MSG($Mobile,$Message);
                }
            }//inarray
        }// foreach($StuListCollegeWise as $key => $FormNo)

        // unlock counter
        $UpdUnLock="update counter set Counter='$Counter', CounterLock='0' where $WhereCondi  and  CounterLock='$Lock' limit 1"; 
        $ResUpdUnLock=fexecute($UpdUnLock);
        $returnarray=array($ResUpdUnLock);  
    }
    
    return $returnarray;  
}
function GenratePRNNo($sel_session,$sel_course,$CounterFor,$Approve,$ArrUniqid,$ApprovStat,$sel_level,$provi_rem,$is_provi,$ArrFormNo,$ArrStuId,$CgId)
{
    $login_id=$_SESSION['login_id'];
    $last_updated=date('Y-m-d h:i:s');
    $CfEligiTrack="|".$is_provi."*".$last_updated."*";
	if(PARAM_CONFIG_MODE=="MUHS")
    {
		$CounterDupli=get_val("select count(CId) as num  from counter where CSnNo='$sel_session' and CfCoId='$sel_course' and CounterFor='$CounterFor' limit 1","num"); 
        $Counter=CountBlockUnBlock($sel_session,$sel_course,$CounterFor,$CounterDupli);	
		foreach($Approve as $key => $FormNo)
		{
			$KeyForUniq=array_search($FormNo,$ArrFormNo);
			if(empty($is_provi)){  $is_provi="N"; }
			$m_uniq_id=$ArrUniqid[$KeyForUniq];
            $StuId=$ArrStuId[$KeyForUniq];
            $remk=$provi_rem[$KeyForUniq];
            $CfElgTrack=$CfEligiTrack.$remk."|";
			$Counter++;
			$sqlicr="SELECT StuId,CoCode,CfAdmiDate,Mobile,EMail,BatchNo,CfApprovStat FROM `icrregnforms` where  FormNo='$FormNo' and uniq_id='$m_uniq_id'  limit 1";
			$resicr=fexecute($sqlicr);
			$dataicr=farray_fetch($resicr);
			$CoCode=$dataicr['CoCode'];
			$Mobile=$dataicr['Mobile'];
			$EMail=$dataicr['EMail'];
			$BatchNo=$dataicr['BatchNo'];
			$CfApprovStat=$dataicr['CfApprovStat'];
			$oldDateUnix = strtotime($dataicr['CfAdmiDate']);
			$StuId = $dataicr['StuId'];
			$CfAdmiDate=date("Y", $oldDateUnix);
			$paddedNum = sprintf("%04d", $Counter);
			$PgArr=array('3','4');
            
            if(PRN_DUAL_FORM=='1' or PRN_DUAL_FORM=='3')
            {
                $GetPRNO=get_val("SELECT RgNo FROM `icrregnforms` where  uniq_id='$m_uniq_id' and RgNo!='' order by FormNo desc limit 1","RgNo");
                if(!empty($GetPRNO))
                {
                    $prn=$GetPRNO;$Counter--;
                }
                else 
                {
                    $prn=$CoCode.$CfAdmiDate.$paddedNum;
                    $PrnCombi=$CoCode.$CfAdmiDate;
                    $ChkDupliPrn=get_val("select RgNo from icrregnforms WHERE RgNo='$prn' limit 1 ","RgNo");
                    if(!empty($ChkDupliPrn))
                    {
                        $NewMaxPrnCounter=$Counter+2;
                        $NewPrnCounter=$Counter+1;
                        for($p=$NewPrnCounter;$p<=$NewMaxPrnCounter;$p++)
                        {
                            $ForDuplipaddedNum = sprintf("%04d", $p);
                            $prn=$PrnCombi.$ForDuplipaddedNum;
                            $ChkDupliPrn=get_val("select RgNo from icrregnforms WHERE RgNo='$prn' limit 1 ","RgNo");
                            if(!empty($ChkDupliPrn))
                            {
                                $NewMaxPrnCounter=$NewMaxPrnCounter+1;
                            }
                            else {
                                $NewMaxPrnCounter=$p; 
                                $Counter=$p;
                            }
                        }
                            // $UpdCounter="update counter set Counter='$Counter', CounterLock='0' where CSnNo='$sel_session'  and CounterFor='$CounterFor' and CounterLock='1' and CfCoId='$sel_course' limit 1";
                        // $ResCounter=fexecute($UpdCounter);
                        // new_alert('fa fa-close', 'WARNING', 'Duplicate PR Number Found.Please Try Again...!', 'Red', 'close','','','',$Element);     
                        // exit();
                    }
                }
            }
            elseif(PRN_DUAL_FORM=='2')
            {
                $prn=$CoCode.$CfAdmiDate.$paddedNum;
                $PrnCombi=$CoCode.$CfAdmiDate;
                $ChkDupliPrn=get_val("select RgNo from icrregnforms WHERE RgNo='$prn' limit 1 ","RgNo");
                if(!empty($ChkDupliPrn))
                {
                    $NewMaxPrnCounter=$Counter+2;
                    $NewPrnCounter=$Counter+1;
                    for($p=$NewPrnCounter;$p<=$NewMaxPrnCounter;$p++)
                    {
                        $ForDuplipaddedNum = sprintf("%04d", $p);
                        $prn=$PrnCombi.$ForDuplipaddedNum;
                        $ChkDupliPrn=get_val("select RgNo from icrregnforms WHERE RgNo='$prn' limit 1 ","RgNo");
                        if(!empty($ChkDupliPrn))
                        {
                            $NewMaxPrnCounter=$NewMaxPrnCounter+1;
                        }
                        else {
                            $NewMaxPrnCounter=$p; 
                            $Counter=$p;
                        }
                    }
                   // $UpdCounter="update counter set Counter='$Counter', CounterLock='0' where CSnNo='$sel_session'  and CounterFor='$CounterFor' and CounterLock='1' and CfCoId='$sel_course'  limit 1";
                  //  $ResCounter=fexecute($UpdCounter);
                  //  new_alert('fa fa-close', 'WARNING', 'Duplicate PR Number Found.Please Try Again...!', 'Red', 'close','','','',$Element);     
                   // exit();
                }
            }
            if(!empty($is_provi))
            {
                $sql_prn="Update icrregnforms SET RgNo='$prn', CfProvPrnRmk='$remk', CfIsProv='$is_provi', CfEligiDate='$last_updated',CfEligiTrack='$CfElgTrack' where FormNo='$FormNo'  and uniq_id='$m_uniq_id' and  RgNo='' limit 1";
                $res_prn=fexecute($sql_prn);
                change_log($FormNo,$CfApprovStat,$login_id,"GenPRNB");
            }
			
			if($res_prn and STU_INTIMATE_PRN=='True')
			{
				$Message="Dear student ,You are eligible for enrolled  course and your PRN Number is $prn. From ".MSG_SENDER;
				TEXT_MSG($Mobile,$Message);
				$Subject="Confirmation of Enrollment";
			}
		}
    }
    elseif(PARAM_CONFIG_MODE=="SSUHS")
    {
		$sel_course='-1';
		$CounterDupli=get_val("select count(CId) as num  from counter where CSnNo='$sel_session' and CfCoId='$sel_course' and CounterFor='$CounterFor' limit 1","num"); 
		$Counter=CountBlockUnBlock($sel_session,$sel_course,$CounterFor,$CounterDupli);
		foreach($Approve as $key => $FormNo)
		{
			$KeyForUniq=array_search($FormNo,$ArrFormNo);
			if(empty($is_provi)){  $is_provi="N"; }
			$m_uniq_id=$ArrUniqid[$KeyForUniq];
            $StuId=$ArrStuId[$KeyForUniq];
            $remk=$provi_rem[$KeyForUniq];
            $CfElgTrack=$CfEligiTrack.$remk."|";
			$Counter++;
			$sqlicr="SELECT Mobile,EMail,BatchNo,RgCertSrNo FROM `icrregnforms` where  FormNo='$FormNo' and uniq_id='$m_uniq_id' and StuId='$StuId' limit 1";
			$resicr=fexecute($sqlicr);
			$dataicr=farray_fetch($resicr);
			$Mobile=$dataicr['Mobile'];
			$RgCertSrNo=$dataicr['RgCertSrNo'];
			$EMail=$dataicr['EMail'];
			$BatchNo=$dataicr['BatchNo'];
            $SnYear=get_val("select SnYear from Sessions where SnNo='$BatchNo' limit 1","SnYear");
            $CFYear=substr($SnYear,0,-5);  
            $paddedNum = sprintf("%06d", $Counter);

            if(PRN_DUAL_FORM=='1' or PRN_DUAL_FORM=='3')
            {
                $GetPRNO=get_val("SELECT RgNo FROM `icrregnforms` where  uniq_id='$m_uniq_id' and RgNo!='' order by FormNo desc limit 1","RgNo");
                if(!empty($GetPRNO))
                {
                    $prn=$GetPRNO;$Counter--;
                }
                else 
                {
                    $prn=$CFYear.$paddedNum;
                    $ChkDupliPrn=get_val("select RgNo from icrregnforms WHERE RgNo='$prn' limit 1 ","RgNo");
                    if(!empty($ChkDupliPrn))
                    {
                        $UpdCounter="update counter set Counter='$Counter', CounterLock='0' where CSnNo='$sel_session'  and CounterFor='$CounterFor' and CounterLock='1' and CfCoId='$sel_course' limit 1";
                        $ResCounter=fexecute($UpdCounter);
                        new_alert('fa fa-close', 'WARNING', 'Duplicate PR Number Found.Please Try Again...!', 'Red', 'close','','','',$Element);     
                        exit();
                    }
                }
            }
            elseif(PRN_DUAL_FORM=='2')
            {
                $prn=$CFYear.$paddedNum;
                $ChkDupliPrn=get_val("select RgNo from icrregnforms WHERE RgNo='$prn' limit 1 ","RgNo");
                if(!empty($ChkDupliPrn))
                {
                    $UpdCounter="update counter set Counter='$Counter', CounterLock='0' where CSnNo='$sel_session'  and CounterFor='$CounterFor' and CounterLock='1' and CfCoId='$sel_course' limit 1";
                    $ResCounter=fexecute($UpdCounter);
                    new_alert('fa fa-close', 'WARNING', 'Duplicate PR Number Found.Please Try Again...!', 'Red', 'close','','','',$Element);     
                    exit();
                }
            }
            
            $ReturnDSrNo=GenrateCertificateSrNo($FormNo,$m_uniq_id,$StuId,$RgCertSrNo);
            if(empty($ReturnDSrNo))
            {
                $UpdCounter="update counter set CounterLock='0' where CSnNo='-11'  and CounterFor='CERTISRNO' and CounterLock='1' and CfCoId='-11' limit 1";
                $ResCounter=fexecute($UpdCounter);
                $UpdCounter="update counter set CounterLock='0' where CSnNo='$sel_session'  and CounterFor='$CounterFor' and CounterLock='1' and CfCoId='$sel_course' limit 1";
                $ResCounter=fexecute($UpdCounter);
                new_alert('fa fa-close', 'WARNING', 'Duplicate Certificate Serial  Number Found.Please Try Again...!', 'Red', 'close','','','',$Element); exit();
            }
            else
            {
                $sql_prn="Update icrregnforms SET RgNo='$prn', CfProvPrnRmk='$remk', CfIsProv='$is_provi', CfEligiDate='$last_updated' ,CfEligiTrack='$CfElgTrack' where FormNo='$FormNo'  and uniq_id='$m_uniq_id' and StuId='$StuId' limit 1";
                $res_prn=fexecute($sql_prn);
                if($res_prn and PARAM_CONFIG_MODE!="MUHS")
                {
                    $ArrTbl=array("TabStuAcademic","TabStuAddress","TabStuBank","TabStuDocument","TabStuExtraInfo","TabStuGuardInfo","TabStuPersonal","TabStuProfSign","TabStuQualification","TabStuReservation");
                    $ArrLimit=array("0","1","1","0","1","0","1","1","0","1");
                    foreach($ArrTbl as $Index =>  $Tbl)
                    {
                        $LimitCondi=" ";
                        if( $ArrLimit[$Index]=='1'){ $LimitCondi=" Limit 1";}
                        $sqlUpd="Update $Tbl set StuRgNo='$prn' where StuUniqId='$m_uniq_id' and StuId='$StuId' and StuStat='1' $LimitCondi";
                        $RessqlUpd=fexecute($sqlUpd);
                    }
                }
                if($res_prn and STU_INTIMATE_PRN=='True')
                {
                    $Message="Dear student ,You are eligible for enrolled  course and your PRN Number is $prn. From ".MSG_SENDER;
                    TEXT_MSG($Mobile,$Message);
                    $Subject="Confirmation of Enrollment";
                }
            }
		}
	}
    elseif(PARAM_CONFIG_MODE=="KKSU-ODL")
    {
        $sel_course='-1';
        $UniversityId=get_val("select UnivBoardDisId from UnivBoardMaster where EntryStat='E' and UnivBoardIsHome='1' and UnivBoardStat='1' order by UnivBoardId desc limit 1","UnivBoardDisId");
        if(empty($UniversityId))
        {
            new_alert('fa fa-close', 'WARNING', 'Please Defined University Id...!', 'Red', 'close','','','',$Element);      exit();
        }
		$CounterDupli=get_val("select count(CId) as num  from counter where CSnNo='$sel_session' and CfCoId='$sel_course' and CounterFor='$CounterFor' and EmId is null and CfBrId is null and CgId is null limit 1","num"); 
        $Counter=CountBlockUnBlock($sel_session,$sel_course,$CounterFor,$CounterDupli);
       
		foreach($Approve as $key => $FormNo)
		{
			$KeyForUniq=array_search($FormNo,$ArrFormNo);
			if(empty($is_provi)){  $is_provi="N"; }
			$m_uniq_id=$ArrUniqid[$KeyForUniq];
			$remk=$provi_rem[$KeyForUniq];
            $StuId=$ArrStuId[$KeyForUniq];
            $CfElgTrack=$CfEligiTrack.$remk."|";
			$Counter++;
			$sqlicr="SELECT StuId,Mobile,EMail,BatchNo,CgCode FROM `icrregnforms` where  FormNo='$FormNo' and uniq_id='$m_uniq_id' and StuId='$StuId' limit 1";
			$resicr=fexecute($sqlicr);
			$dataicr=farray_fetch($resicr);
			$Mobile=$dataicr['Mobile'];
			$EMail=$dataicr['EMail'];
			$BatchNo=$dataicr['BatchNo'];
			$StuId=$dataicr['StuId'];
			$CgCode=$dataicr['CgCode']; $paddedCgCode = sprintf("%04d", $CgCode);
            $SnYear=get_val("select SnYear from Sessions where SnNo='$BatchNo' limit 1","SnYear");
            $CfAdmiDate=substr($SnYear,0,-5);    
            $paddedNum = sprintf("%04d", $Counter);

            if(PRN_DUAL_FORM=='1' or PRN_DUAL_FORM=='3')
            {
                $GetPRNO=get_val("SELECT RgNo FROM `icrregnforms` where  uniq_id='$m_uniq_id' and RgNo!='' order by FormNo desc limit 1","RgNo");
                if(!empty($GetPRNO))
                {
                    $prn=$GetPRNO;$Counter--;
                }
                else 
                {
                    $prn=$CfAdmiDate.$UniversityId.$paddedCgCode.$paddedNum;
                    $ChkDupliPrn=get_val("select RgNo from icrregnforms WHERE RgNo='$prn' limit 1 ","RgNo");
                    if(!empty($ChkDupliPrn))
                    {
                        $UpdCounter="update counter set Counter='$Counter', CounterLock='0' where CSnNo='$sel_session'  and CounterFor='$CounterFor' and CounterLock='1' and CfCoId='$sel_course' and EmId is null and CfBrId is null and CgId is null limit 1";
                        $ResCounter=fexecute($UpdCounter);
                        new_alert('fa fa-close', 'WARNING', 'Duplicate PR Number Found.Please Try Again...!', 'Red', 'close','','','',$Element);     
                        exit();
                    }
                }
            }
            elseif(PRN_DUAL_FORM=='2')
            {
                $prn=$CfAdmiDate.$UniversityId.$paddedCgCode.$paddedNum;
                $ChkDupliPrn=get_val("select RgNo from icrregnforms WHERE RgNo='$prn' limit 1 ","RgNo");
                if(!empty($ChkDupliPrn))
                {
                    $UpdCounter="update counter set Counter='$Counter', CounterLock='0' where CSnNo='$sel_session'  and CounterFor='$CounterFor' and CounterLock='1' and CfCoId='$sel_course' and EmId is null and CfBrId is null and CgId is null limit 1";
                    $ResCounter=fexecute($UpdCounter);
                    new_alert('fa fa-close', 'WARNING', 'Duplicate PR Number Found.Please Try Again...!', 'Red', 'close','','','',$Element);     
                    exit();
                }
            }

			$sql_prn="Update icrregnforms SET RgNo='$prn', CfProvPrnRmk='$remk', CfIsProv='$is_provi', CfEligiDate='$last_updated' ,CfEligiTrack='$CfElgTrack' where FormNo='$FormNo'  and uniq_id='$m_uniq_id' and StuId='$StuId' limit 1";
			$res_prn=fexecute($sql_prn);
			if($res_prn and PARAM_CONFIG_MODE!="MUHS")
			{
				$ArrTbl=array("TabStuAcademic","TabStuAddress","TabStuBank","TabStuDocument","TabStuExtraInfo","TabStuGuardInfo","TabStuPersonal","TabStuProfSign","TabStuQualification","TabStuReservation");
				$ArrLimit=array("1","1","1","0","1","0","1","1","0","1");
				foreach($ArrTbl as $Index =>  $Tbl)
				{
					$LimitCondi=" ";
					if( $ArrLimit[$Index]=='1'){ $LimitCondi=" Limit 1";}
					$sqlUpd="Update $Tbl set StuRgNo='$prn' where StuUniqId='$m_uniq_id' and StuId='$StuId' and StuStat='1' $LimitCondi";
					$RessqlUpd=fexecute($sqlUpd);
				}
			}
			if($res_prn and STU_INTIMATE_PRN=='True')
			{
				$Message="Dear student ,You are eligible for enrolled  course and your PRN Number is $prn. From ".MSG_SENDER;
				TEXT_MSG($Mobile,$Message);
				$Subject="Confirmation of Enrollment";
			}
		}
    }
	elseif(PARAM_CONFIG_MODE=="HBSU")
	{
        $sel_course='-1';
		$CounterDupli=get_val("select count(CId) as num  from counter where CSnNo='$sel_session' and CfCoId='$sel_course' and CounterFor='$CounterFor' limit 1","num"); 
		$Counter=CountBlockUnBlock($sel_session,$sel_course,$CounterFor,$CounterDupli);
		foreach($Approve as $key => $FormNo)
		{
			$KeyForUniq=array_search($FormNo,$ArrFormNo);
			if(empty($is_provi)){  $is_provi="N"; }
			$m_uniq_id=$ArrUniqid[$KeyForUniq];
			$remk=$provi_rem[$KeyForUniq];
            $StuId=$ArrStuId[$KeyForUniq];
            $CfElgTrack=$CfEligiTrack.$remk."|";
			$Counter++;
			$sqlicr="SELECT StuId,CoCode,CfAdmiDate,Mobile,EMail,BatchNo FROM `icrregnforms` where  FormNo='$FormNo' and uniq_id='$m_uniq_id' and StuId='$StuId' limit 1";
			$resicr=fexecute($sqlicr);
			$dataicr=farray_fetch($resicr);
			$CoCode=$dataicr['CoCode'];
			$Mobile=$dataicr['Mobile'];
			$EMail=$dataicr['EMail'];
			$BatchNo=$dataicr['BatchNo'];
			$StuId=$dataicr['StuId'];
            $SnYear=get_val("select SnYear from Sessions where SnNo='$BatchNo' limit 1","SnYear");
            $CfAdmiDate=substr($SnYear,0,-5);    
            $paddedNum = sprintf("%06d", $Counter);

            if(PRN_DUAL_FORM=='1' or PRN_DUAL_FORM=='3')
            {
                $GetPRNO=get_val("SELECT RgNo FROM `icrregnforms` where  uniq_id='$m_uniq_id' and RgNo!='' order by FormNo desc limit 1","RgNo");
                if(!empty($GetPRNO))
                {
                    $prn=$GetPRNO;$Counter--;
                }
                else 
                {
                    $prn=$CfAdmiDate.$paddedNum;
                    $ChkDupliPrn=get_val("select RgNo from icrregnforms WHERE RgNo='$prn' limit 1 ","RgNo");
                    if(!empty($ChkDupliPrn))
                    {
                        $UpdCounter="update counter set Counter='$Counter', CounterLock='0' where CSnNo='$sel_session'  and CounterFor='$CounterFor' and CounterLock='1' and CfCoId='$sel_course' and EmId is null and CfBrId is null and CgId is null limit 1";
                        $ResCounter=fexecute($UpdCounter);
                        new_alert('fa fa-close', 'WARNING', 'Duplicate PR Number Found.Please Try Again...!', 'Red', 'close','','','',$Element);     
                        exit();
                    }
                }
            }
            elseif(PRN_DUAL_FORM=='2')
            {
                $prn=$CfAdmiDate.$paddedNum;
                $ChkDupliPrn=get_val("select RgNo from icrregnforms WHERE RgNo='$prn' limit 1 ","RgNo");
                if(!empty($ChkDupliPrn))
                {
                    $UpdCounter="update counter set Counter='$Counter', CounterLock='0' where CSnNo='$sel_session'  and CounterFor='$CounterFor' and CounterLock='1' and CfCoId='$sel_course' and EmId is null and CfBrId is null and CgId is null limit 1";
                    $ResCounter=fexecute($UpdCounter);
                    new_alert('fa fa-close', 'WARNING', 'Duplicate PR Number Found.Please Try Again...!', 'Red', 'close','','','',$Element);     
                    exit();
                }
            }

			$sql_prn="Update icrregnforms SET RgNo='$prn', CfProvPrnRmk='$remk', CfIsProv='$is_provi', CfEligiDate='$last_updated' ,CfEligiTrack='$CfElgTrack' where FormNo='$FormNo'  and uniq_id='$m_uniq_id' and StuId='$StuId' limit 1"; 
			$res_prn=fexecute($sql_prn);
			if($res_prn and PARAM_CONFIG_MODE!="MUHS")
			{
				$ArrTbl=array("TabStuAcademic","TabStuAddress","TabStuBank","TabStuDocument","TabStuExtraInfo","TabStuGuardInfo","TabStuPersonal","TabStuProfSign","TabStuQualification","TabStuReservation");
				$ArrLimit=array("1","1","1","0","1","0","1","1","0","1");
				foreach($ArrTbl as $Index =>  $Tbl)
				{
					$LimitCondi=" ";
					if( $ArrLimit[$Index]=='1'){ $LimitCondi=" Limit 1";}
					$sqlUpd="Update $Tbl set StuRgNo='$prn' where StuUniqId='$m_uniq_id' and StuId='$StuId' and StuStat='1' $LimitCondi";
					$RessqlUpd=fexecute($sqlUpd);
				}
			}
			if($res_prn and STU_INTIMATE_PRN=='True')
			{
				$Message="Dear student ,You are eligible for enrolled  course and your PRN Number is $prn. From ".MSG_SENDER;
				TEXT_MSG($Mobile,$Message);
				$Subject="Confirmation of Enrollment";
			}
		}
    }
    elseif(PARAM_CONFIG_MODE=="YCMOU")
	{
		$sel_course='-1';
		$CounterDupli=get_val("select count(CId) as num  from counter where CSnNo='$sel_session' and CfCoId='$sel_course' and CounterFor='$CounterFor' limit 1","num"); 
		$Counter=CountBlockUnBlock($sel_session,$sel_course,$CounterFor,$CounterDupli);
		foreach($Approve as $key => $FormNo)
		{
			$KeyForUniq=array_search($FormNo,$ArrFormNo);
			if(empty($is_provi)){  $is_provi="N"; }
			$m_uniq_id=$ArrUniqid[$KeyForUniq];
            $StuId=$ArrStuId[$KeyForUniq];
            $remk=$provi_rem[$KeyForUniq];
            $CfElgTrack=$CfEligiTrack.$remk."|";
			$Counter++;
			$sqlicr="SELECT CoCode,CfAdmiDate,Mobile,EMail,BatchNo,StuId FROM `icrregnforms` where  FormNo='$FormNo' and uniq_id='$m_uniq_id' and StuId='$StuId' limit 1";
			$resicr=fexecute($sqlicr);
			$dataicr=farray_fetch($resicr);
			$CoCode=$dataicr['CoCode'];
			$Mobile=$dataicr['Mobile'];
			$EMail=$dataicr['EMail'];
			$BatchNo=$dataicr['BatchNo'];
			$StuId=$dataicr['StuId'];
            $SnYear=get_val("select SnYear from Sessions where SnNo='$BatchNo' limit 1","SnYear");
            $CfAdmiDate=substr($SnYear,0,-5);    
            $paddedNum = sprintf("%06d", $Counter);

            if(PRN_DUAL_FORM=='1' or PRN_DUAL_FORM=='3')
            {
                $GetPRNO=get_val("SELECT RgNo FROM `icrregnforms` where  uniq_id='$m_uniq_id' and RgNo!='' order by FormNo desc limit 1","RgNo");
                if(!empty($GetPRNO))
                {
                    $prn=$GetPRNO;$Counter--;
                }
                else 
                {
                    $prn=$CfAdmiDate.$paddedNum;
                    $ChkDupliPrn=get_val("select RgNo from icrregnforms WHERE RgNo='$prn' limit 1 ","RgNo");
                    if(!empty($ChkDupliPrn))
                    {
                        $UpdCounter="update counter set Counter='$Counter', CounterLock='0' where CSnNo='$sel_session'  and CounterFor='$CounterFor' and CounterLock='1' and CfCoId='$sel_course' and EmId is null and CfBrId is null and CgId is null limit 1";
                        $ResCounter=fexecute($UpdCounter);
                        new_alert('fa fa-close', 'WARNING', 'Duplicate PR Number Found.Please Try Again...!', 'Red', 'close','','','',$Element);     
                        exit();
                    }
                }
            }
            elseif(PRN_DUAL_FORM=='2')
            {
                $prn=$CfAdmiDate.$paddedNum;
                $ChkDupliPrn=get_val("select RgNo from icrregnforms WHERE RgNo='$prn' limit 1 ","RgNo");
                if(!empty($ChkDupliPrn))
                {
                    $UpdCounter="update counter set Counter='$Counter', CounterLock='0' where CSnNo='$sel_session'  and CounterFor='$CounterFor' and CounterLock='1' and CfCoId='$sel_course' and EmId is null and CfBrId is null and CgId is null limit 1";
                    $ResCounter=fexecute($UpdCounter);
                    new_alert('fa fa-close', 'WARNING', 'Duplicate PR Number Found.Please Try Again...!', 'Red', 'close','','','',$Element);     
                    exit();
                }
            }
        
			$sql_prn="Update icrregnforms SET RgNo='$prn', CfProvPrnRmk='$remk', CfIsProv='$is_provi', CfEligiDate='$last_updated',CfEligiTrack='$CfElgTrack' where FormNo='$FormNo'  and uniq_id='$m_uniq_id' and StuId='$StuId' limit 1";
			$res_prn=fexecute($sql_prn);
			if($res_prn and PARAM_CONFIG_MODE!="MUHS")
			{
				$ArrTbl=array("TabStuAcademic","TabStuAddress","TabStuBank","TabStuDocument","TabStuExtraInfo","TabStuGuardInfo","TabStuPersonal","TabStuProfSign","TabStuQualification","TabStuReservation");
				$ArrLimit=array("1","1","1","0","1","0","1","1","0","1");
				foreach($ArrTbl as $Index =>  $Tbl)
				{
					$LimitCondi=" ";
					if( $ArrLimit[$Index]=='1'){ $LimitCondi=" Limit 1";}
					$sqlUpd="Update $Tbl set StuRgNo='$prn' where StuUniqId='$m_uniq_id' and StuId='$StuId' and StuStat='1' $LimitCondi";
					$RessqlUpd=fexecute($sqlUpd);
				}
			}
			if($res_prn and STU_INTIMATE_PRN=='True')
			{
				$Message="Dear student ,You are eligible for enrolled  course and your PRN Number is $prn. From ".MSG_SENDER;
				TEXT_MSG($Mobile,$Message);
				$Subject="Confirmation of Enrollment";
			}
		}
	}
	elseif(PARAM_CONFIG_MODE=="SRTMU")
	{
		$sel_course="-1";
		$CounterDupli=get_val("select count(CId) as num  from counter where CSnNo='$sel_session' and CfCoId='$sel_course' and CounterFor='$CounterFor'  and EmId is null and CfBrId is null and CgId is null limit 1","num"); 
		$Counter=CountBlockUnBlock($sel_session,$sel_course,$CounterFor,$CounterDupli);
    
		foreach($Approve as $key => $FormNo)
		{
			$KeyForUniq=array_search($FormNo,$ArrFormNo);
			if(empty($is_provi)){  $is_provi="N"; }
			$m_uniq_id=$ArrUniqid[$KeyForUniq];
            $StuId=$ArrStuId[$KeyForUniq];
            $remk=$provi_rem[$KeyForUniq];
            $CfElgTrack=$CfEligiTrack.$remk."|";
			$Counter++;
			$sqlicr="SELECT StuId,CoCode,CfAdmiDate,Mobile,EMail,BatchNo FROM `icrregnforms` where  FormNo='$FormNo' and uniq_id='$m_uniq_id' and StuId='$StuId' limit 1";
			$resicr=fexecute($sqlicr);
			$dataicr=farray_fetch($resicr);
			$CoCode=$dataicr['CoCode'];
			$Mobile=$dataicr['Mobile'];
			$EMail=$dataicr['EMail'];
			$BatchNo=$dataicr['BatchNo'];
			$StuId=$dataicr['StuId'];
			
			$UniversityId="0328";
            $SnYear=get_val("select SnYear from Sessions where SnNo='$BatchNo' limit 1","SnYear");
			$CfAdmiDate=substr($SnYear,0,-5); 
            $paddedNum = sprintf("%08d", $Counter);

            if(PRN_DUAL_FORM=='1' or PRN_DUAL_FORM=='3')
            {
                $GetPRNO=get_val("SELECT RgNo FROM `icrregnforms` where  uniq_id='$m_uniq_id' and RgNo!='' order by FormNo desc limit 1","RgNo");
                if(!empty($GetPRNO))
                {
                    $prn=$GetPRNO;$Counter--;
                }
                else 
                {
                    $prn=$CfAdmiDate.$UniversityId.$paddedNum;
                    $ChkDupliPrn=get_val("select RgNo from icrregnforms WHERE RgNo='$prn' limit 1 ","RgNo");
                    if(!empty($ChkDupliPrn))
                    {
                        $UpdCounter="update counter set Counter='$Counter', CounterLock='0' where CSnNo='$sel_session'  and CounterFor='$CounterFor' and CounterLock='1' and CfCoId='$sel_course' and EmId is null and CfBrId is null and CgId is null limit 1";
                        $ResCounter=fexecute($UpdCounter);
                        new_alert('fa fa-close', 'WARNING', 'Duplicate PR Number Found.Please Try Again...!', 'Red', 'close','','','',$Element);     
                        exit();
                    }
                }
            }
            elseif(PRN_DUAL_FORM=='2')
            {
                $prn=$CfAdmiDate.$UniversityId.$paddedNum;
                $ChkDupliPrn=get_val("select RgNo from icrregnforms WHERE RgNo='$prn' limit 1 ","RgNo");
                if(!empty($ChkDupliPrn))
                {
                    $UpdCounter="update counter set Counter='$Counter', CounterLock='0' where CSnNo='$sel_session'  and CounterFor='$CounterFor' and CounterLock='1' and CfCoId='$sel_course' and EmId is null and CfBrId is null and CgId is null limit 1";
                    $ResCounter=fexecute($UpdCounter);
                    new_alert('fa fa-close', 'WARNING', 'Duplicate PR Number Found.Please Try Again...!', 'Red', 'close','','','',$Element);     
                    exit();
                }
            }
			
            $sql_prn="Update icrregnforms SET RgNo='$prn', CfProvPrnRmk='$remk', CfIsProv='$is_provi', CfEligiDate='$last_updated',CfEligiTrack='$CfElgTrack' where FormNo='$FormNo'  and uniq_id='$m_uniq_id' and StuId='$StuId' limit 1";
            $res_prn=fexecute($sql_prn);
			if($res_prn and PARAM_CONFIG_MODE!="MUHS")
			{
				$ArrTbl=array("TabStuAcademic","TabStuAddress","TabStuBank","TabStuDocument","TabStuExtraInfo","TabStuGuardInfo","TabStuPersonal","TabStuProfSign","TabStuQualification","TabStuReservation");
				$ArrLimit=array("1","1","1","0","1","0","1","1","0","1");
				foreach($ArrTbl as $Index =>  $Tbl)
				{
					$LimitCondi=" ";
					if( $ArrLimit[$Index]=='1'){ $LimitCondi=" Limit 1";}
					$sqlUpd="Update $Tbl set StuRgNo='$prn' where StuUniqId='$m_uniq_id' and StuId='$StuId' and StuStat='1' $LimitCondi";
					$RessqlUpd=fexecute($sqlUpd);
				}
			}
			if($res_prn and STU_INTIMATE_PRN=='True')
			{
				$Message="Dear student ,You are eligible for enrolled  course and your PRN Number is $prn. From ".MSG_SENDER;
				TEXT_MSG($Mobile,$Message);
				$Subject="Confirmation of Enrollment";
			}
			
			
		}
    }
    elseif(PARAM_CONFIG_MODE=="GU")
	{
        $sel_course="-1";
        $UniversityId=get_val("select UnivBoardDisId from UnivBoardMaster where EntryStat='E' and UnivBoardIsHome='1' and UnivBoardStat='1' order by UnivBoardId desc limit 1","UnivBoardDisId");
        if(empty($UniversityId))
        {
            new_alert('fa fa-close', 'WARNING', 'Please Defined University Id...!', 'Red', 'close','','','',$Element);      exit();
        }
		$CounterDupli=get_val("select count(CId) as num  from counter where CSnNo='$sel_session' and CfCoId='$sel_course' and CounterFor='$CounterFor' and EmId is null and CfBrId is null and CgId is null limit 1","num"); 
		$Counter=CountBlockUnBlock($sel_session,$sel_course,$CounterFor,$CounterDupli);
    
		foreach($Approve as $key => $FormNo)
		{
			$KeyForUniq=array_search($FormNo,$ArrFormNo);
			if(empty($is_provi)){  $is_provi="N"; }
			$m_uniq_id=$ArrUniqid[$KeyForUniq];
            $StuId=$ArrStuId[$KeyForUniq];
            $remk=$provi_rem[$KeyForUniq];
            $CfElgTrack=$CfEligiTrack.$remk."|";
			$Counter++;
			$sqlicr="SELECT StuId,Mobile,EMail,BatchNo FROM `icrregnforms` where  FormNo='$FormNo' and uniq_id='$m_uniq_id' and StuId='$StuId' limit 1";
			$resicr=fexecute($sqlicr);
			$dataicr=farray_fetch($resicr);
			$Mobile=$dataicr['Mobile'];
			$EMail=$dataicr['EMail'];
			$BatchNo=$dataicr['BatchNo'];
			$StuId=$dataicr['StuId'];
           
            $SnYear=get_val("select SnYear from Sessions where SnNo='$BatchNo' limit 1","SnYear");
			$Year=substr($SnYear,5); 
            $paddedNum = sprintf("%09d", $Counter);
            if(PRN_DUAL_FORM=='1' or PRN_DUAL_FORM=='3')
            {
                $GetPRNO=get_val("SELECT RgNo FROM `icrregnforms` where  uniq_id='$m_uniq_id' and RgNo!='' order by FormNo desc limit 1","RgNo");
                if(!empty($GetPRNO))
                {
                    $prn=$GetPRNO;$Counter--;
                }
                else 
                {
                    $prn=$Year.$UniversityId.$paddedNum;
                    $ChkDupliPrn=get_val("select RgNo from icrregnforms WHERE RgNo='$prn' limit 1 ","RgNo");
                    if(!empty($ChkDupliPrn))
                    {
                        $UpdCounter="update counter set Counter='$Counter', CounterLock='0' where CSnNo='$sel_session'  and CounterFor='$CounterFor' and CounterLock='1' and CfCoId='$sel_course' and EmId is null and CfBrId is null and CgId is null limit 1";
                        $ResCounter=fexecute($UpdCounter);
                        new_alert('fa fa-close', 'WARNING', 'Duplicate PR Number Found.Please Try Again...!', 'Red', 'close','','','',$Element);     
                        exit();
                    }
                }
            }
            elseif(PRN_DUAL_FORM=='2')
            {
                $prn=$Year.$UniversityId.$paddedNum;
                $ChkDupliPrn=get_val("select RgNo from icrregnforms WHERE RgNo='$prn' limit 1 ","RgNo");
                if(!empty($ChkDupliPrn))
                {
                    $UpdCounter="update counter set Counter='$Counter', CounterLock='0' where CSnNo='$sel_session'  and CounterFor='$CounterFor' and CounterLock='1' and CfCoId='$sel_course' and EmId is null and CfBrId is null and CgId is null limit 1";
                    $ResCounter=fexecute($UpdCounter);
                    new_alert('fa fa-close', 'WARNING', 'Duplicate PR Number Found.Please Try Again...!', 'Red', 'close','','','',$Element);     
                    exit();
                }
            }

			$sql_prn="Update icrregnforms SET RgNo='$prn', CfProvPrnRmk='$remk', CfIsProv='$is_provi', CfEligiDate='$last_updated',CfEligiTrack='$CfElgTrack' where FormNo='$FormNo'  and uniq_id='$m_uniq_id' and StuId='$StuId' limit 1";
			$res_prn=fexecute($sql_prn);
			if($res_prn and PARAM_CONFIG_MODE!="MUHS")
			{
				$ArrTbl=array("TabStuAcademic","TabStuAddress","TabStuBank","TabStuDocument","TabStuExtraInfo","TabStuGuardInfo","TabStuPersonal","TabStuProfSign","TabStuQualification","TabStuReservation");
				$ArrLimit=array("1","1","1","0","1","0","1","1","0","1");
				foreach($ArrTbl as $Index =>  $Tbl)
				{
					$LimitCondi=" ";
					if( $ArrLimit[$Index]=='1'){ $LimitCondi=" Limit 1";}
					$sqlUpd="Update $Tbl set StuRgNo='$prn' where StuUniqId='$m_uniq_id' and StuId='$StuId' and StuStat='1' $LimitCondi";
					$RessqlUpd=fexecute($sqlUpd);
				}
			}
			if($res_prn and STU_INTIMATE_PRN=='True')
			{
				$Message="Dear student ,You are eligible for enrolled  course and your PRN Number is $prn. From ".MSG_SENDER;
				TEXT_MSG($Mobile,$Message);
				$Subject="Confirmation of Enrollment";
			}
		}
    }
    elseif(PARAM_CONFIG_MODE=="BATU")//anuja
	{
        $SqlCounter="select count(CId) as num,EmId  from counter where CSnNo='$sel_session' and CfCoId='$sel_course' and CounterFor='$CounterFor' and CgId='$CgId'";
        $ResCounter=fexecute($SqlCounter); unset($ArrForCounterDupli);
        while($DataCounter=farray_fetch($ResCounter))
        {
            extract($DataCounter);
            $ArrForCounterDupli[$EmId]=$num;
        }
        $Sqlbranch="SELECT `CfBrId`,`branch_code` FROM `branch` where CfCoId='$sel_course' and EntryStat='1'";
        $ResSqlbranch=fexecute($Sqlbranch); unset($ArrForBranch);
        while($DataResSqlbranch=farray_fetch($ResSqlbranch))
        {
            extract($DataResSqlbranch);
            $ArrForBranch[$branch_code]=$CfBrId;
        } 
       
		foreach($Approve as $key => $FormNo)
		{
			$KeyForUniq=array_search($FormNo,$ArrFormNo);
			if(empty($is_provi)){  $is_provi="N"; }
			$m_uniq_id=$ArrUniqid[$KeyForUniq];
            $StuId=$ArrStuId[$KeyForUniq];
            $remk=$provi_rem[$KeyForUniq];
            $CfElgTrack=$CfEligiTrack.$remk."|";
           
			$sqlicr="SELECT StuId,Mobile,EMail,BatchNo,CoCode,Branch,CgCode,EmId  FROM `icrregnforms` where  FormNo='$FormNo' and uniq_id='$m_uniq_id' and StuId='$StuId' limit 1";
			$resicr=fexecute($sqlicr);
            $dataicr=farray_fetch($resicr);
            extract($dataicr);
            $BrId=$ArrForBranch[$Branch];
            $Branch=trim($Branch);
            $CounterDupli=$ArrForCounterDupli[$EmId]; if(empty($CounterDupli)){ $CounterDupli=0;$ArrForCounterDupli[$EmId]=1;}
            
            $Counter=CountBlockUnBlock($sel_session,$sel_course,$CounterFor,$CounterDupli,$CgId,$EmId,$BrId);
			$Counter++;
            $SnYear=get_val("select SnYear from Sessions where SnNo='$BatchNo' limit 1","SnYear");
			$Year=substr($SnYear,7); 
            $paddedNum = sprintf("%03d", $Counter);
            if(PRN_DUAL_FORM=='1' or PRN_DUAL_FORM=='3')
            {
                $GetPRNO=get_val("SELECT RgNo FROM `icrregnforms` where  uniq_id='$m_uniq_id' and RgNo!='' order by FormNo desc limit 1","RgNo");
                if(!empty($GetPRNO))
                {
                    $prn=$GetPRNO;$Counter--;
                }
                else 
                {
                    $prn=$Year.$CgCode.$Branch.$paddedNum;
                    $ChkDupliPrn=get_val("select RgNo from icrregnforms WHERE RgNo='$prn' limit 1 ","RgNo");
                    if(!empty($ChkDupliPrn))
                    {
                        $UpdCounter="update counter set Counter='$Counter', CounterLock='0' where CSnNo='$sel_session'  and CounterFor='$CounterFor' and CounterLock='1' and CfCoId='$sel_course' and CgId='$CgId' and CfBrId='$BrId' and EmId='$EmId' limit 1";
                        $ResCounter=fexecute($UpdCounter);
                        new_alert('fa fa-close', 'WARNING', 'Duplicate PR Number Found.Please Try Again...!', 'Red', 'close','','','',$Element);     
                        exit();
                    }
                }
            }
            elseif(PRN_DUAL_FORM=='2')
            {
                $prn=$Year.$CgCode.$Branch.$paddedNum;
                $ChkDupliPrn=get_val("select RgNo from icrregnforms WHERE RgNo='$prn' limit 1 ","RgNo");
                if(!empty($ChkDupliPrn))
                {
                    $UpdCounter="update counter set Counter='$Counter', CounterLock='0' where CSnNo='$sel_session'  and CounterFor='$CounterFor' and CounterLock='1' and CfCoId='$sel_course' and CgId='$CgId' and CfBrId='$BrId' and EmId='$EmId' limit 1";
                    $ResCounter=fexecute($UpdCounter);
                    new_alert('fa fa-close', 'WARNING', 'Duplicate PR Number Found.Please Try Again...!', 'Red', 'close','','','',$Element);     
                    exit();
                }
            }

			$sql_prn="Update icrregnforms SET RgNo='$prn', CfProvPrnRmk='$remk', CfIsProv='$is_provi', CfEligiDate='$last_updated',CfEligiTrack='$CfElgTrack' where FormNo='$FormNo'  and uniq_id='$m_uniq_id'  and StuId='$StuId' limit 1";
			$res_prn=fexecute($sql_prn);
			if($res_prn and PARAM_CONFIG_MODE!="MUHS")
			{
				$ArrTbl=array("TabStuAcademic","TabStuAddress","TabStuBank","TabStuDocument","TabStuExtraInfo","TabStuGuardInfo","TabStuPersonal","TabStuProfSign","TabStuQualification","TabStuReservation");
				$ArrLimit=array("1","1","1","0","1","0","1","1","0","1");
				foreach($ArrTbl as $Index =>  $Tbl)
				{
					$LimitCondi=" ";
					if( $ArrLimit[$Index]=='1'){ $LimitCondi=" Limit 1";}
					$sqlUpd="Update $Tbl set StuRgNo='$prn' where StuUniqId='$m_uniq_id'  and StuId='$StuId' and StuStat='1' $LimitCondi";//
					$RessqlUpd=fexecute($sqlUpd);
				}
			}
			if($res_prn and STU_INTIMATE_PRN=='True')
			{
				$Message="Dear student ,You are eligible for enrolled  course and your PRN Number is $prn. From ".MSG_SENDER;
				TEXT_MSG($Mobile,$Message);
				$Subject="Confirmation of Enrollment";
            }
            $UpdCounter="update counter set Counter='$Counter', CounterLock='0' where CSnNo='$sel_session'  and CounterFor='$CounterFor' and CounterLock='1' and CfCoId='$sel_course' and CgId='$CgId' and CfBrId='$BrId' and EmId='$EmId' limit 1";
            $ResCounter=fexecute($UpdCounter);
		}
	}
	//solapur instance
    elseif(PARAM_CONFIG_MODE=="PAHSU")
	{
        $sel_course="-1";
        $UniversityId=get_val("select UnivBoardDisId from UnivBoardMaster where EntryStat='E' and UnivBoardIsHome='1' and UnivBoardStat='1' order by UnivBoardId desc limit 1","UnivBoardDisId");
        if(empty($UniversityId))
        {
            new_alert('fa fa-close', 'WARNING', 'Please Defined University Id...!', 'Red', 'close','','','',$Element);      exit();
        }
		$CounterDupli=get_val("select count(CId) as num  from counter where CSnNo='$sel_session' and CfCoId='$sel_course' and CounterFor='$CounterFor'  and EmId is null and CfBrId is null and CgId is null limit 1","num"); 
		$Counter=CountBlockUnBlock($sel_session,$sel_course,$CounterFor,$CounterDupli);
    
		foreach($Approve as $key => $FormNo)
		{
			$KeyForUniq=array_search($FormNo,$ArrFormNo);
			if(empty($is_provi)){  $is_provi="N"; }
			$m_uniq_id=$ArrUniqid[$KeyForUniq];
            $StuId=$ArrStuId[$KeyForUniq];
            $remk=$provi_rem[$KeyForUniq];
            $CfElgTrack=$CfEligiTrack.$remk."|";
			$Counter++;
			$sqlicr="SELECT StuId,Mobile,EMail,BatchNo FROM `icrregnforms` where  FormNo='$FormNo' and uniq_id='$m_uniq_id'  limit 1";//and StuId='$StuId'
			$resicr=fexecute($sqlicr);
			$dataicr=farray_fetch($resicr);
			$Mobile=$dataicr['Mobile'];
			$EMail=$dataicr['EMail'];
			$BatchNo=$dataicr['BatchNo'];
			$StuId=$dataicr['StuId'];
           
            $SnYear=get_val("select SnYear from Sessions where SnNo='$BatchNo' limit 1","SnYear");
			$Year=substr($SnYear,5); 
            $paddedNum = sprintf("%06d", $Counter);
            

            if(PRN_DUAL_FORM=='1' or PRN_DUAL_FORM=='3')
            {
                $GetPRNO=get_val("SELECT RgNo FROM `icrregnforms` where  uniq_id='$m_uniq_id' and RgNo!='' order by FormNo desc limit 1","RgNo");
                if(!empty($GetPRNO))
                {
                    $prn=$GetPRNO;$Counter--;
                }
                else 
                {
                    $prn=$Year.$UniversityId.$paddedNum;
                    $ChkDupliPrn=get_val("select RgNo from icrregnforms WHERE RgNo='$prn' limit 1 ","RgNo");
                    if(!empty($ChkDupliPrn))
                    {
                        $UpdCounter="update counter set Counter='$Counter', CounterLock='0' where CSnNo='$sel_session'  and CounterFor='$CounterFor' and CounterLock='1' and CfCoId='$sel_course'  and EmId is null and CfBrId is null and CgId is null limit 1";
                        $ResCounter=fexecute($UpdCounter);
                        new_alert('fa fa-close', 'WARNING', 'Duplicate PR Number Found.Please Try Again...!', 'Red', 'close','','','',$Element);     
                        exit();
                    }
                }
            }
            elseif(PRN_DUAL_FORM=='2')
            {
                $prn=$Year.$UniversityId.$paddedNum;
                $ChkDupliPrn=get_val("select RgNo from icrregnforms WHERE RgNo='$prn' limit 1 ","RgNo");
                if(!empty($ChkDupliPrn))
                {
                    $UpdCounter="update counter set Counter='$Counter', CounterLock='0' where CSnNo='$sel_session'  and CounterFor='$CounterFor' and CounterLock='1' and CfCoId='$sel_course'  and EmId is null and CfBrId is null and CgId is null limit 1";
                    $ResCounter=fexecute($UpdCounter);
                    new_alert('fa fa-close', 'WARNING', 'Duplicate PR Number Found.Please Try Again...!', 'Red', 'close','','','',$Element);     
                    exit();
                }
            }

			$sql_prn="Update icrregnforms SET RgNo='$prn', CfProvPrnRmk='$remk', CfIsProv='$is_provi', CfEligiDate='$last_updated',CfEligiTrack='$CfElgTrack' where FormNo='$FormNo'  and uniq_id='$m_uniq_id' limit 1";// and StuId='$StuId'
			$res_prn=fexecute($sql_prn);
			if($res_prn and PARAM_CONFIG_MODE!="MUHS")
			{
				$ArrTbl=array("TabStuAcademic","TabStuAddress","TabStuBank","TabStuDocument","TabStuExtraInfo","TabStuGuardInfo","TabStuPersonal","TabStuProfSign","TabStuQualification","TabStuReservation");
				$ArrLimit=array("1","1","1","0","1","0","1","1","0","1");
				foreach($ArrTbl as $Index =>  $Tbl)
				{
					$LimitCondi=" ";
					if( $ArrLimit[$Index]=='1'){ $LimitCondi=" Limit 1";}
					$sqlUpd="Update $Tbl set StuRgNo='$prn' where StuUniqId='$m_uniq_id'  and StuStat='1' $LimitCondi";// and StuId='$StuId'
					$RessqlUpd=fexecute($sqlUpd);
				}
			}
			if($res_prn and STU_INTIMATE_PRN=='True')
			{
				$Message="Dear student ,You are eligible for enrolled  course and your PRN Number is $prn. From ".MSG_SENDER;
				TEXT_MSG($Mobile,$Message);
				$Subject="Confirmation of Enrollment";
			}
		}
	}
	else
	{
		$CounterDupli=get_val("select count(CId) as num  from counter where CSnNo='$sel_session' and CfCoId='$sel_course' and CounterFor='$CounterFor'  and EmId is null and CfBrId is null and CgId is null limit 1","num"); 
		$Counter=CountBlockUnBlock($sel_session,$sel_course,$CounterFor,$CounterDupli);
    
		foreach($Approve as $key => $FormNo)
		{
			$KeyForUniq=array_search($FormNo,$ArrFormNo);
			if(empty($is_provi)){  $is_provi="N"; }
			$m_uniq_id=$ArrUniqid[$KeyForUniq];
            $StuId=$ArrStuId[$KeyForUniq];
            $remk=$provi_rem[$KeyForUniq];
            $CfElgTrack=$CfEligiTrack.$remk."|";
			$Counter++;
			$sqlicr="SELECT StuId,CoCode,CfAdmiDate,Mobile,EMail,BatchNo FROM `icrregnforms` where  FormNo='$FormNo' and uniq_id='$m_uniq_id' limit 1";
			$resicr=fexecute($sqlicr);
			$dataicr=farray_fetch($resicr);
			$CoCode=$dataicr['CoCode'];
			$Mobile=$dataicr['Mobile'];
			$EMail=$dataicr['EMail'];
			$BatchNo=$dataicr['BatchNo'];
			$StuId=$dataicr['StuId'];
        
            $SnYear=get_val("select SnYear from Sessions where SnNo='$BatchNo' limit 1","SnYear");
            $CfAdmiDate=substr($SnYear,0,-5);
            $paddedNum = sprintf("%04d", $Counter);
            $PgArr=array('3','4');
        
            if(PRN_DUAL_FORM=='1' or PRN_DUAL_FORM=='3')
            {
                $GetPRNO=get_val("SELECT RgNo FROM `icrregnforms` where  uniq_id='$m_uniq_id' and RgNo!='' order by FormNo desc limit 1","RgNo");
                if(!empty($GetPRNO))
                {
                    $prn=$GetPRNO;$Counter--;
                }
                else 
                {
                    $prn=$CoCode.$CfAdmiDate.$paddedNum;
                    $ChkDupliPrn=get_val("select RgNo from icrregnforms WHERE RgNo='$prn' limit 1 ","RgNo");
                    if(!empty($ChkDupliPrn))
                    {
                        $UpdCounter="update counter set Counter='$Counter', CounterLock='0' where CSnNo='$sel_session'  and CounterFor='$CounterFor' and CounterLock='1' and CfCoId='$sel_course'  and EmId is null and CfBrId is null and CgId is null limit 1";
                        $ResCounter=fexecute($UpdCounter);
                        new_alert('fa fa-close', 'WARNING', 'Duplicate PR Number Found.Please Try Again...!', 'Red', 'close','','','',$Element);     
                        exit();
                    }
                }
            }
            elseif(PRN_DUAL_FORM=='2')
            {
                $prn=$CoCode.$CfAdmiDate.$paddedNum;
                $ChkDupliPrn=get_val("select RgNo from icrregnforms WHERE RgNo='$prn' limit 1 ","RgNo");
                if(!empty($ChkDupliPrn))
                {
                    $UpdCounter="update counter set Counter='$Counter', CounterLock='0' where CSnNo='$sel_session'  and CounterFor='$CounterFor' and CounterLock='1' and CfCoId='$sel_course' and EmId is null and CfBrId is null and CgId is null limit 1";
                    $ResCounter=fexecute($UpdCounter);
                    new_alert('fa fa-close', 'WARNING', 'Duplicate PR Number Found.Please Try Again...!', 'Red', 'close','','','',$Element);     
                    exit();
                }
            }

			$sql_prn="Update icrregnforms SET RgNo='$prn', CfProvPrnRmk='$remk', CfIsProv='$is_provi', CfEligiDate='$last_updated',CfEligiTrack='$CfElgTrack' where FormNo='$FormNo'  and uniq_id='$m_uniq_id' limit 1";
			$res_prn=fexecute($sql_prn);
			if($res_prn and PARAM_CONFIG_MODE!="MUHS")
			{
				$ArrTbl=array("TabStuAcademic","TabStuAddress","TabStuBank","TabStuDocument","TabStuExtraInfo","TabStuGuardInfo","TabStuPersonal","TabStuProfSign","TabStuQualification","TabStuReservation");
				$ArrLimit=array("1","1","1","0","1","0","1","1","0","1");
				foreach($ArrTbl as $Index =>  $Tbl)
				{
					$LimitCondi=" ";
					if( $ArrLimit[$Index]=='1'){ $LimitCondi=" Limit 1";}
					$sqlUpd="Update $Tbl set StuRgNo='$prn' where StuUniqId='$m_uniq_id' and StuId='$StuId'  and StuStat='1' $LimitCondi";
					$RessqlUpd=fexecute($sqlUpd);
				}
			}
			if($res_prn and STU_INTIMATE_PRN=='True')
			{
				$Message="Dear student ,You are eligible for enrolled  course and your PRN Number is $prn. From ".MSG_SENDER;
				TEXT_MSG($Mobile,$Message);
				$Subject="Confirmation of Enrollment";
			}
		}
	}
    if(PARAM_CONFIG_MODE!='MUHS' and PARAM_CONFIG_MODE!='SSUHS')
    {
        $ExtraCondi=" and EmId is null and CfBrId is null and CgId is null";
    }
    else{
        $ExtraCondi="";
    }
    $UpdCounter="update counter set Counter='$Counter', CounterLock='0' where CSnNo='$sel_session'  and CounterFor='$CounterFor' and CounterLock='1' and CfCoId='$sel_course' $ExtraCondi   limit 1";//
    $ResCounter=fexecute($UpdCounter);
    $returnarray=array($ResCounter);
    return $returnarray;
}

function CountBlockUnBlock($sel_session,$sel_course,$VarCounterFor,$CounterDupli,$CgId,$EmId,$BrId)
{
    if($CounterDupli=='0' )
    {
        $EmRgNoCnt=get_val("SELECT EmRgNoCnt FROM `Exams` WHERE `EmId` = '$EmId'  and EntryStat='1' limit 1","EmRgNoCnt");
        if($EmRgNoCnt!='0'){$EmRgNoCnt--;}
        $Sqlcounter="INSERT INTO `counter` (`CSnNo`, `CfCoId`, `CounterFor`, `Counter`, `CounterLock`,`CgId`,`EmId`,`CfBrId`) VALUES ('$sel_session', '$sel_course', '$VarCounterFor', '$EmRgNoCnt', '0','$CgId','$EmId','$BrId')";
        $resSqlcounter=fexecute($Sqlcounter); 
    } 
    $k='5';
    $WhereCondi='';
    if(PARAM_CONFIG_MODE!='MUHS' and PARAM_CONFIG_MODE!='SSUHS')
    {
        if(!empty($CgId))
        {
            $WhereCondi=$WhereCondi." and CgId='$CgId' ";
        }
        else
        {
            $WhereCondi=$WhereCondi." and CgId is null ";
        }
        if(!empty($EmId) )
        {
            $WhereCondi=$WhereCondi."  and EmId='$EmId'";
        }
        else
        {
            $WhereCondi=$WhereCondi." and EmId is null ";
        }
        if(!empty($BrId) )
        {
            $WhereCondi=$WhereCondi."  and CfBrId='$BrId'";
        }
        else
        {
            $WhereCondi=$WhereCondi." and CfBrId is null ";
        }
    }
   

    for($i=0;$i<$k;$i++)
    {
        $SqlPrnCount="select Counter, CId, CounterLock from counter where CounterFor='$VarCounterFor' and CSnNo='$sel_session' and CfCoId='$sel_course' $WhereCondi limit 1";
        $ResPrnCount=fexecute($SqlPrnCount);
        $DataPrnCount=farray_fetch($ResPrnCount);
        extract($DataPrnCount);
        if($CounterLock=='1')
        {
            $k=$k+1;
        }
        else 
        {
            $k=0;
        }
    }

    if($CounterLock=='0')
    {
       $UpdCounter="update counter set CounterLock='1' where CSnNo='$sel_session' and CounterFor='$VarCounterFor' and CounterLock='0' and CfCoId='$sel_course' $WhereCondi limit 1";
        $ResCounter=fexecute($UpdCounter);
       if($ResCounter)
        {
            return $Counter;
        }

    }
}

function FunCuttoffDate($m_sel_session,$m_sel_course,$LevelId,$CfCgType,$CgId)
{
    $CutOffDate=get_val("Select CutoffDate from CtCutoffDate where SnNo='$m_sel_session' and CoId='$m_sel_course' and CTypeId='0' and CfCgId='0' and LevelId='$LevelId'  and CutoffDate >= cast(now() as date) ORDER BY `CutOffDateType`  asc limit 1","CutoffDate");
    $CutOffDate = date("d-m-Y", strtotime($CutOffDate));

    //college type level cut off date
    $ClgTypCutOffDate=get_val("Select CutoffDate from CtCutoffDate where SnNo='$m_sel_session' and CoId='$m_sel_course'  and CTypeId='$CfCgType' and CfCgId='0' and LevelId='$LevelId'  and CutoffDate >= cast(now() as date) ORDER BY `CutOffDateType`  asc limit 1","CutoffDate");
    if($ClgTypCutOffDate!='')
    {
         $CutOffDate = date("d-m-Y", strtotime($ClgTypCutOffDate));
    }

    //college level cut off date
    $ClgCutOffDate=get_val("Select CutoffDate from CtCutoffDate where SnNo='$m_sel_session' and CoId='$m_sel_course'  and CTypeId='$CfCgType' and CfCgId='$CgId' and LevelId='$LevelId'  and CutoffDate >= cast(now() as date) ORDER BY `CutOffDateType`  asc limit 1","CutoffDate");
    if($ClgCutOffDate!='')
    {
         $CutOffDate = date("d-m-Y", strtotime($ClgCutOffDate));
    }
    return $CutOffDate;
}

function GetListOfCtTempPassedExm($ExmRand,$mode)
{?>
    
        <table class="table responsive" style="font-size: 12px;" width="100%">
            <?
            if($mode=='add')
            {
                $tbl ='CtTempPassedExm';
            }
            else
            {
                $tbl ='CtPassedExm';
            }
            $SqlList="select * from ".$tbl." where ExmRand='$ExmRand'";
            $reslist=fexecute($SqlList);
            $chkcount=mysqli_num_rows($reslist);
            if($chkcount > 0 )
            {?>
                <tr style="font-weight: bold;">
                    <td  width="12%">Examination Passed</td>
                    <td>Name of Univesity/Board/Council</td>
                    <td>Year of Passing</td>
                    <td>Exam Roll No</td>
                    <td width="15%">Division/Class</td>
                    <td>Name of School/College</td>
                    <? if($mode=='add'){?><td>Action</td><? }?>
                </tr><?
            }
            while($row=farray_fetch($reslist))
            {
                extract($row);
                $passed_exm = get_val("select PassExm from CtPassExm where PassEId=$PassEId","PassExm");
                ?>
                <tr>
                    <td class="tdcls"><? echo $passed_exm; ?></td>
                    <td class="tdcls"><? echo $ExmUnivName; ?></td>
                    <td class="tdcls"><? if(empty($ExmPassYr)){echo "NA";}else{echo date("d/m/Y", strtotime($ExmPassYr));}?></td>
                    <td class="tdcls"><? if(empty($ExmRNo)){echo "NA";}else{echo $ExmRNo;} ?></td>
                    <td class="tdcls"><? echo $ExmDiv; ?></td>
                    <td class="tdcls"><? echo $ExmClg; ?></td>
                    <? if($mode=='add' ){?>
                    <td class="tdcls">
                        <!-- <a onclick='ajax_combo3("stud_reg_formAjax.php","#stu_app","#store","",".body_overlay","DeletePassExam","<? //echo $id;?>")'>
                            <i class="fa fa-trash" aria-hidden="true" style="color:#DC143C;font-size:15px;"></i>
                        </a> -->
                         <a onclick='del_conf_det("<? echo $id;?>")'>
                            <i class="fa fa-trash" aria-hidden="true" style="color:#DC143C;font-size:15px;"></i>
                        </a> 
                    </td>
                    <? }?>
                </tr><?
            }?>
        </table>
<?}

function Sel_ActiveInActiveStatus($name)
{?>
    <label>Status </label><font style="color: red;">*</font><?
    sel_property($name,"select CdId,CdDesc from " . TABLE_CODES . " WHERE CdType='AIAS' order by CdSeq",'CdId','CdDesc',$name,'','0','','form-control input-sm','');
}


function GetAsignDocCondi($SnNo,$CoId,$LevelId)
{
    $GetSnSrNo=GetSnSrNo($SnNo);
    /////check on individual course
    $GetAsignSnNo=get_val("select SnNo  from CtAsignDoc where SnSrNo='$GetSnSrNo' and SnNo='$SnNo' and CoId='$CoId' and LevelId='0' limit 1","SnNo");
    
    if(empty($GetAsignSnNo))
    { 
        /////IF DOUMENT NOT ASSIGN ON INDIVIDUAL COURSE LEVEL THEN check on course level
        $GetAsignSnNo=get_val("select SnNo from CtAsignDoc where SnSrNo='$GetSnSrNo' and SnNo='$SnNo' and CoId='0' and LevelId='$LevelId' limit 1","SnNo");
        if(empty($GetAsignSnNo))
        { 
            /////IF DOCUMENTS NOT ASSIGN FOR CURRENT SESSION THEN GET THE PREVIOUS SESSION ID on individual course level CONDITION
            $PrevSnNo=get_val("select SnNo from CtAsignDoc where SnSrNo < '$GetSnSrNo' and  CoId='$CoId'  and LevelId='0' order by Id desc limit 1","SnNo");
            ///IF DOUMENTS NOT ASSIGN on individual course level CONDITION (PREVIOUS SESSION) THEN CHECK FOR COURSE LEVEL
            if(empty($PrevSnNo))
            { 
               $GetPrevSnNo=get_val("select SnNo from CtAsignDoc where SnSrNo < '$GetSnSrNo' and  CoId='0' and  LevelId='$LevelId' order by Id desc limit 1","SnNo");
               if(empty($GetPrevSnNo))
               {
                   // alert_fail("DocMaster.php", "Please Assign Documents  ...!");
                    $DocCondi='0';
               }
               else////// ///condition of course level WHERE SESSION=previous session
               { 
                    $GetPrevSnSrNo=GetSnSrNo($PrevSnNo);
                    $DocCondi="SnSrNo='$GetPrevSnSrNo' and SnNo='$PrevSnNo' and CoId='$CoId' and LevelId='0'";
                }
            }
            else////// ///condition of individual course level WHERE SESSION=previous session
            {
                $GetPrevSnSrNo=GetSnSrNo($PrevSnNo);
                $DocCondi="SnSrNo='$GetPrevSnSrNo' and SnNo='$PrevSnNo' and CoId='$CoId' and LevelId='0'";
            }
        }
       

        if(!empty($GetAsignSnNo)) ///condition of course level WHERE SESSION=currenT session
        { 
            $DocCondi="SnSrNo='$GetSnSrNo' and SnNo='$SnNo' and CoId='0' and LevelId='$LevelId'";
        }
    }
    else // condition of individual course level WHERE SESSION=currenT session
    {
         $DocCondi="SnSrNo ='$GetSnSrNo' and SnNo='$SnNo' and CoId='$CoId' and LevelId='0'"; 
    }
   
    return $DocCondi;
}

function ChkIntakeLevel($CgCode,$sel_session,$m_sel_course,$sel_branch)
{ 
    $Intake=get_val("select Intake from ".TABLE_COCOLLEGES ." where SnNo='$sel_session' and CCgCode='$CgCode' and CfCoId='$m_sel_course' and CfBrId='$sel_branch' and EntryStat='1' order by id desc limit 1","Intake");
    if(empty($Intake))
    {
       
       $Intake=get_val("select Intake from ".TABLE_COCOLLEGES ." where SnNo='$sel_session' and CCgCode='$CgCode' and CfCoId='$m_sel_course' and CfBrId='0'   and EntryStat='1' order by id desc limit 1","Intake");
       if(empty($Intake))
       {
          // alert_fail("stu_enrollement.php", "Please Assign Intake Capacity ...!");
            //exit();
       }
    }
    return $Intake;
}

///insert into CtStudQual Table
function GetInsCtStudQual($FormNo,$UniqId,$Arrvalue,$mode,$LevelId)
{
    $php_array=array('#QualiExam','#Sel_CoId','#QualiInternCompDt','#QualiRgNo','#UnivName','#PassingDt','#QualiYer','#PassMks','#PassPerc');
    $chk_dupli=get_val("select count(*) as num from CtStudQual where LevelId='$Arrvalue[1]' and CfCoId='$Arrvalue[2]' and UniqId='$UniqId' and FormNo='$FormNo'","num");//22-09-2019
    if($chk_dupli > '0')
    {
        new_alert('fa fa-warning','WARNING',"Duplicate Entry Found in Qualification Details...!", 'Red', 'close','','','',$Element);
        Valuesflush($php_array);
        GetListOfCtStudQual($FormNo,$UniqId,$mode,$LevelId); exit();
    }
   
    $values="'".implode("','",$Arrvalue)."'";
    $sql="INSERT INTO `CtStudQual`( `LevelId`, `CfCoId`, `QualCompDt`, `QualUniv`, `QualPassYr`, `QualRgNo`, `UniqId`, `FormNo`, `EntryTime`, `QualiMarks`, `QualiPerc`) VALUES ($values)";
    $res=fexecute($sql);
    if($res)
    {
        new_alert('fa fa-check','WARNING',"Qualification Details Added Sucessfully,Please Click on Save Button To Save The Form ", 'Green', 'close','','','',$Element);
        Valuesflush($php_array);
        GetListOfCtStudQual($FormNo,$UniqId,$mode,$LevelId); exit(); 
    }
    else
    {
        new_alert('fa fa-check','WARNING',"Unable to add Qualification Details", 'Green', 'close','','','',$Element);exit();
    }
}

function GetUpdStuData($values,$UniqId,$FormNo)
{
    
    $values1=array("BatchNo","CfSnSrNo","Batch","RgNo","Cate","CoCode","Branch","Title","Name","Father","Mother","Sex","BirthDate","Caste","Nation","Country","Medium","Addr1","Addr2","Addr3","Place","Pin","Addr1P","Addr2P","Addr3P","PlaceP","PinP","EmId","Sub","ExamSkip","ProcFlag","Reli","Elgb","UID","LandLine","Aadhar","PhyHand","Marital","ProfImg","SignImg","stage1","stage2","stage3","stage4","user_id","app_date","CfVoterId","CfQuotaId","CfDomicile","CfState","CfAdmiDate","CfAdmiCate","CfCetType","CfCetMk","CfCetPer","CfLastName","CfFnameMar","CfMnameMar","CfLnameMar","CfMotherMar","CfUrduMk","CfEngliMk","CfPhyMk","CfChemMk","CfBioMk","CfPcbMk","CfRegElgFee","CfFcId","CfCoId","CfApprovStat","CfIsProv","CfEligiDate","CfProvPrnRmk","CfSpclRes","CfOthRes","CfOrgDonate","CfBoardName","CfCastCert","CfCastVal","CfCrmLayr","CfOthDetails","CfAdmForm","CfJoinDate","BirthPlace","StCouncilDate","CntCouncilDate","NeetYop","InSrvcQuota","BondStud","BondDt","SubCatId","InSrvcQuotaTyp","CfCrmLayrDate","ISNRI","FullName");

    foreach ($values as $key => $val) 
    {
        $i[]=$values1[$key]."='".$val."'";
    }
    $updString=implode(',', $i);
   
    $sqlUpd="Update icrregnforms set $updString where FormNo='$FormNo' and uniq_id='$UniqId' limit 1";
    $sql_res=fexecute($sqlUpd);
    return $sql_res;
}

function GetValidationMsg($ElemForvalid,$MsgForvalid,$callfunction)
{
   foreach ($ElemForvalid as $key => $Element) 
   {
        if($Element=='')
        { 
           new_alert('fa fa-warning','WARNING',$MsgForvalid[$key], 'Red', 'close','','','',$Element);
           exit();
        }
   }
  
}

function GetListOfCtStudQual($FormNo,$UniqId,$mode,$FacultyLevelId,$HodLogin)
{ 
    $HodLogin=$_SESSION['hroleid'];
    //$stage1=get_val("select stage1 from icrregnforms where uniq_id='$UniqId' and FormNo='$FormNo'","stage1");
    $CfApprovStat=get_val("select CfApprovStat from icrregnforms where uniq_id='$UniqId' and FormNo='$FormNo' limit 1","CfApprovStat");
    $ApproveStatusArr=array("N","");
    $chk_dupliDisablefields=get_val("select count(*) as num from CtStudQual where UniqId='$UniqId' and FormNo='$FormNo'","num");
    if($chk_dupliDisablefields > '0')
    {?>
        <script type="text/javascript">$('.disb').attr('readonly',true);$('#DegFromMuhs').attr('disabled',true);$('#AquiredColg').attr('disabled',true);</script><?
    }
    else{?>
        <script type="text/javascript">$('.disb').attr('readonly',false);$('#DegFromMuhs').attr('disabled',false);$('#AquiredColg').attr('disabled',false);</script><?
    }    

    ?>
   <div class="col-md-12 form-group">
    <table class="table responsive" style="font-size: 12px;" width="100%">
        <?
        $SqlList="select * from CtStudQual where UniqId='$UniqId' and FormNo='$FormNo' and FormNo!='0'";
        $reslist=fexecute($SqlList);
        $chkcount=mysqli_num_rows($reslist);
        if($chkcount > 0 )
        {?>
            <tr style="font-weight: bold;">
                <td> Examination </td>
                <td>Subject / Course </td>
                <? if($FacultyLevelId!='2'){?><td>Internship Completion Date </td><? }?>
                <? if($FacultyLevelId!='8'){?><td>Registration No</td><? }?>
                <td>Name Of the University/Board </td>
                <td>Month & Year of Passing </td>
                <? 
                if($FacultyLevelId=='2')
                {?>
                    <td>Grand Total</td>
                    <td>Percentage</td><?
                }
                //if(($mode=='add' or $mode=='edit') and $stage1!='yes')
                if(($mode=='edit' and in_array($CfApprovStat,$ApproveStatusArr)) or ($mode=='FacEdit') or !empty($HodLogin))
                    {?><td>Action</td><? }?>
            </tr><?
        }
        while($row=farray_fetch($reslist))
        {
            extract($row);
            $ExamiName=get_val("SELECT FcDesc FROM `Faculty` where CfFacId='$LevelId' limit 1","FcDesc");
            if(empty($ExamiName))
            {
               $ExamiName=get_val("SELECT LevelName FROM `CtCourseLevel` where LevelId='$LevelId' and LevelId<'0' limit 1","LevelName"); 
            }
            $CoName=get_val("SELECT  CoName FROM `Courses` where CfCoId='$CfCoId' limit 1","CoName");
            if(empty($CoName)){ $CoName="NA";}
            $QualCompDt = date("d-m-Y", strtotime($QualCompDt));
           
            if (strpos($QualPassYr, '|') !== false) 
            {
                $ExploArr=array_filter(explode("|", $QualPassYr));
                $CdCode=$ExploArr[1];
                $QualPassYr=get_val("SELECT CdDesc FROM `codes` WHERE `CdType` ='SN' and CdCode='$CdCode' limit 1","CdDesc"); 
                    $QualPassYr=$QualPassYr." (".$ExploArr[2]. " )";
            } ?>
            <tr>
                <td style="padding-top: 3px!important;padding-bottom: 3px!important;"><? echo $ExamiName; ?></td>
                <td style="padding-top: 3px!important;padding-bottom: 3px!important;"><? echo $CoName; ?></td>
                <? if($FacultyLevelId!='2')
                {?>
                    <td style="padding-top: 3px!important;padding-bottom: 3px!important;"><? if(empty($QualCompDt) or $QualCompDt=='01-01-1970' or $QualCompDt=='30-11--0001'){echo "NA";}else{echo $QualCompDt;}?></td><?
                } 
                if($FacultyLevelId!='8')
                {?> 
                    <td style="padding-top: 3px!important;padding-bottom: 3px!important;"><? if(empty($QualRgNo)){echo "NA";}else{echo $QualRgNo;}?></td><? 
                }?>
                <td style="padding-top: 3px!important;padding-bottom: 3px!important;"><? echo $QualUniv; ?></td>
                <td style="padding-top: 3px!important;padding-bottom: 3px!important;"><? if(empty($QualPassYr)){echo "NA";}else{echo $QualPassYr;}?></td>
                <? 
                if($FacultyLevelId=='2')
                {?>
                    <td><? echo $QualiMarks; ?></td>
                    <td><? echo $QualiPerc; ?></td>
                <? 
                }
                //if((($mode=='add' or $mode=='edit') and $stage1!='yes') or ( $mode=='FacEdit' and $stage2!='yes' ))
                
                if(($mode=='edit' and in_array($CfApprovStat,$ApproveStatusArr)) or ($mode=='FacEdit') or !empty($HodLogin))
                {?>
                    <td class="tdcls"><? ?><a onclick='return checkDelete("<? echo $QualId;?>")'><i class="fa fa-trash" aria-hidden="true" style="color:#DC143C;font-size:15px;"></i></a><? ?></td><? 
                }?>
            </tr><?
        }?>
    </table></div> <?  
}

//to get masterid
function GetMasterId($MasterName,$ChildId)
{
    if($MasterName=='CtSuperFaculty')
    {
        $TableName="Faculty";
        $FrmColName="CfFacId";
        $GetColName="SFacId";
    }
    elseif($MasterName=='Faculty')
    {
        $TableName="Courses";
        $FrmColName="CfCoId";
        $GetColName="CfFcId";
    }
    elseif($MasterName=='Courses')
    {
        $TableName="branch";
        $FrmColName="CfBrId";
        $GetColName="CfCoId";
    }
    elseif($MasterName=='branch')
    {
        $TableName="Exams";
        $FrmColName="EmId";
        $GetColName="CfBrId";
    }
    elseif($MasterName=='Exams')
    {
        $TableName="ExamSub";
        $FrmColName="EsId";
        $GetColName="EsEmId";
    }
    
    $MasterName=get_val("select $GetColName from $TableName where $FrmColName='$ChildId' limit 1","$GetColName");
    return $MasterName;
}

//to get mastername
function GetMasterName($MasterName,$MasterId,$MasterId2)
{
    if($MasterName=='CtSuperFaculty')
    {
        $GetColName="SFacName";
        $FrmColName="SFacId";
    }
    elseif($MasterName=='Faculty')
    {
        $GetColName="FcDesc";
        $FrmColName="CfFacId";
    }
    elseif($MasterName=='Courses')
    {
        $GetColName="CoName";
        $FrmColName="CfCoId";
    }
    elseif($MasterName=='CoursesYear')
    {
        $GetColName="CoYearName";
        $FrmColName="CoYearSrNo";
        $FrmColName2="CoId";
    }
    elseif($MasterName=='branch')
    {
        $GetColName="concat(branch_name,' - Pattern : ',pattern_name)";
        $FrmColName="CfBrId";
    }
    elseif($MasterName=='Exams')
    {
        $GetColName="EmName";
        $FrmColName="EmId";
    }
    elseif($MasterName=='ExamSub')
    {
        $GetColName="EsName";
        $FrmColName="EsId";
    }
	elseif($MasterName=='Colleges')
    {
        $GetColName="CgName";
        $FrmColName="CgId";
    }
	elseif($MasterName=='CtCourseLevel')
    {
        $GetColName="LevelDesc";
        $FrmColName="LevelId";
    }
    elseif($MasterName=='CtDeptMaster')
	{
		$GetColName="DeptName";
        $FrmColName="DeptId";
	}
    elseif ($MasterName=='CtCoType') 
    {
        $GetColName="CoType";
        $FrmColName="CTypeId";  
    }
	elseif ($MasterName=='LanguageMaster') 
    {
        $GetColName="LangName";
        $FrmColName="LangId";  
    }

    $SecondCondition="";
    if($FrmColName2!='' and $MasterId2!=''){
        $SecondCondition=" and $FrmColName2='$MasterId2'";
    }

	$SqlFeesTbl="select $GetColName as Data from $MasterName where $FrmColName='$MasterId' $SecondCondition limit 1";
	$ResFeesTbl=fexecute($SqlFeesTbl);
	$GetFeesTbl=farray_fetch($ResFeesTbl);
	extract($GetFeesTbl);
	return $Data;
}

//to get exam schedule
function GetShId($SnNo,$ExmId,$EmId)
{
    $ShId=get_val("select ShId from Schedules where ShSnNo='$SnNo' and ShExmId='$ExmId' and ShEmId='$EmId' limit 1","ShId");
    return $ShId;
}

//to update the exam schedule
function ExamSession($SnNo,$ExmId,$EmId,$WrkFlwId,$ExmSrNo,$ExamType)
{
    $ShId=GetShId($SnNo,$ExmId,$EmId);
    if($ShId=='' and $WrkFlwId=='1')
    {
        $InsExmSession="insert into `Schedules` (`ShId`, `ShSnNo`, `ShExmId`, `ExmSrNo`, `ShEmId`, `ShStatus`, `ShSpFlag`) VALUES ('', '$SnNo', '$ExmId', '$ExmSrNo', '$EmId', '$WrkFlwId','$ExamType')";
        $ResExmSession=fexecute($InsExmSession);
        return true;
    }
    elseif($ShId!='')
    {
        $UpdExmSession="update Schedules set ShStatus='$WrkFlwId' where ShId='$ShId'";
        $ResExmSession=fexecute($UpdExmSession);
        return true;
    }
    else {
        return false;
    }
}

//function to get EsId under the EmId
function GetEsId($EmId,$Format)
{
    $SqlEsId="select EsId from ExamSub where EsEmId='$EmId' and EsType='S' and EntryStat='1' order by EsId";
    $ResEsId=fexecute($SqlEsId);
    while($DataEsId=farray_fetch($ResEsId))
    {
        extract($DataEsId);
        $EsIdS[]=$EsId;
    }
    
    if($Format=='')
    {
        return $EsIdS;
    }
    elseif($Format!='') {
        return $PipeSeprt=$Format.implode($Format,$EsIdS).$Format;
    }
}

//function to get PartId(Internal / External) under EsId
function GetPartId($EmId,$EsId,$PartType,$Format)
{
    if($EsId=='')
    {
        $EsIdArr=GetEsId($EmId,'');
    }
    else {
        $EsIdArr[]=$EsId;
    }
    
    foreach($EsIdArr as $SingleEsId)
    {
        $SqlEsId="select EsId, EsMaxMarks from ExamSub where EsEmId='$EmId' and EsType='E' and EsParent='$SingleEsId' and EsThPr='$PartType' and EntryStat='1' limit 1";
        $ResEsId=fexecute($SqlEsId);
        $DataEsId=farray_fetch($ResEsId);
        extract($DataEsId);
        $SetOfData=array("EsId"=>$SingleEsId, "PartId"=>$EsId, "EsMaxMarks"=>$EsMaxMarks);
        $PartData[]=$SetOfData;
    }
    return $PartData;
}

//Function To Get Key And Insert Of Marks Entry Master...
function GetInsStuMarksParentId($SnNo, $ExmId, $EmId, $EsId, $ChildEsId, $ChildSeq, $Mode, $EsMaxMarks)
{
    $SnSrNo=GetSnSrNo($SnNo);
    $ExmSrNo=GetExmSrNo($ExmId);
    if($Mode!='1')
    {
        $ChkDuplicate=get_val("select MarksId from CtStuMarkMaster where SnNo='$SnNo' and SnSrNo='$SnSrNo' and ExmId='$ExmId' and ExmSrNo='$ExmSrNo' and EmId='$EmId' and EsId='$EsId' and ChildEsId='$ChildEsId' limit 1","MarksId");
        if($ChkDuplicate=="")
        {
            $InsCtStuMarkMaster="insert into CtStuMarkMaster (`SnNo`, `SnSrNo`, `ExmId`, `ExmSrNo`, `EmId`, `EsId`, `ChildEsId`, `MaxMarks`) values ('$SnNo','$SnSrNo','$ExmId','$ExmSrNo','$EmId','$EsId','$ChildEsId', '$EsMaxMarks')";
            $ResCtStuMarkMaster=fexecute($InsCtStuMarkMaster);
        }
    }
    $MarksId=get_val("select MarksId from CtStuMarkMaster where SnSrNo='$SnSrNo' and ExmSrNo='$ExmSrNo' and EmId='$EmId' and EsId='$EsId' and ChildEsId='$ChildEsId' order by MarksId desc limit 1","MarksId");
    return $MarksId;
}

//To Get The Sequence Of Childs EsId In A String...
function GetChildEsId($EndOfSeq, $Seperator)
{
    $EndOfSeqa=$EndOfSeq;
    $Seperatora=$Seperator;

    $ArrToAvoidQuery=$_SESSION['ArrToAvoidQuery'];
    if($ArrToAvoidQuery[$EndOfSeqa."#".$Seperatora]=='')
    {
        if($Seperator==''){ $Seperator='|'; }
        $ChildEsId=$Seperator.$EndOfSeq .$Seperator;
        $Inside=0;
        $EsType=get_val("select EsType from ExamSub where EsId='$EndOfSeq' limit 1","EsType");
        if($EsType!='')
        {
            while($EsType!="S")
            {
                $ParentId=get_val("select EsParent from ExamSub where EsId='$EndOfSeq' limit 1","EsParent");
                $ChildEsId=$Seperator.$ParentId."".$ChildEsId;
                $EndOfSeq=$ParentId;
                $EsType=get_val("select EsType from ExamSub where EsId='$EndOfSeq' limit 1","EsType");
                $Inside=1;
            }
        }
        $ArrToAvoidQuery[$EndOfSeqa."#".$Seperatora]=$ChildEsId;
        $_SESSION['ArrToAvoidQuery']=$ArrToAvoidQuery;
    }
    else
    {
        $ChildEsId=$ArrToAvoidQuery[$EndOfSeq."#".$Seperator];
    }
    
    return $ChildEsId;
}

//to get the eligibility id of CtStuCondElgMaster table
function GetInsStudCndElgParent($WrkFlwId, $SnNo, $ExmId, $EmId, $Mode)
{
    $GetElgId=get_val("select ElgId from CtStuCondElgMaster where WrkFlwId='$WrkFlwId' and ExmId='$ExmId' and EmId='$EmId' limit 1","ElgId");
    if($Mode!='1' and $GetElgId=='')
    {
        $SqlInsParent="insert into CtStuCondElgMaster (`ElgId`, `WrkFlwId`, `SnNo`, `ExmId`, `EmId`) VALUES ('', '$WrkFlwId', '$SnNo', '$ExmId', '$EmId')";
        $ResInsParent=fexecute($SqlInsParent);
        $GetElgId=get_val("select ElgId from CtStuCondElgMaster where WrkFlwId='$WrkFlwId' and ExmId='$ExmId' and EmId='$EmId' limit 1","ElgId");
    }
    return $GetElgId;
}

function InsStudCndElgChild($ElgId, $CondId, $CondEmId, $CgId, $AfId, $EfId, $RgNo, $ElgStat, $Extra1)
{
    $SqlInsert="insert into CtStuCondElgEntry (`ElgId`, `CondId`, `CondEmId`, `CgId`, `AfId`, `EfId`, `RgNo`, `ElgStat`, `Extra1`) values ('$ElgId', '$CondId', '$CondEmId', '$CgId', '$AfId', '$EfId', '$RgNo', '$ElgStat', '$Extra1')";
    $ResInsert=fexecute($SqlInsert);
    return $ResInsert;
}

//function to get array of ESTHPR
function GetThPrArray($CritLevel)
{
	if($CritLevel=="")
	{
		$Array=['TH','PR'];
		return $Array;
	}
	elseif($CritLevel=="2" or $CritLevel=="5" or $CritLevel=="6")
	{
		$Array=['SUB'];
		return $Array;
	}
    elseif($CritLevel=="3" or $CritLevel=="4" or $CritLevel=="7")
	{
		$Array=['TH','PR'];
		return $Array;
	}
}

//to get the list of various eligibility conditions assigned to respective workflow
function GetElgCondList($ExmId,$EmId,$WrkFlwId)
{
    $ExmSrNo=GetExmSrNo($ExmId);
    $GetRecentExmSrNo=get_val("select ExmSrNo from CtExmElgMaster where ExmSrNo<='$ExmSrNo' and EmId='$EmId' and WrkFlwId='$WrkFlwId' and EntryStat='1' order by Id desc limit 1","ExmSrNo");
    $SqlElgCond="select CondId, EmId, EmSrNo, CondEmId, CondEmSrNo from CtExmElgMaster where ExmSrNo='$GetRecentExmSrNo' and EmId='$EmId' and WrkFlwId='$WrkFlwId' and EntryStat='1'";
    $ResElgCond=fexecute($SqlElgCond);
    while($DataElgCond=farray_fetch($ResElgCond))
    {
        extract($DataElgCond);
        $SetOfData=array("CondId"=>$CondId, "EmId"=>$EmId, "EmSrNo"=>$EmSrNo, "CondEmId"=>$CondEmId, "CondEmSrNo"=>$CondEmSrNo);
        $ElgCondArray[]=$SetOfData;
    }
    return $ElgCondArray;
}

//function to get the exam value of examination session
function GetExamValue($ExmId)
{
    $SqlExmSession="select SnNo, ExmSeason from CtDefExam where ExmId='$ExmId' limit 1";
    $ResExmSession=fexecute($SqlExmSession);
    while($GetExmSession=farray_fetch($ResExmSession))
    {
        extract($GetExmSession);
        $SnYear=get_val("select SnYear from Sessions where SnNo='$SnNo' limit 1","SnYear");
        $ArrSnYear=explode("-",$SnYear);
        $ChkSumWinStat=$ExmSeason;
        if($ChkSumWinStat=='1'){ $ExamValue=$ArrSnYear[1].$ChkSumWinStat; }
        if($ChkSumWinStat=='2'){ $ExamValue=$ArrSnYear[0].$ChkSumWinStat; }
    }
    return $ExamValue;
}

function GetExmAnsSrNoPrefix($ExmId)
{
    $SqlExmSession="select SnNo, ExmSeason, ExmPhase from CtDefExam where ExmId='$ExmId' limit 1";
    $ResExmSession=fexecute($SqlExmSession);
    while($GetExmSession=farray_fetch($ResExmSession))
    {
        extract($GetExmSession);
        $SnYear=get_val("select SnYear from Sessions where SnNo='$SnNo' limit 1","SnYear");
        $ArrSnYear=explode("-",$SnYear);
        $ChkSumWinStat=$ExmSeason;
        if($ChkSumWinStat=='1'){ $ExmAnsSrNo=$ArrSnYear[1].$ChkSumWinStat.$ExmPhase; }
        if($ChkSumWinStat=='2'){ $ExmAnsSrNo=$ArrSnYear[0].$ChkSumWinStat.$ExmPhase; }
    }
    return $ExmAnsSrNo;
}

//Function To Get Key And Insert Of Exam Forms...
function GetInsExamForm($SnNo, $ExmId, $EmId, $CgId, $RgNo, $AfId, $Mode, $EfAprEsId, $CurrentTime, $EntryUser, $EfPrefCent, $EfRollNo='')
{
    global $conn;
    $EfEmId=$EmId;
    $EfCgId=$CgId;
    $EfCgCode=get_val("select CgCode from Colleges where CgId='$EfCgId' limit 1","CgCode");
    $EfRgId=$RgNo;
    $ExamValue=GetExamValue($ExmId);
    $EfShId=$ShId=GetShId($SnNo,$ExmId,$EmId);
    $SnSrNo=GetSnSrNo($SnNo);
    $ExmSrNo=GetExmSrNo($ExmId);
    $EfEmSrNo=$EmSrNo=GetEmSrNo($EmId);
	$WrkFlwId="3";

    $SqlCtAdmsnForm="select ExmId as AdmissionExmId, CfBrId, FormNo from CtAdmsnForm where AfId='$AfId' limit 1";
    $ResCtAdmsnForm=fexecute($SqlCtAdmsnForm);
    $DataCtAdmsnForm=farray_fetch($ResCtAdmsnForm);
    extract($DataCtAdmsnForm);
    $EfStrId=$CfBrId;
    $EfFormNo=$FormNo;

    //To Check If Student Have Already Appeared For This Exam Or Not... (Check If Regular Or Repeater)
    $EfCate="R";
    $ChkCate=get_val("select EfId from ExamForms where EfEmId='$EfEmId' and EfRgId='$EfRgId' limit 1","EfId");
    if($ChkCate!="" or ($AdmissionExmId!=$ExmId and PARAM_CONFIG_MODE=='BATU'))
    {
        $EfCate="X";
    }

    $EfMaxMark=$EmMaxTot=get_val("select EmMaxTot from Exams where EmId='$EfEmId' limit 1","EmMaxTot");
    $EfStatus="E";
    $EntryFlag="E";

    if($Mode!="1")
    {
        $GetExmSrNo=GetExmSrNo($ExmId);
        $SqlExamForms= "select EfPasEsId from ExamForms where ExmSrNo < '$GetExmSrNo' and  EfRgId='$RgNo' and EfEmId='$EfEmId'";
        $ResExamForms=fexecute($SqlExamForms);
        $count=0;
        while($DataExamForms=farray_fetch($ResExamForms))
        {
            extract($DataExamForms);
            if($EfPasEsId!='' and $EfPasEsId!=Null){
                $ArrEfPrevPasEsId=array_filter(explode("|",$EfPasEsId));
            }
        }
        if(!empty($ArrEfPrevPasEsId)){ $UniqArrEfPrevPasEsId="|".implode("|",array_unique($ArrEfPrevPasEsId))."|"; }

        if(PARAM_CONFIG_MODE=="MUHS"){ $EfCent='0';}
        elseif(PARAM_CONFIG_MODE=='SSUHS'){ $EfCent=$EfCgId;}
        elseif(PARAM_CONFIG_MODE!="MUHS"){ $EfCent='0';}
        $InsExamForm="insert into ExamForms (`SnNo`, `SnSrNo`, `ExmId`, `ExmSrNo`, `EfShId`, `EfStrId`, `EfEmId`, `EfEmSrNo`, `EfCgCode`, `EfCgId`, `EfRgId`, `EfFormNo`, `AfId`, `EfCate`, `EfMaxMark`, `EfStatus`, `EntryFlag`, `EfAprEsId`, `EfCent`, `EfPrefCent`, `EntryUser`, `EntryTime`, `ExamValue`,`EfPrevPasEsId`,`EfRollNo`) values ('$SnNo', '$SnSrNo', '$ExmId', '$ExmSrNo', '$EfShId', '$EfStrId', '$EfEmId', '$EfEmSrNo', '$EfCgCode', '$EfCgId', '$EfRgId', '$EfFormNo', '$AfId', '$EfCate', '$EfMaxMark', '$EfStatus', '$EntryFlag', '$EfAprEsId','$EfCent', '$EfPrefCent', '$EntryUser', '$CurrentTime', '$ExamValue','$UniqArrEfPrevPasEsId','$EfRollNo')";
        $ResExamForm=fexecute($InsExamForm);
        $EfId = mysqli_insert_id($conn);
		
		$UpdCtStuWrkFlwElgMaster="update CtStuWrkFlwElgMaster set FormStat='1', EfId='$EfId', AfId='$AfId' where WrkFlwId='$WrkFlwId' and SnNo='$SnNo' and ExmId='$ExmId' and EmId='$EfEmId' and RgNo='$EfRgId' order by ElgId desc limit 1";
        $ResUpdCtStuWrkFlwElgMaster=fexecute($UpdCtStuWrkFlwElgMaster);
    }
    
    if($EfId=='')
    {
        $EfId=get_val("select EfId from ExamForms where SnNo='$SnNo' and ExmId='$ExmId' and EfEmId='$EfEmId' and EfRgId='$EfRgId' and AfId='$AfId' and EfStatus='$EfStatus' limit 1","EfId");
    }
    return $EfId;
}
   
//Function To Insert Student Marks...
function InsertMarks($sel_session, $SnSrNo, $ExmId, $ExmSrNo, $EmId, $sel_subject, $ChildEsId, $ChildSeq, $CgId, $RgNo, $AfId, $EfId, $Marks, $EsPassMarks, $EsMaxMarks, $Grace, $PassFailStat, $login_id, $TimeStamp, $ThfMarks, $IsReval, $EndOfHierarchy='N', $IsScalingDown='N', $IpsAddress, $MacAddress)
{
	date_default_timezone_set('Asia/Kolkata');
	$TimeStamp=date('Y-m-d h:i:sa');

    if($IsScalingDown!='N')
    {
        $MarksBeforeSdp=$IsScalingDown;
        $QueryCond=" , MarksBeforeSdp='$MarksBeforeSdp'";
    }
    else
    {
        $MarksBeforeSdp=$Marks;
        $QueryCond=" , MarksBeforeSdp='$MarksBeforeSdp'";
    }

    $ChildSeqCond="and ChildSeq='$ChildSeq'";
    if(($ChildSeq=='BULK' or $ChildSeq=="CAP_AB" or $ChildSeq=='') and ChildEsId!='G')
    {
        $ChildSeqCond="";
    }
   
    $GetDupMarksEntry=get_val("select MarksId from CtStuMarksMaster where ExmId='$ExmId' and EmId='$EmId' and EsId='$sel_subject' and ChildEsId='$ChildEsId' $ChildSeqCond and RgNo='$RgNo' order by MarksId desc limit 1","MarksId");
    if($GetDupMarksEntry=='')
    {
        $InsCtStuMarksMaster="insert into `CtStuMarksMaster`(`SnNo`, `SnSrNo`, `ExmId`, `ExmSrNo`, `EmId`, `EsId`, `ChildEsId`, `ChildSeq`, `CgId`, `RgNo`, `AfId`, `EfId`, `ObtMarks`, `PassMarks`, `MaxMarks`, `Grace`, `TObtMarks`, `TGrace`, `TPassFailStat`, `PassFailStat`, `PObtMarks`, `EntryFlag`, `EntryUser`, `EntryTime`, `PPassFailStat`,`ThfMarks`,`MarksBeforeSdp`,`IsReval`,`IpAddress`,`MacAddress`) VALUES ('$sel_session','$SnSrNo','$ExmId','$ExmSrNo','$EmId','$sel_subject','$ChildEsId','$ChildSeq','$CgId', '$RgNo', '$AfId','$EfId','$Marks','$EsPassMarks','$EsMaxMarks','$Grace','$Marks','$Grace','$PassFailStat','$PassFailStat','$Marks','E', '$login_id', '$TimeStamp','$PassFailStat','$ThfMarks','$MarksBeforeSdp','$IsReval','$IpsAddress','$MacAddress')";
        $ResInsCtStuMarkEntry=fexecute($InsCtStuMarksMaster);
    }
    else 
    {
        if($EndOfHierarchy=='Y' and $EfId>0)
        {
            $SqlExmForm="update ExamForms set ResProStat='0', EfStateNoStatus='1', EfSdpFlag='0', EfResult='', EfObtMarks='', EfPC='', EfRuleRem='', EfSGPI=NULL, EfCGPA=NULL, EfGraceMarks='', EfSubGrace='0', EfThfMarks='0', EfThfFlag='0', EfPasEsId=NULL, EfFailEsCount=NULL, EfGrdPts='', EfPress='', EfSGPI2=0, EfCredits=0, EfMaxMark2=0, EfObtMarks2=0, EfPC2=0, EfAMaxMarks=0, EfAObtMarks=0, EfAResult='', EfGraceReq=0, EfObtCredits=0 where ExmId='$ExmId' and EfEmId='$EmId' and EfRgId='$RgNo' and ResProStat='1' and EfStateNoStatus='0' limit 1";
            $ResExmForm=fexecute($SqlExmForm);
        }

        $InsCtStuMarksMaster="update `CtStuMarksMaster` set ObtMarks='$Marks', PassMarks='$EsPassMarks', MaxMarks='$EsMaxMarks', Grace='$Grace', PassFailStat='$PassFailStat', TObtMarks='$Marks', TGrace='$Grace', SGrace='0', TPassFailStat='$PassFailStat', PObtMarks='$Marks', PPassFailStat='$PassFailStat',  EntryUser='$login_id', EntryTime='$TimeStamp', ThfMarks='$ThfMarks', IsReval='$IsReval', MacAddress='$MacAddress', IpAddress='$IpsAddress' $QueryCond where MarksId='$GetDupMarksEntry' limit 1";
        $ResInsCtStuMarkEntry=fexecute($InsCtStuMarksMaster);
    }
    
    if($IsScalingDown!='Y')
    {
        $InsCtStuMarksMasterLog="insert into `CtStuMarksMasterLog`(`SnNo`, `SnSrNo`, `ExmId`, `ExmSrNo`, `EmId`, `EsId`, `ChildEsId`, `ChildSeq`, `CgId`, `RgNo`, `AfId`, `EfId`, `ObtMarks`, `PassMarks`, `MaxMarks`, `Grace`, `TObtMarks`, `TGrace`, `TPassFailStat`, `PassFailStat`, `PObtMarks`, `EntryFlag`, `EntryUser`, `EntryTime`, `PPassFailStat`,`ThfMarks`,`MarksBeforeSdp`, `IsReval`, `IpAddress`, `MacAddress`) VALUES ('$sel_session','$SnSrNo','$ExmId','$ExmSrNo','$EmId','$sel_subject','$ChildEsId','$ChildSeq','$CgId', '$RgNo', '$AfId','$EfId','$Marks','$EsPassMarks','$EsMaxMarks','$Grace','$Marks','$Grace','$PassFailStat','$PassFailStat','$Marks','E', '$login_id', '$TimeStamp','$PassFailStat','$ThfMarks','$MarksBeforeSdp','$IsReval','$IpsAddress','$MacAddress')";
        $ResCtStuMarksMasterLog=fexecute($InsCtStuMarksMasterLog);
    }

    $LogString=array("Table"=>"CtStuMarksMaster","ExmId"=>$ExmId, "EmId"=>$EmId, "RgNo"=>$RgNo, "EsId"=>$sel_subject, "ChildEsId"=>$ChildEsId,"ChildSeq"=>$ChildSeq,"Marks"=>$Marks,"TimeStamp"=>$TimeStamp);
    $LogFileName="MarksEntryLogs.txt";
    $Module="MarksEntry";
    CreateErrorLog($LogFileName,$Module,$LogString);
	return $ResInsCtStuMarkEntry;
}

function CreateErrorLog($LogFileName,$Module,$LogString)
{
    mkdir("../CustomLogs");
    $LogFileName="../CustomLogs/".$LogFileName;
    $LogString=json_encode(array($Module => $LogString));
    $mode = (!file_exists($LogFileName)) ? 'w':'a';
    $logfile = fopen($LogFileName, $mode);
    fwrite($logfile, "\r\n ". $LogString);
    fclose($logfile);
}

//cap marks entry module for muhs
function CapMarksEntry($MarksId,$CgId,$AfId,$EfId,$RgNo,$Marks,$Grace,$PassFailStat,$EvalType,$EntryFlag,$EntryUser,$EntryTime,$BarCode,$Remark,$AutoId)
{
    //if EntryFlag is V --> Marks Entry Done But Pending Verification
    //if EntryFlag is C --> Makrs Verification Done But Confirmation Pending
    //if EntryFlag is E --> Marks Entry, Verification & Confirmation Done
    if($AutoId=='')
    {
        $SqlCheckDuplicate="select Id as AutoId, EntryFlag as CheckEntryFlag, Marks as CheckMarks from CtStuMarkEntry where MarksId='$MarksId' and AfId='$AfId' and EfId='$EfId' and RgNo='$RgNo' and EvalType='$EvalType' limit 1";
        $ResCheckDuplicate=fexecute($SqlCheckDuplicate);
        $GetCheckDuplicate=farray_fetch($ResCheckDuplicate);
        extract($GetCheckDuplicate);
        if($CheckEntryFlag=='')
        {
            $SqlCtStuMarkEntry="INSERT INTO `CtStuMarkEntry`(`MarksId`, `CgId`, `AfId`, `EfId`, `Marks`, `Grace`, `PassFailStat`, `EvalType`, `EntryFlag`, `EntryUser`, `EntryTime`, `BarCode`, `Remark`, `RgNo`) VALUES ('$MarksId','$CgId','$AfId','$EfId','$Marks','$Grace','$PassFailStat','$EvalType','$EntryFlag','$EntryUser','$EntryTime','$BarCode','$Remark', '$RgNo')";
            $ResSqlCtStuMarkEntry=fexecute($SqlCtStuMarkEntry);
            $ArrOfStatus=['1','Marks Entered Successfully...!','Success','Green','fa fa-tick'];
        }
        elseif($CheckEntryFlag=='N' and $AutoId!='')
        {
            $SqlCtStuMarkEntry="update `CtStuMarkEntry` set Marks='$Marks', PassFailStat='$PassFailStat', Remark='$Remark', EntryTime='$EntryTime', EntryFlag='$EntryFlag', EntryUser='$EntryUser' where Id='$AutoId' limit 1";
            $ResSqlCtStuMarkEntry=fexecute($SqlCtStuMarkEntry);
            $ArrOfStatus=['1','Marks Entered Successfully...!','Success','Green','fa fa-tick'];
        }
        elseif($EntryFlag=='V' and $CheckEntryFlag=='V')
        {
            $ArrOfStatus=['0','Already Entered '. $CheckMarks .' Marks...!','Warning','Red','fa fa-close'];
        }
    }
    elseif($AutoId!='')
    {
        if($EntryFlag=='C')
        {
            $SqlCtStuMarkEntry="update `CtStuMarkEntry` set Marks='$Marks', PassFailStat='$PassFailStat', Remark='$Remark', EntryTime='$EntryTime', EntryFlag='$EntryFlag', EntryUser='$EntryUser' where Id='$AutoId' limit 1";
            $ResSqlCtStuMarkEntry=fexecute($SqlCtStuMarkEntry);
            $ArrOfStatus=['1','Marks Verified Successfully...!','Success','Green','fa fa-tick'];
        }
        if($EntryFlag=='E')
        {
            $SqlCtStuMarkEntry="update `CtStuMarkEntry` set Marks='$Marks', PassFailStat='$PassFailStat', Remark='$Remark', EntryTime='$EntryTime', EntryFlag='$EntryFlag', EntryUser='$EntryUser' where Id='$AutoId' limit 1";
            $ResSqlCtStuMarkEntry=fexecute($SqlCtStuMarkEntry);
            $ArrOfStatus=['1','Marks Confirmed Successfully...!','Success','Green','fa fa-tick'];
        }
    }
    return $ArrOfStatus;
}
            
//Function To Insert Student Marks...
function InsertMarksReval($sel_session, $SnSrNo, $ExmId, $ExmSrNo, $EmId, $sel_subject, $ChildEsId, $ChildSeq, $CgId, $RgNo, $AfId, $EfId, $Marks, $EsPassMarks, $EsMaxMarks, $Grace, $PassFailStat, $login_id, $TimeStamp, $ThfMarks, $IsReval, $EndOfHierarchy='N', $IsScalingDown='N', $IpsAddress, $MacAddress, $ApprovalFlag)
{
    
    $InsCtStuMarksMasterPostReval="insert into `CtStuMarksMasterPostReval`(`SnNo`, `SnSrNo`, `ExmId`, `ExmSrNo`, `EmId`, `EsId`, `ChildEsId`, `ChildSeq`, `CgId`, `RgNo`, `AfId`, `EfId`, `ObtMarks`, `PassMarks`, `MaxMarks`, `Grace`, `TObtMarks`, `TGrace`, `TPassFailStat`, `PassFailStat`, `PObtMarks`, `EntryFlag`, `EntryUser`, `EntryTime`, `PPassFailStat`,`ThfMarks`,`MarksBeforeSdp`, `IsReval`, `IpAddress`, `MacAddress`) VALUES ('$sel_session','$SnSrNo','$ExmId','$ExmSrNo','$EmId','$sel_subject','$ChildEsId','$ChildSeq','$CgId', '$RgNo', '$AfId','$EfId','$Marks','$EsPassMarks','$EsMaxMarks','$Grace','$Marks','$Grace','$PassFailStat','$PassFailStat','$Marks','$ApprovalFlag', '$login_id', '$TimeStamp','$PassFailStat','$ThfMarks','$MarksBeforeSdp','$IsReval','$IpsAddress','$MacAddress')";
    $ResCtStuMarksMasterPostReval=fexecute($InsCtStuMarksMasterPostReval);
	return $ResCtStuMarksMasterPostReval;
}

//updation of the marks in the temporary column during result processing--->specially in case of grace
function UpdateMarks($ExmId, $ExmSrNo, $EmId, $sel_subject, $ChildEsId, $ChildSeq, $RgNo, $AfId, $EfId, $Marks, $Grace, $PassFailStat, $SGrace='N', $NscNssMode)
{
    $GraceCondition='';
    if($Grace!=''){$GraceCondition="Grace='$Grace', TGrace='$Grace'";}
    if($SGrace!='N'){$GraceCondition=", SGrace='$SGrace'"; }
    $UpdCtStuMarksMaster="update CtStuMarksMaster set ObtMarks='$Marks', TObtMarks='$Marks', TPassFailStat='$PassFailStat', PassFailStat='$PassFailStat' $GraceCondition where ExmId='$ExmId' and EmId='$EmId' and EsId='$sel_subject' and ChildEsId='$ChildEsId' and ChildSeq='$ChildSeq' and RgNo='$RgNo' and AfId='$AfId' order by MarksId desc limit 1";
    $ResUpd=fexecute($UpdCtStuMarksMaster);
    return $ResUpd;
}

//Function To Send SMS...
function SendSms($Message,$MobileNo)
{
	$url = "http://control.msg91.com/sendhttp.php?authkey=133938AMJEGOZ3xodT585286cd&mobiles=".$MobileNo."&message=".$Message."&sender=OnlReg&route=4";
	$api = file_get_contents($url);
}

//function to bring complete header name of particular
function GetHeaderName($ChildsEsIds,$Var,$Coloring)
{
    if($Var==''){ $Var='1'; }
    $HeaderArray=explode('|',$ChildsEsIds);
    unset($HeaderChildName);
    unset($TooltipChildName);
    $HeaderArray=array_filter($HeaderArray);
    foreach($HeaderArray as $HeadKey => $SingleHead)
    {
        if($Coloring!='1')
        {
            $FontStart=''; $FontEnd='';
            if(sizeof($HeaderArray)==$HeadKey) { $FontStart="<font color='green'>"; $FontEnd="</font>"; }
            elseif($HeadKey==2) { $FontStart="<font color='red'>"; $FontEnd="</font>"; }
        }
       
        if($HeadKey>$Var)
        {
            $Name=get_val("select EsName from ExamSub where EsId='$SingleHead' limit 1","EsName");
            if($Name=='Not Applicable')
            {
                $HeaderChildName[]=$FontStart.$Name.$FontEnd;
            }
            else
            {
                $HeaderChildName[]=$FontStart.$Name.$FontEnd;
            }
        }
    }
    return $HeaderChildName;
}

//function to keep track of work flow process...
function ExmWrkFlwTrack($ExmId, $EmId, $WrkFlwId, $EntryUser, $EntryTime,$DeclareDt)
{
    $SqlInsert="insert into `CtExmWrkFlwTrack`(`ExmId`, `EmId`, `WrkFlwId`, `EntryUser`, `EntryTime`,`DeclDate`) VALUES ('$ExmId','$EmId','$WrkFlwId','$EntryUser','$EntryTime','$DeclareDt')";
    $ResInsert=fexecute($SqlInsert);
    return True;
}

//Function To Insert Records In Admission Form...
function InsertAdmsnForm($SnNo, $ExmId, $CgId, $EmId, $RgNo, $AdmEsId, $AtndEsId, $ExmEsId, $EntryFlag, $CurrentTime, $EntryUser, $AdmEsOpCode, $Mode)
{
    $SnSrNo=GetSnSrNo($SnNo);
    $ExmSrNo=GetExmSrNo($ExmId);
    $CfCoId=GetCfCoId($EmId);
    $CfBrId=GetCfBrId($EmId);
    $EmSrNo=GetEmSrNo($EmId);
    $FormNo=GetFormNo($RgNo,$CfCoId);
    $WrkFlwId="2";
    $Return="False";

    $ChkDuplicate=get_val("select AfId from CtAdmsnForm where CgId='$CgId' and CfCoId='$CfCoId' and CfBrId='$CfBrId' and EmId='$EmId' and FormNo='$FormNo' and RgNo='$RgNo' limit 1","AfId");
    if($ChkDuplicate=="")
    {
        $SqlAdmsnIns="insert into CtAdmsnForm (`SnNo`, `SnSrNo`, `ExmId`, `ExmSrNo`, `CgId`, `CfCoId`, `CfBrId`, `EmId`, `FormNo`, `RgNo`, `AdmEsId`, `AtndEsId`, `ExmEsId`, `AtmptCnt`, `PassFailStat`, `EntryFlag`, `EntryTime`, `EntryUser`, `AdmEsOpCode`, `EmSrNo`) VALUES ('$SnNo','$SnSrNo','$ExmId','$ExmSrNo','$CgId','$CfCoId','$CfBrId','$EmId','$FormNo','$RgNo','$AdmEsId','$AtndEsId','$ExmEsId','0','0','$EntryFlag','$CurrentTime','$EntryUser','$AdmEsOpCode','$EmSrNo')";
        $ResAdmsnIns=fexecute($SqlAdmsnIns);

        if($ResAdmsnIns)
        {
            $SqlUpdIcr="update icrregnforms set CfAdmForm='1' where RgNo='$RgNo' and EmId='$EmId' limit 1";
            $ResUpdIcr=fexecute($SqlUpdIcr);

            $GetAfId=get_val("select AfId from CtAdmsnForm where ExmId='$ExmId' and EmId='$EmId' and RgNo='$RgNo' limit 1","AfId");
            $UpdCtStuWrkFlwElgMaster="update CtStuWrkFlwElgMaster set Extra1='$ExmEsId', AfId='$GetAfId', FormStat='1' where WrkFlwId='$WrkFlwId' and SnNo='$SnNo' and ExmId='$ExmId' and EmId='$EmId' and RgNo='$RgNo' order by ElgId desc limit 1";
            $ResUpdCtStuWrkFlwElgMaster=fexecute($UpdCtStuWrkFlwElgMaster);

            if($EmSrNo!=='1')
            {
                $PrvEmSrNo=$EmSrNo-1;
                $PrevEmId=get_val("select EmId from Exams where EmSrNo='$PrvEmSrNo' and CfCoId='$CfCoId' and CfBrId='$CfBrId' limit 1","EmId");
            }
            
            $SqlUpdate="update CtAdmsnForm set NextAdmForm='1' where EmId='$PrevEmId' and RgNo='$RgNo' limit 1";
            $ResUpdate=fexecute($SqlUpdate);
            $Return="True";
            if($Mode="ImportOldStudentData"){
                $Return=$GetAfId;
            }
        }
    }
    elseif(PARAM_CONFIG_MODE=='BATU' and $ChkDuplicate!=''){
        $UpdateCtAdmsnForm="update CtAdmsnForm set AdmEsId='$AdmEsId', AtndEsId='$AtndEsId', ExmEsId='$ExmEsId', AdmEsOpCode='$AdmEsOpCode' where AfId=$ChkDuplicate limit 1";
        $ResultCtAdmsnForm=fexecute($UpdateCtAdmsnForm);
        if($ResultCtAdmsnForm){
            $UpdCtStuWrkFlwElgMaster="update CtStuWrkFlwElgMaster set Extra1='$ExmEsId' where WrkFlwId='$WrkFlwId' and SnNo='$SnNo' and ExmId='$ExmId' and EmId='$EmId' and RgNo='$RgNo' order by ElgId desc limit 1";
            $ResUpdCtStuWrkFlwElgMaster=fexecute($UpdCtStuWrkFlwElgMaster);
        }
        $Return="True";
        if($Mode="ImportOldStudentData"){
            $Return=$GetAfId;
        }
    }
    elseif($ChkDuplicate!='')
    {
        $Return="Duplicate";
        if($Mode="ImportOldStudentData"){
            $Return=$ChkDuplicate;
        }
    }

    return $Return;
}

//function to insert the attendance data into single tabel
function AttendanceEntry($SnNo, $SnSrNo, $ExmId, $ExmSrNo, $EmId, $EsId, $EsThPr, $CgId, $RgNo, $AfId, $AtndPrcnt, $AtndFlag, $EntryFlag, $EntryUser, $EntryTime)
{
    $SqlAtndIns="insert into `CtStuAtendMaster` (`SnNo`, `SnSrNo`, `ExmId`, `ExmSrNo`, `EmId`, `EsId`, `EsThPr`, `CgId`, `RgNo`, `AfId`, `AtndPrcnt`, `AtndFlag`, `EntryFlag`, `EntryUser`, `EntryTime`) values ('$SnNo', '$SnSrNo', '$ExmId', '$ExmSrNo', '$EmId', '$EsId', '$EsThPr', '$CgId', '$RgNo', '$AfId', '$AtndPrcnt', '$AtndFlag', '$EntryFlag', '$EntryUser', '$EntryTime')"; 
    return $ResAtndIns=fexecute($SqlAtndIns);
}

//function to get key of theory / practical attendance master
function GetInsStuAtndParentId($SnNo, $ExmId, $EmId, $EsId, $EsThPr, $Mode)
{
    $SnSrNo=GetSnSrNo($SnNo);
    $ExmSrNo=GetExmSrNo($ExmId);
    if($Mode!='1')
    {
        $ChkDuplicate=get_val("select AtndId from CtStuAtndMaster where SnNo='$SnNo' and SnSrNo='$SnSrNo' and ExmId='$ExmId' and ExmSrNo='$ExmSrNo' and EmId='$EmId' and EsId='$EsId' and EsThPr='$EsThPr' limit 1","AtndId");
        if($ChkDuplicate=="")
        {
            $InsCtStuAtndMaster="insert into CtStuAtndMaster (`SnNo`, `SnSrNo`, `ExmId`, `ExmSrNo`, `EmId`, `EsId`, `EsThPr`) values ('$SnNo','$SnSrNo','$ExmId','$ExmSrNo', '$EmId','$EsId','$EsThPr')";
            $ResCtStuAtndMaster=fexecute($InsCtStuAtndMaster);
        }
    }
    
    $AtndEsThPrId=get_val("select AtndId from CtStuAtndMaster where SnNo='$SnNo' and ExmId='$ExmId' and EmId='$EmId' and EsId='$EsId' and EsThPr='$EsThPr' order by AtndId desc limit 1","AtndId");
    return $AtndEsThPrId;
}

// Function To Auto Generate College Code...
function GenerateCgCode($FacultyId,$CgCounter)
{
	$FcCode=get_val("select FcCode from Faculty where CfFacId='$FacultyId' limit 1","FcCode");
	$CgCounter++;
	/* $LastCgId=get_val("select CgId from Colleges where CfFcId='$FacultyId' order by CgId desc limit 1","CgId");
	$LastCgCode=get_val("select CgCode from Colleges where CgId='$LastCgId' limit 1","CgCode");
	$LastCounter=substr($LastCgCode, -4);
	$LastCounter++; */
	
	$CgCode=$FcCode.$CgCounter;
	$StrLen=strlen($CgCode);
	$Remainder=6-$StrLen;
	if($Remainder>0)
	{
		$AppendZero="";
		for($i=0;$i<$Remainder;$i++)
		{
			$AppendZero=$AppendZero."0";
		}
		$CgCode=$FcCode.$AppendZero.$CgCounter;
	}
	
	return $CgCode;
}

//function to keep track of marks changed
function ChngMarksTrack($ExmId,$EmId,$RgNo,$EntryUser,$EntryTime,$WrkFlwId,$CondId)
{
    $ChkDup=get_val("select Id from CtChngMarkTrack where ExmId='$ExmId' and EmId='$EmId' and RgNo='$RgNo' and WrkFlwId='$WrkFlwId' limit 1","Id"); // and CondId='$CondId'
    if($ChkDup=='')
    {
        $SqlMarksTrach="insert into `CtChngMarkTrack` (`ExmId`, `EmId`, `RgNo`, `WrkFlwId`, `CondId`, `EntryUser`, `EntryTime`) values ('$ExmId', '$EmId', '$RgNo', '$WrkFlwId', '$CondId', '$EntryUser', '$EntryTime')";
        $ResMarksTrach=fexecute($SqlMarksTrach);
    }
    else 
    {
        $UpdateResProStat="update CtChngMarkTrack set ResProStat='0', EntryTime='$EntryTime', CondId='$CondId' where Id='$ChkDup' limit 1";
        $ResultResProStat=fexecute($UpdateResProStat);
    }
}

//function to check wrkflow status
function CheckWrkFlwStat($ExmId,$EmId,$WrkFlwId)
{
	$GetWrkFlwStat=get_val("select Id from CtExmWrkFlwTrack where ExmId='$ExmId' and EmId='$EmId' and WrkFlwId='$WrkFlwId' limit 1","Id");
    return $GetWrkFlwStat;
}

//function to get the student list whose marks changed
function MarksChngdStud($ExmId,$EmId)
{
    $SqlStudList="select Id, RgNo from CtChngMarkTrack where ExmId='$ExmId' and EmId='$EmId' and ResProStat='0'";
    $ResStudList=fexecute($SqlStudList);
    while($GetStudList=farray_fetch($ResStudList))
    {
        extract($GetStudList);
        $SetOfData=array("Id"=>$Id, "RgNo"=>$RgNo);
        $MarkChngStud[]=$SetOfData;
    }
    return $MarkChngStud;
}

function rmrf($dir) //////Function to Delete the Folder and Sub Folder
{
    foreach (glob($dir) as $file) {
        if (is_dir($file)) { 
            rmrf("$file/*");
            rmdir($file);
        } else {
            unlink($file);
        }
    }
}


function RenameTheImage($OldImagePath,$NewPath,$NewName)//////Function to Rename the images
{
    $array = explode('.',$OldImagePath);
    $extension = end($array);
    $ProfImgNew=$NewPath."/".$NewName.'.'.$extension;
    $ProfImgOld=$OldImagePath;
    $newProf=rename($ProfImgOld,$ProfImgNew);
    unset($array); 
}

// Function To Check Session Calender Date & Type...
function SessionCalender($ExmId, $EmId, $SnCalType, $CurrentDate, $ExtraParam)
{
	$CondExmId="ExmId='$ExmId' and";
	if($ExtraParam=="1")
	{
		$CondExmId="";
	}
     $SnDtType=get_val("select SnDtType from CtSessionCalendar where $CondExmId EmId='$EmId' and SnCalType='$SnCalType' and EntryStat='1' and date(StartDate) <= date '$CurrentDate' and date(EndDate) >= date '$CurrentDate' order by Id desc limit 1","SnDtType");
	return $SnDtType;
}

function DataEntryStat($ExmId, $EmId, $SnCalType, $CurrentDate, $ExtraParam, $IsReturn, $SnMessage)
{
	//Array of Modules for which session calender validation is to be applied...
	$ArrDataEntryPgs=['AdmFormList.php','AdmFormView.php','AdmFormViewSave.php','AutoAdmsnFormSave.php','ClgStudAttendSave.php','ClgStudMarksSave.php','ExamFormList.php','ExamFormView.php','ExamFormViewSave.php','ApprovThesisSave.php','ApprovTutionFeesSave.php','ApprovHallticketSave.php','ExamFormPayment.php','ApprovForExamFormSave.php','ExamFormViewHBSU.php','UploadExamMarksSave.php','TabThDocDetailsSave.php','TabStudThesisDetailsSave.php','THAddComments.php','THAssignEval.php','ApplyTcLcSave.php','StuAttendanceXsl.php','postGraduateApprovalSave.php'];
	$DataEntryPg=basename($_SERVER['PHP_SELF']);
	if(in_array($DataEntryPg,$ArrDataEntryPgs))
	{
		$SnDtType=SessionCalender($ExmId, $EmId, $SnCalType, $CurrentDate, $ExtraParam);
		if($SnDtType=="" and $IsReturn==0)
		{
			echo "<center><span style='color:red'><b>".$SnMessage."</b></span></center>";
			die();
		}
		elseif($IsReturn==1)
		{
			return $SnDtType;
		}
	}
}

//function to get the workflow id from where student data is fetched for that respective condition such as attendnace, marks entry, thesis apporval.....
function CheckCondWrkFLwId($ExmSrNo,$EmId,$CondId,$Mode)
{
    $CondIdWrkFlwId=get_val("select WrkFlwId from CtExmElgMaster where ExmSrNo<='$ExmSrNo' and EmId='$EmId' and CondId='$CondId' and EntryStat='1' order by Id desc limit 1","WrkFlwId");
    $WrkFlwDataId=get_val("select WrkFlwDataId from CtExmWrkFlwMaster where WrkFlwId='$CondIdWrkFlwId' limit 1","WrkFlwDataId");
    if($Mode=='')
    {
        return $WrkFlwDataId;
    }
    elseif($Mode=='1')
    {
        return $CondIdWrkFlwId;
    }
}

//Function To Get Workflow Id For which Condition Is Assigned...
function GetWrkFlwId($ExmSrNo,$EmId,$CondId)
{
	$WrkFlwId=get_val("select WrkFlwId from CtExmElgMaster where ExmSrNo<='$ExmSrNo' and EmId='$EmId' and CondId='$CondId' order by Id desc limit 1","WrkFlwId");
    return $WrkFlwId;
}

//Function To Calculate Experience Based On Two Given Dates i.e., Start Date And End Date...
function CalcExp($StartDate,$EndDate)
{
	$date1=date_create($StartDate);
	$date2=date_create($EndDate);
	$diff=date_diff($date1,$date2);
	$TotYr = $diff->format("%y");
	$TotMnt = $diff->format("%m");
	$TotDay = $diff->format("%d");

	$Days=$TotDay%30;
	$RemDays=$TotDay-$Days;
	$ExtMnt=$RemDays/30;
	$TotMnt=$TotMnt+$ExtMnt;

	$Mnt=$TotMnt%12;
	$RemMnt=$TotMnt-$Mnt;
	$ExtYr=$RemMnt/12;
	$TotYr=$TotYr+$ExtYr;

	$TotExp=$TotYr."|".$Mnt."-".$Days."^";
	return $TotExp;
}


//Function To Calculate Experience In Total Experience Summary Tab...
function CalculateExperience($TeacherId,$ArrExpLvlF,$ArrExpDesigF,$ArrExpType,$ArrCurrDesigIdF,$ArrCurrDtOfJoinF,$A)
{
	
	if($A=="1")
	{
		print_r($ArrCurrDesigIdF);
		print_r($ArrCurrDtOfJoinF);
	}
	
	$SqlTeacherExp="select * from TeacherExp where ExpLvl in ( '" . implode($ArrExpLvlF, "', '") . "' ) and ExpDesig in ( '" . implode($ArrExpDesigF, "', '") . "' ) and ExpIsAppr in ( '" . implode($ArrExpType, "', '") . "' ) and TeacherId='$TeacherId'";
	$ResTeacherExp=fexecute($SqlTeacherExp);
	$ExpTot=""; $TotYr=""; $TotMnt=""; $TotDay=""; $Days=""; $RemDays=""; $ExtMnt=""; $Mnt=""; $RemMnt=""; $ExtYr=""; $TotExp="";
	unset($Arr_ExpTot); unset($ArrYrs); unset($ArrMnt); unset($ArrDay);
	
	if(!empty($ArrCurrDesigIdF) and !empty($ArrCurrDtOfJoinF))
	{
		foreach($ArrCurrDesigIdF as $Key => $CurrDesigIdF)
		{
			$Date1=""; $Date2="";
			$Date1 = new DateTime($ArrCurrDtOfJoinF[$Key]);
			$Date2 = $Date1->diff(new DateTime($CurrentDate));
			$ArrYrs[]=$Date2->y;
			$ArrMnt[]=$Date2->m;
			$ArrDay[]=$Date2->d;
		}
	}
	
	if($A=="1")
	{
		print_r($ArrYrs);
		print_r($ArrMnt);
		print_r($ArrDay);
	}
	
	while($DataTeacherExp=farray_fetch($ResTeacherExp))
	{
		$ExpTot=$DataTeacherExp['ExpTot'];
		if($ExpTot!="")
		{
			$ExpTot=str_replace("^","",$ExpTot);
			$ExpTot=str_replace("-","|",$ExpTot);
			$Arr_ExpTot=(explode("|",$ExpTot));
			$ArrYrs[]=$Arr_ExpTot[0];
			$ArrMnt[]=$Arr_ExpTot[1];
			$ArrDay[]=$Arr_ExpTot[2];
		}
	}
	$TotYr=array_sum($ArrYrs);
	$TotMnt=array_sum($ArrMnt);
	$TotDay=array_sum($ArrDay);

	$Days=$TotDay%30;
	$RemDays=$TotDay-$Days;
	$ExtMnt=$RemDays/30;
	$TotMnt=$TotMnt+$ExtMnt;

	$Mnt=$TotMnt%12;
	$RemMnt=$TotMnt-$Mnt;
	$ExtYr=$RemMnt/12;
	$TotYr=$TotYr+$ExtYr;
	
	if($TotYr<10){ $TotYr="0".$TotYr; }
	if($Mnt<10){ $Mnt="0".$Mnt; }
	if($Days<10){ $Days="0".$Days; }

	$TotExp=$TotYr." Y - ".$Mnt." M - ".$Days." D";
	return $TotExp;
}

//function to fetch the family of subject
function SubjectFamily($ExmSrNo,$EmId)
{
    unset($ArrayOfSubFamily);
    $ArrayOfEsIds=GetEsId($EmId,$Format);
    $GetRecentExmId=get_val("select ExmId from CtGroupMaster where ExmSrNo<='$ExmSrNo' and EmId='$EmId' order by Id desc limit 1","ExmId");

    $EsTypesArray=['Sbx','Sx','P','H','E','G','S']; //Array of EsTypes
    foreach($ArrayOfEsIds as $Index => $SubId)
    {
        unset($HeadIdArray);
        unset($EsTypeArray);
        unset($ChildEsId);
        foreach($EsTypesArray as $EsType)
        {
            if($EsType!='G')
            {
                $SqlExamSubSbx="select EsId from ExamSub where EsEmId='$EmId' and (EsPSubId='$SubId' or EsId='$SubId') and EsType='$EsType' and EsPassMarks>0 and EntryStat='1'";
                $ResExamSubSbx=fexecute($SqlExamSubSbx);
                while($DataExamSubSbx=farray_fetch($ResExamSubSbx))
                {
                    extract($DataExamSubSbx);
                    $HeadIdArray[]=$EsId;
                    $EsTypeArray[]='M';
                    $ChildEsId[]=GetChildEsId($EsId,'*');
                }
            }
            elseif($EsType=='G')
            {
                $SqlGetGroups="select Id, EsId, EmId, GrpName, EsMinMarks, EsMaxMarks from CtGroupMaster where EmId='$EmId' and EsId='$SubId' and ExmId='$GetRecentExmId' and GrpLvl='S' and EsMinMarks>0 and EntryStat='1'";
                $ResGetGroups=fexecute($SqlGetGroups);
                while($DataGetGroups=farray_fetch($ResGetGroups))
                {
                    extract($DataGetGroups);
                    $HeadIdArray[]=$Id;
                    $EsTypeArray[]="G";
                    $ChildEsId[]="*G*";
                }
            }
        }
        unset($ImplodedFamilyEsId);
        unset($ImplodedFamilyEsType);
        unset($ImplodedFamilyChildEsId);

        $ImplodedFamilyEsId="|".implode("|",$HeadIdArray)."|";
        $ImplodedFamilyEsType="|".implode("|",$EsTypeArray)."|";
        $ImplodedFamilyChildEsId="|".implode("|",$ChildEsId)."|";

        $ArrayOfSubFamily[]=array("EsId"=>$SubId,"FamilyEsId"=>$ImplodedFamilyEsId,"FamilyEsType"=>$ImplodedFamilyEsType,"FamilyChildEsId"=>$ImplodedFamilyChildEsId);
    }
    return $ArrayOfSubFamily;
}

//function to get the parts id of respective subjects
function SubjectIntExtId($EmId,$EntryType)
{
    $SqlParts="select CdCode from codes where CdType='part'";
    $ResParts=fexecute($SqlParts);
    while($GetParts=farray_fetch($ResParts))
    {
        extract($GetParts);
        $ArrayOfParts[]=$CdCode;
    }
    $Limit=sizeof($ArrayOfParts);
    
    $ArrayOfEsId=GetEsId($EmId,'');

    foreach($ArrayOfEsId as $Index => $SingleEsId)
    {
        unset($ChildEsId);
        $SqlGetIntExtId="select EsId from ExamSub where EsEmId='$EmId' and EsType='E' and EsPSubId='$SingleEsId' and EsThPr IN ( '" . implode($ArrayOfParts, "', '") . "' ) limit $Limit";
        $ResGetIntExtId=fexecute($SqlGetIntExtId);
        while($DataGetIntExtId=farray_fetch($ResGetIntExtId))
        {
            extract($DataGetIntExtId);
            $ChildEsId[]=GetChildEsId($EsId,'|');
        }
        $StarSepChildEsId='*'.implode('*',$ChildEsId).'*';
        $ArrayOfSubIntExtId[]=array("EsId"=>$SingleEsId,"ChildEsId"=>$StarSepChildEsId);
    }
    return $ArrayOfSubIntExtId;
}

// Function For Payment Save...
function PaymentResponseOld($StrPayInfo, $Module, $SnNo, $ExmId, $EmId, $ShId, $RgNo, $AfId, $EfId, $StuCate, $EsId, $PaymentOrdId, $PaymentAmnt, $PaymentCrncy, $PaymentRefId, $PaymentTxnId, $PaymentTxnNo, $PaymentResCode, $PaymentType, $PaymentMode, $PaymentStat, $PaymentMsg, $PaymentRcpt, $PaymentTime, $PaymentBy, $UniqId, $PaymentDate,$StuId,$PaymentReconcileStat,$PaymentReconcileBy,$PaymentReconcileTime)
{
	if($PaymentType==1)
	{
		$ArrPayInfo=explode("^", $StrPayInfo);
		$ArrPayInfoHeaders=explode("*", $ArrPayInfo[0]);
		$ArrPayInfoValues=explode("*", $ArrPayInfo[1]);

		foreach($ArrPayInfoHeaders as $SinglePayInfoKey => $SinglePayInfoHeader)
		{
			$$SinglePayInfoHeader=$ArrPayInfoValues[$SinglePayInfoKey];
		}
	}
		
	if($Module=="EF")
	{
		if($PaymentMode=="")
		{
			$PaymentAmnt=$FeesAmount;
		}
		$SqlExamForm="SELECT `EfId`, `SnNo`, `ExmId`,  `EfShId`,`EfEmId`, `EfRgId`, `AfId`, `EfCate`, `EfAprEsId` FROM `ExamForms` WHERE EfId='$EfId' limit 1";
		$ResultExamForm=fexecute($SqlExamForm);
		$DataExamForm=farray_fetch($ResultExamForm);
		extract($DataExamForm);
		$EmId=$EfEmId;
		$ShId=$EfShId;
		$StuCate=$EfCate;
		$EsId=$EfAprEsId;
		$RgNo=$EfRgId;
    }
    
	$SqlInsert="INSERT INTO `PaymentResponse`(`Module`, `SnNo`, `ExmId`, `EmId`, `ShId`, `RgNo`, `AfId`, `EfId`, `StuCate`, `EsId`,`StuId`,`PaymentReconcileStat`,`PaymentReconcileBy`,`PaymentReconcileTime`, `PaymentOrdId`, `PaymentAmnt`, `PaymentCrncy`, `PaymentRefId`,`PaymentTxnId`, `PaymentTxnNo`, `PaymentResCode`, `PaymentType`, `PaymentMode`, `PaymentStat`, `PaymentMsg`, `PaymentRcpt`, `PaymentTime`, `PaymentBy`, `UniqId`, `PaymentDate`) VALUES ('$Module', '$SnNo', '$ExmId', '$EmId', '$ShId', '$RgNo', '$AfId', '$EfId', '$StuCate', '$EsId', '$StuId','$PaymentReconcileStat','$PaymentReconcileBy','$PaymentReconcileTime','$PaymentOrdId', '$PaymentAmnt', '$PaymentCrncy', '$PaymentRefId','$PaymentTxnId', '$PaymentTxnNo', '$PaymentResCode', '$PaymentType', '$PaymentMode', '$PaymentStat', '$PaymentMsg', '$PaymentRcpt', '$PaymentTime', '$PaymentBy', '$UniqId', '$PaymentDate')";
    $SqlResult=fexecute($SqlInsert);
    return $SqlResult;
}

//revaluation request function
function RevalRequest($Mode,$SnNo,$ExmId,$ExmSrNo,$CgId,$EmId,$RgNo,$EntryBy,$EntryFlag,$CurrentTime)
{
    global $conn;
    if($Mode=='1')
    {
        $CheckDuplicate=get_val("select RevalId from CtStuRevalRequest where ExmId='$ExmId' and EmId='$EmId' and RgNo='$RgNo' and EntryStat='1' and EntryFlag='E' order by RevalId desc limit 1","RevalId");
        if($CheckDuplicate=='')
        {
            $SqlReval="insert into `CtStuRevalRequest`(`RevalId`, `SnNo`, `ExmId`, `ExmSrNo`, `CgId`, `EmId`, `RgNo`, `EntryBy`, `EntryStat`, `EntryTime`, `EntryFlag`) VALUES ('','$SnNo','$ExmId','$ExmSrNo','$CgId','$EmId','$RgNo','$EntryBy','1','$CurrentTime','E')";
            $ResReval=fexecute($SqlReval);
            return $last_id = mysqli_insert_id($conn);
        }
        else 
        {
            return $CheckDuplicate;
        }
    }
    elseif($Mode=='0')
    {
        $GetRevalId=get_val("select RevalId from CtStuRevalRequest where ExmId='$ExmId' and EmId='$EmId' and RgNo='$RgNo' and EntryStat='1' and EntryFlag='E' order by RevalId desc limit 1","RevalId");
        //to update parent table entry
        $SqlUpdRevReq="update CtStuRevalRequest set EntryStat='0' where RevalId='$GetRevalId' limit 1";
        $ResUpdRevReq=fexecute($SqlUpdRevReq);
        //to update child table entry
        $SqlUpdRevalReq="update CtStuRevalReqChild set EntryStat='0' where RevalId='$GetRevalId'";
        $ResUpdRevalReq=fexecute($SqlUpdRevalReq);
        return $GetRevalId;
    }
}

//function to get examination level subjects
function GetExamLevelSub($EmId)
{
    $SqlGetExmSub="select EsId, EsPSubId from ExamSub where CfIsReval='1' and EsEmId='$EmId' and EntryStat='1'";
    $ResGetExmSub=fexecute($SqlGetExmSub);
    while($GetExmSub=farray_fetch($ResGetExmSub))
    {
        extract($GetExmSub);
        $ArrayOfEsId[]=$EsId;
        if($EsPSubId=='0'){ $EsPSubId=$EsId; }
        $ArrayOfEsPSubId[]=$EsPSubId;
        $EsExmLvlName=GetExamLevelSubName($EmId, $EsPSubId, $EsId);
        $MultiArray[]=array("EsPSubId"=>$EsPSubId, "EsExmLvlId"=>$EsId, "EsExmLvlName"=>$EsExmLvlName);
    }
    return $MultiArray;
}

function GetExamLevelSubName($EmId, $EsId, $EsExmLvlId)
{
    $z=1;
    for($i=0; $i<$z;$i++)
    {
        $SqlGetNameDet="select EsName, EsId, EsType, EsThPr, EsParent, EsMaxMarks from ExamSub where EsId='$EsExmLvlId' and EsEmId='$EmId' and EntryStat='1'";
        $ResGetNameDet=fexecute($SqlGetNameDet);
        $GetNameDet=farray_fetch($ResGetNameDet);
        extract($GetNameDet);
        $EsExmLvlId=$EsParent;
        if($EsName!='Not Applicable')
        {
            if($EsPipeName!='')
            {
                $EsPipeName=$EsName." - ".$EsPipeName;
            }
            elseif($EsPipeName=='')
            {
                $EsPipeName=$EsName;
            }
        }

        $z++;
        if($EsParent=='0')
        {
            $z=0;
        }
    }

    return $EsPipeName;
}

//class improvement request function
function ClassImprovRequest($Mode,$SnNo,$ExmId,$ExmSrNo,$CgId,$EmId,$RgNo,$PipeEsId,$EntryBy,$EntryFlag,$CurrentTime)
{
    $SqlUpdClassImp="update CtStuClassImpRequest set EntryStat='0' where ExmId='$ExmId' and EmId='$EmId' and RgNo='$RgNo' order by ClassImpId desc limit 1";
    $ResUpdClassImp=fexecute($SqlUpdClassImp);
    if($Mode=='1')
    {
        $SqlClassImp="insert into `CtStuClassImpRequest`(`ClassImpId`, `SnNo`, `ExmId`, `ExmSrNo`, `CgId`, `EmId`, `RgNo`, `EsId`,`EntryBy`, `EntryStat`, `EntryTime`, `EntryFlag`) VALUES ('','$SnNo','$ExmId','$ExmSrNo','$CgId','$EmId','$RgNo','$PipeEsId','$EntryBy','1','$CurrentTime','E')";
        return $ResClassImp=fexecute($SqlClassImp);
    }
    else {
        return $ResUpdClassImp;
    }
}

//to send the data through WebApi
function WebApi($WebApiMode, $Master, $Data, $ApiArrOfMasterDetails)
{
    $ApiStat=$ApiArrOfMasterDetails[0];
    $URL=$ApiArrOfMasterDetails[1];
    $ApiUName=$ApiArrOfMasterDetails[2];
    $ApiPwd=$ApiArrOfMasterDetails[3];
    $ApiAuthKey=$ApiArrOfMasterDetails[4];
    
    if($WebApiMode=='True' and $ApiStat=='1')
    {
        $PayLoad = json_encode(array("Master"=>$Master, "Data" => $Data));
        $ch = curl_init();
        curl_setopt($ch, CURLOPT_URL, $URL);
        curl_setopt($ch, CURLOPT_HTTPHEADER, array('Authorization: Basic '.$ApiAuthKey.'', 'UserName: '.$ApiUName.'', 'Pwd: '.$ApiPwd.'', 'Content-Type: application/json', 'Token: d6423c99f11b20693cb9cc78b3ea3c14'));
        curl_setopt($ch, CURLOPT_POST, 1);
        curl_setopt($ch, CURLOPT_POSTFIELDS, $PayLoad);
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
        $Response2=curl_exec($ch);
        $Response1=curl_getinfo($ch, CURLINFO_HTTP_CODE);
        curl_close($ch);
        $ResponseValue=[$Response1,$Response2];
        return $ResponseValue;
    }
}

//get unique id
function guid()
{
	if(function_exists('com_create_guid'))
	{
	return com_create_guid();
	}
	else
	{
	mt_srand((double)microtime()*10000);//optional for php 4.2.0 and up.
	$charid = strtoupper(md5(uniqid(rand(), true)));
	$hyphen = chr(45);// "-"
	$uuid = chr(123)// "{"
	.substr($charid, 0, 8).$hyphen
	.substr($charid, 8, 4).$hyphen
	.substr($charid,12, 4).$hyphen
	.substr($charid,16, 4).$hyphen
	.substr($charid,20,12)
		.chr(125);// "}"
		return $uuid;
	}
}

function Valuesflush($php_array)
{?>
    <script type="text/javascript">
    var EmptyArr = [<?php echo '"'.implode('","', $php_array).'"' ?>];
    for (var i = 0; i < EmptyArr.length; i++) 
    {
        $(EmptyArr[i]).val('');
    }
    </script><?
}


// Function For Increasing Levels Of Approval Process...
function CheckStatus($WrkFlwId,$UserRoleId,$CurrentStat)
{
	$WrkOrdPid=get_val("select WrkFlwOrder from CtWrkFlwProcess where WrkFlwId='$WrkFlwId' and WrkFlwPId='$CurrentStat' limit 1","WrkFlwOrder");
	$WrkOrdRole=get_val("select WrkFlwOrder from CtWrkFlwProcess where WrkFlwId='$WrkFlwId' and WrkFlwRole='$UserRoleId' limit 1","WrkFlwOrder");

	$Status="1";
	if($WrkOrdPid==$WrkOrdRole)
	{
		$Status="0";
	}
	return $Status;
}

// Function For Increasing Levels Of Approval Process( Check If Approval Is Done Or Not )...
function CheckStatus_1($WrkFlwId,$UserRoleId,$CurrentStat,$RejectStat)
{
	$WrkOrdRole=get_val("select WrkFlwOrder from CtWrkFlwProcess where WrkFlwId='$WrkFlwId' and WrkFlwRole='$UserRoleId' limit 1","WrkFlwOrder");
	$CWrkOrdPid=get_val("select WrkFlwOrder from CtWrkFlwProcess where WrkFlwId='$WrkFlwId' and WrkFlwPId='$CurrentStat' limit 1","WrkFlwOrder");
	$RWrkOrdPid=get_val("select WrkFlwOrder from CtWrkFlwProcess where WrkFlwId='$WrkFlwId' and WrkFlwPId='$RejectStat' limit 1","WrkFlwOrder");
	
	if($RejectStat=="N")
	{
		$Status="1";
		if($CWrkOrdPid>$WrkOrdRole or $CurrentStat=='A')
		{
			$Status="2";
		}
		elseif($CWrkOrdPid==$WrkOrdRole)
		{
			$Status="3";
		}
	}
	elseif($RejectStat!="N")
	{
		$Status="3";
		if($RWrkOrdPid>$WrkOrdRole)
		{
			$Status="4";
		}
		elseif($CWrkOrdPid<$WrkOrdRole)
		{
			$Status="1";
		}
	}
	return $Status;
}

// Function For Increasing Levels Of Rejection Process( Check If Rejection Is Done Or Not )...
function CheckStatus_2($WrkFlwId,$UserRoleId,$CurrentStat,$RejectStat)
{
	$WrkOrdPid=get_val("select WrkFlwOrder from CtWrkFlwProcess where WrkFlwId='$WrkFlwId' and WrkFlwPId='$RejectStat' limit 1","WrkFlwOrder");
	$WrkOrdRole=get_val("select WrkFlwOrder from CtWrkFlwProcess where WrkFlwId='$WrkFlwId' and WrkFlwRole='$UserRoleId' limit 1","WrkFlwOrder");
	
	// echo $WrkOrdPid." - ".$WrkOrdRole; die();
	
	if($RejectStat!="N")
	{
		$Status="3";
		if($WrkOrdPid==$WrkOrdRole)
		{
			$Status="1";
		}
		elseif($WrkOrdPid>$WrkOrdRole)
		{
			$Status="2";
		}
		elseif($WrkOrdPid<$WrkOrdRole)
		{
			$Status="3";
		}
	}
	elseif($RejectStat=="N")
	{
		$Status="3";
	}
	
	return $Status;
}

function CheckStatus_3($WrkFlwId,$UserRoleId,$CurrentStat)
{
	$WrkOrdRole=get_val("select WrkFlwOrder from CtWrkFlwProcess where WrkFlwId='$WrkFlwId' and WrkFlwRole='$UserRoleId' limit 1","WrkFlwOrder");
	$CWrkOrdPid=get_val("select WrkFlwOrder from CtWrkFlwProcess where WrkFlwId='$WrkFlwId' and WrkFlwPId='$CurrentStat' limit 1","WrkFlwOrder");
	$Status=2; // Before Form Submit...
	if($WrkOrdRole<$CWrkOrdPid)
	{
		$Status=1; // After Form Submit...
	}
	return $Status;
}

function InsertBundleData($Mode, $SnNo, $ExmId, $EmId, $EsId, $ChildEsId, $BundleNo, $BundleSize, $CapCentId, $EntryBy, $EntryTime, $BundleId)
{
    if($Mode=='I')
    {
        
        $ChkDuplicate=get_val("select BundleId from BundleMaster where ExmId='$ExmId' and EmId='$EmId' and EsId='$EsId' and ChildId='$ChildEsId' and BundleNo='$BundleNo' limit 1","BundleId");
        if($ChkDuplicate=='')
        {
            $SqlInsertBundle="INSERT INTO `BundleMaster`(`BundleId`, `SnNo`, `ExmId`, `EmId`, `EsId`, `ChildEsId`, `BundleNo`, `CapCentId`, `BundleSize`, `BundleStat`, `EntryStat`, `EntryBy`, `EntryTime`) VALUES ('','$SnNo','$ExmId','$EmId','$EsId','$ChildEsId','$BundleNo','$CapCentId','$BundleSize','1','1','$EntryBy','$EntryTime')";
            $ResInsertBundle=fexecute($SqlInsertBundle);
        }
    }
    elseif($Mode=='U')
    {
        $CheckCount=get_val("select Count(AnsId) as TotRegAns from AnsExmPrintMaster where CapCentId='$CapCentId' and AnsBundleNo='$BundleNo' and ChildEsId='$ChildEsId'","TotRegAns");
        $ChkRegSize=get_val("select BundleSizeReg from BundleMaster where ExmId='$ExmId' and EmId='$EmId' and EsId='$EsId' and CapCentId='$CapCentId' and ChildId='$ChildEsId' and BundleNo='$BundleNo' limit 1","BundleSizeReg");
        if($CheckCount!=$ChkRegSize)
        {
            $Cond=", BundleSizeReg='$CheckCount'";
        }
        
        $SqlUpdateBundle="update BundleMaster set BundleSize='$BundleSize', BundleNo='$BundleNo' $Cond where BundleId='$BundleId' limit 1";
        $ResUpdateBundle=fexecute($SqlUpdateBundle);
    }

    if($ResInsertBundle or $ResUpdateBundle)
    {
        return "True";
    }
}

function GenerateAnsData($Mode, $SnNo, $ExmId, $FcId, $CourseId, $BranchId, $EmId, $CgId, $EfCent, $RgNo, $EfId, $EfRollNo, $AppearingSubject, $ExamValue, $EntryBy, $EntryTime, $BNoPrefix)
{
    $k=5;
    $Lock=rand();
    $SrNoPrefix=GetExmAnsSrNoPrefix($ExmId);
    for($i=0;$i<$k;$i++)
    {
        $SqlLockCounter="update counter set CounterLock='$Lock' where ExmId='-11' and CounterFor='AnsSrNo' and CounterLock='0' and EmId='-11' limit 1";
        $ResLockCounter=fexecute($SqlLockCounter);

        $GetLockStat=get_val("select CounterLock from counter where ExmId='-11' and CounterFor='AnsSrNo' and CounterLock!='0' and EmId='-11' limit 1","CounterLock");
        if($GetLockStat!=$Lock)
        {
            $k=$k+1;
        }
        elseif($GetLockStat==$Lock)
        {
            $k=0;
            $AnsSrNo=get_val("select Counter from counter where ExmId='-11' and CounterFor='AnsSrNo' and CounterLock!='0' and EmId='-11' limit 1","Counter");
        }
    }

    $ArrayOfSubject=array_filter(array_unique(explode("|",$AppearingSubject)));
	$SqlAnsData="select EsId, EsPSubId from ExamSub where EsPSubId IN ( '" . implode($ArrayOfSubject, "', '") . "' ) and CfIsAns='1' and EntryStat='1' and EsEmId='$EmId'"; 
	$ResAnsData=fexecute($SqlAnsData);
	while($GetAnsData=farray_fetch($ResAnsData))
	{
        $AnsSrNo++;
        $PrefAnsSrNo=$SrNoPrefix.$AnsSrNo;
        extract($GetAnsData);
        $AnsBNo=$BNoPrefix."".encode("11", $EsId, $EfId, $ExmId);
        $AnsUniqBarcode=encode("33", $EfRollNo, $EsId, $ExmId);
        $AnsExmBarcode=encode("33", $EsId, $EfId, $ExamValue);
        $ExmBarcode1="1".$ExmBarcode;
        $ExmBarcode2="2".$ExmBarcode;
        $ExmBarcode3="3".$ExmBarcode;
        $ChildEsId=GetChildEsId($EsId);
        
        $SqlAnsInsert="INSERT INTO `AnsExmPrintMaster`(`AnsId`, `SnNo`, `ExmId`, `ExmCentId`, `CapCentId`, `CollegeId`, `EmId`, `EsId`, `ChildEsId`, `AnsSrNo`, `AnsBNo`, `AnsUniqBarcode`, `AnsExmBarcode`, `AnsBundleNo`, `AnsStat`, `EntryStat`, `EntryBy`, `EntryTime`, `EfRgId`, `EfId`, `EfRollNo`) VALUES ('', '$SnNo', '$ExmId', '$EfCent', '0', '$CgId', '$EmId', '$EsPSubId', '$ChildEsId', '$PrefAnsSrNo', '$AnsBNo', '$AnsUniqBarcode', '$AnsExmBarcode', '0', '1', '1', '$EntryBy', '$EntryTime', '$RgNo', '$EfId', '$EfRollNo')";
        $ResAnsInsert=fexecute($SqlAnsInsert);

        $SqlUpdExmForm="update ExamForms set EfAnsStat='1' where EfId='$EfId' limit 1";
        $ResUpdExmForm=fexecute($SqlUpdExmForm);
    }
   
    $SqlLockCounter="update counter set CounterLock='0', Counter='$AnsSrNo' where ExmId='-11' and CounterFor='AnsSrNo' and CounterLock!='0' and EmId='-11' limit 1";
    $ResLockCounter=fexecute($SqlLockCounter);
}

function GetEntranceExmValidation($CfFcId,$LevelId,$CoId,$sel_session,$EntTyp,$sel_stu_cate,$sel_ph,$CetName)
{
    $loop=3;
    $SnSrNo=GetSnSrNo($sel_session);
    for($i=3;$i>=$loop;$i--)
    {
		if($i=='1')
		{
			$CouLvlIcrRegnMarkValidCondi="and FcId like '%|$CfFcId|%' ";
		}
		elseif($i=='2') 
		{
			$CouLvlIcrRegnMarkValidCondi="and FcId like '%|$CfFcId|%' and CfLevelId like '%|$LevelId|%' ";
		}
		elseif($i=='3') 
		{
			$CouLvlIcrRegnMarkValidCondi="and FcId like '%|$CfFcId|%' and CfLevelId like '%|$LevelId|%' and CfCoId='%|$CoId|%' ";
		}

		$CouLvlIcrRegnMarkValidCondi=$CouLvlIcrRegnMarkValidCondi." and MarkLvl='$i' and MarkStat='1' and EntTyp='$EntTyp'  order by MarkId desc limit 1";
		$sqlIcrRegnMarkValid="SELECT MinMarks,MaxMarks,Extra1,StuCate,StuPhyHand FROM `IcrRegnMarkValid` where SnNo='$sel_session' $CouLvlIcrRegnMarkValidCondi";
		$resIcrRegnMarkValid=fexecute($sqlIcrRegnMarkValid);
	    $numrowsIcrRegnMarkValid=mysqli_num_rows($resIcrRegnMarkValid);
	    if($numrowsIcrRegnMarkValid=='0')
	    {
	   		$PrevSnNo=get_val("select SnNo from IcrRegnMarkValid where SnSrNo < '$SnSrNo' $CouLvlIcrRegnMarkValidCondi","SnNo");
	   		$sqlIcrRegnMarkValid= "SELECT MinMarks,MaxMarks,Extra1,StuCate,StuPhyHand FROM `IcrRegnMarkValid` where SnNo='$PrevSnNo' $CouLvlIcrRegnMarkValidCondi";
	   		$resIcrRegnMarkValid=fexecute($sqlIcrRegnMarkValid);
	   		$numrowsIcrRegnMarkValid=mysqli_num_rows($resIcrRegnMarkValid);
	   		if($numrowsIcrRegnMarkValid=='0')
	   		{
	   			$loop--;
	   			$loop; 
	   		}
	   		else
	   		{
				   $loop=$i;   
	   		}
	   }
	   else
	   {
	   		$loop=$i; 
	   }
    } 
    $sqlIcrRegnMarkValid;
	$dataIcrRegnMarkValid=farray_fetch($resIcrRegnMarkValid);

	$MaxMarks=$dataIcrRegnMarkValid['MaxMarks'];
	$ArrStuCate=explode('|',$dataIcrRegnMarkValid['StuCate']);
	$ArrStuPhyHand=explode('|',$dataIcrRegnMarkValid['StuPhyHand']);
	$ArrMinMarks=explode('|',$dataIcrRegnMarkValid['MinMarks']);
	$ArrOfExtra1=(explode('|', $dataIcrRegnMarkValid['Extra1']));
	$ArrIndexOfStuCate = array_keys($ArrStuCate, $sel_stu_cate);
	foreach ($ArrIndexOfStuCate as $key => $IndexOfStuCat) 
	{
		$ValStuPhyHand= $ArrStuPhyHand[$IndexOfStuCat];
		if($ValStuPhyHand==$sel_ph)
		{
			$keyForMinMk=$IndexOfStuCat;
		}
    }
    
    $MinMarks=$ArrMinMarks[$keyForMinMk];
    unset($TotSumMks);
    foreach ($ArrOfExtra1 as $ArrOfExtra1key => $ArrOfEx) 
    {
        $TotSumMks[]=$_REQUEST[$ArrOfEx];
    }
     $total=array_sum($TotSumMks);
    
    if($EntTyp=='1')
    {
        $MsgCondiAlert="Total Marks";
    }
    elseif($EntTyp=='2')
    {
        $MsgCondiAlert=$CetName." Marks";
    }
    elseif($EntTyp=='3')
    {
        $MsgCondiAlert=$CetName." Percentile";
    }
	if($total > $MaxMarks)
	{
		new_alert('fa fa-warning', 'WARNING',$MsgCondiAlert." Should Not Be Greater Than ".$MaxMarks, 'Red', 'close','','','','',"");?>
		<script type="text/javascript">
			var EmptyArr = [<?php echo '"#'.implode('","#', $ArrOfExtra1).'"' ?>];
			for (var i = 0; i < EmptyArr.length; i++) 
			{
				$(EmptyArr[i]).val('');
			}
		</script><?exit();
	}
	elseif($total < $MinMarks )
	{
		new_alert('fa fa-warning', 'WARNING',$MsgCondiAlert." Should Not Be Less Than ".$MinMarks, 'Red', 'close','','','','',"");?>
		<script type="text/javascript">
			var EmptyArr = [<?php echo '"#'.implode('","#', $ArrOfExtra1).'"' ?>];
			for (var i = 0; i < EmptyArr.length; i++) 
			{
			    $(EmptyArr[i]).val('');
			}
		</script><?exit();
    }
}

function ChkEvaluationCriteria($EmEvalCrit,$EmEvalDeviation,$EsPassMarks,$EsMaxMarks,$ExmInfo,$AfId,$EfId)
{
    unset($GetAllMarksArr);
    if($EmEvalCrit=='7')//Two evaluation, if difference between two evaluations is greater than deviation % then go for third evaluation
    {
        $ArrayOfEvaluations=['E1','E2'];
    }
    elseif($EmEvalCrit=='8')//Two evaluation, if difference between two evaluations is greater than deviation % & one evaluatior has given 0 marks then go for third evaluation
    {
        $ArrayOfEvaluations=['E1','E2'];
    }

    $SqlMarks="select Marks, EvalType from CtStuMarkEntry where MarksId='$ExmInfo' and AfId='$AfId' and EfId='$EfId' and EvalType IN ( '" . implode($ArrayOfEvaluations, "', '") . "' ) order by Id desc";
    $ResMarks=fexecute($SqlMarks);
    while($GetMarks=farray_fetch($ResMarks))
    {
        extract($GetMarks);
        if(!in_array($EvalType,$ArrOfComb))
        {
            $ArrOfMarks[]=$Marks;
            $ArrOfComb[]=$EvalType;
        }
    }

    //Deviation Calculation
    $ThresholdValue=(($EsMaxMarks*$EmEvalDeviation)/100);

    if($EmEvalCrit=='7' and sizeof($ArrOfMarks)==sizeof($ArrOfComb))
    //Two evaluation, if difference between two evaluations is greater than deviation % then go for third evaluation
    {
        if(abs($ArrOfMarks[0]-$ArrOfMarks[1])>$ThresholdValue)
        {
            $ArrOfResponse=['1','<font color="red">Answersheet Eligible For Third Evaluation. </font>','E3'];
        }
    }
    elseif($EmEvalCrit=='8' and sizeof($ArrOfMarks)==sizeof($ArrOfComb) and in_array('0',$ArrOfMarks))
    //Two evaluation, if difference between two evaluations is greater than deviation % & one evaluator has given 0 marks then go for third evaluation
    {
        if(abs($ArrOfMarks[0]-$ArrOfMarks[1])>$ThresholdValue)
        {
            $ArrOfResponse=['1','<font color="red">Answersheet Eligible For Third Evaluation. </font>','E3'];
        }
    }
    
    return $ArrOfResponse;
}

function RunEvaluationCriteria($EmEvalCrit,$EmEvalDeviation,$EsPassMarks,$EsMaxMarks,$ExmInfo,$AfId,$EfId)
{
    unset($GetAllMarksArr);
    
    
    if($EmEvalCrit=='8')//Three Evaluation With Mean of Best of Two
    {
        $ArrayOfEvaluations=['E1','E2','E3'];
    }
    else
    {
        echo "Evaluation Criteria Not Defined";
        die();
    }

    $NotEligibleForFinalMarks='False';
    $SqlMarks="select Marks, EntryFlag, EvalType from CtStuMarkEntry where MarksId='$ExmInfo' and AfId='$AfId' and EfId='$EfId' and EvalType IN ( '" . implode($ArrayOfEvaluations, "', '") . "' )  order by Id desc";
    $ResMarks=fexecute($SqlMarks);
    while($GetMarks=farray_fetch($ResMarks))
    {
        extract($GetMarks);
        if(!in_array($EvalType,$AlreadyCheckedEvalTypes))
        {
            if($EntryFlag=='E')
            {
                $AlreadyCheckedEvalTypes[]=$EvalType;
                $ArrOfMarks[]=$Marks;
            }

            if($EntryFlag!='E' and $NotEligibleForFinalMarks=='False')
            {
                $NotEligibleForFinalMarks='True';
            }
        }
    }

    if($NotEligibleForFinalMarks!='True')
    {
        if($EmEvalCrit=='8')
        {
            $FinalMarks=max($ArrOfMarks);
        }
    }
    else
    {
        $FinalMarks='NAN';
    }
    return $FinalMarks;
}

function UploadAttendanceEntry($SnNo, $SnSrNo, $ExmId, $ExmSrNo, $EmId, $EsId, $EsThPr, $CgId, $RgNo, $AfId, $StuAttEntry, $AtndFlag, $EntryFlag, $EntryUser, $EntryTime)
{
    $checkUploaded = "SELECT * from `CtStuAtendMaster` where SnNo='$SnNo' and ExmId='$ExmId' and EmId='$EmId' and EsId='$EsId' and EsThPr='$EsThPr' and CgId='$CgId' and RgNo='$RgNo' and AfId='$AfId'";
    $QchkUplod = fexecute($checkUploaded);
    $ResRows = fnum_rows($QchkUplod);

    if($ResRows > 0)
    {
        if($AtndPrcnt != $StuAttEntry)
        {
            $WrkFlwId=CheckCondWrkFLwId($ExmSrNo,$EmId,'2','1');
            if($WrkFlwId=='5' or $WrkFlwId=='3')
            {
                //function to delete hallticket if attendance changed.
                RemoveWrkFlwRecord($WrkFlwId,$ExmId,$EmId,$RgNo,'|ATND');
            }
        }
        $UpdateAtt ="UPDATE CtStuAtendMaster SET AtndPrcnt='$StuAttEntry',AtndFlag='$AtndFlag',EntryUser='$EntryUser',EntryTime='$EntryTime' WHERE SnNo='$SnNo' and ExmId='$ExmId' and EmId='$EmId' and EsId='$EsId' and EsThPr='$EsThPr' and RgNo='$RgNo' and AfId='$AfId'";
        return $ResUpdate = fexecute($UpdateAtt); 
    }
    else
    {
        $AttendIns="insert into `CtStuAtendMaster` (`SnNo`, `SnSrNo`, `ExmId`, `ExmSrNo`, `EmId`, `EsId`, `EsThPr`, `CgId`, `RgNo`, `AfId`, `AtndPrcnt`, `AtndFlag`, `EntryFlag`, `EntryUser`, `EntryTime`) values ('$SnNo', '$SnSrNo', '$ExmId', '$ExmSrNo', '$EmId', '$EsId', '$EsThPr', '$CgId', '$RgNo', '$AfId', '$StuAttEntry', '$AtndFlag', '$EntryFlag', '$EntryUser', '$EntryTime')"; 
        return $ResAttendIns=fexecute($AttendIns); 
    }
}

//function to add login details using SSO
function SsoLogin($SsoUrl, $Token, $Name, $MobileNo, $EmailId, $UserName, $Password, $RequestMode, $UserRoleId, $UserStatus)
{
    $Name=urlencode(trim($Name));
    $SsoApiUrl=$SsoUrl."?token=".$Token."&email=".$EmailId."&name=".$Name."&password=".$Password."&username=".$UserName."&usergroup=".$UserRoleId."&reqtype=".$RequestMode."&usergroup=".$UserRoleId."&block=".$UserStatus."&mobile=".$MobileNo;
    $ch = curl_init();
    curl_setopt($ch, CURLOPT_URL, $SsoApiUrl);
    curl_setopt($ch, CURLOPT_HTTPHEADER, array('Content-Type: application/json'));
    curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, false);
    curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
    $HttpCode=curl_getinfo($ch, CURLINFO_HTTP_CODE);
    $CurlError=curl_error($ch);
    $JsonDataString=curl_exec($ch);
    $ArrayData=json_decode($JsonDataString, true);
    curl_close($ch);
    return $ArrayData;
}

//function to get the ordinance rule as per sequence in which it has to be applied during result processing
function OrdinanceMaster($ExmId,$ExmSrNo,$FcId,$CrId,$BrId,$EmId)
{
    $GetCoLvl=get_val("select CfLevelId from Courses where CfCoId='$CrId' limit 1","CfLevelId");
    $RecentExmId=get_val("select ExmId from OrdinanceAssign where ExmSrNo<='$ExmSrNo' and MasterId='|$FcId|$GetCoLvl|$CrId|$BrId|$EmId|' and OrAsStat='1' and EntryStat='E' order by OrAsId desc limit 1","ExmId");
    $SqlAssignOrdinance="select OrAsOrdId from OrdinanceAssign where ExmId='$RecentExmId' and MasterId='|$FcId|$GetCoLvl|$CrId|$BrId|$EmId|' and OrAsStat='1' and EntryStat='E' order by OrAsSeq";
    $ResAssignOrdinance=fexecute($SqlAssignOrdinance);
    while($GetAssignOrdinance=farray_fetch($ResAssignOrdinance))
    {
        extract($GetAssignOrdinance);
        $SqlOrdinanceMaster="select a.OrdinanceName, a.OrdinanceCode, a.OrdinanceShortDesc, a.OrdinanceAction, b.OrdGraceStudType, b.OrdGraceLimit1, b.OrdGraceLimit2, b.OrdGraceLimit3, b.OrdSubCount, b.OrdHeadCount, b.OrdGraceLogic from OrdinanceMaster as a inner join OrdinanceRule01 as b on a.OrdinanceId=b.OrdinanceId where b.OrdStat='1' and b.EntryStat='E' and a.OrdinanceStat='1' and a.OrdinanceId='$OrAsOrdId' order by OrdinanceSequence";
        $ResOrdinanceMaster=fexecute($SqlOrdinanceMaster);
        while($GetOrdinanceMaster=farray_fetch($ResOrdinanceMaster))
        {
            extract($GetOrdinanceMaster);
            $SetOfData[]=array("OrdName"=>$OrdinanceName,"OrdCode"=>$OrdinanceCode, "OrdinanceShortDesc"=>$OrdinanceShortDesc, "OrdAction"=>$OrdinanceAction, "OrdGraceStudType"=>$OrdGraceStudType, "OrdGraceLimit1"=>$OrdGraceLimit1, "OrdGraceLimit2"=>$OrdGraceLimit2, "OrdGraceLimit3"=>$OrdGraceLimit3, "OrdSubCount"=>$OrdSubCount, "OrdHeadCount"=>$OrdHeadCount, "OrdGraceLogic"=>$OrdGraceLogic);
        }
    }
    return $SetOfData;
}

// function to generate enrollment serial number 
/* function GenerateEnrollNoOld($SnNo,$EmId,$CgId,$StuId)
{
    //check for duplicate counter for

    $ChkDupEnrollSrNo=get_val("select CId from counter where CSnNo='$SnNo' and CounterFor='EnrollSrNo' limit 1","CId");
    if($ChkDupEnrollSrNo=='')
    {
        $InsEnrollSrNoCounter="insert into counter (`CSnNo`, `ExmId`, `CfCoId`, `CgCode`, `CgId`, `CoCode`, `EmId`, `CounterFor`, `Counter`, `CounterLock`) values ('$SnNo', '-11', '-11', '-11', '-11', '-11', '-11', 'EnrollSrNo', '1', '0')"; 
        $ResEnrollSrNoCounter=fexecute($InsEnrollSrNoCounter);
    }

    //fetch snyear out of the function and pass it as a parameter
    $SnYear=get_val("select SnYear from Sessions where SnNo='$SnNo' limit 1","SnYear");
    $A= substr($SnYear,2,2);
    $B= substr($SnYear,7,9);
    
    $AcdYear= $A.$B; 
    $k=3;
    $Lock=rand();
    
    for($i=0;$i<$k;$i++)
    {
        $SqlLockCounter="update counter set CounterLock='$Lock' where CSnNo='$SnNo' and CounterFor='EnrollSrNo' and CounterLock='0' and EmId='-11' limit 1";
        $ResLockCounter=fexecute($SqlLockCounter);

        $GetLockStat=get_val("select CounterLock from counter where CSnNo='$SnNo' and CounterFor='EnrollSrNo' and CounterLock!='0' and EmId='-11' limit 1","CounterLock");
        if($GetLockStat!=$Lock)
        {
            $k=$k+1;
        }
        elseif($GetLockStat==$Lock)
        {
            $k=0;
            $EnrollSrNoCounter=get_val("select Counter from counter where CSnNo='$SnNo' and CounterFor='EnrollSrNo' and CounterLock!='0' and EmId='-11' limit 1","Counter");
            
        }
    }
	
	$GetUniCode=get_val("select UnivBoardCode from UnivBoardMaster where UnivBoardIsHome='1' limit 1","UnivBoardCode");
    $GetUniId=get_val("select UnivBoardDisId from UnivBoardMaster where UnivBoardIsHome='1' limit 1","UnivBoardDisId");
   
    // NO NEED OF THOS QUERY, ADD UNIQUE ID AS A PARAMETER IN FUNCTION INSTEAD
    // NO NEED TO FETCH StuRgNo column, not used below
    $SqlTabStuPersonal="select distinct(a.StuUniqId), a.StuId, a.StuRgNo, a.StuFirstNameEng, a.StuMidNameEng, a.StuLastNameEng, a.StuGender, a.StuBirthDate, a.EntryStat, a.RejectStat, a.StuWrkFlwMode, b.StuAcadFacId, b.StuAcadCoId, b.StuAcadCgId from TabStuPersonal as a inner join TabStuAcademic as b on a.StuUniqId=b.StuUniqId and a.StuStat=b.StuStat and a.StuSnNo='$SnNo' and a.StuStat='1' and b.StuAcadEmId='$EmId' and b.StuAcadCgId='$CgId' and a.StuStat='1' and b.StuStat='1' and a.StuId='$StuId' and StuEnrollNo is null";
    $ResTabStuPersonal=fexecute($SqlTabStuPersonal);
    while($GetResult=farray_fetch($ResTabStuPersonal))
    {
        extract($GetResult);
        $paddedNum = sprintf("%06d", $EnrollSrNoCounter);
        $EnrollNumber= $GetUniCode.$GetUniId."W".$B.$paddedNum;
        if(PARAM_CONFIG_MODE=="SRTMU")
        {
            //extra --> add this into function parameter
            $GetFacCode=get_val("select FcCode from Faculty where CfFacId='$StuAcadFacId' limit 1","FcCode");

            //extra --> add this into function parameter
            $GetCoCode=get_val("select CoCode from Courses where CfCoId='$StuAcadCoId' limit 1","CoCode");

            //extra --> add this into function parameter
            $GetClgCode=get_val("select CgCode from Colleges where CgId='$StuAcadCgId' limit 1","CgCode");

            //extra --> add this into function parameter
            $GetEmSrNo=get_val("select EmSrNo from Exams where EmId='$StuAcadEmId' limit 1","EmSrNo");
            
            $ClgCode=substr($GetClgCode,2,10);
            //$EnrollNumber= $GetFacCode.$GetCoCode.$B.$GetClgCode.$StuGender.$paddedNum;

            $EnrollNumber= "T".$GetCoCode.$GetEmSrNo.$B.$ClgCode.$paddedNum;
        }
        $UpdateTabStuPersonal="update TabStuPersonal set StuEnrollNo='$EnrollNumber' where StuSnNo='$SnNo' and StuUniqId='$StuUniqId' and StuId='$StuId'";
        $ResUpdate=fexecute($UpdateTabStuPersonal);
        ++$EnrollSrNoCounter;
    }
    
    $SqlLockCounter="update counter set CounterLock='0', Counter='$EnrollSrNoCounter' where CSnNo='$SnNo' and CounterFor='EnrollSrNo' and CounterLock!='0' and EmId='-11' limit 1";
    $ResLockCounter=fexecute($SqlLockCounter);
} */

/* New function optimized by reducing get_val   date: 23-2-21  by pooja supe */
function GenerateEnrollNo($SnNo,$EmId,$CgId,$StuId,$StuUniqId,$GetFacCode,$GetCoCode,$GetEmSrNo,$SnYear,$GetUniCode,$GetUniId)
{
    //check for duplicate counter for
    if (PARAM_CONFIG_MODE=='KKH')
    { 
        $LockCounterCondi = " and CoCode = '$GetCoCode'";
        $SerialNopadd = "%05d";
    }
    else
    { 
        $LockCounterCondi = "  and EmId='-11'"; 
        $SerialNopadd = "%06d";
    }

    if (PARAM_CONFIG_MODE=='KKH') 
    {
        $ChkDupEnrollSrNo=get_val("select CId from counter where CSnNo='$SnNo' and CoCode = '$GetCoCode' and CounterFor='EnrollSrNo' limit 1","CId");
    }
    else
    {
        $ChkDupEnrollSrNo=get_val("select CId from counter where CSnNo='$SnNo' and CounterFor='EnrollSrNo' limit 1","CId");
    }

    if($ChkDupEnrollSrNo=='')
    {
        if (PARAM_CONFIG_MODE=='KKH') 
        {
            $InsEnrollSrNoCounter="insert into counter (`CSnNo`, `ExmId`, `CfCoId`, `CgCode`, `CgId`, `CoCode`, `EmId`, `CounterFor`, `Counter`, `CounterLock`) values ('$SnNo', '-11', '-11', '-11', '-11', '$GetCoCode', '-11', 'EnrollSrNo', '1', '0')";
        }
        else
        {
            $InsEnrollSrNoCounter="insert into counter (`CSnNo`, `ExmId`, `CfCoId`, `CgCode`, `CgId`, `CoCode`, `EmId`, `CounterFor`, `Counter`, `CounterLock`) values ('$SnNo', '-11', '-11', '-11', '-11', '-11', '-11', 'EnrollSrNo', '1', '0')"; 
        }
        $ResEnrollSrNoCounter=fexecute($InsEnrollSrNoCounter);
    }

    $A= substr($SnYear,2,2);
    $B= substr($SnYear,7,9);
    $AcdYear= $A.$B; 
    $k=3;
    $Lock=rand();
    
    for($i=0;$i<$k;$i++)
    {
        $SqlLockCounter="update counter set CounterLock='$Lock' where CSnNo='$SnNo' and CounterFor='EnrollSrNo' and CounterLock='0' $LockCounterCondi limit 1";
        $ResLockCounter=fexecute($SqlLockCounter);

        $GetLockStat=get_val("select CounterLock from counter where CSnNo='$SnNo' and CounterFor='EnrollSrNo' and CounterLock!='0' $LockCounterCondi limit 1","CounterLock");

        if($GetLockStat!=$Lock)
        {
            $k=$k+1;
        }
        elseif($GetLockStat==$Lock)
        {
            $k=0;
            $EnrollSrNoCounter=get_val("select Counter from counter where CSnNo='$SnNo' and CounterFor='EnrollSrNo' and CounterLock!='0' $LockCounterCondi limit 1","Counter");
        }
    }

    $paddedNum = sprintf($SerialNopadd, $EnrollSrNoCounter);
    $EnrollNumber= $GetUniCode.$GetUniId."W".$B.$paddedNum;
    if(PARAM_CONFIG_MODE=="SRTMU")
    {
        $ClgCode=substr($GetClgCode,2,10);
        //$EnrollNumber= $GetFacCode.$GetCoCode.$B.$GetClgCode.$StuGender.$paddedNum;
        $EnrollNumber= "T".$GetCoCode.$GetEmSrNo.$B.$ClgCode.$paddedNum;
    }
    elseif (PARAM_CONFIG_MODE=='KKH') 
    {
        // summer or winter 1/2
        $EmSn = get_val("SELECT ExamSn FROM Sessions WHERE SnNo=$SnNo LIMIt 1","ExamSn");
        // first 2 digit of code
        $CourseCode = substr($GetCoCode,0,2);
        $EnrollNumber = $B.$EmSn.$CourseCode.$paddedNum;
    }
    $UpdateTabStuPersonal="update TabStuPersonal set StuEnrollNo='$EnrollNumber' where StuSnNo='$SnNo' and StuUniqId='$StuUniqId' and StuId='$StuId'";
    $ResUpdate=fexecute($UpdateTabStuPersonal);

    ++$EnrollSrNoCounter;
    $SqlLockCounter="update counter set CounterLock='0', Counter='$EnrollSrNoCounter' where CSnNo='$SnNo' and CounterFor='EnrollSrNo' and CounterLock!='0' $LockCounterCondi limit 1";
    $ResLockCounter=fexecute($SqlLockCounter);
}

// Function to Generate Application Serial Number 
function GenerateStuAppNo($SnNo,$EmId,$CgId,$StuUniqId,$StuId)
{
    //check for duplicate counter for
    $ChkDupStuAppSrNo=get_val("select CId from counter where CSnNo='$SnNo' and CounterFor='StuAppSrNo' limit 1","CId");
    if($ChkDupStuAppSrNo=='')
    {
        $InsStuAppSrNoCounter="insert into counter (`CSnNo`, `ExmId`, `CfCoId`, `CgCode`, `CgId`, `CoCode`, `EmId`, `CounterFor`, `Counter`, `CounterLock`) values ('$SnNo', '-11', '-11', '-11', '-11', '-11', '-11', 'StuAppSrNo', '1', '0')";
        $ResStuAppSrNoCounter=fexecute($InsStuAppSrNoCounter);
    }

    if (APPNO_DUAL_FORM=="1") //1:SAME FOR ALL  APPLICATION
    {
       $PrevAppNo = get_val("SELECT StuAppNo from TabStuPersonal where StuUniqId='$StuUniqId' and StuStat='1' limit 1","StuAppNo");
        if ($PrevAppNo!="") 
        {
            $Flag = "1";
        }
        else
        {
            $Flag = "2";
        }
    }
    elseif(APPNO_DUAL_FORM=="2" or APPNO_DUAL_FORM=="3")//2: DIFFERENT FOR ALL APPLICATION,3: Dual Admission Not Applicable
    {
        $Flag = "2";
    }

    if ($Flag=="2") 
    {
    
        $SnYear=get_val("select SnYear from Sessions where SnNo='$SnNo' limit 1","SnYear");
        $A= substr($SnYear,2,2);
        $B= substr($SnYear,7,9);
        
        if(PARAM_CONFIG_MODE=="PAHSU")
    	{
    		$AcdYear= $B;
    	}
    	else{
    		$AcdYear= $A.$B;
    	}
        $k=3;
        $Lock=rand();
        
        for($i=0;$i<$k;$i++)
        {
            $SqlLockCounter="update counter set CounterLock='$Lock' where CSnNo='$SnNo' and CounterFor='StuAppSrNo' and CounterLock='0' and EmId='-11' limit 1";
            $ResLockCounter=fexecute($SqlLockCounter);

            $GetLockStat=get_val("select CounterLock from counter where CSnNo='$SnNo' and CounterFor='StuAppSrNo' and CounterLock!='0' and EmId='-11' limit 1","CounterLock");
            if($GetLockStat!=$Lock)
            {
                $k=$k+1;
            }
            elseif($GetLockStat==$Lock)
            {
                $k=0;
                $StuAppSrNoCounter=get_val("select Counter from counter where CSnNo='$SnNo' and CounterFor='StuAppSrNo' and CounterLock!='0' and EmId='-11' limit 1","Counter");
                
            }
        }
	
    }
	
    $SqlTabStuPersonal="SELECT a.StuSnNo,a.StuId,a.StuUniqId from  TabStuPersonal as a  join TabStuAcademic as b on a.StuUniqId=b.StuUniqId  and a.StuStat=b.StuStat and a.StuId=b.StuId where a.StuSnNo='$SnNo' and a.StuStat='1' and b.StuAcadEmId='$EmId' and b.StuAcadCgId!='0' and a.StuAppNo=''  and a.StuUniqId='$StuUniqId' and b.StuId='$StuId' limit 1";

    $ResTabStuPersonal=fexecute($SqlTabStuPersonal);
    ///while($GetResult=farray_fetch($ResTabStuPersonal))
    $GetResult=farray_fetch($ResTabStuPersonal);
    extract($GetResult);
	if(PARAM_CONFIG_MODE=="PAHSU")
	{
		$paddedNum = sprintf("%06d", $StuAppSrNoCounter);
	}
	else{
		$paddedNum = sprintf("%05d", $StuAppSrNoCounter);
	}

    if ($Flag=="1") 
    {
        $StuAppNumber = $PrevAppNo; 
    }
    elseif($Flag == "2")
    {
        $StuAppNumber=$AcdYear.$paddedNum; 
    }

    $UpdateTabStuPersonal="update TabStuPersonal set StuAppNo='$StuAppNumber' where StuSnNo='$SnNo' and StuUniqId='$StuUniqId' and StuAppNo='' and StuId='$StuId' ";
    $ResUpdate=fexecute($UpdateTabStuPersonal);// and StuId='$StuId'
    ///++$StuAppSrNoCounter;
   
    
    if($Flag == "2")
    {
        ++$StuAppSrNoCounter;
        $SqlLockCounter="update counter set CounterLock='0', Counter='$StuAppSrNoCounter' where CSnNo='$SnNo' and CounterFor='StuAppSrNo' and CounterLock!='0' and EmId='-11' limit 1";
        $ResLockCounter=fexecute($SqlLockCounter);
    }
}

function CurrencyType($CurType)//For Fees Module
{
    if ($CurType=="1") 
    {
        $CurIcon = '<i class="fa fa-inr" aria-hidden="true"></i>';           
    }
    elseif ($CurType=="2") 
    {
        $CurIcon = '<i class="fa fa-usd" aria-hidden="true"></i>'; 
    }
    else
    {
        $CurIcon = '';
    }
    return $CurIcon;
}

function GetSchemeWiseFee ($SnSrNo,$FcId,$CfCoId,$CfBrId,$EmId,$Gender,$StudentCategory,$IsHandicap,$CollegeStatus,$SocialReservation,$ClgType,$StuAppNo,$StudentNationality,$DispalyBtn,$isTotal,$IsHomeUniv,$IsHomeState,$IsHomeDist,$ReturnArrays,$StuAdmScheme)
{
    if ($ReturnArrays=="True") 
    {
        $DisplayTable = "style='display:none!important;'";
    }
    else
    {
        $DisplayTable = "";
    }

    $ClgStatCondi="";

    if (ADM_FEES_BASED_ON_CLG_STATUS=="True") 
    {
    	if($CollegeStatus!="")
    	{
    		$ExpldClgStat = array_filter(explode("|", $CollegeStatus));
	    	$ColgStatus = $ExpldClgStat[1];
	    	$ClgStatCondi = " and ClgStat='$ColgStatus'";
    	}
    }

    $MinInstPerc=get_val("SELECT AdmFeeMinInst FROM `AdmFeeMaster` WHERE `SnSrNo`>='$SnSrNo' AND `FcId`='$FcId' AND `CfCoId`='$CfCoId' AND `CfBrId`='$CfBrId' AND `EmId`='$EmId' AND `AdmFeeStat`='1' AND `EntryStat`='1' $ClgStatCondi","AdmFeeMinInst");

    $GetSchemeId=get_val("SELECT FeeSchmId FROM `AdmFeeMaster` WHERE `SnSrNo`>='$SnSrNo' AND `FcId`='$FcId' AND `CfCoId`='$CfCoId' AND `CfBrId`='$CfBrId' AND `EmId`='$EmId' AND `AdmFeeStat`='1' AND `EntryStat`='1' $ClgStatCondi","FeeSchmId");
    //Get scheme id
    $GetSchemeName=get_val("select FeeSchmName from AdmFeeSchmMaster where FeeSchmId='$GetSchemeId' limit 1","FeeSchmName");

            if ($IsHandicap<=0)
            {
                $HandiValue = "2";//NO
            }
            else
            {
                $HandiValue = "1";//YES
            }

            if ($IsHomeUniv=="1") //Is Home University
            {
                $IsHomeUniv = true;
            }
            else
            {
                $IsHomeUniv = false;
            }

            if ($IsHomeState=="27") //Is Home State
            {
                $IsHomeState = true;
            }
            else
            {
                $IsHomeState = false;
            }

            if ($IsHomeDist=="1") //Is Home District
            {
                $IsHomeDist = true;
            }
            else
            {
                $IsHomeDist = false;
            }

            $IsHomeCountry = get_val("SELECT CountryHome FROM `CtCountryMaster` where CountryId='$StudentNationality' and CountryStat='1' and EntryStat='E' limit 1","CountryHome");

            if ($IsHomeCountry=="1") //Is Home Country
            {
                $IsHomeCountry = true;
            }
            else
            {
                $IsHomeCountry = false;
            }

            ///if ($StudentNationality=="77" OR $StudentNationality=="") 
            if ($IsHomeCountry) 
            {
                ///$StuTypeCondi = "  AND `AdmStuType` NOT LIKE '%|NRI|%'";
                ///if($IsHomeUniv AND $IsHomeDist) 
                if($IsHomeUniv) 
                {
                    // maharashtra + home univ
                    $StuTypeCondi ="  AND `AdmStuType` like '%|MS|%' AND `AdmStuStat` like '%|1|%'";
                }
                elseif($IsHomeState)
                {
                    $StuTypeCondi ="  AND `AdmStuType` like '%|MS|%' AND `AdmStuStat` like '%|2|%'";
                
                }
                else
                {
                    $StuTypeCondi ="  AND `AdmStuType`like '%|OMS|%' AND `AdmStuStat` like '%|3|%'";
                }
            }
            else
            {
                $StuTypeCondi = "  AND `AdmStuType`='|NRI|'";   
            }

            
            if ($SocialReservation!="") 
            {
                $ArrSocRes = array_filter(explode("|",$SocialReservation));
                $FirstIteration='False';
                foreach($ArrSocRes as $Key => $EachSocRes)
                {
                    if($EachSocRes!='' and $FirstIteration!='True')
                    {
                        $SocResCondi = "AND ( AdmSocRes like'%|$EachSocRes|%' ";
                        $FirstIteration='True';
                    }
                    else
                    {
                        $SocResCondi = " OR AdmSocRes like'%|$EachSocRes|%' ";
                    }
                    $FinalSocResCondition = $FinalSocResCondition . $SocResCondi;
                }

                $FinalSocResCondition=$FinalSocResCondition." )";
            }
            else
            {
                $FinalSocResCondition =" AND AdmSocRes=''";
            }
            
            if($StuAdmScheme!="")
            {
                $AdmStuQuotaCondi = " AND AdmStuQuota like '%|$StuAdmScheme|%'";
            }
            
            //mamta 
            if ($isTotal == 1) 
            { 
                ?>
                <table width="100%" border="1" <?echo $DisplayTable;?>>
                <? 
            }
            else
            {
                ?>
                <table class="table" border="1" <?echo $DisplayTable;?>>
                <? 
            } 
            ?>
            <!-- mamta -->
            <?php 
            if ($isTotal == 1) 
                {   
                    ?>
                    <tr>
                        <td colspan="8" class="heading text-uppercase">
                            <center>
                            <span>FEES DETAILS</span>
                            </center>
                        </td>
                    </tr>
                    <? 
                }
            else
                { 
                    ?>
                    <thead>
                        <tr>
                            <th colspan="6"><label>Scheme Name : <?echo $GetSchemeName;?></label></th>
                        </tr>
                        <tr>
                            <th style="text-align: center;" width="6%">SrNo.</th>
                            <th style="text-align: left;">Fees Head</th>
                            <th style="text-align: center;" colspan="2">University Fees</th>
                            <th style="text-align: center;" colspan="2">College Fees</th>
                        </tr>
                    </thead>
                    <? 
                } 
            ?>
            <!-- mamta -->
            <tbody>
            <?
            $SqlHeadTyp="select CdId,CdDesc from codes where CdType='HeadType'";
            $ResHeadTyp=fexecute($SqlHeadTyp);
            unset($ArrHeadId); unset($ArrCdDesc);
            while($GetHeadTyp=farray_fetch($ResHeadTyp))
            {
                extract($GetHeadTyp);
                $ArrHeadId[]=$CdId;
                $ArrCdDesc[]=$CdDesc;
            }

            // mamta
            if ($isTotal == 1) {
            $SqlFeeHeadMaster="SELECT CdId,CdDesc FROM `codes` WHERE `CdType` LIKE '%FormType%' AND `CdCode`='AF'"; 
            }else{
            $SqlFeeHeadMaster="SELECT CdId,CdDesc FROM `codes` WHERE `CdType` LIKE '%FormType%'";
            } 

            $ResFeeHeadMaster=fexecute($SqlFeeHeadMaster);
            unset($ArrHeadMId); 
            unset($ArrHeadMDesc);
            while($GetFeeHeadMaster=farray_fetch($ResFeeHeadMaster))
            {
                extract($GetFeeHeadMaster);
                $ArrHeadMId[]=$CdId;
                $ArrHeadMDesc[]=$CdDesc;
            }
            $initialHead = "";


            foreach ($ArrHeadMId as $key => $FeeMId)
            {
                $HeadFormType = "";
                if($key == 0)
                {
                    $initialHead = "|".$FeeMId."|";
                    $HeadFormType = $initialHead;
                }
                else
                {
                    $HeadFormType = $initialHead.$FeeMId."|";
                }

                $SqlExamFeeHead = "SELECT * FROM `ExamFeesHead` where HeadFormType='$HeadFormType' and HeadStat='1' and EntryStat='E'";
                $ResExamFeeHead=fexecute($SqlExamFeeHead);
                $NumRows = mysqli_num_rows($ResExamFeeHead);
                if ($NumRows>0)
                {
                    $ShowRecords = "1";
                }
                else
                { 
                //mamta
                    $ShowRecords = "0";
                }

                if ($ShowRecords=="1")
                {
                    // mamta
                    unset($ArrLabelFess);
                    // mamta
                    ?>
                    <!-- mamta -->
                    <?php 
                    if ($isTotal == 1)
                        { }
                    else
                        { 
                    ?>
                        <!-- <tr>
                            <td colspan="6"><b><?php //echo $ArrHeadMDesc[$key];?></b></td>
                        </tr> -->
                    <? 
                        } 
                    
                    ///$ShowErrorTr = true; 
                    $ShowParentHead = 0;  
                    
                    while($GetExamFeeHead=farray_fetch($ResExamFeeHead))
                    {
                        $ExamFeeHeadId = $GetExamFeeHead['HeadId'];
                        $ExamFeeHeadName = $GetExamFeeHead['HeadName'];

                        if ($isTotal == 1) 
                        {
                            $SqlFeehead = "SELECT * FROM `AdmFeeStructure` WHERE `FeeSchmId`='$GetSchemeId' AND `AdmStuSex` like '%|$Gender|%' and `AdmStuCate` like '%|$StudentCategory|%' AND `AdmFeePhStat` like'%|$HandiValue|%' AND (`AdmSocRes` like '%$SocialReservation%') AND `AdmClgType` like '%$ClgType%' AND `AdmFeeHead`='$ExamFeeHeadId' AND `AdmFeeStat`='1' AND `EntryStat`='E' ORDER BY `AdmFeeId`";
                        }
                        else
                        {
                            //$SqlFeehead = "SELECT * FROM `AdmFeeStructure` WHERE `FeeSchmId` = '$GetSchemeId' AND `AdmStuSex` like'%|$Gender|%' and `AdmStuCate` like'%|$StudentCategory|%' AND `AdmFeePhStat`like'%|$HandiValue|%'  AND `AdmClgType` like'%$ClgType%' AND `AdmFeeHead`='$ExamFeeHeadId' AND `AdmFeeStat`='1' AND `EntryStat` = 'E' $StuTypeCondi $FinalSocResCondition";
                            $SqlFeehead = "SELECT * FROM `AdmFeeStructure` WHERE `FeeSchmId` = '$GetSchemeId' AND `AdmStuSex` like'%|$Gender|%' and `AdmStuCate` like'%|$StudentCategory|%' AND `AdmFeePhStat`like'%|$HandiValue|%'  AND `AdmClgType` like'%$ClgType%' AND `AdmFeeHead`='$ExamFeeHeadId' AND `AdmFeeStat`='1' AND `EntryStat` = 'E' $StuTypeCondi $AdmStuQuotaCondi";
                        }
                        $ResFeeHead=fexecute($SqlFeehead);
                        $NumRowsFeeHead = mysqli_num_rows($ResFeeHead);
                        $RowFeeHead=farray_fetch($ResFeeHead);
                        

                        ///if($NumRowsFeeHead > 0){ $ShowErrorTr = false; }

                        $AdmFeeId = $RowFeeHead['AdmFeeId'];
                        $AdmFeeHeadId = $RowFeeHead['AdmFeeHead'];

                        $AdmFeeHeadType = $RowFeeHead['AdmFeeHeadType'];
                        $ArrAdmFeeHeadType = array_filter(explode('|', $AdmFeeHeadType));

                        $AdmFeeAmount = $RowFeeHead['AdmFeeAmount'];
                        ///$ArrAdmFeeAmount = array_filter(explode('|', $AdmFeeAmount));
                        $ArrAdmFeeAmount = explode('|', $AdmFeeAmount);

                        $AdmCurId = $RowFeeHead['AdmFeeCurType'];
                        $AdmCurrency = CurrencyType($AdmCurId);
                        ///$AdmCurrency = get_val("SELECT CdDesc FROM `codes` WHERE CdType='CUR' and CdCode='$AdmCurId' limit 1","CdDesc");

                        $FeeLabel = get_val("select HeadName from ExamFeesHead where HeadId='$AdmFeeHeadId' and HeadStat='1' limit 1","HeadName");
                        /*$AdmFeeHeadType = get_val("select HeadType from ExamFeesHead where HeadId='$AdmFeeHeadId' and HeadStat='1' limit 1","HeadType");*/
                        // mamta
                        if ($isTotal != 1) 
                        {
                            if ($AdmFeeId!="")
                            {    
                                $ArrFeeId[]=$AdmFeeId;
                                $ArrFeeHeadId[]=$AdmFeeHeadId;
                                $ArrFeeHeadType[]=$AdmFeeHeadType;
                                $ArrFeeHeadAmount[]=$AdmFeeAmount;
                                if($ShowParentHead<1)
                                {
                                    ?>
                                        <tr>
                                            <td colspan="6"><b><?php echo $ArrHeadMDesc[$key];?></b></td>
                                        </tr>
                                    <?
                                    $ShowParentHead=1;
                                    $ParentFeesHead[]=$ArrHeadMDesc[$key];
                                } 
                                ?>
                                <tr>
                                <td align="center"><?echo ++$SrNo;?></td>
                                <td align="left"><?echo $FeeLabel;?></td>
                                <?php
                                $ChildFeesHead[]=$FeeLabel;

                                foreach ($ArrAdmFeeHeadType as $key => $SingleAdmFeeHeadType)
                                {
                                    ?>
                                    <td align="right" style="border-right: 0px!important;width:100px;"><?echo $AdmCurrency;?></td>
                                    <td align="left" style="border-left: 0px!important;"><?echo $ArrAdmFeeAmount[$key];?></td>
                                    <?
                                }
                                ?>
                                </tr>
                                <?if ($ReturnArrays!="True") {?>
                                <input type="hidden" name="ArrAdmFeeId[]" value="<?echo $AdmFeeId;?>">
                                <input type="hidden" name="ArrAdmFeesHeadId[]" 
                                value="<?echo $AdmFeeHeadId;?>">
                                <input type="hidden" name="ArrAdmFeesHeadType[]" 
                                value="<?echo $AdmFeeHeadType;?>">
                                <input type="hidden" name="ArrAdmFeeAmount[]" value="<?echo $AdmFeeAmount;?>">
                                <input type="hidden" name="AdmCurId" value="<?echo $AdmCurId;?>">
                                <?}?>
                                <?
                                $TotalUnivFees = $ArrAdmFeeAmount[1]+$TotalUnivFees;
                                $TotalColgFees = $ArrAdmFeeAmount[2]+$TotalColgFees;
                            }
                        } // if isTotal end 
                        else
                        {
                            $TotAmt = $ArrAdmFeeAmount[1]+$ArrAdmFeeAmount[2];
                            $ArrLabelFess[] = [$FeeLabel,$TotAmt,$AdmCurrency]; 
                        }
                    } //End While

                   /* if($ShowErrorTr)
                    {
                        ?>
                            <tr>
                                <td colspan="6">No Records Found...</td>
                            </tr>
                        <?
                    }*/
                    // echo "<pre>";
                    // print_r($ArrLabelFess);
                    // Horizontal Layout Code
                    if ($isTotal == 1)
                    { 
                        ?>
                        <tr> 
                            <? 
                            $TotalAmt=''; $i=0;

                        foreach ($ArrLabelFess as $key => $value)
                        { 
                            // while ($ShowRecords[$key]) 
                            // {
                            ?>
                            <td class="text-uppercase"> <b><?=$ArrLabelFess[$key][0];?></b></td>
                            <td style="width: 8%;text-align: center;">
                            <?=$ArrLabelFess[$key][2].' '.$ArrLabelFess[$key][1]; ?>
                            </td>

                            <?php 
                                $i++;
                                if ($i >= 4) {
                                $i = 0; ?>
                                </tr>
                                <tr>
                                <? }
                            $TotalAmt += $ArrLabelFess[$key][1];
                        } //foreach
                            // echo "<pre>";
                            // print_r($ArrLabelFess);
                            ?>
                            <tr>
                            <td colspan="8" style="border-bottom: 0px;">
                            <b>Total Fees : </b> <?=$AdmCurrency.' '.$TotalAmt;?>
                            </td>
                            </tr>
                    <? 
                    }
                            //} //while 
                }
            } // End Foreach
            // echo "string".$AdmCurId;
            $TotalAdmFees = $TotalUnivFees+$TotalColgFees;

            //Mamta 
            if ($isTotal != 1 AND $ReturnArrays!="True")
            {  
                if ($TotalAdmFees!="0") 
                {  
                    $MinInstAmount = $TotalAdmFees*round($MinInstPerc)/100;

                    ?>
                    <tr>
                        <td colspan="2"><b>SubTotal</b></td>
                        <td align="right" style="border-right: 0px!important;width:100px;"><?echo $AdmCurrency;?></td>
                        <td align="left" style="border-left: 0px!important;">
                            <?echo $TotalUnivFees;?>
                            <input type="hidden" name="StuAdmFeesTotUnivAmnt" value="<?echo $TotalUnivFees;?>"/>
                        </td>
                        <td align="right" style="border-right: 0px!important;width:100px;"><?echo $AdmCurrency;?></td>
                        <td align="left" style="border-left: 0px!important;">
                            <?echo $TotalColgFees;?>
                            <input type="hidden" name="StuAdmFeesTotColgAmnt" value="<?echo $TotalColgFees;?>"/>
                        </td>
                    </tr>
                    <tr>
                        <td colspan="2"><b>Total</b></td>
                        <td colspan="2" align="right" style="border-right: 0px!important;width:100px;"><?echo $AdmCurrency;?></td>
                        <td colspan="2" align="left" style="border-left: 0px!important;">
                            <b><?echo $TotalAdmFees;?></b>
                            <input type="hidden" name="StuAdmFeesTotAmnt" value="<?echo $TotalAdmFees;?>"/>
                        </td>
                    </tr>
                    <!-- <tr>
                        <td colspan="2"><b>Minimun Installment Amount :</b></td>
                        <td colspan="2" align="right" style="border-right: 0px!important;width:100px;"><?echo $AdmCurrency;?></td>
                        <td colspan="2" align="left" style="border-left: 0px!important;">
                            <b><?echo $MinInstAmount;?></b>
                            <input type="hidden" name="StuAdmFeesTotAmnt" value="<?echo $MinInstAmount;?>"/>
                        </td>
                    </tr> -->
                    <?
                }
                else
                {
                    ?>
                        <tr>
                            <td colspan="6" align="center">
                                <p style="color:red;padding: 3px;margin:0px;">No Fees Configuration Suitable For This Student Profile...</p>
                            </td>
                        </tr>
                    <?
                }
                ?>
  
                <?
                if ($DispalyBtn=='1')
                {
                    if ($_SESSION['CgId']!='' OR $_SESSION['uniq_id']!='') 
                    {
                        //if($_SESSION['uniq_id']!='' and $TotalAdmFees!='0' and $StuAppNo!='')
                        if($TotalAdmFees!='0' and $StuAppNo!='')
                        {
                        ?>
                            <tr>
                                <td colspan="2" align="center" valign="middle">
                                    <div class="form-group" style="width: 50%!important;">
                                    <?
                                    if(PAYMENT_OPTION=="2" OR PAYMENT_OPTION=="3")
                                    {
                                        $DispalyCondition = " and CdSpFlag LIKE '%|Y|%'";
                                        SelectCodes($DispalyCondition,"1","form-control input-sm","PayMode",'ajax_combo3("PayAdmFeeOnlineDetailsSave.php","#PayAdmFeeOnlineDetailForm","#SaveMsg","",".body_overlay","PayMode")',"","Offline Payment Mode",'PayModeOf');
                                        $DispalyCondition ="";
                                    }
                                    ?>
                                    </div>
                                </td>
                                <td colspan="4" align="center" valign="middle">
                                    <?if(PAYMENT_OPTION=="2" OR PAYMENT_OPTION=="3"){?>
                                    <input class="btn btn-primary btn-sm" type="button" name="btn_payoffline" id="btn_payoffline" value="Pay Offline Payment" />
                                    <?}?>
                                    <?if(PAYMENT_OPTION=="1" OR PAYMENT_OPTION=="3"){?>
                                    <input class="btn btn-primary btn-sm" type="button" name="btn_payonline" id="btn_payonline" value="Pay Online Payment"/>
                                    <?}?>
                                </td>
                            </tr>
                        <?
                        }
                    }
                }

            } // mamta
            ?>
</tbody>
</table>
<?
if ($TotalAdmFees!="0") 
{  
    $MinInstAmount = $TotalAdmFees*round($MinInstPerc)/100;
}
$CompFeeHead = get_val("SELECT AdmFeeCmpHd FROM `AdmFeeMaster` WHERE `SnSrNo`>='$SnSrNo' AND `FcId`='$FcId' AND `CfCoId`='$CfCoId' AND `CfBrId`='$CfBrId' AND `EmId`='$EmId' AND `AdmFeeStat`='1' AND `EntryStat`='1'","AdmFeeCmpHd");

$ArrCompulsoryFeeHeads = array_filter(explode("|", $CompFeeHead));

if ($ReturnArrays=="True") 
{
    $ListOfArrays = [
            "ParentFeesHead" => $ParentFeesHead,
            "ChildFeesHead" => $ChildFeesHead,
            "ArrCompulsoryFeeHeads" => $ArrCompulsoryFeeHeads,
            "ArrFeeHeadId" => $ArrFeeHeadId,
            "ArrFeeHeadType" => $ArrFeeHeadType,
            "ArrFeeHeadAmount" => $ArrFeeHeadAmount,
            "TotalAdmFees" => $TotalAdmFees,
            "MinInstAmount" => $MinInstAmount,
            "ArrFeeId" => $ArrFeeId
        ];
    //print_r($ListOfArrays);
    return $ListOfArrays;
}

}

function GetSchemeWiseFeeDetails ($SnSrNo,$FcId,$CfCoId,$CfBrId,$EmId,$Gender,$StudentCategory,$IsHandicap,$CollegeStatus,$SocialReservation,$ClgType,$StuAppNo,$StudentNationality,$IsHomeUniv,$IsHomeState,$IsHomeDist,$StuAdmScheme,$StuNonCrmCert,$StudentAdmissionMode)
{
    $ClgStatCondi="";

    if (ADM_FEES_BASED_ON_CLG_STATUS=="True") 
    {
        if($CollegeStatus!="")
        {
            $ExpldClgStat = array_filter(explode("|", $CollegeStatus));
            $ColgStatus = $ExpldClgStat[1];
            $ClgStatCondi = " and ClgStat='$ColgStatus'";
        }
    }
    
    // Get Student Category Pipe Values
    //echo "SELECT AdmCategory FROM `AdmFeeMaster` WHERE `SnSrNo`='$SnSrNo' AND `FcId`='$FcId' AND `CfCoId`='$CfCoId' AND `CfBrId`='$CfBrId' AND `EmId`='$EmId' AND `AdmFeeStat`='1' AND `EntryStat`='1' $ClgStatCondi";
    $PipeCat=get_val("SELECT AdmCategory FROM `AdmFeeMaster` WHERE `SnSrNo`='$SnSrNo' AND `FcId`='$FcId' AND `CfCoId`='$CfCoId' AND `CfBrId`='$CfBrId' AND `EmId`='$EmId' AND `AdmFeeStat`='1' AND `EntryStat`='1' $ClgStatCondi","AdmCategory");
    if(!empty($PipeCat))
    {
        // Get Index of Cat Array
        // echo "<h1>$StudentCategory</h1>";
        $CatIndex = array_search($StudentCategory,array_filter(explode('|',$PipeCat))); 

        $MinInstPerc=get_val("SELECT AdmFeeMinInst FROM `AdmFeeMaster` WHERE `SnSrNo`='$SnSrNo' AND `FcId`='$FcId' AND `CfCoId`='$CfCoId' AND `CfBrId`='$CfBrId' AND `EmId`='$EmId' AND `AdmFeeStat`='1' AND `EntryStat`='1' AND AdmCategory LIKE '%|$StudentCategory|%' $ClgStatCondi","AdmFeeMinInst");

        $ArrayMinInst = array_filter(explode('|',$MinInstPerc));
        $MinInstPerc = (int)$ArrayMinInst[$CatIndex];
    }
    else 
    {
        // Get Minimum Install Pipe Values
        $MinInstPerc=get_val("SELECT AdmFeeMinInst FROM `AdmFeeMaster` WHERE `SnSrNo`='$SnSrNo' AND `FcId`='$FcId' AND `CfCoId`='$CfCoId' AND `CfBrId`='$CfBrId' AND `EmId`='$EmId' AND `AdmFeeStat`='1' AND `EntryStat`='1' $ClgStatCondi","AdmFeeMinInst");
    }

    // Get scheme assigned to a particular fac,course,branch,exam,sn
    $GetSchemeId=get_val("SELECT FeeSchmId FROM `AdmFeeMaster` WHERE `SnSrNo`='$SnSrNo' AND `FcId`='$FcId' AND `CfCoId`='$CfCoId' AND `CfBrId`='$CfBrId' AND `EmId`='$EmId' AND `AdmFeeStat`='1' AND `EntryStat`='1' $ClgStatCondi","FeeSchmId");

    //Get scheme id
    $GetSchemeName=get_val("select FeeSchmName from AdmFeeSchmMaster where FeeSchmId='$GetSchemeId' limit 1","FeeSchmName");

    if ($IsHandicap<=0){ $HandiValue = "2"; /* NO */ }else{ $HandiValue = "1"; /*YES*/ }

    //Is Home University
    if ($IsHomeUniv=="1"){ $IsHomeUniv = true; }else{ $IsHomeUniv = false; }

    //Is Home State 
    if ($IsHomeState=="27"){ $IsHomeState = true; }else{ $IsHomeState = false; }

     //Is Home District
    if ($IsHomeDist=="1"){ $IsHomeDist = true; }else{ $IsHomeDist = false; }

    $IsHomeCountry = get_val("SELECT CountryHome FROM `CtCountryMaster` where CountryId='$StudentNationality' and CountryStat='1' and EntryStat='E' limit 1","CountryHome");

    if ($IsHomeCountry) 
    {
        $IsHomeCountry = true;
        if($IsHomeUniv) 
        {
            // maharashtra + home univ
            $StuTypeCondi ="  AND `AdmStuType` like '%|MS|%' AND `AdmStuStat` like '%|1|%'";
        }
        elseif($IsHomeState)
        {
            // maharashtra + other than home univ
            $StuTypeCondi ="  AND `AdmStuType` like '%|MS|%' AND `AdmStuStat` like '%|2|%'";
        }
        else
        {
            // out of maharashtra + out of home univ
            $StuTypeCondi ="  AND `AdmStuType`like '%|OMS|%' AND `AdmStuStat` like '%|3|%'";
        }
    }
    else
    {
        $IsHomeCountry = false;
        $StuTypeCondi = "  AND `AdmStuType`='|NRI|'";   
    }
            
    if ($SocialReservation!="") 
    {
        $ArrSocRes = array_filter(explode("|",$SocialReservation));
        $FirstIteration='False';
        foreach($ArrSocRes as $Key => $EachSocRes)
        {
            if($EachSocRes!='' and $FirstIteration!='True')
            {
                $SocResCondi = "AND ( AdmSocRes like'%|$EachSocRes|%' ";
                $FirstIteration='True';
            }
            else
            {
                $SocResCondi = " OR AdmSocRes like'%|$EachSocRes|%' ";
            }
            $FinalSocResCondition = $FinalSocResCondition . $SocResCondi;
        }

        $FinalSocResCondition=$FinalSocResCondition." )";
    }
    else
    {
        $FinalSocResCondition =" AND AdmSocRes=''";
    }

    if($StuAdmScheme!="")
    {
        $AdmStuQuotaCondi = " AND AdmStuQuota like '%|$StuAdmScheme|%'";
    }

    /*CastCategory Condition*/
    if($StudentCategory!="")
    {
        $ArrOfCastCate = array('OPEN','SC','ST'); // Some certi not require for this cat

        $stu_cate_nm = get_val("SELECT CatCode from CtCatMaster where CatId='$StudentCategory' limit 1","CatCode");

        if(!in_array($stu_cate_nm,$ArrOfCastCate))
        { 
            // if stu is other than above define ( ArrOfCastCate ) and certi not uploaded then consider stu as open cat and force other value applicable for open cat stu eg. quota value 
            if($StuNonCrmCert == '0')
            {
                $OpenCateId = get_val("SELECT CatId from CtCatMaster where CatCode='OPEN' limit 1","CatId"); // get_val ('OPEN',CateID)
                $NotAppAdmSchemeId = get_val("SELECT QuotaId from CtQuotaType where QuotaCode='OTH' limit 1","QuotaId"); // get_val ('Not Applicable',QuotaId)
                echo $CastCateCondition = " and `AdmStuCate` like'%|$OpenCateId|%'";
                $AdmStuQuotaCondi = " AND AdmStuQuota like '%|$NotAppAdmSchemeId|%'";
            }
            else
            {
                $CastCateCondition = " and `AdmStuCate` like'%|$StudentCategory|%'";
            }
        }
        else
        {
            $CastCateCondition = " and `AdmStuCate` like'%|$StudentCategory|%'";
        }
    }
    /*CastCategory Condition*/
    
    // Univ/Clg head ids
    $SqlHeadTyp="select CdId,CdDesc from codes where CdType='HeadType'";
    $ResHeadTyp=fexecute($SqlHeadTyp);
    unset($ArrHeadId); unset($ArrCdDesc);
    while($GetHeadTyp=farray_fetch($ResHeadTyp))
    {
        extract($GetHeadTyp);
        $ArrHeadId[]=$CdId;
        $ArrCdDesc[]=$CdDesc;
    }

    // All forms type Adm/Exam/Reval etc ids
    $SqlFeeHeadMaster="SELECT CdId,CdDesc FROM `codes` WHERE `CdType` LIKE '%FormType%'";
    $ResFeeHeadMaster=fexecute($SqlFeeHeadMaster);
    unset($ArrHeadMId); unset($ArrHeadMDesc);
    while($GetFeeHeadMaster=farray_fetch($ResFeeHeadMaster))
    {
        extract($GetFeeHeadMaster);
        $ArrHeadMId[]=$CdId;
        $ArrHeadMDesc[]=$CdDesc;
    }
    
    $initialHead = "";

    unset($ArrFormWiseParentFeesHead);
    unset($ArrFormWiseChildFeesHead);
    unset($ArrFormWiseFeeId);
    unset($ArrFormWiseHeadId);
    unset($ArrFormWiseHeadType);
    unset($ArrFormWiseHeadAmount);

    // All fees Types loop
    foreach ($ArrHeadMId as $key => $FeeMId)
    {
        $HeadFormType = "";
        if($key == 0)
        {
            $initialHead = "|".$FeeMId."|";
            $HeadFormType = $initialHead;
        }
        else
        {
            $HeadFormType = $initialHead.$FeeMId."|";
        }
        // Get All Heads for Particular fees eg ( |1| - adm fee ) then ( |1|2| - adm , adm+exam )
        $SqlExamFeeHead = "SELECT * FROM `ExamFeesHead` where HeadFormType='$HeadFormType' and HeadStat='1' and EntryStat='E'";
        $ResExamFeeHead=fexecute($SqlExamFeeHead);
        $NumRows = mysqli_num_rows($ResExamFeeHead);
        
        if ($NumRows>0){ $ShowRecords = "1"; }else{ $ShowRecords = "0"; }

        unset($ParentFeesHead); unset($ChildFeesHead); unset($ArrFeeId);
        unset($ArrFeeHeadId); unset($ArrFeeHeadType); unset($ArrFeeHeadAmount);

        if ($ShowRecords=="1")
        {
            $ParentFeesHead =$ArrHeadMDesc[$key]; // Form Typ
            $FormHeadsArray[$ParentFeesHead]="";

            // Fees Head Loop
            while($GetExamFeeHead=farray_fetch($ResExamFeeHead))
            {
                $ExamFeeHeadId = $GetExamFeeHead['HeadId'];
                $ExamFeeHeadName = $GetExamFeeHead['HeadName'];
                $ExamFeeHeadHeadFormType = $GetExamFeeHead['HeadFormType'];

                // Get All the defined fees against given scheme and head id
                $SqlFeehead = "SELECT * FROM `AdmFeeStructure` WHERE `FeeSchmId` = '$GetSchemeId' AND `AdmStuSex` like'%|$Gender|%'  AND `AdmFeePhStat`like'%|$HandiValue|%'  AND `AdmClgType` like'%$ClgType%' AND `AdmFeeHead`='$ExamFeeHeadId' AND `AdmFeeStat`='1' AND `EntryStat` = 'E' AND StuAdmMode LIKE '%|$StudentAdmissionMode|%' $StuTypeCondi $AdmStuQuotaCondi $FinalSocResCondition $CastCateCondition";

                $ResFeeHead=fexecute($SqlFeehead);
                $NumRowsFeeHead = mysqli_num_rows($ResFeeHead);
                $RowFeeHead=farray_fetch($ResFeeHead);

                $AdmFeeId = $RowFeeHead['AdmFeeId'];
                $AdmFeeHeadId = $RowFeeHead['AdmFeeHead'];

                $AdmFeeHeadType = $RowFeeHead['AdmFeeHeadType'];
                $ArrAdmFeeHeadType = array_filter(explode('|', $AdmFeeHeadType));

                $AdmFeeAmount = $RowFeeHead['AdmFeeAmount'];
                $ArrAdmFeeAmount = explode('|', $AdmFeeAmount);

                $AdmCurId = $RowFeeHead['AdmFeeCurType'];
                $AdmCurrency = CurrencyType($AdmCurId);

                // $FeeLabel = get_val("select HeadName from ExamFeesHead where HeadId='$AdmFeeHeadId' and HeadStat='1' limit 1","HeadName");
                $FeeLabel = $ExamFeeHeadName;

                if($AdmFeeId!="")
                {    
                    $ChildFeesHead[$AdmFeeId]=$FeeLabel;
                    $ArrFeeId[]=$AdmFeeId;
                    $ArrFeeHeadId[$AdmFeeId]=$AdmFeeHeadId;
                    $ArrFeeHeadType[$AdmFeeId]=$AdmFeeHeadType;
                    $ArrFeeHeadAmount[$AdmFeeId]=$AdmFeeAmount;

                    $ExplodeHeadAmnt = array_filter(explode("|", $ArrFeeHeadAmount[$AdmFeeId]));
                
                    $ArrOfCombineHeadAmnt[$AdmFeeId] = array_sum($ExplodeHeadAmnt);

                    foreach ($ArrAdmFeeHeadType as $key => $SingleAdmFeeHeadType)
                    {
                        $AdmCurrency;
                        $ArrOfAllHeadAmnt[] = $ArrAdmFeeAmount[$key];
                        /*$TotalUnivFees = $ArrAdmFeeAmount[1]+$TotalUnivFees;
                        $TotalColgFees = $ArrAdmFeeAmount[2]+$TotalColgFees;*/
                    }
                    // Mamta
                        $MArrAdmFee[$ParentFeesHead][$AdmFeeId] = array('Label' => $FeeLabel, 'LabelId' => $AdmFeeHeadId, 'HeadTyp' => $AdmFeeHeadType, 'PipeFeeAmount' => $AdmFeeAmount, 'PipeSumAmount' => array_sum($ExplodeHeadAmnt));     
                    // Mamta
                }
            }
            // Fees Head Loop end

            // ParentFeesHead == form typ value, ChildFeesHead == Arr of Fees Config of each head
            $FormHeadsArray[$ParentFeesHead]=  ['ParentHeads'=>$ParentFeesHead,'ChildHeads'=>$ChildFeesHead,'FeeId'=>$ArrFeeId,'HeadId'=>$ArrFeeHeadId,'HeadType'=>$ArrFeeHeadType,'HeadAmount'=>$ArrFeeHeadAmount];      
        } // if head belogs to student then show condition

        $ArrFormWiseParentFeesHead[] = $ParentFeesHead;
        $ArrFormWiseChildFeesHead[] = $ChildFeesHead;
        $ArrFormWiseFeeId[] = $ArrFeeId;
        $ArrFormWiseHeadId[] = $ArrFeeHeadId;
        $ArrFormWiseHeadType[] = $ArrFeeHeadType;
        $ArrFormWiseHeadAmount[] = $ArrFeeHeadAmount;
    } // End Foreach

    ///$TotalAdmFees = $TotalUnivFees+$TotalColgFees;
    $TotalAdmFees = array_sum($ArrOfAllHeadAmnt);

    if ($TotalAdmFees!="0") 
    {  
        $MinInstAmount = $TotalAdmFees*round($MinInstPerc)/100;
    }
    $CompFeeHead = get_val("SELECT AdmFeeCmpHd FROM `AdmFeeMaster` WHERE `SnSrNo`>='$SnSrNo' AND `FcId`='$FcId' AND `CfCoId`='$CfCoId' AND `CfBrId`='$CfBrId' AND `EmId`='$EmId' AND `AdmFeeStat`='1' AND `EntryStat`='1'","AdmFeeCmpHd");

    $ArrCompulsoryFeeHeads = array_filter(explode("|", $CompFeeHead));
    $FormHeadsArray["ArrCompulsoryFeeHeads"] = $ArrCompulsoryFeeHeads;
    $FormHeadsArray["TotalAdmFees"] = $TotalAdmFees;
    $FormHeadsArray["MinInstAmount"] = $MinInstAmount;

    // Mamta
    // $MFinalArr = array('FeesSchemeId' => $GetSchemeId, 'FeesSchemeName' => $GetSchemeName, 'FeesList'=> $MArrAdmFee, 'TotalFees' => array_sum($ArrOfAllHeadAmnt), 'MiniPayAmt' => $MinInstAmount);
    // echo "<pre>"; print_r($MFinalArr);
    // Mamta

    $ListOfArrays1 = [
            "FeeSchmId" => $GetSchemeId,
            "FeeSchm" => $GetSchemeName,
            "ParentFeesHead" => $ArrFormWiseParentFeesHead,
            "ChildFeesHead" => $ArrFormWiseChildFeesHead,
            "ArrCompulsoryFeeHeads" => $ArrCompulsoryFeeHeads,
            "ArrFeeHeadId" => $ArrFormWiseHeadId,
            "ArrFeeHeadType" => $ArrFormWiseHeadType,
            "ArrFeeHeadAmount" => $ArrFormWiseHeadAmount,
            "TotalAdmFees" => $TotalAdmFees,
            "MinInstAmount" => $MinInstAmount,
            "ArrFeeId" => $ArrFormWiseFeeId,
            "ArrOfCombineHeadAmnt" => $ArrOfCombineHeadAmnt,
            "FormHeadsArray" => $FormHeadsArray,
            "MyList" => $MFinalArr
    ];
    return $ListOfArrays1;
}

// Function For Payment Save...
function PaymentResponse($StrPayInfo, $Module, $SnNo, $ExmId, $EmId, $ShId, $RgNo, $AfId, $EfId, $StuCate, $EsId, $PaymentOrdId, $PaymentAmnt, $PaymentCrncy, $PaymentRefId, $PaymentTxnId, $PaymentTxnNo, $PaymentResCode, $PaymentType, $PaymentMode, $PaymentStat, $PaymentMsg, $PaymentRcpt, $PaymentTime, $PaymentBy, $UniqId, $PaymentDate,$StuId,$PaymentReconcileStat,$PaymentReconcileBy,$PaymentReconcileTime,$PaymentBillNo,$PaymentServiceId,$PaymentServiceName,$CoId,$CgId,$MeritListNo,$InitiateTime,$BankTranNo,$PaymentTotAmnt)
{
    
    if($PaymentType==1)
    {
        $ArrPayInfo=explode("^", $StrPayInfo);
        $ArrPayInfoHeaders=explode("*", $ArrPayInfo[0]);
        $ArrPayInfoValues=explode("*", $ArrPayInfo[1]);

        foreach($ArrPayInfoHeaders as $SinglePayInfoKey => $SinglePayInfoHeader)
        {
            $$SinglePayInfoHeader=$ArrPayInfoValues[$SinglePayInfoKey];
        }

        $PaymentMode="ONLINE";
        $PaymentCrncy="INR";
        $PaymentType='1';//online
    }
    elseif($PaymentType==2)
    {
        //$PaymentMode="OFFLINE";
        $PaymentCrncy="INR";
        $PaymentType='2';//offline
        $PaymentStat='1';//payment successful
    }
        
    if($Module=="EF")
    {
        // if($PaymentMode=="")
        // {
        //     $PaymentAmnt=$FeesAmount;
        // }
        $SqlExamForm="SELECT `EfId`, `SnNo`, `ExmId`,  `EfShId`,`EfEmId`, `EfRgId`, `AfId`, `EfCate`, `EfAprEsId` FROM `ExamForms` WHERE EfId='$EfId' limit 1";
        $ResultExamForm=fexecute($SqlExamForm);
        $DataExamForm=farray_fetch($ResultExamForm);
        extract($DataExamForm);
        $EmId=$EfEmId;
        $ShId=$EfShId;
        $StuCate=$EfCate;
        $EsId=$EfAprEsId;
        $RgNo=$EfRgId;
    }
    
    /*Old Version
    ///$SqlInsert="INSERT INTO `PaymentResponse`(`Module`, `SnNo`, `ExmId`, `EmId`, `ShId`, `RgNo`, `AfId`, `EfId`, `StuCate`, `EsId`,`StuId`,`PaymentReconcileStat`,`PaymentReconcileBy`,`PaymentReconcileTime`, `PaymentBillNo`,`PaymentOrdId`, `PaymentAmnt`, `PaymentCrncy`, `PaymentRefId`,`PaymentTxnId`, `PaymentTxnNo`, `PaymentResCode`, `PaymentType`, `PaymentMode`, `PaymentStat`, `PaymentMsg`, `PaymentRcpt`, `PaymentTime`, `PaymentBy`, `UniqId`, `PaymentDate`,`PaymentServiceId`,`PaymentServiceName`) VALUES ('$Module', '$SnNo', '$ExmId', '$EmId', '$ShId', '$RgNo', '$AfId', '$EfId', '$StuCate', '$EsId', '$StuId','$PaymentReconcileStat','$PaymentReconcileBy','$PaymentReconcileTime','$PaymentBillNo','$PaymentOrdId', '$PaymentAmnt', '$PaymentCrncy', '$PaymentRefId','$PaymentTxnId', '$PaymentTxnNo', '$PaymentResCode', '$PaymentType', '$PaymentMode', '$PaymentStat', '$PaymentMsg', '$PaymentRcpt', '$PaymentTime', '$PaymentBy', '$UniqId', '$PaymentDate','$PaymentServiceId','$PaymentServiceName')";*/

    /*New Version*/
    $SqlInsert="INSERT INTO `PaymentResponse`(`Module`, `SnNo`, `ExmId`, `EmId`, `ShId`, `RgNo`, `AfId`, `EfId`, `StuCate`, `EsId`,`StuId`,`PaymentReconcileStat`,`PaymentReconcileBy`,`PaymentReconcileTime`, `PaymentBillNo`,`PaymentOrdId`, `PaymentAmnt`, `PaymentCrncy`, `PaymentRefId`,`PaymentTxnId`, `PaymentTxnNo`, `PaymentResCode`, `PaymentType`, `PaymentMode`, `PaymentStat`, `PaymentMsg`, `PaymentRcpt`, `PaymentTime`, `PaymentBy`, `UniqId`, `PaymentDate`,`PaymentServiceId`,`PaymentServiceName`,`CoId`,`CgId`,`MeritListNo`,`InitiateTime`,`BankTranNo`,`PaymentTotAmnt`) VALUES ('$Module', '$SnNo', '$ExmId', '$EmId', '$ShId', '$RgNo', '$AfId', '$EfId', '$StuCate', '$EsId', '$StuId','$PaymentReconcileStat','$PaymentReconcileBy','$PaymentReconcileTime','$PaymentBillNo','$PaymentOrdId', '$PaymentAmnt', '$PaymentCrncy', '$PaymentRefId','$PaymentTxnId', '$PaymentTxnNo', '$PaymentResCode', '$PaymentType', '$PaymentMode', '$PaymentStat', '$PaymentMsg', '$PaymentRcpt', '$PaymentTime', '$PaymentBy', '$UniqId', '$PaymentDate','$PaymentServiceId','$PaymentServiceName','$CoId','$CgId','$MeritListNo','$InitiateTime',NULL,'$PaymentTotAmnt')";
    
    $SqlResult=fexecute($SqlInsert);
    // echo $SqlInsert;
    return $SqlResult;
}

function GetClgWiseAcadSub($SnNo, $CourseId, $BranchId, $CollegeId)
{
    $SnSrNo=GetSnSrNo($SnNo);
    $SqlAcadEsId="select AcadEsId from EsColleges where CfCoId='$CourseId' and CfBrId='$BranchId' and CgId=$CollegeId and SnSrNo<=$SnSrNo and Mode=1 and EntryStat=1 order by EsCgId desc limit 1";
    $GetAcadEsId=fexecute($SqlAcadEsId);
    while($ResAcadEsId=farray_fetch($GetAcadEsId))
    {
        $AcadEsId=$ResAcadEsId['AcadEsId'];
    }

    $ArrOfAcadEsId=array_unique(array_filter(explode('|',$AcadEsId)));

    $SqlFetchExmEsId="select ExmSubId from AcadExmSubAsgn where AcdSubId IN ( '" . implode($ArrOfAcadEsId, "', '") . "' ) and AcadSubStat='1' and EntryStat='E'";
    $ResFetchExmEsId=fexecute($SqlFetchExmEsId);
    while($GetFetchExmEsId=farray_fetch($ResFetchExmEsId))
    {
        $ArrOfExmSubId[]=$GetFetchExmEsId['ExmSubId'];
    }

    return $ArrOfExmSubId;
}

function ToChkIntakeCapacity($SnNo,$FcId,$LevelId,$CoId,$BrId,$EmId,$CgId)
{
    if(!empty($SnNo) and !empty($FcId) and !empty($LevelId) and !empty($CoId) and !empty($BrId) and !empty($EmId) and !empty($CgId))
    {
        $GetEmSrNo=GetEmSrNo($EmId);
    
        $EnrollStu=get_val("select count(a.StuId) as EnrollStu from TabStuPersonal as a inner join TabStuAcademic as b on a.StuId=b.StuId and a.StuUniqId=b.StuUniqId and a.StuStat=b.StuStat and a.StuSnNo='$SnNo' and a.StuStat='1' and b.StuAcadFacId='$FcId' and b.StuAcadCoLvl='$LevelId' and b.StuAcadCoId='$CoId' and b.StuAcadBrId='$BrId' and b.StuAcadEmId='$EmId' and b.StuAcadCgId='$CgId' and a.StuStat='1' and b.StuStat='1'","EnrollStu");
        
        $TotalCount='';
        //if($GetEmSrNo=='1')
        {
            $TotalCount=get_val("select Intake from cocolleges where SnNo='$SnNo' and CfCgId='$CgId' and CfCoId='$CoId' and CfBrId='$BrId' and CfIntkLvl='2' order by id desc limit 1","Intake");
            if($TotalCount=='')
            {
                $TotalCount=get_val("select Intake from cocolleges where SnNo='$SnNo' and CfCgId='$CgId' and CfCoId='$CoId' and CfIntkLvl='1' order by id desc limit 1","Intake");
            }
        }
        $VacantCount=$TotalCount-$EnrollStu;
        return $VacantCount; 
    }
}

function ReferentialIntegrity($TableName,$FetchColumnName,$LookUpColumnName,$LookUpValue,$LookUpOperator,$SubCondition)
{
    if($LookUpOperator=='1')
    {
        $LookUpOperator=" = ".$LookUpValue;
    }
    elseif($LookUpOperator=='2')
    {
        $LookUpOperator=" like ".$LookUpValue;
    }
    elseif($LookUpOperator=='3')
    {
        $LookUpOperator=" like '%".$LookUpValue."%'";
    }
    
    $ChkDepend=get_val("select ".$FetchColumnName." from ".$TableName." where ". $LookUpColumnName . $LookUpOperator . $SubCondition ." limit 1",$FetchColumnName);
    if($ChkDepend=='')
    {
        return "False";
    }
    elseif($ChkDepend!='')
    {
        return "True";
    }
}

function UserNameCreation($Mode, $SnNo, $Counter, $Lock)
{
	global $conn;
    if($Mode=='LOCK')
    {
        $ChkDupCounter=get_val("select Counter from counter where CSnNo='$SnNo' and CounterFor='UserName' limit 1","Counter");
        if($ChkDupCounter=='')
        {
            $UnivCode=get_val("select UnivBoardCode from UnivBoardMaster where UnivBoardCurrent='1' and UnivBoardStat='1' and EntryStat='E' limit 1","UnivBoardCode");
            $SesnYear=get_val("select SnYear from Sessions where SnNo='$SnNo' limit 1","SnYear");
            $UnamePrefix=$UnivCode.substr($SesnYear, 2, -5);
            
            $SqlCounter="INSERT INTO `counter` (`CId`,`CSnNo`,`CounterFor`,`Counter`,`CounterLock`, `CgCode`) VALUES ('','$SnNo','UserName','0','0','$UnamePrefix')";
            $ResCounter=fexecute($SqlCounter);
        }
        
        if($ChkDupCounter!='' or $ResCounter)
        {
            $k=5;
            $Lock=rand();
            for($i=0;$i<=$k;$i++)
            {
				if($i==1000)
				{
					$SqlLockCounter="update counter set CounterLock='$Lock' where CSnNo='$SnNo' and CounterFor='UserName' and CounterLock='$OldLock' limit 1";
				}
				else
				{
					$SqlLockCounter="update counter set CounterLock='$Lock' where CSnNo='$SnNo' and CounterFor='UserName' and CounterLock='0' limit 1";
				}

                $ResLockCounter=fexecute($SqlLockCounter);
				$AfftectedRows =mysqli_affected_rows($conn);
				if($AfftectedRows==1)
				{
					$k=0;
				}
				else
				{
					if($i==0 and $OldLock=='')
					{
						$SqlLock="select CounterLock as OldLock from counter where CSnNo='$SnNo' and CounterFor='UserName' and CounterLock!='0' limit 1";
						$ResLock=fexecute($SqlLock);
						$GetLock=farray_fetch($ResLock);
						extract($GetLock);
					}
					
					$k=$k+1;
				}
            }

            $SqlCounterVal="select CgCode, Counter from counter where CSnNo='$SnNo' and CounterFor='UserName' and CounterLock='$Lock' limit 1";
            $ResCounterVal=fexecute($SqlCounterVal);
            $GetCounterVal=farray_fetch($ResCounterVal);
            extract($GetCounterVal);
            $Counter++;
            $UserName = $CgCode.sprintf("%05d", $Counter);
            return [$UserName,$Counter,$Lock];
        }
    }
    elseif($Mode=='RELEASE')
    {
        $SqlLockCounter="update counter set CounterLock='0', Counter='$Counter' where CSnNo='$SnNo' and CounterFor='UserName' and CounterLock='$Lock' limit 1";
        $ResLockCounter=fexecute($SqlLockCounter);
    }
}

function GetModeWiseInitialFeeAmount($ArrFeeHead,$ArrCompulsoryFeeHeads,$ArrFeeHeadId,$ArrFeeHeadType,$ArrFeeHeadAmount,$TotalAmount,$MinInstAmount)
{
    //$ArrCompulsoryFeeHeads ----- Array of CompulsoryHeads Id
    //$ArrFeeHeadId ----- Array of ChildHeads Id
    //$ArrFeeHeadType ----- Array of ChildHeads Type [1:University|2:College|3:MahaIT]
    //$ArrFeeHeadAmount ----- Array of ChildHeads HeadTypeWise Amount
    //$TotalAmount ----- Total Fees Amount
    //$MinInstAmount ----- Minimum Installment Amount
    foreach ($ArrCompulsoryFeeHeads as $ArrKey => $EachCompFeeHead) 
    {
        unset($FinalArrUnivAmount);
        foreach ($ArrFeeHeadId as $key => $SingleHeadId) 
        {
            $ArrHeadType = array_filter(explode('|', $ArrFeeHeadType[$key])); // |1|2|
            $ArrHeadAmount = array_filter(explode('|', $ArrFeeHeadAmount[$key]));// |00|00|
        
            $FinalArrUnivAmount[] = $ArrHeadAmount[$EachCompFeeHead];
        }
        $HeadWiseAmount[] = array_sum($FinalArrUnivAmount);
    }
    $FinalHeadWiseAmount = array_sum($HeadWiseAmount);
    $InitialPayAmount = max($FinalHeadWiseAmount,$MinInstAmount);
    return $InitialPayAmount;
}

function GetINFORMATION_SCHEMA($TblName,$TblColumn,$mysql_database,$IsScript)
{
    $ImplodeTbl="'".implode("','",$TblName)."'";
    $ImplodeTblColumn="'".implode("','",$TblColumn)."'";
    $ColumnCond='';
    if(!empty($TblColumn))
    {
        $ColumnCond=" and COLUMN_NAME in ($ImplodeTblColumn)";
    }
    $SqlTbl="select COLUMN_NAME, CHARACTER_MAXIMUM_LENGTH from INFORMATION_SCHEMA.COLUMNS where TABLE_NAME in ($ImplodeTbl)  and TABLE_SCHEMA='$mysql_database' $ColumnCond  and DATA_TYPE='varchar' ";
    $ResSqlTbl=fexecute($SqlTbl);
    $InfoSchem=array();
    while($dataTbl=farray_fetch($ResSqlTbl))
    {
        extract($dataTbl);
        $InfoSchem[$COLUMN_NAME]=$CHARACTER_MAXIMUM_LENGTH;
        if($IsScript!='1')
        {
            if($COLUMN_NAME=='StuMobNo')
            { 
                $COLUMN_NAME='ChkStuMobNo';
            }
            elseif($COLUMN_NAME=='StuEmailId')
            {
                $COLUMN_NAME='ChkStuEmailId';
            }
            else
            { 
                $COLUMN_NAME=$COLUMN_NAME;
            }
            ?> <script> $("#<? echo $COLUMN_NAME?>").attr('maxlength','<? echo $CHARACTER_MAXIMUM_LENGTH;?>');</script><?
        }
    }
    return $InfoSchem;
}

function SqlInjectionChk($ArrForSInjection,$ArrForSInjectionMsg,$Mode=1,$Url)
{
    global $conn;
    if(PARAM_CONFIG_MODE=='KKSU' or PARAM_CONFIG_MODE=='KKSU-ODL')
    {
        $sql_keywords=array("SELECT","INSERT","UPDATE","DELETE","LIKE","=","ALTER","TRUNCATE","ALERT","DROP","CREATE",">","<","<script>");
    }
    else
    {
        $sql_keywords=array("SELECT","INSERT","UPDATE","DELETE","LIKE","OR","=","ALTER","TRUNCATE","ALERT","DROP","CREATE",">","<","<script>");
    }
    if($Mode==1)
    {
        foreach($ArrForSInjection as $Key => $SInjElem1)
        {
            if(!is_array($SInjElem1))
            {
                $TestArr[]=$SInjElem1;
            }
            else
            {
                $TestArr=$SInjElem1;
            }
            $ERRORTEXT = mysqli_real_escape_string($conn, $ArrForSInjectionMsg[$Key]);
            foreach($TestArr as $SInjElem)
            {
                $ChkInjeValue=$SInjElem;
                $ChkInjeUpperValue=strtoupper($ChkInjeValue);
                $message="SQL Injection : Invalid Keyword Found In ".$ERRORTEXT."...!";
                $m_pos=strpos($ChkInjeUpperValue,"==");
                $m_pos2=strpos($ChkInjeUpperValue,"=>");
                $m_pos3=strpos($ChkInjeUpperValue,"==");
                if($ChkInjeValue != strip_tags($ChkInjeValue))
                {
                    new_alert('fa fa-warning', 'Warning', $message, 'Red', 'close',$Url,'','','','');  exit();
                }
                if($m_pos==true and $m_pos2!=true and $m_pos3!=true)
                {
                    new_alert('fa fa-warning', 'Warning', $message, 'Red', 'close',$Url,'','','','');  exit();
                }
                    
                $string_expld=explode(" ",$ChkInjeUpperValue);
               
                $result=array_intersect($string_expld,$sql_keywords);
            
                if(!$result=="")
                { 
                    new_alert('fa fa-warning', 'Warning', $message, 'Red', 'close',$Url,'','','','');
                    exit();
                }
            }
        }
    }
    elseif($Mode==2)
    {
        foreach($ArrForSInjection as $Key => $SInjElem1)
        {
            if(!is_array($SInjElem1))
            {
                $TestArr[]=$SInjElem1;
            }
            else
            {
                $TestArr=$SInjElem1;
            }
           
            foreach($TestArr as $SInjElem)
            {
                $ChkInjeValue=$SInjElem;
                $SInjElem = mysqli_real_escape_string($conn, $SInjElem);
                $ChkInjeUpperValue=strtoupper($ChkInjeValue);
                $message="SQL Injection : Invalid Keyword Found In : <b><i>".$SInjElem."</i></b>";
                $m_pos=strpos($ChkInjeUpperValue,"==");
                $m_pos2=strpos($ChkInjeUpperValue,"=>");
                $m_pos3=strpos($ChkInjeUpperValue,"==");
                if($ChkInjeValue != strip_tags($ChkInjeValue))
                {
                    new_alert('fa fa-warning', 'Warning', $message, 'Red', 'close',$Url,'','','','');  exit();
                }
                if($m_pos==true and $m_pos2!=true and $m_pos3!=true)
                {
                    new_alert('fa fa-warning', 'Warning', $message, 'Red', 'close',$Url,'','',$Key,$Key); exit();
                }
                    
                $string_expld=explode(" ",$ChkInjeUpperValue);
               
                $result=array_intersect($string_expld,$sql_keywords);
                if(!$result=="")
                {
                    new_alert('fa fa-warning', 'Warning', $message, 'Red', 'close',$Url,'','',$Key,$Key); exit();
                }	
            }
           
        }
    }
}

function RemoveWrkFlwRecord($WrkFlwId,$ExmId,$EmId,$RgNo,$Identifier)
{
    $SqlWrkFlwMaster="update CtStuWrkFlwElgMaster set WrkFlwId=concat('-',WrkFlwId), SnNo=ElgId, ExmId=concat('-',ExmId), CgId=concat('-',CgId), EmId=concat('-',EmId), AfId=concat('-',AfId), EfId=concat('-',EfId), RgNo=concat('-',RgNo), ElgStat='-1', Extra1=concat('$Identifier',Extra1), FormStat='-1' where WrkFlwId='$WrkFlwId' and ExmId='$ExmId' and EmId='$EmId' and RgNo='$RgNo' and FormStat=0 limit 1";
    $ResWrkFlwMaster=fexecute($SqlWrkFlwMaster);
}

//To Control Links Based On Session Calendar
///include('../CheckSessCal.php');
//

function IsStudEligibleForPayment($WrkFlwId,$UsrRoleId,$StuUniqId)
{
    $StudEligibleForPayment ="";
    //$WrkFlwId='2';//Workflow Id Of Post Admission Approval
    //$UsrRoleId='R1';//College Login Role
    $UsrRoleAutoId=get_val("select id from RoleMaster where role_id='$UsrRoleId' and role_type='LOGIN' limit 1","id");
    $WrkFlwOrderid=get_val("select WrkFlwOrder from CtWrkFlwProcess where WrkFlwId='$WrkFlwId' and WrkFlwRole='$UsrRoleAutoId' limit 1","WrkFlwOrder");
    ///$NextWrkFlwOrderid = $WrkFlwOrderid + 1;

    $SqlNextWrkFlwPId = "select WrkFlwPId from CtWrkFlwProcess where WrkFlwId='$WrkFlwId' and WrkFlwOrder > '$WrkFlwOrderid'";
    $ResNextWrkFlwPId=$conn->query($SqlNextWrkFlwPId);
    while($GetNextWrkFlwPId=mysqli_fetch_array($ResNextWrkFlwPId))
    {
        $ArrNextWrkFlwPId[] = $GetNextWrkFlwPId['WrkFlwPId'];
    }

    $StuEntryStat = get_val("select EntryStat from TabStuPersonal where StuUniqId ='$StuUniqId' limit 1","EntryStat");

    if(in_array($StuEntryStat, $ArrNextWrkFlwPId) OR $StuEntryStat=="A")
    {
        $StudEligibleForPayment = "True";
    }
    else
    {
        $StudEligibleForPayment = "False";
    }

    return $StudEligibleForPayment;
}

function PassingCertiCounter($Mode, $SnNo, $Counter, $Lock, $courseId)
{
    global $conn;
    // if (PARAM_CONFIG_MODE == 'HBSU'){ $PCCounterCon = " and CfCoId = '$courseId'"; }
    // else{ $PCCounterCon = ""; }
    if($Mode=='LOCK')
    {

        $ChkDupCounter=get_val("select Counter from counter where CSnNo='$SnNo' $PCCounterCon and CounterFor='PassCerti' limit 1","Counter");
        if($ChkDupCounter=='')
        {
            $SesnYear=get_val("select SnYear from Sessions where SnNo='$SnNo' limit 1","SnYear");
            $PcPrefix=substr($SesnYear, 7, 2);
            $PcPrefix = $PcPrefix.'00000';
            if (PARAM_CONFIG_MODE == 'HBSU') 
            {
                $PcPrefix = '000';
            }
                
            // $SqlCounter="INSERT INTO `counter` (`CId`,`CSnNo`,`CounterFor`,`Counter`,`CounterLock`,`CfCoId`) VALUES ('','$SnNo','PassCerti','$PcPrefix','0','$courseId')";
            $SqlCounter="INSERT INTO `counter` (`CId`,`CSnNo`,`CounterFor`,`Counter`,`CounterLock`) VALUES ('','$SnNo','PassCerti','$PcPrefix','0')";
            $ResCounter=fexecute($SqlCounter);
        }

        if($ChkDupCounter!='' or $ResCounter)
        {
            $k=5;
            $Lock=rand();
            for($i=0;$i<=$k;$i++)
            {
                if($i==1000000)
                {
                    $SqlLockCounter="update counter set CounterLock='$Lock' where CSnNo='$SnNo' and CounterFor='PassCerti' $PCCounterCon and CounterLock='$OldLock' limit 1";
                }
                else
                {
                    $SqlLockCounter="update counter set CounterLock='$Lock' where CSnNo='$SnNo' and CounterFor='PassCerti' $PCCounterCon and CounterLock='0' limit 1";
                }

                $ResLockCounter=fexecute($SqlLockCounter);
                $AfftectedRows =mysqli_affected_rows($conn);
                if($AfftectedRows==1)
                {
                    $k=0;
                }
                else
                {
                    if($i==0 and $OldLock=='')
                    {
                        $SqlLock="select CounterLock as OldLock from counter where CSnNo='$SnNo' and CounterFor='PassCerti' $PCCounterCon and CounterLock!='0' limit 1";
                        $ResLock=fexecute($SqlLock);
                        $GetLock=farray_fetch($ResLock);
                        extract($GetLock);
                    }
                    
                    $k=$k+1;
                }
            }

            $SqlCounterVal="select Counter from counter where CSnNo='$SnNo' and CounterFor='PassCerti' 
            $PCCounterCon and CounterLock='$Lock' limit 1";
            $ResCounterVal=fexecute($SqlCounterVal);
            $GetCounterVal=farray_fetch($ResCounterVal);
            extract($GetCounterVal);
            $Counter++;
            if (PARAM_CONFIG_MODE == 'HBSU') 
            {
                // to add 0's in prefix counter++ takes 000+000 = 1 number we want is 001, 002 after increment
                $Counter =  str_pad($Counter, 3, '0', STR_PAD_LEFT);
            }
            return [$Counter,$Lock];
        }
    }
    elseif($Mode=='RELEASE')
    {
        $SqlLockCounter="update counter set CounterLock='0', Counter='$Counter' where CSnNo='$SnNo' and CounterFor='PassCerti' $PCCounterCon and CounterLock='$Lock' limit 1";
        $ResLockCounter=fexecute($SqlLockCounter);
    }
}
/** Check Tampered data in response recieved from MOPG PG **/
function CheckTamperData_MOPG($TransactionLookUpCol=X,$ResponseLookUpId=X,$ResponseAmount=X,$ResponseTxnNo=X,$Module=X,$MasterType=X)
{
    //$TransactionLookUpCol ---- To find record on lookupcolumn from PaymentResponse Tbl
    //$ResponseLookUpValue  ---- Its lookupcolumn value which comes in response 
    //$ResponseAmount       ---- Its paid amount which comes in response 
    //$ResponseLookUpValue  ---- Its transaction number which comes in response 
    $SqlCheckRecord = "SELECT ".$TransactionLookUpCol.",PaymentAmnt from PaymentResponse where PaymentTxnNo='$ResponseTxnNo' limit 1";
    $ResCheckRecord = fexecute($SqlCheckRecord);
    $RowCheckRecord = farray_fetch($ResCheckRecord);

    $TransactionLookUpValue = $RowCheckRecord[$TransactionLookUpCol];
    $TransactionAmount = $RowCheckRecord['PaymentAmnt'];

    if($Module=="AF")
    {
        if ($MasterType=="AdmissionFees") 
        {
            $ResponseLookUpValue = get_val("SELECT StuAdmFeesStuId from StuAdmFeesParent where StuAdmFeesId='$ResponseLookUpId' and EntryStat='E' order by StuAdmFeesId DESC limit 1","StuAdmFeesStuId");
        }
        elseif ($MasterType=="Invoice") 
        {
            $ResponseLookUpValue = get_val("SELECT AdmFeesInvNo  from StuAdmFeesParent where AdmFeesInvMId='$ResponseLookUpId' and AdmFeesInvStat ='1' and EntryStat='E' limit 1","AdmFeesInvNo");
        }
        elseif ($MasterType=="Mandate") 
        {
            $ResponseLookUpValue = get_val("SELECT AdmFeesMandateNo from AdmFeesMandate where AdmFeesMandatId='$ResponseLookUpId'and AdmFeesMandateStat='1' and EntryStat='E' limit 1","AdmFeesMandateNo");
        }
    }
    else
    {
        $ResponseLookUpValue=$ResponseLookUpId;
    }

    if($ResponseLookUpValue == $TransactionLookUpValue AND $ResponseAmount == $TransactionAmount)
    {
        $IsTamper = "False";
    }
    else
    {
        $IsTamper = "True"; // Its Tamper Data
    }
    return $IsTamper;
}
/** Check Tampered data in response recieved from MOPG PG **/
/** Get PaymentGateway Status API **/
function PgStatusApiCall($StuId=0,$Module=AF,$CurrentTime,$StuSnNo)
{    
    global $conn;
    if (!empty($StuSnNo)) { $PaySnCondition = " and SnNo = '$StuSnNo'"; }
    else{ $PaySnCondition = ""; }

    // Check If Payment Is Successfull 
    $SqlChkPaid = get_val("SELECT PaymentAmnt FROM `PaymentResponse` WHERE `StuId` = '$StuId' and Module='$Module' and `PaymentStat` = '1' $PaySnCondition LIMIT 1","PaymentAmnt");
    if (!empty($SqlChkPaid)) { return $IsPendingPayReq = 'Paid'; }

    // If Not Done then, Call Status API 
    $PendingPayReqSql = "SELECT PaymentAmnt,PaymentTxnNo,InitiateTime FROM `PaymentResponse` WHERE `StuId` = '$StuId' and Module='$Module' and `PaymentStat` = '0' and Msg IS NULL $PaySnCondition  order by InitiateTime";
    $PendingPayReqRes = fexecute($PendingPayReqSql);
    $PendingPayReqCount = mysqli_num_rows($PendingPayReqRes);

    if($PendingPayReqCount>0)
    {
        $cnt=0;
        while($PendingPayReqRw = farray_fetch($PendingPayReqRes))
        {
            $Amt = $PendingPayReqRw['PaymentAmnt'];
            $AppTranID = $PendingPayReqRw['PaymentTxnNo'];
            $TxnDate = $PendingPayReqRw['InitiateTime'];
            $TDate = date("Y-m-d", strtotime($TxnDate));

            /*///$ApiUrl = 'https://testpg.mahaonlinegov.in/PGWAY/TranPortalXmlRequest.aspx';//TestKit
            $ApiUrl = 'https://molpg.mahaonline.gov.in/PGWAY/TranPortalXmlRequest.aspx'; //LiveKit
            $SID = PAYMENT_SERVICE_ID;
            $ID = PAYMENT_MERCHANT_ID;
            ///$Password = 'd5HqSxp8eNeJw7P';//TestKit
            $Password = 'sK3H2nqOzTdKtbx'; //LiveKit*/

            $ApiUrl = PAYMENT_API_URL;
            $SID = PAYMENT_SERVICE_ID;
            $ID = PAYMENT_MERCHANT_ID;
            $Password = PAYMENT_MERCHANT_KEY;

            $GetData=curl_init();
            curl_setopt($GetData, CURLOPT_URL, $ApiUrl);
            curl_setopt($GetData, CURLOPT_POST, 1);
            $POST_DATA = 'SID='.$SID.'&ID='.$ID.'&Password='.$Password.'&AppTranID='.$AppTranID.'&Amt='.$Amt.'&TDate='.$TDate;
            curl_setopt($GetData, CURLOPT_SSL_VERIFYPEER, false);
            curl_setopt($GetData, CURLOPT_RETURNTRANSFER, true);
            curl_setopt($GetData, CURLOPT_POSTFIELDS, $POST_DATA);
            $HttpCode=curl_getinfo($GetData, CURLINFO_HTTP_CODE);
            $CurlError=curl_error($GetData);
            $XmlDataString=curl_exec($GetData);
            $xml=simplexml_load_string($XmlDataString);
            /*echo "<pre>";print_r($xml);*/
            curl_close($GetData);

            $AppTranID = $xml->Transaction->AppTranID;
            /*$Status = $xml->Transaction->Status;*/
            $TransactionID = $xml->Transaction->TransactionID;
            $BankTransactionNo = $xml->Transaction->BankTransactionNo;
            $BankRefNo = $xml->Transaction->BankRefNo;
            $BankID = $xml->Transaction->BankID;
            $TransactionDate = $xml->Transaction->TransactionDate;
            $Amount = $xml->Transaction->Amount;
            $PortalFee = $xml->Transaction->PortalFee;
            $TotalAmount = $xml->Transaction->TotalAmount;
            $Mobile = $xml->Transaction->Mobile;
            $Email = $xml->Transaction->Email;
            $Name = $xml->Transaction->Name;
            $ud1 = $xml->Transaction->ud1;
            $ud2 = $xml->Transaction->ud2;
            $ud3 = $xml->Transaction->ud3;
            $ud4 = $xml->Transaction->ud4;
            $ud5 = $xml->Transaction->ud5;
            $TransErrorMsg = $xml->Transaction->TransErrorMsg;
            $TxnUniqueNo='';
            $Api_Status = $xml->Transaction->Status;
            ////if ($Api_Status=="Success") {echo "Flag->".$m_paid_flag=TRUE;} //SSL - 09/04/21
            
            $msg = $Api_Status.'|'.$AppTranID.'|'.$BankTransactionNo.'|'.$BankRefNo.'|'.$BankID.'|'.$Amount.'|'.$ud1.'|'.$ud2.'|'.$ud3.'|'.$ud4.'|'.$ud5.'|'.$TransactionID.'|'.$Name.'|'.$TotalAmount.'|'.$PortalFee.'|'.$TransErrorMsg.'|'.$TxnUniqueNo;
            if($Api_Status!="")
            {
                //[$DonotRedirect = 1 : dont show alert of success/failure , $UpdApiPayTyp = 4:Payment Status updatation through student login]
                $DonotRedirect = 1; 
                $UpdApiPayTyp = 4; 
                include("../".PAYMENT_RESP_URL_1);
                $cnt++;
                $ArrOfApiStatus[] = $Api_Status;
                ?>
                <script>
                    /*window.setTimeout('location.reload()', 3000);*/
                    $(document).ready(function(){
                    location.reload(true);
                    });
                </script>
                <?php
            }  
        }
    }

    $ApiStatusCount = SizeOf($ArrOfApiStatus);
    if($PendingPayReqCount==$ApiStatusCount)
    {
        $IsPendingPayReq = "False";
    }
    else
    {
        $IsPendingPayReq = "True";
    }
    return $IsPendingPayReq;
}
/** Get PaymentGateway Status API **/
/**New version to check session for payments**/
function CheckSessionForPayment($StuAdmMode=-1,$SnCalForId=0,$StuSnNo=0,$StuAcadCoId=0,$StuClgType=0,$StuAcadCgId=0,$CfLevelId=0,$StuAcadEmId=0)
{
    $CurrentDate=date('Y-m-d');
    if($StuAdmMode=='1')
    {
        if($SnCalForId=="0")
        {
            ///$StuSnNo=get_val("select SnNo from Sessions where SnStatus='O' and SnAdmStat='1' limit 1","SnNo");
            $CutOffDate=get_val("Select CutoffDate from CtCutoffDate where SnNo='$StuSnNo' and CoId='$StuAcadCoId' and CTypeId='0' and CfCgId='0' and LevelId='$CfLevelId'  and CutoffDate >= cast(now() as date) ORDER BY `CutOffDateType`  asc limit 1","CutoffDate");
            ///$CutOffDate = date("d-m-Y", strtotime($CutOffDate));

            //college type level cut off date
            $ClgTypCutOffDate=get_val("Select CutoffDate from CtCutoffDate where SnNo='$StuSnNo' and CoId='$StuAcadCoId'  and CTypeId='$StuClgType' and CfCgId='0' and LevelId='$CfLevelId'  and CutoffDate >= cast(now() as date) ORDER BY `CutOffDateType`  asc limit 1","CutoffDate");
            if($ClgTypCutOffDate!='')
            {
                ///$CutOffDate = date("d-m-Y", strtotime($ClgTypCutOffDate));
                $CutOffDate =$ClgTypCutOffDate;
            }

            //college level cut off date
            $ClgCutOffDate=get_val("Select CutoffDate from CtCutoffDate where SnNo='$StuSnNo' and CoId='$StuAcadCoId'  and CTypeId='$StuClgType' and CfCgId='$StuAcadCgId' and LevelId='$CfLevelId'  and CutoffDate >= cast(now() as date) ORDER BY `CutOffDateType`  asc limit 1","CutoffDate");
            if($ClgCutOffDate!='')
            {
                ///$CutOffDate = date("d-m-Y", strtotime($ClgCutOffDate));
                $CutOffDate = $ClgCutOffDate;
            }
            if($CutOffDate!="" and $CurrentDate<=$CutOffDate)
            {
                $IsSessionActive = "True";
            }
            else
            {
                $IsSessionActive = "False";
            }   
        }
        else
        {
            $CutOffDate=get_val("SELECT Id  FROM `CtSessionCalendar` WHERE `SnNo`='$StuSnNo' and `EmId` = '$StuAcadEmId' AND `SnCalType` = '$SnCalForId' and StartDate <='$CurrentDate'  and EndDate >='$CurrentDate'and EntryStat='1' limit 1","Id");
            if($CutOffDate!="")
            {
                $IsSessionActive = "True";
            }
            else
            {
                $IsSessionActive = "False";
            }
        }                           
    }
    elseif($StuAdmMode=='0')
    {
        //echo "SELECT SnCalSnNo FROM `PreAdmSnCalChild` WHERE `SnCalForId` = '$SnCalForId' and SnCalAdmModeId in (SELECT AdmModeId FROM `AdmModeConfig` where AdmModeType='$StuAdmMode' and AdmModeStat='1') and SnCalAdmFrmDt <='$CurrentDate'  and SnCalAdmEndDt >='$CurrentDate' and SnCalAdmStat='1' limit 1";
        $StuSnNo=get_val("SELECT SnCalSnNo FROM `PreAdmSnCalChild` WHERE `SnCalForId` = '$SnCalForId' and SnCalAdmModeId in (SELECT AdmModeId FROM `AdmModeConfig` where AdmModeType='$StuAdmMode' and AdmModeStat='1') and SnCalAdmFrmDt <='$CurrentDate'  and SnCalAdmEndDt >='$CurrentDate' and SnCalAdmStat='1' limit 1","SnCalSnNo");
        if($StuSnNo!="")
        {
            $IsSessionActive = "True";
        }
        else
        {
            $IsSessionActive = "False";
        }
    }
    else
    {
        $StuSnNo=get_val("select SnNo from Sessions where SnStatus='O' and SnAdmStat='1' limit 1","SnNo");
        if($StuSnNo!="")
        {
            $IsSessionActive = "True";
        }
        else
        {
            $IsSessionActive = "False";
        }
    }
    return $IsSessionActive;
}

function CheckEligibilityForPayment($ADM_MODE=-1,$StuUniqId=0,$StuId=0,$StuAcadCoId=0,$StuAcadBrId=0,$StuAcadCgId=0)
{
    if($ADM_MODE=="1")
    {
        $WrkFlwId='2';//Workflow Id Of Post Admission Approval
        $UsrRoleId='R1';//College Login Role
        $UsrRoleAutoId=get_val("select id from RoleMaster where role_id='$UsrRoleId' and role_type='LOGIN' limit 1","id");
        $WrkFlwOrderid=get_val("select WrkFlwOrder from CtWrkFlwProcess where WrkFlwId='$WrkFlwId' and WrkFlwRole='$UsrRoleAutoId' limit 1","WrkFlwOrder");
        ///$NextWrkFlwOrderid = $WrkFlwOrderid + 1;

        $SqlNextWrkFlwPId = "select WrkFlwPId from CtWrkFlwProcess where WrkFlwId='$WrkFlwId' and WrkFlwOrder > '$WrkFlwOrderid'";
        $ResNextWrkFlwPId=fexecute($SqlNextWrkFlwPId);
        
        while($GetNextWrkFlwPId=mysqli_fetch_array($ResNextWrkFlwPId))
        {
            $ArrNextWrkFlwPId[] = $GetNextWrkFlwPId['WrkFlwPId'];
        }
        $StuEntryStat = get_val("select EntryStat from TabStuPersonal where StuUniqId ='$StuUniqId' limit 1","EntryStat");

        if(in_array($StuEntryStat, $ArrNextWrkFlwPId) OR $StuEntryStat=="A")
        {
            $IsEligible = "True";
        }
        else
        {
            $IsEligible = "False";
        }

        // If we check for EmSrno=3 and EmYrSrno=2 clgstatus=1 or 4 then we set $IsEligible=false
        /*$IsUnivDept = in_array("1", $ExplodeStuClgStat);
        $IsAffilate = in_array("4", $ExplodeStuClgStat);

        if($EmSrNo=="3" and $EmYrSrNo=="2" and ($IsUnivDept or $IsAffilate))
        {
            $IsEligible = "False";
            $ErrMsg = 'Payment Link Has Been Closed Till Further Instructions.';
        }*/
    }
    elseif($ADM_MODE=="0")//Merit Admission
    {
        /*Old eligibility condition
        $MeritList = "2";
        $MeritListCondition = " and pref.StudPreStudId IN (SELECT StuId from TempAllotMaster where MeritListNo='$MeritList')";
        $GetStuPrefAllotStat = get_val("SELECT count(*) as Cnt FROM `PreAdmStudRequest` as req join `PreAdmStudPref` as pref on req.StudReqStuId = pref.StudPreStudId where req.StudReqUniqId='$StuUniqId' and pref.StuPrefAllotStat ='4' and req.StudReqPayStat ='1' and req.StudReqStat='1' and req.EntryStat='E' and pref.StudPrefStat='1' and pref.EntryStat='E' $MeritListCondition ","Cnt");
        if ($GetStuPrefAllotStat>"0") 
        {
            $StuAlloted = "True";
        }
        else
        {
            $StuAlloted = "False";
            $AlertMessage="Your Eligibility Is Not Proceed Yet.";
        }
        Old eligibility condition*/
        $MeritList = "2";
        $CheckMeritWiseAllotment = get_val("SELECT count(StuId) as StuIdCnt from TempAllotMaster where MeritListNo='$MeritList' and CoId='$StuAcadCoId' and BrId='$StuAcadBrId' and CgId='$StuAcadCgId' and StuId='$StuId'","StuIdCnt");
        if ($CheckMeritWiseAllotment>0) 
        {
            $IsEligible = "True"; //Student Is Alloted
        }
        else
        {
            $IsEligible = "False";
        }
    }
    else
    {
        $IsEligible = "False";
    }
    return $IsEligible;
}

function CheckIntakeForPayment($ADM_MODE=0,$StuSnNo=0,$StuAcadFacId=0,$StuAcadCoId=0,$LevelId=0,$StuAcadBrId=0,$EmId=0,$CgId=0,$StuId=0)
{
    ///if(PARAM_CONFIG_MODE=="HBSU" AND $ADM_MODE=="2")//Merit Admission
    if($ADM_MODE=="0")//Merit Admission
    {
        $GetAdmModeId = get_val("SELECT StudPrefAdmModeId from PreAdmStudPref where StudPrefSnNo='$StuSnNo' and  StudPrefAdmMode='2' and StudPrefCoId='$StuAcadCoId' and StudPrefBrId='$StuAcadBrId' and StudPrefCgId='$CgId' and StudPreStudId='$StuId' and StudPrefStat='1' limit 1","StudPrefAdmModeId");

        $PrefAdmIntake=get_val("SELECT PrefAdmIntake FROM `AdmModePref` where PrefSnNo='$StuSnNo' and PrefAdmMode='2' and PrefAdmModeId='$GetAdmModeId' and PrefAdmFacId='$StuAcadFacId' and PrefAdmCoId='$StuAcadCoId' and PrefAdmBrId='$StuAcadBrId' and PrefAdmCgId='$CgId' and PrefAdmEmSrNo='1' and PrefAdmStat='1' limit 1","PrefAdmIntake");
        $CancelAdmStud = "SELECT StudPreStudId from PreAdmStudPref where StudPrefSnNo='$StuSnNo' and  StudPrefAdmMode='2' and StudPrefAdmModeId='$GetAdmModeId' and StudPrefCoId='$StuAcadCoId' and StudPrefBrId='$StuAcadBrId' and StudPrefCgId='$CgId' and StudPrefStat='1' and StuPrefAllotStat='6'";

        //$ConfirmAdmStud = "SELECT StudPreStudId from PreAdmStudPref where StudPrefSnNo='$StuSnNo' and  StudPrefAdmMode='2' and StudPrefAdmModeId='$GetAdmModeId' and StudPrefCoId='$StuAcadCoId' and StudPrefBrId='$StuAcadBrId' and StudPrefCgId='$CgId' and StudPrefStat='1' and StuPrefAllotStat='1'";

        ///$StuPaidCount = get_val("SELECT count(StuId) as PaidCnt from PaymentResponse join StuAdmPaymentDetails on StuId=StuAdmPayStuId and PaymentId=StuAdmPayResId where Module='AF' and EmId='$StuAcadEmId' and PaymentStat='1' and StuAdmPayModule='AF' and StuAdmPayCoId='$StuAcadCoId' and StuAdmPayEmId='$StuAcadEmId' and StuAdmPayCgId='$StuAcadCgId' and StuAdmPaidStat='1' and StuAdmPayStat='1' and StuId NOT IN($CancelAdmStud)","PaidCnt");

        $NotSameCoCgIdStud = "SELECT StudPreStudId from PreAdmStudPref where StudPrefSnNo='$StuSnNo' and  StudPrefAdmMode='2' and StudPrefAdmModeId='$GetAdmModeId' and StudPrefCoId!='$StuAcadCoId' and StudPrefBrId!='$StuAcadBrId' and StudPrefCgId!='$CgId' and StudPrefStat='1' and StuPrefAllotStat='1'";

        $NotSameCgIdStud = "SELECT StudPreStudId from PreAdmStudPref where StudPrefSnNo='$StuSnNo' and  StudPrefAdmMode='2' and StudPrefAdmModeId='$GetAdmModeId' and StudPrefCoId='$StuAcadCoId' and StudPrefBrId='$StuAcadBrId' and StudPrefCgId!='$CgId' and StudPrefStat='1' and StuPrefAllotStat='1'";

        $StuPaidCount = get_val("SELECT count(StuId) as PaidCnt from PaymentResponse join StuAdmPaymentDetails on StuId=StuAdmPayStuId and PaymentId=StuAdmPayResId where Module='AF' and EmId='$StuAcadEmId' and PaymentStat='1' and StuAdmPayModule='AF' and StuAdmPayCoId='$StuAcadCoId' and StuAdmPayEmId='$StuAcadEmId' and StuAdmPayCgId='$StuAcadCgId' and StuAdmPaidStat='1' and StuAdmPayStat='1' and StuId NOT IN($CancelAdmStud)and StuId NOT IN($NotSameCoCgIdStud)and StuId NOT IN($NotSameCgIdStud)","PaidCnt");

        if($PrefAdmIntake > $StuPaidCount)
        {
            $IsIntakeAvailable = "True";
        }
        else
        {
            $IsIntakeAvailable = "False";
        }
    }
    elseif($ADM_MODE=="1")
    {
        ////$VacantCount = ToChkIntakeCapacity($StuSnNo,$StuAcadFacId,$LevelId,$StuAcadCoId,$StuAcadBrId,$EmId,$CgId);

        $TotalCount=get_val("select Intake from cocolleges where SnNo='$StuSnNo' and CfCgId='$CgId' and CfCoId='$StuAcadCoId' and CfBrId='$StuAcadBrId' and CfIntkLvl='2' order by id desc limit 1","Intake");
        if($TotalCount=='')
        {
            $TotalCount=get_val("select Intake from cocolleges where SnNo='$StuSnNo' and CfCgId='$CgId' and CfCoId='$StuAcadCoId' and CfIntkLvl='1' order by id desc limit 1","Intake");
        }

        ///$PaidCount = get_val("SELECT count(PaymentId) as Cnt from PaymentResponse where Module='AF' and SnNo='$StuSnNo' and EmId='$EmId'  and CoId='$StuAcadCoId' and CgId='$CgId' and  PaymentStat='1'","Cnt");
        
        $PaidCount = get_val("SELECT count(DISTINCT(StuId)) as PayCount from PaymentResponse join StuAdmPaymentDetails ON StuId = StuAdmPayStuId and Module=StuAdmPayModule and SnNo=StuAdmPaySnNo and CoId= StuAdmPayCoId and EmId=StuAdmPayEmId and CgId=StuAdmPayCgId where Module='AF' and SnNo='$StuSnNo' and EmId='$EmId' and CoId='$StuAcadCoId' and CgId='$CgId' and PaymentStat='1' and StuAdmPayModule = 'AF' and StuAdmPaySnNo = '$StuSnNo' and StuAdmPayCoId = '$StuAcadCoId' and StuAdmPayEmId = '$EmId' and StuAdmPayCgId = '$CgId' and StuAdmPayStat = '1'","PayCount");

        $VacantCount=$TotalCount-$PaidCount;

        if($VacantCount!="" and $VacantCount!=0)
        {
            $IsIntakeAvailable = "True";
        }
        else
        {
            $IsIntakeAvailable = "False";
        }
    }
    else
    {
        $IsIntakeAvailable = "False";
    }
    return $IsIntakeAvailable;
}

function CheckExmLevelSessionForPayment($ArrOfCollegeStatus=X,$EmSrNo=0,$EmYrSrNo=0)
//function CheckExmLevelSessionForPayment($array of college types to stop payment,Exam for which to stop payment,Year for which to stop payment)
{
    global $ExplodeStuClgStat,$StuAcadEmId;
    foreach ($ArrOfCollegeStatus as $Key => $ClgStat) 
    {
        $IsExistElgStat = in_array($ClgStat, $ExplodeStuClgStat);
    }

    $StuEmSrNo=GetEmSrNo($StuAcadEmId);
    $StuEmYrSrNo = get_val("select EmYrSrNo from Exams where EmId='$StuAcadEmId' and EntryStat='1'","EmYrSrNo");

    if($StuEmSrNo==$EmSrNo and $StuEmYrSrNo==$EmYrSrNo and $IsExistElgStat) /// (EmSrNo : Semester, EmYrSrNo : Year)
    {
        $IsExmLvlSessActive = "False";  
    }
    else
    {
        $IsExmLvlSessActive = "True";   
    }
    return $IsExmLvlSessActive;
}

function GetPartPaymentData($Module=X,$SnNo=0,$CoId=0,$EmId=0,$CgId=0,$StuId=0)
{
    /*$PartPaySql = "SELECT PaymentId,PaymentAmnt from PaymentResponse where Module='$Module' and SnNo='$SnNo' and EmId='$EmId' and  StuId='$StuId' and CoId='$CoId' and CgId='$CgId' and  PaymentStat='1'";
    $PartPayRes=fexecute($PartPaySql);
        
    while($GetPartPayDetail=mysqli_fetch_array($PartPayRes))
    {
        $ArrOfStuPartAmnt[] = $GetPartPayDetail['PaymentAmnt'];
    }
    return $ArrOfStuPartAmnt;*/
    
    $PartPaySql = "SELECT PaymentId,PaymentAmnt,InitiateTime,Msg from PaymentResponse where Module='$Module' and SnNo='$SnNo' and EmId='$EmId' and  StuId='$StuId' and CoId='$CoId' and CgId='$CgId' and  PaymentStat='1'";
    $PartPayRes=fexecute($PartPaySql);
    $PartPayNoOfRw = mysqli_num_rows($PartPayRes);
        
    if($PartPayNoOfRw>0)
    {
        while($GetPartPayDetail=mysqli_fetch_array($PartPayRes))
        {
            $PaymentId = $GetPartPayDetail['PaymentId'];
            $ArrOfStuPartAmnt[$PaymentId] = $GetPartPayDetail['PaymentAmnt'];
            $ArrOfInitiateTime[$PaymentId] = $GetPartPayDetail['InitiateTime'];
            $ArrOfMsg[$PaymentId] = $GetPartPayDetail['Msg'];
        }

        $ArrStuPartPayDetails = array('ArrOfStuPartAmnt' => $ArrOfStuPartAmnt,
            'ArrOfInitiateTime' => $ArrOfInitiateTime,
            'ArrOfMsg' => $ArrOfMsg);
    }
    return $ArrStuPartPayDetails;
}
/**New version to check session for payments**/

function McryptTripledes($OrignalPdfFile,$Encdestination,$key_salt)
{
	$EncryptedData=encrypt_file($OrignalPdfFile,$Encdestination,$key_salt,$stream=NULL);
	return $EncryptedData;
}

function encrypt_file($source,$destination,$passphrase,$stream=NULL) {
	// $source can be a local file...
	if($stream) {
		$contents = $source;
	// OR $source can be a stream if the third argument ($stream flag) exists.
	}else{
		$handle = fopen($source, "rb");
		$contents = fread($handle, filesize($source));
		fclose($handle);
	}
 
	$iv = substr(md5("\x1B\x3C\x58".$passphrase, true), 0, 8);
	$key = substr(md5("\x2D\xFC\xD8".$passphrase, true) . md5("\x2D\xFC\xD9".$passphrase, true), 0, 24);
	$opts = array('iv'=>$iv, 'key'=>$key);
	$fp = fopen($destination, 'wb') or die("Could not open file for writing.");
	stream_filter_append($fp, 'mcrypt.tripledes', STREAM_FILTER_WRITE, $opts);
	fwrite($fp, $contents) or die("Could not write to file.");
	fclose($fp);
	return true;
}
function MdecryptTripledes($enc_dest,$pass_key,$DecryptFile)
{
     $DecryptedData = decrypt_file($enc_dest,$pass_key,$DecryptFile);
	//header('Content-type: application/pdf');//fpassthru($DecryptedData);
	return $DecryptedData;
}
function decrypt_file($file,$passphrase,$DecryptFile) 
{
	$iv = substr(md5("\x1B\x3C\x58".$passphrase, true), 0, 8);
	$key = substr(md5("\x2D\xFC\xD8".$passphrase, true) .
	md5("\x2D\xFC\xD9".$passphrase, true), 0, 24);
	$opts = array('iv'=>$iv, 'key'=>$key);
	$fp = fopen($file, 'rb');
	stream_filter_append($fp, 'mdecrypt.tripledes', STREAM_FILTER_READ, $opts);
    
    $contents = fread($fp, filesize($file));
    $destination =$DecryptFile;
    $fpqq = fopen($destination, 'wb') or die("Could not open file for writing.");
    fwrite($fpqq, $contents) or die("Could not write to file.");
	//return $fp;
	return $destination;
}
// function to remove special characters from string
function RemoveSpecialChar($value)
{
    $title = str_replace( array( '\'', '"', ',' , ';', '<', '>','-' ), ' ', $value);
    return $title;
}

function uuid()
{
    return sprintf('%04x%04x-%04x-%04x-%04x-%04x%04x%04x',
        mt_rand(0, 0xffff), mt_rand(0, 0xffff),
        mt_rand(0, 0xffff),
        mt_rand(0, 0x0fff) | 0x4000,
        mt_rand(0, 0x3fff) | 0x8000,
        mt_rand(0, 0xffff), mt_rand(0, 0xffff), mt_rand(0, 0xffff)
    );
}

function custom_encrypt($string)
{
    $key = 'exx0n#smb.co.in@202O';
    return $encrypted = base64_encode(mcrypt_encrypt(MCRYPT_RIJNDAEL_256, md5($key),$string, MCRYPT_MODE_CBC, md5(md5($key))));
}

function GetResultStatus($EfObtMarks,$EfRemark,$EfPress)
{
    $GrandTotTxt=  ucwords(strtolower(numberToWords($EfObtMarks))) ;
    $CurrentEfObtMarks=''; $CurrentEfObtMarks=$EfObtMarks;
    $EfResultMsg='FAIL_VAL';
    if($EfObtMarks=='-11')
    {
       $EfObtMarks='AB'; 
       $GrandTotTxt="Absent";
    }
    if(empty($EfObtMarks))
    {
        $EfObtMarks='-';$GrandTotTxt="-";
    }
    if($EfRemark>0 and $CurrentEfObtMarks=='-11')//if student AB in all subject
    {
        $EfResultMsg="F_AB_INALL";
    }
    if($EfPress=='ATKT' and $CurrentEfObtMarks!='-11') //Fail with atkt
    {
        $EfResultMsg="F_ATKT_VAL";
    }

    $ResultArr=array($EfObtMarks,$GrandTotTxt,$EfResultMsg);
    return $ResultArr;
}

function ChkFileExt($temp_file_name,$ArrAllowedFile='')
{
    if(!empty($ArrAllowedFile))
    {
        $ExeFileExtention = $ArrAllowedFile;
    }
    else 
    {
        $ExeFileExtention = array('image/jpeg','image/png','application/pdf');
    }
	
	$finfo = finfo_open(FILEINFO_MIME_TYPE);
    $MimeType = finfo_file($finfo,$temp_file_name);
	if (in_array($MimeType,$ExeFileExtention))
	{
		return true;
	}
	else
	{
		return false;
	}
}

function PasswordEncryption($Pwd,$key)
{
    $encrypted = base64_encode(mcrypt_encrypt(MCRYPT_RIJNDAEL_256, md5($key), $Pwd, MCRYPT_MODE_CBC, md5(md5($key))));
    return $encrypted;
}
function PasswordDecryption($EncrString,$key)
{
    $decrypted = rtrim(mcrypt_decrypt(MCRYPT_RIJNDAEL_256, md5($key), base64_decode($EncrString), MCRYPT_MODE_CBC, md5(md5($key))), "\0");
    return $decrypted;
}
?>
