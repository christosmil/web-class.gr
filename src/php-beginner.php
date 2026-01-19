<!DOCTYPE html>
<html lang="en">
	<head>
		<meta charset="utf-8">
		<title>
			<?php
				echo ":-)";
			?>
		</title>
	</head>
	<body>
		<main>
			<p><?php
				echo "Hello, world!";
			?></p>
			<p><?php
				$a = "Hello, ";
				$b = "world!";
				echo $a;
				echo $b;
			?></p>
			<p><?php
				$a = "Hello, ";
				echo $a;
				$a = 5;
				echo $a;
			?></p>
			<p><?php
				$a = "5";
				$b = 7;
				echo $b - $a;
				$a = " Χαίρε, κόσμε!";
				echo $a;
			?>
			</p>
			<p><?php
				$a = "world";
				echo "Hello, $a! ";
				echo 'Hello, $a!';
			?></p>
			<p><?php
				echo "Hello, " . "world! ";
				echo 1 . 2 . "\r\n";
				echo 1.2 . "\r\n";
				echo str_shuffle("Hello");
				$a = " Hello, ";
				echo $a;
				$a .= "world!\r\n";
				echo $a;
			?></p>
			<p><?php
				$a = 5;
				echo $a;
				++$a;
				echo $a;
				--$a;
				echo $a;
				echo $a++;
				echo ++$a;
			?></p>
			<p><?php
				echo "1" / "2";
				echo 1 . 2;
				$a = 5;
				echo "$a";
				$b = 5;
				echo "$b" - $b;
				$c = 5;
				echo '$c' . $c;
			?></p>
			<p><?php
				$a = "hello";
				if ($a == "hello") {
					echo '$a is hello';
				} else {
					echo '$a is not hello';
				}
				if ($a == 5) {
					echo "Hello!";
				} else {
					echo "Goodbye";
				}
			?></p>
			<p><?php
				$a = 9.9999999999999999;
				switch ($a) {
					case 5:
						echo "a is 5\n\r";
						break;
					case 10:
						echo "a is 10\n\r";
						break;
					case 15:
						echo "a is 15\n\r";
						break;
					default:
						echo "a is neither 5, nor 10, nor 15\n\r";
				}
				switch ($a) {
					case 5:
						echo "a is 5\n\r";
					case 10:
						echo "a is 10\n\r";
					case 15:
						echo "a is 15\n\r";
					default:
						echo "a is neither 5, nor 10, nor 15\n\r";
				}
			?></p>
			<p><?php
				for ($i = 0; $i < 5; ++$i) {
					echo "Hello, world! ";
				}
				$i = 0;
				while ($i < 5) {
					echo "Hello, world! ";
					++$i;
				}
				$i = 0;
				do {
					echo "Hello, world! ";
					++$i;
				} while ($i < 0);
			?></p>
			<form action = "php-beginner.php" method="post">
				<p><label for="text">Text: </label>
				<input type="text" id="text" name="foo" /></p>
				<p><input type="submit" value="Στείλε"></p>
			</form>
			<p>Πληκτρολόγησες: <?php
				echo $_POST['foo'];
			?>!</p>
			<p><?php
				function add($a, $b) {
					$c = $a + $b;
					return $c;
				}
				echo "The sum of 3 and 5: " . add(3, 5);
			?></p>
			<p><?php
				function avg($a, $b) {
					return ($a + $b)/2;
				}
				echo "The average of 3, 5: " . avg (3, 5);
				echo "\r\n";
				echo "The average of 1, 9: " . avg (1, 9);
			?></p>
			<p><?php
				function isPrime($a) {
					for ($i = 2; $i < sqrt($a); ++$i) {
						if ($a % $i == 0) {
							return false;
						}
					}
					return true;
				}
				$someNumber = 8589935681;
				if (isPrime($someNumber)) {
					echo "$someNumber is prime number.";
				}
			?></p>
			<p><?php
				function makeCoffee($type = "frappe", $milk = true) {
					$str = "Making a cup of $type";
					if ($milk) {
						$str .= " with milk";
					}
					$str .= ".\r\n";
					return $str;
				}
				echo makeCoffee("espresso");
			?></p>
		</main>
		<footer>
			<p>&copy; Learning PHP...</p>
		</footer>
	</body>
</html>