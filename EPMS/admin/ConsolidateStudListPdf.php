<?
ob_start();
require_once("../shared/shared_files.php");
$login_id=$_SESSION['login_id'];
$sturoleid=$_SESSION['sturoleid'];
$StuUniqId=$uniq_id=$_SESSION['uniq_id'];
$RgNo=$_SESSION['RgNo'];
date_default_timezone_set('Asia/Kolkata');
$TimeStamp=date('d-m-Y h:i:s A');
define("COPYRIGHT", "Powered by Talisma, a wholly owned subsidiary of Campus Management.", true);
include('../MPDF/mpdf.php');
$mpdf=new mPDF('win-1252','A4-L','','',15,15,40,10,10,5);
$mpdf->SetDisplayMode('fullpage');

/* $SnName=get_val("select concat(SnName,' ',SnYear) as SnName from Sessions where SnNo='$sel_session' limit 1","SnName");
$faculty_name=get_val("select FcDesc from Faculty where CfFacId='$sel_faculty'","FcDesc");
$colg_name=get_val("select CgName from Colleges where CgId='$sel_college' limit 1", "CgName");
$LevelName=get_val("select LevelName from CtCourseLevel where LevelId='$CfLevelId' limit 1", "LevelName"); */
$SnName=GetSnName($sel_session);
$ExminationName=get_val("select ExmFullName from CtDefExam  where SnNo='$sel_session' and SnSrNo='$sel_session'","ExmFullName");
if(NAAC_CAPTION=='True')
{
   $NaacDesc= NaacCaption($sel_session); 
}
$header='
<table border="1" width="100%" style="border-collapse: collapse;">
    <tbody>
        <tr>
            <td align="center"><img src="'.UNIVERSITY_LOGO.'" height="08%" width="08%" /></td>
            <td align="center"><h3>'.UNIVERSITY_NAME_HALLTICKET.'</h3><h5>'.$NaacDesc.'</h5><br><h4>Consolidated Student List</h4></td>
        </tr>
    </tbody>
</table>
<table border="1" width="100%" style="border-collapse: collapse;">
<tr>
<td><b>Academic Year : </b>'.$SnName.'</td>
<td><b>Name of Examination : </b>'.$ExminationName.'</td>
</tr>
</table>
';
$mpdf->SetHTMLHeader($header);

$footer = '<table width="100%" style="border:0px !important;margin-top:15%;">
<tr>
	<td  align="left" style="font-size:11px !important; border:0px !important;">Print Date:'.$TimeStamp.'</td>
	<td  align="center" style="font-size:11px !important; border:0px !important;">'.COPYRIGHT.'</td>
	<td  style="font-size:11px !important; border:0px !important;">Page {PAGENO} of {nb}</td>
</tr>
</table>';
$mpdf->SetHTMLFooter($footer);

$SqlColleges="select CgId,CgName from Colleges";
$ResColleges=fexecute($SqlColleges);
unset($ArrCgId);unset($ArrCgName);
while($DataColleges=farray_fetch($ResColleges)) 
{  
    $ArrCgId[]=$DataColleges['CgId'];
    $ArrCgName[]=$DataColleges['CgName'];
}

$SqlCourses="select CfCoId,CoName from Courses";
$ResCourses=fexecute($SqlCourses);
unset($ArrCfCoId);unset($ArrCoName);
while($DataCourses=farray_fetch($ResCourses)) 
{  
    $ArrCfCoId[]=$DataCourses['CfCoId']; 
    $ArrCoName[]=$DataCourses['CoName'];
}
?>
<html>
<head>
<style type="text/css">
table thead tr {
	
}
table thead th {
	font-size:12px;
	padding:3px !important;
	padding-left:05px !important;
}
table tbody td {
	font-size:12px;
	padding:2px !important;
	padding-left:05px !important;
}
</style>
</head>
<body>

<?

foreach($ArrCgId as $Index1 => $SingleCollege)
{
    $ClgNameIndex=array_search($SingleCollege,$ArrCgId);
    $ClgName=$ArrCgName[$ClgNameIndex];
    foreach($ArrCfCoId as $Index2 => $SingleCourse)
	{
        $CoNameIndex=array_search($SingleCourse,$ArrCfCoId);
        $CoName=$ArrCoName[$CoNameIndex];
       
        echo "<font color='black'><b>Course Name: </b>" .$CoName ."</b></font>"; echo "<br>";
        echo "<font color='black'><b>College Name: </b>" .$ClgName ."</b></font><br>";
?>
        <table width="100%" style="margin-top:10px; margin-bottom:10px;border-collapse: collapse;" border="1" >
        <thead>
			<tr>
                <th>Sr. No.</th>
                <th align="left">Name of Students</th>
                <th>PRN</th>
                <th>Sign</th>
                
	        </tr>
        </thead>
        <tbody>
            <?
            $SqlStud="select * from icrregnforms where BatchNo='$sel_session' and CfSnSrNo='$sel_session' and CgId='$SingleCollege' and CfCoId='$SingleCourse' ORDER BY  `Name` ASC";
            $ResStud=fexecute($SqlStud);
            $Count=0;
            $notfound = mysqli_num_rows($ResStud);
            if($notfound==0)
            {
                echo "</table><span style='color:red;'>No Recored Found...!</span><br>";
            }
            else
            {
                while($GetRes=farray_fetch($ResStud))
                {
                    extract($GetRes);
                    $FullName= $CfLastName." ".$Name." ".$Father;
?>                 
                    <tr>
                        <td align="center"><?echo ++$Count;?></td>
                        <td><?echo $FullName;?></td>
                        <td align="center"><?echo $RgNo;?></td>
                        <td style="padding:15px;"></td>
                    </tr>
<?
                }
            }
            ?>
        </tbody>
        </table>
<?
    }
}
?>

</body>

</html>
<?
$html = ob_get_contents();
ob_end_clean();
$mpdf->WriteHTML($html);
$mpdf->Output(); 
exit;
?>