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
<?
    if ($CgId!='') 
    {
        $sel_center=$CgId;
    }elseif ($CgId=='') 
    {
        $sel_center;
    }
    if(STUDENT_CENTER_ASSIGN_TH=='MFACULTY')
    {
       $sql="select distinct(BlockId) from CtAssignBlock where SnNo='$sel_session' and ExmId='$ExmId' and CoId='$sel_course' and BrId='$sel_branch' and EmId='$EmId' and CentreId='$sel_center' order by BlockId ASC";
    }
    elseif(STUDENT_CENTER_ASSIGN_TH=='SFACULTY')
    {
        $sql="select distinct(BlockId) from CtAssignBlock where SnNo='$sel_session' and ExmId='$ExmId' and FcId='$sel_faculty' and CoId='$sel_course' and BrId='$sel_branch' and EmId='$EmId' and CentreId='$sel_center' order by BlockId ASC";
    }
    
    $res=fexecute($sql);unset($ArrBlockId);
    while ($data=farray_fetch($res)) 
    {
       $ArrBlockId[]=$data['BlockId'];
    }
    if (PARAM_CONFIG_MODE=="BATU") 
    {
        $TableHeadName="Unique No";
    }
    else
    {
        $TableHeadName="Student Seat No";
    }
    ?>
<div class="container-fluid">
    <div class="col-md-12">
        <? if (empty($ArrBlockId)) 
        {?>
            <h4 style="color: red;">First Assign Student To Block.</h4>
        <?} ?>
    <table id="myTable" class="table table-hover" width="100%">
    <?
    foreach ($ArrBlockId as $key => $BlockId) 
    {
        $CtAssiColgThExAutoId=get_val("select id from CtAssiColgThEx where SnNo='$sel_session' and ExmId='$ExmId' and CoId like '%|$sel_course|%' and CgId='$sel_center' and Centre_type='TH' and EntryStat='1' limit 1","id");
        $sql_query="select BlockName,BolckCapacity from CtAssiColgThExChild where BlockName like '%|$BlockId|%' and EntryFlag='E' and EntryStat='1' and CoId='$sel_course' and CtAssignId='$CtAssiColgThExAutoId' limit 1";
        $res_query=fexecute($sql_query);
        $dataquery=farray_fetch($res_query);
        $BlockName1=$BlockId;
        $DbBlockCapacity1=explode("|",$dataquery['BolckCapacity']);
        $DbBlockName=explode("|",$dataquery['BlockName']);
        $BlockNameKey=array_search($BlockName1, $DbBlockName);
        $BlockCapacity1=$DbBlockCapacity1[$BlockNameKey];
        ?>
        <tr>
            <td colspan="4"><b>Block Name : </b><? echo $BlockName1; ?>&nbsp;&nbsp;&nbsp;<b>Block Capacity : </b><?echo $BlockCapacity1; ?></td>
        </tr>
        <thead>
        <tr style="background-color: #d8d6d4; color: Black;font-family:arial;">
            <th width="" style="text-align:center;">Sr. No</th>
            <th width="" style="text-align:left;">Student Name</th>
            <th width="" style="text-align:center;">Student PR No</th>
            <th width="" style="text-align:center;"><?echo $TableHeadName; ?></th>
            <th width="" style="text-align:center;">Attendance</th>
            <th width="" style="text-align:center;">Remark</th>
        </tr>
        </thead>
        <?
        
        $ExamFormSql="select EfRgId from ExamForms where ExmId='$ExmId' and EfEmId='$EmId' and EfCent='$sel_center' and EfAprEsId like '%|$sel_subject|%' and EfPayStat in('E','S')";
        $ResExam=fexecute($ExamFormSql);unset($ArrEfRgId);
        while ($ExamData=farray_fetch($ResExam)) 
        {
           $ArrEfRgId[]=$ExamData['EfRgId'];
        }
        $cond1=" and RgNo in ( '" . implode($ArrEfRgId, "', '") . "' )";
        if(STUDENT_CENTER_ASSIGN_TH=='MFACULTY')
        {
           $sqlreg="select RgNo,RollNo from CtAssignBlock where BlockId='$BlockId' and SnNo='$sel_session' and ExmId='$ExmId' and CoId='$sel_course' and BrId='$sel_branch' and EmId='$EmId' and CentreId='$sel_center' $cond1 order by RollNo ASC";
        }
        elseif(STUDENT_CENTER_ASSIGN_TH=='SFACULTY')
        {
            $sqlreg="select RgNo,RollNo from CtAssignBlock where BlockId='$BlockId' and SnNo='$sel_session' and ExmId='$ExmId' and FcId='$sel_faculty' and CoId='$sel_course' and BrId='$sel_branch' and EmId='$EmId' and CentreId='$sel_center' $cond1 order by RollNo ASC";
        }
        
        $resreg=fexecute($sqlreg);$cnt=0;
        while ($data1=farray_fetch($resreg)) 
        {
            $RgNo=$data1['RgNo'];
            $RollNo=$data1['RollNo'];
            //$StudName=get_val("select concat(Name,' ',Father,' ',CfLastName) as FullName from icrregnforms where RgNo='$RgNo' and CfCoId='$sel_course' limit 1","FullName");
            $AtndFlag=get_val("select AtndFlag from CtStuExamAttend where SnNo='$sel_session' and ExmId='$ExmId' and EmId='$EmId' and EsId='$sel_subject' and EsThPr='$sel_paper' and BlockId='$BlockId' and CgId='$sel_center' and RgNo='$RgNo' order by AtndId desc limit 1","AtndFlag"); 
            $Remark=get_val("select Remark from CtStuExamAttend where SnNo='$sel_session' and ExmId='$ExmId' and EmId='$EmId' and EsId='$sel_subject' and EsThPr='$sel_paper' and BlockId='$BlockId' and CgId='$sel_center' and RgNo='$RgNo' order by AtndId desc limit 1","Remark"); 
            $Queryicrregnforms="select concat(Name,' ',Father,' ',CfLastName) as FullName,CfIsProv from icrregnforms where RgNo='$RgNo' and CfCoId='$sel_course' limit 1";
                $ResQueryicrregnforms=fexecute($Queryicrregnforms);
                $DataQueryicrregnforms=farray_fetch($ResQueryicrregnforms);
                $StudName=$DataQueryicrregnforms['FullName'];
                $CfIsProv=$DataQueryicrregnforms['CfIsProv'];
                $PROV_PRN_IDENTIFIER='';
                
                if(SHOW_PROV_PRN_IDENTIFIER=='True' and $CfIsProv=='Y')
                {
                    $PROV_PRN_IDENTIFIER=PROV_PRN_IDENTIFIER;
                }
            ?>
            <tbody>
            <tr>
                <td style="text-align: center;"><? echo ++$cnt; ?></td>
                <td style="text-align:left;"><? echo $StudName; ?></td>
                <td style="text-align:center;"><? echo $PROV_PRN_IDENTIFIER.$RgNo; ?></td>
                <td style="text-align:center;"><? echo $RollNo; ?></td>
                <td style="text-align:center;">
                    <? SelectAtnd($condition,"1",$required,$size,"SelectAll",$disabled,"Att_".$RgNo,"AtndFlag",'Rmk(this.value,"'.$RgNo.'")',$compl); ?>
                    <input type="hidden" name="Blk_<?echo $RgNo; ?>" value='<?echo $BlockId; ?>'>
                </td>
                <td style="text-align:center;">
                    <?
                    if (STUDENT_CENTER_ASSIGN_TH=='SFACULTY') 
                    {
                        ?>
                        <input type="text" name="Rm_<? echo $RgNo; ?>" id="Rm_<? echo $RgNo; ?>" value='<? echo $Remark; ?>' disabled>
                        <?
                    }else
                    {
                    ?>
                	 
                    <?php
                        $UfType = "SELECT * from CtUnfairTypeMaster"; 
                        // to show selected value 
                        $seltedVal = get_val("SELECT Remark from CtStuExamAttend where RgNo='$RgNo' AND Remark!=''","Remark");
                        $disabled1="disabled";
                        sel_property("Rm_$RgNo",$UfType,"Ut_Id","UnfairType",$seltedVal,"","","100","",$disabled1);
                    }
                     ?> 
                </td>
            </tr>
            </tbody>
            <input type="hidden" name="ArrRgNo[]" id="ArrRgNo" value="<?echo $RgNo;?>" />
            <input type="hidden" name="ArrOldVal[]" id="ArrOldVal" value="<?echo $AtndFlag;?>" />
        <?
        }
    }
?>
</table>
    </div>
</div>
<?
    $FirstTime=get_val("select AtndId from CtStuExamAttend where SnNo='$sel_session' and ExmId='$ExmId' and EmId='$EmId' and EsId='$sel_subject' and CgId='$sel_center' limit 1","AtndId");
    if($FirstTime=='')
    {
?>
        <script>
            $(".SelectAll").val("1");
        </script>
<?
    }
?>
<script type="text/javascript">
	function Rmk(Id,Rgno)
	{
		var name="#Rm_"+Rgno;

		if (Id=='3') 
		{
			$(name).attr("disabled",false);
		}
        else
        {
            $(name).attr("disabled",true);
            $(name).val("");
        }
	}
</script>