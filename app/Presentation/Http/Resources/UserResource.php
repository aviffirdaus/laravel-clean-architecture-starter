<?php

namespace App\Presentation\Http\Resources;

use App\Application\User\DTOs\UserResponseDTO;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class UserResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        /** @var UserResponseDTO $dto */
        $dto = $this->resource;

        return [
            'id' => $dto->id,
            'name' => $dto->name,
            'email' => $dto->email,
            'created_at' => $dto->createdAt,
        ];
    }
}
