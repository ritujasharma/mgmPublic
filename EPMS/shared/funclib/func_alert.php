<?
						//****This page consists of functions regarding ALERT messages****//
						
//===================================================================================================================================//
//                                             FUCTION ALERT_SUCESS                                                                  //
//===================================================================================================================================//
//  Created By  :-                                                                                                                   //
//  Created Date:- 25/06/2012                                                                                                        //
//  Modify By   :-                                                                                                                   //
//  Modify Date :-                                                                                                                   //
//  Discription :- This is the function that is use for give the alert message about the data inserted sucessfully.                  //
//                 In this function we have 2 parameter where parameter having its own meanign.                                      //
//                 Sach as,                                                                                                          //
//                 ===========================================================================================                       //
//                 $message  :- It is variable which is used for store the custome message that will shown to user.                  //
//                 $location :- It is variable which is used for store the location of page that will apear                          //
//                              sucessfull complitions.                                                                              //
//===================================================================================================================================//
function alert_sucess($location, $message)
{?>
    <script language="Javascript">
    alert('<? echo $message;?>'); 
	document.location="<? echo $location;?>";
    </script>
<?}

function alert_fail($location, $message)
{?>
    <script language="Javascript">
    alert('<? echo $message;?>'); 
    document.location="<? echo $location;?>";
    </script>
<?}

function new_alert($icon, $title, $msg, $color, $btn, $location, $btn2, $location2, $focus, $empty, $action)
{
?>
<script>
    $("#<?echo $focus;?>").focus();
    $("#<?echo $empty;?>").val("");
</script>
<script>
	$.alert({
		icon: '<? echo $icon;?>',
		title: '<? echo $title;?>',
		content: '<? echo $msg;?>',
		type: '<? echo $color;?>',
		typeAnimated: true,
		buttons: {
			'<? echo $btn;?>': function () {
				<?if($location!=''){?>
				document.location="<? echo $location;?>";
				<? } ?>
				<?if($action=='1'){?>
					window.close();
				<? } ?>
			}
			<?if($btn2!=""){?>
			,'<? echo $btn2;?>': function() {
				<?if($location2!=''){?>
				document.location="<? echo $location2;?>";
				<? } ?>
			}
			<?}?>
		}
	});
</script>
<?}

function confirm_alert($msg,$color,$func)
{
?>
<script>
$.confirm({
    title: 'Confirm!',
    content: '<? echo $msg;?>',
	type: '<? echo $color;?>',
    buttons: 
	{
        Yes: function () {
			<? echo $func; ?>
        },
        No: function () {
			return false;
        }
    }
});
</script>
<? 
}
?>