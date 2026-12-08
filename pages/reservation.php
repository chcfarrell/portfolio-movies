<?php 
echo "Your reservation is confirmed.";
echo htmlspecialchars($_POST['fname'], ENT_QUOTES, 'UTF-8') ; 
echo htmlspecialchars($_POST['lname'], ENT_QUOTES, 'UTF-8');<br>
echo htmlspecialchars($_POST['email'], ENT_QUOTES, 'UTF-8');<br>
echo htmlspecialchars($_POST['phone'], ENT_QUOTES, 'UTF-8'); 
echo "Guests:";<br>
echo htmlspecialchars($_POST['seats'], ENT_QUOTES, 'UTF-8');<br>
echo htmlspecialchars($_POST['guests'], ENT_QUOTES, 'UTF-8');<br>
echo "Additional Info:";<br>
echo htmlspecialchars($_POST['additional'], ENT_QUOTES, 'UTF-8');
?>
