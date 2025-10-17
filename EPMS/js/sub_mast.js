function onsub_change() {
    var OMR_CODE = $("#OMR_CODE").val();
    if (OMR_CODE == '1') 
    {
        $("#EsOmrCode").val('');
        $("#td_omrsub_code").css("display", "none");
    }
    $("#sel_entry").val('');
    $("#part_typ").val('');
    $("#sel_ppr").val('');
    $("#subject_code").val('');
    $("#subject_name").val('');
    $("#pass_marks").val('');
    $("#tot_marks").val('');
    $("#DistinctionMks").val('');
    $("#sel_section").val('');
    $("#sel_sub_sect").val('');
    $("#EsOpCode").val('');
    $("#td_sub_code").css("display", "none");
    $("#td_sub_name").css("display", "none");
    $("#td_pass_marks").css("display", "none");
    $("#td_tot_marks").css("display", "none");
    $("#td_tot_marks").css("display", "none");
    $("#td_entry_typ").css("display", "none");
    $("#td_dist_marks").css("display", "none");
    $("#td_head_typ").css("display", "none");
    $("#td_ppr").css("display", "none");
    $("#td_section").css("display", "none");
    $("#td_subsection").css("display", "none");
    $("#td_child").css("display", "none");
    $("#td_colg_level").css("display", "none");
    $("#td_hierarchy").css("display", "none");
    $("#td_EsCredit").css("display", "block");
    $("#td_CfIsLms").css("display", "none");
    $("#td_EsPrint").css("display", "none");
    $("#td_opcode").css("display", "none");
    $('input[type=checkbox]').prop('checked', false);
    $("#CoMediums").val('');
    $("#EsMediums").val('');
	$("#CoMediumsId").css("display","none");
    $("#td_must_pass").css("display", "none");
	$("#SpanOfEsExclTot").css("display","none");

    ajax_combo3("sub_desc.php", "#subject", "#show_subject", "", ".body_overlay", "show_subject");
    var sel_subject_mast = $("#sel_subject_mast").val();
    if (sel_subject_mast == 'N') 
    {
        if (OMR_CODE == '1') 
        {
            $("#td_omrsub_code").css("display", "block");
        }
        $("#td_CfIsLms").css("display", "block");
        $("#CoMediumsId").css("display", "block");
        $("#td_EsPrint").css("display", "block");
        $("#td_sub_code").css("display", "block");
        $("#td_sub_name").css("display", "block");
        $("#td_pass_marks").css("display", "block");
        $("#td_tot_marks").css("display", "block");
        $("#td_dist_marks").css("display", "block");
        $("#td_colg_level").css("display", "block");
        $("#td_hierarchy").css("display", "block");
        $("#td_entry_typ").css("display", "none");
        $("#td_part_typ").css("display", "none");
        $("#td_head_typ").css("display", "none");
        $("#td_ppr").css("display", "none");
        $("#td_section").css("display", "none");
        $("#td_subsection").css("display", "none");
        $("#td_child").css("display", "none");
        $("#td_opcode").css("display", "block");
        $("#td_EsCredit").css("display", "block");
        $("#td_must_pass").css("display", "block");
        $("#esname_label").html("Subject Name");
		ajax_combo3("ajax_create_subject.php", "#subject", "#CoMediumsId", "", ".body_overlay", "EsMediumSelect");
        ajax_combo3("ajax_create_subject.php", "#subject", "#td_opcode", "", ".body_overlay", "cts_op_code");
        ajax_combo3("ajax_create_subject.php", "#subject", "#td_must_pass", "", ".body_overlay", "MustPassEsId");
		
    } else if (sel_subject_mast != '' && sel_subject_mast != 'N') {
        $("#td_sub_code").css("display", "none");
        $("#td_omrsub_code").css("display", "none");
        $("#td_sub_name").css("display", "none");
        $("#td_pass_marks").css("display", "block");
        $("#td_tot_marks").css("display", "block");
        $("#td_entry_typ").css("display", "block");
        $("#td_part_typ").css("display", "block");
        $("#td_opcode").css("display", "none");
        $("#td_hierarchy").css("display", "block");
    }
}

function onppr_change() {
    var sel_entry = $("#sel_entry").val();
    $("#sel_section").val('');
    $("#sel_sub_sect").val('');
    $("#CfNoChild").val('');
    $("#pass_marks").val('');
    $("#tot_marks").val('');
    if (sel_entry == 'Sx' || sel_entry == 'Sbx') {
        ajax_combo3("ajax_create_subject.php", "#subject", "#td_section", "", ".body_overlay", "cts_section");
    }
}

function onsect_change() {
    var sel_entry = $("#sel_entry").val();
    $("#CfNoChild").val('');
    $("#pass_marks").val('');
    $("#tot_marks").val('');
    if (sel_entry == 'Sbx') {
        ajax_combo3("ajax_create_subject.php", "#subject", "#td_subsection", "", ".body_overlay", "cts_subsection");
    }
}

function onchng_subsect() {
    $("#pass_marks").val('');
    $("#tot_marks").val('');
}

function onchng_part() {
    $("#sel_ppr").val('');
    $("#sel_section").val('');
    $("#sel_sub_sect").val('');
    $("#CfNoChild").val('');
    $("#pass_marks").val('');
    $("#tot_marks").val('');
    $("#sel_head").val('');
    var sel_entry = $("#sel_entry").val();
    ajax_combo3("ajax_create_subject.php", "#subject", "#td_head_typ", "", ".body_overlay", "cts_heads");
}

function onchng_head() {
    $("#sel_ppr").val('');
    $("#sel_section").val('');
    $("#sel_sub_sect").val('');
    $("#CfNoChild").val('');
    $("#pass_marks").val('');
    $("#tot_marks").val('');
    var sel_entry = $("#sel_entry").val();
    if (sel_entry == 'P' || sel_entry == 'Sx' || sel_entry == 'Sbx') {
        ajax_combo3("ajax_create_subject.php", "#subject", "#td_ppr", "", ".body_overlay", "cts_ppr");
    }
}

function on_final_submit() {
    var sel_entry = $("#sel_entry").val();
    var sel_subject_mast = $("#sel_subject_mast").val();
    if (sel_entry == 'E') {
        var html_elements = ['sel_faculty', 'sel_course', 'sel_branch', 'EmId', 'sel_subject_mast', 'sel_entry', 'sel_part_type', 'pass_marks', 'tot_marks'];
        var html_captions = ['Faculty', 'Course', 'Branch', 'Exam', 'Subject', 'Entry Type', 'Part', 'Passing Marks', 'Total Marks'];
    } else if (sel_entry == 'H') {
        var html_elements = ['sel_faculty', 'sel_course', 'sel_branch', 'EmId', 'sel_subject_mast', 'sel_entry', 'sel_part_type', 'sel_head', 'CfNoChild', 'pass_marks', 'tot_marks'];
        var html_captions = ['Faculty', 'Course', 'Branch', 'Exam', 'Subject', 'Entry Type', 'Part', 'Head', 'No. of Papers / Sections / Sub Sections', 'Passing Marks', 'Total Marks'];
    } else if (sel_entry == 'P') {
        var html_elements = ['sel_faculty', 'sel_course', 'sel_branch', 'EmId', 'sel_subject_mast', 'sel_entry', 'sel_part_type', 'sel_head', 'CfNoChild', 'sel_ppr', 'pass_marks', 'tot_marks'];
        var html_captions = ['Faculty', 'Course', 'Branch', 'Exam', 'Subject', 'Entry Type', 'Part', 'Head', 'No. of Papers / Sections / Sub Sections', 'Select Paper', 'Passing Marks', 'Total Marks'];
    } else if (sel_entry == 'Sx') {
        var html_elements = ['sel_faculty', 'sel_course', 'sel_branch', 'EmId', 'sel_subject_mast', 'sel_entry', 'sel_part_type', 'sel_head', 'CfNoChild', 'subject_name', 'sel_ppr', 'sel_section', 'pass_marks', 'tot_marks'];
        var html_captions = ['Faculty', 'Course', 'Branch', 'Exam', 'Subject', 'Entry Type', 'Part', 'Head', 'No. of Papers / Sections / Sub Sections', 'Section Name', 'Select Paper', 'Select Section', 'Passing Marks', 'Total Marks'];
    } else if (sel_entry == 'Sbx') {
        var html_elements = ['sel_faculty', 'sel_course', 'sel_branch', 'EmId', 'sel_subject_mast', 'sel_entry', 'sel_part_type', 'sel_head', 'sel_ppr', 'sel_section', 'sel_sub_sect', 'subject_name', 'pass_marks', 'tot_marks'];
        var html_captions = ['Faculty', 'Course', 'Branch', 'Exam', 'Subject', 'Entry Type', 'Part', 'Head', 'Select Paper', 'Select Section', 'Select Sub Section', 'Sub Section Name', 'Passing Marks', 'Total Marks'];
    } else if (sel_subject_mast == 'N') {
        var OMR_CODE = $("#OMR_CODE").val();
        var html_elements = ['sel_faculty', 'sel_course', 'sel_branch', 'EmId', 'sel_subject_mast', 'subject_code', 'subject_name', 'pass_marks', 'tot_marks'];
        var html_captions = ['Faculty', 'Course', 'Branch', 'Exam', 'Subject', 'Subject Code', 'Subject Name', 'Passing Marks', 'Total Marks'];
        if (OMR_CODE == '1') {
            html_elements.push('EsOmrCode');
            html_captions.push('OMR Subject Code');
        }
    } else {
        var html_elements = ['sel_faculty', 'sel_course', 'sel_branch', 'EmId', 'sel_subject_mast', 'sel_entry'];
        var html_captions = ['Faculty', 'Course', 'Branch', 'Exam', 'Subject', 'Select Entry Type'];
    }

    for (var i = 0, len = html_elements.length; i < len; i++) {
        var html = html_elements[i];
        var spj = html_captions[i];
        var avg = document.getElementsByName(html)[0].value;
        if (avg == '') {
            alert("Please Select / Enter " + spj + "...!");
            document.getElementById(html).focus();
            return false;
        }
    }

    ajax_combo3("ajax_create_subject.php", "#subject", "#show_subject", "", ".body_overlay", "show_subject");
}

function on_final_edit(edit_id) {
    ajax_combo3("edit_subject.php", "#subject", "#edit_msg", "", ".body_overlay", "UpdateSubjectMaster", edit_id)
}

$(document).ready(function() {
    $("#sel_entry").change(function() {
        var sel_entry = $("#sel_entry").val();
        $("#sel_part_type").val('');
        $("#pass_marks").val('');
        $("#tot_marks").val('');
        $("#CfNoChild").val('');
        $("#sel_head").val('');
        $("#sel_ppr").val('');
        $("#sel_section").val('');
        $("#sel_sub_sect").val('');
        $("#td_head_typ").css("display", "none");
        $("#td_child").css("display", "none");
        $("#td_ppr").css("display", "none");
        $("#td_section").css("display", "none");
        $("#td_subsection").css("display", "none");
        $("#td_sub_name").css("display", "none");
		$("#SpanOfEsExclTot").css("display","none");
		
		if (sel_entry == 'E') {
            $("#SpanOfEsExclTot").css("display","block");
        }
		
        if (sel_entry == 'H') {
            $("#td_head_typ").css("display", "block");
            $("#td_child").css("display", "block");
            $("#child_label").html("No. of Papers");
        }

        if (sel_entry == 'P') {
            $("#td_head_typ").css("display", "block");
            $("#td_child").css("display", "block");
            $("#td_ppr").css("display", "block");
            $("#child_label").html("No. of Sections");
        }

        if (sel_entry == 'Sx') {
            $("#td_sub_name").css("display", "block");
            $("#td_head_typ").css("display", "block");
            $("#td_child").css("display", "block");
            $("#td_ppr").css("display", "block");
            $("#td_section").css("display", "block");
            $("#child_label").html("No. of Sub Sections");
            $("#esname_label").html("Section Name");
        }

        if (sel_entry == 'Sbx') {
            $("#td_sub_name").css("display", "block");
            $("#td_head_typ").css("display", "block");
            $("#td_child").css("display", "block");
            $("#td_ppr").css("display", "block");
            $("#td_section").css("display", "block");
            $("#td_subsection").css("display", "block");
            $("#td_child").css("display", "none");
            $("#esname_label").html("Sub Section Name");
        }
    });

    $("#sel_part_type").change(function() {
        $("#sel_head").val('');
        $("#sel_ppr").val('');
        $("#sel_section").val('');
    });

    $("#sel_head").change(function() {
        $("#sel_ppr").val('');
        $("#sel_section").val('');
        var sel_entry = $("#sel_entry").val();
        if (sel_entry == 'P' || sel_entry == 'Sx' || sel_entry == 'Sbx') {
            ajax_combo3("ajax_create_subject.php", "#subject", "#td_ppr", "", ".body_overlay", "cts_ppr");
        }
    });
});