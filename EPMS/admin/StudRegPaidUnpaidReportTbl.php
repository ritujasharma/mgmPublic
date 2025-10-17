<style>
	table thead tr {
		background-color:#d8d6d4;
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
	.body_overlay {background-color: rgba(0, 0, 0, 0.6);z-index: 999;position: fixed;left: 0;top: 0;width: 100%;height: 100%;display: none;}
	.body_overlay div {position:absolute;left:50%;top:50%;margin-top:-32px;margin-left:-32px;}
</style>
<?
if ($AdmModeId == '') {
	$AdmModeId = '5';
}
if ($sel_session == '') {
	$sel_session ='2';
}
?>
<table id="myTable" class="table table-hover" style="width: 100%; ">
	<thead>
		<tr>
			<th width="5%">Sn.No</th>
			<th width="5%">Registration Number</th>
			<th width="10%">Name of Student</th>
			<th width="10%">Mobile Number</th>
			<th width="10%">Email ID</th>
			<th width="10%">Paid Status</th>
		</tr>
	</thead>
    <tbody>
        <?
        $count=0;
        //$SqlFetch="SELECT StudPrefUniqId,StudPreStudId FROM `PreAdmStudPref` where StudPrefAdmMode='2' and StudPrefAdmModeId='$AdmModeId' and StudPrefSnNo='$sel_session' and StudPrefCoId='$sel_course' and StudPrefCgId='$sel_college' ";
        $SqlFetch="select distinct(a.StudPrefUniqId), a.StudPreStudId, b.StudReqPayStat, b.StudReqAmnt,c.StuFirstNameEng, c.StuMidNameEng, c.StuLastNameEng, c.StuLoginId, d.StuMobNo, d.StuEmailId from PreAdmStudPref as a inner join PreAdmStudRequest as b on a.StudPreStudId=b.StudReqStuId and a.StudPrefUniqId=b.StudReqUniqId inner join TabStuPersonal as c on a.StudPreStudId=c.StuId and a.StudPrefUniqId=c.StuUniqId inner join TabStuAddress as d on a.StudPreStudId=d.StuId and a.StudPrefUniqId=d.StuUniqId where a.StudPrefAdmMode='2' and a.StudPrefAdmModeId='$AdmModeId' and a.StudPrefSnNo='$sel_session' and b.StudReqStat='1' ";// and a.StudPrefCoId='$sel_course'and a.StudPrefCgId='$sel_college' 
        $ResFetch=fexecute($SqlFetch);
        while($GetFetch=farray_fetch($ResFetch))
        {
            extract($GetFetch);
            /*$AcdYearName=get_val("select SnYear from Sessions where SnNo='$sel_session' limit 1","SnYear");
            $CourseName=get_val("select CoName from Courses where CfCoId='$sel_course' limit 1","CoName");
            $CollegeName=get_val("select CgName from Colleges where CgId='$sel_college' limit 1","CgName");
            $AdmMode=get_val("select SnYear from Sessions where SnNo='$AdmModeId' limit 1","SnYear");
            $StuAdmModeName=get_val("SELECT AdmModeName from `AdmModeConfig` where AdmModeStat='1' and AdmModeType='2' and AdmModeId='$AdmModeId' limit 1","AdmModeName"); */
            $RgNo=get_val("select uname from CtLogin where login_id='$StuLoginId' limit 1","uname");
        ?>
            <tr>
                <td><?= ++$count;?></td>
                <td><?= $RgNo; ?></td>
                <td><?= $StuFirstNameEng." ".$StuMidNameEng." ".$StuLastNameEng ; ?></td>
                <td><?= $StuMobNo;?></td>
                <td><?= $StuEmailId;?></td>
                <td><? if ($StudReqPayStat == '0') {echo "Unpaid";} else{echo "Paid";}?></td>
            </tr>
        <? } ?>
    </tbody>
</table>