function disableEnterKey(e)	//to prevent form submit on enter key
{
     var key;      
     if(window.event)
          key = window.event.keyCode; //IE
     else
          key = e.which; //firefox      

     return (key != 13);
} 
function check_status(status)		//check student absent status
{
	var txtmarks = status;
	var txt_check = "txt_check_";
	var txt_mark = "txt_mark_";
	var txt_status = "txt_status_";
	var res= txt_mark + txtmarks;
	var res1= txt_check + txtmarks;
	var res2= txt_status + txtmarks;
	var check_status=document.getElementById(res1).checked;
	if(check_status==true)
	{
		document.getElementById(res).value="Ab";
		document.getElementById(res2).value="Ab";
		document.getElementById(res).readOnly=true;
	}
	else
	{
		document.getElementById(res).value="";
		document.getElementById(res2).value="P";
		document.getElementById(res).readOnly=false;
	}
}
function validate(marks,e,marktype) // to validate marks on enter key
{	
//alert(marktype);
	var code = e.which;//alert(code);
	var currentTabIndex = document.activeElement.tabIndex; 
	var maxTabIndex = document.fetch_rec.maxtab.value; 
	var txtmarks = marks;   
	var txt_mark = "txt_mark_";
	var res= txt_mark+txtmarks;
	var txt = document.getElementById(res).value; //alert(txt);
	var maxmarks = parseInt(document.fetch_rec.max_mark.value);//alert(maxmarks);
	//var marktype = document.fetch_rec.marktype.value; 
	//var marktype =a; alert(a);//replace marktype with a
	var regex=/^[0-9]+$/;
	
		if(code==9)//not going forward if tab is pressed
		{
			$("[tabindex='" + (currentTabIndex - 1) + "']").focus();
		}
	
		if(currentTabIndex==maxTabIndex && code==13 && txt.match(regex) && marktype=="M") //to save the marks on enter key
		{
			var v=confirm("Would you like to save the marks?");
			if(v==true)
			{
				document.fetch_rec.submit(mark_save());
			}
			else
			{
				
			}
		}
		
		if(currentTabIndex==maxTabIndex && code==13 && !txt.match(regex) && marktype!="M")
		{
			var v=confirm("Would you like to save the marks?");
			if(v==true)
			{
				document.fetch_rec.submit(mark_save());
			}
			else
			{
				
			}
		}
		
		if (code==13 || code==40) 
		{
			if(marktype=="M")
			{	
				if (!txt.match(regex))
				{
					alert("Marks Should Be Numeric Only...!");
					var x = document.getElementById(res);
					x.value="";
				}
				else if(txt > maxmarks) 
				{
					alert("Cant Enter Marks More than " + maxmarks);
					var x = document.getElementById(res);
					x.value="";
				}
				else if(txt == "") 
				{
					var xy = document.getElementById(res);
					//xy.value="0";
					xy.value="";
					$("[tabindex='" + (currentTabIndex + 1) + "']").focus();
				}
				else
				{
					$("[tabindex='" + (currentTabIndex + 1) + "']").focus();
					return true;
				}
			}
			else
			{	if (txt.match(regex))
				{
					alert("Grades Should Be Alphabates Only...!");
					var x = document.getElementById(res);
					x.value="";
				}
				else if(txt == "") 
				{
					//document.getElementById(res).value="C";	
					document.getElementById(res).value="";	
					$("[tabindex='" + (currentTabIndex + 1) + "']").focus();
				}
				else
				{
					$("[tabindex='" + (currentTabIndex + 1) + "']").focus();
					return true;
				}
			} 
		} 
}
function query_str()
{
	document.fetch_rec.action="tripura_add_marks_app.php?course=$course&subject=$subject";
	return true;
} 

function search()
{  
	document.fetch_rec.mode.value="search";
    document.fetch_rec.action="tripura_add_marks_app.php"; 
    return true; 
} 