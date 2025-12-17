<?php

	 setcookies('username','Nguyễn Văn A', 
		[
			'expires' -> time() + 3600, 
			'path' -> "/MyWeb",
			'secure' -> true,
			'httponly' = true,
		]);
	 if (isset ($_COOKIE(['username'])))
	 {
		 echo "Xin chào bạn".htmlspecialchars($_COOKIE(['username']);
	 }
	 else
	 {
		 echo "Không có cookies!";
	
	 
	 //Hủy cookies
	 setcookie('username','',time() - 3600, "/MyWeb");
	 if (isset($_COOKIE('username')))
	 {
		 echo "Xin chào bạn.".htmlspecialchars($_COOKIE['username']);
	 }
	 else
	 {
		 echo "Không có cookies";
	 }
	 
	 
?>