<?php

namespace Tests\Feature\Publik;

use App\Http\Controllers\Publik\CekPasporController;
use PHPUnit\Framework\Attributes\TestWith;
use Tests\TestCase;

class CekPasporControllerTest extends TestCase
{
    public function test_form_is_shown_without_code(): void
    {
        $this->get(route('cek'))
            ->assertOk()
            ->assertSee('Cek Paspor Ulos')
            ->assertSee('name="kode"', false);
    }

    #[TestWith(['PDU-2026-0001'])]
    #[TestWith(['pdu-2026-0001'])]
    #[TestWith(['  PDU-2026-0001  '])]
    #[TestWith(['pdu 2026 0001'])]
    #[TestWith(['PDU20260001'])]
    #[TestWith(["Pdu-2026\t-0001"])]
    #[TestWith(['https://contoh.test/ulos/pdu-2026-0001?src=qr'])]
    public function test_input_is_normalised_and_redirected_to_the_passport(string $masukan): void
    {
        $this->get(route('cek', ['kode' => $masukan]))
            ->assertRedirect('/ulos/PDU-2026-0001');
    }

    public function test_other_codes_are_uppercased_without_spaces(): void
    {
        $this->assertSame('ABC-12', CekPasporController::normalkanKode(' abc - 12 '));
    }

    public function test_empty_code_is_rejected(): void
    {
        $this->get(route('cek', ['kode' => '   ']))
            ->assertRedirect(route('cek'))
            ->assertSessionHasErrors(['kode' => 'Masukkan kode paspor yang tertera di label ulos.']);
    }

    public function test_code_with_strange_characters_is_rejected(): void
    {
        $this->get(route('cek', ['kode' => '<script>']))
            ->assertRedirect(route('cek'))
            ->assertSessionHasErrors('kode');
    }
}
