<?php
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $fio = $_POST['fio'];
    $phone = $_POST['phone'];
    $email = $_POST['email'];
    $course = $_POST['course'];
    
    // Отправка на email
    $to = "sun17@list.ru";
    $subject = "Новая заявка на курс";
    $message = "ФИО: $fio\nТелефон: $phone\nEmail: $email\nКурс: $course";
    $headers = "From: $email";
    
    if (mail($to, $subject, $message, $headers)) {
        echo "success";
    } else {
        echo "error";
    }
}
?>