<?
$ShowHeader='1';
$ShowFooter='1';
require_once("../shared/shared_files.php");
extract($_POST); 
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
$SingleEmId=$_REQUEST['SingleEmId'];
$SingleCate=$_REQUEST['SingleCate'];
$PhyCount=$_REQUEST['PhyCount'];
$Foreigner=$_REQUEST['Foreigner'];
$Gender=$_REQUEST['Sex']; 

$Condition="" ; $CondiCaste=""; $Report=""; $CondForeign=""; $CondGender="" ;
if($SingleCate!='')
{
    $CondiCaste= "  and b.Caste='$SingleCate'";
    $Report=get_val("select CatCode from CtCatMaster where CatId='$SingleCate' limit 1","CatCode");
}
elseif($PhyCount!='')
{
    $Condition= " and b.PhyHand='y'";
    $Report= " PHY";
}
elseif($Foreigner!='')
{
    $CondForeign= " and b.Nation!='77'";
    $Report = "International";
}

if($Gender=='M')
{
     $CondGender = " and b.Sex='M' ";
     $Gen="Male";
}
elseif($Gender=='F')
{
     $CondGender = " and b.Sex='F' ";
     $Gen="Female";
}
?>
<span style="font-size: 18px;"> <?echo $Report;?> Student Report (<? echo $Gen;?>)</span><br><br>
<table id="myTable" class="table table-hover" width="100%">
    <thead>
        <tr>
            <td >Faculty :  <?echo $FacName;?></td>
        </tr>
        <tr>
            <th style="text-align:center">Sr. No</th>
            <th style="text-align:left">Student Name</th>
            <th style="text-align:center">Mobile No.</th>
            <th style="text-align:left">Email Id</th>
            <th style="text-align:left">Gender</th>
            <th style="text-align:left">Category</th>
            <th style="text-align:left">Specially Abled</th>
            <th style="text-align:center">Date of Birth</th>
        </tr>
    </thead>
    <tbody>
    <?
    $SqlStudentList="select distinct(a.StuUniqId), a.StuId, a.StuFirstNameEng, a.StuMidNameEng, a.StuLastNameEng, a.StuGender, a.StuBirthDate  from TabStuPersonal as a inner join icrregnforms as b on a.StuId=b.StuId and a.StuUniqId=b.uniq_id where a.StuSnNo='$sel_session' and b.CfFcId='$sel_faculty' and b.CgId='$sel_college' and  b.CfCoId='$CfCoId' and b.EmId='$SingleEmId' $CondGender $CondiCaste $Condition $CondForeign";
    $ResStudList=fexecute($SqlStudentList);
    $Count=0;
    while($GetResult=farray_fetch($ResStudList))
    {
        extract($GetResult);
        $StudentName=$StuFirstNameEng." ".$StuMidNameEng." ".$StuLastNameEng;
        $StuMobNo='NA'; $StuEmailId='NA';
        $SqlTabStuAddress="select StuMobNo, StuEmailId from TabStuAddress where StuUniqId='$StuUniqId' and StuId='$StuId' limit 1";
        $ResSqlTabStuAddress=fexecute($SqlTabStuAddress);
        $RowSqlTabStuAddress=farray_fetch($ResSqlTabStuAddress);
        extract($RowSqlTabStuAddress);
        $StuCaste=get_val("select CatCode from CtCatMaster where CatId=(select StuConstiCate from TabStuReservation where StuUniqId='$StuUniqId' limit 1) limit 1","CatCode");
		$StuPhyHand=get_val("select PhyHandName from PhyHandMaster where PhyHandId=(select StuPhyHand from TabStuReservation where StuUniqId='$StuUniqId' limit 1) limit 1","PhyHandName");
        if($StuPhyHand==''){$StuPhyHand="NA";}
        if($StuGender=="M"){ $StuGenderVal="Male"; }
		elseif($StuGender=="F"){ $StuGenderVal="Female"; }

        ?>
        <tr>
            <td style="text-align:center; vertical-align:middle;"><? echo ++$Count; ?></td>
            <td style="text-align:left; vertical-align:middle;"><? echo $StudentName; ?></td>
            <td style="text-align:center; vertical-align:middle;"><? echo $StuMobNo; ?></td>
            <td style="text-align:left; vertical-align:middle;"><? echo $StuEmailId; ?></td>
            <td style="text-align:left; vertical-align:middle;"><? echo $StuGenderVal; ?></td>
            <td style="text-align:left; vertical-align:middle;"><? echo $StuCaste; ?></td>
            <td style="text-align:left; vertical-align:middle;"><? echo $StuPhyHand; ?></td>
            <td style="text-align:center; vertical-align:middle;"><? echo date("d-m-Y", strtotime($StuBirthDate)); ?></td>
        </tr>
        <?
    }
    ?>
    </tbody>
</table>
</body>
</html>