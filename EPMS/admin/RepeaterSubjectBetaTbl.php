<?
session_start();
$ShowPagination=1;
$CgId=$_SESSION['CgId'];
$CfFcId=$_SESSION['CfFcId'];
$login_id=$_SESSION['login_id'];
date_default_timezone_set('Asia/Kolkata');
$TimeStamp=date('Y-m-d h:i:sa');
$ShowPagination=1;
require_once("../shared/shared_files.php");

if($_SESSION['CgId']){$sel_college=$CgId;}

if(BYPASS_AFFILIATION_SUB!='True')
{
    $ArrOfClgEsId=GetClgWiseAcadSub($sel_session, $sel_course, $sel_branch, $sel_college);
    $AffiCond=" and EsId IN  ( '" . implode($ArrOfClgEsId, "', '") . "' )";
}

$ArrOfOpCodes[]='';
$ArrOpSpecial[]='';
$ArrOfOpMinss[]='-11';
$ArrOfOpMaxss[]='-11';


    $SqlOpCodes="select OpCode, OpMin, OpMax, OpSpFlag from EsOptions where OpEmId='$EmId'";
    $ResOpCodes=fexecute($SqlOpCodes);
    while($GetOpCodes=farray_fetch($ResOpCodes))
    {
        extract($GetOpCodes);
        $ArrOfOpCodes[]=$OpCode;
        $ArrOfOpMinss[]=$OpMin;
        $ArrOfOpMaxss[]=$OpMax;
        if($OpSpFlag=='NA' or $OpSpFlag=='')
        {
            $ArrOpSpecial[]="Specialization : Not Applicable - ";
        }
        elseif($OpSpFlag!='NA' and $OpSpFlag!='')
        {
            $ArrOpSpecial[]="Specialization : ".get_val("select SpecName from SpecializationMaster where EntryStat='1' and SpecBrId='$sel_branch' and SpecId='$OpSpFlag' limit 1","SpecName")." - "; 
        }
    }

    foreach($ArrOfOpCodes as $MyIndex => $SingleOpCode)
    {
        if($SingleOpCode=="")
        {
            $SqlExamSub="select EsId, EsName, EsMaxMarks from ". TABLE_EXAMSUB . " where EsEmId='$EmId' and EsType ='S' and EsOpCode='' $AffiCond and EntryStat='1'";
        }
        elseif(OP_SUB_CODE=="SINGLE")
        {
            $SqlExamSub="select EsId, EsName, EsMaxMarks from ". TABLE_EXAMSUB . " where EsEmId='$EmId' and EsType ='S' and EsOpCode='$SingleOpCode'  $AffiCond and EntryStat='1'";
        }
        elseif(OP_SUB_CODE=="MULTI")
        {
            $SqlExamSub="select EsId, EsName, EsMaxMarks from ". TABLE_EXAMSUB . " where EsEmId='$EmId' and EsType ='S' and EsOpCode like '%|$SingleOpCode|%'  $AffiCond and EntryStat='1'";
        }
        
        $ResExamSub=fexecute($SqlExamSub);
        while($GetExamSub=farray_fetch($ResExamSub))
        {
            extract($GetExamSub);
            $SingleOpName1='';
            if($SingleOpCode=='')
            {
                $SingleOpCode1='-11';
                $SingleOpName1='Compulsory';
            }
            else
            {
                $SingleOpCode1=$SingleOpCode;
                $SingleOpName1=$ArrOpSpecial[$MyIndex]."Group ".$SingleOpCode;
            }
            $SingleOpName1=$SingleOpName1." : ";
            $ArrOfEsId[]=$EsId;
            ?> <input type="hidden" name="MasterEsId[]"  value="<? echo $EsId; ?>" <?
            $ArrOfOpCode[]=$SingleOpCode1;
        
            if($sel_workflow_type=='3' or $sel_workflow_type=='5')
            {
                $SingleOpCode1='-11';$SingleOpName1='';
            }
            $ArrOfEsName[]=$SingleOpName1.$EsName;
            $ArrOfCombi[]=$SingleOpCode1."*".$EsId;
        }
    }
    $ArrOfCombi=array_unique($ArrOfCombi);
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
    $ExmSrNo=GetExmSrNo($ExmId);
?>
<div class="row" id="abc">
    <div class="col-md-12 col-md-offset-0 table-responsive" style="border:0px;">
        <table id="myTable" class="table table-hover">
            <thead>
                <tr>
                    <th nowrap style='text-align:center;'>Sr. No.</th>
                    <th nowrap style='text-align:center;'>PR No.</th>
                    <th nowrap style='text-align:left;'>Student Name</th>
                    <th>Subject</th>
                </tr>
            </thead>
            <tbody>
            <script>$(".abc").hide();</script><?
            if($EmId!=''and $sel_course!='') 
            {
                ?><script>$(".abc").show();</script><?
				
				if(PARAM_CONFIG_MODE!='SEBA' and PARAM_CONFIG_MODE!='HBSU' and PARAM_CONFIG_MODE!='MGM' and  PARAM_CONFIG_MODE!='BATU')
				{
					$SubCondition=" and b.RgNo Not In (select RgNo from CtStuWrkFlwElgMaster where EmId='$EmId' and ElgStat=1 and WrkFlwId='3' and CgId='$sel_college' and ExmId='$ExmId')";
				}
                $SqlICR='';
                if($sel_workflow_type=='2')
                {
                    $SqlICR="select a.RgNo, a.AdmEsId, a.AdmEsOpCode from CtAdmsnForm as a inner join CtStuWrkFlwElgMaster as b on a.EmId=b.EmId and a.RgNo=b.RgNo where b.WrkFlwId='2' and b.ExmId=$ExmId and a.EmId='$EmId' and b.FormStat='1' and b.ElgStat='1' and a.CgId='$sel_college'  $SubCondition order by b.RgNo"; //b.ExmId=a.ExmId and 
                    
                }
                elseif($sel_workflow_type=='3')
                {
                    $SqlICR="select a.EfRgId as RgNo, a.EfAprEsId as AdmEsId, a.EfAprEsId as AdmEsOpCode from ExamForms as a inner join CtStuWrkFlwElgMaster as b on a.EfEmId=b.EmId and a.ExmId=b.ExmId and a.EfRgId=b.RgNo where b.WrkFlwId='$sel_workflow_type' and a.EfEmId='$EmId' and b.FormStat='1' and b.ElgStat='1' and a.ExmId='$ExmId' and a.EfCgId='$sel_college'  $SubCondition order by EfRgId";
                }
                elseif($sel_workflow_type=='5')
                {
                    $SqlICR="select a.EfRgId as RgNo, b.Extra1 as AdmEsId, b.Extra1 as AdmEsOpCode from ExamForms as a inner join CtStuWrkFlwElgMaster as b on a.EfEmId=b.EmId and a.ExmId=b.ExmId and a.EfRgId=b.RgNo where b.WrkFlwId='$sel_workflow_type' and a.EfEmId='$EmId' and b.ElgStat='1' and a.ExmId='$ExmId' and a.EfCgId='$sel_college'  $SubCondition order by EfRgId";
                }  
            }
            $perPage = new PerPage("50");
            $paginationlink = "RepeaterSubjectBetaTbl.php?page=";
            $formid='#RepeaterSub';
            $responseid='#StudentList';
            $loaderclass='.body_overlay';
            $page = 1;
            
            if(!empty($_REQUEST["page"])) {
                $page = $_REQUEST["page"];
            }
            $start = ($page-1)*$perPage->perpage;
            if($start < 0) { $start = 0; }
            $Query =  $SqlICR . " limit " . $start . "," . $perPage->perpage; 
            if(empty($rowcount)) {
                $Result  = mysqli_query($conn,$SqlICR);
                $rowcount=mysqli_num_rows($Result);
            }
            ?><script>  $("#rowcount").val('<? echo $rowcount; ?>'); </script><?
            $perpageresult = $perPage->getAllPageLinks($rowcount,$paginationlink,$formid,$responseid,$loaderclass);
            $count=1;
            $ResICR=fexecute($Query); unset($CtStuWrkFlwElgMasterDetails);
            while($DataICR=farray_fetch($ResICR))
            {
                extract($DataICR);
                unset($ArrOfCombiStud); unset($ArrOfOpCodesStud);  unset($ArrOfAdmEsIdStud);

                if($sel_workflow_type=='3' or $sel_workflow_type=='5')
                {
                    $AdmsnExtra1=get_val("SELECT AdmEsId  FROM `CtAdmsnForm` WHERE `RgNo`='$RgNo' and EmId='$EmId' and CgId='$sel_college' ","AdmEsId");
                    $ArrAdmsnExtra1=explode('|',$AdmsnExtra1);
                }
                else 
                {
                    $ArrAdmsnExtra1=$ArrOfEsId;
                    $AdmsnExtra1="|".implode('|',$ArrOfEsId)."|";
                }
                $ArrOfOpCodesStud=array_filter(explode("|",$AdmEsOpCode));
                $ArrOfAdmEsIdStud=array_filter(explode("|",$AdmEsId)); 
                foreach($ArrOfOpCodesStud as $IndexStud1 => $SingleOpCodeStud)
                {
                    if($sel_workflow_type=='3' or $sel_workflow_type=='5' )
                    {
                        $SingleOpCodeStud='-11';
                    }
                    $ArrOfCombiStud[]=$SingleOpCodeStud."*".$ArrOfAdmEsIdStud[$IndexStud1];
                }
              
               
                ?> <input type="hidden" name="CtStuWrkFlwElgMasterDetails[<? echo $RgNo."_2";?>]" value="<? echo $AdmsnExtra1;?>"><?
                $Queryicrregnforms="select $NameColumns as FullName, CfIsProv from icrregnforms where RgNo='$RgNo' and CfCoId='$sel_course' limit 1";
                $ResQueryicrregnforms=fexecute($Queryicrregnforms);
                $DataQueryicrregnforms=farray_fetch($ResQueryicrregnforms);
                $StudentName=$DataQueryicrregnforms['FullName'];
                $CfIsProv=$DataQueryicrregnforms['CfIsProv'];
                $PROV_PRN_IDENTIFIER='';
                
                if(SHOW_PROV_PRN_IDENTIFIER=='True' and $CfIsProv=='Y')
                {
                    $PROV_PRN_IDENTIFIER=PROV_PRN_IDENTIFIER;
                }
            ?>
                <tr>
                    <td nowrap style='text-align:center;'><? echo $start+$count++; ?></td>
                    <td nowrap style='text-align:center;'><? echo $PROV_PRN_IDENTIFIER.$RgNo; ?></td>
                    <td nowrap style='text-align:left;'><? echo $StudentName; ?></td>
                    <td>
                    <? 
                    foreach($ArrOfCombi as $Index1 => $SingleCombi)
                    {
                        $ExplodedSingleCombi=explode('*',$SingleCombi);
                        $Checked='';
                        if(in_array($ExplodedSingleCombi[1],$ArrAdmsnExtra1))
                        {
                            if(in_array($SingleCombi,$ArrOfCombiStud)){ $Checked='checked';}
                            echo "<input type='checkbox' name='SubSelection_".$RgNo."[]' id='SubSelection_".$RgNo."[]' value='".$SingleCombi."' ".$Checked." > ".$ArrOfEsName[$Index1]."<br>";
                        }
                    }
                    ?>
                    </td>
                    <input type="hidden" name="RgNo[]" id="RgNo[]" value="<? echo $RgNo; ?>">
                </tr>
            <?
            }
            ?>
            </tbody>
        </table>
    </div>
    <br><br>
</div>
<input type='hidden' name='page_href' id='page_href' value='<? echo $page; ?>'><?
if(!empty($perpageresult))
{?> 
    <font style='color:red;font-weight:bold;float:right'>Note: Please Click On Save Button To Save Subjects Before Moving To Next Page.</font>
    <br> <br>
    <div id="pagination"><? echo $perpageresult; ?></div> <?
}?>