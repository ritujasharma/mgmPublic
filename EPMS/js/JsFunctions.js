function Check_FormType(LevelId, clg_type, faculty, CoAdmMode) {
    var PgArray = ['3', '4', '5'];
    var CondiPGFields = $.inArray(LevelId, PgArray)
        //if(LevelId=='3')///// for PG COURSE
    if (CondiPGFields != '-1') ///// for PG COURSE
    {
        var html_elementsDS = ['#Divengl_mk', '#Divurdu_mk', '#Divphy_mark', '#Divchem_mark', '#Divbio_mark', '#Divmark_pcb', '#DivBoard', '#LNameCompulsory', '#FNameCompulsory', '#MNameCompulsory', '#MotherNameCompulsory', '#AddrCompulsory', '#AadhaarCompalsory', '#DivInServiceQuotoY'];
        //var html_elementsEN = ['#Divpassing_month','#DivBondedDate','#DivBondedStud','#DivInternDate','#DivAquiredColg','#DivDegFromMuhs','#DivInServiceQuoto','#DivCouncildate','#DivCouncilRgNo','#DivCourseJoining','#DivBirthPlace',"#TblQuali"];
        var html_elementsEN = ['#DivBondedDate', '#DivBondedStud', '#DivInternDate', '#DivAquiredColg', '#DivDegFromMuhs', '#DivInServiceQuoto', '#DivCouncildate', '#DivCouncilRgNo', '#DivCourseJoining', '#DivBirthPlace', "#TblQuali"];
        if (clg_type == '1') { html_elementsDS.push("InternDateCompulsory"); }
        if (faculty == '1') { html_elementsDS.push("CouncildateCompulsory"); }


    }
    if (LevelId == '2') ///// for UG COURSE
    {
        var html_elementsEN = ['#Divengl_mk', '#Divurdu_mk', '#Divphy_mark', '#Divchem_mark', '#Divbio_mark', '#Divmark_pcb1', '#DivBoard'];
        var html_elementsDS = ['#Divpassing_month', '#DivBondedDate', '#DivBondedStud', '#DivInternDate', '#DivAquiredColg', '#DivDegFromMuhs', '#DivInServiceQuoto', '#DivCouncildate', '#DivCourseJoining', '#DivBirthPlace', "#TblQuali", '#DivInServiceQuotoY'];
        if (faculty != '10') { html_elementsEN.push("#DivCouncilRgNo"); }
    }
    if (LevelId == '8') ///// for Fellowship COURSE
    {
        var html_elementsDS = ['#Divengl_mk', '#Divurdu_mk', '#Divphy_mark', '#Divchem_mark', '#Divbio_mark', '#Divmark_pcb', '#DivBoard', '#LNameCompulsory', '#FNameCompulsory', '#MNameCompulsory', '#MotherNameCompulsory', '#AddrCompulsory', '#AadhaarCompalsory', "#DivCetTy", "#Divcet_mark", "#Divcet_per", "#Divpassing_month", "#quota_div", "#reg_fees_div", "#DivDegFromMuhs", "#DivAquiredColg", '#DivBondedDate', '#DivBondedStud', '#DivInternDate', "#DivSplRes", "#DivOtherRed"];
        var html_elementsEN = ['#DivInServiceQuoto', '#DivCouncildate', '#DivCouncilRgNo', '#DivCourseJoining', '#DivBirthPlace'];
        if (clg_type == '1') { html_elementsDS.push("InternDateCompulsory"); }
        if (faculty == '1') { html_elementsDS.push("CouncildateCompulsory"); }
    }

    /* if(CoAdmMode=='3')
    {
    	html_elementsEN.push("#DivCetTy","#Divcet_mark","#Divcet_per","#Divpassing_month");
    }
    else{
    	
    	html_elementsDS.push("#DivCetTy","#Divcet_mark","#Divcet_per","#Divpassing_month");
    } */

    for (var i = 0, len = html_elementsDS.length; i < len; i++) {
        var html = html_elementsDS[i];
        $(html).hide();
    }
    for (var i = 0, len = html_elementsEN.length; i < len; i++) {
        var htmlEN = html_elementsEN[i];
        $(htmlEN).show();
    }

}

function IsDateValid(id, validdate, msg, EndDt) {
    var dateString = document.getElementById(id).value;

    var datearray1 = validdate.split("-");
    var datearray2 = EndDt.split("-");
    var newdatefrm = datearray1[2] + '-' + datearray1[1] + '-' + datearray1[0];
    var newdateto = datearray2[2] + '-' + datearray2[1] + '-' + datearray2[0];

    if (dateString != "") {
        var SelectedDate = new Date(dateString);
        if (validdate == '') {
            var SelectedYer = SelectedDate.getFullYear();
            if (SelectedYer < 1919) {
                document.getElementById(id).value = "";
                alert("Invalid Date");
            }
        }
        if (validdate != '') {
            var d1 = Date.parse(validdate);
            var d2 = Date.parse(SelectedDate);
            var d3 = Date.parse(EndDt);
            if (d3 < d2) {
                document.getElementById(id).value = "";
                document.getElementById(id).focus();
                alert(msg + " Is Allowed From  " + newdatefrm + " To " + newdateto);
            }
            if (d2 < d1) {
                document.getElementById(id).value = "";
                document.getElementById(id).focus();
                alert(msg + " Is Allowed From  " + newdatefrm + " To " + newdateto);
            }
        }

    }
}

function IsDateValid2(id, validdate, msg) {
    var dateString = document.getElementById(id).value;
    if (dateString != "") {
        var SelectedDate = new Date(dateString);
        if (validdate == '') {
            var SelectedYer = SelectedDate.getFullYear();
            if (SelectedYer < 1919) {
                document.getElementById(id).value = "";
                alert("Invalid Date");
            }
        }
        if (validdate != '') {
            var d1 = Date.parse(validdate);
            var d2 = Date.parse(SelectedDate);
            if (d1 <= d2) {
                //document.getElementById(id).value = "";
                //document.getElementById(id).focus();
                //alert(msg+ " Should Not Be Greater Than "+ validdate);
            } else {
                document.getElementById(id).value = "";
                document.getElementById(id).focus();
                alert(msg + " Should Not Be Less Than " + validdate);
            }
        }

    }
}

$(document).ready(function() {

    $('#StdRegFrm_save').attr('disabled', true);
    $("#chk").change(function() {
        $("#StdRegFrm_save").attr("disabled", !this.checked);
    });

    $('#btn_save').attr('disabled', true);
    $("#chk").change(function() {
        $("#btn_save").attr("disabled", !this.checked);
    });
    $("#BondedStud").change(function() {
        var BondedStud = document.stu_app.BondedStud.value;
        if (BondedStud == '1') {
            $('#BondedDate').attr('disabled', false);
        } else {
            $('#BondedDate').attr('disabled', true);
            $("#BondedDate").val('');
        }
    });

    $("#sel_creamy").change(function() {
        var sel_creamy = document.stu_app.sel_creamy.value;
        if (sel_creamy == '1') {
            $('#sel_creamyDte').attr('disabled', false);
        } else {
            $('#sel_creamyDte').attr('disabled', true);
            $("#sel_creamyDte").val('');
        }
    });

    $("#InServiceQuoto").change(function() {
        var InServiceQuoto = document.stu_app.InServiceQuoto.value;
        if (InServiceQuoto == '1') {
            $('#InServiceTy').attr('disabled', false);
            $('#BondedStud').attr('disabled', true);
            $('#BondedDate').attr('disabled', true);
            $("#BondedStud").val('');
            $("#BondedDate").val('');
        } else {
            $('#InServiceTy').attr('disabled', true);
            $('#BondedStud').attr('disabled', false);
            $('#BondedDate').attr('disabled', false);

            $("#InServiceTy").val('');
        }
    });

    $("#DegFromMuhs").change(function() {
        var DegFromMuhs = document.stu_app.DegFromMuhs.value;
        if (DegFromMuhs == '1') {
            $('#AquiredColg').attr('disabled', false);
        } else {
            $('#AquiredColg').attr('disabled', true);
            $("#AquiredColg").val('');
        }
    });


    var mode = document.stu_app.mode.value;
    var txt_oth_res = document.stu_app.txt_oth_res.value;

    var faculty = document.stu_app.faculty.value;
    var CfApprovStat = document.stu_app.CfApprovStat.value;
    var stage4 = document.stu_app.stage4.value;
    if ((CfApprovStat == '' || CfApprovStat == 'N') && stage4 != 'yes') {

        $("#approv_prof").hide();
    }


    if (txt_oth_res == '') {
        $("#txt_oth_res").attr('disabled', true);
        $("#txt_oth_res").val('Not Mentioned');
    }


    $("#close_btn").hide();
    if (mode == 'view') {
        $('select').attr('disabled', true);
        $('input[type="date"]').attr('disabled', true);
        $('input[type="text"]').attr('disabled', true);
        $('input[type="email"]').attr('disabled', true);
        $('input[type="checkbox"]').attr('disabled', true);
        $('.enable').attr('disabled', false);
        $("input.remark").attr("disabled", false);
        document.getElementById("passing_month").disabled = true;
    }
    /*if(mode=='edit')
    {
    	$('select').attr('disabled',false);
    	$('input[type="date"]').attr('disabled',false);
    	$('input[type="text"]').attr('disabled',false);
    	$('input[type="email"]').attr('disabled',false);
    	$('input[type="checkbox"]').attr('disabled',false);
    	$('.enable').attr('disabled',false);
    	$("input.remark").attr("disabled",false);
    	document.getElementById("passing_month").disabled = false;
    }*/


    /*This code is write to readyonly field when student log in*/
    var stud = document.stu_app.stu_role.value;
    var StudRegFormStat = document.stu_app.StudRegFormStat.value;
    if (stud != '' && StudRegFormStat == "DISABLED") {
        $('input[type="text"]').attr('disabled', true);
        $('input[type="date"]').attr('disabled', true);
        $('input[type="email"]').attr('disabled', true);
        $('input[type="checkbox"]').attr('disabled', true);
        $('#chk').attr('disabled', false);
        $('select').attr('disabled', true);
        $("input.remark").attr("disabled", false);
        $("#btn_save").hide();
    }


    var view = document.stu_app.mode.value;
    if (view == 'view') {
        $("#btn_upload").hide();
        $("#btn_final").hide();
        $("#btn_save").hide();
        $("#btn_submit").hide();
        $("#close_btn").show();
    }

    $("#sel_voting").change(function() {
        var sel_voting = document.stu_app.sel_voting.value;
        if (sel_voting == '1') {
            $("#txt_voter").attr('readonly', false);
            $("#txt_voter").val('');
            $("#checkbox_20").prop('checked', false);
        } else {
            //$("#txt_voter").val('Not Issued');
            $("#txt_voter").val('Upload Form C');
            $("#txt_voter").attr('readonly', true);
            $("#checkbox_20").prop('checked', 'checked');
            $('#checkbox_20').attr('disabled', true);
        }
    });

    $("#sel_stu_cate").change(function() {
        var sel_stu_cate = document.stu_app.sel_stu_cate.value;

        $("#checkbox_3").prop('checked', false);
        $("#checkbox_4").prop('checked', false);
        $("#checkbox_15").prop('checked', false);
        $('#checkbox_3').attr('disabled', false);
        $('#checkbox_4').attr('disabled', false);
        $('#checkbox_15').attr('disabled', false);

        //if(sel_stu_cate=='OPEN')
        if (sel_stu_cate == '2') {
            $('#checkbox_3').attr('disabled', true);
            $('#checkbox_4').attr('disabled', true);
            $('#checkbox_15').attr('disabled', true);
        }

        //if(sel_stu_cate=='SC' || sel_stu_cate=='ST')
        if (sel_stu_cate == '3' || sel_stu_cate == '4') {
            $('#checkbox_15').attr('disabled', true);
        }

    });


    $("#sel_caste_cert").change(function() {
        var sel_caste_cert = document.stu_app.sel_caste_cert.value;
        if (sel_caste_cert == '1') {
            $("#checkbox_3").prop('checked', 'checked');
            $('#checkbox_3').attr('disabled', true);
        } else {
            $("#checkbox_3").prop('checked', false);
        }
    });

    $("#InServiceQuoto").change(function() {
        var InServiceQuoto = document.stu_app.InServiceQuoto.value;
        if (InServiceQuoto == '1') {
            $("#checkbox_30").prop('checked', 'checked');
            $('#checkbox_30').attr('disabled', true);
        } else {
            $("#checkbox_30").prop('checked', false);
        }
    });

    $("#sel_caste_val").change(function() {
        var sel_caste_val = document.stu_app.sel_caste_val.value;
        if (sel_caste_val == '1') {
            $("#checkbox_4").prop('checked', 'checked');
            $('#checkbox_4').attr('disabled', true);
        } else {
            $("#checkbox_4").prop('checked', false);
        }
    });

    $("#sel_creamy").change(function() {
        var sel_creamy = document.stu_app.sel_creamy.value;
        if (sel_creamy == '1') {
            $("#checkbox_15").prop('checked', 'checked');
            $('#checkbox_15').attr('disabled', true);
        } else {
            $("#checkbox_15").prop('checked', false);
        }
    });

    /*This code is write when user selection of domicile and depending state*/
    $("[name='sel_domi']").change(function() {
        $("[name='sel_state']").val('');
        $("[name='sel_state']").attr('disabled', false);
        var domi = document.stu_app.sel_domi.value;
        if (domi == 'MS') {
            $("[name='sel_state']").val('21');
            $("[name='sel_state']").attr('disabled', true);
        }
        if (domi == 'MKB') {
            $("[name='sel_state']").attr('disabled', true);
        }
    });

    /*To show english marks text box only for Bsc.Nursing*/
    $("[name='CoId']").change(function() {
        $("#txt_dob").val('');
        var course = document.stu_app.CoId.value;
        if (course == '334') {
            $("[name='urdu_mk']").attr('disabled', false);
        } else {
            $("[name='urdu_mk']").attr('disabled', true);
        }
    });

    //$("[name='ChkOth']").change(function(){
    $('input[name=SpclRes\\[\\]]').change(function() {
        var ChkOth = document.getElementById("ChkOth").checked;
        if (ChkOth == true) {
            $("#txt_oth_res").attr('disabled', false);
            $("#txt_oth_res").val('');
        } else {
            $("#txt_oth_res").attr('disabled', true);
            $("#txt_oth_res").val('Not Mentioned');
        }
    });

    $("#sel_stu_cate").change(function() {
        $("#sel_caste_cert").val('');
        $("#sel_caste_val").val('');
        $("#sel_creamy").val('');
        $("#sel_quota").val('');
        $("#reg_elg_fee").val('');
    });

    $("#sel_admi_cat").change(function() {
        $("#sel_caste_cert").val('');
        $("#sel_caste_val").val('');
        $("#sel_creamy").val('');
        $("#sel_quota").val('');
        $("#reg_elg_fee").val('');
    });

    $("#sel_ph").change(function() {
        var sel_ph = document.stu_app.sel_ph.value;
        if (sel_ph == 'y') {
            $("#checkbox_19").prop('checked', 'checked');
            $('#checkbox_19').attr('disabled', true);
        } else {
            $("#checkbox_19").prop('checked', false);
        }
    });


});

function final_save() {
    var chk = document.getElementById("chk").checked;
    if (chk == false) {
        alert("Please Check the Checkbox");
        exit();
    }
    document.stu_app.action = "upload_doc.php";
    return true;
}


function ask_validity() {
    var mode = document.stu_app.mode.value;
    var sel_stu_cate = document.stu_app.sel_stu_cate.value; //alert(sel_stu_cate);
    var sel_admi_cat = document.stu_app.sel_admi_cat.value; //alert(sel_admi_cat);

    $("#sel_caste_cert").attr('disabled', true);
    $("#sel_caste_val").attr('disabled', true);
    $("#sel_creamy").attr('disabled', true);
    $("#sel_creamyDte").attr('disabled', true);


    var ArrayOPEN = ['1', '2', '3', '4', '5', '7', '8', '9', '11', '12', '6'];
    var CondiOPEN = $.inArray(sel_admi_cat, ArrayOPEN)

    var ArrayStuCateSCST = ['3', '4']; ///sc.st
    var CondiStuCateSCST = $.inArray(sel_stu_cate, ArrayStuCateSCST) ///obc,sbc,nt-1,nt-2,nt-3

    var ArraySC = ['1', '3', '4', '7', '8', '9', '5', '11', '12', '6'];
    var CondiSC = $.inArray(sel_admi_cat, ArraySC)

    var ArrayStuCate = ['1', '5', '7', '8', '9', '6', '11', '12', '6']; ///obc,sbc,nt-1,nt-2,nt-3
    var CondiStuCateOBCSBC = $.inArray(sel_stu_cate, ArrayStuCate) ///obc,sbc,nt-1,nt-2,nt-3

    var ArrayOBC = ['1', '3', '4', '7', '8', '9', '5', '11', '6', '12', '6'];
    var CondiOBC = $.inArray(sel_admi_cat, ArrayOBC)


    //IF STUDENT CATEGORY IS OPEN  AND ADMISSION CATEGORY IS Open,SC,ST,OBC,NT,SEBC THEN DISABLED sel_caste_cert, sel_caste_val, sel_creamy, sel_creamyDte 
    if (CondiOPEN != '-1' && sel_stu_cate == '2') ///stucat=open and admicat=Open,SC,ST,OBC,NT,SEBC,ews
    {
        $("#sel_caste_cert").attr('disabled', true);
        $("#sel_caste_val").attr('disabled', true);
        $("#sel_creamy").attr('disabled', true);
        $("#sel_creamyDte").attr('disabled', true);
    }

    ///IF ADMISSION CATEGORY IS SC,ST,OBC,NT,SEBC AND STUDENT CATEGORY IS sc,st THEN DISABLED sel_creamy,sel_creamyDte AND ENABLED sel_caste_cert,sel_caste_val
    else if (CondiSC != '-1' && CondiStuCateSCST != '-1') ///stucat=sc,st and admicat=SC,ST,OBC,NT,SEBC,ews
    {
        $("#sel_caste_cert").attr('disabled', false);
        $("#sel_caste_val").attr('disabled', false);
        $("#sel_creamy").attr('disabled', true);
        $("#sel_creamyDte").attr('disabled', true);
    }

    ///	IF ADMISSION CATEGORY OPEN AND STUDENT CATEGORY IS sc,st THEN enabled sel_creamy,sel_creamyDte sel_caste_cert,sel_caste_val
    else if (sel_admi_cat == '2' && CondiStuCateSCST != '-1') ///stucat=sc,st and admicat=Open
    {
        $("#sel_caste_cert").attr('disabled', false);
        $("#sel_caste_val").attr('disabled', false);
        $("#sel_creamy").attr('disabled', true);
        $("#sel_creamyDte").attr('disabled', true);
    }

    ///IF ADMISSION CATEGORY SC,ST,OBC,NT AND STUDENT CATEGORY IS obc,sbc,nt-1,nt-2,nt-3  THEN ENABLED sel_creamy,sel_creamyDte sel_caste_cert,sel_caste_val
    else if (CondiOBC != '-1' && CondiStuCateOBCSBC != '-1') ///stucat=obc,sbc,nt-1,nt-2,nt-3 and admicat=SC,ST,OBC,NT
    {
        $("#sel_caste_cert").attr('disabled', false);
        $("#sel_caste_val").attr('disabled', false);
        $("#sel_creamy").attr('disabled', false);
        $("#sel_creamyDte").attr('disabled', false);
    } else if (sel_admi_cat == '2' && CondiStuCateOBCSBC != '-1') ///stucat=obc,sbc,nt-1,nt-2,nt-3 and admicat=Open
    {
        $("#sel_caste_cert").attr('disabled', false);
        $("#sel_caste_val").attr('disabled', false);
        $("#sel_creamy").attr('disabled', false);
        $("#sel_creamyDte").attr('disabled', false);
    } else {
        $("#sel_caste_cert").attr('disabled', true);
        $("#sel_caste_val").attr('disabled', true);
        $("#sel_creamy").attr('disabled', true);
        $("#sel_creamyDte").attr('disabled', true);
    }

    if (sel_domi == 'OMS' && sel_admi_cat != '2') {
        $("#PreFrmt").show();
    } else {
        $("#PreFrmt").hide();
    }
}


function sum1() {
    var txtengValue = document.getElementById('engl_mk').value;
    var txturduValue = document.getElementById('urdu_mk').value;
    if (parseInt(txtengValue) > 100) {
        $("#engl_mk").val("");
        alert("Marks Should Be Less Than 100...!");
        return false;
    }
    if (parseInt(txturduValue) > 100) {
        $("#urdu_mk").val("");
        alert("Marks Should Be Less Than 100...!");
        return false;
    }
    return true;
}

function sum() { /*To calculate total of pcb based on admission Category*/
    var cate = document.stu_app.sel_admi_cat.value;
    var ph = document.stu_app.sel_ph.value;
    var txtphyValue = document.getElementById('phy_mark').value;
    var CoId = document.getElementById('CoId').value;
    var txtchemValue = document.getElementById('chem_mark').value;
    var txtbioValue = document.getElementById('bio_mark').value;


    if (parseInt(txtphyValue) > 100) {
        $("#phy_mark").val("");
        alert("Marks Should Be Less Than 100...!");
        return false;
    }

    if (parseInt(txtchemValue) > 100) {
        $("#chem_mark").val("");
        alert("Marks Should Be Less Than 100...!");
        return false;
    }

    if (parseInt(txtbioValue) > 100) {
        $("#bio_mark").val("");
        alert("Marks Should Be Less Than 100...!");
        return false;
    }

    var total = parseInt(txtphyValue) + parseInt(txtchemValue) + parseInt(txtbioValue);
    if (!isNaN(total)) {
        document.getElementById('mark_pcb').value = total;
        /*CourseArray=['2','1','235'];
        var CondiPCBMks=$.inArray(CoId, CourseArray)
        if(CondiPCBMks!='-1')
        {	
         	if(total < 105)
         	{
         		alert("Total Marks Should Not Be Less Than 105");
        		$("#mark_pcb").val("");
        		$("#phy_mark").val("");
        		$("#chem_mark").val("");
        		$("#bio_mark").val("");
        		return false;
         	}
        }
        else*/
        {
            if (total > 300) {
                alert("Total Marks Should Not Be Greater Than 300");
                $("#mark_pcb").val("");
                $("#phy_mark").val("");
                $("#chem_mark").val("");
                $("#bio_mark").val("");
                return false;
            } else if ((cate == 'OPEN') && (total < 150)) {
                alert("Total Marks Should Not Be Less Than 150");
                $("#mark_pcb").val("");
                $("#phy_mark").val("");
                $("#chem_mark").val("");
                $("#bio_mark").val("");
                return false;
            } else if ((cate == 'OPEN') && (ph == 'y') && (total < 135)) {
                alert("Total Marks Should Not Be Less Than 135");
                $("#mark_pcb").val("");
                $("#phy_mark").val("");
                $("#chem_mark").val("");
                $("#bio_mark").val("");
                return false;
            } else if ((cate != 'OPEN') && (total < 120)) {
                alert("Total Marks Should Not Be Less Than 120");
                $("#mark_pcb").val("");
                $("#phy_mark").val("");
                $("#chem_mark").val("");
                $("#bio_mark").val("");
                return false;
            }
        }

    }
}


function sumpcmb() { /*To calculate total of pcb based on admission Category*/

    var txtphyValue = document.getElementById('phy_mark').value;
    var txtchemValue = document.getElementById('chem_mark').value;
    var txtbioValue = document.getElementById('bio_mark').value;


    if (parseInt(txtphyValue) > 100) {
        $("#phy_mark").val("");
        alert("Marks Should Be Less Than 100...!");
        return false;
    }

    if (parseInt(txtchemValue) > 100) {
        $("#chem_mark").val("");
        alert("Marks Should Be Less Than 100...!");
        return false;
    }

    if (parseInt(txtbioValue) > 100) {
        $("#bio_mark").val("");
        alert("Marks Should Be Less Than 100...!");
        return false;
    }

    var total = parseInt(txtphyValue) + parseInt(txtchemValue) + parseInt(txtbioValue);
    if (!isNaN(total)) {
        document.getElementById('mark_pcb').value = total;
    }
}

function btn_change() {
    $("#approv_prof").val("Approve Profile");
    $("#eligibility").show();
    var html_elements = document.stu_app.elements["UpDocId[]"];

    var len = html_elements.length;
    for (var i = 0; i < len; i++) {

        var db = html_elements[i].value;
        var avg = document.getElementsByName("txt_rmk_" + db)[0].value;
        if (avg != '') {
            $("#approv_prof").val("Update Remark");
            $("#eligibility").hide();
        }
    }
}

function clr_rmk(doc_id) {
    $("#txt_rmk_" + doc_id).val("");
    $("#approv_prof").val("Approve Profile");
    $("#eligibility").show();
    var html_elements = document.stu_app.elements["UpDocId[]"];
    var len = html_elements.length;
    for (var i = 0; i < len; i++) {
        var db = html_elements[i].value;
        var avg = document.getElementsByName("txt_rmk_" + db)[0].value;
        if (avg != '') {
            $("#approv_prof").val("Update Remark");
            $("#eligibility").hide();
        }
    }
    var CfApprovStat = document.stu_app.CfApprovStat.value;
    if (CfApprovStat == 'CR') {
        $("#approv_prof").val("Student Haven't Updated Information Yet...!");
        $("#approv_prof").attr('disabled', true);
    }
}

function app_save() {

    document.stu_app.action = "stud_reg_form_save.php";
    return true;
}

function doc_save() {
    document.stu_app.action = "upload_doc.php";
    return true;
}

function isNumber(evt) {
    var iKeyCode = (evt.which) ? evt.which : evt.keyCode
    if (iKeyCode != 46 && iKeyCode > 31 && (iKeyCode < 48 || iKeyCode > 57)) {
        alert("Please Enter Numbers Only...!");
        return false;
    }
    return true;
}

function application_save() {
    /*var html_elements=['stu_lname', 'stu_fname', 'stu_mname', 'stu_mothname', 'txt_lname_mar', 'txt_fname_mar', 'txt_mname_mar', 'txt_mothname_mar', 'CoId', 'sel_gender', 'txt_dob', 'admi_date', 'txt_email', 'txt_mob_no', 'txt_adhar', 'sel_voting', 'txt_voter', 'Addr1', 'sel_ph', 'sel_org_donate', 'sel_domi', 'sel_nationality', 'sel_stu_cate', 'sel_admi_cat', 'sel_quota', 'txt_board', 'cet_type', 'cet_mark', 'cet_per', 'engl_mk', 'phy_mark', 'chem_mark', 'bio_mark'];

    var html_captions =['Enter Last Name','Enter First Name','Enter Middle Name','Enter Mother Name','Enter Devnagri Last Name','Enter Devnagiri First Name','Enter Devnagri Last Name','Enter Devnagri Mother Name','Select Course','Select Gender','Select Date Of Birth','Select Date Of Admission','Enter Email Id','Enter Mobile No.','Enter Addhaar No.','Select Voting Card Availability','Enter Voter Id','Enter Address For Correspondence','Select Physically Handicapped Status','Select Organ Donation Status','Select Domicile','Select Nationality','Select Category Of Student','Select Admission Category','Select Type Of Quota','Enter Name of HSC / CBSC / ICSE Board','Select CET Type','Enter CET Marks','Enter CET Percentile','Enter Marks in English','Enter Marks in Physics','Enter Marks in Chemistry/Math/Comp. Sci.(BASLP)','Marks in Biology / Maths(BP&O)'];

    for (var i = 0, len = html_elements.length; i < len; i++)
    {
    	var html=html_elements[i];
    	var spj=html_captions[i];
    	var avg=document.getElementsByName(html)[0].value;
    	if(avg=='')
    	{
    		alert("Please " + spj + "...!");
    		document.getElementById(html).focus();
    		return false;
    	}	
    }*/
    document.stu_app.action = "stud_reg_form_save.php";
    return true;
}

/*function application_upload()
{
	alert();
	 var html_elements=['stu_lname', 'stu_fname', 'stu_mname', 'stu_mothname', 'txt_lname_mar', 'txt_fname_mar', 'txt_mname_mar', 'txt_mothname_mar', 'CoId', 'sel_gender', 'txt_dob', 'admi_date', 'txt_email', 'txt_mob_no', 'txt_adhar', 'sel_voting', 'txt_voter', 'Addr1', 'sel_ph', 'sel_org_donate', 'sel_domi', 'sel_nationality', 'sel_stu_cate', 'sel_admi_cat', 'sel_quota', 'txt_board', 'cet_type', 'cet_mark', 'cet_per', 'engl_mk', 'phy_mark', 'chem_mark', 'bio_mark'];

	var html_captions =['Enter Last Name','Enter First Name','Enter Middle Name','Enter Mother Name','Enter Devnagri Last Name','Enter Devnagiri First Name','Enter Devnagri Last Name','Enter Devnagri Mother Name','Select Course','Select Gender','Select Date Of Birth','Select Date Of Admission','Enter Email Id','Enter Mobile No.','Enter Addhaar No.','Select Voting Card Availability','Enter Voter Id','Enter Address For Correspondence','Select Physically Handicapped Status','Select Organ Donation Status','Select Domicile','Select Nationality','Select Category Of Student','Select Admission Category','Select Type Of Quota','Enter Name of HSC / CBSC / ICSE Board','Select CET Type','Enter CET Marks','Enter CET Percentile','Enter Marks in English','Enter Marks in Physics','Enter Marks in Chemistry/Math/Comp. Sci.(BASLP)','Marks in Biology / Maths(BP&O)'];

	for (var i = 0, len = html_elements.length; i < len; i++)
	{
		var html=html_elements[i];
		var spj=html_captions[i];
		var avg=document.getElementsByName(html)[0].value;
		if(avg=='')
		{
			alert("Please " + spj + "...!");
			document.getElementById(html).focus();
			return false;
		}	
	} 
	document.stu_app.action="stud_reg_form_save.php";
	return true;
}*/

function country(country_name) {
    $("[name='sel_cntry']").attr('disabled', false);
    $("[name='sel_cntry']").val('');
    if (country_name == 'IN') {
        $("[name='sel_cntry']").attr('disabled', true);
        $("[name='sel_cntry']").val('101');
    }
}

function dates() {
    var d = new Date();
    var cur_yr = d.getFullYear();
    var cou = document.stu_app.CoId.value;
    var LevelId = document.stu_app.LevelId.value;
    var startDate = document.stu_app.txt_dob.value;
    if ((cou == '272') || (cou == '334')) {
        var cond_date = "01-10-" + cur_yr;
    } else {
        var cond_date = "31-12-" + cur_yr;
    }
    var endDate = moment(cond_date, "DD-MM-YYYY"); // Conditional Date...
    var result = endDate.diff(startDate, 'years'); //Current Age Of Student

    if (LevelId == '8' || LevelId == '3') {
        var compareDat = 21;
    } else {
        var compareDat = 17;
    }
    if (parseInt(result) < compareDat) {
        $("#txt_dob").val('');
        //alert("Please Select Proper Date Of Birth. You Are Not "+compareDat+" Years Old On "+ cond_date +"...!");
        alert("Your Age is less than " + compareDat + " Years");
        return false;
    }


}

function check_cutoff(coid) {

    setInterval(function() {
        var cuttoff = document.getElementById("cuttoff").value;
        var today_dt = document.getElementById("today_dt").value;
        if (today_dt > cuttoff && cuttoff != "") {
            alert("Form Filling Cutoff Date Is Closed...!!");
            window.location = "stu_enrollement.php";
        }
    }, 3000);
}

function approv_profile() {
    var approv_profile = document.getElementById("approv_prof").value;
    var is_hod = document.getElementById("is_hod").value;
    var CfApprovStat = document.getElementById("CfApprovStat").value;
    if (approv_profile == 'Approve Profile' && is_hod != '' && CfApprovStat == 'H') {
        var radios = document.getElementsByName("is_provi");
        var formValid = false;
        var i = 0;
        while (!formValid && i < radios.length) {
            if (radios[i].checked) formValid = true;
            i++;
        }
        if (!formValid) {
            alert("Please Select The Eligibility Type Before Saving...!");
            return false;
        }
    }

    document.stu_app.action = "upload_doc.php";
    return true;
}

function showRemark(value) {
    if (value == "Y") {
        document.getElementById("provi_rem_div").style.display = "initial";
        $("#provi_rem").attr('disabled', false);
    }
    if (value == "N") {
        document.getElementById("provi_rem_div").style.display = "none";
    }
}

function validate_doc_upd(objFileInput, objFileInputId) {
    var file_size = objFileInput.files[0].size;
    //if(parseInt(file_size)>parseInt('50000'))
    if (parseInt(file_size) > parseInt('600000')) {
        alert("File Size Must Be Less Than 600Kb...!");
        document.getElementById(objFileInputId).value = "";
        document.getElementById(objFileInputId).focus();
        return false;
    }

    var validFileExtensions = [".jpg", ".jpeg", ".png", ".pdf"];
    var filename = document.getElementById(objFileInputId).value;

    if (filename.length > 0) {
        var blnValid = false;
        for (var j = 0; j < validFileExtensions.length; j++) {
            var sCurExtension = validFileExtensions[j];
            if (filename.substr(filename.length - sCurExtension.length, sCurExtension.length).toLowerCase() == sCurExtension.toLowerCase()) {
                blnValid = true;
                break;
            }
        }

        if (!blnValid) {
            alert("Invalid File Type...!");
            document.getElementById(objFileInputId).value = "";
            document.getElementById(objFileInputId).focus();
            return false;
        }
    }

    return true;
}

//To Display Profile Image On Change Of Browse...
function showPreview(objFileInput) {
    if (objFileInput.files[0]) {
        var fileReader = new FileReader();
        fileReader.onload = function(e) {
            $("#targetLayer").html('<img id="profile_img" name="profile_img" src="' + e.target.result + '" width="150px" height="135px" alt="Profile Image" />');
            $("#targetLayer").css('opacity', '0.7');
            $(".icon-choose-image").css('opacity', '0.5');
        }
        fileReader.readAsDataURL(objFileInput.files[0]);
    }
}

//To Display Signature Image On Change Of Browse...
function showPreviewsign(objFileInput) {
    if (objFileInput.files[0]) {
        var fileReader = new FileReader();
        fileReader.onload = function(e) {
            $("#targetLayer1").html('<img style="margin-bottom:35px;" id="sign_img" name="sign_img" src="' + e.target.result + '" width="190px" height="100px" alt="Signature Image" />');
            $("#targetLayer1").css('opacity', '0.7');
            $(".icon-choose-image").css('opacity', '0.5');
        }
        fileReader.readAsDataURL(objFileInput.files[0]);
    }
}

function IsPhyHand() {
    var PhyHand = $("#sel_ph").val();
    $("#PhyHandTyp").val("");
    $("#PhyHandTyp").prop("disabled", true);
    if (PhyHand == 'y') {
        $("#PhyHandTyp").prop("disabled", false);
    }
}

function CheckboxSelectDeselect(ArrayOfCheckbox) {
    var checkboxes = document.getElementsByName(ArrayOfCheckbox);
    var button = document.getElementById('toggle');

    if (button.value == 'Select All') {
        button.value = 'Deselect All';
        for (var i in checkboxes) {
            checkboxes[i].checked = 'FALSE';
        }
    } else {
        button.value = 'Select All';
        for (var i in checkboxes) {
            checkboxes[i].checked = '';
        }
    }
}