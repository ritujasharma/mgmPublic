

function ajax_drop(url,id , nxt_id , self_id, page,form_id)
{ 
 //var data=$('#fetch_rec').serialize();
 var data=$(form_id).serialize();//alert(data);
	$.ajax({
	type: "POST",
	url: url ,
	data:data+"&id="+id+"&url="+url+"&nxt_id="+nxt_id+"&self_id="+self_id+"&page="+page,
	cache: false,
	success: function(res) {
    // alert(res);
		$(nxt_id).html(res);
	}
	});
}

   
function txt_val1(url, id,  nxt_id , self_id, page,form_id)
{
	 var data=$(form_id).serialize();
	 $.ajax({
		type: "POST",
		url: url ,
	  //  data:"id="+id+"&url="+url+"&nxt_id="+nxt_id+"&self_id="+self_id+data,
		data:data+"&id="+id+"&url="+url+"&nxt_id="+nxt_id+"&self_id="+self_id,
		cache: false,
		success: function(res) {
		 $('#result').html(res);
		}
	});     
} 

function ajax_drop1( url,id, nxt_id , self_id , page,form_id)
    {
         var data=$(form_id).serialize();
        $.ajax({
        type: "POST",
        url: url ,
        data:"id="+id+"&url="+url+"&nxt_id="+nxt_id+"&self_id="+self_id,
        cache: false,
        success: function(res) {
       // alert(res);
        // $(nxt_id).html(res);
        var $container = $(res);
        $("#StrCode").html($container.find('#StrCode'));
        $("#EmCode").html($container.find('#EmCode'));

        }
        });
   }


   function ajax_drop2( url,id, nxt_id1 , nxt_id2 , self_id , page,form_id)
    {
      
		 var data=$(form_id).serialize();  //alert(data);
        $.ajax({
        type: "POST",
        url: url ,
        data:data+"&id="+id+"&url="+url+"&nxt_id1="+nxt_id1+"&nxt_id2="+nxt_id2+"&self_id="+self_id,
        cache: false,
        success: function(res) {
        //alert(res);
        // $(nxt_id).html(res);
       var $container = $(res);
       $(nxt_id1).html($container.find(nxt_id1));
      $(nxt_id2).html($container.find(nxt_id2));

        }
       });
   } 


function ajax_submit(url,id,nxt_id , self_id, page){
 var data=$('#fetch_rec').serialize();
check_empty();
$('#loadimage').show();
 $.ajax({
        type: "POST",
        url: url ,
        
        data:data+"&id="+id+"&url="+url+"&nxt_id="+nxt_id+"&self_id="+self_id,
        cache: false,
        success: function(res) {
          $('#loadimage').hide(); 
           alert(res);

     
        }
        });
}
$(function () {
    $('select[multiple].active.3col').multiselect({
        columns: 1,
         // placeholder: 'Select States',
        //search: true,
        /* searchOptions: {
            'default': 'Search States'
        }, */
        selectAll: true
    });

});

function check_status(status)       //check student absent status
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
        document.getElementById(res).value="A";
        document.getElementById(res2).value="A";
        document.getElementById(res).readOnly=true;
    }
    else
    {
        document.getElementById(res).value="";
        document.getElementById(res2).value="P";
        document.getElementById(res).readOnly=false;
    }
}

function validate(marks,e) // to validate marks on enter key
{   
    var code = e.which;
    var currentTabIndex = document.activeElement.tabIndex;
    var maxTabIndex = document.fetch_rec.maxtab.value;
    var txtmarks = marks;
    var txt_mark = "txt_mark_";
    var res= txt_mark+txtmarks;
    var txt = document.getElementById(res).value;
    var maxmarks = parseInt(document.fetch_rec.max_mark.value);
    var marktype = document.fetch_rec.marktype.value; 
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
            {   if (txt.match(regex))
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
function disableEnterKey(e) //to prevent form submit on enter key
{
     var key;      
     if(window.event)
          key = window.event.keyCode; //IE
     else
          key = e.which; //firefox      

     return (key != 13);
} 