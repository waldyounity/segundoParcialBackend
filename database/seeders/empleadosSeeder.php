<?php

namespace Database\Seeders;

use App\Models\Empleados;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;


class empleadosSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        Empleados::create([
            'nombre' => 'Franco',
            'apellido' => 'Moreno',
            'correo' => 'franco@gmail.com',
            'salario' => 3500
        ]);

        Empleados::create([
            'nombre' => 'Lucía',
            'apellido' => 'García',
            'correo' => 'lucia@gmail.com',
            'salario' => 4000
        ]);

        Empleados::create([
            'nombre' => 'Mateo',
            'apellido' => 'Pérez',
            'correo' => 'mateo@gmail.com',
            'salario' => 3800
        ]);

        Empleados::create([
            'nombre' => 'Sofía',
            'apellido' => 'Ramírez',
            'correo' => 'sofia@gmail.com',
            'salario' => 4200
        ]);

        Empleados::create([
            'nombre' => 'Diego',
            'apellido' => 'Torres',
            'correo' => 'diego@gmail.com',
            'salario' => 3600
        ]);

        Empleados::create([
            'nombre' => 'Valentina',
            'apellido' => 'Vargas',
            'correo' => 'valentina@gmail.com',
            'salario' => 3900
        ]);

        Empleados::create([
            'nombre' => 'Julián',
            'apellido' => 'Castillo',
            'correo' => 'julian@gmail.com',
            'salario' => 4100
        ]);

        Empleados::create([
            'nombre' => 'Camila',
            'apellido' => 'López',
            'correo' => 'camila@gmail.com',
            'salario' => 3700
        ]);

        Empleados::create([
            'nombre' => 'Santiago',
            'apellido' => 'Ruiz',
            'correo' => 'santiago@gmail.com',
            'salario' => 4300
        ]);

        Empleados::create([
            'nombre' => 'Isabella',
            'apellido' => 'Flores',
            'correo' => 'isabella@gmail.com',
            'salario' => 4000
        ]);
        
    }
}
