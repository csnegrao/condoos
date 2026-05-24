<?php

namespace Database\Seeders;

use App\Models\Block;
use App\Models\Condo;
use App\Models\Unit;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // ── Condomínio demo ──────────────────────────────────────────────
        $condo = Condo::create([
            'name'          => 'Residencial Vila Rosa',
            'slug'          => 'vilarosa',
            'address'       => 'Av. das Flores, 1200',
            'city'          => 'São Paulo',
            'state'         => 'SP',
            'zipcode'       => '01310-100',
            'cnpj'          => '12.345.678/0001-90',
            'phone'         => '(11) 3456-7890',
            'email'         => 'sindico@vilarosa.com.br',
            'primary_color' => '#1e40af',
            'is_active'     => true,
        ]);

        // ── Blocos ───────────────────────────────────────────────────────
        $blocoA = Block::create(['condo_id' => $condo->id, 'name' => 'Bloco A', 'floors' => 10]);
        $blocoB = Block::create(['condo_id' => $condo->id, 'name' => 'Bloco B', 'floors' => 10]);
        $blocoC = Block::create(['condo_id' => $condo->id, 'name' => 'Bloco C', 'floors' => 8, 'description' => 'Coberturas e garden']);

        // ── Admin (síndico) ───────────────────────────────────────────────
        User::create([
            'condo_id'  => $condo->id,
            'name'      => 'Carlos Silva',
            'email'     => 'admin@vilarosa.com.br',
            'password'  => Hash::make('condo@2026'),
            'role'      => 'admin',
            'phone'     => '(11) 99999-0001',
            'is_active' => true,
        ]);

        // ── Zelador ───────────────────────────────────────────────────────
        User::create([
            'condo_id'  => $condo->id,
            'name'      => 'João Ferreira',
            'email'     => 'zelador@vilarosa.com.br',
            'password'  => Hash::make('condo@2026'),
            'role'      => 'manager',
            'phone'     => '(11) 99999-0002',
            'is_active' => true,
        ]);

        // ── Porteiro ─────────────────────────────────────────────────────
        User::create([
            'condo_id'  => $condo->id,
            'name'      => 'Pedro Alves',
            'email'     => 'portaria@vilarosa.com.br',
            'password'  => Hash::make('condo@2026'),
            'role'      => 'doorman',
            'phone'     => '(11) 99999-0003',
            'is_active' => true,
        ]);

        // ── Unidades + Moradores ──────────────────────────────────────────
        $residents = [
            ['name' => 'Ana Beatriz Souza',    'email' => 'ana@vilarosa.com.br',     'block' => $blocoA, 'number' => '101', 'floor' => '1'],
            ['name' => 'Roberto Lima',          'email' => 'roberto@vilarosa.com.br', 'block' => $blocoA, 'number' => '102', 'floor' => '1'],
            ['name' => 'Fernanda Costa',        'email' => 'fernanda@vilarosa.com.br','block' => $blocoA, 'number' => '201', 'floor' => '2'],
            ['name' => 'Marcos Oliveira',       'email' => 'marcos@vilarosa.com.br',  'block' => $blocoA, 'number' => '202', 'floor' => '2'],
            ['name' => 'Patrícia Mendes',       'email' => 'patricia@vilarosa.com.br','block' => $blocoB, 'number' => '101', 'floor' => '1'],
            ['name' => 'Diego Rodrigues',       'email' => 'diego@vilarosa.com.br',   'block' => $blocoB, 'number' => '201', 'floor' => '2'],
            ['name' => 'Juliana Nascimento',    'email' => 'juliana@vilarosa.com.br', 'block' => $blocoB, 'number' => '301', 'floor' => '3'],
            ['name' => 'Ricardo Ferreira',      'email' => 'ricardo@vilarosa.com.br', 'block' => $blocoC, 'number' => '01',  'floor' => 'Cobertura'],
        ];

        foreach ($residents as $data) {
            $user = User::create([
                'condo_id'  => $condo->id,
                'name'      => $data['name'],
                'email'     => $data['email'],
                'password'  => Hash::make('condo@2026'),
                'role'      => 'resident',
                'is_active' => true,
            ]);

            $unit = Unit::create([
                'condo_id' => $condo->id,
                'block_id' => $data['block']->id,
                'number'   => $data['number'],
                'floor'    => $data['floor'],
                'type'     => $data['floor'] === 'Cobertura' ? 'penthouse' : 'apartment',
                'status'   => 'occupied',
                'owner_id' => $user->id,
                'fraction' => 1.0,
            ]);

            $user->update(['unit_id' => $unit->id]);
        }

        // Algumas unidades vagas
        foreach ([
            [$blocoA->id, '301', '3'], [$blocoA->id, '401', '4'],
            [$blocoB->id, '102', '1'], [$blocoC->id, '02', 'Cobertura'],
        ] as [$blockId, $num, $floor]) {
            Unit::create([
                'condo_id' => $condo->id,
                'block_id' => $blockId,
                'number'   => $num,
                'floor'    => $floor,
                'type'     => $floor === 'Cobertura' ? 'penthouse' : 'apartment',
                'status'   => 'vacant',
                'fraction' => 1.0,
            ]);
        }
    }
}
