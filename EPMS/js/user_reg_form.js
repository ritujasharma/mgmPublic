$(function() {
	$("#usr_ref_form").validate({
		rules: {
			Fname: "required",
			Mname: "required",
			Lname: "required",
			MobNo: {
				required: true,
				digits: true,
				minlength: 10,
				maxlength: 10
			},
			sel_gender: "required",
			EmailId: {
				required: true,
				email: true
			}
		},
		messages: {
			Fname: "Please Enter Your Firstname...!",
			Mname: "Please Enter Your Middlename...!",
			Lname: "Please Enter Your Lastname...!",
			MobNo: {
				required: "Please Enter Your Mobile Number...!",
				digits: "Please Enter Only Digits...!",
				minlength: "Please Enter A Valid Mobile Number....!",
				maxlength: "Please Enter A Valid Mobile Number....!"
			},
			sel_gender: "Select Gender...!",
			EmailId: {
				required: "Please Enter Your Email Id...!",
				email: "Please Enter A Valid Email Id...!"
			}
		},
		submitHandler: function(form) {
			ajax_combo3('ajax_cap.php','#usr_ref_form','#main_div','#div_msg_cap','.loader_cap','usr_reg_btn');
		}
	});
});