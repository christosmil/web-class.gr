<?php
	// WARNING! A proper uploader requires input sanitization and validation.
	$destination = "./lss-uploads/";
	if (!empty($_FILES)){
		$destination .= $_FILES['uploadFile']['name'];
		$filename = $_FILES['uploadFile']['tmp_name'];
		move_uploaded_file($filename, $destination);
	}
	header( 'Location: index.php' );
?>