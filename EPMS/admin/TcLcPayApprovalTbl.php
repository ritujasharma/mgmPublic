<script>
function AssignRightsDoThis()
{
	var checkboxes = document.getElementsByName('StuPayStat[]');
	var button = document.getElementById('toggle');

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
            <th style="text-align:center">Request Code</th>
            <th style="text-align:left">Student Name</th>
            <th style="text-align:center">Mobile No.</th>
            <th style="text-align:center">Email Id</th>
            <th style="text-align:center">Gender</th>
            <th style="text-align:center">Category</th>
            <th style="text-align:center">Specially Abled</th>
            <th style="text-align:left">Destination College</th>
            <th width="08%" style="text-align:center;"><input type="button" style="width:100px;" id="toggle" value="Select All" class="btn btn-primary btn-xs" onClick="AssignRightsDoThis()" /></th>
        </tr>
    </thead>
    <tbody>
        <?
        $CollegeCondition="";
		if ($sel_college!='') 
		{
			$CollegeCondition=" and StuSrcCgId='$sel_college'";
		}
		$DestiCond="";
		$GetCdSpFlag = get_val("select CdSpFlag from codes where CdType='TcLc' and CdId='$TcLc_Type' limit 1","CdSpFlag");
		if($GetCdSpFlag=='|Y|')
		{
			$DestiCond=" and DestCgVeriStat='1'";
		}
        ///$SqlStudentList = "SELECT * from TcLcMaster  where TcLcMode='$TcLc_Type' and StuSnNo='$sel_session' and StuFacId='$sel_faculty' and StuCoId='$sel_course' and TcLcStat='1' and StuPayStat > 1 and SrcCgVeriStat='1' and TcLcStat='1' and EntryStat='E' $CollegeCondition $DestiCond";
		$SqlStudentList = "SELECT * from TcLcMaster  where TcLcMode='$TcLc_Type' and StuSnNo='$sel_session' and StuFacId='$sel_faculty' and StuCoId='$sel_course' and TcLcStat='1' and StuPayStat='2' and SrcCgVeriStat='1' and TcLcStat='1' and EntryStat='E' $CollegeCondition $DestiCond";
        $ResStudentList=fexecute($SqlStudentList);
        $Count=0;
        while($GetStudentList=farray_fetch($ResStudentList))
        {
	        extract($GetStudentList);
	        $DestColgName = "Not Applicable";
	        ///if ($StuDestCgId!='0') 
	        if ($StuDestCgId >"0") 
	        {
	        	$DestColgName = get_val("SELECT CgName FROM `Colleges` where CgId='$StuDestCgId' limit 1","CgName");
	        }
	        else
	        {
	        	$DestColgName = $TcLcOtherUniv;
	        }
	        
			$sqlIcr = "SELECT Name, Father, Mother,Mobile,EMail,Sex,Caste,PhyHand,BirthDate from icrregnforms where uniq_id ='$StuUniqId' and StuId='$StuId' limit 1";
	        $RessqlIcr=fexecute($sqlIcr);
	       	$GetsqlIcr=farray_fetch($RessqlIcr);
			extract($GetsqlIcr);
			$StudentName = $Name." ".$Father." ".$Mother;
			$StuCaste=get_val("select CatCode from CtCatMaster where CatId='$Caste' limit 1","CatCode");
        	$StuPhyHand=get_val("select PhyHandName from PhyHandMaster where PhyHandId='$PhyHand' limit 1","PhyHandName");
        	if($StuPhyHand==''){$StuPhyHand="NA";}
			
			
        	?>
	        <tr>
		        <td style="text-align:center; vertical-align:middle;"><? echo ++$Count; ?></td>
		        <td style="text-align:center; vertical-align:middle;"><? echo $TcLcReqNo; ?></td>
		        <td style="text-align:left; vertical-align:middle;"><? echo $StudentName; ?></td>
		        <td style="text-align:center; vertical-align:middle;"><? echo $Mobile; ?></td>
		        <td style="text-align:center; vertical-align:middle;"><? echo $EMail; ?></td>
		        <td style="text-align:center; vertical-align:middle;"><? echo $Sex; ?></td>
		        <td style="text-align:center; vertical-align:middle;"><? echo $StuCaste; ?></td>
		        <td style="text-align:center; vertical-align:middle;"><? echo $StuPhyHand; ?></td>
                <td style="text-align:left; vertical-align:middle;"><? echo $DestColgName; ?></td>
				<td style="text-align:center;">
				<?if($TcLcGenStat==1)
				{
					$disabled = "disabled";
				}
				elseif($TcLcGenStat==0)
				{
					$disabled= "enabled" ;
				}?>
					<input type="checkbox" name="StuPayStat[]" id="StuPayStat[]" value="<? echo $TcLcId; ?>" <? if($StuPayStat==3){?> Checked <?}?> <?echo $disabled;?>/>
			
                </td>
		    </tr>
		    <input type="hidden" name="AllStudentList[]" id="AllStudentList[]" value="<? echo $TcLcId; ?>" />
            <input type="hidden" name="AllStudentUniqueId[]" id="AllStudentUniqueId[]" value="<? echo $StuUniqId; ?>" />
			<input type="hidden" name="AllOldChkBx[]" id="AllOldChkBx[]" value="<? echo $StuPayStat; ?>" >
			<input type="hidden" name="ArrTcLcGenStat[]" id="ArrTcLcGenStat[]" value="<? echo $TcLcGenStat; ?>" >
			<input type="hidden" name="StuPayStat1[]" id="StuPayStat1[]" value="<? echo $StuPayStat; ?>" >
			<input type="hidden" name="EMail[]" id="EMail[]" value="<? echo $EMail; ?>" >
	    <?}
	    if($Count==0){?>
        <tr>
            <td style="text-align:center;color:red; vertical-align:middle;" colspan="10">No Records Found...!</td>
            <script>$("#Entpdf").prop("disabled", true);$("#Entexcl").prop("disabled", true);</script>
        </tr>
    	<?}?>
    </tbody>
</table>