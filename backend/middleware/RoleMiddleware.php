<?php

class RoleMiddleware
{
    public static function authorize($user, array $allowedRoles)
    {
        if (!isset($user->role) || !in_array($user->role, $allowedRoles)) {
            http_response_code(403);

            echo json_encode([
                "status" => "error",
                "message" => "Anda tidak memiliki akses ke endpoint ini"
            ]);

            exit;
        }

        return true;
    }
}