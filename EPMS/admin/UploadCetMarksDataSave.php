<?
session_start();
$login_id=$_SESSION['login_id'];
date_default_timezone_set('Asia/Kolkata');
$TimeStamp=date('Y-m-d h:i:sa');
require_once("../shared/shared_files.php");
extract($_POST);
$upload_date=$CurrentTime;

$ShowStudListFunc='ajax_combo3("UploadStudentDataSave.php","#UploadStudentData","#TdBranch","",".body_overlay","Course1")';

if($_REQUEST['spcl_value']=='BtnSave')
{
    $Error=0;
    $Insert=0;
    $Duplicate=0;
    
    $path="../"."DataUpload"."/".$upload_date;
    $name = $_FILES['stud_data_csv']['name'];
    $ext = strtolower(end(explode('.', $_FILES['stud_data_csv']['name'])));
    $type = $_FILES['stud_data_csv']['type'];
    $tmpName = $_FILES['stud_data_csv']['tmp_name'];
    if($ext==='csv')
    {
        $file_data = fopen($tmpName, 'r');  
        while($column = fgetcsv($file_data))  
        { 
            $row++;
            $StuRollNo=$column[0];
            $StuMarks=$column[1];

            $SqlStudDetails="select StuId, EntId, StuUniqId, StuConstiCate from CtCetStuRequest where StuRollNo='$StuRollNo' and StuStat='1' and EntryStat='E' limit 1";
            $ResStudDetails=fexecute($SqlStudDetails);
            $GetStudDetails=farray_fetch($ResStudDetails);
            extract($GetStudDetails);

            if($StuId!='' and $StuRollNo!='')
            {
                $Dob=get_val("select StuBirthDate from TabStuPersonal where StuUniqId='$StuUniqId' and StuStat='1' limit 1","StuBirthDate");
                $Tie1=get_val("select StuQualPercent from TabStuQualification where StuQualLvl='2' and StuUniqId='$StuUniqId' and StuStat='1' and EntryStat='E' order by StuQualId desc limit 1","StuQualPercent");
                $Tie2=get_val("select StuQualPercent from TabStuQualification where StuQualLvl='-112' and StuUniqId='$StuUniqId' and StuStat='1' and EntryStat='E' order by StuQualId desc limit 1","StuQualPercent");
                $Tie3=get_val("select StuQualPercent from TabStuQualification where StuQualLvl='-111' and StuUniqId='$StuUniqId' and StuStat='1' and EntryStat='E' order by StuQualId desc limit 1","StuQualPercent");
                $Tie4='0';
                $Tie5='0';

                $SqlUpdateEntryStat="update CtCetStuMarksMaster set EntryStat='0' where EntId='$EntId' and StuId='$StuId' and StuUniqId='$StuUniqId' and StuRollNo='$StuRollNo' and SnNo='$sel_session' order by MarksId desc limit 1";
                $ResUpdateEntryStat=fexecute($SqlUpdateEntryStat);

                $SqlInsertMarks="insert into CtCetStuMarksMaster (`MarksId`, `SnNo`, `EntId`, `StuId`, `StuUniqId`, `StuRollNo`, `StuMarks`, `Tie1`, `Tie2`, `Tie3`, `Tie4`,`Tie5`, `DateOfBirth`, `EntryStat`, `EntryBy`, `EntryTime`,`StuConstiCate`) VALUES ('','$sel_session','$EntId','$StuId','$StuUniqId','$StuRollNo','$StuMarks','$Tie1','$Tie2','$Tie3','$Tie4','$Tie5','$Dob','1','$login_id','$CurrentTime','$StuConstiCate')";
                $ResInsertMarks=fexecute($SqlInsertMarks);
            }
        }

        if($ResInsertMarks)
        {
            fclose($file_data);
            $target_path1=$path."/".$_FILES['stud_data_csv']['name']; 
            if (!file_exists($path)){   mkdir($path, 0777, true);} 
            move_uploaded_file($_FILES['stud_data_csv']['tmp_name'],$target_path1);
            new_alert('fa fa-check', 'Success', "CET Marks Uploaded Successfully...!", 'Green', 'close','','','','');
            exit();
        }
        else
        {
            new_alert('fa fa-warning', 'Warning', "Failed To Upload CET Marks...!", 'Red', 'close','','','','');
            exit();
        }
    }
}
?>