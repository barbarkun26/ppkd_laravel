<?php




namespace App\Http\Controllers;

use App\Models\Role;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use RealRashid\SweetAlert\Facades\Alert;


class UserController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $users = User::with('roles')->orderByDesc('id')->get();
        $title = "User Management";
        $deleteTitle = 'Delete User';
        $deleteText = 'Are you sure to delete this user?';
        confirmDelete($deleteTitle, $deleteText);
        return view('user.index', compact('users', 'title'));
        // ada di folder user, nama filenya index
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $title = "Create New User";
        $lastUser = User::latest()->first();
        // $number = $lastUser ? substr($lastUser->code, 3) + 1 : 1;
        $userCode = "BOOKR" . str_pad($lastUser->id + 1, 5, "0", STR_PAD_LEFT);

        $roles = Role::all();
        return view('user.create', compact('title', 'roles', 'userCode'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validate = $request->validate([
            'name' => 'required',
            'email' => 'required|email|unique:users,email',
            // 'password' => 'required|min:6'
        ]);
        User::create($request->all());
        Alert::success('Success!!', 'Create user success');
        // toast('Your Post as been submited!', 'success');
        return redirect()->to('user-role');
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        $title = "Edit User";
        // $edit = User::find($id); //blank
        $edit = User::findOrFail($id); //404
        return view('user.edit', compact('title', 'edit'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        $data = [
            'name' => $request->name,
            'is_active' => $request->is_active,
        ];
        //  jika usr memasukkan password

        Role::find($id)->update($data);
        return redirect()->to('role');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        User::find($id)->delete();
        return redirect()->to('role');
    }
}
