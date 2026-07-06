<?php

namespace App\Support;

use Spatie\Permission\Contracts\PermissionsTeamResolver;

/**
 * Resolves the "team" used by spatie/laravel-permission to the
 * currently authenticated user's agency_id.
 *
 * This allows each Agency (tenant) to have its own isolated set of
 * role/permission assignments (model_has_roles / model_has_permissions
 * are scoped by team_id = agency_id).
 */
class AgencyTeamResolver implements PermissionsTeamResolver
{
    protected ?int $teamId = null;

    public function getPermissionsTeamId(): ?int
    {
        if ($this->teamId !== null) {
            return $this->teamId;
        }

        $user = auth()->user();

        return $user?->agency_id;
    }

    public function setPermissionsTeamId($id): void
    {
        if ($id instanceof \Illuminate\Database\Eloquent\Model) {
            $id = $id->getKey();
        }

        $this->teamId = $id;
    }
}
