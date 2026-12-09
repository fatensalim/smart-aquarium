<?php

namespace App\Http\Controllers;

use PhpMqtt\Client\MqttClient;
use PhpMqtt\Client\ConnectionSettings;
use Illuminate\Support\Facades\DB;

class FeederController extends Controller
{
    public function feed()
    {

        $mqtt = new MqttClient(
            '10.26.30.33',
            1883,
            'laravel_feeder_' . uniqid()
        );

        $settings = (new ConnectionSettings())
            ->setUsername('umpfk')
            ->setPassword('ump%fkiot4335');

        $mqtt->connect($settings);

        $payload = json_encode([
            "status" => "FEED",
            "time" => now('Asia/Kuala_Lumpur')->toDateTimeString()
        ]);

        $mqtt->publish('faten/aquarium/feeder', $payload, 0);

        $mqtt->disconnect();

        // LOGGING
        DB::table('feeder_logs')->insert([
            'created_at' => now(),
        ]);

        return response()->json(['ok' => true]);
    }
}
