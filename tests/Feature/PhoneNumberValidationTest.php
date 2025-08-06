<?php

namespace Tests\Feature;

use Tests\TestCase;
use Illuminate\Foundation\Testing\RefreshDatabase;
use App\Models\PhoneNumber;

class PhoneNumberValidationTest extends TestCase
{
    use RefreshDatabase;

    /** @test */
    public function it_detects_a_valid_moroccan_phone_number()
    {
        $phone = PhoneNumber::create([
            'country' => 'Morocco',
            'country_code' => '+212',
            'number' => '(212) 698054317',
        ]);

        $this->assertEquals('valid', $phone->state);
    }

    /** @test */
    public function it_detects_an_invalid_moroccan_phone_number()
    {
        $phone = PhoneNumber::create([
            'country' => 'Morocco',
            'country_code' => '+212',
            'number' => '(212) 123456789',
        ]);

        $this->assertEquals('invalid', $phone->state);
    }

    /** @test */
    public function it_detects_a_valid_cameroon_phone_number()
    {
        $phone = PhoneNumber::create([
            'country' => 'Cameroon',
            'country_code' => '+237',
            'number' => '(237) 697151594',
        ]);

        $this->assertEquals('valid', $phone->state);
    }

    /** @test */
    public function it_detects_an_invalid_cameroon_phone_number()
    {
        $phone = PhoneNumber::create([
            'country' => 'Cameroon',
            'country_code' => '+237',
            'number' => '(237) 12345678',
        ]);

        $this->assertEquals('invalid', $phone->state);
    }
}
