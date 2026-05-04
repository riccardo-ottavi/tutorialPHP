<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <style>
        form {
            display: flex;
            flex-direction: column;
            width: 200px;
            padding: 40px;
        }

        label {
            margin-bottom: 5px;
        }
    </style>
</head>

<body>
    <h1>Esempio</h1>
    <?php
        $numbers = array(1,2,3,4);
        foreach($numbers as $number){
            echo "$number <br>";
        }
    ?>
</body>

</html>