<?php
if($sel_branch!='' or $EmId!='')
{
    $BranchCustomCond=" and CfBrId=$sel_branch";
    $ExamssCustomCond=" and EmId=$EmId";
}

$SqlBranchMaster="select CfBrId, branch_name, pattern_name from branch where CfCoId='$sel_course' and EntryStat='1' $BranchCustomCond";
$ResBranchMaster=fexecute($SqlBranchMaster);
while($GetBranchMaster=farray_fetch($ResBranchMaster))
{
    extract($GetBranchMaster);
    $SqlExamMaster="select EmId, EmName from Exams where CfCoId='$sel_course' and CfBrId='$CfBrId' and EntryStat='1' $ExamssCustomCond";
    $ResExamMaster=fexecute($SqlExamMaster);
    while($GeExamMaster=farray_fetch($ResExamMaster))
    {
        extract($GeExamMaster);
        $ArrOfExamId[$EmId]=$EmId;
        $ArrOfExamss[$EmId]=$EmName;
        $ArrOfBranch[$EmId]=$branch_name;
        $ArrOfPatern[$EmId]=$pattern_name;
    }
}

if(PARAM_CONFIG_MODE=='MUHS' or PARAM_CONFIG_MODE=='SSUHS')
{
    $NameColumns="FullName";
}
elseif(PARAM_CONFIG_MODE=='MGM')
{
    $NameColumns="Name";
}
else
{
    $NameColumns="concat(Name,' ',Father,' ',CfLastName)";
}
if(SEATNO_CAPTION=='SEATNO_CAPTION' or SEATNO_CAPTION=='')
{
    define('SEATNO_CAPTION','Seat No');
}      
foreach($ArrOfExamId as $SingleExamId)
{
    ?>
    <table id="myTable" class="table table-hover abc">
    <thead>
        <tr>
            <th width="50%" style="text-align:left">Branch Name : <?php echo $ArrOfBranch[$SingleExamId]; ?></th>
            <th width="50%" style="text-align:left">Exam Name : <?php echo $ArrOfExamss[$SingleExamId]; ?></th>
        </tr>
        </thead>
    </table>
    <table id="myTable" class="table table-hover abc" style="margin-top:-19px;">
    <thead>
        <tr>
            <th width="25%" style="text-align:left">Total Students : <spand id='TotStud_<?php echo $SingleExamId; ?>'></span></th>
            <th width="25%" style="text-align:left">Form Filled : <spand id='FormFill_<?php echo $SingleExamId; ?>'></span></th>
            <th width="25%" style="text-align:left">Form Pending : <spand id='FormPend_<?php echo $SingleExamId; ?>'></span></th>
            <th width="25%" style="text-align:left">Fees Paid : <spand id='FeesPaid_<?php echo $SingleExamId; ?>'></span></th>
        </tr>
        </thead>
    </table>
    <table id="myTable" class="table table-hover abc" style="margin-top:-19px;">
        <thead>
        <tr>
            <th width="03%" style="text-align:center">No.</th>
            <th width="08%" style="text-align:center">PR No.</th>
            <th width="08%" style="text-align:center"><? echo SEATNO_CAPTION;?></th>
            <th width="16%" style="text-align:left">Candidate Name</th>
            <th width="50%" style="text-align:left">Appearing Subjects</th>
            <th width="08%" style="text-align:center">Status</th>
            <th width="08%" style="text-align:center">Action</th>
            <?php if($sel_workflow_type==3 and $Mode=='Backend'){?>
            <th width="08%" style="text-align:center">Remove <? echo SEATNO_CAPTION;?> <br><input type="button" style="width:100px;" id="toggle" value="Select All" class="btn btn-primary btn-xs" onClick="AssignRightsDoThis()" /></th>
            <?php } ?>
        </tr>
        </thead>
    <?php
    $Counts=0;
    $CountsFormFill=0;
    $CountFormPend=0;
    $CountFeesPaid=0;
    unset($ArrOfRgNoWrkFlw);
    unset($ArrOfWrkFlwTbl);
    unset($ArrOfStudentName);
    unset($ArrOfEsName);
    unset($ArrOfEfRollNo);
    unset($ArrOfEfPayStat);

    $SqlSubjectMaster="select EsName, EsId from ExamSub where EsEmId='$SingleExamId' and EntryStat='1'";
    $ResSubjectMaster=fexecute($SqlSubjectMaster);
    while($GetSubjectMaster=farray_fetch($ResSubjectMaster))
    {
        extract($GetSubjectMaster);
        $ArrOfEsName[$EsId]=$EsName;
    }

    $SqlFetchData="select * from CtStuWrkFlwElgMaster where ExmId=$ExmId and CgId=$sel_college and EmId=$SingleExamId and WrkFlwId=$sel_workflow_type and ElgStat='1' order by RgNo";
    $ResFetchData=fexecute($SqlFetchData);
    while($GetFetchData=farray_fetch($ResFetchData))
    {
        extract($GetFetchData);
        $ArrOfRgNoWrkFlw[]=$RgNo;
        $ArrOfWrkFlwTbl[]=array('ElgId'=>$ElgId, 'WrkFlwId'=>$WrkFlwId, 'AfId'=>$AfId, 'EfId'=>$EfId, 'RgNo'=>$RgNo, 'ElgStat'=>$ElgStat, 'Extra1'=>$Extra1, 'FormStat'=>$FormStat);
    }
   
    $SqlIcrName="select RgNo, $NameColumns as StudentName from icrregnforms where RgNo IN ( '" . implode($ArrOfRgNoWrkFlw, "', '") . "' )";
    $ResIcrName=fexecute($SqlIcrName);
    while($GetIcrName=farray_fetch($ResIcrName))
    {
        extract($GetIcrName);
        $ArrOfStudentName[$RgNo]=$StudentName;
    }

    $SqlExamForms="select EfRollNo, EfPayStat, EfCent, EfRgId from ExamForms where EfRgId IN ( '" . implode($ArrOfRgNoWrkFlw, "', '") . "' ) and EfEmId='$SingleExamId' and ExmId='$ExmId'";
    $ResExamForms=fexecute($SqlExamForms);
    while($GetExamForms=farray_fetch($ResExamForms))
    {
        extract($GetExamForms);
        $ArrOfEfRollNo[$EfRgId]=$EfRollNo;
        $ArrOfEfPayStat[$EfRgId]=$EfPayStat;
        $ArrOfEfCent[$EfRgId]=$EfCent;
    }
    
    foreach($ArrOfWrkFlwTbl as $SingleWrkFlwTbl)
    {
        $Counts++;
        $StudEfId=$SingleWrkFlwTbl['EfId'];
        $StudElgId=$SingleWrkFlwTbl['ElgId'];
        $RgNo=$SingleWrkFlwTbl['RgNo'];
        $Extra1=$SingleWrkFlwTbl['Extra1'];
        $FormStat=$SingleWrkFlwTbl['FormStat'];
        $ArrOfAppearSub=array_filter(explode("|",$Extra1));
        
		if($sel_workflow_type!=5)
		{
			if($FormStat==1){ $FormStat="<font color='green'>Form Filled</font>"; $CountsFormFill++; }
			elseif($FormStat==0){ $FormStat="<font color='red'>Not Filled</font>"; $CountFormPend++; }
		}
		
        if($sel_workflow_type==3)
        {
            if($ArrOfEfPayStat[$RgNo]=='N'){ $FormStat="<font color='red'>Fees Not Paid</font>"; }
            if($ArrOfEfPayStat[$RgNo]=='S'){ $FormStat="<font color='green'>Fees Paid</font>"; $CountFeesPaid++; }
            elseif($ArrOfEfPayStat[$RgNo]=='E'){ $FormStat="<font color='green'>Approved</font>"; $CountFeesPaid++; }
        }

        if($sel_workflow_type==5)
        {
            if($FormStat==1){ $FormStat="<font color='green'>Downloaded</font>"; }
            elseif($FormStat==0){ $FormStat="<font color='blue'>Not Downloaded</font>"; }

            if($ArrOfEfCent[$RgNo]==0){ $FormStat="<font color='red'>Center Not Assigned</font>"; }
        }
		
		$RgNo = str_replace(' ', '', $RgNo);
        ?>
        <tbody>
            <tr>
                <td style="text-align:center"><?php echo $Counts;?></td>
                <td style="text-align:center"><?php echo $RgNo; ?></td>
                <td style="text-align:center"><?php echo $ArrOfEfRollNo[$RgNo]; ?></td>
                <td style="text-align:left"><?php echo $ArrOfStudentName[$RgNo]; ?></td>
                <td style="text-align:left"><?php foreach($ArrOfAppearSub as $SingleEsId){ echo $ArrOfEsName[$SingleEsId].", "; } ?></td>
                <td style="text-align:center"><?php echo $FormStat; ?></td>
                <td style="text-align:center"><a href="#" onclick='return ajax_combo3("StudWrkFlwListSave.php","#BarcodeAttend","#res","",".body_overlay","DeleteRecord","<? echo $StudElgId; ?>");'><i class="fa fa-trash-o" aria-hidden="true" style="color:red;font-size:18px;"></i></a></i></td>
                <?php if($sel_workflow_type==3 and $Mode=='Backend'){?>
                <td style="text-align:center"><input type="checkbox" name="RemoveSeatNo[]" id="RemoveSeatNo[]" value="<?php echo $StudEfId; ?>"></td>
                <?php } ?>
            </tr>
        </tbody>
        <?php
    }

    if($Counts==0)
    {
        ?>
        <tbody>
            <tr>
                <td colspan=6 style="text-align:center"><font color='red'>No records found for this combination.</font></td>
            </tr>
        </tbody>
        <?php
    }

    if($sel_workflow_type!='3')
    {
        $CountFeesPaid=" Not Applicable ";
    }

    if($sel_workflow_type=='5')
    {
        $CountsFormFill=" Not Applicable ";
        $CountFormPend=" Not Applicable ";
    }

    ?>
    <script>
        $("#TotStud_<?php echo $SingleExamId; ?>").html("<?php echo $Counts; ?>");
        $("#FormFill_<?php echo $SingleExamId; ?>").html("<?php echo $CountsFormFill; ?>");
        $("#FormPend_<?php echo $SingleExamId; ?>").html("<?php echo $CountFormPend; ?>");
        $("#FeesPaid_<?php echo $SingleExamId; ?>").html("<?php echo $CountFeesPaid; ?>");
    </script>
    </table>
    <?php
}
?>
