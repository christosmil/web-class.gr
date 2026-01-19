<?php
	$destination = "./uploaded/";
	if (!empty($_FILES)){
		$destination .= $_FILES['userfile']['name'];
		$filename = $_FILES['userfile']['tmp_name'];
		move_uploaded_file($filename, $destination);
	}
?>