<?
session_start();
$login_id=$_SESSION['login_id'];
require_once("../shared/shared_files.php");
extract($_POST);
if($_GET['spcl_value']=='ls_faculty')
{
    ?><script>$('.abc').hide();$('#sel_course').val('');$('#sel_branch').val('');$('#EmId').val('');$('.print').hide();</script><?

    select_course("","1","0","","form-control input-sm",$disabled,'ajax_combo3("list_subjects_save.php","#sub_list","#td_branch","",".body_overlay","ls_course")');
}

if($_GET['spcl_value']=='ls_course')
{
    ?><script>$('.abc').hide();$('#sel_branch').val('');$('#EmId').val('');$('.print').hide();</script><?

    select_branch("1","","","form-control input-sm","","",'ajax_combo3("list_subjects_save.php","#sub_list","#td_exam","",".body_overlay","ls_branch")');
}

if($_GET['spcl_value']=='ls_branch')
{
    ?><script>$('.abc').hide();$('#EmId').val('');$('.print').hide();</script><?

    select_exam("1","","","form-control input-sm","","",'ajax_combo3("list_subjects_save.php","#sub_list","#show_sublist","",".body_overlay","ls_exam")');
}


if($_GET['spcl_value']=='ls_exam')
{
    unset($ArrOfOpCode);
    unset($ArrOfOpGrpCode);
    unset($ArrOfOpGrpName);
    unset($ArrOfOpSpFlag);
    unset($ArrOpSpecial);
    $SqlExamMaster="select OpCode, OpGrpCode, OpGrpName, OpSpFlag from EsOptions where OpEmId='$EmId'";
    $ResExamMaster=fexecute($SqlExamMaster);
    while($GetExamMaster=farray_fetch($ResExamMaster))
    {
        extract($GetExamMaster);
        $ArrOfOpCode[]=$OpCode;
        $ArrOfOpGrpCode[]=$OpGrpCode;
        $ArrOfOpGrpName[]=$OpGrpName;
        $ArrOfOpSpFlag[]=$OpSpFlag;

        if($OpSpFlag=='NA' and $OpSpFlag=='')
        {
            $ArrOpSpecial[]="Not Applicable";
        }
        elseif($OpSpFlag!='NA' and $OpSpFlag!='')
        {
            $ArrOpSpecial[]=get_val("select SpecName from SpecializationMaster where EntryStat='1' and SpecBrId='$sel_branch' and SpecId='$OpSpFlag' limit 1","SpecName"); 
        }
    }
    
    ?><script>$('.abc').hide();$('.print').hide();</script><?
    if($EmId!=""){
        ?><script>
        $('.abc').show();
        $('.print').show();
        $(".print").attr("href","list_subjects_pdf.php?a=<?echo base64_encode($EmId);?>&b=<?echo base64_encode($sel_branch);?>&c=<?echo base64_encode($m_sel_course);?>&d=<?echo base64_encode($sel_faculty);?>")
        </script><?
    }
?>
<div class="abc">
    <table id="myTable" class="table table-hover">
        <thead>
            <tr>
                <th nowrap style="text-align:center;">No.</th>
                <th nowrap style="padding-left:05px;">Specialization</th>
                <th nowrap style="padding-left:05px;">Subject Name</th>
                <th nowrap style="padding-left:05px;">
                    <span style="padding-left:10px;">Part</span>
                    <span style="padding-left:135px;">Head</span>
                    <span style="padding-left:176px;">Paper</span>
                    <span style="padding-left:155px;">Section</span>
                    <span style="padding-left:180px;">Sub Section</span>
                </th>
            </tr>
        </thead>
        <tbody>
            <?
            $roman_array_name=array("I","II","III","IV","V","VI","VII","VIII","IX","X");
            $roman_array_code=array("1","2","3","4","5","6","7","8","9","10");
            $sql="select * from ExamSub where  EsType='S' and EsThPr='S' and EsEmId='$EmId' and EsStrId='$sel_branch' and EntryStat='1' ORDER BY EsId";
            $res=fexecute($sql);
            $i=0;
            while($data=farray_fetch($res))
            {
                $EsName=$data['EsName'];
                $EsMaxMarks=$data['EsMaxMarks'];
                $EsPassMarks=$data['EsPassMarks'];
                $EsOpCode=$data['EsOpCode'];
                $ArrOfEsOpCode=array_filter(explode("|",$EsOpCode));
            ?>
            <tr>
                <td nowrap style="text-align:center;vertical-align:middle;"><? echo ++$i;?></td>
                <td nowrap style="text-align:left;vertical-align:middle;"><? foreach($ArrOfEsOpCode as $SingleOpCode)
                {
                    if(in_array($SingleOpCode,$ArrOfOpCode))
                    {
                        $NameOfSpec=$ArrOpSpecial[array_search($SingleOpCode,$ArrOfOpCode)];
                        //$NameOfGrp=" Group : ".$ArrOfOpGrpName[array_search($SingleOpCode,$ArrOfOpCode)];
                        echo $NameOfSpec."<br>";
                    }
                } ?></td>
                <td nowrap style="text-align:left;vertical-align:middle;"><? echo $EsName;?><span style="margin-left:20px; color:red;"><?echo $EsPassMarks." / ".$EsMaxMarks;?></span></td>
                <td nowrap style="padding-left:05px;padding-top:0px;">
            <?	
                $EsId=$data['EsId'];
                $sql1="select * from ExamSub where EsType='E' and EsParent='$EsId' and EntryStat='1' ORDER BY EsId";
                $res1=fexecute($sql1);
                $ecnt=0;
                while($data1=farray_fetch($res1))
                {
                    $Ebordertop="";
                    if($ecnt>0){$Ebordertop="border-top:1px solid #c5bfbf;";} $ecnt++;
                    $EEsThPr=$data1['EsThPr']; 
                    $EEsThPr=get_val("select CdDesc from ". TABLE_CODES ." where CdType='part' and CdCode='$EEsThPr' limit 1","CdDesc");
                    $EEsId=$data1['EsId'];
                    $EEsMaxMarks=$data1['EsMaxMarks'];
                    $EEsPassMarks=$data1['EsPassMarks'];
                    ?><span class="block" style="<?echo $Ebordertop;?>"><span class="block" style="width:12%;margin:0px; padding:3px 0px 3px 10px;"><?echo $EEsThPr;?><span style="float:right; color:red;"><?echo $EEsPassMarks." / ".$EEsMaxMarks;?></span></span></span><?
                    
                    $sql2="select * from ExamSub where EsType='H' and EsParent='$EEsId' and EntryStat='1' ORDER BY EsId";
                    $res2=fexecute($sql2);
                    $hcnt=0;
                    while($data2=farray_fetch($res2))
                    {
                        $Hbordertop="";
                        if($hcnt>0){$Hbordertop="border-top:1px solid #c5bfbf;";} $hcnt++;
                        $HEsThPr=$data2['EsThPr'];
                        $HEsThPr=get_val("select CdDesc from ". TABLE_CODES ." where CdType='EHIH' and CdCode='$HEsThPr' limit 1","CdDesc");
                        $HEsId=$data2['EsId'];
                        $HEsMaxMarks=$data2['EsMaxMarks'];
                        $HEsPassMarks=$data2['EsPassMarks'];
                    ?><span class="block" style="<?echo $Hbordertop;?> margin:0px 0px 0px 170px;"><span class="block" style="width:18%; padding:3px 0px 3px 0px;"><? echo $HEsThPr;?><span style="float:right; color:red;"><?echo $HEsPassMarks." / ".$HEsMaxMarks;?></span></span></span><?
                    
                        $sql3="select * from ExamSub where EsType='P' and EsParent='$HEsId' and EntryStat='1' ORDER BY EsThPr, EsId";
                        $res3=fexecute($sql3);
                        $pcnt=0;
                        while($data3=farray_fetch($res3))
                        {
                            $Pbordertop="";
                            if($pcnt>0){$Pbordertop="border-top:1px solid #c5bfbf;";} $pcnt++;
                            $PEsThPr=$data3['EsThPr'];
                            $PEsThPr=str_replace("P","Paper - ",$PEsThPr);
                            $PEsThPr=str_replace("NA","Not Applicable",$PEsThPr);
                            
                            $PEsId=$data3['EsId'];
                            $PEsMaxMarks=$data3['EsMaxMarks'];
                            $PEsPassMarks=$data3['EsPassMarks'];
                        ?><span class="block" style="<?echo $Pbordertop;?> margin:0px 0px 0px 380px;"><span class="block" style="width:21%; padding:3px 0px 3px 0px;"><? echo $PEsThPr;?><span style="float:right; color:red;"><?echo $PEsPassMarks." / ".$PEsMaxMarks;?></span></span></span><?
                        
                            $sql4="select * from ExamSub where EsType='Sx' and EsParent='$PEsId' and EntryStat='1' ORDER BY EsThPr, EsId";
                            $res4=fexecute($sql4);
                            $scnt=0;
                            while($data4=farray_fetch($res4))
                            {
                                $Sbordertop="";
                                if($scnt>0){$Sbordertop="border-top:1px solid #c5bfbf;";} $scnt++;
                                $SEsThPr=$data4['EsThPr']; 
                                if($SEsThPr=="NA")
                                {
                                    $SEsThPr=str_replace("NA","Not Applicable",$SEsThPr);
                                }
                                else
                                {
                                    $SEsThPr="Section - ".$SEsThPr;
                                }
                                $SEsId=$data4['EsId'];
                                $SEsMaxMarks=$data4['EsMaxMarks'];
                                $SEsPassMarks=$data4['EsPassMarks'];
                            ?><span class="block" style="<?echo $Sbordertop;?> margin:0px 0px 0px 600px;"><span class="block" style="width:27%; padding:3px 0px 3px 0px;"><? echo $SEsThPr;?><span style="float:right; color:red;"><?echo $SEsPassMarks." / ".$SEsMaxMarks;?></span></span></span><?
                                    
                                $sql5="select * from ExamSub where EsType='Sbx' and EsParent='$SEsId' and EntryStat='1' ORDER BY EsThPr, EsId";
                                $res5=fexecute($sql5);
                                $sbcnt=0;
                                while($data5=farray_fetch($res5))
                                {
                                    $Sbbordertop="";
                                    if($sbcnt>0){$Sbbordertop="border-top:1px solid #c5bfbf;";} $sbcnt++;
                                $SbEsThPr=$data5['EsThPr'];
                                if($SbEsThPr=="NA")
                                {
                                    $SbEsThPr=str_replace("NA","Not Applicable",$SbEsThPr);
                                }else
                                {
                                    $position=array_search($SbEsThPr,$roman_array_code);
                                    $SbEsThPr="Sub Section - ".$roman_array_name[$position];
                                }
                                $SbEsId=$data5['EsId'];
                                $SbEsMaxMarks=$data5['EsMaxMarks'];
                                $SbEsPassMarks=$data5['EsPassMarks'];
                                ?><span class="block" style="<?echo $Sbbordertop;?> margin:0px 0px 0px 800px;"><span class="block" style="width:72%; padding:3px 0px 3px 0px;"><? echo $SbEsThPr;?><span style="float:right; color:red;"><?echo $SbEsPassMarks." / ".$SbEsMaxMarks;?></span></span></span><?
                                }
                            }
                        }
                    }
                }
            ?>
                </td>
            <?
            }
            ?>
            </tr>
        </tbody>
    </table>
</div>
<?
}
?>