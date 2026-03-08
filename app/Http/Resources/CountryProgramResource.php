<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class CountryProgramResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id'                   => $this->id,
            'name'                 => $this->program?->name,
            'average_tution'       => $this->average_tution,
            'eligibilities'        => ($this->eligibilities) ? $this->eligibilities->count() : 0,
            'services'             => ($this->services) ? $this->services->count() : 0,
            'resources'            => ($this->resources) ? $this->resources->count() : 0,
            'application-process'  => ($this->application_process) ? $this->application_process->count() : 0,
            'specializations'      => ($this->specializations) ? $this->specializations->count() : 0,
            'status'               => $this->status
        ];
    }
}
