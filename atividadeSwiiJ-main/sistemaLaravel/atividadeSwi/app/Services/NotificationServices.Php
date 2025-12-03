<?php

namespace App\Services;

class NotificationServices {

    public function send($user, $message){
        return "Notificação enviada para {$user}: {$message}";
    }
}
?>