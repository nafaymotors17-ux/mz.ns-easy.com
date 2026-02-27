<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Error :: Server 1.4.101.21 Built 46011.221</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <style>
        body {
            background-color: #f0f0f0; /* Light Gray similar to Windows 7 */
            font-family: 'Tahoma', sans-serif;
            margin: 0;
            display: flex;
            align-items: center;
            justify-content: center;
            height: 100vh;
        }

        .dialog-container {
            background-color: #ffffff; /* White */
            border: 2px solid #bfbfbf; /* Light Gray */
            box-shadow: 0 4px 8px rgba(0, 0, 0, 0.3);
            text-align: center;
            border-radius: 5px;
            max-width: 400px;
            width: 100%;
            overflow: hidden;
        }

        .dialog-title {
            font-size: 20px;
            font-weight: bold;
            color: #333333; /* Dark Gray similar to Windows 7 */
            padding: 10px;
            background-color: #e6e6e6; /* Light Gray */
            border-bottom: 2px solid #bfbfbf; /* Border color */
        }

        .dialog-content {
            padding: 20px;
        }

        .error-code {
            font-size: 40px;
            font-weight: bold;
            color: #ff0000; /* Red */
        }

        .error-message {
            font-size: 16px;
            color: #333333; /* Dark Gray */
            margin-top: 10px;
        }

        .back-button {
            margin-top: 20px;
            padding: 10px 20px;
            font-size: 14px;
            color: #ffffff; /* White */
            background-color: #0078d4; /* Blue similar to Windows 7 */
            border: none;
            border-radius: 5px;
            cursor: pointer;
            transition: background-color 0.3s;
        }

        .back-button:hover {
            background-color: #005a8e; /* Darker Blue on hover */
        }
        
        .text-danger{
            color: #ff0000;
        }
    </style>
</head>
<body>

    <div class="dialog-container">
        <div class="dialog-title"><i class="fas fa-exclamation-triangle text-danger"></i> Error</div>
        <div class="dialog-content">
            <p class="error-message">{!!$message!!}</p>
            <button class="back-button" onclick="goBack()">Go Back</button>
        </div>
    </div>

    <script>
        function goBack() {
            window.history.back();
        }
    </script>

</body>
</html>
