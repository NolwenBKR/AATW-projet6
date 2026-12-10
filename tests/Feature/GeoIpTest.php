<?php

namespace Tests\Feature;

use App\Services\GeoIp;
use Illuminate\Support\Facades\Http;
use Tests\TestCase;

class GeoIpTest extends TestCase
{
    protected function setUp(): void
    {
        parent::setUp();
        config(['cache.default' => 'array']);
    }

    public function test_renvoie_pays_et_ville_quand_l_api_repond(): void
    {
        Http::fake(['ip-api.com/*' => Http::response(['status' => 'success', 'country' => 'Bénin', 'city' => 'Cotonou'])]);

        $this->assertSame(['country' => 'Bénin', 'city' => 'Cotonou'], (new GeoIp)->lookup('8.8.8.8'));
    }

    public function test_ne_plante_pas_si_l_api_echoue(): void
    {
        Http::fake(['ip-api.com/*' => Http::response([], 500)]);

        $this->assertSame(['country' => null, 'city' => null], (new GeoIp)->lookup('1.1.1.1'));
    }

    public function test_ignore_les_ip_locales_sans_appel_reseau(): void
    {
        Http::fake();

        $this->assertSame(['country' => null, 'city' => null], (new GeoIp)->lookup('127.0.0.1'));
        Http::assertNothingSent();
    }
}
