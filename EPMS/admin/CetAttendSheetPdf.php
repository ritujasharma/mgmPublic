<?
// $ShowHeader='1';
// $ShowFooter='1';
ob_start();
require_once("../shared/shared_files.php");
$login_id=$_SESSION['login_id'];
$sturoleid=$_SESSION['sturoleid'];
date_default_timezone_set('Asia/Kolkata');
$TimeStamp=date('d-m-Y h:i:s A');
extract($_POST);
$CgId=$_SESSION['CgId'];
include('../MPDF/mpdf.php');
$mpdf=new mPDF('win-1252','A4-L','','',15,15,55,10,10,10);
$mpdf->SetDisplayMode('fullpage');
$SnName=GetSnName($sel_session);
$EntName=get_val("select EntName from `CtEntranceExm` where FacId='$sel_faculty'","EntName");
$CgName=get_val("select CgName from Colleges where CgId='$sel_college' limit 1","CgName");
$SqlCtCetTimeTable="SELECT * FROM `CtCetTimeTable` where SnNo='$sel_session' and EntId='$EntId' and EntryStat='1'";
$ResCtCetTimeTable=fexecute($SqlCtCetTimeTable);
$RowCtCetTimeTable=farray_fetch($ResCtCetTimeTable);
$EntDate=$RowCtCetTimeTable['EntDate'];
$Date=date_create($EntDate);
$EntDate=date_format($Date,"d-m-Y");
$EntTime=$RowCtCetTimeTable['EntStartTime']." - ".$RowCtCetTimeTable['EntEndTime'];

$header='
<table border="1" width="100%" style="border-collapse: collapse;">
    <tbody>
        <tr>
            <td align="center"><img src="'.UNIVERSITY_LOGO.'" height="08%" width="08%" /></td>
           
              <td align="center" colspan="3"><h3>'.UNIVERSITY_NAME_HALLTICKET.'</h3><br><h4>'.$CgName.'</h4><br><h4>CET Examination Attendance Sheet</h4></td>
        </tr>
        <tr>
            <td style="padding-top:10px;padding-bottom:10px;"><b>Academic Year :</b> '.$SnName.'</td>
            <td style="padding-top:10px;padding-bottom:10px;"><b>Name Of Examination :</b> '.$EntName.'</td>
            <td style="padding-top:10px;padding-bottom:10px;"><b>Center Name :</b> '.$CgName.'</td>
            <td style="padding-top:10px;padding-bottom:10px;"><b>Exam Date & Time :</b> '.$EntDate." - ".$EntTime.'</td>
        </tr>
    </tbody>
</table>
';
$mpdf->SetHTMLHeader($header);
$PrintDate=date("d-m-Y", strtotime($CurrentTime));
$mpdf->setFooter("Print Date: $PrintDate || Signature of Supervisor");

?>
<html>
<head>
<style type="text/css">
    table thead tr {
        
    }
    table thead th {
        font-size:10px;
        padding:2px !important;
        padding-left:05px !important;
    }
    table tbody td {
        font-size:10px;
        padding:2px !important;
        padding-left:05px !important;
    }
</style>
</head>
<body>
    <table border="1" width="100%" style="border-collapse: collapse;">
       <thead repeat_header="1">
            <tr>
                <th width="05%" style="text-align:center"><b>No</b></th>
                <th width="15%" style="text-align:center"><b>Candidate Photo</b></th>
                <th width="30%" style="text-align:left"><b>Candidate Name</b></th>
                <th width="10%" style="text-align:center"><b>Roll No.</b></b></th>
                <th width="10%" style="text-align:center"><b>Birthdate</b></th>
                <th width="10%" style="text-align:center"><b>Gender</b></th>
                <th width="15%" style="text-align:left"><b>Physically Handicap</b></th>
                <th width="20%" style="text-align:center"><b>Candidate Signature</b></th>
            </tr>
        </thead>
        <tbody>
        	<?
        	    $SqlStudentList="select a.StuId, a.StuCetId, a.StuRollNo, a.StuPrefLocation, a.StuPayStat, a.StuUniqId, b.StuFirstNameEng, b.StuMidNameEng, b.StuLastNameEng, b.StuBirthDate, b.StuGender from CtCetStuRequest as a inner join TabStuPersonal as b where b.StuSnNo='$sel_session' and EntId='$EntId' and a.StuId=b.StuId and a.StuExmCent='$sel_college' order by a.StuPrefLocation ASC";
                $ResStudentList=fexecute($SqlStudentList);
                while($GetStudentList=farray_fetch($ResStudentList))
                {
                    extract($GetStudentList);
                    $CheckedStat='';
                    $StudentName=$StuLastNameEng." ".$StuFirstNameEng." ".$StuMidNameEng;
                    $DOB = date("d-m-Y", strtotime($StuBirthDate));
                   $StuPhyHand=get_val("select PhyHandName from PhyHandMaster where PhyHandId in (select StuPhyHand from TabStuReservation where StuUniqId='$StuUniqId')","PhyHandName");
                    if( $StuPhyHand==''){$StuPhyHand="NA";}
                    $SqlIcr="select * from TabStuPersonal where StuUniqId='$StuUniqId' limit 1";
                    $ResIcr=fexecute($SqlIcr);
                    $DataIcr=farray_fetch($ResIcr);
                    extract($DataIcr);
                    $ProfImg="PROF_".$StuUniqId.".jpg";
                    $SignImg="SIGN_".$StuUniqId.".jpg";
                    $ProfilePath="../uploads/".$StuUniqId."/".$ProfImg;
                    $SignPath="../uploads/".$StuUniqId."/".$SignImg;
                    if(!file_exists($ProfilePath))
                    {
                        $ProfilePath="../uploads/NoImgProf.jpg";
                    }

                    if(!file_exists($SignPath))
                    {
                        $SignPath="../uploads/NoImgProf.jpg";
                    }
                    ?>
                    <tr>
                        <td style="text-align:center"><? echo ++$Count;?></td>
                    	<td style="text-align:center"  height="111px;">
                        <img src="<? echo $ProfilePath; ?>" height="109" width="100">
                        </td>
			            <td style="text-align:left"><? echo $StudentName; ?></td>
			            <td style="text-align:center"><? echo $StuRollNo; ?></td>
			            <td style="text-align:center"><? echo $DOB; ?></td>
			            <td style="text-align:center"><? echo $StuGender; ?></td>
			            <td style="text-align:left"><? echo $StuPhyHand; ?></td>
			            <td style="text-align:center"></td>
                    </tr>
                    <?
                }
                if($Count==0)
                {
                    ?><tr>
                        <td style="text-align:center;color:red; vertical-align:middle;" colspan="8">No Records Found...!</td>
                    </tr><?
                }
        	?>
        </tbody>
    </table>
</body>
</html>
<?

$html=ob_get_contents();
ob_end_clean();
$mpdf->WriteHTML(utf8_encode($html)); // HTML contains invalid UTF-8 character(s) - this error we added this line
$mpdf->Output();
?>