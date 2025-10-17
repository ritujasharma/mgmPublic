<?php
ini_set ( 'max_execution_time', 1200000); 
$JqueryInclude='1'; 
$JqueryInclude='1'; 
require_once("../shared/shared_files.php");

extract($_POST);

header("Content-type: application/octet-stream");  
header("Content-Disposition: attachment; filename=MeritStudDocumentReport.xls");  
header("Pragma: no-cache");  
header("Expires: 0"); 
?>
<html>
<head>
<style>
.mytable>tbody>tr>td, .mytable>tbody>tr>th, .mytable>thead>tr>td, .mytable>thead>tr>th {
    padding: 2px;
	font-size:10px!important;
}
.wrap table {
}
table tr td {
	font-size:14px!important;
    padding: 5px;

}
table.head tr td {
    background: #eee;
}
.inner_table {
}
.block
{
	display: block;
}
</style>
</head>
<body>
<?
if ($AdmModeId == '') {
    $AdmModeId = '5';
}
if ($sel_session == '') {
    $sel_session ='2';
}
?>

<table border="1" width="100%" style="border-collapse: collapse;">
    <thead>
        <tr>
            <th width="5%">Sn.No</th>
            <th width="5%">Registration Number</th>
            <th width="10%">Name of Student</th>
            <th width="10%">Mobile Number</th>
            <th width="10%">Email ID</th>
            <th width="10%">Student Category</th>
            <?
            $SqlDocFetch="select DocId, DocName from CtListDoc where EntryStat='1'";
            $ResDocFetch=fexecute($SqlDocFetch);
            while($GetDocFetch=farray_fetch($ResDocFetch))
            {
                extract($GetDocFetch);
                $ArrDocId[] = $DocId;
                ?>
                <th width="10%"><?= $DocName; ?></th>
                <?
            }
            ?>
        </tr>
    </thead>
    <tbody>
        <?
        $count=0;
        $SqlFetch="select distinct(a.StudPrefUniqId), a.StudPreStudId, b.StudReqPayStat, b.StudReqAmnt,c.StuFirstNameEng, c.StuMidNameEng, c.StuLastNameEng, c.StuLoginId, d.StuMobNo, d.StuEmailId, e.StuConstiCate from PreAdmStudPref as a inner join PreAdmStudRequest as b on a.StudPreStudId=b.StudReqStuId and a.StudPrefUniqId=b.StudReqUniqId inner join TabStuPersonal as c on a.StudPreStudId=c.StuId and a.StudPrefUniqId=c.StuUniqId inner join TabStuAddress as d on a.StudPreStudId=d.StuId and a.StudPrefUniqId=d.StuUniqId inner join TabStuReservation as e on a.StudPreStudId=e.StuId and a.StudPrefUniqId=e.StuUniqId where a.StudPrefAdmMode='2' and a.StudPrefAdmModeId='$AdmModeId' and a.StudPrefSnNo='$sel_session' and b.StudReqStat='1' ";// and a.StudPrefCoId='$sel_course'and a.StudPrefCgId='$sel_college' 
        $ResFetch=fexecute($SqlFetch);
        while($GetFetch=farray_fetch($ResFetch))
        {
            extract($GetFetch);

            $RgNo=get_val("select uname from CtLogin where login_id='$StuLoginId' limit 1","uname");
            $StuCaste=get_val("select CatCode from CtCatMaster where CatId='$StuConstiCate' limit 1","CatCode");

                $SqlStuDocFetch="select StuFileDocId, StuId from TabStuDocument where StuId='$StudPreStudId' and StuStat='1' order by StuFileDocId Asc";
                $ResStuDocFetch=fexecute($SqlStuDocFetch);
                unset($ArrStudDocId);
                while($GetStuDocFetch=farray_fetch($ResStuDocFetch))
                {
                    extract($GetStuDocFetch);
                    $ArrStudDocId[] = $StuFileDocId;
                }
            ?>
            <tr>
                <td><?= ++$count;?></td>
                <td><?= $RgNo; ?></td>
                <td><?= $StuFirstNameEng." ".$StuMidNameEng." ".$StuLastNameEng ; ?></td>
                <td><?= $StuMobNo;?></td>
                <td><?= $StuEmailId;?></td>
                <td><?= $StuCaste; ?></td>
                <?
                foreach ($ArrDocId as $key => $value)
                {
                    if(in_array($value,$ArrStudDocId))
                    {
                        $UploadStat='Yes';
                    }
                    elseif(!in_array($value,$ArrStudDocId))
                    {
                        $UploadStat='No';
                    }
                    ?><td><? echo $UploadStat; ?></td><?
                }
                ?>
            </tr>
        <? } ?>
    </tbody>
</table>
</body>
</html>