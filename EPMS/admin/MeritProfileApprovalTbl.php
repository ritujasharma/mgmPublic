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
            <th style="text-align:center">No.</th>
            <th style="text-align:left">Student Name</th>
            <th style="text-align:center">Mobile No.</th>
            <th style="text-align:left">Email Id</th>
            <th style="text-align:center">Gender</th>
            <th style="text-align:left">Category</th>
            <th style="text-align:left">Specially Abled</th>
            <th style="text-align:center">Date of Birth</th>
            <th style="text-align:center">Merit No.</th>
        <?
            if($PrefApprStat=='V')
            {
        ?>
                <th style="text-align:center">Action</th>
        <?
            }
        ?>
            <th style="text-align:center">
                <input type="button" style="width:100px;" id="SelectAll" value="Select All" class="btn btn-primary btn-xs" onclick="FuncSelectAll()" />
            </th>
			<th style="text-align:center">View Profile</th>
        </tr>
    </thead>
    <tbody>
    <?
        if($PrefApprStat=='N'){ $ArrValidApprStat=['N']; $ArrOldApprStat=[]; }
        elseif($PrefApprStat=='A'){ $ArrValidApprStat=['N','A','S','V']; $ArrOldApprStat=['A','S','V']; }
        elseif($PrefApprStat=='S'){ $ArrValidApprStat=['A','S','V']; $ArrOldApprStat=['S','V']; }
        elseif($PrefApprStat=='V'){ $ArrValidApprStat=['S','V']; $ArrOldApprStat=['V']; }

        $SqlStudentList="select a.MeritPrefId, a.StuId, a.StuUniqId, a.PrefApprStat as OldPrefApprStat, a.JoinStat, b.StuFirstNameEng, b.StuMidNameEng, b.StuLastNameEng, b.StuGender, b.StuBirthDate, b.EntryStat, a.MeritNo, a.Tie1, a.Tie2, a.Tie3 from CtMeritPrefMaster as a inner join TabStuPersonal as b where a.SnNo='$sel_session' and a.CfCoId='$AppliedCourse' and a.CfBrId='$AppliedBranch' and a.CgId='$sel_college' and a.StuId=b.StuId and a.SnNo=b.StuSnNo and a.PrefStat='1' and b.StuStat='1' and a.PrefApprStat in ( '" . implode($ArrValidApprStat, "', '") . "' ) order by a.MeritNo";
        $ResStudentList=fexecute($SqlStudentList);
        $Count=0;
        while($GetStudentList=farray_fetch($ResStudentList))
        {
            extract($GetStudentList);
            $StudentName=$StuFirstNameEng." ".$StuMidNameEng." ".$StuLastNameEng;
            $SqlTabStuAddress="select StuMobNo, StuEmailId from TabStuAddress where StuUniqId='$StuUniqId' limit 1";
            $ResSqlTabStuAddress=fexecute($SqlTabStuAddress);
            $RowSqlTabStuAddress=farray_fetch($ResSqlTabStuAddress);
            extract($RowSqlTabStuAddress);
            $StuCaste=get_val("select CatCode from CtCatMaster where CatId=(select StuConstiCate from TabStuReservation where StuUniqId='$StuUniqId' limit 1) limit 1","CatCode");
            $StuPhyHand=get_val("select PhyHandName from PhyHandMaster where PhyHandId=(select StuPhyHand from TabStuReservation where StuUniqId='$StuUniqId' limit 1) limit 1","PhyHandName");
            if($StuPhyHand==''){$StuPhyHand="NA";}
    ?>
            <tr>
                <td style="text-align:center; vertical-align:middle;"><? echo ++$Count; ?></td>
                <td style="text-align:left; vertical-align:middle;"><? echo $StudentName; ?></td>
                <td style="text-align:center; vertical-align:middle;"><? echo $StuMobNo; ?></td>
                <td style="text-align:left; vertical-align:middle;"><? echo $StuEmailId; ?></td>
                <td style="text-align:center; vertical-align:middle;"><? echo $StuGender; ?></td>
                <td style="text-align:left; vertical-align:middle;"><? echo $StuCaste; ?></td>
                <td style="text-align:left; vertical-align:middle;"><? echo $StuPhyHand; ?></td>
                <td style="text-align:center; vertical-align:middle;"><? echo date("d-m-Y", strtotime($StuBirthDate)); ?></td>
                <td style="text-align:center; vertical-align:middle;"><? echo $MeritNo; ?></td>
            <?
                if($PrefApprStat=='V')
                {
                    // To Check Whether Student Has Joined Another College Or Not...?
                    $ChkAdmsn=get_val("select MeritPrefId from CtMeritPrefMaster where SnNo='$sel_session' and StuUniqId='$StuUniqId' and CfCoId='$AppliedCourse' and CfBrId='$AppliedBranch' and CgId!='$sel_college' and MeritNo!='0' and PrefApprStat='V' and JoinStat in ('1','2') and PrefStat='1' order by MeritPrefId desc limit 1","MeritPrefId");
                    if($ChkAdmsn=='')
                    {
                        $Disabled='';
                        if($OldPrefApprStat!='V')
                        {
                            $Disabled='disabled';
                            $JoinStat='';
                        }
                        if($EntryStat=='A')
                        {
                ?>
                        <td style="text-align:center; vertical-align:middle;">
                            <? SelectCodes("","","",$MeritPrefId."_JoinStat",$onclick,$compl,"","JOINSTAT",$Disabled); ?>
                        </td>
                <?
                        }
                        else
                        {
                ?>          
                        <td style="text-align:center; vertical-align:middle;">
                            <span style="color:red;">Profile Approval Pending</span>
                        </td>
                <? 
                        }
                        if($JoinStat>0)
                        {
                ?>
                        <script>$("#<? echo $MeritPrefId."_JoinStat"; ?>").val("<? echo $JoinStat; ?>")</script>
                <?
                        }
                        $Disabled='';
                    }
                    else
                    {
                ?>
                        <td style="text-align:center; vertical-align:middle;">
                            <span style="color:red;">Joined Another College</span>
                        </td>
                <?        
                    }
                }
            ?>
                <td style="text-align:center; vertical-align:middle;">
                <?
                    if($PrefApprStat!='N')
                    {
                ?>
                        <input type="checkbox" name="StudentList[]" id="StudentList[]" value="<? echo $MeritPrefId; ?>" <? if(in_array($OldPrefApprStat, $ArrOldApprStat)){?> Checked <?}?> />
                <?
                    } 
                ?>
                </td>
                <td style="text-align:center; vertical-align:middle;">
                    <a href="TabStudRegFormPdf.php?A=<? echo base64_encode($StuUniqId); ?>" target="_blank" style="color:green; text-decoration:none;" title="View Profile">View Profile</a>
                </td>
            </tr>

            <input type="hidden" name="AllStudentList[]" id="AllStudentList[]" value="<? echo $MeritPrefId; ?>" />
            <input type="hidden" name="AllStudentOldValue[]" id="AllStudentOldValue[]" value="<? echo $OldPrefApprStat; ?>" />
            <input type="hidden" name="AllStudentUniqueId[]" id="AllStudentUniqueId[]" value="<? echo $StuUniqId; ?>" />
    <?
            
        }
        if($Count==0)
        {
    ?>
            <tr>
                <td style="text-align:center;color:red; vertical-align:middle;" colspan="11">No Records Found...!</td>
                <script>$("#Entpdf").prop("disabled", true);$("#Entexcl").prop("disabled", true);</script>
            </tr>
    <?
        }

        $TotSeats=get_val("select Intake from cocolleges where SnNo='$sel_session' and CfCoId='$AppliedCourse' and CfBrId='$AppliedBranch' and CfCgId='$sel_college' limit 1","Intake");
        $OccSeats=get_val("select count(MeritPrefId) as Count from CtMeritPrefMaster where SnNo='$sel_session' and CfCoId='$AppliedCourse' and CfBrId='$AppliedBranch' and CgId='$sel_college' and MeritNo!='0' and PrefApprStat='V' and JoinStat in ('1','2') and PrefStat='1'","Count");
        $VacSeats=$TotSeats-$OccSeats;

        $ArrValues=["TotSeats", "VacSeats", "OccSeats"];
        foreach($ArrValues as $Element)
        {
            ?><script>$("#<?echo $Element;?>").val("<? echo $$Element; ?>");</script><?
        }
    ?>
    </tbody>
</table>