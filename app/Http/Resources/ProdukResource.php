<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class ProdukResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        return [
            'id_produk' => $this->id,
            'nama_produk' => strtoupper($this->nama_produk),
            'harga' => $this->harga,
            'harga_format' => 'Rp ' . number_format($this->harga, 0, ',', '.'),
            'deskripsi' => $this->deskripsi,
            'stok' => $this->stok,
            'status_stok' => $this->stok > 0 ? 'Tersedia' : 'Habis',
            'created_at' => $this->created_at,
            'updated_at' => $this->updated_at,
        ];
    }
}