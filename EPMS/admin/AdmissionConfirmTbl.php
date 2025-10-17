<script>
function FuncSelectAll(Id)
{
	var checkboxes = document.getElementsByName('StudentList'+Id+'[]');
	var button = document.getElementById('SelectAll'+Id);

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
<?
unset($ArrCgId);
if($sel_college=="All")
{
    if(COLLEGE_MASTER_MODE=='HELATH_SCIENCE')
    {
        $condition=" where CfFcId='$sel_faculty' and CgId In (select CfCgId from ". TABLE_COCOLLEGES ." where CfCoId='$sel_course' and SnNo='$sel_session')";
    }
    elseif(COLLEGE_MASTER_MODE=='TECHNICAL')
    {
        $condition=" where CfFcId like '%|$sel_faculty|%' and CgId In (select CfCgId from ". TABLE_COCOLLEGES ." where CfCoId='$sel_course' and SnNo='$sel_session')";
    }
    $SqlCollegeAll="select CgId, CgName from Colleges $condition";
    $ResCollegeAll=fexecute($SqlCollegeAll);
    while($Row=farray_fetch($ResCollegeAll))
    {
        $ArrCgId[]=$Row['CgId'];
        $ArrCgName[]=$Row['CgName'];
    } 
}
else
{
    $ArrCgId[]=$sel_college;
    $ArrCgName[]=get_val("select CgName from Colleges where CgId='$sel_college' limit 1","CgName");
}

foreach($ArrCgId as $Key => $SingleCgId)
{
    $SingleCgName=$ArrCgName[$Key];
?>
    <p><b>College Name: </b><? echo $SingleCgName; ?></p>
    <table id="myTable" class="table table-hover" width="100%">
        <thead>
            <tr>
                <th width="05%" style="text-align:center">No.</th>
                <th width="20%" style="text-align:left">Student Name</th>
                <th width="10%" style="text-align:left">Mother Name</th>
                <th width="10%" style="text-align:center">Mobile No.</th>
                <th width="15%" style="text-align:left">Email Id</th>
                <th width="10%" style="text-align:center">Gender</th>
                <th width="10%" style="text-align:center">Date of Birth</th>
                <th width="10%" style="text-align:center">Action</th>
                <th width="10%" style="text-align:center">
                    <input type="button" style="width:100px;" id="SelectAll<? echo $SingleCgId; ?>" value="Select All" class="btn btn-primary btn-xs" onclick="FuncSelectAll('<? echo $SingleCgId; ?>')" />
                </th>
            </tr>
        </thead>
        <tbody>
<?
        if($AdmMode==2)
        {
            $Sql="select * from CtMeritPrefMaster where SnNo='$sel_session' and CfCoId='$sel_course' and CfBrId='$sel_branch' and CgId='$SingleCgId' and MeritNo!='0' and PrefApprStat='V' and JoinStat='2' and PrefStat='1'";
        }
        elseif($AdmMode==3)
        {
            $Sql="select * from CtCetAllotMaster where CgId='$SingleCgId' and CfCoId='$sel_course' and CfBrId='$sel_branch' and AllotStat='A' and AssignSeat='X' and JoinStat='2'";
        }

        $Res=fexecute($Sql);
        $Count=0;
        while($Row=farray_fetch($Res))
        {
            extract($Row);
            if($AdmMode==2)
            {
                $AutoId=$MeritPrefId;
            }
            elseif($AdmMode==3)
            {
                $AutoId=$AllotId;
            }
            $SqlPersDet="select StuFirstNameEng, StuMidNameEng, StuLastNameEng, StuMothNameEng, StuGender, StuBirthDate from TabStuPersonal where StuUniqId='$StuUniqId' and StuId='$StuId' limit 1";
            $ResPersDet=fexecute($SqlPersDet);
            $GetPersDet=farray_fetch($ResPersDet);
            extract($GetPersDet);
            $SqlContactDet="select StuMobNo, StuEmailId from TabStuAddress where StuUniqId='$StuUniqId' limit 1";
            $ResContactDet=fexecute($SqlContactDet);
            $GetContactDet=farray_fetch($ResContactDet);
            extract($GetContactDet);
            ?>
            <tr>
                <td width="05%" style="text-align:center"><? echo ++$Count; ?></td>
                <td width="20%" style="text-align:left"><? echo $StuFirstNameEng." ".$StuMidNameEng." ".$StuLastNameEng; ?></td>
                <td width="10%" style="text-align:left"><? echo $StuMothNameEng; ?></td>
                <td width="10%" style="text-align:center"><? echo $StuMobNo; ?></td>
                <td width="15%" style="text-align:left"><? echo $StuEmailId; ?></td>
                <td width="10%" style="text-align:center"><? echo $StuGender; ?></td>
                <td width="10%" style="text-align:center"><? echo date("d-m-Y", strtotime($StuBirthDate)); ?></td>
                <td width="10%" style="text-align:center">
                    <a href="TabStudRegFormPdf.php?A=<? echo base64_encode($StuUniqId); ?>" target="_blank" style="color:green; text-decoration:none;" title="View Profile">View Profile</a>
                </td>
                <td width="10%" style="text-align:center">
            <?
                if($AllotIcr=='0'){
            ?>
                    <input type="checkbox" name="StudentList<? echo $SingleCgId; ?>[]" id="StudentList<? echo $SingleCgId; ?>[]" value="<? echo $AutoId; ?>" />
                    <input type="hidden" name="AllStudentList<? echo $SingleCgId; ?>[]" id="AllStudentList<? echo $SingleCgId; ?>[]" value="<? echo $AutoId; ?>" />
                    <input type="hidden" name="AllStudentUniqueId<? echo $SingleCgId; ?>[]" id="AllStudentUniqueId<? echo $SingleCgId; ?>[]" value="<? echo $StuUniqId; ?>" />
                    <input type="hidden" name="AllStudentMobileNo<? echo $SingleCgId; ?>[]" id="AllStudentMobileNo<? echo $SingleCgId; ?>[]" value="<? echo $StuMobNo; ?>" />
            <?
                }
                elseif($AllotIcr=='1' or $AllotIcr=='2')
                {
            ?>
                    <span style="color:green;">Admission Confirmed</span>
            <?
                }
            ?>
                </td>
            </tr>
            <?
        }
        if($Count==0)
        {
    ?>
            <tr>
                <td style="text-align:center;color:red" colspan="9">No Records Found...!</td>
                <script>$("#Entpdf").prop("disabled", true);</script>
            </tr>
    <?
        }
    ?>
        </tbody>
    </table>
    <input type="hidden" name="ArrAllColleges[]" id="ArrAllColleges[]" value="<? echo $SingleCgId; ?>" />
     <script>$("#Entpdf").prop("disabled", false);</script>
<?
}
?>