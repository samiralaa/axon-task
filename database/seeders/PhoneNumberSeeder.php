<?php

namespace Database\Seeders;

use App\Models\PhoneNumber;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use App\Support\PhoneNumberValidator;

class PhoneNumberSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $data = [
            // Valid Numbers
            ['country' => 'Cameroon',   'phone' => '(237) 697151594'],
            ['country' => 'Ethiopia',   'phone' => '(251) 911945496'],
            ['country' => 'Morocco',    'phone' => '(212) 698054317'],
            ['country' => 'Mozambique', 'phone' => '(258) 823747618'],
            ['country' => 'Uganda',     'phone' => '(256) 714660221'],

            // Invalid Numbers (too short, too long, wrong prefixes, invalid characters)
            ['country' => 'Cameroon',   'phone' => '(237) 222'],                      // too short
            ['country' => 'Ethiopia',   'phone' => '(251) 09999222999'],             // starts with 0
            ['country' => 'Morocco',    'phone' => '(212) 4123422225678'],           // too long
            ['country' => 'Mozambique', 'phone' => '(258) 1234522226789'],           // too long
            ['country' => 'Uganda',     'phone' => '(256) 2222'],                    // too short
            ['country' => 'Cameroon',   'phone' => '(237) abc1234567'],              // contains letters
            ['country' => 'Ethiopia',   'phone' => '(251) !@#$$%%^^'],               // special characters
            ['country' => 'Morocco',    'phone' => '(212) 1'],                       // too short, starts with 1
            ['country' => 'Mozambique', 'phone' => '(258) 0123456789'],              // starts with 0
            ['country' => 'Cameroon',   'phone' => '(237) 5'],                       // too short
            ['country' => 'Ethiopia',   'phone' => '(251) 9999999999999999'],        // too long
            ['country' => 'Morocco',    'phone' => '(212)'],                         // missing number
            ['country' => 'Mozambique', 'phone' => '823747618'],                     // missing code
            ['country' => 'Uganda',     'phone' => '(256) abcdefghi'],               // invalid characters
        ];

        foreach ($data as $item) {
            preg_match('/^\((\d+)\)\s?(.*)$/', $item['phone'], $matches);
            $countryCode = $matches[1] ?? '';
            $number      = $matches[2] ?? '';

            $isValid = PhoneNumberValidator::validate($item['country'], $item['phone']);
            $state = $isValid ? 'valid' : 'invalid';

            // DEBUG
            dump("{$item['phone']} => $state");

            DB::table('phone_numbers')->insert([
                'country' => $item['country'],
                'state' => $state,
                'country_code' => $countryCode,
                'number' => $number,
                'created_at' => now(),
                'updated_at' => now(),
            ]);
        }
    }
}
