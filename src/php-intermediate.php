<!DOCTYPE html>
<?php
	session_start();
	if (isset($_SESSION['pageviews'])) {
		echo 'Έχεις δει τη σελίδα ' . $_SESSION['pageviews'] . ' φορές.';
		++$_SESSION['pageviews'];
	} else {
		echo 'Καλώς όρισες για πρώτη φορά στη σελίδα μας!';
		$_SESSION['pageviews'] = 1;
	}
	
	$expire = time() + 60*60*24*7;
	setcookie('visited', 'true', $expire);
	if (isset($_COOKIE['visited'])){
		echo 'Welcome back!';
	} else {
		echo 'Hello, stranger';
	}
	//header("Location: ./php-redirection.php");
?>
<html lang="en">
<head>
	<meta charset="utf-8" />
	<title>PHP Intermediate</title>
</head>
<body>
	<header>
		<h1>PHP Intermediate</h1>
	</header>
	<main>
		<section>
			<h2>Εμβέλεια μεταβλητών</h2>
			<p><?php
				$a = 5;
				function foo() {
					echo("Εμβέλεια εντός συνάρτησης " . $a . "<br>");
				}
				foo();
				echo("Εμβέλεια εκτός συνάρτησης " . $a . "<br>");
				include 'b.php';
				echo("Εμβέλεια από εισηγμένο αρχείο " . $b . "<br>");
				$c = 7;
				function bar() {
					global $c;
					echo("Εμβέλεια global μεταβλητής " . $c . "<br>");
				}
				bar();
			?></p>
		</section>
		<section>
			<h2>Συναρτήσεις χειρισμού μεταβλητών</h2>
			<p><?php
				echo($a);
				echo(isset($a));
				echo(empty($a));
				unset($a);
				echo($a);
				echo(isset($a));
				echo(empty($a));
			?></p>
		</section>
		<section>
			<h2>1D - Πίνακες</h2>
			<p><?php
				$foo = array(0=>1, 1=>'bar');
				echo($foo[0]);
				echo($foo[1]);
				$foo = array(0=>1, 'bar');
				echo($foo[0]);
				echo($foo[1]);
				$foo = array('chicken'=>1, 'bar');
				echo($foo['chicken']);
				echo($foo[0]);
				$foo['joey'] = 'chandler';
				echo($foo['joey']);
				$foo[] = 'hey';
				echo($foo[1]);
			?></p>
		</section>
		<section>
			<h2>Multi-dimensional Arrays</h2>
			<p><?php
				$foo = array(
					array(1, 2, 3),
					array(4, 5, 6),
					array(7, 8, 9),
				);
				echo($foo[1][2]);
				echo($foo[2][0]);
			?></p>
		</section>
		<section>
			<h2>Delete array element</h2>
			<p><?php
				$arr = array(
					0=>0,
					1=>1,
					2=>2,
				);
				unset($arr[1]);
				echo($arr[1]);
				echo($arr[2]);
				$arr = array_values($arr);
				print_r($arr);
				echo($arr[1]);
				echo($arr[2]);
			?></p>
		</section>
		<section>
			<h2>foreach</h2>
			<p><?php
				$array = array(1, 2, 3);
				foreach($array as $value){
					$value = 0;
					echo($array[$value]);
				}
				echo($array[0]);
				$fruits = array(
					'banana' => 'yellow',
					'apple' => 'red',
				);
				foreach($fruits as $fruit => $color){
					echo($fruit . ": " . $color . "<br>");
				}
				$matrix = array (
					array(1, 2, 3),
					array(4, 5, 6),
					array(7, 8, 9),
				);
				foreach($matrix as $row){
					foreach($row as $element){
						echo("$element");
					}
					echo("<br>");
				}
			?></p>
		</section>
		<section>
			<h2>Χωρισμός αρχείων</h2>
			<p><?php
				include 'a.php';
			?></p>
		</section>
		<section>
			<h2>Συναρτήσεις αρχείων</h2>
			<p><?php
				$handle = opendir('./');
				echo("<ul>");
				while(false !== ($file = readdir($handle))){
					if ($file != "." and $file != ".."){
						echo("<li>$file</li>");
					}
					if ($file == "some-file-to-show-and-add-contents.txt"){
						file_put_contents($file, "This is some content\n\r", FILE_APPEND);
						echo("<ul><li>" . file_get_contents($file) . "</li></ul>");
					}
				}
				closedir($handle);
				echo("</ul>");
			?></p>
		</section>
		<section>
			<h2>Ανέβασμα αρχείων<h2>
			<form enctype="multipart/form-data" method="post" action="upload-file.php">
				Send this file:
				<input name="userfile" type="file" />
				<input type="submit" value="Send File"/>
			</form>
		</section>
	</main>
	<footer>
		<p><?php
			include('footer.php');
		?></p>
	</footer>
</body>
</html>