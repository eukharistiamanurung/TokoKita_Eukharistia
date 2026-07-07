<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class BukuResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'judul' => $this->judul,
            'pengarang' => $this->pengarang,
            'tahun_terbit' => $this->tahun_terbit,
            'sinopsis' => $this->sinopsis,
            'cover' => $this->cover,
        ];
    }
}