<?php
session_start();

if (!isset($_SESSION['score'])) {
    $_SESSION['score'] = 0;
}
if (!isset($_SESSION['total_played'])) {
    $_SESSION['total_played'] = 0;
}

// Function to convert English numbers to Gujarati
function convertToGujarati($number) {
    $english = ['0', '1', '2', '3', '4', '5', '6', '7', '8', '9'];
    $gujarati = ['૦', '૧', '૨', '૩', '૪', '૫', '૬', '૭', '૮', '૯'];
    return str_replace($english, $gujarati, (string)$number);
}

// Handle form submission
$feedback = '';
$feedbackClass = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (isset($_POST['reset'])) {
        $_SESSION['score'] = 0;
        $_SESSION['total_played'] = 0;
    } else if (isset($_POST['guess']) && isset($_POST['actual'])) {
        $guess = (int)$_POST['guess'];
        $actual = (int)$_POST['actual'];
        $_SESSION['total_played']++;
        
        if ($guess === $actual) {
            $feedback = 'Correct! Great job! 🎉';
            $feedbackClass = 'success';
            $_SESSION['score']++;
        } else {
            $feedback = 'Oops! The correct answer for ' . convertToGujarati($actual) . ' was ' . $actual . '. 😢';
            $feedbackClass = 'error';
        }
    }
}

// Generate new question
$targetNumber = rand(1, 100);
$targetGujarati = convertToGujarati($targetNumber);

// Generate 4 options including the correct one
$options = [$targetNumber];
while (count($options) < 4) {
    $rand = rand(1, 100);
    if (!in_array($rand, $options)) {
        $options[] = $rand;
    }
}
shuffle($options);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Gujarati Numbers Game</title>
    <link href="https://fonts.googleapis.com/css2?family=Baloo+2:wght@400;600;800&display=swap" rel="stylesheet">
    <style>
        :root {
            --primary: #FF6B6B;
            --secondary: #4ECDC4;
            --accent: #FFE66D;
            --dark: #2C3E50;
            --light: #F7FFF7;
        }
        body {
            font-family: 'Baloo 2', cursive, sans-serif;
            background-color: var(--light);
            color: var(--dark);
            margin: 0;
            padding: 0;
            display: flex;
            flex-direction: column;
            align-items: center;
            min-height: 100vh;
        }
        .header {
            background-color: var(--primary);
            color: white;
            width: 100%;
            text-align: center;
            padding: 20px 0;
            box-shadow: 0 4px 6px rgba(0,0,0,0.1);
        }
        .header h1 {
            margin: 0;
            font-size: 2.5rem;
            text-shadow: 2px 2px 4px rgba(0,0,0,0.2);
        }
        .container {
            max-width: 600px;
            width: 90%;
            background: white;
            border-radius: 20px;
            padding: 30px;
            margin-top: 40px;
            box-shadow: 0 10px 20px rgba(0,0,0,0.1);
            text-align: center;
        }
        .score-board {
            display: flex;
            justify-content: space-between;
            font-size: 1.2rem;
            font-weight: 600;
            margin-bottom: 20px;
            background: var(--accent);
            padding: 10px 20px;
            border-radius: 15px;
        }
        .question-box {
            background: var(--secondary);
            color: white;
            border-radius: 15px;
            padding: 40px 20px;
            margin-bottom: 30px;
        }
        .question-box p {
            font-size: 1.5rem;
            margin: 0 0 10px 0;
        }
        .gujarati-number {
            font-size: 6rem;
            font-weight: 800;
            line-height: 1;
            margin: 0;
            text-shadow: 3px 3px 0px rgba(0,0,0,0.1);
        }
        .options-grid {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 20px;
            margin-bottom: 20px;
        }
        .btn-option {
            background: white;
            border: 4px solid var(--secondary);
            color: var(--dark);
            font-size: 2rem;
            font-weight: 800;
            padding: 20px;
            border-radius: 15px;
            cursor: pointer;
            transition: all 0.3s ease;
            font-family: inherit;
        }
        .btn-option:hover {
            background: var(--secondary);
            color: white;
            transform: translateY(-5px);
            box-shadow: 0 5px 15px rgba(78, 205, 196, 0.4);
        }
        .feedback {
            font-size: 1.5rem;
            font-weight: 600;
            margin-bottom: 20px;
            padding: 15px;
            border-radius: 10px;
            display: none;
            animation: popIn 0.5s cubic-bezier(0.175, 0.885, 0.32, 1.275);
        }
        .feedback.show {
            display: block;
        }
        .feedback.success {
            background: #d4edda;
            color: #155724;
            border: 2px solid #c3e6cb;
        }
        .feedback.error {
            background: #f8d7da;
            color: #721c24;
            border: 2px solid #f5c6cb;
        }
        .reset-btn {
            background: none;
            border: none;
            color: var(--primary);
            text-decoration: underline;
            cursor: pointer;
            font-family: inherit;
            font-size: 1rem;
            margin-top: 20px;
        }
        @keyframes popIn {
            0% { transform: scale(0.8); opacity: 0; }
            100% { transform: scale(1); opacity: 1; }
        }
    </style>
</head>
<body>

    <div class="header">
        <h1>Gujarati Numbers Game</h1>
    </div>

    <div class="container">
        <div class="score-board">
            <span>Score: <?php echo $_SESSION['score']; ?></span>
            <span>Played: <?php echo $_SESSION['total_played']; ?></span>
        </div>

        <?php if ($feedback): ?>
            <div class="feedback show <?php echo $feedbackClass; ?>">
                <?php echo $feedback; ?>
            </div>
        <?php endif; ?>

        <div class="question-box">
            <p>What is this number in English?</p>
            <div class="gujarati-number"><?php echo $targetGujarati; ?></div>
        </div>

        <form method="POST">
            <input type="hidden" name="actual" value="<?php echo $targetNumber; ?>">
            <div class="options-grid">
                <?php foreach ($options as $opt): ?>
                    <button type="submit" name="guess" value="<?php echo $opt; ?>" class="btn-option">
                        <?php echo $opt; ?>
                    </button>

                <?php endforeach; ?>
            </div>
        </form>

        <form method="POST">
            <button type="submit" name="reset" class="reset-btn">Reset Score</button>
        </form>
    </div>

</body>
</html>
