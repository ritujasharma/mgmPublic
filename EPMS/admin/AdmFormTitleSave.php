<?
session_start();
$login_id=$_SESSION['login_id'];
$sturoleid=$_SESSION['sturoleid'];
require_once("../shared/shared_files.php");
extract($_POST);
$WrkFlwId="2";

if(sizeof($ArrTitleEsId)>0)
{
    foreach($ArrTitleEsId as $SingleTitleEsId)
    {
        unset($ArrOfComb);
        $ArrOfComb=explode("|",$SingleTitleEsId);
        if(!in_array($ArrOfComb[0],$ArOfEsId))
        {
            $ArOfEsId[]=$ArrOfComb[0];
            $ArOfTitleEsId[]=$ArrOfComb[1];
        }
        else
        {
            new_alert('fa fa-warning', 'WARNING', 'Please Select Only 1 Title / Syllabus For Each Subject...!', 'Red', 'close', '');
            exit();
        }

    }
    
    if(sizeof(array_unique($ArrTitleElgEsId))!=sizeof($ArOfEsId))
    {
        new_alert('fa fa-warning', 'WARNING', 'Please Select Atleast 1 Title / Syllabus For Each Subject...!', 'Red', 'close', '');
        exit();
    }
    
    $PipeTitleEsId="|".implode("|",$ArOfTitleEsId)."|";
    $SqlAdmForm="update CtAdmsnForm set AdmTitleEsId='$PipeTitleEsId' where AfId='$AfId' limit 1";
    $ResAdmForm=fexecute($SqlAdmForm);

    if($ResAdmForm)
    {
        new_alert('fa fa-check', 'SUCCESS', 'Syllabus / Title Details Saved Successfully...!', 'Green', 'close', 'AdmFormList.php');
        exit();
    }
    else 
    {
        new_alert('fa fa-warning', 'WARNING', 'Failed To Save Syllabus / Title Details...!', 'Red', 'close', 'AdmFormList.php');
        exit();
    }
}
else
{
    new_alert('fa fa-warning', 'WARNING', 'Please Select Title / Syllabus To Proceed...!', 'Red', 'close', '');
    exit();
}
?>