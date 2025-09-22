<?php

    namespace App\Http\Controllers;

    use App\Http\Resources\UserCollection;
    use App\Services\Interface\UserServiceInterface;
    use App\Http\Requests\StoreUserRequest;
    use App\Http\Requests\UpdateUserRequest;
    use App\Models\User;
    use App\Http\Controllers\Controller;
    use App\Http\Resources\UserResource;
    use App\Repositories\Contracts\UserRepositoryInterface;
    use App\Repositories\Elquent\UserRepository;
    use App\Services\ActivityLogService;
    use Exception;
    use Illuminate\Container\Attributes\Storage;
    use Illuminate\Http\JsonResponse;
    use Illuminate\Http\Request;
    use Illuminate\Http\Resources\Json\AnonymousResourceCollection;
    use Spatie\Permission\Models\Role;
    use Spatie\Permission\Models\Permission;

    class UserController extends Controller
    {
        /**
         * Display a listing of the resource.
         */
        // DI (dependency ...)
        protected UserServiceInterface $userService;

        protected ActivityLogService $activityLogService;
        public function __construct(
            UserServiceInterface $userService,
            ActivityLogService $activityLogService
            ){
            $this->userService = $userService;
            $this->activityLogService = $activityLogService;
        }

        public function index(Request $request)
        {
        try {
                $users = $this->userService->getAllUsers($request);

                return response()->json([
                    'success' => true,
                    'message' => 'Users retrieved successfully',
                     'data' =>  $users,
                ]);
            } catch (Exception $e) {
                return response()->json([
                    'success' => false,
                    'message' => 'Failed to retrieve users',
                    'error' => $e->getMessage()
                ], 500);
            }
        }

        /**
         * Store a newly created resource in storage.
         */
        public function store(StoreUserRequest $request)
        {
        try {
            $user = $this->userService->createUser($request);

            // Log activity
            $this->activityLogService->log(
                $user->id,
                'user_created',
                "User '{$user->name}' was created",
            );

            return response()->json([
                    'success' => true,
                    'message' => 'User created successfully',
                    'data' => $user,
                ], 201);
            } catch (Exception $e) {
                return response()->json([
                    'success' => false,
                    'message' => 'Failed to create user',
                    'error' => $e->getMessage()
                ], 500);
            }
        }

        /**
         * Display the specified resource.
         */
        public function show(int $id)
        {
        try {

            if (!auth()->check()) {
                    return response()->json([
                        'success' => false,
                        'message' => 'Unauthenticated UserController'
                    ], 401);
                }
            //lay user theo id nguoi dung , kiem tra role ,
                $user = $this->userService->getUserById(
                    $id,
                    auth()->id(),
                    auth()->user()->role
                );

                return response()->json([
                    'success' => true,
                    'message' => 'User retrieved successfully',
                    'data' => $user,
                ]);
            } catch (Exception $e) {
                $statusCode = $e->getCode() ?: 500;

                return response()->json([
                    'success' => false,
                    'message' => $e->getMessage()
                ], $statusCode);
            }
        }

        /**
         * Update the specified resource in storage.
         */
        public function update(UpdateUserRequest $request, int $id)
        {
            try {
                $user = $this->userService->updateUser(
                    $request,
                    $id,
                    auth()->id(),
                    auth()->user()->role
                );

                return response()->json([
                    'success' => true,
                    'message' => 'User updated successfully',
                    'data' => $user,
                ]);
            } catch (Exception $e) {
                $statusCode = $e->getCode() ?: 500;

                return response()->json([
                    'success' => false,
                    'message' => $e->getMessage()
                ], $statusCode);
            }
        }

        /**
         * Remove the specified resource from storage.
         * using Soft Delete
         */

        public function destroy(int $id)
        {
            try {
                $this->userService->deleteUser($id);

                return response()->json([
                    'success' => true,
                    'message' => 'User deleted successfully'
                ]);
            } catch (Exception $e) {
                $statusCode = $e->getCode() ?: 500;

                return response()->json([
                    'success' => false,
                    'message' => $e->getMessage()
                ], $statusCode);
            }
        }
        public function restore(int $id)
        {
            try {
                $this->userService->restoreUser($id);

                return response()->json([
                    'success' => true,
                    'message' => 'User restored successfully'
                ]);
            } catch (Exception $e) {
                return response()->json([
                    'success' => false,
                    'message' => 'Failed to restore user',
                    'error' => $e->getMessage()
                ], 500);
            }
        }
        public function forceDelete(int $id)
        {
            try {
                $this->userService->forceDeleteUser($id);

                return response()->json([
                    'success' => true,
                    'message' => 'User permanently deleted'
                ]);
            } catch (Exception $e) {
                $statusCode = $e->getCode() ?: 500;

                return response()->json([
                    'success' => false,
                    'message' => $e->getMessage()
                ], $statusCode);
            }
        }


    public function lockUser(int $id)
    {
        try {
            $user = User::findOrFail($id);
            $user->update(['locked_until' => now()->addHours(24)]);

            $this->activityLogService->log(
                $user->id,
                'user_locked',
                'User account was locked',
                request()
            );

            return response()->json([
                'success' => true,
                'message' => 'User locked successfully'
            ]);
        } catch (Exception $e) {
            return response()->json([
                'success' => false,
                'message' => $e->getMessage()
            ], 500);
        }
    }

    public function unlockUser(int $id)
    {
        try {
            $user = User::findOrFail($id);
            $user->update([
                'locked_until' => null,
                'login_attempts' => 0
            ]);

            $this->activityLogService->log(
                $user->id,
                'user_unlocked',
                'User account was unlocked',
                request()
            );

            return response()->json([
                'success' => true,
                'message' => 'User unlocked successfully'
            ]);
        } catch (Exception $e) {
            return response()->json([
                'success' => false,
                'message' => $e->getMessage()
            ], 500);
        }
    }

    public function getUserActivities(int $id)
    {
        try {
            $user = User::findOrFail($id);
            $activities = $user->activityLogs()
                ->with('performedBy:id,name')
                ->latest()
                ->paginate(20);

            return response()->json([
                'success' => true,
                'message' => 'User activities retrieved successfully',
                'data' => $activities
            ]);
        } catch (Exception $e) {
            return response()->json([
                'success' => false,
                'message' => $e->getMessage()
            ], 500);
        }
    }

      public function getUserPermissions(int $id)
    {
        try {
            // role permission role_has_permsion 
            if (!auth()->user()->can('users.view')) {
                return response()->json([
                    'success' => false,
                    'message' => 'Insufficient permissions',
                    'data' => auth()->user()

                ], 403);
            }
            $user = $this->userService->getUserById($id, auth()->id(), auth()->user()->role);

            return response()->json([
                'success' => true,
                'message' => 'User permissions retrieved successfully',
                'data' => [
                    'role' => $user->role,
                    'permissions' => $user->getAllPermissions()
                ]
            ]);
        } catch (Exception $e) {
            return response()->json([
                'success' => false,
                'message' => $e->getMessage()
            ], 500);
        }
    }
    /**
     * Change user role
     */
    public function changeRole(Request $request, int $id)
    {
        $request->validate([
            'role' => 'required|in:admin,user,moderator'
        ]);

        try {
            if (!auth()->user()->hasPermission('users.update')) {
                return response()->json([
                    'success' => false,
                    'message' => 'Insufficient permissions'
                ], 403);
            }

            // Check if current user can manage target user
            $targetUser = User::findOrFail($id);

            if (!auth()->user()->canManageUser($targetUser)) {
                return response()->json([
                    'success' => false,
                    'message' => 'You cannot change this user\'s role'
                ], 403);
            }

            // Prevent role escalation (moderator cannot create admin)
            if (auth()->user()->role === 'moderator' && $request->role === 'admin') {
                return response()->json([
                    'success' => false,
                    'message' => 'You cannot assign admin role'
                ], 403);
            }

            $targetUser->update(['role' => $request->role]);

            return response()->json([
                'success' => true,
                'message' => 'User role updated successfully',
                'data' => $targetUser
            ]);
        } catch (Exception $e) {
            return response()->json([
                'success' => false,
                'message' => $e->getMessage()
            ], 500);
        }
    }

}
