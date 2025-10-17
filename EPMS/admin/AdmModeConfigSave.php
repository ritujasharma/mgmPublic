<?
session_start();
require_once("../shared/shared_files.php");
extract($_POST);
$EntryBy=$_SESSION['login_id'];
date_default_timezone_set('Asia/Kolkata');
$EntryTime=date('Y-m-d h:i:sa');

if($_GET['spcl_value']=='FlushTextBoxes1')
{
    ?><script>$(".abc").hide();</script><?
    ?><script>$("#DivMarks").hide();$("#DivCentPref").hide();</script><?
    $ArrFlush=['AdmModeLevel','AdmModeId','AdmModeCode', 'AdmModeName','AdmModeMarks','CenterPrefC'];
    foreach($ArrFlush as $SingleFlush)
    {
        ?><script>$("#<? echo $SingleFlush;?>").val("");</script><?
    }

    $ArrOfLabelId=['LabelCode','LabelMarks','LabelName'];

    if($AdmModeType=='3')
    {
        ?><script>$("#DivMarks").show();$("#DivCentPref").show();</script><?
        $ArrOfLabelName=['Entrance Code','Entrance Total Marks','Entrance Full Name'];
    }
    elseif($AdmModeType=='2')
    {
        $ArrOfLabelName=['Merit Code','','Merit Full Name'];
    }
    else
    {
        $ArrOfLabelName=['Mode Code','','Mode Full Name'];
    }
    
    foreach($ArrOfLabelId as $Index1 => $SingleLabelId)
    {
        $SingleLabelName=$ArrOfLabelName[$Index1];
        ?><script>$('#<? echo $SingleLabelId; ?>').html('<? echo $SingleLabelName; ?>');</script><?
    }
}
elseif($_GET['spcl_value']=='FlushTextBoxes2')
{
    $ArrFlush=['AdmModeId','AdmModeCode', 'AdmModeName','AdmModeMarks','CenterPrefC'];
    ?><script>ajax_combo3("AdmModeConfigSave.php","#AdmModeConfig","#ExmListView","",".body_overlay","ShowDefExam");</script><?
    foreach($ArrFlush as $SingleFlush)
    {
        ?><script>$("#<? echo $SingleFlush;?>").val("");</script><?
    }
}
elseif($_GET['spcl_value']=='SaveDefExam' and $AdmModeId=='')
{
    
    $ArrFlush=['AdmModeType','AdmModeLevel','AdmModeCode', 'AdmModeName'];
    if($AdmModeType=='3'){ array_push($ArrFlush,'CenterPrefC');}
    foreach($ArrFlush as $SingleFlush)
    {
        if($$SingleFlush=='')
        {
            new_alert('fa fa-warning', 'WARNING', 'Please Select / Enter <font color="red"><b>*</b></font> Marked Compulsory Fields...!', 'Red', 'close','','','',$SingleFlush);
            exit();
        }
    }

    if($AdmModeMinPref>$AdmModeMaxPref)
    {
        new_alert('fa fa-warning', 'WARNING', 'Minimum Preferences Should Be Less Than Maximum Preferences...!', 'Red', 'close','','','');
        exit();
    }

    if($AdmModeThPref>$AdmModeMaxPref)
    {
        new_alert('fa fa-warning', 'WARNING', 'Threshold Preferences Should Be Less Than Maximum Preferences...!', 'Red', 'close','','','');
        exit();
    }
    $ArrForExtraInfo=array(
        "CenterPrefCount"=>$CenterPrefC
        );
    $ArrForExtraInfoEncoded=json_encode($ArrForExtraInfo);
    $SqlInsert="INSERT INTO `AdmModeConfig`(`AdmModeId`, `AdmModeType`, `AdmModeLevel`, `AdmModeCode`, `AdmModeName`, `AdmModeStat`, `EntryStat`, `EntryBy`, `EntryTime`, `AdmModeMarks`,`AdmModeExtra`) VALUES ('', '$AdmModeType', '$AdmModeLevel', '$AdmModeCode', '$AdmModeName', '1', 'E', '$EntryBy', '$EntryTime', '$AdmModeMarks','$ArrForExtraInfoEncoded')";
    $ResInsert=fexecute($SqlInsert);

    $ArrFlush=['AdmModeCode', 'AdmModeName', 'AdmModeMarks','CenterPrefC'];
    foreach($ArrFlush as $SingleFlush)
    {
        ?><script>$("#<? echo $SingleFlush;?>").val("");</script><?
    }
    ?><script>ajax_combo3("AdmModeConfigSave.php","#AdmModeConfig","#ExmListView","",".body_overlay","ShowDefExam");</script><?
    if($ResInsert)
    {
        new_alert('fa fa-success', 'Success', 'Admission Mode Configuration Defined Successfully...!', 'Green', 'close','','','');
        exit();
    }
    else 
    {
        new_alert('fa fa-warning', 'WARNING', 'Unable To Save Admission Mode Configuration...!', 'Red', 'close','','','','');
            exit();
    }
}
elseif($_GET['spcl_value']=='SaveDefExam' and $AdmModeId!='')
{
    $ArrFlush=['AdmModeLevel','AdmModeCode', 'AdmModeName'];
    if($AdmModeType=='3'){ array_push($ArrFlush,'CenterPrefC');}
    foreach($ArrFlush as $SingleFlush)
    {
        if($$SingleFlush=='')
        {
            new_alert('fa fa-warning', 'WARNING', $SingleFlush.'Please Select / Enter <font color="red"><b>*</b></font> Marked Compulsory Fields...!', 'Red', 'close','','','',$SingleFlush);
            exit();
        }
    }

    if($AdmModeMinPref>$AdmModeMaxPref)
    {
        new_alert('fa fa-warning', 'WARNING', 'Minimum Preferences Should Be Less Than Maximum Preferences...!', 'Red', 'close','','','');
        exit();
    }

    if($AdmModeThPref>$AdmModeMaxPref)
    {
        new_alert('fa fa-warning', 'WARNING', 'Threshold Preferences Should Be Less Than Maximum Preferences...!', 'Red', 'close','','','');
        exit();
    }
    $ArrForExtraInfo=array(
        "CenterPrefCount"=>$CenterPrefC
        );
    $ArrForExtraInfoEncoded=json_encode($ArrForExtraInfo);
    $SqlUpdate="UPDATE `AdmModeConfig` set AdmModeCode='$AdmModeCode', AdmModeName='$AdmModeName', AdmModeMarks='$AdmModeMarks',AdmModeExtra='$ArrForExtraInfoEncoded' where AdmModeId='$AdmModeId' limit 1";
    $ResUpdate=fexecute($SqlUpdate);

    $ArrFlush=['AdmModeId','AdmModeCode', 'AdmModeName', 'AdmModeMarks','CenterPrefC'];
    foreach($ArrFlush as $SingleFlush)
    {
        ?><script>$("#<? echo $SingleFlush;?>").val("");</script><?
    }
    ?><script>ajax_combo3("AdmModeConfigSave.php","#AdmModeConfig","#ExmListView","",".body_overlay","ShowDefExam");</script><?
    if($ResUpdate)
    {
        new_alert('fa fa-success', 'Success', 'Admission Mode Configuration Details Updated Successfully...!', 'Green', 'close','','','');
        exit();
    }
    else 
    {
        new_alert('fa fa-warning', 'WARNING', 'Unable To Update Admission Mode Configuration Details...!', 'Red', 'close','','','','');
            exit();
    }
}
elseif($_GET['spcl_value']=='EditExam')
{
    $AdmModeId=$_GET['del_id'];
    $SqlAdmModeExam="select * from AdmModeConfig where AdmModeId='$AdmModeId' limit 1";
    $ResAdmModeExam=fexecute($SqlAdmModeExam);
    $GetAdmModeExam=farray_fetch($ResAdmModeExam);
    extract($GetAdmModeExam);
    $JsDecodeAdmModeExtra=json_decode($AdmModeExtra);
    $CenterPrefC=$JsDecodeAdmModeExtra->CenterPrefCount;
    $ArrFlush=['AdmModeId','AdmModeLevel','AdmModeCode', 'AdmModeName', 'AdmModeMarks','CenterPrefC'];
    foreach($ArrFlush as $SingleSetValue)
    {
        ?><script>$("#<? echo $SingleSetValue;?>").val("<? echo $$SingleSetValue; ?>");</script><?
    }
}
elseif($_GET['spcl_value']=='DeleteExam')
{
    $AdmModeId=$_GET['del_id'];
    
    $CheckDependency[]=ReferentialIntegrity("CoSchedules","CShId","CShAdmModeId",$AdmModeId,"1","");

    if(!in_array('True',$CheckDependency))
	{
        $SqlDelete="update AdmModeConfig set AdmModeStat='0' where AdmModeId='$AdmModeId' limit 1";
	    $ResDelete=fexecute($SqlDelete);
    }

	$ArrFlush=['AdmModeId','AdmModeCode', 'AdmModeName', 'AdmModeMarks','CenterPrefC'];
	foreach($ArrFlush as $SingleSetValue)
	{
		?><script>$("#<? echo $SingleSetValue;?>").val("");</script><?
	}

	?><script>ajax_combo3("AdmModeConfigSave.php","#AdmModeConfig","#ExmListView","",".body_overlay","ShowDefExam");</script><?
	if($ResDelete)
	{
		new_alert('fa fa-success', 'Success', 'Admission Mode Configuration Details Deleted Successfully...!', 'Green', 'close','','','');
		exit();
    }
    elseif(in_array('True',$CheckDependency))
    {
        new_alert('fa fa-warning', 'WARNING', 'Referential Integrity : Unable To Delete Record...!', 'Red', 'close');
        die();
    }
	else 
	{
		new_alert('fa fa-warning', 'WARNING', 'Unable To Delete Admission Mode Configuration Deails...!', 'Red', 'close','','','','');
			exit();
	}
}
elseif($_GET['spcl_value']=='ShowDefExam')
{
	include("AdmModeConfigTbl.php");
}
?>