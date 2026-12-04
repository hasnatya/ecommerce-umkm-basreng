<?php

namespace App\Services;

use Illuminate\Support\Facades\Http;

class BinderbyteService
{
    private ?string $apiKey;
    private string $baseUrl = 'https://api.binderbyte.com';

    public function __construct()
    {
        $this->apiKey = config('services.binderbyte.api_key');
    }

    // ── Wilayah ──────────────────────────────────────────────────────────────

    // GET /wilayah/provinsi 
    public function getProvinsi(): array
    {
        return $this->getWilayah('provinsi', []);
    }

    // GET /wilayah/kabupaten?id_provinsi=35
    public function getKabupaten(string $idProvinsi): array
    {
        return $this->getWilayah('kabupaten', ['id_provinsi' => $idProvinsi]);
    }

    // GET /wilayah/kecamatan?id_kabupaten=35.25
    public function getKecamatan(string $idKabupaten): array
    {
        return $this->getWilayah('kecamatan', ['id_kabupaten' => $idKabupaten]);
    }

    // GET /wilayah/kelurahan?id_kecamatan=35.25.11
    // Response berisi id kelurahan, contoh: "35.25.11.2014" → ini = district_id
    public function getKelurahan(string $idKecamatan): array
    {
        return $this->getWilayah('kelurahan', ['id_kecamatan' => $idKecamatan]);
    }

    private function getWilayah(string $endpoint, array $params): array
    {
        $response = Http::get("{$this->baseUrl}/wilayah/{$endpoint}", array_merge(
            ['api_key' => $this->apiKey],
            $params
        ));

        if ($response->failed()) {
            throw new \Exception("Gagal ambil data {$endpoint}: " . $response->body());
        }

        return $response->json();
    }

    private function toDistFormat(string $districtId): string
    {
        // Jika sudah ada prefix "dist_", biarkan saja
        if (str_starts_with($districtId, 'dist_')) {
            return $districtId;
        }

        // Cukup tambahkan prefiks 'dist_' langsung ke seluruh string districtId
        return 'dist_' . $districtId;
    }

    /**
     * Cek ongkir ke tujuan
     *
     * @param  string $courier     Kode kurir: jne, pos, tiki, anteraja, dll
     * @param  string $origin      Kode kota asal (dari Binderbyte)
     * @param  string $destination Kode kota tujuan (dari Binderbyte)
     * @param  int    $weight      Berat dalam gram
     * @return array
     */
    public function cekOngkir(string $courier, string $origin, string $destination, int $weight): array
    {
        $response = Http::asForm()->post("{$this->baseUrl}/v1/cost", [
            'api_key'     => $this->apiKey,
            'courier'     => $courier,
            'origin'      => $this->toDistFormat($origin),
            'destination' => $this->toDistFormat($destination),
            'weight'      => $weight,
        ]);

        if ($response->failed()) {
            throw new \Exception('Gagal mengambil data ongkir dari Binderbyte: ' . $response->body());
        }

        return $response->json();
    }
}