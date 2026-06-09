<?php




namespace App\Http\Controllers;

use App\Models\Keys;
use Illuminate\Http\Request;
use RealRashid\SweetAlert\Facades\Alert;


class keyController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $keys = Keys::orderByDesc('id')->get(); // ambil semua key, urut dari terbaru
        $title = "Key Managemet";
        return view('key.index', compact('keys', 'title'));
        // ada di folder user, nama filenya index
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $title = "Create New Key";
        return view('key.create', compact('title')); // hanya buka halaman form kosong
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
        Keys::create($request->all());
        Alert::success('Success!!', 'Create key success');
        // toast('Your Post as been submited!', 'success');
        return redirect()->to('key');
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
        $title = "Edit Key";
        // $edit = User::find($id); //blank
        $edit = Keys::findOrFail($id); //404
        return view('key.edit', compact('title', 'edit'));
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

        Keys::find($id)->update($data);
        return redirect()->to('key');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        Keys::find($id)->delete();
        return redirect()->to('key');
    }
}
