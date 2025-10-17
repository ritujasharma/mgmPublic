<?php 
require_once("../shared/shared_files.php");
$login_id=$_SESSION['login_id'];
$spcl_value=$_REQUEST['spcl_value'];
$del_id=$_REQUEST['del_id'];
extract($_POST);
$LogFileName='Masters.txt';	
?>

<script>
function EnableFunction(spcl_value)
{
    //Array Of Enable Elements For Paper Details...
    if(spcl_value=="EditPaper")
    {
        var ArrayEnable=['sel_faculty','sel_course','sel_branch','EmId','sel_subject_mast','sel_entry','sel_part_type','sel_head','sel_ppr'];
    }

    //Array Of Enable Elements For Section Details...
    if(spcl_value=="EditSection")
    {
        var ArrayEnable=['sel_faculty','sel_course','sel_branch','EmId','sel_subject_mast','sel_entry','sel_part_type','sel_head','sel_ppr','sel_section'];
    }

    //Array Of Enable Elements For SubSection Details...
    if(spcl_value=="EditSubSection")
    {
        var ArrayEnable=['sel_faculty','sel_course','sel_branch','EmId','sel_subject_mast','sel_entry','sel_part_type','sel_head','sel_ppr','sel_section','sel_sub_sect'];
    }

    //Calling To Enable Function...
    ArrayEnable.forEach(enableFunction);
}
function HideShowFunction(spcl_value)
{
    //Array Of Hide, Show & Disable Elements For Subject Details...
    if(spcl_value=="EditSubject")
    {
        var OMR_CODE=$("#OMR_CODE").val();
        var ArrayShow=['td_faculty','td_course','td_branch','td_exam','td_sub','td_sub_code','td_sub_name','td_pass_marks','td_tot_marks','td_colg_level','td_hierarchy','td_opcode','td_EsCredit','td_EsPrint','CoMediumsId','td_CfIsLms','td_dist_marks','td_must_pass'];
        var ArrayHide=['td_entry_typ','td_part_typ','td_head_typ','td_ppr','td_section','td_subsection','td_child'];
        if(OMR_CODE=='1') {   ArrayShow.push('td_omrsub_code'); }
        
        var ArrayDisable=['sel_faculty','sel_course','sel_branch','EmId','sel_subject_mast'];//,'subject_code'
        $("#esname_label").html("Subject Name");
    }

    //Array Of Hide, Show & Disable Elements For Part Details...
    if(spcl_value=="EditPart")
    {
        var ArrayShow=['td_faculty','td_course','td_branch','td_exam','td_sub','td_entry_typ','td_part_typ','td_pass_marks','td_tot_marks','td_EsCredit','td_hierarchy','td_dist_marks'];
        var ArrayHide=['td_sub_code','td_sub_name','td_colg_level','td_head_typ','td_ppr','td_section','td_subsection','td_child','CoMediumsId','td_must_pass','td_opcode','td_EsPrint'];
        var ArrayDisable=['sel_faculty','sel_course','sel_branch','EmId','sel_subject_mast','sel_entry','sel_part_type'];
    }

    //Array Of Hide, Show & Disable Elements For Head Details...
    if(spcl_value=="EditHead")
    {
        var ArrayShow=['td_faculty','td_course','td_branch','td_exam','td_sub','td_entry_typ','td_part_typ','td_head_typ','td_child','td_pass_marks','td_tot_marks','td_hierarchy','td_EsCredit'];
        var ArrayHide=['td_sub_code','td_sub_name','td_colg_level','td_ppr','td_section','td_subsection','CoMediumsId','td_must_pass','td_opcode','td_dist_marks','td_EsPrint'];
        var ArrayDisable=['sel_faculty','sel_course','sel_branch','EmId','sel_subject_mast','sel_entry','sel_part_type'];//,'sel_head'

        $("#child_label").html("No. of Papers");
    }

    //Array Of Hide, Show & Disable Elements For Paper Details...
    if(spcl_value=="EditPaper")
    {
        var ArrayShow=['td_faculty','td_course','td_branch','td_exam','td_sub','td_entry_typ','td_part_typ','td_head_typ','td_ppr','td_child', 'td_pass_marks','td_hierarchy','td_tot_marks','td_EsCredit','td_sub_name']; //'td_sub_code','td_sub_name',
        var ArrayHide=['td_sub_code','td_colg_level','td_section','td_subsection','CoMediumsId','td_must_pass','td_opcode','td_dist_marks','td_EsPrint'];
        var ArrayDisable=['sel_faculty','sel_course','sel_branch','EmId','sel_subject_mast','sel_entry','sel_part_type','sel_head','sel_ppr'];
        
        /* $("#escode_label").html("Paper Code"); */
        $("#esname_label").html("Paper Name");
        $("#child_label").html("No. of Sections");
    }

    //Array Of Hide, Show & Disable Elements For Section Details...
    if(spcl_value=="EditSection")
    {
        var ArrayShow=['td_faculty','td_course','td_branch','td_exam','td_sub','td_sub_name','td_entry_typ','td_part_typ','td_head_typ','td_ppr','td_section','td_hierarchy','td_child','td_pass_marks','td_tot_marks','td_EsCredit'];
        var ArrayHide=['td_sub_code','td_colg_level','td_subsection','CoMediumsId','td_must_pass','td_opcode','td_dist_marks','td_EsPrint'];
        var ArrayDisable=['sel_faculty','sel_course','sel_branch','EmId','sel_subject_mast','sel_entry','sel_part_type','sel_head','sel_ppr','sel_section'];
        
        /* $("#escode_label").html("Section Code"); */
        $("#esname_label").html("Section Name");
        $("#child_label").html("No. of Sub Sections");
    }

    //Array Of Hide, Show & Disable Elements For SubSection Details...
    if(spcl_value=="EditSubSection")
    {
        var ArrayShow=['td_faculty','td_course','td_branch','td_exam','td_sub','td_sub_name','td_entry_typ','td_part_typ','td_head_typ','td_ppr','td_section','td_hierarchy','td_pass_marks','td_tot_marks','td_subsection','td_EsCredit'];
        var ArrayHide=['td_sub_code','td_colg_level','td_child','CoMediumsId','td_must_pass','td_opcode','td_dist_marks','td_EsPrint'];
        var ArrayDisable=['sel_faculty','sel_course','sel_branch','EmId','sel_subject_mast','sel_entry','sel_part_type','sel_head','sel_ppr','sel_section','sel_sub_sect'];
        
        /* $("#escode_label").html("Sub Section Code"); */
        $("#esname_label").html("Sub Section Name");
    }

    //Calling To Show Function...
    ArrayShow.forEach(showFunction);
    //Calling To Hide Function...
    ArrayHide.forEach(hideFunction);
    //Calling To Disable Function...
    ArrayDisable.forEach(disableFunction);

    $('#btn_save').val("Update");
    $('#btn_save').attr('onclick','return on_final_edit("<? echo $del_id;?>")');
    $(".body_overlay").hide();
}

//Function To Show Elements...
function showFunction(item, index) {
    $('#'+item).show();
}
//Function To Hide Elements...
function hideFunction(item, index) {
    $('#'+item).hide();
}
//Function To Disable Elements...
function disableFunction(item, index) {
    $('#'+item).prop("disabled",true);
}
//Function To Enable Elements...
function enableFunction(item, index) {
    $('#'+item).prop("disabled",false);
}
</script>
<?

if($spcl_value=="EditSubjectMaster")
{
    $EsType=get_val("select EsType from ExamSub where EsId='$del_id' limit 1","EsType");

    // Show for Main Subject only
    if ($EsType == 'S') 
    {
        ?><script> $('#DivApprAllHeadIfFailAtSub').show();</script><?
    }
    else
    {
        ?><script> $('#DivApprAllHeadIfFailAtSub').hide();$("#DivApprAllHeadIfFailAtSub").val("");</script><?
    }

    //To Process Edit Mode View For Subject Details...
    if($EsType=='S')
    {
        ?><script>HideShowFunction("EditSubject");</script><?
        $SqlExamSub="select * from ExamSub where EsId='$del_id' limit 1";
        $ResExamSub=fexecute($SqlExamSub);
        $DataExamSub=farray_fetch($ResExamSub);
        extract($DataExamSub);
        //added by pooja 10/12/19
        $ArrEsMedium='"'.implode('","',array_filter(explode("|",$EsMediums))).'"';
        $ArrEsMustPassEsId='"'.implode('","',array_filter(explode("|",$EsMustPassEsId))).'"';
        
        // EsConfig
            $DecodeJsonEsConfig = json_decode($EsConfig);
            $SetDontMarkFail = $DecodeJsonEsConfig[0]->DontMarkFailIfAbsent;
            $SetApprAllHeadIfFailAtSub = $DecodeJsonEsConfig[0]->AppearAllHeadIfFailAtSubject;
            if($SetDontMarkFail==1)
            {
                ?><script> $('#DontMarkFailIfAbsent').prop('checked',true);</script><?
            }
            elseif($SetDontMarkFail==0)
            {
                ?><script> $('#DontMarkFailIfAbsent').prop('checked',false);</script><?
            }
            if($SetApprAllHeadIfFailAtSub==1)
            {
                ?><script> $('#AppearAllHeadIfFailAtSubject').prop('checked',true);</script><?
            }
            elseif($SetApprAllHeadIfFailAtSub==0)
            {
                ?><script> $('#AppearAllHeadIfFailAtSubject').prop('checked',false);</script><?
            }
        // EsConfig

        if(OP_SUB_CODE=="MULTI")
        {
            $EditEsOpCode=$DataExamSub['EsOpCode'];
            $ArrAdmCoType='"'.implode('","',array_filter(explode("|",$EditEsOpCode))).'"';
            ?><script>setTimeout(function(){$("#ArrOpCode").val([<? echo $ArrAdmCoType; ?>])}, 1000);</script><?
        }
        ?>
            <input type="hidden" name="EmId" id="EmId" value="<? echo $EsEmId;?>">
            <input type="hidden" name="sel_branch" id="sel_branch" value="<? echo $EsStrId;?>">
            <script>
                ajax_combo3("ajax_create_subject.php", "#subject", "#CoMediumsId", "", ".body_overlay", "EsMediumSelect", '<?php echo $EsMediums; ?>');
                ajax_combo3("ajax_create_subject.php","#subject","#td_opcode","",".body_overlay","cts_op_code","<? echo $EsOpCode; ?>","#EsOpCode","<? echo $EsOpCode; ?>","1");
                ajax_combo3("ajax_create_subject.php", "#subject", "#td_must_pass", "", ".body_overlay", "MustPassEsId", "<?php echo $del_id.",".$EsMustPassEsId; ?>");

                $("#subject_code").val('<?echo $EsCode;?>');
                $("#EsOmrCode").val('<?echo $EsOmrCode;?>');
                $("#subject_name").val('<?echo $EsName;?>');
                $("#pass_marks").val('<?echo $EsPassMarks;?>');
                $("#tot_marks").val('<?echo $EsMaxMarks;?>');
                $("#DistinctionMks").val('<?echo $EsDistMarks;?>');
                $("#EsCredit").val('<?echo $EsCredit;?>');
                $("#EsAnsLength").val('<?echo $EsAnsLength;?>');
                $("#EsPrint").val('<?echo $EsPrint;?>');
                $("#EsCsSelType").val('<?echo $EsCsSelTypes;?>');
                // $("#EsMediums").val([<? echo $ArrEsMedium; ?>]);
                setTimeout(function(){$("#MustPassEsId").val([<? echo $ArrEsMustPassEsId; ?>])}, 1000);
            </script>
        <?
        if(!empty($EsOmrCode))
        {
            ?>
            <!-- Mamta -->
            <script>$('#EsOmrCode').prop("disabled",false);</script>
            <?
        }
        else
        {?>
            <script>$('#EsOmrCode').prop("disabled",false);</script><?
        }
          
        if($CfEndOfSub=='Y'){ 
           ?><script>$("#EndOfChild").prop('checked', true);</script><? 
        }else{ ?><script>$("#EndOfChild").prop('checked', false);</script><? }
    
        if($CfExmLvl=="C"){
            ?><script>$('#CfExmLvl').prop('checked',true);</script><?
        }
        elseif($CfExmLvl=="U"){
            ?><script>$('#CfExmLvl').prop('checked',false);</script><?
        }
    
        if($CfDontCount=="Y"){
            ?><script>$('#CfDontCount').prop('checked',true);</script><?
        }
        elseif($CfDontCount=="N"){
            ?><script>$('#CfDontCount').prop('checked',false);</script><?
        }

        if($CfCoreSub=="Y"){
            ?><script>$('#CfCoreSub').prop('checked',true);</script><?
        }
        elseif($CfCoreSub=="N"){
            ?><script>$('#CfCoreSub').prop('checked',false);</script><?
        }
        
        if($CfIsExam=="1"){
            ?><script> $('#CfIsExams').prop('checked',true);</script><?
        }
        elseif($CfIsExam=="0"){
            ?><script> $('#CfIsExams').prop('checked',false);</script><?
        }

        if($CfIsReval=="1"){
            ?><script> $('#CfIsRevals').prop('checked',true);</script><?
        }
        elseif($CfIsReval=="0"){
            ?><script> $('#CfIsRevals').prop('checked',false);</script><?
        }

        if($CfIsLms=="1"){
            ?><script> $('#CfIsLmss').prop('checked',true);</script><?
        }
        elseif($CfIsLms=="0"){
            ?><script> $('#CfIsLmss').prop('checked',false);</script><?
        }

        if($EsMustPass=="1"){
            ?><script> $('#EsMustPass').prop('checked',true);</script><?
        }
        elseif($EsMustPass=="0"){
            ?><script> $('#EsMustPass').prop('checked',false);</script><?
        } //added by pooja on 10-12-19

        if($CfIsAns=="1"){
            ?><script> $('#CfIsAnss').prop('checked',true);</script><?
        }
        elseif($CfIsAns=="0"){
            ?><script> $('#CfIsAnss').prop('checked',false);</script><?
        }

        if($EsCsSelType=="1"){
            ?><script> $('#EsCsSelTypes').prop('checked',true);</script><?
        }
        elseif($EsCsSelType=="0"){
            ?><script> $('#EsCsSelTypes').prop('checked',false);</script><?
        }
    }

    //To Process Edit Mode View For Part Details...
    if($EsType=='E')
    {
        ?><script>HideShowFunction("EditPart");</script><?
        $SqlExamSub="select * from ExamSub where EsId='$del_id' limit 1";
        $ResExamSub=fexecute($SqlExamSub);
        $DataExamSub=farray_fetch($ResExamSub);
        extract($DataExamSub);

        // EsConfig
            $DecodeJsonEsConfig = json_decode($EsConfig);
            $SetDontMarkFail = $DecodeJsonEsConfig[0]->DontMarkFailIfAbsent;
            if($SetDontMarkFail==1)
            {
                ?><script> $('#DontMarkFailIfAbsent').prop('checked',true);</script><?
            }
            elseif($SetDontMarkFail==0)
            {
                ?><script> $('#DontMarkFailIfAbsent').prop('checked',false);</script><?
            }
        // EsConfig
        ?>
            <script>
                $("#sel_entry").val('<?echo $EsType;?>');
                $("#sel_part_type").val('<?echo $EsThPr;?>');
                $("#pass_marks").val('<?echo $EsPassMarks;?>');
                $("#tot_marks").val('<?echo $EsMaxMarks;?>');
                $("#EsCredit").val('<?echo $EsCredit;?>');
                $("#EsAnsLength").val('<?echo $EsAnsLength;?>');
                $("#SpanOfEsExclTot").css("display","block");
                $("#DistinctionMks").val('<?echo $EsDistMarks;?>');
            </script>
        <?
        if($CfEndOfSub=='Y'){ 
            ?><script>$("#EndOfChild").prop('checked', true);</script><? 
        }else{ ?><script>$("#EndOfChild").prop('checked', false);</script><? }
       
        if($CfIsExam=="1"){
            ?><script> $('#CfIsExams').prop('checked',true);</script><?
        }
        elseif($CfIsExam=="0"){
            ?><script> $('#CfIsExams').prop('checked',false);</script><?
        }
        
        if($CfIsReval=="1"){
            ?><script> $('#CfIsRevals').prop('checked',true);</script><?
        }
        elseif($CfIsReval=="0"){
            ?><script> $('#CfIsRevals').prop('checked',false);</script><?
        }

        if($CfIsAns=="1"){
            ?><script> $('#CfIsAnss').prop('checked',true);</script><?
        }
        elseif($CfIsAns=="0"){
            ?><script> $('#CfIsAnss').prop('checked',false);</script><?
        }

        if($EsExclTot=="Y"){
            ?><script> $('#EsExclTots').prop('checked',true);</script><?
        }
        elseif($EsExclTot!="Y"){
            ?><script> $('#EsExclTots').prop('checked',false);</script><?
        }
    }

    //To Process Edit Mode View For Head Details...
    if($EsType=='H')
    {
        ?><script>HideShowFunction("EditHead");</script><?
        $SqlExamSub="select * from ExamSub where EsId='$del_id' limit 1";
        $ResExamSub=fexecute($SqlExamSub);
        $DataExamSub=farray_fetch($ResExamSub);
        extract($DataExamSub);
        // EsConfig
            $DecodeJsonEsConfig = json_decode($EsConfig);
            $SetDontMarkFail = $DecodeJsonEsConfig[0]->DontMarkFailIfAbsent;
            if($SetDontMarkFail==1)
            {
                ?><script> $('#DontMarkFailIfAbsent').prop('checked',true);</script><?
            }
            elseif($SetDontMarkFail==0)
            {
                ?><script> $('#DontMarkFailIfAbsent').prop('checked',false);</script><?
            }
        // EsConfig
        //To Get The Part Type...
        $PartEsThPr=get_val("select EsThPr from ExamSub where EsId='$EsParent' and EsType='E' limit 1","EsThPr");
        ?>
            <script>
                $("#sel_entry").val('<?echo $EsType;?>');
                $("#sel_part_type").val('<?echo $PartEsThPr;?>');
                $("#sel_head").val('<?echo $EsThPr;?>');
                $("#CfNoChild").val('<?echo $CfNoChld;?>');
                $("#pass_marks").val('<?echo $EsPassMarks;?>');
                $("#tot_marks").val('<?echo $EsMaxMarks;?>');
                $("#EsCredit").val('<?echo $EsCredit;?>');
                $("#EsAnsLength").val('<?echo $EsAnsLength;?>');
            </script>
        <?
        if($CfEndOfSub=='Y'){ 
            ?><script>$("#EndOfChild").prop('checked', true);</script><? 
        }else{ ?><script>$("#EndOfChild").prop('checked', false);</script><? }
        
        if($CfIsExam=="1"){
            ?><script> $('#CfIsExams').prop('checked',true);</script><?
        }
        elseif($CfIsExam=="0"){
            ?><script> $('#CfIsExams').prop('checked',false);</script><?
        }

        if($CfIsReval=="1"){
            ?><script> $('#CfIsRevals').prop('checked',true);</script><?
        }
        elseif($CfIsReval=="0"){
            ?><script> $('#CfIsRevals').prop('checked',false);</script><?
        }

        if($CfIsAns=="1"){
            ?><script> $('#CfIsAnss').prop('checked',true);</script><?
        }
        elseif($CfIsAns=="0"){
            ?><script> $('#CfIsAnss').prop('checked',false);</script><?
        }
    }

    //To Process Edit Mode View For Paper Details...
    if($EsType=='P')
    {
        ?><script>EnableFunction("EditPaper");</script><?
        $SqlExamSub="select * from ExamSub where EsId='$del_id' limit 1";
        $ResExamSub=fexecute($SqlExamSub);
        $DataExamSub=farray_fetch($ResExamSub);
        extract($DataExamSub);
        // EsConfig
            $DecodeJsonEsConfig = json_decode($EsConfig);
            $SetDontMarkFail = $DecodeJsonEsConfig[0]->DontMarkFailIfAbsent;
            if($SetDontMarkFail==1)
            {
                ?><script> $('#DontMarkFailIfAbsent').prop('checked',true);</script><?
            }
            elseif($SetDontMarkFail==0)
            {
                ?><script> $('#DontMarkFailIfAbsent').prop('checked',false);</script><?
            }
        // EsConfig
        //To Get The Head Type...
        $HeadEsThPr=get_val("select EsThPr from ExamSub where EsId='$EsParent' and EsType='H' limit 1","EsThPr");
        //To Get The Part Type...
        $PartEsId=get_val("select EsParent from ExamSub where EsId='$EsParent' and EsType='H' limit 1","EsParent");
        $PartEsThPr=get_val("select EsThPr from ExamSub where EsId='$PartEsId' and EsType='E' limit 1","EsThPr");
        ?>
            <script>
                $("#sel_entry").val('<?echo $EsType;?>');
                $("#sel_part_type").val('<?echo $PartEsThPr;?>');
                $("#sel_head").val('<?echo $HeadEsThPr;?>');
                ajax_combo3("ajax_create_subject.php","#subject","#td_ppr","",".body_overlay","cts_ppr_edit","","#sel_ppr","<?echo $EsThPr;?>","1");
                $("#subject_code").val('<? echo $EsCode;?>');
                $("#subject_name").val('<?echo $EsName;?>');
                $("#CfNoChild").val('<?echo $CfNoChld;?>');
                $("#pass_marks").val('<?echo $EsPassMarks;?>');
                $("#tot_marks").val('<?echo $EsMaxMarks;?>');
                $("#EndOfChild").prop('checked', false);
                $("#EsCredit").val('<?echo $EsCredit;?>');
                $("#EsAnsLength").val('<?echo $EsAnsLength;?>');
            </script>
        <?
        if($CfEndOfSub=="Y"){
            ?><script>$("#EndOfChild").prop('checked', true);</script><?
        }
        ?><script>HideShowFunction("EditPaper");</script><?

        if($CfIsExam=="1"){
            ?><script> $('#CfIsExams').prop('checked',true);</script><?
        }
        elseif($CfIsExam=="0"){
            ?><script> $('#CfIsExams').prop('checked',false);</script><?
        }

        if($CfIsReval=="1"){
            ?><script> $('#CfIsRevals').prop('checked',true);</script><?
        }
        elseif($CfIsReval=="0"){
            ?><script> $('#CfIsRevals').prop('checked',false);</script><?
        }

        if($CfIsAns=="1"){
            ?><script> $('#CfIsAnss').prop('checked',true);</script><?
        }
        elseif($CfIsAns=="0"){
            ?><script> $('#CfIsAnss').prop('checked',false);</script><?
        }
    }

    //To Process Edit Mode View For Section Details...
    if($EsType=='Sx')
    {
        ?><script>EnableFunction("EditSection");</script><?
        $SqlExamSub="select * from ExamSub where EsId='$del_id' limit 1";
        $ResExamSub=fexecute($SqlExamSub);
        $DataExamSub=farray_fetch($ResExamSub);
        extract($DataExamSub);
        // EsConfig
            $DecodeJsonEsConfig = json_decode($EsConfig);
            $SetDontMarkFail = $DecodeJsonEsConfig[0]->DontMarkFailIfAbsent;
            if($SetDontMarkFail==1)
            {
                ?><script> $('#DontMarkFailIfAbsent').prop('checked',true);</script><?
            }
            elseif($SetDontMarkFail==0)
            {
                ?><script> $('#DontMarkFailIfAbsent').prop('checked',false);</script><?
            }
        // EsConfig
        //To Get The Paper Type...
        $PaperEsThPr=get_val("select EsThPr from ExamSub where EsId='$EsParent' and EsType='P' limit 1","EsThPr");
        //To Get The Head Type...
        $HeadEsId=get_val("select EsParent from ExamSub where EsId='$EsParent' and EsType='P' limit 1","EsParent");
        $HeadEsThPr=get_val("select EsThPr from ExamSub where EsId='$HeadEsId' and EsType='H' limit 1","EsThPr");
        //To Get The Part Type...
        $PartEsId=get_val("select EsParent from ExamSub where EsId='$HeadEsId' and EsType='H' limit 1","EsParent");
        $PartEsThPr=get_val("select EsThPr from ExamSub where EsId='$PartEsId' and EsType='E' limit 1","EsThPr");
        ?>
            <script>
                $(".body_overlay").show();
                $("#sel_entry").val('<?echo $EsType;?>');
                $("#sel_part_type").val('<?echo $PartEsThPr;?>');
                $("#sel_head").val('<?echo $HeadEsThPr;?>');
                
                setTimeout('ajax_combo3("ajax_create_subject.php","#subject","#td_ppr","","","cts_ppr_edit","","#sel_ppr","<?echo $PaperEsThPr;?>","");', 250);
                
                setTimeout('ajax_combo3("ajax_create_subject.php","#subject","#td_section","",".body_overlay","cts_section_edit","","#sel_section","<?echo $EsThPr;?>","1");', 1500);

                $("#subject_code").val('<?echo $EsCode;?>');
                $("#subject_name").val('<?echo $EsName;?>');
                $("#CfNoChild").val('<?echo $CfNoChld;?>');
                $("#pass_marks").val('<?echo $EsPassMarks;?>');
                $("#tot_marks").val('<?echo $EsMaxMarks;?>');
                $("#EsCredit").val('<?echo $EsCredit;?>');
                $("#EsAnsLength").val('<?echo $EsAnsLength;?>');
                $("#EndOfChild").prop('checked', false);

                setTimeout('HideShowFunction("EditSection");', 1900);
            </script>
        <?
        if($CfEndOfSub=="Y"){
            ?><script>$("#EndOfChild").prop('checked', true);</script><?
        }

        if($CfIsExam=="1"){
            ?><script> $('#CfIsExams').prop('checked',true);</script><?
        }
        elseif($CfIsExam=="0"){
            ?><script> $('#CfIsExams').prop('checked',false);</script><?
        }

        if($CfIsReval=="1"){
            ?><script> $('#CfIsRevals').prop('checked',true);</script><?
        }
        elseif($CfIsReval=="0"){
            ?><script> $('#CfIsRevals').prop('checked',false);</script><?
        }

        if($CfIsAns=="1"){
            ?><script> $('#CfIsAnss').prop('checked',true);</script><?
        }
        elseif($CfIsAns=="0"){
            ?><script> $('#CfIsAnss').prop('checked',false);</script><?
        }
    }

    //To Process Edit Mode View For SubSection Details...
    if($EsType=='Sbx')
    {
        ?><script>EnableFunction("EditSubSection");</script><?
        $SqlExamSub="select * from ExamSub where EsId='$del_id' limit 1";
        $ResExamSub=fexecute($SqlExamSub);
        $DataExamSub=farray_fetch($ResExamSub);
        extract($DataExamSub);
        // EsConfig
            $DecodeJsonEsConfig = json_decode($EsConfig);
            $SetDontMarkFail = $DecodeJsonEsConfig[0]->DontMarkFailIfAbsent;
            
            if($SetDontMarkFail==1)
            {
                ?><script> $('#DontMarkFailIfAbsent').prop('checked',true);</script><?
            }
            elseif($SetDontMarkFail==0)
            {
                ?><script> $('#DontMarkFailIfAbsent').prop('checked',false);</script><?
            }
        // EsConfig
        //To Get The Section Type...
        $SectionEsThPr=get_val("select EsThPr from ExamSub where EsId='$EsParent' and EsType='Sx' limit 1","EsThPr");

        //To Get The Paper Type...
        $PaperEsId=get_val("select EsParent from ExamSub where EsId='$EsParent' and EsType='Sx' limit 1","EsParent");
        $PaperEsThPr=get_val("select EsThPr from ExamSub where EsId='$PaperEsId' and EsType='P' limit 1","EsThPr");
        //To Get The Head Type...
        $HeadEsId=get_val("select EsParent from ExamSub where EsId='$PaperEsId' and EsType='P' limit 1","EsParent");
        $HeadEsThPr=get_val("select EsThPr from ExamSub where EsId='$HeadEsId' and EsType='H' limit 1","EsThPr");
        //To Get The Part Type...
        $PartEsId=get_val("select EsParent from ExamSub where EsId='$HeadEsId' and EsType='H' limit 1","EsParent");
        $PartEsThPr=get_val("select EsThPr from ExamSub where EsId='$PartEsId' and EsType='E' limit 1","EsThPr");
        ?>
            <script>
                $(".body_overlay").show();
                $("#sel_entry").val('<?echo $EsType;?>');
                $("#sel_part_type").val('<?echo $PartEsThPr;?>');
                $("#sel_head").val('<?echo $HeadEsThPr;?>');
                
                setTimeout('ajax_combo3("ajax_create_subject.php","#subject","#td_ppr","","","cts_ppr_edit","","#sel_ppr","<?echo $PaperEsThPr;?>","");', 250);
                
                setTimeout('ajax_combo3("ajax_create_subject.php","#subject","#td_section","","","cts_section_edit","","#sel_section","<?echo $SectionEsThPr;?>","");', 2000);

                setTimeout('ajax_combo3("ajax_create_subject.php","#subject","#td_subsection","",".body_overlay","cts_subsection_edit","","#sel_sub_sect","<?echo $EsThPr;?>","1");', 3500);

                $("#subject_code").val('<?echo $EsCode;?>');
                $("#subject_name").val('<?echo $EsName;?>');
                $("#CfNoChild").val('<?echo $CfNoChld;?>');
                $("#pass_marks").val('<?echo $EsPassMarks;?>');
                $("#tot_marks").val('<?echo $EsMaxMarks;?>');
                $("#EsCredit").val('<?echo $EsCredit;?>');
                $("#EsAnsLength").val('<?echo $EsAnsLength;?>');
                $("#EndOfChild").prop('checked', false);

                setTimeout('HideShowFunction("EditSubSection");', 5000);
            </script>
        <?
        if($CfEndOfSub=="Y"){
            ?><script>$("#EndOfChild").prop('checked', true);</script><?
        }
        if($CfIsExam=="1"){
            ?><script> $('#CfIsExams').prop('checked',true);</script><?
        }
        elseif($CfIsExam=="0"){
            ?><script> $('#CfIsExams').prop('checked',false);</script><?
        }

        if($CfIsReval=="1"){
            ?><script> $('#CfIsRevals').prop('checked',true);</script><?
        }
        elseif($CfIsReval=="0"){
            ?><script> $('#CfIsRevals').prop('checked',false);</script><?
        }

        if($CfIsAns=="1"){
            ?><script> $('#CfIsAnss').prop('checked',true);</script><?
        }
        elseif($CfIsAns=="0"){
            ?><script> $('#CfIsAnss').prop('checked',false);</script><?
        }
    }

    //code to enable remedial exam flag checkbox
    $RemedialExam = $DecodeJsonEsConfig[0]->RemedialExam;
    ?><script> $('#SpanOfRemedialExm').hide(); </script><?
    if($EsType==$RemedialLevel and $IsRemedial==1){
        ?><script> $('#SpanOfRemedialExm').show(); </script><?
    }

    if($RemedialExam=="1"){
        ?><script> setTimeout($('#RemedialExam').prop('checked',true),200);</script><?
    }
    elseif($RemedialExam!="1"){
        ?><script> setTimeout($('#RemedialExam').prop('checked',false),200);</script><?
    }
}

if($spcl_value=="UpdateSubjectMaster")
{
    // echo "<pre>"; print_r($_POST);
    $EsType=get_val("select EsType from ExamSub where EsId='$del_id' limit 1","EsType");

    // EsConfig Json Validation
        // Array of EsConfig Html elements
        $CheckEsConfig = ['DontMarkFailIfAbsent'];

        if ($EsType == 'S') 
        {
            array_push($CheckEsConfig,'AppearAllHeadIfFailAtSubject');
        }
        array_push($CheckEsConfig,'RemedialExam');
        $ArrOfTrueFalseValues = array();
        foreach ($CheckEsConfig as $IndexEsCon => $EsConfigHtmlEle) 
        {
            if (isset($$EsConfigHtmlEle) AND !empty($$EsConfigHtmlEle)) 
            {
                $SetTrueFalse = 1;
                $ArrOfTrueFalseValues[$EsConfigHtmlEle] = $SetTrueFalse;
            }
            else
            {
                $SetTrueFalse = 0;
                $ArrOfTrueFalseValues[$EsConfigHtmlEle] = $SetTrueFalse;
            }
        }
        $ArrEsConfig[] = $ArrOfTrueFalseValues;
        $JsonEsConfig = json_encode($ArrEsConfig);
        $CondiEsConfig = " , EsConfig = '$JsonEsConfig'";
    // EsConfig Json Validation end

    //To Update Subject Details (Edit Mode)...
    if($EsType=='S')
    {
        $subject_name=trim($subject_name);
    	$subject_name = mysqli_real_escape_string($conn, $subject_name);

        //Validation For Blank Fields...
        $ArrayHtmlEle=['subject_name','pass_marks','tot_marks','DistinctionMks','EsPrint']; //'subject_code',
        $ArrayErrMsg=['Enter Subject Name','Enter Passing Marks','Enter Total Marks','Enter Distinction Marks','Enter Print Sequence']; //'Enter Subject Code',
        //Function For Validation Of Blank Fields...
        CheckBlank($ArrayHtmlEle,$ArrayErrMsg);

        if(PARAM_CONFIG_MODE=='BATU')
		{
			$CheckDupEsCode=get_val("select EsId from ExamSub where EsCode='$subject_code' and EsEmId IN (select EmId from Exams where CfBrId=$sel_branch and EntryStat=1) and EntryStat='1' and EsId!='$del_id' limit 1","EsId");
			if($CheckDupEsCode!='')
			{
				$msg="Within Same Branch Subject Code Shuld Be Unique...!";
				new_alert('fa fa-warning', 'WARNING', $msg, 'Red', 'close','');
				exit();
			}
		}
		elseif(PARAM_CONFIG_MODE!='KKSU' and PARAM_CONFIG_MODE!='KKSU-ODL')
		{
			$CheckDupEsCode=get_val("select EsId from ExamSub where EsCode='$subject_code' and EntryStat='1' and EsId!='$del_id' limit 1","EsId");
			if($CheckDupEsCode!='')
			{
				$msg="Subject Code Shuld Be Unique...!";
				new_alert('fa fa-warning', 'WARNING', $msg, 'Red', 'close','');
				exit();
			}
		}

        //Validation For Passing Marks Less Than Total Marks...
        if($tot_marks<$pass_marks)
        {
            ?><script>
                $("#pass_marks").val(''); $("#tot_marks").val('');$("#pass_marks").focus();
            </script><?
            new_alert('fa fa-warning', 'WARNING', 'Passing Marks Should Always Be Less Than Total Marks...!', 'Red', 'close');
            exit();
        }
        
         //Validation For Distinction Marks Less Than Total Marks...
         if($tot_marks<$DistinctionMks)
         {
             ?><script>
                 $("#pass_marks").val(''); $("#tot_marks").val('');$("#pass_marks").focus();
             </script><?
             new_alert('fa fa-warning', 'WARNING', 'Distinction Marks Should Always Be Less Than Total Marks...!', 'Red', 'close');
             exit();
         }

        //Validation For Subject Total Marks Greater Than Sum Of Child's(Part) Total Marks...
        $PartTotalMarks=get_val("select sum(EsMaxMarks) as EsMaxMarks from ExamSub where EsParent ='$del_id' and EsType='E' and EntryStat='1'","EsMaxMarks");
        if($tot_marks<$PartTotalMarks)
        {
            ?><script>
                $("#tot_marks").val('');$("#tot_marks").focus();
            </script><?
            new_alert('fa fa-warning', 'WARNING', 'Total Marks Should Always Be Greater Than Or Equal To Sum Of Child Total Marks...!', 'Red', 'close');
            exit();
        }

        //Update Query For Subject Details (Edit Mode)...
       // $EsCode=get_val("select EsCode from ExamSub where EsId='$del_id' limit 1","EsCode");
        $sqlExamSub="select EsCode,EsOmrCode, EsEmId from ExamSub where EsId='$del_id' limit 1";
        $ResExamSub=fexecute($sqlExamSub);
        $DataExamSub=farray_fetch($ResExamSub);
        $EsCode=$DataExamSub['EsCode'];
        $DbEsOmrCode=$DataExamSub['EsOmrCode'];
        $EsEmId=$DataExamSub['EsEmId'];
       // $EsPrint=$DataExamSub['EsPrint'];
        $CondiOMR='';
        if(empty($DbEsOmrCode))
        {
            $CondiOMR=" ,EsOmrCode='$EsOmrCode'";
        }
        if($CfExmLvl!="C"){$CfExmLvl='U';}
        if($CfDontCount!="Y"){$CfDontCount='N';}
        if($CfCoreSub!="Y"){$CfCoreSub='N';}
        if($EsMustPass!="1"){$EsMustPass='0';}
        if($EndOfChild==''){ $EndOfChild='N';}
        if($EsCsSelTypes==''){ $EsCsSelTypes='0';}

        if(OP_SUB_CODE=="SINGLE")
        {
            if($EsOpCode!='')
            { 
                $Cond="EsOpCode='$EsOpCode', ";
            }
        }
        elseif(OP_SUB_CODE=="MULTI" and sizeof($ArrOpCode)!=0)
        {
            $EsOpCode="|".implode("|",array_filter($ArrOpCode))."|";
            if($EsOpCode=='||'){$EsOpCode='';}
            $Cond="EsOpCode='$EsOpCode', ";
        }
        $ImplodeEsMediums="|". implode("|",$EsMediums)."|";

        //validation for duplicate print sequence  done by pooja 11-6-20
       $CheckDupEsPrntSq=get_val("select EsId from ExamSub where EsId!='$del_id' and EsEmId='$EsEmId' and EsPrint='$EsPrint' and EntryStat='1' limit 1","EsId");
        if($CheckDupEsPrntSq!='')
        {
            ?><script>
                $("#EsPrint").val('');$("#EsPrint").focus();
            </script><?
            new_alert('fa fa-warning', 'WARNING', 'Print Sequence Should Be Unique...!', 'Red', 'close');
            exit();
        }
        else
        {
            $EsCredit=$_POST['EsCredit'];
            if(sizeof($ArrMustPassEsId)!=0)
            {
                $EsMustPassEsId="|". implode("|",$ArrMustPassEsId)."|";
            }


            // Mamta To update EsOmrCode in MGM
            $upCondi = ", EsOmrCode='$EsOmrCode'";
            $UpdExamSub1="update ExamSub set $Cond EsName='$subject_name', CfIsAns='$CfIsAnss', EsPassMarks='$pass_marks', EsMaxMarks='$tot_marks', CfExmLvl='$CfExmLvl', CfDontCount='$CfDontCount', CfCoreSub='$CfCoreSub', CfEndOfSub='$EndOfChild', CfIsExam='$CfIsExams', CfIsReval='$CfIsRevals', EsPrint='$EsPrint', CfIsLms='$CfIsLmss' $CondiOMR ,EsDistMarks='$DistinctionMks', EsMustPass='$EsMustPass' , EsMediums='$ImplodeEsMediums', EsPSubId='$del_id', EsCsSelType='$EsCsSelTypes', EsCredit='$EsCredit', EsMustPassEsId='$EsMustPassEsId', EsAnsLength='$EsAnsLength', EsCode='$subject_code', EntryTime='$CurrentTime' $upCondi $CondiEsConfig where EsId='$del_id' limit 1"; 
            $ResExamSub1=fexecute($UpdExamSub1);
            
            ?><script>
                $("#subject_code").prop('disabled',false);
                $("#EsOmrCode").prop('disabled',false);
            </script><?
            if($ResExamSub1)
            {
                new_alert('fa fa-check', 'Success', 'Subject Details Updated Succsessfully...!', 'Green', 'close','','','','');
            }
            else
            {
                new_alert('fa fa-warning', 'Warning', 'Unable To Update Subject Details...!', 'Red', 'close','','','','');
            }
        }
    }

    //To Update Part Details (Edit Mode)...
    if($EsType=='E')
    {
        //Validation For Blank Fields...
        $ArrayHtmlEle=['pass_marks','tot_marks'];
        $ArrayErrMsg=['Enter Passing Marks','Enter Total Marks'];
        //Function For Validation Of Blank Fields...
        CheckBlank($ArrayHtmlEle,$ArrayErrMsg);

        //Validation For Passing Marks Less Than Total Marks...
        if($tot_marks<$pass_marks)
        {
            ?><script>
                $("#pass_marks").val(''); $("#tot_marks").val('');$("#pass_marks").focus();
            </script><?
            new_alert('fa fa-warning', 'WARNING', 'Passing Marks Should Always Be Less Than Total Marks...!', 'Red', 'close');
            exit();
        }

        $SqlExamSub1="select * from ExamSub where EsId='$del_id' limit 1";
        $ResExamSub1=fexecute($SqlExamSub1);
        $DataExamSub1=farray_fetch($ResExamSub1);
        extract($DataExamSub1);
        
        //Validation For, Total Marks Of All Part Entries Should Be Less Than Parent Subject's Total Marks...
        $PartTotalMarks=get_val("select sum(EsMaxMarks) as EsMaxMarks from ExamSub where EsParent='$EsParent' and EsType='E' and EsId!='$del_id' and EntryStat='1' limit 1","EsMaxMarks");
        $PartTotalMarks=$PartTotalMarks+$tot_marks;
        $SubjectTotalMrk=get_val("select EsMaxMarks from ExamSub where EsId='$EsParent' and EsType='S' limit 1","EsMaxMarks");
        if($SubjectTotalMrk<$PartTotalMarks)
        {
            ?><script>
                $("#tot_marks").val('');$("#tot_marks").focus();
            </script><?
            new_alert('fa fa-warning', 'WARNING', 'Sum Of All Parts Total Marks Should Be Less Than Subject Total Marks...!', 'Red', 'close');
            exit();
        }

        //Validation For Part Total Marks Greater Than Sum Of Child's(Head) Total Marks...
        $HeadTotalMarks=get_val("select sum(EsMaxMarks) as EsMaxMarks from ExamSub where EsParent ='$del_id' and EsType='H' and EntryStat='1'","EsMaxMarks");
        if($tot_marks<$HeadTotalMarks)
        {
            ?><script>
                $("#tot_marks").val('');$("#tot_marks").focus();
            </script><?
            new_alert('fa fa-warning', 'WARNING', 'Total Marks Should Always Be Greater Than Or Equal To Sum Of Child Total Marks...!', 'Red', 'close');
            exit();
        }

        if($EndOfChild==''){ $EndOfChild='N';}

        //Update Query For Part Details (Edit Mode)...
        $EsCredit=$_POST['EsCredit'];
        $UpdExamSub1="update ExamSub set EsPassMarks='$pass_marks', CfIsAns='$CfIsAnss', EsMaxMarks='$tot_marks', CfEndOfSub='$EndOfChild', CfIsExam='$CfIsExams', CfIsReval='$CfIsRevals', EsExclTot='$EsExclTots', EsCredit='$EsCredit', EsAnsLength='$EsAnsLength', EsDistMarks='$DistinctionMks' $CondiEsConfig where EsId='$del_id' limit 1";
        $ResExamSub1=fexecute($UpdExamSub1);
        if($ResExamSub1)
        {
            new_alert('fa fa-check', 'Success', 'Part Details Updated Succsessfully...!', 'Green', 'close','','','','');
        }
        else
        {
            new_alert('fa fa-warning', 'Warning', 'Unable To Update Part Details...!', 'Red', 'close','','','','');
        }
    }

    //To Update Head Details (Edit Mode)...
    if($EsType=='H')
    {
        //Validation For Blank Fields...
        $ArrayHtmlEle=['sel_head','CfNoChild','pass_marks','tot_marks'];
        $ArrayErrMsg=['select Head Type','Enter No. of Papers','Enter Passing Marks','Enter Total Marks'];
        //Function For Validation Of Blank Fields...
        CheckBlank($ArrayHtmlEle,$ArrayErrMsg);
        
        //Validation For No. of Paper Not Equal to 1...
        if($CfNoChild=="1")
        {
            ?><script>
                $("#CfNoChild").val(''); $("#CfNoChild").focus();
            </script><?
            new_alert('fa fa-warning', 'WARNING', 'Please Enter Valid No. of Papers...!', 'Red', 'close');
            exit();
        }
        
        //Validation For No. of Papers...
        $NoOfPapers=get_val("select count(EsId) as Count from ExamSub where EsParent='$del_id'","Count");
        if($CfNoChild<$NoOfPapers and $CfNoChild!='0')
        {
            ?><script>
                $("#CfNoChild").val(''); $("#CfNoChild").focus();
            </script><?
            new_alert('fa fa-warning', 'WARNING', 'Delete Dependant Child Papers To Decrease The No. of Papers...!', 'Red', 'close');
            exit(); 
        }

        //Validation For Passing Marks Less Than Total Marks...
        if($tot_marks<$pass_marks)
        {
            ?><script>
                $("#pass_marks").val(''); $("#tot_marks").val('');$("#pass_marks").focus();
            </script><?
            new_alert('fa fa-warning', 'WARNING', 'Passing Marks Should Always Be Less Than Total Marks...!', 'Red', 'close');
            exit();
        }


        $SqlExamSub1="select * from ExamSub where EsId='$del_id' limit 1";
        $ResExamSub1=fexecute($SqlExamSub1);
        $DataExamSub1=farray_fetch($ResExamSub1);
        extract($DataExamSub1);
       
        $EsHeadExist=get_val("select EsThPr from ExamSub where EsId!='$del_id' and EsType='H' and EsParent='$EsParent' and EsThPr='$sel_head' and EntryStat='1'  limit 1","EsThPr");
        if(!empty($EsHeadExist))
        {
            ?><script>
                $("#CfNoChild").val('');  $("#pass_marks").val('');  $("#tot_marks").val('');  $("#EsCredit").val(''); 
            </script><?
            new_alert('fa fa-warning', 'WARNING', 'Selected head type is already exist...!', 'Red', 'close',$location, $btn2, $location2,'sel_head','sel_head', $action); exit();
        }

        //Validation For, Total Marks Of All Head Entries Should Be Less Than Parent Part's Total Marks...
        $HeadTotalMarks=get_val("select sum(EsMaxMarks) as EsMaxMarks from ExamSub where EsParent='$EsParent' and EsType='H' and EsId!='$del_id' and EntryStat='1' limit 1","EsMaxMarks");
        $HeadTotalMarks=$HeadTotalMarks+$tot_marks;
        $PartTotalMrk=get_val("select EsMaxMarks from ExamSub where EsId='$EsParent' and EsType='E' limit 1","EsMaxMarks");
        if($PartTotalMrk<$HeadTotalMarks)
        {
            ?><script>
                $("#tot_marks").val('');$("#tot_marks").focus();
            </script><?
            new_alert('fa fa-warning', 'WARNING', 'Sum Of All Heads Total Marks Should Be Less Than Part Total Marks...!', 'Red', 'close');
            exit();
        }

        //Validation For Head Total Marks Greater Than Sum Of Child's(Paper) Total Marks...
        $PaperTotalMarks=get_val("select sum(EsMaxMarks) as EsMaxMarks from ExamSub where EsParent ='$del_id' and EsType='P' and EntryStat='1'","EsMaxMarks");
        if($tot_marks<$PaperTotalMarks)
        {
            ?><script>
                $("#tot_marks").val('');$("#tot_marks").focus();
            </script><?
            new_alert('fa fa-warning', 'WARNING', 'Total Marks Should Always Be Greater Than Or Equal To Sum Of Child Total Marks...!', 'Red', 'close');
            exit();
        }

        if($EndOfChild==''){ $EndOfChild='N';}

        //Update Query For Head Details (Edit Mode)...
        $EsCredit=$_POST['EsCredit'];
        $UpdExamSub1="update ExamSub set CfNoChld='$CfNoChild', CfIsAns='$CfIsAnss', EsPassMarks='$pass_marks', EsMaxMarks='$tot_marks', CfEndOfSub='$EndOfChild', CfIsExam='$CfIsExams', CfIsReval='$CfIsRevals', EsCredit='$EsCredit', EsAnsLength='$EsAnsLength',EsThPr='$sel_head' $CondiEsConfig where EsId='$del_id' limit 1";
        $ResExamSub1=fexecute($UpdExamSub1);
        if($ResExamSub1)
        {
            $Module="EditHead";
            $TrackString=array("Table"=>"ExamSub","CfNoChld"=>$CfNoChld,"CfIsAns"=>$CfIsAnss,"EsPassMarks"=>$pass_marks,"EsMaxMarks"=>$tot_marks,"CfEndOfSub"=>$EndOfChild,"CfIsExam"=>$CfIsExams,"CfIsReval"=>$CfIsRevals,"EsCredit"=>$EsCredit,"EsAnsLength"=>$EsAnsLength,"EsThPr"=>$sel_head,"Reportorder"=>$Reportorder);
		    $JsonTrackString=json_encode($TrackString);	
		    CreateErrorLog($LogFileName,$Module,$TrackString);
            new_alert('fa fa-check', 'Success', 'Head Details Updated Succsessfully...!', 'Green', 'close','','','','');
        }
        else
        {
            new_alert('fa fa-warning', 'Warning', 'Unable To Update Head Details...!', 'Red', 'close','','','','');
        }
    }

    //To Update Paper Details (Edit Mode)...
    if($EsType=='P')
    {
        //Validation For Blank Fields...
        $ArrayHtmlEle=['CfNoChild','pass_marks','tot_marks']; //'subject_code','subject_name',
        $ArrayErrMsg=['Enter No. of Sections','Enter Passing Marks','Enter Total Marks']; //'Enter Paper Code','Enter Paper Name',
        //Function For Validation Of Blank Fields...
        CheckBlank($ArrayHtmlEle,$ArrayErrMsg);
        
        //Validation For No. of Sections Not Equal to 1...
        if($CfNoChild=="1")
        {
            ?><script>
                $("#CfNoChild").val(''); $("#CfNoChild").focus();
            </script><?
            new_alert('fa fa-warning', 'WARNING', 'Please Enter Valid No. of Sections...!', 'Red', 'close');
            exit();
        }
        
        //Validation For No. of Sections...
        $NoOfSections=get_val("select count(EsId) as Count from ExamSub where EsParent='$del_id'","Count");
        if($CfNoChild<$NoOfSections)
        {
            ?><script>
                $("#CfNoChild").val(''); $("#CfNoChild").focus();
            </script><?
            new_alert('fa fa-warning', 'WARNING', 'Delete Dependant Child Section To Decrease The No. of Sections...!', 'Red', 'close');
            exit(); 
        }

        //Validation For Passing Marks Less Than Total Marks...
        if($tot_marks<$pass_marks)
        {
            ?><script>
                $("#pass_marks").val(''); $("#tot_marks").val('');$("#pass_marks").focus();
            </script><?
            new_alert('fa fa-warning', 'WARNING', 'Passing Marks Should Always Be Less Than Total Marks...!', 'Red', 'close');
            exit();
        }

        $SqlExamSub1="select * from ExamSub where EsId='$del_id' limit 1";
        $ResExamSub1=fexecute($SqlExamSub1);
        $DataExamSub1=farray_fetch($ResExamSub1);
        extract($DataExamSub1);
        
        //Validation For, Total Marks Of All Paper Entries Should Be Less Than Parent Head's Total Marks...
        $PaperTotalMarks=get_val("select sum(EsMaxMarks) as EsMaxMarks from ExamSub where EsParent='$EsParent' and EsType='P' and EsId!='$del_id' limit 1","EsMaxMarks");
        $PaperTotalMarks=$PaperTotalMarks+$tot_marks;
        $HeadTotalMrk=get_val("select EsMaxMarks from ExamSub where EsId='$EsParent' and EsType='H' limit 1","EsMaxMarks");
        if($HeadTotalMrk<$PaperTotalMarks)
        {
            ?><script>
                $("#tot_marks").val('');$("#tot_marks").focus();
            </script><?
            new_alert('fa fa-warning', 'WARNING', 'Sum Of All Paper Total Marks Should Be Less Than Head Total Marks...!', 'Red', 'close');
            exit();
        }

        //Validation For Paper Total Marks Greater Than Sum Of Child's(Section) Total Marks...
        $SectionTotalMarks=get_val("select sum(EsMaxMarks) as EsMaxMarks from ExamSub where EsParent ='$del_id' and EsType='Sx' and EntryStat='1'","EsMaxMarks");
        if($tot_marks<$SectionTotalMarks)
        {
            ?><script>
                $("#tot_marks").val('');$("#tot_marks").focus();
            </script><?
            new_alert('fa fa-warning', 'WARNING', 'Total Marks Should Always Be Greater Than Or Equal To Sum Of Child Total Marks...!', 'Red', 'close');
            exit();
        }
        $CfEndOfSub="N";
        if($EndOfChild=="Y")
        {
            $CfEndOfSub="Y";
        }

        //Update Query For Paper Details (Edit Mode)...
        $EsCredit=$_POST['EsCredit'];
        $UpdExamSub1="update ExamSub set EsName='$subject_name', CfNoChld='$CfNoChild', CfIsAns='$CfIsAnss', EsPassMarks='$pass_marks', EsMaxMarks='$tot_marks', CfEndOfSub='$CfEndOfSub', CfIsExam='$CfIsExams', CfIsReval='$CfIsRevals', EsCredit='$EsCredit', EsAnsLength='$EsAnsLength' $CondiEsConfig where EsId='$del_id' limit 1"; //EsCode='$subject_code', EsName='$subject_name', 
        $ResExamSub1=fexecute($UpdExamSub1);
        if($ResExamSub1)
        {
            new_alert('fa fa-check', 'Success', 'Paper Details Updated Succsessfully...!', 'Green', 'close','','','','');
        }
        else
        {
            new_alert('fa fa-warning', 'Warning', 'Unable To Update Paper Details...!', 'Red', 'close','','','','');
        }
    }

    //To Update Section Details (Edit Mode)...
    if($EsType=='Sx')
    {
        //Validation For Blank Fields...
        $ArrayHtmlEle=['subject_name','CfNoChild','pass_marks','tot_marks']; //'subject_code','subject_name',
        $ArrayErrMsg=['Enter Section Name','Enter No. of Sub Sections','Enter Passing Marks','Enter Total Marks']; //'Enter Section Code','Enter Section Name',
        //Function For Validation Of Blank Fields...
        CheckBlank($ArrayHtmlEle,$ArrayErrMsg);

        //Validation For No. of Sub Sections Not Equal to 1...
        if($CfNoChild=="1")
        {
            ?><script>
                $("#CfNoChild").val(''); $("#CfNoChild").focus();
            </script><?
            new_alert('fa fa-warning', 'WARNING', 'Please Enter Valid No. of Sub Sections...!', 'Red', 'close');
            exit();
        }
        
        //Validation For No. of Sub Sections...
        $NoOfSubSections=get_val("select count(EsId) as Count from ExamSub where EsParent='$del_id'","Count");
        if($CfNoChild<$NoOfSubSections)
        {
            ?><script>
                $("#CfNoChild").val(''); $("#CfNoChild").focus();
            </script><?
            new_alert('fa fa-warning', 'WARNING', 'Delete Dependant Child Sub Section To Decrease The No. of Sub Sections...!', 'Red', 'close');
            exit(); 
        }

        //Validation For Passing Marks Less Than Total Marks...
        if($tot_marks<$pass_marks)
        {
            ?><script>
                $("#pass_marks").val(''); $("#tot_marks").val('');$("#pass_marks").focus();
            </script><?
            new_alert('fa fa-warning', 'WARNING', 'Passing Marks Should Always Be Less Than Total Marks...!', 'Red', 'close');
            exit();
        }

        $SqlExamSub1="select * from ExamSub where EsId='$del_id' limit 1";
        $ResExamSub1=fexecute($SqlExamSub1);
        $DataExamSub1=farray_fetch($ResExamSub1);
        extract($DataExamSub1);
        
        //Validation For, Total Marks Of All Section Entries Should Be Less Than Parent Paper's Total Marks...
        $SectionTotalMarks=get_val("select sum(EsMaxMarks) as EsMaxMarks from ExamSub where EsParent='$EsParent' and EsType='Sx' and EsId!='$del_id' limit 1","EsMaxMarks");
        $SectionTotalMarks=$SectionTotalMarks+$tot_marks;
        $PaperTotalMrk=get_val("select EsMaxMarks from ExamSub where EsId='$EsParent' and EsType='P' limit 1","EsMaxMarks");
        if($PaperTotalMrk<$SectionTotalMarks)
        {
            ?><script>
                $("#tot_marks").val('');$("#tot_marks").focus();
            </script><?
            new_alert('fa fa-warning', 'WARNING', 'Sum Of All Section Total Marks Should Be Less Than Paper Total Marks...!', 'Red', 'close');
            exit();
        }

        //Validation For Section Total Marks Greater Than Sum Of Child's(Sub Section) Total Marks...
        $SubSectionTotalMarks=get_val("select sum(EsMaxMarks) as EsMaxMarks from ExamSub where EsParent ='$del_id' and EsType='Sbx' and EntryStat='1'","EsMaxMarks");
        if($tot_marks<$SubSectionTotalMarks)
        {
            ?><script>
                $("#tot_marks").val('');$("#tot_marks").focus();
            </script><?
            new_alert('fa fa-warning', 'WARNING', 'Total Marks Should Always Be Greater Than Or Equal To Sum Of Child Total Marks...!', 'Red', 'close');
            exit();
        }
        
        $CfEndOfSub="N";
        if($EndOfChild=="Y")
        {
            $CfEndOfSub="Y";
        }
        $subject_name=trim($subject_name);
    	$subject_name = mysqli_real_escape_string($conn, $subject_name);
        //Update Query For Section Details (Edit Mode)...
        $EsCredit=$_POST['EsCredit'];
        $UpdExamSub1="update ExamSub set EsName='$subject_name', CfIsAns='$CfIsAnss', CfNoChld='$CfNoChild', EsPassMarks='$pass_marks', EsMaxMarks='$tot_marks', CfEndOfSub='$CfEndOfSub', CfIsExam='$CfIsExams', CfIsReval='$CfIsRevals', EsCredit='$EsCredit', EsAnsLength='$EsAnsLength' $CondiEsConfig where EsId='$del_id' limit 1"; //EsCode='$subject_code', EsName='$subject_name', 
        $ResExamSub1=fexecute($UpdExamSub1);
        if($ResExamSub1)
        {
            new_alert('fa fa-check', 'Success', 'Section Details Updated Succsessfully...!', 'Green', 'close','','','','');
        }
        else
        {
            new_alert('fa fa-warning', 'Warning', 'Unable To Update Section Details...!', 'Red', 'close','','','','');
        }
    }

    //To Update Section Details (Edit Mode)...
    if($EsType=='Sbx')
    {
        //Validation For Blank Fields...
        $ArrayHtmlEle=['subject_name','pass_marks','tot_marks']; //'subject_code','subject_name',
        $ArrayErrMsg=['Enter Sub Section Name','Enter Passing Marks','Enter Total Marks']; //'Enter Sub Section Code','Enter Sub Section Name',
        //Function For Validation Of Blank Fields...
        CheckBlank($ArrayHtmlEle,$ArrayErrMsg);

        //Validation For Passing Marks Less Than Total Marks...
        if($tot_marks<$pass_marks)
        {
            ?><script>
                $("#pass_marks").val(''); $("#tot_marks").val('');$("#pass_marks").focus();
            </script><?
            new_alert('fa fa-warning', 'WARNING', 'Passing Marks Should Always Be Less Than Total Marks...!', 'Red', 'close');
            exit();
        }

        $SqlExamSub1="select * from ExamSub where EsId='$del_id' limit 1";
        $ResExamSub1=fexecute($SqlExamSub1);
        $DataExamSub1=farray_fetch($ResExamSub1);
        extract($DataExamSub1);
        
        //Validation For, Total Marks Of All Sub Section Entries Should Be Less Than Parent Section's Total Marks...
        $SubSectionTotalMarks=get_val("select sum(EsMaxMarks) as EsMaxMarks from ExamSub where EsParent='$EsParent' and EsType='Sx' and EsId!='$del_id' limit 1","EsMaxMarks");
        $SubSectionTotalMarks=$SubSectionTotalMarks+$tot_marks;
        $SectionTotalMrk=get_val("select EsMaxMarks from ExamSub where EsId='$EsParent' and EsType='Sx' limit 1","EsMaxMarks");
        if($SectionTotalMrk<$SubSectionTotalMarks)
        {
            ?><script>
                $("#tot_marks").val('');$("#tot_marks").focus();
            </script><?
            new_alert('fa fa-warning', 'WARNING', 'Sum Of All Sub Section Total Marks Should Be Less Than Section Total Marks...!', 'Red', 'close');
            exit();
        }
        
        $CfEndOfSub="N";
        if($EndOfChild=="Y")
        {
            $CfEndOfSub="Y";
        }
        $subject_name=trim($subject_name);
    	$subject_name = mysqli_real_escape_string($conn, $subject_name);
        //Update Query For Head Details (Edit Mode)...
        $EsCredit=$_POST['EsCredit'];
        $UpdExamSub1="update ExamSub set EsName='$subject_name', CfIsAns='$CfIsAnss', EsPassMarks='$pass_marks', EsMaxMarks='$tot_marks', CfEndOfSub='$CfEndOfSub', CfIsExam='$CfIsExams', CfIsReval='$CfIsRevals', EsCredit='$EsCredit', EsAnsLength='$EsAnsLength' $CondiEsConfig where EsId='$del_id' limit 1"; //EsCode='$subject_code', EsName='$subject_name',
        $ResExamSub1=fexecute($UpdExamSub1);
        if($ResExamSub1)
        {
            new_alert('fa fa-check', 'Success', 'Sub Section Details Updated Succsessfully...!', 'Green', 'close','','','','');
        }
        else
        {
            new_alert('fa fa-warning', 'Warning', 'Unable To Update Sub Section Details...!', 'Red', 'close','','','','');
        }
    }

    ?>
        <script>
            //After Update Success/Failure Hide All Elements...
            var ArrayEnableF=['sel_faculty','sel_course','sel_branch','EmId','sel_subject_mast','sel_entry','sel_part_type','sel_head','sel_ppr','sel_section','EsCredit','MustPassEsId'];
            //Calling To Enable Function...
            ArrayEnableF.forEach(enableFunction);

            $('#sel_subject_mast').val("");
            $('#EsCredit').val("");
            $("#td_EsCredit").hide();
            $("#td_EsPrint").hide();
            $("#td_must_pass").hide();
            $('#EsPrint').val("");
            $('#EsAnsLength').val("");
            $('#EsMediums').val("");
            $('#btn_save').val("Save");
            $('#btn_save').attr('onclick','return on_final_submit()');
            ajax_combo3("ajax_create_subject.php","#subject","#td_sub","",".body_overlay","cts_exams");
            ajax_combo3("sub_desc.php","#subject","#show_subject","",".body_overlay","show_subject");
        </script>
    <?
}

function CheckBlank($ArrayHtmlEle,$ArrayErrMsg)
{
    extract($_POST);
    foreach($ArrayHtmlEle as $key => $Element)
    {
        if($$Element=='')
        {
            new_alert('fa fa-warning', 'WARNING', 'Please '. $ArrayErrMsg[$key] .'...!', 'Red', 'close','','','',$Element);
            exit();
        }
    }
}
?>
<!-- <link rel="stylesheet" href="../css/multiselect.css" type="text/css">
<script type="text/javascript" src="../js/multiselect.js"></script>
<script type="text/javascript">
    $(function() 
    {
        $('.multiselect-ui').multiselect({
            includeSelectAllOption: true
        });
    });
</script> -->