<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Roman   To Interger</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            max-width: 500px;
            margin: 50px auto;
            padding: 20px;
            background-color: #f5f5f5;
        }
        .container {
            background: white;
            padding: 30px;
            border-radius: 10px;
            box-shadow: 0 0 10px rgba(0,0,0,0.1);
        }
        .form-group {
            margin-bottom: 20px;
        }
        label {
            display: block;
            margin-bottom: 8px;
            font-weight: bold;
            color: #333;
        }
        input[type="text"] {
            width: 100%;
            padding: 10px;
            border: 2px solid #ddd;
            border-radius: 5px;
            font-size: 16px;
            box-sizing: border-box;
        }
        input[type="submit"] {
            background: #007bff;
            color: white;
            padding: 12px 30px;
            border: none;
            border-radius: 5px;
            cursor: pointer;
            font-size: 16px;
            font-weight: bold;
            width: 100%;
        }
        input[type="submit"]:hover {
            background: #0056b3;
        }
        .result-box {
            background: #f8f9fa;
            border: 2px solid #dee2e6;
            border-radius: 5px;
            padding: 15px;
            margin-top: 20px;
        }
        .examples {
            margin-top: 25px;
            padding: 15px;
            background: #e9ecef;
            border-radius: 5px;
            font-size: 14px;
            color: #495057;
        }
        .examples strong {
            color: #333;
        }
        .error {
            color: #dc3545;
            background: #f8d7da;
            border: 1px solid #f5c6cb;
            padding: 10px;
            border-radius: 5px;
            margin-top: 15px;
        }
    </style>
</head>
<body>
    <div class="container">
        <h2 style="text-align: center; color: #333; margin-bottom: 30px;">Roman To Interger</h2>
        
        <form action="" method="POST">
            <div class="form-group">
                <label for="roman">Nhập chữ số la mã</label>
                <input type="text" name="roman" id="roman" 
                       value="<?php echo isset($_POST['roman']) ? htmlspecialchars($_POST['roman']) : 'XX'; ?>" />
            </div>
            
            <div class="form-group">
                <input type="submit" value="Convert" name="convert" />
            </div>
        </form>

        <?php
        $result = "";
        $error = "";

        if(isset($_POST['convert']) && isset($_POST['roman'])) {
            $romanInput = trim($_POST['roman']);
            
            if(empty($romanInput)) {
                $error = "";
            } else {
                $conversionResult = romanToInteger($romanInput);
                
                if($conversionResult === false) {
                    $error = " '".htmlspecialchars($romanInput)."'";
                } else {
                    $result = $conversionResult;
                }
            }
        }

        if(isset($result) && $result !== "" && $result !== false): ?>
            <div class="result-box">
                <strong></strong><br>
                <div style="font-size: 24px; font-weight: bold; color: #007bff; margin-top: 10px;">
                    <?php echo $result; ?>
                </div>
            </div>
        <?php endif; ?>

        <?php if(isset($error) && $error !== ""): ?>
            <div class="error">
                <strong>Error:</strong> <?php echo $error; ?>
            </div>
        <?php endif; ?>

     
    </div>
</body>
</html>

<?php
function romanToInteger($s) {
    if(empty($s)) {
        return false;
    }

    $map = [
        'I' => 1,
        'V' => 5, 
        'X' => 10,
        'L' => 50,
        'C' => 100,
        'D' => 500,
        'M' => 1000
    ];

    $result = 0;
    $prevValue = 0;
    
    for($i = strlen($s) - 1; $i >= 0; $i--) {
        $char = strtoupper($s[$i]);
        
        if(!isset($map[$char])) {
            return false;
        }
        
        $currentValue = $map[$char];
        
        if($currentValue < $prevValue) {
            $result -= $currentValue;
        } else {
            $result += $currentValue;
        }
        $prevValue = $currentValue;
    }
    
    return $result > 0 ? $result : false;
}
?>