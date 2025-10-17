
<script>
function AssignRightsDoThis()
{
    var checkboxes = document.getElementsByName('ApprovStud[]');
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
<div class="container-fluid">
    <div class="col-md-12">
        
    <table id="myTable" class="table table-hover" width="100%">
        <?
        if (PARAM_CONFIG_MODE=='BATU') 
        {
            $headname="Unique No";
        }
        else
        {
            $headname="Student Seat No";
        }
        ?>
        <thead>
        <tr style="background-color: #d8d6d4; color: Black;font-family:arial;">
            <th width="" style="text-align:center;">Sr. No</th>
            <th width="" style="text-align:left;">Student Name</th>
            <th width="" style="text-align:center;">Student PR No</th>
            <th width="" style="text-align:center;"><?php echo $headname;?></th>
            <th width="" style="text-align:center;"><input type="button" style="width:100px;" id="toggle" value="Select All" class="btn btn-primary btn-xs" onclick="AssignRightsDoThis()"></th>
        </tr>
        </thead>
        <?
        if (MARKS_FAIL_LEVEL=='HEAD') 
        {
            $ExamFormSql="select RgNo from CtAdmsnForm where EmId='$EmId' and CgId='$sel_college' and PassFailStat='0' and SnSrNo<='$GetSnSrNo' and ExmSrNo<='$GetExmSrNo' and RgNo in ( '" . implode($IncludeMeInTheoryAssignment1, "', '") . "' )";
        }
        elseif (MARKS_FAIL_LEVEL=='SUBJECT') 
        {

            $ExamFormSql="select EfRgId,EfRollNo from ExamForms where ExmId='$ExmId' and EfCgId='$sel_college' and EfEmId='$EmId' and EfCent='0' and EfResult=''";
        }
        $resreg=fexecute($ExamFormSql);$Count=0;
        while ($data1=farray_fetch($resreg)) 
        {
            $Count++;
            if (MARKS_FAIL_LEVEL=='HEAD')
            {
                $RgNo=$data1['RgNo'];
                $RollNo=get_val("select EfRollNo from ExamForms where ExmId='$ExmId' and EfCgId='$sel_college' and EfEmId='$EmId' and EfCent='0' and EfRgId='$RgNo' and EfResult='' limit 1","EfRollNo");//and EfResult=''
            }
            elseif (MARKS_FAIL_LEVEL=='SUBJECT')
            {
                $RgNo=$data1['EfRgId'];
                $RollNo=$data1['EfRollNo'];
            }
            $StudName=get_val("select concat(Name,' ',Father,' ',CfLastName) as FullName from icrregnforms where RgNo='$RgNo' limit 1","FullName");
            ?>
            <tbody>
            <tr>
                <td style="text-align: center;"><? echo ++$cnt; ?></td>
                <td style="text-align:left;"><? echo $StudName; ?></td>
                <td style="text-align:center;"><? echo $RgNo; ?></td>
                <td style="text-align:center;"><? echo $RollNo; ?></td>
                <td style="text-align:center;">
                	<input type="checkbox" name="ApprovStud[]" id="ApprovStud[]" value='<? echo $RgNo; ?>'>
                </td>
            </tr>
            
            <input type="hidden" name="ArrRgNo[]" id="ArrRgNo" value="<?echo $RgNo;?>" />
        <?
        }
        if ($Count==0) 
        {
?>
            <tr>
                <td style="font-size: 12px;color: red;text-align: center;" colspan="6">No Records Found..!</td>
            </tr>
    <?  }?>
        </tbody>
</table>
    </div>
</div>

