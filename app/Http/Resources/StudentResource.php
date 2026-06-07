<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class StudentResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        $url = env("APP_URL");
        return [
            "type" => "student",
            "id" => (string)$this->id,
            "attributes" => [
                "name" => $this->name,
                "email" => $this->email,
                "age" => $this->age,
                "created_at" => $this->created_at,
                "updated_at" => $this->updated_at,
            ],
            "links" =>[ 
                "self"=> url("api/students/".$this->id)
            ]
        ];
    }

    public function with(Request $request): array
    {
        return [
            "jsonapi" => [
                "version" => "1.0"
            ]
        ];
    }
}
