<?php

namespace App\Http\Controllers;

use App\Services\NotificationServices;

class NotificationController extends Controller{
    public function notify(NotificationServices $service) {
        return $service->send("Juliana", "Sua compra foi confirmada!");
    }
}

?>