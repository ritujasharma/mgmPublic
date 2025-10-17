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
<div id="abc" class="abc">
<table id="myTable" class="table table-hover">
	<thead>
			<tr>
				<th style="text-align:center">Merit No.</th>
				<th style="text-align:left">Student Name</th>
				<th style="text-align:left">Mother Name</th>
				<th style="text-align:center">Date of Birth</th>
				<th style="text-align:left">Category</th>
				<th style="text-align:left">Physically Handicapped</th>
				<th style="text-align:center">Total Percentage</th>
				<th style="text-align:center">Theory Percentage</th>
				<th style="text-align:center">Gender</th>
                <th style="text-align:center">Action</th>
			</tr>
		</thead>
		<tbody>
			<?
            //$SqlFetchStudent="select StuUniqId from UnivDeptPrefMaster where SnNo='$sel_session' and FcId='$sel_faculty' and CfCoId='$sel_course' and CgId='$sel_college' and StuUniqId IN (select distinct StuUniqId from MarkCaptStuQual where QualUniType='$QualUniType' and SnNo='$sel_session')";
            $SnSrNo=GetSnSrNo($sel_session);
            $MCaptSchmId=get_val("select MCaptSchmId from MarkCaptSchmAssign where SnSrNo<='$SnSrNo' and FcId='$sel_faculty' and CfCoId='$sel_course' and AsgnSchmStat='1' and EntryStat='E' order by AsgnSchmId desc limit 1","MCaptSchmId");

			$SqlFetchStudent="select * from UnivDeptMeritMaster where SnNo='$sel_session' and CfCoId='$sel_course' and CgId='$sel_college' and StuUniqId IN (select distinct StuUniqId from MarkCaptStuQual where QualUniType='$QualUniType' and SnNo='$sel_session') order by Tie1 desc, Tie2 desc, DateOfBirth desc";
            $ResFetchStudent=fexecute($SqlFetchStudent);
            while($GetFetchStudent=farray_fetch($ResFetchStudent))
            {
                extract($GetFetchStudent);
                $PrefId=get_val("select PrefId from `UnivDeptPrefMaster` where ModuleId='1' and StuUniqId='$StuUniqId' and SnNo='$sel_session' and FcId='$sel_faculty' and CfCoId='$sel_course' and CgId='$sel_college' and PrefStat='1' and EntryStat='E' limit 1","PrefId");

                unset($ArrCfBrId);
                $SqlUnivDeptPrefChild="select CfBrId from UnivDeptPrefChild where PrefId='$PrefId' and MCaptSchmId='$MCaptSchmId' and ChildPrefStat='1' and EntryStat='E'";
                $ResUnivDeptPrefChild=fexecute($SqlUnivDeptPrefChild);
                while($Row=farray_fetch($ResUnivDeptPrefChild))
                {
                    $ArrCfBrId[]=$Row['CfBrId'];
                }

                $SqlContactDet="select StuMobNo, StuEmailId from TabStuAddress where StuUniqId='$StuUniqId' limit 1";
                $ResContactDet=fexecute($SqlContactDet);
                $GetContactDet=farray_fetch($ResContactDet);
                extract($GetContactDet);

                $SqlStuPersInfo="select StuFirstNameEng, StuMidNameEng, StuLastNameEng, StuMothNameEng, StuBirthDate, StuGender from TabStuPersonal where StuUniqId='$StuUniqId' limit 1";
                $ResStuPersInfo=fexecute($SqlStuPersInfo);
                $GetStuPersInfo=farray_fetch($ResStuPersInfo);
                extract($GetStuPersInfo);

                $StuCaste=get_val("select CatCode from CtCatMaster where CatId in (select StuConstiCate from TabStuReservation where StuUniqId='$StuUniqId')","CatCode");
                $StuPhyHand=get_val("select PhyHandName from PhyHandMaster where PhyHandId in (select StuPhyHand from TabStuReservation where StuUniqId='$StuUniqId')","PhyHandName");
                if( $StuPhyHand==''){$StuPhyHand="NA";}
            ?>
                <tr>
                    <td style="text-align:center"><? echo ++$Counter; ?></td>
                    <td style="text-align:left"><? echo $StuFirstNameEng." ".$StuMidNameEng." ".$StuLastNameEng; ?></td>
                    <td style="text-align:left"><? echo $StuMothNameEng; ?></td>
                    <td style="text-align:center"><? echo date("d-m-Y", strtotime($StuBirthDate)); ?></td>
                    <td style="text-align:left"><? echo $StuCaste; ?></td>
                    <td style="text-align:left"><? echo $StuPhyHand; ?></td>
                    <td style="text-align:center"><? echo $Tie1; ?></td>
                    <td style="text-align:center"><? echo $Tie2; ?></td>
                    <td style="text-align:center"><? echo $StuGender; ?></td>
                    <td style="text-align:center">
                        <? select_branch("","","150","",$disabled," and CfBrId in ( '" . implode($ArrCfBrId, "', '") . "' )",'',"",$compl,"1","BrId_".$MeritId); ?>
                    </td>
                </tr>
                
                <input type="hidden" name="ArrMeritId[]" value="<? echo $MeritId; ?>" />
                <input type="hidden" name="ArrStuUniqId[]" value="<? echo $StuUniqId; ?>" />
                <input type="hidden" name="ArrStuMobNo[]" value="<? echo $StuMobNo; ?>" />
            <? //if($CfBrId==0){$CfBrId="";}?>
                <script>
                    $("#BrId_<? echo $MeritId; ?>").val("<? echo $CfBrId; ?>");
                </script>
            <?
                if($AllotIcr==1)
                {
            ?>
                    <input type="hidden" name="ArrAdmConfirmMeritId[]" value="<? echo $MeritId; ?>" />
                    <script>
                        $("#BrId_<? echo $MeritId; ?>").prop("disabled", true);
                    </script>
            <?
                }
            }
			?>
		</tbody>
</table>
</div>