<?php




namespace App\Http\Controllers;

use App\Models\Menu;
use App\Models\Role;
use Illuminate\Http\Request;
use RealRashid\SweetAlert\Facades\Alert;


class RoleController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $roles = Role::orderByDesc('id')->get(); // ambil semua role, urut dari terbaru
        $title = "Role Managemet";
        return view('role.index', compact('roles', 'title'));
        // ada di folder user, nama filenya index
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $title = "Create New Role";
        return view('role.create', compact('title')); // hanya buka halaman form kosong
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validate = $request->validate([
            'name' => 'required',
            'is_active' => 'required',

        ]);
        Role::create($request->all());
        Alert::success('Success!!', 'Create role success');
        // toast('Your Post as been submited!', 'success');
        return redirect()->to('role');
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
        $title = "Edit Role";
        // $edit = User::find($id); //blank
        $edit = Role::findOrFail($id); //404
        $parents = Menu::with('childern')->whereNull('parent_id')->where('is_active', 1)->orderBy('sort_order')->get();
        // return view('role.edit', compact('title', 'edit'));
        return view('role.edit', compact('title', 'edit', 'parents'));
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

        Role::find($id)->update($data);
        return redirect()->to('role');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        Role::find($id)->delete();
        return redirect()->to('role');
    }
}
