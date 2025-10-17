<?php
$SpclId=$_REQUEST['del_id'];
$SpclValue=$_REQUEST['spcl_value'];
$filepath = "../uploads/CropImg/";
$thumb_width = "150";						
$thumb_height = "150";	
if($SpclValue=='SavePhoto')
{
	$file_formats = array("png","jpg","jpeg","PNG","JPG","JPEG");

	$preview_width = "400";
	$preview_height = "300";

	$name = $_FILES['imagefile']['name']; // filename to get file's extension
	$size = $_FILES['imagefile']['size'];

	if (strlen($name)) 
	{
	 	$extension = substr($name, strrpos($name, '.')+1);
	 	if (in_array($extension, $file_formats)) 
	 	{ // check it if it's a valid format or not
	 		if ($size < (100 * 1024)) 
	 		{ // check it if it's bigger than  100KB Or Not
	 			$imagename = md5(uniqid() . time()) . "." . $extension;
	 			$tmp = $_FILES['imagefile']['tmp_name'];
	 				if (move_uploaded_file($tmp, $filepath . $imagename)) 
	 				{
						echo $imagename;
	 				} 
	 				else 
	 				{
	 					echo "Could not move the file";
	 				}
	 		} 
	 		else 
	 		{
	 			echo "Your image size is bigger than 100KB";
	 		}
	 	} 
	 	else 
	 	{
	 		echo "Invalid file format";
	 	}
	} 
	else 
	{
	 	echo "Please select image!";
	}
	exit();
}
if($SpclValue=='UploadCropPhoto')
{
	function resizeThumbnailImage($thumb_image_name, $image, $width, $height, $start_width, $start_height, $scale){
	
		list($imagewidth, $imageheight, $imageType) = getimagesize($image);
		 $imageType = image_type_to_mime_type($imageType);
		
		$newImageWidth = ceil($width * $scale);
		$newImageHeight = ceil($height * $scale);
		$newImage = imagecreatetruecolor($newImageWidth,$newImageHeight);
		switch($imageType) {
			case "image/gif":
				$source=imagecreatefromgif($image); 
				break;
		    case "image/pjpeg":
			case "image/jpeg":
			case "image/jpg":
				$source=imagecreatefromjpeg($image); 
				break;
		    case "image/png":
			case "image/x-png":
				$source=imagecreatefrompng($image); 
				break;
	  	}
		imagecopyresampled($newImage,$source,0,0,$start_width,$start_height,$newImageWidth,$newImageHeight,$width,$height);
		switch($imageType) {
			case "image/gif":
		  		imagegif($newImage,$thumb_image_name); 
				break;
	      	case "image/pjpeg":
			case "image/jpeg":
			case "image/jpg":
		  		imagejpeg($newImage,$thumb_image_name,100); 
				break;
			case "image/png":
			case "image/x-png":
				imagepng($newImage,$thumb_image_name);  
				break;
	    }
		chmod($thumb_image_name, 0777);
		return $thumb_image_name;
		
	}

	$filename = $_POST['filename'];

	$large_image_location = $filepath.$_POST['filename'];
	$thumb_image_location = $filepath."thumb_".$_POST['filename'];

	$x1 = $_POST["x1"];
	$y1 = $_POST["y1"];
	$x2 = $_POST["x2"];
	$y2 = $_POST["y2"];
	$w = $_POST["w"];
	$h = $_POST["h"];
	
	$scale = $thumb_width/$w;
	$cropped = resizeThumbnailImage($thumb_image_location, $large_image_location,$w,$h,$x1,$y1,$scale);//cropped image path

	$StuProfFile = pathinfo($cropped, PATHINFO_BASENAME);;
	?>
		<script>
			$("#Msg").html("Profile Uploaded Successfully...!!!");
			$("#StuProfFile").val("<? echo $StuProfFile; ?>");
			$("#ImgStuProfFile").attr("src", "<? echo $cropped; ?>");
		</script>
	<?	
}
?>