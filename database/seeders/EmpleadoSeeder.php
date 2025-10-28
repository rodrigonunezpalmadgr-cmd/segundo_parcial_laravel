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
            'correo' => 'juan.perez@example1.com',
            'salario' => 3000.00,
        ]);
        Empleado::create([
            'nombre' => 'Rodrigo',
            'apellido' => 'Mollo',
            'correo' => 'juan.perez@example2.com',
            'salario' => 3000.00,
        ]);
        Empleado::create([
            'nombre' => 'Alvaro',
            'apellido' => 'Nuñez',
            'correo' => 'juan.perez@example3.com',
            'salario' => 3000.00,
        ]);
        Empleado::create([
            'nombre' => 'Jose',
            'apellido' => 'Morales',
            'correo' => 'juan.perez@example4.com',
            'salario' => 3000.00,
        ]);
        Empleado::create([
            'nombre' => 'Alberto',
            'apellido' => 'Pérez',
            'correo' => 'juan.perez@example5.com',
            'salario' => 3000.00,
        ]); Empleado::create([  
            'nombre' => 'Juana',
            'apellido' => 'Mamani',
            'correo' => 'juan.perez@example6.com',
            'salario' => 3000.00,
        ]); Empleado::create([                      
            'nombre' => 'Pedro',
            'apellido' => 'Flores',
            'correo' => 'juan.perez@example7.com',
            'salario' => 3000.00,
        ]); Empleado::create([
            'nombre' => 'Maria',
            'apellido' => 'Gonzalez',
            'correo' => 'juan.perez@example8.com',
            'salario' => 3000.00,
        ]); Empleado::create([
            'nombre' => 'Anna',
            'apellido' => 'Torrez',
            'correo' => 'juan.perez@example9.com',
            'salario' => 3000.00,
        ]); Empleado::create([  
            'nombre' => 'Rosa',
            'apellido' => 'Alma',
            'correo' => 'juan.perez@example10.com',
            'salario' => 3000.00,
        ]);
    }
}
