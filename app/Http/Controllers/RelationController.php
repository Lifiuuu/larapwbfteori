<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;
use App\Models\Pemilik;
use App\Models\Pet;
use App\Models\Role;
use App\Models\RoleUser;

class RelationController extends Controller
{
    public function index()
    {
        // One to One: User -> Pemilik
        $users = User::with('pemilik')->get();

        // One to Many: Pemilik -> Pets
        $pemiliks = Pemilik::with('pets')->get();

        // Many to Many: User -> Roles via RoleUser
        $roles = Role::with('users')->get();

        return view('relations.index', compact('users', 'pemiliks', 'roles'));
    }
}
