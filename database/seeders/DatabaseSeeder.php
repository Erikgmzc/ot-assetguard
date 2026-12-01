<?php

namespace Database\Seeders;

use App\Models\Asset;
use App\Models\AuditLog;
use App\Models\Incident;
use App\Models\User;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $admin = User::create([
            'name' => 'Administrador OT',
            'email' => 'admin@otguard.local',
            'password' => bcrypt('password123'),
            'role' => 'admin',
        ]);

        $tecnico = User::create([
            'name' => 'Técnico de Planta',
            'email' => 'tecnico@otguard.local',
            'password' => bcrypt('password123'),
            'role' => 'tecnico',
        ]);

        $assetsData = [
            [
                'name' => 'PLC Siemens S7-1500 Línea A',
                'type' => 'PLC',
                'ip_address' => '10.10.20.11',
                'location' => 'Planta 1 - Cuadro Eléctrico A',
                'firmware_version' => 'v2.9.4',
                'status' => 'operativo',
            ],
            [
                'name' => 'Switch Industrial Cisco IE-3300',
                'type' => 'Switch',
                'ip_address' => '10.10.10.2',
                'location' => 'Rack Comunicaciones Norte',
                'firmware_version' => 'IOS-XE 17.6.3',
                'status' => 'operativo',
            ],
            [
                'name' => 'Firewall Perimetral OT Fortigate',
                'type' => 'Firewall',
                'ip_address' => '10.10.10.1',
                'location' => 'CPD Principal - DMZ Industrial',
                'firmware_version' => 'v7.2.5',
                'status' => 'mantenimiento',
            ],
            [
                'name' => 'HMI Panel Control Bombas',
                'type' => 'HMI',
                'ip_address' => '10.10.20.45',
                'location' => 'Sala de Bombeo Sur',
                'firmware_version' => 'v1.4.0',
                'status' => 'critico',
            ],
            [
                'name' => 'Servidor Historiador SCADA',
                'type' => 'Servidor',
                'ip_address' => '192.168.50.10',
                'location' => 'CPD Principal - Rack 2',
                'firmware_version' => 'Ubuntu 22.04 LTS',
                'status' => 'operativo',
            ],
        ];

        $assets = collect($assetsData)->map(fn ($data) => Asset::create($data));

        $incident1 = Incident::create([
            'asset_id' => $assets[3]->id,
            'user_id' => $tecnico->id,
            'title' => 'Pérdida intermitente de comunicación Modbus TCP',
            'description' => 'El panel HMI pierde telemetría cada 15 minutos con el PLC principal. Revisar latencia en el puerto 502.',
            'severity' => 'critica',
            'status' => 'abierta',
        ]);

        $incident2 = Incident::create([
            'asset_id' => $assets[2]->id,
            'user_id' => $admin->id,
            'title' => 'Ventana de actualización de firmware programada',
            'description' => 'Aplicar parche de seguridad recomendado y verificar reglas de segmentación entre red IT y red OT.',
            'severity' => 'media',
            'status' => 'en_proceso',
        ]);

        AuditLog::create([
            'user_id' => $admin->id,
            'action' => 'system.seeded',
            'target_type' => 'Asset',
            'target_id' => $assets[0]->id,
            'ip_origin' => '127.0.0.1',
            'details' => ['message' => 'Carga inicial de activos de laboratorio OT'],
        ]);

        AuditLog::create([
            'user_id' => $tecnico->id,
            'action' => 'incident.created',
            'target_type' => 'Incident',
            'target_id' => $incident1->id,
            'ip_origin' => '127.0.0.1',
            'details' => ['severity' => $incident1->severity, 'title' =>$incident1->title],
        ]);
    }
}