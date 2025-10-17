<?
$ShowHeader='1';
$ShowFooter='1';
require_once("../shared/shared_files.php");
extract($_POST);
$SingleCate=$_REQUEST['SingleCate'];
$PhyCount=$_REQUEST['PhyCount'];
$Foreigner=$_REQUEST['Foreigner'];
$GetCaste=$_REQUEST['GetCaste'];

$Condition="" ; $CondiCaste=""; $Report=""; $CondForeign="";
if($PhyCount!='')
{
    $Condition= " and b.PhyHand='y'";
    //$Condition= " and c.StuPhyHand > 0";
    $Report= " PHY";
}
elseif($SingleCate!='')
{
    $CondiCaste= "  and b.Caste='$SingleCate'";
    //$CondiCaste= "  and c.StuConstiCate='$SingleCate'";
    $Report=get_val("select CatCode from CtCatMaster where CatId='$SingleCate' limit 1","CatCode");
}
elseif($Foreigner!='')
{
    $CondForeign= " and b.Nation!='77'";
    $Report = "International";
}
?>
<html>
<head>
<style type="text/css">
table tr tr {
background-color:#d8d6d4;
}
table thead tr th
{
    text-align: center;
}
table tr th {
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
    $FacName=GetMasterName('Faculty',$sel_faculty);
    $CoName=GetMasterName('Courses',$CfCoId);

    $SqlExams="select EmId, EmName from Exams where CfCoId='$CfCoId' and EntryStat='1'";
    $ResExams=fexecute($SqlExams);
    unset($ArrayEmId); unset($ArrayEmName);
    while($DataExams=farray_fetch($ResExams))
    {
        $ArrayEmId[]=$EmId=$DataExams['EmId'];
        $ArrayEmName[]=$EmName=$DataExams['EmName'];
    }
    ?>


<div id="ShowList" class="table-responsive abc">
<span style="font-size: 18px;"> <?echo $Report;?> Student Report</span><br><br>
<table id="myTable" width="100%" class="table mytable table-hover table-bordered">
    <thead>
   <!--  <tr>
        <td><?echo $Report;?> Student Report</td>
    </tr> -->
    <tr>
        <td colspan="5">Faculty :  <?echo $FacName;?></td>
    </tr>
    <tr>
        <th style="text-align: left;">Course</th>
        <th  style="text-align: left;">Year</th>
        <th>Total Students</th>
        <th>Male</th>
        <th>Female</th>
    </tr>
    </thead>
    <tbody>
    
        <?  
            $ExamCount=sizeof($ArrayEmId);
            foreach($ArrayEmId as $Index => $SingleEmId)
            { 
               //$GetTotalStud=get_val("select count(distinct(a.StuUniqId)) as Cnt from ((TabStuPersonal as a inner join TabStuAcademic as b on a.StuId=b.StuId and a.StuUniqId=b.StuUniqId and a.StuStat=b.StuStat) inner join TabStuReservation as c on a.StuId=c.StuId and a.StuUniqId=c.StuUniqId and a.StuStat=c.StuStat) where a.StuSnNo='$sel_session' and b.StuAcadFacId='$sel_faculty' and b.StuAcadCoId='$CfCoId' and b.StuAcadEmId='$SingleEmId' and b.StuAcadCgId='$sel_college'  and a.EntryStat = 'A' $CondiCaste $Condition  limit 1","Cnt");

               //$GetFemaleCnt=get_val("select count(distinct(a.StuUniqId)) as FCnt from ((TabStuPersonal as a inner join TabStuAcademic as b on a.StuId=b.StuId and a.StuUniqId=b.StuUniqId and a.StuStat=b.StuStat) inner join TabStuReservation as c on a.StuId=c.StuId and a.StuUniqId=c.StuUniqId and a.StuStat=c.StuStat) where a.StuSnNo='$sel_session' and b.StuAcadFacId='$sel_faculty' and b.StuAcadCoId='$CfCoId' and b.StuAcadEmId='$SingleEmId' and b.StuAcadCgId='$sel_college'  and a.EntryStat = 'A' and a.StuGender='F' $CondiCaste $Condition limit 1","FCnt");

              // $GetmaleCnt=get_val("select count(distinct(a.StuUniqId)) as MCnt from ((TabStuPersonal as a inner join TabStuAcademic as b on a.StuId=b.StuId and a.StuUniqId=b.StuUniqId and a.StuStat=b.StuStat) inner join TabStuReservation as c on a.StuId=c.StuId and a.StuUniqId=c.StuUniqId and a.StuStat=c.StuStat) where a.StuSnNo='$sel_session' and b.StuAcadFacId='$sel_faculty' and b.StuAcadCoId='$CfCoId' and b.StuAcadEmId='$SingleEmId' and b.StuAcadCgId='$sel_college'  and a.EntryStat = 'A' and a.StuGender='M' $CondiCaste $Condition  limit 1","MCnt");

               $GetTotalStud=get_val("select count(distinct(a.StuUniqId)) Cnt from TabStuPersonal as a inner join icrregnforms as b on a.StuId=b.StuId and a.StuUniqId=b.uniq_id where a.StuSnNo='$sel_session' and b.CfFcId='$sel_faculty' and b.CgId='$sel_college' and  b.CfCoId='$CfCoId' and b.EmId='$SingleEmId' $CondiCaste $Condition $CondForeign limit 1","Cnt");
               
               $GetmaleCnt=get_val("select count(distinct(a.StuUniqId)) MCnt from TabStuPersonal as a inner join icrregnforms as b on a.StuId=b.StuId and a.StuUniqId=b.uniq_id where a.StuSnNo='$sel_session' and b.CfFcId='$sel_faculty' and b.CgId='$sel_college' and  b.CfCoId='$CfCoId' and b.EmId='$SingleEmId' and b.Sex='M' $CondiCaste $Condition $CondForeign limit 1","MCnt");

                $GetFemaleCnt=get_val("select count(distinct(a.StuUniqId)) FCnt from TabStuPersonal as a inner join icrregnforms as b on a.StuId=b.StuId and a.StuUniqId=b.uniq_id where a.StuSnNo='$sel_session' and b.CfFcId='$sel_faculty' and b.CgId='$sel_college' and  b.CfCoId='$CfCoId' and b.EmId='$SingleEmId' and b.Sex='F' $CondiCaste $Condition $CondForeign limit 1","FCnt"); 

                 

                ?>
                <tr>
                    <?if($Index<1){?>
                    <td rowspan="<?echo $ExamCount;?>"  style="vertical-align:middle;"><?echo $CoName;?></td>
                    <? } ?>

                    <td><?echo $ArrayEmName[$Index];?></td>

                    <td style="text-align: center;"><?echo $GetTotalStud; ?></td>

                    <td style="text-align: center;"><a href="AdmStatdetailedList.php?sel_session=<? echo $sel_session; ?>&sel_faculty=<? echo $sel_faculty; ?>&CfCoId=<? echo $CfCoId; ?>&sel_college=<? echo $sel_college; ?>&SingleEmId=<? echo $SingleEmId; ?>&SingleCate=<? echo $SingleCate; ?>&PhyCount=<? echo $PhyCount; ?>&Foreigner=<? echo $Foreigner; ?>&Sex=<? echo "M"; ?>"  target="_blank"> <?echo $GetmaleCnt; ?></a></td>

                    <td style="text-align: center;"> <a href="AdmStatdetailedList.php?sel_session=<? echo $sel_session; ?>&sel_faculty=<? echo $sel_faculty; ?>&CfCoId=<? echo $CfCoId; ?>&sel_college=<? echo $sel_college; ?>&SingleEmId=<? echo $SingleEmId; ?>&SingleCate=<? echo $SingleCate; ?>&PhyCount=<? echo $PhyCount; ?>&Foreigner=<? echo $Foreigner; ?>&Sex=<? echo "F"; ?>"  target="_blank"> <?echo $GetFemaleCnt; ?></a></td>
                </tr>
                <?
            }
        ?>
    </tbody>
</table>
</div>

</body>
</html>