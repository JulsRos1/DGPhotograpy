<!DOCTYPE html>
<html>
<head>
    <title>Chatbot</title>
    <link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootstrap/4.3.1/css/bootstrap.min.css">
    <style>
        body {
            background-color: #f8f8f8;
        }

        #chatbox {
            width: 700px;
            margin: 20px auto;
            padding: 10px;
            border-radius: 5px;
            background-color: #fff;
            box-shadow: 0 2px 10px rgba(0, 0, 0, 0.1);
        }

        .message {
            margin-bottom: 15px;
            font-weight: bold;
            background-color: #0084ff;
            color: #fff;
            padding: 20px;
            border-top-left-radius: 5px;
            border-top-right-radius: 5px;
            font-size: 1em;
        }

        .question-container {
            display: flex;
            flex-direction: column;
            margin-top: 20px;
        }

        .question-btn {
            display: block;
            padding: 10px;
            margin-bottom: 10px;
            background-color: #f1f1f1;
            border: none;
            border-radius: 20px;
            cursor: pointer;
            text-align: left;
            font-weight: bold;
            color: #333;
            word-wrap: break-word;
        }

        .question-btn:hover {
            background-color: #e6e6e6;
        }

        .answer-container {
            display: flex;
            flex-direction: column;
            align-items: flex-end;
            margin-top: 20px;
            margin-bottom: 10px;
        }

        .answer-bubble {
            background-color: #0084ff;
            color: #fff;
            padding: 8px 12px;
            border-radius: 20px;
            max-width: 250px;
            word-wrap: break-word;
        }

        .answer-timestamp {
            font-size: 12px;
            color: #999;
            margin-top: 3px;
            text-align: right;
        }

        .back-btn {
            display: inline-block;
            padding: 5px 10px;
            background-color: #0084ff;
            color: #fff;
            border: none;
            border-radius: 3px;
            cursor: pointer;
            text-decoration: none;
        }

        .back-btn:hover {
            background-color: #0072e3;
        }
    </style>
</head>
<body>
    <div id="chatbox">
        <div class="message">Chatbot</div>
        <?php
        $questions = [
            'What services do you offer?' => 'We offer packages for Wedding and Debut Party. All the details about the packages are provided in the booking services section.',
            'How can I avail your services?' => 'Simply open the site, go to services, then click the "Book Services" button to avail our services.',
            'Do I need to pay when booking or after the event?' => 'Our team prefers to receive the payment after the event because it is not a small amount that is easy to pay online.',
            'How will I know if my booking is approved or not?' => 'We will send you an email and contact your provided mobile number to notify you if your booking has been approved or cancelled within 24 hours.',
            'How long do I have to wait to confirm my booking status?' => 'We will contact you for your booking status on your provided contact information within 24 hours of your booking.',
            'Do I need to pay extra for transportation fee or is it included in the package?' => 'Yes, you need to pay extra for our transportation depending on your location. It is not included in the package. We provide our own transportation only if you are in the Laguna Area.',
        ];

        if (isset($_POST['question'])) {
            $selectedQuestion = $_POST['question'];
            $selectedQuestions = isset($_POST['selected_questions']) ? $_POST['selected_questions'] : [];

            $selectedQuestions[] = $selectedQuestion;

            $answers = [];
            foreach ($selectedQuestions as $question) {
                $answers[$question] = isset($questions[$question]) ? $questions[$question] : 'Sorry, I cannot answer that question.';
            }

            $displayAnswer = true;
        }

        if (isset($_POST['back'])) {
            header("Location: index.html");
            exit;
        }
        ?>
        <div class="question-container">
            <?php foreach ($questions as $question => $answer): ?>
                <form method="POST">
                    <button class="question-btn" name="question" value="<?= $question ?>"><?= $question ?></button>
                </form>
            <?php endforeach; ?>
        </div>
        <?php if (isset($displayAnswer)): ?>
            <div class="answer-container">
                <?php foreach ($selectedQuestions as $question): ?>
                    <div class="answer-bubble"><?= $answers[$question] ?></div>
                <?php endforeach; ?>
                <div class="answer-timestamp"><?= date('H:i') ?></div>
            </div>
        <?php endif; ?>
        <div class="answer-container">
            <a href="index.html" class="back-btn">Back</a>
        </div>
    </div>

    <script src="https://code.jquery.com/jquery-3.3.1.slim.min.js"></script>
    <script src="https://stackpath.bootstrapcdn.com/bootstrap/4.3.1/js/bootstrap.bundle.min.js"></script>
</body>
</html>
