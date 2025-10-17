<?
				//****This page consists of functions regarding SECURITY like chk dupl, sql injection, block login & etc.****//
//==========================================================================================================================================	
function chk_available1($tablename,$chk_field1,$user_value1,$chk_field2,$user_value2)
{
global $conn;
$sqltest="select * from $tablename where $chk_field1='$user_value1' AND $chk_field2='$user_value2'";
$result_test=$conn->query($sqltest);
if(!mysqli_num_rows($result_test))
    {
        $flag=0;
    }
    else
    {
        $flag=1;
    }
    return $flag;
}

function chk_notavail($table,$field)
{
    return true;
}

//==========================================================================================================================================//	

function sql_call($string,$message,$location)
{
	$string_upper=strtoupper($string);
	$pos=strpos($string_upper,"'");
	if($pos==true)
	{
		alert_fail($location,$message);
		die();
	}
	$m_pos=strpos($string_upper,"=");
	if($m_pos==true)
	{
		alert_fail($location,$message);
		die();
	}
		
	$string_expld=explode(" ",$string_upper);
	$sql_keywords=array("SELECT","INSERT","UPDATE","DELETE","LIKE","OR","=","<SCRIPT>","<",">");
	$result=array_intersect($string_expld,$sql_keywords); 
	//print_r($result);
	if(!$result=="")
	{
		alert_fail($location,$message);
		die();
	}	
}

//==================================================================================================================================//
//                                             Function chk_attempt                                                                 //
//==================================================================================================================================//
//	Created By  :- Snehal																											//
//  Created Date:- 19/12/2015                                                                                                   	//              //
//  Modify By   :-                                                                                                                  //
//  Modify Date :-                                                                                                                  //
//  Discription :- This is the function that is use for how many times user attempt wrong login.                                    //
//                 In this function we have to pass total 2 parameter where each parameter having its own meanign.                  //
//                 Sach as                                                                                                          //
//                 ===========================================================================================                      //
//                 $table_name :- It is the NAME of database table                                                                  //
//                 $attempt    :- Its stores no of attempts done by user                                      						//
//===================================================================================================================================//	                																													//
function chk_attempt($table_name,$attempt)
{
	global $conn;
	if($attempt>5)
	{
		$ip_address=$_SERVER['REMOTE_ADDR'];
		$ip_sql="select ip_addr from $table_name where ip_addr='$ip_address'";
		$ip_result=fexecute($ip_sql);
		$row_cnt = fnum_rows($ip_result);
		if($row_cnt==0)
		{
			$deny_sql="insert into $table_name(ip_addr,denied_time)values('$ip_address',now())";
			fexecute($deny_sql);
		}
	}
}

//===================================================================================================================================//
//                                             Function block_login                                                                  //
//===================================================================================================================================//                                                                                                                  //
//  Created By  :- Snehal
//  Created Date:- 19/12/2015                                                                                                                 //
//  Modify By   :-                                                                                                                   //
//  Modify Date :-                                                                                                                   //
//  Discription :- This is the function use to limit the wrong login, then session experid for next 15 minutes.                                //
//                 In this function we have to pass total 2 parameter where each parameter having its own meanign.                   //
//                 Sach as                                                                                                           //
//                 ===========================================================================================                       //
//                 $table_name  :- It is the NAME of database table                                                                  //
//                 $err_disp    :- It is the page at where we write code for session experied.                                       //
//                																													 //
//===================================================================================================================================//	
function block_login($table_name,$err_disp)
{
	global $conn;
	$ip_address=$_SERVER['REMOTE_ADDR'];
	$ip_sql="select denied_time,CURRENT_TIMESTAMP,ip_addr from $table_name where ip_addr='$ip_address'";
	$ip_result=fexecute($ip_sql);
	$ip_row=farray_fetch($ip_result);
	$ip_addr=$ip_row['ip_addr'];
	$denied_time=$ip_row['denied_time'];
	$CURRENT_TIMESTAMP=$ip_row['CURRENT_TIMESTAMP'];
	$interval_sql = "SELECT TIMESTAMPDIFF(MINUTE,'$denied_time','$CURRENT_TIMESTAMP')from $table_name where ip_addr='$ip_address'";
	$interval_result=fexecute($interval_sql);
	$interval_row=farray_fetch($interval_result);
	$interval=$interval_row["TIMESTAMPDIFF(MINUTE,'$denied_time','$CURRENT_TIMESTAMP')"];
	if(($interval<15) and ($ip_addr==$ip_address))
	{
		include($err_disp);
	}
	else
	{
		$ip_delete_sql="delete from $table_name where ip_addr='$ip_address'";
		$ip_delete_result=fexecute($ip_delete_sql);
	}
}
//======================================================================================================================================================================================
//                                             Function chk_duplicate                                                                   //
//===================================================================================================================================//
// This function is used for checking duplicate values.						         	
// Author		:		Mangesh Sawant													
// subroutine	:		chk_weightage													
// Parameters	:-	(are as follows)													
// 1. $sql		: query to fetch data from database						
//===================================================================================================================================//	
function chk_duplicate($sql,$page)
{
global $conn;
$result_test=fexecute($sql);
if(!fnum_rows($result_test))
{
	$flag=0;
}
else
{
	$flag=1;
	alert_fail($page,"Name Already Exists");	
}
return $flag;
}

//===================================================================================================================================//
//                                             FUCTION CHECK_DATE                                                                    //
//===================================================================================================================================//
//  Created By  :-                                                                                                                   //
//  Created Date:- 29/05/2012                                                                                                        //
//  Modify By   :-                                                                                                                   //
//  Modify Date :-                                                                                                                   //
//  Discription :- This is the function that is use for check the CURRENT DATE in a UNIX TIME SPAN.                                  //
//                 In this function we have to only 1 parameter where parameter having its own meanign.  Such as,                    //
//                 $chkdate  :- It is variable which is used for store the CURRENT DATE & Convert into UNIX Time Span.               //
//                              This fuction will help us to store the current date in a databse easily.                              //
//===================================================================================================================================//
function check_date($chkdate)
{     
    $chkdate=strftime('%y/%m/%d', strtotime($chkdate));  
    return $chkdate;
}

function GetBrowser(){
    $agent=$_SERVER['HTTP_USER_AGENT'];
    if( preg_match('/MSIE (\d+\.\d+);/', $agent) ) {
        $Browser="IE";
    } else if (preg_match('/Chrome[\/\s](\d+\.\d+)/', $agent) ) {
        $Browser="Chrome";
    } else if (preg_match('/Edge\/\d+/', $agent) ) {
        $Browser="Edge";
    } else if ( preg_match('/Firefox[\/\s](\d+\.\d+)/', $agent) ) {
        $Browser="Firefox";
    } else if ( preg_match('/OPR[\/\s](\d+\.\d+)/', $agent) ) {
        $Browser="Opera";
    } else if (preg_match('/Safari[\/\s](\d+\.\d+)/', $agent) ) {
        $Browser="Safari";
    }

    return $Browser;
}
?>