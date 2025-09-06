<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class MahasiswaResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        // kembalikan bentuk data mentahnya; wrapping "data" akan diurus oleh Laravel.
        return parent::toArray($request);
        // atau: return $this->resource;
    }
}

