<?
$JqueryInclude='1'; 
require_once("../shared/shared_files.php");
date_default_timezone_set('Asia/Kolkata');
$TimeStamp=date('d-m-Y h:i:s A');

header("Content-type: application/octet-stream");  
header("Content-Disposition: attachment; filename=StudentPendingRegForm.xls");  
header("Pragma: no-cache");  
header("Expires: 0");


$sqlStuPersonal="select distinct(a.StuUniqId),a.StuFullNameEng, a.StuId, a.StuMothNameEng, a.StuMidNameEng, a.StuLastNameEng, a.StuGender, a.StuBirthDate, a.EntryStat, a.RejectStat, a.StuWrkFlwMode,a.StuRgNo from TabStuPersonal as a inner join TabStuAcademic as b on a.StuId=b.StuId and a.StuUniqId=b.StuUniqId and a.StuStat=b.StuStat and a.StuSnNo='$sel_session' and a.StuStat='1' and b.StuAcadFacId='$FacId' and b.StuAcadCoLvl='$sel_level' and b.StuAcadCoId='$sel_course' and b.StuAcadBrId='$sel_branch' and b.StuAcadEmId='$EmId' and b.StuAcadCgId='$sel_college' and a.StuStat='1' and b.StuStat='1'  and a.EntryStat='6'";

//$sqlStuPersonal="select * from TabStuPersonal where StuStat='1' and EntryStat='6' ";
$RessqlStuPersonal=fexecute($sqlStuPersonal);?>
    <table border="1" style="border-collapse: collapse;">
        <thead>
                <tr>
                    <th style="text-align:center;">Student Id</th>
                    <th>Full Name ( As Per Certificate )</th>
                    <th>Father Name</th>
                    <th>Mother Name</th>
                    <th>Gender</th>
                    <th style="text-align:center;">Date of Birth</th>
                    <th style="text-align:center;">Reg. No. / PR No.</th>
                    <th style="text-align:center;">Mobile</th>
                    <th>Email</th>
                   
                   
                </tr>
        </thead>
        <tbody><?$Count=0;
            while($GetData=farray_fetch($RessqlStuPersonal))
            {
                extract($GetData);
                $ArrAllStud[]=$Row['StuId'];
                if($StuGender=="M"){ $StuGenderVal="Male"; }
                elseif($StuGender=="F"){ $StuGenderVal="Female"; }
                $date=date("d-m-Y", strtotime($StuBirthDate));

                $SqlTabStuAddress="select StuMobNo,StuEmailId from TabStuAddress where StuUniqId='$StuUniqId' and StuId='$StuId' limit 1";
                $ResSqlTabStuAddress=fexecute($SqlTabStuAddress);
                $RowSqlTabStuAddress=farray_fetch($ResSqlTabStuAddress);
                extract($RowSqlTabStuAddress);
                ?>
                <tr>
                    <td style="text-align:center;"><?echo ++$Count;?></td>
                    <td><?echo $StuFullNameEng;?></td>
                    <td><?echo $StuMidNameEng;?></td>
                    <td><?echo $StuMothNameEng;?></td>
                    <td><?echo $StuGenderVal;?></td>
                    <td style="text-align:center;"><?echo $date;?></td>
                    <td style="text-align:center;mso-number-format:'@';" ><?echo $StuRgNo;?></td>
                    <td><?echo $StuMobNo;?></td>
                    <td><?echo $StuEmailId;?></td>
                </tr>
                <?
            }
            ?>
        </tbody>
    </table>
