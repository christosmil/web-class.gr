<DOCTYPE html>
<html lang = "en">
<head>
	<meta charset="utf-8" />
	<title>LSS Uploader</title>
	<link rel="stylesheet" href="./style.css" />
</head>
<body>
	<header>
		<h1>LSS Uploader</h1>
	</header>
	<main>
		<article>
			<h2>What is this about?</h2>
			<p>This is the ultimate file uploader: Legendary Super Saiyan (LSS) Uploader. You can upload anything. You can view a list of everything that has been uploaded. You can download everything that has been uploaded.</p>
		</article>
		<article>
		<h2>LSS Uploader</h2>
			<p class="infoText">Upload your file (up to 2MB).</p>
			<form enctype="multipart/form-data" method="post" action="uploader.php">
				<fieldset>
					<legend>LSS</legend>
					<input name="uploadFile" type="file" />
					<input class="button" type="submit" value="Upload" />
				</fieldset>
			</form>
		</article>
		<article>
			<h2>LSS Viewer</h2>
			<p class="infoText">View the list of everyone's uploaded files.</p>
			<ul class="listFiles">
				<?php
					$uploadFolder = "./lss-uploads/";
					$uploads = opendir($uploadFolder);
					while(($file = readdir($uploads)) !== false) {
						if($file == ".." || $file == ".") continue;
				?>
				<li>
				<?php
						echo $file;
				?>
				</li>
				<?php
					}
					closedir($uploads);
				?>
			</ul>
		</article>
		<article>
			<h2>LSS Downloader</h2>
			<p class="infoText">Download a file.</p>
			<p>Available files:</p>
			<ul class="listFiles">
				<?php
					$uploadFolder = "./lss-uploads/";
					$uploads = opendir($uploadFolder);
					while(($file = readdir($uploads)) !== false) {
						if($file == ".." || $file == ".") continue;
				?>
				<li><a href="./
				<?php 
						echo($uploadFolder . $file);
				?>
				">
				<?php
						echo $file;
				?></a></li>
				<?php
					}
					closedir($uploads);
					//header( 'Location: index.php' );
				?>
			</ul>
		</article>
	</main>
	<footer>
		<a rel="license" href="http://creativecommons.org/licenses/by-sa/4.0/"><img alt="Creative Commons License" style="border-width:0" src="https://i.creativecommons.org/l/by-sa/4.0/88x31.png" /></a>This work is licensed under a <a rel="license" href="http://creativecommons.org/licenses/by-sa/4.0/">Creative Commons Attribution-ShareAlike 4.0 International License</a>.
	</footer>
</body>
</html>