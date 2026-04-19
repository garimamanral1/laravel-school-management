<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Invoice Mail</title>
</head>
<body style="font-family: Arial, sans-serif; line-height: 1.6;">

    <p>Dear Customer,</p>

    <p>
        Your invoice has been generated successfully.
    </p>

    <p>
        <strong>Invoice Number:</strong> {{ $invoiceNo }}
    </p>

    <p>
        Please find your invoice attached as a PDF with this email.
    </p>

    <p>
        If you have any questions, feel free to contact us.
    </p>

    <br>

    <p>Thanks & Regards,<br>
    Your Company Team
    </p>

</body>
</html>