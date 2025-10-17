<script>
function FuncSelectAll()
{
    var checkboxes = document.getElementsByName('StudentList[]');
    var button = document.getElementById('SelectAll');

    if(button.value == 'Select All'){
        button.value = 'Deselect All';
        for (var i in checkboxes){
            checkboxes[i].checked = 'FALSE';
        }
    }
    else{
        button.value = 'Select All';
        for (var i in checkboxes){
            checkboxes[i].checked = '';
        }
    }
}
</script>
<table id="myTable" class="table table-hover" width="100%">
    <thead>
        <tr>
            <th style="text-align:center;">No.</th>
            <th>Student Name</th>
            <th>Gender</th>
            <th style="text-align:center;">Date of Birth</th>
            <th style="text-align:center;">Mobile</th>
            <th>Email Id</th>
            <th>Category</th>
            <th>Specially Abled</th>
			<th style="text-align:center;">Action</th>
            <th style="text-align:center">
                <input type="button" style="width:100px;" id="SelectAll" value="Select All" class="btn btn-primary btn-xs" onclick="FuncSelectAll()" />
            </th>
			<th style="text-align:center">View Profile</th>
        </tr>
    </thead>
    <tbody>
    <?

		$WrkFlwId='3';
        $UsrRoleId=$_SESSION['UsrRoleId'];
        $UsrRoleAutoId=get_val("select id from RoleMaster where role_id='$UsrRoleId' and role_type='LOGIN' limit 1","id");
        $LogInWrkFlwPid=get_val("select WrkFlwPId from CtWrkFlwProcess where WrkFlwId='$WrkFlwId' and WrkFlwRole='$UsrRoleAutoId' limit 1","WrkFlwPId");
        $WrkOrdRole=get_val("select WrkFlwOrder from CtWrkFlwProcess where WrkFlwId='$WrkFlwId' and WrkFlwPId='$LogInWrkFlwPid' limit 1","WrkFlwOrder");

        $ShowStudRecord=0;
        $AdmModeExtra=get_val("SELECT AdmModeExtra FROM `AdmModeConfig` where AdmModeType='$AdmMode' and AdmModeStat='1' and AdmModeId='$AdmModeId' and AdmModeStat='1'","AdmModeExtra");
        $DecodeAdmModeExtra=json_decode($AdmModeExtra);
        $CenterPrefCount=$DecodeAdmModeExtra->CenterPrefCount;
        
        if($CenterPrefCount > 0)
        {
            $CenterPrefCountCondi=" AND StudReqExtra!='' ";
        }
		$SqlTabStuPersonal="select r.EntryStat,r.RejectStat,StuGender,StuUniqId,StuFirstNameEng,StuMidNameEng,StuLastNameEng,StuId,StuBirthDate,StudReqAdmModeId,p.RejectStat as PersRejectStat,p.EntryRemark as PersEntryRemark,r.EntryRemark from TabStuPersonal as p join PreAdmStudRequest as r on StudReqStuId=StuId where StuAdmMode='0' and StuStat='1' and StuSnNo='$sel_session' and StudReqPayStat='1' and StudReqStat='1' and StudReqAdmMode='$AdmMode' and StudReqAdmModeId='$AdmModeId' $CenterPrefCountCondi"; // and EntryStat='$ApproveStat'
        $ResTabStuPersonal=fexecute($SqlTabStuPersonal);
        $Count=0;
        while($RowTabStuPersonal=farray_fetch($ResTabStuPersonal))
        {
            extract($RowTabStuPersonal);
			$ShowStudRecord=0;
			
			$CWrkOrdPid=get_val("select WrkFlwOrder from CtWrkFlwProcess where WrkFlwId='$WrkFlwId' and WrkFlwPId='$EntryStat' limit 1","WrkFlwOrder");
            $RWrkOrdPid=get_val("select WrkFlwOrder from CtWrkFlwProcess where WrkFlwId='$WrkFlwId' and WrkFlwPId='$RejectStat' limit 1","WrkFlwOrder");
		
			
			if($ApproveStat==1)
            {
				// echo "<br>".$CWrkOrdPid.">".$WrkOrdRole." or ".$EntryStat."=='A' or ".$StuWrkFlwMode."<".$AdmMode;
                if($CWrkOrdPid>$WrkOrdRole or $EntryStat=='A')
                {
                    $ShowStudRecord=1;
                }
            }
            elseif($ApproveStat==2 and $EntryRemark=='')
            {
                if($CWrkOrdPid==$WrkOrdRole )
                {
                    $ShowStudRecord=1;
                }
            }
            elseif($ApproveStat==3)
            {
                if($RWrkOrdPid==$WrkOrdRole)
                {
                    $ShowStudRecord=1;
                }
            }
            elseif($ApproveStat==4 and $EntryRemark=='')
            {
                if($CWrkOrdPid<$WrkOrdRole and $EntryStat!='A')
                {
                    $ShowStudRecord=1;
                }
            }
			
			if($ShowStudRecord==1)
            {
                
				$StuGender=get_val("select CdDesc from codes where CdType='SX' and CdCode='$StuGender' limit 1","CdDesc");
				$StuMobNo=get_val("select StuMobNo from TabStuAddress where StuUniqId='$StuUniqId' limit 1","StuMobNo");
				$StuEmailId=get_val("select StuEmailId from TabStuAddress where StuUniqId='$StuUniqId' limit 1","StuEmailId");
				$Date=date_create($StuBirthDate);
				$StuBirthDate=date_format($Date,"d-m-Y");
				$StuConstiCate=get_val("select CatName from CtCatMaster where CatId=(select StuConstiCate from TabStuReservation where StuUniqId='$StuUniqId' limit 1) limit 1","CatName");
				$StuPhyHand=get_val("select StuPhyHand from TabStuReservation where StuUniqId='$StuUniqId' limit 1","StuPhyHand");
				if($StuPhyHand!='-11')
				{
					$PhyHandName=get_val("select PhyHandName from PhyHandMaster where PhyHandId='$StuPhyHand' limit 1","PhyHandName");
				}
				elseif($StuPhyHand=='-11')
				{
					$PhyHandName="No";
                }
                
            ?>
            <tr>
            <td style="text-align:center;"><? echo ++$Count; ?></td>
            <td><? echo strtoupper($StuFirstNameEng." ".$StuMidNameEng." ".$StuLastNameEng).' '.$StuId; ?></td>
            <td><? echo $StuGender; ?></td>
            <td style="text-align:center;"><? echo $StuBirthDate; ?></td>
            <td style="text-align:center;"><? echo $StuMobNo; ?></td>
            <td><? echo $StuEmailId; ?></td>
            <td><? echo $StuConstiCate; ?></td>
            <td><? echo $PhyHandName; ?></td>
            <td style="text-align:center;">
            <?
            if($ApproveStat!='1')
            {
             
                if($PersRejectStat==$RejectStat)
                { ?>
                    <a style="color:green; text-decoration:none;" href="TabStudRegForm.php?A=<? echo base64_encode($StuUniqId); ?>&DD=<? echo base64_encode($StuId); ?>&Z=<? echo base64_encode("Approval");?>&AMD=<? echo base64_encode($AdmModeId);?>" title="Verify Profile">Verify Profile</a> <?
                }
            }
            else
            {
            ?>
                <span style="color:green;">Profile Verified</span>
            <?
            }
            ?>
            </td>
            <td style="text-align:center; vertical-align:middle;">
            <?
            if($PersRejectStat!='N' and $PersRejectStat!=$RejectStat)
            {
                echo "<span style='color:red'>Remarked By</span>";
            }
            elseif($ApproveStat!='1')
            {
            ?>                    
                <input type="checkbox" name="StudentList[]" id="StudentList[]" value="<? echo $StuId; ?>" />
            <?
            }
            else
            {
            ?>
                <span>-</span>
            <?
            }
            ?>
            </td>
            <td style="text-align:center">
                <a href="TabStudRegFormPdf.php?A=<? echo base64_encode($StuUniqId); ?>&DD=<? echo base64_encode($StuId); ?>" target="_blank" style="color:green; text-decoration:none;" title="View Profile">View Profile</a>
            </td>
            </tr>    
            <?
			}
        }
        if($Count==0)
        {
    ?>
            <tr>
                <td style="text-align:center;color:red" colspan="10">No Records Found...!</td>
                  <script>$("#Entpdf").prop("disabled", true);</script>
            </tr>
    <?
        }
    ?>
    </tbody>
</table>