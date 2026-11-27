<?php

namespace Tests\Feature;

use App\Models\Siswa;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class SiswaExportTest extends TestCase
{
    use RefreshDatabase;

    public function test_authenticated_users_can_download_excel_export(): void
    {
        $this->actingAs(User::factory()->create());

        Siswa::create([
            'nisn' => '1234567890',
            'nama' => 'Siswa Uji',
            'jenis_kelamin' => 'L',
            'kelas' => 'X IPA 1',
            'alamat' => 'Alamat Uji',
        ]);

        $this->get(route('siswa.export.excel'))
            ->assertDownload('data_siswa.xlsx');
    }

    public function test_authenticated_users_can_download_pdf_export(): void
    {
        $this->actingAs(User::factory()->create());

        Siswa::create([
            'nisn' => '1234567890',
            'nama' => 'Siswa Uji',
            'jenis_kelamin' => 'L',
            'kelas' => 'X IPA 1',
            'alamat' => 'Alamat Uji',
        ]);

        $this->get(route('siswa.export.pdf'))
            ->assertDownload('data_siswa.pdf');
    }
}
