<? php
//session có giá trị từ lúc bắt đầu đến khi đóng trình duyệt
//De start session dung: session_start ();
//Để đặt giá trị cho sesstion: $_SESSION['TEN BIEN'] = 'VALUE'
session_start () ;

?>
<! DOCTYPE html>
<html lang='vi'>
	<head>
		<title>Test GET Session </title>
	</head>
	<body>
	<? php
		if (isset ($_SESSION['subject'])
			echo "subject: ". $ SESSION['subject'] . "<br>" ;;
		if (isset($_SESSION['grade' ] )
			echo "Grade: " . $_ SESSION['grade'] . "<br>";
	?>
	<body>
<html>