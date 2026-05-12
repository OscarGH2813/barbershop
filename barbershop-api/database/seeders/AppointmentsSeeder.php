<?php

namespace Database\Seeders;

use App\Enums\UserRole;
use App\Models\Appointment;
use App\Models\Barber;
use App\Models\Service;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class AppointmentsSeeder extends Seeder
{
    public function run(): void
    {
        $clientes = [
            ['name' => 'Alejandro Ruiz',    'email' => 'alejandro@mail.com',  'phone' => '612345678'],
            ['name' => 'David Sánchez',     'email' => 'david@mail.com',      'phone' => '623456789'],
            ['name' => 'Roberto Jiménez',   'email' => 'roberto@mail.com',    'phone' => '634567890'],
            ['name' => 'Sergio Moreno',     'email' => 'sergio@mail.com',     'phone' => '645678901'],
            ['name' => 'Pablo García',      'email' => 'pablo@mail.com',      'phone' => '656789012'],
            ['name' => 'Javier López',      'email' => 'javier@mail.com',     'phone' => '667890123'],
            ['name' => 'Marcos Fernández',  'email' => 'marcos@mail.com',     'phone' => '678901234'],
            ['name' => 'Adrián Torres',     'email' => 'adrian@mail.com',     'phone' => '689012345'],
        ];

        $usuariosCreados = [];
        foreach ($clientes as $datos) {
            $usuario = User::firstOrCreate(
                ['email' => $datos['email']],
                [
                    'name'      => $datos['name'],
                    'phone'     => $datos['phone'],
                    'password'  => 'Cliente1234!',
                    'is_active' => true,
                ]
            );
            $usuario->assignRole(UserRole::Client->value);
            $usuariosCreados[] = $usuario;
        }

        $barberos   = Barber::with('user')->get();
        $servicios  = Service::all()->keyBy('name');

        $carlos = $barberos->firstWhere('user.email', 'carlos@barbershop.com');
        $miguel = $barberos->firstWhere('user.email', 'miguel@barbershop.com');

        $cortePelo  = $servicios['Corte de pelo'];
        $barba      = $servicios['Arreglo de barba'];
        $corteBarba = $servicios['Corte + Barba'];

        $citasDatos = [
            // --- CITAS PASADAS COMPLETADAS ---
            [
                'cliente'   => $usuariosCreados[0],
                'barbero'   => $carlos,
                'servicio'  => $cortePelo,
                'fecha'     => Carbon::now()->subDays(90)->setTime(10, 0),
                'status'    => 'completed',
                'increment' => 0,
                'descuento' => 0,
                'metodo'    => 'cash',
                'resena'    => ['rating' => 5, 'comment' => 'Excelente corte, muy profesional. Volveré sin duda.'],
            ],
            [
                'cliente'   => $usuariosCreados[1],
                'barbero'   => $miguel,
                'servicio'  => $barba,
                'fecha'     => Carbon::now()->subDays(85)->setTime(11, 0),
                'status'    => 'completed',
                'increment' => 2,
                'descuento' => 0,
                'metodo'    => 'card',
                'resena'    => ['rating' => 4, 'comment' => 'Muy buen arreglo de barba, me dejó perfecto.'],
            ],
            [
                'cliente'   => $usuariosCreados[2],
                'barbero'   => $carlos,
                'servicio'  => $corteBarba,
                'fecha'     => Carbon::now()->subDays(80)->setTime(16, 0),
                'status'    => 'completed',
                'increment' => 3,
                'descuento' => 0,
                'metodo'    => 'cash',
                'resena'    => ['rating' => 5, 'comment' => 'El mejor sitio de la ciudad. Carlos es un artista.'],
            ],
            [
                'cliente'   => $usuariosCreados[3],
                'barbero'   => $miguel,
                'servicio'  => $cortePelo,
                'fecha'     => Carbon::now()->subDays(75)->setTime(9, 30),
                'status'    => 'completed',
                'increment' => 0,
                'descuento' => 0,
                'metodo'    => 'card',
                'resena'    => null,
            ],
            [
                'cliente'   => $usuariosCreados[4],
                'barbero'   => $carlos,
                'servicio'  => $barba,
                'fecha'     => Carbon::now()->subDays(70)->setTime(12, 0),
                'status'    => 'completed',
                'increment' => 1,
                'descuento' => 0,
                'metodo'    => 'cash',
                'resena'    => ['rating' => 4, 'comment' => 'Buena atención y resultado final muy cuidado.'],
            ],
            [
                'cliente'   => $usuariosCreados[0],
                'barbero'   => $carlos,
                'servicio'  => $corteBarba,
                'fecha'     => Carbon::now()->subDays(60)->setTime(10, 0),
                'status'    => 'completed',
                'increment' => 4,
                'descuento' => 0,
                'metodo'    => 'card',
                'resena'    => ['rating' => 5, 'comment' => 'Siempre impecable. El sitio tiene mucha vibe.'],
            ],
            [
                'cliente'   => $usuariosCreados[5],
                'barbero'   => $miguel,
                'servicio'  => $cortePelo,
                'fecha'     => Carbon::now()->subDays(55)->setTime(14, 0),
                'status'    => 'completed',
                'increment' => 0,
                'descuento' => 0,
                'metodo'    => 'cash',
                'resena'    => null,
            ],
            [
                'cliente'   => $usuariosCreados[1],
                'barbero'   => $carlos,
                'servicio'  => $cortePelo,
                'fecha'     => Carbon::now()->subDays(50)->setTime(11, 30),
                'status'    => 'completed',
                'increment' => 2,
                'descuento' => 0,
                'metodo'    => 'card',
                'resena'    => ['rating' => 5, 'comment' => 'Rapidísimo y preciso. El fade quedó perfecto.'],
            ],
            [
                'cliente'   => $usuariosCreados[6],
                'barbero'   => $miguel,
                'servicio'  => $corteBarba,
                'fecha'     => Carbon::now()->subDays(45)->setTime(15, 0),
                'status'    => 'completed',
                'increment' => 0,
                'descuento' => 2.25,
                'metodo'    => 'cash',
                'resena'    => ['rating' => 3, 'comment' => 'Bien pero tardó más de lo esperado.'],
            ],
            [
                'cliente'   => $usuariosCreados[7],
                'barbero'   => $carlos,
                'servicio'  => $barba,
                'fecha'     => Carbon::now()->subDays(40)->setTime(9, 0),
                'status'    => 'completed',
                'increment' => 1,
                'descuento' => 0,
                'metodo'    => 'transfer',
                'resena'    => ['rating' => 5, 'comment' => 'Top. Volveré cada semana si puedo.'],
            ],
            [
                'cliente'   => $usuariosCreados[2],
                'barbero'   => $miguel,
                'servicio'  => $cortePelo,
                'fecha'     => Carbon::now()->subDays(35)->setTime(10, 30),
                'status'    => 'completed',
                'increment' => 0,
                'descuento' => 0,
                'metodo'    => 'card',
                'resena'    => null,
            ],
            [
                'cliente'   => $usuariosCreados[3],
                'barbero'   => $carlos,
                'servicio'  => $corteBarba,
                'fecha'     => Carbon::now()->subDays(30)->setTime(17, 0),
                'status'    => 'completed',
                'increment' => 5,
                'descuento' => 3.00,
                'metodo'    => 'cash',
                'resena'    => ['rating' => 5, 'comment' => 'Nivel Cero es diferente. El ambiente, el trato, todo 10.'],
            ],
            [
                'cliente'   => $usuariosCreados[4],
                'barbero'   => $miguel,
                'servicio'  => $barba,
                'fecha'     => Carbon::now()->subDays(25)->setTime(12, 30),
                'status'    => 'completed',
                'increment' => 0,
                'descuento' => 0,
                'metodo'    => 'card',
                'resena'    => ['rating' => 4, 'comment' => 'Miguel tiene mano para las barbas. Recomendado.'],
            ],
            [
                'cliente'   => $usuariosCreados[0],
                'barbero'   => $carlos,
                'servicio'  => $cortePelo,
                'fecha'     => Carbon::now()->subDays(20)->setTime(11, 0),
                'status'    => 'completed',
                'increment' => 2,
                'descuento' => 1.80,
                'metodo'    => 'cash',
                'resena'    => null,
            ],
            [
                'cliente'   => $usuariosCreados[5],
                'barbero'   => $carlos,
                'servicio'  => $corteBarba,
                'fecha'     => Carbon::now()->subDays(15)->setTime(16, 0),
                'status'    => 'completed',
                'increment' => 3,
                'descuento' => 0,
                'metodo'    => 'card',
                'resena'    => ['rating' => 5, 'comment' => 'Perfecto como siempre. El local tiene mucho nivel.'],
            ],

            // --- CITAS COMPLETADAS ESTE MES ---
            [
                'cliente'   => $usuariosCreados[0],
                'barbero'   => $carlos,
                'servicio'  => $cortePelo,
                'fecha'     => Carbon::now()->subDays(10)->setTime(10, 0),
                'status'    => 'completed',
                'increment' => 2,
                'descuento' => 0,
                'metodo'    => 'card',
                'resena'    => ['rating' => 5, 'comment' => 'Siempre perfecto, es mi barbero fijo.'],
            ],
            [
                'cliente'   => $usuariosCreados[1],
                'barbero'   => $miguel,
                'servicio'  => $corteBarba,
                'fecha'     => Carbon::now()->subDays(9)->setTime(12, 0),
                'status'    => 'completed',
                'increment' => 3,
                'descuento' => 0,
                'metodo'    => 'cash',
                'resena'    => null,
            ],
            [
                'cliente'   => $usuariosCreados[2],
                'barbero'   => $carlos,
                'servicio'  => $barba,
                'fecha'     => Carbon::now()->subDays(7)->setTime(11, 0),
                'status'    => 'completed',
                'increment' => 0,
                'descuento' => 0,
                'metodo'    => 'card',
                'resena'    => ['rating' => 4, 'comment' => 'Muy buen trabajo como siempre.'],
            ],
            [
                'cliente'   => $usuariosCreados[3],
                'barbero'   => $miguel,
                'servicio'  => $cortePelo,
                'fecha'     => Carbon::now()->subDays(5)->setTime(16, 0),
                'status'    => 'completed',
                'increment' => 0,
                'descuento' => 0,
                'metodo'    => 'cash',
                'resena'    => null,
            ],
            [
                'cliente'   => $usuariosCreados[4],
                'barbero'   => $carlos,
                'servicio'  => $corteBarba,
                'fecha'     => Carbon::now()->subDays(3)->setTime(9, 30),
                'status'    => 'completed',
                'increment' => 4,
                'descuento' => 0,
                'metodo'    => 'transfer',
                'resena'    => ['rating' => 5, 'comment' => 'Espectacular el resultado. 100% recomendado.'],
            ],
            [
                'cliente'   => $usuariosCreados[5],
                'barbero'   => $miguel,
                'servicio'  => $barba,
                'fecha'     => Carbon::now()->subDays(2)->setTime(14, 0),
                'status'    => 'completed',
                'increment' => 1,
                'descuento' => 0,
                'metodo'    => 'card',
                'resena'    => null,
            ],
            [
                'cliente'   => $usuariosCreados[6],
                'barbero'   => $carlos,
                'servicio'  => $cortePelo,
                'fecha'     => Carbon::now()->subDays(1)->setTime(11, 30),
                'status'    => 'completed',
                'increment' => 2,
                'descuento' => 0,
                'metodo'    => 'cash',
                'resena'    => ['rating' => 5, 'comment' => 'El mejor corte que me han hecho nunca.'],
            ],
            // --- CITA COMPLETADA HOY ---
            [
                'cliente'   => $usuariosCreados[7],
                'barbero'   => $carlos,
                'servicio'  => $corteBarba,
                'fecha'     => Carbon::now()->setTime(9, 0),
                'status'    => 'completed',
                'increment' => 0,
                'descuento' => 0,
                'metodo'    => 'cash',
                'resena'    => null,
            ],
            [
                'cliente'   => $usuariosCreados[0],
                'barbero'   => $miguel,
                'servicio'  => $barba,
                'fecha'     => Carbon::now()->setTime(10, 30),
                'status'    => 'completed',
                'increment' => 1,
                'descuento' => 0,
                'metodo'    => 'card',
                'resena'    => null,
            ],

            // --- CITAS CANCELADAS ---
            [
                'cliente'   => $usuariosCreados[6],
                'barbero'   => $miguel,
                'servicio'  => $cortePelo,
                'fecha'     => Carbon::now()->subDays(50)->setTime(13, 0),
                'status'    => 'cancelled',
                'increment' => 0,
                'descuento' => 0,
                'metodo'    => null,
                'resena'    => null,
                'motivo'    => 'El cliente canceló por enfermedad.',
            ],
            [
                'cliente'   => $usuariosCreados[7],
                'barbero'   => $carlos,
                'servicio'  => $barba,
                'fecha'     => Carbon::now()->subDays(22)->setTime(10, 0),
                'status'    => 'cancelled',
                'increment' => 0,
                'descuento' => 0,
                'metodo'    => null,
                'resena'    => null,
                'motivo'    => 'No se presentó.',
            ],
            [
                'cliente'   => $usuariosCreados[2],
                'barbero'   => $miguel,
                'servicio'  => $corteBarba,
                'fecha'     => Carbon::now()->subDays(10)->setTime(15, 30),
                'status'    => 'cancelled',
                'increment' => 0,
                'descuento' => 0,
                'metodo'    => null,
                'resena'    => null,
                'motivo'    => 'Cancelado por el cliente con menos de 2h de antelación.',
            ],

            // --- CITAS PRÓXIMAS CONFIRMADAS / PENDIENTES ---
            [
                'cliente'   => $usuariosCreados[1],
                'barbero'   => $carlos,
                'servicio'  => $corteBarba,
                'fecha'     => Carbon::now()->addDays(1)->setTime(10, 0),
                'status'    => 'confirmed',
                'increment' => 0,
                'descuento' => 0,
                'metodo'    => null,
                'resena'    => null,
            ],
            [
                'cliente'   => $usuariosCreados[3],
                'barbero'   => $miguel,
                'servicio'  => $cortePelo,
                'fecha'     => Carbon::now()->addDays(2)->setTime(11, 30),
                'status'    => 'confirmed',
                'increment' => 0,
                'descuento' => 0,
                'metodo'    => null,
                'resena'    => null,
            ],
            [
                'cliente'   => $usuariosCreados[4],
                'barbero'   => $carlos,
                'servicio'  => $barba,
                'fecha'     => Carbon::now()->addDays(3)->setTime(12, 0),
                'status'    => 'pending',
                'increment' => 0,
                'descuento' => 0,
                'metodo'    => null,
                'resena'    => null,
            ],
            [
                'cliente'   => $usuariosCreados[5],
                'barbero'   => $miguel,
                'servicio'  => $corteBarba,
                'fecha'     => Carbon::now()->addDays(4)->setTime(17, 0),
                'status'    => 'confirmed',
                'increment' => 0,
                'descuento' => 0,
                'metodo'    => null,
                'resena'    => null,
            ],
            [
                'cliente'   => $usuariosCreados[6],
                'barbero'   => $carlos,
                'servicio'  => $cortePelo,
                'fecha'     => Carbon::now()->addDays(5)->setTime(9, 0),
                'status'    => 'pending',
                'increment' => 0,
                'descuento' => 0,
                'metodo'    => null,
                'resena'    => null,
            ],
            [
                'cliente'   => $usuariosCreados[7],
                'barbero'   => $miguel,
                'servicio'  => $barba,
                'fecha'     => Carbon::now()->addDays(6)->setTime(14, 0),
                'status'    => 'confirmed',
                'increment' => 0,
                'descuento' => 0,
                'metodo'    => null,
                'resena'    => null,
            ],
            [
                'cliente'   => $usuariosCreados[0],
                'barbero'   => $carlos,
                'servicio'  => $corteBarba,
                'fecha'     => Carbon::now()->addDays(8)->setTime(10, 30),
                'status'    => 'pending',
                'increment' => 0,
                'descuento' => 0,
                'metodo'    => null,
                'resena'    => null,
            ],
            [
                'cliente'   => $usuariosCreados[2],
                'barbero'   => $miguel,
                'servicio'  => $cortePelo,
                'fecha'     => Carbon::now()->addDays(9)->setTime(16, 0),
                'status'    => 'confirmed',
                'increment' => 0,
                'descuento' => 0,
                'metodo'    => null,
                'resena'    => null,
            ],
        ];

        $citasCreadas = [];

        foreach ($citasDatos as $datos) {
            $servicio   = $datos['servicio'];
            $startsAt   = $datos['fecha'];
            $endsAt     = $startsAt->copy()->addMinutes($servicio->duration_minutes);
            $precioFinal = $servicio->base_price + $datos['increment'] - $datos['descuento'];

            $cita = Appointment::create([
                'client_id'           => $datos['cliente']->id,
                'barber_id'           => $datos['barbero']->id,
                'service_id'          => $servicio->id,
                'starts_at'           => $startsAt,
                'ends_at'             => $endsAt,
                'status'              => $datos['status'],
                'base_price'          => $servicio->base_price,
                'dynamic_increment'   => $datos['increment'],
                'discount_amount'     => $datos['descuento'],
                'final_price'         => $precioFinal,
                'notes'               => null,
                'cancellation_reason' => $datos['motivo'] ?? null,
                'cancelled_at'        => $datos['status'] === 'cancelled' ? $startsAt->copy()->subHours(2) : null,
            ]);

            $citasCreadas[] = $cita;

            if ($datos['status'] === 'completed') {
                DB::table('payments')->insertOrIgnore([
                    'appointment_id' => $cita->id,
                    'client_id'      => $datos['cliente']->id,
                    'amount'         => $precioFinal,
                    'method'         => $datos['metodo'],
                    'status'         => 'completed',
                    'paid_at'        => $endsAt,
                    'created_at'     => $endsAt,
                    'updated_at'     => $endsAt,
                ]);

                if ($datos['resena'] !== null) {
                    DB::table('reviews')->insertOrIgnore([
                        'appointment_id' => $cita->id,
                        'client_id'      => $datos['cliente']->id,
                        'barber_id'      => $datos['barbero']->id,
                        'rating'         => $datos['resena']['rating'],
                        'comment'        => $datos['resena']['comment'],
                        'is_visible'     => true,
                        'created_at'     => $endsAt->copy()->addHours(rand(1, 48)),
                        'updated_at'     => $endsAt->copy()->addHours(rand(1, 48)),
                    ]);
                }
            }
        }

        $this->recalcularFidelizacion($usuariosCreados, $citasCreadas);

        $this->command->info('Citas creadas: ' . count($citasCreadas));
        $this->command->info('Clientes de prueba: alejandro@mail.com, david@mail.com, ... (pass: Cliente1234!)');
    }

    private function recalcularFidelizacion(array $usuarios, array $citas): void
    {
        foreach ($usuarios as $usuario) {
            $completadas = 0;
            $ultimaFecha = null;

            foreach ($citas as $cita) {
                if ($cita->client_id === $usuario->id && $cita->status === 'completed') {
                    $completadas++;
                    if ($ultimaFecha === null || $cita->ends_at > $ultimaFecha) {
                        $ultimaFecha = $cita->ends_at;
                    }
                }
            }

            if ($completadas > 0) {
                DB::table('loyalty_rewards')->updateOrInsert(
                    ['client_id' => $usuario->id],
                    [
                        'completed_count'          => $completadas % 10,
                        'total_services_redeemed'  => intdiv($completadas, 10),
                        'last_service_at'          => $ultimaFecha,
                        'created_at'               => now(),
                        'updated_at'               => now(),
                    ]
                );
            }
        }
    }
}
