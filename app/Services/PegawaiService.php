<?php

namespace App\Services;

use App\Models\Pegawai;

class PegawaiService
{
    public function getAllPegawai(): array
    {
        return Pegawai::all()->toArray();
    }

    public function getPegawaiById(int $id): ?Pegawai
    {
        return Pegawai::find($id);
    }

    public function createPegawai(array $data): Pegawai
    {
        return Pegawai::create($data);
    }

    public function updatePegawai(int $id, array $data): ?Pegawai
    {
        $pegawai = Pegawai::find($id);
        if ($pegawai) {
            $pegawai->update($data);
        }
        return $pegawai;
    }

    public function deletePegawai(int $id): bool
    {
        $pegawai = Pegawai::find($id);
        if ($pegawai) {
            return $pegawai->delete();
        }
        return false;
    }
}