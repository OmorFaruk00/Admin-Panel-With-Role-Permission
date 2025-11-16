<?php

namespace App\Http\Controllers\Auth;

use App\Models\Role;

use App\Libraries\api;
use App\Models\User;
use Illuminate\Support\Str;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use App\Http\Resources\RoleResource;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Session;
use App\Http\Resources\UserResource;
use App\Http\Resources\RoleDetailsResource;
use App\Http\Resources\UserDetailsResource;

class AccessControlController extends Controller
{

    public function assign_role_module()
    {
        $data['roles'] = Role::orderBy('id', 'asc')->get(['id', 'name', 'slug']);
        $data['permissions'] = $this->get_permissions();
        return view('setting.role_permission', $data);
    }

    public function assign_permission_module()
    {

        $data['users'] = User::orderBy('id', 'asc')->get(['id', 'name']);
        $data['permissions'] = $this->get_permissions();
        return view('setting.special_permission', $data);
    }

public function getRolePermission($id)
{
    $role = Role::select('id', 'name', 'permissions')->find($id);

    if (!$role) {
        return response()->json(['error' => 'Role not found'], 404);
    }

    return response()->json($role, 200);
}
public function getUserPermission($id)
{
    $user = User::select('id', 'name', 'permissions')->find($id);

    if (!$user) {
        return response()->json(['error' => 'Role not found'], 404);
    }

    return response()->json($user, 200);
}


 




public function assign_role_permission_store(Request $request)
{
 
    $request->validate([
        'role_id' => 'required|exists:roles,id',
    ], [
        'role_id.required' => 'Role name is required.',
        'role_id.exists' => 'Role name does not exist.',
    ]);

    $roleId = $request->input('role_id');
   $permissions = $request->input('permissions', []); // default empty array

    $role = Role::find($roleId);

    //  Validate permission array against all routes
    $allRoutes = $this->fullRouteNames();
    if (!empty($permissions) && !empty(array_diff($permissions, $allRoutes))) {
        return response()->json(['error' => 'Invalid permissions.'], 400);
    }

    $role->permissions = !empty($permissions) ? json_encode($permissions) : null;

    $role->save();

    return response()->json($role, 200);
}

public function assign_special_permission_store(Request $request)
{
 
    $request->validate([
        'user_id' => 'required|exists:roles,id',
    ], [
        'user_id.required' => 'Role name is required.',
        'user_id.exists' => 'Role name does not exist.',
    ]);

    $userId = $request->input('user_id');
   $permissions = $request->input('permissions', []); // default empty array

    $user = User::find($userId);

    //  Validate permission array against all routes
    $allRoutes = $this->fullRouteNames();
    if (!empty($permissions) && !empty(array_diff($permissions, $allRoutes))) {
        return response()->json(['error' => 'Invalid permissions.'], 400);
    }

    $user->permissions = !empty($permissions) ? json_encode($permissions) : null;

    $user->save();

    return response()->json($user, 200);
}







  
   public function get_permissions()
    {
        try {
            $getRoutes = $this->getAllRouteNameAsArray();

            $routes = array_values(array_filter($getRoutes, fn($r) => !str_starts_with($r, 'sanctum.')
                && !str_starts_with($r, 'ignition.')
                && !str_starts_with($r, 'generated')));


            foreach ($routes as $key => $route) {
                $explode = explode(".", $route);
                if (isset($explode[1]) && !empty($explode[1]))
                    if (isset($explode[2]) && !empty($explode[2])) {
                        $data[$explode[0]][] = $explode[1] . '.' . $explode[2];
                    } else {
                        $data[$explode[0]][] = $explode[1];
                    }
            }
            if (!empty($data)) {
                return response()->json($data, 200);
            }
        } catch (\Exception $exception) {
            Log::alert($exception);
        }

        return response()->json(NULL, 404);
    }
    private function fullRouteNames(): array
    {
        $data = [];
        $routes = $this->getAllRouteNameAsArray();
        foreach ($routes as $key => $route) {
            $explode = explode(".", $route);
            if (isset($explode[1]) && !empty($explode[1]))
                if (isset($explode[2]) && !empty($explode[2])) {
                    $data[] = $explode[0] . '.' . $explode[1] . '.' . $explode[2];
                } else {
                    $data[] = $explode[0] . '.' . $explode[1];
                }
        }

        return $data;
    }
    function getAllRouteNameAsArray()
    {

        $routes = Route::getRoutes();

        $routeNames = collect($routes)->map(function ($route) {
            return $route->getName();
        })->filter()->toArray();

        return $routeNames;
    }
 
}
