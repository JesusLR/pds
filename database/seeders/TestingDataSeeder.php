<?php

namespace Database\Seeders;

use App\Models\TestCaseItem;
use App\Models\TestExecution;
use App\Models\TestModule;
use App\Models\User;
use Illuminate\Database\Seeder;

class TestingDataSeeder extends Seeder
{
    /**
     * Seed test modules, cases and executions with initial records.
     */
    public function run(): void
    {
        if (TestModule::query()->exists()) {
            return;
        }

        $userId = User::query()->value('id');

        $authModule = TestModule::query()->create([
            'name' => 'Autenticación',
            'description' => 'Login, recuperación, bloqueo y sesiones.',
            'status' => 'activo',
            'priority' => 'alta',
            'created_by' => $userId,
        ]);

        $dashboardModule = TestModule::query()->create([
            'name' => 'Dashboard',
            'description' => 'Widgets, filtros, accesos y paneles.',
            'status' => 'en revisión',
            'priority' => 'media',
            'created_by' => $userId,
        ]);

        $apiModule = TestModule::query()->create([
            'name' => 'API interna',
            'description' => 'Endpoints privados, tokens y respuestas.',
            'status' => 'crítico',
            'priority' => 'alta',
            'created_by' => $userId,
        ]);

        TestCaseItem::query()->create([
            'test_module_id' => $authModule->id,
            'title' => 'Validación de login con credenciales inválidas',
            'objective' => 'Verificar rechazo de credenciales erróneas.',
            'priority' => 'alta',
            'status' => 'pendiente',
        ]);

        TestCaseItem::query()->create([
            'test_module_id' => $authModule->id,
            'title' => 'Recuperación de contraseña por correo',
            'objective' => 'Comprobar entrega y uso del enlace de recuperación.',
            'priority' => 'media',
            'status' => 'en progreso',
        ]);

        TestCaseItem::query()->create([
            'test_module_id' => $dashboardModule->id,
            'title' => 'Carga de dashboard con usuario sin permisos',
            'objective' => 'Validar comportamiento de seguridad para accesos restringidos.',
            'priority' => 'alta',
            'status' => 'pendiente',
        ]);

        TestExecution::query()->create([
            'batch_code' => 'RUN-104',
            'test_module_id' => $authModule->id,
            'result' => 'aprobado',
            'notes' => 'Sin incidencias.',
            'executed_at' => now()->subHours(2),
            'executed_by' => $userId,
        ]);

        TestExecution::query()->create([
            'batch_code' => 'RUN-103',
            'test_module_id' => $apiModule->id,
            'result' => 'con hallazgos',
            'notes' => 'Se detectó inconsistencia en manejo de errores.',
            'executed_at' => now()->subDay(),
            'executed_by' => $userId,
        ]);

        TestExecution::query()->create([
            'batch_code' => 'RUN-102',
            'test_module_id' => $dashboardModule->id,
            'result' => 'aprobado',
            'notes' => 'Flujo validado con usuario viewer.',
            'executed_at' => now()->subDays(2),
            'executed_by' => $userId,
        ]);
    }
}