<!DOCTYPE html>
<html lang="en">
<head>
    <title>Program One</title>
</head>
<style>
    input{
        box-sizing: border-box;
        padding: 14px 16px;
        border-radius: 12px;
        font-size:16px;
    }
    h1{
        text-align: center;
        background-color: bisque;
    }

</style>
<body>
    <div>
    <form action="" method="POST" >
    <h1>Student Grade Calculator</h1>
    <label>ENTER YOUR NAME:</label>
    <input type="text" name="name" placeholder="Name"><br><br>

     <label>ENTER PHYSICS MARKS:</label>
    <input type="tel" name="mark1" placeholder="Marks"><br><br>

    <label>ENTER CHEMISTRY MARKS:</label>
    <input type="tel" name="mark2" placeholder="Marks"><br><br>

    <label>ENTER MATH MARKS:</label>
    <input type="tel" name="mark3" placeholder="Marks"><br><br>

    <label>ENTER ENGLISH MARKS:</label>
    <input type="tel" name="mark4" placeholder="Marks"><br><br>

    <label>ENTER BIOLOGY MARKS:</label>
    <input type="tel" name="mark5" placeholder="Marks"><br><br>

    <input type="submit" name="submit">
    </form>
</div>

    <?php 
    if(isset($_POST['submit'])){
        $name=(float)$_POST['name'];
        $m1=(float)$_POST['mark1'];
        $m2=(float)$_POST['mark2'];
        $m3=(float)$_POST['mark3'];
        $m4=(float)$_POST['mark4'];
        $m5=(float)$_POST['mark5'];
    
    $total=$m1+$m2+$m3+$m4+$m5;

    $per=($total/500)*100;


    if($per>=90 ){
        $grade="GRADE A";
    }
    else if($per>=75 && $per<=89){
        $grade="GRADE B";
    }
     else if($per>=60 && $per<=75){
        $grade="GRADE C";
    }
     else if($per>=40 && $per<=59){
        $grade="GRADE D";
    }
     else {
        $grade="Fail";
    }

    echo"<h3>Result</h3>";
    echo"Name:".htmlspecialchars($_POST['name'])."<br>";
    echo"Total Marks:".$total."/500"."<br>";;
    echo"Percentage".$per."%"."<br>";
    echo"Grade:".$grade."<br>";
    }


        ?>

    
</body>
</html>