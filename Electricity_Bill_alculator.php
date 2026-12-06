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
    <h1>Electricity Bill Calculator</h1>
    <label>ENTER YOUR NAME:</label>
    <input type="text" name="name" placeholder="Name"><br><br>

     <label>ENTER UNIT MARKS:</label>
    <input type="tel" name="UNIT" placeholder="Marks"><br><br>


    <input type="submit" name="submit">
    </form>
</div>

    <?php 
    if(isset($_POST['submit'])){
        $name=(float)$_POST['name'];
        $unit=(float)$_POST['UNIT'];
        $unit3=100;

        $unit2=$unit-100;

    if($unit<=100){
        $bill=$unit*3;
    }
    else if($unit2<100 && $unit3=100|| $unit>100){
        $bill=($unit3*3)+($unit2*5);
    }
    else if($unit2>=100 && $unit3=100){
        $unit4=$unit2-100;
        $bill=$unit4*8+$unit3*3+500;
    }

    echo"<h3>Result</h3>";
    echo"Name:".htmlspecialchars($_POST['name'])."<br>";
    echo"Total Unit:".$unit."<br>";
    echo"Total Bill:".$bill."<br>";
    }
        ?>   
</body>
</html>