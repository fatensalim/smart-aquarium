<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use PhpMqtt\Client\MqttClient;
use PhpMqtt\Client\ConnectionSettings;
use Illuminate\Support\Facades\DB;

class MqttListener extends Command
{
    protected $signature = 'mqtt:listen';
    protected $description = 'Listen to MQTT messages';

    public function handle()
    {
        $mqtt = new MqttClient(
            '10.26.30.33',
            1883,
            'laravel_client_' . uniqid() // avoid client ID conflict
        );

        $connectionSettings = (new ConnectionSettings())
            ->setUsername('umpfk')
            ->setPassword('ump%fkiot4335');

        $mqtt->connect($connectionSettings);

        // =========================
        // TEMPERATURE
        // =========================
        $mqtt->subscribe('faten/aquarium/temperature', function ($topic, $message) {

            $data = json_decode($message);

            if ($data && isset($data->value)) {
                DB::table('temperature_readings')->insert([
                    'value' => $data->value
                ]);
            }
        });

        // =========================
        // PH
        // =========================
        $mqtt->subscribe('faten/aquarium/ph', function ($topic, $message) {

            $data = json_decode($message);

            if ($data && isset($data->value)) {
                DB::table('ph_readings')->insert([
                    'value' => $data->value
                ]);
            }
        });

        // =========================
        // TURBIDITY
        // =========================
        $mqtt->subscribe('faten/aquarium/turbidity', function ($topic, $message) {

            $data = json_decode($message);

            if ($data && isset($data->value)) {
                DB::table('turbidity_readings')->insert([
                    'value' => $data->value
                ]);
            }
        });

        // AERATOR
        $mqtt->subscribe('faten/aquarium/aerator', function ($topic, $message) {

            $data = json_decode($message);

            if ($data && isset($data->status)) {

                DB::table('aerator_logs')->insert([
                    'status' => $data->status
                ]);
            }
        });

        $mqtt->loop(true);
    }
}
