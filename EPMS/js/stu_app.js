//---------------------------------------------------------PERSONAL DETAILS SAVE-------------------------------------------------------//
function stage1()
{
	document.personal.txt_stage1.value="yes";
	document.personal.action="stud_form_save.php?mode=edit";
	return true();
} 
//---------------------------------------------------------EDUCATIONAL DETAILS SAVE-------------------------------------------------------//
function edu_save()
{
	document.education.action="reg_edu_save.php";
	return true();
} 
//---------------------------------------------------------COURSE DETAILS SAVE-------------------------------------------------------//
function stage3()
{
	//getting count of ele selected values
	/* var cnt1 = 0;
	var ele=document.getElementById("chk_sub_ele[]");
	for (var i = 0; i < ele.options.length; i++)
	{
		if(ele.options[i].selected)
		{
			 cnt1++;
		}
	}
	//checking max & min count for ele
	var op_min_e=document.course.opmin.value;
	var op_max_e=document.course.opmax.value;
	if(cnt1 > op_max_e)
	{
		alert("You cannot select more than "+ op_max_e +" values in Elective");
		return false;
	}
	if(cnt1 < op_min_e)
	{
		alert("Please select minimum "+ op_min_e +" values in Elective");
		return false;
	} */
	//getting count of optional selected values
	/* var cnt2 = 0;
	var opt=document.getElementById("chk_sub_opt[]");
	for (var i = 0; i < opt.options.length; i++)
	{
		if(opt.options[i].selected)
		{
			cnt2++;
		}
	}
	//checking max & min count for optional
	var op_min_a=document.course.opmin_a.value;
	var op_max_a=document.course.opmax_a.value;
	if(cnt2 > op_max_a)
	{
		alert("You cannot select more than "+ op_max_a +" values in Optional");
		return false;
	}
	if(cnt2 < op_min_a)
	{
		alert("Please select minimum "+ op_min_a +" values in Optional");
		return false;
	}
	//getting count of MIL selected values
	var cnt3 = 0;
	var mil=document.getElementById("chk_sub_mil[]");
	for (var i = 0; i < mil.options.length; i++)
	{
		if(mil.options[i].selected)
		{
			cnt3++;
		}
	}
	//checking max & min count for MIL
	var op_min_m=document.course.opmin_m.value;
	var op_max_m=document.course.opmax_m.value;
	if(cnt3 > op_max_m)
	{
		alert("You cannot select more than "+ op_max_m +" values in MIL");
		return false;
	}
	if(cnt3 < op_min_m)
	{
		alert("Please select minimum "+ op_min_m +" values in MIL");
		return false;
	} */
	document.course.txt_stage3.value="yes";
	document.course.action="stud_form_save.php?mode=edit";
	return true();
} 
//---------------------------------------------------------DOCUMENT UPLOADS SAVE-------------------------------------------------------//
function doc_save()
{
	document.documents.action="doc_upload_save.php";
	return true();
} 
//----------------------------------------------------------------SHOW TAB--------------------------------------------------------------//
function showStuff(element)  
{
		var tabContents = document.getElementsByClassName('tabContent');
    for (var i = 0; i < tabContents.length; i++) { 
        tabContents[i].style.display = 'none';
    }
    
    var tabContentIdToShow = element.id.replace(/(\d)/g, '-$1');
	document.getElementById(tabContentIdToShow).style.display = 'block'; 
}
$(document).ready(function() {
        $('#showmenu').click(function() {
                $('.menu').slideToggle("fast");
        });
    });	

//---------------------------------------------------------SAME AS PERMANENT ADDR-------------------------------------------------------//
function filladd(f) 
{
		if(f.chk_same.checked == true) 
		{
			var Addr1 = $("[name='Addr1']").val();
			var Addr1P = $("[name='Addr1P']").val(Addr1);
			var Addr2 = $("[name='Addr2']").val();
			var Addr2P = $("[name='Addr2P']").val(Addr2);
			var Addr3 = $("[name='Addr3']").val();
			var Addr3P = $("[name='Addr3P']").val(Addr3);
			var Place = $("[name='Place']").val();
			var PlaceP = $("[name='PlaceP']").val(Place);
			var Pin = $("[name='Pin']").val();
			var PinP = $("[name='PinP']").val(Pin);
		}
		else
		{
			var Addr1P = $("[name='Addr1P']").val('');
			var Addr2P = $("[name='Addr2P']").val('');
			var Addr3P = $("[name='Addr3P']").val('');
			var PlaceP = $("[name='PlaceP']").val('');
			var PinP = $("[name='PinP']").val('');
		}
} 