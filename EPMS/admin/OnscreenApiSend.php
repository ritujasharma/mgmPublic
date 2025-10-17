<?php
function getCustomHeader(){
	$header = array();
	foreach($_SERVER as $index=>$server){
	if(strpos($index, 'HTTP_')!==false){
		$header[str_replace('HTTP_', '',$index)] = $server;
	}
	}
	return $header;
}

$getCustomHeader = getCustomHeader();

$UserName=$getCustomHeader['USERNAME'];
$Pwd=$getCustomHeader['PWD'];
$RequestFor= $getCustomHeader['REQUESTFOR'];

if($UserName=='OnscreenApi' and $Pwd=='KimsKarad@SmbExxon@2021@Covid' and $RequestFor!='TeacherData')
{
    $XLMode="True";
    require_once("../shared/config.php");
    
    $SqlDesiMaster="select * from ".$RequestFor;
    $ResDesiMaster=$conn->query($SqlDesiMaster);
    while($GetDesiMaster=mysqli_fetch_assoc($ResDesiMaster))
    {
        $ArrayOfData[]=$GetDesiMaster;
    }
    
    echo json_encode(array($RequestFor => $ArrayOfData), JSON_PRETTY_PRINT);
}
elseif($UserName=='OnscreenApi' and $Pwd=='KimsKarad@SmbExxon@2021@Covid') 
{
    $XLMode="True";
    require_once("../shared/config.php");
    if($RequestFor=='TeacherData')
    {
        $SqlTsub="SELECT t.TId,t.TeacherId, t.FullName, t.MiddleName, t.LastName, t.Mobile, t.EmailId,t.LoginId, t.CgId,t.Gender, tt.CfSubId FROM `TeacherProfile` as t inner join teachertaughtsub as tt on t.TId=tt.TeacherId and t.ProfileStat='F' and tt.EntryStat='1' and tt.ApproveStat='COE' inner join TeacherApprovalDetails as ta on tt.TeacherId=ta.TeId and ta.AcptStat='Y' and tt.CfSubId=ta.SubId";
        $ResTsub=$conn->query($SqlTsub);
        while($GetTSub=mysqli_fetch_assoc($ResTsub))
        {
            extract($GetTSub);
            $ExamSubSql="SELECT ExmSubId FROM `AcadExmSubAsgn` where AcdSubId='$CfSubId' and AcadSubStat='1'";
            $ResExm=$conn->query($ExamSubSql);unset($ArrOfSub);
            while($GetExamSub=mysqli_fetch_assoc($ResExm))
            {
            	extract($GetExamSub);
            	$ArrOfSub[]=$ExmSubId;
            }
            $LoginDetails="SELECT uname,upass FROM `CtLogin` where login_id='$LoginId' limit 1";
            $ResLog=$conn->query($LoginDetails);
            $GetTLog=mysqli_fetch_assoc($ResLog);
            extract($GetTLog);
            $Data=array(
                "TId"=>$TId,
                "TeacherFirstName"=>$FullName,
                "TeacherMiddleName"=>$MiddleName,
                "TeacherLastName"=>$LastName,
                "TeacherEmailId"=>$EmailId,
                "TeacherMobile"=>$Mobile,
                "TeacherGender"=>$Gender,
                "TeacherCollege"=>$CgId,
                "TeacherUserName"=>$uname,
                "TeacherPassword"=>$upass,
                "TeacherSubject"=>$ArrOfSub
            );
            $ArrayOfData[]=$Data;
            

        }
    }
    echo json_encode(array($RequestFor => $ArrayOfData), JSON_PRETTY_PRINT);
}
?>