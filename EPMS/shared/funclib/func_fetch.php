<?php
function get_val($str,$column_name)
{
	global $conn;
	$resultstr=$conn->query($str);//. " limit 1");
	if($resultstr)
	{
		while($myrow1=mysqli_fetch_array($resultstr))
		{
			 $m_name=$myrow1[$column_name];
		}
	}
	return $m_name;
}

function get_val_new($str,$column_name)
{
	if($pro_mode=="Dev"){ echo $str; }
	global $conn;
	$resultstr=$conn->query($str);
	$row_cnt=mysqli_num_rows($resultstr);
	if($row_cnt!=0)
	{
		while($myrow1=mysqli_fetch_array($resultstr))
		{
			$m_name=$myrow1[$column_name];
		}
	}
	else
	{
		$m_name="ERS";
	}
	return $m_name;
}

function fexecute($sql_s)
{   
	global $conn;
	$result=$conn->query($sql_s);
	return $result;
}

// function fexecute($sql_s) {
//     global $conn;
    
//     // Execute query
//     $result = $conn->query($sql_s);
    
//     // Check for errors
//     if (!$result) {
//         // Log the error and SQL query
//         error_log("SQL Error: " . $conn->error . "\nQuery: " . $sql_s, 3, "/error_log.txt"); // Specify the path to your log file.
        
//         // Optionally, return or print the error message for debugging
//         echo "SQL Error: " . $conn->error . "<br>Query: " . $sql_s;
        
//         return false; // Query failed
//     }
    
//     return $result; // Query successful
// }


function farray_fetch($result)
{
	global $conn;
	$rslt=mysqli_fetch_array($result);
	return $rslt;
}

function farray_fetch_assoc($result)
{
	global $conn;
	$rslt=mysqli_fetch_assoc($result);
	return $rslt;
}

function fnum_rows($result)
{
	global $conn;
	$rslt=mysqli_num_rows($result);
	return $rslt;
}

function freal_escape($conn,$string)
{
	global $conn;
	$rslt=mysqli_real_escape_string($conn,$string);
	return $rslt;
}

function get_guid($entrop=false)
{
	$guid=uniqid(rand(),$entrop);
	return $guid;
}

function F_db_close($conn) 
{
	return mysqli_close($conn);
}

function change_log($u_id,$sql_update,$activity_id,$activity_for)
{
	global $conn;
	date_default_timezone_set('Asia/Kolkata');
	$upd_date=date('Y-m-d h:i:sa');
	$query=mysqli_real_escape_string($conn,$sql_update);
	$sql_change="Insert into CtChangeLog values('','$u_id','$upd_date','$query','$activity_id','$activity_for')";
	$res_change=fexecute($sql_change);
}
?>