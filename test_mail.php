<?php
require 'mailer.php';

$result = sendMail(
    'vidhipatel01809@gmail.com',
    'Urban Stay SMTP Test',
    '<h2>If you see this, SMTP works 🎉</h2>'
);

if ($result) {
    echo "Mail Sent Successfully!";
} else {
    echo "Mail Failed!";
}
