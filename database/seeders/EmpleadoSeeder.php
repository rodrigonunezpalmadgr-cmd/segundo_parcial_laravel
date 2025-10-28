<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Empleado;

class EmpleadoSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        //
        Empleado::create([
            'nombre' => 'Juan',
            'apellido' => 'Copa',
            'correo' => 'juan.perez@example.com',
            'salario' => 3000.00,
        ]);
        Empleado::create([
            'nombre' => 'Rodrigo',
            'apellido' => 'Mollo',
            'correo' => 'juan.perez@example.com',
            'salario' => 3000.00,
        ]);
        Empleado::create([
            'nombre' => 'Alvaro',
            'apellido' => 'Nuñez',
            'correo' => 'juan.perez@example.com',
            'salario' => 3000.00,
        ]);
        Empleado::create([
            'nombre' => 'Jose',
            'apellido' => 'Morales',
            'correo' => 'juan.perez@example.com',
            'salario' => 3000.00,
        ]);
        Empleado::create([
            'nombre' => 'Alberto',
            'apellido' => 'Pérez',
            'correo' => 'juan.perez@example.com',
            'salario' => 3000.00,
        ]); Empleado::create([  
            'nombre' => 'Juana',
            'apellido' => 'Mamani',
            'correo' => 'juan.perez@example.com',
            'salario' => 3000.00,
        ]); Empleado::create([                      
            'nombre' => 'Pedro',
            'apellido' => 'Flores',
            'correo' => 'juan.perez@example.com',
            'salario' => 3000.00,
        ]); Empleado::create([
            'nombre' => 'Maria',
            'apellido' => 'Gonzalez',
            'correo' => 'juan.perez@example.com',
            'salario' => 3000.00,
        ]); Empleado::create([
            'nombre' => 'Anna',
            'apellido' => 'Torrez',
            'correo' => 'juan.perez@example.com',
            'salario' => 3000.00,
        ]); Empleado::create([  
            'nombre' => 'Rosa',
            'apellido' => 'Alma',
            'correo' => 'juan.perez@example.com',
            'salario' => 3000.00,
        ]);
    }
}
