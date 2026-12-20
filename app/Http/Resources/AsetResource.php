<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class AsetResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'kode_aset' => $this->kode_aset,
            'nama_aset' => $this->nama_aset,
            'deskripsi' => $this->deskripsi,
            'kondisi' => $this->kondisi,
            'status' => $this->status,
            'foto' => $this->foto ? asset('storage/' . $this->foto) : null,
            'kategori' => $this->whenLoaded('kategori', fn () => $this->kategori->nama_kategori),
            'lokasi' => $this->whenLoaded('lokasi', fn () => $this->lokasi->nama_lokasi),
            'created_at' => $this->created_at,
        ];
    }
}
