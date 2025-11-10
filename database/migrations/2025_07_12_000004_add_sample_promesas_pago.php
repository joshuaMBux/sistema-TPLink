<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up()
    {
        // Datos de ejemplo para promesas de pago
        $promesas = [
            [
                'cliente_id' => 1,
                'fecha_promesa' => '2025-07-15',
                'monto_prometido' => 150.00,
                'observaciones' => 'Cliente promete pagar deuda acumulada hasta el 15 de julio',
                'estado' => 'pendiente',
                'usuario_registro' => 'Admin',
                'created_at' => now(),
                'updated_at' => now()
            ],
            [
                'cliente_id' => 2,
                'fecha_promesa' => '2025-07-20',
                'monto_prometido' => 89.50,
                'observaciones' => 'Promesa de pago por servicios de junio',
                'estado' => 'pendiente',
                'usuario_registro' => 'Admin',
                'created_at' => now(),
                'updated_at' => now()
            ],
            [
                'cliente_id' => 3,
                'fecha_promesa' => '2025-07-10',
                'monto_prometido' => 120.00,
                'observaciones' => 'Cliente confirma pago por teléfono',
                'estado' => 'cumplida',
                'fecha_cumplimiento' => '2025-07-10',
                'usuario_registro' => 'Admin',
                'created_at' => now(),
                'updated_at' => now()
            ],
            [
                'cliente_id' => 1,
                'fecha_promesa' => '2025-07-05',
                'monto_prometido' => 75.00,
                'observaciones' => 'No cumplió con el pago prometido',
                'estado' => 'incumplida',
                'usuario_registro' => 'Admin',
                'created_at' => now(),
                'updated_at' => now()
            ]
        ];

        foreach ($promesas as $promesa) {
            DB::table('promesas_pago')->insert($promesa);
        }
    }

    public function down()
    {
        DB::table('promesas_pago')->truncate();
    }
};
