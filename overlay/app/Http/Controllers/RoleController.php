<?php
namespace App\Http\Controllers;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;
use Illuminate\Validation\Rule;
class RoleController extends Controller {
    public function update(Request $request, User $user) {
        Gate::authorize('users.manage');
        abort_if($user->hasRole('admin') || $user->is($request->user()),403);
        $data=$request->validate(['role'=>['required',Rule::in(['gestionnaire','lecteur'])]]);
        $user->syncRoles([$data['role']]);
        return back()->with('status','Rôle modifié.');
    }
}
