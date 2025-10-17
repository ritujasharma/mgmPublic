<?php   
// require_once("../shared/config.php");
// require_once("../shared/funclib/func_err_disp.php"); 
// require_once("../shared/funclib/func_fetch.php");
// require_once("../shared/table_config.php");	

 $dir='export';
if(!is_dir($dir))
{
mkdir($dir);
}   

//echo "text file will be generated in your project folder";
$filename='file.text';
$file=fopen('export/'.$filename,'w');
$linebreak="\r\n";
$univ_name="               Swami Ramanand Teerth Marathwada University";	
$m_header=$univ_name.$linebreak.'                           '.'DISTRICTS LIST'.$linebreak.'-------------------------------------------------------------------------'.
$linebreak.'Code'.'             '.'Name'.$linebreak.'-------------------------------------------------------------------------'.$linebreak; 

 


echo $sql="select * from Districts";
// $result=fexecute($conn,$sql);
// $row_count=F_db_num_rows($conn,$sql);

// $m_page=ceil($row_count/50);
// $m_pg_count=0;
// $m_footer=$linebreak.'                                     (Page:'.$m_pg_count.' of '.$m_page.')'.$linebreak.''.$linebreak; 


fwrite($file,$m_header);

// $m_count=0;
// while($row=farray_fetch($result))
// {
// 	$tbl_data=str_pad($row['DsCode'], 5).'            '.$row['DsName'].$linebreak;
//     $length=strlen ($tbl_data); 
// 	if($length < PTR_PAGE_WIDTH)
// 	{   
// 		if($m_pg_count+1!=$m_page)
// 		{
// 		fwrite($file,$tbl_data);
// 		$m_count++;
// 		}
		
// 		else if($m_count<PTR_PAGE_LENGTH and $m_pg_count+1==$m_page)
// 		{   fwrite($file,$tbl_data);
// 	        $m_count++;
			
// 		}
		
		
		    
// 			if($m_count>PTR_PAGE_LENGTH)
// 			{   
// 				$m_pg_count++;
// 				$m_footer=$linebreak.'                                (Page:'.$m_pg_count.' of '.$m_page.')'.$linebreak.''.$linebreak; 
// 				fwrite($file,$m_footer);
// 				fwrite($file,$m_header);
// 				$m_count=0;
// 			}
			
// 		if($m_count<PTR_PAGE_LENGTH and $m_pg_count+1==$m_page and $m_count==($row_count%50))
// 		{   
// 	        $m_space=50-$m_count;
// 			for($m_sp=0; $m_sp<$m_space; $m_sp++)
// 			{
// 				fwrite($file,$linebreak);
// 			}
// 	        $m_pg_count++;
// 			$m_footer=$linebreak.'                                (Page:'.$m_pg_count.' of '.$m_page.')'.$linebreak.''.$linebreak; 
// 			fwrite($file,$m_footer);
// 		}	
// 	}
	
// 	else if($length >= PTR_PAGE_WIDTH)
// 	{
// 		fwrite($file,$tbl_data);
// 		$m_count++;
// 			if($m_count>LAN_PAGE_LENGTH)
// 			{
// 				fwrite($file,$m_header);
// 			    $m_count=0;
// 	        }
// 	}
// }

fclose($file);
$downloadfile = 'export/file.text';
    header('Content-Description: File Transfer');
    header('Content-Type: application/octet-stream');
    header('Content-Disposition: attachment; filename='.basename($downloadfile));
    header('Expires: 0');
    header('Cache-Control: must-revalidate');
    header('Pragma: public');
    header('Content-Length: ' . filesize($downloadfile));
    ob_clean();
    flush();
    readfile($downloadfile);
    exit; 
?>