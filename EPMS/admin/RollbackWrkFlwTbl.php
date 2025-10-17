<?
$ConditionCgId="";
if($_SESSION['CgId']!=""){
    $CgId=$_SESSION['CgId'];
	$ConditionCgId=" and CgId='$CgId'";
}
else
{
	$CgId=$sel_college;
	if($CgId!="")
	{
		$ConditionCgId=" and CgId='$CgId'";
	}
}


if($sel_course!='' and PARAM_CONFIG_MODE=="MGM")
{
    $Condition=" and EmId IN (select EmId from Exams where CfCoId='$sel_course')";
}
if($EmId!='')
{
    $Condition=" and EmId='$EmId'";
}
$InvalidWrkFlwId='';
if($sel_workflow_type=='2'){$InvalidWrkFlwId='3';}
if($sel_workflow_type=='3'){$InvalidWrkFlwId='5';}

$WrkFlwCondi=" and RgNo not in (select RgNo from CtStuWrkFlwElgMaster where SnNo='$m_sel_session' and ExmId='$ExmId' and WrkFlwId ='$InvalidWrkFlwId' and ElgStat='1' $ConditionCgId $Condition order by CgId, EmId)";
if($Condition!='')
{
   $sql="select RgNo, Extra1, FormStat, CgId, EmId from CtStuWrkFlwElgMaster where SnNo='$m_sel_session' and ExmId='$ExmId' and WrkFlwId='$sel_workflow_type' and ElgStat='1' $WrkFlwCondi $ConditionCgId $Condition order by CgId, EmId";
    $Result=fexecute($sql);
    $Numrows=mysqli_num_rows($Result);
}

?>
<table id="myTable" class="table table-hover abc">
    <thead>
        <tr>
            <th style="text-align:center">No.</th>
            <th>PR No.</th>
            <th>Seat No.</th>
            <th>Candidate Name</th>
            <th  style="text-align:left">Exam</th>
            <th>Subjects</th>
            <th>Status</th>
			<th class="text-center"> 
				<input type="button" style="width:100px;" id="toggle" value="Select All" class="btn btn-primary btn-xs" onClick="AssignRightsDoThis()" />
			</th>
        </tr>
    </thead>
    <tbody>
        <?
        
        $EmName=get_val("select EmName from Exams where EmId='$EmId' limit 1","EmName");
		$AdmFormFilled=0; $AdmFormNotFilled=0;
		$ExamFormFilled=0; $ExamFormFeePaid=0; $ExamFormApproved=0; $ExamFormFeePend=0;
        while($Data=farray_fetch($Result))
        {
            extract($Data);
            unset($EsNameArr);
            unset($SubjectArr);
            $EsNamesPipe='';
            $SubjectArr=array_filter(explode('|',$Extra1));
           
            foreach($SubjectArr as $EsId)
            {
                $EsNameArr[]=get_val("select EsName from ExamSub where EsId='$EsId' limit 1","EsName");
            }
            $EsNamesPipe=implode(" <font color='red'><b>|</b></font> ",$EsNameArr);

            if($sel_workflow_type=="2") 
            {
				if($FormStat=='1') 
				{
                    $Status="<font color='green'><b>Admission Form Filled</b></font>";
                }else
				{
                    $Status="<font color='red'><b>Admission Form Not Filled</b></font>";
                }
            }
            elseif($sel_workflow_type=="3") 
            {
                $EfRollNo=get_val("select EfRollNo from ExamForms where SnNo='$m_sel_session' and ExmId='$ExmId' and EfEmId='$EmId' and EfRgId='$RgNo' limit 1","EfRollNo");
                $Status=get_val("select EfPayStat from ExamForms where SnNo='$m_sel_session' and ExmId='$ExmId' and EfEmId='$EmId' and EfRgId='$RgNo' limit 1","EfPayStat");
                if($FormStat=='1' and ($Status=='' or $Status=='N' or $Status=='0'))
				{
					$Status='<font color="green"><b>Form Filled</b></font>';
				}
				elseif($Status=='S' and $FormStat=='1')
				{ 
					$Status='<font color="blue"><b>Paid By Student</b></font>';
				}
				elseif($Status=='E' and $FormStat=='1')
				{ 
					$Status='<font color="green"><b>Approved By Admin</b></font>';
				}
				elseif($Status=='' and $FormStat=='1')
				{ 
					$Status='<font color="red"><b>Payment Pending</b></font>';
				}
				else
				{
					$Status='<font color="red"><b>Form Not Filled</b></font>';
                }
                
                //if($Extra1==''){ $Status='<font color="red"><b>Not Eligible</b></font>'; }
				$ExamForm++;
            }
			elseif($sel_workflow_type=="5") 
            {
                $EfRollNo=get_val("select EfRollNo from ExamForms where SnNo='$m_sel_session' and ExmId='$ExmId' and EfEmId='$EmId' and EfRgId='$RgNo' limit 1","EfRollNo");
                $Status='<font color="green"><b>Generated</b></font>';
            }
            $Queryicrregnforms="select concat(Name,' ',Father,' ',CfLastName) as FullName,CfIsProv from icrregnforms where RgNo='$RgNo' limit 1";
            $ResQueryicrregnforms=fexecute($Queryicrregnforms);
            $DataQueryicrregnforms=farray_fetch($ResQueryicrregnforms);
            $StudName=$DataQueryicrregnforms['FullName'];
            $CfIsProv=$DataQueryicrregnforms['CfIsProv'];
            $PROV_PRN_IDENTIFIER='';
            
            if(SHOW_PROV_PRN_IDENTIFIER=='True' and $CfIsProv=='Y')
            {
                $PROV_PRN_IDENTIFIER=PROV_PRN_IDENTIFIER;
            }?>
        <tr>
            <td style="text-align:center"><?echo ++$Count;?></td>
            <td><? echo $PROV_PRN_IDENTIFIER.$RgNo; ?></td>
            <td><? echo $EfRollNo; ?></td>
            <td><? echo $StudName; ?></td>
            <td style="text-align:left"><? echo $EmName; ?></td>
            <td><? echo $EsNamesPipe; ?></td>
            <td><? echo $Status; ?></td>
			<td align="center">
				 <input type="checkbox" name="RgNos[]" id="RgNo" value="<? echo $RgNo;?>" class="RgNo" />
			</td>
        </tr>
        <? }
        if($Numrows=='0')
        {
            echo "<tr><td colspan='8' align='center'><font style='color:red'> No Records</font></td></tr>";
        } ?>
    </tbody>
</table>