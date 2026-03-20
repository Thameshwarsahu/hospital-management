<?php

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use App\User;

class DatabaseSeeder extends Seeder
{
    public function run()
    {
        // ================= FIXED USERS =================

        User::create([
            'first_name' => 'Admin',
            'last_name'  => 'User',
            'email' => 'admin@gmail.com',
            'password' => Hash::make('123456'),
            'type' => 'admin',
        ]);

        User::create([
            'first_name' => 'Doctor',
            'last_name'  => 'User',
            'email' => 'doctor@gmail.com',
            'password' => Hash::make('123456'),
            'type' => 'doctor',
        ]);

        User::create([
            'first_name' => 'Reception',
            'last_name'  => 'User',
            'email' => 'reception@gmail.com',
            'password' => Hash::make('123456'),
            'type' => 'receptionist',
        ]);

        // ================= DUMMY DATA =================

        factory(App\Department::class, 10)->create();

        factory(App\User::class, 20)->create()->each(function ($user) {
            $user->departments()->attach(App\Department::all()->random(1));
        });

        factory(App\Appointment::class, 10)->create();
        factory(App\Bed::class, 10)->create();
        factory(App\BedAllotment::class, 10)->create();
        factory(App\CaseHistory::class, 10)->create();
        factory(App\DayoffSchedule::class, 10)->create();
        factory(App\Document::class, 10)->create();
        factory(App\Expense::class, 10)->create();
        factory(App\LapReport::class, 10)->create();
        factory(App\LapTemplate::class, 10)->create();
        factory(App\MedicineCategory::class, 10)->create();
        factory(App\Medicine::class, 10)->create();
        factory(App\Finance::class, 1)->create();
        factory(App\TimeSchedule::class, 10)->create();
        factory(App\PaymentItem::class, 10)->create();

        factory(App\Payment::class, 10)->create()->each(function ($payment) {
            $payment->paymentitems()->attach(
                App\PaymentItem::all()->random(3),
                ['payment_item_quantity' => 50]
            );
        });

        factory(App\Prescription::class, 10)->create()->each(function ($prescription) {
            $prescription->medicines()->attach(
                App\Medicine::all()->random(3),
                ['instructions' => 'Take after meal']
            );
        });
    }
}
