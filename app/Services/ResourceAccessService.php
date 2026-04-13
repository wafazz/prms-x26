<?php

namespace App\Services;

use App\Models\Resource;
use App\Models\ResourceUsage;
use App\Models\User;

class ResourceAccessService
{
    public function useResource(User $user, Resource $resource): array
    {
        if (!$user->canAccess($resource)) {
            return [
                'success' => false,
                'message' => 'Access denied. Your membership level does not permit this resource.',
            ];
        }

        ResourceUsage::create([
            'user_id' => $user->id,
            'resource_id' => $resource->id,
            'used_at' => now(),
        ]);

        return [
            'success' => true,
            'message' => "Successfully used {$resource->name}!",
        ];
    }
}
