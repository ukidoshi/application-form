<?php

namespace Database\Seeders;

use App\Models\Service;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        Service::create([
            'name' => 'Аудит процессов и оптимизация',
            'desc' => 'Разбор текущих процессов, поиск узких мест и внедрение более эффективных схем работы',
        ]);
        Service::create([
            'name' => 'Корпоративный дизайн презентаций',
            'desc' => 'Оформление слайдов, шаблонов и визуальной подачи для питчей, отчётов и внутренних коммуникаций',
        ]);
        Service::create([
            'name' => 'Техническая поддержка IT-инфраструктуры',
            'desc' => 'Мониторинг серверов, резервное копирование, обновления и оперативное устранение сбоев',
        ]);
    }
}
